<?php

namespace App\Http\Service\Customer;


use App\Models\Customer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthUserService
{
    protected const GUARD = 'customer';

    public function register(array $attrs)
    {
        $attrs['password'] = Hash::make($attrs['password']);

        return DB::transaction(function () use ($attrs) {
            $customerData = Arr::only($attrs, ['phone', 'password']);
            $customer = Customer::create($customerData);
            $customer->profile()->create([
                'name' => $attrs['name'] ?? [],
                'is_active' => true,
            ]);
            $userRole = Role::where('name', 'customer')->where('guard_name', self::GUARD)->first();
            if ($userRole) {
                $customer->assignRole($userRole);
            }
            if (!empty($attrs['profile_image'])) {
                store_media($customer, $attrs['profile_image'], 'profile_images', 'public');
            }
            $customer->load('profile');
            $customer->access_token = $customer->createToken('API_Token')->accessToken;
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
        $customer->load('profile');
        $customer->access_token = $customer->createToken('API_Token')->accessToken;
        return $customer;
    }

    public function profile()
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

    public function logout()
    {
        $user = Auth::guard(self::GUARD)->user();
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
