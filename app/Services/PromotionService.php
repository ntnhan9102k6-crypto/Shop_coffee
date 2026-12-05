<?php

namespace App\Services;

use App\Exceptions\BusinessRuleException;
use App\Models\Promotion;

class PromotionService
{
    /**
     * Kiểm tra tính hợp lệ và tính số tiền giảm của mã khuyến mãi (IC-24, BR-05).
     *
     * @return array{promotion: Promotion, discount: int}
     *
     * @throws BusinessRuleException
     */
    public function validate(string $code, int $subtotal, bool $lockForUpdate = false): array
    {
        $normalizedCode = strtoupper(trim($code));
        if ($normalizedCode === '') {
            throw new BusinessRuleException('Vui lòng nhập mã giảm giá.');
        }

        $query = Promotion::query()->whereRaw('UPPER(code) = ?', [$normalizedCode]);
        if ($lockForUpdate) {
            $query->lockForUpdate();
        }

        $promotion = $query->first();
        if (! $promotion) {
            throw new BusinessRuleException("Mã giảm giá \"{$normalizedCode}\" không tồn tại.");
        }

        if ($promotion->status !== 'active') {
            throw new BusinessRuleException("Mã giảm giá \"{$promotion->code}\" hiện đang tạm ngưng.");
        }

        $now = now();
        if ($promotion->start_at->gt($now)) {
            throw new BusinessRuleException("Mã giảm giá \"{$promotion->code}\" chưa đến thời gian áp dụng.");
        }

        if ($promotion->end_at->lt($now)) {
            throw new BusinessRuleException("Mã giảm giá \"{$promotion->code}\" đã hết hạn sử dụng.");
        }

        if ($promotion->usage_limit !== null && $promotion->used_count >= $promotion->usage_limit) {
            throw new BusinessRuleException("Mã giảm giá \"{$promotion->code}\" đã hết lượt sử dụng.");
        }

        if ($subtotal < $promotion->min_order_amount) {
            throw new BusinessRuleException(
                'Đơn hàng cần tối thiểu '.format_vnd($promotion->min_order_amount)." để áp dụng mã \"{$promotion->code}\"."
            );
        }

        return [
            'promotion' => $promotion,
            'discount' => $promotion->calculateDiscount($subtotal),
        ];
    }
}
