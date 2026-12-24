<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Governorate extends Model
{
    protected $fillable = ['name', 'slug', 'shipping_minor', 'cod_fee_minor', 'delivery_days', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return [
            'shipping_minor' => MoneyCast::class,
            'cod_fee_minor' => MoneyCast::class,
            'delivery_days' => 'integer',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $governorate): void {
            if (blank($governorate->slug)) {
                $governorate->slug = Str::slug($governorate->name);
            }
        });
    }

    /** @return HasMany<Order, $this> */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function shipping(): Money
    {
        return $this->shipping_minor ?? Money::zero();
    }

    public function codFee(): Money
    {
        return $this->cod_fee_minor ?? Money::zero();
    }

    /** @param Builder<Governorate> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** @param Builder<Governorate> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }
}
