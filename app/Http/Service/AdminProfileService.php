<?php

namespace App\Http\Service;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\UploadedFile;

class AdminProfileService
{
   
    public function showProfile()
    {
        return Auth::guard('admin')->user()->load(['profile.country', 'profile.media']);
    }

    public function updateProfile(array $validatedData)
    {
        $admin = Auth::guard('admin')->user();

        return DB::transaction(function () use ($admin, $validatedData) {
            
            if (isset($validatedData['password'])) {
                $admin->update([
                    'password' => Hash::make($validatedData['password'])
                ]);
            }
            $profileData = Arr::only($validatedData, [
                'name', 'job_title', 'country_id', 'address', 
                'bio', 'linkedin_url', 'twitter_url', 'github_url'
            ]);
            $profile = $admin->profile;

            if ($profile) {
                $profile->update($profileData);
            } else {
                $profile = $admin->profile()->create($profileData);
            }

            if (isset($validatedData['profile_image']) && $validatedData['profile_image'] instanceof UploadedFile) {
                
                $media = update_media($profile, $validatedData['profile_image'], 'profile-images');
                if ($media) {
                    $profile->update(['profile_image' => null]); 
                }
            }

            return $admin->load(['profile.media']);
        });
    }
}