<?php

namespace App\Services;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileService
{

    public function showProfile()
    {
        // تم إضافة profile.country لجلب بيانات الدولة مع البروفايل
        return Auth::guard('customer')->user()->load(['profile.country', 'media']);
    }

    public function updateProfile(array $attrs)
    {
        $customer = Auth::guard('customer')->user();
        return DB::transaction(function () use ($customer, $attrs) {
            // تحديث بيانات العميل الأساسية (الهاتف وكلمة المرور)
            if (!empty($attrs['password'])) {
                $attrs['password'] = Hash::make($attrs['password']);
            }
            $customer->update(Arr::only($attrs, ['phone', 'password']));

            // تجهيز البيانات الخاصة بالبروفايل (الاسم + الدولة)
            $profileData = [];
            if (isset($attrs['name'])) {
                $profileData['name'] = $attrs['name'];
            }
            // بالإضافة للبلد: التحقق من وجود country_id وإضافته للتحديث
            if (isset($attrs['country_id'])) {
                $profileData['country_id'] = $attrs['country_id'];
            }
            
            // تنفيذ التحديث إذا وجدت بيانات للبروفايل
            if (!empty($profileData)) {
                $customer->profile()->updateOrCreate(
                    [], // الشرط فارغ لأن العلاقة One-to-One
                    $profileData
                );
            }

            if (isset($attrs['profile_image'])) {
                update_media($customer, $attrs['profile_image'], 'profile_image', true);
            }
            
            // إرجاع البيانات محدثة مع الدولة
           return $customer->fresh(['profile.country', 'media']);
        });
    }
}