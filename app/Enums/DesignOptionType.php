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
            self::COLOR => __('menu.color'), 
            self::FABRIC => 'Fabric',
            self::COLLAR => 'Collar',
            self::SLEEVE => 'Sleeve',
            self::BUTTON => 'Button',
        };
    }

    /**
     * Get all values as array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}