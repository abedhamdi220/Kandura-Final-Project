<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Http\Resources\WalletResource;
use App\Http\Resources\WalletTransactionResource;
use App\Http\Service\WalletService;
use Illuminate\Http\JsonResponse;


class WalletController extends Controller
{
    public function __construct( protected WalletService $walletService) {}

    public function balance(): JsonResponse
    {
        $wallet = $this->walletService->getWalletBalance();
        return api_success(new WalletResource($wallet),'Wallet balance retrieved successfully');
    }
    
    public function transactions()
    {
        $transactions = $this->walletService->getTransactions();
        return api_success(WalletTransactionResource::collection($transactions));
    }
}

