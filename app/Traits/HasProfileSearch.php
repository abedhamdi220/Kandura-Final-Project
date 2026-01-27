<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;

trait HasProfileSearch
{
 
    public function scopeSearch(Builder $query, ?string $term = null): Builder
    {
        if (empty($term)) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $table = $this->getTable();
            
            if (Schema::hasColumn($table, 'email')) {
                $q->orWhere('email', 'like', "%{$term}%");
            }
            
            if (Schema::hasColumn($table, 'phone')) {
                $q->orWhere('phone', 'like', "%{$term}%");
            }
            $q->orWhereHas('profile', function ($p) use ($term) {
                $p->where('name->en', 'like', "%{$term}%")
                  ->orWhere('name->ar', 'like', "%{$term}%");
            });
        });
    }
}