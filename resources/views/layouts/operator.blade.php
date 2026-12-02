<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Operator Portal — RimbaRent')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS & Vite --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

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
                            cream: '#F4F3DC',
                            coral: '#DF6E50',
                            greenBtn: '#234F32',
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
        <aside class="w-64 bg-rimba-sidebar text-white flex flex-col justify-between shrink-0 hidden lg:flex select-none">
            <div class="p-6 space-y-6">
                <!-- Logo & Brand -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-lg flex items-center justify-center shadow-sm">
                        R
                    </div>
                    <div>
                        <h1 class="text-base font-extrabold tracking-tight">RimbaRent</h1>
                        <p class="text-[10px] text-emerald-300/80 font-bold uppercase tracking-wider">Operator Portal</p>
                    </div>
                </div>

                <!-- Navigasi Menu -->
                <div class="space-y-1.5 text-xs font-semibold">
                    <p class="text-[10px] font-extrabold text-emerald-400/70 uppercase tracking-wider px-3 pb-1">Operasional</p>

                    <!-- Dashboard -->
                    <a href="{{ route('halaman.operator') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('halaman.operator') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Pesanan Masuk (Dengan Badge Dinamis) -->
                    <a href="{{ route('operator.pesanan.masuk') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.pesanan.masuk*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            <span>Pesanan Masuk</span>
                        </div>
                        @if(isset($jumlahPesananBaru) && $jumlahPesananBaru > 0)
                            <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold shadow-xs">
                                {{ $jumlahPesananBaru }}
                            </span>
                        @endif
                    </a>

                    <!-- Penyewaan Aktif (Dengan Badge Dinamis) -->
                    <a href="{{ route('operator.penyewaan.aktif') }}" class="flex items-center justify-between px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.penyewaan.aktif*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Penyewaan Aktif</span>
                        </div>
                        @if(isset($jumlahPenyewaanAktif) && $jumlahPenyewaanAktif > 0)
                            <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold shadow-xs">
                                {{ $jumlahPenyewaanAktif }}
                            </span>
                        @endif
                    </a>

                    <!-- Pengembalian -->
                    <a href="{{ route('operator.pengembalian') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.pengembalian*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z"/></svg>
                        <span>Pengembalian</span>
                    </a>

                    <!-- Data Pelanggan -->
                    <a href="{{ route('operator.data.pelanggan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.data.pelanggan*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Data Pelanggan</span>
                    </a>

                    <!-- Stok & Ketersediaan -->
                    <a href="{{ route('operator.stok.ketersediaan') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.stok.ketersediaan*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <span>Stok &amp; Ketersediaan</span>
                    </a>

                    <!-- Servis & Kondisi Alat -->
                    <a href="{{ route('operator.servis.kondisi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.servis.kondisi*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Servis &amp; Kondisi Alat</span>
                    </a>

                    <!-- Riwayat Transaksi -->
                    <a href="{{ route('operator.riwayat.transaksi') }}" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition {{ Request::routeIs('operator.riwayat.transaksi*') ? 'bg-white/15 text-white font-extrabold' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Riwayat Transaksi</span>
                    </a>
                </div>
            </div>

            <!-- Tombol Keluar (Logout) -->
            <div class="p-6">
                <form action="#" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-3 rounded-xl bg-white/10 hover:bg-rose-500/20 text-rose-200 hover:text-white text-xs font-bold transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= KONTEN UTAMA KANAN ================= -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Navbar -->
            <header class="bg-white border-b border-slate-200/70 px-6 lg:px-10 h-20 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-lg lg:text-xl font-extrabold text-slate-900 tracking-tight">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <!-- Search bar & Profil -->
                <div class="flex items-center gap-4">
                    <div class="relative hidden md:block w-64">
                        <input
                            type="text"
                            id="searchOrderInput"
                            onkeyup="if(typeof @yield('search_handler') === 'function') { @yield('search_handler')(); }"
                            placeholder="@yield('search_placeholder', 'Cari sesuatu...')"
                            class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                        >
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            OP
                        </div>
                        <div class="hidden sm:block text-left leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">
                                {{ Auth::check() ? Auth::user()->name : 'Operator' }}
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Petugas Rental</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 px-6 lg:px-10 py-6 max-w-[1440px] w-full mx-auto space-y-6">
                @yield('content')
            </main>

        </div>

    </div>

    @stack('scripts')
</body>
</html>