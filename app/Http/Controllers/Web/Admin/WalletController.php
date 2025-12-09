<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\WalletDepositRequest;
use App\Http\Requests\Payments\WalletWithdrawRequest;
use App\Http\Service\WalletService;
use App\Models\Customer;





class WalletController extends Controller
{
    public function __construct(private WalletService $walletService) {}

    public function index()
    {
        $customers = Customer::with('wallet')->latest()->get(); 
        
        return view('admin.apps.invoice.list',
    
     [
         'catName' => 'wallets',  
                     'submenu' => 'invoice',
                     "customers"=>$customers,
                    'title' => 'Wallets',  
                       "breadcrumbs" => ["Apps", "Wallets"],
                     'scrollspy' => 0,
                     'simplePage' => 0
     ]
    );
    }

    public function deposit(WalletDepositRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);
            
            $this->walletService->deposit(
                $customer, 
                $request->amount, 
                'Deposit by Admin', 
                'admin_deposit', 
                auth('admin')->id(), 
                'admin'
            );

            return redirect()->back()->with('success', 'تم إيداع المبلغ بنجاح في محفظة الزبون.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'حدث خطأ أثناء الإيداع: ' . $e->getMessage());
        }
    }

    public function withdraw(WalletWithdrawRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);

            $this->walletService->withdraw(
                $customer, 
                $request->amount, 
                'Withdraw by Admin', 
                'admin_withdraw', 
                auth('admin')->id(), 
                'admin'
            );

            return redirect()->back()->with('success', 'تم سحب المبلغ بنجاح من محفظة الزبون.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'فشل السحب: ' . $e->getMessage());
        }
    }
}