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
        Schema::create('komplain', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->text('alasan');
            $table->String('foto');
            $table->enum('status', ['diajukan', 'diproses', 'selesai', 'ditolak']);
            $table->decimal('pengembalian_dana');
            $table->decimal('sisa_dana_owner');
            $table->text('catatan')->nullable();
            $table->datetime('selesai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komplain');
    }
};
