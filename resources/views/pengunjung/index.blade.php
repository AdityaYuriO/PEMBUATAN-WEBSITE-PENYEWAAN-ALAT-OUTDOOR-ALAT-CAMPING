<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'RimbaRent' }} — Sewa Alat Outdoor &amp; Camping Terdekat</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        script: ['"Caveat"', 'cursive'],
                    },
                    colors: {
                        alpine: {
                            navy: '#0B2347',
                            dark: '#0F172A',
                            blue: '#1565D8',
                            blueDark: '#0B4AB8',
                            blueHover: '#0F4FB5',
                            ice: '#EEF2F7',
                            iceSoft: '#F4F6FA',
                            iceBorder: '#CBD5E1',
                            line: '#E2E8F0',
                            lineSoft: '#F1F5F9',
                        }
                    },
                    boxShadow: {
                        card: '0 2px 8px rgba(15, 23, 42, 0.04)',
                        cardHover: '0 14px 32px rgba(15, 23, 42, 0.08), 0 2px 6px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .hero-slide { transition: opacity 0.6s ease; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-alpine-blue selection:text-white">

    @php
        $siteTitle   = $judul ?? 'RimbaRent';
        $siteTagline = $tagline ?? 'Sewa Alat Camping & Outdoor Terdekat Tanpa Ribet';
        $logoUrl     = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');

        $mitraPayload = $mitraData ?? collect();
        $kategoriList = $kategoris ?? collect();
        $initialCart  = (int) ($cartCount ?? 0);
        $heroStats    = $stats ?? [
            'total_mitra'    => count($mitraPayload),
            'total_produk'   => 0,
            'total_kategori' => count($kategoriList),
            'total_paket'    => 0,
        ];

        $resolveCategoryIcon = function (array $kat): string {
            $hay = strtolower(($kat['slug'] ?? '') . ' ' . ($kat['nama_kategori'] ?? '') . ' ' . ($kat['ikon'] ?? ''));
            if (\Illuminate\Support\Str::contains($hay, ['tenda', 'tent', 'shelter', 'dome', 'flysheet'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M3 19h18M4.5 19L12 5l7.5 14M12 5v14M9 19l3-5 3 5"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['carrier', 'tas', 'ransel', 'pack', 'bag', 'daypack'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5a3 3 0 016 0v1H9V5zM6 9a3 3 0 013-3h6a3 3 0 013 3v9a2 2 0 01-2 2H8a2 2 0 01-2-2V9zm0 4h12M9 16h6"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['sleeping', 'tidur', 'matras', 'sb', 'bed'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M6 17V9a3 3 0 013-3h6a3 3 0 013 3v8a2 2 0 01-2 2H8a2 2 0 01-2-2zm0-4h12M9 9h6"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['pakaian', 'jaket', 'baju', 'cloth', 'apparel', 'raincoat', 'jas', 'sepatu', 'alas'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M9 4l3 2 3-2 4 3-2 4-2-1v10H9V10l-2 1-2-4 4-3z"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['masak', 'kompor', 'cook', 'nesting', 'stove', 'dapur', 'gas'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M5 11h14v4a4 4 0 01-4 4H9a4 4 0 01-4-4v-4zm3-4l1-2m3 2l1-2m3 2l1-2M3 11h2m14 0h2"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['lampu', 'senter', 'headlamp', 'light', 'lantern', 'penerangan'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M9 18h6m-5 3h4M12 3a6 6 0 00-3.5 10.9c.7.5 1.1 1.3 1.1 2.1h4.8c0-.8.4-1.6 1.1-2.1A6 6 0 0012 3z"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['pendakian', 'climb', 'panjat', 'trekking', 'hiking', 'gunung', 'navigasi', 'pole'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3l3.5 7.5L21 20H3l5.5-9.5L12 3zm0 0v6m-3 4h6"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['santai', 'kursi', 'meja', 'chair', 'table', 'hammock', 'piknik'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M6 12l-1 7m13-7l1 7M7 12V8a2 2 0 012-2h6a2 2 0 012 2v4M5 16h14"/>';
            }
            if (\Illuminate\Support\Str::contains($hay, ['paket', 'bundle', 'set', 'komplit'])) {
                return '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>';
            }
            return '<path stroke-linecap="round" stroke-linejoin="round" d="M10 6a4 4 0 118 0v4a4 4 0 01-8 0m4 4a4 4 0 11-8 0v-4a4 4 0 018 0"/>';
        };
    @endphp

    <!-- ================= NAVBAR STICKY (SUDUT LEMBUT SINKRON HP & DESKTOP) ================= -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3 md:gap-6">

                <!-- Mobile Hamburger -->
                <button type="button"
                        onclick="toggleMobileDrawer(true)"
                        aria-label="Buka menu navigasi"
                        class="md:hidden w-9 h-9 -ml-1 rounded-full text-alpine-navy hover:bg-alpine-ice flex items-center justify-center transition cursor-pointer shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <!-- Brand Logo -->
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2 shrink-0 group">
                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo {{ $siteTitle }}"
                        onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                        class="w-8 h-8 md:w-9 md:h-9 rounded-full object-cover border border-slate-200 bg-white"
                    >
                    <span class="text-alpine-navy font-extrabold text-[17px] md:text-[21px] tracking-tight leading-none">
                        {{ $siteTitle }}
                    </span>
                </a>

                <!-- Search Bar Desktop (Rounded Pill) -->
                <div class="flex-1 max-w-2xl hidden md:block">
                    <div class="relative flex items-center h-10 rounded-full border border-slate-300 bg-alpine-iceSoft/70 focus-within:bg-white focus-within:border-alpine-blue focus-within:ring-2 focus-within:ring-alpine-blue/15 p-1 transition">
                        <input
                            type="text"
                            id="searchInput"
                            autocomplete="off"
                            placeholder="Cari alat camping, kategori, atau mitra rental..."
                            class="w-full h-full pl-4 pr-16 bg-transparent text-sm text-slate-800 placeholder-slate-400 focus:outline-none"
                        >
                        <button type="button"
                                id="clearSearchDesktop"
                                onclick="clearSearch()"
                                aria-label="Hapus pencarian"
                                class="hidden absolute right-14 w-6 h-6 rounded-full hover:bg-slate-200/70 text-slate-400 hover:text-slate-700 items-center justify-center transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <kbd id="searchShortcutHint" class="hidden xl:inline-flex items-center justify-center px-2 h-5 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-400 absolute right-14 pointer-events-none">/</kbd>
                        <button type="button"
                                onclick="triggerSearchScroll()"
                                aria-label="Cari sekarang"
                                class="h-full px-4 rounded-full bg-alpine-blueDark hover:bg-alpine-blue text-white flex items-center justify-center transition cursor-pointer shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Aksi Kanan -->
                <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                    <button type="button"
                            onclick="requestUserLocation(true)"
                            title="Aktifkan lokasi GPS untuk melihat jarak ke mitra"
                            class="js-gps-trigger hidden lg:inline-flex items-center gap-1.5 px-3 h-9 rounded-full hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-blue transition cursor-pointer">
                        <span class="js-gps-icon-wrap relative flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.2-6-10a6 6 0 1112 0c0 4.8-6 10-6 10z"/>
                                <circle cx="12" cy="11" r="2.2"/>
                            </svg>
                            <span class="js-gps-dot absolute -top-0.5 -right-0.5 w-2 h-2 rounded-full bg-slate-300 ring-2 ring-white"></span>
                        </span>
                        <span class="js-gps-title text-xs font-semibold hidden xl:inline">Lokasi</span>
                    </button>

                    @if(Auth::check())
                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="inline-flex items-center gap-2 px-1.5 sm:px-2.5 h-9 rounded-full hover:bg-alpine-iceSoft transition"
                           title="Profil Saya ({{ Auth::user()->name }})">
                            <div class="w-8 h-8 rounded-full bg-alpine-navy text-white font-extrabold text-[11px] flex items-center justify-center overflow-hidden ring-1 ring-slate-200">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <span class="hidden lg:inline text-xs font-bold text-slate-700 max-w-[95px] truncate">{{ Auth::user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('halaman.login') }}"
                           title="Masuk"
                           class="w-9 h-9 md:w-auto md:px-3.5 rounded-full hover:bg-alpine-iceSoft text-slate-700 hover:text-alpine-blue flex items-center justify-center gap-1.5 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="hidden md:inline text-xs font-bold">Masuk</span>
                        </a>
                    @endif

                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}"
                       class="relative w-9 h-9 rounded-full hover:bg-alpine-iceSoft text-slate-700 hover:text-alpine-blue flex items-center justify-center transition"
                       title="Keranjang Sewa">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.85" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navCartBadge"
                              class="absolute top-0 right-0 min-w-[17px] h-[17px] px-1 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold tabular flex items-center justify-center ring-2 ring-white">
                            {{ $initialCart }}
                        </span>
                    </a>

                    @if(!Auth::check())
                        <a href="{{ route('halaman.registrasi') }}"
                           class="hidden lg:inline-flex items-center px-4 h-9 rounded-full text-xs font-bold text-white bg-alpine-blue hover:bg-alpine-blueHover transition">
                            Daftar
                        </a>
                    @endif
                </div>
            </div>

            <!-- Bar Search Pill Mobile -->
            <div class="md:hidden pb-3 pt-0.5">
                <div class="relative flex items-center">
                    <svg class="w-4 h-4 text-slate-400 absolute left-4 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        id="searchInputMobile"
                        autocomplete="off"
                        placeholder="Cari alat, kategori, atau mitra..."
                        class="w-full h-10 pl-10 pr-10 rounded-full bg-alpine-iceSoft border border-slate-200/80 text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition"
                    >
                    <button type="button"
                            id="clearSearchMobile"
                            onclick="clearSearch()"
                            aria-label="Hapus pencarian"
                            class="hidden absolute right-3 text-slate-400 hover:text-slate-700 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= MOBILE SLIDE-OVER DRAWER (SUDUT LEMBUT) ================= -->
    <div id="mobileDrawer" class="fixed inset-0 z-50 hidden md:hidden">
        <div onclick="toggleMobileDrawer(false)" class="absolute inset-0 bg-slate-900/50 backdrop-blur-[2px]"></div>
        <aside class="relative w-[300px] max-w-[86vw] h-full bg-white rounded-r-3xl shadow-2xl flex flex-col justify-between overflow-y-auto">
            <div>
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                             class="w-8 h-8 rounded-full object-cover border border-slate-200">
                        <span class="font-extrabold text-base text-alpine-navy">{{ $siteTitle }}</span>
                    </div>
                    <button type="button" onclick="toggleMobileDrawer(false)"
                            class="w-8 h-8 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-sm font-bold cursor-pointer">
                        ✕
                    </button>
                </div>

                <div class="p-4 space-y-2.5 border-b border-slate-100">
                    @if(Auth::check())
                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="flex items-center gap-3 p-3 rounded-2xl bg-alpine-iceSoft border border-slate-200/60">
                            <div class="w-9 h-9 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center overflow-hidden shrink-0">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs font-extrabold text-alpine-dark truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] font-semibold text-alpine-blue">Buka Profil Saya →</p>
                            </div>
                        </a>
                    @else
                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('halaman.login') }}"
                               class="h-9 rounded-full border border-slate-200 text-xs font-bold text-alpine-navy flex items-center justify-center">
                                Masuk
                            </a>
                            <a href="{{ route('halaman.registrasi') }}"
                               class="h-9 rounded-full bg-alpine-blue text-white text-xs font-bold flex items-center justify-center">
                                Daftar
                            </a>
                        </div>
                    @endif

                    <button type="button"
                            onclick="requestUserLocation(true); toggleMobileDrawer(false);"
                            class="js-gps-trigger w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-2xl bg-alpine-iceSoft border border-slate-200/70 text-left cursor-pointer">
                        <span class="flex items-center gap-2 min-w-0">
                            <span class="js-gps-dot w-2 h-2 rounded-full bg-slate-300 shrink-0"></span>
                            <span class="js-gps-title text-xs font-bold text-slate-700 truncate">Aktifkan Lokasi</span>
                        </span>
                        <span class="js-gps-action text-[11px] font-bold text-alpine-blue shrink-0">Aktifkan</span>
                    </button>
                </div>

                <div class="p-4 space-y-1">
                    <p class="px-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Kategori Perlengkapan</p>
                    <button type="button"
                            onclick="selectCategory(null); toggleMobileDrawer(false); document.getElementById('katalog-mitra')?.scrollIntoView({behavior:'smooth'});"
                            class="w-full text-left px-3.5 py-2 rounded-full text-xs font-bold text-alpine-blue bg-alpine-ice">
                        Semua Gear ({{ $heroStats['total_mitra'] }} Mitra)
                    </button>
                    @foreach ($kategoriList as $kat)
                        <button type="button"
                                onclick="selectCategory({{ $kat['id'] }}); toggleMobileDrawer(false); document.getElementById('katalog-mitra')?.scrollIntoView({behavior:'smooth'});"
                                class="w-full flex items-center justify-between px-3.5 py-2 rounded-full text-xs font-semibold text-slate-700 hover:bg-alpine-iceSoft cursor-pointer">
                            <span>{{ $kat['nama_kategori'] }}</span>
                            @if($kat['jumlah_mitra'] > 0)
                                <span class="text-[11px] text-slate-400 tabular">{{ $kat['jumlah_mitra'] }}</span>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div class="px-4 pb-4 space-y-1 border-t border-slate-100 pt-3">
                    <p class="px-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Filter Cepat</p>
                    <button type="button"
                            onclick="jumpToPaketFilter(); toggleMobileDrawer(false);"
                            class="w-full text-left px-3.5 py-2 rounded-full text-xs font-bold text-slate-700 hover:bg-alpine-iceSoft cursor-pointer">
                        ✦ Mitra Berpaket Camping
                    </button>
                    <button type="button"
                            onclick="setFilter('buka', document.querySelector('.filter-btn[data-filter=buka]')); toggleMobileDrawer(false); document.getElementById('katalog-mitra')?.scrollIntoView({behavior:'smooth'});"
                            class="w-full text-left px-3.5 py-2 rounded-full text-xs font-semibold text-slate-700 hover:bg-alpine-iceSoft cursor-pointer">
                        Sedang Buka Sekarang
                    </button>
                    <button type="button"
                            onclick="setFilter('24jam', document.querySelector('.filter-btn[data-filter=24jam]')); toggleMobileDrawer(false); document.getElementById('katalog-mitra')?.scrollIntoView({behavior:'smooth'});"
                            class="w-full text-left px-3.5 py-2 rounded-full text-xs font-semibold text-slate-700 hover:bg-alpine-iceSoft cursor-pointer">
                        Buka 24 Jam
                    </button>
                </div>
            </div>

            <div class="p-4 border-t border-slate-100 space-y-2 bg-slate-50/70">
                <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}"
                   class="w-full h-10 rounded-full bg-alpine-navy text-white text-xs font-bold flex items-center justify-center">
                    Buka Keranjang Sewa
                </a>
                @if(!Auth::check())
                    <a href="{{ route('halaman.registrasi.owner') }}"
                       class="w-full h-10 rounded-full border border-slate-200 bg-white text-slate-700 text-xs font-bold flex items-center justify-center">
                        Daftar Jadi Mitra Rental
                    </a>
                @endif
            </div>
        </aside>
    </div>

    <!-- ================= HERO BANNER FULL-WIDTH (OVERLAY FIXED + SUDUT ROUNDED-3XL) ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-3.5 sm:pt-5 pb-5 sm:pb-7">
        <div id="heroCarousel"
             class="relative overflow-hidden rounded-3xl bg-alpine-navy shadow-md h-[225px] sm:h-[340px] lg:h-[400px]">

            <!-- SLIDE 1: SUMMIT GEAR -->
            <div class="hero-slide absolute inset-0 opacity-100 z-10" data-slide="0">
                <img
                    src="{{ asset('images/hero-summit.jpg') }}"
                    alt="Perlengkapan pendakian gunung"
                    class="absolute inset-0 w-full h-full object-cover object-[78%_32%] sm:object-[center_35%]"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#06182F]/92 via-[#0C2340]/72 to-transparent"></div>

                <!-- Handwritten Accent kanan -->
                <div class="hidden md:block absolute top-8 right-10 text-right pointer-events-none select-none opacity-85 -rotate-3">
                    <p class="font-script text-white text-2xl lg:text-3xl leading-[0.95] drop-shadow">
                        Explore Higher<br>
                        <span class="text-blue-200">Live Bolder</span>
                    </p>
                </div>

                <div class="relative z-10 h-full flex flex-col justify-center px-5 pb-4 sm:pb-0 sm:px-10 lg:px-14 max-w-[85%] sm:max-w-xl">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-[0.15em] text-blue-200 mb-1 sm:mb-2">
                        Gear For Greater Journeys
                    </p>

                    <h1 class="text-lg sm:text-3xl lg:text-[40px] font-extrabold text-white tracking-tight leading-[1.12] uppercase line-clamp-2">
                        {{ $siteTagline }}
                    </h1>

                    <p class="mt-1.5 sm:mt-3 text-[11px] sm:text-sm text-slate-200/95 leading-snug sm:leading-relaxed max-w-md line-clamp-2">
                        Temukan basecamp rental outdoor terdekat, cek jam buka &amp; stok alat secara real-time.
                    </p>

                    <div class="mt-3 sm:mt-5 flex items-center gap-3">
                        <a href="#katalog-mitra"
                           class="inline-flex items-center gap-1.5 sm:gap-2 px-4 sm:px-6 py-2 sm:py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-[11px] sm:text-sm font-bold shadow-md transition">
                            <span>Jelajahi Gear</span>
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>

                        @if(!Auth::check())
                            <a href="{{ route('halaman.registrasi.owner') }}"
                               class="hidden sm:inline-flex items-center text-xs sm:text-sm font-bold text-white/90 hover:text-white underline underline-offset-4 transition">
                                Daftar Jadi Mitra
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- SLIDE 2: PAKET CAMPING -->
            <div class="hero-slide absolute inset-0 opacity-0 pointer-events-none z-0" data-slide="1">
                <img
                    src="{{ asset('images/hero-camping.jpg') }}"
                    alt="Paket camping siap berangkat"
                    class="absolute inset-0 w-full h-full object-cover object-center"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-[#06182F]/92 via-[#0C2340]/72 to-transparent"></div>

                <div class="hidden md:block absolute top-8 right-10 text-right pointer-events-none select-none opacity-85 -rotate-3">
                    <p class="font-script text-white text-2xl lg:text-3xl leading-[0.95] drop-shadow">
                        Better Gear<br>
                        <span class="text-amber-200">Higher Stories</span>
                    </p>
                </div>

                <div class="relative z-10 h-full flex flex-col justify-center px-5 pb-4 sm:pb-0 sm:px-10 lg:px-14 max-w-[85%] sm:max-w-xl">
                    <p class="text-[9px] sm:text-[11px] font-bold uppercase tracking-[0.15em] text-amber-200 mb-1 sm:mb-2">
                        ✦ Paket Camping Siap Berangkat
                    </p>

                    <h2 class="text-lg sm:text-3xl lg:text-[40px] font-extrabold text-white tracking-tight leading-[1.12] uppercase line-clamp-2">
                        Paket Lengkap Lebih Praktis &amp; Hemat
                    </h2>

                    <p class="mt-1.5 sm:mt-3 text-[11px] sm:text-sm text-slate-200/95 leading-snug sm:leading-relaxed max-w-md line-clamp-2">
                        {{ $heroStats['total_paket'] > 0 ? $heroStats['total_paket'] . ' mitra menyediakan paket lengkap siap berangkat.' : 'Satu paket sudah mencakup perlengkapan utama camping pilihan mitra.' }}
                    </p>

                    <div class="mt-3 sm:mt-5 flex items-center gap-3">
                        <button type="button"
                                onclick="jumpToPaketFilter()"
                                class="inline-flex items-center gap-1.5 sm:gap-2 px-4 sm:px-6 py-2 sm:py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-[11px] sm:text-sm font-bold shadow-md transition cursor-pointer">
                            <span>Lihat Paket</span>
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Indikator Dots Bawah Tengah -->
            <div class="absolute bottom-3 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5">
                <button type="button" onclick="goHeroSlide(0)" aria-label="Slide 1"
                        class="js-hero-dot h-1.5 w-5 rounded-full bg-white transition-all cursor-pointer"></button>
                <button type="button" onclick="goHeroSlide(1)" aria-label="Slide 2"
                        class="js-hero-dot h-1.5 w-1.5 rounded-full bg-white/50 hover:bg-white/80 transition-all cursor-pointer"></button>
            </div>
        </div>
    </section>

    <!-- ================= KATEGORI IKON (SINKRON: DESKTOP ROW | MOBILE 4-KOLOM LINGKARAN PENUH) ================= -->
    @if ($kategoriList->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 sm:pb-8">

            <!-- Header kecil kategori di mobile agar bisa reset cepat -->
            <div class="flex items-center justify-between mb-3 md:hidden">
                <span class="text-xs font-extrabold text-alpine-dark tracking-tight">Kategori Perlengkapan</span>
                <button type="button"
                        id="btnClearKategoriMobile"
                        onclick="selectCategory(null)"
                        class="hidden text-[11px] font-bold text-alpine-blue hover:underline cursor-pointer">
                    Lihat Semua
                </button>
            </div>

            <!-- VERSI DESKTOP (md+): Semua kategori tampil seragam dengan ikon kotak lembut (rounded-2xl) -->
            <div class="hidden md:flex items-start justify-between gap-3 overflow-x-auto no-scrollbar py-1">
                @foreach ($kategoriList as $kat)
                    <button type="button"
                            data-kat-id="{{ $kat['id'] }}"
                            onclick="selectCategory({{ $kat['id'] }})"
                            class="js-kat-btn group flex-1 min-w-[88px] flex flex-col items-center gap-2 cursor-pointer focus:outline-none">
                        <span class="js-kat-tile w-14 h-14 rounded-2xl bg-alpine-ice group-hover:bg-blue-100 text-alpine-navy group-hover:text-alpine-blue flex items-center justify-center transition-all duration-200 overflow-hidden">
                            @if (!empty($kat['gambar_url']))
                                <img src="{{ $kat['gambar_url'] }}" alt="{{ $kat['nama_kategori'] }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    {!! $resolveCategoryIcon($kat) !!}
                                </svg>
                            @endif
                        </span>
                        <span class="js-kat-label text-xs font-semibold text-slate-700 group-hover:text-alpine-blue text-center leading-tight line-clamp-1">
                            {{ $kat['nama_kategori'] }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- VERSI MOBILE (< md): Semua kategori dalam grid 4 kolom ikon LINGKARAN PENUH (tanpa teks yatim di bawah!) -->
            <div class="grid grid-cols-4 gap-x-2 gap-y-4 md:hidden">
                @foreach ($kategoriList as $kat)
                    <button type="button"
                            data-kat-id="{{ $kat['id'] }}"
                            onclick="selectCategory({{ $kat['id'] }})"
                            class="js-kat-btn group flex flex-col items-center gap-1.5 cursor-pointer focus:outline-none">
                        <span class="js-kat-tile w-12 h-12 rounded-full bg-alpine-ice text-alpine-navy flex items-center justify-center transition-all duration-200 overflow-hidden">
                            @if (!empty($kat['gambar_url']))
                                <img src="{{ $kat['gambar_url'] }}" alt="{{ $kat['nama_kategori'] }}" class="w-full h-full object-cover">
                            @else
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    {!! $resolveCategoryIcon($kat) !!}
                                </svg>
                            @endif
                        </span>
                        <span class="js-kat-label text-[11px] font-semibold text-slate-700 text-center leading-tight line-clamp-1">
                            {{ $kat['nama_kategori'] }}
                        </span>
                    </button>
                @endforeach
            </div>
        </section>
    @endif

    <!-- ================= KATALOG REKOMENDASI MITRA RENTAL ================= -->
    <main id="katalog-mitra" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14 scroll-mt-28">

        <!-- Header Katalog -->
        <div class="flex flex-col gap-3 mb-5">
            <div class="flex items-center justify-between gap-2.5">
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <h2 class="text-[15px] sm:text-xl font-extrabold text-alpine-dark tracking-tight">
                            Rekomendasi Mitra Rental
                        </h2>
                        <span id="mitraCountBadge" class="px-2.5 py-0.5 rounded-full bg-alpine-ice text-alpine-blue text-[11px] font-extrabold tabular">
                            {{ $heroStats['total_mitra'] }} mitra
                        </span>
                    </div>
                    <p class="hidden sm:block text-xs text-slate-500 mt-0.5 tabular">
                        {{ $heroStats['total_produk'] }} alat aktif siap sewa di seluruh mitra terverifikasi
                    </p>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <select id="sortSelect"
                            aria-label="Urutkan mitra"
                            onchange="handleSortChange(this.value)"
                            class="h-8 sm:h-9 px-3 sm:px-3.5 rounded-full bg-white border border-alpine-line text-[11px] sm:text-xs font-bold text-slate-700 focus:outline-none focus:border-alpine-blue cursor-pointer">
                        <option value="rekomendasi">Rekomendasi</option>
                        <option value="rating_desc">Rating Tertinggi</option>
                        <option value="jarak">Paling Dekat (km)</option>
                        <option value="harga_asc">Harga Termurah</option>
                        <option value="produk_desc">Alat Terbanyak</option>
                        <option value="terbaru">Terbaru</option>
                    </select>

                    <button type="button"
                            onclick="resetFilters()"
                            class="hidden sm:inline-flex items-center gap-1 text-xs font-bold text-alpine-blue hover:underline cursor-pointer shrink-0">
                        <span>Lihat Semua</span>
                        <span>→</span>
                    </button>
                </div>
            </div>

            <!-- Bar Status Lokasi GPS Ringkas -->
            <div id="gpsActiveHint" class="hidden flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] sm:text-xs text-slate-600">
                <span class="inline-flex items-center gap-1.5 font-semibold text-alpine-blue">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Jarak dihitung dari lokasimu sekarang
                </span>
                <span id="routeCalcStatus" class="hidden text-[11px] text-amber-700 font-semibold">• Menghitung rute...</span>
                <button type="button" onclick="requestUserLocation(true)" class="text-[11px] font-bold text-slate-500 hover:text-alpine-blue underline cursor-pointer">
                    Perbarui
                </button>
            </div>

            <div id="gpsOffHint" class="flex flex-wrap items-center justify-between sm:justify-start gap-2 text-[11px] sm:text-xs text-slate-500">
                <span>Aktifkan lokasi untuk lihat jarak (km) ke rental terdekat.</span>
                <button type="button"
                        onclick="requestUserLocation(true)"
                        class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-alpine-ice hover:bg-blue-100 text-alpine-blue text-[11px] font-bold transition cursor-pointer shrink-0">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    Aktifkan Lokasi
                </button>
            </div>

            <!-- Pil Filter Operasional (Pill Rounded-Full) -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" id="filterContainer">
                <button type="button" data-filter="all" onclick="setFilter('all', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-bold bg-alpine-navy text-white transition shrink-0 cursor-pointer">
                    Semua Mitra
                </button>
                <button type="button" data-filter="buka" onclick="setFilter('buka', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    Sedang Buka
                </button>
                <button type="button" data-filter="rating_tinggi" onclick="setFilter('rating_tinggi', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    ★ Rating 4.5+
                </button>
                <button type="button" data-filter="terdekat" onclick="setFilter('terdekat', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    Radius &lt; 15 km
                </button>
                <button type="button" data-filter="paket" onclick="setFilter('paket', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    Ada Paket Camping
                </button>
                <button type="button" data-filter="24jam" onclick="setFilter('24jam', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    Buka 24 Jam
                </button>
                <button type="button" data-filter="ready" onclick="setFilter('ready', this)"
                        class="filter-btn px-3.5 py-1.5 rounded-full text-[11px] sm:text-xs font-semibold bg-white text-slate-600 hover:bg-alpine-iceSoft border border-alpine-line transition shrink-0 cursor-pointer">
                    Stok Ready
                </button>
            </div>
        </div>

        <!-- Grid Kartu Mitra (2 kolom di HP, 3-4 kolom di Desktop) -->
        <div id="mitraGrid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5"></div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden text-center py-14 px-6 bg-alpine-iceSoft rounded-3xl border border-alpine-line">
            <div class="w-12 h-12 rounded-2xl bg-white text-alpine-blue border border-alpine-line flex items-center justify-center mx-auto mb-3.5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                </svg>
            </div>
            <p id="emptyStateTitle" class="text-sm sm:text-base font-extrabold text-alpine-dark">Mitra rental atau alat tidak ditemukan</p>
            <p id="emptyStateDesc" class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Coba ganti kata kunci pencarian, pilih kategori lain, atau reset filter untuk melihat semua mitra rental yang tersedia.
            </p>
            <button type="button"
                    id="btnEmptyReset"
                    onclick="resetFilters()"
                    class="mt-4 px-5 py-2 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold transition cursor-pointer">
                Reset Semua Filter
            </button>
        </div>
    </main>

    <!-- ================= STRIP KEUNGGULAN BAWAH ================= -->
    <section class="bg-white border-t border-alpine-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7 sm:py-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-8">
                <div class="flex items-center gap-3">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-alpine-navy shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 19h18M4.5 19L12 5l7.5 14M9 19l3-5 3 5"/>
                    </svg>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark leading-tight">Mitra Terpercaya</h3>
                        <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-tight">Basecamp outdoor terverifikasi</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-alpine-navy shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 000 18M12 3a14 14 0 010 18"/>
                    </svg>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark leading-tight">Jarak &amp; Rute GPS</h3>
                        <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-tight">Ambil langsung terdekat</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-alpine-navy shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark leading-tight">100% Transaksi Aman</h3>
                        <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-tight">Harga &amp; jaminan transparan</p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <svg class="w-7 h-7 sm:w-8 sm:h-8 text-alpine-navy shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 10a6 6 0 10-12 0v4a2 2 0 002 2h1v-5H7v-1a5 5 0 0110 0v1h-2v5h1a2 2 0 002-2v-4zm-4 6v1a2 2 0 01-2 2h-1"/>
                    </svg>
                    <div class="min-w-0">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark leading-tight">Dukungan Pelanggan</h3>
                        <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-tight">Tanya jawab &amp; ulasan asli</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-alpine-iceSoft border-t border-alpine-line py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}" onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'" class="w-7 h-7 rounded-full object-cover border border-slate-200 bg-white">
                <span class="font-extrabold text-alpine-navy text-xs sm:text-sm">{{ $siteTitle }}</span>
                <span class="text-[11px] text-slate-400">• Platform Sewa Alat Outdoor</span>
            </div>
            <p class="text-[11px] text-slate-500 text-center sm:text-right">
                © {{ date('Y') }} {{ $siteTitle }} Indonesia. Jelajahi alam dengan aman dan nyaman.
            </p>
        </div>
    </footer>

    <!-- ================= TOAST NOTIFIKASI ================= -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-full bg-alpine-navy text-white text-xs font-semibold shadow-xl max-w-xs sm:max-w-sm">
        <span id="toastDot" class="w-2 h-2 rounded-full bg-sky-400 shrink-0"></span>
        <span id="toastText">Lokasi aktif</span>
    </div>

    <script>
        const IS_LOGGED_IN  = @json(Auth::check());
        const DB_CART_COUNT = @json($initialCart);
        const mitras        = @json($mitraPayload);

        function toggleMobileDrawer(show) {
            const drawer = document.getElementById('mobileDrawer');
            if (!drawer) return;
            drawer.classList.toggle('hidden', !show);
            document.body.classList.toggle('overflow-hidden', show);
        }

        // Hero Carousel
        let heroIndex = 0;
        let heroTimer = null;
        const heroSlides = document.querySelectorAll('.hero-slide');
        const heroDots   = document.querySelectorAll('.js-hero-dot');

        function renderHeroSlide(idx) {
            if (!heroSlides.length) return;
            heroIndex = (idx + heroSlides.length) % heroSlides.length;
            heroSlides.forEach((s, i) => {
                const active = i === heroIndex;
                s.classList.toggle('opacity-100', active);
                s.classList.toggle('z-10', active);
                s.classList.toggle('opacity-0', !active);
                s.classList.toggle('pointer-events-none', !active);
                s.classList.toggle('z-0', !active);
            });
            heroDots.forEach((d, i) => {
                const active = i === heroIndex;
                d.classList.toggle('w-5', active);
                d.classList.toggle('bg-white', active);
                d.classList.toggle('w-1.5', !active);
                d.classList.toggle('bg-white/50', !active);
            });
        }

        function goHeroSlide(idx) {
            renderHeroSlide(idx);
            restartHeroAuto();
        }

        function restartHeroAuto() {
            clearInterval(heroTimer);
            if (heroSlides.length > 1) {
                heroTimer = setInterval(() => renderHeroSlide(heroIndex + 1), 7000);
            }
        }

        const heroBox = document.getElementById('heroCarousel');
        if (heroBox) {
            heroBox.addEventListener('mouseenter', () => clearInterval(heroTimer));
            heroBox.addEventListener('mouseleave', restartHeroAuto);
        }
        restartHeroAuto();

        // State lokasi & filter
        let hasUserLocation = false;
        let userLat = null;
        let userLng = null;
        let userHasCustomSort = false;
        let pendingGeoAction = null;

        let currentFilter = 'all';
        let selectedCategoryId = null;
        let activeKeyword = '';
        let routeRequestSeq = 0;
        let searchDebounce = null;
        let toastTimer = null;

        const routeDistanceCache = {};

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID').format(Number(num) || 0);
        }

        function formatJarak(km) {
            if (km < 1) {
                const meter = Math.max(50, Math.round(km * 1000));
                return `${meter} m`;
            }
            const rounded = Number(km.toFixed(1));
            const teks = Number.isInteger(rounded)
                ? String(rounded)
                : rounded.toFixed(1).replace('.', ',');
            return `${teks} km`;
        }

        function showToast(message, isWarning = false) {
            const toast = document.getElementById('toastBar');
            const text  = document.getElementById('toastText');
            const dot   = document.getElementById('toastDot');
            if (!toast || !text) return;
            text.textContent = message;
            if (dot) {
                dot.className = isWarning
                    ? 'w-2 h-2 rounded-full bg-amber-400 shrink-0'
                    : 'w-2 h-2 rounded-full bg-sky-400 shrink-0';
            }
            toast.classList.remove('opacity-0', 'translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-2');
            }, 3000);
        }

        function updateGpsUI(state) {
            document.querySelectorAll('.js-gps-title').forEach(el => {
                if (state === 'loading') el.textContent = 'Mencari...';
                else if (state === 'active') el.textContent = 'Lokasi Aktif';
                else el.textContent = el.closest('#mobileDrawer') ? 'Aktifkan Lokasi' : 'Lokasi';
            });

            document.querySelectorAll('.js-gps-action').forEach(el => {
                if (state === 'loading') el.textContent = '...';
                else if (state === 'active') el.textContent = 'Perbarui';
                else el.textContent = 'Aktifkan';
            });

            document.querySelectorAll('.js-gps-dot').forEach(el => {
                el.className = 'js-gps-dot w-2 h-2 rounded-full shrink-0 ' + (
                    state === 'active'
                        ? 'bg-emerald-500'
                        : (state === 'loading' ? 'bg-amber-400 animate-pulse' : 'bg-slate-300')
                );
                if (el.closest('.js-gps-icon-wrap')) {
                    el.classList.add('absolute', '-top-0.5', '-right-0.5', 'ring-2', 'ring-white');
                }
            });

            const activeHint = document.getElementById('gpsActiveHint');
            const offHint    = document.getElementById('gpsOffHint');
            if (activeHint) activeHint.classList.toggle('hidden', state !== 'active');
            if (offHint) offHint.classList.toggle('hidden', state === 'active');
        }

        function updateNavCartBadge() {
            const badge = document.getElementById('navCartBadge');
            if (!badge) return;

            if (IS_LOGGED_IN) {
                badge.textContent = DB_CART_COUNT;
                return;
            }

            let totalQty = 0;
            try {
                const cart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');
                if (Array.isArray(cart)) {
                    totalQty = cart.reduce((sum, item) => sum + (Number(item?.qty) || 0), 0);
                }
            } catch (e) {
                totalQty = 0;
            }
            badge.textContent = totalQty;
        }

        function hitungJarakHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return Number((R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 1.35).toFixed(2));
        }

        function getCacheKey(lat, lng, mitraId) {
            return `${lat.toFixed(4)},${lng.toFixed(4)}-${mitraId}`;
        }

        async function fetchOsrmDistance(lat1, lon1, lat2, lon2, mitraId) {
            const key = getCacheKey(lat1, lon1, mitraId);
            if (routeDistanceCache[key] !== undefined) return routeDistanceCache[key];

            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 4500);
            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=false`;
                const res = await fetch(url, { signal: controller.signal });
                if (!res.ok) throw new Error('OSRM error');
                const data = await res.json();
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const km = Number((data.routes[0].distance / 1000).toFixed(2));
                    routeDistanceCache[key] = km;
                    return km;
                }
            } catch (e) {
            } finally {
                clearTimeout(timer);
            }
            return null;
        }

        async function refreshDrivingDistances() {
            if (!hasUserLocation || userLat === null || userLng === null) return;
            const withCoords = mitras.filter(m => m.has_coords);
            if (withCoords.length === 0) return;

            const seq = ++routeRequestSeq;
            const statusEl = document.getElementById('routeCalcStatus');
            const needFetch = withCoords.some(m => routeDistanceCache[getCacheKey(userLat, userLng, m.id)] === undefined);

            if (needFetch && statusEl) statusEl.classList.remove('hidden');

            await Promise.all(
                withCoords.map(m => fetchOsrmDistance(userLat, userLng, m.lat, m.lng, m.id))
            );

            if (seq !== routeRequestSeq) return;
            if (statusEl) statusEl.classList.add('hidden');
            renderMitras();
        }

        function renderBannerSisipan() {
            return `
                <div class="col-span-full my-1 overflow-hidden rounded-3xl bg-gradient-to-r from-alpine-navy via-[#103263] to-alpine-blue p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 sm:gap-4">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl overflow-hidden shrink-0 border-2 border-white/25">
                            <img src="{{ asset('images/hero-camping.jpg') }}" alt="Gear Camping" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-blue-200">✦ Tips Pendakian</p>
                            <h3 class="text-sm sm:text-base font-extrabold text-white leading-snug mt-0.5">
                                Amankan Tenda &amp; Carrier Sebelum Kehabisan Stok!
                            </h3>
                            <p class="hidden sm:block text-xs text-blue-100/85 mt-0.5">
                                Stok dicek real-time • Ambil langsung di basecamp • Syarat jaminan jelas
                            </p>
                        </div>
                    </div>
                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}"
                       class="shrink-0 inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-white hover:bg-alpine-ice text-alpine-navy text-xs font-extrabold transition">
                        <span>{{ Auth::check() ? 'Cek Keranjang' : 'Mulai Sewa' }}</span>
                        <span>→</span>
                    </a>
                </div>
            `;
        }

        function renderMitras() {
            const grid       = document.getElementById('mitraGrid');
            const emptyState = document.getElementById('emptyState');
            const emptyTitle = document.getElementById('emptyStateTitle');
            const emptyDesc  = document.getElementById('emptyStateDesc');
            const btnReset   = document.getElementById('btnEmptyReset');
            const countBadge = document.getElementById('mitraCountBadge');
            const sortMode   = document.getElementById('sortSelect')?.value || 'rekomendasi';
            const keyword    = activeKeyword.trim().toLowerCase();

            if (mitras.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                if (countBadge) countBadge.textContent = '0 mitra';
                if (emptyTitle) emptyTitle.textContent = 'Belum ada mitra rental aktif saat ini';
                if (emptyDesc) emptyDesc.textContent = 'Mitra rental outdoor yang sudah diverifikasi akan otomatis tampil di sini.';
                if (btnReset) btnReset.classList.add('hidden');
                return;
            }

            if (btnReset) btnReset.classList.remove('hidden');

            const enriched = mitras.map(item => {
                if (!hasUserLocation || !item.has_coords) {
                    return { ...item, jarakDinamis: null, isExact: false };
                }
                const cached = routeDistanceCache[getCacheKey(userLat, userLng, item.id)];
                const isExact = cached !== undefined;
                const jarakDinamis = isExact ? cached : hitungJarakHaversine(userLat, userLng, item.lat, item.lng);
                return { ...item, jarakDinamis, isExact };
            });

            const nearest = hasUserLocation
                ? enriched.filter(m => m.jarakDinamis !== null).sort((a, b) => a.jarakDinamis - b.jarakDinamis)[0]
                : null;
            const nearestId = nearest ? nearest.id : null;

            const filtered = enriched.filter(item => {
                if (selectedCategoryId !== null && !item.kategori_ids.includes(selectedCategoryId)) {
                    return false;
                }

                if (keyword) {
                    const haystack = [
                        item.nama,
                        item.search_wilayah || '',
                        item.deskripsi || '',
                        (item.kategori_names || []).join(' '),
                        item.produk_keywords || ''
                    ].join(' ').toLowerCase();
                    if (!haystack.includes(keyword)) return false;
                }

                if (currentFilter === 'buka') return item.is_buka;
                if (currentFilter === 'rating_tinggi') return (Number(item.ulasan_count) || 0) > 0 && (Number(item.rating_avg) || 0) >= 4.5;
                if (currentFilter === 'terdekat') return hasUserLocation && item.jarakDinamis !== null && item.jarakDinamis <= 15;
                if (currentFilter === 'paket') return item.punya_paket;
                if (currentFilter === '24jam') return item.buka_24_jam;
                if (currentFilter === 'ready') return item.jumlah_produk > 0 && item.stok_tersedia > 0;
                return true;
            });

            filtered.sort((a, b) => {
                if (sortMode === 'rating_desc') {
                    const ra = (Number(a.ulasan_count) || 0) > 0 ? (Number(a.rating_avg) || 0) : -1;
                    const rb = (Number(b.ulasan_count) || 0) > 0 ? (Number(b.rating_avg) || 0) : -1;
                    if (rb !== ra) return rb - ra;
                    if ((b.ulasan_count || 0) !== (a.ulasan_count || 0)) return (b.ulasan_count || 0) - (a.ulasan_count || 0);
                    return (b.jumlah_produk || 0) - (a.jumlah_produk || 0);
                }
                if (sortMode === 'jarak' && hasUserLocation) {
                    const da = a.jarakDinamis ?? Number.MAX_SAFE_INTEGER;
                    const db = b.jarakDinamis ?? Number.MAX_SAFE_INTEGER;
                    return da - db;
                }
                if (sortMode === 'harga_asc') {
                    const ha = a.harga_mulai ?? Number.MAX_SAFE_INTEGER;
                    const hb = b.harga_mulai ?? Number.MAX_SAFE_INTEGER;
                    return ha - hb;
                }
                if (sortMode === 'produk_desc') {
                    if (b.jumlah_produk !== a.jumlah_produk) return b.jumlah_produk - a.jumlah_produk;
                    return b.stok_tersedia - a.stok_tersedia;
                }
                if (sortMode === 'terbaru') {
                    return (b.created_ts || 0) - (a.created_ts || 0);
                }
                if (a.is_buka !== b.is_buka) return a.is_buka ? -1 : 1;
                const ra = (Number(a.ulasan_count) || 0) > 0 ? (Number(a.rating_avg) || 0) : 0;
                const rb = (Number(b.ulasan_count) || 0) > 0 ? (Number(b.rating_avg) || 0) : 0;
                if (rb !== ra) return rb - ra;
                return b.jumlah_produk - a.jumlah_produk;
            });

            if (countBadge) {
                countBadge.textContent = `${filtered.length} mitra`;
            }

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                if (emptyTitle) emptyTitle.textContent = 'Mitra rental atau alat tidak ditemukan';
                if (emptyDesc) emptyDesc.textContent = 'Coba ganti kata kunci pencarian, pilih kategori lain, atau reset filter untuk melihat semua mitra rental yang tersedia.';
                return;
            }

            emptyState.classList.add('hidden');
            let html = '';

            filtered.forEach((mitra, index) => {
                const namaSafe    = escapeHtml(mitra.nama);
                const inisialSafe = escapeHtml(mitra.inisial);
                const urlSafe     = escapeHtml(mitra.katalog_url);
                const ulasanCount = Number(mitra.ulasan_count) || 0;
                const ratingAvg   = Number(mitra.rating_avg) || 0;

                const statusBadge = mitra.is_buka
                    ? `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Buka</span>`
                    : `<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-200 text-slate-600">Tutup</span>`;

                const badgeKanan = (hasUserLocation && mitra.id === nearestId)
                    ? `<span class="px-2 py-0.5 rounded-full bg-alpine-blue text-white text-[9px] sm:text-[10px] font-bold">Terdekat</span>`
                    : (mitra.punya_paket
                        ? `<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-200 text-[9px] sm:text-[10px] font-bold">Paket</span>`
                        : `<span title="Mitra Terverifikasi" class="w-6 h-6 rounded-full bg-white border border-slate-200 text-alpine-blue flex items-center justify-center shadow-sm"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></span>`);

                const logoCenterHtml = mitra.logo_url
                    ? `<div class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-white border border-slate-200/80 shadow-sm overflow-hidden flex items-center justify-center p-1 group-hover:scale-105 transition-transform duration-300">
                           <img src="${escapeHtml(mitra.logo_url)}" alt="Logo ${namaSafe}"
                                onerror="this.parentElement.innerHTML='<span class=\\'w-full h-full rounded-full bg-alpine-navy text-white font-extrabold text-base sm:text-xl flex items-center justify-center\\'>${inisialSafe}</span>'"
                                class="w-full h-full object-cover rounded-full">
                       </div>`
                    : `<div class="w-14 h-14 sm:w-20 sm:h-20 rounded-full bg-alpine-navy text-white font-extrabold text-base sm:text-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform duration-300">${inisialSafe}</div>`;

                const starsCount = ulasanCount > 0 ? Math.round(ratingAvg) : 0;
                const starsHtml = [1, 2, 3, 4, 5].map(s =>
                    `<svg class="w-3 h-3 sm:w-3.5 sm:h-3.5 ${s <= starsCount ? 'text-amber-400' : 'text-slate-200'} fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`
                ).join('');

                const ratingRowHtml = ulasanCount > 0
                    ? `<div class="flex items-center gap-1 mt-1 tabular">
                           <span class="inline-flex items-center gap-0.5">${starsHtml}</span>
                           <span class="text-[10px] sm:text-xs font-semibold text-slate-400">(${ulasanCount})</span>
                       </div>`
                    : `<div class="flex items-center gap-1 mt-1">
                           <span class="inline-flex items-center gap-0.5">${starsHtml}</span>
                           <span class="text-[10px] sm:text-[11px] font-medium text-slate-400">Baru</span>
                       </div>`;

                const metaSubText = [
                    mitra.jumlah_produk > 0 ? `${mitra.jumlah_produk} alat` : 'Segera hadir',
                    mitra.buka_24_jam ? '24 Jam' : (mitra.jam_operasional || null),
                ].filter(Boolean).join(' • ');

                let jarakHtml = '';
                if (hasUserLocation && mitra.jarakDinamis !== null) {
                    const teksJarak = `${mitra.isExact ? '' : '~'}${formatJarak(mitra.jarakDinamis)}`;
                    const ruteUrl   = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${mitra.lat},${mitra.lng}`;
                    jarakHtml = `
                        <div class="mt-2 flex items-center justify-between gap-1.5 px-2.5 py-1.5 rounded-2xl bg-alpine-iceSoft border border-slate-200/70 text-[10px] sm:text-[11px]">
                            <span class="inline-flex items-center gap-1 font-bold text-alpine-blue truncate tabular">
                                <svg class="w-3 h-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                ${teksJarak}
                            </span>
                            <a href="${ruteUrl}" target="_blank" rel="noopener" class="font-bold text-alpine-navy hover:text-alpine-blue shrink-0">Rute ↗</a>
                        </div>`;
                }

                const katNames = Array.isArray(mitra.kategori_names) ? mitra.kategori_names : [];
                let chipsHtml = '';
                if (katNames.length > 0) {
                    const shown = katNames.slice(0, 2);
                    const rest  = katNames.length - shown.length;
                    chipsHtml = `<div class="hidden sm:flex flex-wrap gap-1 mt-2">` +
                        shown.map(k => `<span class="px-2 py-0.5 rounded-full bg-alpine-iceSoft text-[10px] font-medium text-slate-600 truncate max-w-[110px]">${escapeHtml(k)}</span>`).join('') +
                        (rest > 0 ? `<span class="px-2 py-0.5 rounded-full bg-alpine-ice text-[10px] font-bold text-alpine-blue">+${rest}</span>` : '') +
                        `</div>`;
                }

                const hargaHtml = mitra.harga_mulai !== null
                    ? `<p class="text-[13px] sm:text-[15px] font-extrabold text-alpine-dark tabular truncate">
                           Rp ${formatRupiah(mitra.harga_mulai)}<span class="text-[10px] sm:text-[11px] font-medium text-slate-400">/hr</span>
                       </p>`
                    : `<p class="text-[11px] sm:text-xs font-bold text-slate-600 truncate">Katalog</p>`;

                html += `
                <article class="group bg-white rounded-3xl border border-alpine-line overflow-hidden shadow-card hover:shadow-cardHover hover:border-slate-300 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <!-- Frame Visual Lembut -->
                        <a href="${urlSafe}" class="block relative h-28 sm:h-36 bg-alpine-iceSoft border-b border-slate-100 flex items-center justify-center p-3 overflow-hidden">
                            <svg viewBox="0 0 240 100" fill="none" class="pointer-events-none absolute inset-x-0 bottom-0 w-full h-16 opacity-35">
                                <path d="M0 100L55 38L115 100H0Z" fill="#E2E8F0"/>
                                <path d="M85 100L160 22L240 100H85Z" fill="#E2E8F0" fill-opacity="0.7"/>
                            </svg>

                            <div class="relative z-10">${logoCenterHtml}</div>

                            <div class="absolute top-2.5 left-2.5 right-2.5 flex items-center justify-between gap-1.5 z-10">
                                ${statusBadge}
                                ${badgeKanan}
                            </div>
                        </a>

                        <!-- Konten Kartu -->
                        <div class="p-3 sm:p-4">
                            <a href="${urlSafe}" class="block">
                                <h3 class="text-xs sm:text-sm font-extrabold text-alpine-dark group-hover:text-alpine-blue transition-colors line-clamp-1">
                                    ${namaSafe}
                                </h3>
                            </a>

                            <p class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 line-clamp-1 tabular">
                                ${escapeHtml(metaSubText)}
                            </p>

                            ${ratingRowHtml}
                            ${jarakHtml}
                            ${chipsHtml}
                        </div>
                    </div>

                    <!-- Footer Harga & CTA Pill -->
                    <div class="px-3 py-2.5 sm:px-4 sm:py-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="hidden sm:block text-[9px] font-bold uppercase tracking-wider text-slate-400 leading-none mb-0.5">Mulai dari</p>
                            ${hargaHtml}
                        </div>
                        <a href="${urlSafe}"
                           class="shrink-0 inline-flex items-center justify-center px-3 sm:px-3.5 h-7 sm:h-8 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-[10px] sm:text-xs font-bold transition">
                            <span class="sm:hidden">Sewa →</span>
                            <span class="hidden sm:inline">Kunjungi →</span>
                        </a>
                    </div>
                </article>`;

                if ((index + 1) % 8 === 0 && index !== filtered.length - 1) {
                    html += renderBannerSisipan();
                }
            });

            grid.innerHTML = html;
        }

        function syncSearchUI(value) {
            activeKeyword = value;
            const desktopInput = document.getElementById('searchInput');
            const mobileInput  = document.getElementById('searchInputMobile');
            const clearDesk    = document.getElementById('clearSearchDesktop');
            const clearMob     = document.getElementById('clearSearchMobile');
            const hint         = document.getElementById('searchShortcutHint');

            if (desktopInput && desktopInput.value !== value) desktopInput.value = value;
            if (mobileInput && mobileInput.value !== value) mobileInput.value = value;

            const hasVal = value.trim().length > 0;
            if (clearDesk) {
                clearDesk.classList.toggle('hidden', !hasVal);
                clearDesk.classList.toggle('flex', hasVal);
            }
            if (clearMob) clearMob.classList.toggle('hidden', !hasVal);
            if (hint) hint.classList.toggle('xl:inline-flex', !hasVal);
        }

        function handleSearchInput(val) {
            syncSearchUI(val);
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(() => renderMitras(), 140);
        }

        function clearSearch() {
            syncSearchUI('');
            renderMitras();
        }

        function triggerSearchScroll() {
            renderMitras();
            document.getElementById('katalog-mitra')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function selectCategory(katId) {
            selectedCategoryId = (katId !== null && selectedCategoryId === katId) ? null : katId;

            const clearMob = document.getElementById('btnClearKategoriMobile');
            if (clearMob) clearMob.classList.toggle('hidden', selectedCategoryId === null);

            document.querySelectorAll('.js-kat-btn').forEach(btn => {
                const rawId = btn.dataset.katId;
                const isActive = selectedCategoryId !== null && Number(rawId) === selectedCategoryId;

                const tile  = btn.querySelector('.js-kat-tile');
                const label = btn.querySelector('.js-kat-label');

                if (tile) {
                    tile.classList.toggle('bg-alpine-blue', isActive);
                    tile.classList.toggle('text-white', isActive);
                    tile.classList.toggle('ring-4', isActive);
                    tile.classList.toggle('ring-blue-100', isActive);
                    tile.classList.toggle('bg-alpine-ice', !isActive);
                    tile.classList.toggle('text-alpine-navy', !isActive);
                }

                if (label) {
                    label.classList.toggle('text-alpine-blue', isActive);
                    label.classList.toggle('font-bold', isActive);
                    label.classList.toggle('text-slate-700', !isActive);
                    label.classList.toggle('font-semibold', !isActive);
                }
            });

            renderMitras();
        }

        function applyFilterButtonStyles(btn) {
            document.querySelectorAll('.filter-btn').forEach(el => {
                el.classList.remove('bg-alpine-navy', 'text-white', 'font-bold');
                el.classList.add('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-alpine-line');
            });

            if (btn) {
                btn.classList.remove('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-alpine-line');
                btn.classList.add('bg-alpine-navy', 'text-white', 'font-bold');
            }
        }

        function setFilter(filter, btn) {
            if (filter === 'terdekat' && !hasUserLocation) {
                pendingGeoAction = 'filter_terdekat';
                requestUserLocation(true);
                return;
            }

            currentFilter = filter;
            applyFilterButtonStyles(btn);
            renderMitras();
        }

        function handleSortChange(value) {
            if (value === 'jarak' && !hasUserLocation) {
                pendingGeoAction = 'sort_jarak';
                const select = document.getElementById('sortSelect');
                if (select) select.value = 'rekomendasi';
                requestUserLocation(true);
                return;
            }
            userHasCustomSort = true;
            renderMitras();
        }

        function jumpToPaketFilter() {
            const btn = document.querySelector('.filter-btn[data-filter="paket"]');
            setFilter('paket', btn);
            document.getElementById('katalog-mitra')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function resetFilters() {
            syncSearchUI('');
            selectCategory(null);
            userHasCustomSort = false;
            const sortSelect = document.getElementById('sortSelect');
            if (sortSelect) sortSelect.value = hasUserLocation ? 'jarak' : 'rekomendasi';
            setFilter('all', document.querySelector('.filter-btn[data-filter="all"]'));
        }

        function requestUserLocation(fromUserClick = false) {
            if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                updateGpsUI('off');
                if (fromUserClick) showToast('GPS browser butuh koneksi HTTPS atau localhost', true);
                pendingGeoAction = null;
                return;
            }

            if (!navigator.geolocation) {
                updateGpsUI('off');
                if (fromUserClick) showToast('Perangkat atau browser ini tidak mendukung GPS', true);
                pendingGeoAction = null;
                return;
            }

            updateGpsUI('loading');

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    userLat = position.coords.latitude;
                    userLng = position.coords.longitude;
                    hasUserLocation = true;
                    updateGpsUI('active');

                    const sortSelect = document.getElementById('sortSelect');

                    if (pendingGeoAction === 'filter_terdekat') {
                        currentFilter = 'terdekat';
                        applyFilterButtonStyles(document.querySelector('.filter-btn[data-filter="terdekat"]'));
                        if (sortSelect) sortSelect.value = 'jarak';
                    } else if (pendingGeoAction === 'sort_jarak' || !userHasCustomSort) {
                        if (sortSelect) sortSelect.value = 'jarak';
                    }
                    pendingGeoAction = null;

                    renderMitras();
                    refreshDrivingDistances();

                    if (fromUserClick) showToast('Lokasi aktif — jarak rental ditampilkan');
                },
                (err) => {
                    hasUserLocation = false;
                    userLat = null;
                    userLng = null;
                    pendingGeoAction = null;
                    updateGpsUI('off');

                    if (currentFilter === 'terdekat') {
                        currentFilter = 'all';
                        applyFilterButtonStyles(document.querySelector('.filter-btn[data-filter="all"]'));
                    }
                    const sortSelect = document.getElementById('sortSelect');
                    if (sortSelect && sortSelect.value === 'jarak') {
                        sortSelect.value = 'rekomendasi';
                    }

                    renderMitras();

                    if (fromUserClick) {
                        if (err && err.code === 1) showToast('Izin lokasi ditolak. Aktifkan GPS di pengaturan browser/HP', true);
                        else if (err && err.code === 2) showToast('Sinyal GPS tidak terdeteksi. Pastikan lokasi perangkat aktif', true);
                        else showToast('Gagal mendeteksi lokasi. Coba aktifkan GPS lalu ulangi', true);
                    }
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }

        document.getElementById('searchInput')?.addEventListener('input', (e) => handleSearchInput(e.target.value));
        document.getElementById('searchInputMobile')?.addEventListener('input', (e) => handleSearchInput(e.target.value));

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleMobileDrawer(false);
            const tag = (e.target.tagName || '').toLowerCase();
            if (e.key === '/' && tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
                e.preventDefault();
                document.getElementById('searchInput')?.focus();
            }
        });

        updateNavCartBadge();
        updateGpsUI('off');
        renderMitras();
        requestUserLocation(false);
    </script>
</body>
</html>
