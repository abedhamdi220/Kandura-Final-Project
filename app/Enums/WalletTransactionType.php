<?php

namespace App\Enums;

enum WalletTransactionType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
    case PAYMENT = 'payment';
    case REFUND = 'refund';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}