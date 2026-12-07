<!-- ================= SIDEBAR SUPER ADMIN ================= -->
<aside class="w-64 bg-rimba-primary text-white flex flex-col justify-between shrink-0 min-h-screen sticky top-0 h-screen select-none">
    
    <div>
        <!-- Brand Header -->
        <div class="p-6 flex items-center gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-sm shrink-0">
                R
            </div>
            <div>
                <span class="block font-extrabold text-base tracking-tight leading-none text-white">RimbaRent</span>
                <span class="block text-[9px] font-semibold text-emerald-200/75 tracking-widest uppercase mt-1">SUPER ADMIN PORTAL</span>
            </div>
        </div>

        <!-- Menu Utama -->
        <div class="px-4 mt-2">
            <p class="px-3 text-[10px] font-bold text-emerald-200/50 tracking-wider uppercase mb-2.5">MENU UTAMA</p>
            
            <nav class="space-y-1 text-xs font-semibold">
                <!-- Dashboard -->
                <a href="{{ route('halaman.super.admin') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('halaman.super.admin') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('halaman.super.admin') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Dashboard</span>
                </a>

                <!-- Pengguna -->
                <a href="{{ route('superadmin.pengguna') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.pengguna*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.pengguna*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Pengguna</span>
                </a>

                <!-- Data Rental -->
                <a href="{{ route('superadmin.data.rental') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.data.rental*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.data.rental*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Data Rental</span>
                </a>

                <!-- Paket & Langganan -->
                <a href="{{ route('superadmin.paket') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.paket*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.paket*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Paket & Langganan</span>
                </a>

                <!-- Verifikasi Mitra -->
                <a href="{{ route('superadmin.verifikasi') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.verifikasi*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.verifikasi*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Verifikasi Mitra</span>
                </a>

                <!-- Laporan -->
                <a href="{{ route('superadmin.laporan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.laporan*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.laporan*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Laporan</span>
                </a>

                <!-- Audit Log -->
                <a href="{{ route('superadmin.audit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.audit*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.audit*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Audit Log</span>
                </a>

                <!-- Pengaturan Sistem -->
                <a href="{{ route('superadmin.pengaturan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl {{ request()->routeIs('superadmin.pengaturan*') ? 'bg-white/15 text-white font-bold shadow-2xs' : 'text-emerald-100/80 hover:bg-white/10 hover:text-white' }} transition">
                    <span class="w-2 {{ request()->routeIs('superadmin.pengaturan*') ? 'h-2 rounded-full bg-white' : '' }}"></span>
                    <span>Pengaturan Sistem</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Tombol Keluar (Logout) -->
    <div class="p-4">
        <form action="{{ route('logout.cus') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-bold text-emerald-100 hover:text-white transition cursor-pointer">
                <svg class="w-4 h-4 text-rimba-coral shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar (Logout)</span>
            </button>
        </form>
    </div>

</aside>