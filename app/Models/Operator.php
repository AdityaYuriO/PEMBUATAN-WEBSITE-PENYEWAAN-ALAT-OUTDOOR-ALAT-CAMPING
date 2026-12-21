<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $table = 'operators';

    protected $fillable = [
        'user_id',
        'rental_id',
        'nama_lengkap',
        'nama_panggilan',
        'tanggal_lahir',
        'tempat_lahir',
        'jenis_kelamin',
        'no_tel',
        'golda',
        'email',
        'province',
        'regency',
        'district',
        'village',
        'kode_pos',
        'alamat',
        'nama_kontak_darurat',
        'hub_kontak_darurat',
        'no_tel_kontak_darurat',
        'identitas',
        'foto_identitas',
        'nomor_identitas',
        'foto_diri',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function rental()
    {
        return $this->belongsTo(Rental::class, 'rental_id');
    }
}
