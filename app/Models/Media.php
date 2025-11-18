<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $fillable = ['file_name', 'file_path', 'mime_type', 'file_size'];
    public function mediable()
    {
        return $this->morphTo();
    }
      protected $appends = ['file_url'];
   public function getFileUrlAttribute()
    {
        
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }
}
