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
        Schema::create('paket_langganan', function (Blueprint $table) {
            $table->id();
            $table->String('name');
            $table->decimal('harga_bulanan');
            $table->String('max_produk');
            $table->decimal('komisi');
            $table->String('slot_iklan');
            $table->enum('lencana', ['aktif', 'tidak']);
            $table->json('fitur');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paket_langganan');
    }
};
