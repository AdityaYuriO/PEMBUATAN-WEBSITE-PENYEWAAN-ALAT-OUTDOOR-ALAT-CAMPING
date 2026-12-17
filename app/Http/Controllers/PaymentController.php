<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Payments;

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
            'bukti_pembayaran'  => 'required|image|mimes:jpg,jpeg,png,webp|dimensions:min_width=250,min_height=350|max:2048',
            'total_harga'       => 'required|numeric|min:0',
            'detail_items'      => 'nullable|string',
        ], [
            'bukti_pembayaran.image'      => 'Bukti pembayaran harus berupa file gambar (JPG/PNG).',
            'bukti_pembayaran.dimensions' => 'Resolusi screenshot bukti pembayaran terlalu kecil atau tidak valid.',
        ]);

        $pathBukti = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $pathBukti = $request->file('bukti_pembayaran')->store('bukti-qris', 'public');
        }

        $kodeBooking = 'BKG-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $payment = Payment::create([
            'user_id'          => $user->id,
            'kode_booking'     => $kodeBooking,
            'transaction_code' => $kodeBooking,
            'customer_name'    => $request->nama_penyewa,
            'amount'           => $request->total_harga,
            'nama_penyewa'     => $request->nama_penyewa,
            'no_wa'            => $request->no_wa,
            'nik_ktp'          => $request->nik_ktp ?? ($user->nik ?? '-'),
            'foto_ktp'         => $user->foto_identitas ?? null,
            'tanggal_mulai'    => $request->tanggal_mulai,
            'jam_ambil'        => $request->jam_ambil,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'durasi_hari'      => $request->durasi_hari,
            'tujuan_pendakian' => $request->tujuan_pendakian,
            'bank_pengirim'    => $request->bank_pengirim,
            'no_referensi'     => $request->no_referensi,
            'bukti_pembayaran' => $pathBukti,
            'payment_method'   => 'QRIS',
            'payment_proof'    => $pathBukti,
            'total_harga'      => $request->total_harga,
            'detail_items'     => $request->detail_items,
            'status'           => 'Pending',
        ]);

        return redirect()->route('halaman.konfirmasi', ['id' => $payment->id])
            ->with('success', 'Pembayaran berhasil dikirim! Menunggu verifikasi operator.');
    }

    public function halamanKonfirmasiPengunjung(Request $request)
    {
        if ($request->filled('id')) {
            $payment = Payment::find($request->id);
        } else {
            $payment = Auth::check()
                ? Payment::where('user_id', Auth::id())->latest()->first()
                : Payment::latest()->first();
        }

        return view('pengunjung.konfirmasi', compact('payment'));
    }

    public function editPengunjung($id)
    {
        $payment = Payment::findOrFail($id);

        if (!in_array(strtolower($payment->status), ['pending', 'ditolak'])) {
            return redirect()->route('halaman.konfirmasi', ['id' => $payment->id])
                ->with('error', 'Pesanan yang sudah disetujui tidak dapat diubah lagi.');
        }

        return view('pengunjung.edit-pembayaran', compact('payment'));
    }

    public function updatePengunjung(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $request->validate([
            'nama_penyewa'     => 'required|string|max:255',
            'no_wa'            => 'required|string|max:30',
            'nik_ktp'          => 'nullable|string|max:50',
            'tanggal_mulai'    => 'required|string',
            'jam_ambil'        => 'required|string',
            'tanggal_kembali'  => 'required|string',
            'tujuan_pendakian' => 'required|string|max:255',
            'bank_pengirim'    => 'required|string|max:100',
            'no_referensi'     => 'required|string|max:100',
            'bukti_pembayaran' => 'nullable|image|mimes:jpg,jpeg,png,webp|dimensions:min_width=250,min_height=350|max:2048',
        ], [
            'bukti_pembayaran.image'      => 'Bukti pembayaran harus berupa file gambar (JPG/PNG).',
            'bukti_pembayaran.dimensions' => 'Resolusi screenshot bukti pembayaran terlalu kecil atau tidak valid.',
        ]);

        $pathBukti = $payment->bukti_pembayaran ?? $payment->payment_proof;
        if ($request->hasFile('bukti_pembayaran')) {
            $pathBukti = $request->file('bukti_pembayaran')->store('bukti-qris', 'public');
        }

        $payment->update([
            'customer_name'    => $request->nama_penyewa,
            'nama_penyewa'     => $request->nama_penyewa,
            'no_wa'            => $request->no_wa,
            'nik_ktp'          => $request->nik_ktp ?? $payment->nik_ktp,
            'tanggal_mulai'    => $request->tanggal_mulai,
            'jam_ambil'        => $request->jam_ambil,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'tujuan_pendakian' => $request->tujuan_pendakian,
            'bank_pengirim'    => $request->bank_pengirim,
            'no_referensi'     => $request->no_referensi,
            'bukti_pembayaran' => $pathBukti,
            'payment_proof'    => $pathBukti,
            'status'           => 'Pending',
            'alasan_tolak'     => null,
        ]);

        return redirect()->route('halaman.konfirmasi', ['id' => $payment->id])
            ->with('success', 'Perbaikan data & foto bukti berhasil dikirim! Menunggu konfirmasi ulang dari operator.');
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
            ->with('success', "Pesanan #{$payment->kode_booking} berhasil diverifikasi LUNAS!");
    }

    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan_tolak' => 'required|string|max:500',
        ], [
            'alasan_tolak.required' => 'Alasan penolakan wajib diisi agar penyewa mengetahui penyebabnya.',
        ]);

        $payment = Payment::findOrFail($id);
        $payment->update([
            'status'       => 'Ditolak',
            'alasan_tolak' => $request->alasan_tolak,
            'verified_by'  => Auth::user()->name ?? 'Operator',
        ]);

        return redirect()->route('operator.pesanan.masuk')
            ->with('success', "Pesanan #{$payment->kode_booking} telah ditolak beserta alasannya.");
    }
}
