<?php

namespace Database\Factories;

use App\Enums\DiscountType;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => strtoupper(fake()->unique()->bothify('CAFE##??')),
            'name' => 'Ưu đãi '.fake()->words(3, true),
            'discount_type' => DiscountType::Percent,
            'value' => 10,
            'min_order_amount' => 100000,
            'max_discount' => 30000,
            'start_at' => now()->subDays(5),
            'end_at' => now()->addDays(30),
            'usage_limit' => 100,
            'used_count' => 0,
            'status' => 'active',
        ];
    }
}
