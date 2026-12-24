<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Rental extends Model
{
    protected $table = 'rentals';

    protected $fillable = [
        'owner_id',
        'kode_rental',
        'nama_usaha',
        'deskripsi',
        'alamat',
        'province',
        'regency',
        'district',
        'village',
        'lintang',
        'bujur',
        'status',
        'is_buka',
        'catatan_tutup',
        'jam_buka',
        'jam_tutup',
        'syarat_jaminan',
        'toleransi_terlambat_jam',
        'aturan_toko',
        'pembayaran_tertunda',
        'saldo',
        'nama_bank',
        'nomor_rekening',
        'pemilik_akun_bank',
        'email',
        'no_whatsapp',
        'logo',
        'tanggal_bergabung',
    ];

    protected $casts = [
        'is_buka'                 => 'boolean',
        'toleransi_terlambat_jam' => 'integer',
        'pembayaran_tertunda'     => 'integer',
        'saldo'                   => 'integer',
        'tanggal_bergabung'       => 'date',
    ];

    public function owner() {
        return $this->belongsTo(Owner::class);
    }

    public function Transaksi() {
        return $this->hasMany(Transaksi::class);
    }
    public function operators()
{
    return $this->hasMany(Operator::class, 'rental_id');
}

}
