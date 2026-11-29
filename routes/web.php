<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\Auth\registrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\operatorController;
use App\Http\Controllers\ownerController;
use App\Http\Controllers\superAdminController;

//Login
Route::get('/liginn', [loginController::class, 'index'])->name('halaman.login');
Route::post('/registrasi', [registrasiController::class, 'registrasi'])->name('registrasi.customer');
Route::get('/halaman/registrasi', [registrasiController::class, 'index'])->name("halaman.registrasi");
Route::post('/login', [loginController::class, 'login'])->name('login.masuk');
Route::get('/', [registrasiController::class, 'indexOwner'])->name('halaman.registrasi.owner');
Route::post('/registrasi/owner', [ registrasiController::class, 'registrasiOwner' ])->name('registrasi.owner');

//customer
Route::get('/halaman/utama/customer', [customerController::class, 'index'])->name('halaman.customer');

//operator
Route::get('/halaman/utama/operator', [operatorController::class, 'index'])->name('halaman.operator');

//Owner
Route::get('/halaman/utama/owner', [ownerController::class, 'index'])->name('halaman.owner');

//super Admin
Route::get('/halaman/utama/superAdmin', [superAdminController::class, 'index'])->name('halaman.super.admin');





















































// Route Wilayah
Route::prefix('wilayah')->name('wilayah.')->group(function () {

    // Mengambil semua provinsi

    Route::get('/provinces', [WilayahController::class, 'provinces'])
        ->name('provinces');

    // Mengambil kabupaten/kota berdasarkan provinsi
    Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])
        ->name('regencies');

    // Mengambil kecamatan berdasarkan kabupaten/kota
    Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])
        ->name('districts');

    // Mengambil desa/kelurahan berdasarkan kecamatan
    Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])
        ->name('villages');
});


//hamdan programmer handal


//padli embe

//farel josjis


//mejeh ey 





//farel bau 


















//edy







//nindy modol wae