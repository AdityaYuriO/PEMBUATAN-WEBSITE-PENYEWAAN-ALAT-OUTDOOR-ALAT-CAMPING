<?php

namespace App\Services;

use App\Models\OwnerLangganan;
use App\Models\Payments;
use App\Models\PengaturanSistem;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    /**
     * Terapkan konfigurasi Midtrans otomatis dari PengaturanSistem + config/services.php.
     */
    public function configure(): void
    {
        $mode = PengaturanSistem::getValue('payment_mode', 'sandbox');

        Config::$serverKey    = (string) config('services.midtrans.server_key');
        Config::$isProduction = ($mode === 'production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    /**
     * Ambil daftar kode metode pembayaran yang aktif di PengaturanSistem,
     * lalu mapping ke kode resmi Midtrans Snap.
     */
    public function enabledPayments(): array
    {
        $aktif = (array) PengaturanSistem::getValue('metode_pembayaran_aktif', ['qris']);

        $map = [
            'qris'       => 'other_qris',
            'bca_va'     => 'bca_va',
            'bri_va'     => 'bri_va',
            'mandiri_va' => 'echannel',
            'bni_va'     => 'bni_va',
            'gopay'      => 'gopay',
            'ovo'        => 'ovo',
            'dana'       => 'dana',
        ];

        $mapped = collect($aktif)
            ->map(fn ($kode) => $map[$kode] ?? null)
            ->filter()
            ->values()
            ->all();

        return !empty($mapped) ? $mapped : ['other_qris'];
    }

    /**
     * Buat Snap Token & simpan record baru ke tabel `payments` lewat relasi polymorphic.
     */
    public function createSnapPayment(
        Model $payable,
        int $userId,
        int $grossAmount,
        array $customerDetails,
        array $itemDetails = [],
        string $prefix = 'RR'
    ): Payments {
        $this->configure();

        $batasBayarJam = max(1, (int) PengaturanSistem::getValue('batas_bayar_jam', 24));
        $orderId       = sprintf('%s-%d-%s', strtoupper($prefix), $payable->getKey(), strtoupper(Str::random(6)));
        $expiredAt     = now()->addHours($batasBayarJam);

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => $customerDetails,
            'enabled_payments' => $this->enabledPayments(),
            'expiry' => [
                'unit'     => 'hours',
                'duration' => $batasBayarJam,
            ],
        ];

        if (!empty($itemDetails)) {
            $params['item_details'] = $itemDetails;
        }

        $snapToken = Snap::getSnapToken($params);

        return $payable->payments()->create([
            'user_id'            => $userId,
            'midtrans_order_id'  => $orderId,
            'snap_token'         => $snapToken,
            'gross_amount'       => $grossAmount,
            'transaction_status' => 'pending',
            'expired_at'         => $expiredAt,
        ]);
    }

    /**
     * Verifikasi signature_key pada webhook Midtrans.
     */
    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        $expected  = hash(
            'sha512',
            ($payload['order_id'] ?? '') .
            ($payload['status_code'] ?? '') .
            ($payload['gross_amount'] ?? '') .
            $serverKey
        );

        return hash_equals($expected, (string) ($payload['signature_key'] ?? ''));
    }

    /**
     * Cek status langsung ke API Midtrans (berguna di localhost & tombol Sync Status Super Admin).
     */
    public function syncStatus(Payments $payment): Payments
    {
        $this->configure();

        $response = (array) Transaction::status($payment->midtrans_order_id);

        return $this->applyMidtransPayload($payment, $response);
    }

    /**
     * Proses payload dari Webhook maupun dari API syncStatus(),
     * lalu perbarui `payments` dan model induknya (`payable`).
     */
    public function applyMidtransPayload(Payments $payment, array $payload): Payments
    {
        $rawStatus = $payload['transaction_status'] ?? 'pending';
        $fraud     = $payload['fraud_status'] ?? null;

        // Mapping agar cocok 100% dengan enum `transaction_status` di tabel `payments`
        $status = match ($rawStatus) {
            'settlement' => 'settlement',
            'capture'    => $fraud === 'challenge' ? 'pending' : 'settlement',
            'expire'     => 'expire',
            'cancel'     => 'cancel',
            'deny'       => 'deny',
            default      => 'pending',
        };

        return DB::transaction(function () use ($payment, $payload, $status) {
            $payment->loadMissing('payable');

            $wasPaid = $payment->transaction_status === 'settlement';

            $payment->update([
                'payment_type'        => $payload['payment_type'] ?? $payment->payment_type,
                'transaction_status'  => $status,
                'raw_webhook_payload' => $payload,
                'paid_at'             => ($status === 'settlement' && !$payment->paid_at)
                    ? now()
                    : $payment->paid_at,
            ]);

            $induk = $payment->payable;

            // 1. Pembayaran Langganan Owner
            if ($induk instanceof OwnerLangganan) {
                if ($status === 'settlement' && !$wasPaid) {
                    $this->aktifkanLangganan($induk);
                } elseif (in_array($status, ['expire', 'cancel', 'deny'], true) && $induk->status === 'menunggu_pembayaran') {
                    $induk->update(['status' => 'non-aktif']);
                }
            }

            // 2. Nanti di sini kita tinggal tambahkan blok untuk `Transaksi` dan `Denda`

            return $payment->fresh(['payable']);
        });
    }

    /**
     * Aktifkan paket baru & nonaktifkan paket aktif sebelumnya milik rental yang sama.
     */
    public function aktifkanLangganan(OwnerLangganan $langganan): void
    {
        // Cek apakah masih ada paket aktif yang belum habis (untuk perpanjangan/upgrade)
        $paketAktifLama = OwnerLangganan::where('rental_id', $langganan->rental_id)
            ->where('id', '!=', $langganan->id)
            ->where('status', 'aktif')
            ->latest('berakhir')
            ->first();

        // Nonaktifkan semua langganan aktif sebelumnya milik rental ini
        OwnerLangganan::where('rental_id', $langganan->rental_id)
            ->where('id', '!=', $langganan->id)
            ->where('status', 'aktif')
            ->update(['status' => 'non-aktif']);

        // Jika memperpanjang paket yang sama dan belum habis, tambahkan +30 hari dari tanggal berakhir lama
        $mulai = now();
        $berakhir = ($paketAktifLama
            && $paketAktifLama->paket_langganan_id === $langganan->paket_langganan_id
            && $paketAktifLama->berakhir
            && $paketAktifLama->berakhir->isFuture())
                ? $paketAktifLama->berakhir->copy()->addDays(30)
                : $mulai->copy()->addDays(30);

        $langganan->update([
            'mulai'    => $mulai,
            'berakhir' => $berakhir,
            'status'   => 'aktif',
        ]);
    }
}
