<?php

declare(strict_types=1);

namespace App\Http\Controllers\Storefront;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\AddToCartRequest;
use App\Models\Coupon;
use App\Models\ProductVariant;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\OrderPricing;
use Illuminate\Contracts\Session\Session;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    private const string COUPON_KEY = 'cart.coupon';

    public function __construct(
        private readonly Cart $cart,
        private readonly OrderPricing $pricing,
        private readonly Session $session,
    ) {}

    public function index(): View
    {
        $coupon = $this->coupon();
        $subtotal = $this->cart->subtotal();
        $totals = $this->pricing->calculate($subtotal, null, PaymentMethod::Cod, $coupon);

        return view('cart.index', [
            'lines' => $this->cart->lines(),
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'discount' => $totals->discount,
            'total' => $totals->total,
        ]);
    }

    public function store(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        $variant = ProductVariant::query()->with('product')->findOrFail($request->integer('variant_id'));

        $this->cart->add($variant, $request->integer('quantity'));

        $message = sprintf('اتضافت %s (%s) للسلة ✅', $variant->product->name, $variant->label());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'count' => $this->cart->count(),
                'subtotal' => $this->cart->subtotal()->format(),
            ]);
        }

        return redirect()->route('cart.index')->with('status', $message);
    }

    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:10'],
        ]);

        $this->cart->update($variant, (int) $validated['quantity']);

        return redirect()->route('cart.index')->with('status', 'تم تحديث السلة.');
    }

    public function destroy(ProductVariant $variant): RedirectResponse
    {
        $this->cart->remove($variant->id);

        return redirect()->route('cart.index')->with('status', 'تم شيل القطعة من السلة.');
    }

    public function applyCoupon(Request $request, CheckoutService $checkout): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:32']]);

        $coupon = $checkout->resolveCoupon($request->string('code')->toString(), $this->cart->subtotal());

        if ($coupon === null) {
            throw ValidationException::withMessages(['code' => 'اكتب كود الخصم.']);
        }

        $this->session->put(self::COUPON_KEY, $coupon->code);

        return redirect()->route('cart.index')->with('status', 'تم تطبيق كود '.$coupon->code.'.');
    }

    public function removeCoupon(): RedirectResponse
    {
        $this->session->forget(self::COUPON_KEY);

        return redirect()->route('cart.index')->with('status', 'تم شيل كود الخصم.');
    }

    private function coupon(): ?Coupon
    {
        $code = $this->session->get(self::COUPON_KEY);

        if (blank($code)) {
            return null;
        }

        $coupon = Coupon::query()->where('code', $code)->first();

        if ($coupon === null || ! $coupon->isUsableAt(now())) {
            $this->session->forget(self::COUPON_KEY);

            return null;
        }

        return $coupon;
    }
}
