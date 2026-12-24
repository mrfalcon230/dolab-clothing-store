<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderEvent;
use App\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;

/**
 * Sandbox only: pretends the provider confirmed the payment so the demo can be
 * walked end to end. Disabled the moment PAYMENT_SANDBOX=false.
 */
class SandboxPaymentController extends Controller
{
    public function __invoke(Order $order, PaymentManager $payments): RedirectResponse
    {
        abort_unless((bool) config('payments.sandbox'), 404);

        $gateway = $payments->driver($order->payment_method);
        abort_unless($gateway->supportsCallbacks(), 404);

        if ($order->isPaid()) {
            return back()->with('status', 'الأوردر مدفوع بالفعل.');
        }

        $order->forceFill([
            'payment_status' => PaymentStatus::Paid,
            'payment_reference' => $order->payment_reference ?? 'SANDBOX-'.$order->number,
        ])->save();

        OrderEvent::create([
            'order_id' => $order->id,
            'from_status' => $order->status,
            'to_status' => $order->status,
            'note' => 'محاكاة دفع ناجح (sandbox)',
            'created_by' => 'sandbox',
        ]);

        return back()->with('status', 'تمت محاكاة الدفع. الأوردر بقى «مدفوع» في وضع الساندبوكس.');
    }
}
