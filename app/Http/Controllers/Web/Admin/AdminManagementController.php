<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Web\RegisterRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;


class AdminManagementController extends Controller
{
  public function index(Request $request)
{
    // احصل على القيم من الريكوست
    $perPage = (int) $request->get('perPage', 7); // default to 7 as view shows
    $perPage = max(1, min($perPage, 200)); // امنع قيم غير منطقية
    $q = $request->get('q');

    // ابني الاستعلام الأساسي مع eager loading للعلاقات المستخدمة في الـ view
    $query = Admin::with(['profile', 'media', 'roles'])
                  ->where('is_super_admin', false);

    // إذا كان لديك scope محلي باسم scopeFilterAdmins في الـ Model، استخدمه هكذا:
    if (!empty($q)) {
        // إذا كان FilterAdmins هو scope: $query->filterAdmins($q);
        // وإلا يمكنك فلترة يدوياً مثلاً على البريد أو الاسم:
        $query->where(function($sub) use ($q) {
            $sub->where('email', 'like', "%{$q}%")
                ->orWhereHas('profile', function($p) use ($q) {
                    $p->where('name->en', 'like', "%{$q}%")
                      ->orWhere('name->ar', 'like', "%{$q}%");
                });
        });
    }

    // ترتيب اختياري (مناسب للعرض)
    $query->orderBy('created_at', 'desc');

    // pagination
    $admins = $query->paginate($perPage)->withQueryString();

    return view("admin.apps.admin-management.index", [
        'admins' => $admins,
        'catName' => 'app',
        'title' => 'Admin Management',
        "breadcrumbs" => ["Apps", "Admins"],
        'scrollspy' => 0,
        'simplePage' => 0
    ]);
}

    public function create()
    {
        return view('admin.apps.admin-management.create', [
            'catName' => 'app',
            'title' => 'Create Admin',
            "breadcrumbs" => ["Apps", "Admins", "Create"],
            'scrollspy' => 0,
            'simplePage' => 0
        ]);
    }

    public function store(RegisterRequest $request)
    {
        $cred = $request->validated();

        $admin = Admin::create([
            'email' => $cred['email'],
            'password' => Hash::make($cred['password']),
            'is_super_admin' => false,
        ]);

        $admin->profile()->create([
            'name' => [
                'en' => $cred['name'],
                'ar' => $cred['name'],
            ],
            'is_active' => true,
        ]);

        $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
        if ($adminRole) {
            $admin->assignRole($adminRole);
        }

        return redirect()->route('admin.admins.index')->with('success', 'New Admin created successfully.');
    }

    public function edit(Admin $admin)
    {
        return view('admin.apps.admin-management.edit', [
            'admin' => $admin,
            'catName' => 'admins',
            'title' => 'Edit Admin',
             'currentAdminId' => $admin->id,
            "breadcrumbs" => ["Apps", "Admins", "Edit"],
            'scrollspy' => 0,
            'simplePage' => 0
        ]);
    }

    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('admins')->ignore($admin->id)],
            'password' => 'nullable|min:8|confirmed',
        ]);
        $admin->email = $request['email'];
        if ($request->filled('password')) {
            $admin->password = Hash::make($request['password']);
        }
        $admin->save();

        $admin->profile()->update([
            'name' => [
                'en' => $request['name'],
                'ar' => $request['name'],
            ]
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'Admin updated successfully.');
    }

    public function destroy(Admin $admin)
    {
        if ($admin->is_super_admin) {
            return back()->with('error', 'Super Admin can not be deleted.');
        }
        $admin->profile()->delete();
        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', 'Admin deleted successfully.');
    }
}
