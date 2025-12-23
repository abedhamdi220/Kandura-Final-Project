<?php
namespace App\Http\Service\Payment;


use App\Http\Service\Payment\Strategies\CashPaymentStrategy;
use App\Http\Service\Payment\Strategies\StripePaymentStrategy;
use App\Http\Service\Payment\Strategies\WalletPaymentStrategy;
use App\Interfaces\PaymentStrategyInterface;
use InvalidArgumentException;

class PaymentFactory{
   public function make(string $paymentMethod): PaymentStrategyInterface
    {
        return match ($paymentMethod) {
            'wallet' => app(WalletPaymentStrategy::class), 
            'card', 'stripe' => app(StripePaymentStrategy::class),
            'cash', 'cod' => app(CashPaymentStrategy::class),
            default => throw new InvalidArgumentException("payment method not supported: {$paymentMethod}"),
        };
    }
}
