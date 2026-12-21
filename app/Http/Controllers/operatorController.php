<?php

namespace App\Http\Controllers;

use App\Models\Operator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class operatorController extends Controller
{
    private function resolveOperator(): Operator|RedirectResponse
    {
        if (!Auth::check()) {
            return redirect()->route('halaman.login');
        }

        abort_if(strtolower((string) Auth::user()->role) !== 'operator', 403, 'Akses khusus akun operator.');

        $operator = Operator::with('rental')
            ->where('user_id', Auth::id())
            ->first();

        abort_if(!$operator, 403, 'Profil operator belum terhubung dengan akun ini.');

        return $operator;
    }

    public function index()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.index', compact('operator'));
    }

    public function penyewaanAktif()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.penyewaan-aktif', compact('operator'));
    }

    public function detailPenyewaan($kode = null)
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.detail-penyewaan', compact('operator', 'kode'));
    }

    public function pengembalian()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.pengembalian', compact('operator'));
    }

    public function detailPengembalian($kode = null)
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.detail-pengembalian', compact('operator', 'kode'));
    }

    public function dataPelanggan()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.data-pelanggan', compact('operator'));
    }

    public function stokKetersediaan()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.stok-ketersediaan', compact('operator'));
    }

    public function tambahUnitAlat()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.tambah-unit', compact('operator'));
    }

    public function servisKondisi()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.servis-kondisi', compact('operator'));
    }

    public function catatServisBaru()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.catat-servis', compact('operator'));
    }

    public function riwayatTransaksi()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.riwayat-transaksi', compact('operator'));
    }

    public function detailTransaksi($kode = null)
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.detail-transaksi', compact('operator', 'kode'));
    }

    public function jadwalLengkap()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.jadwal-lengkap', compact('operator'));
    }

    public function tambahPaket()
    {
        $operator = $this->resolveOperator();
        if ($operator instanceof RedirectResponse) {
            return $operator;
        }

        return view('operator.tambah-paket', compact('operator'));
    }
}
