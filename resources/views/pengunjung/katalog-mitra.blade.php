<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $mitra['nama'] }} — Katalog Alat | {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    {{-- <a href="{{ Auth::check() ? route('halaman.keranjang', ['rental' => $mitra['id']]) : route('halaman.login') }}" --}}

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
        @keyframes modalPop {
            from { opacity: 0; transform: translateY(10px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-pop { animation: modalPop 0.18s ease-out; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased selection:bg-rimba-coral selection:text-white">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.png');
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3 sm:gap-4">

                <!-- Kiri: Kembali & Brand -->
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pengunjung') }}"
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-white flex items-center justify-center transition shrink-0"
                       title="Kembali ke Beranda">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 min-w-0 group">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.png') }}'"
                             class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-white/20 bg-rimba-cream shrink-0">
                        <div class="min-w-0">
                            <span class="block text-white font-extrabold text-sm sm:text-base tracking-tight leading-none truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-medium text-emerald-200/80 mt-0.5 truncate">Katalog Mitra</span>
                        </div>
                    </a>
                </div>

                <!-- Tengah: Search Alat di Toko Ini (Desktop/Tablet) -->
                <div class="flex-1 max-w-lg hidden md:block">
                    <div class="relative flex items-center">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            id="searchProdukInput"
                            autocomplete="off"
                            placeholder="Cari alat di {{ $mitra['nama'] }}..."
                            class="w-full h-10 pl-10 pr-9 rounded-xl bg-white text-sm text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral transition"
                        >
                        <button type="button" id="clearProdukSearch" onclick="clearSearch()"
                                class="hidden absolute right-2.5 w-6 h-6 rounded-full hover:bg-stone-100 text-stone-400 hover:text-stone-700 items-center justify-center cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Kanan: GPS, Keranjang, Profil -->
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                    @if ($mitra['has_coords'])
                        <button type="button" onclick="requestGpsDistance(true)"
                                class="hidden lg:inline-flex items-center gap-2 px-3 h-10 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-xs font-bold text-white transition cursor-pointer">
                            <span class="js-gps-dot w-2 h-2 rounded-full bg-stone-300"></span>
                            <span class="js-gps-btn-label">Cek Jarak</span>
                        </button>
                    @endif

                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.login') }}"
                       class="relative w-10 h-10 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-white flex items-center justify-center transition"
                       title="Keranjang Sewa">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navCartBadge"
                              class="absolute -top-1 -right-1 min-w-[19px] h-[19px] px-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold tabular flex items-center justify-center shadow-sm ring-2 ring-rimba-primary">
                            {{ $cartCount }}
                        </span>
                    </a>

                    @if(Auth::check())
                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-full bg-white/10 hover:bg-white/15 border border-white/15 transition">
                            <div class="w-8 h-8 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center overflow-hidden ring-2 ring-white/25">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <span class="hidden sm:inline text-xs font-bold text-white max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('halaman.login') }}"
                           class="px-3.5 h-10 inline-flex items-center rounded-xl text-xs font-bold text-white border border-white/25 hover:bg-white/10 transition">
                            Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Search Khusus Mobile -->
        <div class="md:hidden border-t border-white/10 bg-rimba-dark/40 px-4 py-2.5">
            <div class="relative">
                <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input
                    type="text"
                    id="searchProdukMobile"
                    autocomplete="off"
                    placeholder="Cari alat di {{ $mitra['nama'] }}..."
                    class="w-full h-9 pl-9 pr-8 rounded-xl bg-white text-xs text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral"
                >
                <button type="button" id="clearProdukSearchMobile" onclick="clearSearch()"
                        class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-700 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- ================= PROFIL MITRA RENTAL ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-6">
        <div class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">

            <!-- Banner Atas -->
            <div class="relative h-28 sm:h-36 bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-5 sm:p-6 overflow-hidden">
                <svg viewBox="0 0 460 150" fill="none" class="pointer-events-none absolute right-0 bottom-0 w-72 h-full opacity-20">
                    <path d="M60 150L180 28L300 150H60Z" fill="#FFFFFF"/>
                    <path d="M190 150L320 15L450 150H190Z" fill="#FFFFFF" fill-opacity="0.6"/>
                </svg>

                <div class="relative z-10 flex items-start justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($mitra['has_lencana'])
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-400 text-stone-950 text-[11px] font-extrabold shadow-sm">
                                ★ Mitra Unggulan
                            </span>
                        @endif
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-emerald-100 text-[11px] font-bold">
                            ✓ Terverifikasi
                        </span>
                    </div>

                    @if ($mitra['is_buka'])
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-extrabold shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                            Sedang Buka
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-stone-900/80 border border-white/15 text-stone-100 text-xs font-bold">
                            Tutup Sementara
                        </span>
                    @endif
                </div>
            </div>

            <!-- Isi Identitas Mitra -->
            <div class="px-5 sm:px-7 pb-6">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 -mt-10 sm:-mt-12 relative z-10">

                    <div class="flex items-end gap-4 min-w-0">
                        @if ($mitra['logo_url'])
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white border-4 border-white shadow-lg overflow-hidden shrink-0">
                                <img src="{{ $mitra['logo_url'] }}" alt="Logo {{ $mitra['nama'] }}"
                                     onerror="this.parentElement.innerHTML='<span class=\'w-full h-full bg-rimba-primary text-white font-extrabold text-2xl flex items-center justify-center\'>{{ $mitra['inisial'] }}</span>'"
                                     class="w-full h-full object-cover rounded-xl">
                            </div>
                        @else
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-rimba-primary border-4 border-white text-white font-extrabold text-2xl flex items-center justify-center shadow-lg shrink-0">
                                {{ $mitra['inisial'] }}
                            </div>
                        @endif

                        <div class="min-w-0 pt-10 sm:pt-12">
                            <h1 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tracking-tight truncate">
                                {{ $mitra['nama'] }}
                            </h1>
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-600">
                                <span class="font-bold text-stone-800 tabular">{{ $mitra['total_produk'] }} Alat Aktif</span>
                                <span class="text-stone-300">•</span>
                                <a href="#ulasan-mitra" class="inline-flex items-center gap-1 font-bold text-stone-800 hover:text-rimba-primary transition tabular">
                                    <svg class="w-3.5 h-3.5 text-amber-400 fill-current shrink-0" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    @if (($mitra['total_ulasan'] ?? 0) > 0)
                                        <span>{{ number_format((float) $mitra['rating_avg'], 1) }}</span>
                                        <span class="text-stone-500 font-medium">({{ $mitra['total_ulasan'] }} ulasan)</span>
                                    @else
                                        <span class="text-stone-500 font-medium">Belum ada ulasan</span>
                                    @endif
                                </a>
                                @if ($mitra['jam_operasional'])
                                    <span class="text-stone-300">•</span>
                                    <span class="inline-flex items-center gap-1 tabular">
                                        <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                        </svg>
                                        {{ $mitra['jam_operasional'] }}
                                    </span>
                                @endif
                                @if ($mitra['tanggal_bergabung'])
                                    <span class="text-stone-300 hidden sm:inline">•</span>
                                    <span class="hidden sm:inline text-stone-500">Bergabung {{ $mitra['tanggal_bergabung'] }}</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Mitra -->
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        <!-- Pill Jarak GPS (Hanya muncul saat GPS aktif) -->
                        <div id="mitraDistancePill" class="hidden items-center gap-2 px-3.5 py-2.5 rounded-xl bg-[#FAF9F5] border border-rimba-line text-xs font-bold text-rimba-coral tabular">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <span id="mitraDistanceText"></span>
                            <a id="mitraRouteLink" href="#" target="_blank" rel="noopener"
                               class="ml-1 pl-2 border-l border-rimba-line text-rimba-primary hover:underline">
                                Rute ↗
                            </a>
                        </div>

                        <button type="button" onclick="toggleInfoModal()"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-soft hover:bg-[#DCECE3] border border-[#C9E2D2] text-rimba-primary text-xs font-bold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Info &amp; Aturan Toko</span>
                        </button>

                        @if ($mitra['wa_url'])
                            <a href="{{ $mitra['wa_url'] }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span>Chat WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>

                @if ($mitra['deskripsi'])
                    <p class="mt-4 text-xs sm:text-sm text-stone-600 leading-relaxed max-w-3xl">
                        {{ $mitra['deskripsi'] }}
                    </p>
                @endif

                @if (!$mitra['is_buka'])
                    <div class="mt-4 px-4 py-3 rounded-2xl bg-amber-50 border border-amber-200 flex items-start gap-2.5 text-xs text-amber-900">
                        <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div>
                            <p class="font-bold">Mitra sedang tutup sementara</p>
                            <p class="mt-0.5 text-amber-800">
                                {{ $mitra['catatan_tutup'] ?: 'Kamu tetap bisa melihat daftar alat dan bertanya, namun pemesanan baru dibuka kembali saat toko aktif.' }}
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Strip Ringkasan Operasional -->
                <div class="mt-5 pt-4 border-t border-rimba-lineSoft grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="px-3.5 py-2.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Syarat Jaminan</p>
                        <p class="font-bold text-stone-800 mt-0.5 truncate">{{ $mitra['syarat_jaminan'] ?: 'Identitas asli (KTP/SIM)' }}</p>
                    </div>
                    <div class="px-3.5 py-2.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Toleransi Keterlambatan</p>
                        <p class="font-bold text-stone-800 mt-0.5 tabular">{{ $mitra['toleransi_terlambat_jam'] }} jam dari jadwal kembali</p>
                    </div>
                    <div class="px-3.5 py-2.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Harga Sewa Mulai</p>
                        <p class="font-bold text-rimba-primary mt-0.5 tabular">
                            {{ $mitra['harga_mulai'] !== null ? 'Rp ' . number_format($mitra['harga_mulai'], 0, ',', '.') . ' / hari' : 'Lihat katalog di bawah' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= FILTER & DAFTAR PRODUK ================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

        <!-- Bar Filter Kategori + Sort -->
        <div class="flex flex-col gap-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="text-lg sm:text-xl font-extrabold text-stone-900 tracking-tight">Daftar Perlengkapan</h2>
                    <span id="produkCountBadge" class="px-2.5 py-0.5 rounded-full bg-rimba-soft border border-[#C9E2D2] text-rimba-primary text-xs font-extrabold tabular">
                        {{ $produkData->count() }} alat
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <label class="inline-flex items-center gap-2 px-3 h-9 rounded-xl bg-white border border-rimba-line text-xs font-semibold text-stone-700 cursor-pointer select-none shadow-sm">
                        <input type="checkbox" id="onlyInStock" onchange="renderProduks()" class="accent-rimba-primary rounded cursor-pointer">
                        <span>Stok tersedia saja</span>
                    </label>

                    <select id="sortProduk" onchange="renderProduks()"
                            class="h-9 px-3 rounded-xl bg-white border border-rimba-line text-xs font-bold text-stone-700 focus:outline-none focus:border-rimba-primary cursor-pointer shadow-sm">
                        <option value="rekomendasi">Rekomendasi</option>
                        <option value="rating_desc">Rating Tertinggi</option>
                        <option value="harga_asc">Harga Termurah</option>
                        <option value="harga_desc">Harga Tertinggi</option>
                        <option value="stok_desc">Stok Terbanyak</option>
                    </select>
                </div>
            </div>

            <!-- Pil Kategori Toko -->
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
                <button type="button" data-kat="all" onclick="setKategori('all', this)"
                        class="kat-pill px-4 py-2 rounded-full text-xs font-bold bg-rimba-primary text-white shadow-sm transition shrink-0 cursor-pointer">
                    Semua ({{ $produkData->count() }})
                </button>

                @if ($mitra['total_paket'] > 0)
                    <button type="button" data-kat="paket" onclick="setKategori('paket', this)"
                            class="kat-pill px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-700 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                        ✦ Paket Camping ({{ $mitra['total_paket'] }})
                    </button>
                @endif

                @foreach ($kategoriToko as $kat)
                    <button type="button" data-kat="{{ $kat['id'] }}" onclick="setKategori('{{ $kat['id'] }}', this)"
                            class="kat-pill px-4 py-2 rounded-full text-xs font-semibold bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line transition shrink-0 cursor-pointer">
                        {{ $kat['nama_kategori'] }} ({{ $kat['jumlah_produk'] }})
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Grid Produk -->
        <div id="produkGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5"></div>

        <!-- Empty State -->
        <div id="produkEmptyState" class="hidden text-center py-16 px-6 bg-white rounded-3xl border border-rimba-line shadow-soft">
            <div class="w-14 h-14 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
            <p id="emptyTitle" class="text-base font-extrabold text-stone-900">Alat tidak ditemukan</p>
            <p id="emptyDesc" class="text-xs text-stone-500 mt-1.5 max-w-md mx-auto">
                Coba ganti kata kunci pencarian atau tampilkan semua kategori untuk melihat perlengkapan yang tersedia di mitra ini.
            </p>
            <button type="button" id="btnResetProduk" onclick="resetProdukFilter()"
                    class="mt-5 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm transition cursor-pointer">
                Tampilkan Semua Alat
            </button>
        </div>

        <!-- ================= ULASAN PENYEWA ================= -->
        <section id="ulasan-mitra" class="mt-14 scroll-mt-28">
            @php
                $totalUlasan = (int) ($mitra['total_ulasan'] ?? 0);
                $avgToko     = (float) ($mitra['rating_avg'] ?? 0);
                $breakdown   = $ulasanBreakdown ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
            @endphp

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="text-lg sm:text-xl font-extrabold text-stone-900 tracking-tight">Ulasan Penyewa</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-extrabold tabular">
                        {{ $totalUlasan }} ulasan
                    </span>
                </div>
                <p class="text-xs text-stone-500">Pengalaman asli dari penyewa dengan pesanan selesai</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Ringkasan Skor -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-rimba-line shadow-soft p-6 space-y-5">
                    <div class="flex items-center gap-4">
                        <div class="text-center shrink-0">
                            <p class="text-4xl font-extrabold text-stone-900 tabular leading-none">
                                {{ $totalUlasan > 0 ? number_format($avgToko, 1) : '0.0' }}
                            </p>
                            <p class="text-[11px] font-bold text-stone-400 mt-1">dari 5.0</p>
                        </div>
                        <div class="space-y-1">
                            <div class="flex items-center gap-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="w-5 h-5 {{ $i <= round($avgToko) && $totalUlasan > 0 ? 'text-amber-400' : 'text-stone-200' }} fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <p class="text-xs font-semibold text-stone-600">
                                {{ $totalUlasan > 0 ? "Berdasarkan {$totalUlasan} penilaian" : 'Belum ada penilaian masuk' }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-2 pt-3 border-t border-rimba-lineSoft">
                        @for ($b = 5; $b >= 1; $b--)
                            @php
                                $cnt = (int) ($breakdown[$b] ?? 0);
                                $pct = $totalUlasan > 0 ? round(($cnt / $totalUlasan) * 100) : 0;
                            @endphp
                            <button type="button" onclick="setUlasanRating({{ $b }})"
                                    class="w-full flex items-center gap-2.5 text-xs hover:bg-[#FAF9F5] px-2 py-1 rounded-lg transition cursor-pointer">
                                <span class="w-7 font-bold text-stone-700 tabular shrink-0">{{ $b }} ★</span>
                                <div class="flex-1 h-2 rounded-full bg-stone-100 overflow-hidden">
                                    <div class="h-full rounded-full bg-amber-400" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="w-7 text-right text-stone-400 font-semibold tabular shrink-0">{{ $cnt }}</span>
                            </button>
                        @endfor
                    </div>
                </div>

                <!-- Filter & Daftar Ulasan -->
                <div class="lg:col-span-8 space-y-4">
                    @if ($totalUlasan > 0)
                        <div class="bg-white rounded-2xl border border-rimba-line shadow-sm p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                                <button type="button" data-star-filter="all" onclick="setUlasanRating('all')"
                                        class="ulasan-pill px-3 py-1.5 rounded-full text-xs font-bold bg-rimba-primary text-white shrink-0 cursor-pointer">
                                    Semua ({{ $totalUlasan }})
                                </button>
                                @for ($b = 5; $b >= 1; $b--)
                                    <button type="button" data-star-filter="{{ $b }}" onclick="setUlasanRating({{ $b }})"
                                            class="ulasan-pill px-3 py-1.5 rounded-full text-xs font-semibold bg-stone-100 text-stone-600 hover:bg-amber-50 hover:text-amber-700 shrink-0 cursor-pointer">
                                        {{ $b }} ★ ({{ (int) ($breakdown[$b] ?? 0) }})
                                    </button>
                                @endfor
                            </div>

                            <select id="filterUlasanProduk" onchange="renderUlasan()"
                                    class="h-8 px-3 rounded-xl bg-stone-50 border border-rimba-line text-xs font-bold text-stone-700 focus:outline-none focus:border-rimba-primary max-w-full sm:max-w-[200px]">
                                <option value="all">Semua Alat</option>
                                @foreach ($produkData as $pd)
                                    <option value="{{ $pd['id'] }}">{{ $pd['nama_produk'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <div id="ulasanList" class="space-y-3"></div>

                    <div id="ulasanEmpty" class="hidden bg-white rounded-3xl border border-rimba-line shadow-soft p-10 text-center">
                        <p class="text-sm font-extrabold text-stone-800">Belum ada ulasan yang cocok</p>
                        <p class="text-xs text-stone-500 mt-1">Ulasan akan muncul di sini setelah penyewa menyelesaikan transaksi dan mengirim penilaian.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ================= MODAL INFO & ATURAN TOKO ================= -->
    <div id="infoTokoModal"
         onclick="if (event.target === this) toggleInfoModal()"
         class="hidden fixed inset-0 z-50 bg-stone-950/55 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="modal-pop bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-rimba-line max-h-[85vh] flex flex-col">
            <div class="h-1.5 bg-rimba-primary w-full shrink-0"></div>
            <div class="px-6 py-4 border-b border-rimba-lineSoft flex items-center justify-between gap-3 shrink-0">
                <div>
                    <h3 class="text-base font-extrabold text-stone-900">Info &amp; Aturan Sewa</h3>
                    <p class="text-[11px] text-stone-500">{{ $mitra['nama'] }}</p>
                </div>
                <button type="button" onclick="toggleInfoModal()"
                        class="w-8 h-8 rounded-full bg-stone-100 hover:bg-stone-200 flex items-center justify-center text-stone-500 text-sm font-bold cursor-pointer">
                    ✕
                </button>
            </div>

            <div class="p-6 space-y-4 overflow-y-auto text-xs sm:text-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Jam Operasional</p>
                        <p class="font-bold text-stone-800 mt-1">{{ $mitra['jam_operasional'] ?: 'Hubungi mitra' }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Toleransi Terlambat</p>
                        <p class="font-bold text-stone-800 mt-1 tabular">{{ $mitra['toleransi_terlambat_jam'] }} jam</p>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-1">Syarat Jaminan</p>
                    <p class="text-stone-700 font-medium">{{ $mitra['syarat_jaminan'] ?: 'Menyerahkan identitas asli yang masih berlaku saat pengambilan barang.' }}</p>
                </div>

                @if ($mitra['aturan_toko'])
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-1">Aturan Sewa Mitra</p>
                        <div class="p-3.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft text-stone-700 leading-relaxed whitespace-pre-line">{{ $mitra['aturan_toko'] }}</div>
                    </div>
                @endif

                @if ($mitra['alamat'])
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-wider text-stone-400 mb-1">Alamat Pengambilan (Basecamp)</p>
                        <p class="text-stone-700 leading-relaxed">{{ $mitra['alamat'] }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ================= TOAST ================= -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-xl max-w-xs sm:max-w-sm">
        <span id="toastDot" class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        const IS_LOGGED_IN   = @json(Auth::check());
        const LOGIN_URL      = @json(route('halaman.login'));
        const ADD_CART_URL   = @json(route('keranjang.tambah'));
        const CSRF_TOKEN     = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const MITRA_IS_BUKA  = @json($mitra['is_buka']);
        const MITRA_HAS_GPS  = @json($mitra['has_coords']);
        const MITRA_LAT      = @json($mitra['lat']);
        const MITRA_LNG      = @json($mitra['lng']);
        const produks        = @json($produkData);
        const ulasanToko     = @json($ulasanToko ?? []);

        let activeKat        = 'all';
        let activeKeyword    = '';
        let activeUlasanStar = 'all';
        let toastTimer       = null;
        let searchTimer      = null;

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
            if (km < 1) return `${Math.max(50, Math.round(km * 1000))} m`;
            const rounded = Number(km.toFixed(1));
            return `${Number.isInteger(rounded) ? rounded : rounded.toFixed(1).replace('.', ',')} km`;
        }

        function showToast(msg, isWarning = false) {
            const bar  = document.getElementById('toastBar');
            const text = document.getElementById('toastText');
            const dot  = document.getElementById('toastDot');
            if (!bar || !text) return;
            text.textContent = msg;
            if (dot) dot.className = isWarning
                ? 'w-2 h-2 rounded-full bg-amber-400 shrink-0'
                : 'w-2 h-2 rounded-full bg-emerald-400 shrink-0';
            bar.classList.remove('opacity-0', 'translate-y-2');
            bar.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                bar.classList.remove('opacity-100', 'translate-y-0');
                bar.classList.add('opacity-0', 'translate-y-2');
            }, 2800);
        }

        function toggleInfoModal() {
            document.getElementById('infoTokoModal')?.classList.toggle('hidden');
        }

        function renderProduks() {
            const grid       = document.getElementById('produkGrid');
            const emptyState = document.getElementById('produkEmptyState');
            const badge      = document.getElementById('produkCountBadge');
            const onlyStock  = document.getElementById('onlyInStock')?.checked || false;
            const sortMode   = document.getElementById('sortProduk')?.value || 'rekomendasi';
            const kw         = activeKeyword.trim().toLowerCase();

            if (produks.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                if (badge) badge.textContent = '0 alat';
                document.getElementById('emptyTitle').textContent = 'Belum ada alat di katalog mitra ini';
                document.getElementById('emptyDesc').textContent = 'Mitra belum menambahkan perlengkapan aktif untuk disewa.';
                document.getElementById('btnResetProduk').classList.add('hidden');
                return;
            }

            document.getElementById('btnResetProduk').classList.remove('hidden');

            const filtered = produks.filter(item => {
                if (activeKat === 'paket' && !item.is_paket) return false;
                if (activeKat !== 'all' && activeKat !== 'paket' && String(item.kategori_id) !== String(activeKat)) return false;
                if (onlyStock && item.stok <= 0) return false;
                if (kw) {
                    const hay = `${item.nama_produk} ${item.nama_kategori} ${item.deskripsi}`.toLowerCase();
                    if (!hay.includes(kw)) return false;
                }
                return true;
            });

            filtered.sort((a, b) => {
                if (sortMode === 'harga_asc') return a.harga - b.harga;
                if (sortMode === 'harga_desc') return b.harga - a.harga;
                if (sortMode === 'stok_desc') return b.stok - a.stok;
                if (sortMode === 'rating_desc') {
                    return ((Number(b.rating_avg) || 0) - (Number(a.rating_avg) || 0))
                        || ((Number(b.rating_count) || 0) - (Number(a.rating_count) || 0));
                }
                // Rekomendasi: stok ready dulu, lalu paket, lalu terbaru
                const aReady = a.stok > 0 ? 1 : 0;
                const bReady = b.stok > 0 ? 1 : 0;
                if (bReady !== aReady) return bReady - aReady;
                if (a.is_paket !== b.is_paket) return a.is_paket ? -1 : 1;
                return b.created_ts - a.created_ts;
            });

            if (badge) badge.textContent = `${filtered.length} alat`;

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                document.getElementById('emptyTitle').textContent = 'Alat tidak ditemukan';
                document.getElementById('emptyDesc').textContent = 'Coba ganti kata kunci pencarian atau reset filter kategori.';
                return;
            }

            emptyState.classList.add('hidden');

            grid.innerHTML = filtered.map(p => {
                const namaSafe = escapeHtml(p.nama_produk);
                const katSafe  = escapeHtml(p.nama_kategori);
                const urlSafe  = escapeHtml(p.detail_url);
                const ready    = p.stok > 0;
                const canAdd   = ready && MITRA_IS_BUKA && (p.in_cart_qty < p.stok);

                const imgHtml = p.foto_url
                    ? `<img src="${escapeHtml(p.foto_url)}" alt="${namaSafe}" loading="lazy"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                       <div class="hidden w-full h-full bg-gradient-to-br from-rimba-soft to-[#DDEAE3] flex items-center justify-center text-rimba-primary/50">
                           <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                       </div>`
                    : `<div class="w-full h-full bg-gradient-to-br from-rimba-soft to-[#DDEAE3] flex items-center justify-center text-rimba-primary/50">
                           <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                       </div>`;

                const paketBadge = p.is_paket
                    ? `<span class="px-2.5 py-1 rounded-lg bg-amber-400 text-stone-950 text-[10px] font-extrabold shadow-sm">✦ Paket</span>`
                    : '';

                const stokBadge = ready
                    ? `<span class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-rimba-primary text-[10px] font-extrabold tabular shadow-sm">Stok ${p.stok}</span>`
                    : `<span class="px-2.5 py-1 rounded-lg bg-stone-900/85 text-white text-[10px] font-extrabold">Stok Habis</span>`;

                const inCartNote = p.in_cart_qty > 0
                    ? `<span class="text-[11px] font-bold text-rimba-light tabular">• ${p.in_cart_qty} di keranjang</span>`
                    : '';

                const jedaNote = p.jeda > 0
                    ? `<span class="text-[11px] text-stone-400 tabular">• Jeda ${p.jeda}h</span>`
                    : '';

                const ratingAvg   = Number(p.rating_avg) || 0;
                const ratingCount = Number(p.rating_count) || 0;
                const ratingHtml  = ratingCount > 0
                    ? `<div class="mt-2 inline-flex items-center gap-1 text-[11px] font-bold text-stone-700 tabular">
                           <svg class="w-3.5 h-3.5 text-amber-400 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                           <span>${ratingAvg.toFixed(1)}</span>
                           <span class="text-stone-400 font-medium">(${ratingCount})</span>
                       </div>`
                    : `<div class="mt-2 text-[11px] text-stone-400 font-medium">Belum ada ulasan</div>`;

                return `
                <article class="group bg-white rounded-3xl border border-rimba-line overflow-hidden shadow-soft hover:shadow-cardHover hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between ${!ready ? 'opacity-80' : ''}">
                    <div>
                        <a href="${urlSafe}" class="block relative aspect-[4/3] bg-rimba-soft overflow-hidden">
                            ${imgHtml}
                            <div class="absolute top-3 left-3 right-3 flex items-start justify-between gap-2">
                                <div class="flex flex-wrap gap-1.5">${paketBadge}</div>
                                ${stokBadge}
                            </div>
                        </a>

                        <div class="p-4">
                            <div class="flex items-center gap-1.5 flex-wrap mb-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-[#FAF9F5] border border-rimba-lineSoft text-[10px] font-bold text-stone-600">${katSafe}</span>
                                ${jedaNote}
                                ${inCartNote}
                            </div>

                            <a href="${urlSafe}" class="block">
                                <h3 class="text-sm sm:text-[15px] font-extrabold text-stone-900 group-hover:text-rimba-primary transition-colors line-clamp-2 leading-snug">
                                    ${namaSafe}
                                </h3>
                            </a>

                            ${ratingHtml}

                            ${p.deskripsi ? `<p class="mt-1.5 text-xs text-stone-500 line-clamp-2 leading-relaxed">${escapeHtml(p.deskripsi)}</p>` : ''}
                        </div>
                    </div>

                    <div class="px-4 py-3.5 bg-[#FCFBF7] border-t border-rimba-lineSoft flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-stone-400">Harga Sewa</p>
                            <p class="text-sm sm:text-[15px] font-extrabold text-stone-900 tabular truncate">
                                Rp ${formatRupiah(p.harga)} <span class="text-[11px] font-medium text-stone-500">/ hari</span>
                            </p>
                        </div>

                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="${urlSafe}"
                               class="px-3 h-9 inline-flex items-center rounded-xl bg-white hover:bg-rimba-soft border border-rimba-line text-xs font-bold text-stone-700 hover:text-rimba-primary transition">
                                Detail
                            </a>
                            <button type="button"
                                    onclick="quickAddToCart(${p.id}, this)"
                                    ${!canAdd ? 'disabled' : ''}
                                    title="${!MITRA_IS_BUKA ? 'Mitra sedang tutup' : (!ready ? 'Stok habis' : 'Tambah ke keranjang')}"
                                    class="w-9 h-9 rounded-xl flex items-center justify-center transition ${canAdd ? 'bg-rimba-coral hover:bg-rimba-coralHover text-white shadow-sm cursor-pointer' : 'bg-stone-200 text-stone-400 cursor-not-allowed'}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </article>`;
            }).join('');
        }

        function setUlasanRating(star) {
            activeUlasanStar = star;
            document.querySelectorAll('.ulasan-pill').forEach(el => {
                const match = String(el.dataset.starFilter) === String(star);
                el.classList.toggle('bg-rimba-primary', match);
                el.classList.toggle('text-white', match);
                el.classList.toggle('font-bold', match);
                el.classList.toggle('bg-stone-100', !match);
                el.classList.toggle('text-stone-600', !match);
                el.classList.toggle('font-semibold', !match);
            });
            renderUlasan();
        }

        function renderUlasan() {
            const list  = document.getElementById('ulasanList');
            const empty = document.getElementById('ulasanEmpty');
            const prod  = document.getElementById('filterUlasanProduk')?.value || 'all';
            if (!list || !empty) return;

            const filtered = ulasanToko.filter(u => {
                if (activeUlasanStar !== 'all' && Number(u.rating) !== Number(activeUlasanStar)) return false;
                if (prod !== 'all' && String(u.produk_id) !== String(prod)) return false;
                return true;
            });

            if (filtered.length === 0) {
                list.innerHTML = '';
                empty.classList.remove('hidden');
                return;
            }

            empty.classList.add('hidden');
            list.innerHTML = filtered.map(u => {
                const stars = [1, 2, 3, 4, 5].map(i =>
                    `<svg class="w-3.5 h-3.5 ${i <= u.rating ? 'text-amber-400' : 'text-stone-200'} fill-current" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>`
                ).join('');

                const avatar = u.foto_url
                    ? `<img src="${escapeHtml(u.foto_url)}" alt="${escapeHtml(u.nama_customer)}" class="w-9 h-9 rounded-full object-cover border border-rimba-line shrink-0">`
                    : `<div class="w-9 h-9 rounded-full bg-rimba-primary text-white text-xs font-extrabold flex items-center justify-center shrink-0">${escapeHtml(u.inisial)}</div>`;

                const komenHtml = u.komen
                    ? `<p class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line">${escapeHtml(u.komen)}</p>`
                    : `<p class="text-xs text-stone-400 italic">Memberikan rating tanpa komentar.</p>`;

                const balasanHtml = u.balasan_owner
                    ? `<div class="ml-4 sm:ml-10 p-3 rounded-xl bg-rimba-soft/70 border border-[#C9E2D2] text-xs">
                           <p class="font-extrabold text-rimba-primary">Balasan Mitra</p>
                           <p class="text-stone-700 mt-0.5 leading-relaxed whitespace-pre-line">${escapeHtml(u.balasan_owner)}</p>
                       </div>`
                    : '';

                return `
                <article class="bg-white rounded-2xl border border-rimba-line shadow-sm p-4 sm:p-5 space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            ${avatar}
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-extrabold text-stone-900 truncate">${escapeHtml(u.nama_customer)}</p>
                                <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                                    <span class="inline-flex items-center gap-0.5">${stars}</span>
                                    <span class="text-[11px] text-stone-400">• ${escapeHtml(u.tanggal_fmt)}</span>
                                </div>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-[#FAF9F5] border border-rimba-lineSoft text-[10px] font-bold text-stone-600 shrink-0 max-w-[140px] truncate">
                            ${escapeHtml(u.nama_produk)}
                        </span>
                    </div>
                    ${komenHtml}
                    ${balasanHtml}
                </article>`;
            }).join('');
        }

        async function quickAddToCart(produkId, btn) {
            if (!IS_LOGGED_IN) {
                showToast('Silakan masuk dulu untuk menambahkan ke keranjang', true);
                setTimeout(() => { window.location.href = LOGIN_URL; }, 750);
                return;
            }

            if (btn) btn.disabled = true;

            try {
                const res = await fetch(ADD_CART_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ produk_id: produkId, jumlah: 1 }),
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast(data.message || 'Gagal menambahkan ke keranjang', true);
                    if (data.redirect_url) {
                        setTimeout(() => { window.location.href = data.redirect_url; }, 1200);
                    }
                    return;
                }

                // Update state lokal & badge keranjang
                const target = produks.find(p => p.id === produkId);
                if (target) target.in_cart_qty = data.item_qty;

                const badge = document.getElementById('navCartBadge');
                if (badge) badge.textContent = data.cart_count;

                showToast(data.message || 'Ditambahkan ke keranjang');
                renderProduks();
            } catch (err) {
                showToast('Terjadi gangguan koneksi. Coba lagi.', true);
            } finally {
                if (btn) btn.disabled = false;
            }
        }

        function setKategori(kat, btn) {
            activeKat = kat;
            document.querySelectorAll('.kat-pill').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
                el.classList.add('bg-white', 'text-stone-600', 'font-semibold', 'border', 'border-rimba-line');
            });
            if (btn) {
                btn.classList.remove('bg-white', 'text-stone-600', 'font-semibold', 'border', 'border-rimba-line');
                btn.classList.add('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
            }
            renderProduks();
        }

        function syncSearch(val) {
            activeKeyword = val;
            const d = document.getElementById('searchProdukInput');
            const m = document.getElementById('searchProdukMobile');
            const cd = document.getElementById('clearProdukSearch');
            const cm = document.getElementById('clearProdukSearchMobile');
            if (d && d.value !== val) d.value = val;
            if (m && m.value !== val) m.value = val;
            const has = val.trim().length > 0;
            if (cd) { cd.classList.toggle('hidden', !has); cd.classList.toggle('flex', has); }
            if (cm) cm.classList.toggle('hidden', !has);
        }

        function handleSearch(val) {
            syncSearch(val);
            clearTimeout(searchTimer);
            searchTimer = setTimeout(renderProduks, 120);
        }

        function clearSearch() {
            syncSearch('');
            renderProduks();
        }

        function resetProdukFilter() {
            syncSearch('');
            const onlyStock = document.getElementById('onlyInStock');
            if (onlyStock) onlyStock.checked = false;
            const sort = document.getElementById('sortProduk');
            if (sort) sort.value = 'rekomendasi';
            setKategori('all', document.querySelector('.kat-pill[data-kat="all"]'));
        }

        // Hitung jarak GPS perangkat (hanya muncul jika GPS aktif)
        function hitungHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon / 2) ** 2;
            return Number((R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 1.35).toFixed(2));
        }

        function requestGpsDistance(fromClick = false) {
            if (!MITRA_HAS_GPS || !navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    const uLat = pos.coords.latitude;
                    const uLng = pos.coords.longitude;
                    let km = hitungHaversine(uLat, uLng, MITRA_LAT, MITRA_LNG);
                    let isExact = false;

                    const pill = document.getElementById('mitraDistancePill');
                    const text = document.getElementById('mitraDistanceText');
                    const link = document.getElementById('mitraRouteLink');

                    const updatePill = (distKm, exact) => {
                        if (text) text.textContent = `${exact ? '' : '~'}${formatJarak(distKm)} dari lokasimu`;
                        if (link) link.href = `https://www.google.com/maps/dir/?api=1&origin=${uLat},${uLng}&destination=${MITRA_LAT},${MITRA_LNG}`;
                        if (pill) { pill.classList.remove('hidden'); pill.classList.add('inline-flex'); }
                        document.querySelectorAll('.js-gps-dot').forEach(d => d.className = 'js-gps-dot w-2 h-2 rounded-full bg-emerald-400');
                        document.querySelectorAll('.js-gps-btn-label').forEach(l => l.textContent = formatJarak(distKm));
                    };

                    updatePill(km, isExact);

                    try {
                        const res = await fetch(`https://router.project-osrm.org/route/v1/driving/${uLng},${uLat};${MITRA_LNG},${MITRA_LAT}?overview=false`);
                        const data = await res.json();
                        if (data.code === 'Ok' && data.routes?.length) {
                            km = Number((data.routes[0].distance / 1000).toFixed(2));
                            updatePill(km, true);
                        }
                    } catch (e) {}

                    if (fromClick) showToast('Jarak dari lokasimu diperbarui');
                },
                () => {
                    if (fromClick) showToast('Aktifkan lokasi di perangkatmu untuk melihat jarak (km)', true);
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }

        document.getElementById('searchProdukInput')?.addEventListener('input', e => handleSearch(e.target.value));
        document.getElementById('searchProdukMobile')?.addEventListener('input', e => handleSearch(e.target.value));
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') document.getElementById('infoTokoModal')?.classList.add('hidden');
        });

        renderProduks();
        renderUlasan();
        requestGpsDistance(false);
    </script>
</body>
</html>
