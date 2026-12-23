<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\registrasiController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\Auth\loginController;
use App\Http\Controllers\customerController;
use App\Http\Controllers\ownerController;
use App\Http\Controllers\superAdminController;
use App\Http\Controllers\PaymentController;
use App\Models\Payment;
use App\Http\Controllers\profilController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\MidtransTestController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OwnerLanggananController;
use App\Http\Controllers\OwnerAlatController;
use App\Http\Controllers\OwnerPengaturanController;
use App\Http\Controllers\KatalogMitraController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\OwnerTransaksiController;
use App\Http\Controllers\OwnerDendaController;
use App\Http\Controllers\CustomerDendaController;
use App\Http\Controllers\OwnerLaporanController;
use App\Http\Controllers\OwnerPenarikanController;
use App\Http\Controllers\ulasanController;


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

///pengguna
Route::get('/halaman/superAdmin/pengguna', [superAdminController::class, 'pengguna'])->name('superadmin.pengguna');
Route::get('/pengguna/detail/customer/{id}', [superAdminController::class, 'detailCustomer'])->name('super.detail.customer');
Route::get('/pengguna/detail/owner/{id}', [superAdminController::class, 'detailOwner'])->name('super.detail.owner');
Route::put('/status/pengguna/aktif/{id}', [superAdminController::class, 'aktifPengguna'])->name('pengguna.aktif');
Route::put('/status/pengguna/nonaktif/{id}', [superAdminController::class, 'nonAktifPengguna'])->name('pengguna.nonaktif');
Route::put('/status/pengguna/banned/{id}', [superAdminController::class, 'bannedPengguna'])->name('pengguna.banned');

//data rental
Route::get('/halaman/superAdmin/data-rental', [superAdminController::class, 'dataRental'])->name('superadmin.data.rental');
Route::get('/halaman/detail/rental/{id}', [superAdminController::class, 'detailRental'])->name('detail.data.rental');
Route::put('/ubah/status/rental/{id}', [superAdminController::class, 'nonAktif'])->name('status.nonaktif');
Route::put('/ubah/status/rental/banned/{id}', [superAdminController::class, 'banned'])->name('status.banned');
Route::put('/ubah/status/rental/aktif/{id}', [superAdminController::class, 'aktif'])->name('status.aktif');
Route::get('/cetak/data/rental/{id}', [superAdminController::class, 'cetakRental'])->name('cetak.rental');

//data komplain
Route::get('/data/komplain', [superAdminController::class, 'datakomplain'])
    ->name('data.komplain'); // atau tetap 'data.komplain', view otomatis menyesuaikan
Route::patch('/data/komplain/{id}', [superAdminController::class, 'updateKomplain'])
    ->name('superadmin.komplain.update');

//kategoriii
Route::get('/halaman/kategori', [superAdminController::class, 'dataKategori'])->name('index.kategori');
Route::post('/simpan/kategori', [superAdminController::class, 'storeKategori'])->name('store.kategori');
Route::patch('/reorder', [superAdminController::class, 'reorderKategori'])->name('reorder.kategori');
Route::post('/bulk-action', [superAdminController::class, 'bulkActionKategori'])->name('bulk.kategori');
Route::put('/{id}', [superAdminController::class, 'updateKategori'])->name('update.kategori');
Route::patch('/{id}/toggle-status', [superAdminController::class, 'toggleStatusKategori'])->name('toggle.kategori');
Route::delete('/{id}', [superAdminController::class, 'destroyKategori'])->name('destroy.kategori');
Route::post('/{id}/restore', [superAdminController::class, 'restoreKategori'])->name('restore.kategori');

//pengaturan sistem
Route::get('/pengaturan/sistem', [superAdminController::class, 'pengaturanSistem'])->name('pengaturan.sistem');
Route::put('/pengaturan/sistem/update', [superAdminController::class, 'updatePengaturanSistem'])->name('update.pengaturan.sistem');
Route::post('/cek-koneksi', [superAdminController::class, 'cekKoneksiPembayaran'])->name('cek.koneksi.pembayaran');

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
Route::get('/halaman/langganan/owner', [ownerController::class, 'langganan'])->name('langganan.owner');

// Super Admin
Route::get('/halaman/utama/superAdmin', [superAdminController::class, 'index'])->name('halaman.super.admin');








// Kelola Alat Owner (CRUD)
// Route::get('/halaman/owner/kelola-alat', [ownerController::class, 'alat'])->name('owner.alat');
// Route::get('/halaman/owner/kelola-alat/tambah', [ownerController::class, 'tambahAlat'])->name('owner.alat.tambah');
// Route::post('/halaman/owner/kelola-alat', [ownerController::class, 'simpanAlat'])->name('owner.alat.store');
// Route::get('/halaman/owner/kelola-alat/detail/{id}', [ownerController::class, 'detailAlat'])->name('owner.alat.detail');
// Route::get('/halaman/owner/kelola-alat/ubah/{id}', [ownerController::class, 'ubahAlat'])->name('owner.alat.ubah');
// Route::put('/halaman/owner/kelola-alat/{id}', [ownerController::class, 'updateAlat'])->name('owner.alat.update');
// Route::delete('/halaman/owner/kelola-alat/{id}', [ownerController::class, 'hapusAlat'])->name('owner.alat.destroy');

// Transaksi Owner
// Route::get('/halaman/owner/transaksi', [ownerController::class, 'transaksi'])->name('owner.transaksi');
// Route::get('/halaman/owner/transaksi/detail/{kode?}', [ownerController::class, 'detailTransaksi'])->name('owner.transaksi.detail');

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


// Laporan, Pengaturan & Profil Owner
Route::get('/halaman/owner/laporan-keuangan', [ownerController::class, 'laporan'])->name('owner.laporan');
// Route::get('/halaman/owner/pengaturan', [ownerController::class, 'pengaturan'])->name('owner.pengaturan');
Route::get('/halaman/owner/profil', [ownerController::class, 'profil'])->name('owner.profil');

// Route Wilayah
Route::prefix('wilayah')->name('wilayah.')->group(function () {
    Route::get('/provinces', [WilayahController::class, 'provinces'])->name('provinces');
    Route::get('/regencies/{provinceId}', [WilayahController::class, 'regencies'])->name('regencies');
    Route::get('/districts/{regencyId}', [WilayahController::class, 'districts'])->name('districts');
    Route::get('/villages/{districtId}', [WilayahController::class, 'villages'])->name('villages');
});


// Webhook Midtrans (harus di LUAR middleware auth!)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->name('midtrans.webhook');

// Route Langganan Owner (masukkan ke dalam grup middleware auth / role owner kamu)
Route::middleware(['auth'])->prefix('owner/langganan')->name('owner.langganan.')->group(function () {
    Route::get('/', [OwnerLanggananController::class, 'index'])->name('index');
    Route::post('/checkout/{paket}', [OwnerLanggananController::class, 'checkout'])->name('checkout');
    Route::post('/sync/{payment}', [OwnerLanggananController::class, 'syncStatus'])->name('sync');
});

Route::middleware(['auth'])->prefix('owner/alat')->group(function () {
    Route::get('/', [OwnerAlatController::class, 'index'])->name('owner.alat');
    Route::post('/', [OwnerAlatController::class, 'store'])->name('owner.alat.store');
    Route::put('/{produk}', [OwnerAlatController::class, 'update'])->name('owner.alat.update');
    Route::patch('/{produk}/status', [OwnerAlatController::class, 'toggleStatus'])->name('owner.alat.toggle-status');
    Route::delete('/{produk}', [OwnerAlatController::class, 'destroy'])->name('owner.alat.destroy');
});


Route::middleware(['auth'])->prefix('owner/pengaturan')->group(function () {
    Route::get('/', [OwnerPengaturanController::class, 'index'])->name('owner.pengaturan');
    Route::put('/identitas', [OwnerPengaturanController::class, 'updateIdentitas'])->name('owner.pengaturan.identitas');
    Route::put('/lokasi', [OwnerPengaturanController::class, 'updateLokasi'])->name('owner.pengaturan.lokasi');
    Route::put('/aturan', [OwnerPengaturanController::class, 'updateAturan'])->name('owner.pengaturan.aturan');
    Route::put('/rekening', [OwnerPengaturanController::class, 'updateRekening'])->name('owner.pengaturan.rekening');
});

Route::get('/mitra/{id}/katalog', [KatalogMitraController::class, 'show'])
    ->name('mitra.katalog');

Route::get('/mitra/{rentalId}/produk/{produkId}', [KatalogMitraController::class, 'detailProduk'])
    ->name('mitra.produk.detail');

// Aksi Customer yang login (Diskusi Produk & Tambah ke Keranjang)
Route::middleware('auth')->group(function () {
    Route::post('/produk/{produkId}/diskusi', [KatalogMitraController::class, 'storeDiskusi'])
        ->name('produk.diskusi.store');

    Route::delete('/produk/diskusi/{diskusiId}', [KatalogMitraController::class, 'destroyDiskusi'])
        ->name('produk.diskusi.destroy');

    Route::post('/keranjang/tambah', [KatalogMitraController::class, 'tambahKeranjang'])
        ->name('keranjang.tambah');
});

// Halaman Keranjang (terpisah per rental, mendukung ?rental={id})
    Route::get('/keranjang', [KeranjangController::class, 'index'])
        ->name('halaman.keranjang');

    // Update jumlah unit item di keranjang
    Route::patch('/keranjang/{id}', [KeranjangController::class, 'update'])
        ->name('keranjang.update');

    // Hapus 1 item dari keranjang
    Route::delete('/keranjang/{id}', [KeranjangController::class, 'destroy'])
        ->name('keranjang.destroy');

    // Kosongkan keranjang khusus 1 rental saja
    Route::delete('/keranjang/rental/{rentalId}', [KeranjangController::class, 'destroyRental'])
        ->name('keranjang.destroy.rental');
// Checkout (1 Transaksi = 1 Rental)
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('halaman.checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // Daftar Pesanan, Detail, Midtrans Snap & Cek Status
    Route::get('/pesanan', [PesananController::class, 'index'])
        ->name('halaman.pesanan');
    Route::get('/pesanan/{kode}', [PesananController::class, 'show'])
        ->name('pesanan.detail');
    Route::post('/pesanan/{kode}/snap-token', [PesananController::class, 'snapToken'])
        ->name('pesanan.snap');
    Route::post('/pesanan/{kode}/cek-status', [PesananController::class, 'cekStatus'])
        ->name('pesanan.cek-status');
    Route::post('/pesanan/{kode}/batal', [PesananController::class, 'batalkan'])
        ->name('pesanan.batal');

    Route::get('/transaksi', [OwnerTransaksiController::class, 'index'])
        ->name('owner.transaksi');
    Route::get('/transaksi/{id}', [OwnerTransaksiController::class, 'show'])
        ->name('owner.transaksi.detail');
    Route::post('/transaksi/{id}/konfirmasi', [OwnerTransaksiController::class, 'konfirmasi'])
        ->name('owner.transaksi.konfirmasi');

    // 2. Ambil & Kembali (Check-out / Check-in)
    Route::get('/serah-terima', [OwnerTransaksiController::class, 'serahTerima'])
        ->name('owner.serah-terima');
    Route::post('/serah-terima/{id}/ambil', [OwnerTransaksiController::class, 'prosesAmbil'])
        ->name('owner.serah-terima.ambil');
    Route::post('/serah-terima/{id}/kembali', [OwnerTransaksiController::class, 'prosesKembali'])
        ->name('owner.serah-terima.kembali');

// Customer: Bayar Denda via Midtrans & Ajukan Sengketa
    Route::post('/pesanan/{kode}/denda/{dendaId}/snap-token', [CustomerDendaController::class, 'snapToken'])
        ->name('pesanan.denda.snap');
    Route::post('/pesanan/{kode}/denda/{dendaId}/cek-status', [CustomerDendaController::class, 'cekStatus'])
        ->name('pesanan.denda.cek-status');
    Route::post('/pesanan/{kode}/denda/{dendaId}/sengketa', [CustomerDendaController::class, 'ajukanSengketa'])
        ->name('pesanan.denda.sengketa');

        Route::get('/denda', [OwnerDendaController::class, 'index'])
            ->name('owner.denda');
        Route::post('/denda', [OwnerDendaController::class, 'store'])
            ->name('owner.denda.store');
        Route::put('/denda/{id}', [OwnerDendaController::class, 'update'])
            ->name('owner.denda.update');
        Route::post('/denda/{id}/lunas', [OwnerDendaController::class, 'tandaiLunas'])
            ->name('owner.denda.lunas');
        Route::post('/denda/{id}/batal', [OwnerDendaController::class, 'batalkan'])
            ->name('owner.denda.batal');

// Halaman Tagihan & Bayar Denda di area Profil Customer
    Route::get('/profil/tagihan-denda', [CustomerDendaController::class, 'index'])
        ->name('tagihan.denda');

    // (Biarkan 3 route aksi ini tetap ada)
    Route::post('/pesanan/{kode}/denda/{dendaId}/snap-token', [CustomerDendaController::class, 'snapToken'])
        ->name('pesanan.denda.snap');
    Route::post('/pesanan/{kode}/denda/{dendaId}/cek-status', [CustomerDendaController::class, 'cekStatus'])
        ->name('pesanan.denda.cek-status');
    Route::post('/pesanan/{kode}/denda/{dendaId}/sengketa', [CustomerDendaController::class, 'ajukanSengketa'])
        ->name('pesanan.denda.sengketa');

// Laporan Keuangan & Export CSV
    Route::get('/laporan-keuangan', [OwnerLaporanController::class, 'index'])
        ->name('owner.laporan');
    Route::get('/laporan-keuangan/export', [OwnerLaporanController::class, 'exportCsv'])
        ->name('owner.laporan.export');

// Penarikan Dana (Withdraw)
    Route::get('/penarikan', [OwnerPenarikanController::class, 'index'])
        ->name('owner.penarikan');
    Route::post('/penarikan', [OwnerPenarikanController::class, 'store'])
        ->name('owner.penarikan.store');
    Route::post('/penarikan/{id}/batal', [OwnerPenarikanController::class, 'batalkan'])
        ->name('owner.penarikan.batal');

Route::post('/penarikan/{id}/proses', [superAdminController::class, 'prosesPenarikan'])
    ->name('admin.penarikan.proses');
Route::post('/penarikan/{id}/selesai', [superAdminController::class, 'selesaiPenarikan'])
    ->name('admin.penarikan.selesai');
Route::post('/penarikan/{id}/tolak', [superAdminController::class, 'tolakPenarikan'])
    ->name('admin.penarikan.tolak');


Route::get('/penarikan', [superAdminController::class, 'penarikan'])
    ->name('superadmin.penarikan');
Route::post('/penarikan/{id}/proses', [superAdminController::class, 'prosesPenarikan'])
    ->name('superadmin.penarikan.proses');
Route::post('/penarikan/{id}/selesai', [superAdminController::class, 'selesaiPenarikan'])
    ->name('superadmin.penarikan.selesai');
Route::post('/penarikan/{id}/tolak', [superAdminController::class, 'tolakPenarikan'])
    ->name('superadmin.penarikan.tolak');

Route::get('/profil/ulasan', [UlasanController::class, 'index'])
        ->name('ulasan.index');
    Route::post('/profil/ulasan', [UlasanController::class, 'store'])
        ->name('ulasan.store');
    Route::put('/profil/ulasan/{id}', [UlasanController::class, 'update'])
        ->name('ulasan.update');
