<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\Coupon;
use App\Models\Governorate;
use App\Support\Money;

/**
 * The single place where an order's money is calculated, so the checkout
 * preview and the stored order can never disagree.
 */
class OrderPricing
{
    public function __construct(private readonly ShippingCalculator $shipping) {}

    public function calculate(
        Money $subtotal,
        ?Governorate $governorate,
        PaymentMethod $method,
        ?Coupon $coupon = null,
    ): OrderTotals {
        $discount = $coupon?->discountFor($subtotal) ?? Money::zero();
        $shipping = $this->shipping->quote($governorate, $subtotal);
        $codFee = $method === PaymentMethod::Cod
            ? $this->shipping->codFee($governorate)
            : Money::zero();

        $total = $subtotal->minus($discount)->plus($shipping)->plus($codFee);

        return new OrderTotals(
            subtotal: $subtotal,
            discount: $discount,
            shipping: $shipping,
            codFee: $codFee,
            total: $total,
        );
    }
}
