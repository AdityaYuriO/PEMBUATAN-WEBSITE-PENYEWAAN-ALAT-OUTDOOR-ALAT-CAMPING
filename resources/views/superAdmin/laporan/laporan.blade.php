<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Platform — RimbaRent</title>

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
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    <!-- MEMANGGIL SIDEBAR DARI LAYOUTS -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Laporan Platform</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Analisis keuangan dan pertumbuhan transaksi mitra RimbaRent</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Search Bar -->
                <div class="relative hidden md:block w-64">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari laporan..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

                <!-- Tombol Notifikasi/Suara -->
                <button type="button" class="w-10 h-10 rounded-full bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200 transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/><path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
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
            
            <!-- Judul & Tombol Ekspor PDF/Excel -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Laporan & Analitik Transaksi</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rekapitulasi volume transaksi dan total nilai sewa keseluruhan.</p>
                </div>

                <button type="button" class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                    Ekspor PDF/Excel
                </button>
            </div>

            <!-- 3 Kartu Statistik -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL NILAI TRANSAKSI</p>
                    <p class="text-3xl font-extrabold text-slate-900">Rp 148,5 Juta</p>
                    <p class="text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                        <span>↑</span>
                        <span>18,4% dari bulan lalu</span>
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PESANAN SEWA</p>
                    <p class="text-3xl font-extrabold text-slate-900">2.416 Pesanan</p>
                    <p class="text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                        <span>↑</span>
                        <span>12,8% bulan ini</span>
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MITRA AKTIF BERTRANSAKSI</p>
                    <p class="text-3xl font-extrabold text-slate-900">96 Mitra</p>
                    <p class="text-[11px] font-bold text-slate-400">
                        92% dari total mitra aktif
                    </p>
                </div>

            </div>

            <!-- Tabel Laporan Kinerja Bulanan -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">
                
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Laporan Kinerja Bulanan</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Rincian volume transaksi dan total nilai sewa per periode</p>
                    </div>

                    <!-- Dropdown Filter Tahun -->
                    <div class="relative">
                        <select class="h-9 pl-3 pr-8 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                            <option>Filter: Tahun 2026</option>
                            <option>Filter: Tahun 2025</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none text-slate-500">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">PERIODE BULAN</th>
                                <th class="pb-3">TOTAL TRANSAKSI</th>
                                <th class="pb-3">NILAI SEWA KESELURUHAN</th>
                                <th class="pb-3 text-right">STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            
                            <!-- Baris 1 (Berjalan) -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 font-extrabold text-slate-900">November 2026</td>
                                <td class="py-4 text-slate-700 font-medium">2.416 Pesanan</td>
                                <td class="py-4 font-extrabold text-emerald-700">Rp 148.500.000</td>
                                <td class="py-4 text-right">
                                    <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                                        Berjalan
                                    </span>
                                </td>
                            </tr>

                            <!-- Baris 2 (Terkunci) -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 font-extrabold text-slate-900">Oktober 2026</td>
                                <td class="py-4 text-slate-700 font-medium">2.140 Pesanan</td>
                                <td class="py-4 font-extrabold text-slate-900">Rp 129.200.000</td>
                                <td class="py-4 text-right">
                                    <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        Terkunci
                                    </span>
                                </td>
                            </tr>

                            <!-- Baris 3 (Terkunci) -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 font-extrabold text-slate-900">September 2026</td>
                                <td class="py-4 text-slate-700 font-medium">1.980 Pesanan</td>
                                <td class="py-4 font-extrabold text-slate-900">Rp 115.000.000</td>
                                <td class="py-4 text-right">
                                    <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        Terkunci
                                    </span>
                                </td>
                            </tr>

                            <!-- Baris 4 (Terkunci) -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 font-extrabold text-slate-900">Agustus 2026</td>
                                <td class="py-4 text-slate-700 font-medium">2.250 Pesanan</td>
                                <td class="py-4 font-extrabold text-slate-900">Rp 134.000.000</td>
                                <td class="py-4 text-right">
                                    <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        Terkunci
                                    </span>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Footer Tabel & Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <p class="text-xs text-slate-400 font-medium">Menampilkan 4 dari 12 bulan periode laporan</p>

                    <div class="flex items-center gap-2">
                        <button type="button" class="px-3 py-1.5 rounded-2xl bg-rimba-primary text-xs font-extrabold text-white shadow-2xs cursor-pointer">
                            1
                        </button>
                        <button type="button" class="px-3 py-1.5 rounded-2xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 transition cursor-pointer">
                            2
                        </button>
                    </div>
                </div>

            </section>

        </main>

    </div>

</body>
</html>