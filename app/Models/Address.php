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
        'country_id', // الحقل الجديد
        'city_id',
        'street',
        'details',
        'is_default',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'is_default' => 'boolean'
    ];

    // العلاقات
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Scopes (تم تحديث الفلترة لتعتمد على العلاقة بدلاً من النص)
    public function scopeFilter(Builder $q, array $filters)
    {
        if (!empty($filters['q'])) {
            $q->where(function($sub) use ($filters) {
                $sub->where('street', 'like', '%' . $filters['q'] . '%')
                    ->orWhere('details', 'like', '%' . $filters['q'] . '%')
                    ->orWhereHas('customer.profile', function($u) use ($filters) {
                        $u->where('name->' . app()->getLocale(), 'like', '%' . $filters['q'] . '%');
                    });
            });
        }

        if (!empty($filters['city'])) {
            if (is_numeric($filters['city'])) {
                $q->where('city_id', $filters['city']);
            } else {
                $q->whereHas('city', function ($query) use ($filters) {
                    $query->where('name->' . app()->getLocale(), 'like', '%' . $filters['city'] . '%');
                });
            }
        }

        // تحديث فلتر الدولة ليدعم ال ID أو البحث بالاسم عبر العلاقة
        if (!empty($filters['country'])) {
            if (is_numeric($filters['country'])) {
                $q->where('country_id', $filters['country']);
            } else {
                $q->whereHas('country', function ($query) use ($filters) {
                     $query->where('name->' . app()->getLocale(), 'like', '%' . $filters['country'] . '%');
                });
            }
        }

        if (!empty($filters['street'])) {
            $q->where('street', 'like', '%' . $filters['street'] . '%');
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
}