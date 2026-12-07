<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_alat')->nullable();
            $table->string('kode_sku')->nullable();
            $table->string('nama_alat');
            $table->string('kategori');
            $table->string('merek')->nullable();
            $table->string('nama_mitra')->nullable();
            $table->string('lokasi_rak')->nullable();
            $table->integer('stok_total')->default(1);
            $table->integer('stok_tersedia')->default(1);
            $table->integer('batas_stok_menipis')->default(2);
            $table->integer('harga_sewa')->default(0);
            $table->json('kelengkapan')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('foto_alat')->nullable();
            $table->string('status_kondisi')->default('Siap Sewa (Baik)');
            $table->string('status_tayang')->default('Menunggu Verifikasi Operator');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alats');
    }
};