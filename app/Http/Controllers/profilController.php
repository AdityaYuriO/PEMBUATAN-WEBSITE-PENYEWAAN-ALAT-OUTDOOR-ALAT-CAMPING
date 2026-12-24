<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Customer;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Owner;


class profilController extends Controller
{
    public function updateProfilOwner(Request $request)
    {
        $user  = Auth::user();
        $owner = Owner::where('user_id', $user->id)->first();
        $isNew = !$owner;

        $request->validate([
            'nama_lengkap'     => 'required|string|max:255',
            'tempat_lahir'     => 'required|string|max:255',
            'tanggal_lahir'    => 'required|date',
            'jenis_kelamin'    => 'required|in:L,P',
            'jenis_identitas'  => 'required|string|max:50',
            'no_tel'           => 'required|string|max:20',
            'email'            => 'required|email|max:255|unique:users,email,' . $user->id,
            'foto_profil'      => ($isNew ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_identitas'   => ($isNew ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:2048',
            'foto_background'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'hapus_background' => 'nullable|in:0,1',
            'alamat'           => 'required|string',
            'province'         => 'required|string|max:100',
            'regency'          => 'required|string|max:100',
            'district'         => 'required|string|max:100',
            'village'          => 'required|string|max:100',
            'kode_pos'         => 'required|string|max:10',
            'catatan'          => 'nullable|string',
        ]);

        $fotoProfil = $owner?->foto_profil;
        if ($request->hasFile('foto_profil')) {
            if ($fotoProfil) {
                Storage::disk('public')->delete($fotoProfil);
            }
            $fotoProfil = $request->file('foto_profil')->store('owner/profil', 'public');
        }

        $fotoIdentitas = $owner?->foto_identitas;
        if ($request->hasFile('foto_identitas')) {
            if ($fotoIdentitas) {
                Storage::disk('public')->delete($fotoIdentitas);
            }
            $fotoIdentitas = $request->file('foto_identitas')->store('owner/identitas', 'public');
        }

        $bgDir    = 'owner/background';
        $bgPrefix = 'bg_' . $user->id . '.';

        $hapusBgLama = function () use ($bgDir, $bgPrefix) {
            if (!Storage::disk('public')->exists($bgDir)) {
                return;
            }
            foreach (Storage::disk('public')->files($bgDir) as $file) {
                if (str_starts_with(basename($file), $bgPrefix)) {
                    Storage::disk('public')->delete($file);
                }
            }
        };

        if ($request->input('hapus_background') === '1') {
            $hapusBgLama();
        }

        if ($request->hasFile('foto_background')) {
            $hapusBgLama();
            $ext = strtolower(
                $request->file('foto_background')->extension()
                    ?: $request->file('foto_background')->getClientOriginalExtension()
            );
            $request->file('foto_background')->storeAs($bgDir, $bgPrefix . $ext, 'public');
        }

        $user->update([
            'name'   => $request->nama_lengkap,
            'email'  => $request->email,
            'no_tel' => $request->no_tel,
            'foto'   => $fotoProfil,
        ]);

        Owner::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama_lengkap'    => $request->nama_lengkap,
                'tempat_lahir'    => $request->tempat_lahir,
                'tanggal_lahir'   => $request->tanggal_lahir,
                'jenis_kelamin'   => $request->jenis_kelamin,
                'jenis_identitas' => $request->jenis_identitas,
                'no_tel'          => $request->no_tel,
                'email'           => $request->email,
                'foto_profil'     => $fotoProfil,
                'foto_identitas'  => $fotoIdentitas,
                'alamat'          => $request->alamat,
                'province'        => $request->province,
                'regency'         => $request->regency,
                'district'        => $request->district,
                'village'         => $request->village,
                'kode_pos'        => $request->kode_pos,
                'catatan'         => $request->catatan,
            ]
        );

        return back()->with('success', 'Profil pengelola berhasil diperbarui.');
    }

    public function updatePasswordOwner(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|string|min:8',
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
        ]);

        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }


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
