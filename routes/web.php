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

    // Halaman Utama Pengunjung (Landing & Katalog Mitra RimbaRent)
    Route::get('/', function () {
        return view('pengunjung.index');
    })->name('halaman.pengunjung');

    // Katalog Alat & Paket Mitra
    Route::get('/mitra/{id}/katalog', function ($id) {
        return view('pengunjung.katalog', ['mitraId' => $id]);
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

    // Login & Registrasi
    Route::get('/login', [loginController::class, 'index'])->name('halaman.login');
    Route::post('/login', [loginController::class, 'login'])->name('login.masuk');
    Route::get('/halaman/registrasi', [registrasiController::class, 'index'])->name('halaman.registrasi');
    Route::post('/registrasi', [registrasiController::class, 'registrasi'])->name('registrasi.customer');
    Route::get('/registrasi/owner', [registrasiController::class, 'indexOwner'])->name('halaman.registrasi.owner');
    Route::post('/registrasi/owner', [registrasiController::class, 'registrasiOwner'])->name('registrasi.owner');

    // Customer
    Route::get('/halaman/utama/customer', [customerController::class, 'index'])->name('halaman.customer');

   // Rute Operator Utama (dari operatorController)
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

// Rute CRUD Pembayaran & Verifikasi Pesanan Masuk (Menggunakan PaymentController)
Route::get('/halaman/operator/pesanan-masuk', [PaymentController::class, 'index'])->name('operator.pesanan.masuk');
Route::get('/halaman/operator/pesanan-masuk/konfirmasi/{id}', [PaymentController::class, 'konfirmasi'])->name('operator.pesanan.konfirmasi');
Route::post('/halaman/operator/pesanan-masuk/proses/{id}', [PaymentController::class, 'prosesKonfirmasi'])->name('operator.pesanan.proses');
Route::post('/halaman/operator/pesanan-masuk/tolak/{id}', [PaymentController::class, 'tolak'])->name('operator.pesanan.tolak');
Route::post('/pembayaran/simpan', [PaymentController::class, 'store'])->name('pembayaran.store');
Route::get('/konfirmasi', function () {$payment = Payment::latest()->first(); return view('pengunjung.konfirmasi', compact('payment'));})->name('halaman.konfirmasi');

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