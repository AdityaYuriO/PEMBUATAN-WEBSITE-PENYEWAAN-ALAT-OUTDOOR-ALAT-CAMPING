<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'user_id',
        'kode_booking',
        'transaction_code',
        'customer_name',
        'amount',
        'nama_penyewa',
        'no_wa',
        'nik_ktp',
        'foto_ktp',
        'tanggal_mulai',
        'jam_ambil',
        'tanggal_kembali',
        'durasi_hari',
        'tujuan_pendakian',
        'bank_pengirim',
        'no_referensi',
        'bukti_pembayaran',
        'payment_method',
        'payment_proof',
        'total_harga',
        'detail_items',
        'status',
        'verified_by',
        'alasan_tolak',
        'operator_notes',
        'status_pengembalian',
        'denda',
        'jenis_denda',
        'kondisi_alat',
        'catatan_pengembalian',
        'waktu_dikembalikan',
    ];
}