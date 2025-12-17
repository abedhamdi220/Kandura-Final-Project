<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use App\Models\Design;
use App\Models\Item;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
public function analytics()
    {
        $totalCustomers = Customer::count();
        $newCustomers = Customer::where('created_at', '>=', now()->subDays(7))->count();
        $totalUserBalance = Wallet::sum('balance');

        // تحسين: إضافة profile للعلاقة لجلب اسم العميل بدون استعلامات زائدة
        $transactions = WalletTransaction::with(['wallet.customer.profile'])
            ->latest()
            ->take(6)
            ->get();

        $activeDesignsCount = Design::where('is_active', true)->count();
        
        // 🟢 متغيرات التخطيط المضافة (Layout Variables)
        $catName = 'dashboard';
        $title = 'CORK Admin - Multipurpose Bootstrap Dashboard Template';
        $breadcrumbs = ['Dashboard', 'Analytics'];
        $scrollspy = 0;
        $simplePage = 0;


        return view('admin.dashboard.analytics', compact(
            'totalCustomers',
            'newCustomers',
            'totalUserBalance',
            'transactions',
            'activeDesignsCount',
            // 🟢 تم إضافة متغيرات التخطيط
            'catName',
            'title',
            'breadcrumbs',
            'scrollspy',
            'simplePage'
        ));
    }

    public function sales()
    {
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('grand_total');
        $totalOrders = Order::count();

        // تحسين: إضافة customer.profile لجلب اسم العميل
        $recentOrders = Order::with(['customer.profile', 'items'])
            ->latest()
            ->take(6)
            ->get();

        // تحسين: التعامل مع التصاميم المحذوفة (withTrashed) لأن العنصر المباع قد يكون تصميمه محذوفاً
        $topDesigns = Item::select('design_id', DB::raw('sum(quantity) as total_sold'))
            ->with(['design' => function($q) {
                $q->withTrashed()->with('media'); // withTrashed مهمة جدا هنا
            }])
            ->groupBy('design_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $totalShipping = Order::where('status', '!=', 'cancelled')->sum('shipping_cost');
        // 🔴 ملاحظة: هذا السطر سيسبب خطأ في قاعدة البيانات لأن عمود 'tax' غير موجود.
        // يجب إضافة العمود 'tax' إلى جدول 'orders' في قاعدة البيانات.
        $totalTax = Order::where('status', '!=', 'cancelled')->sum('tax'); 
        
        // 🟢 تم إضافة حساب المصاريف الكلية ليعمل مع sales.blade.php
        $totalExpenses = $totalShipping + $totalTax;
        
        $netProfit = $totalRevenue - $totalExpenses; // تم تحديث الحساب باستخدام $totalExpenses
        
        // 🟢 متغيرات التخطيط المضافة (Layout Variables)
        $catName = 'dashboard';
        $title = 'Sales Admin';
        $breadcrumbs = ['Dashboard', 'Sales'];
        $scrollspy = 0;
        $simplePage = 0;


        return view('admin.dashboard.sales', compact(
            'totalRevenue',
            'totalOrders',
            'recentOrders',
            'topDesigns',
            'netProfit',
            'totalShipping',
            'totalTax',
            // 🟢 تم إضافة $totalExpenses ليعمل مع العرض
            'totalExpenses', 
            // 🟢 تم إضافة متغيرات التخطيط
            'catName',
            'title',
            'breadcrumbs',
            'scrollspy',
            'simplePage'
        ));
    }
}
