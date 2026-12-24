<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SuperAdminLaporanController extends Controller
{
    private const EXCLUDED_TRX_STATUSES = ['menunggu_pembayaran', 'dibatalkan'];
    private const LANGGANAN_PAYABLE_TYPES = [
        'App\\Models\\OwnerLangganan',
        'App\\Models\\ownerLangganan',
    ];

    /**
     * Halaman Laporan Keuangan Super Admin
     */
    public function index(Request $request)
    {
        $filter = $this->resolveFilter($request);
        $activeTab = in_array($request->query('tab'), ['mitra', 'langganan', 'arus_kas'], true)
            ? $request->query('tab')
            : 'mitra';

        $rentals = Schema::hasTable('rentals')
            ? DB::table('rentals')->orderBy('nama_usaha')->get(['id', 'nama_usaha', 'kode_rental'])
            : collect();

        $selectedRentalName = $filter['rental_id']
            ? ($rentals->firstWhere('id', $filter['rental_id'])->nama_usaha ?? 'Toko Terpilih')
            : 'Semua Mitra Rental';

        // ==================== 1. KPI TRANSAKSI SEWA ====================
        $trxBase = $this->transaksiBaseQuery($filter);

        $trxAgg = (clone $trxBase)
            ->selectRaw('
                COUNT(transaksis.id) as jumlah_transaksi,
                COALESCE(SUM(transaksis.total_harga), 0) as total_sewa_kotor,
                COALESCE(SUM(transaksis.total_diskon), 0) as total_diskon,
                COALESCE(SUM(transaksis.total_bayar), 0) as total_gmv,
                COALESCE(SUM(transaksis.total_komisi), 0) as total_komisi,
                COALESCE(SUM(transaksis.layanan), 0) as total_layanan,
                COALESCE(SUM(transaksis.owner_pemasukan), 0) as total_hak_mitra
            ')
            ->first();

        $totalGmv        = (float) ($trxAgg->total_gmv ?? 0);
        $totalKomisi     = (float) ($trxAgg->total_komisi ?? 0);
        $totalLayanan    = (float) ($trxAgg->total_layanan ?? 0);
        $totalHakMitra   = (float) ($trxAgg->total_hak_mitra ?? 0);
        $totalDiskon     = (float) ($trxAgg->total_diskon ?? 0);
        $jumlahTransaksi = (int) ($trxAgg->jumlah_transaksi ?? 0);

        // ==================== 2. KPI LANGGANAN MITRA ====================
        $langgananAgg = $this->langgananPaymentBaseQuery($filter)
            ->selectRaw('
                COUNT(payments.id) as jumlah_pembayaran,
                COALESCE(SUM(payments.gross_amount), 0) as total_langganan
            ')
            ->first();

        $totalLangganan   = (float) ($langgananAgg->total_langganan ?? 0);
        $jumlahLangganan  = (int) ($langgananAgg->jumlah_pembayaran ?? 0);
        $pendapatanPlatform = $totalKomisi + $totalLayanan + $totalLangganan;

        $langgananAktifCount = Schema::hasTable('owner_langganan')
            ? DB::table('owner_langganan')
                ->when($filter['rental_id'], fn ($q) => $q->where('rental_id', $filter['rental_id']))
                ->where('status', 'aktif')
                ->where(function ($q) {
                    $q->whereNull('berakhir')->orWhere('berakhir', '>=', now());
                })
                ->count()
            : 0;

        // ==================== 3. POSISI ESCROW, SALDO & PENARIKAN ====================
        $rentalSaldoAgg = Schema::hasTable('rentals')
            ? DB::table('rentals')
                ->when($filter['rental_id'], fn ($q) => $q->where('id', $filter['rental_id']))
                ->selectRaw('
                    COALESCE(SUM(pembayaran_tertunda), 0) as total_escrow,
                    COALESCE(SUM(saldo), 0) as total_saldo_mitra
                ')
                ->first()
            : null;

        $totalEscrow     = (float) ($rentalSaldoAgg->total_escrow ?? 0);
        $totalSaldoMitra = (float) ($rentalSaldoAgg->total_saldo_mitra ?? 0);

        $penarikanRows = $this->penarikanBaseQuery($filter)
            ->select('penarikan.status', DB::raw('COUNT(*) as qty'), DB::raw('COALESCE(SUM(penarikan.jumlah), 0) as nominal'))
            ->groupBy('penarikan.status')
            ->get()
            ->keyBy('status');

        $totalDicairkan        = (float) ($penarikanRows->get('selesai')->nominal ?? 0);
        $jumlahDicairkan       = (int) ($penarikanRows->get('selesai')->qty ?? 0);
        $totalPenarikanPending = (float) (($penarikanRows->get('diajukan')->nominal ?? 0) + ($penarikanRows->get('diproses')->nominal ?? 0));
        $jumlahPenarikanPending = (int) (($penarikanRows->get('diajukan')->qty ?? 0) + ($penarikanRows->get('diproses')->qty ?? 0));

        // ==================== 4. RINGKASAN DENDA ====================
        $totalDendaLunas   = 0.0;
        $totalDendaPending = 0.0;
        $jumlahDendaLunas  = 0;

        if (Schema::hasTable('denda')) {
            $dendaRows = DB::table('denda')
                ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
                ->when($filter['rental_id'], fn ($q) => $q->where('transaksis.rental_id', $filter['rental_id']))
                ->when($filter['start'], fn ($q) => $q->whereBetween('denda.created_at', [$filter['start'], $filter['end']]))
                ->select('denda.status', DB::raw('COUNT(*) as qty'), DB::raw('COALESCE(SUM(denda.harga), 0) as nominal'))
                ->groupBy('denda.status')
                ->get();

            foreach ($dendaRows as $dr) {
                $st = strtolower((string) $dr->status);
                if ($st === 'lunas') {
                    $totalDendaLunas  += (float) $dr->nominal;
                    $jumlahDendaLunas += (int) $dr->qty;
                } elseif (!in_array($st, ['dibatalkan', 'batal'], true)) {
                    $totalDendaPending += (float) $dr->nominal;
                }
            }
        }

        // ==================== 5. DATA GRAFIK TREN (CHART.JS) ====================
        $chartData = $this->buildChartSeries($filter);

        // ==================== 6. TAB 1: PERFORMA PER MITRA RENTAL ====================
        $mitraPerformance = (clone $trxBase)
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->select(
                'rentals.id',
                'rentals.nama_usaha',
                'rentals.kode_rental',
                'rentals.saldo',
                'rentals.pembayaran_tertunda',
                DB::raw('COUNT(transaksis.id) as jumlah_transaksi'),
                DB::raw('COALESCE(SUM(transaksis.total_bayar), 0) as gmv'),
                DB::raw('COALESCE(SUM(transaksis.total_komisi), 0) as komisi'),
                DB::raw('COALESCE(SUM(transaksis.layanan), 0) as layanan'),
                DB::raw('COALESCE(SUM(transaksis.owner_pemasukan), 0) as hak_mitra')
            )
            ->groupBy('rentals.id', 'rentals.nama_usaha', 'rentals.kode_rental', 'rentals.saldo', 'rentals.pembayaran_tertunda')
            ->orderByDesc('gmv')
            ->get();

        // ==================== 7. TAB 2: RINCIAN LANGGANAN MITRA ====================
        $langgananPayments = $this->langgananPaymentBaseQuery($filter)
            ->leftJoin('paket_langganan', 'paket_langganan.id', '=', 'owner_langganan.paket_langganan_id')
            ->leftJoin('rentals', 'rentals.id', '=', 'owner_langganan.rental_id')
            ->orderByDesc(DB::raw('COALESCE(payments.paid_at, payments.created_at)'))
            ->paginate(10, [
                'payments.id',
                'payments.midtrans_order_id',
                'payments.gross_amount',
                'payments.payment_type',
                'payments.paid_at',
                'payments.created_at',
                'owner_langganan.mulai',
                'owner_langganan.berakhir',
                'owner_langganan.status as langganan_status',
                'paket_langganan.name as nama_paket',
                'rentals.nama_usaha',
            ], 'langganan_page')
            ->withQueryString();

        // ==================== 8. TAB 3: ARUS KAS TRANSAKSI & PENARIKAN ====================
        $transaksiList = (clone $trxBase)
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->leftJoin('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->orderByDesc('transaksis.created_at')
            ->paginate(10, [
                'transaksis.id',
                'transaksis.kode_booking',
                'transaksis.status',
                'transaksis.total_bayar',
                'transaksis.total_komisi',
                'transaksis.layanan',
                'transaksis.owner_pemasukan',
                'transaksis.created_at',
                'rentals.nama_usaha',
                'customers.nama_lengkap as customer_nama',
            ], 'trx_page')
            ->withQueryString();

        $penarikanList = $this->penarikanBaseQuery($filter)
            ->join('rentals', 'rentals.id', '=', 'penarikan.rental_id')
            ->orderByDesc('penarikan.created_at')
            ->limit(15)
            ->get([
                'penarikan.id',
                'penarikan.jumlah',
                'penarikan.nama_bank',
                'penarikan.nomor_rekening',
                'penarikan.pemilik_akun_bank',
                'penarikan.status',
                'penarikan.created_at',
                'rentals.nama_usaha',
            ]);

        $sidebarBadges = $this->getSidebarBadges();

        return view('superAdmin.laporan.index', array_merge($sidebarBadges, [
            'filter'                 => $filter,
            'activeTab'              => $activeTab,
            'rentals'                => $rentals,
            'selectedRentalName'     => $selectedRentalName,
            'kpi'                    => [
                'total_gmv'                => $totalGmv,
                'total_komisi'             => $totalKomisi,
                'total_layanan'            => $totalLayanan,
                'total_langganan'          => $totalLangganan,
                'pendapatan_platform'      => $pendapatanPlatform,
                'total_hak_mitra'          => $totalHakMitra,
                'total_diskon'             => $totalDiskon,
                'jumlah_transaksi'         => $jumlahTransaksi,
                'jumlah_langganan'         => $jumlahLangganan,
                'langganan_aktif'          => $langgananAktifCount,
                'total_escrow'             => $totalEscrow,
                'total_saldo_mitra'        => $totalSaldoMitra,
                'total_dicairkan'          => $totalDicairkan,
                'jumlah_dicairkan'         => $jumlahDicairkan,
                'total_penarikan_pending'  => $totalPenarikanPending,
                'jumlah_penarikan_pending' => $jumlahPenarikanPending,
                'total_denda_lunas'        => $totalDendaLunas,
                'total_denda_pending'      => $totalDendaPending,
                'jumlah_denda_lunas'       => $jumlahDendaLunas,
            ],
            'chartData'              => $chartData,
            'mitraPerformance'       => $mitraPerformance,
            'langgananPayments'      => $langgananPayments,
            'transaksiList'          => $transaksiList,
            'penarikanList'          => $penarikanList,
        ]));
    }

    /**
     * Export Laporan Keuangan ke CSV (siap buka di Excel)
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filter = $this->resolveFilter($request);

        $trxRows = $this->transaksiBaseQuery($filter)
            ->join('rentals', 'rentals.id', '=', 'transaksis.rental_id')
            ->leftJoin('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->orderByDesc('transaksis.created_at')
            ->get([
                'transaksis.kode_booking',
                'transaksis.created_at',
                'rentals.nama_usaha',
                'customers.nama_lengkap as customer_nama',
                'transaksis.status',
                'transaksis.total_harga',
                'transaksis.total_diskon',
                'transaksis.total_bayar',
                'transaksis.total_komisi',
                'transaksis.layanan',
                'transaksis.owner_pemasukan',
            ]);

        $langgananRows = $this->langgananPaymentBaseQuery($filter)
            ->leftJoin('paket_langganan', 'paket_langganan.id', '=', 'owner_langganan.paket_langganan_id')
            ->leftJoin('rentals', 'rentals.id', '=', 'owner_langganan.rental_id')
            ->orderByDesc(DB::raw('COALESCE(payments.paid_at, payments.created_at)'))
            ->get([
                'payments.midtrans_order_id',
                'payments.paid_at',
                'payments.created_at',
                'rentals.nama_usaha',
                'paket_langganan.name as nama_paket',
                'payments.payment_type',
                'payments.gross_amount',
            ]);

        $penarikanRows = $this->penarikanBaseQuery($filter)
            ->join('rentals', 'rentals.id', '=', 'penarikan.rental_id')
            ->orderByDesc('penarikan.created_at')
            ->get([
                'penarikan.id',
                'penarikan.created_at',
                'rentals.nama_usaha',
                'penarikan.nama_bank',
                'penarikan.nomor_rekening',
                'penarikan.pemilik_akun_bank',
                'penarikan.status',
                'penarikan.jumlah',
            ]);

        $totalGmv        = (float) $trxRows->sum('total_bayar');
        $totalKomisi     = (float) $trxRows->sum('total_komisi');
        $totalLayanan    = (float) $trxRows->sum('layanan');
        $totalLangganan  = (float) $langgananRows->sum('gross_amount');
        $totalPlatform   = $totalKomisi + $totalLayanan + $totalLangganan;
        $totalDicairkan  = (float) $penarikanRows->where('status', 'selesai')->sum('jumlah');

        $filename = 'laporan-keuangan-platform-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use (
            $filter,
            $trxRows,
            $langgananRows,
            $penarikanRows,
            $totalGmv,
            $totalKomisi,
            $totalLayanan,
            $totalLangganan,
            $totalPlatform,
            $totalDicairkan
        ) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar Excel membaca karakter dengan rapi
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['LAPORAN KEUANGAN PLATFORM RIMBARENT']);
            fputcsv($out, ['Periode', $filter['label']]);
            fputcsv($out, ['Diekspor Pada', now()->format('d-m-Y H:i:s')]);
            fputcsv($out, []);

            fputcsv($out, ['RINGKASAN KEUANGAN', 'NOMINAL (RP)']);
            fputcsv($out, ['Total GMV Transaksi Sewa', (int) round($totalGmv)]);
            fputcsv($out, ['Pendapatan Komisi Platform', (int) round($totalKomisi)]);
            fputcsv($out, ['Pendapatan Biaya Layanan', (int) round($totalLayanan)]);
            fputcsv($out, ['Pendapatan Langganan Mitra', (int) round($totalLangganan)]);
            fputcsv($out, ['TOTAL PENDAPATAN BERSIH PLATFORM', (int) round($totalPlatform)]);
            fputcsv($out, ['Total Penarikan Dana Selesai', (int) round($totalDicairkan)]);
            fputcsv($out, []);

            fputcsv($out, ['--- RINCIAN TRANSAKSI SEWA ---']);
            fputcsv($out, ['Kode Booking', 'Tanggal', 'Mitra Rental', 'Penyewa', 'Status', 'Total Sewa', 'Diskon', 'Total Bayar (GMV)', 'Komisi Platform', 'Biaya Layanan', 'Hak Bersih Mitra']);
            foreach ($trxRows as $t) {
                fputcsv($out, [
                    $t->kode_booking,
                    $t->created_at ? Carbon::parse($t->created_at)->format('Y-m-d H:i') : '-',
                    $t->nama_usaha,
                    $t->customer_nama ?: '-',
                    $t->status,
                    (int) round((float) $t->total_harga),
                    (int) round((float) $t->total_diskon),
                    (int) round((float) $t->total_bayar),
                    (int) round((float) $t->total_komisi),
                    (int) round((float) $t->layanan),
                    (int) round((float) $t->owner_pemasukan),
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['--- RINCIAN PENDAPATAN LANGGANAN MITRA ---']);
            fputcsv($out, ['Order ID Midtrans', 'Tanggal Bayar', 'Mitra Rental', 'Paket', 'Metode Bayar', 'Nominal (Rp)']);
            foreach ($langgananRows as $l) {
                $tgl = $l->paid_at ?: $l->created_at;
                fputcsv($out, [
                    $l->midtrans_order_id,
                    $tgl ? Carbon::parse($tgl)->format('Y-m-d H:i') : '-',
                    $l->nama_usaha ?: '-',
                    $l->nama_paket ?: '-',
                    $l->payment_type ?: '-',
                    (int) round((float) $l->gross_amount),
                ]);
            }
            fputcsv($out, []);

            fputcsv($out, ['--- RINCIAN PENARIKAN DANA MITRA ---']);
            fputcsv($out, ['Kode WD', 'Tanggal', 'Mitra Rental', 'Bank', 'No. Rekening', 'Pemilik Rekening', 'Status', 'Nominal (Rp)']);
            foreach ($penarikanRows as $p) {
                fputcsv($out, [
                    'WD-' . str_pad((string) $p->id, 5, '0', STR_PAD_LEFT),
                    $p->created_at ? Carbon::parse($p->created_at)->format('Y-m-d H:i') : '-',
                    $p->nama_usaha,
                    $p->nama_bank,
                    "'" . $p->nomor_rekening,
                    $p->pemilik_akun_bank,
                    $p->status,
                    (int) round((float) $p->jumlah),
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
        $periode  = (string) $request->query('periode', 'bulan_ini');
        $rentalId = $request->query('rental_id');
        $rentalId = is_numeric($rentalId) ? (int) $rentalId : null;

        $start = null;
        $end   = null;
        $label = 'Seluruh Waktu';

        $now = now();

        if ($periode === 'custom' && $request->filled('start_date') && $request->filled('end_date')) {
            try {
                $start = Carbon::parse($request->query('start_date'))->startOfDay();
                $end   = Carbon::parse($request->query('end_date'))->endOfDay();
                if ($start->gt($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }
                $label = $start->locale('id')->translatedFormat('d M Y') . ' – ' . $end->locale('id')->translatedFormat('d M Y');
            } catch (\Throwable $e) {
                $periode = 'bulan_ini';
            }
        }

        if ($start === null) {
            switch ($periode) {
                case '7hari':
                    $start = $now->copy()->subDays(6)->startOfDay();
                    $end   = $now->copy()->endOfDay();
                    $label = '7 Hari Terakhir';
                    break;
                case '3bulan':
                    $start = $now->copy()->subMonths(2)->startOfMonth();
                    $end   = $now->copy()->endOfDay();
                    $label = '3 Bulan Terakhir';
                    break;
                case 'tahun_ini':
                    $start = $now->copy()->startOfYear();
                    $end   = $now->copy()->endOfDay();
                    $label = 'Tahun ' . $now->year;
                    break;
                case 'semua':
                    $start = null;
                    $end   = null;
                    $label = 'Seluruh Waktu';
                    break;
                default:
                    $periode = 'bulan_ini';
                    $start   = $now->copy()->startOfMonth();
                    $end     = $now->copy()->endOfDay();
                    $label   = $now->locale('id')->translatedFormat('F Y');
                    break;
            }
        }

        return [
            'periode'    => $periode,
            'rental_id'  => $rentalId,
            'start'      => $start,
            'end'        => $end,
            'start_date' => $start ? $start->format('Y-m-d') : '',
            'end_date'   => $end ? $end->format('Y-m-d') : '',
            'label'      => $label,
        ];
    }

    private function transaksiBaseQuery(array $filter)
    {
        return DB::table('transaksis')
            ->whereNotIn('transaksis.status', self::EXCLUDED_TRX_STATUSES)
            ->when($filter['rental_id'], fn ($q) => $q->where('transaksis.rental_id', $filter['rental_id']))
            ->when($filter['start'], fn ($q) => $q->whereBetween('transaksis.created_at', [$filter['start'], $filter['end']]));
    }

    private function langgananPaymentBaseQuery(array $filter)
    {
        return DB::table('payments')
            ->join('owner_langganan', 'owner_langganan.id', '=', 'payments.payable_id')
            ->whereIn('payments.payable_type', self::LANGGANAN_PAYABLE_TYPES)
            ->where('payments.transaction_status', 'settlement')
            ->when($filter['rental_id'], fn ($q) => $q->where('owner_langganan.rental_id', $filter['rental_id']))
            ->when($filter['start'], function ($q) use ($filter) {
                $q->whereRaw('COALESCE(payments.paid_at, payments.created_at) BETWEEN ? AND ?', [
                    $filter['start']->toDateTimeString(),
                    $filter['end']->toDateTimeString(),
                ]);
            });
    }

    private function penarikanBaseQuery(array $filter)
    {
        return DB::table('penarikan')
            ->when($filter['rental_id'], fn ($q) => $q->where('penarikan.rental_id', $filter['rental_id']))
            ->when($filter['start'], fn ($q) => $q->whereBetween('penarikan.created_at', [$filter['start'], $filter['end']]));
    }

    private function buildChartSeries(array $filter): array
    {
        $isDaily = $filter['start'] && $filter['end'] && $filter['start']->diffInDays($filter['end']) <= 62;

        $trxPoints = $this->transaksiBaseQuery($filter)
            ->get(['created_at', 'total_bayar', 'total_komisi', 'layanan']);

        $subPoints = $this->langgananPaymentBaseQuery($filter)
            ->get([
                'payments.gross_amount',
                DB::raw('COALESCE(payments.paid_at, payments.created_at) as tgl'),
            ]);

        $buckets = [];

        if ($filter['start'] && $filter['end']) {
            $cursor = $isDaily
                ? $filter['start']->copy()->startOfDay()
                : $filter['start']->copy()->startOfMonth();
            $limit = $isDaily
                ? $filter['end']->copy()->startOfDay()
                : $filter['end']->copy()->startOfMonth();

            while ($cursor->lte($limit)) {
                $key = $isDaily ? $cursor->format('Y-m-d') : $cursor->format('Y-m');
                $buckets[$key] = [
                    'label'    => $isDaily
                        ? $cursor->locale('id')->translatedFormat('d M')
                        : $cursor->locale('id')->translatedFormat('M Y'),
                    'gmv'      => 0.0,
                    'platform' => 0.0,
                ];
                $isDaily ? $cursor->addDay() : $cursor->addMonth();
            }
        }

        foreach ($trxPoints as $t) {
            if (!$t->created_at) {
                continue;
            }
            $dt  = Carbon::parse($t->created_at);
            $key = $isDaily ? $dt->format('Y-m-d') : $dt->format('Y-m');
            if (!isset($buckets[$key])) {
                $buckets[$key] = [
                    'label'    => $isDaily
                        ? $dt->locale('id')->translatedFormat('d M')
                        : $dt->locale('id')->translatedFormat('M Y'),
                    'gmv'      => 0.0,
                    'platform' => 0.0,
                ];
            }
            $buckets[$key]['gmv']      += (float) $t->total_bayar;
            $buckets[$key]['platform'] += (float) $t->total_komisi + (float) $t->layanan;
        }

        foreach ($subPoints as $s) {
            if (!$s->tgl) {
                continue;
            }
            $dt  = Carbon::parse($s->tgl);
            $key = $isDaily ? $dt->format('Y-m-d') : $dt->format('Y-m');
            if (!isset($buckets[$key])) {
                $buckets[$key] = [
                    'label'    => $isDaily
                        ? $dt->locale('id')->translatedFormat('d M')
                        : $dt->locale('id')->translatedFormat('M Y'),
                    'gmv'      => 0.0,
                    'platform' => 0.0,
                ];
            }
            $buckets[$key]['platform'] += (float) $s->gross_amount;
        }

        ksort($buckets);

        return [
            'labels'   => array_values(array_map(fn ($b) => $b['label'], $buckets)),
            'gmv'      => array_values(array_map(fn ($b) => (int) round($b['gmv']), $buckets)),
            'platform' => array_values(array_map(fn ($b) => (int) round($b['platform']), $buckets)),
        ];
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
