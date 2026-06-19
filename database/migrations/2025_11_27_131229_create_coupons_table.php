<?php

use App\Enums\CouponType;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create( 'coupons', function (Blueprint $table) {
           $table->id();
            $table->string('code', 64)->unique();
             $table->enum('type', CouponType::values())
                ->default(CouponType::FIXED->value);
            $table->decimal('value', 10, 2);
            $table->boolean('is_enabled')->default(true);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('limit')->nullable();
            $table->unsignedInteger('max_usage_per_user')->default(1);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists( 'coupons');
    }
};
