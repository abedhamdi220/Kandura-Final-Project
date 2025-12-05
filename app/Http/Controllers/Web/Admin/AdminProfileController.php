<?php

namespace App\Http\Controllers\Web\Admin;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Service\AdminProfileService;
use App\Http\Requests\Auth\UpdateProfileRequest;

class AdminProfileController extends Controller
{
    public function __construct(protected AdminProfileService $adminProfileService) {}
    public function profile()
    {
        $admin = $this->adminProfileService->showProfile();
        // $admin = Auth::guard('admin')->user()->load('profile');
        // $isSuperAdmin = $admin->is_super_admin;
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
        // $admin = Auth::guard('admin')->user();

        return view('admin.users.account-settings', [
            'catName'     => 'user',
            'title'       => 'Account Settings',
            'breadcrumbs' => ["User", "Account Settings"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'admin'       => $admin
        ]);
    }
    public function updateProfile(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        $validatedData = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('admins', 'email')->ignore($adminId)],
            'password'      => 'nullable|string|min:8|confirmed',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $this->adminProfileService->updateProfile($validatedData);

            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {

            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
