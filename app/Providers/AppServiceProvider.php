<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\Invoice;
use App\Models\Customer;
use App\Observers\OrderObserver;
use App\Observers\InvoiceObserver;
use App\Observers\CustomerObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Order::observe(OrderObserver::class);
        Invoice::observe(InvoiceObserver::class);
        Customer::observe(CustomerObserver::class);

        Gate::before(function ($user, $ability) {
            // تأكد من أن المستخدم يتبع الـ Guard الصحيح (admin)
            if (method_exists($user, 'hasRole') && $user->hasRole('super_admin')) {
                return true;
            }
        });
    }
}
