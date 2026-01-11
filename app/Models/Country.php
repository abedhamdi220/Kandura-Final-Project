<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasFactory, HasTranslations;

    // تحديد الحقول القابلة للترجمة ليتم ارجاعها كنص حسب لغة التطبيق
    public array $translatable = ['name'];

    protected $fillable = [
        'name',
        'code',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    // علاقة الدولة مع المستخدمين
    public function users()
    {
        return $this->hasMany(User::class);
    }
    
    // علاقة الدولة مع العناوين
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}