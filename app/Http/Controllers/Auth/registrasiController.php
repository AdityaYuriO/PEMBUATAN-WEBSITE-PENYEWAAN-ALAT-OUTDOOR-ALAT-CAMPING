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
            'role_id' => '1',
            'status' => 'aktif',
        ]);

        // 4. Simpan ke tabel customers (posisi foto_identitas & foto_diri sudah dibenarkan)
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

    private function generateKodeOwner()
    {
        $ownerTerakhir = Owner::orderBy('id', 'desc')->first();

        $nomor = $ownerTerakhir
            ? (int) substr($ownerTerakhir->kode_owner, 4) + 1
            : 1;

        return 'OWN-' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    public function registrasiOwner(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required',
            'tempat_lahir' => 'required',
            'password' => 'required|min:8',
            'password2' => 'required|min:8',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'no_tel' => 'required|numeric',
            'email' => 'required|email',
            'foto_profil' => 'required|image|mimes:png,jpg|max:2048',
            'foto_identitas' => 'required|image|mimes:png,jpg|max:2048',
            'alamat' => 'required',
            'province' => "required",
            'regency' => "required",
            'district' => 'required',
            'village' => "required",
            'kode_pos' => 'required',
            'nama_usaha' => 'required',
            'alamat_usaha' => 'required',
            'no_tel_usaha' => 'required',
            'email_usaha' => 'required|email',
            'logo' => 'required|image|mimes:png,jpg|max:2048',
        ],
        [
            'password.min' => "password minimal 8 digit ya",

            'foto_profil.required' => "Foto Profil harus di Isi!",
            'foto_profil.image' => "Foto Profil harus Berupa Foto",
            'foto_profil.mimes' => "Foto Profil harus dalam bentuk PNG atau JPG",
            'foto_profil.max' => "Foto Profil Maximal 2MB",

            'foto_identitas.required' => "Foto Identitas harus di Isi!!",
            'foto_identitas.image' => "Foto Identitas harus berupa Foto",
            'foto_identitas.mimes' => "Foto Identitas harus dalam bentuk PNG dan JPG",
            'foto_identitas.max' => "Foto Identitas Maximal 2MB",
        ]);

        $email = User::where('email', $request->email)->exists();
        if ($email) {
            return back()->with('error', 'Email User Sudah Terdaftar');
        }

        $emailRental = Rental::where('email', $request->email_usaha)->exists();
        if ($emailRental) {
            return back()->with('error', 'Email Rental Sudah Terdaftar');
        }

        if ($request->password !== $request->password2) {
            return back()->with('error', 'Sandi Tidak Selaras');
        }

        $foto_profil = $request->file('foto_profil')->store('foto_diri', 'public');
        $foto_identitas = $request->file('foto_identitas')->store('foto_identitas', 'public');
        $logo = $request->file('logo')->store('logo', 'public');

        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_tel' => $request->no_tel,
            'foto' => $foto_profil,
            'role_id' => '3',
            'status' => 'aktif',
        ]);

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
            'kode_rental' => $request->kode_rental,
            'nama_usaha' => $request->nama_usaha,
            'alamat' => $request->alamat_usaha,
            'province' => $request->province,
            'district' => $request->district,
            'regency' => $request->regency,
            'village' => $request->village,
            'lintang' => $request->lintang,
            'bujur' => $request->bujur,
            'status' => $request->status,
            'pembayaran_tertunda' => $request->pembayaran_tertunda,
            'saldo' => $request->saldo,
            'nama_bank' => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'pemilik_akun_bank' => $request->pemilik_nama_bank,
            'email' => $request->email_usaha,
            'logo' => $logo,
            'tanggal_bergabung' => now()->toDateString(),
        ]);

        return redirect()->route('halaman.login')->with('success', 'data owner berhasil ditambah');


    }
}
