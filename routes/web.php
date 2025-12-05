<?php

use App\Http\Controllers\Web\Admin\AddressController;
use App\Http\Controllers\Web\Admin\AdminManagementController;
use App\Http\Controllers\Web\Admin\AdminProfileController;
use App\Http\Controllers\Web\Admin\CustomerManagementController;
use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\DesignController;
use App\Http\Controllers\Web\Admin\DesignOptionController;
use App\Http\Controllers\Web\Admin\OrderController;
use App\Http\Controllers\Web\Auth\BoxedAuthController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;



Route::get('/language/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ar'])) {
        abort(400, 'Language not supported');
    }
    App::setLocale($locale);
    session()->put('locale', $locale);
    return redirect()->back();
})->name('language');


Route::resource('designs', DesignController::class);


Route::prefix('authentication/boxed')->middleware(['guest'])->group(function () {
    Route::get('/sign-in',  [BoxedAuthController::class, 'showSignInForm'])->name('boxedSignIn');
    Route::post('/sign-in', [BoxedAuthController::class, 'signIn']);

    Route::get('/sign-up',  [BoxedAuthController::class, 'showSignUpForm'])->name('boxedSignUp');
    Route::post('/sign-up', [BoxedAuthController::class, 'signUp']);
});

Route::middleware(['auth:admin','admin'])->group(function () {


    Route::prefix('dashboard')->as('dashboard.')->group(function () {
        Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
        Route::get('/sales',     [DashboardController::class, 'sales'])->name('sales');
    });

    Route::prefix('admin')->as('admin.')->group(function () {
        Route::resource('designs', DesignController::class);
        Route::resource('design-options', DesignOptionController::class)
            ->parameters(['design-options' => 'designOption']);

        Route::resource('addresses', AddressController::class)
            ->only(['index'])
            ->parameters(['addresses' => 'addresses']);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

         Route::middleware(['role:super_admin'])->group(function () {
            Route::resource('admins', AdminManagementController::class);
         });

         Route::middleware(['permission:users.manage'])->group(function () {
            Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');
            Route::get('/customers/{customer}/permissions', [CustomerManagementController::class, 'editPermissions'])->name('customers.edit_permissions');
            Route::put('/customers/{customer}/permissions', [CustomerManagementController::class, 'updatePermissions'])->name('customers.update_permissions');
         });
    });

    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
        Route::get('/account-setting', [AdminProfileController::class, 'accountSettings'])->name('accountSetting');
        Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    });
});

// use Illuminate\Support\Facades\App;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Web\Admin\OrderController;
// use App\Http\Controllers\Web\Admin\AddressController;
// use App\Http\Controllers\Web\Auth\BoxedAuthController;
// use App\Http\Controllers\Web\Admin\DashboardController;
// use App\Http\Controllers\Web\Admin\AdminProfileController;
// use App\Http\Controllers\Web\Admin\DesignOptionController;
// use App\Http\Controllers\Web\Admin\AdminManagementController;
// use App\Http\Controllers\Web\Admin\CustomerManagementController;

// Route::get('/language/{locale}', function ($locale) {
//     if(!in_array($locale, ['en', 'ar'])) {
//         abort(400,'language not supported');
//     }
//     App::setLocale($locale);
//     session()->put('locale', $locale);
//     return redirect()->back();

// })->name('language');


// Route::prefix('authentication/boxed')->middleware([])->group(function () {
//     Route::get('/sign-in',  [BoxedAuthController::class, 'showSignInForm'])->name('boxedSignIn');
//     Route::post('/sign-in', [BoxedAuthController::class, 'signIn']);

//     Route::get('/sign-up',  [BoxedAuthController::class, 'showSignUpForm'])->name('boxedSignUp');
//     Route::post('/sign-up',  [BoxedAuthController::class, 'signUp']);
// });


// Route::middleware(['auth:admin'])->prefix('dashboard')->as('dashboard.')->group(function () {
//     Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
//     Route::get('/sales',     [DashboardController::class, 'sales'])->name('sales');
// });


// Route::prefix('admin')->as('admin.')->middleware(['auth:admin'])->group(function () {

//     Route::resource('design-options', DesignOptionController::class)
//         ->parameters(['design-options' => 'designOption']);

//     Route::resource('addresses', AddressController::class)
//         ->only(['index'])->parameters(['addresses' => 'addresses']);

// //'role:super_admin'
//         Route::middleware([])->group(function () {
//         Route::get('/admins', [AdminManagementController::class, 'index'])->name('admins.index');
//         Route::get('/admins/create', [AdminManagementController::class, 'create'])->name('admins.create');
//         Route::post('/admins', [AdminManagementController::class, 'store'])->name('admins.store');
//         Route::get('/admins/{admin}/edit', [AdminManagementController::class, 'edit'])->name('admins.edit');
//         Route::put('/admins/{admin}', [AdminManagementController::class, 'update'])->name('admins.update');
//         Route::delete('/admins/{admin}', [AdminManagementController::class, 'destroy'])->name('admins.destroy');
//     });

// //'permission:users.manage|users.manage-all'
//     Route::middleware([])->group(function () {
//         Route::get('/customers', [CustomerManagementController::class, 'index'])->name('customers.index');

//         Route::get('/customers/{customer}/permissions', [CustomerManagementController::class, 'editPermissions'])->name('customers.edit_permissions');
//         Route::put('/customers/{customer}/permissions', [CustomerManagementController::class, 'updatePermissions'])->name('customers.update_permissions');
//     });
//  Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

//     // عرض تفاصيل طلب
//     Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');

//     // تغيير الحالة (POST أو PUT)
//     Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

// });

// Route::prefix('user')->name('user.')->group(function () {

//     Route::get('/profile', [AdminProfileController::class, 'profile'])->name('profile');
//     Route::get('/account-setting', [AdminProfileController::class, 'accountSettings'])->name('accountSetting');
//      Route::post('/profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
// });




































/**
 * =======================
 *          Apps
 * =======================
  */
// Route::prefix('app')->group(function () {
//     Route::get('/calendar', function () {
//         return view(
//             'admin/apps/calendar',
//             [
//                 'catName' => 'app',
//                 'title' => 'Javascript Calendar',
//                 "breadcrumbs" => ["Apps", "Calendar"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('calendar');
//     Route::get('/chat', function () {
//         return view(
//             'admin/apps/chat',
//             [
//                 'catName' => 'app',
//                 'title' => 'Chat Application',
//                 "breadcrumbs" => ["Apps", "Chat"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('chat');
//     Route::get('/mailbox', function () {
//         return view(
//             'admin/apps/mailbox',
//             [
//                 'catName' => 'app',
//                 'title' => 'Mailbox',
//                 "breadcrumbs" => ["Apps", "analytics"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('mailbox');
//     Route::get('/notes', function () {
//         return view(
//             'admin/apps/notes',
//             [
//                 'catName' => 'app',
//                 'title' => 'Notes',
//                 "breadcrumbs" => ["Apps", "analytics"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('notes');
//     Route::get('/scrumboard', function () {
//         return view(
//             'admin/apps/scrumboard',
//             [
//                 'catName' => 'app',
//                 'title' => 'Scrum Task Board',
//                 "breadcrumbs" => ["Apps", "Scrumboard"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('scrumboard');
//     Route::get('/todolist', function () {
//         return view(
//             'admin/apps/todo-list',
//             [
//                 'catName' => 'app',
//                 'title' => 'Todo List',
//                 "breadcrumbs" => ["Apps", "Todo List"],
//                 'scrollspy' => 0,
//                 'simplePage' => 0
//             ]
//         );
//     })->name('todolist');

//     // Apps => Invoice
//     Route::prefix('invoice')->group(function () {
//         Route::get('/create', function () {
//             return view(
//                 'admin/apps/invoice/create',
//                 [
//                     'catName' => 'app',
//                     'submenu' => 'invoice',
//                     'title' => 'Invoice Add',
//                     "breadcrumbs" => ["Apps", "Invoice", "Create"],
//                     'scrollspy' => 0,
//                     'simplePage' => 0
//                 ]
//             );
//         })->name('icreate');
//         Route::get('/edit', function () {
//             return view(
//                 'admin/apps/invoice/edit',
//                 [
//                     'catName' => 'app',
//                     'submenu' => 'invoice',
//                     'title' => 'Invoice Edit',
//                     "breadcrumbs" => ["Apps", "Invoice", "Edit"],
//                     'scrollspy' => 0,
//                     'simplePage' => 0
//                 ]
//             );
//         })->name('iedit');
//         Route::get('/list', function () {
//             return view(
//                 'admin/apps/invoice/list',
//                 [
//                     'catName' => 'app',
//                     'submenu' => 'invoice',
//                     'title' => 'Invoice List',
//                     "breadcrumbs" => ["Apps", "Invoice", "List"],
//                     'scrollspy' => 0,
//                     'simplePage' => 0
//                 ]
//             );
//         })->name('ilist');
//         Route::get('/preview', function () {
//             return view(
//                 'admin/apps/invoice/preview',
//                 [
//                     'catName' => 'app',
//                     'submenu' => 'invoice',
//                     'title' => 'Invoice Preview',
//                     "breadcrumbs" => ["Apps", "Invoice", "Preview"],
//                     'scrollspy' => 0,
//                     'simplePage' => 0
//                 ]
//             );
//         })->name('ipreview');
//     });
//     });

