<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // READ: Tampilkan daftar transaksi yang sudah Lunas untuk dicek pengembaliannya
    public function index(Request $request)
    {
        $query = Payment::whereIn('status', ['Lunas', 'lunas', 'Disetujui', 'disetujui', 'Selesai', 'selesai'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_booking', 'like', "%{$search}%")
                  ->orWhere('nama_penyewa', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $pengembalians = $query->get();

        return view('operator.pengembalian.pengembalian', compact('pengembalians'));
    }

    // CREATE / UPDATE: Proses Cek Fisik, Terima Alat & Input Denda
    public function proses(Request $request, $id)
    {
        $request->validate([
            'kondisi_alat'         => 'required|string|max:100',
            'denda'                => 'nullable|numeric|min:0',
            'jenis_denda'          => 'nullable|string|max:100',
            'catatan_pengembalian' => 'nullable|string|max:500',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update([
            'status_pengembalian'  => 'Selesai',
            'kondisi_alat'         => $request->kondisi_alat,
            'denda'                => $request->denda ?? 0,
            'jenis_denda'          => $request->denda > 0 ? ($request->jenis_denda ?? 'Denda Keterlambatan / Kerusakan') : null,
            'catatan_pengembalian' => $request->catatan_pengembalian,
            'waktu_dikembalikan'   => now(),
        ]);

        return redirect()->route('operator.pengembalian')
            ->with('success', "Pengembalian alat #{$payment->kode_booking} berhasil diproses & selesai dicek!");
    }

    // DELETE / RESET: Batalkan status selesai kembali ke antrean cek fisik jika salah input
    public function reset($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status_pengembalian'  => 'Menunggu Cek Fisik',
            'kondisi_alat'         => null,
            'denda'                => 0,
            'jenis_denda'          => null,
            'catatan_pengembalian' => null,
            'waktu_dikembalikan'   => null,
        ]);

        return redirect()->route('operator.pengembalian')
            ->with('success', "Status pengembalian #{$payment->kode_booking} dikembalikan ke antrean cek fisik.");
    }
}