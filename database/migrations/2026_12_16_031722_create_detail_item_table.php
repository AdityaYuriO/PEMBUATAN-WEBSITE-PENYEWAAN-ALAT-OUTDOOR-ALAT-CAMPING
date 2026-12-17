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
        Schema::create('detail_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained();
            $table->foreignId('transaksi_id')->constrained();
            $table->integer('jumlah');
            $table->decimal('hari');
            $table->integer('total_harga');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_item');
    }
};
