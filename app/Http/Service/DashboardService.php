<?php

namespace App\Http\Service;

use App\Models\Customer;
use App\Models\Design;
use App\Models\Item;
use App\Models\Order;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class DashboardService
{
  
    public function getAnalyticsData(): array
    {
        $totalCustomers = Customer::count();
        $newCustomers = Customer::where('created_at', '>=', now()->subDays(7))->count();
        $totalUserBalance = Wallet::sum('balance');

        // Fetch latest transactions, eager load wallet->customer->profile
        $transactions = WalletTransaction::with(['wallet.customer.profile'])
            ->latest()
            ->take(6)
            ->get();

        $activeDesignsCount = Design::where('is_active', true)->count();

        return [
            'totalCustomers'     => $totalCustomers,
            'newCustomers'       => $newCustomers,
            'totalUserBalance'   => $totalUserBalance,
            'transactions'       => $transactions,
            'activeDesignsCount' => $activeDesignsCount,
        ];
    }

 
    public function getSalesData(): array
    {
        $validOrdersQuery = Order::where('status', '!=', 'cancelled');

        $totalRevenue = (clone $validOrdersQuery)->sum('grand_total');
        $totalShipping = (clone $validOrdersQuery)->sum('shipping_cost');
        $totalTax = (clone $validOrdersQuery)->sum('tax');
        
        $totalOrders = Order::count();

        $recentOrders = Order::with(['customer.profile', 'items'])
            ->latest()
            ->take(6)
            ->get();

        // Getting top selling designs based on items quantity
        $topDesigns = Item::select('design_id', DB::raw('sum(quantity) as total_sold'))
            ->with(['design' => function($q) {
                $q->withTrashed()->with('media'); 
            }])
            ->groupBy('design_id')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $totalExpenses = $totalShipping + $totalTax;
        $netProfit = $totalRevenue - $totalExpenses;

        return [
            'totalRevenue'  => $totalRevenue,
            'totalOrders'   => $totalOrders,
            'recentOrders'  => $recentOrders,
            'topDesigns'    => $topDesigns,
            'netProfit'     => $netProfit,
            'totalShipping' => $totalShipping,
            'totalTax'      => $totalTax,
            'totalExpenses' => $totalExpenses,
        ];
    }
}