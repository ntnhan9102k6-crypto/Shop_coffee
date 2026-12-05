<?php

namespace App\Enums;

enum InventoryReason: string
{
    case Import = 'import';
    case Order = 'order';
    case Cancel = 'cancel';
    case Adjust = 'adjust';
    case Return = 'return';

    public function label(): string
    {
        return match ($this) {
            self::Import => 'Nhập kho',
            self::Order => 'Xuất bán đơn hàng',
            self::Cancel => 'Hoàn tồn hủy đơn',
            self::Adjust => 'Điều chỉnh kiểm kho',
            self::Return => 'Hoàn trả giao thất bại',
        };
    }
}
