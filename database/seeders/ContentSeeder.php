<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Page;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $banners = [
            [
                'title' => 'Arabica Cầu Đất – Mùa Thu Hoạch Mới',
                'subtitle' => 'Hương hoa thanh tao, hậu vị ngọt dịu – Rang mới mỗi tuần tại xưởng DrinkDrink.',
                'image_path' => 'images/banners/banner-arabica.svg',
                'link_url' => '/categories/ca-phe-hat',
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'title' => 'Ưu Đãi 10% Cho Đơn Đầu Tiên – Mã GIAM10',
                'subtitle' => 'Áp dụng toàn bộ cà phê hạt, cà phê bột và dụng cụ pha chế. Miễn phí giao đơn từ 500.000đ.',
                'image_path' => 'images/banners/banner-espresso.svg',
                'link_url' => '/products',
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'title' => 'Combo Quà Tặng Tinh Tế DrinkDrink',
                'subtitle' => 'Kết hợp cà phê đặc sản Việt Nam cùng phin nhôm khắc laser sang trọng.',
                'image_path' => 'images/banners/banner-combo.svg',
                'link_url' => '/categories/combo-qua-tang',
                'start_at' => now()->subDays(7),
                'end_at' => now()->addMonths(6),
                'status' => 'active',
                'sort_order' => 3,
            ],
        ];

        foreach ($banners as $banner) {
            Banner::query()->updateOrCreate(
                ['title' => $banner['title']],
                $banner
            );
        }

        $pages = [
            [
                'slug' => 'gioi-thieu',
                'title' => 'Giới thiệu về DrinkDrink Coffee',
                'content' => <<<'HTML'
<h4>Hành trình hạt cà phê rang mộc chuẩn vị</h4>
<p><strong>DrinkDrink Coffee</strong> ra đời với mong muốn mang những mẻ cà phê rang mộc tươi mới từ cao nguyên Cầu Đất, Buôn Ma Thuột và Gia Lai đến tận tách cà phê mỗi sáng của bạn.</p>
<p>Chúng tôi kiểm soát chặt chẽ từ khâu tuyển chọn trái chín, sơ chế ướt/honey/natural cho đến hồ sơ rang (roast profile) phù hợp với cả gu pha phin truyền thống lẫn Espresso hiện đại.</p>
<ul>
    <li>100% cà phê nguyên chất, không tẩm hương liệu hóa học.</li>
    <li>Rang mới hằng tuần, đóng gói van một chiều giữ trọn hương thơm.</li>
    <li>Tư vấn chọn độ xay phù hợp miễn phí theo dụng cụ pha của khách hàng.</li>
</ul>
HTML,
                'status' => 'active',
            ],
            [
                'slug' => 'lien-he',
                'title' => 'Liên hệ DrinkDrink Coffee',
                'content' => <<<'HTML'
<h4>Thông tin cửa hàng & Xưởng rang</h4>
<p>Quý khách có thể ghé trực tiếp cửa hàng để thử nếm (cupping) và nhận đơn đặt trực tuyến:</p>
<ul>
    <li><strong>Địa chỉ:</strong> 140 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, TP. Hồ Chí Minh</li>
    <li><strong>Hotline:</strong> 028 3816 3318</li>
    <li><strong>Email:</strong> hello@drinkdrink.test</li>
    <li><strong>Giờ mở cửa:</strong> 07:00 – 22:00 (Thứ 2 – Chủ nhật)</li>
</ul>
HTML,
                'status' => 'active',
            ],
            [
                'slug' => 'chinh-sach-giao-hang',
                'title' => 'Chính sách giao hàng & Đổi trả',
                'content' => <<<'HTML'
<h4>1. Phí vận chuyển</h4>
<ul>
    <li>Giao hàng tận nơi đồng giá <strong>25.000đ</strong> toàn quốc.</li>
    <li><strong>Miễn phí vận chuyển</strong> cho đơn hàng có tạm tính sau giảm giá từ <strong>500.000đ</strong> trở lên.</li>
    <li>Nhận tại cửa hàng (140 Lê Trọng Tấn, Tân Phú, TP.HCM): <strong>0đ</strong>.</li>
</ul>
<h4>2. Chính sách hủy đơn và đổi trả</h4>
<p>Khách hàng có thể tự hủy đơn trực tiếp trên website khi đơn đang ở trạng thái <em>Chờ xác nhận</em>. Sau khi đơn đã được xác nhận hoặc bàn giao vận chuyển, vui lòng liên hệ hotline 028 3816 3318 để được nhân viên hỗ trợ.</p>
HTML,
                'status' => 'active',
            ],
            [
                'slug' => 'chinh-sach-bao-mat',
                'title' => 'Chính sách bảo mật thông tin',
                'content' => <<<'HTML'
<h4>Cam kết bảo vệ thông tin cá nhân</h4>
<p>DrinkDrink Coffee chỉ thu thập họ tên, email, số điện thoại và địa chỉ giao hàng nhằm mục đích xử lý đơn hàng, thông báo trạng thái giao nhận và hỗ trợ sau bán hàng.</p>
<p>Mật khẩu người dùng được mã hóa một chiều an toàn; chúng tôi tuyệt đối không chia sẻ hay mua bán dữ liệu khách hàng cho bên thứ ba.</p>
HTML,
                'status' => 'active',
            ],
            [
                'slug' => 'faq',
                'title' => 'Câu hỏi thường gặp (FAQ)',
                'content' => <<<'HTML'
<div class="mb-3">
    <h5>Cà phê đặt xong bao lâu được xay và giao?</h5>
    <p>Cà phê được xay theo đúng yêu cầu (nguyên hạt, xay phin, xay espresso) ngay trước khi đóng gói và bàn giao vận chuyển trong vòng 24 giờ làm việc.</p>
</div>
<div class="mb-3">
    <h5>Tôi có thể thanh toán bằng hình thức nào?</h5>
    <p>Hệ thống hỗ trợ Thanh toán khi nhận hàng (COD) và Chuyển khoản ngân hàng / QR (nhân viên đối chiếu và xác nhận đơn nhanh chóng).</p>
</div>
<div>
    <h5>Làm sao để sử dụng mã giảm giá?</h5>
    <p>Tại bước Thanh toán, bạn nhập mã ưu đãi vào ô "Mã giảm giá" và bấm Áp dụng để hệ thống tự động trừ vào tổng thanh toán.</p>
</div>
HTML,
                'status' => 'active',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->updateOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }
    }
}
