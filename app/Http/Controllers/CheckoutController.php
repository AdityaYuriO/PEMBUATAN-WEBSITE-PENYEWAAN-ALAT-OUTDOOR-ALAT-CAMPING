<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    private const PAYABLE_TYPE = 'App\\Models\\Transaksi';

    /**
     * Halaman Ringkasan Checkout (GET /checkout)
     */
    public function index(Request $request)
    {
        $this->expireOverdueTransactions();

        $site     = $this->getSiteSettings();
        $customer = DB::table('customers')->where('user_id', Auth::id())->first();

        if (!$customer) {
            return redirect()
                ->route('profil.datadiri', Auth::id())
                ->with('error', 'Lengkapi data diri customer terlebih dahulu sebelum checkout.');
        }

        $rentalId     = (int) $request->query('rental_id');
        $keranjangIds = collect($request->query('keranjang_ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter()
            ->unique()
            ->values();

        if (!$rentalId || $keranjangIds->isEmpty()) {
            return redirect()
                ->route('halaman.keranjang')
                ->with('error', 'Pilih minimal 1 alat dari keranjang untuk checkout.');
        }

        $rental = DB::table('rentals')
            ->leftJoin('owners', 'owners.id', '=', 'rentals.owner_id')
            ->where('rentals.id', $rentalId)
            ->where('rentals.status', 'aktif')
            ->first([
                'rentals.*',
                'owners.no_tel as owner_no_tel',
            ]);

        if (!$rental || !$rental->is_buka) {
            return redirect()
                ->route('halaman.keranjang', ['rental' => $rentalId])
                ->with('error', 'Mitra rental sedang tutup sementara atau tidak aktif.');
        }

        // Ambil item keranjang milik customer khusus 1 rental
        $rows = DB::table('keranjang')
            ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
            ->leftJoin('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
            ->where('keranjang.customer_id', $customer->id)
            ->where('produks.rental_id', $rental->id)
            ->where('produks.status', 'aktif')
            ->whereIn('keranjang.id', $keranjangIds)
            ->get([
                'keranjang.id as keranjang_id',
                'keranjang.jumlah',
                'produks.id as produk_id',
                'produks.nama_produk',
                'produks.harga',
                'produks.stok',
                'produks.jeda',
                'produks.paket',
                'produks.foto',
                'kategoris.nama_kategori',
            ]);

        if ($rows->isEmpty()) {
            return redirect()
                ->route('halaman.keranjang', ['rental' => $rental->id])
                ->with('error', 'Item yang dipilih sudah tidak tersedia di keranjang.');
        }

        $today = Carbon::today();
        try {
            $tglAmbil = $request->query('tanggal_ambil')
                ? Carbon::parse($request->query('tanggal_ambil'))->startOfDay()
                : $today->copy();
        } catch (\Throwable $e) {
            $tglAmbil = $today->copy();
        }
        if ($tglAmbil->lt($today)) {
            $tglAmbil = $today->copy();
        }

        try {
            $tglKembali = $request->query('tanggal_kembali')
                ? Carbon::parse($request->query('tanggal_kembali'))->startOfDay()
                : $tglAmbil->copy()->addDay();
        } catch (\Throwable $e) {
            $tglKembali = $tglAmbil->copy()->addDay();
        }
        if ($tglKembali->lte($tglAmbil)) {
            $tglKembali = $tglAmbil->copy()->addDay();
        }

        $lamaSewa = max(1, (int) $tglAmbil->diffInDays($tglKembali));

        $hasConflict = false;
        $items = $rows->map(function ($row) use ($tglAmbil, $tglKembali, $lamaSewa, &$hasConflict) {
            $tersedia = $this->getAvailableStockForRange(
                (int) $row->produk_id,
                (int) $row->stok,
                (int) $row->jeda,
                $tglAmbil,
                $tglKembali
            );

            $cukup = (int) $row->jumlah <= $tersedia;
            if (!$cukup) {
                $hasConflict = true;
            }

            return [
                'keranjang_id'  => (int) $row->keranjang_id,
                'produk_id'     => (int) $row->produk_id,
                'nama_produk'   => $row->nama_produk,
                'nama_kategori' => $row->nama_kategori ?: 'Outdoor',
                'harga'         => (int) $row->harga,
                'jumlah'        => (int) $row->jumlah,
                'stok_total'    => (int) $row->stok,
                'tersedia'      => $tersedia,
                'stok_cukup'    => $cukup,
                'jeda'          => (int) $row->jeda,
                'is_paket'      => $row->paket === 'ya',
                'subtotal'      => (int) $row->harga * (int) $row->jumlah * $lamaSewa,
                'foto_url'      => $this->resolveAssetUrl($row->foto),
            ];
        })->values();

        $totalHarga   = (int) $items->sum('subtotal');
        $biayaLayanan = $this->getPlatformServiceFee($totalHarga);
        $totalBayar   = $totalHarga + $biayaLayanan;

        $jamBuka  = !empty($rental->jam_buka) ? substr((string) $rental->jam_buka, 0, 5) : '08:00';
        $jamTutup = !empty($rental->jam_tutup) ? substr((string) $rental->jam_tutup, 0, 5) : '21:00';

        $mitra = [
            'id'                      => (int) $rental->id,
            'nama_usaha'              => $rental->nama_usaha,
            'inisial'                 => $this->makeInitials($rental->nama_usaha),
            'logo_url'                => $this->resolveAssetUrl($rental->logo),
            'alamat'                  => $rental->alamat,
            'jam_buka'                => $jamBuka,
            'jam_tutup'               => $jamTutup,
            'jam_operasional'         => ($rental->jam_buka && $rental->jam_tutup) ? "{$jamBuka} – {$jamTutup}" : 'Hubungi mitra',
            'syarat_jaminan'          => $rental->syarat_jaminan ?: 'Menyerahkan identitas asli (KTP/SIM) saat pengambilan alat.',
            'toleransi_terlambat_jam' => (int) ($rental->toleransi_terlambat_jam ?? 2),
            'aturan_toko'             => $rental->aturan_toko,
        ];

        return view('pengunjung.checkout', array_merge($site, [
            'customer'       => $customer,
            'mitra'          => $mitra,
            'items'          => $items,
            'tanggalAmbil'   => $tglAmbil->format('Y-m-d'),
            'tanggalKembali' => $tglKembali->format('Y-m-d'),
            'lamaSewa'       => $lamaSewa,
            'totalHarga'     => $totalHarga,
            'biayaLayanan'   => $biayaLayanan,
            'totalBayar'     => $totalBayar,
            'hasConflict'    => $hasConflict,
        ]));
    }

    /**
     * Buat Transaksi + Detail Item + Record Payment Midtrans (POST /checkout)
     */
    public function store(Request $request)
    {
        $this->expireOverdueTransactions();

        $validated = $request->validate([
            'rental_id'       => ['required', 'integer'],
            'keranjang_ids'   => ['required', 'array', 'min:1'],
            'keranjang_ids.*' => ['integer'],
            'tanggal_ambil'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after:tanggal_ambil'],
            'jam_ambil'       => ['nullable', 'date_format:H:i'],
            'setuju_aturan'   => ['accepted'],
        ], [
            'tanggal_ambil.after_or_equal' => 'Tanggal ambil minimal hari ini.',
            'tanggal_kembali.after'        => 'Tanggal kembali harus setelah tanggal ambil.',
            'setuju_aturan.accepted'       => 'Kamu wajib menyetujui syarat jaminan & aturan sewa mitra.',
        ]);

        $customer = DB::table('customers')->where('user_id', Auth::id())->first();
        if (!$customer) {
            return redirect()
                ->route('profil.datadiri', Auth::id())
                ->with('error', 'Lengkapi data diri customer terlebih dahulu.');
        }

        $jamAmbil   = $validated['jam_ambil'] ?: '08:00';
        $tglAmbil   = Carbon::parse($validated['tanggal_ambil'])->startOfDay();
        $tglKembali = Carbon::parse($validated['tanggal_kembali'])->startOfDay();
        $lamaSewa   = (int) $tglAmbil->diffInDays($tglKembali);

        if ($lamaSewa > 30) {
            return back()->withInput()->with('error', 'Durasi sewa maksimal 30 hari per transaksi.');
        }

        $mulaiDt    = Carbon::parse($tglAmbil->format('Y-m-d') . ' ' . $jamAmbil . ':00');
        $berakhirDt = Carbon::parse($tglKembali->format('Y-m-d') . ' ' . $jamAmbil . ':00');

        $rental = DB::table('rentals')
            ->where('id', $validated['rental_id'])
            ->where('status', 'aktif')
            ->first();

        if (!$rental || !$rental->is_buka) {
            return redirect()
                ->route('halaman.keranjang', ['rental' => $validated['rental_id']])
                ->with('error', 'Mitra rental sedang tutup sementara atau tidak aktif.');
        }

        try {
            $result = DB::transaction(function () use ($validated, $customer, $rental, $tglAmbil, $tglKembali, $mulaiDt, $berakhirDt, $lamaSewa) {
                $keranjangRows = DB::table('keranjang')
                    ->join('produks', 'produks.id', '=', 'keranjang.produk_id')
                    ->where('keranjang.customer_id', $customer->id)
                    ->where('produks.rental_id', $rental->id)
                    ->where('produks.status', 'aktif')
                    ->whereIn('keranjang.id', $validated['keranjang_ids'])
                    ->lockForUpdate()
                    ->get([
                        'keranjang.id as keranjang_id',
                        'keranjang.jumlah',
                        'produks.id as produk_id',
                        'produks.nama_produk',
                        'produks.harga',
                        'produks.stok',
                        'produks.jeda',
                    ]);

                if ($keranjangRows->isEmpty()) {
                    throw new \RuntimeException('Item di keranjang sudah berubah atau tidak tersedia.');
                }

                $totalHarga   = 0;
                $detailRows   = [];
                $midtransItem = [];

                foreach ($keranjangRows as $row) {
                    $tersedia = $this->getAvailableStockForRange(
                        (int) $row->produk_id,
                        (int) $row->stok,
                        (int) $row->jeda,
                        $tglAmbil,
                        $tglKembali
                    );

                    if ((int) $row->jumlah > $tersedia) {
                        throw new \RuntimeException(
                            "Stok \"{$row->nama_produk}\" pada jadwal tersebut hanya tersisa {$tersedia} unit (termasuk jadwal lain & jeda perawatan)."
                        );
                    }

                    $hargaPerUnitTotal = (int) $row->harga * $lamaSewa;
                    $itemSubtotal      = $hargaPerUnitTotal * (int) $row->jumlah;
                    $totalHarga       += $itemSubtotal;

                    $detailRows[] = [
                        'produk_id'   => (int) $row->produk_id,
                        'jumlah'      => (int) $row->jumlah,
                        'hari'        => $lamaSewa,
                        'total_harga' => $itemSubtotal,
                    ];

                    $midtransItem[] = [
                        'id'       => 'PRD-' . $row->produk_id,
                        'price'    => $hargaPerUnitTotal,
                        'quantity' => (int) $row->jumlah,
                        'name'     => Str::limit("{$row->nama_produk} ({$lamaSewa}h)", 50, ''),
                    ];
                }

                // Voucher belum diaktifkan (disiapkan default null & 0)
                $voucherId       = null;
                $totalDiskon     = 0;
                $layanan         = $this->getPlatformServiceFee($totalHarga);
                $komisiPersen    = $this->getRentalCommissionPercent((int) $rental->id, (int) $rental->owner_id);
                $totalKomisi     = (int) round(($totalHarga - $totalDiskon) * ($komisiPersen / 100));
                $totalBayar      = max(0, ($totalHarga - $totalDiskon) + $layanan);
                $ownerPemasukan  = max(0, ($totalHarga - $totalDiskon) - $totalKomisi);

                if ($layanan > 0) {
                    $midtransItem[] = [
                        'id'       => 'LAYANAN',
                        'price'    => $layanan,
                        'quantity' => 1,
                        'name'     => 'Biaya Layanan Platform',
                    ];
                }

                $kodeBooking = $this->generateUniqueCode('RMB', 'transaksis', 'kode_booking');
                $now         = now();

                $transaksiId = DB::table('transaksis')->insertGetId([
                    'customer_id'        => $customer->id,
                    'rental_id'          => $rental->id,
                    'voucher_id'         => $voucherId,
                    'kode_booking'       => $kodeBooking,
                    'mulai'              => $mulaiDt,
                    'berakhir'           => $berakhirDt,
                    'total_hari'         => (string) $lamaSewa,
                    'total_harga'        => $totalHarga,
                    'total_diskon'       => $totalDiskon,
                    'layanan'            => $layanan,
                    'komisi'             => (string) $komisiPersen,
                    'total_komisi'       => $totalKomisi,
                    'total_bayar'        => $totalBayar,
                    'owner_pemasukan'    => $ownerPemasukan,
                    'status'             => 'menunggu_pembayaran',
                    'qr_pengambilan'     => null,
                    'waktu_pengambilan'  => null,
                    'poto_pengambilan'   => null,
                    'poto_pengembalian'  => null,
                    'waktu_pengembalian' => null,
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]);

                foreach ($detailRows as &$d) {
                    $d['transaksi_id'] = $transaksiId;
                    $d['created_at']   = $now;
                    $d['updated_at']   = $now;
                }
                unset($d);

                DB::table('detail_item')->insert($detailRows);

                // Buat record di tabel payments (polimorfik Midtrans)
                $midtransOrderId = 'SEWA-' . $kodeBooking . '-' . strtoupper(Str::random(4));
                $expiredAt       = $now->copy()->addHours(2);

                $paymentId = DB::table('payments')->insertGetId([
                    'user_id'             => Auth::id(),
                    'payable_type'        => self::PAYABLE_TYPE,
                    'payable_id'          => $transaksiId,
                    'midtrans_order_id'   => $midtransOrderId,
                    'snap_token'          => null,
                    'gross_amount'        => (int) $totalBayar,
                    'payment_type'        => null,
                    'transaction_status'  => 'pending',
                    'raw_webhook_payload' => null,
                    'paid_at'             => null,
                    'expired_at'          => $expiredAt,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);

                // Bersihkan item terkait dari keranjang
                DB::table('keranjang')
                    ->where('customer_id', $customer->id)
                    ->whereIn('id', $keranjangRows->pluck('keranjang_id'))
                    ->delete();

                return [
                    'kode_booking'      => $kodeBooking,
                    'payment_id'        => $paymentId,
                    'midtrans_order_id' => $midtransOrderId,
                    'gross_amount'      => (int) $totalBayar,
                    'items'             => $midtransItem,
                ];
            });

            // Request Midtrans Snap Token setelah transaksi DB commit
            $snapToken = $this->createMidtransSnapToken(
                $result['midtrans_order_id'],
                $result['gross_amount'],
                $result['items'],
                $customer
            );

            if ($snapToken) {
                DB::table('payments')
                    ->where('id', $result['payment_id'])
                    ->update([
                        'snap_token' => $snapToken,
                        'updated_at' => now(),
                    ]);
            }

            return redirect()
                ->route('pesanan.detail', ['kode' => $result['kode_booking'], 'autopay' => 1])
                ->with('sukses', 'Booking berhasil dibuat! Selesaikan pembayaran melalui Midtrans sebelum batas waktu berakhir.');
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    // ==================== HELPER INTERNAL ====================

    private function createMidtransSnapToken(string $orderId, int $grossAmount, array $itemDetails, object $customer): ?string
    {
        $serverKey = $this->getMidtransServerKey();
        if (empty($serverKey) || $grossAmount <= 0) {
            return null;
        }

        $isProd = $this->isMidtransProduction();
        $url    = $isProd
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->post($url, [
                    'transaction_details' => [
                        'order_id'     => $orderId,
                        'gross_amount' => $grossAmount,
                    ],
                    'item_details' => $itemDetails,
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

            if ($response->successful()) {
                return $response->json('token');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return null;
    }

    /**
     * Cek sisa stok pada rentang tanggal + hari jeda perawatan berdasarkan transaksis & detail_item
     */
    private function getAvailableStockForRange(
        int $produkId,
        int $stokTotal,
        int $jedaProduk,
        Carbon $reqStart,
        Carbon $reqEnd
    ): int {
        if ($stokTotal <= 0) {
            return 0;
        }

        $blockingStatuses = [
            'menunggu_pembayaran',
            'menunggu_konfirmasi',
            'siap_diambil',
            'sedang_disewa',
            'terlambat',
        ];

        $bookings = DB::table('detail_item')
            ->join('transaksis', 'transaksis.id', '=', 'detail_item.transaksi_id')
            ->where('detail_item.produk_id', $produkId)
            ->whereIn('transaksis.status', $blockingStatuses)
            ->get([
                'detail_item.jumlah',
                'transaksis.mulai',
                'transaksis.berakhir',
            ]);

        $reqEndWithJeda = $reqEnd->copy()->addDays(max(0, $jedaProduk));
        $terpakai       = 0;

        foreach ($bookings as $b) {
            $bStart       = Carbon::parse($b->mulai)->startOfDay();
            $bEndWithJeda = Carbon::parse($b->berakhir)->startOfDay()->addDays(max(0, $jedaProduk));

            if ($bStart->lte($reqEndWithJeda) && $bEndWithJeda->gte($reqStart)) {
                $terpakai += (int) $b->jumlah;
            }
        }

        return max(0, $stokTotal - $terpakai);
    }

    /**
     * Otomatis batalkan transaksi menunggu_pembayaran yang melewati expired_at di payments
     */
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
            ->update([
                'transaction_status' => 'expire',
                'updated_at'         => now(),
            ]);

        DB::table('transaksis')
            ->whereIn('id', $expired->pluck('payable_id'))
            ->where('status', 'menunggu_pembayaran')
            ->update([
                'status'     => 'dibatalkan',
                'updated_at' => now(),
            ]);
    }

    private function getRentalCommissionPercent(int $rentalId, int $ownerId): float
    {
        $komisi = DB::table('owner_langganan')
            ->join('paket_langganan', 'paket_langganan.id', '=', 'owner_langganan.paket_langganan_id')
            ->where('owner_langganan.rental_id', $rentalId)
            ->where('owner_langganan.owner_id', $ownerId)
            ->where('owner_langganan.status', 'aktif')
            ->where(function ($q) {
                $q->whereNull('owner_langganan.berakhir')
                  ->orWhere('owner_langganan.berakhir', '>=', now());
            })
            ->orderByDesc('owner_langganan.id')
            ->value('paket_langganan.komisi');

        if ($komisi !== null) {
            return (float) $komisi;
        }

        // Fallback ke pengaturan sistem bila rental belum berlangganan paket
        $defaultKomisi = Schema::hasTable('pengaturan_sistems')
            ? DB::table('pengaturan_sistems')->whereIn('key', ['komisi_default', 'komisi_platform', 'komisi'])->value('value')
            : null;

        return is_numeric($defaultKomisi) ? (float) $defaultKomisi : 0.0;
    }

    private function getPlatformServiceFee(int $totalHarga): int
    {
        if (!Schema::hasTable('pengaturan_sistems')) {
            return 0;
        }

        $val = DB::table('pengaturan_sistems')
            ->whereIn('key', ['biaya_layanan', 'biaya_admin', 'layanan'])
            ->value('value');

        return is_numeric($val) && (int) $val > 0 ? (int) $val : 0;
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

    private function generateUniqueCode(string $prefix, string $table, string $column): string
    {
        do {
            $code = $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
        } while (DB::table($table)->where($column, $code)->exists());

        return $code;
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

    private function makeInitials(?string $text): string
    {
        $words = preg_split('/\s+/', trim($text ?: 'MR'));
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($text ?: 'MR', 0, 2));
    }
}
