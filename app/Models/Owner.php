<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $table = 'owners';

    protected $fillable = ([
        'user_id',
        'kode_owner',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'jenis_identitas',
        'no_tel',
        'email',
        'foto_profil',
        'foto_identitas',
        'alamat',
        'province',
        'regency',
        'district',
        'village',
        'kode_pos',
        'kode_rental',
        'nama_usaha',
        'catatan'
    ]);

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function rental() {
        return $this->hasOne(Rental::class);
    }
}
