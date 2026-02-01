<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\PaymentMethod;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Services\WalletService;
use Illuminate\Support\Facades\Log;
use App\Enums\WalletTransactionType;
use App\Http\Controllers\Controller;
use App\Events\WalletTransactionProcessed;
use App\Http\Requests\Wallet\DepositRequest;
use App\Http\Requests\Wallet\WithdrawRequest;
use App\Http\Requests\Wallet\FilterWalletRequest;

class WalletController extends Controller
{
    public function __construct(private WalletService $walletService) {}

    public function index(FilterWalletRequest $request)
    {
        // 1. استلام البيانات المفلترة
        $filters = $request->validated();

        // 2. طلب البيانات من السيرفس
        $customers = $this->walletService->list($filters);

        return view('admin.apps.wallet.index', [
            'catName'     => 'wallets',
            'submenu'     => 'invoice',
            'customers'   => $customers,
            'title'       => 'Wallets',
            'breadcrumbs' => ["Apps", "Wallets"],
            'scrollspy'   => 0,
            'simplePage'  => 0,
        ]);
    }

    public function show(Customer $customer)
    {
        $wallet = $this->walletService->getWalletBalance($customer);
        $transactions = $this->walletService->getTransactions($customer->id);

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

    public function depositView(Customer $customer)
    {
        $customer->load('wallet');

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

    public function withdrawView(Customer $customer)
    {
        $customer->load('wallet');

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

    public function deposit(DepositRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);

            $this->walletService->deposit(
                $customer,
                $request->amount,
                $request->description ?? 'Deposit by Admin', // البارامتر الثالث هو الوصف
                WalletTransactionType::DEPOSIT->value, // البارامتر الرابع هو referenceType
                auth('admin')->id(), // البارامتر الخامس هو referenceId
                PaymentMethod::ADMIN->value,
            );
            WalletTransactionProcessed::dispatch($customer, $request->amount, WalletTransactionType::DEPOSIT->value);

            return redirect()->route('admin.wallet.index')->with('success', 'Successfully deposited amount: $' . $request->amount);
        } catch (\Exception $e) {
            Log::error("Wallet Deposit Error: " . $e->getMessage());
            return redirect()->back()->with('error', "Failed to deposit: " . $e->getMessage());
        }
    }

    public function withdraw(WithdrawRequest $request)
    {
        try {
            $customer = Customer::findOrFail($request->customer_id);

            $this->walletService->withdraw(
                $customer,
                $request->amount,
                $request->description ?? 'Withdraw by Admin',
                WalletTransactionType::WITHDRAW->value,
                auth('admin')->id(),
                PaymentMethod::ADMIN->value,
            );
            WalletTransactionProcessed::dispatch($customer, $request->amount, WalletTransactionType::WITHDRAW->value);

            return redirect()->route('admin.wallet.index')->with('success', 'Successfully withdrawn amount: $' . $request->amount);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
