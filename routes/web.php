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

// ... (Public routes remain unchanged)
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handle'])->name('stripe.webhook');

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

// مسارات المصادقة (Auth Routes)
Route::prefix('authentication/boxed')->group(function () {
    // مسارات الدخول (Guest Only)
    Route::middleware(['guest'])->group(function () {
        Route::get('/sign-in',  [BoxedAuthController::class, 'showSignInForm'])->name('boxedSignIn');
        Route::post('/sign-in', [BoxedAuthController::class, 'signIn']);
    });
    
    // مسار الخروج (تمت إضافته ليعمل مع زر الـ Navbar)
    Route::post('/logout', [BoxedAuthController::class, 'logout'])->name('logout');
});


Route::middleware(['admin'])->group(function () {

    // -----------------------------------------------------------
    //  🔔 Notification Routes
    // -----------------------------------------------------------
    Route::controller(NotificationController::class)
        ->prefix('admin/notifications')
        ->group(function () {
            Route::get('/', 'index')->name('notifications.index');
            Route::post('/read', 'markRead')->name('notifications.read');
            Route::get('/read-all', 'markAllRead')->name('notifications.readAll');
            Route::post('/delete', 'destroy')->name('notifications.delete');
        });

    // 1. Dashboard
    Route::prefix('dashboard')->as('dashboard.')->group(function () {
        Route::get('/analytics', [DashboardController::class, 'analytics'])
            ->name('analytics')
            ->middleware('permission:dashboard.view_analytics');
            
        Route::get('/sales', [DashboardController::class, 'sales'])
            ->name('sales')
            ->middleware('permission:dashboard.view_sales');
    });

    // 2. Admin Resources
    Route::prefix('admin')->as('admin.')->group(function () {

        Route::post('/device-token', [AdminDeviceTokenController::class, 'store'])
            ->name('deviceToken.store')
            ->middleware('permission:notifications.send');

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

        Route::resource('design-options', DesignOptionController::class)
            ->only(['index', 'create', 'store'])
            ->middleware([
                'index'   => 'permission:design-options.view',
                'create'  => 'permission:design-options.create',
                'store'   => 'permission:design-options.create',
            ]);

        Route::resource('addresses', AddressController::class)
            ->only(['index'])
            ->middleware('permission:addresses.view');

        Route::resource('/coupons', CouponController::class)
            ->middleware([
                'index'   => 'permission:coupons.view',
                'create'  => 'permission:coupons.create',
                'store'   => 'permission:coupons.create',
                'edit'    => 'permission:coupons.update',
                'update'  => 'permission:coupons.update',
                'destroy' => 'permission:coupons.delete',
            ]);

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index')
            ->middleware('permission:orders.view');
            
        Route::get('/orders/{id}', [OrderController::class, 'show'])
            ->name('orders.show')
            ->middleware('permission:orders.view');
            
        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus')
            ->middleware('permission:orders.update_status');

        Route::middleware('permission:invoices.view')->group(function() {
            Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
            Route::get('/invoices/{invoice}/preview', [InvoiceController::class, 'preview'])->name('invoice.preview');
            Route::get('/invoice/{order}/{hash}', [InvoiceController::class, 'downloadPublic'])->name('invoice.download.public');
        });
        
        Route::post('/orders/{order}/invoice/send', [InvoiceController::class, 'send'])
            ->name('invoice.send')
            ->middleware('permission:orders.manage_invoice');


        // 3. Super Admin Management
        Route::middleware(['permission:admins.view'])->group(function () {
            Route::resource('admins', AdminManagementController::class)->middleware([
                'create'  => 'permission:admins.create',
                'store'   => 'permission:admins.create',
                'edit'    => 'permission:admins.update',
                'update'  => 'permission:admins.update',
                'destroy' => 'permission:admins.delete',
            ]);
            
            Route::get('/admins/{admin}/permissions', [AdminManagementController::class, 'editPermissions'])
                ->name('admins.edit_permissions')
                ->middleware('permission:admins.manage_permissions');
                
            Route::put('/admins/{admin}/permissions', [AdminManagementController::class, 'updatePermissions'])
                ->name('admins.update_permissions')
                ->middleware('permission:admins.manage_permissions');
        });

        // 4. Customer Management
        Route::middleware(['permission:customers.view'])->group(function () {
            Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');
            
            Route::get('/customers/{customer}/permissions', [CustomerManagementController::class, 'editPermissions'])
                ->name('customers.edit_permissions')
                ->middleware('permission:customers.manage_permissions');
                
            Route::put('/customers/{customer}/permissions', [CustomerManagementController::class, 'updatePermissions'])
                ->name('customers.update_permissions')
                ->middleware('permission:customers.manage_permissions');
        });

        // 5. Wallets
        Route::prefix('wallets')->group(function () {
            Route::get('/', [WalletController::class, 'index'])
                ->name('wallet.index')
                ->middleware('permission:wallets.view');
                
            Route::get('/{id}/history', [WalletController::class, 'show'])
                ->name('wallet.show')
                ->middleware('permission:wallets.view');

            Route::get('/{id}/deposit', [WalletController::class, 'depositView'])
                ->name('wallet.deposit.view')
                ->middleware('permission:wallets.deposit');
                
            Route::post('/deposit', [WalletController::class, 'deposit'])
                ->name('wallet.deposit')
                ->middleware('permission:wallets.deposit');

            Route::get('/{id}/withdraw', [WalletController::class, 'withdrawView'])
                ->name('wallet.withdraw.view')
                ->middleware('permission:wallets.withdraw');
                
            Route::post('/withdraw', [WalletController::class, 'withdraw'])
                ->name('wallet.withdraw')
                ->middleware('permission:wallets.withdraw');
        });
    });

    // Profile
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
        Route::get('/account-setting', [AdminProfileController::class, 'accountSettings'])->name('accountSetting');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])
            ->name('profile.update')
            ->middleware('permission:profile.update');
    });
});