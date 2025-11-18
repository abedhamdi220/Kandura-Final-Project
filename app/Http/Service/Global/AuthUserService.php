<?php

namespace App\Http\Service\Global;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthUserService
{
  public function register(array $attrs)
  {
    $attrs['password'] = Hash::make($attrs['password']);
    return DB::transaction(function () use ($attrs) {
      $user = User::create($attrs);
      $userRole = Role::findByName('user', 'api');
            if ($userRole) {
                $user->assignRole($userRole);
            }
      if (!empty($attrs['profile_image'])) {
        store_media($user, $attrs['profile_image'], 'profile_images', 'public');
      }
      $user->access_token = $user->createToken('API_Token')->accessToken;
      return $user;
    });
  }
  public function login($attrs)
  {
    $credential = [
      'email' => $attrs['email'],
      'password' => $attrs['password'],
    ];
    if (!Auth::attempt($credential)) {
      throw ValidationException::withMessages([
        'email' => ['These credentials do not match our records.'],
      ]);
    }
    $user = Auth::user();
    $user->access_token = $user->createToken('API_Token')->accessToken;
    return $user;
  }
  public function profile()
  {
    return Auth::user();
  }
  public function updateProfile(array $attrs, $user)
  {

    if (!empty($attrs['password'])) {
      $attrs['password'] = Hash::make($attrs['password']);
    }
    $profileImage = $attrs['profile_image'] ?? null;
    unset($attrs['profile_image']);
    $user->update($attrs);
    if ($profileImage) {
      update_media($user, $profileImage, 'profile_image', 'public');
    }
    return $user->load(['media']);
  }
  public function logout()
  {
   return Auth::user()->token()->revoke();
  }
}
