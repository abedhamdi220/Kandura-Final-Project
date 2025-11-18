<?php

namespace App\Http\Controllers\Api\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Service\Global\AuthUserService;
use App\Models\User;
use Illuminate\Validation\ValidationException;


class UserAuthController extends Controller
{
    public function __construct(protected AuthUserService $Service) {}


    public function register(RegisterRequest $request)
    {
        $attr = $request->validated();
        if ($request->hasFile('profile_image')) {
            $attr['profile_image'] = $request->file('profile_image');
        }
        try {
            $user = $this->Service->register($attr);
            return api_success($user, 'User registered successfully', 201);
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }

    public function login(LoginRequest $request)
    {
        $attr = $request->validated();
        try {
            $user = $this->Service->login($attr);
            return api_success($user, 'User logged in successfully');
        } catch (ValidationException $ve) {
            return api_validation_error($ve->errors(), 'Invalid credentials');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
     public function profile()
    {
        $user = $this->Service->profile();
        return api_success($user);
    }
    public function updateProfile(UpdateProfileRequest $request,User $user)
    {
        $attrs = $request->validated();
        if ($request->hasFile('profile_image')) {
            $attrs['profile_image'] = $request->file('profile_image');
        }
        try {
            $updateUser = $this->Service->updateProfile($attrs,$user);
            return api_success($updateUser, 'Profile updated successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
    public function logout()
    {
        try {
            $this->Service->logout();
            return api_success(null, 'User logged out successfully');
        } catch (\Exception $e) {
            return api_error($e->getMessage(), 400);
        }
    }
}
