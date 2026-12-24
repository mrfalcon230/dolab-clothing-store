<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Processing = 'processing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'قيد المراجعة',
            self::Confirmed => 'تم التأكيد',
            self::Processing => 'قيد التجهيز',
            self::Shipped => 'تم الشحن',
            self::Delivered => 'تم التسليم',
            self::Cancelled => 'ملغي',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Pending => 'استلمنا الأوردر وبنتأكد من التفاصيل.',
            self::Confirmed => 'الأوردر اتأكد وجاي في الطريق للتجهيز.',
            self::Processing => 'بنحضّر القطع وبنغلّفها.',
            self::Shipped => 'الأوردر مع شركة الشحن.',
            self::Delivered => 'وصل الأوردر. لو فيه أي مشكلة كلّمنا على واتساب.',
            self::Cancelled => 'الأوردر اتلغى والقطع رجعت للمخزون.',
        };
    }

    /**
     * The statuses an order in this state is allowed to move to.
     *
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Pending => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::Processing, self::Cancelled],
            self::Processing => [self::Shipped, self::Cancelled],
            self::Shipped => [self::Delivered, self::Cancelled],
            self::Delivered => [],
            self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return $this->allowedTransitions() === [];
    }

    public function restoresStock(): bool
    {
        return $this === self::Cancelled;
    }

    /**
     * Tailwind classes for a status pill.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-900 ring-amber-200',
            self::Confirmed => 'bg-sky-100 text-sky-900 ring-sky-200',
            self::Processing => 'bg-indigo-100 text-indigo-900 ring-indigo-200',
            self::Shipped => 'bg-violet-100 text-violet-900 ring-violet-200',
            self::Delivered => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
            self::Cancelled => 'bg-rose-100 text-rose-900 ring-rose-200',
        };
    }

    /**
     * Ordered steps used to draw the tracking timeline.
     *
     * @return array<int, self>
     */
    public static function timeline(): array
    {
        return [self::Pending, self::Confirmed, self::Processing, self::Shipped, self::Delivered];
    }
}
