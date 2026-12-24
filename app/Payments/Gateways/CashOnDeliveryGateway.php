<?php

declare(strict_types=1);

namespace App\Payments\Gateways;

use App\Models\Order;
use App\Payments\Contracts\PaymentGateway;
use App\Payments\PaymentResult;
use Illuminate\Http\Request;

/**
 * Cash on delivery: nothing is charged now. The courier collects the total
 * (plus the governorate's collection fee) at the door.
 */
class CashOnDeliveryGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'cod';
    }

    public function label(): string
    {
        return 'دفع عند الاستلام';
    }

    public function description(): string
    {
        return 'تدفع كاش للمندوب لما الأوردر يوصلك.';
    }

    public function icon(): string
    {
        return 'banknotes';
    }

    public function isOnline(): bool
    {
        return false;
    }

    public function charge(Order $order): PaymentResult
    {
        return PaymentResult::pending(null, 'الدفع عند الاستلام.');
    }

    public function instructions(Order $order): array
    {
        return [
            ['label' => 'المبلغ المطلوب عند الاستلام', 'value' => $order->total()->format()],
        ];
    }

    public function supportsCallbacks(): bool
    {
        return false;
    }

    public function verifyCallback(Request $request): bool
    {
        return false;
    }

    public function callbackResult(Request $request, Order $order): PaymentResult
    {
        return PaymentResult::failed('الدفع عند الاستلام مابيستخدمش callbacks.');
    }
}
