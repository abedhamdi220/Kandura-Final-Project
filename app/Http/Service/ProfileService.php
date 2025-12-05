<?php
namespace App\Http\Service;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileService{

    public function showProfile()
    {
        return Auth::guard('customer')->user()->load(['profile', 'media']);
    }
    public function updateProfile(array $attrs)
    {
        $customer = Auth::guard('customer')->user();
        return DB::transaction(function () use ($customer, $attrs) {
            if (!empty($attrs['password'])) {
                $attrs['password'] = Hash::make($attrs['password']);
            }
            $customer->update(Arr::only($attrs, ['phone', 'password']));
            if (isset($attrs['name'])) {
                $customer->profile()->update([
                    'name' => $attrs['name']
                ]);
            }
            if (isset($attrs['profile_image'])) {
                update_media($customer, $attrs['profile_image'], 'profile_images', true);
            }
            return $customer->load(['profile', 'media']);
        });
    }
}
