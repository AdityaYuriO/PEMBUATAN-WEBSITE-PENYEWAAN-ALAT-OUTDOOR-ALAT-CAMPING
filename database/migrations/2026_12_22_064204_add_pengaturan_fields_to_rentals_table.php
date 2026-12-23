<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            // Identitas & kontak operasional tambahan
            $table->text('deskripsi')->nullable()->after('nama_usaha');
            $table->string('no_whatsapp', 30)->nullable()->after('email');

            // Status buka/tutup harian (terpisah dari `status` moderasi Super Admin)
            $table->boolean('is_buka')->default(true)->after('status');
            $table->string('catatan_tutup')->nullable()->after('is_buka');
            $table->time('jam_buka')->nullable()->after('catatan_tutup');
            $table->time('jam_tutup')->nullable()->after('jam_buka');

            // Aturan sewa tersendiri milik toko
            $table->string('syarat_jaminan')->nullable()->after('jam_tutup');
            $table->unsignedSmallInteger('toleransi_terlambat_jam')->default(2)->after('syarat_jaminan');
            $table->text('aturan_toko')->nullable()->after('toleransi_terlambat_jam');
        });
    }

    public function down(): void
    {
        Schema::table('rentals', function (Blueprint $table) {
            $table->dropColumn([
                'deskripsi',
                'no_whatsapp',
                'is_buka',
                'catatan_tutup',
                'jam_buka',
                'jam_tutup',
                'syarat_jaminan',
                'toleransi_terlambat_jam',
                'aturan_toko',
            ]);
        });
    }
};
