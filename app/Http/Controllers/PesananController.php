<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    private const PAYABLE_TYPE = 'App\\Models\\Transaksi';

    /**
     * Daftar Pesanan Saya (GET /pesanan)
     */
    public function index(Request $request)
    {
        $this->expireOverdueTransactions();

        $site     = $this->getSiteSettings();
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();

        if (!$customer) {
            return redirect()
                ->route('profil.datadiri', Auth::id())
                ->with('error', 'Lengkapi profil customer terlebih dahulu.');
        }

        $filterStatus = $request->query('status', 'semua');

        $allOrders = DB::table('transaksis')
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->leftJoin('payments', function ($join) {
                $join->on('payments.payable_id', '=', 'transaksis.id')
                     ->where('payments.payable_type', '=', self::PAYABLE_TYPE);
            })
            ->where('transaksis.customer_id', $customer->id)
            ->orderByDesc('transaksis.created_at')
            ->get([
                'transaksis.*',
                'rentals.nama_usaha',
                'rentals.logo as rental_logo',
                'payments.transaction_status',
                'payments.payment_type',
                'payments.expired_at',
            ]);

        $itemsByTrx = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->whereIn('detail_item.transaksi_id', $allOrders->pluck('id'))
            ->get([
                'detail_item.*',
                'produks.nama_produk',
                'produks.foto as produk_foto',
            ])
            ->groupBy('transaksi_id');

        $counts = [
            'semua'               => $allOrders->count(),
            'menunggu_pembayaran' => $allOrders->where('status', 'menunggu_pembayaran')->count(),
            'menunggu_konfirmasi' => $allOrders->where('status', 'menunggu_konfirmasi')->count(),
            'aktif'               => $allOrders->whereIn('status', ['siap_diambil', 'sedang_disewa', 'terlambat'])->count(),
            'selesai'             => $allOrders->where('status', 'selesai')->count(),
            'batal'               => $allOrders->whereIn('status', ['dibatalkan', 'komplain'])->count(),
        ];

        $filtered = $allOrders->filter(function ($o) use ($filterStatus) {
            return match ($filterStatus) {
                'menunggu_pembayaran' => $o->status === 'menunggu_pembayaran',
                'menunggu_konfirmasi' => $o->status === 'menunggu_konfirmasi',
                'aktif'               => in_array($o->status, ['siap_diambil', 'sedang_disewa', 'terlambat'], true),
                'selesai'             => $o->status === 'selesai',
                'batal'               => in_array($o->status, ['dibatalkan', 'komplain'], true),
                default               => true,
            };
        })->values();

        $pesanans = $filtered->map(function ($o) use ($itemsByTrx) {
            $items     = $itemsByTrx->get($o->id, collect());
            $firstItem = $items->first();

            return [
                'id'              => (int) $o->id,
                'kode_booking'    => $o->kode_booking,
                'nama_usaha'      => $o->nama_usaha,
                'rental_logo'     => $this->resolveAssetUrl($o->rental_logo),
                'rental_inisial'  => $this->makeInitials($o->nama_usaha),
                'mulai'           => Carbon::parse($o->mulai)->locale('id')->translatedFormat('d M Y, H:i'),
                'berakhir'        => Carbon::parse($o->berakhir)->locale('id')->translatedFormat('d M Y, H:i'),
                'total_hari'      => (int) $o->total_hari,
                'total_bayar'     => (float) $o->total_bayar,
                'status'          => $o->status,
                'status_meta'     => $this->statusMeta($o->status),
                'expired_at'      => $o->expired_at
                    ? Carbon::parse($o->expired_at)->locale('id')->translatedFormat('d M Y, H:i')
                    : null,
                'item_utama'      => $firstItem ? $firstItem->nama_produk : 'Perlengkapan Outdoor',
                'item_utama_foto' => $firstItem ? $this->resolveAssetUrl($firstItem->produk_foto) : null,
                'item_utama_qty'  => $firstItem ? (int) $firstItem->jumlah : 0,
                'item_lainnya'    => max(0, $items->count() - 1),
                'total_unit'      => (int) $items->sum('jumlah'),
                'detail_url'      => route('pesanan.detail', $o->kode_booking),
            ];
        });

        $cartCount = (int) DB::table('keranjang')
            ->where('customer_id', $customer->id)
            ->sum('jumlah');

        return view('pengunjung.pesanan-index', array_merge($site, [
            'pesanans'     => $pesanans,
            'counts'       => $counts,
            'filterStatus' => $filterStatus,
            'cartCount'    => $cartCount,
        ]));
    }

    /**
     * Halaman Detail Booking & Pembayaran Midtrans (GET /pesanan/{kode})
     */
    public function show(Request $request, $kode)
    {
        $this->expireOverdueTransactions();

        $site     = $this->getSiteSettings();
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        abort_if(!$customer, 403, 'Profil customer tidak ditemukan.');

        $transaksi = DB::table('transaksis')
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->where('transaksis.kode_booking', $kode)
            ->where('transaksis.customer_id', $customer->id)
            ->first([
                'transaksis.*',
                'rentals.nama_usaha',
                'rentals.alamat as rental_alamat',
                'rentals.logo as rental_logo',
                'rentals.no_whatsapp',
                'rentals.jam_buka',
                'rentals.jam_tutup',
                'rentals.syarat_jaminan',
                'rentals.toleransi_terlambat_jam',
                'rentals.aturan_toko',
                'rentals.lintang',
                'rentals.bujur',
                'owners.no_tel as owner_no_tel',
            ]);

        abort_if(!$transaksi, 404, 'Transaksi tidak ditemukan.');

        $items = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->where('detail_item.transaksi_id', $transaksi->id)
            ->get([
                'detail_item.*',
                'produks.nama_produk',
                'produks.harga as harga_satuan',
                'produks.foto as produk_foto',
            ])
            ->map(function ($it) use ($transaksi) {
                $hari  = max(1, (int) $it->hari);
                $harga = $it->jumlah > 0
                    ? (int) round($it->total_harga / ($it->jumlah * $hari))
                    : (int) $it->harga_satuan;

                return [
                    'produk_id'      => (int) $it->produk_id,
                    'nama_produk'    => $it->nama_produk,
                    'harga_per_hari' => $harga,
                    'jumlah'         => (int) $it->jumlah,
                    'hari'           => $hari,
                    'total_harga'    => (int) $it->total_harga,
                    'foto_url'       => $this->resolveAssetUrl($it->produk_foto),
                    'detail_url'     => route('mitra.produk.detail', [
                        'rentalId' => $transaksi->rental_id,
                        'produkId' => $it->produk_id,
                    ]),
                ];
            });

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->first();

        $dendas = DB::table('denda')
            ->where('transaksi_id', $transaksi->id)
            ->orderByDesc('id')
            ->get();

        // Data Komplain Transaksi
        $komplains = collect();
        $batasKomplainJam = $this->getBatasKomplainJam();

        if (Schema::hasTable('komplains') && Schema::hasColumn('komplains', 'transaksi_id')) {
            $rawKomplains = DB::table('komplains')
                ->where('transaksi_id', $transaksi->id)
                ->orderByDesc('created_at')
                ->get();

            $fotosByKomplain = Schema::hasTable('foto_komplain') && $rawKomplains->isNotEmpty()
                ? DB::table('foto_komplain')
                    ->whereIn('komplain_id', $rawKomplains->pluck('id'))
                    ->get()
                    ->groupBy('komplain_id')
                : collect();

            $komplains = $rawKomplains->map(function ($k) use ($fotosByKomplain) {
                $fotos = $fotosByKomplain->get($k->id, collect())->map(function ($f) {
                    return [
                        'nama_file' => $f->nama_file,
                        'url'       => $this->resolveAssetUrl($f->path_file),
                    ];
                })->filter(fn ($f) => !empty($f['url']))->values();

                $k->kategori_label  = $this->komplainKategoriLabel($k->kategori ?? 'lainnya');
                $k->status_meta     = $this->komplainStatusMeta($k->status, !empty($k->eskalasi_admin));
                $k->fotos           = $fotos;
                $k->tanggapan_owner = trim((string) ($k->tanggapan_owner ?? ''));
                $k->tanggapan_admin = trim((string) ($k->tanggapan ?? ''));
                $k->created_fmt     = $k->created_at
                    ? Carbon::parse($k->created_at)->locale('id')->translatedFormat('d M Y, H:i')
                    : '-';
                $k->owner_reply_fmt = !empty($k->tanggapan_owner_pada)
                    ? Carbon::parse($k->tanggapan_owner_pada)->locale('id')->translatedFormat('d M Y, H:i')
                    : null;
                $k->selesai_fmt     = !empty($k->tanggal_selesai)
                    ? Carbon::parse($k->tanggal_selesai)->locale('id')->translatedFormat('d M Y, H:i')
                    : null;

                return $k;
            });
        }

        $allowedKomplainStatuses = ['siap_diambil', 'sedang_disewa', 'terlambat', 'selesai', 'komplain'];
        $hasActiveKomplain       = $komplains->contains(fn ($k) => in_array($k->status, ['baru', 'proses'], true));
        $canCreateKomplain       = in_array($transaksi->status, $allowedKomplainStatuses, true) && !$hasActiveKomplain;
        $komplainHint            = null;

        if ($hasActiveKomplain) {
            $komplainHint = 'Masih ada komplain aktif pada pesanan ini. Pantau tanggapan mitra di bawah.';
        } elseif ($canCreateKomplain && $transaksi->status === 'selesai' && $batasKomplainJam > 0) {
            $waktuRef = $transaksi->waktu_pengembalian ?: $transaksi->updated_at;
            if ($waktuRef && Carbon::parse($waktuRef)->addHours($batasKomplainJam)->isPast()) {
                $canCreateKomplain = false;
                $komplainHint      = "Batas waktu pengajuan komplain ({$batasKomplainJam} jam setelah sewa selesai) telah berakhir.";
            }
        }

        $showKomplainSection = $komplains->isNotEmpty()
            || in_array($transaksi->status, $allowedKomplainStatuses, true);

        $waNumber = $this->normalizeWaNumber($transaksi->no_whatsapp ?: $transaksi->owner_no_tel);
        $waUrl    = $waNumber
            ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode("Halo {$transaksi->nama_usaha}, saya mau tanya terkait booking sewa kode {$transaksi->kode_booking}.")
            : null;

        $hasCoords = is_numeric($transaksi->lintang) && is_numeric($transaksi->bujur);
        $mapsUrl   = $hasCoords
            ? "https://www.google.com/maps/search/?api=1&query={$transaksi->lintang},{$transaksi->bujur}"
            : null;

        $isProd            = $this->isMidtransProduction();
        $midtransClientKey = $this->getMidtransClientKey();
        $midtransSnapJsUrl = $isProd
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';

        return view('pengunjung.pesanan-detail', array_merge($site, [
            'transaksi'           => $transaksi,
            'statusMeta'          => $this->statusMeta($transaksi->status),
            'items'               => $items,
            'payment'             => $payment,
            'dendas'              => $dendas,
            'komplains'           => $komplains,
            'canCreateKomplain'   => $canCreateKomplain,
            'komplainHint'        => $komplainHint,
            'showKomplainSection' => $showKomplainSection,
            'batasKomplainJam'    => $batasKomplainJam,
            'rentalLogoUrl'       => $this->resolveAssetUrl($transaksi->rental_logo),
            'rentalInisial'       => $this->makeInitials($transaksi->nama_usaha),
            'waUrl'               => $waUrl,
            'mapsUrl'             => $mapsUrl,
            'midtransClientKey'   => $midtransClientKey,
            'midtransSnapJsUrl'   => $midtransSnapJsUrl,
            'autoPay'             => $request->boolean('autopay'),
            'expiredIso'          => $payment && $payment->expired_at ? Carbon::parse($payment->expired_at)->toIso8601String() : null,
            'mulaiFmt'            => Carbon::parse($transaksi->mulai)->locale('id')->translatedFormat('l, d F Y • H:i'),
            'berakhirFmt'         => Carbon::parse($transaksi->berakhir)->locale('id')->translatedFormat('l, d F Y • H:i'),
        ]));
    }

    /**
     * Ambil / buat ulang Snap Token Midtrans jika belum ada (POST /pesanan/{kode}/snap-token)
     */
    public function snapToken($kode)
    {
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        if (!$customer) {
            return response()->json(['success' => false, 'message' => 'Profil customer tidak ditemukan.'], 403);
        }

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customer->id)
            ->first();

        if (!$transaksi || $transaksi->status !== 'menunggu_pembayaran') {
            return response()->json(['success' => false, 'message' => 'Transaksi tidak dalam status menunggu pembayaran.'], 422);
        }

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->first();

        if ($payment && !empty($payment->snap_token) && $payment->transaction_status === 'pending') {
            return response()->json([
                'success'    => true,
                'snap_token' => $payment->snap_token,
            ]);
        }

        $serverKey = $this->getMidtransServerKey();
        if (empty($serverKey)) {
            return response()->json([
                'success' => false,
                'message' => 'MIDTRANS_SERVER_KEY belum diatur di file .env.',
            ], 500);
        }

        $detailItems = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->where('detail_item.transaksi_id', $transaksi->id)
            ->get([
                'detail_item.produk_id',
                'detail_item.jumlah',
                'detail_item.hari',
                'detail_item.total_harga',
                'produks.nama_produk',
            ]);

        $itemDetails = [];
        foreach ($detailItems as $it) {
            $unitPrice = $it->jumlah > 0 ? (int) round($it->total_harga / $it->jumlah) : (int) $it->total_harga;
            $itemDetails[] = [
                'id'       => 'PRD-' . $it->produk_id,
                'price'    => $unitPrice,
                'quantity' => (int) $it->jumlah,
                'name'     => Str::limit("{$it->nama_produk} (" . (int) $it->hari . "h)", 50, ''),
            ];
        }

        if ((int) round($transaksi->layanan) > 0) {
            $itemDetails[] = [
                'id'       => 'LAYANAN',
                'price'    => (int) round($transaksi->layanan),
                'quantity' => 1,
                'name'     => 'Biaya Layanan Platform',
            ];
        }

        $orderId = ($payment && !empty($payment->midtrans_order_id))
            ? $payment->midtrans_order_id
            : ('SEWA-' . $transaksi->kode_booking . '-' . strtoupper(Str::random(4)));

        $url = $this->isMidtransProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->post($url, [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => (int) round($transaksi->total_bayar),
                    ],
                    'item_details'     => $itemDetails,
                    'customer_details' => [
                        'first_name' => $customer->nama_lengkap,
                        'email'      => $customer->email,
                        'phone'      => $customer->no_tel,
                    ],
                    'expiry' => [
                        'unit'     => 'minute',
                        'duration' => 120,
                    ],
                ]);

            if (!$response->successful() || !$response->json('token')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal membuat sesi Midtrans: ' . ($response->json('error_messages.0') ?? $response->status()),
                ], 502);
            }

            $token = $response->json('token');

            if ($payment) {
                DB::table('payments')
                    ->where('id', $payment->id)
                    ->update([
                        'snap_token' => $token,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('payments')->insert([
                    'user_id'             => Auth::id(),
                    'payable_type'        => self::PAYABLE_TYPE,
                    'payable_id'          => $transaksi->id,
                    'midtrans_order_id'   => $orderId,
                    'snap_token'          => $token,
                    'gross_amount'        => (int) round($transaksi->total_bayar),
                    'payment_type'        => null,
                    'transaction_status'  => 'pending',
                    'raw_webhook_payload' => null,
                    'paid_at'             => null,
                    'expired_at'          => now()->addHours(2),
                    'created_at'          => now(),
                    'updated_at'          => now(),
                ]);
            }

            return response()->json([
                'success'    => true,
                'snap_token' => $token,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat menghubungi Midtrans. Coba beberapa saat lagi.',
            ], 500);
        }
    }

    /**
     * Sinkronisasi status transaksi langsung ke Midtrans Status API (POST /pesanan/{kode}/cek-status)
     */
    public function cekStatus(Request $request, $kode)
    {
        $customerId = DB::table('customers')->where('user_id', Auth::id())->value('id');
        abort_if(!$customerId, 403);

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customerId)
            ->first();

        abort_if(!$transaksi, 404);

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->first();

        if (!$payment) {
            return $this->jsonOrRedirect($request, $kode, false, 'Data pembayaran tidak ditemukan.');
        }

        $serverKey = $this->getMidtransServerKey();
        if (empty($serverKey)) {
            return $this->jsonOrRedirect($request, $kode, false, 'MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        $statusUrl = $this->isMidtransProduction()
            ? "https://api.midtrans.com/v2/{$payment->midtrans_order_id}/status"
            : "https://api.sandbox.midtrans.com/v2/{$payment->midtrans_order_id}/status";

        try {
            $res  = Http::withBasicAuth($serverKey, '')->acceptJson()->timeout(15)->get($statusUrl);
            $data = $res->json();

            if (!$res->successful() || empty($data['transaction_status'])) {
                return $this->jsonOrRedirect($request, $kode, true, 'Pembayaran masih menunggu diselesaikan di Midtrans.');
            }

            $mtStatus    = $data['transaction_status'];
            $fraudStatus = $data['fraud_status'] ?? 'accept';
            $paymentType = $data['payment_type'] ?? $payment->payment_type;

            $mappedPaymentStatus = match (true) {
                $mtStatus === 'settlement' || ($mtStatus === 'capture' && $fraudStatus === 'accept') => 'settlement',
                $mtStatus === 'expire' => 'expire',
                $mtStatus === 'cancel' => 'cancel',
                $mtStatus === 'deny'   => 'deny',
                default                => 'pending',
            };

            $message = DB::transaction(function () use ($payment, $mappedPaymentStatus, $paymentType, $data) {
                $lockedPayment = DB::table('payments')->where('id', $payment->id)->lockForUpdate()->first();
                $lockedTrx     = DB::table('transaksis')->where('id', $lockedPayment->payable_id)->lockForUpdate()->first();

                $alreadySettled = $lockedPayment->transaction_status === 'settlement';

                DB::table('payments')->where('id', $lockedPayment->id)->update([
                    'transaction_status'  => $mappedPaymentStatus,
                    'payment_type'        => $paymentType,
                    'raw_webhook_payload' => json_encode($data),
                    'paid_at'             => $mappedPaymentStatus === 'settlement' ? ($lockedPayment->paid_at ?: now()) : $lockedPayment->paid_at,
                    'updated_at'          => now(),
                ]);

                if ($mappedPaymentStatus === 'settlement' && !$alreadySettled) {
                    $qrCode = $lockedTrx->qr_pengambilan ?: ('QR-' . $lockedTrx->kode_booking . '-' . strtoupper(Str::random(6)));

                    if ($lockedTrx->status === 'menunggu_pembayaran') {
                        DB::table('transaksis')->where('id', $lockedTrx->id)->update([
                            'status'         => 'menunggu_konfirmasi',
                            'qr_pengambilan' => $qrCode,
                            'updated_at'     => now(),
                        ]);
                    }

                    // Escrow: tambahkan pemasukan bersih owner ke pembayaran_tertunda
                    $pemasukan = (int) round((float) $lockedTrx->owner_pemasukan);
                    if ($pemasukan > 0) {
                        DB::table('rentals')
                            ->where('id', $lockedTrx->rental_id)
                            ->increment('pembayaran_tertunda', $pemasukan);
                    }

                    return 'Pembayaran berhasil dikonfirmasi! Menunggu mitra menyiapkan alatmu.';
                }

                if (in_array($mappedPaymentStatus, ['expire', 'cancel', 'deny'], true) && $lockedTrx->status === 'menunggu_pembayaran') {
                    DB::table('transaksis')->where('id', $lockedTrx->id)->update([
                        'status'     => 'dibatalkan',
                        'updated_at' => now(),
                    ]);

                    return 'Pembayaran kadaluarsa atau dibatalkan.';
                }

                return 'Pembayaran masih berstatus pending. Silakan selesaikan pembayaranmu.';
            });

            return $this->jsonOrRedirect($request, $kode, true, $message);
        } catch (\Throwable $e) {
            return $this->jsonOrRedirect($request, $kode, false, 'Gagal memeriksa status ke Midtrans. Coba lagi.');
        }
    }

    /**
     * Batalkan Transaksi sebelum dibayar (POST /pesanan/{kode}/batal)
     */
    public function batalkan($kode)
    {
        $customerId = DB::table('customers')->where('user_id', Auth::id())->value('id');
        abort_if(!$customerId, 403);

        $transaksi = DB::table('transaksis')
            ->where('kode_booking', $kode)
            ->where('customer_id', $customerId)
            ->first();

        abort_if(!$transaksi, 404);

        if ($transaksi->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan langsung. Hubungi mitra rental.');
        }

        $payment = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->first();

        DB::transaction(function () use ($transaksi, $payment) {
            DB::table('transaksis')->where('id', $transaksi->id)->update([
                'status'     => 'dibatalkan',
                'updated_at' => now(),
            ]);

            if ($payment && $payment->transaction_status === 'pending') {
                DB::table('payments')->where('id', $payment->id)->update([
                    'transaction_status' => 'cancel',
                    'updated_at'         => now(),
                ]);
            }
        });

        // Batalkan juga di Midtrans secara best-effort
        $serverKey = $this->getMidtransServerKey();
        if ($payment && !empty($serverKey)) {
            $cancelUrl = $this->isMidtransProduction()
                ? "https://api.midtrans.com/v2/{$payment->midtrans_order_id}/cancel"
                : "https://api.sandbox.midtrans.com/v2/{$payment->midtrans_order_id}/cancel";
            try {
                Http::withBasicAuth($serverKey, '')->acceptJson()->timeout(8)->post($cancelUrl);
            } catch (\Throwable $e) {}
        }

        return redirect()
            ->route('pesanan.detail', $transaksi->kode_booking)
            ->with('sukses', 'Booking berhasil dibatalkan dan jadwal alat telah dilepaskan.');
    }

    // ==================== HELPER INTERNAL ====================

    private function expireOverdueTransactions(): void
    {
        $expired = DB::table('payments')
            ->where('payable_type', self::PAYABLE_TYPE)
            ->where('transaction_status', 'pending')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', now())
            ->get(['id', 'payable_id']);

        if ($expired->isEmpty()) {
            return;
        }

        DB::table('payments')
            ->whereIn('id', $expired->pluck('id'))
            ->update(['transaction_status' => 'expire', 'updated_at' => now()]);

        DB::table('transaksis')
            ->whereIn('id', $expired->pluck('payable_id'))
            ->where('status', 'menunggu_pembayaran')
            ->update(['status' => 'dibatalkan', 'updated_at' => now()]);
    }

    private function jsonOrRedirect(Request $request, string $kode, bool $ok, string $msg)
    {
        if ($request->expectsJson()) {
            return response()->json(['success' => $ok, 'message' => $msg]);
        }
        return redirect()->route('pesanan.detail', $kode)->with($ok ? 'sukses' : 'error', $msg);
    }

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'menunggu_pembayaran' => [
                'label' => 'Menunggu Pembayaran',
                'badge' => 'bg-amber-100 text-amber-800 border-amber-200',
                'step'  => 1,
            ],
            'menunggu_konfirmasi' => [
                'label' => 'Menunggu Konfirmasi Mitra',
                'badge' => 'bg-blue-100 text-blue-800 border-blue-200',
                'step'  => 2,
            ],
            'siap_diambil' => [
                'label' => 'Siap Diambil di Basecamp',
                'badge' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                'step'  => 3,
            ],
            'sedang_disewa' => [
                'label' => 'Sedang Disewa',
                'badge' => 'bg-rimba-primary text-white border-rimba-primary',
                'step'  => 4,
            ],
            'terlambat' => [
                'label' => 'Terlambat Dikembalikan',
                'badge' => 'bg-red-100 text-red-700 border-red-200',
                'step'  => 4,
            ],
            'selesai' => [
                'label' => 'Selesai',
                'badge' => 'bg-rimba-soft text-rimba-primary border-[#C9E2D2]',
                'step'  => 5,
            ],
            'komplain' => [
                'label' => 'Dalam Komplain',
                'badge' => 'bg-orange-100 text-orange-800 border-orange-200',
                'step'  => 0,
            ],
            'dibatalkan' => [
                'label' => 'Dibatalkan',
                'badge' => 'bg-stone-200 text-stone-600 border-stone-300',
                'step'  => 0,
            ],
            default => [
                'label' => ucfirst(str_replace('_', ' ', $status)),
                'badge' => 'bg-stone-100 text-stone-700 border-stone-200',
                'step'  => 1,
            ],
        };
    }

    private function komplainKategoriLabel(string $kategori): string
    {
        return match ($kategori) {
            'kondisi_alat'       => 'Alat Rusak / Tidak Layak',
            'kelengkapan_kurang' => 'Kelengkapan Kurang',
            'salah_barang'       => 'Alat Tidak Sesuai Pesanan',
            'pelayanan'          => 'Kendala Pelayanan / Jadwal',
            'denda_biaya'        => 'Keberatan Denda / Biaya',
            default              => 'Kendala Lainnya',
        };
    }

    private function komplainStatusMeta(string $status, bool $eskalasi = false): array
    {
        if ($eskalasi && in_array($status, ['baru', 'proses'], true)) {
            return [
                'label' => 'Mediasi SuperAdmin',
                'badge' => 'bg-purple-100 text-purple-800 border-purple-200',
            ];
        }

        return match ($status) {
            'baru' => [
                'label' => 'Menunggu Tanggapan Mitra',
                'badge' => 'bg-amber-100 text-amber-800 border-amber-200',
            ],
            'proses' => [
                'label' => 'Sedang Diproses',
                'badge' => 'bg-blue-100 text-blue-800 border-blue-200',
            ],
            'selesai' => [
                'label' => 'Selesai',
                'badge' => 'bg-rimba-soft text-rimba-primary border-[#C9E2D2]',
            ],
            'tidak-valid' => [
                'label' => 'Ditolak / Tidak Valid',
                'badge' => 'bg-stone-200 text-stone-600 border-stone-300',
            ],
            default => [
                'label' => ucfirst($status),
                'badge' => 'bg-stone-100 text-stone-700 border-stone-200',
            ],
        };
    }

    private function getBatasKomplainJam(): int
    {
        if (!Schema::hasTable('pengaturan_sistems')) {
            return 48;
        }

        $val = DB::table('pengaturan_sistems')
            ->where('key', 'batas_komplain_jam')
            ->value('value');

        return is_numeric($val) ? (int) $val : 48;
    }

    private function getMidtransServerKey(): ?string
    {
        return config('midtrans.server_key')
            ?? config('services.midtrans.server_key')
            ?? env('MIDTRANS_SERVER_KEY');
    }

    private function getMidtransClientKey(): ?string
    {
        return config('midtrans.client_key')
            ?? config('services.midtrans.client_key')
            ?? env('MIDTRANS_CLIENT_KEY');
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

    private function getSiteSettings(): array
    {
        $pengaturan = Schema::hasTable('pengaturan_sistems')
            ? DB::table('pengaturan_sistems')->pluck('value', 'key')
            : collect();

        return [
            'judul' => $pengaturan['nama_aplikasi'] ?? $pengaturan['judul'] ?? $pengaturan['site_name'] ?? 'RimbaRent',
            'logo'  => $pengaturan['logo'] ?? $pengaturan['logo_aplikasi'] ?? $pengaturan['site_logo'] ?? null,
        ];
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
}
