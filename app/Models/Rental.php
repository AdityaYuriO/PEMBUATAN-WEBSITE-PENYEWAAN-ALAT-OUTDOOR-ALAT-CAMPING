<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;

class Rental extends Model
{
    protected $table = 'rental';

    protected $fillable = ([
        'owner_id',
        'nama_usaha',
        'alamat_usaha',
        'no_tel',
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
