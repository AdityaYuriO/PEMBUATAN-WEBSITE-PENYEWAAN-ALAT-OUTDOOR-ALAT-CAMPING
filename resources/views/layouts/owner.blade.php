<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $platformName = \App\Models\PengaturanSistem::getValue('nama_platform', 'RimbaRent');
        $platformInit = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', $platformName) ?: 'R', 0, 1));

        $ownerUser  = Auth::user();
        $ownerName  = $ownerUser->name ?? 'Rental Owner';
        $ownerEmail = $ownerUser->email ?? 'owner@rimbarent.id';
        $ownerInit  = strtoupper(substr($ownerName, 0, 2));

        // Counter badge dinamis (bisa dikirim dari controller / View Composer)
        $pendingTransaksi = $pendingTransaksi ?? 0;
        $pendingDenda     = $pendingDenda ?? 0;
        $totalAlat        = $totalAlat ?? 0;

        // Ambil daftar rental milik owner sekali saja jika badge ulasan/komplain belum dikirim controller
        $sidebarRentalIds = collect();
        if (
            $ownerUser
            && (!isset($pendingUlasan) || !isset($pendingKomplain))
            && \Illuminate\Support\Facades\Schema::hasTable('owners')
            && \Illuminate\Support\Facades\Schema::hasTable('rentals')
        ) {
            $sidebarOwnerId = \Illuminate\Support\Facades\DB::table('owners')
                ->where('user_id', $ownerUser->id)
                ->value('id');

            if ($sidebarOwnerId) {
                $sidebarRentalIds = \Illuminate\Support\Facades\DB::table('rentals')
                    ->where('owner_id', $sidebarOwnerId)
                    ->pluck('id');
            }
        }

        // Hitung otomatis ulasan belum dibalas jika belum dikirim dari controller
        if (!isset($pendingUlasan)) {
            $pendingUlasan = 0;
            if ($sidebarRentalIds->isNotEmpty() && \Illuminate\Support\Facades\Schema::hasTable('ulasan')) {
                $pendingUlasan = \Illuminate\Support\Facades\DB::table('ulasan')
                    ->whereIn('rental_id', $sidebarRentalIds)
                    ->where(function ($q) {
                        $q->whereNull('balasan_owner')
                          ->orWhereRaw("TRIM(balasan_owner) = ''");
                    })
                    ->count();
            }
        }

        // Hitung otomatis komplain aktif + diskusi belum dibalas jika belum dikirim dari controller
        if (!isset($pendingKomplain)) {
            $pendingKomplain = 0;
            if ($sidebarRentalIds->isNotEmpty()) {
                if (
                    \Illuminate\Support\Facades\Schema::hasTable('komplains')
                    && \Illuminate\Support\Facades\Schema::hasColumn('komplains', 'rental_id')
                ) {
                    $pendingKomplain += \Illuminate\Support\Facades\DB::table('komplains')
                        ->whereIn('rental_id', $sidebarRentalIds)
                        ->whereIn('status', ['baru', 'proses'])
                        ->count();
                }

                if (
                    \Illuminate\Support\Facades\Schema::hasTable('produk_diskusi')
                    && \Illuminate\Support\Facades\Schema::hasTable('produks')
                ) {
                    $rootDiskusiIds = \Illuminate\Support\Facades\DB::table('produk_diskusi')
                        ->join('produks', 'produks.id', '=', 'produk_diskusi.produk_id')
                        ->whereIn('produks.rental_id', $sidebarRentalIds)
                        ->whereNull('produk_diskusi.induk_id')
                        ->pluck('produk_diskusi.id');

                    if ($rootDiskusiIds->isNotEmpty()) {
                        $repliedCount = \Illuminate\Support\Facades\DB::table('produk_diskusi')
                            ->whereIn('induk_id', $rootDiskusiIds)
                            ->where('user_id', $ownerUser->id)
                            ->distinct()
                            ->count('induk_id');

                        $pendingKomplain += max(0, $rootDiskusiIds->count() - $repliedCount);
                    }
                }
            }
        }

        $totalNotif = $pendingTransaksi + $pendingDenda + $pendingKomplain + $pendingUlasan;

        $activeClass   = 'bg-white/15 text-white font-semibold shadow-sm';
        $inactiveClass = 'text-emerald-100/75 hover:bg-white/10 hover:text-white';

        $logoutAction = Route::has('logout')
            ? route('logout')
            : (Route::has('logout.cus') ? route('logout.cus') : '#');
    @endphp
    <title>@yield('title', 'Dashboard Owner') — {{ $platformName }}</title>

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
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .rimba-scroll::-webkit-scrollbar { width: 5px; }
        .rimba-scroll::-webkit-scrollbar-track { background: transparent; }
        .rimba-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.16);
            border-radius: 9999px;
        }
        .rimba-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.28);
        }
    </style>

    @stack('styles')
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    <!-- ================= MOBILE TOP BAR (< lg) ================= -->
    <header class="lg:hidden sticky top-0 z-30 w-full bg-rimba-primary text-white shadow-md">
        <div class="flex items-center justify-between px-4 h-16">
            <div class="flex items-center gap-3">
                <button type="button"
                        id="openOwnerSidebarBtn"
                        aria-label="Buka menu navigasi"
                        aria-controls="ownerSidebar"
                        aria-expanded="false"
                        class="relative p-2 -ml-2 rounded-xl hover:bg-white/10 active:bg-white/15 transition cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    @if ($totalNotif > 0)
                        <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-rimba-coral ring-2 ring-rimba-primary"></span>
                    @endif
                </button>

                <a href="{{ Route::has('halaman.owner') ? route('halaman.owner') : '#' }}" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rimba-coral flex items-center justify-center font-extrabold text-sm shadow-sm">
                        {{ $platformInit }}
                    </div>
                    <div class="leading-tight">
                        <span class="block font-extrabold text-sm tracking-tight">{{ $platformName }}</span>
                        <span class="block text-[9px] font-semibold text-emerald-200/75 tracking-widest uppercase">Owner Portal</span>
                    </div>
                </a>
            </div>

            <a href="{{ Route::has('owner.profil') ? route('owner.profil') : '#' }}"
               title="{{ $ownerName }}"
               class="w-8 h-8 rounded-full bg-white/15 border border-white/20 flex items-center justify-center text-[11px] font-extrabold">
                {{ $ownerInit }}
            </a>
        </div>
    </header>

    <!-- ================= BACKDROP OVERLAY (MOBILE) ================= -->
    <div id="ownerSidebarBackdrop"
         class="fixed inset-0 z-40 bg-slate-900/55 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

    <!-- ================= SIDEBAR OWNER PORTAL ================= -->
    <aside id="ownerSidebar"
           aria-label="Navigasi Owner Portal"
           class="fixed inset-y-0 left-0 z-50 w-72 sm:w-64 bg-rimba-primary text-white flex flex-col h-screen shrink-0 select-none
                  transform -translate-x-full transition-transform duration-300 ease-out
                  lg:sticky lg:top-0 lg:translate-x-0 lg:z-20 shadow-2xl lg:shadow-none">

        <!-- Brand Header -->
        <div class="px-5 h-20 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ Route::has('halaman.owner') ? route('halaman.owner') : '#' }}" class="flex items-center gap-3 group min-w-0">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-lg flex items-center justify-center shadow-sm shrink-0 group-hover:scale-105 transition">
                    {{ $platformInit }}
                </div>
                <div class="min-w-0 leading-tight">
                    <span class="block font-extrabold text-base tracking-tight text-white truncate">{{ $platformName }}</span>
                    <span class="block text-[9px] font-semibold text-emerald-200/75 tracking-widest uppercase mt-1">Owner Portal</span>
                </div>
            </a>

            <button type="button"
                    id="closeOwnerSidebarBtn"
                    aria-label="Tutup menu navigasi"
                    class="lg:hidden p-1.5 rounded-lg text-emerald-100/80 hover:text-white hover:bg-white/10 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Scrollable Navigation -->
        <nav class="rimba-scroll flex-1 min-h-0 overflow-y-auto px-3.5 py-4 space-y-5 text-[13px] font-medium">

            <!-- GRUP 1: UTAMA -->
            <div>
                <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Utama</p>
                <div class="space-y-1">
                    @php $isDashboard = request()->routeIs('halaman.owner'); @endphp
                    <a href="{{ Route::has('halaman.owner') ? route('halaman.owner') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isDashboard ? $activeClass : $inactiveClass }}">
                        @if($isDashboard) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboard ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                        <span class="truncate">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- GRUP 2: OPERASIONAL RENTAL -->
            <div>
                <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Operasional Rental</p>
                <div class="space-y-1">
                    <!-- Transaksi / Sewa -->
                    @php $isTransaksi = request()->routeIs('owner.transaksi*'); @endphp
                    <a href="{{ Route::has('owner.transaksi') ? route('owner.transaksi') : '#' }}"
                       class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isTransaksi ? $activeClass : $inactiveClass }}">
                        @if($isTransaksi) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $isTransaksi ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                            </svg>
                            <span class="truncate">Transaksi / Sewa</span>
                        </span>
                        @if ($pendingTransaksi > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-coral text-white shrink-0">{{ $pendingTransaksi > 99 ? '99+' : $pendingTransaksi }}</span>
                        @endif
                    </a>

                    <!-- Ambil & Kembali (Check-out / Check-in) -->
                    @php $isSerahTerima = request()->routeIs('owner.serah-terima*'); @endphp
                    <a href="{{ Route::has('owner.serah-terima') ? route('owner.serah-terima') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isSerahTerima ? $activeClass : $inactiveClass }}">
                        @if($isSerahTerima) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isSerahTerima ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 14.625h2.25v2.25H13.5v-2.25zm4.5 0h2.25v2.25H18v-2.25zm-4.5 4.5h2.25v2.25H13.5v-2.25zm4.5 0h2.25v2.25H18v-2.25z" />
                        </svg>
                        <span class="truncate">Ambil & Kembali</span>
                    </a>

                    <!-- Tagihan Denda -->
                    @php $isDenda = request()->routeIs('owner.denda*'); @endphp
                    <a href="{{ Route::has('owner.denda') ? route('owner.denda') : '#' }}"
                       class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isDenda ? $activeClass : $inactiveClass }}">
                        @if($isDenda) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $isDenda ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="truncate">Tagihan Denda</span>
                        </span>
                        @if ($pendingDenda > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-coral text-white shrink-0">{{ $pendingDenda > 99 ? '99+' : $pendingDenda }}</span>
                        @endif
                    </a>

                    <!-- Kelola Alat -->
                    @php $isAlat = request()->routeIs('owner.operator'); @endphp
                    <a href="{{ Route::has('owner.operator') ? route('owner.operator') : '#' }}"
                       class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isAlat ? $activeClass : $inactiveClass }}">
                        @if($isAlat) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $isAlat ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                            </svg>
                            <span class="truncate">Kelola Alat</span>
                        </span>
                        @if ($totalAlat > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-white/20 text-white shrink-0">{{ $totalAlat > 99 ? '99+' : $totalAlat }}</span>
                        @endif
                    </a>
                    <!-- Ulasan & Rating -->
                    @php $isUlasan = request()->routeIs('owner.ulasan*'); @endphp
                    <a href="{{ Route::has('owner.ulasan') ? route('owner.ulasan') : '#' }}"
                       class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isUlasan ? $activeClass : $inactiveClass }}">
                        @if($isUlasan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $isUlasan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                            </svg>
                            <span class="truncate">Ulasan & Rating</span>
                        </span>
                        @if ($pendingUlasan > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-coral text-white shrink-0">{{ $pendingUlasan > 99 ? '99+' : $pendingUlasan }}</span>
                        @endif
                    </a>

                    <!-- Komplain & Diskusi -->
                    @php $isKomplain = request()->routeIs('owner.komplain*', 'owner.diskusi*'); @endphp
                    <a href="{{ Route::has('owner.komplain') ? route('owner.komplain') : '#' }}"
                       class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isKomplain ? $activeClass : $inactiveClass }}">
                        @if($isKomplain) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <span class="flex items-center gap-3 min-w-0">
                            <svg class="w-[18px] h-[18px] shrink-0 {{ $isKomplain ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                            </svg>
                            <span class="truncate">Komplain & Diskusi</span>
                        </span>
                        @if ($pendingKomplain > 0)
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-coral text-white shrink-0">{{ $pendingKomplain > 99 ? '99+' : $pendingKomplain }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <!-- GRUP 3: KEUANGAN & LANGGANAN (KHUSUS OWNER) -->
            <div>
                <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Keuangan & Langganan</p>
                <div class="space-y-1">
                    <!-- Laporan Keuangan -->
                    @php $isLaporan = request()->routeIs('owner.laporan*'); @endphp
                    <a href="{{ Route::has('owner.laporan') ? route('owner.laporan') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isLaporan ? $activeClass : $inactiveClass }}">
                        @if($isLaporan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isLaporan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        <span class="truncate">Laporan Keuangan</span>
                    </a>

                    <!-- Penarikan Dana (Withdraw) -->
                    @php $isPenarikan = request()->routeIs('owner.penarikan*'); @endphp
                    <a href="{{ Route::has('owner.penarikan') ? route('owner.penarikan') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPenarikan ? $activeClass : $inactiveClass }}">
                        @if($isPenarikan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isPenarikan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                        <span class="truncate">Penarikan Dana</span>
                    </a>

                    <!-- Paket & Langganan -->
                    @php $isLangganan = request()->routeIs('owner.langganan.*'); @endphp
                    <a href="{{ Route::has('owner.langganan.index') ? route('owner.langganan.index') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isLangganan ? $activeClass : $inactiveClass }}">
                        @if($isLangganan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isLangganan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                        </svg>
                        <span class="truncate">Paket & Langganan</span>
                    </a>
                </div>
            </div>

            <!-- GRUP 4: MANAJEMEN TOKO (KHUSUS OWNER) -->
            <div>
                <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Manajemen Toko</p>
                <div class="space-y-1">
                    <!-- Kelola Operator -->
                    @php $isOperator = request()->routeIs('owner.operator*'); @endphp
                    <a href="{{ Route::has('owner.operator') ? route('owner.operator') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isOperator ? $activeClass : $inactiveClass }}">
                        @if($isOperator) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isOperator ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                        </svg>
                        <span class="truncate">Kelola Operator</span>
                    </a>

                    <!-- Pengaturan Toko -->
                    @php $isPengaturan = request()->routeIs('owner.pengaturan*'); @endphp
                    <a href="{{ Route::has('owner.pengaturan') ? route('owner.pengaturan') : '#' }}"
                       class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPengaturan ? $activeClass : $inactiveClass }}">
                        @if($isPengaturan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isPengaturan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span class="truncate">Pengaturan Toko</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Footer: Mini Profile & Tombol Logout -->
        <div class="p-3.5 border-t border-white/10 shrink-0 space-y-2.5 bg-rimba-primary">
            <a href="{{ Route::has('owner.profil') ? route('owner.profil') : '#' }}"
               class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 transition">
                <div class="w-8 h-8 rounded-full bg-rimba-coral/90 flex items-center justify-center text-xs font-extrabold text-white shrink-0">
                    {{ $ownerInit }}
                </div>
                <div class="min-w-0 leading-tight">
                    <p class="text-xs font-bold text-white truncate">{{ $ownerName }}</p>
                    <p class="text-[10px] text-emerald-200/70 truncate">{{ $ownerEmail }}</p>
                </div>
            </a>

            <button type="button" onclick="bukaModalLogoutSidebar()"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-rimba-coral/90 text-xs font-bold text-emerald-50 hover:text-white transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar (Logout)</span>
            </button>
        </div>
    </aside>

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header (Desktop & Tablet) -->
        <header class="hidden lg:flex bg-white border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">
                    @yield('header-title', 'Dashboard Owner Rental Alat')
                </h1>
            </div>

            <div class="flex items-center gap-3.5 shrink-0">
                @if (Route::has('owner.langganan.index'))
                    <a href="{{ route('owner.langganan.index') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-bold transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        <span>Langganan</span>
                    </a>
                @endif

                <button type="button" title="Notifikasi"
                        class="relative w-9 h-9 rounded-full bg-amber-50 border border-amber-100 hover:bg-amber-100/70 flex items-center justify-center text-amber-500 transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    @if ($totalNotif > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rimba-coral ring-2 ring-white"></span>
                    @endif
                </button>

                <a href="{{ Route::has('owner.profil') ? route('owner.profil') : '#' }}"
                   class="flex items-center gap-3 px-2.5 py-1.5 rounded-2xl hover:bg-slate-50 transition group">
                    <div class="text-right leading-tight">
                        <p class="text-xs font-extrabold text-slate-900 group-hover:text-rimba-primary transition">{{ $ownerName }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Owner Portal</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-rimba-primary group-hover:bg-rimba-dark text-white font-extrabold text-xs flex items-center justify-center shadow-2xs transition">
                        {{ $ownerInit }}
                    </div>
                </a>
            </div>
        </header>

        <!-- Konten Utama Halaman -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1400px] w-full mx-auto">
            @yield('content')
        </main>
    </div>

    <!-- ================= MODAL POP-UP KONFIRMASI KELUAR AKUN ================= -->
    <div id="modalKeluarAkunSidebar" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <button type="button" onclick="tutupModalLogoutSidebar()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <div class="px-8 pt-9 pb-8 text-center">
                <div class="w-16 h-16 rounded-full bg-orange-50/70 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-orange-100/80 text-rimba-coral flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Keluar dari Akun?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">Anda akan keluar dari Owner Portal {{ $platformName }}:</p>

                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 px-4 py-3 flex items-center justify-between gap-3 text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ $ownerInit }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">{{ $ownerName }}</p>
                            <p class="text-[11px] text-slate-400 font-medium truncate">{{ $ownerEmail }}</p>
                        </div>
                    </div>

                    <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold shrink-0">
                        Owner
                    </span>
                </div>

                <p class="text-[11px] text-slate-400 font-medium mt-4">
                    Pastikan perubahan data toko atau transaksi sudah tersimpan.
                </p>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button type="button" onclick="tutupModalLogoutSidebar()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#EAE6D3] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form action="{{ $logoutAction }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= SCRIPT RESPONSIF SIDEBAR & MODAL ================= -->
    <script>
        const modalLogoutSidebar = document.getElementById('modalKeluarAkunSidebar');

        function bukaModalLogoutSidebar() {
            modalLogoutSidebar.classList.remove('hidden');
            modalLogoutSidebar.classList.add('flex');
        }

        function tutupModalLogoutSidebar() {
            modalLogoutSidebar.classList.add('hidden');
            modalLogoutSidebar.classList.remove('flex');
        }

        modalLogoutSidebar.addEventListener('click', function (e) {
            if (e.target === modalLogoutSidebar) tutupModalLogoutSidebar();
        });

        (function () {
            const sidebar  = document.getElementById('ownerSidebar');
            const backdrop = document.getElementById('ownerSidebarBackdrop');
            const openBtn  = document.getElementById('openOwnerSidebarBtn');
            const closeBtn = document.getElementById('closeOwnerSidebarBtn');

            if (!sidebar || !backdrop || !openBtn) return;

            const openSidebar = () => {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('opacity-0', 'pointer-events-none');
                openBtn.setAttribute('aria-expanded', 'true');
                document.body.classList.add('overflow-hidden');
            };

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('opacity-0', 'pointer-events-none');
                openBtn.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            };

            openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    if (!sidebar.classList.contains('-translate-x-full')) closeSidebar();
                    if (!modalLogoutSidebar.classList.contains('hidden')) tutupModalLogoutSidebar();
                }
            });

            window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => {
                if (e.matches) closeSidebar();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
