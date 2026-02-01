<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Enums\PermissionsEnum;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. مسح الذاكرة المؤقتة للصلاحيات
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ==========================================
        // A. قسم الأدمن (Guard: admin)
        // ==========================================

        // صلاحيات أساسية يحتاجها أي موظف إداري (عرض الإشعارات والملف الشخصي)
        $basicAdminPermissions = [
            PermissionsEnum::PROFILE_UPDATE,
            PermissionsEnum::NOTIFICATIONS_VIEW,
            PermissionsEnum::NOTIFICATIONS_MARK_READ,
        ];

        $adminRoles = [
            'orders_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::ORDERS_VIEW, PermissionsEnum::ORDERS_CREATE, PermissionsEnum::ORDERS_UPDATE_STATUS,
                PermissionsEnum::ORDERS_CANCEL, PermissionsEnum::ORDERS_DELETE, PermissionsEnum::ORDERS_SEND_INVOICE,
            ]),

            'customers_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::CUSTOMERS_VIEW, PermissionsEnum::CUSTOMERS_CREATE, PermissionsEnum::CUSTOMERS_UPDATE,
                PermissionsEnum::CUSTOMERS_DELETE, PermissionsEnum::CUSTOMERS_BAN,
                PermissionsEnum::ADDRESSES_VIEW,
                // تم الإضافة: السماح لمدير العملاء بإدارة صلاحياتهم
                PermissionsEnum::CUSTOMERS_MANAGE_PERMISSIONS,
            ]),

            'coupons_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::COUPONS_VIEW, PermissionsEnum::COUPONS_CREATE, PermissionsEnum::COUPONS_UPDATE,
                PermissionsEnum::COUPONS_DELETE, PermissionsEnum::COUPONS_APPLY,
            ]),

            'finance_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::WALLETS_VIEW, PermissionsEnum::WALLETS_MODIFY_BALANCE, PermissionsEnum::WALLETS_DEPOSIT,
                PermissionsEnum::WALLETS_WITHDRAW, PermissionsEnum::INVOICES_VIEW, PermissionsEnum::INVOICES_DOWNLOAD,
            ]),

            'design_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::DESIGNS_VIEW, PermissionsEnum::DESIGNS_CREATE, PermissionsEnum::DESIGNS_UPDATE,
                PermissionsEnum::DESIGNS_DELETE, PermissionsEnum::DESIGN_OPTIONS_VIEW, PermissionsEnum::DESIGN_OPTIONS_CREATE,
                PermissionsEnum::DESIGN_OPTIONS_UPDATE, PermissionsEnum::DESIGN_OPTIONS_DELETE,
            ]),

            'analytics_viewer' => array_merge($basicAdminPermissions, [
                PermissionsEnum::DASHBOARD_VIEW_ANALYTICS, PermissionsEnum::DASHBOARD_VIEW_SALES,
            ]),

            'admins_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::ADMINS_VIEW, PermissionsEnum::ADMINS_CREATE, PermissionsEnum::ADMINS_UPDATE,
                PermissionsEnum::ADMINS_DELETE, PermissionsEnum::ADMINS_MANAGE_PERMISSIONS, PermissionsEnum::ADMINS_MANAGE_ROLES,
                PermissionsEnum::NOTIFICATIONS_DELETE, // المدير الإداري فقط من يحذف الإشعارات
                PermissionsEnum::NOTIFICATIONS_SEND_TOKEN,
            ])
        ];

        // إنشاء أدوار وصلاحيات الأدمن
        foreach ($adminRoles as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'admin']);

            foreach ($permissions as $permissionName) {
                Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'admin']);
            }

            $role->syncPermissions($permissions);
        }

        // إنشاء السوبر أدمن (admin guard) - يُفضل إعطاؤه كل الصلاحيات صراحةً كإجراء احتياطي
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);
        $superAdmin->syncPermissions(Permission::where('guard_name', 'admin')->get());


        // ==========================================
        // B. قسم العملاء (Guard: customer)
        // ==========================================

        // 1. التأكد من وجود جميع الصلاحيات المعرفة في Enum داخل قاعدة البيانات
        $customerPermissionsList = PermissionsEnum::customerPermissions();
        foreach ($customerPermissionsList as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'customer']);
        }

        // --- الدور 1: العميل الافتراضي (Default Customer) ---
        // يحصل على جميع الصلاحيات الطبيعية (الشراء، المحفظة، العنوان، التصاميم)
        $defaultCustomerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'customer']);
        $defaultCustomerRole->syncPermissions($customerPermissionsList);

        // --- الدور 2: عميل مقيد (Restricted Customer) ---
        // مثال: عميل تم حظره من الشراء أو استخدام المحفظة، فقط يستعرض ملفه
        $restrictedRole = Role::firstOrCreate(['name' => 'restricted_customer', 'guard_name' => 'customer']);
        $restrictedRole->syncPermissions([
            PermissionsEnum::CUST_PROFILE_VIEW,
            PermissionsEnum::CUST_PROFILE_UPDATE,
            PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN,
            PermissionsEnum::CUST_ORDERS_VIEW_OWN, // يرى طلباته القديمة فقط
        ]);

        // --- الدور 3: عميل مميز (VIP Customer) ---
        // حالياً يملك نفس الصلاحيات، ولكن وجود الدور يسمح بتمييزه لاحقاً في الكود
        $vipRole = Role::firstOrCreate(['name' => 'vip_customer', 'guard_name' => 'customer']);
        $vipRole->syncPermissions($customerPermissionsList);

    }
}
