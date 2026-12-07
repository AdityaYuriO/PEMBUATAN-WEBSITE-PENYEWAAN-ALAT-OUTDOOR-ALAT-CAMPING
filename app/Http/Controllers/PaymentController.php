<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    // 1. Menampilkan daftar pembayaran masuk di sisi operator
    public function index()
    {
        // Ambil data pembayaran terbaru dari database
        $payments = Payment::latest()->get();
        return view('operator.pesanan-masuk.pesanan-masuk', compact('payments'));
    }

    // 2. Menampilkan halaman konfirmasi pembayaran operator
    public function konfirmasi($id)
    {
        $payment = Payment::findOrFail($id);
        
        // Generate kode transaksi otomatis jika belum ada (Format: RR-YYYYMMDD-XXXX)
        $kodeOtomatis = 'RR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4));

        return view('operator.pesanan-masuk.konfirmasi-pesanan', compact('payment', 'kodeOtomatis'));
    }

    // 3. Memproses persetujuan pembayaran & menyimpan kode transaksi
    public function prosesKonfirmasi(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        
        // Update status pembayaran menjadi lunas dan simpan kode transaksinya
        $payment->update([
            'status' => 'lunas',
            'transaction_code' => $request->input('transaction_code', 'RR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4))),
            'operator_notes' => $request->input('operator_notes', 'Pembayaran terverifikasi lunas oleh operator.'),
        ]);

        return redirect()->route('operator.pesanan.masuk')
            ->with('success', 'Pembayaran berhasil dikonfirmasi dan pesanan dipindahkan ke Penyewaan Aktif!');
    }

    // 4. Memproses penolakan pembayaran
    public function tolak($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->update([
            'status' => 'ditolak',
        ]);

        return redirect()->route('operator.pesanan.masuk')
            ->with('error', 'Pembayaran ditolak. Permintaan unggah ulang dikirim ke pelanggan.');
    }

    // 5. Menyimpan data pembayaran baru dari halaman pengunjung / checkout
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'payment_method' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('bukti_pembayaran', 'public');
        }

        // Simpan data pembayaran ke database dengan status awal 'pending'
        Payment::create([
            'transaction_code' => 'RR-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
            'customer_name' => $request->input('customer_name'),
            'amount' => $request->input('amount'),
            'payment_method' => $request->input('payment_method', 'QRIS'),
            'payment_proof' => $proofPath,
            'status' => 'pending',
            'operator_notes' => 'Menunggu verifikasi bukti bayar oleh operator.',
        ]);

        return redirect()->route('halaman.konfirmasi')
            ->with('success', 'Bukti pembayaran berhasil dikirim! Silakan tunggu konfirmasi admin.');
    }
    
}