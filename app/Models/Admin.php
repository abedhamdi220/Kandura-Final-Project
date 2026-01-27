<?php

namespace App\Models;

use App\Traits\HasDeviceTokens;
use App\Traits\HasProfileSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable, HasRoles, HasApiTokens, HasDeviceTokens, HasProfileSearch;

    protected $guard = 'admin';

    protected $fillable = ['email', 'password', 'is_super_admin'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
        'is_super_admin' => 'boolean',
    ];

    public function profile(): MorphOne
    {
        return $this->morphOne(Profile::class, 'profileable');
    }

    public function scopeFilterAdmins(Builder $query, ?string $q = null): Builder
    {
        $query->where('is_super_admin', false)->with('profile.media');

        if ($q) {
            $query->search($q);
        }

        return $query;
    }
}