@extends('layouts.owner')

@section('title', 'Laporan Keuangan')
@section('header-title', 'Laporan Keuangan & Arus Kas')

@section('content')
    @php
        $queryBase = array_filter([
            'preset' => $periode['preset'],
            'dari'   => $periode['preset'] === 'custom' ? $periode['dari'] : null,
            'sampai' => $periode['preset'] === 'custom' ? $periode['sampai'] : null,
            'jenis'  => $jenis !== 'semua' ? $jenis : null,
            'q'      => $q !== '' ? $q : null,
        ]);
    @endphp

    <!-- FILTER PERIODE & EXPORT -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Ringkasan Periode: {{ $periode['label'] }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Menghitung pemasukan bersih dari transaksi berstatus <strong>Selesai</strong> dan denda berstatus <strong>Lunas</strong>.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('owner.laporan.export', $queryBase) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Export CSV</span>
                </a>
                @if (Route::has('owner.penarikan'))
                    <a href="{{ route('owner.penarikan') }}"
                       class="px-4 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition">
                        Tarik Saldo →
                    </a>
                @endif
            </div>
        </div>

        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 pt-1 border-t border-slate-100">
            @php
                $presets = [
                    '7_hari'     => '7 Hari',
                    '30_hari'    => '30 Hari',
                    'bulan_ini'  => 'Bulan Ini',
                    'bulan_lalu' => 'Bulan Lalu',
                    'tahun_ini'  => 'Tahun Ini',
                    'semua'      => 'Semua Waktu',
                ];
            @endphp

            <div class="flex items-center gap-1.5 flex-wrap pt-2 xl:pt-0">
                @foreach ($presets as $key => $label)
                    <a href="{{ route('owner.laporan', ['preset' => $key]) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $periode['preset'] === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('owner.laporan') }}" method="GET" class="flex flex-wrap items-center gap-2">
                <input type="hidden" name="preset" value="custom">
                <input type="date" name="dari" value="{{ $periode['dari'] }}" required
                       class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:border-rimba-primary">
                <span class="text-xs font-bold text-slate-400">s/d</span>
                <input type="date" name="sampai" value="{{ $periode['sampai'] }}" required
                       class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:border-rimba-primary">
                <button type="submit"
                        class="h-10 px-4 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                    Terapkan
                </button>
            </form>
        </div>
    </section>

    <!-- 4 KPI UTAMA -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-rimba-primary text-white rounded-2xl p-5 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Saldo Siap Ditarik</p>
            <p class="text-2xl font-extrabold mt-1.5 tabular-nums">
                Rp {{ number_format((float) $rental->saldo, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-emerald-100/80 mt-1">Saldo real-time toko saat ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dana Tertahan (Escrow)</p>
            <p class="text-2xl font-extrabold text-rimba-coral mt-1.5 tabular-nums">
                Rp {{ number_format((float) $rental->pembayaran_tertunda, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">{{ $summary['escrow_count'] }} transaksi masih berjalan</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pemasukan Bersih Periode</p>
            <p class="text-2xl font-extrabold text-rimba-primary mt-1.5 tabular-nums">
                Rp {{ number_format($summary['total_bersih'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">
                Sewa: {{ $summary['jumlah_sewa'] }} • Denda lunas: {{ $summary['jumlah_denda'] }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Komisi Platform</p>
            <p class="text-2xl font-extrabold text-slate-800 mt-1.5 tabular-nums">
                Rp {{ number_format($summary['total_komisi'], 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">
                Denda belum bayar: Rp {{ number_format($summary['denda_pending_total'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- RINCIAN KEUANGAN MINI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
        <div class="bg-rimba-soft/70 border border-emerald-200/70 rounded-2xl px-4 py-3.5">
            <p class="text-[10px] font-bold uppercase text-rimba-primary/70">Omzet Kotor Sewa</p>
            <p class="text-sm font-extrabold text-rimba-primary mt-0.5 tabular-nums">
                Rp {{ number_format($summary['omzet_kotor'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl px-4 py-3.5">
            <p class="text-[10px] font-bold uppercase text-slate-400">Diskon Voucher</p>
            <p class="text-sm font-extrabold text-amber-600 mt-0.5 tabular-nums">
                - Rp {{ number_format($summary['total_diskon'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl px-4 py-3.5">
            <p class="text-[10px] font-bold uppercase text-slate-400">Pemasukan Denda Lunas</p>
            <p class="text-sm font-extrabold text-rimba-coral mt-0.5 tabular-nums">
                Rp {{ number_format($summary['denda_lunas'], 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl px-4 py-3.5">
            <p class="text-[10px] font-bold uppercase text-slate-400">Rata-rata / Sewa Selesai</p>
            <p class="text-sm font-extrabold text-slate-800 mt-0.5 tabular-nums">
                Rp {{ number_format($summary['rata_transaksi'], 0, ',', '.') }}
            </p>
        </div>
    </div>

    <!-- GRAFIK & TOP 5 ALAT -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Grafik Pemasukan Bersih</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Perbandingan pendapatan sewa selesai vs denda lunas</p>
                </div>
                <div class="flex items-center gap-3 text-[11px] font-bold text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-2xl bg-rimba-primary"></span> Sewa Bersih
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-2xl bg-rimba-coral"></span> Denda Lunas
                    </span>
                </div>
            </div>

            <div class="h-64 sm:h-72 relative">
                @if (empty($chart['labels']))
                    <div class="h-full flex items-center justify-center text-xs font-semibold text-slate-400">
                        Belum ada data pendapatan pada periode ini.
                    </div>
                @else
                    <canvas id="laporanChart"></canvas>
                @endif
            </div>
        </section>

        <section class="xl:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Top 5 Alat Terlaris</h3>
                <p class="text-xs text-slate-500 mt-0.5">Berdasarkan omzet sewa selesai</p>
            </div>

            @if ($topAlats->isEmpty())
                <div class="py-10 text-center text-xs text-slate-400">
                    Belum ada transaksi selesai pada periode ini.
                </div>
            @else
                <div class="space-y-3">
                    @foreach ($topAlats as $idx => $alat)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200/60">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 h-6 rounded-2xl {{ $idx === 0 ? 'bg-rimba-coral text-white' : 'bg-rimba-soft text-rimba-primary' }} text-[11px] font-extrabold flex items-center justify-center shrink-0">
                                    {{ $idx + 1 }}
                                </span>
                                @if ($alat->foto_url)
                                    <img src="{{ $alat->foto_url }}" alt="{{ $alat->nama_produk }}"
                                         class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 truncate">{{ $alat->nama_produk }}</p>
                                    <p class="text-[11px] text-slate-500">{{ (int) $alat->total_unit }} unit • {{ (int) $alat->total_trx }} transaksi</p>
                                </div>
                            </div>
                            <span class="text-xs font-extrabold text-rimba-primary shrink-0 tabular-nums">
                                Rp {{ number_format((float) $alat->total_omzet, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    <!-- TABEL BUKU KAS MUTASI -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Rincian Mutasi Pemasukan ({{ $mutasis->count() }})</h3>
                <p class="text-xs text-slate-500 mt-0.5">Total catatan pada periode ini: {{ $totalMutasi }} mutasi</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @php
                    $jenisTabs = [
                        'semua' => 'Semua',
                        'sewa'  => 'Sewa Selesai',
                        'denda' => 'Denda Lunas',
                    ];
                @endphp
                <div class="flex items-center gap-1">
                    @foreach ($jenisTabs as $key => $label)
                        <a href="{{ route('owner.laporan', array_filter([
                            'preset' => $periode['preset'],
                            'dari'   => $periode['preset'] === 'custom' ? $periode['dari'] : null,
                            'sampai' => $periode['preset'] === 'custom' ? $periode['sampai'] : null,
                            'jenis'  => $key !== 'semua' ? $key : null,
                            'q'      => $q !== '' ? $q : null,
                        ])) }}"
                           class="px-3 py-2 rounded-xl text-xs font-bold transition {{ $jenis === $key ? 'bg-rimba-primary text-white' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('owner.laporan') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="preset" value="{{ $periode['preset'] }}">
                    @if ($periode['preset'] === 'custom')
                        <input type="hidden" name="dari" value="{{ $periode['dari'] }}">
                        <input type="hidden" name="sampai" value="{{ $periode['sampai'] }}">
                    @endif
                    @if ($jenis !== 'semua')
                        <input type="hidden" name="jenis" value="{{ $jenis }}">
                    @endif
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode / penyewa..."
                           class="h-9 w-48 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:border-rimba-primary">
                    <button type="submit"
                            class="h-9 px-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>
        </div>

        @if ($mutasis->isEmpty())
            <div class="py-12 text-center">
                <p class="text-sm font-extrabold text-slate-800">Belum ada pemasukan pada periode ini</p>
                <p class="text-xs text-slate-500 mt-1">Coba ganti rentang tanggal atau selesaikan transaksi sewa yang sedang berjalan.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Tanggal &amp; Jenis</th>
                            <th class="py-3 px-4">Booking &amp; Penyewa</th>
                            <th class="py-3 px-4 text-right">Kotor</th>
                            <th class="py-3 px-4 text-right">Diskon</th>
                            <th class="py-3 px-4 text-right">Komisi</th>
                            <th class="py-3 pl-4 text-right">Masuk Saldo</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($mutasis as $m)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3.5 pr-4 align-top whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $m->jenis === 'sewa' ? 'bg-rimba-soft text-rimba-primary' : 'bg-orange-50 text-rimba-coral' }}">
                                        {{ $m->jenis === 'sewa' ? 'Sewa Selesai' : 'Denda Lunas' }}
                                    </span>
                                    <p class="text-[11px] text-slate-500 mt-1">{{ $m->tanggal_fmt }}</p>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <a href="{{ route('owner.transaksi.detail', $m->transaksi_id) }}"
                                       class="font-extrabold text-rimba-primary hover:underline">
                                        {{ $m->kode_booking }}
                                    </a>
                                    <p class="font-bold text-slate-800">{{ $m->nama_lengkap }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $m->keterangan }}</p>
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap tabular-nums text-slate-700 font-semibold">
                                    Rp {{ number_format($m->nominal_kotor, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap tabular-nums {{ $m->diskon > 0 ? 'text-amber-600 font-semibold' : 'text-slate-300' }}">
                                    {{ $m->diskon > 0 ? '- Rp ' . number_format($m->diskon, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 px-4 align-top text-right whitespace-nowrap tabular-nums {{ $m->komisi > 0 ? 'text-red-600 font-semibold' : 'text-slate-300' }}">
                                    {{ $m->komisi > 0 ? '- Rp ' . number_format($m->komisi, 0, ',', '.') : '-' }}
                                </td>
                                <td class="py-3.5 pl-4 align-top text-right whitespace-nowrap tabular-nums">
                                    <span class="font-extrabold text-rimba-primary">
                                        + Rp {{ number_format($m->pemasukan_bersih, 0, ',', '.') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    @if (!empty($chart['labels']))
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            (function () {
                const canvas = document.getElementById('laporanChart');
                if (!canvas) return;

                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [
                            {
                                label: 'Sewa Bersih',
                                data: @json($chart['sewa']),
                                backgroundColor: '#1565D8',
                                borderRadius: 6,
                                maxBarThickness: 28,
                            },
                            {
                                label: 'Denda Lunas',
                                data: @json($chart['denda']),
                                backgroundColor: '#1565D8',
                                borderRadius: 6,
                                maxBarThickness: 28,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function (ctx) {
                                        return ctx.dataset.label + ': Rp ' + Number(ctx.parsed.y || 0).toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                stacked: true,
                                grid: { display: false },
                                ticks: { font: { size: 10 }, color: '#64748B' }
                            },
                            y: {
                                stacked: true,
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' },
                                ticks: {
                                    font: { size: 10 },
                                    color: '#64748B',
                                    callback: function (value) {
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + 'jt';
                                        if (value >= 1000) return 'Rp ' + Math.round(value / 1000) + 'rb';
                                        return 'Rp ' + value;
                                    }
                                }
                            }
                        }
                    }
                });
            })();
        </script>
    @endif
@endpush
