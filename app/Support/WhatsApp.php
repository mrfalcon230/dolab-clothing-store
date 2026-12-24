<?php

declare(strict_types=1);

namespace App\Support;

class WhatsApp
{
    /**
     * Build a wa.me link that opens a chat with the shop and a pre-filled message.
     */
    public static function link(string $message): string
    {
        $number = preg_replace('/\D+/', '', (string) config('store.whatsapp')) ?: '';

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }

    public static function supportLink(): string
    {
        return self::link('أهلًا دولاب، عندي سؤال 👋');
    }
}
