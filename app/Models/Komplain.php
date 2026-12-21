<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\fotoKomplain;

class Komplain extends Model
{
    protected $table = 'komplains';

    protected $fillable = ([
        'user_id',
        'nama_lengkap',
        'email',
        'judul',
        'deskripsi',
        'status',
        'tanggapan',
        'tanggal_selesai',
    ]);

    public function transaksi() {
        return $this->belongsTo(Transaksi::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function fotoKomplain() {
        return $this->hasMany(fotoKomplain::class);
    }
}
