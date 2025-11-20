<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class DesignOption extends Model
{
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable = ['name', 'type', 'price_adjustment'];
    const TYPE_COLOR  = 'color';
    const TYPE_FABRIC = 'fabric';
    const TYPE_COLLAR = 'collar';
    const TYPE_SLEEVE = 'sleeve';
    const TYPE_BUTTON = 'button';
    public static function getTypes()
    {
        return [
            self::TYPE_COLOR  => 'لون',
            self::TYPE_FABRIC => 'نوع القماش',
            self::TYPE_COLLAR => 'ياقة (قبة)',
            self::TYPE_SLEEVE => 'كم',
            self::TYPE_BUTTON => 'أزرار',
        ];
    }
}
