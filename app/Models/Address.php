<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Address extends Model
{
    use SoftDeletes, HasFactory, HasTranslations;
    public array $translatable = ['country','city','street'];
    protected $fillable = [
        'user_id',
        'country',
        'city',
        'street',
        'house_number',
        'is_default',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_default' => 'boolean'
    ];


    public function scopeFilter(Builder $q, array $filters)
    {
        if (!empty($filters['city'])) {
            $q->where('city->'.app()->getLocale(), 'like', '%' . $filters['city'] . '%');
        }
        if (!empty($filters['country'])) {
            $q->where('country->'.app()->getLocale(), 'like', '%' . $filters['country'] . '%');
        }
        if (!empty($filters['street'])) {
            $q->where('street->'.app()->getLocale(), 'like', '%' . $filters['street'] . '%');
        }
        if (!empty($filters['user_name'])) {
            $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $filters['user_name'] . '%'));
        }
        return $q;
    }
    public function scopeSort(Builder $q, ?string $sortBy, ?string $sortDir)

    {
        if ($sortBy) {
            return $q->orderBy($sortBy, $sortDir ?? 'asc');
        }
        return $q->orderBy('id', 'desc');
    }
 

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function media()
    {
        return $this->morphMany(Media::class, "mediable");
    }
}
