<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'customer_id', 
        'city_id',
        'street',
        'details',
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
            $q->where('city->' . app()->getLocale(), 'like', '%' . $filters['city'] . '%');
        }
        if (!empty($filters['country'])) {
            $q->where('country', 'like', '%' . $filters['country'] . '%');
        }
        if (!empty($filters['street'])) {
            $q->where('street', 'like', '%' . $filters['street'] . '%');
        }
        if (!empty($filters['user_name'])) {
            $q->whereHas('customer.profile', fn($u) => $u->where('name', 'like', '%' . $filters['user_name'] . '%'));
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

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    // Consolidated relationship. 'user' was removed to avoid confusion.
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
// namespace App\Models;

// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
// use Illuminate\Database\Eloquent\SoftDeletes;


// class Address extends Model
// {
//     use SoftDeletes, HasFactory;

//     protected $fillable = [
//         'customer_id',
//         'city_id',
//         'street',
//         'details',
//         'is_default',
//         'latitude',
//         'longitude',
//     ];

//     protected $casts = [
//         'latitude' => 'decimal:7',
//         'longitude' => 'decimal:7',
//         'is_default' => 'boolean'
//     ];


//     public function scopeFilter(Builder $q, array $filters)
//     {
//         if (!empty($filters['city'])) {
//             $q->where('city->' . app()->getLocale(), 'like', '%' . $filters['city'] . '%');
//         }
//         if (!empty($filters['country'])) {
//             $q->where('country', 'like', '%' . $filters['country'] . '%');
//         }
//         if (!empty($filters['street'])) {
//             $q->where('street' , 'like', '%' . $filters['street'] . '%');
//         }
//         if (!empty($filters['user_name'])) {
//             $q->whereHas('user', fn($u) => $u->where('name', 'like', '%' . $filters['user_name'] . '%'));
//         }
//         return $q;
//     }
//     public function scopeSort(Builder $q, ?string $sortBy, ?string $sortDir)

//     {
//         if ($sortBy) {
//             return $q->orderBy($sortBy, $sortDir ?? 'asc');
//         }
//         return $q->orderBy('id', 'desc');
//     }

//     public function city()
//     {
//         return $this->belongsTo(City::class);
//     }
//     public function customer()
//     {
//         return $this->belongsTo(Customer::class);
//     }

//     public function orders()
//     {
//         return $this->hasMany(Order::class);
//     }

// }
