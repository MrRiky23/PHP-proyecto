<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "code" => fake()->unique()->word(),
            "name" => fake()->unique()->text(10),
            "description" => fake()->text(200),
            "status" => fake()->randomElement(["activo", "inactivo"]),
            "slug" => Str::uuid()
        ];
    }
}
