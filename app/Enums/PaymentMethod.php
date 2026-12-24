<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case Cod = 'cod';
    case InstaPay = 'instapay';
    case Fawry = 'fawry';

    public function label(): string
    {
        return match ($this) {
            self::Cod => 'دفع عند الاستلام',
            self::InstaPay => 'إنستاباي',
            self::Fawry => 'فوري',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Cod => 'تدفع كاش للمندوب لما الأوردر يوصلك.',
            self::InstaPay => 'تحوّل على رقم إنستاباي بتاعنا وتبعتلنا رقم العملية.',
            self::Fawry => 'بنطلّعلك كود دفع تدفعه من أي منفذ فوري.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Cod => 'banknotes',
            self::InstaPay => 'device-phone-mobile',
            self::Fawry => 'qr-code',
        };
    }

    public function isOnline(): bool
    {
        return $this !== self::Cod;
    }
}
