<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case AwaitingVerification = 'awaiting_verification';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'في انتظار الدفع',
            self::AwaitingVerification => 'في انتظار تأكيد التحويل',
            self::Paid => 'مدفوع',
            self::Failed => 'فشل الدفع',
            self::Refunded => 'مسترد',
        };
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-900 ring-amber-200',
            self::AwaitingVerification => 'bg-sky-100 text-sky-900 ring-sky-200',
            self::Paid => 'bg-emerald-100 text-emerald-900 ring-emerald-200',
            self::Failed => 'bg-rose-100 text-rose-900 ring-rose-200',
            self::Refunded => 'bg-neutral-200 text-neutral-800 ring-neutral-300',
        };
    }
}
