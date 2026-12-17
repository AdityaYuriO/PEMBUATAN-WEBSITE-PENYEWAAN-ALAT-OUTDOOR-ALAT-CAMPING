<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->morphs('payable'); // Otomatis membuat payable_type & payable_id

            $table->string('midtrans_order_id', 80)->unique();
            $table->string('snap_token')->nullable();
            $table->bigInteger('gross_amount');
            $table->string('payment_type', 50)->nullable();

            $table->enum('transaction_status', [
                'pending',
                'settlement',
                'expire',
                'cancel',
                'deny',
            ])->default('pending');

            $table->json('raw_webhook_payload')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
