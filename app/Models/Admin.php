<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable,HasRoles,HasApiTokens;

    protected $guard = 'admin';

    protected $fillable = ['email', 'password'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
        'is_super_admin' => 'boolean',
    ];

    public function profile(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }
}
