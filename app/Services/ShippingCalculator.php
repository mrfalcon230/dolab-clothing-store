<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Governorate;
use App\Support\Money;

class ShippingCalculator
{
    public function threshold(): Money
    {
        return Money::fromMinor((int) config('store.free_shipping_threshold_minor', 0));
    }

    public function qualifiesForFreeShipping(Money $subtotal): bool
    {
        $threshold = $this->threshold();

        return $threshold->isPositive() && ! $subtotal->lessThan($threshold);
    }

    /**
     * Shipping for a governorate, with the store-wide free shipping threshold applied.
     */
    public function quote(?Governorate $governorate, Money $subtotal): Money
    {
        if ($governorate === null) {
            return Money::zero();
        }

        if ($this->qualifiesForFreeShipping($subtotal)) {
            return Money::zero();
        }

        return $governorate->shipping();
    }

    /**
     * The cash-on-delivery collection fee charged by the courier.
     */
    public function codFee(?Governorate $governorate): Money
    {
        return $governorate?->codFee() ?? Money::zero();
    }

    public function remainingForFreeShipping(Money $subtotal): Money
    {
        $remaining = $this->threshold()->minus($subtotal);

        return $remaining->isPositive() ? $remaining : Money::zero();
    }
}
