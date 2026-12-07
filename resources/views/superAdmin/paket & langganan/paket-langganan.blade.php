<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket & Langganan — RimbaRent</title>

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

    <!-- ================= MEMANGGIL SIDEBAR MODULAR ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Paket & Langganan</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Kelola paket berlangganan mitra rental, kuota unit alat, dan riwayat tagihan aktif</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Search Bar Atas -->
                <div class="relative hidden md:block w-64">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari menu atau data..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

                <!-- Tombol Notifikasi -->
                <button type="button" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-amber-500 shadow-2xs transition cursor-pointer relative">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <!-- Profil Super Admin -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-2xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-8 space-y-6 max-w-[1400px] w-full mx-auto">
            
            <!-- Judul Halaman & Tombol Aksi -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Katalog Paket & Status Langganan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Atur skema tarif langganan bulanan/tahunan mitra rental serta pantau jatuh tempo penagihan.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <!-- Toggle Bulanan / Tahunan -->
                    <div class="bg-white p-1 rounded-xl border border-slate-200 flex items-center text-xs font-bold text-slate-600 shadow-2xs">
                        <button type="button" onclick="setBilling('bulanan', this)" class="billing-btn px-3.5 py-1.5 rounded-lg bg-rimba-primary text-white shadow-2xs transition cursor-pointer">Bulanan</button>
                        <button type="button" onclick="setBilling('tahunan', this)" class="billing-btn px-3.5 py-1.5 rounded-lg hover:text-slate-900 transition cursor-pointer">Tahunan -20%</button>
                    </div>

                    <!-- Tombol Buat Paket Baru -->
                    <a href="{{ route('superadmin.paket.tambah') }}" class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition flex items-center gap-1.5 cursor-pointer">
                        <span>+</span>
                        <span>Buat Paket Baru</span>
                    </a>
                </div>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MITRA BERLANGGANAN</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">114</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>89,1% dari total mitra</span>
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PENDAPATAN BULANAN (MRR)</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">Rp 42,8 Jt</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>14,5% dari bulan lalu</span>
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PAKET TERPOPULER</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">Pro Rimba</p>
                    <p class="text-[11px] font-bold text-slate-500 mt-2">
                        62 mitra menggunakan paket ini
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PERPANJANGAN JATUH TEMPO</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">9</p>
                    <p class="text-[11px] font-bold text-amber-600 mt-2">
                        Dalam 7 hari ke depan
                    </p>
                </div>

            </div>

            <!-- 3 Kartu Katalog Paket -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 pt-2">
                
                <!-- Paket 1: Starter Camp -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-base font-extrabold text-slate-900">Starter Camp</h3>
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">38 Mitra Aktif</span>
                        </div>

                        <div class="mt-4 flex items-baseline gap-1">
                            <span class="harga-paket text-3xl font-extrabold text-slate-900 tracking-tight" data-bulanan="Rp 199.000" data-tahunan="Rp 1.910.000">Rp 199.000</span>
                            <span class="periode-paket text-xs font-semibold text-slate-400">/bln</span>
                        </div>

                        <ul class="mt-6 space-y-3 text-xs font-medium text-slate-600">
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Maks. 50 Unit Alat
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> 1 Cabang Lokasi
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Komisi Transaksi 5%
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Laporan Penjualan Dasar
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('superadmin.paket.edit', 'starter-camp') }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-extrabold text-center transition">
                        Edit Paket
                    </a>
                </div>

                <!-- Paket 2: Pro Rimba (Paling Populer - Highlight Border) -->
                <div class="bg-white rounded-3xl border-2 border-rimba-primary p-6 shadow-xl flex flex-col justify-between relative space-y-6">
                    <!-- Badge Paling Populer -->
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 bg-rimba-primary text-white text-[10px] font-extrabold px-3.5 py-1 rounded-full uppercase tracking-wider shadow-sm">
                        PALING POPULER
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-base font-extrabold text-slate-900">Pro Rimba</h3>
                            <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[10px] font-bold">62 Mitra Aktif</span>
                        </div>

                        <div class="mt-4 flex items-baseline gap-1">
                            <span class="harga-paket text-3xl font-extrabold text-slate-900 tracking-tight" data-bulanan="Rp 449.000" data-tahunan="Rp 4.310.000">Rp 449.000</span>
                            <span class="periode-paket text-xs font-semibold text-slate-400">/bln</span>
                        </div>

                        <ul class="mt-6 space-y-3 text-xs font-medium text-slate-600">
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Maks. 250 Unit Alat
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> 3 Cabang Lokasi
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Komisi Transaksi 2,5%
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Prioritas Pencarian
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('superadmin.paket.edit', 'pro-rimba') }}" class="w-full py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold text-center shadow-2xs transition">
                        Edit Paket
                    </a>
                </div>

                <!-- Paket 3: Enterprise Basecamp -->
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between space-y-6">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-base font-extrabold text-slate-900">Enterprise Basecamp</h3>
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">14 Mitra Aktif</span>
                        </div>

                        <div class="mt-4 flex items-baseline gap-1">
                            <span class="harga-paket text-3xl font-extrabold text-slate-900 tracking-tight" data-bulanan="Rp 899.000" data-tahunan="Rp 8.630.000">Rp 899.000</span>
                            <span class="periode-paket text-xs font-semibold text-slate-400">/bln</span>
                        </div>

                        <ul class="mt-6 space-y-3 text-xs font-medium text-slate-600">
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Unit Alat Tanpa Batas
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Multi-Cabang & API
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Komisi Transaksi 1%
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span> Dedicated Account Manager
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('superadmin.paket.edit', 'enterprise-basecamp') }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-extrabold text-center transition">
                        Edit Paket
                    </a>
                </div>

            </div>

        </main>
    </div>

    <script>
        function setBilling(tipe, btn) {
            document.querySelectorAll('.billing-btn').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'shadow-2xs');
            });
            btn.classList.add('bg-rimba-primary', 'text-white', 'shadow-2xs');

            document.querySelectorAll('.harga-paket').forEach(el => {
                el.textContent = tipe === 'bulanan' ? el.dataset.bulanan : el.dataset.tahunan;
            });

            document.querySelectorAll('.periode-paket').forEach(el => {
                el.textContent = tipe === 'bulanan' ? '/bln' : '/thn';
            });
        }
    </script>

</body>
</html>