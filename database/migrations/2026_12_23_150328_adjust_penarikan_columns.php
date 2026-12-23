<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('penarikan')) {
            Schema::create('penarikan', function (Blueprint $table) {$table->id();
                $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();$table->decimal('nominal', 15, 2);
                $table->string('nama_bank', 80);$table->string('no_rekening', 40);
                $table->string('nama_rekening', 100);$table->enum('status', ['diajukan', 'diproses', 'selesai', 'ditolak', 'dibatalkan'])
                    ->default('diajukan');
                $table->string('bukti_transfer')->nullable();
                $table->text('catatan')->nullable();$table->text('catatan_admin')->nullable();
                $table->timestamp('diproses_pada')->nullable();$table->timestamps();
            });
            return;
        }

        Schema::table('penarikan', function (Blueprint $table) {
            if (Schema::hasColumn('penarikan', 'status')) {
                $table->enum('status', ['diajukan', 'diproses', 'selesai', 'ditolak', 'dibatalkan'])
                    ->default('diajukan')
                    ->change();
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
        //
    }
};
