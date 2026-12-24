<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = 'منتج '.fake()->unique()->numberBetween(1, 100000);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1, 100000),
            'tagline' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'price_minor' => fake()->numberBetween(20000, 150000),
            'compare_at_price_minor' => null,
            'images' => ['/images/products/tee-black-1.jpg'],
            'is_active' => true,
            'is_featured' => false,
        ];
    }

    public function onSale(int $percent = 20): static
    {
        return $this->state(fn (array $attributes): array => [
            'compare_at_price_minor' => (int) round($attributes['price_minor'] / (1 - $percent / 100)),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }
}
