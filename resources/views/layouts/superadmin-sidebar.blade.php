@php
    $pendingVerifikasi = $pendingVerifikasi ?? 0;
    $pendingKomplain   = $pendingKomplain ?? 0;
    $pendingPenarikan  = $pendingPenarikan ?? 0;
    $totalPending      = $pendingVerifikasi + $pendingKomplain + $pendingPenarikan;

    $adminName  = auth()->user()->name ?? 'Super Admin';
    $adminEmail = auth()->user()->email ?? 'admin@rimbarent.id';
    $adminInit  = strtoupper(substr($adminName, 0, 1));

    $activeClass   = 'bg-white/15 text-white font-semibold shadow-sm';
    $inactiveClass = 'text-emerald-100/75 hover:bg-white/10 hover:text-white';
@endphp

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

<!-- ================= MOBILE TOP BAR (< lg) ================= -->
<header class="lg:hidden sticky top-0 z-30 w-full bg-rimba-primary text-white shadow-md">
    <div class="flex items-center justify-between px-4 h-16">
        <div class="flex items-center gap-3">
            <!-- Tombol Buka Drawer -->
            <button type="button"
                    id="openSidebarBtn"
                    aria-label="Buka menu navigasi"
                    aria-controls="superadminSidebar"
                    aria-expanded="false"
                    class="relative p-2 -ml-2 rounded-xl hover:bg-white/10 active:bg-white/15 transition cursor-pointer">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                @if ($totalPending > 0)
                    <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-rimba-coral ring-2 ring-rimba-primary"></span>
                @endif
            </button>

            <!-- Brand Mini -->
            <a href="{{ route('halaman.super.admin') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rimba-coral flex items-center justify-center font-extrabold text-sm shadow-sm">
                    R
                </div>
                <div class="leading-tight">
                    <span class="block font-extrabold text-sm tracking-tight">RimbaRent</span>
                    <span class="block text-[9px] font-semibold text-emerald-200/75 tracking-widest uppercase">Super Admin</span>
                </div>
            </a>
        </div>

        <!-- Avatar Mini -->
        <div class="w-8 h-8 rounded-full bg-white/15 border border-white/20 flex items-center justify-center text-xs font-bold"
             title="{{ $adminName }}">
            {{ $adminInit }}
        </div>
    </div>
</header>

<!-- ================= BACKDROP OVERLAY (MOBILE) ================= -->
<div id="sidebarBackdrop"
     class="fixed inset-0 z-40 bg-slate-900/55 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

<!-- ================= SIDEBAR SUPER ADMIN ================= -->
<aside id="superadminSidebar"
       aria-label="Navigasi Super Admin"
       class="fixed inset-y-0 left-0 z-50 w-72 sm:w-64 bg-rimba-primary text-white flex flex-col h-screen shrink-0 select-none
              transform -translate-x-full transition-transform duration-300 ease-out
              lg:sticky lg:top-0 lg:translate-x-0 lg:z-20 shadow-2xl lg:shadow-none">

    <!-- Brand Header -->
    <div class="px-5 py-5 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('halaman.super.admin') }}" class="flex items-center gap-3 group">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-sm shrink-0 group-hover:scale-105 transition">
                R
            </div>
            <div>
                <span class="block font-extrabold text-base tracking-tight leading-none text-white">RimbaRent</span>
                <span class="block text-[9px] font-semibold text-emerald-200/75 tracking-widest uppercase mt-1">Super Admin Portal</span>
            </div>
        </a>

        <!-- Tombol Tutup (Mobile) -->
        <button type="button"
                id="closeSidebarBtn"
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
                @php $isDashboard = request()->routeIs('halaman.super.admin'); @endphp
                <a href="{{ route('halaman.super.admin') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isDashboard ? $activeClass : $inactiveClass }}">
                    @if($isDashboard) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isDashboard ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span class="truncate">Dashboard</span>
                </a>
            </div>
        </div>

        <!-- GRUP 2: KEUANGAN & TRANSAKSI -->
        <div>
            <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Keuangan</p>
            <div class="space-y-1">
                <!-- Penarikan Dana -->
                @php $isPenarikan = request()->routeIs('superadmin.penarikan*'); @endphp
                <a href="{{ Route::has('superadmin.penarikan') ? route('superadmin.penarikan') : '#' }}"
                   class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isPenarikan ? $activeClass : $inactiveClass }}">
                    @if($isPenarikan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isPenarikan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                        <span class="truncate">Penarikan Dana</span>
                    </span>
                    @if ($pendingPenarikan > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-coral text-white shrink-0">{{ $pendingPenarikan > 99 ? '99+' : $pendingPenarikan }}</span>
                    @endif
                </a>

                <!-- Pembayaran Midtrans -->
                @php $isPayments = request()->routeIs('superadmin.payments*'); @endphp
                <a href="{{ Route::has('superadmin.payments') ? route('superadmin.payments') : '#' }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPayments ? $activeClass : $inactiveClass }}">
                    @if($isPayments) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPayments ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span class="truncate">Payments Midtrans</span>
                </a>

                <!-- Transaksi & Denda -->
                @php $isTransaksi = request()->routeIs('superadmin.transaksi*'); @endphp
                <a href="{{ Route::has('superadmin.transaksi') ? route('superadmin.transaksi') : '#' }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isTransaksi ? $activeClass : $inactiveClass }}">
                    @if($isTransaksi) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isTransaksi ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                    </svg>
                    <span class="truncate">Transaksi & Denda</span>
                </a>

                <!-- Laporan -->
                @php $isLaporan = request()->routeIs('superadmin.laporan*'); @endphp
                <a href="{{ route('superadmin.laporan') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isLaporan ? $activeClass : $inactiveClass }}">
                    @if($isLaporan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isLaporan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    <span class="truncate">Laporan Keuangan</span>
                </a>
            </div>
        </div>

        <!-- GRUP 3: OPERASIONAL & MITRA -->
        <div>
            <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Operasional & Mitra</p>
            <div class="space-y-1">
                <!-- Pusat Komplain -->
                @php $isKomplain = request()->routeIs('superadmin.komplain*'); @endphp
                <a href="{{ Route::has('superadmin.komplain') ? route('superadmin.komplain') : '#' }}"
                   class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isKomplain ? $activeClass : $inactiveClass }}">
                    @if($isKomplain) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isKomplain ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                        <span class="truncate">Pusat Komplain</span>
                    </span>
                    @if ($pendingKomplain > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-amber-400 text-slate-900 shrink-0">{{ $pendingKomplain > 99 ? '99+' : $pendingKomplain }}</span>
                    @endif
                </a>

                <!-- Verifikasi Mitra -->
            @php $isVerifikasi = request()->routeIs('superAdmin.verifikasiMitra', 'superAdmin.detailMitra'); @endphp
            <a href="{{ route('superAdmin.verifikasiMitra') }}"


                   class="relative flex items-center justify-between gap-2 px-3 py-2.5 rounded-xl transition {{ $isVerifikasi ? $activeClass : $inactiveClass }}">
                    @if($isVerifikasi) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <span class="flex items-center gap-3 min-w-0">
                        <svg class="w-[18px] h-[18px] shrink-0 {{ $isVerifikasi ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        <span class="truncate">Verifikasi Mitra</span>
                    </span>
                    @if ($pendingVerifikasi > 0)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-white/20 text-white shrink-0">{{ $pendingVerifikasi > 99 ? '99+' : $pendingVerifikasi }}</span>
                    @endif
                </a>

                <!-- Data Rental -->
                @php $isRental = request()->routeIs('superadmin.data.rental*'); @endphp
                <a href="{{ route('superadmin.data.rental') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isRental ? $activeClass : $inactiveClass }}">
                    @if($isRental) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isRental ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                    </svg>
                    <span class="truncate">Data Rental</span>
                </a>

                <!-- Pengguna -->
                @php $isPengguna = request()->routeIs('superadmin.pengguna*'); @endphp
                <a href="{{ route('superadmin.pengguna') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPengguna ? $activeClass : $inactiveClass }}">
                    @if($isPengguna) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPengguna ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span class="truncate">Pengguna</span>
                </a>
            </div>
        </div>

        <!-- GRUP 4: KATALOG & MONETISASI -->
        <div>
            <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Katalog & Monetisasi</p>
            <div class="space-y-1">
                <!-- Kategori Alat -->
                @php $isKategori = request()->routeIs('superadmin.kategori*'); @endphp
                <a href="{{ Route::has('superadmin.kategori') ? route('superadmin.kategori') : '#' }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isKategori ? $activeClass : $inactiveClass }}">
                    @if($isKategori) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isKategori ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                    <span class="truncate">Kategori Alat</span>
                </a>

                <!-- Moderasi Produk & Diskusi -->
                @php $isModerasi = request()->routeIs('superadmin.moderasi*'); @endphp
                <a href="{{ Route::has('superadmin.moderasi') ? route('superadmin.moderasi') : '#' }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isModerasi ? $activeClass : $inactiveClass }}">
                    @if($isModerasi) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isModerasi ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="truncate">Moderasi Katalog</span>
                </a>

                <!-- Paket & Langganan -->
               <!-- Paket & Langganan -->
            @php $isPaket = request()->routeIs('superAdmin.paketLangganan', 'superAdmin.tambahPaket', 'superAdmin.editPaket'); @endphp
            <a href="{{ route('superAdmin.paketLangganan') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPaket ? $activeClass : $inactiveClass }}">
                    @if($isPaket) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPaket ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                    </svg>
                    <span class="truncate">Paket & Langganan</span>
                </a>
            </div>
        </div>

        <!-- GRUP 5: SISTEM -->
        <div>
            <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-widest uppercase mb-2">Sistem</p>
            <div class="space-y-1">
                <!-- Audit Log -->
                @php $isAudit = request()->routeIs('superadmin.audit*'); @endphp
                <a href="{{ route('superadmin.audit') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isAudit ? $activeClass : $inactiveClass }}">
                    @if($isAudit) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isAudit ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="truncate">Audit Log</span>
                </a>

                <!-- Pengaturan Sistem -->
                @php $isPengaturan = request()->routeIs('superadmin.pengaturan*'); @endphp
                <a href="{{ route('superadmin.pengaturan') }}"
                   class="relative flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ $isPengaturan ? $activeClass : $inactiveClass }}">
                    @if($isPengaturan) <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-5 rounded-r-full bg-rimba-coral"></span> @endif
                    <svg class="w-[18px] h-[18px] shrink-0 {{ $isPengaturan ? 'text-rimba-coral' : 'opacity-80' }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="truncate">Pengaturan Sistem</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Footer: Mini Profile & Logout -->
    <div class="p-3.5 border-t border-white/10 shrink-0 space-y-2.5 bg-rimba-primary">
        <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-xl bg-white/5">
            <div class="w-8 h-8 rounded-full bg-rimba-coral/90 flex items-center justify-center text-xs font-extrabold text-white shrink-0">
                {{ $adminInit }}
            </div>
            <div class="min-w-0 leading-tight">
                <p class="text-xs font-bold text-white truncate">{{ $adminName }}</p>
                <p class="text-[10px] text-emerald-200/70 truncate">{{ $adminEmail }}</p>
            </div>
        </div>

        <form action="{{ route('logout.cus') }}" method="POST">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-rimba-coral/90 text-xs font-bold text-emerald-50 hover:text-white transition cursor-pointer">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>
</aside>

<!-- ================= SCRIPT RESPONSIF (VANILLA JS) ================= -->
<script>
    (function () {
        const sidebar  = document.getElementById('superadminSidebar');
        const backdrop = document.getElementById('sidebarBackdrop');
        const openBtn  = document.getElementById('openSidebarBtn');
        const closeBtn = document.getElementById('closeSidebarBtn');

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

        // Tutup dengan tombol Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
                closeSidebar();
            }
        });

        // Reset kunci scroll jika layar diperbesar ke desktop
        const mq = window.matchMedia('(min-width: 1024px)');
        mq.addEventListener('change', (e) => {
            if (e.matches) closeSidebar();
        });
    })();
</script>
