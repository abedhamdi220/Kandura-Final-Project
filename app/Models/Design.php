<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Design extends Model
{
   use SoftDeletes,HasFactory;

    protected $fillable = [
        'user_id', 'measurement_id', 'title', 'fabric', 'color',
        'quantity', 'unit_price', 'embroidery_details', 'notes',
        'images', 'is_active'
    ];

    protected $casts = [
        'images' => 'array',
        'is_active' => 'boolean',
        'unit_price' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function measurement()
    {
        return $this->belongsTo(Measurement::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class)
            ->withPivot(['quantity','unit_price','subtotal','notes'])
            ->withTimestamps();
    }

    public function optionSelections()
    {
        return $this->hasMany(DesignOptionSelection::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
