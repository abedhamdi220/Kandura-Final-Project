<?php

namespace App\Models;

use App\Enums\DesignOptionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations; // افتراض أنك تستخدم هذه المكتبة للترجمة

class DesignOption extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'type',
        'name',
        'image_path',
        'price_adjustment',
        'is_active',
    ];

    // تحديد الحقول القابلة للترجمة
    public $translatable = ['name'];

    // تحويل حقل النوع تلقائياً إلى Enum
    protected $casts = [
        'type' => DesignOptionType::class,
        'is_active' => 'boolean',
        'price_adjustment' => 'decimal:2',
    ];

    /**
     * Scope لفلترة النتائج بناءً على النوع والبحث
     */
    public function scopeFilterDesignOptions($query, $type, $search)
    {
        return $query->when($type, function ($q) use ($type) {
            $q->where('type', $type);
        })
        ->when($search, function ($q) use ($search) {
            $q->where(function ($subQ) use ($search) {
                // البحث في حقول JSON (العربية والإنجليزية)
                $subQ->where('name->ar', 'like', "%{$search}%")
                     ->orWhere('name->en', 'like', "%{$search}%");
            });
        });
    }
}