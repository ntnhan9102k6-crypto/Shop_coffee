<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'store_name' => 'DrinkDrink Coffee',
            'store_address' => '140 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, TP. Hồ Chí Minh',
            'store_phone' => '028 3816 3318',
            'store_email' => 'hello@drinkdrink.test',
            'opening_hours' => '07:00 - 22:00 (Thứ 2 - Chủ nhật)',
            'shipping_fee' => '25000',
            'free_ship_threshold' => '500000',
            'low_stock_default' => '10',
            'bank_name' => 'Vietcombank - CN Tân Bình',
            'bank_account_number' => '1028394756',
            'bank_account_name' => 'DRINKDRINK COFFEE',
            'bank_account' => 'Vietcombank - CN Tân Bình | STK: 1028394756 | Chủ TK: DRINKDRINK COFFEE',
        ];

        foreach ($defaults as $key => $value) {
            Setting::setValue($key, $value);
        }
    }
}
