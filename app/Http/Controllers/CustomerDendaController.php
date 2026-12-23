<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CustomerDendaController extends Controller
{
    private const PAYABLE_TYPE = 'App\\Models\\Denda';

    /**
     * Buat / ambil Snap Token Midtrans khusus pembayaran 1 tagihan denda
     */

    /**
     * Halaman Daftar & Bayar Denda Customer di Area Profil (GET /profil/tagihan-denda)
     */
    public function index(Request $request)
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();

        if (!$customer) {
            return redirect()
                ->route('profil.datadiri')
                ->with('error', 'Lengkapi data diri terlebih dahulu untuk melihat tagihan denda.');
        }

        $status = (string) $request->query('status', 'semua');
        $q      = trim((string) $request->query('q', ''));

        $allRows = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->where('transaksis.customer_id', $customer->id)
            ->orderByRaw("CASE
                WHEN denda.status = 'menunggu_pembayaran' THEN 0
                WHEN denda.status = 'sengketa' THEN 1
                WHEN denda.status = 'lunas' THEN 2
                ELSE 3
            END")
            ->orderByDesc('denda.created_at')
            ->get([
                'denda.*',
                'transaksis.kode_booking',
                'transaksis.mulai',
                'transaksis.berakhir',
                'transaksis.total_hari',
                'rentals.nama_usaha',
                'rentals.logo as rental_logo',
                'rentals.no_whatsapp',
                'owners.no_tel as owner_no_tel',
            ]);

        $latestPayments = $allRows->isEmpty()
            ? collect()
            : DB::table('payments')
                ->where('payable_type', self::PAYABLE_TYPE)
                ->whereIn('payable_id', $allRows->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->groupBy('payable_id')
                ->map->first();

        $counts = [
            'semua'               => $allRows->count(),
            'menunggu_pembayaran' => $allRows->where('status', 'menunggu_pembayaran')->count(),
            'sengketa'            => $allRows->where('status', 'sengketa')->count(),
            'lunas'               => $allRows->where('status', 'lunas')->count(),
            'dibatalkan'          => $allRows->where('status', 'dibatalkan')->count(),
        ];

        $totalTagihanAktif = (float) $allRows->where('status', 'menunggu_pembayaran')->sum('harga');
        $totalSengketa     = (float) $allRows->where('status', 'sengketa')->sum('harga');
        $totalLunas        = (float) $allRows->where('status', 'lunas')->sum('harga');

        $filtered = $allRows->filter(function ($row) use ($status, $q) {
            if ($status !== 'semua' && $row->status !== $status) {
                return false;
            }
            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower($row->kode_booking), $needle)
                    || str_contains(mb_strtolower($row->nama_usaha), $needle)
                    || str_contains(mb_strtolower((string) $row->deskripsi), $needle)
                    || str_contains(mb_strtolower($this->tipeMeta($row->tipe)['label']), $needle);
            }
            return true;
        })->values();

        $dendas = $filtered->map(function ($row) use ($latestPayments) {
            $payment  = $latestPayments->get($row->id);
            $waNumber = $this->normalizeWaNumber($row->no_whatsapp ?: $row->owner_no_tel);
            $waText   = "Halo {$row->nama_usaha}, saya mau konfirmasi tagihan denda untuk booking {$row->kode_booking} (" . $this->tipeMeta($row->tipe)['label'] . ').';

            return (object) [
                'id'              => (int) $row->id,
                'kode_booking'    => $row->kode_booking,
                'nama_usaha'      => $row->nama_usaha,
                'rental_logo_url' => $this->resolveAssetUrl($row->rental_logo),
                'rental_inisial'  => $this->makeInitials($row->nama_usaha),
                'tipe'            => $row->tipe,
                'tipe_meta'       => $this->tipeMeta($row->tipe),
                'harga'           => (float) $row->harga,
                'deskripsi'       => $row->deskripsi,
                'foto_url'        => $this->resolveAssetUrl($row->foto),
                'status'          => $row->status,
                'status_meta'     => $this->statusMeta($row->status),
                'payment'         => $payment,
                'created_fmt'     => Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i'),
                'wa_url'          => $waNumber ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($waText) : null,
                'detail_url'      => route('pesanan.detail', $row->kode_booking),
                'snap_url'        => route('pesanan.denda.snap', [$row->kode_booking, $row->id]),
                'cek_status_url'  => route('pesanan.denda.cek-status', [$row->kode_booking, $row->id]),
                'sengketa_url'    => route('pesanan.denda.sengketa', [$row->kode_booking, $row->id]),
            ];
        });

        $isProd            = $this->isMidtransProduction();
        $midtransClientKey = config('midtrans.client_key')
            ?? config('services.midtrans.client_key')
            ?? env('MIDTRANS_CLIENT_KEY');
        $midtransSnapJsUrl = $isProd
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';

        return view('pengunjung.profil.tagihan-denda', [
            'dendas'            => $dendas,
            'counts'            => $counts,
            'totalTagihanAktif' => $totalTagihanAktif,
            'totalSengketa'     => $totalSengketa,
            'totalLunas'        => $totalLunas,
            'status'            => $status,
            'q'                 => $q,
            'midtransClientKey' => $midtransClientKey,
            'midtransSnapJsUrl' => $midtransSnapJsUrl,
        ]);
    }

    private function tipeMeta(string $tipe): array
    {
        return match ($tipe) {
            'terlambat'    => ['label' => 'Terlambat', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'rusak_ringan' => ['label' => 'Rusak Ringan', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'rusak_berat'  => ['label' => 'Rusak Berat', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'hilang'       => ['label' => 'Barang Hilang', 'badge' => 'bg-rose-100 text-rose-800 border-rose-300'],
            default        => ['label' => ucfirst(str_replace('_', ' ', $tipe)), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
        };
    }

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'menunggu_pembayaran' => ['label' => 'Belum Dibayar', 'badge' => 'bg-rose-50 text-rose-700 border-rose-200'],
            'sengketa'            => ['label' => 'Dalam Tinjauan', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'lunas'               => ['label' => 'Lunas', 'badge' => 'bg-rimba-soft text-rimba-dark border-rimba-primary/20'],
            'dibatalkan'          => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-500 border-slate-200'],
            default               => ['label' => ucfirst(str_replace('_', ' ', $status)), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
        };
    }

    private function resolveAssetUrl(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }
        return Str::startsWith($path, ['http://', 'https://'])
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    }

    private function normalizeWaNumber(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $phone);
        if (!$digits) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62')) {
            $digits = '62' . $digits;
        }
        return strlen($digits) >= 10 ? $digits : null;
    }

    private function makeInitials(?string $text): string
    {
        $words = preg_split('/\s+/', trim($text ?: 'MR'));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($text ?: 'MR', 0, 2));
    }



    public function snapToken($kode, $dendaId)
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Profil customer tidak ditemukan.'], 403);
        }

        $denda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('denda.id', $dendaId)
            ->where('transaksis.kode_booking', $kode)
            ->where('transaksis.customer_id', $customer->id)
            ->first([
                'denda.*',
                'transaksis.kode_booking',
                'transaksis.rental_id',
            ]);

        if (!$denda || $denda->status !== 'menunggu_pembayaran') {
            return response()->json([
                'success' => false,
                'message' => 'Tagihan denda ini tidak dalam status Menunggu Pembayaran.',
            ], 422);
        }

        $nominal = (int) round((float) $denda->harga);
        if ($nominal <= 0) {
            return response()->json(['success' => false, 'message' => 'Nominal denda tidak valid.'], 422);
        }

        // Pakai ulang token hanya jika masih pending & nominal sama persis
        $existing = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $denda->id)
            ->where('transaction_status', 'pending')
            ->orderByDesc('id')
            ->first();

        if ($existing && !empty($existing->snap_token) && (int) $existing->gross_amount === $nominal) {
            return response()->json([
                'success'    => true,
                'snap_token' => $existing->snap_token,
            ]);
        }

        $serverKey = $this->getMidtransServerKey();
        if (empty($serverKey)) {
            return response()->json([
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum dikonfigurasi di file .env.',
            ], 500);
        }

        $orderId = 'DND-' . $denda->kode_booking . '-' . $denda->id . '-' . strtoupper(Str::random(4));
        $url     = $this->isMidtransProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->post($url, [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => $nominal,
                    ],
                    'item_details' => [[
                        'id'       => 'DND-' . $denda->id,
                        'price'    => $nominal,
                        'quantity' => 1,
                        'name'     => Str::limit('Denda ' . str_replace('_', ' ', $denda->tipe) . ' ' . $denda->kode_booking, 50, ''),
                    ]],
                    'customer_details' => [
                        'first_name' => $customer->nama_lengkap,
                        'email'      => $customer->email,
                        'phone'      => $customer->no_tel,
                    ],
                    'expiry' => [
                        'unit'     => 'hour',
                        'duration' => 24,
                    ],
                ]);

            $token = $response->json('token');
            if (!$response->successful() || !$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat pembayaran Midtrans: ' . ($response->json('error_messages.0') ?? $response->status()),
                ], 502);
            }

            DB::transaction(function () use ($denda, $orderId, $token, $nominal) {
                DB::table('payments')
                    ->where('payable_type', self::PAYABLE_TYPE)
                    ->where('payable_id', $denda->id)
                    ->where('transaction_status', 'pending')
                    ->update(['transaction_status' => 'cancel', 'updated_at' => now()]);

                DB::table('payments')->insert([
                    'user_id'             => Auth::id(),
                    'payable_type'        => self::PAYABLE_TYPE,
                    'payable_id'          => $denda->id,
                    'midtrans_order_id'   => $orderId,
                    'snap_token'          => $token,
                    'gross_amount'        => $nominal,
                    'payment_type'        => null,
                    'transaction_status'  => 'pending',
                    'raw_webhook_payload' => null,
                    'paid_at'             => null,
                    'expired_at'          => now()->addHours(24),
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);
            });

            return response()->json([
                'success'    => true,
                'snap_token' => $token,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghubungi Midtrans. Silakan coba lagi.',
            ], 500);
        }
    }

    /**
     * Sinkronisasi status pembayaran denda ke Midtrans Status API
     */
    public function cekStatus(Request $request, $kode, $dendaId)
    {
        $customerId = DB::table('customers')->where('user_id', Auth::id())->value('id');
        abort_if(!$customerId, 403);

        $denda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('denda.id', $dendaId)
            ->where('transaksis.kode_booking', $kode)
            ->where('transaksis.customer_id', $customerId)
            ->first([
                'denda.*',
                'transaksis.rental_id',
            ]);

        abort_if(!$denda, 404);

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $denda->id)
            ->orderByDesc('id')
            ->first();

        if (!$payment) {
            return $this->jsonOrBack($request, false, 'Belum ada sesi pembayaran denda.');
        }

        $serverKey = $this->getMidtransServerKey();
        if (empty($serverKey)) {
            return $this->jsonOrBack($request, false, 'MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $statusUrl = $this->isMidtransProduction()
            ? "https://api.midtrans.com/v2/{$payment->midtrans_order_id}/status"
            : "https://api.sandbox.midtrans.com/v2/{$payment->midtrans_order_id}/status";

        try {
            $res  = Http::withBasicAuth($serverKey, '')->acceptJson()->timeout(15)->get($statusUrl);
            $data = $res->json();

            if (!$res->successful() || empty($data['transaction_status'])) {
                return $this->jsonOrBack($request, true, 'Pembayaran denda masih menunggu diselesaikan.');
            }

            $mtStatus     = $data['transaction_status'];
            $fraudStatus  = $data['fraud_status'] ?? 'accept';
            $paymentType  = $data['payment_type'] ?? $payment->payment_type;
            $mappedStatus = match (true) {
                $mtStatus === 'settlement' || ($mtStatus === 'capture' && $fraudStatus === 'accept') => 'settlement',
                $mtStatus === 'expire' => 'expire',
                $mtStatus === 'cancel' => 'cancel',
                $mtStatus === 'deny'   => 'deny',
                default                => 'pending',
            };

            $msg = DB::transaction(function () use ($payment, $denda, $mappedStatus, $paymentType, $data) {
                $lockedPayment  = DB::table('payments')->where('id', $payment->id)->lockForUpdate()->first();
                $lockedDenda    = DB::table('denda')->where('id', $denda->id)->lockForUpdate()->first();
                $alreadySettled = $lockedPayment->transaction_status === 'settlement';

                DB::table('payments')->where('id', $lockedPayment->id)->update([
                    'transaction_status'  => $mappedStatus,
                    'payment_type'        => $paymentType,
                    'raw_webhook_payload' => json_encode($data),
                    'paid_at'             => $mappedStatus === 'settlement' ? ($lockedPayment->paid_at ?: now()) : $lockedPayment->paid_at,
                    'updated_at'          => now(),
                ]);

                if ($mappedStatus === 'settlement' && !$alreadySettled) {
                    if (in_array($lockedDenda->status, ['menunggu_pembayaran', 'sengketa'], true)) {
                        DB::table('denda')->where('id', $lockedDenda->id)->update([
                            'status'     => 'lunas',
                            'updated_at' => now(),
                        ]);

                        $nominal = (int) round((float) $lockedDenda->harga);
                        if ($nominal > 0) {
                            DB::table('rentals')
                                ->where('id', $denda->rental_id)
                                ->increment('saldo', $nominal);
                        }
                    }

                    return 'Pembayaran denda berhasil dikonfirmasi! Status tagihan sekarang Lunas.';
                }

                if (in_array($mappedStatus, ['expire', 'cancel', 'deny'], true)) {
                    return 'Sesi pembayaran sebelumnya berakhir. Kamu bisa klik Bayar Denda untuk mencoba ulang.';
                }

                return 'Pembayaran denda masih berstatus pending.';
            });

            return $this->jsonOrBack($request, true, $msg);
        } catch (\Throwable $e) {
            return $this->jsonOrBack($request, false, 'Gagal mengecek status pembayaran ke Midtrans.');
        }
    }

    /**
     * Customer mengajukan keberatan / sengketa atas tagihan denda
     */
    public function ajukanSengketa(Request $request, $kode, $dendaId)
    {
        $validated = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:400'],
        ], [
            'alasan.required' => 'Tuliskan alasan keberatan secara singkat.',
            'alasan.min'      => 'Alasan keberatan minimal 5 karakter.',
        ]);

        $customerId = DB::table('customers')->where('user_id', Auth::id())->value('id');
        abort_if(!$customerId, 403);

        $denda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('denda.id', $dendaId)
            ->where('transaksis.kode_booking', $kode)
            ->where('transaksis.customer_id', $customerId)
            ->first(['denda.*']);

        abort_if(!$denda, 404);

        if ($denda->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Keberatan hanya dapat diajukan untuk denda yang belum dibayar.');
        }

        $deskripsiBaru = trim($denda->deskripsi)
            . "\n\n[Sengketa Customer " . now()->format('d/m/Y H:i') . "]: "
            . trim($validated['alasan']);

        DB::table('denda')->where('id', $denda->id)->update([
            'status'     => 'sengketa',
            'deskripsi'  => $deskripsiBaru,
            'updated_at' => now(),
        ]);

        return back()->with('sukses', 'Keberatan berhasil dikirim. Mitra rental akan meninjau kembali tagihan dendamu.');
    }

    private function jsonOrBack(Request $request, bool $ok, string $msg)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => $ok, 'message' => $msg]);
        }
        return back()->with($ok ? 'sukses' : 'error', $msg);
    }

    private function getMidtransServerKey(): ?string
    {
        return config('midtrans.server_key')
            ?? config('services.midtrans.server_key')
            ?? env('MIDTRANS_SERVER_KEY');
    }

    private function isMidtransProduction(): bool
    {
        return filter_var(
            config('midtrans.is_production')
                ?? config('services.midtrans.is_production')
                ?? env('MIDTRANS_IS_PRODUCTION', false),
            FILTER_VALIDATE_BOOLEAN
        );
    }
}
