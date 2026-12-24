<?php

declare(strict_types=1);

namespace App\Payments\Contracts;

use App\Models\Order;
use App\Payments\PaymentResult;
use Illuminate\Http\Request;

/**
 * Every payment method implements this contract, so the checkout, the order
 * page and the admin never branch on a concrete provider.
 */
interface PaymentGateway
{
    /** Stable key stored on the order (cod, instapay, fawry). */
    public function key(): string;

    public function label(): string;

    public function description(): string;

    public function icon(): string;

    /** Whether the customer needs to do something before the order ships. */
    public function isOnline(): bool;

    /**
     * Ask the gateway to start a payment for the order.
     */
    public function charge(Order $order): PaymentResult;

    /**
     * The lines shown to the customer on the confirmation page, e.g. a Fawry
     * reference code or the InstaPay handle to transfer to.
     *
     * @return array<int, array{label: string, value: string}>
     */
    public function instructions(Order $order): array;

    /** Whether this gateway can receive asynchronous payment notifications. */
    public function supportsCallbacks(): bool;

    /** Verify the signature of an incoming callback. */
    public function verifyCallback(Request $request): bool;

    /** Read the payment status out of a verified callback. */
    public function callbackResult(Request $request, Order $order): PaymentResult;
}
