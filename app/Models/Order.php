<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Support\Money;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'number', 'status', 'payment_method', 'payment_status', 'payment_reference',
        'customer_name', 'customer_phone', 'governorate_id', 'governorate_name',
        'city', 'address', 'notes',
        'subtotal_minor', 'discount_minor', 'shipping_minor', 'cod_fee_minor', 'total_minor',
        'coupon_code', 'delivery_days', 'confirmed_at', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal_minor' => MoneyCast::class,
            'discount_minor' => MoneyCast::class,
            'shipping_minor' => MoneyCast::class,
            'cod_fee_minor' => MoneyCast::class,
            'total_minor' => MoneyCast::class,
            'delivery_days' => 'integer',
            'confirmed_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /** @return HasMany<OrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** @return HasMany<OrderEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(OrderEvent::class)->latest('id');
    }

    /** @return BelongsTo<Governorate, $this> */
    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function subtotal(): Money
    {
        return $this->subtotal_minor ?? Money::zero();
    }

    public function discount(): Money
    {
        return $this->discount_minor ?? Money::zero();
    }

    public function shipping(): Money
    {
        return $this->shipping_minor ?? Money::zero();
    }

    public function codFee(): Money
    {
        return $this->cod_fee_minor ?? Money::zero();
    }

    public function total(): Money
    {
        return $this->total_minor ?? Money::zero();
    }

    public function itemsCount(): int
    {
        return (int) $this->items->sum('quantity');
    }

    public function isCashOnDelivery(): bool
    {
        return $this->payment_method === PaymentMethod::Cod;
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    public function estimatedDelivery(): ?Carbon
    {
        if ($this->status === OrderStatus::Delivered || $this->status === OrderStatus::Cancelled) {
            return null;
        }

        return $this->created_at?->copy()->addDays(max(1, (int) $this->delivery_days));
    }

    public function canTransitionTo(OrderStatus $next): bool
    {
        return $this->status->canTransitionTo($next);
    }

    public function trackUrl(): string
    {
        return route('orders.track.show', ['number' => $this->number]);
    }

    /**
     * The full address in one line, used in the admin and in WhatsApp messages.
     */
    public function fullAddress(): string
    {
        return collect([$this->address, $this->city, $this->governorate_name])
            ->filter()
            ->implode('، ');
    }

    /**
     * The order as a WhatsApp message the customer can send the shop.
     */
    public function whatsappSummary(): string
    {
        $lines = [
            'أوردر رقم '.$this->number,
            '',
            ...$this->items->map(fn (OrderItem $item): string => sprintf(
                '• %s (%s) × %d — %s',
                $item->product_name,
                $item->variant_label,
                $item->quantity,
                $item->line_total_minor?->format() ?? '',
            )),
            '',
            'الإجمالي: '.$this->total()->format(),
            'الدفع: '.$this->payment_method->label(),
        ];

        return implode("\n", $lines);
    }

    /** @param Builder<Order> $query */
    public function scopeStatus(Builder $query, OrderStatus $status): void
    {
        $query->where('status', $status);
    }

    /** @param Builder<Order> $query */
    public function scopeToday(Builder $query): void
    {
        $query->whereDate('created_at', today());
    }

    /**
     * Revenue counts everything that was not cancelled.
     *
     * @param  Collection<int, Order>  $orders
     */
    public static function revenueOf(Collection $orders): Money
    {
        return $orders
            ->reject(fn (Order $order): bool => $order->status === OrderStatus::Cancelled)
            ->reduce(
                fn (Money $carry, Order $order): Money => $carry->plus($order->total()),
                Money::zero(),
            );
    }
}
