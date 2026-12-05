<?php

namespace App\Services;

use App\Enums\DeliveryMethod;
use App\Models\Setting;

class ShippingService
{
    public function baseFee(): int
    {
        return max(0, (int) Setting::getValue('shipping_fee', 25000));
    }

    public function freeShipThreshold(): int
    {
        return max(0, (int) Setting::getValue('free_ship_threshold', 500000));
    }

    public function storeAddress(): string
    {
        return (string) Setting::getValue(
            'store_address',
            '140 Lê Trọng Tấn, Phường Tây Thạnh, Quận Tân Phú, TP. Hồ Chí Minh'
        );
    }

    /**
     * Tính phí giao hàng theo BR-07:
     * - Nhận tại cửa hàng: 0đ
     * - Giao tận nơi: miễn phí khi tạm tính sau giảm giá >= ngưỡng; ngược lại phí cố định.
     */
    public function calculateFee(DeliveryMethod $method, int $afterDiscountSubtotal): int
    {
        if ($method === DeliveryMethod::Pickup) {
            return 0;
        }

        if ($afterDiscountSubtotal >= $this->freeShipThreshold()) {
            return 0;
        }

        return $this->baseFee();
    }
}
