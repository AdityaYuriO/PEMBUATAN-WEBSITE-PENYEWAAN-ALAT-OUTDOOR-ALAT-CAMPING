<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Owner;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $users         = $query->paginate(5)->withQueryString();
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

    public function ubahStatusPengguna(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Aktif,Non-Aktif,Blokir',
        ]);

        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Mengubah status akun pengguna '{$user->name}' menjadi {$request->status}",
            $request->status === 'Blokir' ? 'Peringatan' : 'Sukses'
        );

        $pesan = $request->status === 'Blokir'
            ? "Akun pengguna '{$user->name}' berhasil diblokir."
            : "Blokir akun pengguna '{$user->name}' berhasil dibuka.";

        return back()->with('success', $pesan);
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

    public function storeRental(Request $request)
    {
        $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:6',
            'no_tel'         => 'required|numeric',
            'tempat_lahir'   => 'required|string|max:255',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|string',
            'alamat'         => 'required|string',
            'province'       => 'required|string',
            'regency'        => 'required|string',
            'district'       => 'required|string',
            'village'        => 'required|string',
            'kode_pos'       => 'required|string',
            'foto_profil'    => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'foto_identitas' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'nama_usaha'     => 'required|string|max:255',
            'alamat_usaha'   => 'required|string',
            'no_tel_usaha'   => 'required|string',
            'email_usaha'    => 'required|email|unique:rental,email',
            'logo'           => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'status'         => 'required|in:ACC (Aktif),Pending',
        ]);

        Role::firstOrCreate(['id' => 3], ['nama_role' => 'owner']);

        $foto_profil    = $request->hasFile('foto_profil') ? $request->file('foto_profil')->store('foto_diri', 'public') : '';
        $foto_identitas = $request->hasFile('foto_identitas') ? $request->file('foto_identitas')->store('foto_identitas', 'public') : '';
        $logo           = $request->hasFile('logo') ? $request->file('logo')->store('logo', 'public') : null;

        // Normalisasi jenis_kelamin agar otomatis sesuai dengan kolom ENUM di tabel owners
        $formatJk = Owner::value('jenis_kelamin');
        $jkInput  = strtolower((string) $request->jenis_kelamin);
        $isLaki   = in_array($jkInput, ['l', 'pria', 'laki-laki', 'laki - laki']);

        if (in_array($formatJk, ['L', 'P'])) {
            $jkFinal = $isLaki ? 'L' : 'P';
        } elseif (in_array($formatJk, ['laki-laki', 'perempuan'])) {
            $jkFinal = $isLaki ? 'laki-laki' : 'perempuan';
        } else {
            $jkFinal = $isLaki ? 'L' : 'P';
        }

        DB::transaction(function () use ($request, $foto_profil, $foto_identitas, $logo, $jkFinal) {
            // 1. Simpan ke tabel users
            $user = User::create([
                'name'     => $request->nama_lengkap,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'no_tel'   => $request->no_tel,
                'foto'     => $foto_profil ?: null,
                'role_id'  => '3',
                'domisili' => $request->regency,
                'status'   => $request->status === 'ACC (Aktif)' ? 'Aktif' : 'Non-Aktif',
            ]);

            // 2. Generate kode_owner & simpan ke tabel owners
            $ownerTerakhir = Owner::orderByDesc('id')->first();
            $nomor = $ownerTerakhir ? ((int) substr($ownerTerakhir->kode_owner, 4) + 1) : 1;
            $kodeOwner = 'OWN-' . str_pad($nomor, 5, '0', STR_PAD_LEFT);

            $owner = Owner::create([
                'user_id'         => $user->id,
                'nama_lengkap'    => $request->nama_lengkap,
                'kode_owner'      => $kodeOwner,
                'tempat_lahir'    => $request->tempat_lahir,
                'tanggal_lahir'   => $request->tanggal_lahir,
                'jenis_kelamin'   => $jkFinal,
                'jenis_identitas' => 'ktp',
                'no_tel'          => $request->no_tel,
                'email'           => $request->email,
                'foto_profil'     => $foto_profil,
                'foto_identitas'  => $foto_identitas,
                'alamat'          => $request->alamat,
                'province'        => $request->province,
                'regency'         => $request->regency,
                'district'        => $request->district,
                'village'         => $request->village,
                'kode_pos'        => $request->kode_pos,
            ]);

            // 3. Simpan ke tabel rental
            Rental::create([
                'owner_id'          => $owner->id,
                'nama_usaha'        => $request->nama_usaha,
                'alamat_usaha'      => $request->alamat_usaha,
                'no_tel'            => $request->no_tel_usaha,
                'email'             => $request->email_usaha,
                'logo'              => $logo,
                'tanggal_bergabung' => now()->toDateString(),
                'status'            => $request->status,
            ]);
        });

        AuditLog::catat(
            auth()->user()->name ?? 'Super Admin',
            auth()->user()->email ?? 'admin@rimbarent.com',
            "Menambahkan mitra rental baru '{$request->nama_usaha}' (Owner: {$request->nama_lengkap})",
            'Sukses'
        );

        return back()->with('success', "Mitra rental '{$request->nama_usaha}' berhasil ditambahkan!");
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