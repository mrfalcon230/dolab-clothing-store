<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Size;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Size>
 */
class SizeFactory extends Factory
{
    protected $model = Size::class;

    public function definition(): array
    {
        $name = Str::upper(Str::random(2));

        return [
            'name' => $name,
            'code' => Str::lower($name).fake()->unique()->numberBetween(1, 99999),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
