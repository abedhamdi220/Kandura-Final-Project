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


        $adminPermissions = [

            'dashboard.view_analytics',
            'dashboard.view_sales',


            'designs.view',
            'designs.create',
            'designs.update',
            'designs.delete',


            'design_options.view',
            'design_options.create',
            'design_options.update',
            'design_options.delete',


            'coupons.view',
            'coupons.create',
            'coupons.update',
            'coupons.delete',


            'orders.view',
            'orders.update_status',
            'orders.send_invoice',


            'invoices.view',
            'invoices.download',


            'customers.view',
            'customers.manage_permissions',


            'addresses.view',


            'wallets.view',
            'wallets.deposit',
            'wallets.withdraw',

            'notifications.view',
            'notifications.mark_read',
            'notifications.delete',
            'notifications.send_device_token',

            'profile.update',
        ];

        $superAdminUniquePermissions = [
            'admins.view',
            'admins.create',
            'admins.update',
            'admins.delete',
            'admins.manage_permissions',

            'settings.view',
            'settings.update',
            'reports.view',
        ];


        $customerPermissions = [

            'profile.view',
            'profile.update',

            'addresses.view_own',
            'addresses.create',
            'addresses.update_own',
            'addresses.delete_own',


            'designs.view',
            'designs.view_own',
            'designs.create',
            'designs.update_own',
            'designs.delete_own',
            'designs.purchase',

            'orders.create',
            'orders.view_own',
            'orders.track_own',
            'orders.cancel_own',
            'orders.reorder_own',

            'invoices.view_own',
            'invoices.download_own',


            'reviews.view_own',
            'reviews.create_own',
            'reviews.update_own',
            'reviews.delete_own',

            'wallet.view_balance',
            'wallet.view_transactions',


            'notifications.view_own',
            'notifications.manage_own',
            'notifications.manage_device_token',
        ];



        foreach (array_merge($adminPermissions, $superAdminUniquePermissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
        }


        foreach ($customerPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'customer']);
        }


        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $adminRole->syncPermissions($adminPermissions);


        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);

        $superAdminRole->syncPermissions(array_merge($adminPermissions, $superAdminUniquePermissions));


        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'customer']);

        $customerRole->syncPermissions([
            'profile.view',
            'profile.update',
            'addresses.view_own',
            'addresses.create',
            'designs.view',
            'designs.purchase',
            'orders.create',
            'orders.view_own',
            'wallet.view_balance',
            'wallet.view_transactions',
            'reviews.create_own',
            'notifications.manage_device_token'
        ]);
    }
}
