<?php

declare(strict_types=1);

namespace App\Services;

use App\Support\Money;

final readonly class OrderTotals
{
    public function __construct(
        public Money $subtotal,
        public Money $discount,
        public Money $shipping,
        public Money $codFee,
        public Money $total,
    ) {}
}
