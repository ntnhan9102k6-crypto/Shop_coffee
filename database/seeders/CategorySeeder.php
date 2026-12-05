<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $roots = [
            [
                'name' => 'Cà phê hạt',
                'slug' => 'ca-phe-hat',
                'description' => 'Cà phê hạt rang mộc nguyên chất tuyển chọn từ các vùng trồng danh tiếng.',
                'sort_order' => 1,
                'children' => [
                    ['name' => 'Arabica nguyên hạt', 'slug' => 'arabica-nguyen-hat', 'sort_order' => 1],
                    ['name' => 'Robusta nguyên hạt', 'slug' => 'robusta-nguyen-hat', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Cà phê bột',
                'slug' => 'ca-phe-bot',
                'description' => 'Cà phê xay chuẩn độ mịn cho phin truyền thống, Espresso hoặc Pour Over.',
                'sort_order' => 2,
                'children' => [
                    ['name' => 'Cà phê phin truyền thống', 'slug' => 'ca-phe-phin-truyen-thong', 'sort_order' => 1],
                    ['name' => 'Cà phê pha máy Espresso', 'slug' => 'ca-phe-pha-may-espresso', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Cà phê hòa tan',
                'slug' => 'ca-phe-hoa-tan',
                'description' => 'Tiện lợi mỗi sáng với hương vị đậm đà giữ nguyên chất cà phê Việt.',
                'sort_order' => 3,
                'children' => [],
            ],
            [
                'name' => 'Dụng cụ pha chế',
                'slug' => 'dung-cu-pha-che',
                'description' => 'Phin nhôm, bình Pour Over, máy xay tay và phụ kiện pha chế tại nhà.',
                'sort_order' => 4,
                'children' => [
                    ['name' => 'Phin & Ấm pha', 'slug' => 'phin-am-pha', 'sort_order' => 1],
                    ['name' => 'Máy xay & Phụ kiện', 'slug' => 'may-xay-phu-kien', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Combo / Quà tặng',
                'slug' => 'combo-qua-tang',
                'description' => 'Bộ quà tặng cà phê sang trọng cho gia đình, đối tác và dịp lễ.',
                'sort_order' => 5,
                'children' => [],
            ],
        ];

        foreach ($roots as $rootData) {
            $children = $rootData['children'];
            unset($rootData['children']);

            $parent = Category::query()->updateOrCreate(
                ['slug' => $rootData['slug']],
                array_merge($rootData, ['parent_id' => null, 'status' => 'active'])
            );

            foreach ($children as $child) {
                Category::query()->updateOrCreate(
                    ['slug' => $child['slug']],
                    [
                        'parent_id' => $parent->id,
                        'name' => $child['name'],
                        'description' => $parent->description,
                        'sort_order' => $child['sort_order'],
                        'status' => 'active',
                    ]
                );
            }
        }
    }
}
