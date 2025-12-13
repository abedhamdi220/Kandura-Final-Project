<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = ['file_name', 'file_path', 'mime_type', 'file_type', 'file_size'];

    protected $appends = ['file_url'];
    public function mediable()
    {
        return $this->morphTo();
    }

    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return Storage::url($this->file_path);
        }
        return null;
    }
    public function getUrl($conversion = '')
    {
        $url = $this->file_url;


        if (! $url) {
            return null;
        }


        if ($conversion === 'thumb') {
            if (! $this->file_path) {
                return $url;
            }


            $parts = pathinfo($this->file_path);
            $ext = isset($parts['extension']) ? $parts['extension'] : null;
            $filename = $parts['filename'] ?? null;
            $dirname = $parts['dirname'] ?? '';


            if (! $filename) {
                return $url;
            }


            $thumbPath = trim($dirname . '/' . $filename . '_thumb' . ($ext ? '.' . $ext : ''), '/');

            if (Storage::exists($thumbPath)) {
                return Storage::url($thumbPath);
            }

            return $url;
        }

        return $url;
    }
}
