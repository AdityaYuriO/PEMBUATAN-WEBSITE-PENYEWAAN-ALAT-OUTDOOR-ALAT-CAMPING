<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Mitra Rental — RimbaRent</title>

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

    <!-- MEMANGGIL SIDEBAR DARI LAYOUTS -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-4 flex-1">
                <!-- Search Bar -->
                <div class="relative w-full max-w-md">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari menu atau data..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>
            </div>

            <div class="flex items-center gap-4">
                <!-- Tombol Mikrofon/Pencarian Suara -->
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
            
            <!-- Judul & Keterangan -->
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Verifikasi Mitra Rental</h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola dan tinjau pengajuan pendaftaran mitra rental alat outdoor baru.</p>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MENUNGGU VERIFIKASI</p>
                    <p class="text-3xl font-extrabold text-slate-900">17</p>
                    <p class="text-[11px] font-bold text-amber-600">
                        Perlu ditinjau segera
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MITRA AKTIF</p>
                    <p class="text-3xl font-extrabold text-slate-900">96</p>
                    <p class="text-[11px] font-bold text-slate-400">
                        +6 mitra bulan ini
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">REVISI DOKUMEN</p>
                    <p class="text-3xl font-extrabold text-slate-900">5</p>
                    <p class="text-[11px] font-bold text-slate-400">
                        Menunggu respon mitra
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-2">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PENGAJUAN DITOLAK</p>
                    <p class="text-3xl font-extrabold text-slate-900">9</p>
                    <p class="text-[11px] font-bold text-slate-400">
                        Arsip bulan ini
                    </p>
                </div>

            </div>

            <!-- Tabel Verifikasi Mitra Terbaru -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">
                
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Verifikasi Mitra Terbaru</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Mitra yang baru mengajukan pendaftaran ke platform</p>
                    </div>

                    <a href="#" class="text-xs font-extrabold text-rimba-primary hover:underline">
                        Lihat semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">NAMA MITRA</th>
                                <th class="pb-3">TANGGAL</th>
                                <th class="pb-3">STATUS</th>
                                <th class="pb-3 text-right">TINDAKAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            
                            <!-- Baris 1 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">Outdoor Camp Bogor</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Owner: Dimas Saputra • Bogor</p>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">18 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                        Menunggu
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Periksa</a>
                                </td>
                            </tr>

                            <!-- Baris 2 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">Sewa Tenda Nusantara</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Owner: Rian Hidayat • Jakarta</p>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">17 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                        Menunggu
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Periksa</a>
                                </td>
                            </tr>

                            <!-- Baris 3 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">Alam Adventure Rental</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Owner: Siska Melina • Bandung</p>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">16 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                                        Ditinjau
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>

                            <!-- Baris 4 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">Merapi Outdoor Station</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Owner: Bayu Pratama • Yogyakarta</p>
                                </td>
                                <td class="py-4 text-slate-500 font-medium">15 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                        Menunggu
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Periksa</a>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Footer Informasi Pengajuan -->
                <div class="pt-2">
                    <p class="text-xs text-slate-400 font-medium">Menampilkan 1-4 dari 17 total pengajuan mitra</p>
                </div>

            </section>

        </main>

    </div>

</body>
</html>