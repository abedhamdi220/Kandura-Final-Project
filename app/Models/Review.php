<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
     public $translatable = ['comment'];
      protected $fillable = ['rating','comment','reviewable_type', 'reviewable_id', 'customer_id'];

   protected $casts = [
        'rating' => 'integer',
    ];
    public function reviewable()
    {
        return $this->morphTo();
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
