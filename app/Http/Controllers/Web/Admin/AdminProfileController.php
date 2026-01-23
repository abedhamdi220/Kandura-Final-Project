<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminProfileService;
use App\Http\Requests\Profile\UpdateAdminProfileRequest; 
use App\Models\Country;

class AdminProfileController extends Controller
{
    public function __construct(protected AdminProfileService $adminProfileService) {}

    public function profile()
    {
        $admin = $this->adminProfileService->showProfile();

        return view('admin.apps.profile.profile', [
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
        $countries = Country::all();

        return view('admin.apps.profile.account-settings', [
            'catName'     => 'user',
            'title'       => 'Account Settings',
            'breadcrumbs' => ["User", "Account Settings"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'admin'       => $admin,
            'countries'   => $countries
        ]);
    }

  
    public function updateProfile(UpdateAdminProfileRequest $request)
    {
        $validatedData = $request->validated();

        try {
            $this->adminProfileService->updateProfile($validatedData);
            
            return back()->with('success', __('Profile updated successfully.'));
        } catch (\Exception $e) {
            return back()->with('error', __('Something went wrong: ') . $e->getMessage());
        }
    }
}