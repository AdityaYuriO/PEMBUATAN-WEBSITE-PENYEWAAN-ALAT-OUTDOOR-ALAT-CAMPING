<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'pengguna',
        'email',
        'aktivitas',
        'status',
    ];

    /**
     * Helper praktis untuk mencatat aktivitas dari controller mana pun
     */
    public static function catat(string $pengguna, ?string $email, string $aktivitas, string $status = 'Sukses'): void
    {
        self::create([
            'pengguna'  => $pengguna,
            'email'     => $email,
            'aktivitas' => $aktivitas,
            'status'    => $status,
        ]);
    }
}