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
        Schema::create('komplains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->String('nama_lengkap');
            $table->String('email');
            $table->String('judul');
            $table->text('deskripsi');
            $table->Enum('status', ['selesai', 'proses', 'baru', 'tidak-valid']);
            $table->text('tanggapan');
            $table->datetime('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komplains');
    }
};
