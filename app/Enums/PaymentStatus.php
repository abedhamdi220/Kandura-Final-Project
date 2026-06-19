<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PAID = 'paid';
    case UNPAID = 'unpaid';

    public function label(): string
    {
        return match ($this) {
            self::PAID => __('messages.Paid'),
            self::UNPAID => __('messages.Unpaid'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}