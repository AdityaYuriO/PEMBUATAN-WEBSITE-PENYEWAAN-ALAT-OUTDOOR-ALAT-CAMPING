<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penarikan', function (Blueprint $table) {
            if (Schema::hasColumn('penarikan', 'jumlah')) {
                // Perbesar agar menampung penarikan >= Rp 1.000.000 (misal 14.410.000)
                $table->decimal('jumlah', 15, 2)->change();
            }

            if (Schema::hasColumn('penarikan', 'bukti_transfer')) {
                // Boleh kosong saat baru diajukan oleh Owner
                $table->string('bukti_transfer')->nullable()->change();
            }

            if (Schema::hasColumn('penarikan', 'status')) {
                $table->enum('status', ['diajukan', 'diproses', 'selesai', 'ditolak', 'dibatalkan'])
                    ->default('diajukan')
                    ->change();
            }

            if (!Schema::hasColumn('penarikan', 'catatan')) {
                $table->text('catatan')->nullable();
            }

            if (!Schema::hasColumn('penarikan', 'catatan_admin')) {
                $table->text('catatan_admin')->nullable();
            }

            if (!Schema::hasColumn('penarikan', 'diproses_pada')) {
                $table->timestamp('diproses_pada')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Dibiarkan kosong agar data penarikan nominal besar / bukti kosong tidak error saat rollback
    }
};
