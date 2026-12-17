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
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->foreignId('rental_id')->constrained();
            $table->foreignId('voucher_id')->nullable()->constrained();
            $table->String('kode_booking')->unique();
            $table->dateTime('mulai');
            $table->dateTime('berakhir');
            $table->String('total_hari');
            $table->decimal('total_harga');
            $table->decimal('total_diskon');
            $table->decimal('layanan');
            $table->string('komisi');
            $table->decimal('total_komisi');
            $table->decimal('total_bayar');
            $table->decimal('owner_pemasukan');
            $table->Enum('status', ['menunggu_pembayaran', 'menunggu_konfirmasi', 'siap_diambil', 'sedang_disewa', 'terlambat', 'selesai', 'dibatalkan', 'komplain']);
            $table->String('qr_pengambilan');
            $table->datetime('waktu_pengambilan');
            $table->String('poto_pengambilan');
            $table->String('poto_pengembalian');
            $table->dateTime('waktu_pengembalian');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
