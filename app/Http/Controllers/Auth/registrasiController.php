<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use App\Models\Owner;
use App\Models\Rental;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class registrasiController extends Controller
{
    public function index() {
        return view('auth.registrasi');
    }

    public function registrasi(Request $request) {
        $request->validate([
            "nama_lengkap" => "required",
            'nama_panggilan' => "required",
            'tanggal_lahir' => "required|date",
            'tempat_lahir' => 'required',
            'jenis_kelamin' => "required",
            'no_tel' => "required|numeric",
            'golda' => "required",
            'email' => "required|email",
            'sandi1' => "required",
            'sandi2' => 'required',
            'province' => "required",
            'regency' => "required",
            'district' => 'required',
            'village' => "required",
            'kode_pos' => 'required',
            'alamat' => "required",
            'nama_kontak_darurat' => "required",
            'hub_kontak_darurat' => "required",
            'no_tel_kontak_darurat' => 'required|numeric',
            'identitas' => 'required',
            'nomor_identitas' => 'required|numeric',
            'foto_identitas' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'foto_diri' => "required|image|mimes:jpg,jpeg,png|max:2048",
            'syarat1' => "required",
            'syarat2' => 'required',
            'syarat3' => 'required',
        ], [
            'foto_identitas.required' => "Foto Identitas Harus Di isi",
            'foto_identitas.image' => "Harus Berbentuk Foto",
            'foto_identitas.mimes' => "Foto Identitas Harus berbentuk PNG atau JPG",
            'foto_identitas.max' => "Foto Identitas maximal 2MB",

            'foto_diri.required' => "Foto Diri Harus Di isi",
            'foto_diri.image' => "Harus Berbentuk Foto",
            'foto_diri.mimes' => "Foto Diri harus berbentuk PNG atau JPG",
            'foto_diri.max' => "Foto Diri Maximal 2MB",
        ]);

        if (!$request->syarat1 || !$request->syarat2 || !$request->syarat3) {
            return back()->withInput()->with('error', 'Syarat Tidak Terpenuhi');
        }

        if ($request->sandi1 !== $request->sandi2) {
            return back()->withInput()->with('error', 'Sandi Tidak Sama');
        }

        if (User::where('email', $request->email)->exists()) {
            return back()->withInput()->with('error', 'Email Sudah Terdaftar');
        }

        // 1. Simpan file terlebih dahulu sebelum User::create
        $foto_diri = $request->file('foto_diri')->store('foto_diri', 'public');
        $foto_identitas = $request->file('foto_identitas')->store('foto_identitas', 'public');

        // 2. Pastikan role id=1 tersedia agar tidak error foreign key
        Role::firstOrCreate(['id' => 1], ['nama_role' => 'customer']);

        // 3. Simpan ke tabel users
        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->sandi1),
            'no_tel' => $request->no_tel,
            'foto' => $foto_diri,
            'role_id' => 1,
        ]);

        // 4. Simpan ke tabel customers
        Customer::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->nama_lengkap,
            'nama_panggilan' => $request->nama_panggilan,
            'tanggal_lahir' => $request->tanggal_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_tel' => $request->no_tel,
            'golda' => $request->golda,
            'email' => $request->email,
            'province' => $request->province,
            'regency' => $request->regency,
            'district' => $request->district,
            'village' => $request->village,
            'kode_pos' => $request->kode_pos,
            'alamat' => $request->alamat,
            'nama_kontak_darurat' => $request->nama_kontak_darurat,
            'hub_kontak_darurat' => $request->hub_kontak_darurat,
            'no_tel_kontak_darurat' => $request->no_tel_kontak_darurat,
            'identitas' => $request->identitas,
            'nomor_identitas' => $request->nomor_identitas,
            'foto_identitas' => $foto_identitas,
            'foto_diri' => $foto_diri,
        ]);

        // 5. Arahkan ke halaman login terlebih dahulu setelah berhasil daftar
        return redirect()->route('halaman.login')->with('success', 'Pendaftaran berhasil! Silakan masuk menggunakan akun yang baru dibuat.');
    }

    public function indexOwner() {
        return view('auth.registrasiOwner');
    }

    private function generateKodeRental()
    {
        $rentalTerakhir = Rental::orderBy('id', 'desc')->first();

        $nomor = ($rentalTerakhir && $rentalTerakhir->kode_rental)
            ? (int) substr($rentalTerakhir->kode_rental, 4) + 1
            : 1;

        return 'RNT-' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    public function registrasiOwner(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'password' => 'required|min:8',
            'password2' => 'required|min:8|same:password',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'no_tel' => 'required|numeric',
            'email' => 'required|email',
            'foto_profil' => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'foto_identitas' => 'required|image|mimes:png,jpg,jpeg|max:2048',
            'alamat' => 'required',
            'province' => 'required',
            'regency' => 'required',
            'district' => 'required',
            'village' => 'required',
            'kode_pos' => 'required',
            'nama_usaha' => 'required',
            'alamat_usaha' => 'required',
            'no_tel_usaha' => 'required|numeric',
            'email_usaha' => 'required|email',
            'lintang' => 'required',
            'bujur' => 'required',
            'nama_bank' => 'required',
            'nomor_rekening' => 'required|numeric',
            'pemilik_nama_bank' => 'required',
            'saldo' => 'nullable|numeric',
            'pembayaran_tertunda' => 'nullable|numeric',
            'logo' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ],
        [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi!',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi!',
            'password.required' => 'Password wajib diisi!',
            'password.min' => 'Password minimal 8 digit ya!',
            'password2.required' => 'Konfirmasi password wajib diisi!',
            'password2.same' => 'Sandi tidak selaras!',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi!',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid!',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih!',
            'no_tel.required' => 'Nomor telepon wajib diisi!',
            'no_tel.numeric' => 'Nomor telepon harus berupa angka!',
            'email.required' => 'Email wajib diisi!',
            'email.email' => 'Format email tidak valid!',

            'foto_profil.required' => 'Foto Profil harus diisi!',
            'foto_profil.image' => 'Foto Profil harus berupa foto!',
            'foto_profil.mimes' => 'Foto Profil harus berbentuk PNG atau JPG!',
            'foto_profil.max' => 'Foto Profil maksimal 2MB!',

            'foto_identitas.required' => 'Foto Identitas harus diisi!',
            'foto_identitas.image' => 'Foto Identitas harus berupa foto!',
            'foto_identitas.mimes' => 'Foto Identitas harus berbentuk PNG atau JPG!',
            'foto_identitas.max' => 'Foto Identitas maksimal 2MB!',

            'alamat.required' => 'Alamat wajib diisi!',
            'province.required' => 'Provinsi wajib dipilih!',
            'regency.required' => 'Kabupaten/Kota wajib dipilih!',
            'district.required' => 'Kecamatan wajib dipilih!',
            'village.required' => 'Kelurahan/Desa wajib dipilih!',
            'kode_pos.required' => 'Kode pos wajib diisi!',

            'nama_usaha.required' => 'Nama usaha wajib diisi!',
            'alamat_usaha.required' => 'Alamat usaha wajib diisi!',
            'no_tel_usaha.required' => 'Nomor telepon usaha wajib diisi!',
            'no_tel_usaha.numeric' => 'Nomor telepon usaha harus berupa angka!',
            'email_usaha.required' => 'Email usaha wajib diisi!',
            'email_usaha.email' => 'Format email usaha tidak valid!',
            'lintang.required' => 'Koordinat lintang wajib diisi!',
            'bujur.required' => 'Koordinat bujur wajib diisi!',
            'nama_bank.required' => 'Nama bank wajib diisi!',
            'nomor_rekening.required' => 'Nomor rekening wajib diisi!',
            'nomor_rekening.numeric' => 'Nomor rekening harus berupa angka!',
            'pemilik_nama_bank.required' => 'Nama pemilik rekening wajib diisi!',

            'logo.required' => 'Logo usaha wajib diisi!',
            'logo.image' => 'Logo usaha harus berupa foto!',
            'logo.mimes' => 'Logo usaha harus berbentuk PNG atau JPG!',
            'logo.max' => 'Logo usaha maksimal 2MB!',
        ]);

        if (User::where('email', $request->email)->exists()) {
            return back()->withInput()->with('error', 'Email User Sudah Terdaftar');
        }

        if (Rental::where('email', $request->email_usaha)->exists()) {
            return back()->withInput()->with('error', 'Email Rental Sudah Terdaftar');
        }

        $foto_profil = $request->file('foto_profil')->store('foto_diri', 'public');
        $foto_identitas = $request->file('foto_identitas')->store('foto_identitas', 'public');
        $logo = $request->file('logo')->store('logo', 'public');

        // Pastikan role id=3 (owner) tersedia agar tidak error foreign key
        Role::firstOrCreate(['id' => 3], ['nama_role' => 'owner']);

        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_tel' => $request->no_tel,
            'foto' => $foto_profil,
            'role_id' => 3,
        ]);

        $kodeRental = $this->generateKodeRental();

        $owner = Owner::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'jenis_identitas' => 'ktp',
            'no_tel' => $request->no_tel,
            'email' => $request->email,
            'foto_profil' => $foto_profil,
            'foto_identitas' => $foto_identitas,
            'alamat' => $request->alamat,
            'province' => $request->province,
            'regency' => $request->regency,
            'district' => $request->district,
            'village' => $request->village,
            'kode_pos' => $request->kode_pos,
        ]);

        Rental::create([
            'owner_id' => $owner->id,
            'kode_rental' => $kodeRental,
            'nama_usaha' => $request->nama_usaha,
            'alamat' => $request->alamat_usaha,
            'province' => $request->province,
            'district' => $request->district,
            'regency' => $request->regency,
            'village' => $request->village,
            'lintang' => $request->lintang,
            'bujur' => $request->bujur,
            'pembayaran_tertunda' => $request->pembayaran_tertunda ?? 0,
            'saldo' => $request->saldo ?? 0,
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'pemilik_akun_bank' => $request->pemilik_nama_bank,
            'email' => $request->email_usaha,
            'logo' => $logo,
            'tanggal_bergabung' => now()->toDateString(),
            'status' => 'non-aktif',
        ]);

        return redirect()->route('halaman.login')->with('success', 'data owner berhasil ditambah');
    }
}
