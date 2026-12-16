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
        Schema::create('penarikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id');
            $table->decimal('jumlah');
            $table->String('nama_bank');
            $table->String('pemilik_akun_bank');
            $table->String('nomor_rekening');
            $table->enum('status', ['diajukan', 'diproses', 'selesai', 'ditolak']);
            $table->String('bukti_transfer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penarikan');
    }
};
