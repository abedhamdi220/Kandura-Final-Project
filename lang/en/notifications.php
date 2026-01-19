<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Notification Language Lines
    |--------------------------------------------------------------------------
    */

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
    
    // Keys used at the root level of notifications file based on your code
    'invoice_ready_title' => 'Invoice Ready for Order #:order',
    'invoice_ready_body' => 'Your invoice has been generated and is ready for download.',

    'review' => [
        'new_title' => 'New Review Received',
        'new_body' => 'A user has posted a new review: ":comment"',
    ],

    'coupon' => [
        'new_title' => 'New Coupon Alert!',
        'body_fixed' => 'Good news! Use code :code to get a discount of :amount.',
        'body_percent' => 'Good news! Use code :code to get a :amount% discount.',
    ],
];