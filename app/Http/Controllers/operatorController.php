<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class operatorController extends Controller
{
    public function index()
    {
        return view('operator.index');
    }

    public function pesananMasuk()
    {
        return view('operator.pesanan-masuk');
    }

    public function konfirmasiPesanan($kode = 'RR-2026-081')
    {
        return view('operator.konfirmasi-pesanan', ['kode' => $kode]);
    }

    public function penyewaanAktif()
    {
        return view('operator.penyewaan-aktif');
    }

    public function detailPenyewaan($kode = 'RR-2026-072')
    {
        return view('operator.detail-penyewaan', ['kode' => $kode]);
    }

    public function pengembalian()
    {
        return view('operator.pengembalian');
    }

    public function detailPengembalian($kode = 'RR-2026-071')
    {
        return view('operator.detail-pengembalian', ['kode' => $kode]);
    }

    public function dataPelanggan()
    {
        return view('operator.data-pelanggan');
    }

    public function stokKetersediaan()
    {
        return view('operator.stok-ketersediaan');
    }

    public function tambahUnitAlat()
    {
        return view('operator.tambah-unit-alat');
    }

    public function servisKondisi()
    {
        return view('operator.servis-kondisi');
    }

    public function catatServisBaru()
    {
        return view('operator.catat-servis');
    }

    public function riwayatTransaksi()
    {
        return view('operator.riwayat-transaksi');
    }

    public function detailTransaksi($kode = 'RR-2026-067')
    {
        return view('operator.detail-transaksi', ['kode' => $kode]);
    }

    public function jadwalLengkap()
    {
        return view('operator.jadwal-lengkap');
    }
}