<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\registrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\operatorController;
use App\Http\Controllers\ownerController;
use App\Http\Controllers\superAdminController;
use App\Http\Controllers\PaymentController;
use App\Models\Payment;
use App\Http\Controllers\profilController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\MidtransTestController;



// Login & Registrasi
Route::get('/login', [loginController::class, 'index'])->name('halaman.login');
Route::post('/login', [loginController::class, 'login'])->name('login.masuk');
Route::get('/halaman/registrasi', [registrasiController::class, 'index'])->name('halaman.registrasi');
Route::post('/registrasi', [registrasiController::class, 'registrasi'])->name('registrasi.customer');
Route::get('/registrasi/owner', [registrasiController::class, 'indexOwner'])->name('halaman.registrasi.owner');
Route::post('/registrasi/owner', [registrasiController::class, 'registrasiOwner'])->name('registrasi.owner');


Route::get('/tes-midtrans', [MidtransTestController::class, 'index']);

// Tampilkan form lupa sandi
Route::get('/lupa-sandi', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

// Kirim proses email reset sandi
Route::post('/lupa-sandi', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Tampilkan form ubah sandi baru dari link email
Route::get('/reset-sandi/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');

// Simpan sandi baru ke database
Route::post('/reset-sandi', [ForgotPasswordController::class, 'reset'])->name('password.update');




// Pengunjung
Route::get('/', [customerController::class, 'index'])->name('halaman.pengunjung');

// Halaman Utama Pengunjung (Landing & Katalog Mitra RimbaRent)
// Route::get('/', function () {
//     return view('pengunjung.index');
// })->name('halaman.pengunjung');

// Halaman Utama Pengunjung
Route::get('/', function () {
    return view('pengunjung.index');
})->name('halaman.pengunjung');

// Katalog Alat & Paket Mitra
Route::get('/mitra/{id}/katalog', function ($id) {
    $katalogAlat = \App\Models\Alat::where('status_tayang', 'Tayang di Katalog')
        ->latest()
        ->get();

    return view('pengunjung.katalog.katalog', [
        'mitraId'     => $id,
        'katalogAlat' => $katalogAlat,
    ]);
})->name('mitra.katalog');


// Halaman Keranjang Sewa
Route::get('/keranjang', function () {
    if (!Auth::check()) {
        return redirect()->route('login.masuk')
            ->with('info', 'Silakan daftar akun terlebih dahulu untuk membuka keranjang dan menyewa alat.');
    }
    return view('pengunjung.katalog.keranjang');
})->name('halaman.keranjang');

// Halaman Pembayaran / Checkout Sewa
Route::get('/pembayaran', function () {
    return view('pengunjung.pembayaran');
})->name('halaman.pembayaran');

Route::get('/qris-image/{filename}', function ($filename) {
    $path = storage_path('app/public/qris/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->name('qris.image');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('halaman.pengunjung');
})->name('logout');

Route::get('/konfirmasi', function () {
    return view('pengunjung.konfirmasi');
})->name('halaman.konfirmasi');

Route::get('/halaman/profil/datadiri', [profilController::class, 'index'])->name('profil.datadiri');
Route::put('/ubah/profil', [profilController::class, 'profil'])->name('ubah.profil.cus');

Route::get('/halaman/sandi', [profilController::class, 'halamanSandi'])->name('keamanan.cus');
Route::put('/ubah/sandi', [profilController::class, 'storeSandi'])->name('ubah.sandi.cus');

Route::get('/bantuan/pengguna', [profilController::class, 'bantuan'])->name('bantuan.cus');
Route::post('/logout/cus', [profilController::class, 'logout'])->name('logout.cus');



// Rute Operator Utama
Route::get('/halaman/utama/operator', [operatorController::class, 'index'])->name('halaman.operator');
Route::get('/halaman/operator/penyewaan-aktif', [operatorController::class, 'penyewaanAktif'])->name('operator.penyewaan.aktif');
Route::get('/halaman/operator/penyewaan-aktif/detail/{kode?}', [operatorController::class, 'detailPenyewaan'])->name('operator.detail.penyewaan');
Route::get('/halaman/operator/pengembalian', [operatorController::class, 'pengembalian'])->name('operator.pengembalian');
Route::get('/halaman/operator/pengembalian/detail/{kode?}', [operatorController::class, 'detailPengembalian'])->name('operator.detail.pengembalian');
Route::get('/halaman/operator/data-pelanggan', [operatorController::class, 'dataPelanggan'])->name('operator.data.pelanggan');
Route::get('/halaman/operator/stok-ketersediaan', [operatorController::class, 'stokKetersediaan'])->name('operator.stok.ketersediaan');
Route::get('/halaman/operator/stok-ketersediaan/tambah-unit', [operatorController::class, 'tambahUnitAlat'])->name('operator.tambah.unit');
Route::get('/halaman/operator/servis-kondisi', [operatorController::class, 'servisKondisi'])->name('operator.servis.kondisi');
Route::get('/halaman/operator/servis-kondisi/catat-baru', [operatorController::class, 'catatServisBaru'])->name('operator.catat.servis');
Route::get('/halaman/operator/riwayat-transaksi', [operatorController::class, 'riwayatTransaksi'])->name('operator.riwayat.transaksi');
Route::get('/halaman/operator/riwayat-transaksi/detail/{kode?}', [operatorController::class, 'detailTransaksi'])->name('operator.detail.transaksi');
Route::get('/halaman/operator/jadwal-lengkap', [operatorController::class, 'jadwalLengkap'])->name('operator.jadwal.lengkap');
Route::get('/halaman/operator/stok-ketersediaan/tambah-paket', [operatorController::class, 'tambahPaket'])->name('operator.tambah.paket');

// Rute Verifikasi Pembayaran Pesanan Masuk
Route::get('/halaman/operator/pesanan-masuk', [PaymentController::class, 'index'])->name('operator.pesanan.masuk');
Route::get('/halaman/operator/pesanan-masuk/konfirmasi/{id}', [PaymentController::class, 'konfirmasi'])->name('operator.pesanan.konfirmasi');
Route::post('/halaman/operator/pesanan-masuk/proses/{id}', [PaymentController::class, 'prosesKonfirmasi'])->name('operator.pesanan.proses');
Route::post('/halaman/operator/pesanan-masuk/tolak/{id}', [PaymentController::class, 'tolak'])->name('operator.pesanan.tolak');
Route::post('/pembayaran/simpan', [PaymentController::class, 'store'])->name('pembayaran.store');


// Halaman Konfirmasi Pengunjung
Route::get('/konfirmasi', [PaymentController::class, 'halamanKonfirmasiPengunjung'])->name('halaman.konfirmasi');
// Halaman Konfirmasi & Edit Revisi Pengunjung
Route::get('/konfirmasi', [PaymentController::class, 'halamanKonfirmasiPengunjung'])->name('halaman.konfirmasi');
Route::get('/konfirmasi/edit/{id}', [PaymentController::class, 'editPengunjung'])->name('pengunjung.pembayaran.edit');
Route::put('/konfirmasi/update/{id}', [PaymentController::class, 'updatePengunjung'])->name('pengunjung.pembayaran.update');




// Super Admin & Manajemen Pengguna, Data Rental, serta Paket & Langganan
Route::get('/halaman/utama/superAdmin', [superAdminController::class, 'index'])->name('halaman.super.admin');
Route::get('/halaman/superAdmin/pengguna', [superAdminController::class, 'pengguna'])->name('superadmin.pengguna');
Route::post('/halaman/superAdmin/pengguna/simpan', [superAdminController::class, 'storePengguna'])->name('superadmin.pengguna.store');
Route::put('/halaman/superAdmin/pengguna/update/{id}', [superAdminController::class, 'updatePengguna'])->name('superadmin.pengguna.update');
Route::delete('/halaman/superAdmin/pengguna/hapus/{id}', [superAdminController::class, 'destroyPengguna'])->name('superadmin.pengguna.destroy');
Route::get('/halaman/superAdmin/data-rental', [superAdminController::class, 'dataRental'])->name('superadmin.data.rental');
Route::get('/halaman/superAdmin/paket-langganan', [superAdminController::class, 'paketLangganan'])->name('superadmin.paket');
Route::get('/halaman/superAdmin/verifikasi-mitra', [superAdminController::class, 'verifikasiMitra'])->name('superadmin.verifikasi');
Route::get('/halaman/superAdmin/laporan', [superAdminController::class, 'laporan'])->name('superadmin.laporan');
Route::get('/halaman/superAdmin/audit-log', [superAdminController::class, 'auditLog'])->name('superadmin.audit');
Route::get('/halaman/superAdmin/pengaturan-sistem', [superAdminController::class, 'pengaturanSistem'])->name('superadmin.pengaturan');
Route::get('/halaman/superAdmin/paket-langganan/tambah', [superAdminController::class, 'tambahPaket'])->name('superadmin.paket.tambah');
Route::get('/halaman/superAdmin/paket-langganan/edit/{slug?}', [superAdminController::class, 'editPaket'])->name('superadmin.paket.edit');
// SALAH (tidak lewat controller, makanya datanya tetap dummy)
Route::get('/halaman/superAdmin/verifikasi-mitra', function () {
    return view('superAdmin.verifikasi mitra.verifikasi-mitra');
});

// BENAR (lewat controller)
Route::get('/halaman/superAdmin/verifikasi-mitra', [superAdminController::class, 'verifikasiMitra'])
    ->name('superAdmin.verifikasiMitra');
    Route::get('/halaman/superAdmin/verifikasi-mitra', [superAdminController::class, 'verifikasiMitra'])->name('superAdmin.verifikasiMitra');
Route::get('/halaman/superAdmin/verifikasi-mitra/{id}', [superAdminController::class, 'detailMitra'])->name('superAdmin.detailMitra');
Route::post('/halaman/superAdmin/verifikasi-mitra/{id}/acc', [superAdminController::class, 'accMitra'])->name('superAdmin.accMitra');
Route::post('/halaman/superAdmin/verifikasi-mitra/{id}/blokir', [superAdminController::class, 'blokirMitra'])->name('superAdmin.blokirMitra');
Route::get('/halaman/superAdmin/verifikasi-mitra', [superAdminController::class, 'verifikasiMitra'])
    ->name('superAdmin.verifikasiMitra');


// Owner Portal
Route::get('/halaman/utama/owner', [ownerController::class, 'index'])->name('halaman.owner');

// Super Admin
Route::get('/halaman/utama/superAdmin', [superAdminController::class, 'index'])->name('halaman.super.admin');








// Kelola Alat Owner (CRUD)
Route::get('/halaman/owner/kelola-alat', [ownerController::class, 'alat'])->name('owner.alat');
Route::get('/halaman/owner/kelola-alat/tambah', [ownerController::class, 'tambahAlat'])->name('owner.alat.tambah');
Route::post('/halaman/owner/kelola-alat', [ownerController::class, 'simpanAlat'])->name('owner.alat.store');
Route::get('/halaman/owner/kelola-alat/detail/{id}', [ownerController::class, 'detailAlat'])->name('owner.alat.detail');
Route::get('/halaman/owner/kelola-alat/ubah/{id}', [ownerController::class, 'ubahAlat'])->name('owner.alat.ubah');
Route::put('/halaman/owner/kelola-alat/{id}', [ownerController::class, 'updateAlat'])->name('owner.alat.update');
Route::delete('/halaman/owner/kelola-alat/{id}', [ownerController::class, 'hapusAlat'])->name('owner.alat.destroy');

// Transaksi Owner
Route::get('/halaman/owner/transaksi', [ownerController::class, 'transaksi'])->name('owner.transaksi');
Route::get('/halaman/owner/transaksi/detail/{kode?}', [ownerController::class, 'detailTransaksi'])->name('owner.transaksi.detail');

// Data Operator Owner (CRUD Lengkap)
Route::get('/halaman/owner/operator', [ownerController::class, 'operator'])->name('owner.operator');
Route::get('/halaman/owner/operator/tambah', [ownerController::class, 'tambahOperator'])->name('owner.operator.tambah');
Route::post('/halaman/owner/operator', [ownerController::class, 'simpanOperator'])->name('owner.operator.store');
Route::get('/halaman/owner/operator/detail/{id}', [ownerController::class, 'detailOperator'])->name('owner.operator.detail');
Route::get('/halaman/owner/operator/ubah/{id}', [ownerController::class, 'ubahOperator'])->name('owner.operator.ubah');
Route::put('/halaman/owner/operator/{id}', [ownerController::class, 'updateOperator'])->name('owner.operator.update');
Route::delete('/halaman/owner/operator/{id}', [ownerController::class, 'hapusOperator'])->name('owner.operator.destroy');

// Paket & Langganan
Route::get('/halaman/superAdmin/paket-langganan', [superAdminController::class, 'paketLangganan'])
    ->name('superAdmin.paketLangganan');
Route::get('/halaman/superAdmin/paket-langganan/tambah', [superAdminController::class, 'tambahPaket'])
    ->name('superAdmin.tambahPaket');
Route::post('/halaman/superAdmin/paket-langganan', [superAdminController::class, 'storePaket'])
    ->name('superAdmin.storePaket');
Route::get('/halaman/superAdmin/paket-langganan/{id}/edit', [superAdminController::class, 'editPaket'])
    ->name('superAdmin.editPaket');
Route::put('/halaman/superAdmin/paket-langganan/{id}', [superAdminController::class, 'updatePaket'])
    ->name('superAdmin.updatePaket');
Route::delete('/halaman/superAdmin/paket-langganan/{id}', [superAdminController::class, 'destroyPaket'])
    ->name('superAdmin.destroyPaket');

// Langganan Mitra (owner_langganan)
Route::post('/halaman/superAdmin/owner-langganan', [superAdminController::class, 'storeOwnerLangganan'])
    ->name('superAdmin.storeOwnerLangganan');
Route::patch('/halaman/superAdmin/owner-langganan/{id}/toggle', [superAdminController::class, 'toggleOwnerLangganan'])
    ->name('superAdmin.toggleOwnerLangganan');

// Data Operator Owner (CRUD Lengkap)
Route::get('/halaman/owner/operator', [ownerController::class, 'operator'])->name('owner.operator');
Route::get('/halaman/owner/operator/tambah', [ownerController::class, 'tambahOperator'])->name('owner.operator.tambah');
Route::post('/halaman/owner/operator', [ownerController::class, 'simpanOperator'])->name('owner.operator.store');
Route::get('/halaman/owner/operator/detail/{id}', [ownerController::class, 'detailOperator'])->name('owner.operator.detail');
Route::get('/halaman/owner/operator/ubah/{id}', [ownerController::class, 'ubahOperator'])->name('owner.operator.ubah');
Route::put('/halaman/owner/operator/{id}', [ownerController::class, 'updateOperator'])->name('owner.operator.update');
Route::delete('/halaman/owner/operator/{id}', [ownerController::class, 'hapusOperator'])->name('owner.operator.destroy');
Route::get('/halaman/owner/operator/cari-kode-pos', [ownerController::class, 'cariKodePos'])
    ->name('owner.operator.kodepos');



// Laporan, Pengaturan & Profil Owner
Route::get('/halaman/owner/laporan-keuangan', [ownerController::class, 'laporan'])->name('owner.laporan');
Route::get('/halaman/owner/pengaturan', [ownerController::class, 'pengaturan'])->name('owner.pengaturan');
Route::get('/halaman/owner/profil', [ownerController::class, 'profil'])->name('owner.profil');

// Route Wilayah
Route::prefix('wilayah')->name('wilayah.')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
    Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])->name('regencies');
    Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])->name('districts');
    Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])->name('villages');
});
