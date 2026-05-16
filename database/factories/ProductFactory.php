<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
            'img' => $this->faker->imageUrl(640, 480, 'products'),
            'brand' => $this->faker->company(),
            'title' => $this->faker->words(3, true),
            'rating' => $this->faker->randomFloat(1, 3, 5),
            'reviews' => $this->faker->numberBetween(0, 10000),
            'sellPrice' => $this->faker->randomFloat(2, 10, 2000),
            'orders' => (string) $this->faker->numberBetween(0, 5000),
            'mrp' => (string) $this->faker->randomFloat(2, 20, 2500),
            'discount' => $this->faker->numberBetween(0, 70),
            'category' => $this->faker->randomElement([
                'Shoes', 'Electronics', 'Watches', 'Laptops', 'Phones'
            ]),
        ];
    }
}
