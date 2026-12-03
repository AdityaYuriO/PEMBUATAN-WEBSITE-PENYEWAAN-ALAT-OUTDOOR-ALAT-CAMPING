<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\registrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\operatorController;
use App\Http\Controllers\ownerController;
use App\Http\Controllers\superAdminController;
use App\Http\Controllers\profilController;
use Illuminate\Support\Facades\Auth;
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
    return view('pengunjung.katalog', ['mitraId' => $id]);
})->name('mitra.katalog');


// Halaman Keranjang Sewa
Route::get('/keranjang', function () {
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

Route::get('/keranjang', function () {
    if (!Auth::check()) {
        return redirect()->route('login.masuk')
            ->with('info', 'Silakan daftar akun terlebih dahulu untuk membuka keranjang dan menyewa alat.');
    }
    return view('pengunjung.keranjang');
})->name('halaman.keranjang');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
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
