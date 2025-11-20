<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Customer extends Authenticatable
{
    use Notifiable,HasRoles,HasApiTokens;

    protected $guard = 'customer';

    protected $fillable = ['phone', 'password'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
    ];


    public function profile(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }
     public function reviews()
    {
        return $this->hasMany(Review::class);
    }
       public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
       public function orders()
    {
        return $this->hasMany(Order::class);
    }
      public function designs()
    {
        return $this->hasMany(Design::class);
    }
      public function measurements()
    {
        return $this->hasMany(Measurement::class);
    }
      public function addresses()
    {
        return $this->hasMany(Address::class);
    }
     public function media()
    {
        return $this->morphMany(Media::class, "mediable");
    }
}
