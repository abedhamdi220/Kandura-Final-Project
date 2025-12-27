<?php

namespace App\Models;

use App\Traits\HasDeviceTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Admin extends Authenticatable
{
    use Notifiable,HasRoles,HasApiTokens, HasDeviceTokens;

    protected $guard = 'admin';

    protected $fillable = ['email', 'password','is_super_admin'];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'hashed',
        'is_super_admin' => 'boolean',
    ];

    public function scopeFilterAdmins($query, ?string $q = null)
    {
      
        $query->where('is_super_admin', false)->with('profile');

        if ($q) {
            $query->where(function ($qBuilder) use ($q) {
                $qBuilder->where('email', 'like', "%{$q}%")
                    ->orWhereHas('profile', function ($p) use ($q) {
                        $p->where('name->en', 'like', "%{$q}%")
                            ->orWhere('name->ar', 'like', "%{$q}%");
                    });
            });
        }

        return $query;
    }
    public function profile(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }
    public function media()
    {
        return $this->morphOne(Media::class, "mediable");
    }
     public function scopeSearch($query, $term)
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($sub) use ($term) {
            $sub->where('email', 'like', "%{$term}%")
                ->orWhereHas('profile', function ($p) use ($term) {
                    $p->where('name->en', 'like', "%{$term}%")
                        ->orWhere('name->ar', 'like', "%{$term}%");
                });
        });
    }
}