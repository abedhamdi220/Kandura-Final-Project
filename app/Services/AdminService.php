<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminService
{
    /**
     * الحصول على جميع المديرين مع الفلترة والبحث
     */
    public function getAllAdmins(array $filters)
    {
        $perPage = data_get($filters, 'perPage', 7);
        $perPage = max(1, min($perPage, 200));

        return Admin::with(['profile', 'media', 'roles', 'permissions'])
            ->where('is_super_admin', false)
            ->search(data_get($filters, 'q'))
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * إنشاء مدير جديد مع ملفه الشخصي ودوره
     */
    public function createAdmin(array $data): Admin
    {
        return DB::transaction(function () use ($data) {
            $admin = Admin::create([
                'email'          => $data['email'],
                'password'       => Hash::make($data['password']),
                'is_super_admin' => false,
            ]);

            $admin->profile()->create([
                'name' => [
                    'en' => $data['name'],
                    'ar' => $data['name'],
                ],
                'is_active' => true,
            ]);

            $adminRole = Role::where('name', 'admin')->where('guard_name', 'admin')->first();
            if ($adminRole) {
                $admin->assignRole($adminRole);
            }

            return $admin;
        });
    }

    /**
     * تحديث بيانات المدير والملف الشخصي
     */
    public function updateAdmin(Admin $admin, array $data): bool
    {
        return DB::transaction(function () use ($admin, $data) {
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

            return true;
        });
    }

    /**
     * حذف المدير وملفه الشخصي مع التحقق من الصلاحية
     */
    public function deleteAdmin(Admin $admin): bool
    {
        if ($admin->is_super_admin) {
            return false;
        }

        return DB::transaction(function () use ($admin) {
            $admin->profile()->delete();
            return $admin->delete();
        });
    }

    /**
     * مزامنة الصلاحيات المباشرة للمدير
     */
    public function syncPermissions(Admin $admin, array $permissions): void
    {
        $admin->syncPermissions($permissions);
    }
}