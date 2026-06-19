<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Enums\PermissionsEnum;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();


        $basicAdminPermissions = [
            PermissionsEnum::PROFILE_UPDATE,
            PermissionsEnum::NOTIFICATIONS_VIEW,
            PermissionsEnum::NOTIFICATIONS_MARK_READ,
            PermissionsEnum::DASHBOARD_VIEW_ANALYTICS,
        ];
        $adminRoles = [
            'orders_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::ORDERS_VIEW,
                PermissionsEnum::ORDERS_CREATE,
                PermissionsEnum::ORDERS_UPDATE_STATUS,
                PermissionsEnum::ORDERS_CANCEL,
                PermissionsEnum::ORDERS_DELETE,
                PermissionsEnum::ORDERS_SEND_INVOICE,
                PermissionsEnum::INVOICES_VIEW,
                PermissionsEnum::INVOICES_DOWNLOAD,
            ]),
            'customers_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::CUSTOMERS_VIEW,
                PermissionsEnum::CUSTOMERS_CREATE,
                PermissionsEnum::CUSTOMERS_UPDATE,
                PermissionsEnum::CUSTOMERS_DELETE,
                PermissionsEnum::CUSTOMERS_BAN,
                PermissionsEnum::CUSTOMERS_MANAGE_PERMISSIONS,
                PermissionsEnum::ADDRESSES_VIEW,
                PermissionsEnum::ADDRESSES_DELETE,
                PermissionsEnum::REVIEWS_VIEW,
                PermissionsEnum::REVIEWS_DELETE,
                PermissionsEnum::ORDERS_VIEW,
            ]),
            'coupons_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::COUPONS_VIEW,
                PermissionsEnum::COUPONS_CREATE,
                PermissionsEnum::COUPONS_UPDATE,
                PermissionsEnum::COUPONS_DELETE,
                PermissionsEnum::COUPONS_APPLY,
                PermissionsEnum::DASHBOARD_VIEW_SALES,
            ]),
            'finance_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::WALLETS_VIEW,
                PermissionsEnum::WALLETS_MODIFY_BALANCE,
                PermissionsEnum::WALLETS_DEPOSIT,
                PermissionsEnum::WALLETS_WITHDRAW,
                PermissionsEnum::INVOICES_VIEW,
                PermissionsEnum::INVOICES_DOWNLOAD,
                PermissionsEnum::DASHBOARD_VIEW_SALES,
            ]),
            'design_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::DESIGNS_VIEW,
                PermissionsEnum::DESIGNS_CREATE,
                PermissionsEnum::DESIGNS_UPDATE,
                PermissionsEnum::DESIGNS_DELETE,
                PermissionsEnum::DESIGN_OPTIONS_VIEW,
                PermissionsEnum::DESIGN_OPTIONS_CREATE,
                PermissionsEnum::DESIGN_OPTIONS_UPDATE,
                PermissionsEnum::DESIGN_OPTIONS_DELETE,
            ]),
            'analytics_viewer' => array_merge($basicAdminPermissions, [
                PermissionsEnum::DASHBOARD_VIEW_ANALYTICS,
                PermissionsEnum::DASHBOARD_VIEW_SALES,
            ]),
            'admins_manager' => array_merge($basicAdminPermissions, [
                PermissionsEnum::ADMINS_VIEW,
                PermissionsEnum::ADMINS_CREATE,
                PermissionsEnum::ADMINS_UPDATE,
                PermissionsEnum::ADMINS_DELETE,
                PermissionsEnum::ADMINS_MANAGE_PERMISSIONS,
                PermissionsEnum::ADMINS_MANAGE_ROLES,
                PermissionsEnum::NOTIFICATIONS_DELETE,
                PermissionsEnum::NOTIFICATIONS_SEND_TOKEN,
                PermissionsEnum::NOTIFICATIONS_SEND_DEVICE_TOKEN,
            ])
        ];
        foreach ($adminRoles as $roleName => $permissions) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'admin']);
            foreach ($permissions as $permissionName) {
                Permission::firstOrCreate(['name' => $permissionName, 'guard_name' => 'admin']);
            }
            $role->syncPermissions($permissions);
        }
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);

        $superAdmin->syncPermissions(Permission::where('guard_name', 'admin')->get());



        $customerPermissionsList = PermissionsEnum::customerPermissions();
        foreach ($customerPermissionsList as $permName) {
            Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'customer']);
        }


        $groupRoleMap = [
            'Profile'          => 'customer_profile_manager',
            'Wallet & Finance' => 'customer_finance_manager',
            'Addresses'        => 'customer_address_manager',
            'Orders'           => 'customer_order_manager',
            'Designs'          => 'customer_design_manager',
            'Reviews'          => 'customer_review_manager',
            'Notifications'    => 'customer_notification_manager',
        ];

        $groups = PermissionsEnum::customerPermissionsByGroup();
        foreach ($groups as $groupName => $perms) {
            $roleName = $groupRoleMap[$groupName] ?? 'customer_' . Str::slug($groupName, '_');
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'customer']);
            $role->syncPermissions($perms);
        }
        $defaultCustomerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'customer']);
        $defaultCustomerRole->syncPermissions($customerPermissionsList);

        $restrictedRole = Role::firstOrCreate(['name' => 'restricted_customer', 'guard_name' => 'customer']);
        $restrictedRole->syncPermissions([
            PermissionsEnum::CUST_PROFILE_VIEW,
            PermissionsEnum::CUST_PROFILE_UPDATE,
            PermissionsEnum::CUST_NOTIFICATIONS_VIEW_OWN,
            PermissionsEnum::CUST_ORDERS_VIEW_OWN,
        ]);

        $vipRole = Role::firstOrCreate(['name' => 'vip_customer', 'guard_name' => 'customer']);
        $vipRole->syncPermissions($customerPermissionsList);
    }
}
