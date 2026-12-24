<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_id', 'product_variant_id',
        'product_name', 'product_slug', 'size_name', 'color_name', 'color_hex', 'sku',
        'unit_price_minor', 'quantity', 'line_total_minor', 'image',
    ];

    protected function casts(): array
    {
        return [
            'unit_price_minor' => MoneyCast::class,
            'line_total_minor' => MoneyCast::class,
            'quantity' => 'integer',
        ];
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return BelongsTo<ProductVariant, $this> */
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function unitPrice(): Money
    {
        return $this->unit_price_minor ?? Money::zero();
    }

    public function lineTotal(): Money
    {
        return $this->line_total_minor ?? Money::zero();
    }

    public function getVariantLabelAttribute(): string
    {
        return trim(($this->size_name ?? '').' / '.($this->color_name ?? ''), ' /');
    }
}
