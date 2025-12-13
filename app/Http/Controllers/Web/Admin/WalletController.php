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
        // Eager load wallet to avoid N+1 queries
        $customers = Customer::with('wallet')->latest()->paginate(10);

        return view('admin.apps.wallet.list', [
            'catName'     => 'wallets',
            'submenu'     => 'invoice',
            'customers'   => $customers,
            'title'       => 'Wallets',
            'breadcrumbs' => ["Apps", "Wallets"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
        ]);
    }

    /**
     * Show wallet preview / history for a specific customer
     */
    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        $wallet = $this->walletService->getWalletBalance($customer);
        $transactions = $this->walletService->getTransactions($id);

        return view('admin.apps.wallet.preview', [
            'catName'      => 'wallets',
            'submenu'      => 'invoice',
            'customer'     => $customer,
            'wallet'       => $wallet,
            'transactions' => $transactions,
            'title'        => 'Wallet Preview',
            'breadcrumbs'  => ["Apps", "Wallets", "Preview"],
            'scrollspy'    => 0,
            'simplePage'   => 0,
        ]);
    }

    public function deposit(WalletDepositRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);

            $this->walletService->deposit(
                $customer,
                $request->amount,
                $request->description ?? 'Deposit by Admin',
                'admin_deposit',
                auth('admin')->id(),
                'admin'
            );

            return redirect()->back()->with('success', 'successfully deposited');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Failed to deposit: ");
        }
    }

    public function withdraw(WalletWithdrawRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);

            $this->walletService->withdraw(
                $customer,
                $request->amount,
                $request->description ?? 'Withdraw by Admin',
                'admin_withdraw',
                auth('admin')->id(),
                'admin'
            );

            return redirect()->back()->with('success', 'successfully withdraw');
        } catch (\Exception $e) {
            return redirect()->back()->with('error',  'failed to withdraw: ');
        }
    }
}
