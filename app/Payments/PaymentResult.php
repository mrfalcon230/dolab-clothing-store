<?php

declare(strict_types=1);

namespace App\Payments;

use App\Enums\PaymentStatus;

/**
 * What a gateway answers after being asked to charge an order.
 */
final readonly class PaymentResult
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function __construct(
        public PaymentStatus $status,
        public ?string $reference = null,
        public ?string $message = null,
        public array $meta = [],
    ) {}

    public static function pending(?string $reference = null, ?string $message = null): self
    {
        return new self(PaymentStatus::Pending, $reference, $message);
    }

    public static function awaitingVerification(?string $reference = null, ?string $message = null): self
    {
        return new self(PaymentStatus::AwaitingVerification, $reference, $message);
    }

    public static function paid(?string $reference = null, ?string $message = null): self
    {
        return new self(PaymentStatus::Paid, $reference, $message);
    }

    public static function failed(?string $message = null): self
    {
        return new self(PaymentStatus::Failed, null, $message);
    }

    public function isFailed(): bool
    {
        return $this->status === PaymentStatus::Failed;
    }
}
