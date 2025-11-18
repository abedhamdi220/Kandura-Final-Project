<?php

namespace Database\Factories;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class WalletTransactionFactory extends Factory
{
    protected $model = WalletTransaction::class;

    public function definition()
    {
        $amount = $this->faker->randomFloat(2, 10, 500);
        $type = $this->faker->randomElement(['deposit', 'withdraw', 'reward', 'refund']);
        
        if ($type === 'withdraw') {
            $amount = -$amount;
        }

        return [
            'wallet_id' => Wallet::factory(),
            'type' => $type,
            'amount' => $amount,
            'balance_after' => $this->faker->randomFloat(2, 100, 4000),
            'reference' => 'REF-' . $this->faker->unique()->numberBetween(1000, 9999),
            'description' => $this->faker->sentence(4),
        ];
    }
}