<?php

declare(strict_types=1);

namespace Tests;

use App\Models\Category;
use App\Models\Color;
use App\Models\Governorate;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Support\Money;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Views are rendered without the built assets, so the suite runs on a
     * fresh clone before `npm run build` has ever been executed.
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function categoryRow(array $attributes = []): Category
    {
        return Category::query()->create($attributes + [
            'name' => 'تيشيرتات',
            'slug' => 't-shirts-'.uniqid(),
            'is_active' => true,
        ]);
    }

    protected function sizeOption(string $name = 'M'): Size
    {
        return Size::query()->create([
            'name' => $name,
            'code' => strtolower($name).'-'.uniqid(),
            'sort_order' => 1,
        ]);
    }

    protected function colorOption(string $name = 'أسود'): Color
    {
        return Color::query()->create([
            'name' => $name,
            'slug' => 'color-'.uniqid(),
            'hex' => '#111111',
            'sort_order' => 1,
        ]);
    }

    protected function governorateRow(array $attributes = []): Governorate
    {
        return Governorate::query()->create($attributes + [
            'name' => 'القاهرة',
            'slug' => 'cairo-'.uniqid(),
            'shipping_minor' => Money::fromEgp(45),
            'cod_fee_minor' => Money::fromEgp(10),
            'delivery_days' => 2,
            'is_active' => true,
        ]);
    }

    protected function sellableProduct(int $stock = 5, int $priceEgp = 450, array $attributes = []): ProductVariant
    {
        $product = Product::query()->create($attributes + [
            'category_id' => $this->categoryRow()->id,
            'name' => 'تيشيرت تجريبي',
            'slug' => 'test-tee-'.uniqid(),
            'price_minor' => Money::fromEgp($priceEgp),
            'is_active' => true,
            'images' => ['/images/products/plain-black-tee-1.jpg'],
        ]);

        return ProductVariant::query()->create([
            'product_id' => $product->id,
            'size_id' => $this->sizeOption()->id,
            'color_id' => $this->colorOption()->id,
            'sku' => 'SKU-'.uniqid(),
            'stock' => $stock,
            'low_stock_threshold' => 3,
        ]);
    }
}
