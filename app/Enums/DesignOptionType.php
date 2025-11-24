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
            self::COLOR => 'لون',
            self::FABRIC => 'نوع القماش',
            self::COLLAR => 'ياقة (قبة)',
            self::SLEEVE => 'كم',
            self::BUTTON => 'أزرار',
        };
    }
}
