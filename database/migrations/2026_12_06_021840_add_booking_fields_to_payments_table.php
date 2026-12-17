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
    Schema::table('payments', function (Blueprint $table) {
        $table->foreignId('user_id')->nullable()->after('id');
        $table->string('kode_booking')->nullable()->after('transaction_code');
        $table->string('nama_penyewa')->nullable();
        $table->string('no_wa')->nullable();
        $table->string('nik_ktp')->nullable();
        $table->string('foto_ktp')->nullable();
        $table->string('tanggal_mulai')->nullable();
        $table->string('jam_ambil')->nullable();
        $table->string('tanggal_kembali')->nullable();
        $table->integer('durasi_hari')->nullable();
        $table->string('tujuan_pendakian')->nullable();
        $table->string('bank_pengirim')->nullable();
        $table->string('no_referensi')->nullable();
        $table->string('bukti_pembayaran')->nullable();
        $table->decimal('total_harga', 12, 2)->nullable();
        $table->text('detail_items')->nullable();
        $table->string('verified_by')->nullable();
        $table->text('alasan_tolak')->nullable();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
