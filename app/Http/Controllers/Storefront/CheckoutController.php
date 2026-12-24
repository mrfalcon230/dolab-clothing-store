<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\CheckoutRequest;
use App\Models\Coupon;
use App\Models\Governorate;
use App\Models\Order;
use App\Payments\PaymentManager;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\OrderPricing;
use Illuminate\Contracts\Session\Session;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly Cart $cart,
        private readonly OrderPricing $pricing,
        private readonly PaymentManager $payments,
        private readonly Session $session,
    ) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'السلة فاضية. ضيف قطعة الأول.');
        }

        $governorates = Governorate::query()->active()->ordered()->get();
        $coupon = $this->coupon();
        $subtotal = $this->cart->subtotal();
        $method = PaymentMethod::Cod;
        $governorate = $governorates->first();

        $totals = $this->pricing->calculate($subtotal, $governorate, $method, $coupon);

        return view('checkout.index', [
            'lines' => $this->cart->lines(),
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'totals' => $totals,
            'governorates' => $governorates,
            'gateways' => $this->payments->available(),
            'defaultGovernorate' => $governorate,
            'defaultMethod' => $method,
        ]);
    }

    public function quote(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'governorate_id' => ['required', 'integer', 'exists:governorates,id'],
            'payment_method' => ['nullable', 'string', 'in:cod,instapay,fawry'],
        ]);

        $governorate = Governorate::query()->active()->findOrFail($validated['governorate_id']);
        $method = PaymentMethod::tryFrom((string) ($validated['payment_method'] ?? 'cod')) ?? PaymentMethod::Cod;

        $totals = $this->pricing->calculate($this->cart->subtotal(), $governorate, $method, $this->coupon());

        return response()->json([
            'subtotal' => $totals->subtotal->format(),
            'discount' => $totals->discount->format(),
            'shipping' => $totals->shipping->format(),
            'cod_fee' => $totals->codFee->format(),
            'total' => $totals->total->format(),
            'total_minor' => $totals->total->minor,
            'delivery_days' => $governorate->delivery_days,
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkout): RedirectResponse
    {
        $data = $request->validated();

        // A coupon applied on the cart page lives in the session; the checkout
        // form does not carry it again, so it is merged in here.
        $data['coupon_code'] ??= $this->session->get('cart.coupon');
        $data['payment_method'] = $request->string('payment_method')->toString();

        $order = $checkout->place($data);

        $this->session->forget('cart.coupon');

        return redirect()
            ->route('orders.show', $order)
            ->with('order_placed', true);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'events']);

        return view('orders.show', [
            'order' => $order,
            'gateway' => $this->payments->driver($order->payment_method),
            'justPlaced' => (bool) session('order_placed'),
        ]);
    }

    private function coupon(): ?Coupon
    {
        $code = $this->session->get('cart.coupon');

        if (blank($code)) {
            return null;
        }

        $coupon = Coupon::query()->where('code', $code)->first();

        return $coupon?->isUsableAt(now()) ? $coupon : null;
    }
}
