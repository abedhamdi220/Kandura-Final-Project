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

        $transactions = WalletTransaction::with(['wallet.customer.profile'])
            ->latest()
            ->take(6)
            ->get();

        $activeDesignsCount = Design::where('is_active', true)->count();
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
        $recentOrders = Order::with(['customer.profile', 'items'])
            ->latest()
            ->take(6)
            ->get();
        $topDesigns = Item::select('design_id', DB::raw('sum(quantity) as total_sold'))
            ->with(['design' => function($q) {
                $q->withTrashed()->with('media'); 
            }])
            ->groupBy('design_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $totalShipping = Order::where('status', '!=', 'cancelled')->sum('shipping_cost');
        $totalTax = Order::where('status', '!=', 'cancelled')->sum('tax'); 
        $totalExpenses = $totalShipping + $totalTax;
        
        $netProfit = $totalRevenue - $totalExpenses; 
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
            'totalExpenses', 
            'catName',
            'title',
            'breadcrumbs',
            'scrollspy',
            'simplePage'
        ));
    }
}
