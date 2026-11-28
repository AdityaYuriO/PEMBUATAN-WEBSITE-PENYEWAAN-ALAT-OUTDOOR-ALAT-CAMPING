<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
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
            'foto_identitas' => 'required|image|mimes:jpg,png|max:2048',
            'foto_diri' => "required|image|mimes:jpg,png|max:2048",
            'syarat1' => "required",
            'syarat2' => 'required',
            'syarat3' => 'required',
        ], [
            'foto_identitas.required' => "Foto Identitas Harus Di isi",
            'foto_identitas.image' => "Harus Berbentuk Foto",
            'foto_identitas.mimes' => "Foto Identitas Harus berbentuk PNG atau JPG",
            'foto_identitas.max' => "Foto Identitas maximal 2MB",

            'foto_diri.required' => "Foro Diri Harus Di isi",
            'foto_diri.image' => "Harus Berbentuk Foto",
            'foto_diri.mimes' => "Foto Diri harus berbentuk PNG atau JPG ",
            'foto_diri.max' => "Foto Diri Maximal 2MB",
        ]);

        if ( !$request->syarat1 || !$request->syarat2 || !$request->syarat3 ) {
            return back()->withInput()->with('error', 'Syarat Tidak Terpenuhi');
        }


        if($request->sandi1 !== $request->sandi2) {
            return back()->withInput()->with('error', 'Sandi Tidak Sama');
        }

        $emaill = User::where('email', $request->email);
            if ( $emaill == $request->email ) {
                return back()->withInput()->with('error', 'Email Sudah Terdaftar');
            }


        $user = User::create([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'password' => Hash::make($request->sandi1),
            'no_tel' => $request->no_tel,
            'foto' => $request->foto_diri,
            'role_id' => '1',
            'status' => 'aktif',
        ]);

        $foto_diri = $request->file('foto_diri')->store('foto_diri', 'public');
        $foto_identitas = $request->file('foto_identitas')->store('foto_identitas', 'public');

        Customer::create([
            'user_id' => $user->id,
            'nama_lengkap' => $request->nama_lengkap,
            'nama_panggilan' => $request->nama_panggilan,
            'tanggal_lahir' => $request->tanggal_lahir,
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
            'foto_identitas' => $foto_diri,
            'foto_diri' => $foto_identitas,
        ]);


    }
}
