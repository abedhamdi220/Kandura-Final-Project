<?php

use App\Http\Controllers\Api\Customer\CheckoutController;
use App\Http\Controllers\Api\Customer\StripeWebhookController;
use App\Http\Controllers\Web\Admin\AddressController;
use App\Http\Controllers\Web\Admin\AdminManagementController;
use App\Http\Controllers\Web\Admin\AdminProfileController;
use App\Http\Controllers\Web\Admin\CouponController;
use App\Http\Controllers\Web\Admin\CustomerManagementController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\DesignController;
use App\Http\Controllers\Web\Admin\DesignOptionController;
use App\Http\Controllers\Web\Admin\InvoiceController;
use App\Http\Controllers\Web\Admin\OrderController;
use App\Http\Controllers\Web\Admin\WalletController;
use App\Http\Controllers\Web\Admin\NotificationController;
use App\Http\Controllers\Web\Auth\BoxedAuthController;
use App\Http\Controllers\Api\AdminDeviceTokenController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ar'])) {
        abort(400, 'Language not supported');
    }
    session()->put('locale', $locale);
    App::setLocale($locale);
    return redirect()->back();
})->name('language');

//   Webhooks & Callbacks (Public)
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');


//  (Authentication)
Route::prefix('authentication/boxed')->group(function () {
    Route::middleware(['guest'])->group(function () {
        Route::get('/sign-in',  [BoxedAuthController::class, 'showSignInForm'])->name('boxedSignIn');
        Route::post('/sign-in', [BoxedAuthController::class, 'signIn']);
    });

    Route::post('/logout', [BoxedAuthController::class, 'logout'])->name('logout');
});


//  Admin Routes
//  ملاحظة: تأكد من أن الـ middleware 'admin' يقوم بالتحقق من تسجيل الدخول والـ Guard
Route::middleware(['admin'])->group(function () {

    // =============================================
    // 1. الملف الشخصي (متاح لكل الأدمنز المسجلين)
    // =============================================
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
        Route::get('/account-setting', [AdminProfileController::class, 'accountSettings'])->name('accountSetting');
        // تحديث الملف الشخصي قد يتطلب صلاحية خاصة أو يكون متاحاً للجميع لتحديث بياناتهم الخاصة
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])
            ->name('profile.update');
            // ->middleware('permission:profile.update'); // قم بإلغاء التعليق إذا كانت هناك صلاحية خاصة
    });

    // =============================================
    // 2. لوحة التحكم (Dashboard)
    // =============================================
    Route::prefix('dashboard')->as('dashboard.')->group(function () {
        Route::get('/analytics', [DashboardController::class, 'analytics'])
            ->name('analytics')
            ->middleware('permission:dashboard.view_analytics');

        Route::get('/sales', [DashboardController::class, 'sales'])
            ->name('sales')
            ->middleware('permission:dashboard.view_sales');
    });

    // =============================================
    // 3. إدارة النظام (Admin Section)
    // =============================================
    Route::prefix('admin')->as('admin.')->group(function () {

        // --- Notifications ---
        Route::controller(NotificationController::class)
            ->prefix('notifications')
            ->group(function () {
                Route::get('/', 'index')->name('notifications.index')->middleware('permission:notifications.view');
                Route::post('/read', 'markRead')->name('notifications.read')->middleware('permission:notifications.mark_read');
                Route::get('/read-all', 'markAllRead')->name('notifications.readAll')->middleware('permission:notifications.mark_read');
                Route::post('/delete', 'destroy')->name('notifications.delete')->middleware('permission:notifications.delete');
            });

        // --- Device Token (FCM) ---
        Route::post('/device-token', [AdminDeviceTokenController::class, 'store'])
            ->name('deviceToken.store')
            ->middleware('permission:notifications.send_device_token');

        // --- Designs ---
        Route::resource('designs', DesignController::class)
            ->middleware([
                'index'   => 'permission:designs.view',
                'show'    => 'permission:designs.view',
                'create'  => 'permission:designs.create',
                'store'   => 'permission:designs.create',
                'edit'    => 'permission:designs.update',
                'update'  => 'permission:designs.update',
                'destroy' => 'permission:designs.delete',
            ]);

        // --- Design Options ---
        Route::resource('design-options', DesignOptionController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->middleware([
                'index'   => 'permission:design_options.view',
                'create'  => 'permission:design_options.create',
                'store'   => 'permission:design_options.create',
                'edit'    => 'permission:design_options.update',
                'update'  => 'permission:design_options.update',
                'destroy' => 'permission:design_options.delete',
            ]);

        // --- Addresses ---
        Route::resource('addresses', AddressController::class)
            ->only(['index'])
            ->middleware('permission:addresses.view');

        // --- Coupons ---
        Route::resource('/coupons', CouponController::class)
            ->middleware([
                'index'   => 'permission:coupons.view',
                'create'  => 'permission:coupons.create',
                'store'   => 'permission:coupons.create',
                'edit'    => 'permission:coupons.update',
                'update'  => 'permission:coupons.update',
                'destroy' => 'permission:coupons.delete',
            ]);

        // --- Orders ---
        Route::controller(OrderController::class)->group(function() {
            Route::get('/orders', 'index')->name('orders.index')->middleware('permission:orders.view');
            Route::get('/orders/{id}', 'show')->name('orders.show')->middleware('permission:orders.view');

            // تغيير حالة الطلب
            Route::post('/orders/{id}/status', 'updateStatus')
                ->name('orders.updateStatus')
                ->middleware('permission:orders.update_status');
        });

        // --- Invoices ---
        Route::controller(InvoiceController::class)->group(function () {
            Route::get('invoices', 'index')->name('invoices.index')->middleware('permission:invoices.view');
            Route::get('/invoices/{invoice}/preview', 'preview')->name('invoice.preview')->middleware('permission:invoices.view');
            // التنزيل العام قد لا يحتاج صلاحية أدمن إذا كان عبر رابط موقع، لكن هنا نضعه كروت محمي
            Route::get('/invoice/{order}/{hash}', 'downloadPublic')->name('invoice.download.public');

            Route::post('/orders/{order}/invoice/send', 'send')
                ->name('invoice.send')
                ->middleware('permission:orders.send_invoice'); // أو invoices.send حسب السيمائية
        });

        // --- Admins Management ---
        Route::controller(AdminManagementController::class)->group(function() {
            // صلاحيات خاصة لإدارة صلاحيات الأدمن الآخرين
            Route::get('admins/{admin}/permissions', 'editPermissions')
                ->name('admins.permissions.edit')
                ->middleware('permission:admins.manage_permissions');

            Route::put('admins/{admin}/permissions', 'updatePermissions')
                ->name('admins.permissions.update')
                ->middleware('permission:admins.manage_permissions');
        });

        Route::resource('admins', AdminManagementController::class)->middleware([
            'index'   => 'permission:admins.view',
            'create'  => 'permission:admins.create',
            'store'   => 'permission:admins.create',
            'edit'    => 'permission:admins.update',
            'update'  => 'permission:admins.update',
            'destroy' => 'permission:admins.delete',
        ]);

        // --- Customers Management ---
        Route::controller(CustomerManagementController::class)->group(function () {
            Route::get('/customers', 'index')
                ->name('customers.index')
                ->middleware('permission:customers.view');

            Route::get('/customers/{customer}/permissions', 'editPermissions')
                ->name('customers.edit_permissions')
                ->middleware('permission:customers.manage_permissions');

            Route::put('/customers/{customer}/permissions', 'updatePermissions')
                ->name('customers.update_permissions')
                ->middleware('permission:customers.manage_permissions');
        });

        // --- Wallets ---
        Route::prefix('wallets')->controller(WalletController::class)->group(function () {
            Route::get('/', 'index')
                ->name('wallet.index')
                ->middleware('permission:wallets.view');

            Route::get('/{customer}/history', 'show')
                ->name('wallet.show')
                ->middleware('permission:wallets.view');

            Route::get('/{customer}/deposit', 'depositView')
                ->name('wallet.deposit.view')
                ->middleware('permission:wallets.deposit'); // صلاحية الإيداع

            Route::post('/deposit', 'deposit')
                ->name('wallet.deposit')
                ->middleware('permission:wallets.deposit');

            Route::get('/{customer}/withdraw', 'withdrawView')
                ->name('wallet.withdraw.view')
                ->middleware('permission:wallets.withdraw'); // صلاحية السحب

            Route::post('/withdraw', 'withdraw')
                ->name('wallet.withdraw')
                ->middleware('permission:wallets.withdraw');
        });
    });
});
