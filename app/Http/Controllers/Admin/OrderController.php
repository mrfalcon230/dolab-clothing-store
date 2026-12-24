<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\StockMovementReason;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderEvent;
use App\Models\StockMovement;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom($request->string('status')->toString());
        $search = trim($request->string('q')->toString());

        $orders = Order::query()
            ->with('items')
            ->when($status !== null, fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(fn ($inner) => $inner
                    ->where('number', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%"));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'search' => $search,
            'counts' => Order::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'events', 'governorate']);

        return view('admin.orders.show', ['order' => $order]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
            'note' => ['nullable', 'string', 'max:180'],
        ], ['status.required' => 'اختار الحالة الجديدة.']);

        $next = OrderStatus::from($validated['status']);

        if (! $order->canTransitionTo($next)) {
            return back()->withErrors([
                'status' => 'مينفعش تنقل الأوردر من «'.$order->status->label().'» لـ«'.$next->label().'».',
            ]);
        }

        DB::transaction(function () use ($order, $next, $validated, $request): void {
            $previous = $order->status;

            $order->status = $next;
            $order->confirmed_at = $next === OrderStatus::Confirmed ? now() : $order->confirmed_at;
            $order->delivered_at = $next === OrderStatus::Delivered ? now() : $order->delivered_at;
            $order->cancelled_at = $next === OrderStatus::Cancelled ? now() : $order->cancelled_at;
            $order->save();

            if ($next->restoresStock()) {
                foreach ($order->items as $item) {
                    $variant = $item->variant;

                    if ($variant === null) {
                        continue;
                    }

                    $variant->increment('stock', $item->quantity);

                    StockMovement::create([
                        'product_variant_id' => $variant->id,
                        'order_id' => $order->id,
                        'delta' => $item->quantity,
                        'reason' => StockMovementReason::OrderCancelled,
                        'note' => 'إلغاء أوردر '.$order->number,
                        'user_id' => $request->user()?->id,
                    ]);
                }
            }

            OrderEvent::create([
                'order_id' => $order->id,
                'from_status' => $previous,
                'to_status' => $next,
                'note' => $validated['note'] ?? null,
                'created_by' => 'admin:'.$request->user()?->id,
            ]);
        });

        return back()->with('status', 'الأوردر بقى «'.$next->label().'».');
    }

    public function updatePayment(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
            'payment_reference' => ['nullable', 'string', 'max:60'],
        ]);

        $order->forceFill([
            'payment_status' => PaymentStatus::from($validated['payment_status']),
            'payment_reference' => $validated['payment_reference'] ?? $order->payment_reference,
        ])->save();

        OrderEvent::create([
            'order_id' => $order->id,
            'from_status' => $order->status,
            'to_status' => $order->status,
            'note' => 'تحديث حالة الدفع: '.$order->payment_status->label(),
            'created_by' => 'admin:'.$request->user()?->id,
        ]);

        return back()->with('status', 'تم تحديث حالة الدفع.');
    }
}
