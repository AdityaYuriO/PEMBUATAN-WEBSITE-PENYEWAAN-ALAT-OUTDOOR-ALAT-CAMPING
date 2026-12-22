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
        $credentials =$request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withInput($request->only('email'))
                ->with('error', 'Email atau Password salah.');
        }

        $request->session()->regenerate();$user = Auth::user();

        switch ((int) $user->role_id) {
            case 1:
                return redirect()
                    ->route('halaman.pengunjung')
                    ->with('success', 'Berhasil Login!');

            case 2:
                return redirect()
                    ->route('halaman.operator')
                    ->with('success', 'Berhasil Login ke Halaman Operator.');

            case 3:
                $owner = Owner::where('user_id',$user->id)->first();

                if (!$owner) {
                    return $this->logoutWithError($request,
                        'Data profil owner tidak ditemukan untuk akun ini.'
                    );
                }

                $rentals = Rental::where('owner_id',$owner->id)->get();

                if ($rentals->isEmpty()) {
                    return $this->logoutWithError($request,
                        'Data usaha rental belum terdaftar untuk akun owner ini.'
                    );
                }

                $statuses =$rentals->map(
                    fn ($r) => strtolower(trim((string)$r->status))
                );

                if ($statuses->contains('aktif')) {
                    return redirect()
                        ->route('halaman.owner')
                        ->with('success', 'Berhasil Login ke Halaman Owner.');
                }

                if ($statuses->contains('non-aktif')) {
                    return $this->logoutWithError($request,
                        'Akun mitra kamu masih menunggu verifikasi (ACC) dari Super Admin.'
                    );
                }

                if ($statuses->every(fn ($s) =>$s === 'banned')) {
                    return $this->logoutWithError($request,
                        'Akun mitra kamu telah diblokir oleh Super Admin.'
                    );
                }

                return $this->logoutWithError($request,
                    'Status akun mitra tidak valid atau belum aktif.'
                );

            case 4:
                return redirect()
                    ->route('halaman.super.admin')
                    ->with('success', 'Berhasil Login ke Halaman Super Admin.');

            default:
                return $this->logoutWithError($request, 'Role tidak ditemukan.');
        }
    }

    private function logoutWithError(Request $request, string$message)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return back()
            ->withInput($request->only('email'))
            ->with('error', $message);
    }
}
