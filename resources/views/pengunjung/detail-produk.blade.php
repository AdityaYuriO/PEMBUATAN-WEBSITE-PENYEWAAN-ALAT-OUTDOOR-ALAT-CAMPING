<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $produk['nama_produk'] }} — {{ $mitra['nama'] }} | {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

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
                        card: '0 1px 2px rgba(15, 23, 42, 0.04)',
                        cardHover: '0 12px 28px rgba(15, 23, 42, 0.08), 0 2px 6px rgba(15, 23, 42, 0.04)',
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
<body class="bg-white text-slate-900 antialiased selection:bg-alpine-blue selection:text-white pb-24 lg:pb-10">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');

        $canRent = $mitra['is_buka'] && $produk['stok'] > 0;

        $ulasanStats = $ulasanStats ?? [
            'total'          => 0,
            'rating_avg'     => 0.0,
            'dengan_komentar'=> 0,
        ];
        $ulasanBreakdown = $ulasanBreakdown ?? [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $ulasanList      = $ulasanList ?? collect();

        $mitraRatingAvg   = (float) ($mitra['rating_avg'] ?? 0);
        $mitraUlasanCount = (int) ($mitra['ulasan_count'] ?? 0);
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-white border-b border-alpine-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3">

                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ $mitra['katalog_url'] }}"
                       class="w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Kembali ke Katalog Mitra">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                             class="w-8 h-8 md:w-9 md:h-9 rounded-full object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0 leading-none">
                            <span class="block text-alpine-navy font-extrabold text-[15px] md:text-base tracking-tight truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-semibold text-slate-400 mt-0.5 truncate">{{ $mitra['nama'] }}</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-1 sm:gap-2 shrink-0">
                    @if(Auth::check())
                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="inline-flex items-center gap-2 px-1.5 sm:px-2.5 h-9 rounded-full hover:bg-alpine-iceSoft transition">
                            <div class="w-8 h-8 rounded-full bg-alpine-navy text-white font-extrabold text-[11px] flex items-center justify-center overflow-hidden ring-1 ring-slate-200">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <span class="hidden sm:inline text-xs font-bold text-slate-700 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                        </a>
                    @else
                        <a href="{{ route('halaman.login') }}"
                           class="w-9 h-9 md:w-auto md:px-3.5 rounded-full hover:bg-alpine-iceSoft text-slate-700 hover:text-alpine-blue flex items-center justify-center gap-1.5 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="hidden md:inline text-xs font-bold">Masuk</span>
                        </a>
                    @endif

                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.login') }}"
                       class="relative w-9 h-9 rounded-full hover:bg-alpine-iceSoft text-slate-700 hover:text-alpine-blue flex items-center justify-center transition"
                       title="Keranjang Sewa">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.85" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navCartBadge"
                              class="absolute top-0.5 right-0 min-w-[17px] h-[17px] px-1 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold tabular flex items-center justify-center ring-2 ring-white">
                            {{ $cartCount }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= BREADCRUMB ================= -->
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-2.5">
        <ol class="flex items-center gap-1.5 text-[11px] sm:text-xs text-slate-500 flex-wrap">
            <li><a href="{{ route('halaman.pengunjung') }}" class="hover:text-alpine-blue font-semibold">Beranda</a></li>
            <li class="text-slate-300">/</li>
            <li><a href="{{ $mitra['katalog_url'] }}" class="hover:text-alpine-blue font-semibold">{{ $mitra['nama'] }}</a></li>
            <li class="text-slate-300">/</li>
            <li class="text-alpine-dark font-bold truncate max-w-[200px] sm:max-w-md">{{ $produk['nama_produk'] }}</li>
        </ol>
    </nav>

    <!-- ================= KONTEN UTAMA DETAIL PRODUK ================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12 space-y-8 sm:space-y-10">

        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-start">

            <!-- KIRI (5 Kolom): Foto Produk + Kartu Mitra -->
            <div class="lg:col-span-5 space-y-4">
                <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
                    <div class="relative aspect-[4/3] bg-alpine-iceSoft overflow-hidden">
                        @if ($produk['foto_url'])
                            <img src="{{ $produk['foto_url'] }}"
                                 alt="{{ $produk['nama_produk'] }}"
                                 onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                                 class="w-full h-full object-cover">
                            <div class="hidden w-full h-full bg-alpine-iceSoft flex items-center justify-center text-alpine-blue/35">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/>
                                </svg>
                            </div>
                        @else
                            <div class="w-full h-full bg-alpine-iceSoft flex items-center justify-center text-alpine-blue/35">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/>
                                </svg>
                            </div>
                        @endif

                        <div class="absolute top-3 left-3 right-3 flex items-start justify-between gap-2">
                            <div class="flex flex-wrap gap-1.5">
                                @if ($produk['is_paket'])
                                    <span class="px-3 py-1 rounded-full bg-amber-400 text-slate-950 text-[11px] font-extrabold">
                                        ✦ Paket Camping
                                    </span>
                                @endif
                                <span class="px-3 py-1 rounded-full bg-white/95 border border-slate-200 text-alpine-navy text-[11px] font-bold">
                                    {{ $produk['nama_kategori'] }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kartu Ringkas Mitra Rental -->
                <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-4 sm:p-5 space-y-3.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($mitra['logo_url'])
                                <img src="{{ $mitra['logo_url'] }}" alt="Logo {{ $mitra['nama'] }}"
                                     class="w-11 h-11 rounded-full object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-11 h-11 rounded-full bg-alpine-navy text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                                    {{ $mitra['inisial'] }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <a href="{{ $mitra['katalog_url'] }}" class="font-extrabold text-sm text-alpine-dark hover:text-alpine-blue truncate">
                                        {{ $mitra['nama'] }}
                                    </a>
                                    @if ($mitra['has_lencana'])
                                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">★ Unggulan</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2 text-[11px] text-slate-500 mt-0.5 flex-wrap">
                                    <span class="font-bold {{ $mitra['is_buka'] ? 'text-emerald-600' : 'text-slate-400' }}">
                                        {{ $mitra['is_buka'] ? '● Buka' : '● Tutup' }}
                                    </span>
                                    @if ($mitraUlasanCount > 0)
                                        <span>•</span>
                                        <span class="inline-flex items-center gap-0.5 font-extrabold text-slate-700 tabular">
                                            <svg class="w-3 h-3 text-amber-400 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                            {{ number_format($mitraRatingAvg, 1) }}
                                            <span class="font-medium text-slate-400">({{ $mitraUlasanCount }})</span>
                                        </span>
                                    @endif
                                    @if ($mitra['jam_operasional'])
                                        <span>• {{ $mitra['jam_operasional'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <a href="{{ $mitra['katalog_url'] }}"
                           class="px-3.5 py-2 rounded-full bg-alpine-ice hover:bg-blue-100 text-alpine-blue text-xs font-bold shrink-0 transition">
                            Lihat Toko
                        </a>
                    </div>

                    <div id="detailDistanceRow" class="hidden items-center justify-between gap-2 px-3.5 py-2.5 rounded-2xl bg-alpine-iceSoft border border-slate-200 text-xs">
                        <span class="inline-flex items-center gap-1.5 font-bold text-alpine-blue tabular">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                            <span id="detailDistanceText"></span>
                        </span>
                        <a id="detailRouteLink" href="#" target="_blank" rel="noopener"
                           class="font-bold text-alpine-navy hover:text-alpine-blue hover:underline shrink-0">
                            Rute ↗
                        </a>
                    </div>
                </div>
            </div>

            <!-- KANAN (7 Kolom): Info Produk, Kalkulator Sewa & CTA -->
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-4 sm:p-7 space-y-5">

                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            @if ($produk['stok'] > 0)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold tabular">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tersedia {{ $produk['stok'] }} unit
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[11px] font-extrabold">
                                    Stok Habis
                                </span>
                            @endif

                            @if ($produk['jeda'] > 0)
                                <span class="px-2.5 py-0.5 rounded-full bg-alpine-iceSoft border border-alpine-line text-[11px] font-semibold text-slate-600 tabular">
                                    Jeda perawatan {{ $produk['jeda'] }} hari
                                </span>
                            @endif
                        </div>

                        <h1 class="text-xl sm:text-3xl font-extrabold text-alpine-dark tracking-tight leading-tight">
                            {{ $produk['nama_produk'] }}
                        </h1>

                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs">
                            <a href="#ulasan-produk" class="inline-flex items-center gap-1.5 hover:opacity-80 transition">
                                <span class="inline-flex items-center gap-0.5">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <svg class="w-3.5 h-3.5 {{ $ulasanStats['total'] > 0 && $s <= round($ulasanStats['rating_avg']) ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </span>
                                @if ($ulasanStats['total'] > 0)
                                    <span class="font-extrabold text-alpine-dark tabular">{{ number_format($ulasanStats['rating_avg'], 1) }}</span>
                                    <span class="text-slate-500 font-semibold underline decoration-slate-300 underline-offset-2 tabular">({{ $ulasanStats['total'] }} ulasan)</span>
                                @else
                                    <span class="text-slate-400 font-semibold">Belum ada ulasan</span>
                                @endif
                            </a>

                            <span class="text-slate-300">•</span>

                            <a href="#diskusi" class="font-semibold text-slate-500 hover:text-alpine-blue transition tabular">
                                {{ $totalDiskusi }} diskusi
                            </a>
                        </div>

                        <div class="mt-3 flex items-baseline gap-1.5">
                            <span class="text-2xl sm:text-3xl font-extrabold text-alpine-dark tabular">
                                Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                            </span>
                            <span class="text-xs sm:text-sm font-medium text-slate-500">/ hari</span>
                        </div>
                    </div>

                    <!-- Kotak Atur Jumlah & Simulasi Estimasi Sewa -->
                    <div class="p-4 rounded-2xl bg-alpine-iceSoft border border-alpine-line space-y-3.5">
                        <div class="grid grid-cols-2 gap-3 sm:gap-4">
                            <div>
                                <label class="block text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                    Jumlah Unit
                                </label>
                                <div class="inline-flex items-center bg-white border border-alpine-line rounded-full overflow-hidden">
                                    <button type="button" onclick="changeQty(-1)"
                                            class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-alpine-ice hover:text-alpine-blue font-extrabold text-base cursor-pointer">
                                        −
                                    </button>
                                    <input type="number" id="qtyInput" value="1" min="1" max="{{ max(1, $produk['stok']) }}"
                                           onchange="clampQty()"
                                           class="w-11 sm:w-14 h-9 text-center text-sm font-extrabold text-alpine-dark tabular focus:outline-none">
                                    <button type="button" onclick="changeQty(1)"
                                            class="w-9 h-9 flex items-center justify-center text-slate-600 hover:bg-alpine-ice hover:text-alpine-blue font-extrabold text-base cursor-pointer">
                                        +
                                    </button>
                                </div>
                                <p id="inCartHint" class="text-[10px] sm:text-[11px] text-alpine-blue font-semibold mt-1 {{ $produk['in_cart_qty'] > 0 ? '' : 'hidden' }}">
                                    Sudah ada <span id="inCartCountText">{{ $produk['in_cart_qty'] }}</span> di keranjang
                                </p>
                            </div>

                            <div>
                                <label for="durasiInput" class="block text-[10px] sm:text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">
                                    Simulasi Sewa
                                </label>
                                <select id="durasiInput" onchange="updateSubtotal()"
                                        class="w-full h-9 px-3.5 rounded-full bg-white border border-alpine-line text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:border-alpine-blue cursor-pointer">
                                    @for ($d = 1; $d <= 7; $d++)
                                        <option value="{{ $d }}">{{ $d }} Hari</option>
                                    @endfor
                                    <option value="10">10 Hari</option>
                                    <option value="14">14 Hari</option>
                                </select>
                                <p class="text-[10px] sm:text-[11px] text-slate-400 mt-1">Tanggal dipilih saat checkout</p>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-slate-600">
                                Subtotal (<span id="summaryCalcText">1 unit × 1 hari</span>)
                            </span>
                            <span id="subtotalText" class="text-base sm:text-xl font-extrabold text-alpine-dark tabular">
                                Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Utama (Desktop & Tablet) -->
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <button type="button"
                                id="btnAddToCart"
                                onclick="submitAddToCart()"
                                {{ !$canRent ? 'disabled' : '' }}
                                class="flex-1 h-11 px-6 rounded-full inline-flex items-center justify-center gap-2 text-sm font-bold transition {{ $canRent ? 'bg-alpine-blue hover:bg-alpine-blueHover text-white shadow-sm cursor-pointer' : 'bg-slate-200 text-slate-500 cursor-not-allowed' }}">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span id="btnAddText">
                                @if (!$mitra['is_buka'])
                                    Mitra Sedang Tutup
                                @elseif ($produk['stok'] < 1)
                                    Stok Habis
                                @else
                                    Tambah ke Keranjang
                                @endif
                            </span>
                        </button>

                        @if ($waProdukUrl)
                            <a href="{{ $waProdukUrl }}" target="_blank" rel="noopener"
                               class="h-11 px-5 rounded-full inline-flex items-center justify-center gap-2 bg-alpine-ice hover:bg-blue-100 text-alpine-navy text-xs sm:text-sm font-bold transition shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                                </svg>
                                <span>Tanya via WA</span>
                            </a>
                        @endif
                    </div>

                    <!-- Deskripsi & Ketentuan Sewa -->
                    <div class="pt-4 border-t border-slate-100 space-y-4">
                        <div>
                            <h2 class="text-sm font-extrabold text-alpine-dark mb-1.5">Deskripsi &amp; Kelengkapan Alat</h2>
                            <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $produk['deskripsi'] }}</div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                            <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Syarat Jaminan</p>
                                <p class="font-bold text-slate-800 mt-0.5">{{ $mitra['syarat_jaminan'] ?: 'Identitas asli (KTP/SIM)' }}</p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Toleransi Keterlambatan</p>
                                <p class="font-bold text-slate-800 mt-0.5 tabular">{{ $mitra['toleransi_terlambat_jam'] }} jam</p>
                            </div>
                        </div>

                        @if ($mitra['aturan_toko'])
                            <details class="group rounded-2xl bg-alpine-iceSoft p-4">
                                <summary class="list-none flex items-center justify-between cursor-pointer text-xs font-extrabold text-slate-800">
                                    <span>Baca Aturan Sewa {{ $mitra['nama'] }}</span>
                                    <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </summary>
                                <p class="mt-2.5 pt-2.5 border-t border-slate-200 text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $mitra['aturan_toko'] }}</p>
                            </details>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= ULASAN PENYEWA KHUSUS ALAT INI ================= -->
        <section id="ulasan-produk" class="bg-white rounded-3xl border border-alpine-line shadow-card p-4 sm:p-6 scroll-mt-24 space-y-5">
            <div>
                <h2 class="text-base sm:text-xl font-extrabold text-alpine-dark">
                    Ulasan Penyewa
                    <span class="ml-1.5 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[11px] font-extrabold tabular">
                        {{ $ulasanStats['total'] }}
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Penilaian asli dari penyewa yang telah menyelesaikan sewa alat ini.</p>
            </div>

            @if ($ulasanList->isEmpty())
                <div class="text-center py-8 px-4 rounded-2xl bg-alpine-iceSoft border border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-700">Belum ada ulasan untuk alat ini</p>
                    <p class="text-xs text-slate-500 mt-1">Jadilah yang pertama membagikan pengalamanmu setelah menyewa alat ini.</p>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                    <div class="lg:col-span-4 rounded-2xl bg-alpine-iceSoft p-4 space-y-3.5">
                        <div class="flex items-center gap-4">
                            <div class="text-center shrink-0">
                                <div class="text-3xl sm:text-4xl font-extrabold text-alpine-dark tabular leading-none">
                                    {{ number_format($ulasanStats['rating_avg'], 1) }}
                                </div>
                                <p class="text-[11px] font-bold text-slate-400 mt-1">dari 5.0</p>
                            </div>
                            <div class="min-w-0">
                                <div class="flex items-center gap-0.5">
                                    @for ($s = 1; $s <= 5; $s++)
                                        <svg class="w-4 h-4 {{ $s <= round($ulasanStats['rating_avg']) ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <p class="text-xs font-bold text-slate-700 mt-1 tabular">
                                    Berdasarkan {{ $ulasanStats['total'] }} ulasan
                                </p>
                            </div>
                        </div>

                        <div class="space-y-1.5 pt-3 border-t border-slate-200/80">
                            @for ($b = 5; $b >= 1; $b--)
                                @php
                                    $cnt = (int) ($ulasanBreakdown[$b] ?? 0);
                                    $pct = $ulasanStats['total'] > 0 ? round(($cnt / $ulasanStats['total']) * 100) : 0;
                                @endphp
                                <button type="button"
                                        onclick="filterUlasanProduk('star_{{ $b }}')"
                                        class="w-full flex items-center gap-2.5 px-2.5 py-1 rounded-full hover:bg-white transition text-xs cursor-pointer">
                                    <span class="w-7 text-left font-extrabold text-slate-700 tabular shrink-0">{{ $b }} ★</span>
                                    <div class="flex-1 h-2 rounded-full bg-slate-200 overflow-hidden">
                                        <div class="h-full rounded-full bg-amber-400" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="w-7 text-right font-bold text-slate-500 tabular shrink-0">{{ $cnt }}</span>
                                </button>
                            @endfor
                        </div>
                    </div>

                    <div class="lg:col-span-8 space-y-3.5">
                        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1" id="ulasanFilterBar">
                            <button type="button" data-ulasan-filter="all" onclick="filterUlasanProduk('all')"
                                    class="js-ulasan-filter px-3 py-1.5 rounded-full text-xs font-bold bg-alpine-navy text-white transition shrink-0 cursor-pointer">
                                Semua ({{ $ulasanStats['total'] }})
                            </button>
                            @if (($ulasanStats['dengan_komentar'] ?? 0) > 0)
                                <button type="button" data-ulasan-filter="comment" onclick="filterUlasanProduk('comment')"
                                        class="js-ulasan-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-alpine-iceSoft text-slate-600 hover:bg-alpine-ice border border-alpine-line transition shrink-0 cursor-pointer">
                                    Dengan Komentar ({{ $ulasanStats['dengan_komentar'] }})
                                </button>
                            @endif
                            @for ($b = 5; $b >= 1; $b--)
                                @if (($ulasanBreakdown[$b] ?? 0) > 0)
                                    <button type="button" data-ulasan-filter="star_{{ $b }}" onclick="filterUlasanProduk('star_{{ $b }}')"
                                            class="js-ulasan-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-alpine-iceSoft text-slate-600 hover:bg-alpine-ice border border-alpine-line transition shrink-0 cursor-pointer tabular">
                                        {{ $b }} ★ ({{ $ulasanBreakdown[$b] }})
                                    </button>
                                @endif
                            @endfor
                        </div>

                        <div id="ulasanProdukList" class="space-y-3">
                            @foreach ($ulasanList as $u)
                                <article class="js-ulasan-card p-4 rounded-2xl bg-alpine-iceSoft border border-slate-100 space-y-2.5"
                                         data-rating="{{ $u['rating'] }}"
                                         data-has-comment="{{ !empty($u['komen']) ? '1' : '0' }}">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            @if (!empty($u['foto']))
                                                <img src="{{ $u['foto'] }}" alt="{{ $u['nama'] }}"
                                                     class="w-8 h-8 rounded-full object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-8 h-8 rounded-full bg-alpine-navy text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                                    {{ $u['inisial'] }}
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <p class="text-xs sm:text-sm font-extrabold text-alpine-dark truncate">{{ $u['nama'] }}</p>
                                                    <span class="px-2 py-0.5 rounded-full bg-white text-alpine-blue text-[10px] font-bold">
                                                        ✓ Terverifikasi
                                                    </span>
                                                </div>
                                                <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                                    <span class="inline-flex items-center gap-0.5">
                                                        @for ($s = 1; $s <= 5; $s++)
                                                            <svg class="w-3.5 h-3.5 {{ $s <= $u['rating'] ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                            </svg>
                                                        @endfor
                                                    </span>
                                                    <span class="text-[11px] text-slate-400 font-medium" title="{{ $u['tanggal'] }}">
                                                        {{ $u['waktu'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @if (!empty($u['komen']))
                                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $u['komen'] }}</p>
                                    @else
                                        <p class="text-xs text-slate-400 italic">Penyewa memberikan penilaian bintang tanpa komentar tertulis.</p>
                                    @endif

                                    @if (!empty($u['balasan_owner']))
                                        <div class="ml-3 sm:ml-6 p-3.5 rounded-2xl bg-white border border-slate-200 space-y-1">
                                            <div class="flex items-center gap-1.5 text-[11px] font-extrabold text-alpine-blue">
                                                <span>Balasan {{ $mitra['nama'] }}</span>
                                            </div>
                                            <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $u['balasan_owner'] }}</p>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        <div id="ulasanFilterEmpty" class="hidden text-center py-8 px-4 rounded-2xl bg-alpine-iceSoft border border-dashed border-slate-200">
                            <p class="text-xs font-bold text-slate-600">Tidak ada ulasan yang cocok dengan filter ini.</p>
                            <button type="button" onclick="filterUlasanProduk('all')"
                                    class="mt-2 text-xs font-extrabold text-alpine-blue hover:underline cursor-pointer">
                                Tampilkan Semua Ulasan
                            </button>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        <!-- ================= DISKUSI & TANYA JAWAB ================= -->
        <section id="diskusi" class="bg-white rounded-3xl border border-alpine-line shadow-card p-4 sm:p-6 scroll-mt-24">
            <div class="mb-4">
                <h2 class="text-base sm:text-xl font-extrabold text-alpine-dark">
                    Diskusi &amp; Tanya Jawab
                    <span class="ml-1.5 px-2 py-0.5 rounded-full bg-alpine-ice text-alpine-blue text-[11px] font-extrabold tabular">
                        {{ $totalDiskusi }}
                    </span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ada pertanyaan soal ukuran, kondisi, atau kelengkapan alat ini? Tanyakan langsung di sini.</p>
            </div>

            @if (session('diskusi_sukses'))
                <div class="mb-4 px-4 py-2.5 rounded-2xl bg-alpine-ice text-xs font-bold text-alpine-blue">
                    ✓ {{ session('diskusi_sukses') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 px-4 py-2.5 rounded-2xl bg-red-50 border border-red-200 text-xs font-bold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (Auth::check())
                <form action="{{ route('produk.diskusi.store', $produk['id']) }}" method="POST" class="mb-6">
                    @csrf
                    <div class="rounded-2xl bg-alpine-iceSoft border border-alpine-line p-3.5 focus-within:border-alpine-blue focus-within:bg-white transition">
                        <textarea name="pesan"
                                  rows="2"
                                  required
                                  maxlength="1000"
                                  placeholder="Tulis pertanyaanmu tentang {{ $produk['nama_produk'] }}..."
                                  class="w-full bg-transparent text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none resize-none">{{ old('pesan') }}</textarea>
                        <div class="mt-2 pt-2 border-t border-slate-200/70 flex items-center justify-between gap-3">
                            <span class="text-[11px] text-slate-400 truncate">Bertanya sebagai <strong class="text-slate-600">{{ Auth::user()->name }}</strong></span>
                            <button type="submit"
                                    class="px-4 py-1.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold transition cursor-pointer shrink-0">
                                Kirim
                            </button>
                        </div>
                    </div>
                </form>
            @else
                <div class="mb-6 p-4 rounded-2xl bg-alpine-iceSoft border border-alpine-line flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <p class="text-xs sm:text-sm text-slate-600">
                        Masuk ke akunmu untuk mengajukan pertanyaan atau membalas diskusi produk ini.
                    </p>
                    <a href="{{ route('halaman.login') }}"
                       class="px-4 py-2 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold text-center shrink-0 transition">
                        Masuk Sekarang
                    </a>
                </div>
            @endif

            @if ($diskusiThreads->isEmpty())
                <div class="text-center py-8 px-4 rounded-2xl bg-alpine-iceSoft border border-dashed border-slate-200">
                    <p class="text-sm font-bold text-slate-700">Belum ada diskusi untuk alat ini</p>
                    <p class="text-xs text-slate-500 mt-1">Jadilah yang pertama bertanya mengenai kelengkapan atau cara pemakaiannya.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($diskusiThreads as $thread)
                        <div class="p-4 rounded-2xl bg-alpine-iceSoft space-y-3">
                            <div class="flex items-start gap-2.5">
                                <div class="w-8 h-8 rounded-full {{ $thread['is_owner'] ? 'bg-alpine-blue' : 'bg-alpine-navy' }} text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                    {{ $thread['inisial'] }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-xs sm:text-sm font-extrabold text-alpine-dark">{{ $thread['nama'] }}</span>
                                            @if ($thread['is_owner'])
                                                <span class="px-2 py-0.5 rounded-full bg-alpine-ice text-alpine-blue text-[10px] font-extrabold">Mitra Toko</span>
                                            @endif
                                            <span class="text-[11px] text-slate-400">{{ $thread['waktu'] }}</span>
                                        </div>

                                        <div class="flex items-center gap-3">
                                            @if (Auth::check())
                                                <button type="button" onclick="toggleReplyForm({{ $thread['id'] }})"
                                                        class="text-[11px] font-bold text-alpine-blue hover:underline cursor-pointer">
                                                    Balas
                                                </button>
                                            @endif

                                            @if ($thread['can_delete'])
                                                <form action="{{ route('produk.diskusi.destroy', $thread['id']) }}" method="POST"
                                                      onsubmit="return confirm('Hapus pertanyaan ini beserta balasannya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-[11px] font-bold text-red-500 hover:underline cursor-pointer">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="mt-1 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $thread['pesan'] }}</p>
                                </div>
                            </div>

                            @if (!empty($thread['balasan']))
                                <div class="ml-5 sm:ml-10 pl-3.5 border-l-2 border-slate-200 space-y-2.5">
                                    @foreach ($thread['balasan'] as $reply)
                                        <div class="p-3.5 rounded-2xl bg-white border border-slate-100">
                                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                                <div class="flex items-center gap-2 flex-wrap">
                                                    <span class="text-xs font-extrabold text-alpine-dark">{{ $reply['nama'] }}</span>
                                                    @if ($reply['is_owner'])
                                                        <span class="px-2 py-0.5 rounded-full bg-alpine-navy text-white text-[10px] font-extrabold">Mitra Toko</span>
                                                    @endif
                                                    <span class="text-[11px] text-slate-400">{{ $reply['waktu'] }}</span>
                                                </div>

                                                @if ($reply['can_delete'])
                                                    <form action="{{ route('produk.diskusi.destroy', $reply['id']) }}" method="POST"
                                                          onsubmit="return confirm('Hapus balasan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-[11px] font-bold text-red-500 hover:underline cursor-pointer">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                            <p class="mt-1 text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $reply['pesan'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if (Auth::check())
                                <form id="replyForm-{{ $thread['id'] }}"
                                      action="{{ route('produk.diskusi.store', $produk['id']) }}"
                                      method="POST"
                                      class="hidden ml-5 sm:ml-10 pt-1">
                                    @csrf
                                    <input type="hidden" name="induk_id" value="{{ $thread['id'] }}">
                                    <div class="flex flex-col sm:flex-row gap-2">
                                        <input type="text" name="pesan" required maxlength="1000"
                                               placeholder="Tulis balasan untuk {{ $thread['nama'] }}..."
                                               class="flex-1 h-9 px-4 rounded-full bg-white border border-alpine-line text-xs text-slate-800 focus:outline-none focus:border-alpine-blue">
                                        <button type="submit"
                                                class="px-4 h-9 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold shrink-0 cursor-pointer transition">
                                            Kirim Balasan
                                        </button>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ================= ALAT LAINNYA (2-COL MOBILE / 4-COL DESKTOP) ================= -->
        @if ($produkLainnya->isNotEmpty())
            <section class="space-y-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-base sm:text-xl font-extrabold text-alpine-dark">Alat Lainnya di {{ $mitra['nama'] }}</h2>
                    <a href="{{ $mitra['katalog_url'] }}" class="text-xs font-bold text-alpine-blue hover:underline shrink-0">
                        Lihat Semua →
                    </a>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                    @foreach ($produkLainnya as $item)
                        <a href="{{ $item['detail_url'] }}"
                           class="group bg-white rounded-3xl border border-alpine-line overflow-hidden shadow-card hover:shadow-cardHover hover:border-slate-300 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="relative aspect-square sm:aspect-[4/3] bg-alpine-iceSoft border-b border-slate-100 overflow-hidden">
                                    @if ($item['foto_url'])
                                        <img src="{{ $item['foto_url'] }}" alt="{{ $item['nama_produk'] }}" loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-alpine-blue/35">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/>
                                            </svg>
                                        </div>
                                    @endif
                                    @if ($item['is_paket'])
                                        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[9px] sm:text-[10px] font-extrabold">✦ Paket</span>
                                    @endif
                                </div>

                                <div class="p-3 sm:p-4">
                                    <span class="text-[10px] font-semibold text-slate-400">{{ $item['nama_kategori'] }}</span>
                                    <h3 class="text-xs sm:text-sm font-bold text-alpine-dark group-hover:text-alpine-blue transition-colors line-clamp-2 mt-0.5">
                                        {{ $item['nama_produk'] }}
                                    </h3>
                                </div>
                            </div>

                            <div class="px-3 pb-3 sm:px-4 sm:pb-4 flex items-center justify-between gap-2">
                                <span class="text-xs sm:text-sm font-extrabold text-alpine-dark tabular">
                                    Rp {{ number_format($item['harga'], 0, ',', '.') }}<span class="text-[10px] font-medium text-slate-400">/hr</span>
                                </span>
                                <span class="text-[10px] sm:text-[11px] font-bold {{ $item['stok'] > 0 ? 'text-alpine-blue' : 'text-slate-400' }} tabular">
                                    {{ $item['stok'] > 0 ? 'Stok ' . $item['stok'] : 'Habis' }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>

    <!-- ================= STICKY MOBILE BOTTOM BAR (SINKRON MOBILE ACTION) ================= -->
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-alpine-line px-4 py-2.5 shadow-[0_-4px_16px_rgba(15,23,42,0.06)]">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
            <div class="min-w-0">
                <p class="text-[10px] font-semibold text-slate-400 leading-none">Estimasi Sewa</p>
                <p id="mobileSubtotalText" class="text-sm font-extrabold text-alpine-dark tabular mt-0.5 truncate">
                    Rp {{ number_format($produk['harga'], 0, ',', '.') }}
                </p>
            </div>
            <button type="button"
                    id="btnAddToCartMobile"
                    onclick="submitAddToCart()"
                    {{ !$canRent ? 'disabled' : '' }}
                    class="px-5 h-10 rounded-full inline-flex items-center justify-center gap-1.5 text-xs font-bold shrink-0 transition {{ $canRent ? 'bg-alpine-blue hover:bg-alpine-blueHover text-white shadow-sm cursor-pointer' : 'bg-slate-200 text-slate-500 cursor-not-allowed' }}">
                <span id="btnAddTextMobile">
                    @if (!$mitra['is_buka'])
                        Mitra Tutup
                    @elseif ($produk['stok'] < 1)
                        Stok Habis
                    @else
                        + Tambah ke Keranjang
                    @endif
                </span>
            </button>
        </div>
    </div>

    <!-- ================= TOAST ================= -->
    <div id="toastBar"
         class="fixed bottom-16 lg:bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-full bg-alpine-navy text-white text-xs font-semibold shadow-xl max-w-xs sm:max-w-sm">
        <span id="toastDot" class="w-2 h-2 rounded-full bg-sky-400 shrink-0"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        const IS_LOGGED_IN  = @json(Auth::check());
        const LOGIN_URL     = @json(route('halaman.login'));
        const ADD_CART_URL  = @json(route('keranjang.tambah'));
        const CSRF_TOKEN    = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const PRODUK_ID     = @json($produk['id']);
        const HARGA_HARI    = @json($produk['harga']);
        const MAX_STOK      = @json($produk['stok']);
        const MITRA_HAS_GPS = @json($mitra['has_coords']);
        const MITRA_LAT     = @json($mitra['lat']);
        const MITRA_LNG     = @json($mitra['lng']);

        let toastTimer = null;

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
                : 'w-2 h-2 rounded-full bg-sky-400 shrink-0';
            bar.classList.remove('opacity-0', 'translate-y-2');
            bar.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                bar.classList.remove('opacity-100', 'translate-y-0');
                bar.classList.add('opacity-0', 'translate-y-2');
            }, 2800);
        }

        function clampQty() {
            const input = document.getElementById('qtyInput');
            if (!input) return 1;
            const max = Math.max(1, MAX_STOK);
            let val = parseInt(input.value, 10) || 1;
            val = Math.min(max, Math.max(1, val));
            input.value = val;
            updateSubtotal();
            return val;
        }

        function changeQty(delta) {
            const input = document.getElementById('qtyInput');
            if (!input) return;
            input.value = (parseInt(input.value, 10) || 1) + delta;
            clampQty();
        }

        function updateSubtotal() {
            const qty    = parseInt(document.getElementById('qtyInput')?.value, 10) || 1;
            const durasi = parseInt(document.getElementById('durasiInput')?.value, 10) || 1;
            const total  = HARGA_HARI * qty * durasi;

            const calcEl   = document.getElementById('summaryCalcText');
            const totalEl  = document.getElementById('subtotalText');
            const mobileEl = document.getElementById('mobileSubtotalText');
            if (calcEl) calcEl.textContent = `${qty} unit × ${durasi} hari`;
            if (totalEl) totalEl.textContent = `Rp ${formatRupiah(total)}`;
            if (mobileEl) mobileEl.textContent = `Rp ${formatRupiah(total)}`;
        }

        async function submitAddToCart() {
            if (!IS_LOGGED_IN) {
                showToast('Silakan masuk dulu untuk menambahkan ke keranjang', true);
                setTimeout(() => { window.location.href = LOGIN_URL; }, 750);
                return;
            }

            const qty       = clampQty();
            const btn       = document.getElementById('btnAddToCart');
            const btnMob    = document.getElementById('btnAddToCartMobile');
            const text      = document.getElementById('btnAddText');
            const textMob   = document.getElementById('btnAddTextMobile');
            if (btn) btn.disabled = true;
            if (btnMob) btnMob.disabled = true;
            if (text) text.textContent = 'Menambahkan...';
            if (textMob) textMob.textContent = 'Menambahkan...';

            try {
                const res = await fetch(ADD_CART_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ produk_id: PRODUK_ID, jumlah: qty }),
                });

                const data = await res.json();

                if (!res.ok || !data.success) {
                    showToast(data.message || 'Gagal menambahkan ke keranjang', true);
                    if (data.redirect_url) {
                        setTimeout(() => { window.location.href = data.redirect_url; }, 1200);
                    }
                    return;
                }

                const badge = document.getElementById('navCartBadge');
                if (badge) badge.textContent = data.cart_count;

                const hint = document.getElementById('inCartHint');
                const cnt  = document.getElementById('inCartCountText');
                if (hint) hint.classList.remove('hidden');
                if (cnt) cnt.textContent = data.item_qty;

                showToast(data.message || 'Berhasil ditambahkan ke keranjang');
            } catch (e) {
                showToast('Terjadi gangguan koneksi. Coba lagi.', true);
            } finally {
                if (btn) btn.disabled = false;
                if (btnMob) btnMob.disabled = false;
                if (text) text.textContent = 'Tambah ke Keranjang';
                if (textMob) textMob.textContent = '+ Tambah ke Keranjang';
            }
        }

        function toggleReplyForm(threadId) {
            const form = document.getElementById(`replyForm-${threadId}`);
            if (!form) return;
            form.classList.toggle('hidden');
            if (!form.classList.contains('hidden')) {
                form.querySelector('input[name="pesan"]')?.focus();
            }
        }

        function filterUlasanProduk(mode) {
            const cards = document.querySelectorAll('.js-ulasan-card');
            const empty = document.getElementById('ulasanFilterEmpty');
            let visible = 0;

            cards.forEach(card => {
                const rating     = Number(card.dataset.rating || 0);
                const hasComment = card.dataset.hasComment === '1';
                let show = true;

                if (mode === 'comment') {
                    show = hasComment;
                } else if (mode.startsWith('star_')) {
                    show = rating === Number(mode.replace('star_', ''));
                }

                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (empty) empty.classList.toggle('hidden', visible > 0);

            document.querySelectorAll('.js-ulasan-filter').forEach(btn => {
                const active = btn.dataset.ulasanFilter === mode;
                btn.classList.toggle('bg-alpine-navy', active);
                btn.classList.toggle('text-white', active);
                btn.classList.toggle('font-bold', active);

                btn.classList.toggle('bg-alpine-iceSoft', !active);
                btn.classList.toggle('text-slate-600', !active);
                btn.classList.toggle('font-semibold', !active);
                btn.classList.toggle('border', !active);
                btn.classList.toggle('border-alpine-line', !active);
            });
        }

        if (MITRA_HAS_GPS && navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    const uLat = pos.coords.latitude;
                    const uLng = pos.coords.longitude;
                    const R = 6371;
                    const dLat = (MITRA_LAT - uLat) * Math.PI / 180;
                    const dLon = (MITRA_LNG - uLng) * Math.PI / 180;
                    const a = Math.sin(dLat / 2) ** 2 +
                              Math.cos(uLat * Math.PI / 180) * Math.cos(MITRA_LAT * Math.PI / 180) *
                              Math.sin(dLon / 2) ** 2;
                    let km = Number((R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 1.35).toFixed(2));

                    const row  = document.getElementById('detailDistanceRow');
                    const text = document.getElementById('detailDistanceText');
                    const link = document.getElementById('detailRouteLink');

                    const showDist = (distKm, exact) => {
                        if (text) text.textContent = `${exact ? '' : '~'}${formatJarak(distKm)} dari lokasimu`;
                        if (link) link.href = `https://www.google.com/maps/dir/?api=1&origin=${uLat},${uLng}&destination=${MITRA_LAT},${MITRA_LNG}`;
                        if (row) { row.classList.remove('hidden'); row.classList.add('flex'); }
                    };

                    showDist(km, false);

                    try {
                        const res = await fetch(`https://router.project-osrm.org/route/v1/driving/${uLng},${uLat};${MITRA_LNG},${MITRA_LAT}?overview=false`);
                        const data = await res.json();
                        if (data.code === 'Ok' && data.routes?.length) {
                            showDist(Number((data.routes[0].distance / 1000).toFixed(2)), true);
                        }
                    } catch (e) {}
                },
                () => {},
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }
    </script>
</body>
</html>
