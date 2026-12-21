<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->string('nama_lengkap');
            $table->string('nama_panggilan');
            $table->date('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->enum('jenis_kelamin', ['P', 'L']);
            $table->string('no_tel');
            $table->string('golda');
            $table->string('email');
            $table->string('province');
            $table->string('regency');
            $table->string('district');
            $table->string('village');
            $table->string('kode_pos');
            $table->text('alamat');
            $table->string('nama_kontak_darurat');
            $table->string('hub_kontak_darurat');
            $table->string('no_tel_kontak_darurat');
            $table->string('identitas');
            $table->string('foto_identitas');
            $table->string('nomor_identitas');
            $table->string('foto_diri');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operators');
    }
};
