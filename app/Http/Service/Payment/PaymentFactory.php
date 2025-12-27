<?php

namespace App\Http\Service\Payment;

use App\Enums\PaymentMethod;
use App\Http\Service\Payment\Strategies\CashPaymentStrategy;
use App\Http\Service\Payment\Strategies\StripePaymentStrategy;
use App\Http\Service\Payment\Strategies\WalletPaymentStrategy;
use App\Interfaces\PaymentStrategyInterface;
use InvalidArgumentException;

class PaymentFactory
{
    public function make(string $paymentMethod): PaymentStrategyInterface
    {
        return match ($paymentMethod) {
            PaymentMethod::WALLET->value => app(WalletPaymentStrategy::class),
            PaymentMethod::CARD->value, 'stripe' => app(StripePaymentStrategy::class),
            PaymentMethod::CASH->value, 'cod' => app(CashPaymentStrategy::class),
            default => throw new InvalidArgumentException("Payment method not supported: {$paymentMethod}"),
        };
    }
}