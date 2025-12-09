<?php

namespace App\Models;

use App\Enums\DesignOptionType;
use Illuminate\Database\Eloquent\Builder;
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
        public function scopeFilterDesignOptions(Builder $query, ?string $type = null, ?string $search = null): Builder
    {
        if ($type) {
            $query->where('type', $type);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name->en', 'like', "%{$search}%")
                  ->orWhere('name->ar', 'like', "%{$search}%");
            });
        }
        
        return $query;
    }
}
