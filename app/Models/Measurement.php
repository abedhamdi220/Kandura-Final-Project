<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Measurement extends Model
{
  use SoftDeletes,HasFactory;

    protected $fillable = [
        'user_id', 'name', 'chest', 'waist', 'sleeve',
        'shoulder', 'hip', 'height', 'notes'
    ];

    protected $casts = [
        'chest' => 'decimal:2',
        'waist' => 'decimal:2',
        'sleeve' => 'decimal:2',
        'shoulder' => 'decimal:2',
        'hip' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    
     public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function designs()
    {
        return $this->hasMany(Design::class);
    }
}
