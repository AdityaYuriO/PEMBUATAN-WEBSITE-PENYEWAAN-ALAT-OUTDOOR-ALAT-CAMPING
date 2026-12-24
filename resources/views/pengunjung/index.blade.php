<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul ?? 'RimbaRent' }} — Sewa Alat Outdoor & Camping Terdekat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            line: '#E6E2D5',
                            lineSoft: '#EFECE2',
                            coral: '#DC765B',
                            coralHover: '#C86449',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 8px 24px rgba(20, 49, 34, 0.05)',
                        cardHover: '0 10px 28px rgba(20, 49, 34, 0.09), 0 2px 6px rgba(20, 49, 34, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased selection:bg-rimba-coral selection:text-white">

    @php
        $siteTitle   = $judul ?? 'RimbaRent';
        $siteTagline = $tagline ?? 'Sewa Alat Camping & Outdoor Terdekat Tanpa Ribet';
        $logoUrl     = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.png');

        $mitraPayload = $mitraData ?? collect();
        $kategoriList = $kategoris ?? collect();
        $initialCart  = (int) ($cartCount ?? 0);
        $heroStats    = $stats ?? [
            'total_mitra'    => count($mitraPayload),
            'total_produk'   => 0,
            'total_kategori' => count($kategoriList),
            'total_paket'    => 0,
        ];
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3 sm:gap-4">

                <!-- Brand -->
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0 group">
                    <img
                        src="{{ $logoUrl }}"
                        alt="Logo {{ $siteTitle }}"
                        onerror="this.src='{{ asset('images/logo-rimbarent.png') }}'"
                        class="w-9 h-9 sm:w-10 sm:h-10 rounded-full object-cover shadow-md border-2 border-white/25 group-hover:scale-105 transition-transform bg-rimba-cream"
                    >
                    <div>
                        <span class="block text-white font-extrabold text-base sm:text-lg tracking-tight leading-none">{{ $siteTitle }}</span>
                        <span class="block text-[9px] sm:text-[10px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">Sewa Alat Outdoor</span>
                    </div>
                </a>

                <!-- Tombol Lokasi GPS Perangkat (Desktop) -->
                <button type="button"
                        onclick="requestUserLocation(true)"
                        class="js-gps-trigger hidden lg:flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition cursor-pointer border border-white/10 max-w-[230px] text-left">
                    <span class="js-gps-icon-wrap w-7 h-7 rounded-lg bg-white/10 text-emerald-200 flex items-center justify-center shrink-0 transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="js-gps-sub text-[10px] text-emerald-200/80 leading-none truncate">Lihat jarak (km)</p>
                        <p class="js-gps-title text-xs font-bold text-white mt-0.5 truncate">Aktifkan Lokasi</p>
                    </div>
                </button>

                <!-- Search Bar (Tablet & Desktop) -->
                <div class="flex-1 max-w-xl hidden md:block">
                    <div class="relative flex items-center">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            id="searchInput"
                            autocomplete="off"
                            placeholder="Cari nama alat, kategori, atau mitra rental..."
                            class="w-full h-11 pl-10 pr-20 rounded-xl bg-white text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner transition"
                        >
                        <button type="button"
                                id="clearSearchDesktop"
                                onclick="clearSearch()"
                                aria-label="Hapus pencarian"
                                class="hidden absolute right-11 w-6 h-6 rounded-full hover:bg-stone-100 text-stone-400 hover:text-stone-700 items-center justify-center transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        <kbd id="searchShortcutHint" class="hidden xl:inline-flex items-center justify-center px-1.5 h-5 rounded-md bg-stone-100 border border-stone-200 text-[10px] font-bold text-stone-400 absolute right-12 pointer-events-none">/</kbd>
                        <button type="button"
                                onclick="triggerSearchScroll()"
                                aria-label="Cari sekarang"
                                class="absolute right-1.5 w-8 h-8 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white flex items-center justify-center transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Aksi Kanan: Keranjang & Akun -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}"
                       class="relative w-10 h-10 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-white flex items-center justify-center transition"
                       title="Keranjang Sewa">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navCartBadge"
                              class="absolute -top-1 -right-1 min-w-[19px] h-[19px] px-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold tabular flex items-center justify-center shadow-sm ring-2 ring-rimba-primary">
                            {{ $initialCart }}
                        </span>
                    </a>

                    @if(Auth::check())
                        <div class="h-6 w-px bg-white/15 hidden sm:block"></div>

                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="flex items-center gap-2.5 pl-1 pr-2.5 py-1 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 transition"
                           title="Buka Profil Saya">
                            <div class="w-8 h-8 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-sm overflow-hidden ring-2 ring-white/25">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <div class="hidden sm:block text-left leading-tight pr-0.5">
                                <p class="text-xs font-extrabold text-white max-w-[115px] truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-medium text-emerald-300/90 mt-0.5">Profil Saya</p>
                            </div>
                        </a>
                    @else
                        <a href="{{ route('halaman.login') }}"
                           class="px-3.5 sm:px-4 h-10 inline-flex items-center rounded-xl text-xs sm:text-sm font-bold text-white border border-white/25 hover:bg-white/10 transition">
                            Masuk
                        </a>
                        <a href="{{ route('halaman.registrasi') }}"
                           class="px-3.5 sm:px-4 h-10 inline-flex items-center rounded-xl text-xs sm:text-sm font-bold text-white bg-rimba-coral hover:bg-rimba-coralHover shadow-md shadow-black/15 transition">
                            Daftar
                        </a>
                    @endif
                </div>

            </div>
        </div>

        <!-- Bar Pencarian & Lokasi GPS Khusus Mobile/Tablet -->
        <div class="lg:hidden border-t border-white/10 bg-rimba-dark/40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <button type="button"
                        onclick="requestUserLocation(true)"
                        class="js-gps-trigger flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-left transition cursor-pointer shrink-0">
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="js-gps-dot w-2 h-2 rounded-full bg-stone-300 shrink-0"></span>
                        <span class="js-gps-title text-xs font-bold text-white truncate">Aktifkan Lokasi</span>
                    </span>
                    <span class="js-gps-action text-[11px] font-semibold text-emerald-200 shrink-0">Aktifkan</span>
                </button>

                <div class="relative flex-1 md:hidden">
                    <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        id="searchInputMobile"
                        autocomplete="off"
                        placeholder="Cari alat, kategori, atau rental..."
                        class="w-full h-9 pl-9 pr-9 rounded-xl bg-white text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral"
                    >
                    <button type="button"
                            id="clearSearchMobile"
                            onclick="clearSearch()"
                            aria-label="Hapus pencarian"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= HERO (65%) + KARTU PAKET (35%) ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

            <!-- KIRI (8 Kolom): HERO UTAMA -->
            <div class="lg:col-span-8 relative overflow-hidden rounded-3xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-7 sm:p-10 shadow-xl flex flex-col justify-between">
                <div class="hidden sm:block absolute right-0 bottom-0 w-[350px] h-full pointer-events-none select-none opacity-90">
                    <svg viewBox="0 0 460 360" fill="none" class="w-full h-full object-cover">
                        <circle cx="345" cy="72" r="26" fill="#FEF3C7" fill-opacity="0.14"/>
                        <circle cx="345" cy="72" r="42" fill="#FEF3C7" fill-opacity="0.05"/>
                        <path d="M85 360L235 120L385 360H85Z" fill="#235139"/>
                        <path d="M225 360L355 148L485 360H225Z" fill="#183A28"/>
                        <path d="M250 325L315 215L380 325H250Z" fill="#DC765B"/>
                        <path d="M315 215L380 325H338L315 215Z" fill="#B85A41"/>
                        <path d="M294 325L315 262L336 325H294Z" fill="#132E20"/>
                        <rect x="60" y="325" width="400" height="35" fill="#122B1E"/>
                    </svg>
                </div>

                <div class="relative z-10 max-w-lg">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-emerald-100 text-[11px] sm:text-xs font-semibold mb-4">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                        </span>
                        Platform Sewa Perlengkapan Outdoor Terverifikasi
                    </span>

                    <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-extrabold text-white tracking-tight leading-[1.15]">
                        {{ $siteTagline }}
                    </h1>

                    <p class="mt-3.5 text-xs sm:text-sm text-emerald-100/85 leading-relaxed">
                        Temukan basecamp rental outdoor terdekat, cek jam buka &amp; stok alat secara real-time, lalu ambil langsung sebelum berangkat mendaki.
                    </p>

                    <!-- Statistik Nyata dari Database -->
                    <div class="mt-5 flex flex-wrap items-center gap-2.5 text-xs font-bold text-white">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 border border-white/10 tabular">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ $heroStats['total_mitra'] }} Mitra Aktif
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 border border-white/10 tabular">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                            {{ $heroStats['total_produk'] }} Pilihan Alat
                        </span>
                        @if ($heroStats['total_kategori'] > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 border border-white/10 tabular">
                                <span class="w-1.5 h-1.5 rounded-full bg-rimba-coral"></span>
                                {{ $heroStats['total_kategori'] }} Kategori Gear
                            </span>
                        @endif
                    </div>
                </div>

                <div class="relative z-10 mt-7 flex flex-wrap items-center gap-3">
                    <a href="#katalog-mitra"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs sm:text-sm font-extrabold shadow-lg shadow-black/20 transition transform hover:-translate-y-0.5">
                        <span>Jelajahi Rental Terdekat</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </a>

                    @if(!Auth::check())
                        <a href="{{ route('halaman.registrasi.owner') }}"
                           class="inline-flex items-center gap-2 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 text-white text-xs sm:text-sm font-bold transition">
                            <span>Daftar Jadi Mitra Toko</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- KANAN (4 Kolom): HIGHLIGHT PAKET CAMPING -->
            <aside class="lg:col-span-4 group relative overflow-hidden rounded-3xl bg-[#0F261A] shadow-xl border border-emerald-950/20 flex flex-col justify-between min-h-[260px]">
                <img
                    src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=85"
                    alt="Paket Camping Siap Berangkat"
                    class="absolute inset-0 w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700 opacity-50"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B1E14] via-[#133021]/80 to-[#163524]/35"></div>

                <div class="relative z-10 p-6 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                        ✦ Paket Camping
                    </span>
                    <span class="px-2.5 py-1 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-emerald-100 text-[10px] font-bold tabular">
                        {{ $heroStats['total_paket'] > 0 ? $heroStats['total_paket'] . ' Mitra Tersedia' : 'Praktis & Hemat' }}
                    </span>
                </div>

                <div class="relative z-10 p-6 pt-2 space-y-3.5">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-white tracking-tight leading-snug">
                            Mau Lebih Praktis? <span class="text-amber-300">Pilih Mitra dengan Paket Siap Berangkat!</span>
                        </h2>
                        <p class="text-xs text-emerald-100/80 mt-1.5 leading-relaxed">
                            Satu paket sudah mencakup perlengkapan utama camping, lebih hemat dibanding sewa satuan.
                        </p>
                    </div>

                    <button type="button"
                            onclick="jumpToPaketFilter()"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-rimba-soft text-rimba-primary text-xs font-extrabold shadow-md transition cursor-pointer">
                        <span>Lihat Mitra Berpaket</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </div>
            </aside>

        </div>
    </section>

    <!-- ================= JELAJAH KATEGORI DINAMIS (dari tabel kategoris) ================= -->
    @if ($kategoriList->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8">
            <div class="bg-white rounded-3xl border border-rimba-line p-4 sm:p-5 shadow-soft space-y-3.5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-stone-900">Jelajah Berdasarkan Kategori Alat</h2>
                        <p class="text-[11px] text-stone-500">Klik kategori untuk menyaring mitra yang menyediakan alat tersebut</p>
                    </div>
                    <button type="button"
                            id="btnClearKategori"
                            onclick="selectCategory(null)"
                            class="hidden text-xs font-bold text-rimba-coral hover:underline cursor-pointer shrink-0">
                        Hapus Kategori
                    </button>
                </div>

                <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-1">
                    <button type="button"
                            data-kat-id="all"
                            onclick="selectCategory(null)"
                            class="js-kat-btn active inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-rimba-primary text-white border border-rimba-primary text-xs font-bold shadow-sm transition whitespace-nowrap cursor-pointer shrink-0">
                        <span>Semua Kategori</span>
                    </button>

                    @foreach ($kategoriList as $kat)
                        <button type="button"
                                data-kat-id="{{ $kat['id'] }}"
                                onclick="selectCategory({{ $kat['id'] }})"
                                class="js-kat-btn inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-[#FAF9F5] hover:bg-rimba-soft text-stone-700 hover:text-rimba-primary border border-rimba-line hover:border-rimba-primary/30 text-xs font-semibold transition whitespace-nowrap cursor-pointer shrink-0">
                            @if (!empty($kat['gambar_url']))
                                <img src="{{ $kat['gambar_url'] }}" alt="{{ $kat['nama_kategori'] }}" class="w-4 h-4 rounded object-cover shrink-0">
                            @else
                                <span class="w-2 h-2 rounded-full bg-rimba-light shrink-0"></span>
                            @endif
                            <span>{{ $kat['nama_kategori'] }}</span>
                            @if ($kat['jumlah_mitra'] > 0)
                                <span class="js-kat-count px-1.5 py-0.5 rounded-md bg-white/80 border border-rimba-lineSoft text-[10px] font-bold text-stone-500 tabular">
                                    {{ $kat['jumlah_mitra'] }}
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- ================= KATALOG REKOMENDASI MITRA RENTAL ================= -->
    <main id="katalog-mitra" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20 scroll-mt-24">

        <!-- Header Katalog & Filter -->
        <div class="flex flex-col gap-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight">
                            Rekomendasi Mitra Rental
                        </h2>
                        <span id="mitraCountBadge" class="px-2.5 py-0.5 rounded-full bg-rimba-soft border border-[#C9E2D2] text-rimba-primary text-xs font-extrabold tabular">
                            {{ $heroStats['total_mitra'] }} mitra
                        </span>
                    </div>

                    <!-- Sub-bar status lokasi (tidak pernah menampilkan nama wilayah) -->
                    <div id="gpsActiveHint" class="hidden mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-stone-600">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-rimba-primary">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Jarak dihitung otomatis dari lokasimu sekarang
                        </span>
                        <span id="routeCalcStatus" class="hidden text-[11px] text-amber-700 font-semibold">• Menghitung rute jalan...</span>
                        <button type="button" onclick="requestUserLocation(true)" class="text-[11px] font-bold text-stone-500 hover:text-rimba-primary underline cursor-pointer">
                            Perbarui
                        </button>
                    </div>

                    <div id="gpsOffHint" class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-stone-500">
                        <span>Aktifkan lokasi HP/laptop untuk melihat jarak (km) ke setiap mitra rental.</span>
                        <button type="button"
                                onclick="requestUserLocation(true)"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-rimba-soft hover:bg-[#DAE9E0] border border-[#C9E2D2] text-rimba-primary text-[11px] font-bold transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            Aktifkan Lokasi
                        </button>
                    </div>
                </div>

                <!-- Urutkan -->
                <div class="flex items-center gap-2 self-start sm:self-auto">
                    <label for="sortSelect" class="text-xs font-semibold text-stone-500 shrink-0">Urutkan:</label>
                    <select id="sortSelect"
                            onchange="handleSortChange(this.value)"
                            class="h-9 px-3 rounded-xl bg-white border border-rimba-line text-xs font-bold text-stone-700 focus:outline-none focus:border-rimba-primary cursor-pointer shadow-sm">
                        <option value="rekomendasi">Rekomendasi</option>
                        <option value="rating_desc">Rating Tertinggi</option>
                        <option value="jarak">Paling Dekat (km)</option>
                        <option value="harga_asc">Harga Termurah</option>
                        <option value="produk_desc">Alat Terbanyak</option>
                        <option value="terbaru">Mitra Terbaru</option>
                    </select>
                </div>
            </div>

            <!-- Pil Filter Operasional -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" id="filterContainer">
                <button type="button" data-filter="all" onclick="setFilter('all', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-bold bg-rimba-primary text-white shadow-sm transition shrink-0 cursor-pointer">
                    Semua Mitra
                </button>
                <button type="button" data-filter="buka" onclick="setFilter('buka', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    Sedang Buka
                </button>
                <button type="button" data-filter="rating_tinggi" onclick="setFilter('rating_tinggi', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    ★ Rating 4.5+
                </button>
                <button type="button" data-filter="terdekat" onclick="setFilter('terdekat', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    Radius &lt; 15 km
                </button>
                <button type="button" data-filter="paket" onclick="setFilter('paket', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    Ada Paket Camping
                </button>
                <button type="button" data-filter="24jam" onclick="setFilter('24jam', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    Buka 24 Jam
                </button>
                <button type="button" data-filter="ready" onclick="setFilter('ready', this)"
                        class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                    Stok Ready
                </button>
            </div>
        </div>

        <!-- Grid Kartu Mitra -->
        <div id="mitraGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

        <!-- Empty State -->
        <div id="emptyState" class="hidden text-center py-16 px-6 bg-white rounded-3xl border border-rimba-line shadow-soft">
            <div class="w-14 h-14 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                </svg>
            </div>
            <p id="emptyStateTitle" class="text-base font-extrabold text-stone-900">Mitra rental atau alat tidak ditemukan</p>
            <p id="emptyStateDesc" class="text-xs text-stone-500 mt-1.5 max-w-md mx-auto">
                Coba ganti kata kunci pencarian, pilih kategori lain, atau reset filter untuk melihat semua mitra rental yang tersedia.
            </p>
            <button type="button"
                    id="btnEmptyReset"
                    onclick="resetFilters()"
                    class="mt-5 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm transition cursor-pointer">
                Reset Semua Filter
            </button>
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-white border-t border-rimba-line py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}" onerror="this.src='{{ asset('images/logo-rimbarent.png') }}'" class="w-8 h-8 rounded-full object-cover border border-rimba-line bg-rimba-cream">
                <span class="font-extrabold text-stone-900 text-sm">{{ $siteTitle }}</span>
                <span class="text-xs text-stone-400">• Platform Sewa Alat Outdoor</span>
            </div>
            <p class="text-xs text-stone-500 text-center sm:text-right">
                © {{ date('Y') }} {{ $siteTitle }} Indonesia. Jelajahi alam dengan aman dan nyaman.
            </p>
        </div>
    </footer>

    <!-- ================= TOAST NOTIFIKASI ================= -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-xl max-w-xs sm:max-w-sm">
        <span id="toastDot" class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="toastText">Lokasi aktif</span>
    </div>

    <script>
        const IS_LOGGED_IN  = @json(Auth::check());
        const DB_CART_COUNT = @json($initialCart);
        const mitras        = @json($mitraPayload);

        // State lokasi murni dari GPS perangkat (tidak ada koordinat default / kota manual)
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
                    : 'w-2 h-2 rounded-full bg-emerald-400 shrink-0';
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
                if (state === 'loading') el.textContent = 'Mencari Lokasi...';
                else if (state === 'active') el.textContent = 'Lokasi Aktif';
                else el.textContent = 'Aktifkan Lokasi';
            });

            document.querySelectorAll('.js-gps-sub').forEach(el => {
                if (state === 'loading') el.textContent = 'Menghubungkan GPS...';
                else if (state === 'active') el.textContent = 'Jarak (km) aktif';
                else el.textContent = 'Lihat jarak (km)';
            });

            document.querySelectorAll('.js-gps-action').forEach(el => {
                if (state === 'loading') el.textContent = '...';
                else if (state === 'active') el.textContent = 'Perbarui';
                else el.textContent = 'Aktifkan';
            });

            document.querySelectorAll('.js-gps-dot').forEach(el => {
                el.className = 'js-gps-dot w-2 h-2 rounded-full shrink-0 ' + (
                    state === 'active'
                        ? 'bg-emerald-400'
                        : (state === 'loading' ? 'bg-amber-300 animate-pulse' : 'bg-stone-300')
                );
            });

            document.querySelectorAll('.js-gps-icon-wrap').forEach(el => {
                el.className = 'js-gps-icon-wrap w-7 h-7 rounded-lg flex items-center justify-center shrink-0 transition ' + (
                    state === 'active'
                        ? 'bg-emerald-400/20 text-emerald-300'
                        : (state === 'loading' ? 'bg-amber-400/20 text-amber-300 animate-pulse' : 'bg-white/10 text-emerald-200')
                );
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
                // Fallback ke estimasi Haversine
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
                <div class="col-span-full my-1 group relative overflow-hidden rounded-3xl bg-white p-1.5 shadow-soft border border-[#C9E2D2]">
                    <div class="relative overflow-hidden rounded-[20px] bg-gradient-to-r from-[#FAF9F5] via-white to-rimba-soft/90 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="flex items-start sm:items-center gap-4 sm:gap-5">
                            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden shrink-0 shadow-sm border-2 border-white">
                                <img
                                    src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=500&q=80"
                                    alt="Gear Camping"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                >
                            </div>

                            <div class="space-y-1.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full bg-rimba-primary text-white text-[10px] font-extrabold uppercase tracking-wider">
                                        ✦ Tips Pendakian
                                    </span>
                                    <span class="text-xs font-bold text-rimba-coral">
                                        • Booking Lebih Awal di Akhir Pekan
                                    </span>
                                </div>

                                <h3 class="text-base sm:text-lg font-extrabold text-stone-900 tracking-tight leading-snug">
                                    Amankan Tenda, Carrier &amp; Alat Masak Sebelum Kehabisan Stok!
                                </h3>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-[11px] sm:text-xs font-semibold text-stone-600">
                                    <span class="text-rimba-light">✓ Ambil Langsung di Basecamp</span>
                                    <span class="text-rimba-light">✓ Stok Dicek Real-Time</span>
                                    <span class="text-rimba-light">✓ Syarat Jaminan Jelas</span>
                                </div>
                            </div>
                        </div>

                        <div class="shrink-0 flex items-center justify-end">
                            <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}"
                               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs sm:text-sm font-extrabold shadow-sm transition">
                                <span>{{ Auth::check() ? 'Cek Keranjang Sewa' : 'Daftar & Mulai Sewa' }}</span>
                                <span>→</span>
                            </a>
                        </div>
                    </div>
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

            // Hitung jarak HANYA jika GPS perangkat aktif & mitra punya koordinat
            const enriched = mitras.map(item => {
                if (!hasUserLocation || !item.has_coords) {
                    return { ...item, jarakDinamis: null, isExact: false };
                }
                const cached = routeDistanceCache[getCacheKey(userLat, userLng, item.id)];
                const isExact = cached !== undefined;
                const jarakDinamis = isExact ? cached : hitungJarakHaversine(userLat, userLng, item.lat, item.lng);
                return { ...item, jarakDinamis, isExact };
            });

            // Badge "Terdekat" hanya muncul jika lokasi perangkat aktif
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

            // Pengurutan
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
                // Default "rekomendasi": sedang buka dulu, lalu rating tertinggi, lalu jumlah alat terbanyak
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
                    ? `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-500/95 text-white shadow-sm"><span class="w-1.5 h-1.5 rounded-full bg-white"></span>Buka</span>`
                    : `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-stone-900/80 text-stone-200 border border-white/15">Tutup</span>`;

                const terdekatTag = (hasUserLocation && mitra.id === nearestId)
                    ? `<span class="px-2.5 py-1 rounded-lg bg-rimba-coral text-white text-[10px] font-extrabold shadow-sm">Terdekat</span>`
                    : '';

                const paketTag = mitra.punya_paket
                    ? `<span class="px-2.5 py-1 rounded-lg bg-amber-400/90 text-stone-950 text-[10px] font-extrabold shadow-sm">Ada Paket</span>`
                    : '';

                const jam24Tag = mitra.buka_24_jam
                    ? `<span class="px-2.5 py-1 rounded-lg bg-white/15 backdrop-blur-sm text-[10px] font-bold text-emerald-100 border border-white/15">24 Jam</span>`
                    : '';

                // Avatar logo asli atau fallback inisial
                const avatarHtml = mitra.logo_url
                    ? `<div class="w-14 h-14 rounded-2xl bg-white border-4 border-white shadow-md overflow-hidden shrink-0 flex items-center justify-center">
                           <img src="${escapeHtml(mitra.logo_url)}" alt="Logo ${namaSafe}"
                                onerror="this.parentElement.innerHTML='<span class=\\'w-full h-full bg-rimba-primary text-white font-extrabold text-base flex items-center justify-center\\'>${inisialSafe}</span>'"
                                class="w-full h-full object-cover rounded-xl">
                       </div>`
                    : `<div class="w-14 h-14 rounded-2xl bg-rimba-primary border-4 border-white text-white font-extrabold text-base flex items-center justify-center shadow-md shrink-0">${inisialSafe}</div>`;

                // Rating asli dari database (tabel ulasan)
                const ratingHtml = ulasanCount > 0
                    ? `<span class="inline-flex items-center gap-1 font-extrabold text-stone-800 tabular">
                           <svg class="w-3.5 h-3.5 text-amber-400 fill-current shrink-0" viewBox="0 0 20 20">
                               <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                           </svg>
                           ${ratingAvg.toFixed(1)}
                           <span class="font-medium text-stone-400">(${ulasanCount})</span>
                       </span>
                       <span class="text-stone-300">•</span>`
                    : `<span class="inline-flex items-center gap-1 text-stone-400 font-medium">
                           <svg class="w-3.5 h-3.5 text-stone-300 fill-current shrink-0" viewBox="0 0 20 20">
                               <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                           </svg>
                           Baru
                       </span>
                       <span class="text-stone-300">•</span>`;

                // Info operasional (jumlah alat & jam buka)
                const produkInfoText = mitra.jumlah_produk > 0
                    ? `<span class="font-semibold text-stone-700 tabular">${mitra.jumlah_produk} alat</span>`
                    : `<span class="text-stone-400">Katalog segera hadir</span>`;

                const jamText = mitra.jam_operasional
                    ? `<span class="text-stone-300">•</span>
                       <span class="inline-flex items-center gap-1 tabular">
                           <svg class="w-3.5 h-3.5 text-stone-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/></svg>
                           ${escapeHtml(mitra.jam_operasional)}
                       </span>`
                    : '';

                // Baris Jarak: HANYA tampil jika GPS perangkat aktif dan mitra punya koordinat
                let jarakRowHtml = '';
                if (hasUserLocation && mitra.jarakDinamis !== null) {
                    const teksJarak = `${mitra.isExact ? '' : '~'}${formatJarak(mitra.jarakDinamis)} dari lokasimu`;
                    const ruteUrl   = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${mitra.lat},${mitra.lng}`;
                    jarakRowHtml = `
                        <div class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl bg-[#FAF9F5] border border-rimba-lineSoft">
                            <p class="inline-flex items-center gap-1.5 text-xs font-bold text-rimba-coral min-w-0 tabular">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="truncate">${teksJarak}</span>
                            </p>
                            <a href="${ruteUrl}" target="_blank" rel="noopener"
                               class="text-[11px] font-bold text-rimba-primary hover:underline shrink-0">
                                Rute ↗
                            </a>
                        </div>`;
                }

                // Catatan tutup (jika toko sedang tutup dan owner mengisi catatan_tutup)
                const catatanTutupHtml = (!mitra.is_buka && mitra.catatan_tutup)
                    ? `<div class="mt-2.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200/80 text-[11px] font-medium text-amber-800 line-clamp-1">
                           Info tutup: ${escapeHtml(mitra.catatan_tutup)}
                       </div>`
                    : '';

                // Chip kategori alat
                const katNames = Array.isArray(mitra.kategori_names) ? mitra.kategori_names : [];
                let chipsHtml = '';
                if (katNames.length > 0) {
                    const shown = katNames.slice(0, 3);
                    const rest  = katNames.length - shown.length;
                    chipsHtml = shown.map(k =>
                        `<span class="px-2 py-0.5 rounded-md bg-[#FAF9F5] border border-rimba-lineSoft text-[11px] font-medium text-stone-600 truncate max-w-[130px]">${escapeHtml(k)}</span>`
                    ).join('');
                    if (rest > 0) {
                        chipsHtml += `<span class="px-2 py-0.5 rounded-md bg-rimba-soft text-[11px] font-bold text-rimba-primary">+${rest}</span>`;
                    }
                } else if (mitra.deskripsi) {
                    chipsHtml = `<p class="text-[11px] text-stone-500 line-clamp-1">${escapeHtml(mitra.deskripsi)}</p>`;
                } else {
                    chipsHtml = `<span class="text-[11px] text-stone-400">Perlengkapan camping &amp; pendakian</span>`;
                }

                // Syarat jaminan
                const jaminanHtml = mitra.syarat_jaminan
                    ? `<p class="text-[11px] text-stone-500 truncate"><span class="font-semibold text-stone-600">Jaminan:</span> ${escapeHtml(mitra.syarat_jaminan)}</p>`
                    : '';

                // Harga mulai
                const hargaHtml = mitra.harga_mulai !== null
                    ? `<p class="text-[10px] text-stone-400 font-semibold uppercase tracking-wide">Mulai dari</p>
                       <p class="text-sm font-extrabold text-stone-900 tabular">Rp ${formatRupiah(mitra.harga_mulai)} <span class="text-[11px] font-medium text-stone-500">/ hari</span></p>`
                    : `<p class="text-[10px] text-stone-400 font-semibold uppercase tracking-wide">Katalog Alat</p>
                       <p class="text-xs font-bold text-stone-600">Lihat daftar sewa</p>`;

                html += `
                <article class="group bg-white rounded-3xl border border-rimba-line overflow-hidden shadow-soft hover:shadow-cardHover hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <!-- Banner Toko -->
                        <div class="relative h-28 bg-gradient-to-br ${escapeHtml(mitra.banner_theme)} p-4 overflow-hidden">
                            <svg viewBox="0 0 320 110" fill="none" class="pointer-events-none absolute right-0 bottom-0 w-44 h-full opacity-20">
                                <path d="M40 110L125 25L210 110H40Z" fill="#FFFFFF"/>
                                <path d="M135 110L230 15L325 110H135Z" fill="#FFFFFF" fill-opacity="0.6"/>
                            </svg>

                            <div class="relative z-10 flex justify-between items-start gap-2">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    ${terdekatTag}
                                    ${paketTag}
                                    ${jam24Tag}
                                </div>
                                ${statusBadge}
                            </div>
                        </div>

                        <!-- Konten Kartu -->
                        <div class="px-5 pb-5 relative">
                            <div class="-mt-7 mb-3 flex items-end justify-between gap-2">
                                ${avatarHtml}
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-rimba-primary bg-rimba-soft border border-[#D4E4DA] px-2.5 py-1 rounded-full">
                                    <svg class="w-3 h-3 text-rimba-light" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Terverifikasi
                                </span>
                            </div>

                            <a href="${urlSafe}" class="block">
                                <h3 class="text-base font-extrabold text-stone-900 group-hover:text-rimba-primary transition-colors truncate">${namaSafe}</h3>
                            </a>

                            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-stone-500 mt-1.5">
                                ${ratingHtml}
                                ${produkInfoText}
                                ${jamText}
                            </div>

                            ${catatanTutupHtml}

                            <div class="mt-3.5 pt-3.5 border-t border-rimba-lineSoft space-y-2.5">
                                ${jarakRowHtml}

                                <div class="flex flex-wrap gap-1.5">
                                    ${chipsHtml}
                                </div>

                                ${jaminanHtml}
                            </div>
                        </div>
                    </div>

                    <!-- Footer Kartu -->
                    <div class="px-5 py-3.5 bg-[#FCFBF7] border-t border-rimba-lineSoft flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            ${hargaHtml}
                        </div>
                        <a href="${urlSafe}"
                           class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm transition">
                            <span>Kunjungi</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>`;

                if ((index + 1) % 6 === 0 && index !== filtered.length - 1) {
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

            const clearBtn = document.getElementById('btnClearKategori');
            if (clearBtn) clearBtn.classList.toggle('hidden', selectedCategoryId === null);

            document.querySelectorAll('.js-kat-btn').forEach(btn => {
                const rawId = btn.dataset.katId;
                const isActive = (selectedCategoryId === null && rawId === 'all')
                    || (selectedCategoryId !== null && Number(rawId) === selectedCategoryId);

                btn.classList.toggle('bg-rimba-primary', isActive);
                btn.classList.toggle('text-white', isActive);
                btn.classList.toggle('border-rimba-primary', isActive);
                btn.classList.toggle('font-bold', isActive);
                btn.classList.toggle('shadow-sm', isActive);

                btn.classList.toggle('bg-[#FAF9F5]', !isActive);
                btn.classList.toggle('text-stone-700', !isActive);
                btn.classList.toggle('border-rimba-line', !isActive);
                btn.classList.toggle('font-semibold', !isActive);

                const badge = btn.querySelector('.js-kat-count');
                if (badge) {
                    badge.classList.toggle('bg-white/20', isActive);
                    badge.classList.toggle('text-white', isActive);
                    badge.classList.toggle('border-transparent', isActive);
                    badge.classList.toggle('bg-white/80', !isActive);
                    badge.classList.toggle('text-stone-500', !isActive);
                    badge.classList.toggle('border-rimba-lineSoft', !isActive);
                }
            });

            renderMitras();
        }

        function applyFilterButtonStyles(btn) {
            document.querySelectorAll('.filter-btn').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
                el.classList.add('bg-white', 'text-stone-600', 'font-semibold', 'border', 'border-rimba-line');
            });

            if (btn) {
                btn.classList.remove('bg-white', 'text-stone-600', 'font-semibold', 'border', 'border-rimba-line');
                btn.classList.add('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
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
                if (fromUserClick) {
                    showToast('GPS browser butuh koneksi HTTPS atau localhost', true);
                }
                pendingGeoAction = null;
                return;
            }

            if (!navigator.geolocation) {
                updateGpsUI('off');
                if (fromUserClick) {
                    showToast('Perangkat atau browser ini tidak mendukung GPS', true);
                }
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

                    if (fromUserClick) {
                        showToast('Lokasi aktif — jarak rental ditampilkan');
                    }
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
                        if (err && err.code === 1) {
                            showToast('Izin lokasi ditolak. Aktifkan GPS di pengaturan browser/HP', true);
                        } else if (err && err.code === 2) {
                            showToast('Sinyal GPS tidak terdeteksi. Pastikan lokasi perangkat aktif', true);
                        } else {
                            showToast('Gagal mendeteksi lokasi. Coba aktifkan GPS lalu ulangi', true);
                        }
                    }
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }

        // Event listeners pencarian & shortcut keyboard
        document.getElementById('searchInput')?.addEventListener('input', (e) => handleSearchInput(e.target.value));
        document.getElementById('searchInputMobile')?.addEventListener('input', (e) => handleSearchInput(e.target.value));

        document.addEventListener('keydown', (e) => {
            const tag = (e.target.tagName || '').toLowerCase();
            if (e.key === '/' && tag !== 'input' && tag !== 'textarea' && tag !== 'select') {
                e.preventDefault();
                document.getElementById('searchInput')?.focus();
            }
        });

        // Inisialisasi awal: render langsung tanpa km, lalu cek GPS perangkat secara otomatis
        updateNavCartBadge();
        updateGpsUI('off');
        renderMitras();
        requestUserLocation(false);
    </script>
</body>
</html>
