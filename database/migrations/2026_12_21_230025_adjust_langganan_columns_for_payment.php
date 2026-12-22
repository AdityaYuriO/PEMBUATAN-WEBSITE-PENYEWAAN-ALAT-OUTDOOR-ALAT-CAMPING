<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paket_langganan', function (Blueprint $table) {
            // Perbesar kapasitas harga agar bisa menampung nominal >= Rp 1.000.000
            $table->decimal('harga_bulanan', 15, 2)->change();
            $table->decimal('komisi', 5, 2)->change();
        });

        Schema::table('owner_langganan', function (Blueprint $table) {
            // Boleh kosong dulu sebelum pembayaran berstatus settlement
            $table->dateTime('mulai')->nullable()->change();
            $table->dateTime('berakhir')->nullable()->change();
            $table->enum('status', ['menunggu_pembayaran', 'aktif', 'non-aktif', 'expired'])
                ->default('menunggu_pembayaran')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('paket_langganan', function (Blueprint $table) {
            $table->decimal('harga_bulanan', 8, 2)->change();
            $table->decimal('komisi', 8, 2)->change();
        });

        Schema::table('owner_langganan', function (Blueprint $table) {
            $table->dateTime('mulai')->nullable(false)->change();
            $table->dateTime('berakhir')->nullable(false)->change();
            $table->enum('status', ['aktif', 'non-aktif'])->change();
        });
    }
};
