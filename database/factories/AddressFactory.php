<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
 */
class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'recipient' => fake()->name(),
            'phone' => '09'.fake()->numerify('########'),
            'province' => 'TP. Hồ Chí Minh',
            'district' => fake()->randomElement(['Quận Tân Phú', 'Quận 1', 'Quận 3', 'Quận Bình Thạnh', 'TP. Thủ Đức']),
            'ward' => fake()->randomElement(['Phường Tây Thạnh', 'Phường Tân Sơn Nhì', 'Phường Bến Nghé', 'Phường 7']),
            'detail' => fake()->buildingNumber().' Lê Trọng Tấn',
            'is_default' => false,
        ];
    }
}
