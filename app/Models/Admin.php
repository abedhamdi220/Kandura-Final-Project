<?php

namespace App\Models;

use App\Traits\HasDeviceTokens;
use App\Traits\HasProfileSearch; // التريت الجديد
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    // أضفنا HasProfileSearch لتقليل الكود
    use Notifiable, HasRoles, HasApiTokens, HasDeviceTokens, HasProfileSearch;

    protected $guard = 'admin';

    protected $fillable = ['email', 'password', 'is_super_admin'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
        'is_super_admin' => 'boolean',
    ];

    /**
     * علاقة البروفايل الجديد
     */
    public function profile(): MorphOne
    {
        // لاحظ استخدام 'profileable' كاسم للعلاقة
        return $this->morphOne(Profile::class, 'profileable');
    }

    public function media()
    {
        return $this->morphOne(Media::class, "mediable");
    }

    /**
     * تم تبسيط الفلتر لأنه يستخدم الآن scopeSearch من التريت
     */
    public function scopeFilterAdmins($query, ?string $q = null)
    {
        $query->where('is_super_admin', false)->with('profile');

        if ($q) {
            $query->search($q); // استخدام التريت
        }

        return $query;
    }
}