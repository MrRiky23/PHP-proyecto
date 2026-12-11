<?php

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
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->unique()->words(3, true),
            "category_id" => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            "stock" => fake()->numberBetween(0, 200),
            "unit_price" => fake()->randomFloat(2, 1, 500),
            "state" => fake()->randomElement(["active", "inactive"]),
            "slug" => Str::uuid()
        ];
    }
}
