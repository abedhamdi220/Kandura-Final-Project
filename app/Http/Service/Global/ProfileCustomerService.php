<?php
namespace App\Http\Service\Global;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfileCustomerService{
    protected const GUARD = 'customer';
    public function showProfile()
    {
        return Auth::guard(self::GUARD)->user()->load(['profile', 'media']);
    }
    public function updateProfile(array $attrs)
    {
        $customer = Auth::guard(self::GUARD)->user();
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
                update_media($customer, $attrs['profile_image'], 'profile_images', 'public');
            }
            return $customer->load(['profile', 'media']);
        });
    }
}
