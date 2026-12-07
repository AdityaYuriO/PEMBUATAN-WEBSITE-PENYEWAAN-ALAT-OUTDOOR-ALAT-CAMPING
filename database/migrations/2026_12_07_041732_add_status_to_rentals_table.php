<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rentals')) {
            Schema::create('rentals', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('nama_rental');
                $table->string('nama_pemilik')->nullable();
                $table->string('no_hp')->nullable();
                $table->string('kota')->nullable();
                $table->text('alamat')->nullable();
                $table->string('foto_ktp')->nullable();
                $table->string('foto_qris')->nullable();
                $table->string('status')->default('Pending');
                $table->string('alasan')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('rentals', function (Blueprint $table) {
                if (!Schema::hasColumn('rentals', 'status')) {
                    $table->string('status')->default('Pending');
                }
                if (!Schema::hasColumn('rentals', 'alasan')) {
                    $table->string('alasan')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rentals');
    }
};