<?php

namespace Database\Seeders;

use App\Models\FotoKomplain;
use App\Models\Komplain;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class KomplainSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID user yang sudah ada di tabel users (fallback ke 1 jika tabel users masih kosong)
        $userIds = User::pluck('id')->all();
        $pickUserId = function (int $index) use ($userIds): int {
            if (empty($userIds)) {
                return 1;
            }
            return $userIds[$index % count($userIds)];
        };

        $now = Carbon::now();

        $items = [
            [
                'nama_lengkap'    => 'Raka Pratama',
                'email'           => 'raka.pratama@email.com',
                'judul'           => 'Tombol "Bayar Sekarang" Midtrans tidak merespons di checkout',
                'deskripsi'       => 'Setelah memilih metode QRIS dan menekan tombol Bayar Sekarang, popup pembayaran Midtrans tidak muncul sama sekali. Sudah dicoba refresh 3 kali tetap diam.',
                'status'          => 'baru',
                'tanggapan'       => '',
                'tanggal_selesai' => null,
                'hours_ago'       => 1,
                'lampiran'        => [
                    ['nama_file' => 'console-error-midtrans.png', 'path_file' => 'https://placehold.co/900x560/fef2f2/7f1d1d?text=Console+Error+Midtrans'],
                    ['nama_file' => 'halaman-qris.png', 'path_file' => 'https://placehold.co/900x560/ffedd5/9a3412?text=Halaman+Pilih+QRIS'],
                ],
            ],
            [
                'nama_lengkap'    => 'Puncak Gear Bandung',
                'email'           => 'admin@puncakgear.id',
                'judul'           => 'Upload lebih dari 2 foto produk memunculkan Error 500',
                'deskripsi'       => 'Saat menambahkan produk tenda baru dari dashboard mitra dan mengunggah 3 foto sekaligus dari HP, langsung muncul 500 Server Error. Kalau 1 foto kecil berhasil.',
                'status'          => 'proses',
                'tanggapan'       => 'Terima kasih laporannya. Tim teknis sedang mengecek batas ukuran upload dan validasi gambar di server.',
                'tanggal_selesai' => null,
                'hours_ago'       => 3,
                'lampiran'        => [
                    ['nama_file' => 'form-tambah-alat.png', 'path_file' => 'https://placehold.co/900x560/f1f5f9/334155?text=Form+Tambah+Alat'],
                ],
            ],
            [
                'nama_lengkap'    => 'Nadia Kusuma',
                'email'           => 'nadia.kusuma@email.com',
                'judul'           => 'Kartu katalog alat terpotong di layar HP',
                'deskripsi'       => 'Di halaman daftar alat, tombol "Sewa" di sisi kanan kartu produk terpotong saat dibuka dari HP sehingga harus geser layar ke samping dulu.',
                'status'          => 'baru',
                'tanggapan'       => '',
                'tanggal_selesai' => null,
                'hours_ago'       => 5,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Alpen Camp Lembang',
                'email'           => 'halo@alpencamp.id',
                'judul'           => 'Gagal login setelah reset password lewat email',
                'deskripsi'       => 'ini adalah deskripsi',
                'status'          => 'proses',
                'tanggapan'       => 'Sedang kami telusuri di log autentikasi, mohon ditunggu update maksimal 1x24 jam.',
                'tanggal_selesai' => null,
                'hours_ago'       => 8,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Bima Sakti',
                'email'           => 'bima.sakti@email.com',
                'judul'           => 'Kalkulasi harga sewa loading lama saat ganti tanggal',
                'deskripsi'       => 'Setiap kali mengubah tanggal mulai dan selesai sewa di halaman detail tenda, loading berputar hampir 8 detik sebelum total harga muncul.',
                'status'          => 'selesai',
                'tanggapan'       => 'Query pengecekan ketersediaan stok sudah dioptimasi. Sekarang kalkulasi harga berjalan di bawah 1 detik.',
                'tanggal_selesai' => $now->copy()->subHours(6),
                'hours_ago'       => 14,
                'lampiran'        => [
                    ['nama_file' => 'sesudah-perbaikan.png', 'path_file' => 'https://placehold.co/900x560/ecfdf5/065f46?text=Hasil+Sesudah+Optimasi'],
                ],
            ],
            [
                'nama_lengkap'    => 'Dina Maharani',
                'email'           => 'dina.maharani@email.com',
                'judul'           => 'Filter kategori "Carrier" malah menampilkan tenda',
                'deskripsi'       => 'Ketika saya memilih kategori Carrier 60L di halaman pencarian alat, hasil yang keluar tetap menampilkan produk tenda dome dan kompor.',
                'status'          => 'baru',
                'tanggapan'       => '',
                'tanggal_selesai' => null,
                'hours_ago'       => 19,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Cikole Outdoor Rent',
                'email'           => 'cs@cikoleoutdoor.id',
                'judul'           => 'Notifikasi pesanan masuk tidak muncul di dashboard mitra',
                'deskripsi'       => 'Ada penyewa yang sudah bayar lunas dan mengirim bukti transfer, tetapi di menu Pesanan Masuk dashboard mitra angkanya masih 0 sampai saya logout-login ulang.',
                'status'          => 'proses',
                'tanggapan'       => 'Kami menemukan masalah cache pada badge notifikasi mitra. Perbaikan sedang diuji di staging.',
                'tanggal_selesai' => null,
                'hours_ago'       => 24,
                'lampiran'        => [
                    ['nama_file' => 'dashboard-mitra.png', 'path_file' => 'https://placehold.co/900x560/f3e8ff/6b21a8?text=Dashboard+Mitra'],
                ],
            ],
            [
                'nama_lengkap'    => 'Hendra Wijaya',
                'email'           => 'hendra.wijaya@email.com',
                'judul'           => 'Kode voucher promo akhir tahun tidak bisa digunakan',
                'deskripsi'       => 'Saya sudah masukkan kode promo RIMBA12 di halaman pembayaran, tetapi muncul pesan voucher tidak berlaku.',
                'foto'            => '',
                'status'          => 'tidak-valid',
                'tanggapan'       => 'Setelah kami cek, masa berlaku kode promo RIMBA12 sudah berakhir tanggal 15 Desember sehingga bukan merupakan error website.',
                'tanggal_selesai' => $now->copy()->subHours(26),
                'hours_ago'       => 30,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Fajar Nugroho',
                'email'           => 'fajar.nugroho@email.com',
                'judul'           => 'Riwayat transaksi kosong saat difilter per bulan',
                'deskripsi'       => 'Di halaman Riwayat Sewa, kalau saya pilih filter bulan Desember daftar transaksi langsung kosong padahal bulan ini saya sudah 2 kali menyewa.',
                'status'          => 'selesai',
                'tanggapan'       => 'Bug format bulan pada query filter sudah diperbaiki. Silakan refresh halaman dan coba filter kembali.',
                'tanggal_selesai' => $now->copy()->subHours(32),
                'hours_ago'       => 40,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Rimba Adventure Garut',
                'email'           => 'owner@rimbagarut.id',
                'judul'           => 'Tombol tarik saldo tidak bisa diklik setelah isi nomor rekening',
                'deskripsi'       => 'Saya sudah melengkapi nama bank dan nomor rekening tujuan di halaman Penarikan Dana, tetapi tombol Ajukan Penarikan tetap abu-abu (disabled).',
                'status'          => 'baru',
                'tanggapan'       => '',
                'tanggal_selesai' => null,
                'hours_ago'       => 46,
                'lampiran'        => [
                    ['nama_file' => 'form-penarikan.png', 'path_file' => 'https://placehold.co/900x560/fff1f2/881337?text=Form+Penarikan+Dana'],
                ],
            ],
            [
                'nama_lengkap'    => 'Siti Aisyah',
                'email'           => 'siti.aisyah@email.com',
                'judul'           => 'Peta lokasi toko rental tidak muncul di halaman detail mitra',
                'deskripsi'       => 'Bagian lokasi penjemputan alat hanya menampilkan kotak abu-abu kosong tanpa pin peta sehingga saya kesulitan cek jarak ke basecamp.',
                'status'          => 'selesai',
                'tanggapan'       => 'Script embed peta sudah diperbarui dan sekarang lokasi toko mitra sudah tampil normal.',
                'tanggal_selesai' => $now->copy()->subDays(2),
                'hours_ago'       => 60,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Bagas Saputra',
                'email'           => 'bagas.saputra@email.com',
                'judul'           => 'Email verifikasi akun tidak masuk ke kotak masuk',
                'deskripsi'       => 'Saya baru mendaftar akun penyewa 30 menit lalu, sudah klik kirim ulang 2 kali tapi email verifikasi belum masuk juga.',
                'status'          => 'selesai',
                'tanggapan'       => 'Antrean mail server sempat tertunda dan sudah kami proses ulang. Akun Anda sekarang sudah dapat diverifikasi.',
                'tanggal_selesai' => $now->copy()->subDays(2)->subHours(3),
                'hours_ago'       => 72,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Lestari Putri',
                'email'           => 'lestari.putri@email.com',
                'judul'           => 'Foto profil terbalik 90 derajat setelah diupload dari iPhone',
                'deskripsi'       => 'Saat ganti foto profil di menu Pengaturan Akun menggunakan foto dari galeri iPhone, hasilnya miring ke samping.',
                'status'          => 'proses',
                'tanggapan'       => 'Kami sedang menambahkan penanganan orientasi EXIF gambar saat upload dari perangkat iOS.',
                'tanggal_selesai' => null,
                'hours_ago'       => 84,
                'lampiran'        => [],
            ],
            [
                'nama_lengkap'    => 'Arif Budiman',
                'email'           => 'arif.budiman@email.com',
                'judul'           => 'Struk PDF tidak bisa dibuka di browser HP',
                'deskripsi'       => 'Ketika saya tekan tombol Unduh Invoice PDF dari halaman detail pesanan, file terunduh tapi ukurannya 0 KB dan tidak bisa dibuka.',
                'status'          => 'selesai',
                'tanggapan'       => 'Header download PDF sudah diperbaiki. Silakan unduh ulang invoice dari halaman riwayat transaksi.',
                'tanggal_selesai' => $now->copy()->subDays(3),
                'hours_ago'       => 96,
                'lampiran'        => [
                    ['nama_file' => 'file-pdf-rusak.png', 'path_file' => 'https://placehold.co/900x560/fef3c7/78350f?text=File+0KB+Di+HP'],
                ],
            ],
            [
                'nama_lengkap'    => 'Tamu Pengunjung',
                'email'           => 'pengunjung.tes@email.com',
                'judul'           => 'Tes form komplain saja',
                'deskripsi'       => 'Cuma mencoba apakah tombol kirim komplain berfungsi.',
                'status'          => 'tidak-valid',
                'tanggapan'       => 'Laporan uji coba tanpa kendala nyata, tiket kami tutup sebagai tidak valid.',
                'tanggal_selesai' => $now->copy()->subDays(4),
                'hours_ago'       => 110,
                'lampiran'        => [],
            ],
        ];

        foreach ($items as $idx => $data) {
            $createdAt = $now->copy()->subHours($data['hours_ago']);
            $updatedAt = $data['tanggal_selesai'] ?? $createdAt;

            $komplain = Komplain::create([
                'user_id'         => $pickUserId($idx),
                'nama_lengkap'    => $data['nama_lengkap'],
                'email'           => $data['email'],
                'judul'           => $data['judul'],
                'deskripsi'       => $data['deskripsi'],
                'status'          => $data['status'],
                'tanggapan'       => $data['tanggapan'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'created_at'      => $createdAt,
                'updated_at'      => $updatedAt,
            ]);

            foreach ($data['lampiran'] as $foto) {
                FotoKomplain::create([
                    'komplain_id' => $komplain->id,
                    'nama_file'   => $foto['nama_file'],
                    'path_file'   => $foto['path_file'],
                    'created_at'  => $createdAt,
                    'updated_at'  => $createdAt,
                ]);
            }
        }
    }
}
