<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class profilController extends Controller
{
    public function index() {
        $user = Auth::user();
        $customer = $user->customer;
        return view('pengunjung.profil.data', compact('user', 'customer'));
    }

    public function profil(Request $request) {
        $request->validate([
            'nama_lengkap' => 'required',
            'nama_panggilan' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'no_tel' => 'required',
            'golda' => 'required',
            'email' => 'required',
            'province' => 'required',
            'regency' => 'required',
            'district' => 'required',
            'village' => 'required',
            'kode_pos' => 'required',
            'alamat' => 'required',
            'nama_kontak_darurat' => 'required',
            'hub_kontak_darurat' => 'required',
            'no_tel_kontak_darurat' => 'required',
            'identitas' => 'required',
            'foto_identitas' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'foto_diri' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'nomor_identitas' => 'required',
        ]);

        $user = Auth::user();
        $customer = $user->customer;

        $foto_diri = $customer->foto_diri;
        if ($request->hasFile('foto_diri')) {
            if ($foto_diri) Storage::disk('public')->delete($foto_diri);
            $foto_diri = $request->file('foto_diri')->store('foto_diri', 'public');
        }

        $foto_identitas = $customer->foto_identitas;
        if ($request->hasFile('foto_identitas')) {
            if ($foto_identitas) Storage::disk('public')->delete($foto_identitas);
            $foto_identitas = $request->file('foto_identitas')->store('foto_identitas', 'public');
        }

        $user->update([
            'name' => $request->nama_lengkap,
            'email' => $request->email,
            'no_tel' => $request->no_tel,
            'foto' => $foto_diri,
        ]);

        $customer->update([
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
            'alamat' => $request->alamat,
            'kode_pos' => $request->kode_pos,
            'nama_kontak_darurat' => $request->nama_kontak_darurat,
            'hub_kontak_darurat' => $request->hub_kontak_darurat,
            'no_tel_kontak_darurat' => $request->no_tel_kontak_darurat,
            'identitas' => $request->identitas,
            'foto_identitas' => $foto_identitas,
            'nomor_identitas' => $request->nomor_identitas,
            'foto_diri' => $foto_diri,
        ]);

        return redirect()->route('profil.datadiri')->with('success', 'Prodil Berhasil di Perbarui');
    }

    public function halamanSandi() {
        $user = Auth::user();
        return view('pengunjung.profil.sandi', compact('user'));
    }

    public function storeSandi(Request $request) {
        $request->validate([
            'password1' => 'required',
            'password2' => 'required',
            'password3' => 'required',
        ]);

        $pw1 = $request->password1;
        $pw2 = $request->password2;
        $pw3 = $request->password3;


        $user = Auth::user();
        if (!Hash::check($pw1 , $user->password)) {
            return back()->with('error', 'Password lama salah');
        }

        if ($pw2 !== $pw3) {
            return back()->with('error', 'konfirmasi password tidak sama');
        }

        $user->update([
            'password' => Hash::make($request->password2),
        ]);
        return back()->with('success', 'Password berhasil di ubah');
    }

    public function bantuan() {
        $user = Auth::user();
        return view('pengunjung.profil.bantuan', compact('user'));
    }

    public function logout( Request $request ) {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('halaman.pengunjung')->with('success', 'berhasil logout!');
    }


}
