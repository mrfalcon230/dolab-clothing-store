<?php

declare(strict_types=1);

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Payments\Contracts\PaymentGateway;
use App\Payments\PaymentResult;
use Illuminate\Http\Request;

/**
 * InstaPay: the customer transfers to the shop's InstaPay address and the
 * order waits in "awaiting verification" until someone checks the transfer.
 *
 * The real adapter needs the merchant's InstaPay credentials; here the address
 * comes from config and nothing leaves the application.
 */
class InstaPayGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'instapay';
    }

    public function label(): string
    {
        return 'إنستاباي';
    }

    public function description(): string
    {
        return 'حوّل المبلغ على حساب إنستاباي بتاعنا، وهنأكد الأوردر أول ما التحويل يوصل.';
    }

    public function icon(): string
    {
        return 'device-phone-mobile';
    }

    public function isOnline(): bool
    {
        return true;
    }

    public function charge(Order $order): PaymentResult
    {
        return PaymentResult::awaitingVerification(
            reference: 'IP-'.$order->number,
            message: 'في انتظار تحويل إنستاباي.',
        );
    }

    public function instructions(Order $order): array
    {
        return [
            ['label' => 'حوّل على', 'value' => (string) config('payments.gateways.instapay.handle')],
            ['label' => 'اسم المستلم', 'value' => (string) config('payments.gateways.instapay.account_name')],
            ['label' => 'المبلغ', 'value' => $order->total()->format()],
            ['label' => 'اكتب في الملاحظات', 'value' => $order->number],
        ];
    }

    public function supportsCallbacks(): bool
    {
        return true;
    }

    public function verifyCallback(Request $request): bool
    {
        return false;
    }

    public function callbackResult(Request $request, Order $order): PaymentResult
    {
        return PaymentResult::failed('إنستاباي بيتأكد يدويًا في النسخة الحالية.');
    }
}
