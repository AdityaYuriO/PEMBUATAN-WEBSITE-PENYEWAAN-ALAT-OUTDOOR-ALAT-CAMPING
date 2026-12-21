<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin Rental Alat') — RimbaRent</title>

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
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex selection:bg-rimba-coral selection:text-white">

    <!-- ================= SIDEBAR OWNER PORTAL ================= -->
    <aside class="w-64 bg-rimba-primary text-white flex flex-col justify-between shrink-0 min-h-screen sticky top-0">
        <div>
            <!-- Logo Brand -->
            <div class="px-6 h-20 flex items-center gap-3 border-b border-white/10">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shadow-2xs shrink-0">
                    R
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-extrabold tracking-tight text-white">RimbaRent Admin</p>
                    <p class="text-[11px] font-medium text-emerald-200/75 mt-0.5">Owner Portal v2.4</p>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="p-4 space-y-1.5 text-xs font-bold">
                <a href="{{ route('halaman.owner') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('halaman.owner') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('owner.alat') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('owner.alat*') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Kelola Alat</span>
                    <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">24</span>
                </a>

                <a href="{{ route('owner.transaksi') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('owner.transaksi*') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Transaksi / Sewa</span>
                    <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">5</span>
                </a>

                <a href="{{ route('owner.operator') }}"

                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('owner.operator*') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Operator</span>
                </a>

                <a href="{{ route('owner.laporan') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('owner.laporan*') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Laporan Keuangan</span>
                </a>

                <a href="{{ route('owner.pengaturan') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl transition {{ request()->routeIs('owner.pengaturan*') ? 'bg-white/15 text-white shadow-2xs' : 'text-emerald-100/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>

        <!-- Tombol Keluar (Logout) -->
        <div class="p-4 border-t border-white/10">
            <button type="button" onclick="bukaModalLogoutSidebar()"
                    class="w-full flex items-center gap-2.5 px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 text-rimba-coral font-extrabold text-xs transition cursor-pointer">
                <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                <span>Keluar (Logout)</span>
            </button>
        </div>
    </aside>

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">
                    @yield('header-title', 'Dashboard Admin Rental Alat')
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <!-- Notifikasi -->
                <button type="button" class="w-9 h-9 rounded-full bg-amber-50 border border-amber-100 hover:bg-amber-100/70 flex items-center justify-center text-amber-500 transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <!-- Profil Owner (Klik langsung ke halaman profil) -->
                <a href="{{ route('owner.profil') }}" class="flex items-center gap-3 px-2.5 py-1.5 rounded-2xl hover:bg-slate-50 transition group">
                    <div class="text-right leading-tight">
                        <p class="text-xs font-extrabold text-slate-900 group-hover:text-rimba-primary transition">{{ Auth::user()->name ?? 'Rental Owner' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Owner Portal v2.4</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-rimba-primary group-hover:bg-rimba-dark text-white font-extrabold text-xs flex items-center justify-center shadow-2xs transition">
                        {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                    </div>
                </a>
            </div>
        </header>

        <!-- Konten Utama Halaman -->
        <main class="p-8 space-y-6 max-w-[1400px] w-full mx-auto">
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
                <p class="text-xs text-slate-500 font-medium mt-1.5">Anda akan keluar dari portal pengelola RimbaRent:</p>

                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 px-4 py-3 flex items-center justify-between gap-3 text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">{{ Auth::user()->name ?? 'Rental Owner' }}</p>
                            <p class="text-[11px] text-slate-400 font-medium truncate">{{ Auth::user()->email ?? 'owner@rimbarent.id' }}</p>
                        </div>
                    </div>

                    <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold shrink-0">
                        Aktif • v2.4
                    </span>
                </div>

                <p class="text-[11px] text-slate-400 font-medium mt-4">
                    Pastikan perubahan profil atau kata sandi sudah disimpan.
                </p>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button type="button" onclick="tutupModalLogoutSidebar()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#EAE6D3] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form action="{{ route('logout') }}" method="POST">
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

        modalLogoutSidebar.addEventListener('click', function(e) {
            if (e.target === modalLogoutSidebar) tutupModalLogoutSidebar();
        });
    </script>

    @stack('scripts')
</body>
</html>