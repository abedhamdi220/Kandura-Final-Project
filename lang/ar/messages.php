<?php

return [
    // ... (Previous keys from API) ...
    'wallet_balance_retrieved' => 'تم استرجاع رصيد المحفظة بنجاح',
    'profile_updated' => 'تم تحديث الملف الشخصي بنجاح',
    'invalid_signature' => 'توقيع غير صالح',
    'invalid_payload' => 'بيانات الحمولة غير صالحة',
    'session_id_missing' => 'معرف الجلسة مفقود.',
    'cannot_find_order_id' => 'لا يمكن العثور على رقم الطلب',
    'payment_error' => 'خطأ في عملية الدفع',
    'order_success' => 'تم الطلب بنجاح',
    'shop' => 'المتجر',
    'checkout' => 'الدفع',
    'payment_process_error' => 'حدث خطأ أثناء معالجة الدفع',
    'payment_canceled' => 'تم إلغاء عملية الدفع.',
    'validation_error' => 'خطأ في التحقق من البيانات',
    'unauthorized' => 'غير مصرح لك',
    "permissions_updated_successfully"=>"تم تحديث الصلاحيات بنجاح",
    "cannot_edit_super_admin"=>"لايستطيع التحرير للمدير الرئيسي",
    "cannot_edit_self"=>"لايمكن تعديل حسابك الشخصي",
    "cannot_delete_super_admin"=>"لايمكن حذف المدير الرئيسي",
    'device_token_added' => 'تم إضافة رمز الجهاز بنجاح.',
    "Cannot update order items for paid orders."=>"لايستطيع تحديث عناصر الطلبات للطلبات المدفوعة",
    "cannot_delete_self"=>"لاتستطيع ان تحذف حسابك الشخصي",
    "coupon_min_purchase_not_met"=>"قيمة الطلب لا تكفي للقسيمة",
    //"Design with ID {$itemData['design_id']} not found."=>"الصورة {$itemData['design_id']} غير موجودة",
    'failed_add_token' => 'فشل إضافة الرمز',
    'device_token_required_remove' => 'رمز الجهاز مطلوب لحذفه.',
    'token_removed' => 'تم حذف الرمز بنجاح',
    'orders_retrieved' => 'تم استرجاع الطلبات بنجاح',
    'order_created' => 'تم إنشاء الطلب بنجاح',
    'order_retrieved' => 'تم استرجاع تفاصيل الطلب بنجاح',
    'order_updated' => 'تم تحديث الطلب بنجاح',
    'order_deleted' => 'تم حذف الطلب بنجاح',
    'address_created' => 'تم إضافة العنوان بنجاح',
    'address_updated' => 'تم تحديث العنوان بنجاح',
    'address_deleted' => 'تم حذف العنوان بنجاح',
    'review_created' => 'تم إضافة التقييم بنجاح.',
    'review_not_found' => 'التقييم غير موجود.',
    'review_updated' => 'تم تحديث التقييم بنجاح.',
    'review_deleted' => 'تم حذف التقييم بنجاح.',
    'design_deleted' => 'تم حذف التصميم بنجاح',


    // --- NEW=> Admin Panel Translations ---

    // Admin Wallet
    'deposit_by_admin' => 'إيداع بواسطة المسؤول',
    'withdraw_by_admin' => 'سحب بواسطة المسؤول',
    'wallet_deposit_success' => 'تم إيداع المبلغ بنجاح=> =>amount',
    'wallet_deposit_failed' => 'فشل الإيداع=> =>error',
    'wallet_withdraw_success' => 'تم سحب المبلغ بنجاح=> =>amount',

    // Admin Orders
    'status_updated' => 'تم تحديث الحالة بنجاح',

    // Admin Coupons
    'coupon_created' => 'تم إنشاء الكوبون بنجاح',
    'coupon_updated' => 'تم تحديث الكوبون بنجاح',
    'coupon_deleted' => 'تم حذف الكوبون بنجاح',

    // Admin Customers
    'customer_permissions_updated' => 'تم تحديث صلاحيات العميل بنجاح.',

    // Admin Management
    'admin_created' => 'تم إنشاء مسؤول جديد بنجاح.',
    'admin_updated' => 'تم تحديث بيانات المسؤول بنجاح.',
    'super_admin_delete_error' => 'لا يمكن حذف المسؤول المتميز (Super Admin).',
    'admin_deleted' => 'تم حذف المسؤول بنجاح.',
    'admin_permissions_updated' => 'تم تحديث صلاحيات المسؤول بنجاح.',

    // Admin Invoices
    'invoice_sending_started' => 'بدأت عملية إرسال الفاتورة في الخلفية.',
    'invalid_expired_link' => 'الرابط غير صالح أو منتهي الصلاحية',

    // Admin Design Options
    'design_option_created' => 'تم إنشاء خيار التصميم بنجاح',
    'design_option_updated' => 'تم تحديث خيار التصميم بنجاح',
    'design_option_deleted' => 'تم حذف خيار التصميم بنجاح',

    // Admin Profile
    'profile_update_error' => 'حدث خطأ أثناء تحديث الملف الشخصي.',
    //services
    "Invalid coupon code" => "كود القسيمة غير صالح",
    "You are not authorized to review this item." => "ليس لديك الصلاحية لتقييم هذا العنصر.",
    "You have already reviewed this item." => "لقد قمت بتقييم هذا العنصر مسبقاً.",
    "You are not authorized to view this review." => "ليس لديك صلاحية لعرض هذا التقييم.",
    "You are not authorized to update this review." => "ليس لديك صلاحية لتعديل هذا التقييم.",
    "You are not authorized to delete this review." => "ليس لديك صلاحية لحذف هذا التقييم.",
    "Invalid reviewable type." => "نوع العنصر القابل للمراجعة غير صحيح.",
    "Cannot update order items for non-cash or already paid orders." => "لا يمكن تعديل عناصر الطلب للطلبات غير النقدية أو المدفوعة مسبقاً.",
    //Enums
     "Pending"=> "قيد الانتظار",
    "Processing"=> "قيد التنفيذ",
    "Completed"=> "مكتمل",
    "Cancelled"=> "ملغي",
    "Confirmed"=> "مؤكد",
    "Cash on Delivery"=> "الدفع عند الاستلام",
    "Wallet Balance"=> "رصيد المحفظة",
    "Credit Card"=> "بطاقة ائتمان",
    "Paid"=> "مدفوع",
    "Unpaid"=> "غير مدفوع",
    "Failed"=> "فاشل",
    "Rejected"=> "مرفوض",
    "Deposit"=> "إيداع",
    "Withdraw"=> "سحب",
    "Payment"=> "دفع",
    "Refund"=> "استرداد",
    "Color"=> "اللون",
    "Fabric"=> "القماش",
    "Collar"=> "الياقة",
    "Sleeve"=> "الأكمام",
    "Button"=> "الأزرار",
    //notifications
    "New Coupon Available: :code"=> "كوبون جديد متاح: :code",
    "Get :value off!"=> "احصل على خصم بقيمة :value!",
    "Get :value% off!"=> "احصل على خصم :value%!",
    "New Design Available!"=> "تصميم جديد متاح!",
    "Check out our latest design: :name"=> "تصفح أحدث تصاميمنا: :name",
    "New Design"=> "تصميم جديد",
    "New review received for your :item"=> "تم استلام تقييم جديد لـ :item الخاص بك",
    "Order"=> "الطلب",
    "Design"=> "التصميم",
    //helpers
    "Operation completed successfully"=> "تمت العملية بنجاح",
    "Operation failed"=> "فشلت العملية",
    "Validation failed"=> "فشل التحقق من البيانات",
    "invalid value"=> "قيمة غير صالحة",
      "insufficient_balance"=>"رصيد غير كافي",
      //
      "fixed"=> "ثابت",
    "percentage"=> "نسبة مئوية",
        // Mailbox & Notifications
    'mailbox' => 'بريد التنبيهات',
    'search_mail' => 'بحث في البريد...',
    'inbox' => 'البريد الوارد',
    'starred' => 'المميزة بنجمة',
    'sent' => 'المرسل',
    'spam' => 'البريد المزعج',
    'trash' => 'سلة المهملات',
    'labels' => 'التصنيفات',
    'personal' => 'شخصي',
    'work' => 'عمل',
    'social' => 'اجتماعي',
    'private' => 'خاص',
    'no_messages' => 'لا توجد رسائل متوفرة',
    'mark_as_read' => 'تحديد كمقروء',
    'delete_permanently' => 'حذف نهائياً',

    // Mailbox Actions & Alerts
    'delete_confirm_title' => 'هل أنت متأكد؟',
    'delete_confirm_text' => 'لن تتمكن من التراجع عن هذا الإجراء!',
    'delete_confirm_btn' => 'نعم، احذفه!',
    'cancel_btn' => 'إلغاء',
    'deleted_success_title' => 'تم الحذف!',
    'deleted_success_msg' => 'تم حذف التنبيه بنجاح.',
    'error_msg' => 'حدث خطأ ما، يرجى المحاولة لاحقاً.',

    // Authentication (Sign In Page)
    'heritage_authenticity' => 'أصالة التراث..',
    'modern_touch' => 'بلمسة عصرية',
    'auth_description' => 'إدارة أعمالك في مجال الكندورة الإماراتية بنظام متكامل يجمع بين التصميم الأنيق والأداء القوي.',
    'all_rights_reserved' => 'جميع الحقوق محفوظة.',
    'welcome_back' => 'مرحباً بعودتك',
    'login_subtitle' => 'قم بتسجيل الدخول إلى لوحة التحكم للمتابعة.',
    'email_address' => 'البريد الإلكتروني',
    'password' => 'كلمة المرور',
    'forgot_password' => 'نسيت كلمة المرور؟',
    'remember_me' => 'تذكرني',
    'sign_in' => 'تسجيل الدخول',
    'kandura_system' => 'نظام الكندورة',

    // Page Titles & Headers
    'payment_cancelled' => 'تم إلغاء الدفع',
    'payment_successful' => 'تم الدفع بنجاح!',
    'home_page' => 'الصفحة الرئيسية',
    'welcome_to_store' => 'مرحباً بكم في متجرنا',
    'invoice_details' => 'تفاصيل الفاتورة',

    // Messages & Descriptions
    'payment_process_failed' => 'عملية الدفع لم تكتمل بنجاح. يمكنك المحاولة مرة أخرى.',
    'order_received_success' => 'تم استلام طلبك بنجاح. شكراً لتسوقك معنا.',
    'cancellation_reason' => 'سبب الإلغاء:',
    'order_number' => 'رقم الطلب:',
    'confirmation_email_notice' => 'سيتم إرسال تأكيد الطلب إلى بريدك الإلكتروني قريباً.',
    'discover_products' => 'اكتشف أحدث منتجاتنا وابدأ التسوق الآن.',

    // Email Content (Invoice)
    'hello' => 'مرحباً، :name',
    'thank_you_order' => 'شكراً لطلبك. تجد مرفقاً فاتورة الطلب رقم #:order_number.',
    'total_amount' => 'إجمالي المبلغ:',
    'regards' => 'مع أطيب التحيات،',
    'company_name' => 'اسم شركتك',
    'customer_default' => 'عميلنا العزيز',

    // Buttons & Links
    'return_to_shop' => 'العودة للمتجر',
    'return_to_home' => 'العودة للرئيسية',
    'retry_payment' => 'إعادة محاولة الدفع',
    'view_order_details' => 'عرض تفاصيل الطلب',
    'go_shopping' => 'اذهب للتسوق',
    "Kandura System"=>"نظام ادارة الكندورة",


];
