<?php

declare(strict_types=1);

namespace App\Models;

use App\Casts\MoneyCast;
use App\Support\Money;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'tagline', 'description',
        'price_minor', 'compare_at_price_minor', 'images', 'fabric', 'care',
        'is_active', 'is_featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_minor' => MoneyCast::class,
            'compare_at_price_minor' => MoneyCast::class,
            'images' => 'array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return HasMany<ProductVariant, $this> */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /** @param Builder<Product> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** @param Builder<Product> $query */
    public function scopeFeatured(Builder $query): void
    {
        $query->where('is_featured', true);
    }

    /** @param Builder<Product> $query */
    public function scopeWithCatalog(Builder $query): void
    {
        $query->with(['category', 'variants.color', 'variants.size']);
    }

    public function price(): Money
    {
        return $this->price_minor ?? Money::zero();
    }

    public function compareAtPrice(): ?Money
    {
        return $this->compare_at_price_minor;
    }

    public function isOnSale(): bool
    {
        $compare = $this->compareAtPrice();

        return $compare !== null && $compare->greaterThan($this->price());
    }

    public function discountPercent(): ?int
    {
        if (! $this->isOnSale()) {
            return null;
        }

        return (int) round(100 - ($this->price()->minor / $this->compareAtPrice()->minor * 100));
    }

    public function totalStock(): int
    {
        return (int) $this->variants->sum('stock');
    }

    public function inStock(): bool
    {
        return $this->totalStock() > 0;
    }

    /** @return Collection<int, Color> */
    public function availableColors(): Collection
    {
        return $this->variants
            ->filter(fn (ProductVariant $variant): bool => $variant->stock > 0)
            ->pluck('color')
            ->filter()
            ->unique('id')
            ->sortBy('sort_order')
            ->values();
    }

    /** @return Collection<int, Size> */
    public function availableSizes(): Collection
    {
        return $this->variants
            ->filter(fn (ProductVariant $variant): bool => $variant->stock > 0)
            ->pluck('size')
            ->filter()
            ->unique('id')
            ->sortBy('sort_order')
            ->values();
    }

    /**
     * The colours shown on the card, in stock or not.
     *
     * @return Collection<int, Color>
     */
    public function colors(): Collection
    {
        return $this->variants->pluck('color')->filter()->unique('id')->sortBy('sort_order')->values();
    }

    public function primaryImage(): string
    {
        $images = $this->images ?? [];

        return $images[0] ?? asset('images/placeholder.svg');
    }

    /**
     * @return array<int, string>
     */
    public function gallery(): array
    {
        $images = $this->images ?? [];

        return $images === [] ? [asset('images/placeholder.svg')] : $images;
    }

    public function variantFor(int $sizeId, int $colorId): ?ProductVariant
    {
        return $this->variants->first(
            fn (ProductVariant $variant): bool => $variant->size_id === $sizeId && $variant->color_id === $colorId
        );
    }

    public function lowStockThreshold(): int
    {
        return 3;
    }
}
