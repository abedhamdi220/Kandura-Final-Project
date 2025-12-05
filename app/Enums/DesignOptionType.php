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
            self::COLOR => 'color',
            self::FABRIC => ' fabric',
            self::COLLAR => 'collar ',
            self::SLEEVE => 'sleeve',
            self::BUTTON => 'button',
        };
    }
}
