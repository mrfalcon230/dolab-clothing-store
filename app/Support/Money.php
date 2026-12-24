<?php

declare(strict_types=1);

namespace App\Support;

use JsonSerializable;
use Stringable;

/**
 * An immutable amount of money held in minor units (piasters).
 *
 * Prices are stored and calculated as integers so that no rounding error can
 * creep into a cart total. Formatting happens only at the edge.
 */
final readonly class Money implements JsonSerializable, Stringable
{
    public const int SUBUNITS_PER_UNIT = 100;

    private function __construct(public int $minor) {}

    public static function fromMinor(int|float $minor): self
    {
        return new self((int) round($minor));
    }

    public static function fromEgp(int|float $egp): self
    {
        return new self((int) round($egp * self::SUBUNITS_PER_UNIT));
    }

    public static function zero(): self
    {
        return new self(0);
    }

    public function plus(self $other): self
    {
        return new self($this->minor + $other->minor);
    }

    public function minus(self $other): self
    {
        return new self($this->minor - $other->minor);
    }

    public function times(int|float $factor): self
    {
        return new self((int) round($this->minor * $factor));
    }

    public function percentOf(int $percent): self
    {
        return new self((int) round($this->minor * $percent / 100));
    }

    public function isZero(): bool
    {
        return $this->minor === 0;
    }

    public function isPositive(): bool
    {
        return $this->minor > 0;
    }

    public function greaterThan(self $other): bool
    {
        return $this->minor > $other->minor;
    }

    public function lessThan(self $other): bool
    {
        return $this->minor < $other->minor;
    }

    public function equals(self $other): bool
    {
        return $this->minor === $other->minor;
    }

    public function toEgp(): float
    {
        return $this->minor / self::SUBUNITS_PER_UNIT;
    }

    /**
     * Human readable price, e.g. "1,250 ج.م".
     */
    public function format(): string
    {
        return $this->formatNumber().' ج.م';
    }

    public function formatNumber(): string
    {
        $egp = $this->toEgp();
        $decimals = fmod($egp, 1.0) === 0.0 ? 0 : 2;

        return number_format($egp, $decimals);
    }

    public function jsonSerialize(): array
    {
        return ['minor' => $this->minor, 'formatted' => $this->format()];
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
