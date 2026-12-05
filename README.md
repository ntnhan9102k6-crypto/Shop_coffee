# DrinkDrink Coffee – Hệ thống bán lẻ cà phê trực tuyến

Dự án thương mại điện tử **DrinkDrink Coffee** được xây dựng trên nền tảng **Laravel 13**, **MySQL 8.4**, **Bootstrap 5**, **Sass**, **Vite** và **Chart.js**, hỗ trợ đầy đủ tiếng Việt.

## Tính năng chính

### Khu vực khách hàng (Storefront)
- Trang chủ với Banner carousel, danh mục sản phẩm, sản phẩm nổi bật & mới nhất.
- Danh sách sản phẩm với bộ lọc theo danh mục, loại cà phê, khoảng giá, từ khóa (kèm gợi ý tìm kiếm AJAX) và sắp xếp.
- Trang chi tiết sản phẩm với chọn biến thể (khối lượng / kiểu xay), tồn kho thời gian thực, thư viện ảnh và đánh giá sản phẩm.
- Giỏ hàng hỗ trợ cả khách vãng lai (Session) và khách hàng đã đăng nhập (Database), tự động gộp giỏ khi đăng nhập.
- Đặt hàng (Checkout) với sổ địa chỉ, chọn hình thức giao hàng (Giao tận nơi / Nhận tại cửa hàng), phương thức thanh toán (COD / Chuyển khoản), áp dụng mã giảm giá (AJAX) và chống gửi trùng (`idempotency_token`).
- Quản lý tài khoản: cập nhật thông tin, đổi mật khẩu, sổ địa chỉ, theo dõi & hủy đơn hàng.

### Khu vực quản trị (`/admin`)
- **Tổng quan (Dashboard):** Thống kê doanh thu ngày/tháng, đơn chờ xác nhận, cảnh báo tồn kho thấp, biểu đồ doanh thu 7 ngày (Chart.js).
- **Đơn hàng:** Lọc đa điều kiện, xử lý chuyển trạng thái theo state machine, xác nhận thanh toán, in hóa đơn.
- **Tồn kho:** Theo dõi tồn kho theo SKU, lọc hàng sắp hết, phiếu nhập/xuất/điều chỉnh kho kèm nhật ký biến động.
- **Danh mục & Sản phẩm (Admin):** Quản lý danh mục phân cấp, sản phẩm, nhiều biến thể SKU, thư viện ảnh (chọn ảnh chính, xóa ảnh), xóa mềm.
- **Mã giảm giá (Admin):** Tạo và quản lý voucher (% hoặc cố định, đơn tối thiểu, giảm tối đa, giới hạn lượt dùng, thời gian hiệu lực).
- **Người dùng (Admin):** Phân quyền (`admin`, `staff`, `customer`) và khóa/mở khóa tài khoản.
- **Báo cáo thống kê (Admin):** Doanh thu theo khoảng ngày, top 10 sản phẩm bán chạy, hiệu quả mã giảm giá, biểu đồ Chart.js và xuất báo cáo CSV (UTF-8 BOM).
- **Nội dung & Cấu hình (Admin):** Quản lý banner, trang nội dung tĩnh, kiểm duyệt đánh giá, nhật ký hệ thống (`audit_logs`) và cấu hình cửa hàng/vận chuyển/ngân hàng.

## Yêu cầu môi trường
- PHP >= 8.3 (bật các extension: `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `gd`, `zip`)
- MySQL >= 8.0
- Node.js >= 20 & npm
- Composer

## Hướng dẫn cài đặt

```bash
# 1. Cài đặt thư viện PHP & Node
composer install
npm install

# 2. Tạo file .env và cấu hình kết nối MySQL
cp .env.example .env
php artisan key:generate

# 3. Khởi tạo cơ sở dữ liệu và dữ liệu mẫu
php artisan migrate --seed
php artisan storage:link

# 4. Biên dịch giao diện (Vite + Bootstrap 5)
npm run build

# 5. Chạy máy chủ phát triển
php artisan serve
```

## Tài khoản kiểm thử

| Vai trò | Email | Mật khẩu |
| :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin@drinkdrink.test` | `Admin@123` |
| **Nhân viên (Staff)** | `staff1@drinkdrink.test` | `Staff@123` |
| **Khách hàng (Customer)** | `customer1@drinkdrink.test` | `Customer@123` |

## Kiểm thử tự động

```bash
php artisan test
```
