<?php

use App\Enums\PaymentMethod;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Enums\WalletTransactionType;
use App\Enums\WalletTransactionStatus;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')->constrained()->onDelete('cascade');
            $table->enum('type', WalletTransactionType::values());
            $table->decimal('amount', 10, 2);
            $table->enum('method', PaymentMethod::values())
                ->default(PaymentMethod::CASH->value);
            $table->enum('status', WalletTransactionStatus::values())
                ->default(WalletTransactionStatus::PENDING->value);
            $table->string('reference_id')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['wallet_id', 'status']);
            $table->index(['wallet_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
    }
};
