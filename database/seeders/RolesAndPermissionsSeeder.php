<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        Permission::insert([
            [
                'name' => 'profile.manage',
                'guard_name' => 'api'
            ],
            [
                'name' => 'addresses.manage',
                'guard_name' => 'api'
            ],
            [
                'name' => 'addresses.manage-own',
                'guard_name' => 'api'
            ],
            [
                'name' => 'measurements.manage',
                'guard_name' => 'api'
            ],
            [
                'name' => 'designs.manage-own',
                'guard_name' => 'api'
            ],
            [
                'name' => 'orders.create',
                'guard_name' => 'api'
            ],
            [
                'name' => 'orders.view-own',
                'guard_name' => 'api'
            ],
            [
                'name' => 'wallet.view',
                'guard_name' => 'api'
            ],
            [
                'name' => 'reviews.create',
                'guard_name' => 'api'
            ],
            [
                'name' => 'notifications.view',
                'guard_name' => 'api'
            ],
        ]);

        Permission::insert([

            [
                'name' => 'addresses.manage',
                'guard_name' => 'web',
            ],

            [
                'name' => 'addresses.manage-all',
                'guard_name' => 'web',
            ],
            [
                'name' => 'users.view',
                'guard_name' => 'web',
            ],
            [
                'name' => 'users.manage',
                'guard_name' => 'web',
            ],
            [
                'name' => 'orders.manage-all',
                'guard_name' => 'web',
            ],
            [
                'name' => 'designs.manage-all',
                'guard_name' => 'web',
            ],
            [
                'name' => 'coupons.manage',
                'guard_name' => 'web',
            ],
            [
                'name' => 'design-options.manage',
                'guard_name' => 'web',
            ],
            [
                'name' => 'reviews.manage',
                'guard_name' => 'web',
            ],
            [
                'name' => 'wallet.manage',
                'guard_name' => 'web',
            ],
            [
                'name' => 'notifications.send',
                'guard_name' => 'web',
            ],
        ]);

        Permission::insert([
            [
                'name' => 'admins.manage',
                'guard_name' => 'web'
            ],
            [
                'name' => 'settings.manage',
                'guard_name' => 'web'
            ],
            [
                'name' => 'reports.view',
                'guard_name' => 'web'
            ],
            [
                'name' => 'roles.manage',
                'guard_name' => 'web'
            ],
        ]);

        $guest_role = Role::create(['name' => 'guest', 'guard_name' => 'api']);

        $userRole = Role::create(['name' => 'user', 'guard_name' => 'api']);
        $userRole->syncPermissions([
            'profile.manage',
            'addresses.manage-own',
            'measurements.manage',
            'designs.manage-own',
            'orders.create',
            'orders.view-own',
            'wallet.view',
            'reviews.create',
            'notifications.view',
        ]);
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminApiRole = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $adminApiRole->givePermissionTo(Permission::where('guard_name', 'api')->get());

        $adminRole->givePermissionTo([
            'addresses.manage-all',
            'users.view',
            'users.manage',
            'orders.manage-all',
            'designs.manage-all',
            'coupons.manage',
            'design-options.manage',
            'reviews.manage',
            'wallet.manage',
            'notifications.send',
        ]);
        $superAdminRole = Role::create(['name' => 'super_admin', 'guard_name' => 'web']);
        $superAdminApiRole = Role::create(['name' => 'super_admin', 'guard_name' => 'api']);
        $superAdminRole->givePermissionTo(Permission::where('guard_name', 'web')->get());
        $superAdminApiRole->givePermissionTo(Permission::where('guard_name', 'api')->get());
    }
}
