<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Notification Language Lines (Arabic)
    |--------------------------------------------------------------------------
    */
  "new design"=>"تصميم جديد",
    // --- إشعارات العملاء (Customer) ---
    'order' => [
        'update_title' => 'تحديث حالة الطلب',
        'update_body' => 'تم تحديث حالة طلبك رقم #:order_number إلى :status.',
    ],

    'wallet' => [
        'deposit_title' => 'إيداع ناجح',
        'deposit_body' => 'تم إيداع مبلغ :amount في محفظتك بنجاح.',
        'withdraw_title' => 'سحب ناجح',
        'withdraw_body' => 'تم سحب مبلغ :amount من محفظتك بنجاح.',
    ],

    'invoice' => [
        'whatsapp_message' => "مرحباً :name،\nفاتورتك للطلب رقم #:order_number بإجمالي :total جاهزة.\nيمكنك تحميلها من هنا: :link",
    ],

    'invoice_ready_title' => 'الفاتورة جاهزة للطلب #:order',
    'invoice_ready_body' => 'تم إنشاء فاتورتك وهي جاهزة للتحميل الآن.',

    'review' => [
        'customer_title' => 'شكراً لتقييمك!',
        'customer_body' => 'شكراً لك على تقييم المنتج بـ :rating نجوم.',
    ],

    'coupon' => [
        'new_title' => 'تنبيه: كوبون جديد!',
        'body_fixed' => 'أخبار سارة! استخدم الكود :code للحصول على خصم بقيمة :amount.',
        'body_percentage' => 'أخبار سارة! استخدم الكود :code للحصول على خصم بنسبة :amount%.',
        'database_message' => 'كوبون جديد متاح: :code',
    ],

    'design' => [
        'new_title' => 'تصميم جديد متاح!',
        'new_body' => 'تفقد أحدث تصميماتنا: :name',
    ],


    // --- إشعارات المسؤول (Admin) ---
    'admin' => [
        // NewDesignAdminNotification
        'New Design Created' => 'تم إنشاء تصميم جديد',
        'Design :name created by :user' => 'تم رفع التصميم ":name" بواسطة :user',
        'coupon_used_title' => 'استخدام كوبون جديد',
        'coupon_used_body'  => 'قام العميل :customer باستخدام الكوبون (:coupon) وحصل على خصم بقيمة :amount',
        // NewOrderAdminNotification
        'New Order Received' => 'تم استلام طلب جديد',
        'New Order #:id received.' => 'تم استلام طلب جديد رقم #:id.',
        'With Coupon Used.' => 'مع استخدام كوبون خصم.',
        'Order #:id - Total: :total' => 'الطلب #:id - الإجمالي: :total',

        // NewUserRegisteredNotification
        'New User Registered' => 'تسجيل مستخدم جديد',
        'User :name has joined.' => 'المستخدم :name انضم إلى المنصة.',

        // NewReviewNotification (Admin)
        'New Review Submitted' => 'تم تقديم تقييم جديد',
        'New Review Alert' => 'تنبيه تقييم جديد',
        'A new :rating-star review was placed on :type #:id' => 'تم وضع تقييم :rating نجوم جديد على :type #:id',
        'New :rating stars review on ID #:id. Check Dashboard.' => 'تقييم جديد :rating نجوم للمعرف #:id. تحقق من لوحة التحكم.',
    ],
];
