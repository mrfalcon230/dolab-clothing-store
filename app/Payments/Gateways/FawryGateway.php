<?php

declare(strict_types=1);

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Payments\Contracts\PaymentGateway;
use App\Payments\PaymentResult;
use App\Support\Money;
use Illuminate\Http\Request;

/**
 * Fawry: the shop issues a payment reference the customer pays at any Fawry
 * outlet. This driver runs in sandbox mode: it issues a locally generated
 * reference instead of calling Fawry's merchant API, and it accepts a signed
 * webhook so the callback path can be exercised end to end.
 *
 * A production adapter implements the same interface on top of
 * https://developer.fawrystaging.com/ with the merchant code and security key.
 */
class FawryGateway implements PaymentGateway
{
    private const string ALPHABET = '0123456789';

    public function key(): string
    {
        return 'fawry';
    }

    public function label(): string
    {
        return 'فوري';
    }

    public function description(): string
    {
        return 'بنطلّعلك كود دفع، تدفعه من أي منفذ فوري أو من تطبيق ميزة.';
    }

    public function icon(): string
    {
        return 'qr-code';
    }

    public function isOnline(): bool
    {
        return true;
    }

    public function charge(Order $order): PaymentResult
    {
        $reference = $this->referenceFor($order);

        return PaymentResult::pending($reference, 'في انتظار الدفع في منفذ فوري.');
    }

    public function instructions(Order $order): array
    {
        $expiresAt = $order->created_at?->copy()->addHours($this->ttlHours());

        return [
            ['label' => 'كود الدفع', 'value' => (string) ($order->payment_reference ?: $this->referenceFor($order))],
            ['label' => 'المبلغ', 'value' => $order->total()->format()],
            ['label' => 'كود التاجر', 'value' => (string) config('payments.gateways.fawry.merchant_code')],
            ['label' => 'الكود صالح حتى', 'value' => $expiresAt?->translatedFormat('j F Y - g:i A') ?? ''],
        ];
    }

    public function supportsCallbacks(): bool
    {
        return true;
    }

    public function verifyCallback(Request $request): bool
    {
        $signature = (string) $request->header('X-Fawry-Signature', '');
        $secret = (string) config('payments.webhook_secret');

        if ($signature === '' || $secret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $request->getContent(), $secret);

        return hash_equals($expected, $signature);
    }

    public function callbackResult(Request $request, Order $order): PaymentResult
    {
        $payload = $request->json()->all();
        $status = strtoupper((string) ($payload['paymentStatus'] ?? ''));
        $amount = Money::fromMinor((int) round(((float) ($payload['paidAmount'] ?? 0)) * Money::SUBUNITS_PER_UNIT));
        $reference = (string) ($payload['fawryRefNumber'] ?? $order->payment_reference);

        if ($status !== 'PAID') {
            return PaymentResult::failed('فوري رجّع حالة '.($status ?: 'غير معروفة').'.');
        }

        if (! $amount->equals($order->total())) {
            return PaymentResult::failed('المبلغ المدفوع مش مطابق لإجمالي الأوردر.');
        }

        return PaymentResult::paid($reference, 'تم الدفع في فوري.');
    }

    /**
     * A stable, order-derived sandbox reference: 8 digits after the Fawry style.
     */
    public function referenceFor(Order $order): string
    {
        $seed = (string) $order->number;
        $digits = '';

        foreach (str_split($seed) as $char) {
            if (ctype_digit($char)) {
                $digits .= $char;
            }
        }

        while (strlen($digits) < 8) {
            $digits .= (string) random_int(0, 9);
        }

        return substr($digits, 0, 8);
    }

    private function ttlHours(): int
    {
        return (int) config('payments.gateways.fawry.reference_ttl_hours', 48);
    }
}
