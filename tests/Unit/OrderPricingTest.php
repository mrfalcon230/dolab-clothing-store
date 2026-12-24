<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\CouponType;
use App\Enums\PaymentMethod;
use App\Models\Coupon;
use App\Models\Governorate;
use App\Services\OrderPricing;
use App\Services\ShippingCalculator;
use App\Support\Money;
use Tests\TestCase;

class OrderPricingTest extends TestCase
{
    private function pricing(int $freeShippingFromEgp = 1500): OrderPricing
    {
        config(['store.free_shipping_threshold_minor' => Money::fromEgp($freeShippingFromEgp)->minor]);

        return new OrderPricing(new ShippingCalculator);
    }

    private function governorate(int $shipping = 45, int $cod = 10): Governorate
    {
        return new Governorate([
            'name' => 'القاهرة',
            'shipping_minor' => Money::fromEgp($shipping),
            'cod_fee_minor' => Money::fromEgp($cod),
        ]);
    }

    public function test_cash_on_delivery_adds_shipping_and_the_collection_fee(): void
    {
        $totals = $this->pricing()->calculate(
            Money::fromEgp(400),
            $this->governorate(45, 10),
            PaymentMethod::Cod,
        );

        $this->assertSame(40000, $totals->subtotal->minor);
        $this->assertSame(4500, $totals->shipping->minor);
        $this->assertSame(1000, $totals->codFee->minor);
        $this->assertSame(45500, $totals->total->minor);
    }

    public function test_online_payment_does_not_pay_the_collection_fee(): void
    {
        $totals = $this->pricing()->calculate(
            Money::fromEgp(400),
            $this->governorate(45, 10),
            PaymentMethod::Fawry,
        );

        $this->assertSame(0, $totals->codFee->minor);
        $this->assertSame(44500, $totals->total->minor);
    }

    public function test_free_shipping_kicks_in_at_the_threshold(): void
    {
        $below = $this->pricing()->calculate(Money::fromEgp(1499), $this->governorate(), PaymentMethod::Fawry);
        $atThreshold = $this->pricing()->calculate(Money::fromEgp(1500), $this->governorate(), PaymentMethod::Fawry);

        $this->assertSame(4500, $below->shipping->minor);
        $this->assertSame(0, $atThreshold->shipping->minor);
    }

    public function test_a_percentage_coupon_applies_to_the_subtotal_only(): void
    {
        $coupon = new Coupon([
            'code' => 'WELCOME10',
            'type' => CouponType::Percent,
            'value' => 10,
            'min_subtotal_minor' => Money::fromEgp(500),
        ]);

        $totals = $this->pricing()->calculate(
            Money::fromEgp(1000),
            $this->governorate(45, 0),
            PaymentMethod::Fawry,
            $coupon,
        );

        $this->assertSame(10000, $totals->discount->minor);
        $this->assertSame(94500, $totals->total->minor);
    }

    public function test_a_fixed_coupon_never_makes_an_order_negative(): void
    {
        $coupon = new Coupon([
            'code' => 'BIG',
            'type' => CouponType::Fixed,
            'value' => 100000,
        ]);

        $totals = $this->pricing()->calculate(
            Money::fromEgp(300),
            $this->governorate(0, 0),
            PaymentMethod::Fawry,
            $coupon,
        );

        $this->assertSame(30000, $totals->discount->minor);
        $this->assertSame(0, $totals->total->minor);
    }

    public function test_a_coupon_below_its_minimum_is_not_applied(): void
    {
        $coupon = new Coupon([
            'code' => 'MIN500',
            'type' => CouponType::Percent,
            'value' => 10,
            'min_subtotal_minor' => Money::fromEgp(500),
        ]);

        $this->assertFalse($coupon->meetsMinimum(Money::fromEgp(499)));
        $this->assertTrue($coupon->meetsMinimum(Money::fromEgp(500)));
    }
}
