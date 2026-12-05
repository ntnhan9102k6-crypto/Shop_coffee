<?php

namespace App\Http\Controllers\Admin;

use App\Enums\InventoryReason;
use App\Exceptions\BusinessRuleException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StockAdjustRequest;
use App\Models\InventoryLog;
use App\Models\ProductVariant;
use App\Services\AuditService;
use App\Services\InventoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
        private readonly AuditService $auditService,
    ) {}

    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));
        $lowOnly = $request->boolean('low_stock');

        $variants = ProductVariant::query()
            ->with('product')
            ->whereHas('product', fn ($q) => $q->whereNull('deleted_at'))
            ->when($keyword !== '', function ($q) use ($keyword) {
                $q->where(function ($sub) use ($keyword) {
                    $sub->where('sku', 'like', "%{$keyword}%")
                        ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$keyword}%"));
                });
            })
            ->when($lowOnly, fn ($q) => $q->lowStock())
            ->orderBy('stock_qty')
            ->paginate(15, ['*'], 'variants_page')
            ->withQueryString();

        $logs = InventoryLog::query()
            ->with(['variant.product', 'creator'])
            ->latest()
            ->paginate(15, ['*'], 'logs_page')
            ->withQueryString();

        return view('admin.inventory.index', compact('variants', 'logs', 'keyword', 'lowOnly'));
    }

    public function adjust(StockAdjustRequest $request): RedirectResponse
    {
        $variant = ProductVariant::query()->with('product')->findOrFail((int) $request->validated('variant_id'));

        try {
            $log = $this->inventoryService->adjust(
                variant: $variant,
                changeQty: (int) $request->validated('change_qty'),
                reason: InventoryReason::from($request->validated('reason')),
                reference: $request->validated('reference') ?: 'MANUAL-ADJ',
                note: $request->validated('note'),
                actor: $request->user()
            );

            $this->auditService->log($request->user(), 'inventory.adjusted', 'ProductVariant', $variant->id, [
                'sku' => $variant->sku,
                'change_qty' => $log->change_qty,
                'qty_after' => $log->qty_after,
            ]);
        } catch (BusinessRuleException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Đã cập nhật tồn kho biến thể {$variant->sku} (tồn mới: {$log->qty_after}).");
    }
}
