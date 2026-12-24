<?php

declare(strict_types=1);

namespace App\Enums;

enum StockMovementReason: string
{
    case OrderPlaced = 'order_placed';
    case OrderCancelled = 'order_cancelled';
    case Restock = 'restock';
    case ManualAdjustment = 'manual_adjustment';
    case Seed = 'seed';

    public function label(): string
    {
        return match ($this) {
            self::OrderPlaced => 'بيع',
            self::OrderCancelled => 'إلغاء أوردر',
            self::Restock => 'توريد',
            self::ManualAdjustment => 'تعديل يدوي',
            self::Seed => 'بيانات تجريبية',
        };
    }
}
