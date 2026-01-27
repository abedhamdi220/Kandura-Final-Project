<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * ملاحظة: هذا الـ Resource يستلم كائن Customer محمل بـ profile
     */
    public function toArray(Request $request): array
    {
        // الوصول إلى علاقة الـ profile المرتبطة بـ Customer
        $profile = $this->relationLoaded('profile') ? $this->profile : null;

        return [
            'id' => $this->id,
            'phone' => $this->phone, // إضافة الهاتف لأنه جزء من بيانات الحساب
            'name' => $profile ? $profile->name : null,
            'avatar' => $profile ? $profile->avatar_url : null,
            'location' => [
                'country' => ($profile && $profile->relationLoaded('country') && $profile->country) ? [
                    'id'   => $profile->country->id,
                    'name' => $profile->country->name,
                ] : null,

                'city' => ($profile && $profile->relationLoaded('city') && $profile->city) ? [
                    'id'   => $profile->city->id,
                    'name' => $profile->city->name,
                ] : null,
            ],
            'joined_at' => $this->created_at?->format("Y-m-d"),
        ];
    }
}
