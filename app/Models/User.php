<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Translatable\HasTranslations;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens, SoftDeletes, HasTranslations;
    public array $translatable = ['name'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'profile_image',
        'is_active',
        'email_verified_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
       
    ];
    public function media()
    {
        return $this->morphMany(Media::class, "mediable");
    }
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
    public function measurements()
    {
        return $this->hasMany(Measurement::class);
    }
    public function designs()
    {
        return $this->hasMany(Design::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
