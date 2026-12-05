<?php

namespace Database\Seeders;

use App\Enums\DiscountType;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $promotions = [
            [
                'code' => 'GIAM10',
                'name' => 'Giảm 10% tối đa 30.000đ cho mọi đơn hàng',
                'discount_type' => DiscountType::Percent,
                'value' => 10,
                'min_order_amount' => 0,
                'max_discount' => 30000,
                'start_at' => now()->subDays(10),
                'end_at' => now()->addMonths(3),
                'usage_limit' => 500,
                'used_count' => 12,
                'status' => 'active',
            ],
            [
                'code' => 'COFFEE50K',
                'name' => 'Giảm ngay 50.000đ cho đơn từ 300.000đ',
                'discount_type' => DiscountType::Fixed,
                'value' => 50000,
                'min_order_amount' => 300000,
                'max_discount' => null,
                'start_at' => now()->subDays(5),
                'end_at' => now()->addMonths(2),
                'usage_limit' => 200,
                'used_count' => 8,
                'status' => 'active',
            ],
            [
                'code' => 'HETHAN2025',
                'name' => 'Mã khuyến mãi đã hết hạn (dùng kiểm thử)',
                'discount_type' => DiscountType::Percent,
                'value' => 15,
                'min_order_amount' => 100000,
                'max_discount' => 40000,
                'start_at' => now()->subDays(60),
                'end_at' => now()->subDays(5),
                'usage_limit' => 100,
                'used_count' => 10,
                'status' => 'active',
            ],
            [
                'code' => 'HETLUOT',
                'name' => 'Mã khuyến mãi đã hết lượt sử dụng (dùng kiểm thử)',
                'discount_type' => DiscountType::Fixed,
                'value' => 30000,
                'min_order_amount' => 100000,
                'max_discount' => null,
                'start_at' => now()->subDays(10),
                'end_at' => now()->addDays(30),
                'usage_limit' => 5,
                'used_count' => 5,
                'status' => 'active',
            ],
        ];

        foreach ($promotions as $promo) {
            Promotion::query()->updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );
        }
    }
}
