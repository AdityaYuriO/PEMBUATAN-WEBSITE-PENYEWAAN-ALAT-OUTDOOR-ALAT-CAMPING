<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RimbaRent — Customer Area')</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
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
                        },
                        // Alias kompatibilitas bila view lain memakai kelas rimba-*
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0F4FB5',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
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
<body class="bg-alpine-iceSoft text-slate-800 antialiased font-sans flex h-screen overflow-hidden selection:bg-alpine-blue selection:text-white">

    @php
        $sidebarUser     = Auth::user();
        $sidebarCustomer = $sidebarUser
            ? \Illuminate\Support\Facades\DB::table('customers')->where('user_id', $sidebarUser->id)->first()
            : null;
        $sidebarNama       = $sidebarCustomer->nama_lengkap ?? $sidebarUser->name ?? 'Nama Pengguna';
        $sidebarTel        = $sidebarCustomer->no_tel ?? $sidebarUser->no_tel ?? '-';
        $sidebarFoto       = !empty($sidebarUser->foto) ? $sidebarUser->foto : ($sidebarCustomer->foto_diri ?? null);
        $sidebarTotalSewa  = $sidebarCustomer
            ? \Illuminate\Support\Facades\DB::table('transaksis')->where('customer_id', $sidebarCustomer->id)->count()
            : 0;
        $sidebarTotalDenda = $sidebarCustomer
            ? \Illuminate\Support\Facades\DB::table('denda')
                ->join('transaksis', 'transaksis.id', '=', 'denda.transaksi_id')
                ->where('transaksis.customer_id', $sidebarCustomer->id)
                ->whereIn('denda.status', ['menunggu_pembayaran', 'sengketa'])
                ->count()
            : 0;
        $sidebarBelumUlas = $sidebarCustomer
            ? (int) \Illuminate\Support\Facades\DB::table('detail_item')
                ->join('transaksis', 'transaksis.id', '=', 'detail_item.transaksi_id')
                ->leftJoin('ulasan', function ($join) use ($sidebarCustomer) {
                    $join->on('ulasan.transaksi_id', '=', 'detail_item.transaksi_id')
                        ->on('ulasan.produk_id', '=', 'detail_item.produk_id')
                        ->where('ulasan.customer_id', '=', $sidebarCustomer->id);
                })
                ->where('transaksis.customer_id', $sidebarCustomer->id)
                ->where('transaksis.status', 'selesai')
                ->whereNull('ulasan.id')
                ->selectRaw("COUNT(DISTINCT CONCAT(detail_item.transaksi_id, '-', detail_item.produk_id)) as total")
                ->value('total')
            : 0;
    @endphp

    <!-- ================= OVERLAY SIDEBAR MOBILE ================= -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[2px] z-40 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>

    <!-- ================= SIDEBAR NAVBAR ================= -->
    <aside id="sidebar" class="w-[300px] sm:w-[316px] bg-white border-r border-alpine-line flex flex-col h-full shrink-0 shadow-sm z-50 fixed inset-y-0 left-0 rounded-r-3xl md:rounded-none transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out overflow-hidden">

        <!-- Header Profil Bergaya Alpine Navy -->
        <div class="relative bg-gradient-to-br from-[#06182F] via-alpine-navy to-alpine-blue pt-6 pb-6 px-6 text-center rounded-b-3xl shadow-sm shrink-0 overflow-hidden">
            <img src="{{ asset('images/hero-summit.jpg') }}" alt="" aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-20 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-b from-[#06182F]/50 via-alpine-navy/60 to-alpine-blue/70 pointer-events-none"></div>

            <!-- Tombol Kembali ke Beranda -->
            <a href="{{ route('halaman.pengunjung') }}"
               title="Kembali ke Beranda"
               class="absolute top-4 left-4 z-10 w-9 h-9 text-white/90 hover:text-white bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/15 rounded-full transition flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>

            <!-- Tombol Tutup Sidebar Mobile -->
            <button type="button" onclick="toggleSidebar()"
                    aria-label="Tutup menu profil"
                    class="absolute top-4 right-4 z-10 md:hidden w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Foto Profil Dinamis -->
            <div class="relative z-10 w-20 h-20 mx-auto rounded-full bg-alpine-blue border-[3px] border-white/80 flex items-center justify-center text-white font-extrabold text-2xl mb-3 shadow-lg overflow-hidden mt-3">
                @if(!empty($sidebarFoto))
                    <img src="{{ asset('storage/' . $sidebarFoto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                @else
                    <span>{{ strtoupper(substr($sidebarNama, 0, 2)) }}</span>
                @endif
            </div>

            <!-- Nama & No HP Dinamis -->
            <h2 class="relative z-10 text-base sm:text-lg font-extrabold text-white truncate px-2">{{ $sidebarNama }}</h2>
            <p class="relative z-10 text-xs text-blue-100/85 mt-0.5 tabular">{{ $sidebarTel }}</p>

            <div class="relative z-10 mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 text-[10px] font-bold text-white">
                <svg class="w-3 h-3 text-sky-300" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                e-KTP Terverifikasi
            </div>
        </div>

        <!-- Statistik Singkat -->
        <div class="grid grid-cols-2 gap-3 px-4 mt-4 shrink-0">
            <div class="bg-alpine-iceSoft border border-alpine-line rounded-2xl p-3 text-center">
                <span class="block text-xl font-extrabold text-alpine-dark tabular">{{ $sidebarTotalSewa }}</span>
                <span class="block text-[10px] text-slate-500 font-semibold mt-0.5">Total Penyewaan</span>
            </div>
            <div class="rounded-2xl p-3 text-center border {{ $sidebarTotalDenda > 0 ? 'bg-rose-50 border-rose-200' : 'bg-alpine-iceSoft border-alpine-line' }}">
                <span class="block text-xl font-extrabold tabular {{ $sidebarTotalDenda > 0 ? 'text-rose-600' : 'text-alpine-blue' }}">{{ $sidebarTotalDenda }}</span>
                <span class="block text-[10px] font-semibold mt-0.5 {{ $sidebarTotalDenda > 0 ? 'text-rose-500' : 'text-slate-500' }}">Tagihan Denda</span>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <div class="flex-1 overflow-y-auto px-4 py-5 space-y-5 no-scrollbar">
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Aktivitas Sewa</p>
                <div class="space-y-1.5">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('halaman.pesanan') ? route('halaman.pesanan') : '#' }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('riwayat*', 'halaman.pesanan', 'pesanan.*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            <span>Riwayat Pesanan</span>
                        </span>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full tabular {{ request()->routeIs('riwayat*', 'halaman.pesanan', 'pesanan.*') ? 'bg-white/20 text-white' : 'bg-alpine-ice text-slate-600' }}">{{ $sidebarTotalSewa }}</span>
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('tagihan.denda') ? route('tagihan.denda') : '#' }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('tagihan*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Tagihan &amp; Bayar Denda</span>
                        </span>
                        @if ($sidebarTotalDenda > 0)
                            <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full tabular">{{ $sidebarTotalDenda }}</span>
                        @endif
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('ulasan.index') ? route('ulasan.index') : '#' }}"
                       class="flex items-center justify-between px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('ulasan*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                            </svg>
                            <span>Beri Ulasan Alat &amp; Toko</span>
                        </span>
                        @if ($sidebarBelumUlas > 0)
                            <span class="bg-amber-400 text-slate-950 text-[10px] font-extrabold px-2 py-0.5 rounded-full tabular">{{ $sidebarBelumUlas }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pengaturan Akun</p>
                <div class="space-y-1.5">
                    <a href="{{ route('profil.datadiri') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('profil*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Data Diri &amp; e-KTP</span>
                    </a>

                    <a href="{{ route('keamanan.cus') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('keamanan*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Keamanan &amp; Kata Sandi</span>
                    </a>

                    <a href="{{ route('bantuan.cus') }}"
                       class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition text-[13px] {{ request()->routeIs('bantuan*') ? 'bg-alpine-blue text-white font-bold shadow-sm' : 'hover:bg-alpine-iceSoft text-slate-600 hover:text-alpine-navy font-semibold' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Pusat Bantuan Penyewa</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Tombol Logout -->
        <div class="p-4 border-t border-slate-100 shrink-0">
            <form action="{{ route('logout.cus') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-2.5 rounded-full bg-rose-50 border border-rose-200/80 text-rose-600 font-bold text-xs sm:text-sm hover:bg-rose-100 transition cursor-pointer">
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- ================= KONTEN HALAMAN ================= -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative w-full">

        <!-- TOP BAR KHUSUS MOBILE (SINKRON DENGAN TAMPILAN HP) -->
        <div class="md:hidden h-14 bg-white border-b border-alpine-line flex items-center justify-between px-4 shrink-0">
            <button type="button" onclick="toggleSidebar()"
                    aria-label="Buka menu profil"
                    class="w-9 h-9 -ml-1 rounded-full text-alpine-navy hover:bg-alpine-ice flex items-center justify-center transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent"
                     class="w-7 h-7 rounded-full object-cover border border-slate-200">
                <span class="font-extrabold text-alpine-navy text-sm tracking-tight">RimbaRent</span>
            </a>

            <a href="{{ route('halaman.pengunjung') }}"
               class="px-3 py-1.5 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-alpine-navy text-[11px] font-bold transition">
                Beranda
            </a>
        </div>

        <!-- PAGE HEADER DINAMIS -->
        <header class="bg-white border-b border-alpine-line px-4 py-4 sm:px-6 md:px-8 md:py-5 shrink-0 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl md:text-2xl font-extrabold text-alpine-dark tracking-tight truncate">
                    @yield('page_title', 'Dashboard')
                </h1>
                <p class="text-xs md:text-sm text-slate-500 mt-0.5 line-clamp-1">
                    @yield('page_subtitle', 'Selamat datang di RimbaRent.')
                </p>
            </div>

            <a href="{{ route('halaman.pengunjung') }}"
               class="hidden md:inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy hover:text-alpine-blue transition shrink-0">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Beranda</span>
            </a>
        </header>

        <!-- Area Scrollable untuk Konten Anak -->
        <div class="flex-1 overflow-y-auto bg-alpine-iceSoft/70">
            <div class="p-4 sm:p-6 md:p-8 max-w-6xl mx-auto">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- ================= SCRIPT ================= -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
