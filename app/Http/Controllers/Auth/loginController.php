<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Owner;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class loginController extends Controller
{
    public function index() {
        return view('auth.login');
    }

    public function login( Request $request ) {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (!Auth::attempt($request->only('email','password'))) {
            return back()->with('error', 'Email atau Password Salah');
        }

        $user = Auth::user();

        switch($user->role_id) {
            case '1' :
                return redirect()->route('halaman.pengunjung')->with('success', 'Berhasil Login!');
            break;

            case '2' :
                return redirect()->route('halaman.operator')->with('success', 'Berhasil Login Ke Halaman Operator');
            break;

            case '3' :
                $owner = Owner::where('user_id', $user->id)->first();
                $rental = $owner ? Rental::where('owner_id', $owner->id)->first() : null;

                if (!$rental || $rental->status === 'non-aktif') {
                    Auth::logout();
                    return back()->with('error', 'Akun mitra kamu masih menunggu verifikasi (ACC) dari Super Admin.');
                }

                if ($rental->status === 'banned') {
                    Auth::logout();
                    return back()->with('error', 'Akun mitra kamu telah diblokir oleh Super Admin.');
                }

                return redirect()->route('halaman.owner')->with('success', 'Berhasil Login Ke Halaman Owner');
            break;

            case '4' :
                return redirect()->route('halaman.super.admin')->with('success', 'Berhasil Login Ke Halaman Super Admin');
            break;
            default :
                return back()->with('error', 'Role tidak di Temukan');
            break;
        }
    }
}
