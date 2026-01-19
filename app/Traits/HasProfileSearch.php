<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * هذا التريت يحل مشكلة تكرار كود البحث في Admin و Customer
 * DRY Principle (Don't Repeat Yourself)
 */
trait HasProfileSearch
{
    /**
     * نطاق بحث مشترك يعتمد على البريد/الهاتف أو بيانات البروفايل
     */
    public function scopeSearch(Builder $query, ?string $term = null): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            // البحث في الحقول الأساسية للموديل (مثل الايميل للأدمن أو الهاتف للعميل)
            // نتحقق مما إذا كان العمود موجوداً لتجنب الأخطاء
            $table = $this->getTable();
            
            if (\Schema::hasColumn($table, 'email')) {
                $q->orWhere('email', 'like', "%{$term}%");
            }
            
            if (\Schema::hasColumn($table, 'phone')) {
                $q->orWhere('phone', 'like', "%{$term}%");
            }

            // البحث داخل البروفايل المرتبط
            $q->orWhereHas('profile', function ($p) use ($term) {
                $p->where('name->en', 'like', "%{$term}%")
                  ->orWhere('name->ar', 'like', "%{$term}%");
            });
        });
    }
}