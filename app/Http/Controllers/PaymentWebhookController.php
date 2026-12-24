<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderEvent;
use App\Payments\PaymentManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

/**
 * Receives payment notifications from a provider.
 *
 * The signature is verified before the payload is trusted; an unsigned or
 * badly signed request is rejected with 401 and changes nothing.
 */
class PaymentWebhookController extends Controller
{
    public function __invoke(Request $request, string $gateway, PaymentManager $payments): JsonResponse
    {
        try {
            $driver = $payments->driver($gateway);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        if (! $driver->supportsCallbacks()) {
            abort(404);
        }

        if (! $driver->verifyCallback($request)) {
            return response()->json(['status' => 'invalid signature'], 401);
        }

        $number = (string) $request->json('merchantRefNumber', '');
        $order = Order::query()->where('number', $number)->first();

        if ($order === null) {
            return response()->json(['status' => 'unknown order'], 404);
        }

        $result = $driver->callbackResult($request, $order);

        $order->forceFill([
            'payment_status' => $result->status,
            'payment_reference' => $result->reference ?? $order->payment_reference,
        ])->save();

        OrderEvent::create([
            'order_id' => $order->id,
            'from_status' => $order->status,
            'to_status' => $order->status,
            'note' => $result->message ?? ('تحديث دفع من '.$driver->label()),
            'created_by' => 'webhook:'.$driver->key(),
        ]);

        return response()->json(['status' => 'ok']);
    }
}
