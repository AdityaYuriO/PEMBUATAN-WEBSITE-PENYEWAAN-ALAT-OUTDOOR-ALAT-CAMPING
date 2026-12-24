<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Komplain Website — RimbaRent Super Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            primary: '#1565D8', // sesuaikan jika hex rimba-primary kamu berbeda
                            coral: '#1565D8',   // sesuaikan jika hex rimba-coral kamu berbeda
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .rimba-scroll-light::-webkit-scrollbar { width: 6px; height: 6px; }
        .rimba-scroll-light::-webkit-scrollbar-track { background: transparent; }
        .rimba-scroll-light::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.14);
            border-radius: 9999px;
        }
        .rimba-scroll-light::-webkit-scrollbar-thumb:hover {
            background: rgba(15, 23, 42, 0.25);
        }
    </style>
</head>
<body class="bg-[#F5F7F6] text-slate-800 antialiased font-sans">

@php
    // Hitung KPI dari variabel controller
    $cntBaru       = isset($komplainBaru) ? $komplainBaru->count() : 0;
    $cntProses     = isset($komplainProses) ? $komplainProses->count() : 0;
    $cntSelesai    = isset($komplainSelesai) ? $komplainSelesai->count() : 0;
    $cntTidakValid = isset($komplainTidakValid) ? $komplainTidakValid->count() : 0;
    $cntTotal      = $totalKomplain ?? ($cntBaru + $cntProses + $cntSelesai + $cntTidakValid);
    $cntPending    = $pendingKomplain ?? ($cntBaru + $cntProses);

    $activeStatus  = request('status', 'semua');
    $searchQuery   = request('q', '');
    $filterFoto    = request('foto', '');
    $filterSort    = request('sort', 'terbaru');
    $currentUrl    = url()->current();
    $hasFilter     = $activeStatus !== 'semua' || $searchQuery !== '' || $filterFoto !== '' || $filterSort !== 'terbaru';

    $statusMeta = [
        'baru' => [
            'label' => 'Baru',
            'pill'  => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'dot'   => 'bg-amber-500',
        ],
        'proses' => [
            'label' => 'Proses',
            'pill'  => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',
            'dot'   => 'bg-sky-500',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'pill'  => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'dot'   => 'bg-emerald-500',
        ],
        'tidak-valid' => [
            'label' => 'Tidak Valid',
            'pill'  => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
            'dot'   => 'bg-slate-400',
        ],
    ];

    $tabs = [
        'semua'       => ['label' => 'Semua',       'count' => $cntTotal],
        'baru'        => ['label' => 'Baru',        'count' => $cntBaru],
        'proses'      => ['label' => 'Proses',      'count' => $cntProses],
        'selesai'     => ['label' => 'Selesai',     'count' => $cntSelesai],
        'tidak-valid' => ['label' => 'Tidak Valid', 'count' => $cntTidakValid],
    ];

    // Helper URL foto (mendukung path storage/, path relatif, maupun URL http/https)
    $resolvePhotoUrl = function (?string $path): ?string {
        if (!$path || trim($path) === '') return null;
        $p = trim($path);
        if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, '/')) {
            return $p;
        }
        if (str_starts_with($p, 'storage/')) {
            return asset($p);
        }
        return asset('storage/' . ltrim($p, '/'));
    };

    $getInitials = function (?string $name): string {
        $parts = preg_split('/\s+/', trim((string) $name));
        $init = '';
        foreach (array_slice($parts ?: [], 0, 2) as $part) {
            $init .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        return $init ?: 'U';
    };

    $updateBaseUrl = Route::has('superadmin.komplain.update')
        ? route('superadmin.komplain.update', ['id' => '__ID__'])
        : url('/data/komplain/__ID__');

    // Siapkan payload JSON khusus halaman aktif untuk drawer detail
    $drawerPayloads = [];
    foreach ($komplain as $row) {
        $photos = [];
        $seen   = [];

        $mainUrl = $resolvePhotoUrl($row->foto ?? null);
        if ($mainUrl) {
            $seen[$mainUrl] = true;
            $photos[] = [
                'src'   => $mainUrl,
                'name'  => basename($row->foto),
                'label' => 'Foto Utama',
            ];
        }

        foreach ($row->fotoKomplain ?? [] as $fk) {
            $fkUrl = $resolvePhotoUrl($fk->path_file ?? null);
            if (!$fkUrl || isset($seen[$fkUrl])) continue;
            $seen[$fkUrl] = true;
            $photos[] = [
                'src'   => $fkUrl,
                'name'  => $fk->nama_file ?: basename($fk->path_file),
                'label' => 'Lampiran',
            ];
        }

        $createdAtFormatted = $row->created_at
            ? \Carbon\Carbon::parse($row->created_at)->translatedFormat('d M Y, H:i')
            : '-';

        $selesaiFormatted = $row->tanggal_selesai
            ? \Carbon\Carbon::parse($row->tanggal_selesai)->translatedFormat('d M Y, H:i')
            : null;

        $selesaiInput = $row->tanggal_selesai
            ? \Carbon\Carbon::parse($row->tanggal_selesai)->format('Y-m-d\TH:i')
            : '';

        $drawerPayloads[$row->id] = [
            'id'                        => $row->id,
            'user_id'                   => $row->user_id,
            'nama_lengkap'              => $row->nama_lengkap ?? '-',
            'initials'                  => $getInitials($row->nama_lengkap ?? ''),
            'email'                     => $row->email ?? '-',
            'judul'                     => $row->judul ?? '-',
            'deskripsi'                 => $row->deskripsi ?? '-',
            'status'                    => $row->status ?? 'baru',
            'tanggapan'                 => $row->tanggapan ?? '',
            'created_at_formatted'      => $createdAtFormatted,
            'tanggal_selesai_formatted' => $selesaiFormatted,
            'tanggal_selesai_input'     => $selesaiInput,
            'photos'                    => $photos,
            'update_url'                => str_replace('__ID__', (string) $row->id, $updateBaseUrl),
        ];
    }

    $isPaginator = $komplain instanceof \Illuminate\Pagination\LengthAwarePaginator;
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    {{-- SESUAIKAN path ini dengan lokasi file navbar Super Admin kamu --}}
    @include('layouts.superadmin-sidebar', [
        'pendingVerifikasi' => $pendingVerifikasi ?? 0,
        'pendingKomplain'   => $cntPending,
        'pendingPenarikan'  => $pendingPenarikan ?? 0,
    ])

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-5 sm:space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400 mb-1.5" aria-label="Breadcrumb">
                    <a href="{{ Route::has('halaman.super.admin') ? route('halaman.super.admin') : '#' }}" class="hover:text-rimba-primary transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-600 font-semibold">Pusat Komplain</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold tracking-tight text-slate-900">
                        Data Komplain Website
                    </h1>
                    {{-- <span id="headerBadge" class="contents">
                        @if ($cntPending > 0)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                {{ $cntPending }} belum selesai
                            </span>
                        @endif
                    </span> --}}
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Kelola laporan bug, kendala website, lampiran foto, dan berikan tanggapan kepada pengguna.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $currentUrl }}" id="refreshBtn"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/90 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 shadow-sm transition">
                    <svg id="refreshIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Refresh</span>
                </a>
            </div>
        </div>

        <!-- Flash Notification -->
        @if (session('success'))
            <div class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-sm">
                <p class="font-bold mb-1">Gagal menyimpan perubahan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ================= 4 KARTU KPI (KLIK UNTUK FILTER, TANPA REFRESH) ================= -->
        <section id="kpiSection" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan status komplain">
            <!-- Baru -->
            <a href="{{ $currentUrl }}?status=baru"
               class="group block bg-white rounded-2xl border {{ $activeStatus === 'baru' ? 'border-amber-400 ring-2 ring-amber-200/70' : 'border-slate-200/80 hover:border-amber-300' }} p-4 sm:p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Baru</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($cntBaru) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Menunggu ditinjau</p>
            </a>

            <!-- Proses -->
            <a href="{{ $currentUrl }}?status=proses"
               class="group block bg-white rounded-2xl border {{ $activeStatus === 'proses' ? 'border-sky-400 ring-2 ring-sky-200/70' : 'border-slate-200/80 hover:border-sky-300' }} p-4 sm:p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Proses</span>
                    <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($cntProses) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Sedang ditangani</p>
            </a>

            <!-- Selesai -->
            <a href="{{ $currentUrl }}?status=selesai"
               class="group block bg-rimba-primary text-white rounded-2xl p-4 sm:p-5 shadow-sm hover:opacity-95 hover:shadow-md transition {{ $activeStatus === 'selesai' ? 'ring-2 ring-rimba-coral' : '' }}">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-emerald-100/90">Selesai</span>
                    <span class="w-9 h-9 rounded-xl bg-white/15 text-emerald-200 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold mt-2.5 sm:mt-3">{{ number_format($cntSelesai) }}</p>
                <p class="text-[11px] text-emerald-100/75 mt-0.5">Dari {{ number_format($cntTotal) }} total komplain</p>
            </a>

            <!-- Tidak Valid -->
            <a href="{{ $currentUrl }}?status=tidak-valid"
               class="group block bg-white rounded-2xl border {{ $activeStatus === 'tidak-valid' ? 'border-slate-400 ring-2 ring-slate-200' : 'border-slate-200/80 hover:border-slate-300' }} p-4 sm:p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Tidak Valid</span>
                    <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($cntTidakValid) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Ditutup / bukan bug</p>
            </a>
        </section>

        <!-- ================= DAFTAR KOMPLAIN ================= -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

            <!-- Toolbar: Status Tabs + Filter Form -->
            <div class="p-4 sm:p-5 border-b border-slate-100 space-y-3.5">
                <!-- Tabs Status -->
                <div id="tabsBar" class="rimba-scroll-light flex items-center gap-1.5 overflow-x-auto pb-0.5">
                    @foreach ($tabs as $key => $tab)
                        @php
                            $isActive = $activeStatus === $key;
                            $tabParams = array_filter(array_merge(request()->query(), [
                                'status' => $key === 'semua' ? null : $key,
                                'page'   => null,
                            ]));
                            $tabHref = $currentUrl . (count($tabParams) ? '?' . http_build_query($tabParams) : '');
                        @endphp
                        <a href="{{ $tabHref }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition
                                  {{ $isActive ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                            <span>{{ $tab['label'] }}</span>
                            <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                                {{ $tab['count'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <!-- Search & Dropdown Filter (live, tanpa reload) -->
                <form id="filterForm" method="GET" action="{{ $currentUrl }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <input type="hidden" name="status" id="filterStatus" value="{{ $activeStatus }}">

                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text"
                               name="q"
                               id="filterQ"
                               value="{{ $searchQuery }}"
                               autocomplete="off"
                               placeholder="Cari ID, judul, deskripsi, nama lengkap, atau email..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                    </div>

                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                        <select name="foto"
                                id="filterFoto"
                                aria-label="Filter lampiran foto"
                                class="flex-1 sm:flex-none px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                            <option value="">Semua Lampiran</option>
                            <option value="ada" @selected($filterFoto === 'ada')>Ada Foto</option>
                            <option value="kosong" @selected($filterFoto === 'kosong')>Tanpa Foto</option>
                        </select>

                        <select name="sort"
                                id="filterSort"
                                aria-label="Urutkan komplain"
                                class="flex-1 sm:flex-none px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                            <option value="terbaru" @selected($filterSort === 'terbaru')>Terbaru</option>
                            <option value="terlama" @selected($filterSort === 'terlama')>Terlama</option>
                        </select>

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold shadow-sm transition cursor-pointer shrink-0">
                            Cari
                        </button>

                        <button type="button"
                                id="resetBtn"
                                class="{{ $hasFilter ? '' : 'hidden' }} px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-rimba-coral hover:bg-rose-50/70 transition shrink-0 cursor-pointer">
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- ====== AREA HASIL (diganti dinamis lewat JS) ====== -->
            <div id="resultsArea" class="transition-opacity duration-150">
                @if ($komplain->count() > 0)
                    <!-- DESKTOP VIEW: Tabel 4 Kolom Ringkas (md+) -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                    <th class="py-3.5 pl-5 pr-3">Komplain</th>
                                    <th class="py-3.5 px-3">Pelapor</th>
                                    <th class="py-3.5 px-3">Lampiran</th>
                                    <th class="py-3.5 pl-3 pr-5 text-right">Status & Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($komplain as $row)
                                    @php
                                        $payload = $drawerPayloads[$row->id];
                                        $st      = $statusMeta[$row->status] ?? $statusMeta['baru'];
                                        $photos  = $payload['photos'];
                                        $thumb   = $photos[0]['src'] ?? null;
                                    @endphp
                                    <tr data-open-id="{{ $row->id }}" class="group hover:bg-emerald-50/40 transition cursor-pointer align-top">
                                        <!-- Komplain -->
                                        <td class="py-4 pl-5 pr-3 max-w-[420px]">
                                            <div class="flex items-start gap-3">
                                                @if ($thumb)
                                                    <img src="{{ $thumb }}" alt="Foto komplain" loading="lazy" class="w-11 h-11 rounded-xl object-cover border border-slate-200 shrink-0 mt-0.5">
                                                @else
                                                    <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 mt-0.5">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-2">
                                                        <span class="font-mono text-[11px] font-bold text-rimba-primary">#{{ $row->id }}</span>
                                                        <p class="text-[13px] font-bold text-slate-900 group-hover:text-rimba-primary transition truncate">
                                                            {{ $row->judul }}
                                                        </p>
                                                    </div>
                                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $row->deskripsi }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Pelapor -->
                                        <td class="py-4 px-3 whitespace-nowrap">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full bg-rimba-primary/10 text-rimba-primary flex items-center justify-center text-[11px] font-extrabold shrink-0">
                                                    {{ $payload['initials'] }}
                                                </div>
                                                <div class="leading-tight min-w-0">
                                                    <p class="text-xs font-bold text-slate-800 truncate max-w-[180px]">{{ $row->nama_lengkap }}</p>
                                                    <p class="text-[11px] text-slate-400 mt-0.5 truncate max-w-[180px]">{{ $row->email }}</p>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Lampiran -->
                                        <td class="py-4 px-3 whitespace-nowrap">
                                            @if (count($photos) > 0)
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-2xl bg-emerald-50 text-emerald-700 text-[11px] font-semibold">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5v-15A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z" />
                                                    </svg>
                                                    {{ count($photos) }} foto
                                                </span>
                                            @else
                                                <span class="text-xs text-slate-400">Tanpa foto</span>
                                            @endif
                                        </td>

                                        <!-- Status & Tanggal -->
                                        <td class="py-4 pl-3 pr-5 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center gap-3">
                                                <div class="text-right">
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold {{ $st['pill'] }}">
                                                        <span class="w-1.5 h-1.5 rounded-full {{ $st['dot'] }}"></span>
                                                        {{ $st['label'] }}
                                                    </span>
                                                    <p class="text-[11px] text-slate-400 mt-1">
                                                        {{ $payload['tanggal_selesai_formatted'] ? 'Selesai ' . $payload['tanggal_selesai_formatted'] : $payload['created_at_formatted'] }}
                                                    </p>
                                                </div>
                                                <svg class="w-4 h-4 text-slate-300 group-hover:text-rimba-primary group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                                </svg>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- MOBILE VIEW: Kartu Stacked (< md) -->
                    <div class="md:hidden divide-y divide-slate-100">
                        @foreach ($komplain as $row)
                            @php
                                $payload = $drawerPayloads[$row->id];
                                $st      = $statusMeta[$row->status] ?? $statusMeta['baru'];
                                $photos  = $payload['photos'];
                            @endphp
                            <article data-open-id="{{ $row->id }}" class="p-4 active:bg-emerald-50/50 hover:bg-slate-50/80 transition cursor-pointer space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="font-mono text-[11px] font-bold text-rimba-primary">#{{ $row->id }}</span>
                                        <span class="text-[11px] text-slate-400 truncate">{{ $payload['created_at_formatted'] }}</span>
                                    </div>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold shrink-0 {{ $st['pill'] }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $st['dot'] }}"></span>
                                        {{ $st['label'] }}
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug line-clamp-2">{{ $row->judul }}</h3>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $row->deskripsi }}</p>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1 text-[11px] text-slate-500">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <div class="w-6 h-6 rounded-full bg-rimba-primary/10 text-rimba-primary flex items-center justify-center text-[10px] font-extrabold shrink-0">
                                            {{ $payload['initials'] }}
                                        </div>
                                        <span class="font-semibold text-slate-700 truncate">{{ $row->nama_lengkap }}</span>
                                    </div>
                                    @if (count($photos) > 0)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-2xl bg-emerald-50 text-emerald-700 font-semibold shrink-0">
                                            {{ count($photos) }} foto
                                        </span>
                                    @else
                                        <span class="text-slate-400 shrink-0">Tanpa foto</span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="py-16 px-6 text-center">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-rimba-primary flex items-center justify-center mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-sm font-bold text-slate-800">Belum ada data komplain</p>
                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                            @if ($hasFilter)
                                Tidak ada komplain yang cocok dengan filter atau kata kunci pencarian saat ini.
                            @else
                                Semua berjalan normal, belum ada laporan kendala website yang masuk.
                            @endif
                        </p>
                        @if ($hasFilter)
                            <a href="{{ $currentUrl }}"
                               class="inline-flex mt-4 px-4 py-2 rounded-xl bg-rimba-primary text-white text-xs font-bold hover:opacity-95 transition">
                                Tampilkan Semua
                            </a>
                        @endif
                    </div>
                @endif

                <!-- ================= FOOTER & PAGINATION RESPONSIF ================= -->
                <div class="px-4 sm:px-5 py-4 bg-slate-50/60 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-500">
                    @if ($isPaginator)
                        <div>
                            Menampilkan
                            <span class="font-bold text-slate-800">{{ $komplain->firstItem() ?? 0 }}</span>–<span class="font-bold text-slate-800">{{ $komplain->lastItem() ?? 0 }}</span>
                            dari <span class="font-bold text-slate-800">{{ number_format($komplain->total()) }}</span> komplain
                        </div>

                        @if ($komplain->hasPages())
                            @php
                                $cur  = $komplain->currentPage();
                                $last = $komplain->lastPage();
                                $start = max(1, $cur - 2);
                                $end   = min($last, $cur + 2);
                            @endphp
                            <nav class="flex items-center justify-between sm:justify-end gap-1.5" aria-label="Navigasi halaman">
                                <!-- Sebelumnya -->
                                @if ($komplain->onFirstPage())
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200/80 text-slate-300 font-semibold cursor-not-allowed">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                        </svg>
                                        <span class="hidden sm:inline">Prev</span>
                                    </span>
                                @else
                                    <a href="{{ $komplain->previousPageUrl() }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:border-rimba-primary hover:text-rimba-primary font-semibold shadow-sm transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                                        </svg>
                                        <span class="hidden sm:inline">Prev</span>
                                    </a>
                                @endif

                                <!-- Nomor Halaman (Desktop & Tablet) -->
                                <div class="hidden sm:flex items-center gap-1">
                                    @if ($start > 1)
                                        <a href="{{ $komplain->url(1) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 hover:border-rimba-primary hover:text-rimba-primary font-semibold transition">1</a>
                                        @if ($start > 2)
                                            <span class="px-1 text-slate-400">...</span>
                                        @endif
                                    @endif

                                    @for ($page = $start; $page <= $end; $page++)
                                        @if ($page === $cur)
                                            <span aria-current="page" class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-rimba-primary text-white font-bold shadow-sm">
                                                {{ $page }}
                                            </span>
                                        @else
                                            <a href="{{ $komplain->url($page) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 hover:border-rimba-primary hover:text-rimba-primary font-semibold transition">
                                                {{ $page }}
                                            </a>
                                        @endif
                                    @endfor

                                    @if ($end < $last)
                                        @if ($end < $last - 1)
                                            <span class="px-1 text-slate-400">...</span>
                                        @endif
                                        <a href="{{ $komplain->url($last) }}" class="w-8 h-8 inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 text-slate-600 hover:border-rimba-primary hover:text-rimba-primary font-semibold transition">{{ $last }}</a>
                                    @endif
                                </div>

                                <!-- Indikator halaman ringkas di HP -->
                                <span class="sm:hidden text-xs font-semibold text-slate-600">
                                    Hal {{ $cur }} / {{ $last }}
                                </span>

                                <!-- Berikutnya -->
                                @if ($komplain->hasMorePages())
                                    <a href="{{ $komplain->nextPageUrl() }}"
                                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-slate-700 hover:border-rimba-primary hover:text-rimba-primary font-semibold shadow-sm transition">
                                        <span class="hidden sm:inline">Next</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </a>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-white border border-slate-200/80 text-slate-300 font-semibold cursor-not-allowed">
                                        <span class="hidden sm:inline">Next</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                                        </svg>
                                    </span>
                                @endif
                            </nav>
                        @endif
                    @else
                        <div>
                            Total ditampilkan: <span class="font-bold text-slate-800">{{ $komplain->count() }}</span> komplain
                        </div>
                    @endif
                </div>
            </div>
            <!-- ====== /AREA HASIL ====== -->
        </section>
    </main>
</div>

<!-- ================= SLIDE-OVER DRAWER DETAIL & TANGGAPAN ================= -->
<div id="drawerBackdrop"
     class="fixed inset-0 z-50 bg-slate-900/45 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-200 flex justify-end">

    <aside id="drawerPanel"
           role="dialog"
           aria-modal="true"
           aria-labelledby="drawerJudul"
           class="w-full sm:max-w-xl bg-white h-full shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-out">

        <!-- Header Drawer -->
        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex items-start justify-between gap-4 shrink-0">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-1.5">
                    <span id="drawerId" class="text-xs font-extrabold font-mono text-rimba-primary bg-emerald-50 px-2 py-0.5 rounded-2xl">#0</span>
                    <span id="drawerStatusPill" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold">Status</span>
                </div>
                <h2 id="drawerJudul" class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug">Judul Komplain</h2>
                <p id="drawerMetaWaktu" class="text-xs text-slate-400 mt-1">Dikirim pada -</p>
            </div>

            <button type="button"
                    id="closeDrawerBtn"
                    aria-label="Tutup panel detail"
                    class="p-2 -mr-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Isi Drawer -->
        <div class="rimba-scroll-light flex-1 overflow-y-auto px-5 sm:px-6 py-5 space-y-5 sm:space-y-6">

            <!-- Info Pelapor & Tanggal Selesai -->
            <div class="rounded-2xl bg-slate-50 border border-slate-200/75 p-4 space-y-3.5">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div id="drawerAvatar" class="w-10 h-10 rounded-full bg-rimba-primary text-white flex items-center justify-center text-xs font-extrabold shrink-0">
                            U
                        </div>
                        <div class="min-w-0">
                            <p id="drawerNamaLengkap" class="text-sm font-bold text-slate-900 truncate">-</p>
                            <p id="drawerEmail" class="text-xs text-slate-500 truncate">-</p>
                        </div>
                    </div>
                    <button type="button"
                            id="copyEmailBtn"
                            class="px-2.5 py-1.5 rounded-2xl bg-white border border-slate-200 text-[11px] font-semibold text-slate-600 hover:text-rimba-primary hover:border-rimba-primary/40 transition shrink-0 cursor-pointer">
                        Salin Email
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-3 border-t border-slate-200/70 text-xs">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">User ID</p>
                        <p id="drawerUserId" class="font-mono font-semibold text-slate-700 mt-0.5">-</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal Selesai</p>
                        <p id="drawerTanggalSelesai" class="font-semibold text-slate-700 mt-0.5">-</p>
                    </div>
                </div>
            </div>

            <!-- Deskripsi Komplain -->
            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi Kendala</h3>
                <p id="drawerDeskripsi" class="text-[13px] leading-relaxed text-slate-700 bg-white border border-slate-200/80 rounded-2xl p-4 whitespace-pre-line">-</p>
            </div>

            <!-- Galeri Foto (komplain.foto + foto_komplain) -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Lampiran Foto</h3>
                    <span id="drawerFotoCount" class="text-[11px] font-semibold text-slate-500">0 foto</span>
                </div>
                <div id="drawerGallery" class="grid grid-cols-2 gap-2.5"></div>
            </div>

            <!-- Tanggapan Tersimpan -->
            <div id="currentTanggapanBox" class="hidden">
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Tanggapan Tersimpan</h3>
                <div class="rounded-2xl bg-emerald-50/80 border border-emerald-200/70 p-4">
                    <p id="currentTanggapanText" class="text-[13px] leading-relaxed text-emerald-950 whitespace-pre-line"></p>
                </div>
            </div>

            <!-- Form Tindak Lanjut (PATCH via fetch, tanpa reload) -->
            <form id="updateForm" method="POST" action="#" class="rounded-2xl bg-slate-50 border border-slate-200/90 p-4 sm:p-5 space-y-4">
                @csrf
                @method('PATCH')

                <input type="hidden" id="inputStatusHidden" name="status" value="baru">

                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-extrabold text-slate-900">Tindak Lanjut Admin</h3>
                    <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-rimba-primary/10 text-rimba-primary">
                        Super Admin
                    </span>
                </div>

                <!-- Pilihan Status Enum -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Status Komplain</label>
                    <div id="statusButtonGroup" class="grid grid-cols-2 sm:grid-cols-4 gap-2"></div>
                </div>

                <!-- Tanggal Selesai -->
                <div id="tanggalSelesaiWrap" class="hidden">
                    <label for="inputTanggalSelesai" class="block text-xs font-bold text-slate-700 mb-1.5">
                        Tanggal Selesai
                    </label>
                    <input type="datetime-local"
                           id="inputTanggalSelesai"
                           name="tanggal_selesai"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                    <p class="text-[11px] text-slate-400 mt-1">Otomatis terisi waktu sekarang jika dibiarkan kosong saat status selesai / tidak valid.</p>
                </div>

                <!-- Tanggapan -->
                <div>
                    <div class="flex flex-wrap items-center justify-between gap-1 mb-1.5">
                        <label for="inputTanggapan" class="text-xs font-bold text-slate-700">Tanggapan</label>
                        <span class="text-[10px] text-slate-400">Klik template untuk isi cepat</span>
                    </div>

                    <div class="flex flex-wrap gap-1.5 mb-2">
                        <button type="button" data-quick-reply="Terima kasih atas laporannya. Kendala sedang kami periksa bersama tim teknis."
                                class="px-2.5 py-1 rounded-2xl bg-white border border-slate-200 text-[11px] font-medium text-slate-600 hover:border-rimba-primary hover:text-rimba-primary transition cursor-pointer">
                            Sedang diperiksa
                        </button>
                        <button type="button" data-quick-reply="Kendala sudah kami perbaiki. Silakan muat ulang halaman (Ctrl+F5) dan coba kembali ya."
                                class="px-2.5 py-1 rounded-2xl bg-white border border-slate-200 text-[11px] font-medium text-slate-600 hover:border-rimba-primary hover:text-rimba-primary transition cursor-pointer">
                            Sudah diperbaiki
                        </button>
                        <button type="button" data-quick-reply="Setelah kami cek, kendala ini bukan disebabkan error pada sistem website. Silakan hubungi tim bantuan jika butuh panduan."
                                class="px-2.5 py-1 rounded-2xl bg-white border border-slate-200 text-[11px] font-medium text-slate-600 hover:border-rimba-primary hover:text-rimba-primary transition cursor-pointer">
                            Bukan bug web
                        </button>
                    </div>

                    <textarea id="inputTanggapan"
                              name="tanggapan"
                              rows="3"
                              placeholder="Tulis tanggapan untuk pelapor..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition"></textarea>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 pt-1">
                    <button type="button"
                            id="cancelDrawerBtn"
                            class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            id="saveBtn"
                            class="px-5 py-2.5 rounded-xl bg-rimba-primary hover:opacity-95 disabled:opacity-60 disabled:cursor-wait text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </aside>
</div>

<!-- ================= LIGHTBOX ZOOM & SLIDE FOTO ================= -->
<div id="lightbox"
     class="fixed inset-0 z-[60] bg-slate-950/92 backdrop-blur-sm hidden flex-col items-center justify-center p-4">
    <button type="button"
            id="closeLightboxBtn"
            aria-label="Tutup foto"
            class="absolute top-4 right-4 p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <div class="relative flex items-center justify-center w-full max-w-4xl">
        <button type="button"
                id="prevPhotoBtn"
                aria-label="Foto sebelumnya"
                class="hidden absolute left-0 sm:left-2 p-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>

        <img id="lightboxImg" src="" alt="Lampiran komplain" class="max-h-[80vh] max-w-full rounded-xl shadow-2xl object-contain">

        <button type="button"
                id="nextPhotoBtn"
                aria-label="Foto berikutnya"
                class="hidden absolute right-0 sm:right-2 p-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>
    </div>

    <p id="lightboxCaption" class="mt-3 text-xs font-medium text-white/85 text-center"></p>
</div>

<!-- ================= LOADER BAR & TOAST ================= -->
<div id="topLoader" class="fixed top-0 left-0 right-0 h-0.5 bg-rimba-coral z-[80] opacity-0 transition-opacity duration-200 animate-pulse"></div>
<div id="toastContainer" class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 z-[70] flex flex-col gap-2 pointer-events-none"></div>

<!-- Data drawer (diperbarui otomatis tiap kali list dimuat ulang) -->
<script type="application/json" id="drawerData">@json($drawerPayloads)</script>

<!-- ================= SCRIPT INTERAKTIF (TANPA REFRESH) ================= -->
<script>
    (function () {
        // ===== Data & konstanta =====
        let DATA = JSON.parse(document.getElementById('drawerData').textContent || '{}');
        const POLL_MS = 30000; // auto-refresh data tiap 30 detik. Isi 0 untuk mematikan.

        const STATUS = {
            'baru':        { label: 'Baru',        pill: 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',       dot: 'bg-amber-500',   activeBtn: 'bg-amber-500 text-white border-amber-500 shadow-sm' },
            'proses':      { label: 'Proses',      pill: 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',             dot: 'bg-sky-500',     activeBtn: 'bg-sky-600 text-white border-sky-600 shadow-sm' },
            'selesai':     { label: 'Selesai',     pill: 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200', dot: 'bg-emerald-500', activeBtn: 'bg-rimba-primary text-white border-rimba-primary shadow-sm' },
            'tidak-valid': { label: 'Tidak Valid', pill: 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',      dot: 'bg-slate-400',   activeBtn: 'bg-slate-700 text-white border-slate-700 shadow-sm' },
        };

        // ===== Elemen =====
        const $ = (id) => document.getElementById(id);

        const backdrop     = $('drawerBackdrop');
        const panel        = $('drawerPanel');
        const updateForm   = $('updateForm');
        const statusHidden = $('inputStatusHidden');
        const tanggapanEl  = $('inputTanggapan');
        const tglWrapEl    = $('tanggalSelesaiWrap');
        const tglInputEl   = $('inputTanggalSelesai');
        const saveBtn      = $('saveBtn');

        const lightbox     = $('lightbox');
        const lightboxImg  = $('lightboxImg');
        const lightboxCap  = $('lightboxCaption');
        const prevBtn      = $('prevPhotoBtn');
        const nextBtn      = $('nextPhotoBtn');

        const filterForm   = $('filterForm');
        const fStatus      = $('filterStatus');
        const fQ           = $('filterQ');
        const fFoto        = $('filterFoto');
        const fSort        = $('filterSort');
        const resetBtn     = $('resetBtn');
        const resultsArea  = $('resultsArea');
        const topLoader    = $('topLoader');
        const refreshIcon  = $('refreshIcon');

        let selectedStatus = 'baru';
        let lightboxPhotos = [];
        let lightboxIndex  = 0;
        let page           = parseInt(new URLSearchParams(location.search).get('page'), 10) || 1;
        let controller     = null;
        let debounceTimer  = null;

        // ===== Util =====
        const pad2 = (n) => String(n).padStart(2, '0');
        const nowLocalInput = () => {
            const d = new Date();
            return `${d.getFullYear()}-${pad2(d.getMonth() + 1)}-${pad2(d.getDate())}T${pad2(d.getHours())}:${pad2(d.getMinutes())}`;
        };

        const showToast = (msg, type = 'ok') => {
            const box = $('toastContainer');
            const el = document.createElement('div');
            el.className = 'pointer-events-auto px-4 py-3 rounded-xl text-white text-xs font-semibold shadow-lg transition-all duration-300 ' +
                (type === 'err' ? 'bg-rose-600' : 'bg-slate-900');
            el.textContent = msg;
            box.appendChild(el);
            setTimeout(() => {
                el.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => el.remove(), 250);
            }, type === 'err' ? 4000 : 2400);
        };

        const isDrawerOpen   = () => !backdrop.classList.contains('pointer-events-none');
        const isLightboxOpen = () => !lightbox.classList.contains('hidden');

        // ===== FILTER & LOAD LIST (tanpa reload) =====
        const buildParams = () => {
            const p = new URLSearchParams();
            if (fStatus.value && fStatus.value !== 'semua') p.set('status', fStatus.value);
            if (fQ.value.trim() !== '') p.set('q', fQ.value.trim());
            if (fFoto.value) p.set('foto', fFoto.value);
            if (fSort.value && fSort.value !== 'terbaru') p.set('sort', fSort.value);
            if (page > 1) p.set('page', String(page));
            return p;
        };

        const syncReset = () => {
            const has = (fStatus.value && fStatus.value !== 'semua') ||
                        fQ.value.trim() !== '' || fFoto.value !== '' ||
                        (fSort.value && fSort.value !== 'terbaru');
            resetBtn.classList.toggle('hidden', !has);
        };

        const applyParams = (sp) => {
            fStatus.value = sp.get('status') || 'semua';
            fQ.value      = sp.get('q') || '';
            fFoto.value   = sp.get('foto') || '';
            fSort.value   = sp.get('sort') || 'terbaru';
            page          = parseInt(sp.get('page'), 10) || 1;
            syncReset();
        };

        const setLoading = (on, silent) => {
            refreshIcon.classList.toggle('animate-spin', on);
            if (silent) return;
            topLoader.classList.toggle('opacity-0', !on);
            resultsArea.classList.toggle('opacity-50', on);
            resultsArea.classList.toggle('pointer-events-none', on);
        };

        const SWAP_IDS = ['kpiSection', 'tabsBar', 'resultsArea', 'headerBadge'];

        const load = async ({ push = true, silent = false } = {}) => {
            if (controller) controller.abort();
            const ctl = new AbortController();
            controller = ctl;

            const qs  = buildParams().toString();
            const url = location.pathname + (qs ? '?' + qs : '');
            setLoading(true, silent);

            try {
                const res = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    credentials: 'same-origin',
                    signal: ctl.signal,
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);

                const html = await res.text();
                const doc  = new DOMParser().parseFromString(html, 'text/html');

                // Kalau yang kembali bukan halaman ini (mis. sesi habis -> login), pindah halaman biasa
                if (!doc.getElementById('resultsArea')) {
                    window.location.href = url;
                    return;
                }

                SWAP_IDS.forEach((id) => {
                    const fresh = doc.getElementById(id);
                    const old   = $(id);
                    if (fresh && old) old.innerHTML = fresh.innerHTML;
                });

                const freshData = doc.getElementById('drawerData');
                if (freshData) DATA = JSON.parse(freshData.textContent || '{}');

                const current = location.pathname + location.search;
                if (push && current !== url) history.pushState(null, '', url);
            } catch (err) {
                if (err.name !== 'AbortError') showToast('Gagal memuat data. Periksa koneksi lalu coba lagi.', 'err');
            } finally {
                if (ctl === controller) setLoading(false, silent);
            }
        };

        // Search live (debounce)
        fQ.addEventListener('input', () => {
            syncReset();
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => { page = 1; load(); }, 350);
        });

        [fFoto, fSort].forEach((el) => el.addEventListener('change', () => {
            page = 1; syncReset(); load();
        }));

        filterForm.addEventListener('submit', (e) => {
            e.preventDefault();
            clearTimeout(debounceTimer);
            page = 1; load();
        });

        resetBtn.addEventListener('click', () => {
            applyParams(new URLSearchParams());
            load();
        });

        $('refreshBtn').addEventListener('click', (e) => {
            e.preventDefault();
            load({ push: false });
        });

        // Intercept klik link KPI, tab, pagination & "Tampilkan Semua"
        document.addEventListener('click', (e) => {
            const a = e.target.closest('a');
            if (!a || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
            if (!a.closest('#kpiSection, #tabsBar, #resultsArea')) return;

            e.preventDefault();
            const sp = new URL(a.href, location.origin).searchParams;

            if (a.closest('#resultsArea nav')) {
                // Pagination: ambil nomor halamannya saja, filter tetap dari form
                page = parseInt(sp.get('page'), 10) || 1;
                load().then(() => {
                    $('filterForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            } else {
                applyParams(sp);
                load();
            }
        });

        // Tombol Back/Forward browser
        window.addEventListener('popstate', () => {
            applyParams(new URLSearchParams(location.search));
            load({ push: false });
        });

        // Auto refresh senyap
        if (POLL_MS > 0) {
            setInterval(() => {
                if (document.hidden || isDrawerOpen() || isLightboxOpen()) return;
                load({ push: false, silent: true });
            }, POLL_MS);
        }

        // ===== Drawer =====
        const syncTanggalVisibility = () => {
            const isDone = selectedStatus === 'selesai' || selectedStatus === 'tidak-valid';
            tglWrapEl.classList.toggle('hidden', !isDone);
            if (isDone && !tglInputEl.value) {
                tglInputEl.value = nowLocalInput();
            }
        };

        const renderStatusButtons = () => {
            statusHidden.value = selectedStatus;
            const wrap = $('statusButtonGroup');
            wrap.innerHTML = '';

            Object.entries(STATUS).forEach(([key, meta]) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.textContent = meta.label;
                btn.className = 'px-2.5 py-2.5 rounded-xl text-xs font-bold border transition cursor-pointer text-center ' +
                    (selectedStatus === key
                        ? meta.activeBtn
                        : 'bg-white text-slate-600 border-slate-200 hover:border-slate-300');
                btn.addEventListener('click', () => {
                    selectedStatus = key;
                    renderStatusButtons();
                    syncTanggalVisibility();
                });
                wrap.appendChild(btn);
            });
        };

        const openDrawer = (id) => {
            const r = DATA[id];
            if (!r) return;

            selectedStatus = r.status || 'baru';
            const st = STATUS[selectedStatus] || STATUS['baru'];

            $('drawerId').textContent = `#${r.id}`;
            $('drawerJudul').textContent = r.judul;
            $('drawerMetaWaktu').textContent = `Dikirim pada ${r.created_at_formatted}`;

            const stPill = $('drawerStatusPill');
            stPill.className = `inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold ${st.pill}`;
            stPill.innerHTML = '';
            const dot = document.createElement('span');
            dot.className = `w-1.5 h-1.5 rounded-full ${st.dot}`;
            stPill.appendChild(dot);
            stPill.appendChild(document.createTextNode(st.label));

            $('drawerAvatar').textContent = r.initials;
            $('drawerNamaLengkap').textContent = r.nama_lengkap;
            $('drawerEmail').textContent = r.email;
            $('drawerUserId').textContent = r.user_id ? `#${r.user_id}` : 'Tamu';
            $('drawerTanggalSelesai').textContent = r.tanggal_selesai_formatted || 'Belum selesai';
            $('drawerDeskripsi').textContent = r.deskripsi;

            // Galeri foto
            const photos = Array.isArray(r.photos) ? r.photos : [];
            $('drawerFotoCount').textContent = `${photos.length} foto`;
            const gallery = $('drawerGallery');
            gallery.innerHTML = '';

            if (photos.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'col-span-2 text-xs text-slate-400 italic py-5 px-4 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center';
                empty.textContent = 'Pelapor tidak melampirkan foto.';
                gallery.appendChild(empty);
            } else {
                photos.forEach((p, idx) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'group text-left rounded-xl overflow-hidden bg-slate-100 border border-slate-200 hover:border-rimba-primary/50 transition cursor-zoom-in';

                    const imgWrap = document.createElement('div');
                    imgWrap.className = 'relative aspect-video overflow-hidden';

                    const img = document.createElement('img');
                    img.src = p.src;
                    img.alt = p.name || 'Foto';
                    img.className = 'w-full h-full object-cover group-hover:scale-105 transition duration-200';

                    const tag = document.createElement('span');
                    tag.className = 'absolute top-2 left-2 px-2 py-0.5 rounded-2xl bg-slate-900/70 text-white text-[10px] font-semibold';
                    tag.textContent = p.label || 'Lampiran';

                    const cap = document.createElement('p');
                    cap.className = 'px-2.5 py-1.5 text-[11px] font-medium text-slate-600 truncate bg-white';
                    cap.textContent = p.name || 'foto';

                    imgWrap.appendChild(img);
                    imgWrap.appendChild(tag);
                    btn.appendChild(imgWrap);
                    btn.appendChild(cap);
                    btn.addEventListener('click', () => openLightbox(photos, idx));
                    gallery.appendChild(btn);
                });
            }

            // Tanggapan tersimpan
            const hasTanggapan = Boolean(r.tanggapan && r.tanggapan.trim() !== '');
            $('currentTanggapanBox').classList.toggle('hidden', !hasTanggapan);
            $('currentTanggapanText').textContent = r.tanggapan || '';

            // Isi form PATCH
            updateForm.action = r.update_url;
            tanggapanEl.value = r.tanggapan || '';
            tglInputEl.value  = r.tanggal_selesai_input || '';
            renderStatusButtons();
            syncTanggalVisibility();

            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            panel.classList.remove('translate-x-full');
            document.body.classList.add('overflow-hidden');
        };

        const closeDrawer = () => {
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            panel.classList.add('translate-x-full');
            document.body.classList.remove('overflow-hidden');
        };

        // Buka drawer (event delegation, tetap jalan setelah list diganti)
        document.addEventListener('click', (e) => {
            const row = e.target.closest('[data-open-id]');
            if (row) openDrawer(row.dataset.openId);
        });

        // ===== Simpan perubahan via fetch (tanpa reload) =====
        updateForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!updateForm.action || updateForm.action.endsWith('#')) return;

            const originalText = saveBtn.textContent;
            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';

            try {
                const res = await fetch(updateForm.action, {
                    method: 'POST', // _method=PATCH sudah ada di FormData
                    body: new FormData(updateForm),
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin',
                });

                if (res.status === 422) {
                    const json = await res.json().catch(() => ({}));
                    const msgs = Object.values(json.errors || {}).flat();
                    showToast(msgs.length ? msgs.join(' ') : 'Data yang diisi belum valid.', 'err');
                    return;
                }
                if (!res.ok) throw new Error('HTTP ' + res.status);

                closeDrawer();
                showToast('Perubahan berhasil disimpan.');
                await load({ push: false, silent: true });
            } catch (err) {
                showToast('Gagal menyimpan perubahan. Coba lagi.', 'err');
            } finally {
                saveBtn.disabled = false;
                saveBtn.textContent = originalText;
            }
        });

        // ===== Lightbox =====
        const updateLightbox = () => {
            const p = lightboxPhotos[lightboxIndex];
            if (!p) return;
            lightboxImg.src = p.src;
            lightboxCap.textContent = `${p.name} (${lightboxIndex + 1} / ${lightboxPhotos.length})`;
            const multi = lightboxPhotos.length > 1;
            prevBtn.classList.toggle('hidden', !multi);
            nextBtn.classList.toggle('hidden', !multi);
        };

        const openLightbox = (photos, idx) => {
            lightboxPhotos = photos;
            lightboxIndex  = idx;
            updateLightbox();
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            lightboxImg.src = '';
        };

        // ===== Event bindings lain =====
        document.querySelectorAll('[data-quick-reply]').forEach((btn) => {
            btn.addEventListener('click', () => {
                tanggapanEl.value = btn.dataset.quickReply;
                tanggapanEl.focus();
            });
        });

        $('copyEmailBtn').addEventListener('click', () => {
            const email = $('drawerEmail').textContent;
            navigator.clipboard?.writeText(email);
            showToast(`Email "${email}" disalin.`);
        });

        prevBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            lightboxIndex = (lightboxIndex - 1 + lightboxPhotos.length) % lightboxPhotos.length;
            updateLightbox();
        });

        nextBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            lightboxIndex = (lightboxIndex + 1) % lightboxPhotos.length;
            updateLightbox();
        });

        $('closeDrawerBtn').addEventListener('click', closeDrawer);
        $('cancelDrawerBtn').addEventListener('click', closeDrawer);
        backdrop.addEventListener('click', (e) => { if (e.target === backdrop) closeDrawer(); });

        $('closeLightboxBtn').addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => { if (e.target === lightbox) closeLightbox(); });

        document.addEventListener('keydown', (e) => {
            if (isLightboxOpen()) {
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft' && lightboxPhotos.length > 1) {
                    lightboxIndex = (lightboxIndex - 1 + lightboxPhotos.length) % lightboxPhotos.length;
                    updateLightbox();
                }
                if (e.key === 'ArrowRight' && lightboxPhotos.length > 1) {
                    lightboxIndex = (lightboxIndex + 1) % lightboxPhotos.length;
                    updateLightbox();
                }
                return;
            }
            if (e.key === 'Escape' && isDrawerOpen()) {
                closeDrawer();
            }
        });
    })();
</script>
</body>
</html>
