<?php

namespace App\Models;

use App\Enums\DesignOptionType;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class DesignOption extends Model
{
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable = ['name', 'type', 'price_adjustment'];

        protected $casts = [
        'type' => DesignOptionType::class,
        'price_adjustment' => 'decimal:2',
        'is_active' => 'boolean',
        ];
}
