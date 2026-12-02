<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Operator Portal') — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Laravel Vite Tailwind CSS --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{-- Tailwind CSS Configuration --}}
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
                            sidebar: '#1D442B',
                            sidebarActive: '#386346',
                            cream: '#F4F3DC',
                            coral: '#DF6E50',
                            coralHover: '#CC5E41',
                            greenBtn: '#265335',
                            greenText: '#1F5C35',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased selection:bg-rimba-coral selection:text-white">

    <div class="min-h-screen flex">

        <!-- ================= SIDEBAR KIRI ================= -->
        <aside class="w-64 bg-rimba-sidebar text-white flex flex-col justify-between shrink-0 select-none">
            <div>
                <!-- Brand Header -->
                <div class="px-6 pt-7 pb-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">
                        R
                    </div>
                    <div>
                        <span class="block text-base font-extrabold tracking-tight leading-none text-white">RimbaRent</span>
                        <span class="block text-[10px] font-semibold tracking-wider text-emerald-200/70 uppercase mt-1">OPERATOR PORTAL</span>
                    </div>
                </div>

                <!-- Label Kategori Menu -->
                <div class="px-6 mt-2 mb-2.5">
                    <p class="text-[10px] font-bold tracking-widest text-emerald-200/50 uppercase">OPERASIONAL</p>
                </div>

                <!-- Navigasi Sidebar -->
                <nav class="px-3.5 space-y-1 text-[13px]">
                    {{-- Dashboard --}}
                    <a href="{{ route('halaman.operator') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('halaman.operator') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('halaman.operator'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Dashboard</span>
                    </a>

                    {{-- Pesanan Masuk --}}
                    <a href="{{ route('operator.pesanan.masuk') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.pesanan.masuk') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        <span class="flex items-center gap-3">
                            @if (request()->routeIs('operator.pesanan.masuk'))
                                <span class="w-2 h-2 rounded-full bg-white"></span>
                            @endif
                            <span>Pesanan Masuk</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold leading-none">8</span>
                    </a>

                    {{-- Penyewaan Aktif --}}
                    <a href="{{ route('operator.penyewaan.aktif') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.penyewaan.aktif') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        <span class="flex items-center gap-3">
                            @if (request()->routeIs('operator.penyewaan.aktif'))
                                <span class="w-2 h-2 rounded-full bg-white"></span>
                            @endif
                            <span>Penyewaan Aktif</span>
                        </span>
                        <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold leading-none">12</span>
                    </a>

                    {{-- Pengembalian --}}
                    <a href="{{ route('operator.pengembalian') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.pengembalian') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('operator.pengembalian'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Pengembalian</span>
                    </a>

                    {{-- Data Pelanggan --}}
                    <a href="{{ route('operator.data.pelanggan') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.data.pelanggan') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('operator.data.pelanggan'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Data Pelanggan</span>
                    </a>

                    {{-- Stok & Ketersediaan --}}
                    <a href="{{ route('operator.stok.ketersediaan') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.stok.ketersediaan') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('operator.stok.ketersediaan'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Stok &amp; Ketersediaan</span>
                    </a>

                    {{-- Servis & Kondisi Alat --}}
                    <a href="{{ route('operator.servis.kondisi') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.servis.kondisi') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('operator.servis.kondisi'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Servis &amp; Kondisi Alat</span>
                    </a>

                    {{-- Riwayat Transaksi --}}
                    <a href="{{ route('operator.riwayat.transaksi') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('operator.riwayat.transaksi') ? 'bg-rimba-sidebarActive text-white font-bold shadow-xs' : 'text-emerald-100/85 hover:bg-white/10 font-medium' }}">
                        @if (request()->routeIs('operator.riwayat.transaksi'))
                            <span class="w-2 h-2 rounded-full bg-white"></span>
                        @endif
                        <span>Riwayat Transaksi</span>
                    </a>
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar -->
            <div class="px-4 pb-6 pt-8">
                @hasSection('sidebar_footer_divider')
                    <div class="border-t border-white/10 mb-5 mx-2"></div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-rimba-coral text-xs font-bold transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>

                @hasSection('sidebar_version')
                    <p class="mt-4 px-2 text-[11px] text-emerald-200/45 font-medium">
                        RimbaRent Platform v2.4.0
                    </p>
                @endif
            </div>
        </aside>

        <!-- ================= KONTEN UTAMA KANAN ================= -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Navbar Putih -->
            <header class="bg-white border-b border-slate-200/70 px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight truncate">
                        @yield('page_title', 'Dashboard Petugas Operator')
                    </h1>
                    <p class="text-xs text-slate-400 mt-0.5 truncate">
                        @yield('page_subtitle', 'Kelola pesanan, penyewaan, dan pengembalian alat')
                    </p>
                </div>

                <div class="flex items-center gap-3.5 shrink-0">
                    <!-- Search Input -->
                    <div class="relative hidden sm:block w-56 md:w-64">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            id="searchOrderInput"
                            onkeyup="@yield('search_handler', 'filterOrders()')"
                            placeholder="@yield('search_placeholder', 'Cari pesanan...')"
                            class="w-full h-9 pl-9 pr-3.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                        >
                    </div>

                    <!-- Tombol Notifikasi -->
                    <button type="button" class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200/80 flex items-center justify-center text-amber-500 transition cursor-pointer" title="Notifikasi">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                    </button>

                    <!-- Profil Operator -->
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            OP
                        </div>
                        <div class="hidden md:block text-left leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">
                                {{ Auth::check() ? Auth::user()->name : 'Operator' }}
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Petugas Rental</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Body Konten Dinamis -->
            <main class="flex-1 px-6 lg:px-8 py-6 space-y-6">
                @yield('content')
            </main>

        </div>
    </div>

    @stack('scripts')
</body>
</html>