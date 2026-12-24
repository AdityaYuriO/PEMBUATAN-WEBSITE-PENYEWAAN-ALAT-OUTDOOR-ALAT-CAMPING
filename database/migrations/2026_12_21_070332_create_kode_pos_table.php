<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kode_pos', function (Blueprint $table) {
            $table->id();
            $table->string('province')->index();
            $table->string('regency')->index();
            $table->string('district')->index();
            $table->string('village')->index();
            $table->string('kode_pos', 10);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kode_pos');
    }
};
