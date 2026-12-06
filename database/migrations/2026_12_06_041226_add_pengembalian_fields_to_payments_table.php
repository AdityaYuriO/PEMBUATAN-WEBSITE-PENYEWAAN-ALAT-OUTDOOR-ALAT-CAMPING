<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('status_pengembalian')->default('Menunggu Cek Fisik')->after('status');
            $table->integer('denda')->default(0)->after('status_pengembalian');
            $table->string('jenis_denda')->nullable()->after('denda');
            $table->string('kondisi_alat')->nullable()->after('jenis_denda');
            $table->text('catatan_pengembalian')->nullable()->after('kondisi_alat');
            $table->timestamp('waktu_dikembalikan')->nullable()->after('catatan_pengembalian');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'status_pengembalian',
                'denda',
                'jenis_denda',
                'kondisi_alat',
                'catatan_pengembalian',
                'waktu_dikembalikan',
            ]);
        });
    }
};  