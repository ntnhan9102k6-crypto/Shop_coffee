<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InventoryReason;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VariantRequest;
use App\Models\InventoryLog;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VariantController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
    ) {}

    public function store(VariantRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $product, $data) {
            $variant = $product->variants()->create([
                'sku' => strtoupper(trim($data['sku'])),
                'weight_gram' => $data['weight_gram'] ?? null,
                'grind_type' => isset($data['grind_type']) && trim($data['grind_type']) !== '' ? trim($data['grind_type']) : null,
                'price' => (int) $data['price'],
                'stock_qty' => (int) $data['stock_qty'],
                'low_stock_threshold' => (int) ($data['low_stock_threshold'] ?? 10),
                'status' => $data['status'],
            ]);

            if ($variant->stock_qty > 0) {
                InventoryLog::query()->create([
                    'variant_id' => $variant->id,
                    'change_qty' => $variant->stock_qty,
                    'qty_after' => $variant->stock_qty,
                    'reason' => InventoryReason::Import,
                    'reference' => 'INIT-VARIANT',
                    'note' => 'Khởi tạo tồn kho biến thể mới',
                    'created_by' => $request->user()->id,
                ]);
            }

            $this->auditService->log($request->user(), 'variant.created', 'ProductVariant', $variant->id, [
                'sku' => $variant->sku,
                'price' => $variant->price,
            ]);
        });

        return back()->with('success', 'Đã thêm biến thể mới cho sản phẩm.');
    }

    public function update(VariantRequest $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validated();
        $oldPrice = $variant->price;
        $oldStock = $variant->stock_qty;
        $newStock = (int) $data['stock_qty'];

        DB::transaction(function () use ($request, $variant, $data, $oldPrice, $oldStock, $newStock) {
            $variant->update([
                'sku' => strtoupper(trim($data['sku'])),
                'weight_gram' => $data['weight_gram'] ?? null,
                'grind_type' => isset($data['grind_type']) && trim($data['grind_type']) !== '' ? trim($data['grind_type']) : null,
                'price' => (int) $data['price'],
                'stock_qty' => $newStock,
                'low_stock_threshold' => (int) ($data['low_stock_threshold'] ?? $variant->low_stock_threshold),
                'status' => $data['status'],
            ]);

            if ($newStock !== $oldStock) {
                InventoryLog::query()->create([
                    'variant_id' => $variant->id,
                    'change_qty' => $newStock - $oldStock,
                    'qty_after' => $newStock,
                    'reason' => InventoryReason::Adjust,
                    'reference' => 'ADMIN-EDIT',
                    'note' => 'Điều chỉnh tồn trực tiếp khi sửa biến thể',
                    'created_by' => $request->user()->id,
                ]);
            }

            if ($oldPrice !== $variant->price) {
                $this->auditService->log($request->user(), 'variant.price_updated', 'ProductVariant', $variant->id, [
                    'sku' => $variant->sku,
                    'old_price' => $oldPrice,
                    'new_price' => $variant->price,
                ]);
            }
        });

        return back()->with('success', "Đã cập nhật biến thể {$variant->sku}.");
    }

    public function destroy(Request $request, ProductVariant $variant): RedirectResponse
    {
        $product = $variant->product;
        if ($product && $product->status === ProductStatus::Active) {
            $otherActive = $product->variants()
                ->whereKeyNot($variant->id)
                ->where('status', 'active')
                ->count();
            if ($otherActive < 1) {
                return back()->with('error', 'Sản phẩm đang kinh doanh phải còn ít nhất 1 biến thể hoạt động.');
            }
        }

        $sku = $variant->sku;
        $id = $variant->id;
        $variant->delete();

        $this->auditService->log($request->user(), 'variant.soft_deleted', 'ProductVariant', $id, ['sku' => $sku]);

        return back()->with('success', "Đã xóa mềm biến thể {$sku}.");
    }
}
