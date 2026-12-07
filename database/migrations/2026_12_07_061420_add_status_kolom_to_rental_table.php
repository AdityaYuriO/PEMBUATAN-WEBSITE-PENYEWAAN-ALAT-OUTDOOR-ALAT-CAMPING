<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rental', function (Blueprint $table) {
            if (!Schema::hasColumn('rental', 'status')) {
                $table->string('status')->default('Pending');
            }
            if (!Schema::hasColumn('rental', 'alasan')) {
                $table->string('alasan')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('rental', function (Blueprint $table) {
            $table->dropColumn(['status', 'alasan']);
        });
    }
};