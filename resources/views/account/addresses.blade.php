@extends('layouts.app')

@section('title', 'Sổ địa chỉ – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <div class="row g-4">
        <div class="col-lg-3">
            <div class="list-group shadow-sm">
                <a href="{{ route('account.profile') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-person me-2"></i>Hồ sơ cá nhân
                </a>
                <a href="{{ route('account.orders.index') }}" class="list-group-item list-group-item-action">
                    <i class="bi bi-receipt me-2"></i>Đơn hàng của tôi
                </a>
                <a href="{{ route('account.addresses.index') }}" class="list-group-item list-group-item-action active">
                    <i class="bi bi-geo-alt me-2"></i>Sổ địa chỉ
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h1 class="h5 fw-bold text-espresso mb-3">Thêm địa chỉ giao hàng mới</h1>
                    <form method="POST" action="{{ route('account.addresses.store') }}">
                        @csrf
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="recipient" class="form-label small fw-semibold">Người nhận *</label>
                                <input type="text" id="recipient" name="recipient" value="{{ old('recipient') }}"
                                       class="form-control @error('recipient') is-invalid @enderror" required>
                                @error('recipient') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">Số điện thoại *</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-4">
                                <label for="province" class="form-label small fw-semibold">Tỉnh / Thành phố *</label>
                                <input type="text" id="province" name="province" value="{{ old('province', 'TP. Hồ Chí Minh') }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="district" class="form-label small fw-semibold">Quận / Huyện *</label>
                                <input type="text" id="district" name="district" value="{{ old('district') }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label for="ward" class="form-label small fw-semibold">Phường / Xã *</label>
                                <input type="text" id="ward" name="ward" value="{{ old('ward') }}"
                                       class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label for="detail" class="form-label small fw-semibold">Số nhà, tên đường *</label>
                                <input type="text" id="detail" name="detail" value="{{ old('detail') }}"
                                       class="form-control" required>
                            </div>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default">
                            <label class="form-check-label small" for="is_default">Đặt làm địa chỉ mặc định</label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">Thêm địa chỉ</button>
                    </form>
                </div>
            </div>

            <div class="row g-3">
                @forelse($addresses as $address)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm rounded-4 h-100 {{ $address->is_default ? 'border border-success' : '' }}">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <strong>{{ $address->recipient }}</strong>
                                        <div class="small text-muted">{{ $address->phone }}</div>
                                    </div>
                                    @if($address->is_default)
                                        <span class="badge bg-success">Mặc định</span>
                                    @endif
                                </div>
                                <p class="small mb-3">{{ $address->full_address }}</p>
                                <div class="d-flex gap-2">
                                    @if(!$address->is_default)
                                        <form method="POST" action="{{ route('account.addresses.default', $address) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-success btn-sm">Đặt mặc định</button>
                                        </form>
                                    @endif
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#confirmDeleteModal"
                                            data-action="{{ route('account.addresses.destroy', $address) }}"
                                            data-message="Xóa địa chỉ của {{ $address->recipient }}?">
                                        Xóa
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center">Bạn chưa lưu địa chỉ giao hàng nào.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@include('partials.delete-modal')
@endsection
