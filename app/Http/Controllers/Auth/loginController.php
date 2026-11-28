<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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
                return redirect()->route('halaman.customer')->with('success', 'Berhasil Login Ke Halaman Customer');
            break;

            case '2' :
                return redirect()->route('halaman.operator')->with('success', 'Berhasil Login Ke Halaman Operator');
            break;

            case '3' :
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
