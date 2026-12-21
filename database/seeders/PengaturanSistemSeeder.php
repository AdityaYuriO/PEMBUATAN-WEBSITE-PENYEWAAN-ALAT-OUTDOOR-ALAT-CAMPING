<?php

namespace Database\Seeders;

use App\Models\PengaturanSistem;
use Illuminate\Database\Seeder;

class PengaturanSistemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // ================= TAB 1: UMUM & IDENTITAS =================
            [
                'group'     => 'umum',
                'key'       => 'nama_platform',
                'value'     => 'RimbaRent',
                'type'      => 'string',
                'deskripsi' => 'Nama utama platform yang tampil di header, title, dan invoice.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'tagline',
                'value'     => 'Sewa Alat Outdoor & Camping Terpercaya',
                'type'      => 'string',
                'deskripsi' => 'Tagline singkat di bawah nama platform.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'logo',
                'value'     => null,
                'type'      => 'image',
                'deskripsi' => 'Path file logo utama platform di storage public.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'favicon',
                'value'     => null,
                'type'      => 'image',
                'deskripsi' => 'Path file favicon tab browser di storage public.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'email_support',
                'value'     => 'cs@rimbarent.id',
                'type'      => 'string',
                'deskripsi' => 'Email resmi customer service platform.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'no_whatsapp',
                'value'     => '6281234567890',
                'type'      => 'string',
                'deskripsi' => 'Nomor WhatsApp bantuan resmi format 628xxx.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'alamat',
                'value'     => 'Jl. Terusan Buah Batu No. 12, Bojongsoang, Kab. Bandung, Jawa Barat',
                'type'      => 'text',
                'deskripsi' => 'Alamat kantor atau basecamp resmi platform.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'jam_operasional',
                'value'     => '08:00 - 21:00 WIB',
                'type'      => 'string',
                'deskripsi' => 'Jam operasional layanan customer service.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'link_instagram',
                'value'     => 'https://instagram.com/rimbarent',
                'type'      => 'string',
                'deskripsi' => 'Tautan profil Instagram resmi.',
            ],
            [
                'group'     => 'umum',
                'key'       => 'link_tiktok',
                'value'     => 'https://tiktok.com/@rimbarent',
                'type'      => 'string',
                'deskripsi' => 'Tautan profil TikTok resmi.',
            ],

            // ================= TAB 2: TRANSAKSI & BIAYA =================
            [
                'group'     => 'transaksi',
                'key'       => 'tipe_biaya_layanan',
                'value'     => 'nominal',
                'type'      => 'string',
                'deskripsi' => 'Jenis perhitungan biaya layanan: nominal atau persen.',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'biaya_layanan',
                'value'     => '5000',
                'type'      => 'decimal',
                'deskripsi' => 'Nilai biaya layanan penyewa (rupiah atau persentase).',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'komisi_default',
                'value'     => '5',
                'type'      => 'decimal',
                'deskripsi' => 'Persentase komisi default platform dari transaksi mitra.',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'batas_bayar_jam',
                'value'     => '24',
                'type'      => 'integer',
                'deskripsi' => 'Batas waktu pembayaran pesanan dalam satuan jam.',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'min_withdraw',
                'value'     => '50000',
                'type'      => 'integer',
                'deskripsi' => 'Minimal nominal penarikan saldo mitra (rupiah).',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'biaya_admin_withdraw',
                'value'     => '2500',
                'type'      => 'integer',
                'deskripsi' => 'Biaya admin transfer penarikan saldo mitra (rupiah).',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'batas_komplain_jam',
                'value'     => '24',
                'type'      => 'integer',
                'deskripsi' => 'Batas waktu pengajuan komplain penyewa dalam satuan jam.',
            ],
            [
                'group'     => 'transaksi',
                'key'       => 'denda_terlambat_persen',
                'value'     => '10',
                'type'      => 'decimal',
                'deskripsi' => 'Persentase denda keterlambatan pengembalian alat per hari.',
            ],

            // ================= TAB 3: PEMBAYARAN =================
            [
                'group'     => 'pembayaran',
                'key'       => 'payment_mode',
                'value'     => 'sandbox',
                'type'      => 'string',
                'deskripsi' => 'Mode lingkungan Midtrans: sandbox atau production.',
            ],
            [
                'group'     => 'pembayaran',
                'key'       => 'metode_pembayaran_aktif',
                'value'     => json_encode([
                    'qris',
                    'bca_va',
                    'bri_va',
                    'mandiri_va',
                    'bni_va',
                    'gopay',
                ]),
                'type'      => 'json',
                'deskripsi' => 'Daftar kode metode pembayaran Midtrans yang diaktifkan.',
            ],

            // ================= TAB 4: OPERASIONAL & MAINTENANCE =================
            [
                'group'     => 'operasional',
                'key'       => 'wajib_verifikasi_mitra',
                'value'     => '1',
                'type'      => 'boolean',
                'deskripsi' => 'Apakah pendaftaran mitra baru wajib disetujui Super Admin dulu.',
            ],
            [
                'group'     => 'operasional',
                'key'       => 'maintenance_mode',
                'value'     => '0',
                'type'      => 'boolean',
                'deskripsi' => 'Status aktif/nonaktif mode pemeliharaan publik.',
            ],
            [
                'group'     => 'operasional',
                'key'       => 'maintenance_pesan',
                'value'     => 'Sistem RimbaRent sedang dalam pemeliharaan berkala untuk meningkatkan kenyamanan Anda. Silakan kembali beberapa saat lagi.',
                'type'      => 'text',
                'deskripsi' => 'Pesan pengumuman yang tampil saat mode pemeliharaan aktif.',
            ],
            [
                'group'     => 'operasional',
                'key'       => 'notif_email',
                'value'     => '1',
                'type'      => 'boolean',
                'deskripsi' => 'Aktifkan pengiriman notifikasi melalui email.',
            ],
            [
                'group'     => 'operasional',
                'key'       => 'notif_whatsapp',
                'value'     => '0',
                'type'      => 'boolean',
                'deskripsi' => 'Aktifkan pengiriman notifikasi melalui WhatsApp.',
            ],
            [
                'group'     => 'operasional',
                'key'       => 'max_upload_mb',
                'value'     => '2',
                'type'      => 'integer',
                'deskripsi' => 'Batas maksimal ukuran file unggahan dalam megabyte (MB).',
            ],
        ];

        foreach ($items as $data) {
            PengaturanSistem::firstOrCreate(
                ['key' => $data['key']],
                $data
            );
        }

        // Pastikan cache bersih agar nilai baru langsung terbaca
        PengaturanSistem::clearCache();
    }
}
