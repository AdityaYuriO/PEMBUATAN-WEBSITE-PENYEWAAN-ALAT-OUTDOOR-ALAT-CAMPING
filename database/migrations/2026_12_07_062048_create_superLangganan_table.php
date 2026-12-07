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
        Schema::create('superLangganan', function (Blueprint $table) {
            $table->id();
            $table->String('nama');
            $table->integer('tarif_bulan');
            $table->integer('tarif_tahun');
            $table->integer('disbul');
            $table->integer('distah');
            $table->String('max_unit');
            $table->String('max_cabang');
            $table->text('deskripsi');
            $table->Enum('populer', ['ya','no']);
            $table->Enum('status', ['aktif', 'non-aktif']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('super_langganan');
    }
};
