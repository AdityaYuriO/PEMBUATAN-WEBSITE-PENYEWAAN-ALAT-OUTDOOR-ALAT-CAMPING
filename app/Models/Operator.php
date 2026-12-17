<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operator extends Model
{
    protected $fillable = [
        'kode_operator',
        'nama_lengkap',
        'email',
        'no_wa',
        'jabatan',
        'shift',
        'cabang',
        'password',
        'status_akun',
        'catatan',
        'foto',
        'total_sewa',
    ];
}