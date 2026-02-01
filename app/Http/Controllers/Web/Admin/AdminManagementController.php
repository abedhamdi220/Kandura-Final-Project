<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Access\Web\RegisterRequest;
use App\Http\Requests\Administration\UpdateAdminRequest;
use App\Models\Admin;
use App\Services\AdminService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Enums\PermissionsEnum;
use Illuminate\Support\Facades\Auth;

class AdminManagementController extends Controller
{
    public function __construct(protected AdminService $adminService) {}

    public function index(Request $request)
    {
        $admins = $this->adminService->getAllAdmins($request->all());
        return view("admin.apps.admins.index", [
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
        return view('admin.apps.admins.create', ['catName' => 'app', 'title' => 'Create Admin', "breadcrumbs" => ["Apps", "Admins", "Create"], 'scrollspy' => 0, 'simplePage' => 0]);
    }

    public function store(RegisterRequest $request)
    {
        $this->adminService->createAdmin($request->validated());
        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_created'));
    }

    public function edit(Admin $admin)
    {
        return view('admin.apps.admins.edit', ['admin' => $admin, 'catName' => 'admins', 'title' => 'Edit Admin', 'currentAdminId' => $admin->id, "breadcrumbs" => ["Apps", "Admins", "Edit"], 'scrollspy' => 0, 'simplePage' => 0]);
    }

    public function update(UpdateAdminRequest $request, Admin $admin)
    {
        $this->adminService->updateAdmin($admin, $request->validated());
        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_updated'));
    }

    public function destroy(Admin $admin)
    {
        if (Auth::id() === $admin->id) {
            return back()->with('error', __('messages.cannot_delete_self'));
        }
        if ($admin->hasRole('super_admin')) {
            return back()->with('error', __('messages.cannot_delete_super_admin'));
        }
        $this->adminService->deleteAdmin($admin);
        return redirect()->route('admin.admins.index')->with('success', __('messages.admin_deleted'));
    }

    // === إدارة الصلاحيات (Updated) ===

    public function editPermissions(Admin $admin)
    {
        // 1. التحقق من الصلاحيات
        if (!auth('admin')->user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized action. Only Super Admins.');
        }

        // 2. جلب صلاحيات وأدوار الـ Admin Guard حصراً
        $permissions = Permission::where('guard_name', 'admin')->orderBy('name')->get();

        // استثناء دور الـ super_admin من القائمة لعدم منحه لأي شخص آخر بالخطأ
        $roles = Role::where('guard_name', 'admin')
            ->where('name', '!=', 'super_admin')
            ->with('permissions:id,name')
            ->get();

        // 3. عرض الـ View الخاص بالأدمن
        return view('admin.apps.admins.permissions', [
            'admin'              => $admin,
            'permissions'        => $permissions,
            'roles'              => $roles,
            // البيانات الحالية للمستخدم لتحديد الـ Checkboxes
            'currentPermissions' => $admin->permissions->pluck('name')->toArray(),
            'currentRoles'       => $admin->roles->pluck('name')->toArray(),

            // بيانات الصفحة
            'catName'            => 'admins',
            'title'              => 'Manage Admin Permissions',
            'breadcrumbs'        => ["Apps", "Admins", "Permissions"],
            'scrollspy'          => 0,
            'simplePage'         => 0
        ]);
    }

    /**
     * حفظ صلاحيات الأدمن
     */
    public function updatePermissions(Request $request, Admin $admin)
    {
        // حماية: لا يمكن تعديل السوبر أدمن ولا النفس
        if (!auth('admin')->user()->hasRole('super_admin')) abort(403);
        if (Auth::id() === $admin->id) return back()->with('error', __('messages.cannot_edit_self'));
        if ($admin->hasRole('super_admin')) return back()->with('error', __('messages.cannot_edit_super_admin'));

        // 1. تحديث الأدوار
        $admin->syncRoles($request->roles ?? []);

        // 2. تحديث الصلاحيات الإضافية
        $permissions = array_filter($request->permissions ?? []);
        $admin->syncPermissions($permissions);

        return redirect()->route('admin.admins.index')->with('success', __('messages.permissions_updated_successfully'));
    }
}
