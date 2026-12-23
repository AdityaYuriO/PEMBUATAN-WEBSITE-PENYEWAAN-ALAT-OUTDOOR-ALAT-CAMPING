<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RimbaRent — Customer Area')</title>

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
                        rimba: {
                            dark: '#163524',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F6F4E8',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8F9FA] text-slate-800 antialiased font-sans flex h-screen overflow-hidden selection:bg-rimba-coral selection:text-white">

    <!-- ================= SIDEBAR NAVBAR ================= -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden md:hidden transition-opacity" onclick="toggleSidebar()"></div>

    <aside id="sidebar" class="w-[320px] bg-white border-r border-slate-200 flex flex-col h-full shrink-0 shadow-sm z-50 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out">

        @php
            $sidebarUser     = Auth::user();
            $sidebarCustomer = $sidebarUser
                ? \Illuminate\Support\Facades\DB::table('customers')->where('user_id', $sidebarUser->id)->first()
                : null;
            $sidebarNama       = $sidebarCustomer->nama_lengkap ?? $sidebarUser->name ?? 'Nama Pengguna';
            $sidebarTel        = $sidebarCustomer->no_tel ?? $sidebarUser->no_tel ?? '-';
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

        <!-- Header Profil & Tombol Kembali Versi Desktop/Sidebar -->
        <div class="bg-rimba-light pt-6 pb-6 px-6 text-center rounded-b-3xl shadow-sm relative shrink-0">

            <!-- ✅ Tombol Kembali di Pojok Kiri Atas Sidebar -->
            <a href="{{ route('halaman.pengunjung') }}" class="absolute top-4 left-4 text-white/80 hover:text-white bg-white/10 hover:bg-white/20 p-2 rounded-xl transition flex items-center gap-1 text-xs font-bold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>

            <button onclick="toggleSidebar()" class="absolute top-4 right-4 md:hidden text-white/70 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>

            <!-- Foto Profil Dinamis -->
            <div class="w-20 h-20 mx-auto rounded-full bg-rimba-coral border-4 border-white/20 flex items-center justify-center text-white font-extrabold text-2xl mb-3 shadow-md overflow-hidden mt-3">
                @if(!empty(Auth::user()->foto))
                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Foto Profil" class="w-full h-full object-cover">
                @else
                    <span>{{ strtoupper(substr($sidebarNama, 0, 2)) }}</span>
                @endif
            </div>

            <!-- Nama & No HP Dinamis -->
            <h2 class="text-lg font-extrabold text-white">{{ $sidebarNama }}</h2>
            <p class="text-xs text-rimba-soft mt-1">{{ $sidebarTel }}</p>

            <div class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-600/50 border border-emerald-400/30 text-[10px] font-bold text-white">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                e-KTP Terverifikasi
            </div>
        </div>

        <!-- Statistik Singkat -->
        <div class="grid grid-cols-2 gap-3 px-5 mt-6 shrink-0">
            <div class="bg-white border border-slate-200 rounded-xl p-3 text-center shadow-sm">
                <span class="block text-xl font-extrabold text-slate-800">{{ $sidebarTotalSewa }}</span>
                <span class="block text-[10px] text-slate-500 font-semibold mt-0.5">Total Penyewaan</span>
            </div>
            <div class="bg-[#FFF8F6] border border-rimba-coral/30 rounded-xl p-3 text-center shadow-sm">
                <span class="block text-xl font-extrabold text-rimba-coral">{{ $sidebarTotalDenda }}</span>
                <span class="block text-[10px] text-rimba-coral font-semibold mt-0.5">Tagihan Denda</span>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <div class="flex-1 overflow-y-auto px-4 py-6 space-y-6">
            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Aktivitas Sewa</p>
                <div class="space-y-1">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('halaman.pesanan') ? route('halaman.pesanan') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('riwayat*', 'halaman.pesanan', 'pesanan.*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        <span>Riwayat Pesanan</span>
                        <span class="bg-slate-100 text-slate-500 text-[10px] font-bold px-2 py-0.5 rounded-md">{{ $sidebarTotalSewa }}</span>
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('tagihan.denda') ? route('tagihan.denda') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('tagihan*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        <span>Tagihan &amp; Bayar Denda</span>
                        @if ($sidebarTotalDenda > 0)
                            <span class="bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $sidebarTotalDenda }}</span>
                        @endif
                    </a>

                    <a href="{{ \Illuminate\Support\Facades\Route::has('ulasan.index') ? route('ulasan.index') : '#' }}"
                       class="flex items-center justify-between px-3 py-2.5 rounded-xl transition text-sm relative overflow-hidden {{ request()->routeIs('ulasan*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        @if(request()->routeIs('ulasan*'))
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-rimba-primary"></div>
                        @endif
                        <span class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('ulasan*') ? 'bg-rimba-dark' : 'bg-slate-400' }}"></span>
                            Beri Ulasan Alat &amp; Toko
                        </span>
                        @if ($sidebarBelumUlas > 0)
                            <span class="bg-amber-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $sidebarBelumUlas }}</span>
                        @endif
                    </a>
                </div>
            </div>

            <div>
                <p class="px-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pengaturan Akun</p>
                <div class="space-y-1">
                    <a href="{{ route('profil.datadiri') }}" class="block px-3 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('profil*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        Data Diri & Dokumen e-KTP
                    </a>

                    <a href="{{ route('keamanan.cus') }}" class="block px-3 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('keamanan*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        Keamanan & Kata Sandi
                    </a>

                    <a href="{{ route('bantuan.cus') }}" class="block px-3 py-2.5 rounded-xl transition text-sm {{ request()->routeIs('bantuan*') ? 'bg-rimba-soft text-rimba-dark font-bold border border-rimba-primary/20 shadow-sm' : 'hover:bg-slate-50 text-slate-600 font-semibold' }}">
                        Pusat Bantuan Penyewa
                    </a>
                </div>
            </div>
        </div>

        <!-- Tombol Logout -->
        <div class="p-5 border-t border-slate-100 shrink-0">
            <form action="{{ route('logout.cus') }}" method="POST">
                @csrf
                <button type="submit" class="w-full py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 font-bold text-sm hover:bg-rose-100 transition">
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- ================= KONTEN HALAMAN ================= -->
    <main class="flex-1 flex flex-col h-full overflow-hidden relative w-full">

        <!-- Top Bar / Navbar Atas (Mobile & Desktop Header) -->
        {{-- <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8 shrink-0"> --}}
            {{-- <div class="flex items-center gap-3">
                <!-- Tombol Menu Sidebar (Khusus HP) -->
                <button onclick="toggleSidebar()" class="md:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>

                <!-- ✅ Tombol Kembali di Navbar Atas -->
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    <span class="hidden sm:inline">Kembali</span>
                </a>
            </div> --}}

            {{-- <span class="font-extrabold text-rimba-dark text-sm">RimbaRent</span>

            <!-- Avatar Mobile Dinamis -->
            <div class="w-8 h-8 rounded-full bg-rimba-coral text-white flex items-center justify-center font-bold text-xs overflow-hidden">
                @if(!empty(Auth::user()->foto_profil))
                    <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" alt="Foto" class="w-full h-full object-cover">
                @else
                    <span>{{ strtoupper(substr(Auth::user()->nama_lengkap ?? 'U', 0, 1)) }}</span>
                @endif
            </div>
        </header> --}}

        <!-- PAGE HEADER DINAMIS -->
        <header class="bg-white border-b border-slate-200 px-6 py-6 md:px-8 shrink-0">
            <h1 class="text-xl md:text-2xl font-extrabold text-rimba-dark tracking-tight">
                @yield('page_title', 'Dashboard')
            </h1>
            <p class="text-xs md:text-sm text-slate-500 mt-1">
                @yield('page_subtitle', 'Selamat datang di RimbaRent.')
            </p>
        </header>

        <!-- Area Scrollable untuk Konten Anak -->
        <div class="flex-1 overflow-y-auto bg-[#F8F9FA]">
            <div class="p-6 md:p-8">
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
