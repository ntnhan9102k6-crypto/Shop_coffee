<?php

namespace Database\Factories;

use App\Enums\CoffeeType;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = 'Cà phê '.fake()->unique()->words(3, true);

        return [
            'category_id' => Category::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'coffee_type' => fake()->randomElement(CoffeeType::cases()),
            'short_description' => fake()->sentence(10),
            'description' => fake()->paragraphs(3, true),
            'origin' => fake()->randomElement(['Cầu Đất – Lâm Đồng', 'Buôn Ma Thuột – Đắk Lắk', 'Gia Lai', 'Sơn La']),
            'roast_level' => fake()->randomElement(['Rang vừa (Medium)', 'Rang đậm (Dark)', 'Rang sáng (Light)']),
            'status' => ProductStatus::Active,
            'is_featured' => false,
        ];
    }
}
