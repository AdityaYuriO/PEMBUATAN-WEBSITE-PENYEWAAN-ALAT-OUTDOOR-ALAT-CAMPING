<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerLaporanController extends Controller
{
    /**
     * Halaman Laporan Keuangan Owner (GET /owner/laporan-keuangan)
     */
    public function index(Request $request)
    {
        $rental  = $this->getOwnerRental();
        $periode = $this->resolvePeriode($request);
        $jenis   = (string) $request->query('jenis', 'semua');
        $q       = trim((string) $request->query('q', ''));

        $data = $this->collectFinancialData($rental, $periode['start'], $periode['end'], $periode['group_by']);

        // Filter daftar mutasi untuk tampilan tabel
        $mutasis = $data['mutasis']->filter(function ($row) use ($jenis, $q) {
            if ($jenis !== 'semua' && $row->jenis !== $jenis) {
                return false;
            }

            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower($row->kode_booking), $needle)
                    || str_contains(mb_strtolower($row->nama_lengkap), $needle)
                    || str_contains(mb_strtolower($row->keterangan), $needle);
            }

            return true;
        })->values();

        return view('owner.laporan-index', array_merge($this->sidebarCounts($rental), [
            'rental'      => $rental,
            'periode'     => $periode,
            'jenis'       => $jenis,
            'q'           => $q,
            'summary'     => $data['summary'],
            'chart'       => $data['chart'],
            'topAlats'    => $data['topAlats'],
            'mutasis'     => $mutasis,
            'totalMutasi' => $data['mutasis']->count(),
        ]));
    }

    /**
     * Unduh Laporan Mutasi dalam Format CSV (GET /owner/laporan-keuangan/export)
     */
    public function exportCsv(Request $request)
    {
        $rental  = $this->getOwnerRental();
        $periode = $this->resolvePeriode($request);
        $jenis   = (string) $request->query('jenis', 'semua');
        $q       = trim((string) $request->query('q', ''));

        $data = $this->collectFinancialData($rental, $periode['start'], $periode['end'], $periode['group_by']);

        $rows = $data['mutasis']->filter(function ($row) use ($jenis, $q) {
            if ($jenis !== 'semua' && $row->jenis !== $jenis) {
                return false;
            }
            if ($q !== '') {
                $needle = mb_strtolower($q);
                return str_contains(mb_strtolower($row->kode_booking), $needle)
                    || str_contains(mb_strtolower($row->nama_lengkap), $needle)
                    || str_contains(mb_strtolower($row->keterangan), $needle);
            }
            return true;
        })->values();

        $filename = 'laporan-keuangan-'
            . Str::slug($rental->nama_usaha ?: 'rental')
            . '-' . $periode['slug']
            . '.csv';

        return response()->streamDownload(function () use ($rows, $rental, $periode, $data) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM supaya rapi saat dibuka di Microsoft Excel
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Laporan Keuangan', $rental->nama_usaha]);
            fputcsv($out, ['Periode', $periode['label']]);
            fputcsv($out, ['Diekspor Pada', now()->locale('id')->translatedFormat('d M Y, H:i')]);
            fputcsv($out, []);

            fputcsv($out, ['Ringkasan Periode', 'Nominal (Rp)']);
            fputcsv($out, ['Omzet Kotor Sewa', (int) round($data['summary']['omzet_kotor'])]);
            fputcsv($out, ['Total Diskon Voucher', (int) round($data['summary']['total_diskon'])]);
            fputcsv($out, ['Total Komisi Platform', (int) round($data['summary']['total_komisi'])]);
            fputcsv($out, ['Pemasukan Bersih Sewa', (int) round($data['summary']['sewa_bersih'])]);
            fputcsv($out, ['Pemasukan Denda Lunas', (int) round($data['summary']['denda_lunas'])]);
            fputcsv($out, ['Total Pemasukan Bersih', (int) round($data['summary']['total_bersih'])]);
            fputcsv($out, []);

            fputcsv($out, [
                'Tanggal',
                'Jenis',
                'Kode Booking',
                'Penyewa',
                'Keterangan',
                'Nominal Kotor (Rp)',
                'Diskon (Rp)',
                'Komisi Platform (Rp)',
                'Pemasukan Bersih (Rp)',
            ]);

            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->tanggal_iso,
                    $r->jenis === 'sewa' ? 'Sewa Selesai' : 'Denda Lunas',
                    $r->kode_booking,
                    $r->nama_lengkap,
                    $r->keterangan,
                    (int) round($r->nominal_kotor),
                    (int) round($r->diskon),
                    (int) round($r->komisi),
                    (int) round($r->pemasukan_bersih),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // ==================== HELPER DATA & AGGREGASI ====================

    private function collectFinancialData(object $rental, ?Carbon $start, ?Carbon $end, string $groupBy): array
    {
        // 1. Transaksi selesai (dana sudah masuk ke saldo rental)
        $trxQuery = DB::table('transaksis')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->where('transaksis.status', 'selesai');

        if ($start && $end) {
            $trxQuery->whereRaw(
                'COALESCE(transaksis.waktu_pengembalian, transaksis.updated_at) BETWEEN ? AND ?',
                [$start->toDateTimeString(), $end->toDateTimeString()]
            );
        }

        $sewaRows = $trxQuery
            ->selectRaw('transaksis.*, customers.nama_lengkap, COALESCE(transaksis.waktu_pengembalian, transaksis.updated_at) as tanggal_kas')
            ->orderByDesc('tanggal_kas')
            ->get();

        // 2. Denda lunas
        $dendaQuery = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->join('customers', 'customers.id', '=', 'transaksis.customer_id')
            ->where('transaksis.rental_id', $rental->id)
            ->where('denda.status', 'lunas');

        if ($start && $end) {
            $dendaQuery->whereBetween('denda.updated_at', [
                $start->toDateTimeString(),
                $end->toDateTimeString(),
            ]);
        }

        $dendaRows = $dendaQuery
            ->orderByDesc('denda.updated_at')
            ->get([
                'denda.*',
                'transaksis.kode_booking',
                'customers.nama_lengkap',
            ]);

        // 3. Proyeksi pendapatan dari transaksi yang masih berjalan (escrow)
        $escrowCount = DB::table('transaksis')
            ->where('rental_id', $rental->id)
            ->whereIn('status', ['menunggu_konfirmasi', 'siap_diambil', 'sedang_disewa', 'terlambat'])
            ->count();

        // 4. Tagihan denda yang belum dibayar
        $dendaPendingTotal = (float) DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('transaksis.rental_id', $rental->id)
            ->whereIn('denda.status', ['menunggu_pembayaran', 'sengketa'])
            ->sum('denda.harga');

        // 5. Ringkasan KPI periode
        $omzetKotor  = (float) $sewaRows->sum('total_harga');
        $totalDiskon = (float) $sewaRows->sum('total_diskon');
        $totalKomisi = (float) $sewaRows->sum('total_komisi');
        $sewaBersih  = (float) $sewaRows->sum('owner_pemasukan');
        $dendaLunas  = (float) $dendaRows->sum('harga');
        $totalBersih = $sewaBersih + $dendaLunas;

        $summary = [
            'omzet_kotor'         => $omzetKotor,
            'total_diskon'        => $totalDiskon,
            'total_komisi'        => $totalKomisi,
            'sewa_bersih'         => $sewaBersih,
            'denda_lunas'         => $dendaLunas,
            'total_bersih'        => $totalBersih,
            'jumlah_sewa'         => $sewaRows->count(),
            'jumlah_denda'        => $dendaRows->count(),
            'rata_transaksi'      => $sewaRows->count() > 0 ? $sewaBersih / $sewaRows->count() : 0,
            'escrow_count'        => $escrowCount,
            'denda_pending_total' => $dendaPendingTotal,
        ];

        // 6. Gabungkan ke buku besar mutasi kronologis (terbaru di atas)
        $mutasiSewa = $sewaRows->map(function ($row) {
            $dt = Carbon::parse($row->tanggal_kas);
            return (object) [
                'jenis'            => 'sewa',
                'tanggal_sort'     => $dt->timestamp,
                'tanggal_iso'      => $dt->format('Y-m-d H:i'),
                'tanggal_fmt'      => $dt->locale('id')->translatedFormat('d M Y, H:i'),
                'transaksi_id'     => (int) $row->id,
                'kode_booking'     => $row->kode_booking,
                'nama_lengkap'     => $row->nama_lengkap,
                'keterangan'       => 'Sewa alat selesai (' . (int) $row->total_hari . ' hari)',
                'nominal_kotor'    => (float) $row->total_harga,
                'diskon'           => (float) $row->total_diskon,
                'komisi'           => (float) $row->total_komisi,
                'pemasukan_bersih' => (float) $row->owner_pemasukan,
            ];
        });

        $mutasiDenda = $dendaRows->map(function ($row) {
            $dt = Carbon::parse($row->updated_at);
            return (object) [
                'jenis'            => 'denda',
                'tanggal_sort'     => $dt->timestamp,
                'tanggal_iso'      => $dt->format('Y-m-d H:i'),
                'tanggal_fmt'      => $dt->locale('id')->translatedFormat('d M Y, H:i'),
                'transaksi_id'     => (int) $row->transaksi_id,
                'kode_booking'     => $row->kode_booking,
                'nama_lengkap'     => $row->nama_lengkap,
                'keterangan'       => 'Denda ' . str_replace('_', ' ', $row->tipe) . ' — ' . Str::limit((string) $row->deskripsi, 65),
                'nominal_kotor'    => (float) $row->harga,
                'diskon'           => 0.0,
                'komisi'           => 0.0,
                'pemasukan_bersih' => (float) $row->harga,
            ];
        });

        $mutasis = $mutasiSewa
            ->concat($mutasiDenda)
            ->sortByDesc('tanggal_sort')
            ->values();

        // 7. Data grafik (harian untuk <= 45 hari, bulanan untuk rentang lebih panjang)
        $chart = $this->buildChartData($sewaRows, $dendaRows, $start, $end, $groupBy);

        // 8. Top 5 alat paling menghasilkan pada periode
        $topAlats = $sewaRows->isEmpty()
            ? collect()
            : DB::table('detail_item')
                ->join('produks', 'produks.id', '=', 'detail_item.produk_id')
                ->whereIn('detail_item.transaksi_id', $sewaRows->pluck('id'))
                ->selectRaw('
                    produks.id,
                    produks.nama_produk,
                    produks.foto,
                    SUM(detail_item.jumlah) as total_unit,
                    SUM(detail_item.total_harga) as total_omzet,
                    COUNT(DISTINCT detail_item.transaksi_id) as total_trx
                ')
                ->groupBy('produks.id', 'produks.nama_produk', 'produks.foto')
                ->orderByDesc('total_omzet')
                ->limit(5)
                ->get()
                ->map(function ($it) {
                    $it->foto_url = $this->resolveAssetUrl($it->foto);
                    return $it;
                });

        return [
            'summary'  => $summary,
            'mutasis'  => $mutasis,
            'chart'    => $chart,
            'topAlats' => $topAlats,
        ];
    }

    private function buildChartData($sewaRows, $dendaRows, ?Carbon $start, ?Carbon $end, string $groupBy): array
    {
        $keyFormat = $groupBy === 'month' ? 'Y-m' : 'Y-m-d';
        $buckets   = [];

        if ($start && $end) {
            if ($groupBy === 'month') {
                $period = CarbonPeriod::create($start->copy()->startOfMonth(), '1 month', $end->copy()->startOfMonth());
                foreach ($period as $dt) {
                    $buckets[$dt->format('Y-m')] = [
                        'label' => $dt->locale('id')->translatedFormat('M Y'),
                        'sewa'  => 0.0,
                        'denda' => 0.0,
                    ];
                }
            } else {
                $period = CarbonPeriod::create($start->copy()->startOfDay(), '1 day', $end->copy()->startOfDay());
                foreach ($period as $dt) {
                    $buckets[$dt->format('Y-m-d')] = [
                        'label' => $dt->locale('id')->translatedFormat('d M'),
                        'sewa'  => 0.0,
                        'denda' => 0.0,
                    ];
                }
            }
        }

        foreach ($sewaRows as $row) {
            $dt  = Carbon::parse($row->tanggal_kas);
            $key = $dt->format($keyFormat);
            if (!isset($buckets[$key])) {
                $buckets[$key] = [
                    'label' => $groupBy === 'month'
                        ? $dt->locale('id')->translatedFormat('M Y')
                        : $dt->locale('id')->translatedFormat('d M'),
                    'sewa'  => 0.0,
                    'denda' => 0.0,
                ];
            }
            $buckets[$key]['sewa'] += (float) $row->owner_pemasukan;
        }

        foreach ($dendaRows as $row) {
            $dt  = Carbon::parse($row->updated_at);
            $key = $dt->format($keyFormat);
            if (!isset($buckets[$key])) {
                $buckets[$key] = [
                    'label' => $groupBy === 'month'
                        ? $dt->locale('id')->translatedFormat('M Y')
                        : $dt->locale('id')->translatedFormat('d M'),
                    'sewa'  => 0.0,
                    'denda' => 0.0,
                ];
            }
            $buckets[$key]['denda'] += (float) $row->harga;
        }

        ksort($buckets);

        return [
            'labels' => array_column($buckets, 'label'),
            'sewa'   => array_map(fn ($v) => round($v, 0), array_column($buckets, 'sewa')),
            'denda'  => array_map(fn ($v) => round($v, 0), array_column($buckets, 'denda')),
        ];
    }

    private function resolvePeriode(Request $request): array
    {
        $preset = (string) $request->query('preset', 'bulan_ini');
        $dari   = trim((string) $request->query('dari', ''));
        $sampai = trim((string) $request->query('sampai', ''));

        if ($preset === 'custom' && $dari !== '' && $sampai !== '') {
            try {
                $start = Carbon::createFromFormat('Y-m-d', $dari)->startOfDay();
                $end   = Carbon::createFromFormat('Y-m-d', $sampai)->endOfDay();
                if ($start->greaterThan($end)) {
                    [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
                }
                $diffDays = $start->diffInDays($end);

                return [
                    'preset'   => 'custom',
                    'dari'     => $start->format('Y-m-d'),
                    'sampai'   => $end->format('Y-m-d'),
                    'start'    => $start,
                    'end'      => $end,
                    'group_by' => $diffDays > 45 ? 'month' : 'day',
                    'label'    => $start->locale('id')->translatedFormat('d M Y') . ' – ' . $end->locale('id')->translatedFormat('d M Y'),
                    'slug'     => $start->format('Ymd') . '-' . $end->format('Ymd'),
                ];
            } catch (\Throwable $e) {
                $preset = 'bulan_ini';
            }
        }

        return match ($preset) {
            '7_hari' => [
                'preset'   => '7_hari',
                'dari'     => now()->subDays(6)->format('Y-m-d'),
                'sampai'   => now()->format('Y-m-d'),
                'start'    => now()->subDays(6)->startOfDay(),
                'end'      => now()->endOfDay(),
                'group_by' => 'day',
                'label'    => '7 Hari Terakhir',
                'slug'     => '7-hari',
            ],
            '30_hari' => [
                'preset'   => '30_hari',
                'dari'     => now()->subDays(29)->format('Y-m-d'),
                'sampai'   => now()->format('Y-m-d'),
                'start'    => now()->subDays(29)->startOfDay(),
                'end'      => now()->endOfDay(),
                'group_by' => 'day',
                'label'    => '30 Hari Terakhir',
                'slug'     => '30-hari',
            ],
            'bulan_lalu' => [
                'preset'   => 'bulan_lalu',
                'dari'     => now()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'),
                'sampai'   => now()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d'),
                'start'    => now()->subMonthNoOverflow()->startOfMonth(),
                'end'      => now()->subMonthNoOverflow()->endOfMonth(),
                'group_by' => 'day',
                'label'    => now()->subMonthNoOverflow()->locale('id')->translatedFormat('F Y'),
                'slug'     => now()->subMonthNoOverflow()->format('Y-m'),
            ],
            'tahun_ini' => [
                'preset'   => 'tahun_ini',
                'dari'     => now()->startOfYear()->format('Y-m-d'),
                'sampai'   => now()->format('Y-m-d'),
                'start'    => now()->startOfYear(),
                'end'      => now()->endOfDay(),
                'group_by' => 'month',
                'label'    => 'Tahun ' . now()->year,
                'slug'     => (string) now()->year,
            ],
            'semua' => [
                'preset'   => 'semua',
                'dari'     => '',
                'sampai'   => '',
                'start'    => null,
                'end'      => null,
                'group_by' => 'month',
                'label'    => 'Semua Waktu',
                'slug'     => 'semua-waktu',
            ],
            default => [
                'preset'   => 'bulan_ini',
                'dari'     => now()->startOfMonth()->format('Y-m-d'),
                'sampai'   => now()->format('Y-m-d'),
                'start'    => now()->startOfMonth(),
                'end'      => now()->endOfDay(),
                'group_by' => 'day',
                'label'    => now()->locale('id')->translatedFormat('F Y'),
                'slug'     => now()->format('Y-m'),
            ],
        };
    }

    private function getOwnerRental(): object
    {
        $owner = DB::table('owners')->where('user_id', Auth::id())->first();
        abort_if(!$owner, 403, 'Profil owner tidak ditemukan.');

        $rental = DB::table('rentals')->where('owner_id', $owner->id)->first();
        abort_if(!$rental, 404, 'Data toko rental belum terdaftar.');

        return $rental;
    }

    private function sidebarCounts(object $rental): array
    {
        $pendingTransaksi = DB::table('transaksis')
            ->where('rental_id', $rental->id)
            ->where('status', 'menunggu_konfirmasi')
            ->count();

        $pendingDenda = DB::table('denda')
            ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
            ->where('transaksis.rental_id', $rental->id)
            ->whereIn('denda.status', ['menunggu_pembayaran', 'sengketa'])
            ->count();

        $totalAlat = DB::table('produks')
            ->where('rental_id', $rental->id)
            ->count();

        return [
            'pendingTransaksi' => $pendingTransaksi,
            'pendingDenda'     => $pendingDenda,
            'pendingKomplain'  => 0,
            'totalAlat'        => $totalAlat,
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
}
