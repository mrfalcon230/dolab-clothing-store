<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Enums\CouponType;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    protected $fillable = [
        'code', 'type', 'value', 'min_subtotal_minor', 'max_uses', 'used_count',
        'starts_at', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'type' => CouponType::class,
            'value' => 'integer',
            'min_subtotal_minor' => MoneyCast::class,
            'max_uses' => 'integer',
            'used_count' => 'integer',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /** @param Builder<Coupon> $query */
    public function scopeUsable(Builder $query, Carbon $at): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', $at))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', $at))
            ->where(fn (Builder $q) => $q->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'));
    }

    public function isUsableAt(Carbon $at): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->greaterThan($at)) {
            return false;
        }
        if ($this->expires_at && $this->expires_at->lessThan($at)) {
            return false;
        }

        return $this->max_uses === null || $this->used_count < $this->max_uses;
    }

    public function meetsMinimum(Money $subtotal): bool
    {
        $min = $this->min_subtotal_minor;

        return $min === null || ! $subtotal->lessThan($min);
    }

    public function discountFor(Money $subtotal): Money
    {
        $discount = match ($this->type) {
            CouponType::Percent => $subtotal->percentOf($this->value),
            CouponType::Fixed => Money::fromMinor($this->value),
        };

        // A coupon never makes an order cheaper than zero.
        return $discount->greaterThan($subtotal) ? $subtotal : $discount;
    }

    public function label(): string
    {
        return match ($this->type) {
            CouponType::Percent => $this->value.'% خصم',
            CouponType::Fixed => Money::fromMinor($this->value)->format().' خصم',
        };
    }
}
