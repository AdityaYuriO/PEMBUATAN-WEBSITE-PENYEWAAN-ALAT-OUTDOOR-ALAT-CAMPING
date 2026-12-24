<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komplain extends Model
{
    protected $table = 'komplains';

    protected $fillable = [
        'user_id',
        'transaksi_id',
        'rental_id',
        'nama_lengkap',
        'email',
        'kategori',
        'judul',
        'deskripsi',
        'status',
        'tanggapan',
        'tanggapan_owner',
        'tanggapan_owner_pada',
        'eskalasi_admin',
        'eskalasi_pada',
        'alasan_eskalasi',
        'status_transaksi_sebelumnya',
        'tanggal_selesai',
    ];

    protected $casts = [
        'eskalasi_admin'       => 'boolean',
        'tanggapan_owner_pada' => 'datetime',
        'eskalasi_pada'        => 'datetime',
        'tanggal_selesai'      => 'datetime',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fotoKomplain()
    {
        return $this->hasMany(fotoKomplain::class, 'komplain_id');
    }
}
