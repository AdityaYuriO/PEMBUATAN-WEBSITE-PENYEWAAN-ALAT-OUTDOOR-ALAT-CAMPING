<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Rental extends Model
{
    protected $table = 'rentals';

    protected $fillable = ([
        'owner_id',
        'kode_rental',
        'nama_usaha',
        'alamat',
        'province',
        'regency',
        'district',
        'village',
        'lintang',
        'bujur',
        'status',
        'pembayaran_tertunda',
        'saldo',
        'nama_bank',
        'nomor_rekening',
        'pemilik_akun_bank',
        'email',
        'logo',
        'tanggal_bergabung',
    ]);

    public function owner() {
        return $this->belongsTo(Owner::class);
    }

    public function Transaksi() {
        return $this->hasMany(Transaksi::class);
    }
}
