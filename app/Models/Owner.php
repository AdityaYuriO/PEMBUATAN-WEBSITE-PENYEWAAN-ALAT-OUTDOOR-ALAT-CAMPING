<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $table = 'owners';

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

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function rental() {
        return $this->hasOne(Rental::class);
    }
}
