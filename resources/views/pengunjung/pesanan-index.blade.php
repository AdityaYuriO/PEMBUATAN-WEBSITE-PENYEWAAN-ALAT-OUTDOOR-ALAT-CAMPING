<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya — {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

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
                        card: '0 2px 10px rgba(15, 23, 42, 0.04)',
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
<body class="bg-alpine-iceSoft/70 text-slate-900 antialiased pb-16 selection:bg-alpine-blue selection:text-white">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');

        $tabs = [
            'semua'               => ['label' => 'Semua', 'count' => $counts['semua']],
            'menunggu_pembayaran' => ['label' => 'Belum Bayar', 'count' => $counts['menunggu_pembayaran']],
            'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'count' => $counts['menunggu_konfirmasi']],
            'aktif'               => ['label' => 'Siap / Disewa', 'count' => $counts['aktif']],
            'selesai'             => ['label' => 'Selesai', 'count' => $counts['selesai']],
            'batal'               => ['label' => 'Batal / Komplain', 'count' => $counts['batal']],
        ];
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pengunjung') }}"
                       class="w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Kembali ke Beranda">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                             class="w-8 h-8 md:w-9 md:h-9 rounded-full object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0 leading-none">
                            <span class="block text-alpine-navy font-extrabold text-sm sm:text-base tracking-tight truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-semibold text-slate-400 mt-0.5">Pesanan Saya</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2.5 shrink-0">
                    @if(Auth::check())
                        <a href="{{ route('profil.datadiri', Auth::id()) }}"
                           class="inline-flex items-center gap-2 px-1.5 sm:px-3 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line transition"
                           title="Profil Saya">
                            <div class="w-7 h-7 rounded-full bg-alpine-navy text-white font-extrabold text-[11px] flex items-center justify-center overflow-hidden">
                                @if(!empty(Auth::user()->foto))
                                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                                @else
                                    <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                                @endif
                            </div>
                            <span class="hidden sm:inline text-xs font-bold text-slate-700 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                        </a>
                    @endif

                    <a href="{{ route('halaman.keranjang') }}"
                       class="relative w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Keranjang Sewa">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.85" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="absolute -top-0.5 -right-0.5 min-w-[17px] h-[17px] px-1 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold tabular flex items-center justify-center ring-2 ring-white">
                            {{ $cartCount }}
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h1 class="text-xl sm:text-3xl font-extrabold text-alpine-dark tracking-tight">Riwayat Pesanan Sewa</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pantau status pembayaran Midtrans, QR pengambilan alat, dan riwayat sewamu.</p>
            </div>
            <a href="{{ route('profil.datadiri') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy hover:text-alpine-blue transition self-start sm:self-auto shrink-0">
                ← Menu Profil
            </a>
        </div>

        <!-- Tabs Filter Status -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
            @foreach ($tabs as $key => $tab)
                @php $active = $filterStatus === $key; @endphp
                <a href="{{ route('halaman.pesanan', $key === 'semua' ? [] : ['status' => $key]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs transition shrink-0 {{ $active ? 'bg-alpine-navy text-white font-bold shadow-sm' : 'bg-white text-slate-600 hover:bg-alpine-ice hover:text-alpine-blue border border-alpine-line font-semibold' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold tabular {{ $active ? 'bg-white/20 text-white' : 'bg-alpine-iceSoft text-slate-500' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        @if ($pesanans->isEmpty())
            <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-10 sm:p-14 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center mb-3.5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <p class="text-base font-extrabold text-alpine-dark">Belum ada pesanan di kategori ini</p>
                <p class="text-xs text-slate-500 mt-1.5">Yuk cari perlengkapan outdoor di mitra rental terdekat.</p>
                <a href="{{ route('halaman.pengunjung') }}"
                   class="mt-5 inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs sm:text-sm font-bold shadow-sm transition">
                    Jelajahi Mitra Rental →
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($pesanans as $p)
                    <article class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden hover:border-blue-200 transition">
                        <div class="px-5 py-3.5 bg-alpine-iceSoft/70 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if ($p['rental_logo'])
                                    <img src="{{ $p['rental_logo'] }}" alt="{{ $p['nama_usaha'] }}" class="w-7 h-7 rounded-full object-cover border border-slate-200 shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-full bg-alpine-navy text-white font-extrabold text-[10px] flex items-center justify-center shrink-0">{{ $p['rental_inisial'] }}</span>
                                @endif
                                <span class="text-xs sm:text-sm font-extrabold text-alpine-dark truncate">{{ $p['nama_usaha'] }}</span>
                                <span class="text-slate-300 hidden sm:inline">•</span>
                                <span class="text-[11px] font-bold text-slate-500 tabular">{{ $p['kode_booking'] }}</span>
                            </div>

                            <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold {{ $p['status_meta']['badge'] }}">
                                {{ $p['status_meta']['label'] }}
                            </span>
                        </div>

                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-alpine-iceSoft border border-slate-100 shrink-0">
                                    @if ($p['item_utama_foto'])
                                        <img src="{{ $p['item_utama_foto'] }}" alt="{{ $p['item_utama'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-alpine-blue/40">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-alpine-dark truncate">{{ $p['item_utama'] }}</p>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $p['item_utama_qty'] }} unit
                                        @if ($p['item_lainnya'] > 0)
                                            <span>• +{{ $p['item_lainnya'] }} alat lainnya (total {{ $p['total_unit'] }} unit)</span>
                                        @endif
                                    </p>
                                    <p class="text-xs font-semibold text-alpine-blue mt-1.5 tabular">
                                        {{ $p['mulai'] }} – {{ $p['berakhir'] }} ({{ $p['total_hari'] }} hari)
                                    </p>
                                    @if ($p['status'] === 'menunggu_pembayaran' && $p['expired_at'])
                                        <p class="text-[11px] font-bold text-amber-700 mt-1">
                                            Selesaikan bayar sebelum {{ $p['expired_at'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100 shrink-0">
                                <div class="sm:text-right">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Bayar</p>
                                    <p class="text-base sm:text-lg font-extrabold text-alpine-dark tabular">
                                        Rp {{ number_format($p['total_bayar'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <a href="{{ $p['detail_url'] }}"
                                   class="px-4 py-2 rounded-full text-xs font-bold transition {{ $p['status'] === 'menunggu_pembayaran' ? 'bg-alpine-blue hover:bg-alpine-blueHover text-white shadow-sm' : 'bg-alpine-ice hover:bg-blue-100 text-alpine-navy' }}">
                                    {{ $p['status'] === 'menunggu_pembayaran' ? 'Bayar Sekarang →' : 'Lihat Detail' }}
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </main>
</body>
</html>
