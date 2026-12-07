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
use App\Http\Controllers\profilController;
use App\Http\Controllers\Auth\ForgotPasswordController;

// Login & Registrasi
Route::get('/login', [loginController::class, 'index'])->name('halaman.login');
Route::post('/login', [loginController::class, 'login'])->name('login.masuk');
Route::get('/halaman/registrasi', [registrasiController::class, 'index'])->name('halaman.registrasi');
Route::post('/registrasi', [registrasiController::class, 'registrasi'])->name('registrasi.customer');
Route::get('/registrasi/owner', [registrasiController::class, 'indexOwner'])->name('halaman.registrasi.owner');
Route::post('/registrasi/owner', [registrasiController::class, 'registrasiOwner'])->name('registrasi.owner');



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
    return view('pengunjung.keranjang');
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
















// Operator
Route::get('/halaman/utama/operator', [operatorController::class, 'index'])->name('halaman.operator');
Route::get('/halaman/operator/pesanan-masuk', [operatorController::class, 'pesananMasuk'])->name('operator.pesanan.masuk');
Route::get('/halaman/operator/pesanan-masuk/konfirmasi/{kode?}', [operatorController::class, 'konfirmasiPesanan'])->name('operator.konfirmasi.pesanan');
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
// Owner
Route::get('/halaman/utama/owner', [ownerController::class, 'index'])->name('halaman.owner');

// Super Admin
Route::get('/halaman/utama/superAdmin', [superAdminController::class, 'index'])->name('halaman.super.admin');









// Route Wilayah
Route::prefix('wilayah')->name('wilayah.')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
    Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])->name('regencies');
    Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])->name('districts');
    Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])->name('villages');
});
