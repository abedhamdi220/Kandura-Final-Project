<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Http\ViewComposers\NotificationComposer;

class ViewServiceProvider extends ServiceProvider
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
        // الطريقة الصحيحة للأداء العالي:
        // حدد اسم ملف الـ Blade الخاص بالناف بار بدقة
        // افترضت هنا أن ملف navbar.blade.php موجود داخل مجلد layouts
        // عدل المسار 'layouts.navbar' حسب مكان ملفك الفعلي
        View::composer(
            ['layouts.navbar', 'admin.layouts.navbar', 'partials.navbar'], 
            NotificationComposer::class
        );
        
        // ملاحظة: تجنب استخدام '*' إلا للضرورة القصوى
        // View::composer('*', NotificationComposer::class);
    }
}