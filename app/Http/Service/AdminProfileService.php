<?php

namespace App\Http\Service;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\UploadedFile;

class AdminProfileService
{
    /**
     * عرض البروفايل مع العلاقات المطلوبة
     */
    public function showProfile()
    {
        // تحميل البروفايل مع علاقة الميديا الجديدة
        return Auth::guard('admin')->user()->load(['profile.country', 'profile.media']);
    }

    /**
     * تحديث البروفايل باستخدام البيانات الموثقة من FormRequest
     * * @param array $validatedData البيانات التي تم التحقق منها مسبقاً
     */
    public function updateProfile(array $validatedData)
    {
        $admin = Auth::guard('admin')->user();

        return DB::transaction(function () use ($admin, $validatedData) {
            
            // 1. تحديث كلمة المرور (إذا وجدت في البيانات الموثقة)
            if (isset($validatedData['password'])) {
                $admin->update([
                    'password' => Hash::make($validatedData['password'])
                ]);
            }

            // 2. تحديث بيانات البروفايل
            $profileData = Arr::only($validatedData, [
                'name', 'job_title', 'country_id', 'address', 
                'bio', 'linkedin_url', 'twitter_url', 'github_url'
            ]);

            /** @var User $profile */
            $profile = $admin->profile;

            if ($profile) {
                $profile->update($profileData);
            } else {
                $profile = $admin->profile()->create($profileData);
            }

            // 3. معالجة الصورة باستخدام MediaHelper
            // نستخدم دالة update_media التي تقوم بحذف القديم وإضافة الجديد تلقائياً
            if (isset($validatedData['profile_image']) && $validatedData['profile_image'] instanceof UploadedFile) {
                
                // استخدام الهيلبر الموجود في MediaHelper.php
                // المعاملات: الموديل، الملف، المجلد، استبدال القديم (true)، القرص (public)
                $media = update_media($profile, $validatedData['profile_image'], 'profile-images');
                
                // تنظيف الحقل القديم لضمان عدم التعارض (اختياري ولكنه مفضل)
                if ($media) {
                    $profile->update(['profile_image' => null]); 
                }
            }

            return $admin->load(['profile.media']);
        });
    }
}