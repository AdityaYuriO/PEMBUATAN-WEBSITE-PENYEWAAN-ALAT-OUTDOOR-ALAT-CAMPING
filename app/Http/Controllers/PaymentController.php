<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::latest()->get();
        return view('operator.pesanan-masuk.pesanan-masuk', compact('payments'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_penyewa'      => 'required|string|max:255',
            'no_wa'             => 'required|string|max:30',
            'nik_ktp'           => 'nullable|string|max:50',
            'tanggal_mulai'     => 'required|string',
            'jam_ambil'         => 'required|string',
            'tanggal_kembali'   => 'required|string',
            'durasi_hari'       => 'required|integer|min:1',
            'tujuan_pendakian'  => 'required|string|max:255',
            'bank_pengirim'     => 'required|string|max:100',
            'no_referensi'      => 'required|string|max:100',
            'bukti_pembayaran'  => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'total_harga'       => 'required|numeric',
            'detail_items'      => 'nullable|string',
        ], [
            'bukti_pembayaran.required' => 'Screenshot bukti transfer QRIS wajib diunggah!',
        ]);

        $pathKtp = $user->foto_ktp ?? $user->ktp ?? null;
        $nikKtp  = $request->nik_ktp ?: ($user->nik ?? $user->nik_ktp ?? null);

        $pathBukti = $request->file('bukti_pembayaran')->store('bukti-qris', 'public');

        $kodeBooking     = 'BKG-' . strtoupper(substr(uniqid(), -5));
        $transactionCode = 'TRX-' . strtoupper(substr(uniqid(), -6));

        Payment::create([
            'user_id'          => $user->id ?? null,
            'kode_booking'     => $kodeBooking,
            'transaction_code' => $transactionCode,
            'customer_name'    => $request->nama_penyewa,
            'amount'           => $request->total_harga, // Ditambahkan agar kolom amount terisi
            'nama_penyewa'     => $request->nama_penyewa,
            'no_wa'            => $request->no_wa,
            'nik_ktp'          => $nikKtp,
            'foto_ktp'         => $pathKtp,
            'tanggal_mulai'    => $request->tanggal_mulai,
            'jam_ambil'        => $request->jam_ambil,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'durasi_hari'      => $request->durasi_hari,
            'tujuan_pendakian' => $request->tujuan_pendakian,
            'bank_pengirim'    => $request->bank_pengirim,
            'no_referensi'     => $request->no_referensi,
            'bukti_pembayaran' => $pathBukti,
            'total_harga'      => $request->total_harga,
            'detail_items'     => $request->detail_items,
            'status'           => 'Pending',
        ]);

        return redirect()->route('halaman.konfirmasi')->with('success', 'Bukti pembayaran berhasil dikirim!');
    }

    public function konfirmasi($id)
    {
        $payment = Payment::findOrFail($id);
        $items = json_decode($payment->detail_items, true) ?? [];

        return view('operator.pesanan-masuk.konfirmasi-pesanan', compact('payment', 'items'));
    }

    public function prosesKonfirmasi($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status'      => 'Lunas',
            'verified_by' => Auth::user()->name ?? 'Operator',
        ]);

        return redirect()->route('operator.pesanan.masuk')
            ->with('success', "Pesanan #{$payment->kode_booking} berhasil diverifikasi Lunas & Siap Diambil!");
    }

    public function tolak(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status'       => 'Ditolak',
            'alasan_tolak' => $request->alasan_tolak ?? 'Bukti transfer / identitas KTP tidak valid.',
        ]);

        return redirect()->route('operator.pesanan.masuk')
            ->with('success', "Pesanan #{$payment->kode_booking} telah ditolak.");
    }
}