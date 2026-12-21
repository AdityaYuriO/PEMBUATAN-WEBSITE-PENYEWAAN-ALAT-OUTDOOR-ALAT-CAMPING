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
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained();
            $table->String('kode_rental')->unique();
            $table->String('nama_usaha');
            $table->Text('alamat');
            $table->String('province');
            $table->String('regency');
            $table->String('district');
            $table->String('village');
            $table->String('lintang');
            $table->String('bujur');
            $table->Enum('status', ['aktif', 'non-aktif', 'banned', 'pending']);
            $table->integer('pembayaran_tertunda');
            $table->integer('saldo');
            $table->String('nama_bank');
            $table->String('nomor_rekening');
            $table->String('pemilik_akun_bank');
            $table->String('email');
            $table->String('logo');
            $table->date('tanggal_bergabung');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};
