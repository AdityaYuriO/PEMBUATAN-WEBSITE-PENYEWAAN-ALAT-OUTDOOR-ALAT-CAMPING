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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained();
            $table->String('kode');
            $table->enum('tipe_diskon', ['persen','harga']);
            $table->integer('nilai_diskon');
            $table->String('min_transaksi');
            $table->String('quota');
            $table->integer('digunakan');
            $table->dateTime('mulai');
            $table->dateTime('berakhir');
            $table->enum('status', ['aktif', 'tidak']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
