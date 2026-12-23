<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Perbesar kapasitas nominal agar bisa menampung transaksi >= Rp 1.000.000
            $table->decimal('total_harga', 15, 2)->default(0)->change();
            $table->decimal('total_diskon', 15, 2)->default(0)->change();
            $table->decimal('layanan', 15, 2)->default(0)->change();
            $table->decimal('total_komisi', 15, 2)->default(0)->change();
            $table->decimal('total_bayar', 15, 2)->default(0)->change();
            $table->decimal('owner_pemasukan', 15, 2)->default(0)->change();

            // Boleh kosong saat checkout (baru diisi ketika dibayar / diambil / dikembalikan)
            $table->string('qr_pengambilan')->nullable()->change();
            $table->dateTime('waktu_pengambilan')->nullable()->change();
            $table->string('poto_pengambilan')->nullable()->change();
            $table->string('poto_pengembalian')->nullable()->change();
            $table->dateTime('waktu_pengembalian')->nullable()->change();
        });

        Schema::table('detail_item', function (Blueprint $table) {
            $table->decimal('hari', 8, 2)->change();
            $table->unsignedBigInteger('total_harga')->change();
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->decimal('total_harga', 8, 2)->change();
            $table->decimal('total_diskon', 8, 2)->change();
            $table->decimal('layanan', 8, 2)->change();
            $table->decimal('total_komisi', 8, 2)->change();
            $table->decimal('total_bayar', 8, 2)->change();
            $table->decimal('owner_pemasukan', 8, 2)->change();

            $table->string('qr_pengambilan')->nullable(false)->change();
            $table->dateTime('waktu_pengambilan')->nullable(false)->change();
            $table->string('poto_pengambilan')->nullable(false)->change();
            $table->string('poto_pengembalian')->nullable(false)->change();
            $table->dateTime('waktu_pengembalian')->nullable(false)->change();
        });

        Schema::table('detail_item', function (Blueprint $table) {
            $table->decimal('hari', 8, 2)->change();
            $table->integer('total_harga')->change();
        });
    }
};
