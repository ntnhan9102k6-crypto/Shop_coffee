<footer class="bg-espresso text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5 class="fw-bold d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-cup-hot-fill text-warning"></i>
                    DrinkDrink Coffee
                </h5>
                <p class="text-white-50 small">
                    Website bán cà phê rang mộc nguyên chất, cà phê bột pha phin, espresso và dụng cụ pha chế chuẩn vị Việt Nam.
                </p>
                <p class="small text-white-50 mb-1"><i class="bi bi-geo-alt me-2"></i>140 Lê Trọng Tấn, P. Tây Thạnh, Q. Tân Phú, TP.HCM</p>
                <p class="small text-white-50 mb-1"><i class="bi bi-telephone me-2"></i>028 3816 3318</p>
                <p class="small text-white-50 mb-0"><i class="bi bi-envelope me-2"></i>hello@drinkdrink.test</p>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="fw-bold mb-3">Danh mục nổi bật</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('categories.show', 'ca-phe-hat') }}" class="text-white-50 text-decoration-none">Cà phê hạt nguyên chất</a></li>
                    <li class="mb-2"><a href="{{ route('categories.show', 'ca-phe-bot') }}" class="text-white-50 text-decoration-none">Cà phê bột pha phin / Espresso</a></li>
                    <li class="mb-2"><a href="{{ route('categories.show', 'ca-phe-hoa-tan') }}" class="text-white-50 text-decoration-none">Cà phê hòa tan</a></li>
                    <li class="mb-2"><a href="{{ route('categories.show', 'dung-cu-pha-che') }}" class="text-white-50 text-decoration-none">Dụng cụ pha chế</a></li>
                    <li><a href="{{ route('categories.show', 'combo-qua-tang') }}" class="text-white-50 text-decoration-none">Combo & Quà tặng</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="fw-bold mb-3">Thông tin & Chính sách</h6>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="{{ route('pages.show', 'gioi-thieu') }}" class="text-white-50 text-decoration-none">Giới thiệu cửa hàng</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'chinh-sach-giao-hang') }}" class="text-white-50 text-decoration-none">Chính sách giao hàng & Đổi trả</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'chinh-sach-bao-mat') }}" class="text-white-50 text-decoration-none">Chính sách bảo mật</a></li>
                    <li class="mb-2"><a href="{{ route('pages.show', 'faq') }}" class="text-white-50 text-decoration-none">Câu hỏi thường gặp (FAQ)</a></li>
                    <li><a href="{{ route('pages.show', 'lien-he') }}" class="text-white-50 text-decoration-none">Liên hệ hỗ trợ</a></li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center small text-white-50">
            <span>© {{ date('Y') }} DrinkDrink Coffee. Đồ án Lập trình mã nguồn mở (Laravel).</span>
            <span>Tiền tệ: VND (đ) • Giờ mở cửa: 07:00 – 22:00</span>
        </div>
    </div>
</footer>
