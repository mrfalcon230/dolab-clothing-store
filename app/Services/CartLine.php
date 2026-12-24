<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\Money;

/**
 * One row of the cart: a concrete size x color variant, its quantity and price.
 */
final readonly class CartLine
{
    public function __construct(
        public ProductVariant $variant,
        public Product $product,
        public int $quantity,
    ) {}

    public function unitPrice(): Money
    {
        return $this->product->price();
    }

    public function lineTotal(): Money
    {
        return $this->unitPrice()->times($this->quantity);
    }

    public function variantLabel(): string
    {
        return $this->variant->label();
    }

    public function image(): string
    {
        return $this->product->primaryImage();
    }

    public function availableStock(): int
    {
        return max(0, $this->variant->stock);
    }

    public function isAvailable(): bool
    {
        return $this->variant->exists
            && $this->variant->stock >= $this->quantity
            && $this->product->is_active;
    }

    public function maxQuantity(): int
    {
        return min(10, $this->availableStock());
    }
}
