<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {

        app()[PermissionRegistrar::class]->forgetCachedPermissions();


        $adminPermissionsList = [
             'addresses.manage-all',
            'users.view', 'users.manage',
            'orders.manage-all',
            'designs.manage-all',
            'coupons.manage',
            'design-options.manage',
            'reviews.manage',
            'wallet.manage',
            'notifications.send',
            'admins.manage',
            'settings.manage',
            'reports.view',
            'roles.manage',
        ];


        $superAdminUniquePermissions = [
            'permissions.manage',
            'users.manage-all',
            'roles.manage-all',
            'settings.manage-all',
        ];


        $customerPermissionsList = [
            'profile.manage',
            'addresses.manage',
            'addresses.manage-own',
            'measurements.manage',
            'designs.manage-own',
            'orders.create',
            'orders.view-own',
            'wallet.view',
            'reviews.create',
            'notifications.view',
            'designs.view',
        ];


        foreach (array_merge($adminPermissionsList, $superAdminUniquePermissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
        }


        foreach ($customerPermissionsList as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'customer']);
        }


        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $adminRole->syncPermissions($adminPermissionsList);


        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);

        $allAdminPermissions = array_merge($adminPermissionsList, $superAdminUniquePermissions);
        $superAdminRole->syncPermissions($allAdminPermissions);


        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'customer']);
        $customerRole->syncPermissions( ['profile.manage','designs.view']);
    }
}
