<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\WalletResource;
use App\Http\Resources\WalletTransactionResource;
use App\Http\Service\WalletService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;


class WalletController extends Controller
{
    public function __construct( protected WalletService $walletService) {}

    public function balance(): JsonResponse
    {
        $customer = Auth::guard('customer')->user();
        $wallet = $this->walletService->getWalletBalance($customer);
        return api_success(new WalletResource($wallet),'Wallet balance retrieved successfully');
    }
    
    public function transactions()
    {
        $customerId=Auth::guard('customer')->user()->id;
        $transactions = $this->walletService->getTransactions($customerId);
        return api_success(WalletTransactionResource::collection($transactions));
    }
}

