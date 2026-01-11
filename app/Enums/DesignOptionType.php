<?php

namespace App\Enums;

enum DesignOptionType: string
{
    case COLOR = 'color';
    case FABRIC = 'fabric';
    case COLLAR = 'collar';
    case SLEEVE = 'sleeve';
    case BUTTON = 'button';

    public function label(): string
    {
        return match ($this) {
            self::COLOR => __('messages.Color'),
            self::FABRIC => __('messages.Fabric'),
            self::COLLAR => __('messages.Collar'),
            self::SLEEVE => __('messages.Sleeve'),
            self::BUTTON => __('messages.Button'),
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}