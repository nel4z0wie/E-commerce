<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'description' => fake()->sentence(4),
            'category_id' => Category::pluck('id')->random(),
            'price' => fake()->numberBetween(50000, 100000),
            'stock' => fake()->numberBetween(1, 10),
        ];
    }
}
