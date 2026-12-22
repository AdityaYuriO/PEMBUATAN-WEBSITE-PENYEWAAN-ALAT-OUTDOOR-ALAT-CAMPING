<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\PaketLangganan;
use App\Models\OwnerLangganan;

class ownerController extends Controller
{
    public function index()
    {
        return view('owner.dashboard.index');
    }

    // ================= KELOLA ALAT (CRUD) =================

    // 1. Tampilkan Daftar Alat dari Database
    public function alat()
    {
        $alats = Alat::latest()->get();
        return view('owner.alat.index', compact('alats'));
    }

    // 2. Halaman Form Tambah Alat
    public function tambahAlat()
    {
        return view('owner.alat.tambah');
    }

    // 3. Proses Simpan Alat Baru ke Database
    public function simpanAlat(Request $request)
    {
        $request->validate([
            'nama_alat'      => 'required|string|max:255',
            'kategori'       => 'required|string|max:100',
            'stok_total'     => 'required|integer|min:1',
            'harga_sewa'     => 'required',
            'status_kondisi' => 'required|string',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        // Bersihkan titik pada format ribuan (misal 45.000 -> 45000)
        $hargaBersih = (int) preg_replace('/[^0-9]/', '', $request->harga_sewa);

        // Generate Kode Otomatis (ALT-001, ALT-002, dst)
        $nextId = (Alat::max('id') ?? 0) + 1;
        $kodeAlat = 'ALT-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $pathFoto = $request->file('foto')->store('alat', 'public');
        }

        Alat::create([
            'kode_alat'      => $kodeAlat,
            'nama_alat'      => $request->nama_alat,
            'kategori'       => $request->kategori,
            'stok_tersedia'  => $request->stok_total,
            'stok_total'     => $request->stok_total,
            'harga_sewa'     => $hargaBersih,
            'status_kondisi' => $request->status_kondisi,
            'deskripsi'      => $request->deskripsi,
            'foto'           => $pathFoto,
        ]);

        return redirect()->route('owner.alat')->with('success', 'Alat baru berhasil ditambahkan ke inventaris!');
    }

    // 4. Halaman Detail Alat
    public function detailAlat($id)
    {
        $alat = Alat::findOrFail($id);
        return view('owner.alat.detail', compact('alat'));
    }

    // 5. Halaman Form Ubah Alat
    public function ubahAlat($id)
    {
        $alat = Alat::findOrFail($id);
        return view('owner.alat.ubah', compact('alat'));
    }

    // 6. Proses Update Data Alat ke Database
    public function updateAlat(Request $request, $id)
    {
        $alat = Alat::findOrFail($id);

        $request->validate([
            'nama_alat'      => 'required|string|max:255',
            'kategori'       => 'required|string|max:100',
            'stok_total'     => 'required|integer|min:1',
            'harga_sewa'     => 'required',
            'status_kondisi' => 'required|string',
            'deskripsi'      => 'nullable|string',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $hargaBersih = (int) preg_replace('/[^0-9]/', '', $request->harga_sewa);

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $alat->foto = $request->file('foto')->store('alat', 'public');
        }

        $alat->update([
            'nama_alat'      => $request->nama_alat,
            'kategori'       => $request->kategori,
            'stok_tersedia'  => $request->stok_total,
            'stok_total'     => $request->stok_total,
            'harga_sewa'     => $hargaBersih,
            'status_kondisi' => $request->status_kondisi,
            'deskripsi'      => $request->deskripsi,
            'foto'           => $alat->foto,
        ]);

        return redirect()->route('owner.alat')->with('success', 'Perubahan data alat berhasil disimpan!');
    }

    // 7. Proses Hapus Alat Permanen dari Database
    public function hapusAlat($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        $alat->delete();

        return redirect()->route('owner.alat')->with('success', 'Alat berhasil dihapus secara permanen dari inventaris!');
    }

    // ================= TRANSAKSI =================

    public function transaksi()
    {
        return view('owner.transaksi.index');
    }

    public function detailTransaksi($kode = 'TRX-2084')
    {
        return view('owner.transaksi.detail', compact('kode'));
    }

    // ================= DATA OPERATOR (CRUD) =================

    // 1. Tampilkan Daftar Operator dari Database
    public function operator()
    {
        $operators = Operator::latest()->get();
        return view('owner.operator.index', compact('operators'));
    }

    // 2. Halaman Form Tambah Operator
    public function tambahOperator()
    {
        return view('owner.operator.tambah');
    }

    // 3. Simpan Operator Baru ke Database
    public function simpanOperator(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:operators,email',
            'no_wa'        => 'required|string|max:30',
            'jabatan'      => 'nullable|string|max:100',
            'shift'        => 'nullable|string|max:100',
            'cabang'       => 'nullable|string|max:150',
            'password'     => 'required|string|min:8',
            'status_akun'  => 'required|string',
            'catatan'      => 'nullable|string',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $nextId = (Operator::max('id') ?? 0) + 1;
        $kodeOperator = 'OPR-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        $pathFoto = null;
        if ($request->hasFile('foto')) {
            $pathFoto = $request->file('foto')->store('operator', 'public');
        }

        Operator::create([
            'kode_operator' => $kodeOperator,
            'nama_lengkap'  => $request->nama_lengkap,
            'email'         => $request->email,
            'no_wa'         => $request->no_wa,
            'jabatan'       => $request->jabatan ?: 'Admin Gudang',
            'shift'         => $request->shift ?: 'Pagi (08.00 – 16.00 WIB)',
            'cabang'        => $request->cabang ?: 'Basecamp Utama Bandung',
            'password'      => Hash::make($request->password),
            'status_akun'   => $request->status_akun,
            'catatan'       => $request->catatan,
            'foto'          => $pathFoto,
        ]);

        return redirect()->route('owner.operator')->with('success', 'Akun operator baru berhasil ditambahkan!');
    }

    // 4. Halaman Detail Operator
    public function detailOperator($id)
    {
        $operator = Operator::findOrFail($id);
        return view('owner.operator.detail', compact('operator'));
    }

    // 5. Halaman Form Ubah Operator
    public function ubahOperator($id)
    {
        $operator = Operator::findOrFail($id);
        return view('owner.operator.ubah', compact('operator'));
    }

    // 6. Update Data Operator ke Database
    public function updateOperator(Request $request, $id)
    {
        $operator = Operator::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email'        => 'required|email|unique:operators,email,' . $operator->id,
            'no_wa'        => 'required|string|max:30',
            'jabatan'      => 'required|string|max:100',
            'shift'        => 'required|string|max:100',
            'cabang'       => 'nullable|string|max:150',
            'password'     => 'nullable|string|min:8',
            'status_akun'  => 'required|string',
            'catatan'      => 'nullable|string',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($operator->foto) {
                Storage::disk('public')->delete($operator->foto);
            }
            $operator->foto = $request->file('foto')->store('operator', 'public');
        }

        $dataUpdate = [
            'nama_lengkap' => $request->nama_lengkap,
            'email'        => $request->email,
            'no_wa'        => $request->no_wa,
            'jabatan'      => $request->jabatan,
            'shift'        => $request->shift,
            'cabang'       => $request->cabang,
            'status_akun'  => $request->status_akun,
            'catatan'      => $request->catatan,
            'foto'         => $operator->foto,
        ];

        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }

        $operator->update($dataUpdate);

        return redirect()->route('owner.operator')->with('success', 'Data operator berhasil diperbarui!');
    }

    // 7. Hapus Akun Operator dari Database
    public function hapusOperator($id)
    {
        $operator = Operator::findOrFail($id);

        if ($operator->foto) {
            Storage::disk('public')->delete($operator->foto);
        }

        $operator->delete();

        return redirect()->route('owner.operator')->with('success', 'Akun operator berhasil dihapus secara permanen!');
    }

    // ================= LAPORAN, PENGATURAN & PROFIL =================

    public function laporan()
    {
        return view('owner.laporan.index');
    }

    public function pengaturan()
    {
        return view('owner.pengaturan.index');
    }

    public function profil()
    {
        return view('owner.profil.index');
    }

    public function langganan() {
        $paket = PaketLangganan::all();
        return view('owner.langganan.index', compact('paket'));
    }
}
