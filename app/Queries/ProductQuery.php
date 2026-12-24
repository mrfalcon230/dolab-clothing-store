<?php

declare(strict_types=1);

namespace App\Queries;

use App\Models\Product;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;

/**
 * Everything the shop page can filter by, in one testable place.
 */
class ProductQuery
{
    /**
     * @param  array{
     *     q?: string|null,
     *     category?: string|null,
     *     sizes?: array<int, string>,
     *     colors?: array<int, string>,
     *     min_price?: string|int|float|null,
     *     max_price?: string|int|float|null,
     *     on_sale?: bool|string|null,
     *     sort?: string|null
     * }  $filters
     * @return Builder<Product>
     */
    public static function apply(array $filters): Builder
    {
        $query = Product::query()->active()->withCatalog();

        if (filled($filters['q'] ?? null)) {
            $term = trim((string) $filters['q']);
            $query->where(function (Builder $inner) use ($term): void {
                $inner->where('name', 'like', "%{$term}%")
                    ->orWhere('tagline', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if (filled($filters['category'] ?? null)) {
            $query->whereHas('category', fn (Builder $category): Builder => $category->where('slug', $filters['category']));
        }

        $sizes = array_filter((array) ($filters['sizes'] ?? []));
        if ($sizes !== []) {
            $query->whereHas('variants', function (Builder $variant) use ($sizes): void {
                $variant->where('stock', '>', 0)
                    ->whereHas('size', fn (Builder $size): Builder => $size->whereIn('code', $sizes));
            });
        }

        $colors = array_filter((array) ($filters['colors'] ?? []));
        if ($colors !== []) {
            $query->whereHas('variants', function (Builder $variant) use ($colors): void {
                $variant->where('stock', '>', 0)
                    ->whereHas('color', fn (Builder $color): Builder => $color->whereIn('slug', $colors));
            });
        }

        if (filled($filters['min_price'] ?? null)) {
            $query->where('price_minor', '>=', Money::fromEgp((float) $filters['min_price'])->minor);
        }

        if (filled($filters['max_price'] ?? null)) {
            $query->where('price_minor', '<=', Money::fromEgp((float) $filters['max_price'])->minor);
        }

        if (filter_var($filters['on_sale'] ?? false, FILTER_VALIDATE_BOOL)) {
            $query->whereNotNull('compare_at_price_minor')
                ->whereColumn('compare_at_price_minor', '>', 'price_minor');
        }

        return match ($filters['sort'] ?? 'featured') {
            'newest' => $query->latest(),
            'price_asc' => $query->orderBy('price_minor'),
            'price_desc' => $query->orderByDesc('price_minor'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };
    }
}
