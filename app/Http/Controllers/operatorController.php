<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class operatorController extends Controller
{
    public function index()
    {
        return view('operator.dashboard.index');
    }

public function pesananMasuk()
    {
        // Ambil data pembayaran dari database
        $payments = Payment::latest()->get();
        
        return view('operator.pesanan-masuk.pesanan-masuk', compact('payments'));
    }

    public function konfirmasiPesanan($kode = 'RR-2026-081')
    {
        return view('operator.pesanan-masuk.konfirmasi-pesanan', ['kode' => $kode]);
    }

    public function penyewaanAktif()
    {
        return view('operator.penyewaan-aktif.penyewaan-aktif');
    }

    public function detailPenyewaan($kode = 'RR-2026-072')
    {
        return view('operator.penyewaan-aktif.detail-penyewaan', ['kode' => $kode]);
    }

    public function pengembalian()
    {
        return view('operator.pengembalian.pengembalian');
    }

    public function detailPengembalian($kode = 'RR-2026-071')
    {
        return view('operator.pengembalian.detail-pengembalian', ['kode' => $kode]);
    }

    public function dataPelanggan()
    {
        return view('operator.dashboard.data-pelanggan');
    }

    public function stokKetersediaan()
    {
        return view('operator.stok-ketersediaan.stok-ketersediaan');
    }

    public function tambahUnitAlat()
    {
        return view('operator.stok-ketersediaan.tambah-unit-alat');
    }

    public function servisKondisi()
    {
        return view('operator.servis-kondisi.servis-kondisi');
    }

    public function catatServisBaru()
    {
        return view('operator.servis-kondisi.catat-servis');
    }

    public function riwayatTransaksi()
    {
        return view('operator.riwayat-transaksi.riwayat-transaksi');
    }

    public function detailTransaksi($kode = 'RR-2026-067')
    {
        return view('operator.riwayat-transaksi.detail-transaksi', ['kode' => $kode]);
    }

    public function jadwalLengkap()
    {
        return view('operator.dashboard.jadwal-lengkap');
    }
    public function tambahPaket()
    {
        return view('operator.stok-ketersediaan.tambah-paket');
    }
    public function prosesKonfirmasiPesanan(Request $request, $id)
    {
        // Generate kode unik otomatis, contoh: RR-20261202-A892
        $kodeOtomatis = 'RR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        // Di sini nantinya Anda bisa menyimpan ke database:
        // $pesanan = Pesanan::findOrFail($id);
        // $pesanan->status = 'Terkonfirmasi';
        // $pesanan->kode_transaksi = $kodeOtomatis;
        // $pesanan->save();

        return redirect()->route('operator.pesanan.masuk')
            ->with('success', 'Pesanan berhasil dikonfirmasi! Kode Transaksi Otomatis: ' . $kodeOtomatis);
    }
}   