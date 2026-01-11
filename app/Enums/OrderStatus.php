<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';
    case CONFIRMED = 'confirmed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => __('messages.Pending'),
            self::PROCESSING => __('messages.Processing'),
            self::COMPLETED => __('messages.Completed'),
            self::CANCELLED => __('messages.Cancelled'),
            self::CONFIRMED => __('messages.Confirmed'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}