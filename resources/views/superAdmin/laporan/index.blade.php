<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Laporan Keuangan Platform — RimbaRent Super Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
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
    <style>
        .print-only { display: none; }
        @media print {
            body { background: #ffffff !important; color: #0f172a !important; }
            #superadminSidebar,
            #sidebarBackdrop,
            header,
            .no-print { display: none !important; }
            .print-only { display: block !important; }
            main { padding: 0 !important; max-width: 100% !important; }
            section, .print-card {
                box-shadow: none !important;
                break-inside: avoid;
                border-color: #cbd5e1 !important;
            }
        }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    @include('layouts.superadmin-sidebar')

    @php
        $headerAdminName = auth()->user()->name ?? 'Super Admin';
        $headerAdminInit = strtoupper(substr($headerAdminName, 0, 1));
        $totalBadge      = ($pendingVerifikasi ?? 0) + ($pendingKomplain ?? 0) + ($pendingPenarikan ?? 0);

        $baseFilterParams = array_filter([
            'periode'    => $filter['periode'],
            'rental_id'  => $filter['rental_id'],
            'start_date' => $filter['periode'] === 'custom' ? $filter['start_date'] : null,
            'end_date'   => $filter['periode'] === 'custom' ? $filter['end_date'] : null,
        ], fn ($v) => $v !== null && $v !== '');

        $exportUrl = route('superadmin.laporan.export', $baseFilterParams);

        $totalSumberPlatform = max(1, (float) $kpi['pendapatan_platform']);
        $pctKomisi    = $kpi['pendapatan_platform'] > 0 ? round(($kpi['total_komisi'] / $totalSumberPlatform) * 100, 1) : 0;
        $pctLayanan   = $kpi['pendapatan_platform'] > 0 ? round(($kpi['total_layanan'] / $totalSumberPlatform) * 100, 1) : 0;
        $pctLangganan = $kpi['pendapatan_platform'] > 0 ? round(($kpi['total_langganan'] / $totalSumberPlatform) * 100, 1) : 0;

        $presets = [
            '7hari'     => '7 Hari',
            'bulan_ini' => 'Bulan Ini',
            '3bulan'    => '3 Bulan',
            'tahun_ini' => 'Tahun Ini',
            'semua'     => 'Semua',
        ];
    @endphp

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header (Desktop) -->
        <header class="hidden lg:flex bg-white border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">
                    Laporan Keuangan Platform
                </h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1 truncate">
                    Ringkasan GMV, pendapatan komisi, biaya layanan, langganan mitra, escrow, dan pencairan dana.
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

                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                    </svg>
                    <span>Cetak / PDF</span>
                </button>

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
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Kop Khusus Print / PDF -->
            <div class="print-only border-b-2 border-rimba-primary pb-4 mb-4">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest text-rimba-primary">RimbaRent Platform</p>
                        <h1 class="text-2xl font-extrabold text-slate-900 mt-0.5">Laporan Keuangan Platform</h1>
                    </div>
                    <div class="text-right text-xs text-slate-600 space-y-0.5">
                        <p><strong>Periode:</strong> {{ $filter['label'] }}</p>
                        <p><strong>Cakupan:</strong> {{ $selectedRentalName }}</p>
                        <p><strong>Dicetak:</strong> {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                </div>
            </div>

            <!-- Judul & Aksi Mobile -->
            <div class="lg:hidden flex flex-col sm:flex-row sm:items-center justify-between gap-3 no-print">
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">Laporan Keuangan Platform</h1>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $filter['label'] }} • {{ $selectedRentalName }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ $exportUrl }}"
                       class="px-3.5 py-2 rounded-xl bg-rimba-soft border border-emerald-200 text-rimba-primary text-xs font-extrabold">
                        Export CSV
                    </a>
                    <button type="button" onclick="window.print()"
                            class="px-3.5 py-2 rounded-xl bg-rimba-primary text-white text-xs font-extrabold cursor-pointer">
                        Cetak / PDF
                    </button>
                </div>
            </div>

            <!-- ================= PANEL FILTER PERIODE & TOKO ================= -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-5 shadow-sm space-y-4 no-print">
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                    <!-- Preset Periode -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach ($presets as $key => $label)
                            <a href="{{ route('superadmin.laporan', array_filter([
                                'periode'   => $key,
                                'rental_id' => $filter['rental_id'],
                                'tab'       => $activeTab,
                            ])) }}"
                               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $filter['periode'] === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <!-- Form Filter Custom & Mitra -->
                    <form method="GET" action="{{ route('superadmin.laporan') }}" class="flex flex-wrap items-center gap-2">
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <input type="hidden" name="periode" id="inputPeriode" value="{{ $filter['periode'] }}">

                        <select name="rental_id" onchange="this.form.submit()"
                                class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary min-w-[180px]">
                            <option value="">Semua Mitra Rental</option>
                            @foreach ($rentals as $r)
                                <option value="{{ $r->id }}" {{ (int) $filter['rental_id'] === (int) $r->id ? 'selected' : '' }}>
                                    {{ $r->nama_usaha }}
                                </option>
                            @endforeach
                        </select>

                        <div class="flex items-center gap-1.5">
                            <input type="date" name="start_date" value="{{ $filter['start_date'] }}"
                                   onchange="document.getElementById('inputPeriode').value = 'custom'"
                                   class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                            <span class="text-xs font-bold text-slate-400">–</span>
                            <input type="date" name="end_date" value="{{ $filter['end_date'] }}"
                                   onchange="document.getElementById('inputPeriode').value = 'custom'"
                                   class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary">
                        </div>

                        <button type="submit"
                                onclick="if(this.form.start_date.value && this.form.end_date.value){ document.getElementById('inputPeriode').value='custom'; }"
                                class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                            Terapkan
                        </button>

                        @if ($filter['periode'] !== 'bulan_ini' || $filter['rental_id'])
                            <a href="{{ route('superadmin.laporan', ['tab' => $activeTab]) }}"
                               class="h-10 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold inline-flex items-center transition">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-3 border-t border-slate-100 text-[11px] text-slate-500">
                    <span>
                        Menampilkan data periode <strong class="text-slate-800">{{ $filter['label'] }}</strong>
                        untuk <strong class="text-rimba-primary">{{ $selectedRentalName }}</strong>
                    </span>
                    <span class="text-slate-400">Transaksi dibatalkan &amp; belum dibayar otomatis dikecualikan</span>
                </div>
            </section>

            <!-- ================= BARIS 1: 4 KPI UTAMA PENDAPATAN ================= -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <!-- Pendapatan Bersih Platform -->
                <div class="bg-rimba-primary text-white rounded-2xl p-5 shadow-sm print-card">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Pendapatan Bersih Platform</p>
                        <span class="px-2 py-0.5 rounded-full bg-white/15 text-[10px] font-extrabold">Net Revenue</span>
                    </div>
                    <p class="text-2xl sm:text-[26px] font-extrabold mt-2 tabular-nums">
                        Rp {{ number_format($kpi['pendapatan_platform'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-emerald-100/80 mt-2 leading-relaxed tabular-nums">
                        Komisi Rp {{ number_format($kpi['total_komisi'], 0, ',', '.') }} •
                        Layanan Rp {{ number_format($kpi['total_layanan'], 0, ',', '.') }} •
                        Langganan Rp {{ number_format($kpi['total_langganan'], 0, ',', '.') }}
                    </p>
                </div>

                <!-- Total GMV -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm print-card">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total GMV Transaksi</p>
                        <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-[26px] font-extrabold text-slate-900 mt-2 tabular-nums">
                        Rp {{ number_format($kpi['total_gmv'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-2 tabular-nums">
                        <strong class="text-slate-700">{{ number_format($kpi['jumlah_transaksi'], 0, ',', '.') }}</strong> transaksi terbayar
                        @if ($kpi['total_diskon'] > 0)
                            • Diskon Rp {{ number_format($kpi['total_diskon'], 0, ',', '.') }}
                        @endif
                    </p>
                </div>

                <!-- Pendapatan Langganan Mitra -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm print-card">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Langganan Mitra</p>
                        <span class="w-8 h-8 rounded-xl bg-orange-50 text-rimba-coral flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-[26px] font-extrabold text-slate-900 mt-2 tabular-nums">
                        Rp {{ number_format($kpi['total_langganan'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-2 tabular-nums">
                        {{ $kpi['jumlah_langganan'] }} pembayaran lunas •
                        <strong class="text-rimba-primary">{{ $kpi['langganan_aktif'] }}</strong> paket aktif
                    </p>
                </div>

                <!-- Hak Bersih Mitra -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm print-card">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Hak Bersih Mitra</p>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35" />
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-[26px] font-extrabold text-slate-900 mt-2 tabular-nums">
                        Rp {{ number_format($kpi['total_hak_mitra'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-2 tabular-nums">
                        Denda lunas: <strong class="text-emerald-700">Rp {{ number_format($kpi['total_denda_lunas'], 0, ',', '.') }}</strong>
                        ({{ $kpi['jumlah_denda_lunas'] }})
                    </p>
                </div>
            </section>

            <!-- ================= BARIS 2: POSISI ESCROW, SALDO & PENCAIRAN ================= -->
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-amber-200/90 p-4 sm:p-5 shadow-sm print-card">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-700">Dana Escrow (Tertahan)</p>
                    <p class="text-xl font-extrabold text-amber-700 mt-1 tabular-nums">
                        Rp {{ number_format($kpi['total_escrow'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">Posisi aktual transaksi belum selesai</p>
                </div>

                <div class="bg-white rounded-2xl border border-emerald-200/90 p-4 sm:p-5 shadow-sm print-card">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-rimba-primary">Saldo Siap Tarik Mitra</p>
                    <p class="text-xl font-extrabold text-rimba-primary mt-1 tabular-nums">
                        Rp {{ number_format($kpi['total_saldo_mitra'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">Kewajiban saldo aktif seluruh mitra</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm print-card">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Sudah Dicairkan (Withdraw)</p>
                    <p class="text-xl font-extrabold text-slate-900 mt-1 tabular-nums">
                        Rp {{ number_format($kpi['total_dicairkan'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $kpi['jumlah_dicairkan'] }} transfer selesai pada periode ini</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm print-card">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Antrean WD &amp; Denda Pending</p>
                        @if (Route::has('superadmin.penarikan'))
                            <a href="{{ route('superadmin.penarikan') }}" class="text-[10px] font-extrabold text-rimba-coral hover:underline no-print">
                                Kelola ↗
                            </a>
                        @endif
                    </div>
                    <p class="text-xl font-extrabold text-rimba-coral mt-1 tabular-nums">
                        Rp {{ number_format($kpi['total_penarikan_pending'], 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1 tabular-nums">
                        {{ $kpi['jumlah_penarikan_pending'] }} antrean WD • Denda pending Rp {{ number_format($kpi['total_denda_pending'], 0, ',', '.') }}
                    </p>
                </div>
            </section>

            <!-- ================= GRAFIK KEUANGAN (CHART.JS) ================= -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Tren GMV vs Pendapatan Platform -->
                <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm flex flex-col">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Tren GMV vs Pendapatan Platform</h2>
                            <p class="text-[11px] text-slate-400">Perbandingan omzet sewa kotor dengan total pendapatan bersih RimbaRent</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold self-start sm:self-auto">
                            {{ $filter['label'] }}
                        </span>
                    </div>

                    @if (empty($chartData['labels']))
                        <div class="flex-1 min-h-[260px] flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 text-center p-6">
                            <p class="text-xs font-extrabold text-slate-700">Belum ada data transaksi pada periode ini</p>
                            <p class="text-[11px] text-slate-400 mt-1">Grafik akan otomatis terisi saat transaksi atau langganan tercatat.</p>
                        </div>
                    @else
                        <div class="relative h-[280px] w-full">
                            <canvas id="trendRevenueChart"></canvas>
                        </div>
                    @endif
                </div>

                <!-- Komposisi Sumber Pendapatan Platform -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Komposisi Pendapatan Platform</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Proporsi komisi, biaya layanan, dan langganan mitra</p>
                    </div>

                    @if ($kpi['pendapatan_platform'] <= 0)
                        <div class="my-6 py-10 rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 text-center px-4">
                            <p class="text-xs font-bold text-slate-500">Belum ada pendapatan platform tercatat</p>
                        </div>
                    @else
                        <div class="relative h-[190px] w-full my-4 flex items-center justify-center">
                            <canvas id="compositionChart"></canvas>
                        </div>
                    @endif

                    <div class="space-y-2.5 pt-3 border-t border-slate-100 text-xs">
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-600 font-semibold">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#1C422E]"></span>
                                Komisi Transaksi ({{ $pctKomisi }}%)
                            </span>
                            <span class="font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($kpi['total_komisi'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-600 font-semibold">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#DC765B]"></span>
                                Biaya Layanan ({{ $pctLayanan }}%)
                            </span>
                            <span class="font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($kpi['total_layanan'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-slate-600 font-semibold">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#4F8A6B]"></span>
                                Langganan Mitra ({{ $pctLangganan }}%)
                            </span>
                            <span class="font-extrabold text-slate-900 tabular-nums">Rp {{ number_format($kpi['total_langganan'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= TABEL RINCIAN (3 TAB) ================= -->
            <section class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="border-b border-slate-200/80 px-4 sm:px-6 pt-4 flex flex-wrap items-center justify-between gap-3 no-print">
                    <div class="flex items-center gap-1 sm:gap-2 -mb-px overflow-x-auto">
                        <a href="{{ route('superadmin.laporan', array_merge($baseFilterParams, ['tab' => 'mitra'])) }}"
                           class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-extrabold border-b-2 whitespace-nowrap transition {{ $activeTab === 'mitra' ? 'border-rimba-primary text-rimba-primary' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                            <span>Performa per Mitra</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">{{ $mitraPerformance->count() }}</span>
                        </a>

                        <a href="{{ route('superadmin.laporan', array_merge($baseFilterParams, ['tab' => 'langganan'])) }}"
                           class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-extrabold border-b-2 whitespace-nowrap transition {{ $activeTab === 'langganan' ? 'border-rimba-primary text-rimba-primary' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                            <span>Pendapatan Langganan</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">{{ $kpi['jumlah_langganan'] }}</span>
                        </a>

                        <a href="{{ route('superadmin.laporan', array_merge($baseFilterParams, ['tab' => 'arus_kas'])) }}"
                           class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-extrabold border-b-2 whitespace-nowrap transition {{ $activeTab === 'arus_kas' ? 'border-rimba-primary text-rimba-primary' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                            <span>Arus Kas Transaksi &amp; Penarikan</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">{{ $kpi['jumlah_transaksi'] }}</span>
                        </a>
                    </div>
                </div>

                {{-- ================= TAB 1: PERFORMA PER MITRA ================= --}}
                @if ($activeTab === 'mitra')
                    <div class="p-4 sm:p-6">
                        <div class="mb-4">
                            <h3 class="text-sm font-extrabold text-slate-900">Rekap Keuangan per Mitra Rental</h3>
                            <p class="text-[11px] text-slate-400">Diurutkan dari GMV tertinggi pada periode {{ $filter['label'] }}</p>
                        </div>

                        @if ($mitraPerformance->isEmpty())
                            <div class="py-12 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                                <p class="text-sm font-extrabold text-slate-700">Belum ada transaksi mitra pada periode ini</p>
                                <p class="text-xs text-slate-400 mt-1">Coba pilih rentang waktu yang lebih luas atau pilih "Semua".</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                            <th class="py-3 pr-4">Mitra Rental</th>
                                            <th class="py-3 px-3 text-center">Trx</th>
                                            <th class="py-3 px-3 text-right">GMV</th>
                                            <th class="py-3 px-3 text-right">Komisi + Layanan</th>
                                            <th class="py-3 px-3 text-right">Hak Bersih Mitra</th>
                                            <th class="py-3 pl-3 text-right">Saldo / Escrow</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs">
                                        @foreach ($mitraPerformance as $m)
                                            @php $kontribusi = (float) $m->komisi + (float) $m->layanan; @endphp
                                            <tr class="hover:bg-slate-50/80 transition">
                                                <td class="py-3.5 pr-4">
                                                    <div class="flex items-center gap-2">
                                                        @if (Route::has('detail.data.rental'))
                                                            <a href="{{ route('detail.data.rental', $m->id) }}"
                                                               class="font-extrabold text-slate-900 hover:text-rimba-primary transition">
                                                                {{ $m->nama_usaha }}
                                                            </a>
                                                        @else
                                                            <span class="font-extrabold text-slate-900">{{ $m->nama_usaha }}</span>
                                                        @endif
                                                    </div>
                                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $m->kode_rental ?: ('RNTL-' . $m->id) }}</p>
                                                </td>
                                                <td class="py-3.5 px-3 text-center font-extrabold text-slate-700 tabular-nums">
                                                    {{ number_format($m->jumlah_transaksi, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3.5 px-3 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                                    Rp {{ number_format($m->gmv, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3.5 px-3 text-right whitespace-nowrap tabular-nums">
                                                    <p class="font-extrabold text-rimba-primary">Rp {{ number_format($kontribusi, 0, ',', '.') }}</p>
                                                    <p class="text-[10px] text-slate-400">
                                                        Komisi {{ number_format($m->komisi, 0, ',', '.') }} • Lay {{ number_format($m->layanan, 0, ',', '.') }}
                                                    </p>
                                                </td>
                                                <td class="py-3.5 px-3 text-right font-bold text-slate-700 tabular-nums whitespace-nowrap">
                                                    Rp {{ number_format($m->hak_mitra, 0, ',', '.') }}
                                                </td>
                                                <td class="py-3.5 pl-3 text-right whitespace-nowrap tabular-nums">
                                                    <p class="font-bold text-emerald-700">Rp {{ number_format($m->saldo ?? 0, 0, ',', '.') }}</p>
                                                    <p class="text-[10px] text-amber-600">Escrow: Rp {{ number_format($m->pembayaran_tertunda ?? 0, 0, ',', '.') }}</p>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-t-2 border-slate-200 bg-rimba-soft/40 text-xs font-extrabold text-slate-900 tabular-nums">
                                            <td class="py-3.5 pr-4">TOTAL PERIODE INI</td>
                                            <td class="py-3.5 px-3 text-center">{{ number_format($kpi['jumlah_transaksi'], 0, ',', '.') }}</td>
                                            <td class="py-3.5 px-3 text-right">Rp {{ number_format($kpi['total_gmv'], 0, ',', '.') }}</td>
                                            <td class="py-3.5 px-3 text-right text-rimba-primary">Rp {{ number_format($kpi['total_komisi'] + $kpi['total_layanan'], 0, ',', '.') }}</td>
                                            <td class="py-3.5 px-3 text-right">Rp {{ number_format($kpi['total_hak_mitra'], 0, ',', '.') }}</td>
                                            <td class="py-3.5 pl-3 text-right text-slate-500">—</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>

                {{-- ================= TAB 2: PENDAPATAN LANGGANAN MITRA ================= --}}
                @elseif ($activeTab === 'langganan')
                    <div class="p-4 sm:p-6 space-y-4">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Pembayaran Langganan Mitra (Settlement)</h3>
                            <p class="text-[11px] text-slate-400">Pemasukan 100% milik platform dari pembelian/perpanjangan paket langganan</p>
                        </div>

                        @if ($langgananPayments->isEmpty())
                            <div class="py-12 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                                <p class="text-sm font-extrabold text-slate-700">Belum ada pembayaran langganan lunas pada periode ini</p>
                                <p class="text-xs text-slate-400 mt-1">Pembayaran paket mitra via Midtrans yang berstatus settlement akan tampil di sini.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                            <th class="py-3 pr-4">Order ID &amp; Tanggal</th>
                                            <th class="py-3 px-3">Mitra Rental</th>
                                            <th class="py-3 px-3">Paket</th>
                                            <th class="py-3 px-3">Masa Aktif</th>
                                            <th class="py-3 px-3">Metode</th>
                                            <th class="py-3 pl-3 text-right">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs">
                                        @foreach ($langgananPayments as $lp)
                                            @php $tglBayar = $lp->paid_at ?: $lp->created_at; @endphp
                                            <tr class="hover:bg-slate-50/80 transition">
                                                <td class="py-3.5 pr-4 whitespace-nowrap">
                                                    <p class="font-extrabold text-slate-900 tabular-nums">{{ $lp->midtrans_order_id }}</p>
                                                    <p class="text-[11px] text-slate-400 mt-0.5">
                                                        {{ $tglBayar ? \Carbon\Carbon::parse($tglBayar)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                                    </p>
                                                </td>
                                                <td class="py-3.5 px-3 font-bold text-slate-800">
                                                    {{ $lp->nama_usaha ?: 'Mitra #' . $lp->id }}
                                                </td>
                                                <td class="py-3.5 px-3 whitespace-nowrap">
                                                    <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold">
                                                        {{ $lp->nama_paket ?: 'Paket Langganan' }}
                                                    </span>
                                                </td>
                                                <td class="py-3.5 px-3 text-[11px] text-slate-600 whitespace-nowrap">
                                                    {{ $lp->mulai ? \Carbon\Carbon::parse($lp->mulai)->format('d/m/Y') : '-' }}
                                                    –
                                                    {{ $lp->berakhir ? \Carbon\Carbon::parse($lp->berakhir)->format('d/m/Y') : '-' }}
                                                </td>
                                                <td class="py-3.5 px-3 text-[11px] font-semibold text-slate-600 uppercase whitespace-nowrap">
                                                    {{ str_replace('_', ' ', $lp->payment_type ?: 'midtrans') }}
                                                </td>
                                                <td class="py-3.5 pl-3 text-right font-extrabold text-rimba-primary tabular-nums whitespace-nowrap">
                                                    + Rp {{ number_format($lp->gross_amount, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            @if ($langgananPayments->hasPages())
                                <div class="pt-2 no-print">{{ $langgananPayments->links() }}</div>
                            @endif
                        @endif
                    </div>

                {{-- ================= TAB 3: ARUS KAS TRANSAKSI & PENARIKAN ================= --}}
                @else
                    <div class="p-4 sm:p-6 space-y-8">
                        <!-- Bagian A: Transaksi Sewa Masuk -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Arus Kas Masuk — Transaksi Sewa</h3>
                                <p class="text-[11px] text-slate-400">Rincian pembagian nilai transaksi antara platform dan mitra</p>
                            </div>

                            @if ($transaksiList->isEmpty())
                                <div class="py-10 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                                    <p class="text-xs font-extrabold text-slate-700">Belum ada transaksi terbayar pada periode ini</p>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                                <th class="py-3 pr-4">Kode Booking &amp; Waktu</th>
                                                <th class="py-3 px-3">Mitra &amp; Penyewa</th>
                                                <th class="py-3 px-3">Status</th>
                                                <th class="py-3 px-3 text-right">Total Bayar</th>
                                                <th class="py-3 px-3 text-right">Platform</th>
                                                <th class="py-3 pl-3 text-right">Hak Mitra</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-xs">
                                            @foreach ($transaksiList as $t)
                                                @php
                                                    $platformShare = (float) $t->total_komisi + (float) $t->layanan;
                                                    $badgeStatus = match ($t->status) {
                                                        'selesai'             => 'bg-rimba-soft text-rimba-primary border-emerald-200',
                                                        'sedang_disewa'       => 'bg-blue-50 text-blue-700 border-blue-200',
                                                        'siap_diambil'        => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                        'menunggu_konfirmasi' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                        'terlambat','komplain'=> 'bg-orange-50 text-orange-700 border-orange-200',
                                                        default               => 'bg-slate-100 text-slate-600 border-slate-200',
                                                    };
                                                @endphp
                                                <tr class="hover:bg-slate-50/80 transition">
                                                    <td class="py-3.5 pr-4 whitespace-nowrap">
                                                        <p class="font-extrabold text-slate-900 tabular-nums">{{ $t->kode_booking }}</p>
                                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                                            {{ $t->created_at ? \Carbon\Carbon::parse($t->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                                        </p>
                                                    </td>
                                                    <td class="py-3.5 px-3">
                                                        <p class="font-bold text-slate-900">{{ $t->nama_usaha }}</p>
                                                        <p class="text-[11px] text-slate-400">Penyewa: {{ $t->customer_nama ?: '-' }}</p>
                                                    </td>
                                                    <td class="py-3.5 px-3 whitespace-nowrap">
                                                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold {{ $badgeStatus }}">
                                                            {{ ucwords(str_replace('_', ' ', $t->status)) }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3.5 px-3 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                                        Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-3.5 px-3 text-right font-extrabold text-rimba-primary tabular-nums whitespace-nowrap">
                                                        + Rp {{ number_format($platformShare, 0, ',', '.') }}
                                                    </td>
                                                    <td class="py-3.5 pl-3 text-right font-bold text-slate-700 tabular-nums whitespace-nowrap">
                                                        Rp {{ number_format($t->owner_pemasukan, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if ($transaksiList->hasPages())
                                    <div class="pt-2 no-print">{{ $transaksiList->links() }}</div>
                                @endif
                            @endif
                        </div>

                        <!-- Bagian B: Penarikan Dana Keluar -->
                        <div class="pt-6 border-t border-slate-200/80 space-y-4">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-extrabold text-slate-900">Arus Kas Keluar — Penarikan Dana Mitra (15 Terbaru)</h3>
                                    <p class="text-[11px] text-slate-400">Pengajuan pencairan saldo mitra pada periode {{ $filter['label'] }}</p>
                                </div>
                                @if (Route::has('superadmin.penarikan'))
                                    <a href="{{ route('superadmin.penarikan') }}"
                                       class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rimba-soft text-rimba-primary text-xs font-extrabold transition no-print">
                                        Buka Semua Penarikan →
                                    </a>
                                @endif
                            </div>

                            @if ($penarikanList->isEmpty())
                                <div class="py-8 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50">
                                    <p class="text-xs font-bold text-slate-500">Tidak ada riwayat penarikan dana pada periode ini</p>
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left border-collapse">
                                        <thead>
                                            <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                                <th class="py-3 pr-4">Kode WD &amp; Tanggal</th>
                                                <th class="py-3 px-3">Mitra Rental</th>
                                                <th class="py-3 px-3">Rekening Tujuan</th>
                                                <th class="py-3 px-3">Status</th>
                                                <th class="py-3 pl-3 text-right">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 text-xs">
                                            @foreach ($penarikanList as $wd)
                                                @php
                                                    $wdBadge = match ($wd->status) {
                                                        'selesai'  => 'bg-rimba-soft text-rimba-primary border-emerald-200',
                                                        'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                        'diajukan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                        'ditolak'  => 'bg-red-50 text-red-700 border-red-200',
                                                        default    => 'bg-slate-100 text-slate-600 border-slate-200',
                                                    };
                                                @endphp
                                                <tr class="hover:bg-slate-50/80 transition">
                                                    <td class="py-3 pr-4 whitespace-nowrap">
                                                        <p class="font-extrabold text-slate-900 tabular-nums">WD-{{ str_pad((string) $wd->id, 5, '0', STR_PAD_LEFT) }}</p>
                                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                                            {{ $wd->created_at ? \Carbon\Carbon::parse($wd->created_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}
                                                        </p>
                                                    </td>
                                                    <td class="py-3 px-3 font-bold text-slate-800">{{ $wd->nama_usaha }}</td>
                                                    <td class="py-3 px-3 text-[11px] text-slate-600">
                                                        <span class="font-extrabold text-slate-800 uppercase">{{ $wd->nama_bank }}</span>
                                                        {{ $wd->nomor_rekening }} (a.n. {{ $wd->pemilik_akun_bank }})
                                                    </td>
                                                    <td class="py-3 px-3 whitespace-nowrap">
                                                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold {{ $wdBadge }}">
                                                            {{ ucfirst($wd->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="py-3 pl-3 text-right font-extrabold tabular-nums whitespace-nowrap {{ $wd->status === 'selesai' ? 'text-rimba-coral' : 'text-slate-700' }}">
                                                        Rp {{ number_format($wd->jumlah, 0, ',', '.') }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>

    <script>
        const formatRp = (val) => 'Rp ' + Number(val || 0).toLocaleString('id-ID');

        // 1. Grafik Tren GMV vs Pendapatan Platform
        const trendCanvas = document.getElementById('trendRevenueChart');
        if (trendCanvas && typeof Chart !== 'undefined') {
            const chartLabels   = @json($chartData['labels']);
            const chartGmv      = @json($chartData['gmv']);
            const chartPlatform = @json($chartData['platform']);

            new Chart(trendCanvas, {
                type: 'bar',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'GMV Transaksi',
                            data: chartGmv,
                            backgroundColor: 'rgba(28, 66, 46, 0.16)',
                            borderColor: '#1C422E',
                            borderWidth: 1.5,
                            borderRadius: 8,
                            order: 2,
                        },
                        {
                            type: 'line',
                            label: 'Pendapatan Platform',
                            data: chartPlatform,
                            borderColor: '#DC765B',
                            backgroundColor: 'rgba(220, 118, 91, 0.14)',
                            borderWidth: 2.5,
                            pointRadius: 3.5,
                            pointHoverRadius: 5,
                            pointBackgroundColor: '#DC765B',
                            tension: 0.35,
                            fill: true,
                            order: 1,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: {
                            position: 'top',
                            align: 'end',
                            labels: {
                                usePointStyle: true,
                                boxWidth: 8,
                                font: { family: 'Plus Jakarta Sans', size: 11, weight: '700' },
                                color: '#475569'
                            }
                        },
                        tooltip: {
                            backgroundColor: '#143122',
                            padding: 12,
                            cornerRadius: 12,
                            titleFont: { family: 'Plus Jakarta Sans', size: 12, weight: '700' },
                            bodyFont: { family: 'Plus Jakarta Sans', size: 11 },
                            callbacks: {
                                label: (ctx) => ` ${ctx.dataset.label}: ${formatRp(ctx.parsed.y)}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', size: 11 }, color: '#64748b' }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                font: { family: 'Plus Jakarta Sans', size: 11 },
                                color: '#64748b',
                                callback: (v) => v >= 1000000 ? 'Rp ' + (v / 1000000).toFixed(1) + 'jt' : (v >= 1000 ? 'Rp ' + (v / 1000).toFixed(0) + 'rb' : 'Rp ' + v)
                            }
                        }
                    }
                }
            });
        }

        // 2. Grafik Doughnut Komposisi Pendapatan Platform
        const compCanvas = document.getElementById('compositionChart');
        if (compCanvas && typeof Chart !== 'undefined') {
            new Chart(compCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['Komisi Transaksi', 'Biaya Layanan', 'Langganan Mitra'],
                    datasets: [{
                        data: [
                            {{ (int) round($kpi['total_komisi']) }},
                            {{ (int) round($kpi['total_layanan']) }},
                            {{ (int) round($kpi['total_langganan']) }}
                        ],
                        backgroundColor: ['#1C422E', '#DC765B', '#4F8A6B'],
                        borderWidth: 3,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#143122',
                            padding: 10,
                            cornerRadius: 10,
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: ${formatRp(ctx.parsed)}`
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>
