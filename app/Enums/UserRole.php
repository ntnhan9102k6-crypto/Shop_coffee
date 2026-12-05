<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Customer = 'customer';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Quản trị viên',
            self::Staff => 'Nhân viên',
            self::Customer => 'Khách hàng',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Admin => 'bg-danger',
            self::Staff => 'bg-primary',
            self::Customer => 'bg-secondary',
        };
    }
}
