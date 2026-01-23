<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\Web\RegisterRequest;
use App\Http\Requests\Administration\UpdateAdminRequest;
use App\Models\Admin;
use App\Services\AdminService;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class AdminManagementController extends Controller
{

    public function __construct(protected AdminService $adminService) {}

    public function index(Request $request)
    {
        $admins = $this->adminService->getAllAdmins($request->all());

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
        $this->adminService->createAdmin($request->validated());

        return redirect()->route('admin.admins.index')
            ->with('success', __('messages.admin_created'));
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
        $this->adminService->updateAdmin($admin, $request->validated());

        return redirect()->route('admin.admins.index')
            ->with('success', __('messages.admin_updated'));
    }

    public function destroy(Admin $admin)
    {
        $deleted = $this->adminService->deleteAdmin($admin);

        if (!$deleted) {
            return back()->with('error', __('messages.super_admin_delete_error'));
        }

        return redirect()->route('admin.admins.index')
            ->with('success', __('messages.admin_deleted'));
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
        $this->adminService->syncPermissions($admin, $request->permissions ?? []);

        return redirect()->route('admin.admins.index')
            ->with('success', __('messages.admin_permissions_updated'));
    }
}