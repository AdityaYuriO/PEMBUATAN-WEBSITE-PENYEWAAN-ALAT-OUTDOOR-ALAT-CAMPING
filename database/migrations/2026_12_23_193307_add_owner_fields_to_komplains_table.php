<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('komplains', function (Blueprint $table) {
            if (!Schema::hasColumn('komplains', 'transaksi_id')) {
                $table->foreignId('transaksi_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('transaksis')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('komplains', 'rental_id')) {
                $table->foreignId('rental_id')
                    ->nullable()
                    ->after('transaksi_id')
                    ->constrained('rentals')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('komplains', 'kategori')) {
                $table->string('kategori', 50)
                    ->default('lainnya')
                    ->after('email');
            }

            if (!Schema::hasColumn('komplains', 'tanggapan_owner')) {
                $table->text('tanggapan_owner')
                    ->nullable()
                    ->after('tanggapan');
            }

            if (!Schema::hasColumn('komplains', 'tanggapan_owner_pada')) {
                $table->dateTime('tanggapan_owner_pada')
                    ->nullable()
                    ->after('tanggapan_owner');
            }

            if (!Schema::hasColumn('komplains', 'eskalasi_admin')) {
                $table->boolean('eskalasi_admin')
                    ->default(false)
                    ->after('tanggapan_owner_pada');
            }

            if (!Schema::hasColumn('komplains', 'eskalasi_pada')) {
                $table->dateTime('eskalasi_pada')
                    ->nullable()
                    ->after('eskalasi_admin');
            }

            if (!Schema::hasColumn('komplains', 'alasan_eskalasi')) {
                $table->text('alasan_eskalasi')
                    ->nullable()
                    ->after('eskalasi_pada');
            }

            if (!Schema::hasColumn('komplains', 'status_transaksi_sebelumnya')) {
                $table->string('status_transaksi_sebelumnya', 50)
                    ->nullable()
                    ->after('alasan_eskalasi');
            }

            // Agar komplain baru dari customer bisa disimpan sebelum ditanggapi SuperAdmin
            $table->text('tanggapan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('komplains', function (Blueprint $table) {
            if (Schema::hasColumn('komplains', 'transaksi_id')) {
                $table->dropConstrainedForeignId('transaksi_id');
            }
            if (Schema::hasColumn('komplains', 'rental_id')) {
                $table->dropConstrainedForeignId('rental_id');
            }

            $dropCols = array_values(array_filter([
                'kategori',
                'tanggapan_owner',
                'tanggapan_owner_pada',
                'eskalasi_admin',
                'eskalasi_pada',
                'alasan_eskalasi',
                'status_transaksi_sebelumnya',
            ], fn ($col) => Schema::hasColumn('komplains',$col)));

            if (!empty($dropCols)) {
                $table->dropColumn($dropCols);
            }
        });
    }
};
