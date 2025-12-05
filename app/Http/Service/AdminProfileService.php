<?php

namespace App\Http\Service;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminProfileService
{
    public function showProfile()
    {
        return Auth::guard('admin')->user()->load('profile', 'media');
    }


    public function updateProfile(array $data)
    {
        $admin = Auth::guard('admin')->user();

        return DB::transaction(function () use ($admin, $data) {

            $adminData = Arr::only($data, ['email']);
            if (!empty($data['password'])) {
                $adminData['password'] = Hash::make($data['password']);
            }

            $admin->update($adminData);

            $profileUpdates = [];

            if (isset($data['name'])) {
                $admin->profile()->updateOrCreate([
                    'name' => $data['name'],
                ]);
            }
            if (isset($data['profile_image'])) {
                update_media($admin, $data['profile_image'], 'profile_image', true);
            }
            return $admin->load(['profile', 'media']);
        });
    }
}
