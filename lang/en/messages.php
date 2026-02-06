<?php

return [

    // ... (Previous keys from API) ...
    'wallet_balance_retrieved' => 'Wallet balance retrieved successfully',
    'profile_updated' => 'Profile updated successfully',
    'invalid_signature' => 'Invalid signature',
    'invalid_payload' => 'Invalid payload',
    'session_id_missing' => 'Session ID is missing.',
    'cannot_find_order_id' => 'Cannot find order id',
    'payment_error' => 'Error in payment',
    'order_success' => 'Order Success',
    'shop' => 'Shop',
    'checkout' => 'Checkout',
    'payment_process_error' => 'Error in payment process',
    'payment_canceled' => 'Payment canceled.',
    'validation_error' => 'Validation Error',
    'unauthorized' => 'Unauthorized',
    'device_token_added' => 'Device token added successfully.',
    'failed_add_token' => 'Failed to add token',
    'device_token_required_remove' => 'Device token is required to remove it.',
    'token_removed' => 'Token removed successfully',
    'orders_retrieved' => 'Orders retrieved successfully',
    'order_created' => 'Order created successfully',
    'order_retrieved' => 'Order retrieved successfully',
    'order_updated' => 'Order updated successfully',
    'order_deleted' => 'Order deleted successfully',
    'address_created' => 'Address created successfully',
    'address_updated' => 'Address updated successfully',
    'address_deleted' => 'Address deleted successfully',
    'review_created' => 'Review created successfully.',
    'review_not_found' => 'Review not found.',
    'review_updated' => 'Review updated successfully.',
    'review_deleted' => 'Review deleted successfully.',
    'design_deleted' => 'Design deleted successfully',
"permissions_updated_successfully"=>"permissions updated successfully",
"cannot_edit_super_admin"=>"cannot edit super_admin",
"cannot_edit_self"=>"cannot edit self",
"cannot_delete_super_admin"=>"cannot delete super_admin",
"cannot_delete_self"=>"cannot_delete_self",
"coupon_min_purchase_not_met"=>"coupon min purchase not met",
"Cannot update order items for paid orders."=>"Cannot update order items for paid orders.",
//"Design with ID {$itemData['design_id']} not found."=>"Design with ID {$itemData['design_id']} not found.",
    // --- NEW=> Admin Panel Translations ---


    // Admin Wallet
    'deposit_by_admin' => 'Deposit by Admin',
    'withdraw_by_admin' => 'Withdraw by Admin',
    'wallet_deposit_success' => 'Successfully deposited amount=> =>amount',
    'wallet_deposit_failed' => 'Failed to deposit=> =>error',
    'wallet_withdraw_success' => 'Successfully withdrawn amount=> =>amount',

    // Admin Orders
    'status_updated' => 'Status updated successfully',

    // Admin Coupons
    'coupon_created' => 'Coupon created successfully',
    'coupon_updated' => 'Coupon updated successfully',
    'coupon_deleted' => 'Coupon deleted successfully',

    // Admin Customers
    'customer_permissions_updated' => 'Customer permissions updated successfully.',

    // Admin Management
    'admin_created' => 'New Admin created successfully.',
    'admin_updated' => 'Admin updated successfully.',
    'super_admin_delete_error' => 'Super Admin can not be deleted.',
    'admin_deleted' => 'Admin deleted successfully.',
    'admin_permissions_updated' => 'Admin permissions updated successfully.',

    // Admin Invoices
    'invoice_sending_started' => 'Invoice sending process has started in the background.',
    'invalid_expired_link' => 'Invalid or expired link',

    // Admin Design Options
    'design_option_created' => 'Design Option Created Successfully',
    'design_option_updated' => 'Design Option Updated Successfully',
    'design_option_deleted' => 'Design Option Deleted Successfully',

    // Admin Profile
    'profile_update_error' => 'An error occurred while updating profile.',
    //services
    "Invalid coupon code" => "Invalid coupon code",
    "You are not authorized to review this item." => "You are not authorized to review this item.",
    "You have already reviewed this item." =>  "You have already reviewed this item.",
    "You are not authorized to view this review." => "You are not authorized to view this review.",
    "You are not authorized to update this review." => "You are not authorized to update this review.",
    "You are not authorized to delete this review." => "You are not authorized to delete this review.",
    "Invalid reviewable type." => "Invalid reviewable type.",
    "Cannot update order items for non-cash or already paid orders." => "Cannot update order items for non-cash or already paid orders.",
    //Enums
    "Pending"=> "Pending",
    "Processing"=> "Processing",
    "Completed"=> "Completed",
    "Cancelled"=> "Cancelled",
    "Confirmed"=> "Confirmed",
    "Cash on Delivery"=> "Cash on Delivery",
    "Wallet Balance"=> "Wallet Balance",
    "Credit Card"=> "Credit Card",
    "Paid"=> "Paid",
    "Unpaid"=> "Unpaid",
    "Failed"=> "Failed",
    "Rejected"=> "Rejected",
    "Deposit"=> "Deposit",
    "Withdraw"=> "Withdraw",
    "Payment"=> "Payment",
    "Refund"=> "Refund",
    "Color"=> "Color",
    "Fabric"=> "Fabric",
    "Collar"=> "Collar",
    "Sleeve"=> "Sleeve",
    "Button"=> "Button",
      "fixed"=> "Fixed",
    "percentage"=> "Percentage",
    "insufficient_balance"=>"insufficient balance",

    //notifications
    "New Coupon Available: :code"=> "New Coupon Available: :code",
    "Get :value off!"=> "Get :value off!",
    "Get :value% off!"=>"Get :value% off!",
    "New Design Available!"=> "New Design Available!",
    "Check out our latest design: :name"=> "Check out our latest design: :name",
    "New Design"=> "New Design",
    "New review received for your :item"=> "New review received for your :item",
    "Order"=> "Order",
    "Design"=> "Design",
    //helpers
    "Operation completed successfully"=> "Operation completed successfully",
    "Operation failed"=>"Operation failed",
    "Validation failed"=> "Validation failed",
    "invalid value"=>"Invalid value",
    // Mailbox & Notifications
    'mailbox' => 'Mailbox Notifications',
    'search_mail' => 'Search Mail...',
    'inbox' => 'Inbox',
    'starred' => 'Starred',
    'sent' => 'Sent',
    'spam' => 'Spam',
    'trash' => 'Trash',
    'labels' => 'Labels',
    'personal' => 'Personal',
    'work' => 'Work',
    'social' => 'Social',
    'private' => 'Private',
    'no_messages' => 'No messages available',
    'mark_as_read' => 'Mark as Read',
    'delete_permanently' => 'Delete Permanently',

    // Mailbox Actions & Alerts
    'delete_confirm_title' => 'Are you sure?',
    'delete_confirm_text' => "You won't be able to revert this!",
    'delete_confirm_btn' => 'Yes, delete it!',
    'cancel_btn' => 'Cancel',
    'deleted_success_title' => 'Deleted!',
    'deleted_success_msg' => 'Notification has been deleted.',
    'error_msg' => 'Something went wrong, please try again.',

    // Authentication (Sign In Page)
    'heritage_authenticity' => 'Heritage authenticity..',
    'modern_touch' => 'with a modern touch',
    'auth_description' => 'Manage your Emirati wear business with an integrated system combining elegant design with powerful performance.',
    'all_rights_reserved' => 'All rights reserved.',
    'welcome_back' => 'Welcome Back',
    'login_subtitle' => 'Log in to your admin dashboard to continue.',
    'email_address' => 'Email Address',
    'password' => 'Password',
    'forgot_password' => 'Forgot Password?',
    'remember_me' => 'Remember me',
    'sign_in' => 'Sign In',
    'kandura_system' => 'Kandura System',

    // Page Titles & Headers
    'payment_cancelled' => 'Payment Cancelled',
    'payment_successful' => 'Payment Successful!',
    'home_page' => 'Home Page',
    'welcome_to_store' => 'Welcome to our Store',
    'invoice_details' => 'Invoice Details',

    // Messages & Descriptions
    'payment_process_failed' => 'The payment process was not successful. You can try again.',
    'order_received_success' => 'Your order has been received successfully. Thank you for shopping with us.',
    'cancellation_reason' => 'Cancellation Reason:',
    'order_number' => 'Order Number:',
    'confirmation_email_notice' => 'An order confirmation will be sent to your email shortly.',
    'discover_products' => 'Discover our latest products and start shopping now.',

    // Email Content (Invoice)
    'hello' => 'Hello, :name',
    'thank_you_order' => 'Thank you for your order. Please find your invoice attached for Order #:order_number.',
    'total_amount' => 'Total Amount:',
    'regards' => 'Regards,',
    'company_name' => 'Your Company Name',
    'customer_default' => 'Customer',

    // Buttons & Links
    'return_to_shop' => 'Return to Shop',
    'return_to_home' => 'Return to Home',
    'retry_payment' => 'Retry Payment',
    'view_order_details' => 'View Order Details',
    'go_shopping' => 'Go Shopping',
    "Kandura System"=>"Kandura System"

];
