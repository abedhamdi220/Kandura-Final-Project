<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use MichaelRubel\Couponables\Traits\HasCoupons;
use Spatie\Permission\Traits\HasRoles;

class Customer extends Authenticatable
{
    use Notifiable, HasRoles, HasApiTokens, HasCoupons;

    protected $guard_name = 'customer';

    protected $fillable = ['phone', 'password'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function scopeFilterCustomers($query, ?string $q = null)
    {
        // التحميل المسبق للعلاقات المطلوبة
        $query->with(['profile', 'permissions', 'media']);

        if ($q) {
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('id', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhereHas('profile', function ($p) use ($q) {
                        $p->where('name', 'like', "%{$q}%");
                    });
            });
        }
        $query->latest();

        return $query;
    }
    public function profile(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
    public function media()
    {
        return $this->morphMany(Media::class, "mediable");
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    public function getWallet()
    {
        return $this->wallet ?? $this->wallet()->create(['balance' => 0]);
    }
}
