<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Riwayat Transaksi — RimbaRent Super Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    @include('layouts.superadmin-sidebar')

    @php
        $headerAdminName = auth()->user()->name ?? 'Super Admin';
        $headerAdminInit = strtoupper(substr($headerAdminName, 0, 1));
        $totalBadge      = ($pendingVerifikasi ?? 0) + ($pendingKomplain ?? 0) + ($pendingPenarikan ?? 0);

        $activeQueryParams = array_filter([
            'status'     => $filter['status'] !== 'semua' ? $filter['status'] : null,
            'flag'       => $filter['flag'] ?: null,
            'rental_id'  => $filter['rental_id'] ?: null,
            'start_date' => $filter['start_date'] ?: null,
            'end_date'   => $filter['end_date'] ?: null,
            'q'          => $filter['q'] ?: null,
        ], fn ($v) => $v !== null && $v !== '');

        $exportUrl = route('superadmin.transaksi.export', $activeQueryParams);

        $statusTabs = [
            'semua'               => 'Semua',
            'menunggu_pembayaran' => 'Menunggu Bayar',
            'menunggu_konfirmasi' => 'Konfirmasi',
            'siap_diambil'        => 'Siap Diambil',
            'sedang_disewa'       => 'Disewa',
            'terlambat'           => 'Terlambat',
            'komplain'            => 'Komplain',
            'selesai'             => 'Selesai',
            'dibatalkan'          => 'Batal',
        ];

        $flagOptions = [
            ''             => 'Semua Kondisi',
            'bermasalah'   => 'Perlu Perhatian (Telat / Komplain / Denda)',
            'ada_denda'    => 'Memiliki Denda',
            'ada_komplain' => 'Memiliki Komplain',
        ];

        $hasActiveFilter = $filter['status'] !== 'semua'
            || $filter['flag'] !== ''
            || !empty($filter['rental_id'])
            || $filter['start_date'] !== ''
            || $filter['end_date'] !== ''
            || $filter['q'] !== '';
    @endphp

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header (Desktop) -->
        <header class="hidden lg:flex bg-white border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">
                    Riwayat Transaksi Platform
                </h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1 truncate">
                    Audit transaksi sewa lintas semua mitra, pantau status Midtrans, serah-terima, denda, dan komplain.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ $exportUrl }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rimba-soft hover:bg-emerald-100 border border-emerald-200 text-rimba-primary text-xs font-extrabold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Export CSV</span>
                </a>

                <div class="relative w-9 h-9 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-500">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    @if ($totalBadge > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rimba-coral ring-2 ring-white"></span>
                    @endif
                </div>

                <div class="flex items-center gap-3 pl-1">
                    <div class="text-right leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ $headerAdminName }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ $headerAdminInit }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1440px] w-full mx-auto">

            <!-- Header Mobile -->
            <div class="lg:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">Riwayat Transaksi Platform</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Audit transaksi sewa lintas mitra &amp; status pembayaran.</p>
                </div>
                <a href="{{ $exportUrl }}"
                   class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-rimba-soft border border-emerald-200 text-rimba-primary text-xs font-extrabold self-start">
                    Export CSV
                </a>
            </div>

            <!-- 4 KPI AUDIT TRANSAKSI -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Transaksi (Filter)</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-1.5 tabular-nums">
                        {{ number_format($kpi['total_transaksi'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Selesai: <strong>{{ number_format($counts['selesai'], 0, ',', '.') }}</strong> •
                        Batal: <strong>{{ number_format($counts['dibatalkan'], 0, ',', '.') }}</strong>
                    </p>
                </div>

                <div class="bg-rimba-primary text-white rounded-2xl p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Nilai Transaksi Terbayar</p>
                    <p class="text-2xl font-extrabold mt-1.5 tabular-nums">
                        Rp {{ number_format($kpi['total_nilai'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-emerald-100/80 mt-1">Tidak termasuk batal &amp; belum bayar</p>
                </div>

                <div class="bg-white rounded-2xl border border-blue-200 p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Sedang Berjalan</p>
                    <p class="text-2xl font-extrabold text-blue-700 mt-1.5 tabular-nums">
                        {{ number_format($kpi['total_aktif'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Siap diambil: {{ $counts['siap_diambil'] }} • Disewa: {{ $counts['sedang_disewa'] }}
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-orange-200 p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-rimba-coral">Perlu Perhatian</p>
                        @if ($kpi['total_perhatian'] > 0)
                            <a href="{{ route('superadmin.transaksi', ['flag' => 'bermasalah']) }}"
                               class="text-[10px] font-extrabold text-rimba-coral hover:underline">
                                Filter ↗
                            </a>
                        @endif
                    </div>
                    <p class="text-2xl font-extrabold text-rimba-coral mt-1.5 tabular-nums">
                        {{ number_format($kpi['total_perhatian'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Terlambat: <strong>{{ $counts['terlambat'] }}</strong> • Komplain: <strong>{{ $counts['komplain'] }}</strong>
                    </p>
                </div>
            </section>

            <!-- PANEL FILTER & TABEL -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5 shadow-sm">

                <!-- Tab Status -->
                <div class="flex items-center gap-1.5 flex-wrap">
                    @foreach ($statusTabs as $key => $label)
                        @php
                            $tabParams = array_filter([
                                'status'     => $key === 'semua' ? null : $key,
                                'flag'       => $filter['flag'] ?: null,
                                'rental_id'  => $filter['rental_id'] ?: null,
                                'start_date' => $filter['start_date'] ?: null,
                                'end_date'   => $filter['end_date'] ?: null,
                                'q'          => $filter['q'] ?: null,
                            ], fn ($v) => $v !== null && $v !== '');
                            $tabCount = $counts[$key] ?? 0;
                        @endphp
                        <a href="{{ route('superadmin.transaksi', $tabParams) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ $filter['status'] === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                            <span>{{ $label }}</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold tabular-nums {{ $filter['status'] === $key ? 'bg-white/20 text-white' : 'bg-white text-slate-600' }}">
                                {{ $tabCount }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <!-- Bar Filter Lanjutan -->
                <form method="GET" action="{{ route('superadmin.transaksi') }}"
                      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 pt-3 border-t border-slate-100">
                    @if ($filter['status'] !== 'semua')
                        <input type="hidden" name="status" value="{{ $filter['status'] }}">
                    @endif

                    <!-- Pencarian -->
                    <div class="lg:col-span-3">
                        <input type="text" name="q" value="{{ $filter['q'] }}"
                               placeholder="Cari kode booking, penyewa, toko, Order ID..."
                               class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>

                    <!-- Filter Mitra -->
                    <div class="lg:col-span-2">
                        <select name="rental_id"
                                class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                            <option value="">Semua Mitra Rental</option>
                            @foreach ($rentals as $r)
                                <option value="{{ $r->id }}" {{ (int) $filter['rental_id'] === (int) $r->id ? 'selected' : '' }}>
                                    {{ $r->nama_usaha }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Kondisi Audit -->
                    <div class="lg:col-span-2">
                        <select name="flag"
                                class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                            @foreach ($flagOptions as $fKey => $fLabel)
                                <option value="{{ $fKey }}" {{ $filter['flag'] === $fKey ? 'selected' : '' }}>
                                    {{ $fLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Rentang Tanggal -->
                    <div class="lg:col-span-3 flex items-center gap-1.5">
                        <input type="date" name="start_date" value="{{ $filter['start_date'] }}" title="Dari tanggal"
                               class="w-full h-10 px-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                        <span class="text-xs font-bold text-slate-400">–</span>
                        <input type="date" name="end_date" value="{{ $filter['end_date'] }}" title="Sampai tanggal"
                               class="w-full h-10 px-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                    </div>

                    <!-- Tombol Terapkan & Reset -->
                    <div class="lg:col-span-2 flex items-center gap-1.5">
                        <button type="submit"
                                class="flex-1 h-10 px-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                            Filter
                        </button>
                        @if ($hasActiveFilter)
                            <a href="{{ route('superadmin.transaksi') }}"
                               class="h-10 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold inline-flex items-center justify-center transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Tabel Audit Transaksi -->
                @if ($transaksis->isEmpty())
                    <div class="py-14 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                        <p class="text-sm font-extrabold text-slate-800">Tidak ada transaksi yang cocok dengan filter ini</p>
                        <p class="text-xs text-slate-500 mt-1">Coba ubah status, rentang tanggal, atau kata kunci pencarian.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 pr-4">Booking &amp; Waktu</th>
                                    <th class="py-3 px-3">Mitra &amp; Penyewa</th>
                                    <th class="py-3 px-3">Alat &amp; Jadwal Sewa</th>
                                    <th class="py-3 px-3 text-right">Pembagian Nominal</th>
                                    <th class="py-3 px-3">Status &amp; Audit</th>
                                    <th class="py-3 pl-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @foreach ($transaksis as $t)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <!-- Booking & Waktu -->
                                        <td class="py-4 pr-4 align-top whitespace-nowrap">
                                            <a href="{{ route('superadmin.transaksi.show', $t->id) }}"
                                               class="font-extrabold text-slate-900 hover:text-rimba-primary tabular-nums transition">
                                                {{ $t->kode_booking }}
                                            </a>
                                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $t->created_fmt }}</p>
                                            @if ($t->payment)
                                                <p class="text-[10px] font-semibold text-slate-500 mt-1 tabular-nums" title="Midtrans Order ID">
                                                    {{ $t->payment->midtrans_order_id }}
                                                </p>
                                            @endif
                                        </td>

                                        <!-- Mitra & Penyewa -->
                                        <td class="py-4 px-3 align-top min-w-[190px]">
                                            <p class="font-extrabold text-rimba-primary leading-snug">
                                                @if (Route::has('detail.data.rental'))
                                                    <a href="{{ route('detail.data.rental', $t->rental_id) }}" class="hover:underline">
                                                        {{ $t->nama_usaha }}
                                                    </a>
                                                @else
                                                    {{ $t->nama_usaha }}
                                                @endif
                                            </p>
                                            <p class="text-[11px] font-semibold text-slate-700 mt-1">{{ $t->customer_nama }}</p>
                                            @if ($t->customer_tel)
                                                <p class="text-[10px] text-slate-400 tabular-nums">{{ $t->customer_tel }}</p>
                                            @endif
                                        </td>

                                        <!-- Alat & Jadwal Sewa -->
                                        <td class="py-4 px-3 align-top min-w-[200px]">
                                            <p class="font-bold text-slate-800 leading-snug">
                                                {{ $t->item_utama }}
                                                @if ($t->item_lainnya > 0)
                                                    <span class="text-[10px] font-extrabold text-rimba-coral">+{{ $t->item_lainnya }} item</span>
                                                @endif
                                            </p>
                                            <p class="text-[11px] text-slate-500 mt-1">
                                                {{ $t->total_unit }} unit • {{ (int) $t->total_hari }} hari
                                            </p>
                                            <p class="text-[10px] text-slate-400 mt-0.5 whitespace-nowrap">
                                                {{ $t->mulai_fmt }} → {{ $t->berakhir_fmt }}
                                            </p>
                                        </td>

                                        <!-- Pembagian Nominal -->
                                        <td class="py-4 px-3 align-top text-right whitespace-nowrap tabular-nums">
                                            <p class="font-extrabold text-slate-900">
                                                Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                            </p>
                                            <p class="text-[10px] font-semibold text-rimba-primary mt-0.5">
                                                Platform: Rp {{ number_format($t->platform_revenue, 0, ',', '.') }}
                                            </p>
                                            <p class="text-[10px] text-slate-400">
                                                Mitra: Rp {{ number_format($t->owner_pemasukan, 0, ',', '.') }}
                                            </p>
                                        </td>

                                        <!-- Status & Indikator Audit -->
                                        <td class="py-4 px-3 align-top min-w-[175px]">
                                            <div class="flex flex-col items-start gap-1.5">
                                                <span class="inline-flex px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold {{ $t->status_meta['badge'] }}">
                                                    {{ $t->status_meta['label'] }}
                                                </span>

                                                <span class="inline-flex px-2 py-0.5 rounded-md border text-[10px] font-bold {{ $t->payment_meta['badge'] }}">
                                                    {{ $t->payment_meta['label'] }}
                                                </span>

                                                <div class="flex flex-wrap items-center gap-1">
                                                    @if ($t->denda_info)
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold {{ $t->denda_info->denda_belum_lunas > 0 ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-100 text-slate-600' }}">
                                                            Denda Rp {{ number_format($t->denda_info->nominal_denda, 0, ',', '.') }}
                                                        </span>
                                                    @endif

                                                    @if ($t->komplain_info)
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold {{ $t->komplain_info->ada_eskalasi > 0 ? 'bg-orange-100 text-orange-800 border border-orange-300' : 'bg-orange-50 text-orange-700 border border-orange-200' }}">
                                                            {{ $t->komplain_info->ada_eskalasi > 0 ? 'Eskalasi Admin' : 'Komplain (' . $t->komplain_info->total_komplain . ')' }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Aksi -->
                                        <td class="py-4 pl-3 align-top text-right whitespace-nowrap">
                                            <a href="{{ route('superadmin.transaksi.show', $t->id) }}"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rimba-soft hover:bg-rimba-primary text-rimba-primary hover:text-white text-[11px] font-extrabold transition">
                                                <span>Detail Audit</span>
                                                <span>→</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($transaksis->hasPages())
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
                            <p>
                                Menampilkan <strong>{{ $transaksis->firstItem() }}</strong>–<strong>{{ $transaksis->lastItem() }}</strong>
                                dari <strong>{{ number_format($transaksis->total(), 0, ',', '.') }}</strong> transaksi
                            </p>
                            <div>{{ $transaksis->links() }}</div>
                        </div>
                    @endif
                @endif
            </section>
        </main>
    </div>
</body>
</html>
