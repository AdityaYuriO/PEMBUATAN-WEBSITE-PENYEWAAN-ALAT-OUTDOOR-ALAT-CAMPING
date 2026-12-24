<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Mitra — RimbaRent</title>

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
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            line: '#E6E2D5',
                            lineSoft: '#EFECE2',
                            muted: '#F3F0E6',
                            coral: '#1565D8',
                            coralHover: '#C86449',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 8px 24px rgba(20, 49, 34, 0.04)',
                        pill: '0 1px 3px rgba(20, 49, 34, 0.09)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        @keyframes toastIn {
            from { opacity: 0; transform: translateY(10px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-toast { animation: toastIn 0.2s ease-out; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @php
        $totalPengajuan = $rentals->count();

        $jumlahPending  = $jumlahPending ?? $rentals->whereIn('status', ['non-aktif', 'pending'])->count();
        $jumlahAktif    = $jumlahAktif ?? $rentals->where('status', 'aktif')->count();
        $jumlahDiblokir = $jumlahDiblokir ?? $rentals->where('status', 'banned')->count();

        $persenAktif = $totalPengajuan > 0 ? round(($jumlahAktif / $totalPengajuan) * 100) : 0;

        $statusMap = [
            'menunggu' => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200/90',
                'dot'   => 'bg-amber-500',
                'pulse' => true,
            ],
            'aktif' => [
                'label' => 'Aktif',
                'class' => 'bg-[#EDF6F0] text-[#1565D8] border-[#C9E2D2]',
                'dot'   => 'bg-[#0B4AB8]',
                'pulse' => false,
            ],
            'banned' => [
                'label' => 'Diblokir',
                'class' => 'bg-rose-50 text-rose-800 border-rose-200/90',
                'dot'   => 'bg-rose-500',
                'pulse' => false,
            ],
        ];
    @endphp

    <!-- ================= SIDEBAR ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN UTAMA ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white/90 backdrop-blur-md border-b border-rimba-line/90 px-5 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs min-w-0">
                <span class="text-stone-400 font-medium whitespace-nowrap">Super Admin</span>
                <svg class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-rimba-dark font-bold truncate">Verifikasi Mitra</span>
            </nav>

            <div class="flex items-center gap-3 shrink-0">
                @if ($jumlahPending > 0)
                    <button type="button"
                            class="js-jump-pending hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-50 hover:bg-amber-100 border border-amber-200/80 text-amber-800 text-[11px] font-bold transition cursor-pointer">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                        </span>
                        <span class="tabular">{{ $jumlahPending }} menunggu</span>
                    </button>
                @endif

                <div class="flex items-center gap-2.5 pl-3 border-l border-rimba-line">
                    <div class="w-8 h-8 rounded-full bg-rimba-primary text-white font-bold text-[11px] flex items-center justify-center shadow-xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-bold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[11px] text-stone-400">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Workspace -->
        <main class="p-5 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Hero Header -->
            <section class="relative overflow-hidden rounded-3xl bg-rimba-primary text-white p-6 sm:p-7 shadow-soft">
                <div class="pointer-events-none absolute -right-12 -top-12 w-52 h-52 rounded-full bg-white/[0.06]"></div>
                <div class="pointer-events-none absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-rimba-coral/15"></div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div class="space-y-1.5">
                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-white/10 border border-white/10 text-[11px] font-semibold text-emerald-100">
                            <span>Manajemen Mitra Rental</span>
                            <span class="text-white/40">•</span>
                            <span class="tabular">{{ $totalPengajuan }} terdaftar</span>
                        </div>
                        <h1 class="text-2xl sm:text-[26px] font-extrabold tracking-tight">Verifikasi Mitra Rental</h1>
                        <p class="text-xs sm:text-sm text-emerald-100/80 max-w-xl leading-relaxed">
                            Tinjau kelengkapan data basecamp, verifikasi pengajuan mitra baru, dan kelola status aktif toko rental outdoor di RimbaRent.
                        </p>
                    </div>

                    @if ($jumlahPending > 0)
                        <button type="button"
                                class="js-jump-pending self-start sm:self-auto inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-sm transition cursor-pointer shrink-0">
                            <span class="tabular">Tinjau {{ $jumlahPending }} Pengajuan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </button>
                    @else
                        <div class="self-start sm:self-auto inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold text-emerald-100 shrink-0">
                            <svg class="w-4 h-4 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Semua pengajuan beres</span>
                        </div>
                    @endif
                </div>
            </section>

            <!-- Flash Alert -->
            @if (session('success'))
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-[#EDF6F0] border border-[#C9E2D2] text-[#1565D8] text-xs font-semibold shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-rimba-light text-white flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="js-close-alert text-[#1565D8]/60 hover:text-[#1565D8] p-1 rounded-2xl transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="js-close-alert text-rose-500 hover:text-rose-800 p-1 rounded-2xl transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <!-- 4 Kartu Ringkasan (Klik untuk memfilter tabel) -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4" aria-label="Ringkasan mitra">

                <!-- Menunggu -->
                <button type="button" data-filter="menunggu"
                        class="js-stat-card group text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-amber-300 hover:-translate-y-0.5 transition-all cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-stone-500">Menunggu</span>
                        <span class="w-8 h-8 rounded-xl {{ $jumlahPending > 0 ? 'bg-amber-50 text-amber-600' : 'bg-stone-100 text-stone-400' }} flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl leading-none font-extrabold tracking-tight text-stone-900 tabular">{{ $jumlahPending }}</p>
                    <p class="mt-2.5 text-[11px] {{ $jumlahPending > 0 ? 'text-amber-700 font-semibold' : 'text-stone-400 font-medium' }}">
                        {{ $jumlahPending > 0 ? 'Perlu ditinjau segera' : 'Belum ada antrean' }}
                    </p>
                </button>

                <!-- Mitra Aktif -->
                <button type="button" data-filter="aktif"
                        class="js-stat-card group text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-emerald-300 hover:-translate-y-0.5 transition-all cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-stone-500">Mitra Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl leading-none font-extrabold tracking-tight text-stone-900 tabular">{{ $jumlahAktif }}</p>
                    <p class="mt-2.5 text-[11px] text-rimba-light font-semibold tabular">
                        {{ $persenAktif }}% dari total mitra
                    </p>
                </button>

                <!-- Total Pengajuan -->
                <button type="button" data-filter="all"
                        class="js-stat-card group text-left rounded-2xl bg-white border border-rimba-primary ring-2 ring-rimba-primary/10 p-5 shadow-soft hover:-translate-y-0.5 transition-all cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-stone-500">Total Mitra</span>
                        <span class="w-8 h-8 rounded-xl bg-rimba-primary/10 text-rimba-primary flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl leading-none font-extrabold tracking-tight text-stone-900 tabular">{{ $totalPengajuan }}</p>
                    <p class="mt-2.5 text-[11px] text-stone-500 font-medium">Semua status terdaftar</p>
                </button>

                <!-- Diblokir -->
                <button type="button" data-filter="banned"
                        class="js-stat-card group text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-rose-300 hover:-translate-y-0.5 transition-all cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-stone-500">Diblokir</span>
                        <span class="w-8 h-8 rounded-xl {{ $jumlahDiblokir > 0 ? 'bg-rose-50 text-rose-600' : 'bg-stone-100 text-stone-400' }} flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl leading-none font-extrabold tracking-tight text-stone-900 tabular">{{ $jumlahDiblokir }}</p>
                    <p class="mt-2.5 text-[11px] {{ $jumlahDiblokir > 0 ? 'text-rose-600 font-semibold' : 'text-stone-400 font-medium' }}">
                        {{ $jumlahDiblokir > 0 ? 'Akses dibekukan' : 'Tidak ada akun diblokir' }}
                    </p>
                </button>

            </section>

            <!-- ================= TABEL DAFTAR MITRA ================= -->
            <section id="tabel-mitra" class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">

                <!-- Toolbar: Filter Segmented + Search + Sort -->
                <div class="px-5 sm:px-6 py-4 border-b border-rimba-lineSoft flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">
                    <!-- Segmented Tabs -->
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-rimba-muted self-start overflow-x-auto max-w-full" role="tablist">
                        <button type="button" data-filter="all"
                                class="js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-bold bg-white text-rimba-dark shadow-pill whitespace-nowrap transition cursor-pointer">
                            Semua <span class="text-stone-400 font-semibold tabular ml-1">{{ $totalPengajuan }}</span>
                        </button>
                        <button type="button" data-filter="menunggu"
                                class="js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-semibold text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Menunggu
                            <span class="tabular ml-1 px-1.5 py-0.5 rounded-2xl text-[10px] {{ $jumlahPending > 0 ? 'bg-amber-100 text-amber-800 font-bold' : 'text-stone-400 font-semibold' }}">
                                {{ $jumlahPending }}
                            </span>
                        </button>
                        <button type="button" data-filter="aktif"
                                class="js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-semibold text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Aktif <span class="text-stone-400 font-semibold tabular ml-1">{{ $jumlahAktif }}</span>
                        </button>
                        <button type="button" data-filter="banned"
                                class="js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-semibold text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Diblokir <span class="text-stone-400 font-semibold tabular ml-1">{{ $jumlahDiblokir }}</span>
                        </button>
                    </div>

                    <!-- Search & Sort -->
                    <div class="flex items-center gap-2.5">
                        <div class="relative flex-1 sm:flex-none sm:w-72">
                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                            </svg>
                            <input type="text"
                                   id="search-mitra"
                                   placeholder="Cari usaha, kode, pemilik, kota..."
                                   autocomplete="off"
                                   class="w-full h-9 pl-9 pr-12 rounded-xl bg-[#FAF9F5] border border-rimba-line text-xs text-stone-800 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:border-rimba-primary focus:ring-2 focus:ring-rimba-primary/10 transition">
                            <kbd id="search-kbd" class="hidden sm:inline-flex items-center justify-center px-1.5 h-5 rounded-2xl bg-white border border-rimba-line text-[10px] font-bold text-stone-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none">/</kbd>
                            <button type="button"
                                    id="btn-clear-search"
                                    aria-label="Hapus pencarian"
                                    class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <select id="sort-mitra"
                                aria-label="Urutkan mitra"
                                class="h-9 px-3 rounded-xl bg-[#FAF9F5] border border-rimba-line text-xs font-semibold text-stone-700 focus:bg-white focus:outline-none focus:border-rimba-primary transition cursor-pointer shrink-0">
                            <option value="newest">Terbaru</option>
                            <option value="pending_first">Prioritas Menunggu</option>
                            <option value="oldest">Terlama</option>
                            <option value="name">Nama A–Z</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[780px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-rimba-lineSoft bg-[#FCFBF7] text-[11px] font-bold uppercase tracking-wider text-stone-400">
                                <th class="py-3.5 pl-6 pr-4 w-[32%]">Mitra Rental</th>
                                <th class="py-3.5 px-4 w-[23%]">Pemilik &amp; Lokasi</th>
                                <th class="py-3.5 px-4 w-[15%] whitespace-nowrap">Tanggal Daftar</th>
                                <th class="py-3.5 px-4 w-[12%] whitespace-nowrap">Status</th>
                                <th class="py-3.5 pl-4 pr-6 w-[18%] text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="mitra-tbody" class="divide-y divide-rimba-lineSoft">
                            @forelse ($rentals as $item)
                                @php
                                    $isMenunggu = in_array($item->status, ['non-aktif', 'pending'], true);
                                    $statusKey  = $isMenunggu ? 'menunggu' : ($item->status === 'aktif' ? 'aktif' : 'banned');
                                    $badge      = $statusMap[$statusKey];

                                    $ownerNama  = $item->owner?->nama_lengkap ?? $item->owner?->name ?? '-';
                                    $kota       = $item->regency ?? '-';
                                    $provinsi   = $item->province ?? '';
                                    $lokasiTeks = $provinsi && $kota !== '-' ? "{$kota}, {$provinsi}" : $kota;

                                    $logoUrl = null;
                                    if (!empty($item->logo)) {
                                        $logoUrl = \Illuminate\Support\Str::startsWith($item->logo, ['http://', 'https://'])
                                            ? $item->logo
                                            : asset('storage/' . ltrim($item->logo, '/'));
                                    }

                                    $carbonTgl = $item->tanggal_bergabung
                                        ? \Carbon\Carbon::parse($item->tanggal_bergabung)
                                        : ($item->created_at ? \Carbon\Carbon::parse($item->created_at) : null);
                                    $tglTampil  = $carbonTgl ? $carbonTgl->copy()->locale('id')->translatedFormat('d M Y') : '-';
                                    $tglRelatif = $carbonTgl ? $carbonTgl->copy()->locale('id')->diffForHumans() : '';
                                    $ts         = $carbonTgl ? $carbonTgl->timestamp : 0;

                                    $searchKey  = strtolower(
                                        ($item->nama_usaha ?? '') . ' ' .
                                        ($item->kode_rental ?? '') . ' ' .
                                        ($item->email ?? '') . ' ' .
                                        $ownerNama . ' ' .
                                        $lokasiTeks
                                    );
                                @endphp
                                <tr class="js-mitra-row group hover:bg-[#FAF9F4] transition-colors {{ $isMenunggu ? 'bg-amber-50/20' : '' }}"
                                    data-status="{{ $statusKey }}"
                                    data-priority="{{ $isMenunggu ? '1' : '0' }}"
                                    data-search="{{ $searchKey }}"
                                    data-name="{{ strtolower($item->nama_usaha ?? '') }}"
                                    data-ts="{{ $ts }}">

                                    <!-- Mitra rental -->
                                    <td class="py-4 pl-6 pr-4">
                                        <div class="flex items-center gap-3.5 min-w-0">
                                            @if ($logoUrl)
                                                <div class="w-11 h-11 rounded-2xl bg-white border border-rimba-line p-0.5 overflow-hidden shrink-0 shadow-2xs">
                                                    <img src="{{ $logoUrl }}"
                                                         alt="Logo {{ $item->nama_usaha }}"
                                                         class="w-full h-full object-cover rounded-xl">
                                                </div>
                                            @else
                                                <div class="w-11 h-11 rounded-2xl bg-rimba-soft text-rimba-primary border border-[#D4E4DA] font-extrabold text-xs flex items-center justify-center shrink-0">
                                                    {{ strtoupper(substr($item->nama_usaha ?? 'MR', 0, 2)) }}
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="block text-sm font-bold text-stone-900 hover:text-rimba-primary truncate transition-colors">
                                                    {{ $item->nama_usaha }}
                                                </a>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <span class="font-mono text-[11px] text-stone-400 tabular">
                                                        {{ $item->kode_rental ?? '-' }}
                                                    </span>
                                                    @if ($item->kode_rental)
                                                        <button type="button"
                                                                class="js-copy opacity-0 group-hover:opacity-100 focus:opacity-100 text-stone-400 hover:text-rimba-primary p-0.5 rounded transition cursor-pointer"
                                                                data-copy="{{ $item->kode_rental }}"
                                                                title="Salin kode rental">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                                <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                            </svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Pemilik & Lokasi -->
                                    <td class="py-4 px-4">
                                        <p class="text-[13px] font-semibold text-stone-800 truncate">{{ $ownerNama }}</p>
                                        <p class="inline-flex items-center gap-1 text-xs text-stone-400 max-w-full mt-0.5">
                                            <svg class="w-3 h-3 shrink-0 text-stone-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                            </svg>
                                            <span class="truncate">{{ $lokasiTeks }}</span>
                                        </p>
                                    </td>

                                    <!-- Tanggal Daftar -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <p class="text-[13px] font-medium text-stone-700 tabular">{{ $tglTampil }}</p>
                                        @if ($tglRelatif)
                                            <p class="text-[11px] text-stone-400 mt-0.5">{{ $tglRelatif }}</p>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badge['class'] }}">
                                            <span class="relative flex h-1.5 w-1.5">
                                                @if ($badge['pulse'])
                                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $badge['dot'] }} opacity-75"></span>
                                                @endif
                                                <span class="relative inline-flex rounded-full h-1.5 w-1.5 {{ $badge['dot'] }}"></span>
                                            </span>
                                            {{ $badge['label'] }}
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="py-4 pl-4 pr-6 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            @if ($item->status !== 'banned')
                                                <button type="button"
                                                        class="js-open-blokir inline-flex items-center h-8 px-3 rounded-xl border border-rose-200 bg-white hover:bg-rose-50 hover:border-rose-300 text-rose-700 text-xs font-bold transition cursor-pointer"
                                                        data-url="{{ route('superAdmin.blokirMitra', $item->id) }}"
                                                        data-nama="{{ $item->nama_usaha ?? 'mitra ini' }}">
                                                    Blokir
                                                </button>
                                            @endif

                                            @if ($isMenunggu)
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="inline-flex items-center gap-1 h-8 px-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-xs transition">
                                                    <span>Periksa</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                </a>
                                            @else
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="inline-flex items-center gap-1 h-8 px-3 rounded-xl border border-rimba-line bg-white hover:border-rimba-primary/40 hover:bg-rimba-soft/40 text-stone-700 hover:text-rimba-dark text-xs font-bold transition">
                                                    <span>Detail</span>
                                                    <svg class="w-3.5 h-3.5 text-stone-400 group-hover:text-rimba-primary group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 px-6 text-center">
                                        <div class="w-12 h-12 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/>
                                            </svg>
                                        </div>
                                        <p class="text-sm font-bold text-stone-800">Belum ada pengajuan mitra</p>
                                        <p class="text-xs text-stone-400 mt-1">Data pendaftaran mitra rental outdoor baru akan otomatis tampil di sini.</p>
                                    </td>
                                </tr>
                            @endforelse

                            <!-- Empty state saat filter tidak cocok -->
                            <tr id="empty-filter-row" class="hidden">
                                <td colspan="5" class="py-14 px-6 text-center">
                                    <p class="text-sm font-bold text-stone-700">Tidak ada mitra yang cocok</p>
                                    <p class="text-xs text-stone-400 mt-1">
                                        Coba ubah kata kunci pencarian atau
                                        <button type="button" id="btn-reset-inline" class="font-bold text-rimba-primary hover:underline cursor-pointer">reset semua filter</button>.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="px-6 py-3.5 border-t border-rimba-lineSoft bg-[#FCFBF7] flex items-center justify-between gap-3 text-xs text-stone-500">
                    <span class="tabular">
                        Menampilkan <strong id="visible-count" class="font-bold text-stone-800">{{ $totalPengajuan }}</strong>
                        dari {{ $totalPengajuan }} mitra
                    </span>
                    <button type="button"
                            id="btn-reset-footer"
                            class="hidden font-bold text-rimba-primary hover:underline cursor-pointer">
                        Tampilkan semua
                    </button>
                </div>

            </section>

        </main>
    </div>

    <!-- ================= MODAL KONFIRMASI BLOKIR ================= -->
    <div id="modal-blokir" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl border border-rimba-line shadow-2xl w-full max-w-md overflow-hidden">
            <div class="h-2 bg-rose-600 w-full"></div>
            <div class="p-6 space-y-4">
                <div class="flex items-start gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-base font-extrabold text-stone-900">Blokir mitra ini?</h3>
                        <p id="modal-blokir-desc" class="text-xs text-stone-500 leading-relaxed"></p>
                    </div>
                </div>

                <form id="modal-blokir-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-3 border-t border-rimba-lineSoft">
                    @csrf
                    <button type="button" id="modal-blokir-cancel"
                            class="h-9 px-4 rounded-xl border border-rimba-line bg-white hover:bg-stone-50 text-xs font-bold text-stone-700 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="modal-blokir-submit"
                            class="h-9 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-bold text-white shadow-xs transition cursor-pointer">
                        Ya, Blokir Mitra
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= TOAST NOTIFIKASI RINGAN ================= -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 pointer-events-none flex flex-col gap-2"></div>

    <script>
        (function () {
            const tbody        = document.getElementById('mitra-tbody');
            const searchInput  = document.getElementById('search-mitra');
            const searchKbd    = document.getElementById('search-kbd');
            const clearBtn     = document.getElementById('btn-clear-search');
            const sortSelect   = document.getElementById('sort-mitra');
            const tabs         = document.querySelectorAll('.js-filter-tab');
            const statCards    = document.querySelectorAll('.js-stat-card');
            const rows         = Array.from(document.querySelectorAll('.js-mitra-row'));
            const emptyFilter  = document.getElementById('empty-filter-row');
            const visibleCount = document.getElementById('visible-count');
            const resetInline  = document.getElementById('btn-reset-inline');
            const resetFooter  = document.getElementById('btn-reset-footer');
            const jumpButtons  = document.querySelectorAll('.js-jump-pending');
            const tabelSection = document.getElementById('tabel-mitra');
            const toastWrap    = document.getElementById('toast-container');

            let activeFilter = 'all';

            function showToast(message) {
                if (!toastWrap) return;
                const el = document.createElement('div');
                el.className = 'animate-toast pointer-events-auto flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-lg';
                el.innerHTML = '<svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg><span></span>';
                el.querySelector('span').textContent = message;
                toastWrap.appendChild(el);
                setTimeout(() => el.remove(), 2200);
            }

            function syncUI() {
                tabs.forEach((tab) => {
                    const active = tab.dataset.filter === activeFilter;
                    tab.className = active
                        ? 'js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-bold bg-white text-rimba-dark shadow-pill whitespace-nowrap transition cursor-pointer'
                        : 'js-filter-tab px-3 py-1.5 rounded-2xl text-xs font-semibold text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer';
                });

                statCards.forEach((card) => {
                    const active = card.dataset.filter === activeFilter;
                    card.classList.toggle('border-rimba-primary', active);
                    card.classList.toggle('ring-2', active);
                    card.classList.toggle('ring-rimba-primary/10', active);
                    card.classList.toggle('border-rimba-line', !active);
                });
            }

            function sortRows() {
                if (!tbody || rows.length === 0) return;
                const mode = sortSelect?.value || 'newest';
                const sorted = [...rows].sort((a, b) => {
                    if (mode === 'name') {
                        return (a.dataset.name || '').localeCompare(b.dataset.name || '', 'id');
                    }
                    if (mode === 'pending_first') {
                        const pa = Number(a.dataset.priority || 0);
                        const pb = Number(b.dataset.priority || 0);
                        if (pb !== pa) return pb - pa;
                        return Number(b.dataset.ts || 0) - Number(a.dataset.ts || 0);
                    }
                    const ta = Number(a.dataset.ts || 0);
                    const tb = Number(b.dataset.ts || 0);
                    return mode === 'oldest' ? ta - tb : tb - ta;
                });

                sorted.forEach((row) => tbody.insertBefore(row, emptyFilter));
            }

            function applyFilter() {
                const query = (searchInput?.value || '').trim().toLowerCase();
                let visible = 0;

                if (clearBtn) clearBtn.classList.toggle('hidden', !query);
                if (searchKbd) searchKbd.classList.toggle('sm:inline-flex', !query);

                rows.forEach((row) => {
                    const statusOk = activeFilter === 'all' || row.dataset.status === activeFilter;
                    const searchOk = !query || (row.dataset.search || '').includes(query);
                    const show = statusOk && searchOk;
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (emptyFilter) {
                    emptyFilter.classList.toggle('hidden', !(rows.length > 0 && visible === 0));
                }
                if (visibleCount) {
                    visibleCount.textContent = String(visible);
                }
                if (resetFooter) {
                    resetFooter.classList.toggle('hidden', activeFilter === 'all' && !query);
                }
            }

            function setFilter(next) {
                activeFilter = next;
                syncUI();
                applyFilter();
            }

            function resetAll() {
                if (searchInput) searchInput.value = '';
                if (sortSelect) sortSelect.value = 'newest';
                sortRows();
                setFilter('all');
            }

            tabs.forEach((tab) => tab.addEventListener('click', () => setFilter(tab.dataset.filter)));
            statCards.forEach((card) => card.addEventListener('click', () => setFilter(card.dataset.filter)));

            jumpButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    setFilter('menunggu');
                    tabelSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            });

            searchInput?.addEventListener('input', applyFilter);
            sortSelect?.addEventListener('change', () => {
                sortRows();
                applyFilter();
            });

            clearBtn?.addEventListener('click', () => {
                searchInput.value = '';
                applyFilter();
                searchInput.focus();
            });

            resetInline?.addEventListener('click', resetAll);
            resetFooter?.addEventListener('click', resetAll);

            // Shortcut keyboard "/" untuk langsung cari mitra
            document.addEventListener('keydown', (e) => {
                const tag = (e.target.tagName || '').toLowerCase();
                if (e.key === '/' && tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
                    e.preventDefault();
                    searchInput?.focus();
                }
            });

            // Salin kode rental + toast
            const SVG_COPY = '<svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>';
            const SVG_OK   = '<svg class="w-3.5 h-3.5 text-[#0B4AB8]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';

            document.querySelectorAll('.js-copy').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const text = btn.dataset.copy;
                    const done = () => {
                        btn.innerHTML = SVG_OK;
                        btn.classList.remove('opacity-0');
                        showToast(`Kode ${text} disalin`);
                        setTimeout(() => {
                            btn.innerHTML = SVG_COPY;
                            btn.classList.add('opacity-0');
                        }, 1300);
                    };
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done);
                    } else {
                        const ta = document.createElement('textarea');
                        ta.value = text;
                        ta.style.position = 'fixed';
                        ta.style.opacity = '0';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        done();
                    }
                });
            });

            // Modal Konfirmasi Blokir
            const modalBlokir  = document.getElementById('modal-blokir');
            const formBlokir   = document.getElementById('modal-blokir-form');
            const descBlokir   = document.getElementById('modal-blokir-desc');
            const cancelBtn    = document.getElementById('modal-blokir-cancel');
            const submitBlokir = document.getElementById('modal-blokir-submit');

            const closeModalBlokir = () => {
                modalBlokir.classList.add('hidden');
                modalBlokir.classList.remove('flex');
            };

            document.querySelectorAll('.js-open-blokir').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.nama || 'mitra ini';
                    formBlokir.action = btn.dataset.url;
                    descBlokir.textContent = `Akun ${nama} akan diubah menjadi diblokir dan pemilik tidak dapat mengakses dashboard mitra hingga diaktifkan kembali.`;
                    modalBlokir.classList.remove('hidden');
                    modalBlokir.classList.add('flex');
                });
            });

            formBlokir?.addEventListener('submit', () => {
                if (submitBlokir) {
                    submitBlokir.disabled = true;
                    submitBlokir.textContent = 'Memproses...';
                }
            });

            cancelBtn?.addEventListener('click', closeModalBlokir);
            modalBlokir?.addEventListener('click', (e) => {
                if (e.target === modalBlokir) closeModalBlokir();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modalBlokir.classList.contains('hidden')) {
                    closeModalBlokir();
                }
            });

            // Tutup flash alert
            document.querySelectorAll('.js-close-alert').forEach((btn) => {
                btn.addEventListener('click', () => btn.closest('.js-alert')?.remove());
            });
        })();
    </script>

</body>
</html>
