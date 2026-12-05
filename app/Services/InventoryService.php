<?php

namespace App\Services;

use App\Enums\InventoryReason;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\OutOfStockException;
use App\Models\InventoryLog;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    /**
     * Điều chỉnh tồn kho nguyên tử và ghi inventory_logs (IC-18, IC-19, FR-STK-02).
     *
     * @throws OutOfStockException|BusinessRuleException
     */
    public function adjust(
        ProductVariant $variant,
        int $changeQty,
        InventoryReason $reason,
        ?string $reference = null,
        ?string $note = null,
        ?User $actor = null,
        bool $alreadyLocked = false
    ): InventoryLog {
        if ($changeQty === 0) {
            throw new BusinessRuleException('Số lượng điều chỉnh tồn kho phải khác 0.');
        }

        $callback = function () use ($variant, $changeQty, $reason, $reference, $note, $actor, $alreadyLocked) {
            $lockedVariant = $alreadyLocked
                ? $variant
                : ProductVariant::query()->whereKey($variant->id)->lockForUpdate()->firstOrFail();

            $newQty = $lockedVariant->stock_qty + $changeQty;
            if ($newQty < 0) {
                throw new OutOfStockException(
                    "Sản phẩm \"{$lockedVariant->product?->name} ({$lockedVariant->label})\" chỉ còn {$lockedVariant->stock_qty} sản phẩm trong kho."
                );
            }

            $lockedVariant->stock_qty = $newQty;
            $lockedVariant->save();

            return InventoryLog::query()->create([
                'variant_id' => $lockedVariant->id,
                'change_qty' => $changeQty,
                'qty_after' => $newQty,
                'reason' => $reason,
                'reference' => $reference,
                'note' => $note,
                'created_by' => $actor?->id,
            ]);
        };

        return $alreadyLocked ? $callback() : DB::transaction($callback);
    }
}
