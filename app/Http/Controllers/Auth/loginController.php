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

        if (strtolower(trim((string) $user->status)) === 'blokir') {
            $owner = Owner::where('user_id', $user->id)->first();
            $rental = $owner ? Rental::where('owner_id', $owner->id)->first() : null;

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->with('blocked_popup', [
                'judul'  => 'Akun Anda Diblokir',
                'pesan'  => 'Akses login untuk akun ' . $user->email . ' telah dibekukan oleh Super Admin.',
                'alasan' => $rental?->alasan ?? 'Pelanggaran ketentuan layanan atau peninjauan keamanan akun.',
            ]);
        }

        switch ($user->role_id) {
            case '1':
                return redirect()->route('halaman.pengunjung')->with('success', 'Berhasil Login!');

            case '2':
                return redirect()->route('halaman.operator')->with('success', 'Berhasil Login Ke Halaman Operator');

            case '3':
                $owner = Owner::where('user_id', $user->id)->first();
                $rental = $owner ? Rental::where('owner_id', $owner->id)->first() : null;

                if ($rental && $rental->status !== 'ACC (Aktif)') {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if (in_array($rental->status, ['Diblokir', 'Ditolak'])) {
                        return back()->with('blocked_popup', [
                            'judul'  => $rental->status === 'Diblokir' ? 'Mitra Rental Diblokir' : 'Pendaftaran Mitra Ditolak',
                            'pesan'  => "Usaha rental '{$rental->nama_usaha}' saat ini berstatus {$rental->status}.",
                            'alasan' => $rental->alasan ?? 'Dokumen atau syarat operasional belum memenuhi ketentuan.',
                        ]);
                    }

                    return back()->with(
                        'error',
                        "Akun Mitra '{$rental->nama_usaha}' masih berstatus Pending. Silakan tunggu persetujuan (ACC) Super Admin."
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