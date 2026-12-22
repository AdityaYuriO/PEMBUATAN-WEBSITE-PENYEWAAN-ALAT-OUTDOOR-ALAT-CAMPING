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
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            line: '#E6E2D5',
                            lineSoft: '#EFECE2',
                            muted: '#F3F0E6',
                            coral: '#DC765B',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 6px 18px rgba(20, 49, 34, 0.03)',
                        pill: '0 1px 2px rgba(20, 49, 34, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @php
        $totalPengajuan = $rentals->count();

        $statusMap = [
            'non-aktif' => [
                'label' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                'dot'   => 'bg-amber-500',
            ],
            'aktif' => [
                'label' => 'Aktif',
                'class' => 'bg-[#EDF6F0] text-[#1C422E] border-[#C9E2D2]',
                'dot'   => 'bg-[#2A6041]',
            ],
            'banned' => [
                'label' => 'Diblokir',
                'class' => 'bg-rose-50 text-rose-800 border-rose-200/80',
                'dot'   => 'bg-rose-500',
            ],
        ];
    @endphp

    <!-- SIDEBAR -->
    @include('layouts.superadmin-sidebar')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

<<<<<<< HEAD
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-4 flex-1">
                <!-- Search Bar -->
                <div class="relative w-full max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari menu atau data..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
=======
        <!-- Top Bar (serasi dengan detail-mitra) -->
        <header class="bg-white/95 backdrop-blur border-b border-rimba-line/90 px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs min-w-0">
                <span class="text-stone-400 font-medium whitespace-nowrap">Super Admin</span>
                <svg class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-stone-900 font-semibold truncate">Verifikasi Mitra</span>
            </nav>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-full bg-rimba-primary text-white font-bold text-[11px] flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
>>>>>>> 9e3ae8aaa7e25a96bb7e30a42f250fbb629acd6a
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-semibold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[11px] text-stone-400">Administrator</p>
                </div>
            </div>
        </header>

<<<<<<< HEAD
        <!-- Main Workspace -->
        <main class="p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Judul & Keterangan -->
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi Mitra Rental</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dan tinjau pengajuan pendaftaran mitra rental alat outdoor baru.</p>
=======
        <!-- Workspace -->
        <main class="p-5 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Judul Halaman -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-rimba-dark tracking-[-0.02em]">Verifikasi Mitra</h1>
                    <p class="text-sm text-stone-500 mt-1">
                        Tinjau pengajuan pendaftaran dan kelola status mitra rental.
                    </p>
                </div>

                @if ($jumlahPending > 0)
                    <button type="button"
                            id="btn-jump-pending"
                            class="self-start sm:self-auto inline-flex items-center gap-2 h-9 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-semibold transition cursor-pointer">
                        <span class="tabular">Tinjau {{ $jumlahPending }} pengajuan</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </button>
                @endif
>>>>>>> 9e3ae8aaa7e25a96bb7e30a42f250fbb629acd6a
            </div>

            <!-- Flash Alert -->
            @if (session('success'))
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#EDF6F0] border border-[#C9E2D2] text-[#1C422E] text-xs font-medium">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="js-close-alert text-[#1C422E]/60 hover:text-[#1C422E] cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

<<<<<<< HEAD
            <!-- 4 Kartu Statistik Dinamis -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MENUNGGU VERIFIKASI</p>
                    <p class="text-3xl font-extrabold text-slate-900">{{ $jumlahPending }}</p>
                    <p class="text-[11px] font-bold text-amber-600">
                        Perlu ditinjau segera
                    </p>
=======
            @if (session('error'))
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="js-close-alert text-rose-500 hover:text-rose-800 cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
>>>>>>> 9e3ae8aaa7e25a96bb7e30a42f250fbb629acd6a
                </div>
            @endif

            <!-- 4 Kartu Ringkasan (klik untuk filter) -->
            <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4" aria-label="Ringkasan mitra">

                <button type="button" data-filter="non-aktif"
                        class="js-stat-card text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-stone-300 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500">Menunggu</span>
                        <span class="w-2 h-2 rounded-full {{ $jumlahPending > 0 ? 'bg-amber-500' : 'bg-stone-200' }}"></span>
                    </div>
                    <p class="mt-3 text-[32px] leading-none font-bold tracking-tight text-stone-900 tabular">{{ $jumlahPending }}</p>
                    <p class="mt-3 text-xs {{ $jumlahPending > 0 ? 'text-amber-700 font-medium' : 'text-stone-400' }}">
                        {{ $jumlahPending > 0 ? 'Perlu ditinjau segera' : 'Belum ada antrean' }}
                    </p>
                </button>

                <button type="button" data-filter="aktif"
                        class="js-stat-card text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-stone-300 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500">Mitra aktif</span>
                        <span class="w-2 h-2 rounded-full bg-[#2A6041]"></span>
                    </div>
                    <p class="mt-3 text-[32px] leading-none font-bold tracking-tight text-stone-900 tabular">{{ $jumlahAktif }}</p>
                    <p class="mt-3 text-xs text-stone-500">Sudah disetujui</p>
                </button>

                <button type="button" data-filter="all"
                        class="js-stat-card text-left rounded-2xl bg-white border border-rimba-primary p-5 shadow-soft transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500">Total pengajuan</span>
                        <span class="w-2 h-2 rounded-full bg-rimba-primary"></span>
                    </div>
                    <p class="mt-3 text-[32px] leading-none font-bold tracking-tight text-stone-900 tabular">{{ $totalPengajuan }}</p>
                    <p class="mt-3 text-xs text-stone-500">Semua mitra terdaftar</p>
                </button>

                <button type="button" data-filter="banned"
                        class="js-stat-card text-left rounded-2xl bg-white border border-rimba-line p-5 shadow-soft hover:border-stone-300 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-stone-500">Diblokir</span>
                        <span class="w-2 h-2 rounded-full {{ $jumlahDiblokir > 0 ? 'bg-rose-500' : 'bg-stone-200' }}"></span>
                    </div>
                    <p class="mt-3 text-[32px] leading-none font-bold tracking-tight text-stone-900 tabular">{{ $jumlahDiblokir }}</p>
                    <p class="mt-3 text-xs text-stone-400">Status nonaktif</p>
                </button>

            </section>

            <!-- Kartu Daftar Mitra -->
            <section id="tabel-mitra" class="bg-white rounded-2xl border border-rimba-line shadow-soft overflow-hidden">

                <!-- Toolbar: Filter Segmented + Search + Sort -->
                <div class="px-5 sm:px-6 py-4 border-b border-rimba-lineSoft flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <!-- Segmented Tabs -->
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-rimba-muted self-start overflow-x-auto max-w-full" role="tablist">
                        <button type="button" data-filter="all"
                                class="js-filter-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-stone-900 shadow-pill whitespace-nowrap transition cursor-pointer">
                            Semua <span class="text-stone-400 font-medium tabular ml-1">{{ $totalPengajuan }}</span>
                        </button>
                        <button type="button" data-filter="non-aktif"
                                class="js-filter-tab px-3 py-1.5 rounded-lg text-xs font-medium text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Menunggu <span class="text-stone-400 font-medium tabular ml-1">{{ $jumlahPending }}</span>
                        </button>
                        <button type="button" data-filter="aktif"
                                class="js-filter-tab px-3 py-1.5 rounded-lg text-xs font-medium text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Aktif <span class="text-stone-400 font-medium tabular ml-1">{{ $jumlahAktif }}</span>
                        </button>
                        <button type="button" data-filter="banned"
                                class="js-filter-tab px-3 py-1.5 rounded-lg text-xs font-medium text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer">
                            Diblokir <span class="text-stone-400 font-medium tabular ml-1">{{ $jumlahDiblokir }}</span>
                        </button>
                    </div>

                    <!-- Search & Sort -->
                    <div class="flex items-center gap-2.5">
                        <div class="relative flex-1 sm:flex-none sm:w-64">
                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                            </svg>
                            <input type="text"
                                   id="search-mitra"
                                   placeholder="Cari nama, kode, owner..."
                                   autocomplete="off"
                                   class="w-full h-9 pl-9 pr-8 rounded-xl bg-[#FAF9F5] border border-rimba-line text-xs text-stone-800 placeholder:text-stone-400 focus:bg-white focus:outline-none focus:border-rimba-primary transition">
                            <button type="button"
                                    id="btn-clear-search"
                                    aria-label="Hapus pencarian"
                                    class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>

                        <select id="sort-mitra"
                                aria-label="Urutkan mitra"
                                class="h-9 px-3 rounded-xl bg-[#FAF9F5] border border-rimba-line text-xs font-medium text-stone-700 focus:bg-white focus:outline-none focus:border-rimba-primary transition cursor-pointer shrink-0">
                            <option value="newest">Terbaru</option>
                            <option value="oldest">Terlama</option>
                            <option value="name">Nama A–Z</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel -->
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[780px] text-left border-collapse">
                        <thead>
                            <tr class="border-b border-rimba-lineSoft bg-[#FCFBF7] text-xs font-medium text-stone-500">
                                <th class="py-3 pl-6 pr-4 w-[31%]">Mitra rental</th>
                                <th class="py-3 px-4 w-[22%]">Pemilik &amp; kota</th>
                                <th class="py-3 px-4 w-[15%] whitespace-nowrap">Tanggal daftar</th>
                                <th class="py-3 px-4 w-[12%] whitespace-nowrap">Status</th>
                                <th class="py-3 pl-4 pr-6 w-[20%] text-right whitespace-nowrap">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="mitra-tbody" class="divide-y divide-rimba-lineSoft">
                            @forelse ($rentals as $item)
                                @php
                                    $statusKey = array_key_exists($item->status, $statusMap) ? $item->status : 'banned';
                                    $badge     = $statusMap[$statusKey];
                                    $ownerNama = $item->owner?->nama_lengkap ?? '-';
                                    $kota      = $item->regency ?? '-';
                                    $carbonTgl = $item->tanggal_bergabung
                                        ? \Carbon\Carbon::parse($item->tanggal_bergabung)
                                        : ($item->created_at ? \Carbon\Carbon::parse($item->created_at) : null);
                                    $tglTampil  = $carbonTgl ? $carbonTgl->copy()->locale('id')->translatedFormat('d M Y') : '-';
                                    $tglRelatif = $carbonTgl ? $carbonTgl->copy()->locale('id')->diffForHumans() : '';
                                    $ts         = $carbonTgl ? $carbonTgl->timestamp : 0;
                                    $searchKey  = strtolower(($item->nama_usaha ?? '') . ' ' . ($item->kode_rental ?? '') . ' ' . $ownerNama . ' ' . $kota);
                                @endphp
                                <tr class="js-mitra-row group hover:bg-[#FAF9F4] transition-colors"
                                    data-status="{{ $statusKey }}"
                                    data-search="{{ $searchKey }}"
                                    data-name="{{ strtolower($item->nama_usaha ?? '') }}"
                                    data-ts="{{ $ts }}">

                                    <!-- Mitra rental -->
                                    <td class="py-4 pl-6 pr-4">
                                        <div class="flex items-center gap-3.5 min-w-0">
                                            @if (!empty($item->logo))
                                                <div class="w-10 h-10 rounded-xl bg-white border border-rimba-line p-0.5 overflow-hidden shrink-0">
                                                    <img src="{{ asset('storage/' . $item->logo) }}"
                                                         alt="Logo {{ $item->nama_usaha }}"
                                                         class="w-full h-full object-contain rounded-lg">
                                                </div>
                                            @else
                                                <div class="w-10 h-10 rounded-xl bg-[#F0EDE2] text-rimba-primary border border-[#E2DDD0] font-bold text-xs flex items-center justify-center shrink-0">
                                                    {{ strtoupper(substr($item->nama_usaha ?? 'MR', 0, 2)) }}
                                                </div>
                                            @endif

                                            <div class="min-w-0">
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="block text-sm font-semibold text-stone-900 hover:text-rimba-primary truncate transition-colors">
                                                    {{ $item->nama_usaha }}
                                                </a>
                                                <div class="flex items-center gap-1.5 mt-0.5">
                                                    <span class="font-mono text-[11px] text-stone-400 tabular">
                                                        {{ $item->kode_rental ?? '-' }}
                                                    </span>
                                                    @if ($item->kode_rental)
                                                        <button type="button"
                                                                class="js-copy opacity-0 group-hover:opacity-100 text-stone-400 hover:text-rimba-primary transition cursor-pointer"
                                                                data-copy="{{ $item->kode_rental }}"
                                                                title="Salin kode rental">
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                                <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                            </svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Pemilik & kota -->
                                    <td class="py-4 px-4">
                                        <p class="text-[13px] font-medium text-stone-800 truncate">{{ $ownerNama }}</p>
                                        <p class="text-xs text-stone-400 truncate mt-0.5">{{ $kota }}</p>
                                    </td>

                                    <!-- Tanggal daftar -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <p class="text-[13px] text-stone-700 tabular">{{ $tglTampil }}</p>
                                        @if ($tglRelatif)
                                            <p class="text-[11px] text-stone-400 mt-0.5">{{ $tglRelatif }}</p>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $badge['class'] }}">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                                            {{ $badge['label'] }}
                                        </span>
                                    </td>

                                    <!-- Aksi: Blokir + Detail / Periksa -->
                                    <td class="py-4 pl-4 pr-6 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            @if ($item->status !== 'banned')
                                                <button type="button"
                                                        class="js-open-blokir inline-flex items-center h-8 px-3 rounded-lg border border-rose-200 bg-white hover:bg-rose-50 hover:border-rose-300 text-rose-700 text-xs font-semibold transition cursor-pointer"
                                                        data-url="{{ route('superAdmin.blokirMitra', $item->id) }}"
                                                        data-nama="{{ $item->nama_usaha ?? 'mitra ini' }}">
                                                    Blokir
                                                </button>
                                            @endif

                                            @if ($item->status === 'non-aktif')
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="inline-flex items-center gap-1 h-8 px-3.5 rounded-lg bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-semibold transition">
                                                    Periksa
                                                </a>
                                            @else
                                                <a href="{{ route('superAdmin.detailMitra', $item->id) }}"
                                                   class="inline-flex items-center gap-1 h-8 px-3 rounded-lg border border-rimba-line bg-white hover:border-stone-400 text-stone-700 hover:text-stone-900 text-xs font-semibold transition">
                                                    Detail
                                                    <svg class="w-3.5 h-3.5 text-stone-400 group-hover:text-stone-700 group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-14 px-6 text-center">
                                        <p class="text-sm font-semibold text-stone-700">Belum ada pengajuan mitra</p>
                                        <p class="text-xs text-stone-400 mt-1">Data pendaftaran mitra rental baru akan tampil di halaman ini.</p>
                                    </td>
                                </tr>
                            @endforelse

                            <tr id="empty-filter-row" class="hidden">
                                <td colspan="5" class="py-12 px-6 text-center">
                                    <p class="text-sm font-semibold text-stone-700">Tidak ada hasil yang cocok</p>
                                    <p class="text-xs text-stone-400 mt-1">
                                        Coba kata kunci lain atau
                                        <button type="button" id="btn-reset-inline" class="font-semibold text-rimba-primary hover:underline cursor-pointer">reset filter</button>.
                                    </p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer -->
                <div class="px-6 py-3.5 border-t border-rimba-lineSoft bg-[#FCFBF7] flex items-center justify-between gap-3 text-xs text-stone-500">
                    <span class="tabular">
                        Menampilkan <strong id="visible-count" class="font-semibold text-stone-800">{{ $totalPengajuan }}</strong>
                        dari {{ $totalPengajuan }} pengajuan
                    </span>
                    <button type="button"
                            id="btn-reset-footer"
                            class="hidden font-semibold text-rimba-primary hover:underline cursor-pointer">
                        Tampilkan semua
                    </button>
                </div>

            </section>

        </main>
    </div>

    <!-- MODAL KONFIRMASI BLOKIR -->
    <div id="modal-blokir" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-2xl border border-rimba-line shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="space-y-1.5">
                <h3 class="text-base font-bold text-stone-900">Blokir mitra ini?</h3>
                <p id="modal-blokir-desc" class="text-xs text-stone-500 leading-relaxed"></p>
            </div>

            <form id="modal-blokir-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2 border-t border-rimba-lineSoft">
                @csrf
                <button type="button" id="modal-blokir-cancel"
                        class="h-9 px-4 rounded-xl border border-rimba-line bg-white hover:bg-stone-50 text-xs font-semibold text-stone-700 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="h-9 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-semibold text-white transition cursor-pointer">
                    Ya, Blokir Mitra
                </button>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const tbody        = document.getElementById('mitra-tbody');
            const searchInput  = document.getElementById('search-mitra');
            const clearBtn     = document.getElementById('btn-clear-search');
            const sortSelect   = document.getElementById('sort-mitra');
            const tabs         = document.querySelectorAll('.js-filter-tab');
            const statCards    = document.querySelectorAll('.js-stat-card');
            const rows         = Array.from(document.querySelectorAll('.js-mitra-row'));
            const emptyFilter  = document.getElementById('empty-filter-row');
            const visibleCount = document.getElementById('visible-count');
            const resetInline  = document.getElementById('btn-reset-inline');
            const resetFooter  = document.getElementById('btn-reset-footer');
            const jumpPending  = document.getElementById('btn-jump-pending');
            const tabelSection = document.getElementById('tabel-mitra');

            let activeFilter = 'all';

            function syncUI() {
                tabs.forEach((tab) => {
                    const active = tab.dataset.filter === activeFilter;
                    tab.className = active
                        ? 'js-filter-tab px-3 py-1.5 rounded-lg text-xs font-semibold bg-white text-stone-900 shadow-pill whitespace-nowrap transition cursor-pointer'
                        : 'js-filter-tab px-3 py-1.5 rounded-lg text-xs font-medium text-stone-500 hover:text-stone-800 whitespace-nowrap transition cursor-pointer';
                });

                statCards.forEach((card) => {
                    const active = card.dataset.filter === activeFilter;
                    card.classList.toggle('border-rimba-primary', active);
                    card.classList.toggle('border-rimba-line', !active);
                    card.classList.toggle('hover:border-stone-300', !active);
                });
            }

            function sortRows() {
                if (!tbody || rows.length === 0) return;
                const mode = sortSelect?.value || 'newest';
                const sorted = [...rows].sort((a, b) => {
                    if (mode === 'name') {
                        return (a.dataset.name || '').localeCompare(b.dataset.name || '', 'id');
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

                if (clearBtn) {
                    clearBtn.classList.toggle('hidden', !query);
                }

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

            if (jumpPending) {
                jumpPending.addEventListener('click', () => {
                    setFilter('non-aktif');
                    tabelSection?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }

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

            // Salin kode rental saat hover
            const SVG_COPY = '<svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>';
            const SVG_OK   = '<svg class="w-3 h-3 text-[#2A6041]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';

            document.querySelectorAll('.js-copy').forEach((btn) => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const text = btn.dataset.copy;
                    const done = () => {
                        btn.innerHTML = SVG_OK;
                        btn.classList.remove('opacity-0');
                        setTimeout(() => {
                            btn.innerHTML = SVG_COPY;
                            btn.classList.add('opacity-0');
                        }, 1200);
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
            const modalBlokir = document.getElementById('modal-blokir');
            const formBlokir  = document.getElementById('modal-blokir-form');
            const descBlokir  = document.getElementById('modal-blokir-desc');
            const cancelBtn   = document.getElementById('modal-blokir-cancel');

            const closeModalBlokir = () => {
                modalBlokir.classList.add('hidden');
                modalBlokir.classList.remove('flex');
            };

            document.querySelectorAll('.js-open-blokir').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const nama = btn.dataset.nama || 'mitra ini';
                    formBlokir.action = btn.dataset.url;
                    descBlokir.textContent = `Akun ${nama} akan diubah menjadi diblokir dan pemilik tidak dapat masuk ke dashboard mitra.`;
                    modalBlokir.classList.remove('hidden');
                    modalBlokir.classList.add('flex');
                });
            });

            cancelBtn?.addEventListener('click', closeModalBlokir);
            modalBlokir?.addEventListener('click', (e) => {
                if (e.target === modalBlokir) closeModalBlokir();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeModalBlokir();
            });

            // Tutup alert
            document.querySelectorAll('.js-close-alert').forEach((btn) => {
                btn.addEventListener('click', () => btn.closest('.js-alert')?.remove());
            });
        })();
    </script>

</body>
</html>
