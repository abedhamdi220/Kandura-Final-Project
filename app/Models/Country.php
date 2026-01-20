<?php

namespace App\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Country extends Model
{
    use HasFactory, HasTranslations;

    public array $translatable = ['name'];

    protected $fillable = [
        'name',
        'code',
        'is_default'
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function profiles()
    {
        return $this->hasMany(Profile::class);
    }
    
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }
}