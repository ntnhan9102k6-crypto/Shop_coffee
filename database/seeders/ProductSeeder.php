<?php

namespace Database\Seeders;

use App\Enums\CoffeeType;
use App\Enums\InventoryReason;
use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@drinkdrink.test')->first();
        $categories = Category::query()->pluck('id', 'slug');

        $products = [
            // 1. Cà phê hạt (Arabica & Robusta)
            [
                'category_slug' => 'arabica-nguyen-hat',
                'name' => 'Arabica Cầu Đất Nguyên Chất',
                'slug' => 'arabica-cau-dat-nguyen-chat',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Hương hoa thanh tao, vị chua thanh dịu nhẹ, hậu vị ngọt caramel.',
                'description' => "Được thu hái chọn lọc 100% trái chín từ vùng cao nguyên Cầu Đất (Đà Lạt) ở độ cao 1.500m.\n\nRang mộc theo chuẩn Medium Roast giúp giữ trọn hương thơm trái cây chín mọng và vị ngọt thanh tự nhiên.",
                'origin' => 'Cầu Đất – Lâm Đồng',
                'roast_level' => 'Rang vừa (Medium)',
                'is_featured' => true,
                'image' => 'images/products/coffee-beans-arabica.svg',
                'variants' => [
                    ['sku' => 'ARB-250-HAT', 'weight_gram' => 250, 'grind_type' => 'Nguyên hạt', 'price' => 85000, 'stock_qty' => 45],
                    ['sku' => 'ARB-500-PHIN', 'weight_gram' => 500, 'grind_type' => 'Xay phin', 'price' => 150000, 'stock_qty' => 60],
                    ['sku' => 'ARB-500-ESP', 'weight_gram' => 500, 'grind_type' => 'Xay espresso', 'price' => 155000, 'stock_qty' => 35],
                    ['sku' => 'ARB-1000-HAT', 'weight_gram' => 1000, 'grind_type' => 'Nguyên hạt', 'price' => 285000, 'stock_qty' => 20],
                ],
            ],
            [
                'category_slug' => 'arabica-nguyen-hat',
                'name' => 'Moka Đà Lạt Đặc Sản',
                'slug' => 'moka-da-lat-dac-san',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Nữ hoàng cà phê Việt Nam với hương thơm nồng nàn, quyến rũ.',
                'description' => 'Dòng Moka quý hiếm vùng Đà Lạt, mang nốt hương chocolate đen, hoa nhài và hậu vị kéo dài.',
                'origin' => 'Đà Lạt – Lâm Đồng',
                'roast_level' => 'Rang vừa (Medium)',
                'is_featured' => true,
                'image' => 'images/products/coffee-beans-moka.svg',
                'variants' => [
                    ['sku' => 'MOK-250-HAT', 'weight_gram' => 250, 'grind_type' => 'Nguyên hạt', 'price' => 115000, 'stock_qty' => 30],
                    ['sku' => 'MOK-500-HAT', 'weight_gram' => 500, 'grind_type' => 'Nguyên hạt', 'price' => 220000, 'stock_qty' => 18],
                ],
            ],
            [
                'category_slug' => 'robusta-nguyen-hat',
                'name' => 'Robusta Buôn Ma Thuột Honey',
                'slug' => 'robusta-buon-ma-thuot-honey',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Sơ chế Honey cho vị đậm đà, béo ngậy, crema dày mịn.',
                'description' => 'Hạt Robusta chế biến mật ong từ Đắk Lắk giúp giảm vị chát gắt, tăng vị ngọt tự nhiên và lớp crema dày khi pha máy.',
                'origin' => 'Buôn Ma Thuột – Đắk Lắk',
                'roast_level' => 'Rang vừa đậm (Medium-Dark)',
                'is_featured' => true,
                'image' => 'images/products/coffee-beans-robusta.svg',
                'variants' => [
                    ['sku' => 'RBS-250-HAT', 'weight_gram' => 250, 'grind_type' => 'Nguyên hạt', 'price' => 75000, 'stock_qty' => 50],
                    ['sku' => 'RBS-500-HAT', 'weight_gram' => 500, 'grind_type' => 'Nguyên hạt', 'price' => 135000, 'stock_qty' => 40],
                    ['sku' => 'RBS-1000-HAT', 'weight_gram' => 1000, 'grind_type' => 'Nguyên hạt', 'price' => 255000, 'stock_qty' => 8],
                ],
            ],
            [
                'category_slug' => 'robusta-nguyen-hat',
                'name' => 'Culi Đắk Lắk Rang Mộc',
                'slug' => 'culi-dak-lak-rang-moc',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Hạt Culi tròn duy nhất một nhân, hàm lượng caffeine cao, tỉnh táo tức thì.',
                'description' => 'Tuyển chọn hạt Peaberry (Culi) mang hương thơm mạnh mẽ, đậm vị cacao và hậu ngọt bền bỉ.',
                'origin' => 'Ea H’leo – Đắk Lắk',
                'roast_level' => 'Rang đậm (Dark)',
                'is_featured' => false,
                'image' => 'images/products/coffee-beans-culi.svg',
                'variants' => [
                    ['sku' => 'CUL-250-HAT', 'weight_gram' => 250, 'grind_type' => 'Nguyên hạt', 'price' => 82000, 'stock_qty' => 28],
                    ['sku' => 'CUL-500-HAT', 'weight_gram' => 500, 'grind_type' => 'Nguyên hạt', 'price' => 155000, 'stock_qty' => 24],
                ],
            ],
            [
                'category_slug' => 'arabica-nguyen-hat',
                'name' => 'Arabica Sơn La Natural',
                'slug' => 'arabica-son-la-natural',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Vị quả mọng chín đỏ, chua thanh cân bằng, phù hợp Pour Over.',
                'description' => 'Cà phê Arabica vùng núi Tây Bắc Sơn La phơi giàn tự nhiên (Natural), phù hợp V60, Chemex, Cold Brew.',
                'origin' => 'Chiềng Ban – Sơn La',
                'roast_level' => 'Rang sáng (Light)',
                'is_featured' => false,
                'image' => 'images/products/coffee-beans-arabica.svg',
                'variants' => [
                    ['sku' => 'SLA-250-HAT', 'weight_gram' => 250, 'grind_type' => 'Nguyên hạt', 'price' => 98000, 'stock_qty' => 22],
                    ['sku' => 'SLA-500-HAT', 'weight_gram' => 500, 'grind_type' => 'Nguyên hạt', 'price' => 185000, 'stock_qty' => 15],
                ],
            ],
            [
                'category_slug' => 'robusta-nguyen-hat',
                'name' => 'House Blend 70/30 Signature',
                'slug' => 'house-blend-70-30-signature',
                'coffee_type' => CoffeeType::Beans,
                'short_description' => 'Phối trộn 70% Robusta Honey và 30% Arabica Cầu Đất cân bằng hoàn hảo.',
                'description' => 'Công thức độc quyền của DrinkDrink Coffee cho cả cà phê sữa đá lẫn Espresso đậm vị.',
                'origin' => 'Đắk Lắk & Lâm Đồng',
                'roast_level' => 'Rang vừa đậm (Medium-Dark)',
                'is_featured' => true,
                'image' => 'images/products/coffee-beans-blend.svg',
                'variants' => [
                    ['sku' => 'HBL-500-HAT', 'weight_gram' => 500, 'grind_type' => 'Nguyên hạt', 'price' => 145000, 'stock_qty' => 55],
                    ['sku' => 'HBL-1000-HAT', 'weight_gram' => 1000, 'grind_type' => 'Nguyên hạt', 'price' => 275000, 'stock_qty' => 30],
                ],
            ],

            // 2. Cà phê bột (Phin & Espresso)
            [
                'category_slug' => 'ca-phe-phin-truyen-thong',
                'name' => 'Cà Phê Phin Truyền Thống Sài Gòn',
                'slug' => 'ca-phe-phin-truyen-thong-sai-gon',
                'coffee_type' => CoffeeType::Ground,
                'short_description' => 'Đậm đà hương vị cà phê sữa đá Sài Gòn, không độn bắp đậu.',
                'description' => 'Xay chuẩn cỡ phin Việt Nam, nước cốt sánh đậm, thơm nồng nàn khi kết hợp sữa đặc.',
                'origin' => 'Buôn Ma Thuột – Đắk Lắk',
                'roast_level' => 'Rang đậm (Dark)',
                'is_featured' => true,
                'image' => 'images/products/coffee-ground-phin.svg',
                'variants' => [
                    ['sku' => 'PHN-250-BOT', 'weight_gram' => 250, 'grind_type' => 'Xay phin', 'price' => 78000, 'stock_qty' => 65],
                    ['sku' => 'PHN-500-BOT', 'weight_gram' => 500, 'grind_type' => 'Xay phin', 'price' => 148000, 'stock_qty' => 42],
                ],
            ],
            [
                'category_slug' => 'ca-phe-phin-truyen-thong',
                'name' => 'Cà Phê Bột Gia Lai Hương Núi',
                'slug' => 'ca-phe-bot-gia-lai-huong-nui',
                'coffee_type' => CoffeeType::Ground,
                'short_description' => 'Hậu ngọt dịu, ít đắng gắt, thích hợp thưởng thức cà phê đen đá.',
                'description' => 'Hạt cà phê vùng đất đỏ bazan Pleiku xay vừa cho phin truyền thống.',
                'origin' => 'Pleiku – Gia Lai',
                'roast_level' => 'Rang vừa (Medium)',
                'is_featured' => false,
                'image' => 'images/products/coffee-ground-phin.svg',
                'variants' => [
                    ['sku' => 'GLI-250-BOT', 'weight_gram' => 250, 'grind_type' => 'Xay phin', 'price' => 72000, 'stock_qty' => 35],
                    ['sku' => 'GLI-500-BOT', 'weight_gram' => 500, 'grind_type' => 'Xay phin', 'price' => 136000, 'stock_qty' => 20],
                ],
            ],
            [
                'category_slug' => 'ca-phe-pha-may-espresso',
                'name' => 'Espresso Milano Blend',
                'slug' => 'espresso-milano-blend',
                'coffee_type' => CoffeeType::Ground,
                'short_description' => 'Xay mịn chuẩn máy Espresso gia đình và quán, hương hạt phỉ và socola.',
                'description' => 'Phối trộn 50% Arabica Lâm Đồng và 50% Robusta Honey, chiết xuất mượt mà lớp crema vàng óng.',
                'origin' => 'Việt Nam Blend',
                'roast_level' => 'Rang vừa đậm (Medium-Dark)',
                'is_featured' => true,
                'image' => 'images/products/coffee-ground-espresso.svg',
                'variants' => [
                    ['sku' => 'ESP-250-BOT', 'weight_gram' => 250, 'grind_type' => 'Xay espresso', 'price' => 95000, 'stock_qty' => 40],
                    ['sku' => 'ESP-500-BOT', 'weight_gram' => 500, 'grind_type' => 'Xay espresso', 'price' => 180000, 'stock_qty' => 25],
                ],
            ],
            [
                'category_slug' => 'ca-phe-pha-may-espresso',
                'name' => 'Cold Brew Túi Lọc Hương Cam Quế',
                'slug' => 'cold-brew-tui-loc-huong-cam-que',
                'coffee_type' => CoffeeType::Ground,
                'short_description' => 'Xay thô đóng túi lọc tiện lợi, ủ lạnh 12–16 giờ cho vị thanh mát.',
                'description' => 'Hộp 5 túi lọc x 50g Arabica Cầu Đất xay thô, dễ dàng pha chế tại nhà hay văn phòng.',
                'origin' => 'Cầu Đất – Lâm Đồng',
                'roast_level' => 'Rang sáng vừa (Light-Medium)',
                'is_featured' => false,
                'image' => 'images/products/coffee-ground-coldbrew.svg',
                'variants' => [
                    ['sku' => 'CBR-250-BOT', 'weight_gram' => 250, 'grind_type' => 'Xay thô Cold Brew', 'price' => 110000, 'stock_qty' => 30],
                    ['sku' => 'CBR-500-BOT', 'weight_gram' => 500, 'grind_type' => 'Xay thô Cold Brew', 'price' => 205000, 'stock_qty' => 6],
                ],
            ],
            [
                'category_slug' => 'ca-phe-phin-truyen-thong',
                'name' => 'Cà Phê Bột Chồn Thượng Hạng (Blend)',
                'slug' => 'ca-phe-bot-chon-thuong-hang',
                'coffee_type' => CoffeeType::Ground,
                'short_description' => 'Hương thơm quyến rũ đặc trưng, vị êm mượt không chua.',
                'description' => 'Lên men enzyme tự nhiên mô phỏng quy trình cà phê chồn truyền thống, rất phù hợp làm quà biếu.',
                'origin' => 'Đắk Lắk',
                'roast_level' => 'Rang vừa (Medium)',
                'is_featured' => false,
                'image' => 'images/products/coffee-ground-phin.svg',
                'variants' => [
                    ['sku' => 'CHN-250-BOT', 'weight_gram' => 250, 'grind_type' => 'Xay phin', 'price' => 195000, 'stock_qty' => 18],
                    ['sku' => 'CHN-500-BOT', 'weight_gram' => 500, 'grind_type' => 'Xay phin', 'price' => 375000, 'stock_qty' => 12],
                ],
            ],

            // 3. Cà phê hòa tan
            [
                'category_slug' => 'ca-phe-hoa-tan',
                'name' => 'Cà Phê Đen Hòa Tan Nguyên Chất (Hộp 15 gói)',
                'slug' => 'ca-phe-den-hoa-tan-nguyen-chat',
                'coffee_type' => CoffeeType::Instant,
                'short_description' => 'Công nghệ sấy thăng hoa giữ nguyên hương vị cà phê rang xay.',
                'description' => 'Không đường, không chất tạo bọt, hòa tan nhanh trong cả nước lạnh và nước nóng.',
                'origin' => 'Việt Nam',
                'roast_level' => 'Sấy thăng hoa (Freeze-Dried)',
                'is_featured' => false,
                'image' => 'images/products/coffee-instant-black.svg',
                'variants' => [
                    ['sku' => 'INS-BLK-15G', 'weight_gram' => 45, 'grind_type' => 'Hòa tan 15 gói', 'price' => 69000, 'stock_qty' => 80],
                    ['sku' => 'INS-BLK-30G', 'weight_gram' => 90, 'grind_type' => 'Hòa tan 30 gói', 'price' => 129000, 'stock_qty' => 45],
                ],
            ],
            [
                'category_slug' => 'ca-phe-hoa-tan',
                'name' => 'Cà Phê Sữa 3in1 DrinkDrink (Hộp 20 gói)',
                'slug' => 'ca-phe-sua-3in1-drinkdrink',
                'coffee_type' => CoffeeType::Instant,
                'short_description' => 'Béo ngậy vừa phải, ít ngọt, đậm vị cà phê Robusta.',
                'description' => 'Hòa quyện cà phê Robusta nguyên chất, kem sữa thực vật và đường mía tinh luyện.',
                'origin' => 'Việt Nam',
                'roast_level' => 'Hòa tan 3in1',
                'is_featured' => true,
                'image' => 'images/products/coffee-instant-3in1.svg',
                'variants' => [
                    ['sku' => 'INS-3IN1-20', 'weight_gram' => 340, 'grind_type' => 'Hộp 20 gói', 'price' => 65000, 'stock_qty' => 90],
                    ['sku' => 'INS-3IN1-40', 'weight_gram' => 680, 'grind_type' => 'Túi 40 gói', 'price' => 122000, 'stock_qty' => 50],
                ],
            ],
            [
                'category_slug' => 'ca-phe-hoa-tan',
                'name' => 'Cà Phê Muối Hòa Tan Đặc Biệt',
                'slug' => 'ca-phe-muoi-hoa-tan-dac-biet',
                'coffee_type' => CoffeeType::Instant,
                'short_description' => 'Hương vị cà phê muối cố đô Huế thơm béo, mặn nhẹ tinh tế.',
                'description' => 'Sự kết hợp giữa kem muối biển và cà phê đậm đà, pha chế chỉ trong 30 giây.',
                'origin' => 'Việt Nam',
                'roast_level' => 'Hòa tan đặc biệt',
                'is_featured' => false,
                'image' => 'images/products/coffee-instant-salt.svg',
                'variants' => [
                    ['sku' => 'INS-SLT-12', 'weight_gram' => 240, 'grind_type' => 'Hộp 12 gói', 'price' => 79000, 'stock_qty' => 5],
                    ['sku' => 'INS-SLT-24', 'weight_gram' => 480, 'grind_type' => 'Hộp 24 gói', 'price' => 149000, 'stock_qty' => 25],
                ],
            ],

            // 4. Dụng cụ pha chế
            [
                'category_slug' => 'phin-am-pha',
                'name' => 'Phin Pha Cà Phê Nhôm Anode Cao Cấp',
                'slug' => 'phin-pha-ca-phe-nhom-anode',
                'coffee_type' => CoffeeType::Equipment,
                'short_description' => 'Nhôm dày giữ nhiệt tốt, lỗ lọc đều giúp cà phê nhỏ giọt chuẩn vị.',
                'description' => 'Phin pha cà phê thiết kế tối giản màu nâu đồng sang trọng, không gỉ sét, dễ vệ sinh.',
                'origin' => 'Việt Nam',
                'roast_level' => null,
                'is_featured' => true,
                'image' => 'images/products/equip-phin.svg',
                'variants' => [
                    ['sku' => 'EQP-PHIN-STD', 'weight_gram' => 120, 'grind_type' => 'Cỡ tiêu chuẩn (170ml)', 'price' => 85000, 'stock_qty' => 45],
                    ['sku' => 'EQP-PHIN-LRG', 'weight_gram' => 200, 'grind_type' => 'Cỡ lớn gia đình (350ml)', 'price' => 135000, 'stock_qty' => 20],
                ],
            ],
            [
                'category_slug' => 'phin-am-pha',
                'name' => 'Bộ Phễu Lọc Thủy Tinh V60 & Bình Server',
                'slug' => 'bo-pheu-loc-thuy-tinh-v60',
                'coffee_type' => CoffeeType::Equipment,
                'short_description' => 'Thủy tinh borosilicate chịu nhiệt cao, tặng kèm 40 tờ giấy lọc.',
                'description' => 'Dành cho tín đồ Pour Over yêu thích sự tinh khiết và hương hoa của Arabica.',
                'origin' => 'Nhật Bản (OEM)',
                'roast_level' => null,
                'is_featured' => false,
                'image' => 'images/products/equip-v60.svg',
                'variants' => [
                    ['sku' => 'EQP-V60-01', 'weight_gram' => 450, 'grind_type' => 'Size 01 (1-2 tách)', 'price' => 290000, 'stock_qty' => 16],
                    ['sku' => 'EQP-V60-02', 'weight_gram' => 600, 'grind_type' => 'Size 02 (1-4 tách)', 'price' => 350000, 'stock_qty' => 14],
                ],
            ],
            [
                'category_slug' => 'phin-am-pha',
                'name' => 'Ấm Pha Moka Pot Nhôm 3 Tách',
                'slug' => 'am-pha-moka-pot-nhom-3-tach',
                'coffee_type' => CoffeeType::Equipment,
                'short_description' => 'Pha cà phê kiểu Ý đậm đặc tại nhà trên bếp gas hoặc bếp hồng ngoại.',
                'description' => 'Thân hợp kim nhôm cao cấp, van an toàn chuẩn châu Âu.',
                'origin' => 'Ý (Thiết kế cổ điển)',
                'roast_level' => null,
                'is_featured' => false,
                'image' => 'images/products/equip-mokapot.svg',
                'variants' => [
                    ['sku' => 'EQP-MOKA-3', 'weight_gram' => 400, 'grind_type' => '3 tách (150ml)', 'price' => 320000, 'stock_qty' => 19],
                    ['sku' => 'EQP-MOKA-6', 'weight_gram' => 580, 'grind_type' => '6 tách (300ml)', 'price' => 420000, 'stock_qty' => 7],
                ],
            ],
            [
                'category_slug' => 'may-xay-phu-kien',
                'name' => 'Máy Xay Cà Phê Cầm Tay Lưỡi Thép CNC',
                'slug' => 'may-xay-ca-phe-cam-tay-cnc',
                'coffee_type' => CoffeeType::Equipment,
                'short_description' => '36 nấc chỉnh cỡ xay từ Espresso, Phin đến Pour Over đồng đều.',
                'description' => 'Trục kép ổn định, lưỡi dao thép không gỉ gia công CNC sắc bén, dễ mang đi du lịch.',
                'origin' => 'DrinkDrink Gear',
                'roast_level' => null,
                'is_featured' => true,
                'image' => 'images/products/equip-grinder.svg',
                'variants' => [
                    ['sku' => 'EQP-GRD-BLK', 'weight_gram' => 480, 'grind_type' => 'Màu Đen Espresso', 'price' => 590000, 'stock_qty' => 14],
                    ['sku' => 'EQP-GRD-SLV', 'weight_gram' => 480, 'grind_type' => 'Màu Bạc Satin', 'price' => 590000, 'stock_qty' => 12],
                ],
            ],
            [
                'category_slug' => 'may-xay-phu-kien',
                'name' => 'Cân Điện Tử Pha Cà Phê Kèm Bấm Giờ',
                'slug' => 'can-dien-tu-pha-ca-phe-timer',
                'coffee_type' => CoffeeType::Equipment,
                'short_description' => 'Độ chính xác 0.1g, tích hợp đồng hồ bấm giờ chiết xuất và sạc USB-C.',
                'description' => 'Trợ thủ đắc lực giúp kiểm soát tỷ lệ cà phê – nước chuẩn xác mỗi lần pha.',
                'origin' => 'DrinkDrink Gear',
                'roast_level' => null,
                'is_featured' => false,
                'image' => 'images/products/equip-scale.svg',
                'variants' => [
                    ['sku' => 'EQP-SCL-01', 'weight_gram' => 320, 'grind_type' => 'Mặt LED đen mờ', 'price' => 380000, 'stock_qty' => 22],
                    ['sku' => 'EQP-SCL-02', 'weight_gram' => 350, 'grind_type' => 'Bản Pro chống nước', 'price' => 490000, 'stock_qty' => 9],
                ],
            ],

            // 5. Combo / Quà tặng
            [
                'category_slug' => 'combo-qua-tang',
                'name' => 'Combo Khởi Đầu Sáng Tỉnh Táo (Phin + 250g Phin Bột)',
                'slug' => 'combo-khoi-dau-sang-tinh-tao',
                'coffee_type' => CoffeeType::Combo,
                'short_description' => 'Tiết kiệm 15% gồm 1 Phin Nhôm Anode và 1 gói Cà Phê Phin Truyền Thống.',
                'description' => 'Bộ đôi lý tưởng cho người mới bắt đầu tự pha cà phê phin tại nhà hoặc bàn làm việc.',
                'origin' => 'DrinkDrink Collection',
                'roast_level' => 'Rang đậm (Dark)',
                'is_featured' => true,
                'image' => 'images/products/combo-starter.svg',
                'variants' => [
                    ['sku' => 'CMB-STR-250', 'weight_gram' => 370, 'grind_type' => 'Phin + 250g Bột', 'price' => 145000, 'stock_qty' => 30],
                    ['sku' => 'CMB-STR-500', 'weight_gram' => 620, 'grind_type' => 'Phin + 500g Bột', 'price' => 210000, 'stock_qty' => 20],
                ],
            ],
            [
                'category_slug' => 'combo-qua-tang',
                'name' => 'Hộp Quà Tặng Cao Cấp DrinkDrink Heritage',
                'slug' => 'hop-qua-tang-cao-cap-heritage',
                'coffee_type' => CoffeeType::Combo,
                'short_description' => 'Hộp cứng sang trọng gồm Arabica Cầu Đất 250g, Moka 250g và Phin khắc tên.',
                'description' => 'Món quà tinh tế dành tặng đối tác, thầy cô, người thân yêu thích cà phê Việt Nam chất lượng cao.',
                'origin' => 'DrinkDrink Collection',
                'roast_level' => 'Rang vừa (Medium)',
                'is_featured' => true,
                'image' => 'images/products/combo-gift.svg',
                'variants' => [
                    ['sku' => 'CMB-GFT-HAT', 'weight_gram' => 620, 'grind_type' => '2 túi Nguyên hạt + Phin', 'price' => 360000, 'stock_qty' => 25],
                    ['sku' => 'CMB-GFT-BOT', 'weight_gram' => 620, 'grind_type' => '2 túi Xay phin + Phin', 'price' => 360000, 'stock_qty' => 20],
                ],
            ],
            [
                'category_slug' => 'combo-qua-tang',
                'name' => 'Combo Khám Phá 3 Vùng Trồng Việt Nam (3 x 250g)',
                'slug' => 'combo-kham-pha-3-vung-trong',
                'coffee_type' => CoffeeType::Combo,
                'short_description' => 'Trải nghiệm trọn vẹn Arabica Cầu Đất, Robusta Honey và Sơn La Natural.',
                'description' => 'Dành cho người yêu thích so sánh hương vị đặc sản từ Bắc chí Nam.',
                'origin' => 'Sơn La – Đắk Lắk – Lâm Đồng',
                'roast_level' => 'Đa dạng (Light – Medium)',
                'is_featured' => false,
                'image' => 'images/products/combo-tasting.svg',
                'variants' => [
                    ['sku' => 'CMB-3REG-HAT', 'weight_gram' => 750, 'grind_type' => '3 túi Nguyên hạt', 'price' => 240000, 'stock_qty' => 24],
                    ['sku' => 'CMB-3REG-BOT', 'weight_gram' => 750, 'grind_type' => '3 túi Xay phin', 'price' => 240000, 'stock_qty' => 18],
                ],
            ],
        ];

        foreach ($products as $productData) {
            $categoryId = $categories[$productData['category_slug']] ?? $categories->first();

            $product = Product::query()->updateOrCreate(
                ['slug' => $productData['slug']],
                [
                    'category_id' => $categoryId,
                    'name' => $productData['name'],
                    'coffee_type' => $productData['coffee_type'],
                    'short_description' => $productData['short_description'],
                    'description' => $productData['description'],
                    'origin' => $productData['origin'],
                    'roast_level' => $productData['roast_level'],
                    'status' => ProductStatus::Active,
                    'is_featured' => $productData['is_featured'],
                ]
            );

            ProductImage::query()->updateOrCreate(
                ['product_id' => $product->id, 'is_primary' => true],
                [
                    'image_path' => $productData['image'],
                    'alt_text' => $product->name,
                    'sort_order' => 0,
                ]
            );

            foreach ($productData['variants'] as $variantData) {
                $existing = ProductVariant::query()->where('sku', $variantData['sku'])->first();
                if (! $existing) {
                    $variant = ProductVariant::query()->create([
                        'product_id' => $product->id,
                        'sku' => $variantData['sku'],
                        'weight_gram' => $variantData['weight_gram'],
                        'grind_type' => $variantData['grind_type'],
                        'price' => $variantData['price'],
                        'stock_qty' => $variantData['stock_qty'],
                        'low_stock_threshold' => 10,
                        'status' => 'active',
                    ]);

                    InventoryLog::query()->create([
                        'variant_id' => $variant->id,
                        'change_qty' => $variant->stock_qty,
                        'qty_after' => $variant->stock_qty,
                        'reason' => InventoryReason::Import,
                        'reference' => 'SEED-INIT',
                        'note' => 'Nhập kho khởi tạo dữ liệu mẫu',
                        'created_by' => $admin?->id,
                    ]);
                }
            }
        }
    }
}
