<?php

namespace App\Models;

use App\Traits\HasDeviceTokens;
use App\Traits\HasProfileSearch; // التريت الجديد
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Customer extends Authenticatable
{
    // أضفنا HasProfileSearch
    use Notifiable, HasRoles, HasApiTokens, HasDeviceTokens, HasProfileSearch;

    protected $guard_name = 'customer';

    protected $fillable = ['phone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function profile(): MorphOne
    {
        return $this->morphOne(Profile::class, 'profileable');
    }

    public function media()
    {
        return $this->morphOne(Media::class, "mediable");
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
    
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function reviews()
    {
       return $this->hasMany(Review::class); 
    }

    public function scopeFilterCustomers($query, ?string $q = null)
    {
        $query->with(['profile', 'permissions', 'media']);

        if ($q) {
            $query->search($q); // استخدام التريت المشترك
        }
        
        $query->latest();

        return $query;
    }
}