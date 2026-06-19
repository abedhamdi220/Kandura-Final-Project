<?php

namespace App\Enums;

enum WalletTransactionType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
    case PAYMENT = 'payment';
    case REFUND = 'refund';

    public function label(): string
    {
        return match ($this) {
            self::DEPOSIT => __('messages.Deposit'),
            self::WITHDRAW => __('messages.Withdraw'),
            self::PAYMENT => __('messages.Payment'),
            self::REFUND => __('messages.Refund'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}