<?php

namespace App\Enums;

enum CouponType: string
{
    case FIXED = 'fixed';
    case PERCENTAGE = 'percentage';


    public function label(): string
    {
        return match ($this) {
            self::FIXED => __('messages.fixed'),
            self::PERCENTAGE => __('messages.percentage'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
