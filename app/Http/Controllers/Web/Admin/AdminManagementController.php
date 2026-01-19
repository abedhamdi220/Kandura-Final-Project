<?php

namespace App\Http\Controllers\Web\Admin;

use App\Models\Admin;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission; 
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\Web\RegisterRequest;
use App\Http\Requests\Admin\UpdateAdminRequest;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->integer('perPage', 7);
        $perPage = max(1, min($perPage, 200));
        
        // [FIX]: Added 'permissions' to eager loading
        $admins = Admin::with(['profile', 'media', 'roles', 'permissions'])
            ->where('is_super_admin', false)
            ->search($request->get('q')) 
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view("admin.apps.admins.index", [
            'admins'      => $admins,
            'catName'     => 'app',
            'title'       => 'Admin Management',
            "breadcrumbs" => ["Apps", "Admins"],
            'scrollspy'   => 0,
            'simplePage'  => 0
        ]);
    }

    public function create()
    {
        return view('admin.apps.admins.create', [
            'catName'     => 'app',
            'title'       => 'Create Admin',
            "breadcrumbs" => ["Apps", "Admins", "Create"],
            'scrollspy'   => 0,
            'simplePage'  => 0
        ]);
    }

    public function store(RegisterRequest $request)
    {
        $cred = $request->validated();

        $admin = Admin::create([
            'email'          => $cred['email'],
            'password'       => Hash::make($cred['password']),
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

        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_created'));
    }

    public function edit(Admin $admin)
    {
        return view('admin.apps.admins.edit', [
            'admin'          => $admin,
            'catName'        => 'admins',
            'title'          => 'Edit Admin',
            'currentAdminId' => $admin->id,
            "breadcrumbs"    => ["Apps", "Admins", "Edit"],
            'scrollspy'      => 0,
            'simplePage'     => 0
        ]);
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $data = $request->validated();

        $admin->email = $data['email'];
        
        if (!empty($data['password'])) {
            $admin->password = Hash::make($data['password']);
        }
        $admin->save();

        $admin->profile()->update([
            'name' => [
                'en' => $data['name'],
                'ar' => $data['name'],
            ]
        ]);

        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_updated'));
    }

    public function destroy(Admin $admin)
    {
        if ($admin->is_super_admin) {
            return back()->with('error', __('messages.super_admin_delete_error'));
        }
        $admin->profile()->delete();
        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_deleted'));
    }

 
    public function editPermissions(Admin $admin)
    {
        $permissions = Permission::where('guard_name', 'admin')->get();
        
        $adminPermissions = $admin->permissions->pluck('name')->toArray();

        return view('admin.apps.admins.permissions', [
            'catName'          => 'admins',
            'title'            => 'Manage Permissions',
            'admin'            => $admin,
            'permissions'      => $permissions,
            'adminPermissions' => $adminPermissions,
            "breadcrumbs"      => ["Apps", "Admins", "Permissions"],
            'scrollspy'        => 0,
            'simplePage'       => 0
        ]);
    }

    public function updatePermissions(Request $request, Admin $admin)
    {
        $admin->syncPermissions($request->permissions ?? []);

        return redirect()->route('admin.admins.index')
            ->with('success', __('messages.admin_permissions_updated'));
    }
}