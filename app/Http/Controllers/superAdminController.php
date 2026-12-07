<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class superAdminController extends Controller
{
    public function index()
    {
        return view('superAdmin.dashboard.index');
    }

    public function pengguna(Request $request)
    {
        $query = User::orderByDesc('id');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('domisili', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        $users         = $query->paginate(10)->withQueryString();
        $totalPengguna = User::count();
        $penggunaAktif = User::where('status', 'Aktif')->count();
        $nonAktif      = User::where('status', 'Non-Aktif')->count();
        $blokir        = User::where('status', 'Blokir')->count();

        return view('superAdmin.pengguna.pengguna', compact(
            'users',
            'totalPengguna',
            'penggunaAktif',
            'nonAktif',
            'blokir'
        ));
    }

    public function dataRental(Request $request)
    {
        // Hitung statistik untuk 4 kartu di bagian atas
        $totalAktif   = Rental::where('status', 'ACC (Aktif)')->count();
        $totalPending = Rental::where('status', 'Pending')->count();
        $totalDitolak = Rental::where('status', 'Ditolak')->count();
        $totalBlokir  = Rental::where('status', 'Diblokir')->count();

        // Query daftar mitra dengan filter tab status & kotak pencarian
        $query = Rental::with('owner')->latest();

        if ($request->filled('status') && $request->status !== 'Semua') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_usaha', 'like', "%{$search}%")
                  ->orWhere('alamat_usaha', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $rentals = $query->paginate(10)->withQueryString();

        return view('superAdmin.data rental.data-rental', compact(
            'rentals',
            'totalAktif',
            'totalPending',
            'totalDitolak',
            'totalBlokir'
        ));
    }

    public function ubahStatusMitra(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:ACC (Aktif),Pending,Ditolak,Diblokir',
            'alasan' => 'nullable|string|max:255',
        ]);

        $rental = Rental::with('owner')->findOrFail($id);
        $rental->status = $request->status;

        if (in_array($request->status, ['Ditolak', 'Diblokir'])) {
            $rental->alasan = $request->alasan ?? 'Dokumen / syarat tidak valid';
        } else {
            $rental->alasan = null;
        }

        $rental->save();

        // Sinkronkan status akun di tabel users milik Owner
        if ($rental->owner && $rental->owner->user_id) {
            $statusUser = match ($request->status) {
                'ACC (Aktif)' => 'Aktif',
                'Diblokir'    => 'Blokir',
                default       => 'Non-Aktif', // Pending atau Ditolak
            };

            User::where('id', $rental->owner->user_id)->update([
                'status' => $statusUser,
            ]);
        }

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Mengubah status Mitra '{$rental->nama_usaha}' menjadi {$request->status}",
            in_array($request->status, ['Ditolak', 'Diblokir']) ? 'Peringatan' : 'Sukses'
        );

        return back()->with('success', "Status mitra '{$rental->nama_usaha}' berhasil diperbarui menjadi {$request->status}.");
    }

    public function paketLangganan()
    {
        return view('superAdmin.paket & langganan.paket-langganan');
    }

    public function verifikasiMitra()
    {
        return view('superAdmin.verifikasi mitra.verifikasi-mitra');
    }

    public function laporan()
    {
        return view('superAdmin.laporan.laporan');
    }

    public function auditLog(Request $request)
    {
        $query = AuditLog::latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('pengguna', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('aktivitas', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $logs = $query->paginate(10)->withQueryString();

        return view('superAdmin.audit log.audit-log', compact('logs'));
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
            'role_id'  => 'required|in:1,2,3,4',
        ]);

        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->role_id  = $request->role_id;
        $user->domisili = $request->domisili ?? 'Kota Bandung';
        $user->status   = $request->status ?? 'Aktif';
        $user->save();

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Menambahkan pengguna baru '{$user->name}'",
            'Sukses'
        );

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function updatePengguna(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $id,
            'role_id' => 'required|in:1,2,3,4',
        ]);

        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->role_id  = $request->role_id;
        $user->domisili = $request->domisili;
        $user->status   = $request->status;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Memperbarui data pengguna '{$user->name}' (Status: {$user->status})",
            'Sukses'
        );

        return back()->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroyPengguna($id)
    {
        $user = User::findOrFail($id);
        $namaUser = $user->name;
        $user->delete();

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Menghapus akun pengguna '{$namaUser}'",
            'Peringatan'
        );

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