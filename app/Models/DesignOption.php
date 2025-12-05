<?php

namespace App\Models;

use App\Enums\DesignOptionType;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class DesignOption extends Model
{
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable = ['name', 'type','is_active'];

        protected $casts = [
        'type' => DesignOptionType::class,
        'is_active' => 'boolean',
        ];
}
