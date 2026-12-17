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
        Schema::create('denda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained();
            $table->enum('tipe', ['terlambat', 'rusak_ringan', 'rusak_berat', 'hilang']);
            $table->decimal('harga');
            $table->text('deskripsi');
            $table->String('foto');
            $table->Enum('status', ['menunggu_pembayaran', 'lunas', 'sengketa', 'dibatalkan']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};
