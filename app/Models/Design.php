<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Design extends Model
{
    use HasFactory, HasTranslations, SoftDeletes;

    public $translatable = ['name', 'description'];

    protected $fillable = [
        'customer_id',
        'size_id',
        'name',
        'description',
        'total_price',
        'is_active'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    public function size()
    {
        return $this->belongsTo(Size::class);
    }
    public function options()
    {
        return $this->belongsToMany(DesignOption::class, 'design_design_option')
            ->withPivot('quantity', 'price_at_purchase')
            ->withTimestamps();
    }
    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
