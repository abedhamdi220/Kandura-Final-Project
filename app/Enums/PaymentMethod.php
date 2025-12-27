<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case WALLET = 'wallet';
    case CARD = 'card';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}