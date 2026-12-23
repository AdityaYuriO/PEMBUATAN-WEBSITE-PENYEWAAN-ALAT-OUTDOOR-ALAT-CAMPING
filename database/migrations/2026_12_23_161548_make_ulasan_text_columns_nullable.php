<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            // Boleh kosong saat customer hanya memberi bintang tanpa komentar
            $table->text('komen')->nullable()->change();
            // Wajib nullable karena saat ulasan dibuat, owner belum membalas
            $table->text('balasan_owner')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Dibiarkan kosong agar data ulasan dengan balasan/komentar null tidak error saat rollback
    }
};
