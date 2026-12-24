<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Carbon;

/**
 * Order numbers look like DLB-2612-7K4M: short enough to read over the phone,
 * random enough that guessing somebody else's order is not practical.
 */
class OrderNumberGenerator
{
    private const string ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public function generate(?Carbon $at = null): string
    {
        $at ??= now();

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $candidate = sprintf('DLB-%s-%s', $at->format('ym'), $this->randomChunk(4));

            if (! Order::query()->where('number', $candidate)->exists()) {
                return $candidate;
            }
        }

        return sprintf('DLB-%s-%s', $at->format('ymd'), $this->randomChunk(6));
    }

    private function randomChunk(int $length): string
    {
        $max = strlen(self::ALPHABET) - 1;
        $chunk = '';

        for ($i = 0; $i < $length; $i++) {
            $chunk .= self::ALPHABET[random_int(0, $max)];
        }

        return $chunk;
    }
}
