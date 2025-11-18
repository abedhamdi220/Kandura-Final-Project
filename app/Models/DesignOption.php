<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignOption extends Model
{
    use HasFactory;
   protected $fillable = ['name', 'type', 'image_url', 'is_active', 'meta'];

    protected $casts = [
        'is_active' => 'boolean',
        'meta' => 'array',
    ];

    public function selections()
    {
        return $this->hasMany(DesignOptionSelection::class);
    }
}
