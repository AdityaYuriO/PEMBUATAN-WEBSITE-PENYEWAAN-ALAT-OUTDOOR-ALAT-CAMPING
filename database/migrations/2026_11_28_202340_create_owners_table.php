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
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->String('kode_owner')->unique();
            $table->String('nama_lengkap');
            $table->String('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->Enum('jenis_kelamin', ['P','L']);
            $table->String('jenis_identitas');
            $table->String('no_tel');
            $table->String('email');
            $table->String('foto_profil');
            $table->String('foto_identitas');
            $table->text('alamat');
            $table->String('province');
            $table->String('regency');
            $table->String('district');
            $table->String('village');
            $table->String('kode_pos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('owners');
    }
};
