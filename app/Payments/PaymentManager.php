<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentMethod;
use App\Payments\Contracts\PaymentGateway;
use InvalidArgumentException;

/**
 * Resolves a payment method to its driver.
 */
class PaymentManager
{
    /**
     * @param  array<string, PaymentGateway>  $gateways
     */
    public function __construct(private readonly array $gateways) {}

    public function driver(PaymentMethod|string $method): PaymentGateway
    {
        $key = $method instanceof PaymentMethod ? $method->value : $method;

        if (! isset($this->gateways[$key])) {
            throw new InvalidArgumentException("No payment gateway registered for [{$key}].");
        }

        return $this->gateways[$key];
    }

    /**
     * The gateways enabled in config, in checkout order.
     *
     * @return array<int, PaymentGateway>
     */
    public function available(): array
    {
        return array_values(array_filter(
            $this->gateways,
            static fn (PaymentGateway $gateway): bool => (bool) config("payments.gateways.{$gateway->key()}.enabled", false),
        ));
    }

    /**
     * @return array<string, PaymentGateway>
     */
    public function all(): array
    {
        return $this->gateways;
    }
}
