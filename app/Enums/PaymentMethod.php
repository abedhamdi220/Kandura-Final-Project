<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case WALLET = 'wallet';
    case CARD = 'card';
      case ADMIN = 'admin'; 


    public function label(): string
    {
        return match ($this) {
            self::CASH => __('messages.Cash on Delivery'),
            self::WALLET => __('messages.Wallet Balance'),
            self::CARD => __('messages.Credit Card'),
            self::ADMIN => __('messages.Admin Adjustment'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
