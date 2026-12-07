<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('pengguna')->default('Sistem Otomatis'); // Contoh: Super Admin, Owner, Customer
            $table->string('email')->nullable();
            $table->string('aktivitas');
            $table->string('status')->default('Sukses'); // Sukses, Peringatan, Gagal
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};