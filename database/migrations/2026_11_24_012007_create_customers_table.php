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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->String('nama_lengkap');
            $table->String('nama_panggilan');
            $table->Date('tanggal_lahir');
            $table->String('tempat_lahir');
            $table->Enum('jenis_kelamin', ['P','L']);
            $table->String('no_tel');
            $table->String('golda');
            $table->String('email');
            $table->String('province');
            $table->String('regency');
            $table->String('district');
            $table->String('village');
            $table->String('kode_pos');
            $table->text('alamat');
            $table->String('nama_kontak_darurat');
            $table->String('hub_kontak_darurat');
            $table->String('no_tel_kontak_darurat');
            $table->String('identitas');
            $table->String('foto_identitas');
            $table->String('nomor_identitas');
            $table->String('foto_diri');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
