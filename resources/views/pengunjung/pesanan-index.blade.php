<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya — {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">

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
                            coral: '#DC765B',
                            coralHover: '#C86449',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 8px 24px rgba(20, 49, 34, 0.05)',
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
<body class="bg-rimba-cream text-stone-800 antialiased pb-16">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.png');

        $tabs = [
            'semua'               => ['label' => 'Semua', 'count' => $counts['semua']],
            'menunggu_pembayaran' => ['label' => 'Belum Bayar', 'count' => $counts['menunggu_pembayaran']],
            'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'count' => $counts['menunggu_konfirmasi']],
            'aktif'               => ['label' => 'Siap / Disewa', 'count' => $counts['aktif']],
            'selesai'             => ['label' => 'Selesai', 'count' => $counts['selesai']],
            'batal'               => ['label' => 'Batal / Komplain', 'count' => $counts['batal']],
        ];
    @endphp

    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pengunjung') }}"
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-white flex items-center justify-center transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo"
                             onerror="this.src='{{ asset('images/logo-rimbarent.png') }}'"
                             class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-white/20 bg-rimba-cream shrink-0">
                        <div class="min-w-0">
                            <span class="block text-white font-extrabold text-sm sm:text-base leading-none truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-medium text-emerald-200/80 mt-0.5">Pesanan Saya</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('halaman.keranjang') }}"
                   class="relative w-10 h-10 rounded-xl bg-white/10 hover:bg-white/15 border border-white/10 text-white flex items-center justify-center transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 min-w-[19px] h-[19px] px-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold tabular flex items-center justify-center ring-2 ring-rimba-primary">
                        {{ $cartCount }}
                    </span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-stone-900 tracking-tight">Riwayat Pesanan Sewa</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Pantau status pembayaran Midtrans, QR pengambilan alat, dan riwayat sewamu.</p>
        </div>

        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
            @foreach ($tabs as $key => $tab)
                @php $active = $filterStatus === $key; @endphp
                <a href="{{ route('halaman.pesanan', $key === 'semua' ? [] : ['status' => $key]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs transition shrink-0 {{ $active ? 'bg-rimba-primary text-white font-bold shadow-sm' : 'bg-white text-stone-600 hover:bg-rimba-soft hover:text-rimba-primary border border-rimba-line font-semibold' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] font-extrabold tabular {{ $active ? 'bg-white/20 text-white' : 'bg-[#FAF9F5] text-stone-500' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        @if ($pesanans->isEmpty())
            <div class="bg-white rounded-3xl border border-rimba-line shadow-soft p-10 sm:p-14 text-center">
                <p class="text-base font-extrabold text-stone-900">Belum ada pesanan di kategori ini</p>
                <p class="text-xs text-stone-500 mt-1.5">Yuk cari perlengkapan outdoor di mitra rental terdekat.</p>
                <a href="{{ route('halaman.pengunjung') }}"
                   class="mt-5 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition">
                    Jelajahi Mitra Rental →
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($pesanans as $p)
                    <article class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden hover:border-rimba-primary/35 transition">
                        <div class="px-5 py-3.5 bg-[#FCFBF7] border-b border-rimba-lineSoft flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                @if ($p['rental_logo'])
                                    <img src="{{ $p['rental_logo'] }}" alt="{{ $p['nama_usaha'] }}" class="w-7 h-7 rounded-lg object-cover border border-rimba-line shrink-0">
                                @else
                                    <span class="w-7 h-7 rounded-lg bg-rimba-primary text-white font-extrabold text-[10px] flex items-center justify-center shrink-0">{{ $p['rental_inisial'] }}</span>
                                @endif
                                <span class="text-xs sm:text-sm font-extrabold text-stone-900 truncate">{{ $p['nama_usaha'] }}</span>
                                <span class="text-stone-300 hidden sm:inline">•</span>
                                <span class="text-[11px] font-bold text-stone-500 tabular">{{ $p['kode_booking'] }}</span>
                            </div>

                            <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold {{ $p['status_meta']['badge'] }}">
                                {{ $p['status_meta']['label'] }}
                            </span>
                        </div>

                        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="w-16 h-16 rounded-2xl overflow-hidden bg-rimba-soft border border-rimba-lineSoft shrink-0">
                                    @if ($p['item_utama_foto'])
                                        <img src="{{ $p['item_utama_foto'] }}" alt="{{ $p['item_utama'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-rimba-primary/40">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-stone-900 truncate">{{ $p['item_utama'] }}</p>
                                    <p class="text-xs text-stone-500 mt-0.5">
                                        {{ $p['item_utama_qty'] }} unit
                                        @if ($p['item_lainnya'] > 0)
                                            <span>• +{{ $p['item_lainnya'] }} alat lainnya (total {{ $p['total_unit'] }} unit)</span>
                                        @endif
                                    </p>
                                    <p class="text-xs font-semibold text-rimba-light mt-1.5 tabular">
                                        {{ $p['mulai'] }} – {{ $p['berakhir'] }} ({{ $p['total_hari'] }} hari)
                                    </p>
                                    @if ($p['status'] === 'menunggu_pembayaran' && $p['expired_at'])
                                        <p class="text-[11px] font-bold text-amber-700 mt-1">
                                            Selesaikan bayar sebelum {{ $p['expired_at'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2 pt-3 sm:pt-0 border-t sm:border-t-0 border-rimba-lineSoft shrink-0">
                                <div class="sm:text-right">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Total Bayar</p>
                                    <p class="text-base sm:text-lg font-extrabold text-rimba-primary tabular">
                                        Rp {{ number_format($p['total_bayar'], 0, ',', '.') }}
                                    </p>
                                </div>

                                <a href="{{ $p['detail_url'] }}"
                                   class="px-4 py-2 rounded-xl text-xs font-extrabold transition {{ $p['status'] === 'menunggu_pembayaran' ? 'bg-rimba-coral hover:bg-rimba-coralHover text-white shadow-sm' : 'bg-rimba-soft hover:bg-[#DCECE3] text-rimba-primary' }}">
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
