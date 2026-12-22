<?php

namespace App\Http\Controllers;

use App\Models\OwnerLangganan;
use App\Models\PaketLangganan;
use App\Models\Payments;
use App\Models\PengaturanSistem;
use App\Models\Rental;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerLanggananController extends Controller
{
    public function __construct(private MidtransService $midtrans)
    {
    }

    /**
     * Halaman daftar paket & status langganan milik Owner saat ini.
     */
    public function index()
    {
        [$ownerId, $rental] = $this->resolveOwnerAndRental();

        // Otomatis ubah paket aktif yang tanggal berakhirnya sudah lewat menjadi 'expired'
        OwnerLangganan::where('rental_id', $rental->id)
            ->where('status', 'aktif')
            ->whereNotNull('berakhir')
            ->where('berakhir', '<', now())
            ->update(['status' => 'expired']);
        $pakets = PaketLangganan::orderBy('harga_bulanan')->get();

        $langgananAktif = OwnerLangganan::with('paket')
            ->where('rental_id', $rental->id)
            ->where('status', 'aktif')
            ->latest('berakhir')
            ->first();

        $riwayat = OwnerLangganan::with(['paket', 'latestPayment'])
            ->where('rental_id', $rental->id)
            ->latest()
            ->take(10)
            ->get();

        $paymentMode = PengaturanSistem::getValue('payment_mode', 'sandbox');
        $snapJsUrl   = $paymentMode === 'production'
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey   = config('services.midtrans.client_key');

        return view('owner.langganan.index', compact(
            'pakets',
            'langgananAktif',
            'riwayat',
            'rental',
            'snapJsUrl',
            'clientKey'
        ));
    }

    /**
     * Klik "Pilih Paket" -> buat tagihan `owner_langganan` + Snap Token Midtrans.
     */
    public function checkout(Request $request, PaketLangganan $paket)
    {
        $user = Auth::user();
        [$ownerId, $rental] = $this->resolveOwnerAndRental();

        $harga = (int) round((float) $paket->harga_bulanan);

        // Jika paket gratis (Rp 0), langsung aktifkan tanpa lewat Midtrans
        if ($harga <= 0) {
            $langganan = OwnerLangganan::create([
                'rental_id'          => $rental->id,
                'owner_id'           => $ownerId,
                'paket_langganan_id' => $paket->id,
                'status'             => 'menunggu_pembayaran',
            ]);

            $this->midtrans->aktifkanLangganan($langganan);

            return response()->json([
                'free'    => true,
                'message' => "Paket {$paket->name} berhasil diaktifkan!",
            ]);
        }

        // Cek apakah sudah ada tagihan pending yang belum kedaluwarsa untuk paket ini
        $existing = OwnerLangganan::with('latestPayment')
            ->where('rental_id', $rental->id)
            ->where('paket_langganan_id', $paket->id)
            ->where('status', 'menunggu_pembayaran')
            ->latest()
            ->first();

        if (
            $existing
            && $existing->latestPayment
            && $existing->latestPayment->transaction_status === 'pending'
            && $existing->latestPayment->snap_token
            && $existing->latestPayment->expired_at?->isFuture()
        ) {
            return response()->json([
                'free'       => false,
                'snap_token' => $existing->latestPayment->snap_token,
                'order_id'   => $existing->latestPayment->midtrans_order_id,
                'payment_id' => $existing->latestPayment->id,
            ]);
        }

        // Buat baris baru di `owner_langganan` (status menunggu_pembayaran)
        $langganan = OwnerLangganan::create([
            'rental_id'          => $rental->id,
            'owner_id'           => $ownerId,
            'paket_langganan_id' => $paket->id,
            'mulai'              => null,
            'berakhir'           => null,
            'status'             => 'menunggu_pembayaran',
        ]);

        // Buat pembayaran Midtrans lewat MidtransService
        $payment = $this->midtrans->createSnapPayment(
            payable: $langganan,
            userId: $user->id,
            grossAmount: $harga,
            customerDetails: [
                'first_name' => $user->name ?? 'Owner RimbaRent',
                'email'      => $user->email ?? 'owner@rimbarent.id',
            ],
            itemDetails: [
                [
                    'id'       => 'PAKET-' . $paket->id,
                    'price'    => $harga,
                    'quantity' => 1,
                    'name'     => 'Langganan ' . $paket->name . ' (30 Hari)',
                ],
            ],
            prefix: 'SUB'
        );

        return response()->json([
            'free'       => false,
            'snap_token' => $payment->snap_token,
            'order_id'   => $payment->midtrans_order_id,
            'payment_id' => $payment->id,
        ]);
    }

    /**
     * Sinkronisasi status pembayaran setelah popup Snap selesai (wajib untuk tes di localhost).
     */
    public function syncStatus(Payments $payment)
    {
        abort_if($payment->user_id !== Auth::id(), 403);

        try {
            $updated = $this->midtrans->syncStatus($payment);

            return response()->json([
                'ok'     => true,
                'status' => $updated->transaction_status,
                'paid'   => $updated->isPaid(),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok'      => false,
                'message' => 'Belum ada pembaruan status dari Midtrans: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Helper mengambil owner_id dan Rental milik user yang sedang login.
     * Sesuaikan baris di bawah ini dengan struktur relasi tabel `owners` & `rentals` kamu.
     */
    private function resolveOwnerAndRental(): array
    {
        $user = Auth::user();

        // Jika kamu memakai tabel `owners` terpisah (user -> owner -> rental):
        $owner   = $user->owner ?? null;
        $ownerId = $owner?->id ?? $user->id;

        $rental = Rental::where('owner_id', $ownerId)->firstOrFail();

        return [$ownerId, $rental];
    }
}
