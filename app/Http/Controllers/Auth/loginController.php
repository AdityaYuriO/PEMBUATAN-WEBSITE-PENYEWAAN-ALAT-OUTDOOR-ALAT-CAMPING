<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class loginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return back()->with('error', 'Email atau Password Salah');
        }

        $user = Auth::user();

        switch ($user->role_id) {
            case '1':
                return redirect()->route('halaman.pengunjung')->with('success', 'Berhasil Login!');

            case '2':
                return redirect()->route('halaman.operator')->with('success', 'Berhasil Login Ke Halaman Operator');

            case '3':
                // Cek status persetujuan (ACC) usaha mitra oleh Super Admin
                $owner = Owner::where('user_id', $user->id)->first();
                $rental = $owner ? Rental::where('owner_id', $owner->id)->first() : null;

                if ($rental && $rental->status !== 'ACC (Aktif)') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    $pesanAlasan = $rental->alasan ? " (Alasan: {$rental->alasan})" : '';

                    return back()->with(
                        'error',
                        "Akun Mitra '{$rental->nama_usaha}' berstatus {$rental->status}{$pesanAlasan}. Silakan tunggu persetujuan (ACC) Super Admin."
                    );
                }

                return redirect()->route('halaman.owner')->with('success', 'Berhasil Login Ke Halaman Owner');

            case '4':
                return redirect()->route('halaman.super.admin')->with('success', 'Berhasil Login Ke Halaman Super Admin');

            default:
                Auth::logout();
                return back()->with('error', 'Role tidak di Temukan');
        }
    }
}