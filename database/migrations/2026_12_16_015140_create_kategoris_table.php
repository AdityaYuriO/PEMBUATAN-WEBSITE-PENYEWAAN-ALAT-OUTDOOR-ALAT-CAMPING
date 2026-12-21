<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategoris', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
            $table->string('slug', 120)->unique();
            $table->text('deskripsi')->nullable();

            // Tampilan Grid, Tabel & Live Preview
            $table->string('ikon', 50)->nullable()->default('tent');
            $table->string('warna', 30)->nullable()->default('emerald');
            $table->string('gambar')->nullable();

            // Opsional jika nanti butuh sub-kategori (mis. Tenda -> Tenda Dome)
            // $table->foreignId('parent_id')->nullable()->constrained('kategori')->nullOnDelete();

            // Mendukung drag & drop urutan tampil serta toggle/bulk aktif-nonaktif
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategoris');
    }
};
