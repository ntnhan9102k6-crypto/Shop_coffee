<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'sku' => 'DD-'.strtoupper(fake()->unique()->bothify('???-###')),
            'weight_gram' => fake()->randomElement([250, 500, 1000]),
            'grind_type' => fake()->randomElement(['Nguyên hạt', 'Xay phin', 'Xay espresso']),
            'price' => fake()->randomElement([85000, 120000, 150000, 220000, 280000]),
            'stock_qty' => fake()->numberBetween(10, 80),
            'low_stock_threshold' => 10,
            'status' => 'active',
        ];
    }
}
