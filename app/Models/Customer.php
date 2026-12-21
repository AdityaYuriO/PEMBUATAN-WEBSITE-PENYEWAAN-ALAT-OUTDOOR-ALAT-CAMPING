<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table = 'customers';

    protected $fillable = ([
        'user_id',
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
        'catatan'
    ]);


    public function user() {
        return $this->belongsTo(User::class);
    }
}
