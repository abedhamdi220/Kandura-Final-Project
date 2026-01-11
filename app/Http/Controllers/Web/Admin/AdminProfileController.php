<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Service\AdminProfileService;
use Illuminate\Http\Request;
use App\Models\Country;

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
        $countries = Country::all();

        return view('admin.users.account-settings', [
            'catName'     => 'user',
            'title'       => 'Account Settings',
            'breadcrumbs' => ["User", "Account Settings"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
            'admin'       => $admin,
            'countries'   => $countries
        ]);
    }

    public function updateProfile(Request $request)
    {
        // التحقق من الصلاحيات
        if (!auth('admin')->user()->is_super_admin) {
            abort(403, 'Unauthorized action. Only Super Admins can update profile settings.');
        }

        // التحقق من البيانات (يمكنك نقل هذا إلى FormRequest منفصل لتنظيم أفضل)
        $validatedData = $this->validateRequest($request);

        try {
            // تفويض عملية التحديث للسيرفس
            $this->adminProfileService->updateProfile($validatedData);
            
            return back()->with('success', __('Profile updated successfully.'));
        } catch (\Exception $e) {
            return back()->with('error', __('Something went wrong: ') . $e->getMessage());
        }
    }

    /**
     * دالة مساعدة للتحقق من المدخلات بناءً على نوع التحديث
     */
    private function validateRequest(Request $request): array
    {
        // 1. تحديث كلمة المرور
        if ($request->filled('current_password') || $request->filled('password')) {
            return $request->validate([
                'current_password' => 'required|current_password:admin',
                'password'         => 'required|min:8|confirmed',
            ]);
        }

        // 2. تحديث المعلومات العامة والاجتماعية
        return $request->validate([
            'name'          => 'required|string|max:255',
            'job_title'     => 'nullable|string|max:100',
            'country_id'    => 'nullable|exists:countries,id',
            'address'       => 'nullable|string|max:255',
            'bio'           => 'nullable|string|max:1000',
            'linkedin_url'  => 'nullable|url',
            'twitter_url'   => 'nullable|url',
            'github_url'    => 'nullable|url',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // السماح حتى 5MB
        ]);
    }
}