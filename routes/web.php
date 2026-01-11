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
use App\Http\Controllers\Web\Auth\BoxedAuthController;
// Import the Device Token Controller
use App\Http\Controllers\Api\Admin\AdminDeviceTokenController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;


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

Route::prefix('authentication/boxed')->group(function () {
    Route::get('/sign-in',  [BoxedAuthController::class, 'showSignInForm'])->name('boxedSignIn');
    Route::post('/sign-in', [BoxedAuthController::class, 'signIn']);
    Route::get('/sign-up',  [BoxedAuthController::class, 'showSignUpForm'])->name('boxedSignUp');
    Route::post('/sign-up', [BoxedAuthController::class, 'signUp']);
});

Route::middleware(['admin'])->group(function () {

    // Dashboard Group
    Route::prefix('dashboard')->as('dashboard.')->group(function () {
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
        Route::get('/sales',     [DashboardController::class, 'sales'])->name('sales');
    });

    // Admin Resources Group
    Route::prefix('admin')->as('admin.')->group(function () {

        // --- NEW ROUTE ADDED HERE ---
        // الرابط أصبح: domain.com/admin/device-token
        Route::post('/device-token', [AdminDeviceTokenController::class, 'store'])->name('deviceToken.store');
        // ----------------------------

        Route::resource('designs', DesignController::class);

        Route::resource('design-options', DesignOptionController::class)->only(['index', 'create', 'store']);

        Route::resource('addresses', AddressController::class)
            ->only(['index']);

        // Coupons moved INSIDE admin group to match sidebar route('admin.coupons.index')
        Route::resource('/coupons', CouponController::class);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::get('/invoices/{invoice}/preview', [InvoiceController::class, 'preview'])->name('invoice.preview');
        Route::post('/orders/{order}/invoice/send', [InvoiceController::class, 'send'])->name('invoice.send');
        Route::get('invoices', [InvoiceController::class, 'index'])->name('invoices.index');
        Route::get('/invoice/{order}/{hash}', [InvoiceController::class, 'downloadPublic'])->name('invoice.download.public');


        Route::middleware(['role:super_admin'])->group(function () {
            Route::resource('admins', AdminManagementController::class);
            Route::get('/admins/{admin}/permissions', [AdminManagementController::class, 'editPermissions'])->name('admins.edit_permissions');
            Route::put('/admins/{admin}/permissions', [AdminManagementController::class, 'updatePermissions'])->name('admins.update_permissions');
        });

        Route::middleware(['permission:users.manage'])->group(function () {
            Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');
            Route::get('/customers/{customer}/permissions', [CustomerManagementController::class, 'editPermissions'])->name('customers.edit_permissions');
            Route::put('/customers/{customer}/permissions', [CustomerManagementController::class, 'updatePermissions'])->name('customers.update_permissions');
        });

        Route::prefix('wallets')->group(function () {
            // Inherits 'admin.' prefix from parent group, so name is 'admin.wallet.index'
            Route::get('/', [WalletController::class, 'index'])->name('wallet.index');
            Route::get('/{id}/history', [WalletController::class, 'show'])->name('wallet.show');

            Route::get('/{id}/deposit', [WalletController::class, 'depositView'])->name('wallet.deposit.view');
            Route::get('/{id}/withdraw', [WalletController::class, 'withdrawView'])->name('wallet.withdraw.view');

            Route::post('/deposit', [WalletController::class, 'deposit'])->name('wallet.deposit');
            Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('wallet.withdraw');
        });
    });

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
        Route::get('/account-setting', [AdminProfileController::class, 'accountSettings'])->name('accountSetting');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    });
});
