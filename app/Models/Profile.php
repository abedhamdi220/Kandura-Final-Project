<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Profile extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;
    
    // تم تحديد الجدول يدوياً للتأكد (اختياري إذا اتبعت التسمية القياسية)
    protected $table = 'profiles';

    public array $translatable = ['name'];

    protected $fillable = [
        'name',
        'profile_image',
        'is_active',
        // 'userable_id', 'userable_type' تم استبدالها بـ profileable
        'profileable_id',
        'profileable_type',
        'job_title',
        'address',
        'country_id',
        'bio',
        'linkedin_url',
        'github_url',
        'twitter_url'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * العلاقة العكسية للمالك (Admin أو Customer)
     */
    public function profileable(): MorphTo
    {
        return $this->morphTo();
    }
   
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function media(): MorphOne
    {
        return $this->morphOne(Media::class, 'mediable');
    }

    /**
     * Accessor للصورة الرمزية
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->relationLoaded('media') && $this->media) {
            return $this->media->file_url;
        }

        if ($this->profile_image) {
            return asset('storage/' . $this->profile_image);
        }

        // Clean Code: Fallback image logic
        $name = $this->getTranslation('name', app()->getLocale()) ?? 'User';
        return "https://ui-avatars.com/api/?name=" . urlencode($name) . "&background=random";
    }
}