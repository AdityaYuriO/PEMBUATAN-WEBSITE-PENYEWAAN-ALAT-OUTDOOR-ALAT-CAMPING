<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Super Admin — RimbaRent</title>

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
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Dashboard Super Admin</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Ringkasan dan kontrol seluruh platform RimbaRent</p>
            </div>

            <div class="flex items-center gap-4">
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
            
            <!-- Banner Sapaan & Filter Tanggal -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Selamat datang, Super Admin</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau aktivitas, performa, dan status seluruh mitra rental dalam satu tempat.</p>
                </div>

                <div class="px-4 py-2 rounded-xl bg-white border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs">
                    01 – 30 November 2026
                </div>
            </div>

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Card 1 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL MITRA RENTAL</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">128</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>12 mitra bulan ini</span>
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENGGUNA</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">8.542</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>8,6% dari bulan lalu</span>
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TRANSAKSI BULAN INI</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">2.416</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>14,2% dari bulan lalu</span>
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MENUNGGU VERIFIKASI</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">17</p>
                    <p class="text-[11px] font-bold text-amber-500 mt-2">
                        Perlu ditinjau segera
                    </p>
                </div>

            </div>

            <!-- Baris Tengah: Grafik Pertumbuhan & Donut Chart Status Mitra -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                
                <!-- Kiri (8 Kolom): Pertumbuhan Platform -->
                <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Pertumbuhan Platform</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Jumlah transaksi selama 6 bulan terakhir</p>
                    </div>

                    <!-- Grafik Kurva SVG -->
                    <div class="mt-6 relative">
                        <svg viewBox="0 0 600 185" class="w-full h-48 overflow-visible">
                            <defs>
                                <linearGradient id="areaGradient" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1C422E" stop-opacity="0.16"/>
                                    <stop offset="100%" stop-color="#1C422E" stop-opacity="0.01"/>
                                </linearGradient>
                            </defs>

                            <!-- Garis Grid Horizontal -->
                            <line x1="20" y1="25" x2="580" y2="25" stroke="#F1F5F9" stroke-width="1"/>
                            <line x1="20" y1="65" x2="580" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                            <line x1="20" y1="105" x2="580" y2="105" stroke="#F1F5F9" stroke-width="1"/>
                            <line x1="20" y1="145" x2="580" y2="145" stroke="#F1F5F9" stroke-width="1"/>

                            <!-- Area Fill di Bawah Garis -->
                            <path d="M 45 135 C 90 128, 115 112, 145 114 C 185 116, 210 136, 245 128 C 285 118, 310 82, 345 72 C 385 60, 415 58, 445 45 C 475 32, 495 22, 515 14 L 515 145 L 45 145 Z" fill="url(#areaGradient)"/>

                            <!-- Garis Kurva Utama -->
                            <path d="M 45 135 C 90 128, 115 112, 145 114 C 185 116, 210 136, 245 128 C 285 118, 310 82, 345 72 C 385 60, 415 58, 445 45 C 475 32, 495 22, 515 14" fill="none" stroke="#1C422E" stroke-width="2.5" stroke-linecap="round"/>

                            <!-- Titik Aktif di Bulan Nov -->
                            <circle cx="515" cy="14" r="4.5" fill="#1C422E" stroke="#FFFFFF" stroke-width="1.5"/>

                            <!-- Label Bulan X-Axis -->
                            <text x="45" y="172" text-anchor="middle" class="fill-slate-400 text-[11px] font-medium">Mei</text>
                            <text x="145" y="172" text-anchor="middle" class="fill-slate-400 text-[11px] font-medium">Jun</text>
                            <text x="245" y="172" text-anchor="middle" class="fill-slate-400 text-[11px] font-medium">Jul</text>
                            <text x="345" y="172" text-anchor="middle" class="fill-slate-400 text-[11px] font-medium">Agu</text>
                            <text x="435" y="172" text-anchor="middle" class="fill-slate-400 text-[11px] font-medium">Sep</text>
                            <text x="515" y="172" text-anchor="middle" class="fill-slate-900 text-[11px] font-extrabold">Nov</text>
                        </svg>
                    </div>
                </section>

                <!-- Kanan (4 Kolom): Status Mitra Rental -->
                <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Status Mitra Rental</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Ringkasan status seluruh mitra</p>
                    </div>

                    <!-- Segmented Donut Chart -->
                    <div class="my-5 flex items-center justify-center relative">
                        <svg viewBox="0 0 160 160" class="w-40 h-40">
                            <!-- Segmen Donut -->
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#1C422E" stroke-width="16" stroke-dasharray="28 311" stroke-dashoffset="14"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-18"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#1C422E" stroke-width="16" stroke-dasharray="28 311" stroke-dashoffset="-46"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-78"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#1C422E" stroke-width="16" stroke-dasharray="28 311" stroke-dashoffset="-106"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-138"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#D97706" stroke-width="16" stroke-dasharray="28 311" stroke-dashoffset="-166"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-198"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#1C422E" stroke-width="16" stroke-dasharray="28 311" stroke-dashoffset="-226"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-258"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#D97706" stroke-width="16" stroke-dasharray="24 315" stroke-dashoffset="-286"/>
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16" stroke-dasharray="14 325" stroke-dashoffset="-314"/>
                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-xl font-extrabold text-slate-900 leading-none">128</span>
                            <span class="text-[10px] font-medium text-slate-400 mt-1">Total mitra</span>
                        </div>
                    </div>

                    <!-- Legenda Bawah -->
                    <div class="flex items-center justify-center gap-6 text-xs pt-2">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rimba-primary"></span>
                            <span class="text-slate-500 font-medium">Aktif</span>
                            <span class="font-extrabold text-slate-900 ml-1">96</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-600"></span>
                            <span class="text-slate-500 font-medium">Review</span>
                            <span class="font-extrabold text-slate-900 ml-1">17</span>
                        </div>
                    </div>
                </section>

            </div>

            <!-- Tabel Bawah -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs">
                    <div class="flex items-center justify-between gap-4 mb-5">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Verifikasi Mitra Terbaru</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Mitra yang baru mengajukan pendaftaran</p>
                        </div>

                        <a href="{{ route('superadmin.verifikasi') }}" class="text-xs font-extrabold text-rimba-primary hover:underline">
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
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 font-extrabold text-slate-900">Outdoor Camp Bogor</td>
                                    <td class="py-4 text-slate-500">18 Nov 2026</td>
                                    <td class="py-4">
                                        <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                            Menunggu
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="#" class="font-extrabold text-rimba-primary hover:underline">Periksa</a>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 font-extrabold text-slate-900">Sewa Tenda Nusantara</td>
                                    <td class="py-4 text-slate-500">17 Nov 2026</td>
                                    <td class="py-4">
                                        <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                            Menunggu
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="#" class="font-extrabold text-rimba-primary hover:underline">Periksa</a>
                                    </td>
                                </tr>

                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-4 font-extrabold text-slate-900">Alam Adventure Rental</td>
                                    <td class="py-4 text-slate-500">16 Nov 2026</td>
                                    <td class="py-4">
                                        <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                                            Ditinjau
                                        </span>
                                    </td>
                                    <td class="py-4 text-right">
                                        <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

        </main>

    </div>

</body>
</html>