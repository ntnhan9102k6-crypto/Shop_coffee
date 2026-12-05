<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Unpaid = 'unpaid';
    case CodPending = 'cod_pending';
    case Paid = 'paid';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Chưa thanh toán',
            self::CodPending => 'Chờ thu hộ (COD)',
            self::Paid => 'Đã thanh toán',
            self::Refunded => 'Đã hoàn tiền',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Unpaid => 'bg-warning text-dark',
            self::CodPending => 'bg-info text-dark',
            self::Paid => 'bg-success',
            self::Refunded => 'bg-secondary',
        };
    }
}
