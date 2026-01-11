<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class User extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasTranslations;
    
    public array $translatable = ['name'];

    protected $fillable = [
        'name',
        'profile_image', // سيتم الاستغناء عنه تدريجياً لصالح Media
        'is_active',
        'email_verified_at',
        'userable_id',
        'userable_type',
        'job_title',
        'address',
        'country_id',
        'bio',
        'linkedin_url',
        'github_url',
        'twitter_url'
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // العلاقة المورفية (للأدمن أو العميل)
    public function userable()
    {
        return $this->morphTo();
    }
   
    // العلاقة مع الدولة
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    /**
     * إضافة علاقة الميديا المطلوبة لعمل MediaHelper
     */
    public function media(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable');
    }

    /**
     * دالة مساعدة لجلب رابط الصورة
     * تعطي الأولوية لنظام الميديا الجديد، ثم تعود للحقل القديم، ثم صورة افتراضية
     */
    public function getAvatarUrlAttribute()
    {
        // 1. فحص نظام الميديا الجديد (MediaHelper)
        if ($this->relationLoaded('media') && $this->media) {
            return $this->media->file_url;
        }

        // 2. فحص النظام القديم (الحقل المباشر)
        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }

        // 3. صورة افتراضية
        return "https://ui-avatars.com/api/?name=" . urlencode($this->name) . "&background=random";
    }
}