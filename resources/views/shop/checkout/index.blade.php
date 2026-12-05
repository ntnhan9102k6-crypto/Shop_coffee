@extends('layouts.app')

@section('title', 'Thanh toán đơn hàng – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold text-espresso mb-4"><i class="bi bi-credit-card me-2"></i>Thanh toán đơn hàng</h1>

    <form action="{{ route('orders.store') }}" method="POST" id="checkoutForm">
        @csrf
        <input type="hidden" name="idempotency_token" value="{{ old('idempotency_token', $idempotencyToken) }}">
        <input type="hidden" name="coupon_code" id="appliedCouponHidden" value="{{ old('coupon_code', '') }}">

        <div class="row g-4">
            <div class="col-lg-7">
                <!-- Sổ địa chỉ nhanh -->
                @if($addresses->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h2 class="h6 fw-bold text-espresso mb-3">Chọn nhanh từ sổ địa chỉ</h2>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($addresses as $addr)
                                    <button type="button"
                                            class="btn btn-outline-primary btn-sm text-start js-pick-address"
                                            data-recipient="{{ $addr->recipient }}"
                                            data-phone="{{ $addr->phone }}"
                                            data-address="{{ $addr->full_address }}">
                                        <strong>{{ $addr->recipient }}</strong> ({{ $addr->phone }})
                                        @if($addr->is_default) <span class="badge bg-success ms-1">Mặc định</span> @endif
                                        <div class="small text-muted">{{ $addr->full_address }}</div>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Thông tin nhận hàng -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold text-espresso mb-3">1. Thông tin người nhận & Hình thức nhận hàng</h2>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="recipient" class="form-label fw-semibold">Họ tên người nhận <span class="text-danger">*</span></label>
                                <input type="text" id="recipient" name="recipient"
                                       value="{{ old('recipient', $defaultAddress?->recipient ?? $user->name) }}"
                                       class="form-control @error('recipient') is-invalid @enderror" required>
                                @error('recipient') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" id="phone" name="phone"
                                       value="{{ old('phone', $defaultAddress?->phone ?? $user->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Hình thức nhận hàng <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <div class="form-check border rounded-3 p-3">
                                        <input class="form-check-input js-delivery-method" type="radio" name="delivery_method"
                                               id="delivery_delivery" value="delivery"
                                               @checked(old('delivery_method', 'delivery') === 'delivery')>
                                        <label class="form-check-label fw-semibold d-block" for="delivery_delivery">
                                            Giao hàng tận nơi
                                            <span class="d-block small text-muted fw-normal">Phí {{ format_vnd($baseShippingFee) }} (miễn phí đơn từ {{ format_vnd($freeShipThreshold) }})</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-check border rounded-3 p-3">
                                        <input class="form-check-input js-delivery-method" type="radio" name="delivery_method"
                                               id="delivery_pickup" value="pickup"
                                               @checked(old('delivery_method') === 'pickup')>
                                        <label class="form-check-label fw-semibold d-block" for="delivery_pickup">
                                            Nhận tại cửa hàng (0đ)
                                            <span class="d-block small text-muted fw-normal">{{ $storeAddress }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="shippingAddressWrapper">
                            <label for="shipping_address" class="form-label fw-semibold">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                            <textarea id="shipping_address" name="shipping_address" rows="2"
                                      class="form-control @error('shipping_address') is-invalid @enderror"
                                      placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">{{ old('shipping_address', $defaultAddress?->full_address ?? '') }}</textarea>
                            @error('shipping_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label for="note" class="form-label fw-semibold">Ghi chú đơn hàng</label>
                            <input type="text" id="note" name="note" value="{{ old('note') }}"
                                   class="form-control" placeholder="Ví dụ: Giao giờ hành chính, gọi trước khi giao...">
                        </div>
                    </div>
                </div>

                <!-- Phương thức thanh toán -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold text-espresso mb-3">2. Phương thức thanh toán</h2>

                        <div class="form-check border rounded-3 p-3 mb-2">
                            <input class="form-check-input js-payment-method" type="radio" name="payment_method" id="pm_cod" value="cod"
                                   @checked(old('payment_method', 'cod') === 'cod')>
                            <label class="form-check-label fw-semibold d-block" for="pm_cod">
                                Thanh toán khi nhận hàng (COD)
                                <span class="d-block small text-muted fw-normal">Thanh toán tiền mặt trực tiếp cho nhân viên giao hàng.</span>
                            </label>
                        </div>

                        <div class="form-check border rounded-3 p-3">
                            <input class="form-check-input js-payment-method" type="radio" name="payment_method" id="pm_bank" value="bank_transfer"
                                   @checked(old('payment_method') === 'bank_transfer')>
                            <label class="form-check-label fw-semibold d-block" for="pm_bank">
                                Chuyển khoản ngân hàng / QR
                                <span class="d-block small text-muted fw-normal">Chuyển khoản kèm nội dung là mã đơn hàng sau khi đặt.</span>
                            </label>
                        </div>

                        <div id="bankInfoBox" class="alert alert-info mt-3 mb-0 small d-none">
                            <div class="fw-bold mb-1"><i class="bi bi-bank me-1"></i>Thông tin chuyển khoản DrinkDrink Coffee:</div>
                            <div>{{ $bankInfo }}</div>
                            <div class="text-muted mt-1">Nội dung chuyển khoản sẽ là <strong>Mã đơn hàng</strong> hiển thị ở bước xác nhận.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Xem lại đơn hàng & Mã giảm giá -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 90px;">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold text-espresso mb-3">Đơn hàng của bạn ({{ $items->sum('quantity') }} sản phẩm)</h2>

                        <div class="mb-3" style="max-height: 260px; overflow-y: auto;">
                            @foreach($items as $item)
                                <div class="d-flex justify-content-between align-items-start py-2 border-bottom small">
                                    <div class="pe-2">
                                        <div class="fw-semibold">{{ $item['product']->name }}</div>
                                        <div class="text-muted">{{ $item['variant']->label }} × {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="fw-semibold text-nowrap">{{ format_vnd($item['line_total']) }}</div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Mã giảm giá (FR-CHK-03) -->
                        <div class="mb-3">
                            <label for="couponInput" class="form-label small fw-semibold">Mã giảm giá</label>
                            <div class="input-group input-group-sm">
                                <input type="text" id="couponInput" class="form-control text-uppercase"
                                       value="{{ old('coupon_code') }}" placeholder="Nhập mã (VD: GIAM10)">
                                <button type="button" id="btnApplyCoupon" class="btn btn-outline-primary">Áp dụng</button>
                            </div>
                            <div id="couponFeedback" class="small mt-1"></div>
                        </div>

                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Tạm tính</span>
                            <span class="fw-semibold">{{ format_vnd($subtotal) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-muted">Giảm giá</span>
                            <span id="discountDisplay" class="fw-semibold text-success">-0đ</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 small">
                            <span class="text-muted">Phí vận chuyển</span>
                            <span id="shippingDisplay" class="fw-semibold">{{ format_vnd($shippingFee) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold text-espresso mb-4">
                            <span>Tổng thanh toán</span>
                            <span id="totalDisplay" class="text-caramel">{{ format_vnd($subtotal + $shippingFee) }}</span>
                        </div>

                        <button type="submit" id="btnSubmitOrder" class="btn btn-primary btn-lg w-100 fw-semibold">
                            <i class="bi bi-check2-circle me-2"></i>Xác nhận đặt hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const subtotal = {{ $subtotal }};
    const baseFee = {{ $baseShippingFee }};
    const freeThreshold = {{ $freeShipThreshold }};
    let currentDiscount = 0;

    const formatVnd = (n) => new Intl.NumberFormat('vi-VN').format(Math.max(0, Math.floor(n))) + 'đ';

    const shippingAddrWrapper = document.getElementById('shippingAddressWrapper');
    const shippingAddrInput = document.getElementById('shipping_address');
    const discountDisplay = document.getElementById('discountDisplay');
    const shippingDisplay = document.getElementById('shippingDisplay');
    const totalDisplay = document.getElementById('totalDisplay');

    function getDeliveryMethod() {
        return document.querySelector('input[name="delivery_method"]:checked')?.value || 'delivery';
    }

    function recalculateSummary() {
        const method = getDeliveryMethod();
        const afterDiscount = Math.max(0, subtotal - currentDiscount);
        const fee = method === 'pickup' || afterDiscount >= freeThreshold ? 0 : baseFee;
        const total = afterDiscount + fee;

        discountDisplay.textContent = '-' + formatVnd(currentDiscount);
        shippingDisplay.textContent = formatVnd(fee);
        totalDisplay.textContent = formatVnd(total);

        if (method === 'pickup') {
            shippingAddrWrapper.classList.add('d-none');
            shippingAddrInput.required = false;
        } else {
            shippingAddrWrapper.classList.remove('d-none');
            shippingAddrInput.required = true;
        }
    }

    document.querySelectorAll('.js-delivery-method').forEach((el) => {
        el.addEventListener('change', recalculateSummary);
    });
    recalculateSummary();

    // Hiển thị thông tin chuyển khoản
    const bankBox = document.getElementById('bankInfoBox');
    function toggleBankBox() {
        const pm = document.querySelector('input[name="payment_method"]:checked')?.value;
        bankBox.classList.toggle('d-none', pm !== 'bank_transfer');
    }
    document.querySelectorAll('.js-payment-method').forEach((el) => el.addEventListener('change', toggleBankBox));
    toggleBankBox();

    // Chọn địa chỉ nhanh
    document.querySelectorAll('.js-pick-address').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.getElementById('recipient').value = btn.dataset.recipient;
            document.getElementById('phone').value = btn.dataset.phone;
            document.getElementById('shipping_address').value = btn.dataset.address;
        });
    });

    // Áp dụng mã giảm giá AJAX
    const couponBtn = document.getElementById('btnApplyCoupon');
    const couponInput = document.getElementById('couponInput');
    const couponFeedback = document.getElementById('couponFeedback');
    const couponHidden = document.getElementById('appliedCouponHidden');

    couponBtn?.addEventListener('click', async () => {
        const code = couponInput.value.trim();
        if (!code) {
            currentDiscount = 0;
            couponHidden.value = '';
            couponFeedback.innerHTML = '<span class="text-muted">Đã bỏ mã giảm giá.</span>';
            recalculateSummary();
            return;
        }

        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const res = await fetch('{{ route('checkout.apply-coupon') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ code, delivery_method: getDeliveryMethod() }),
        });
        const payload = await res.json();

        if (res.ok && payload.success) {
            currentDiscount = payload.data.discount;
            couponHidden.value = payload.data.code;
            couponFeedback.innerHTML = `<span class="text-success fw-semibold">${payload.message}</span>`;
        } else {
            currentDiscount = 0;
            couponHidden.value = '';
            couponFeedback.innerHTML = `<span class="text-danger">${payload.message || 'Mã giảm giá không hợp lệ.'}</span>`;
        }
        recalculateSummary();
    });

    // Chống bấm gửi lặp nhiều lần (BR-18)
    document.getElementById('checkoutForm')?.addEventListener('submit', () => {
        const btn = document.getElementById('btnSubmitOrder');
        if (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý đơn hàng...';
        }
    });
});
</script>
@endpush
