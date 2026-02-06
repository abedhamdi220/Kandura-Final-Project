<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Notification Language Lines (English)
    |--------------------------------------------------------------------------
    */
    "new design"=>"New Design",
    "design" => [
          'new_title' => 'a new design is available now !',
        'new_body' => 'check our latest design',
    ],
    'order' => [
        'update_title' => 'Order Status Update',
        'update_body' => 'Your order #:order_number status has been updated to :status.',
    ],

    'wallet' => [
        'deposit_title' => 'Deposit Successful',
        'deposit_body' => 'An amount of :amount has been deposited into your wallet.',
        'withdraw_title' => 'Withdrawal Successful',
        'withdraw_body' => 'An amount of :amount has been withdrawn from your wallet.',
    ],

    'invoice' => [
        'whatsapp_message' => "Hello :name,\nYour invoice for order #:order_number with a total of :total is ready.\nYou can download it here: :link",
    ],

    'invoice_ready_title' => 'Invoice Ready for Order #:order',
    'invoice_ready_body' => 'Your invoice has been generated and is ready for download.',

   'review' => [
        'customer_title' => 'thanks for reviewing our designs',
        'customer_body' => 'thanks for reviewing our design with rating stars:',
    ],

    'coupon' => [
        'new_title' => 'New Coupon Alert!',
        'body_fixed' => 'Good news! Use code :code to get a discount of :value AED.',
        'body_percentage' => 'Good news! Use code :code to get a discount of :value%.',
        'database_message' => 'a new coupon available code:',
    ],

    // Admin Dashboard Notifications
    'admin' => [
        'coupon_used_title' => 'Coupon Redeemed',
        'coupon_used_body'  => 'Customer :customer redeemed coupon (:coupon) saving :amount',
        'New Design Created' => 'New Design Created',
        'Design :name created by :user' => 'Design :name created by :user',
        'New Order Received' => 'New Order Received',
        'New Order #:id received.' => 'New Order #:id received.',
        'With Coupon Used.' => 'With Coupon Used.',
        'Order #:id - Total: :total' => 'Order #:id - Total: :total',
        'New User Registered' => 'New User Registered',
        'User :name has joined.' => 'User :name has joined.',
        'New Review Submitted' => 'New Review Submitted',
        'New Review Alert' => 'New Review Alert',
        'A new :rating-star review was placed on :type #:id' => 'A new :rating-star review was placed on :type #:id',
        'New :rating stars review on ID #:id. Check Dashboard.' => 'New :rating stars review on ID #:id. Check Dashboard.',
    ],
];
