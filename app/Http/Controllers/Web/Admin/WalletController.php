<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\WalletTransactionType; 
use App\Events\WalletTransactionProcessed;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\WalletDepositRequest;
use App\Http\Requests\Payments\WalletWithdrawRequest;
use App\Http\Service\WalletService;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;

class WalletController extends Controller
{
    public function __construct(private WalletService $walletService) {}

    public function index()
    {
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

    public function depositView($id)
    {
        $customer = Customer::with('wallet')->findOrFail($id);

        return view('admin.apps.wallet.deposit', [
            'catName'     => 'wallets',
            'submenu'     => 'invoice',
            'customer'    => $customer,
            'title'       => 'Wallet Deposit',
            'breadcrumbs' => ["Apps", "Wallets", "Deposit"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
        ]);
    }

    public function withdrawView($id)
    {
        $customer = Customer::with('wallet')->findOrFail($id);

        return view('admin.apps.wallet.withdraw', [
            'catName'     => 'wallets',
            'submenu'     => 'invoice',
            'customer'    => $customer,
            'title'       => 'Wallet Withdraw',
            'breadcrumbs' => ["Apps", "Wallets", "Withdraw"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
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
                WalletTransactionType::DEPOSIT->value,
                auth('admin')->id(),
                'admin'
            );
            WalletTransactionProcessed::dispatch($customer, $request->amount, WalletTransactionType::DEPOSIT->value);
            
            return redirect()->route('admin.wallet.index')->with('success', 'Successfully deposited amount: $' . $request->amount);
        } catch (\Exception $e) {
            // FIX: Log the error for developer and show message to user
            Log::error("Wallet Deposit Error: " . $e->getMessage());
            return redirect()->back()->with('error', "Failed to deposit: " . $e->getMessage());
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
                 WalletTransactionType::WITHDRAW->value,
                auth('admin')->id(),
                'admin'
            );
            WalletTransactionProcessed::dispatch($customer, $request->amount, WalletTransactionType::WITHDRAW->value);
            
            return redirect()->route('admin.wallet.index')->with('success', 'Successfully withdrawn amount: $' . $request->amount);
        } catch (\Exception $e) {
            // FIX: Show the specific error (like Insufficient balance)
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}