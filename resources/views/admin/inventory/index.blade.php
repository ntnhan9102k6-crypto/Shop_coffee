@extends('layouts.admin')

@section('title', 'Quản lý tồn kho')
@section('page_title', 'Tồn kho & Nhật ký xuất nhập')

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
                <span class="fw-bold">Danh sách tồn kho theo SKU</span>
                <form method="GET" action="{{ route('admin.inventory.index') }}" class="d-flex gap-2 align-items-center">
                    <input type="text" name="q" value="{{ $keyword }}" class="form-control form-control-sm" placeholder="Tìm SKU hoặc tên SP...">
                    <div class="form-check form-check-inline mb-0 text-nowrap small">
                        <input class="form-check-input" type="checkbox" id="low_stock" name="low_stock" value="1" @checked($lowOnly)>
                        <label class="form-check-label" for="low_stock">Sắp hết</label>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary">Lọc</button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Sản phẩm / Biến thể</th>
                                <th class="text-center">Tồn kho</th>
                                <th class="text-center">Ngưỡng</th>
                                <th class="text-end">Điều chỉnh nhanh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($variants as $variant)
                                @php $isLow = $variant->stock_qty < $variant->low_stock_threshold; @endphp
                                <tr>
                                    <td><code>{{ $variant->sku }}</code></td>
                                    <td>
                                        <div class="fw-semibold">{{ $variant->product->name }}</div>
                                        <div class="text-muted">{{ $variant->label }}</div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $isLow ? 'bg-danger' : 'bg-success' }} fs-6">{{ $variant->stock_qty }}</span>
                                    </td>
                                    <td class="text-center text-muted">{{ $variant->low_stock_threshold }}</td>
                                    <td class="text-end">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary select-variant-btn"
                                                data-id="{{ $variant->id }}"
                                                data-label="{{ $variant->sku }} - {{ $variant->product->name }} ({{ $variant->label }})">
                                            Chọn nhập/xuất
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Không có biến thể nào phù hợp.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($variants->hasPages())
                <div class="card-footer bg-white">
                    {{ $variants->links() }}
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 fw-bold">Phiếu điều chỉnh / Nhập kho</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.inventory.adjust') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="variant_id" class="form-label small fw-semibold">Chọn biến thể <span class="text-danger">*</span></label>
                        <select id="variant_id" name="variant_id" class="form-select @error('variant_id') is-invalid @enderror" required>
                            <option value="">-- Chọn từ danh sách bên trái hoặc tại đây --</option>
                            @foreach($variants as $variant)
                                <option value="{{ $variant->id }}" @selected(old('variant_id') == $variant->id)>
                                    {{ $variant->sku }} - {{ $variant->product->name }} ({{ $variant->label }}) [Tồn: {{ $variant->stock_qty }}]
                                </option>
                            @endforeach
                        </select>
                        @error('variant_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="reason" class="form-label small fw-semibold">Lý do <span class="text-danger">*</span></label>
                            <select id="reason" name="reason" class="form-select @error('reason') is-invalid @enderror" required>
                                <option value="import" @selected(old('reason') === 'import')>Nhập kho (+)</option>
                                <option value="adjust" @selected(old('reason') === 'adjust')>Kiểm kho / Điều chỉnh (+/-)</option>
                                <option value="return" @selected(old('reason') === 'return')>Hoàn trả (+)</option>
                            </select>
                            @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label for="change_qty" class="form-label small fw-semibold">Số lượng (+/-) <span class="text-danger">*</span></label>
                            <input type="number" id="change_qty" name="change_qty" value="{{ old('change_qty') }}"
                                   placeholder="VD: 20 hoặc -5" class="form-control @error('change_qty') is-invalid @enderror" required>
                            @error('change_qty')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="reference" class="form-label small fw-semibold">Mã tham chiếu</label>
                        <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                               placeholder="VD: PN-2026-01" class="form-control @error('reference') is-invalid @enderror">
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label small fw-semibold">Ghi chú</label>
                        <textarea id="note" name="note" rows="2" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-down me-1"></i>Xác nhận cập nhật kho
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 fw-bold">Nhật ký biến động kho gần nhất</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Lý do</th>
                                <th class="text-end">Thay đổi</th>
                                <th class="text-end">Tồn sau</th>
                                <th>Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td><code>{{ $log->variant?->sku ?? '—' }}</code></td>
                                    <td>
                                        <div>{{ $log->reason->label() }}</div>
                                        @if($log->reference)
                                            <div class="text-muted" style="font-size: 0.75rem;">{{ $log->reference }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold {{ $log->change_qty > 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $log->change_qty > 0 ? '+' . $log->change_qty : $log->change_qty }}
                                    </td>
                                    <td class="text-end">{{ $log->qty_after }}</td>
                                    <td class="text-muted">{{ $log->created_at->format('d/m H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Chưa có nhật ký kho.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($logs->hasPages())
                <div class="card-footer bg-white">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('variant_id');
    document.querySelectorAll('.select-variant-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (select) {
                select.value = btn.getAttribute('data-id');
                document.getElementById('change_qty')?.focus();
            }
        });
    });
});
</script>
@endpush
