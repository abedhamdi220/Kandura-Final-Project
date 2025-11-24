<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    // تمت إضافة file_type لأن الـ Helper يقوم بإرساله
    protected $fillable = ['file_name', 'file_path', 'mime_type', 'file_type', 'file_size'];

    protected $appends = ['file_url'];

    public function mediable()
    {
        return $this->morphTo();
    }

    public function getFileUrlAttribute()
    {
        // استخدام Storage::url يجعل الرابط يعمل سواء كان التخزين local أو S3
        if ($this->file_path) {
            // في حال كان التخزين local، تأكد من تنفيذ أمر: php artisan storage:link
            return Storage::url($this->file_path);
        }
        return null;
    }
}
