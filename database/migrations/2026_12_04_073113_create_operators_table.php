<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operators', function (Blueprint $table) {
            $table->id();$table->string('kode_operator')->unique(); // contoh: OPR-001
            $table->string('nama_lengkap');$table->string('email')->unique();
            $table->string('no_wa');$table->string('jabatan')->default('Admin Gudang');
            $table->string('shift')->default('Pagi (08.00 – 16.00 WIB)');$table->string('cabang')->default('Basecamp Utama Bandung');
            $table->string('password');$table->string('status_akun')->default('Aktif');
            $table->text('catatan')->nullable();$table->string('foto')->nullable();
            $table->integer('total_sewa')->default(0);$table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operators');
    }
};