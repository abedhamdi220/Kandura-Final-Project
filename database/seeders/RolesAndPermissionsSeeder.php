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

             'profile.view',
            'profile.update',

            // Addresses
            'addresses.view-own',
            'addresses.create',
            'addresses.update-own',
            'addresses.delete-own',


            // Designs
            'designs.view',
            'designs.view-own',
            'designs.create',
            'designs.update-own',
            'designs.delete-own',
            'designs.purchase',

            // Orders
            'orders.create',
            'orders.view-own',
            'orders.cancel-own',
            'orders.track-own',
            'orders.reorder-own',

            // Reviews
            'reviews.create-own',
            'reviews.view-own',
            'reviews.delete-own',
            'reviews.update-own',

            // Wallet
            'wallet.view',
            'wallet.deposit',
            'wallet.withdraw',
            'wallet.transactions-own',

            // Notifications
            'notifications.view-own',
            'notifications.manage-own',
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
        $customerRole->syncPermissions( [  
            'profile.view',
            'profile.update',
            'addresses.view-own',
            'addresses.create',
            'designs.view',
            'designs.purchase',
            'orders.create',
            'orders.view-own',
            'wallet.view',
            'wallet.transactions-own',
            'reviews.create-own']);
    }
}
