<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\ProductVariant;
use App\Support\Money;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * A session backed cart that never trusts its own contents.
 *
 * Only variant ids and quantities are stored; every read re-hydrates the
 * catalogue so prices, stock and availability are always current.
 */
class Cart
{
    private const string KEY = 'cart.items';

    /** @var Collection<int, CartLine>|null */
    private ?Collection $resolved = null;

    public function __construct(private readonly Session $session) {}

    /** @return Collection<int, CartLine> */
    public function lines(): Collection
    {
        return $this->resolved ??= $this->resolve();
    }

    /** @return array<int, int> */
    public function raw(): array
    {
        /** @var array<int|string, int|string> $items */
        $items = $this->session->get(self::KEY, []);

        $clean = [];
        foreach ($items as $variantId => $quantity) {
            $variantId = (int) $variantId;
            $quantity = (int) $quantity;
            if ($variantId > 0 && $quantity > 0) {
                $clean[$variantId] = $quantity;
            }
        }

        return $clean;
    }

    public function add(ProductVariant $variant, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $items = $this->raw();
        $current = $items[$variant->id] ?? 0;
        $wanted = $current + $quantity;

        if (! $variant->product?->is_active) {
            throw ValidationException::withMessages(['quantity' => 'المنتج ده مش متاح للبيع حاليًا.']);
        }

        if ($variant->stock <= 0) {
            throw ValidationException::withMessages([
                'quantity' => 'المقاس واللون دول خلصوا من المخزون.',
            ]);
        }

        if ($wanted > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => sprintf(
                    'المتاح من %s هو %d قطعة بس.',
                    $variant->label(),
                    $variant->stock,
                ),
            ]);
        }

        $items[$variant->id] = $wanted;
        $this->put($items);
    }

    public function update(ProductVariant $variant, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$variant->id]);
            $this->put($items);

            return;
        }

        if ($quantity > $variant->stock) {
            throw ValidationException::withMessages([
                'quantity' => sprintf('المتاح من %s هو %d قطعة بس.', $variant->label(), $variant->stock),
            ]);
        }

        $items[$variant->id] = min($quantity, 10);
        $this->put($items);
    }

    public function remove(int $variantId): void
    {
        $items = $this->raw();
        unset($items[$variantId]);
        $this->put($items);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
        $this->resolved = null;
    }

    public function isEmpty(): bool
    {
        return $this->lines()->isEmpty();
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    public function subtotal(): Money
    {
        return $this->lines()->reduce(
            fn (Money $carry, CartLine $line): Money => $carry->plus($line->lineTotal()),
            Money::zero(),
        );
    }

    public function hasUnavailableLines(): bool
    {
        return $this->lines()->contains(fn (CartLine $line): bool => ! $line->isAvailable());
    }

    /**
     * @param  array<int, int>  $items
     */
    private function put(array $items): void
    {
        $this->session->put(self::KEY, $items);
        $this->resolved = null;
    }

    /** @return Collection<int, CartLine> */
    private function resolve(): Collection
    {
        $items = $this->raw();

        if ($items === []) {
            return collect();
        }

        $variants = ProductVariant::query()
            ->with(['product.category', 'size', 'color'])
            ->whereIn('id', array_keys($items))
            ->get();

        return $variants
            ->filter(fn (ProductVariant $variant): bool => $variant->product !== null)
            ->map(fn (ProductVariant $variant): CartLine => new CartLine(
                variant: $variant,
                product: $variant->product,
                quantity: (int) $items[$variant->id],
            ))
            ->values();
    }
}
