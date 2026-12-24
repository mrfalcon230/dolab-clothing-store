<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_round_trips_between_pounds_and_minor_units(): void
    {
        $this->assertSame(45000, Money::fromEgp(450)->minor);
        $this->assertSame(450.0, Money::fromEgp(450)->toEgp());
        $this->assertSame(45.99, Money::fromEgp(45.99)->toEgp());
        $this->assertSame(1234, Money::fromMinor(1234)->minor);
    }

    public function test_arithmetic_never_loses_a_piaster(): void
    {
        $price = Money::fromEgp(449.99);
        $three = $price->times(3);

        $this->assertSame(134997, $three->minor);
        $this->assertSame(44999, $three->minus(Money::fromEgp(899.98))->minor);
        $this->assertSame(89996, $price->plus(Money::fromMinor(44997))->minor);
    }

    public function test_percentages_round_to_the_nearest_piaster(): void
    {
        $this->assertSame(4500, Money::fromEgp(450)->percentOf(10)->minor);
        $this->assertSame(3333, Money::fromEgp(333.33)->percentOf(10)->minor);
    }

    public function test_it_formats_like_an_egyptian_price(): void
    {
        $this->assertSame('1,250 ج.م', Money::fromEgp(1250)->format());
        $this->assertSame('45.50 ج.م', Money::fromEgp(45.5)->format());
        $this->assertSame('0 ج.م', Money::zero()->format());
    }

    public function test_comparisons(): void
    {
        $this->assertTrue(Money::fromEgp(10)->greaterThan(Money::fromEgp(9)));
        $this->assertTrue(Money::fromEgp(9)->lessThan(Money::fromEgp(10)));
        $this->assertTrue(Money::fromEgp(10)->equals(Money::fromMinor(1000)));
        $this->assertTrue(Money::zero()->isZero());
        $this->assertFalse(Money::zero()->isPositive());
    }
}
