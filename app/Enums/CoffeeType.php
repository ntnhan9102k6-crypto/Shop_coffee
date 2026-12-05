<?php

namespace App\Enums;

enum CoffeeType: string
{
    case Beans = 'beans';
    case Ground = 'ground';
    case Instant = 'instant';
    case Equipment = 'equipment';
    case Combo = 'combo';

    public function label(): string
    {
        return match ($this) {
            self::Beans => 'Cà phê hạt',
            self::Ground => 'Cà phê bột',
            self::Instant => 'Cà phê hòa tan',
            self::Equipment => 'Dụng cụ pha chế',
            self::Combo => 'Combo / Quà tặng',
        };
    }
}
