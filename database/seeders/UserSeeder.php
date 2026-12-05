<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@drinkdrink.test'],
            [
                'name' => 'Quản trị viên DrinkDrink',
                'phone' => '0901000001',
                'password' => Hash::make('Admin@123'),
                'role' => UserRole::Admin,
                'status' => UserStatus::Active,
                'email_verified_at' => now(),
            ]
        );

        $staffMembers = [
            ['email' => 'staff1@drinkdrink.test', 'name' => 'Nguyễn Minh Khôi (Staff)', 'phone' => '0901000002'],
            ['email' => 'staff2@drinkdrink.test', 'name' => 'Trần Thảo Vy (Staff)', 'phone' => '0901000003'],
        ];

        foreach ($staffMembers as $staff) {
            User::query()->updateOrCreate(
                ['email' => $staff['email']],
                [
                    'name' => $staff['name'],
                    'phone' => $staff['phone'],
                    'password' => Hash::make('Staff@123'),
                    'role' => UserRole::Staff,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ]
            );
        }

        $customers = [
            ['name' => 'Lê Hoàng Nam', 'district' => 'Quận Tân Phú', 'ward' => 'Phường Tây Thạnh', 'detail' => '25 Nguyễn Quý Anh'],
            ['name' => 'Phạm Thu Hà', 'district' => 'Quận 3', 'ward' => 'Phường Võ Thị Sáu', 'detail' => '118 Pasteur'],
            ['name' => 'Võ Quốc Bảo', 'district' => 'Quận 1', 'ward' => 'Phường Bến Nghé', 'detail' => '45 Lê Lợi'],
            ['name' => 'Đặng Ngọc Ánh', 'district' => 'Quận Bình Thạnh', 'ward' => 'Phường 25', 'detail' => '72 Điện Biên Phủ'],
            ['name' => 'Huỳnh Gia Huy', 'district' => 'Quận 10', 'ward' => 'Phường 12', 'detail' => '310 Sư Vạn Hạnh'],
            ['name' => 'Bùi Thanh Trúc', 'district' => 'Quận Phú Nhuận', 'ward' => 'Phường 9', 'detail' => '89 Phan Xích Long'],
            ['name' => 'Ngô Đức Thịnh', 'district' => 'Quận Tân Bình', 'ward' => 'Phường 13', 'detail' => '190 Cộng Hòa'],
            ['name' => 'Đỗ Mai Phương', 'district' => 'TP. Thủ Đức', 'ward' => 'Phường Linh Trung', 'detail' => '14 Võ Văn Ngân'],
            ['name' => 'Trương Nhật Minh', 'district' => 'Quận 5', 'ward' => 'Phường 4', 'detail' => '227 Nguyễn Văn Cừ'],
            ['name' => 'Lý Khánh Linh', 'district' => 'Quận 7', 'ward' => 'Phường Tân Phong', 'detail' => '55 Nguyễn Thị Thập'],
        ];

        foreach ($customers as $index => $item) {
            $num = $index + 1;
            $phone = '09020000'.str_pad((string) $num, 2, '0', STR_PAD_LEFT);
            $user = User::query()->updateOrCreate(
                ['email' => "customer{$num}@drinkdrink.test"],
                [
                    'name' => $item['name'],
                    'phone' => $phone,
                    'password' => Hash::make('Customer@123'),
                    'role' => UserRole::Customer,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ]
            );

            if ($user->addresses()->count() === 0) {
                Address::query()->create([
                    'user_id' => $user->id,
                    'recipient' => $item['name'],
                    'phone' => $phone,
                    'province' => 'TP. Hồ Chí Minh',
                    'district' => $item['district'],
                    'ward' => $item['ward'],
                    'detail' => $item['detail'],
                    'is_default' => true,
                ]);
            }
        }
    }
}
