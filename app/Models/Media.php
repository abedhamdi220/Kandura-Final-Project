<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute; // إضافة مهمة
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $fillable = ['file_name', 'file_path', 'mime_type', 'file_type', 'file_size'];

    // نستخدم appends بحذر للأداء
    protected $appends = ['file_url'];

    public function mediable()
    {
        return $this->morphTo();
    }

    /**
     * Clean Code: استخدام Attributes الجديدة (Laravel 9+)
     * تجعل الكود مقروءاً أكثر وتفصل المنطق
     */
    protected function fileUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->file_path ? Storage::url($this->file_path) : null
        );
    }

    /**
     * تم تحسين دالة getUrl لتقليل التعقيد
     */
    public function getUrl($conversion = '')
    {
        // إذا لم يكن هناك مسار، لا فائدة من الاستمرار
        if (!$this->file_path) {
            return null;
        }

        // إرجاع الرابط الأصلي إذا لم يطلب thumb
        if ($conversion !== 'thumb') {
            return $this->file_url;
        }

        // منطق الـ Thumbnail
        $pathInfo = pathinfo($this->file_path);
        $filename = $pathInfo['filename'] ?? null;
        $extension = $pathInfo['extension'] ?? '';
        $dirname = $pathInfo['dirname'] ?? '';

        if (!$filename) {
            return $this->file_url;
        }

        // بناء مسار الصورة المصغرة
        $thumbPath = sprintf(
            '%s/%s_thumb%s', 
            $dirname, 
            $filename, 
            $extension ? '.' . $extension : ''
        );
        
        // تنظيف المسار
        $thumbPath = trim($thumbPath, '/');

        // التحقق من الوجود (يفضل تقليل هذا الفحص في القوائم الطويلة لأسباب الأداء)
        if (Storage::exists($thumbPath)) {
            return Storage::url($thumbPath);
        }

        return $this->file_url;
    }
}