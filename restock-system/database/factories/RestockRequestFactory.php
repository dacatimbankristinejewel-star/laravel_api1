<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestockRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::inRandomOrder()->first()?->id ?? Product::factory(),
            'quantity'   => fake()->numberBetween(5, 100),
            'status'     => fake()->randomElement(['pending', 'approved', 'completed']),
        ];
    }
}
