<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Rental;

class Penarikan extends Model
{
    protected $table = 'penarikan';

    protected $fillable = ([
        'rental_id',
        'jumlah',
        'nama_bank',
        'pemilik_akun_bank',
        'nomor_rekening',
        'status',
        'bukti_transfer',
    ]);

    public function rental() {
        return $this->belongsTo(Rental::class);
    }
}
