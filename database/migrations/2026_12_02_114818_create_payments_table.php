<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code')->unique(); // Contoh: RR-20261202-X914
            $table->string('customer_name');
            $table->decimal('amount', 12, 2); // Total nominal pembayaran
            $table->string('payment_method')->default('QRIS'); // QRIS / Transfer / Tunai
            $table->string('payment_proof')->nullable(); // Lokasi file gambar bukti bayar
            $table->enum('status', ['pending', 'lunas', 'ditolak'])->default('pending');
            $table->text('operator_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};  