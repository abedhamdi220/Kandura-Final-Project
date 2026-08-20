<?php

namespace App\Enums;

class PermissionsEnum
{
    /*
     * =================================================================
     * ADMIN PERMISSIONS (Guard: admin)
     * =================================================================
     */
    // Dashboard
    const DASHBOARD_VIEW_ANALYTICS = 'dashboard.view_analytics';
    const DASHBOARD_VIEW_SALES     = 'dashboard.view_sales';

    // Orders
    const ORDERS_VIEW           = 'orders.view';
    const ORDERS_CREATE         = 'orders.create';
    const ORDERS_UPDATE_STATUS  = 'orders.update_status';
    const ORDERS_CANCEL         = 'orders.cancel';
    const ORDERS_DELETE         = 'orders.delete';
    const ORDERS_SEND_INVOICE   = 'orders.send_invoice';

    // Invoices
    const INVOICES_VIEW         = 'invoices.view';
    const INVOICES_DOWNLOAD     = 'invoices.download';

    // Coupons
    const COUPONS_VIEW          = 'coupons.view';
    const COUPONS_CREATE        = 'coupons.create';
    const COUPONS_UPDATE        = 'coupons.update';
    const COUPONS_DELETE        = 'coupons.delete';
    const COUPONS_APPLY         = 'coupons.apply_to_users';

    // Wallets (Finance)
    const WALLETS_VIEW           = 'wallets.view';
    const WALLETS_DEPOSIT        = 'wallets.deposit';
    const WALLETS_WITHDRAW       = 'wallets.withdraw';
    const WALLETS_MODIFY_BALANCE = 'wallets.modify_balance';

    // Designs
    const DESIGNS_VIEW          = 'designs.view';
    const DESIGNS_CREATE        = 'designs.create';
    const DESIGNS_UPDATE        = 'designs.update';
    const DESIGNS_DELETE        = 'designs.delete';

    // Design Options
    const DESIGN_OPTIONS_VIEW   = 'design_options.view';
    const DESIGN_OPTIONS_CREATE = 'design_options.create';
    const DESIGN_OPTIONS_UPDATE = 'design_options.update';
    const DESIGN_OPTIONS_DELETE = 'design_options.delete';

    // Reviews
    const REVIEWS_VIEW          = 'reviews.view';
    const REVIEWS_DELETE        = 'reviews.delete';

    // Customers
    const CUSTOMERS_VIEW        = 'customers.view';
    const CUSTOMERS_CREATE      = 'customers.create';
    const CUSTOMERS_UPDATE      = 'customers.update';
    const CUSTOMERS_DELETE      = 'customers.delete';
    const CUSTOMERS_BAN         = 'customers.ban';
    const CUSTOMERS_MANAGE_PERMISSIONS = 'customers.manage_permissions';

    // Addresses
    const ADDRESSES_VIEW        = 'addresses.view';
    const ADDRESSES_DELETE      = 'addresses.delete';

    // Admins Management
    const ADMINS_VIEW           = 'admins.view';
    const ADMINS_CREATE         = 'admins.create';
    const ADMINS_UPDATE         = 'admins.update';
    const ADMINS_DELETE         = 'admins.delete';
    const ADMINS_MANAGE_PERMISSIONS = 'admins.manage_permissions';
    const ADMINS_MANAGE_ROLES       = 'admins.manage_roles';

    // Profile
    const PROFILE_UPDATE        = 'profile.update';

    // Notifications
    const NOTIFICATIONS_VIEW    = 'notifications.view';
    const NOTIFICATIONS_MARK_READ = 'notifications.mark_read';
    const NOTIFICATIONS_DELETE  = 'notifications.delete';
    const NOTIFICATIONS_SEND_TOKEN = 'notifications.send_token';
    const NOTIFICATIONS_SEND_DEVICE_TOKEN = 'notifications.send_device_token';

    /*
     * =================================================================
     * CUSTOMER PERMISSIONS (Guard: customer)
     * =================================================================
     */
    // Profile
    const CUST_PROFILE_VIEW             = 'profile.view';
    const CUST_PROFILE_UPDATE           = 'profile.update';

    // Wallet
    const CUST_WALLET_VIEW_BALANCE      = 'wallet.view_balance';
    const CUST_WALLET_VIEW_TRANSACTIONS = 'wallet.view_transactions';

    // Addresses
    const CUST_ADDRESSES_VIEW_OWN       = 'addresses.view_own';
    const CUST_ADDRESSES_CREATE         = 'addresses.create';
    const CUST_ADDRESSES_UPDATE_OWN     = 'addresses.update_own';
    const CUST_ADDRESSES_DELETE_OWN     = 'addresses.delete_own';

    // Invoices
    const CUST_INVOICES_VIEW_OWN        = 'invoices.view_own';
    const CUST_INVOICES_DOWNLOAD_OWN    = 'invoices.download_own';

    // Notifications
    const CUST_NOTIFICATIONS_VIEW_OWN   = 'notifications.view_own';
    const CUST_NOTIFICATIONS_MANAGE_OWN = 'notifications.manage_own';
    const CUST_NOTIFICATIONS_MANAGE_DEVICE_TOKEN = 'notifications.manage_device_token'; // FCM

    // Orders
    const CUST_ORDERS_VIEW_OWN          = 'orders.view_own';
    const CUST_ORDERS_TRACK_OWN         = 'orders.track_own';
    const CUST_ORDERS_CREATE            = 'orders.create';
    const CUST_ORDERS_REORDER_OWN       = 'orders.reorder_own';
    const CUST_ORDERS_CANCEL_OWN        = 'orders.cancel_own';

    // Designs
    const CUST_DESIGNS_VIEW             = 'designs.view';
    const CUST_DESIGNS_CREATE           = 'designs.create';
    const CUST_DESIGNS_UPDATE_OWN       = 'designs.update_own';
    const CUST_DESIGNS_DELETE_OWN       = 'designs.delete_own';

    // Reviews
    const CUST_REVIEWS_VIEW_OWN         = 'reviews.view_own';
    const CUST_REVIEWS_CREATE_OWN       = 'reviews.create_own';
    const CUST_REVIEWS_UPDATE_OWN       = 'reviews.update_own';
    const CUST_REVIEWS_DELETE_OWN       = 'reviews.delete_own';

    /**
     * Group customer permissions for UI display (Optional helper)
     */
    public static function customerPermissionsByGroup(): array
    {
        return [
            'Profile' => [
                self::CUST_PROFILE_VIEW, self::CUST_PROFILE_UPDATE
            ],
            'Wallet & Finance' => [
                self::CUST_WALLET_VIEW_BALANCE, self::CUST_WALLET_VIEW_TRANSACTIONS,
                self::CUST_INVOICES_VIEW_OWN, self::CUST_INVOICES_DOWNLOAD_OWN
            ],
            'Addresses' => [
                self::CUST_ADDRESSES_VIEW_OWN, self::CUST_ADDRESSES_CREATE,
                self::CUST_ADDRESSES_UPDATE_OWN, self::CUST_ADDRESSES_DELETE_OWN
            ],
            'Orders' => [
                self::CUST_ORDERS_VIEW_OWN, self::CUST_ORDERS_TRACK_OWN,
                self::CUST_ORDERS_CREATE, self::CUST_ORDERS_REORDER_OWN, self::CUST_ORDERS_CANCEL_OWN
            ],
            'Designs' => [
                self::CUST_DESIGNS_VIEW, self::CUST_DESIGNS_CREATE,
                self::CUST_DESIGNS_UPDATE_OWN, self::CUST_DESIGNS_DELETE_OWN
            ],
            'Reviews' => [
                self::CUST_REVIEWS_VIEW_OWN, self::CUST_REVIEWS_CREATE_OWN,
                self::CUST_REVIEWS_UPDATE_OWN, self::CUST_REVIEWS_DELETE_OWN
            ],
            'Notifications' => [
                self::CUST_NOTIFICATIONS_VIEW_OWN, self::CUST_NOTIFICATIONS_MANAGE_OWN,
                self::CUST_NOTIFICATIONS_MANAGE_DEVICE_TOKEN
            ],
        ];
    }

   
    public static function customerPermissions(): array
    {
        $all = [];
        foreach (self::customerPermissionsByGroup() as $group) {
            $all = array_merge($all, $group);
        }
        return array_unique($all);
    }
}
