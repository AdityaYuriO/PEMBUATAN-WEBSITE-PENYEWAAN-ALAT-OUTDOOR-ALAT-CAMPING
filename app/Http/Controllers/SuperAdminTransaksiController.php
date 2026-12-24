<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;


class SuperAdminTransaksiController extends Controller
{
    private const TRX_PAYABLE_TYPES = [
        'App\\Models\\Transaksi',
        'App\\Models\\transaksi',
    ];

    private const DENDA_PAYABLE_TYPES = [
        'App\\Models\\Denda',
        'App\\Models\\denda',
    ];

    /**
     * Daftar & Audit Riwayat Transaksi Lintas Semua Rental
     */
    public function index(Request $request)
    {
        $filter = $this->resolveFilter($request);

        $rentals = Schema::hasTable('rentals')
            ? DB::table('rentals')->orderBy('nama_usaha')->get(['id', 'nama_usaha', 'kode_rental'])
            : collect();

        // Base query (tanpa filter status, untuk hitung badge tiap tab status)
        $baseWithoutStatus = $this->buildFilteredQuery($filter, false);

        $statusRows = (clone $baseWithoutStatus)
            ->select('transaksis.status', DB::raw('COUNT(*) as qty'))
            ->groupBy('transaksis.status')
            ->pluck('qty', 'status');

        $counts = [
            'semua'               => (int) $statusRows->sum(),
            'menunggu_pembayaran' => (int) ($statusRows['menunggu_pembayaran'] ?? 0),
            'menunggu_konfirmasi' => (int) ($statusRows['menunggu_konfirmasi'] ?? 0),
            'siap_diambil'        => (int) ($statusRows['siap_diambil'] ?? 0),
            'sedang_disewa'       => (int) ($statusRows['sedang_disewa'] ?? 0),
            'terlambat'           => (int) ($statusRows['terlambat'] ?? 0),
            'komplain'            => (int) ($statusRows['komplain'] ?? 0),
            'selesai'             => (int) ($statusRows['selesai'] ?? 0),
            'dibatalkan'          => (int) ($statusRows['dibatalkan'] ?? 0),
        ];

        // Query final dengan filter status
        $filteredQuery = $this->buildFilteredQuery($filter, true);

        // Ringkasan KPI sesuai filter aktif
        $kpiAgg = (clone $filteredQuery)
            ->selectRaw("
                COUNT(transaksis.id) as total_transaksi,
                COALESCE(SUM(CASE WHEN transaksis.status NOT IN ('menunggu_pembayaran', 'dibatalkan') THEN transaksis.total_bayar ELSE 0 END), 0) as total_nilai,
                COALESCE(SUM(CASE WHEN transaksis.status IN ('siap_diambil', 'sedang_disewa', 'terlambat') THEN 1 ELSE 0 END), 0) as total_aktif,
                COALESCE(SUM(CASE WHEN transaksis.status IN ('terlambat', 'komplain') THEN 1 ELSE 0 END), 0) as total_perhatian
            ")
            ->first();

        $transaksis = (clone $filteredQuery)
            ->orderByDesc('transaksis.created_at')
            ->paginate(15, [
                'transaksis.*',
                'rentals.nama_usaha',
                'rentals.kode_rental',
                'customers.nama_lengkap as customer_nama',
                'customers.no_tel as customer_tel',
            ])
            ->withQueryString();

        $trxIds = $transaksis->getCollection()->pluck('id');

        // Batch load: item sewa, payment terbaru, denda, dan komplain
        $itemsByTrx = $trxIds->isNotEmpty()
            ? DB::table('detail_item')
                ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
                ->whereIn('detail_item.transaksi_id', $trxIds)
                ->get([
                    'detail_item.transaksi_id',
                    'detail_item.jumlah',
                    'produks.nama_produk',
                ])
                ->groupBy('transaksi_id')
            : collect();

        $paymentsByTrx = $trxIds->isNotEmpty()
            ? DB::table('payments')
                ->whereIn('payable_type', self::TRX_PAYABLE_TYPES)
                ->whereIn('payable_id', $trxIds)
                ->orderByDesc('id')
                ->get([
                    'payable_id',
                    'midtrans_order_id',
                    'payment_type',
                    'transaction_status',
                    'paid_at',
                ])
                ->groupBy('payable_id')
                ->map(fn ($group) => $group->first())
            : collect();

        $dendasByTrx = ($trxIds->isNotEmpty() && Schema::hasTable('denda'))
            ? DB::table('denda')
                ->whereIn('transaksi_id', $trxIds)
                ->selectRaw("
                    transaksi_id,
                    COUNT(*) as total_denda,
                    COALESCE(SUM(harga), 0) as nominal_denda,
                    SUM(CASE WHEN status IN ('menunggu_pembayaran', 'sengketa') THEN 1 ELSE 0 END) as denda_belum_lunas
                ")
                ->groupBy('transaksi_id')
                ->get()
                ->keyBy('transaksi_id')
            : collect();

        $komplainsByTrx = ($trxIds->isNotEmpty() && Schema::hasTable('komplains'))
            ? DB::table('komplains')
                ->whereIn('transaksi_id', $trxIds)
                ->selectRaw("
                    transaksi_id,
                    COUNT(*) as total_komplain,
                    SUM(CASE WHEN eskalasi_admin = 1 THEN 1 ELSE 0 END) as ada_eskalasi,
                    SUM(CASE WHEN status NOT IN ('selesai', 'ditolak') THEN 1 ELSE 0 END) as komplain_aktif
                ")
                ->groupBy('transaksi_id')
                ->get()
                ->keyBy('transaksi_id')
            : collect();

        // Format tiap baris agar siap pakai di Blade
        $transaksis->getCollection()->transform(function ($row) use ($itemsByTrx, $paymentsByTrx, $dendasByTrx, $komplainsByTrx) {
            $items    = $itemsByTrx->get($row->id, collect());
            $first    = $items->first();
            $payment  = $paymentsByTrx->get($row->id);
            $denda    = $dendasByTrx->get($row->id);
            $komplain = $komplainsByTrx->get($row->id);

            $row->status_meta      = $this->statusMeta((string) $row->status);
            $row->payment_meta     = $this->paymentStatusMeta($payment->transaction_status ?? null);
            $row->payment          = $payment;
            $row->item_utama       = $first ? $first->nama_produk : '-';
            $row->item_lainnya     = max(0, $items->count() - 1);
            $row->total_unit       = (int) $items->sum('jumlah');
            $row->denda_info       = $denda;
            $row->komplain_info    = $komplain;
            $row->mulai_fmt        = $row->mulai ? Carbon::parse($row->mulai)->locale('id')->translatedFormat('d M Y, H:i') : '-';
            $row->berakhir_fmt     = $row->berakhir ? Carbon::parse($row->berakhir)->locale('id')->translatedFormat('d M Y, H:i') : '-';
            $row->created_fmt      = $row->created_at ? Carbon::parse($row->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-';
            $row->platform_revenue = (float) $row->total_komisi + (float) $row->layanan;

            return $row;
        });

        return view('superAdmin.transaksi.index', array_merge($this->getSidebarBadges(), [
            'filter'     => $filter,
            'rentals'    => $rentals,
            'counts'     => $counts,
            'kpi'        => [
                'total_transaksi' => (int) ($kpiAgg->total_transaksi ?? 0),
                'total_nilai'     => (float) ($kpiAgg->total_nilai ?? 0),
                'total_aktif'     => (int) ($kpiAgg->total_aktif ?? 0),
                'total_perhatian' => (int) ($kpiAgg->total_perhatian ?? 0),
            ],
            'transaksis' => $transaksis,
        ]));
    }

    /**
     * Halaman Detail Audit Satu Transaksi
     */
    public function show($id)
    {
        $transaksi = DB::table('transaksis')
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.id', $id)
            ->first([
                'transaksis.*',
                'rentals.nama_usaha',
                'rentals.kode_rental',
                'rentals.alamat as rental_alamat',
                'rentals.no_whatsapp as rental_wa',
                'rentals.email as rental_email',
                'customers.id as customer_pk',
                'customers.nama_lengkap as customer_nama',
                'customers.no_tel as customer_tel',
                'customers.email as customer_email',
                'customers.alamat as customer_alamat',
                'customers.identitas as customer_identitas',
                'customers.nomor_identitas as customer_nomor_identitas',
                'customers.foto_identitas as customer_foto_identitas',
                'customers.foto_diri as customer_foto_diri',
                'customers.nama_kontak_darurat',
                'customers.hub_kontak_darurat',
                'customers.no_tel_kontak_darurat',
            ]);

        abort_if(!$transaksi, 404, 'Transaksi tidak ditemukan.');

        // Rincian alat yang disewa
        $items = DB::table('detail_item')
            ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
            ->where('detail_item.transaksi_id', $transaksi->id)
            ->get([
                'detail_item.*',
                'produks.nama_produk',
                'produks.harga as harga_satuan',
                'produks.foto as produk_foto',
            ])
            ->map(function ($item) {
                $item->foto_url = $this->resolveAssetUrl($item->produk_foto);
                return $item;
            });

        // Voucher (jika dipakai)
        $voucherLabel = null;
        if (!empty($transaksi->voucher_id) && Schema::hasTable('vouchers')) {
            $v = DB::table('vouchers')->where('id', $transaksi->voucher_id)->first();
            if ($v) {
                $voucherLabel = $v->kode ?? $v->kode_voucher ?? $v->nama ?? ('Voucher #' . $transaksi->voucher_id);
            }
        }

        // Semua log pembayaran Midtrans untuk transaksi ini
        $payments = DB::table('payments')
            ->whereIn('payable_type', self::TRX_PAYABLE_TYPES)
            ->where('payable_id', $transaksi->id)
            ->orderByDesc('id')
            ->get()
            ->map(function ($p) {
                $p->status_meta = $this->paymentStatusMeta($p->transaction_status);
                $p->paid_fmt    = $p->paid_at ? Carbon::parse($p->paid_at)->locale('id')->translatedFormat('d M Y, H:i') : null;
                $p->created_fmt = $p->created_at ? Carbon::parse($p->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-';
                return $p;
            });

        // Denda & log pembayaran denda
        $dendas = Schema::hasTable('denda')
            ? DB::table('denda')
                ->where('transaksi_id', $transaksi->id)
                ->orderByDesc('id')
                ->get()
            : collect();

        $dendaPayments = $dendas->isNotEmpty()
            ? DB::table('payments')
                ->whereIn('payable_type', self::DENDA_PAYABLE_TYPES)
                ->whereIn('payable_id', $dendas->pluck('id'))
                ->orderByDesc('id')
                ->get()
                ->groupBy('payable_id')
                ->map(fn ($g) => $g->first())
            : collect();

        $dendas->transform(function ($d) use ($dendaPayments) {
            $d->foto_url    = $this->resolveAssetUrl($d->foto);
            $d->payment     = $dendaPayments->get($d->id);
            $d->created_fmt = $d->created_at ? Carbon::parse($d->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-';
            return $d;
        });

        // Komplain terkait transaksi ini
        $komplains = Schema::hasTable('komplains')
            ? DB::table('komplains')
                ->where('transaksi_id', $transaksi->id)
                ->orderByDesc('id')
                ->get()
                ->map(function ($k) {
                    $k->created_fmt = $k->created_at ? Carbon::parse($k->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-';
                    $k->selesai_fmt = $k->tanggal_selesai ? Carbon::parse($k->tanggal_selesai)->locale('id')->translatedFormat('d M Y, H:i') : null;
                    return $k;
                })
            : collect();

        // Bangun timeline jejak audit transaksi
        $latestSettledPayment = $payments->firstWhere('transaction_status', 'settlement');
        $timeline = [
            [
                'label' => 'Booking Dibuat',
                'time'  => $transaksi->created_at ? Carbon::parse($transaksi->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-',
                'done'  => true,
                'note'  => 'Kode ' . $transaksi->kode_booking,
            ],
            [
                'label' => 'Pembayaran Midtrans',
                'time'  => $latestSettledPayment ? ($latestSettledPayment->paid_fmt ?: $latestSettledPayment->created_fmt) : 'Belum lunas',
                'done'  => (bool) $latestSettledPayment,
                'note'  => $latestSettledPayment ? strtoupper(str_replace('_', ' ', (string) $latestSettledPayment->payment_type)) : 'Menunggu settlement',
            ],
            [
                'label' => 'Pengambilan Alat (Check-out)',
                'time'  => $transaksi->waktu_pengambilan ? Carbon::parse($transaksi->waktu_pengambilan)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum diambil',
                'done'  => !empty($transaksi->waktu_pengambilan),
                'note'  => !empty($transaksi->poto_pengambilan) ? 'Bukti foto tersimpan' : 'Belum ada bukti pengambilan',
            ],
            [
                'label' => 'Pengembalian Alat (Check-in)',
                'time'  => $transaksi->waktu_pengembalian ? Carbon::parse($transaksi->waktu_pengembalian)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum dikembalikan',
                'done'  => !empty($transaksi->waktu_pengembalian),
                'note'  => !empty($transaksi->poto_pengembalian) ? 'Bukti foto tersimpan' : 'Belum ada bukti pengembalian',
            ],
        ];

        return view('superAdmin.transaksi.show', array_merge($this->getSidebarBadges(), [
            'transaksi'      => $transaksi,
            'statusMeta'     => $this->statusMeta((string) $transaksi->status),
            'items'          => $items,
            'voucherLabel'   => $voucherLabel,
            'payments'       => $payments,
            'dendas'         => $dendas,
            'komplains'      => $komplains,
            'timeline'       => $timeline,
            'fotoAmbilUrl'   => $this->resolveAssetUrl($transaksi->poto_pengambilan),
            'fotoKembaliUrl' => $this->resolveAssetUrl($transaksi->poto_pengembalian),
            'fotoKtpUrl'     => $this->resolveAssetUrl($transaksi->customer_foto_identitas),
            'fotoDiriUrl'    => $this->resolveAssetUrl($transaksi->customer_foto_diri),
            'waCustomerUrl'  => $this->buildWaUrl($transaksi->customer_tel, "Halo {$transaksi->customer_nama}, kami dari Tim Super Admin RimbaRent terkait transaksi {$transaksi->kode_booking}."),
            'waRentalUrl'    => $this->buildWaUrl($transaksi->rental_wa, "Halo {$transaksi->nama_usaha}, kami dari Tim Super Admin RimbaRent terkait transaksi {$transaksi->kode_booking}."),
        ]));
    }

    /**
     * Export Riwayat Transaksi sesuai filter aktif ke CSV
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filter = $this->resolveFilter($request);

        $rows = $this->buildFilteredQuery($filter, true)
            ->orderByDesc('transaksis.created_at')
            ->get([
                'transaksis.*',
                'rentals.nama_usaha',
                'customers.nama_lengkap as customer_nama',
                'customers.no_tel as customer_tel',
            ]);

        $trxIds = $rows->pluck('id');

        $paymentsByTrx = $trxIds->isNotEmpty()
            ? DB::table('payments')
                ->whereIn('payable_type', self::TRX_PAYABLE_TYPES)
                ->whereIn('payable_id', $trxIds)
                ->orderByDesc('id')
                ->get(['payable_id', 'midtrans_order_id', 'payment_type', 'transaction_status', 'paid_at'])
                ->groupBy('payable_id')
                ->map(fn ($g) => $g->first())
            : collect();

        $filename = 'riwayat-transaksi-rimbarent-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows, $paymentsByTrx) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Kode Booking',
                'Tanggal Dibuat',
                'Mitra Rental',
                'Penyewa',
                'No. Telp Penyewa',
                'Mulai Sewa',
                'Berakhir Sewa',
                'Durasi (Hari)',
                'Status Transaksi',
                'Midtrans Order ID',
                'Status Bayar',
                'Metode Bayar',
                'Total Harga Sewa',
                'Diskon',
                'Biaya Layanan',
                'Komisi Platform',
                'Total Bayar',
                'Hak Bersih Mitra',
                'Waktu Pengambilan',
                'Waktu Pengembalian',
            ]);

            foreach ($rows as $r) {
                $pay = $paymentsByTrx->get($r->id);
                fputcsv($out, [
                    $r->kode_booking,
                    $r->created_at ? Carbon::parse($r->created_at)->format('Y-m-d H:i') : '-',
                    $r->nama_usaha,
                    $r->customer_nama,
                    $r->customer_tel ? ("'" . $r->customer_tel) : '-',
                    $r->mulai ? Carbon::parse($r->mulai)->format('Y-m-d H:i') : '-',
                    $r->berakhir ? Carbon::parse($r->berakhir)->format('Y-m-d H:i') : '-',
                    (int) $r->total_hari,
                    $r->status,
                    $pay->midtrans_order_id ?? '-',
                    $pay->transaction_status ?? 'belum_bayar',
                    $pay->payment_type ?? '-',
                    (int) round((float) $r->total_harga),
                    (int) round((float) $r->total_diskon),
                    (int) round((float) $r->layanan),
                    (int) round((float) $r->total_komisi),
                    (int) round((float) $r->total_bayar),
                    (int) round((float) $r->owner_pemasukan),
                    $r->waktu_pengambilan ? Carbon::parse($r->waktu_pengambilan)->format('Y-m-d H:i') : '-',
                    $r->waktu_pengembalian ? Carbon::parse($r->waktu_pengembalian)->format('Y-m-d H:i') : '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // ==================== HELPER INTERNAL ====================

    private function resolveFilter(Request $request): array
    {
        $allowedStatus = [
            'semua',
            'menunggu_pembayaran',
            'menunggu_konfirmasi',
            'siap_diambil',
            'sedang_disewa',
            'terlambat',
            'komplain',
            'selesai',
            'dibatalkan',
        ];

        $status = (string) $request->query('status', 'semua');
        if (!in_array($status, $allowedStatus, true)) {
            $status = 'semua';
        }

        $flag = (string) $request->query('flag', '');
        if (!in_array($flag, ['', 'bermasalah', 'ada_denda', 'ada_komplain'], true)) {
            $flag = '';
        }

        $rentalId  = $request->query('rental_id');
        $rentalId  = is_numeric($rentalId) ? (int) $rentalId : null;
        $q         = trim((string) $request->query('q', ''));
        $startDate = trim((string) $request->query('start_date', ''));
        $endDate   = trim((string) $request->query('end_date', ''));

        $start = null;
        $end   = null;

        if ($startDate !== '') {
            try {
                $start = Carbon::parse($startDate)->startOfDay();
            } catch (\Throwable $e) {
                $startDate = '';
            }
        }
        if ($endDate !== '') {
            try {
                $end = Carbon::parse($endDate)->endOfDay();
            } catch (\Throwable $e) {
                $endDate = '';
            }
        }

        if ($start && $end && $start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
            [$startDate, $endDate] = [$start->format('Y-m-d'), $end->format('Y-m-d')];
        }

        return [
            'status'     => $status,
            'flag'       => $flag,
            'rental_id'  => $rentalId,
            'q'          => $q,
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'start'      => $start,
            'end'        => $end,
        ];
    }

    private function buildFilteredQuery(array $filter, bool $applyStatus = true)
    {
        $query = DB::table('transaksis')
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id');

        if ($applyStatus && $filter['status'] !== 'semua') {
            $query->where('transaksis.status', $filter['status']);
        }

        if ($filter['rental_id']) {
            $query->where('transaksis.rental_id', $filter['rental_id']);
        }

        if ($filter['start']) {
            $query->where('transaksis.created_at', '>=', $filter['start']);
        }
        if ($filter['end']) {
            $query->where('transaksis.created_at', '<=', $filter['end']);
        }

        if ($filter['flag'] === 'ada_denda' && Schema::hasTable('denda')) {
            $query->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('denda')
                    ->whereColumn('denda.transaksi_id', 'transaksis.id');
            });
        } elseif ($filter['flag'] === 'ada_komplain' && Schema::hasTable('komplains')) {
            $query->whereExists(function ($sub) {
                $sub->select(DB::raw(1))
                    ->from('komplains')
                    ->whereColumn('komplains.transaksi_id', 'transaksis.id');
            });
        } elseif ($filter['flag'] === 'bermasalah') {
            $query->where(function ($w) {
                $w->whereIn('transaksis.status', ['terlambat', 'komplain']);
                if (Schema::hasTable('denda')) {
                    $w->orWhereExists(function ($sub) {
                        $sub->select(DB::raw(1))
                            ->from('denda')
                            ->whereColumn('denda.transaksi_id', 'transaksis.id')
                            ->whereIn('denda.status', ['menunggu_pembayaran', 'sengketa']);
                    });
                }
            });
        }

        if ($filter['q'] !== '') {
            $like = '%' . $filter['q'] . '%';
            $query->where(function ($w) use ($like) {
                $w->where('transaksis.kode_booking', 'like', $like)
                  ->orWhere('rentals.nama_usaha', 'like', $like)
                  ->orWhere('customers.nama_lengkap', 'like', $like)
                  ->orWhere('customers.no_tel', 'like', $like)
                  ->orWhereExists(function ($sub) use ($like) {
                      $sub->select(DB::raw(1))
                          ->from('payments')
                          ->whereColumn('payments.payable_id', 'transaksis.id')
                          ->whereIn('payments.payable_type', self::TRX_PAYABLE_TYPES)
                          ->where('payments.midtrans_order_id', 'like', $like);
                  });
            });
        }

        return $query;
    }

    private function statusMeta(string $status): array
    {
        return match ($status) {
            'menunggu_pembayaran' => ['label' => 'Menunggu Bayar', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'menunggu_konfirmasi' => ['label' => 'Perlu Konfirmasi', 'badge' => 'bg-blue-50 text-blue-700 border-blue-200'],
            'siap_diambil'        => ['label' => 'Siap Diambil', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'sedang_disewa'       => ['label' => 'Sedang Disewa', 'badge' => 'bg-rimba-primary text-white border-rimba-primary'],
            'terlambat'           => ['label' => 'Terlambat', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'selesai'             => ['label' => 'Selesai', 'badge' => 'bg-rimba-soft text-rimba-primary border-emerald-200'],
            'komplain'            => ['label' => 'Komplain', 'badge' => 'bg-orange-50 text-orange-700 border-orange-200'],
            'dibatalkan'          => ['label' => 'Dibatalkan', 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
            default               => ['label' => ucwords(str_replace('_', ' ', $status)), 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
        };
    }

    private function paymentStatusMeta(?string $status): array
    {
        return match ($status) {
            'settlement', 'capture' => ['label' => 'Lunas (Settlement)', 'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
            'pending'               => ['label' => 'Pending Midtrans', 'badge' => 'bg-amber-50 text-amber-700 border-amber-200'],
            'expire'                => ['label' => 'Kedaluwarsa', 'badge' => 'bg-slate-100 text-slate-600 border-slate-200'],
            'cancel', 'deny'        => ['label' => 'Gagal / Batal', 'badge' => 'bg-red-50 text-red-700 border-red-200'],
            'refund'                => ['label' => 'Refund', 'badge' => 'bg-purple-50 text-purple-700 border-purple-200'],
            default                 => ['label' => 'Belum Ada Payment', 'badge' => 'bg-slate-50 text-slate-500 border-slate-200'],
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

    private function buildWaUrl(?string $phone, string $message): ?string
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
        return strlen($digits) >= 10
            ? 'https://wa.me/' . $digits . '?text=' . rawurlencode($message)
            : null;
    }

    private function getSidebarBadges(): array
    {
        $pendingVerifikasi = Schema::hasTable('rentals')
            ? DB::table('rentals')->whereIn('status', ['pending', 'menunggu', 'menunggu_verifikasi'])->count()
            : 0;

        $pendingKomplain = Schema::hasTable('komplains')
            ? DB::table('komplains')->whereIn('status', ['baru', 'proses'])->count()
            : 0;

        $pendingPenarikan = Schema::hasTable('penarikan')
            ? DB::table('penarikan')->whereIn('status', ['diajukan', 'diproses'])->count()
            : 0;

        return [
            'pendingVerifikasi' => $pendingVerifikasi,
            'pendingKomplain'   => $pendingKomplain,
            'pendingPenarikan'  => $pendingPenarikan,
        ];
    }
}
