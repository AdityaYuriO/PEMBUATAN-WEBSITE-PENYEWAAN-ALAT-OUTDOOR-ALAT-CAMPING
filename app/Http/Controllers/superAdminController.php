<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Rental;
use App\Models\Transaksi;
use App\Models\Payments;
use App\Models\Customer;

class superAdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $jumlahUser = User::count();
        $jumlahRental = Rental::count();
        $jumlahTransaksi = Transaksi::count();

        //Total Transaksiiiii
        $hargaTransaksi = Transaksi::where('status', 'selesai')->get();
        $totalTransaksiLayanan = $hargaTransaksi->sum('layanan');
        $totalTransaksikomisi = $hargaTransaksi->sum('total_komisi');
        $totalTransaksi = $totalTransaksiLayanan + $totalTransaksikomisi;

        $hargaPayment = Payments::where('transaction_status', 'settlement')->sum('gross_amount');

        $keuntungan = $totalTransaksi + $hargaPayment;


        return view('superAdmin.dashboard.index', compact('user', 'jumlahUser', 'jumlahRental', 'jumlahTransaksi', 'keuntungan'));
    }

    public function pengguna()
    {
        $user = Auth::user();
        $totalPengguna = User::all()->count();
        $penggunaAktif = User::where('status', 'aktif')->count();
        $penggunaNonAktif = User::where('status', 'non-aktif')->count();
        $penggunaBlokir = User::where('status', 'blokir')->count();
        $pengguna = User::with('customer', 'owner')->get();

        return view('superAdmin.pengguna.pengguna', compact('user', 'totalPengguna', 'penggunaAktif', 'penggunaNonAktif', 'penggunaBlokir', 'pengguna'));
    }

    public function dataRental()
    {
        return view('superAdmin.data rental.data-rental');
    }

    public function paketLangganan()
    {
        return view('superAdmin.paket & langganan.paket-langganan');
    }

    // ================= VERIFIKASI MITRA =================

    public function verifikasiMitra()
    {
        $rentals = Rental::with('owner')->latest()->get();

        $jumlahPending  = Rental::where('status', 'non-aktif')->count();
        $jumlahAktif    = Rental::where('status', 'aktif')->count();
        $jumlahDiblokir = Rental::where('status', 'banned')->count();

        return view('superAdmin.verifikasi mitra.verifikasi-mitra', compact(
            'rentals',
            'jumlahPending',
            'jumlahAktif',
            'jumlahDiblokir'
        ));
    }

    public function detailMitra($id)
    {
        $rental = Rental::with('owner')->findOrFail($id);

        return view('superAdmin.verifikasi mitra.detail-mitra', compact('rental'));
    }

    public function accMitra($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'aktif']);

        return redirect()->route('superAdmin.verifikasiMitra')
            ->with('success', 'Mitra rental berhasil di-ACC (Aktif)!');
    }

    public function blokirMitra($id)
    {
        $rental = Rental::findOrFail($id);
        $rental->update(['status' => 'banned']);

        return redirect()->route('superAdmin.verifikasiMitra')
            ->with('success', 'Mitra rental berhasil diblokir!');
    }

    // =====================================================

    public function laporan()
    {
        return view('superAdmin.laporan.laporan');
    }

    public function auditLog()
    {
        return view('superAdmin.audit log.audit-log');
    }

    public function pengaturanSistem()
    {
        return view('superAdmin.pengaturan sistem.pengaturan-sistem');
    }

    public function storePengguna(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|string',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->role = $request->role;
        $user->domisili = $request->domisili ?? 'Kota Bandung';
        $user->status = $request->status ?? 'Aktif';
        $user->save();

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updatePengguna(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|string',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->domisili = $request->domisili;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroyPengguna($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return back()->with('success', 'Data pengguna berhasil dihapus!');
    }

    public function tambahPaket()
    {
        return view('superAdmin.paket & langganan.tambah-paket');
    }

    public function editPaket($slug = 'pro-rimba')
    {
        // Data simulasi berdasarkan paket yang diklik agar form otomatis terisi
        $daftarPaket = [
            'starter-camp' => (object)[
                'nama' => 'Starter Camp',
                'harga_bulanan' => '199000',
                'harga_tahunan' => '1910000',
                'maks_unit' => '50',
                'maks_cabang' => '1',
                'komisi' => '5',
                'populer' => false,
                'status' => 'aktif',
                'fitur' => "Maks. 50 Unit Alat\n1 Cabang Lokasi\nKomisi Transaksi 5%\nLaporan Penjualan Dasar"
            ],
            'pro-rimba' => (object)[
                'nama' => 'Pro Rimba',
                'harga_bulanan' => '449000',
                'harga_tahunan' => '4310000',
                'maks_unit' => '250',
                'maks_cabang' => '3',
                'komisi' => '2.5',
                'populer' => true,
                'status' => 'aktif',
                'fitur' => "Maks. 250 Unit Alat\n3 Cabang Lokasi\nKomisi Transaksi 2,5%\nPrioritas Pencarian"
            ],
            'enterprise-basecamp' => (object)[
                'nama' => 'Enterprise Basecamp',
                'harga_bulanan' => '899000',
                'harga_tahunan' => '8630000',
                'maks_unit' => 'Unlimited',
                'maks_cabang' => 'Unlimited',
                'komisi' => '1',
                'populer' => false,
                'status' => 'aktif',
                'fitur' => "Unit Alat Tanpa Batas\nMulti-Cabang & API\nKomisi Transaksi 1%\nDedicated Account Manager"
            ],
        ];

        $paket = $daftarPaket[$slug] ?? $daftarPaket['pro-rimba'];

        return view('superAdmin.paket & langganan.edit-paket', compact('paket', 'slug'));
    }
}
