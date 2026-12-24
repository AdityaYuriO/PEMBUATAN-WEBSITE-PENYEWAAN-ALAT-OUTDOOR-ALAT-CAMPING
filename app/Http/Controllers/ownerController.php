<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Operator;
use App\Models\Owner;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\PaketLangganan;
use App\Models\OwnerLangganan;
use Illuminate\Validation\Rule;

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

    private function getRentalOwner(): Rental
    {
        if (Auth::check()) {
            $owner = Owner::where('user_id', Auth::id())->first();
            if ($owner) {
                $rental = Rental::where('owner_id', $owner->id)->first();
                if ($rental) {
                    return $rental;
                }
            }
        }

        $rental = Rental::first();
        abort_if(!$rental, 403, 'Belum ada data usaha rental di database.');

        return $rental;
    }

    private function folderFotoIdentitas(?string $jenisIdentitas): string
    {
        return match (strtoupper(trim((string) $jenisIdentitas))) {
            'SIM'    => 'operator/sim',
            'KTP'    => 'operator/ktp',
            'PASPOR' => 'operator/paspor',
            default  => 'operator/identitas',
        };
    }

    // 1. Tampilkan Daftar Operator dari Database
    public function operator()
    {
        $rental = Rental::first();

        $operators = $rental
            ? Operator::with('user')->where('rental_id', $rental->id)->latest()->get()
            : Operator::with('user')->latest()->get();

        return view('owner.operator.index', compact('rental', 'operators'));
    }

    // 2. Halaman Form Tambah Operator
    public function tambahOperator()
    {
        $rental = $this->getRentalOwner();

        return view('owner.operator.tambah', compact('rental'));
    }

    // 2b. Cari Kode Pos Otomatis via API Publik (tanpa isi manual tabel)
    public function cariKodePos(Request $request)
    {
        $bersihkan = function (?string $teks, array $awalan = []): string {
            $s = trim($teks ?? '');
            $s = preg_replace('/[.,]+/', ' ', $s);
            $s = preg_replace('/\s+/', ' ', $s);
            foreach ($awalan as $prefix) {
                $s = preg_replace('/^' . $prefix . '\s+/i', '', $s);
            }
            return trim($s);
        };

        $village  = $bersihkan($request->query('village'), ['KELURAHAN', 'KEL', 'DESA']);
        $district = $bersihkan($request->query('district'), ['KECAMATAN', 'KEC']);
        $regency  = $bersihkan($request->query('regency'), ['KABUPATEN', 'KAB', 'KOTA ADM', 'KOTA']);

        $kataKunci = trim($village ?: $district);
        if ($kataKunci === '') {
            return response()->json(['kode_pos' => null, 'opsi' => [], 'exact' => false]);
        }

        try {
            $res = Http::timeout(5)->get('https://kodepos.vercel.app/search', [
                'q' => $kataKunci,
            ]);

            if (!$res->successful()) {
                return response()->json(['kode_pos' => null, 'opsi' => [], 'exact' => false]);
            }

            $items = collect($res->json('data') ?? []);

            if ($district !== '') {
                $distUpper = strtoupper($district);
                $cocokDist = $items->filter(fn ($i) => str_contains(strtoupper($i['district'] ?? ''), $distUpper));
                if ($cocokDist->isNotEmpty()) {
                    $items = $cocokDist;
                }
            }

            if ($regency !== '') {
                $regUpper = strtoupper($regency);
                $cocokReg = $items->filter(fn ($i) => str_contains(strtoupper($i['regency'] ?? ''), $regUpper));
                if ($cocokReg->isNotEmpty()) {
                    $items = $cocokReg;
                }
            }

            $daftarKode = $items->pluck('code')->filter()->map(fn ($c) => (string) $c)->unique()->values();

            return response()->json([
                'kode_pos' => $daftarKode->first(),
                'opsi'     => $daftarKode,
                'exact'    => $village !== '' && $daftarKode->count() === 1,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['kode_pos' => null, 'opsi' => [], 'exact' => false]);
        }
    }

    // 3. Simpan Operator Baru ke Database
    public function simpanOperator(Request $request)
    {
        $rental = $this->getRentalOwner();

        $request->validate([
            'email'                 => 'required|email|unique:users,email|unique:operators,email',
            'password'              => 'required|string|min:8|confirmed',
            'nama_lengkap'          => 'required|string|max:255',
            'nama_panggilan'        => 'required|string|max:100',
            'tempat_lahir'          => 'required|string|max:100',
            'tanggal_lahir'         => 'required|date',
            'jenis_kelamin'         => 'required|string|max:10',
            'golda'                 => 'required|string|max:10',
            'no_tel'                => 'required|string|max:30',
            'province'              => 'required|string|max:100',
            'regency'               => 'required|string|max:100',
            'district'              => 'required|string|max:100',
            'village'               => 'required|string|max:100',
            'kode_pos'              => 'required|string|max:20',
            'alamat'                => 'required|string',
            'nama_kontak_darurat'   => 'required|string|max:255',
            'hub_kontak_darurat'    => 'required|string|max:100',
            'no_tel_kontak_darurat' => 'required|string|max:30',
            'identitas'             => 'required|string|max:50',
            'nomor_identitas'       => 'required|string|max:100',
            'foto_identitas'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_diri'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $folderIdentitas = $this->folderFotoIdentitas($request->identitas);

        $pathFotoIdentitas = null;
        if ($request->hasFile('foto_identitas') && $request->file('foto_identitas')->isValid()) {
            $pathFotoIdentitas = $request->file('foto_identitas')->store($folderIdentitas, 'public');
            if (!$pathFotoIdentitas) {
                return back()->withErrors(['foto_identitas' => 'Gagal menyimpan file foto identitas ke storage.'])->withInput();
            }
        }

        $fileDiri = $request->file('foto_diri') ?? $request->file('foto');
        $pathFotoDiri = null;
        if ($fileDiri && $fileDiri->isValid()) {
            $pathFotoDiri = $fileDiri->store('operator/diri', 'public');
            if (!$pathFotoDiri) {
                if ($pathFotoIdentitas && Storage::disk('public')->exists($pathFotoIdentitas)) {
                    Storage::disk('public')->delete($pathFotoIdentitas);
                }
                return back()->withErrors(['foto_diri' => 'Gagal menyimpan file foto diri ke storage.'])->withInput();
            }
        }

        try {
            DB::transaction(function () use ($request, $rental, $pathFotoIdentitas, $pathFotoDiri) {
                $user = new User();
                $user->name = $request->nama_lengkap;
                $user->email = $request->email;
                $user->password = Hash::make($request->password);
                $user->no_tel = $request->no_tel;
                $user->role_id = 2; // ID role operator
                $user->save();

                $operator = new Operator();
                $operator->user_id               = $user->id;
                $operator->rental_id             = $rental->id;
                $operator->nama_lengkap          = $request->nama_lengkap;
                $operator->nama_panggilan        = $request->nama_panggilan;
                $operator->email                 = $request->email;
                $operator->tempat_lahir          = $request->tempat_lahir;
                $operator->tanggal_lahir         = $request->tanggal_lahir;
                $operator->jenis_kelamin         = $request->jenis_kelamin;
                $operator->golda                 = $request->golda;
                $operator->no_tel                = $request->no_tel;
                $operator->province              = $request->province;
                $operator->regency               = $request->regency;
                $operator->district              = $request->district;
                $operator->village               = $request->village;
                $operator->kode_pos              = $request->kode_pos;
                $operator->alamat                = $request->alamat;
                $operator->nama_kontak_darurat   = $request->nama_kontak_darurat;
                $operator->hub_kontak_darurat    = $request->hub_kontak_darurat;
                $operator->no_tel_kontak_darurat = $request->no_tel_kontak_darurat;
                $operator->identitas             = $request->identitas;
                $operator->nomor_identitas       = $request->nomor_identitas;
                $operator->foto_identitas        = $pathFotoIdentitas;
                $operator->foto_diri             = $pathFotoDiri;
                $operator->save();
            });
        } catch (\Throwable $e) {
            if ($pathFotoIdentitas && Storage::disk('public')->exists($pathFotoIdentitas)) {
                Storage::disk('public')->delete($pathFotoIdentitas);
            }
            if ($pathFotoDiri && Storage::disk('public')->exists($pathFotoDiri)) {
                Storage::disk('public')->delete($pathFotoDiri);
            }
            throw $e;
        }

        return redirect()->route('owner.operator')
            ->with('success', 'Akun operator baru berhasil ditambahkan!');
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

        $emailUserRule = $operator->user_id
            ? Rule::unique('users', 'email')->ignore($operator->user_id)
            : Rule::unique('users', 'email');

        $request->validate([
            'email'                 => ['required', 'email', Rule::unique('operators', 'email')->ignore($operator->id), $emailUserRule],
            'password'              => 'nullable|string|min:8|confirmed',
            'nama_lengkap'          => 'required|string|max:255',
            'nama_panggilan'        => 'required|string|max:100',
            'tempat_lahir'          => 'required|string|max:100',
            'tanggal_lahir'         => 'required|date',
            'jenis_kelamin'         => 'required|string|max:10',
            'golda'                 => 'required|string|max:10',
            'no_tel'                => 'required|string|max:30',
            'province'              => 'required|string|max:100',
            'regency'               => 'required|string|max:100',
            'district'              => 'required|string|max:100',
            'village'               => 'required|string|max:100',
            'kode_pos'              => 'required|string|max:20',
            'alamat'                => 'required|string',
            'nama_kontak_darurat'   => 'required|string|max:255',
            'hub_kontak_darurat'    => 'required|string|max:100',
            'no_tel_kontak_darurat' => 'required|string|max:30',
            'identitas'             => 'required|string|max:50',
            'nomor_identitas'       => 'required|string|max:100',
            'foto_identitas'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto_diri'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'foto'                  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $oldFotoIdentitas = $operator->foto_identitas;
        $oldFotoDiri      = $operator->foto_diri;
        $folderIdentitas  = $this->folderFotoIdentitas($request->identitas);

        $fileIdentitas = $request->file('foto_identitas');
        $newFotoIdentitas = null;
        if ($fileIdentitas && $fileIdentitas->isValid()) {
            $newFotoIdentitas = $fileIdentitas->store($folderIdentitas, 'public');
            if (!$newFotoIdentitas) {
                return back()->withErrors(['foto_identitas' => 'Gagal menyimpan file foto identitas baru ke storage.'])->withInput();
            }
        }

        $fileDiri = $request->file('foto_diri') ?? $request->file('foto');
        $newFotoDiri = null;
        if ($fileDiri && $fileDiri->isValid()) {
            $newFotoDiri = $fileDiri->store('operator/diri', 'public');
            if (!$newFotoDiri) {
                if ($newFotoIdentitas && Storage::disk('public')->exists($newFotoIdentitas)) {
                    Storage::disk('public')->delete($newFotoIdentitas);
                }
                return back()->withErrors(['foto_diri' => 'Gagal menyimpan file foto diri baru ke storage.'])->withInput();
            }
        }

        try {
            DB::transaction(function () use ($request, $operator, $newFotoIdentitas, $newFotoDiri) {
                $operator->nama_lengkap          = $request->nama_lengkap;
                $operator->nama_panggilan        = $request->nama_panggilan;
                $operator->email                 = $request->email;
                $operator->tempat_lahir          = $request->tempat_lahir;
                $operator->tanggal_lahir         = $request->tanggal_lahir;
                $operator->jenis_kelamin         = $request->jenis_kelamin;
                $operator->golda                 = $request->golda;
                $operator->no_tel                = $request->no_tel;
                $operator->province              = $request->province;
                $operator->regency               = $request->regency;
                $operator->district              = $request->district;
                $operator->village               = $request->village;
                $operator->kode_pos              = $request->kode_pos;
                $operator->alamat                = $request->alamat;
                $operator->nama_kontak_darurat   = $request->nama_kontak_darurat;
                $operator->hub_kontak_darurat    = $request->hub_kontak_darurat;
                $operator->no_tel_kontak_darurat = $request->no_tel_kontak_darurat;
                $operator->identitas             = $request->identitas;
                $operator->nomor_identitas       = $request->nomor_identitas;

                if ($newFotoIdentitas) {
                    $operator->foto_identitas = $newFotoIdentitas;
                }
                if ($newFotoDiri) {
                    $operator->foto_diri = $newFotoDiri;
                }

                $operator->save();

                if ($operator->user_id) {
                    $user = User::find($operator->user_id);
                    if ($user) {
                        $user->name   = $request->nama_lengkap;
                        $user->email  = $request->email;
                        $user->no_tel = $request->no_tel;
                        if ($request->filled('password')) {
                            $user->password = Hash::make($request->password);
                        }
                        $user->save();
                    }
                }
            });
        } catch (\Throwable $e) {
            if ($newFotoIdentitas && Storage::disk('public')->exists($newFotoIdentitas)) {
                Storage::disk('public')->delete($newFotoIdentitas);
            }
            if ($newFotoDiri && Storage::disk('public')->exists($newFotoDiri)) {
                Storage::disk('public')->delete($newFotoDiri);
            }
            throw $e;
        }

        if ($newFotoIdentitas && $oldFotoIdentitas && $oldFotoIdentitas !== $newFotoIdentitas) {
            if (Storage::disk('public')->exists($oldFotoIdentitas)) {
                Storage::disk('public')->delete($oldFotoIdentitas);
            }
        }
        if ($newFotoDiri && $oldFotoDiri && $oldFotoDiri !== $newFotoDiri) {
            if (Storage::disk('public')->exists($oldFotoDiri)) {
                Storage::disk('public')->delete($oldFotoDiri);
            }
        }

        return redirect()->route('owner.operator')
            ->with('success', 'Data operator berhasil diperbarui!');
    }

    // 7. Hapus Akun Operator dari Database
    public function hapusOperator($id)
    {
        $operator = Operator::findOrFail($id);

        $fotoIdentitas = $operator->foto_identitas;
        $fotoDiri      = $operator->foto_diri;
        $userId        = $operator->user_id;

        DB::transaction(function () use ($operator, $userId) {
            $operator->delete();

            if ($userId) {
                User::where('id', $userId)->delete();
            }
        });

        if ($fotoIdentitas && Storage::disk('public')->exists($fotoIdentitas)) {
            Storage::disk('public')->delete($fotoIdentitas);
        }
        if ($fotoDiri && Storage::disk('public')->exists($fotoDiri)) {
            Storage::disk('public')->delete($fotoDiri);
        }

        return redirect()->route('owner.operator')
            ->with('success', 'Akun operator berhasil dihapus secara permanen!');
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
