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
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ==========================================================
        // 1. Define Granular Admin Permissions
        // ==========================================================
        $adminPermissionsList = [
            // Dashboard
            'dashboard.view_analytics',
            'dashboard.view_sales',

            // Designs (Detailed)
            'designs.view',
            'designs.create',
            'designs.update',
            'designs.delete',

            // Design Options
            'design-options.view',
            'design-options.create',
            'design-options.delete', // If needed later

            // Coupons
            'coupons.view',
            'coupons.create',
            'coupons.update',
            'coupons.delete',

            // Orders
            'orders.view',
            'orders.update_status', // For changing status
            'orders.manage_invoice', // For sending/previewing invoices

            // Invoices
            'invoices.view',
            
            // Customers
            'customers.view',
            'customers.manage_permissions', // Specific for updating customer permissions

            // Addresses
            'addresses.view',
            
            // Wallets (Admin Side)
            'wallets.view',
            'wallets.deposit',
            'wallets.withdraw',

            // Device Tokens
            'notifications.send',

            // Admin Profile
            'profile.update', // Admin updating their own profile
        ];

        // ==========================================================
        // 2. Super Admin Exclusive Permissions
        // ==========================================================
        $superAdminUniquePermissions = [
            'admins.view',
            'admins.create',
            'admins.update',
            'admins.delete',
            'admins.manage_permissions', // Editing other admins' permissions
            
            'settings.view',
            'settings.update',
            
            'reports.view', // Advanced reports
        ];

        // ==========================================================
        // 3. Customer Permissions (Kept as is or refined)
        // ==========================================================
        $customerPermissionsList = [
            'profile.view',
            'profile.update',

            // Addresses
            'addresses.view-own',
            'addresses.create',
            'addresses.update-own',
            'addresses.delete-own',

            // Designs
            'designs.view',       // Public view
            'designs.view-own',   // View bought designs
            'designs.create',     // Request custom design?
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
            'wallet.deposit',     // If customers can deposit themselves
            'wallet.withdraw',    // Request withdraw
            'wallet.transactions-own',

            // Notifications
            'notifications.view-own',
            'notifications.manage-own',
        ];

        // ==========================================================
        // 4. Create Permissions in Database
        // ==========================================================

        // Create Admin Permissions
        foreach (array_merge($adminPermissionsList, $superAdminUniquePermissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'admin']);
        }

        // Create Customer Permissions
        foreach ($customerPermissionsList as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'customer']);
        }

        // ==========================================================
        // 5. Create Roles and Assign Permissions
        // ==========================================================

        // --- Role: Admin ---
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'admin']);
        $adminRole->syncPermissions($adminPermissionsList);

        // --- Role: Super Admin ---
        $superAdminRole = Role::firstOrCreate(['name' => 'super_admin', 'guard_name' => 'admin']);
        // Super Admin gets EVERYTHING (Admin list + Unique list)
        $allAdminPermissions = array_merge($adminPermissionsList, $superAdminUniquePermissions);
        $superAdminRole->syncPermissions($allAdminPermissions);

        // --- Role: Customer ---
        $customerRole = Role::firstOrCreate(['name' => 'customer', 'guard_name' => 'customer']);
        // Assign default permissions for a new customer
        $customerRole->syncPermissions([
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
            'reviews.create-own'
        ]);
    }
}