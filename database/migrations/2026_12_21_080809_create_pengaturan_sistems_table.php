<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_sistems', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->index();           // umum | transaksi | pembayaran | operasional
            $table->string('key', 100)->unique();           // kode unik pengaturan
            $table->text('value')->nullable();              // nilai pengaturan
            $table->string('type', 30)->default('string');  // string | text | integer | decimal | boolean | json | image
            $table->string('deskripsi', 255)->nullable();   // keterangan singkat di database
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_sistems');
    }
};
