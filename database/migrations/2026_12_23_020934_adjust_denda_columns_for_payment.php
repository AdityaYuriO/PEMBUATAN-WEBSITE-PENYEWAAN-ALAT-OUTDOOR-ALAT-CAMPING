<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            // Perbesar kapasitas agar menampung denda rusak berat/hilang >= Rp 1.000.000
            $table->decimal('harga', 15, 2)->change();
            // Boleh kosong misalnya untuk denda keterlambatan tanpa foto kerusakan
            $table->string('foto')->nullable()->change();
            $table->enum('status', ['menunggu_pembayaran', 'lunas', 'sengketa', 'dibatalkan'])
                ->default('menunggu_pembayaran')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('denda', function (Blueprint $table) {
            $table->decimal('harga', 8, 2)->change();
            $table->string('foto')->nullable(false)->change();
            $table->enum('status', ['menunggu_pembayaran', 'lunas', 'sengketa', 'dibatalkan'])->change();
        });
    }
};
