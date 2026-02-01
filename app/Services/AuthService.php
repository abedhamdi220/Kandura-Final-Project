<?php

namespace App\Services;

use App\Events\UserRegistered;
use App\Models\Customer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthService
{
    public function register(array $attrs)
    {
        $attrs['password'] = Hash::make($attrs['password']);

        return DB::transaction(function () use ($attrs) {
            $customerData = Arr::only($attrs, ['phone', 'password']);
            $customer = Customer::create($customerData);
            $profile = $customer->profile()->create([
                'name' => $attrs['name'] ?? [],
                'is_active' => true,
            ]);

            // $userRole = Role::where('name', 'customer')->where('guard_name', 'customer')->first();
            // if ($userRole) {
            //     $customer->assignRole($userRole);
            // }
            if (!empty($attrs['profile_image'])) {
                store_media($profile, $attrs['profile_image'], 'profile-images', 'public');
            }
            $customer->load(['profile', 'profile.media']);

            $customer->access_token = $customer->createToken('API_Token')->accessToken;

            event(new UserRegistered($customer));

            return $customer;
        });
    }

    public function login($attrs)
    {
        $customer = Customer::where('phone', $attrs['phone'])->first();
        if (! $customer || ! Hash::check($attrs['password'], $customer->password)) {
            throw ValidationException::withMessages([
                'phone' => ['These credentials do not match our records.'],
            ]);
        }
        $customer->load('profile', 'profile.media');

        $customer->access_token = $customer->createToken('API_Token')->accessToken;
        return $customer->load(['profile','profile.media']);
    }

    public function logout($user): bool
    {
        if ($user) {
            $token = $user->token();
            if ($token) {
                $token->revoke();
                return true;
            }
        }
        return false;
    }
}
