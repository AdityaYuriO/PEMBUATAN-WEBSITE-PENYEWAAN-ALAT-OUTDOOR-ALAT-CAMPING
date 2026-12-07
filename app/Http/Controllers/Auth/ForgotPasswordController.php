<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;

class ForgotPasswordController extends Controller
{
    // 1. Menampilkan halaman form lupa sandi (view tanpa navbar)
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password'); // Pastikan file blade ada di resources/views/auth/forgot-password.blade.php
    }

    // 2. Memproses pengiriman link/token ke email user
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with(['status' => __($status)])
                    : back()->withErrors(['email' => __($status)]);
    }

    // 3. Menampilkan form input sandi baru setelah klik link dari email
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(['token' => $token, 'email' => $request->email]);
    }

    // 4. Menyimpan kata sandi baru ke database
    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();


        return $status == Password::PASSWORD_RESET
                    ? redirect()->route('halaman.login')->with('status', __($status))
                    : back()->withErrors(['email' => [__($status)]]);
    }
}
