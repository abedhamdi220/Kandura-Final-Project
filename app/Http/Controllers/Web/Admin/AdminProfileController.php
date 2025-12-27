<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateProfileRequest; 
use App\Http\Service\AdminProfileService;

class AdminProfileController extends Controller
{
    public function __construct(protected AdminProfileService $adminProfileService) {}

    public function profile()
    {
        $admin = $this->adminProfileService->showProfile();
        return view('admin.users.profile', [
            'catName'     => 'user',
            'title'       => 'User Profile',
            'breadcrumbs' => ["User", "Profile"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'admin'       => $admin,
            'profile'     => $admin->profile,
        ]);
    }

    public function accountSettings()
    {
        $admin = $this->adminProfileService->showProfile();
        return view('admin.users.account-settings', [
            'catName'     => 'user',
            'title'       => 'Account Settings',
            'breadcrumbs' => ["User", "Account Settings"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'admin'       => $admin
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $this->adminProfileService->updateProfile($request->validated());
            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'An error occurred while updating profile.');
        }
    }
}