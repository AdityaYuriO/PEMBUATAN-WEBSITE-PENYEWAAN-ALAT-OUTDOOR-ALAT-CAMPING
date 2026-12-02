<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas Operator — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
                            sidebarActive: '#386346',
                            cream: '#F4F3DC',
                            coral: '#DF6E50',
                            coralHover: '#CC5E41',
                            greenBtn: '#265335',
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
        <aside class="w-64 bg-rimba-sidebar text-white flex flex-col justify-between shrink-0 select-none">
            <div>
                <!-- Brand Header -->
                <div class="px-6 pt-7 pb-6 flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-sm">
                        R
                    </div>
                    <div>
                        <span class="block text-base font-extrabold tracking-tight leading-none text-white">RimbaRent</span>
                        <span class="block text-[10px] font-semibold tracking-wider text-emerald-200/70 uppercase mt-1">OPERATOR PORTAL</span>
                    </div>
                </div>

                <!-- Label Kategori Menu -->
                <div class="px-6 mt-2 mb-2.5">
                    <p class="text-[10px] font-bold tracking-widest text-emerald-200/50 uppercase">OPERASIONAL</p>
                </div>

                <!-- Navigasi Sidebar -->
                <nav class="px-3.5 space-y-1 text-[13px]">
                    <a href="#" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-rimba-sidebarActive text-white font-bold shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-white"></span>
                        <span>Dashboard</span>
                    </a>

                    <a href="#" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Pesanan Masuk</span>
                        <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold leading-none">8</span>
                    </a>

                    <a href="#" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Penyewaan Aktif</span>
                        <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold leading-none">12</span>
                    </a>

                    <a href="#" class="flex items-center px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Pengembalian</span>
                    </a>

                    <a href="#" class="flex items-center px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Data Pelanggan</span>
                    </a>

                    <a href="#" class="flex items-center px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Stok &amp; Ketersediaan</span>
                    </a>

                    <a href="#" class="flex items-center px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Servis &amp; Kondisi Alat</span>
                    </a>

                    <a href="#" class="flex items-center px-3.5 py-2.5 rounded-xl text-emerald-100/85 hover:bg-white/10 font-medium transition">
                        <span>Riwayat Transaksi</span>
                    </a>
                </nav>
            </div>

            <!-- Bagian Bawah Sidebar -->
            <div class="px-4 pb-6 pt-8">
                <div class="border-t border-white/10 mb-5 mx-2"></div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-rimba-coral text-xs font-bold transition cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>

                <p class="mt-4 px-2 text-[11px] text-emerald-200/45 font-medium">
                    RimbaRent Platform v2.4.0
                </p>
            </div>
        </aside>

        <!-- ================= KONTEN UTAMA KANAN ================= -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header Putih -->
            <header class="bg-white border-b border-slate-200/70 px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
                <div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Dashboard Petugas Operator
                    </h1>
                    <p class="text-xs text-slate-400 mt-0.5">
                        Kelola pesanan, penyewaan, dan pengembalian alat
                    </p>
                </div>

                <div class="flex items-center gap-3.5">
                    <!-- Search Input -->
                    <div class="relative hidden sm:block w-56 md:w-64">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            type="text"
                            id="searchOrderInput"
                            onkeyup="filterOrders()"
                            placeholder="Cari pesanan..."
                            class="w-full h-9 pl-9 pr-3.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                        >
                    </div>

                    <!-- Tombol Notifikasi -->
                    <button type="button" class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200/80 flex items-center justify-center text-amber-500 transition cursor-pointer" title="Notifikasi">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                    </button>

                    <!-- Profil Operator -->
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            OP
                        </div>
                        <div class="hidden md:block text-left leading-tight">
                            <p class="text-xs font-extrabold text-slate-900">
                                {{ Auth::check() ? Auth::user()->name : 'Operator' }}
                            </p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Petugas Rental</p>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Body Konten -->
            <main class="flex-1 px-6 lg:px-8 py-6 space-y-6">

                <!-- Greeting + Tanggal -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Selamat bertugas!</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Berikut ringkasan pekerjaan dan aktivitas rental hari ini.</p>
                    </div>

                    <div class="self-start sm:self-auto px-4 py-2 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-600 shadow-2xs">
                        Rabu, 18 November 2026
                    </div>
                </div>

                <!-- 4 Kartu Statistik dengan Bingkai Putus-putus Biru -->
                <div class="p-1.5 rounded-2xl border-2 border-dashed border-blue-500/80">
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
                        <!-- Card 1 -->
                        <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">PESANAN BARU</p>
                            <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">8</p>
                            <p class="text-xs font-bold text-amber-500 mt-2.5">Perlu dikonfirmasi</p>
                        </div>

                        <!-- Card 2 -->
                        <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">SEDANG DISEWA</p>
                            <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">12</p>
                            <p class="text-xs font-bold text-emerald-700 mt-2.5">Penyewaan berlangsung</p>
                        </div>

                        <!-- Card 3 -->
                        <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                            <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">PENGEMBALIAN HARI INI</p>
                            <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">5</p>
                            <p class="text-xs font-bold text-amber-500 mt-2.5">Jadwal kembali hari ini</p>
                        </div>

                        <!-- Card 4 -->
                        <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                            <p class="text-[11px] font-bold tracking-wider text-transparent uppercase select-none">&nbsp;</p>
                            <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">3</p>
                            <p class="text-xs font-bold text-amber-500 mt-2.5">Pemeriksaan kondisi alat</p>
                        </div>
                    </div>
                </div>

                <!-- Baris Aksi Cepat -->
                <div class="flex flex-col lg:flex-row lg:items-center gap-4 pt-0.5">
                    <div class="shrink-0">
                        <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Aksi Cepat</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5 max-w-[210px] leading-snug">
                            Akses pekerjaan operasional yang paling sering dilakukan
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Proses Pesanan
                        </button>
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-xs transition cursor-pointer">
                            Check-out Alat
                        </button>
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer">
                            Proses Pengembalian
                        </button>
                        <button type="button" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer">
                            Periksa Kondisi Alat
                        </button>
                    </div>
                </div>

                <!-- Grid Bawah 2 Kolom: Pesanan Perlu Diproses & Jadwal Hari Ini -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

                    <!-- Kolom Kiri (7 Kolom): Pesanan Perlu Diproses -->
                    <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-5">
                                <div>
                                    <h3 class="text-base font-extrabold text-slate-900">Pesanan Perlu Diproses</h3>
                                    <p class="text-xs text-slate-400 mt-0.5">Daftar pesanan terbaru yang menunggu tindakan operator</p>
                                </div>
                                <a href="#" class="text-xs font-bold text-rimba-greenText hover:underline shrink-0">
                                    Lihat semua
                                </a>
                            </div>

                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse" id="ordersTable">
                                    <thead>
                                        <tr class="border-b border-slate-100 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                            <th class="pb-3 pr-3">KODE / PELANGGAN</th>
                                            <th class="pb-3 px-3">TANGGAL SEWA</th>
                                            <th class="pb-3 px-3">STATUS</th>
                                            <th class="pb-3 pl-3 text-right">AKSI</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs">
                                        <tr class="order-row hover:bg-slate-50/70 transition">
                                            <td class="py-3.5 pr-3">
                                                <p class="font-extrabold text-rimba-greenText">RR-2026-081</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Andi Pratama</p>
                                            </td>
                                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">18 Nov 2026</td>
                                            <td class="py-3.5 px-3">
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                                    Menunggu
                                                </span>
                                            </td>
                                            <td class="py-3.5 pl-3 text-right">
                                                <a href="#" class="font-extrabold text-rimba-greenText hover:underline">Periksa</a>
                                            </td>
                                        </tr>

                                        <tr class="order-row hover:bg-slate-50/70 transition">
                                            <td class="py-3.5 pr-3">
                                                <p class="font-extrabold text-rimba-greenText">RR-2026-080</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Siti Rahma</p>
                                            </td>
                                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">18 Nov 2026</td>
                                            <td class="py-3.5 px-3">
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                                    Menunggu
                                                </span>
                                            </td>
                                            <td class="py-3.5 pl-3 text-right">
                                                <a href="#" class="font-extrabold text-rimba-greenText hover:underline">Periksa</a>
                                            </td>
                                        </tr>

                                        <tr class="order-row hover:bg-slate-50/70 transition">
                                            <td class="py-3.5 pr-3">
                                                <p class="font-extrabold text-rimba-greenText">RR-2026-079</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Budi Santoso</p>
                                            </td>
                                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">19 Nov 2026</td>
                                            <td class="py-3.5 px-3">
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                                    Dikonfirmasi
                                                </span>
                                            </td>
                                            <td class="py-3.5 pl-3 text-right">
                                                <a href="#" class="font-extrabold text-rimba-greenText hover:underline">Detail</a>
                                            </td>
                                        </tr>

                                        <tr class="order-row hover:bg-slate-50/70 transition">
                                            <td class="py-3.5 pr-3">
                                                <p class="font-extrabold text-rimba-greenText">RR-2026-078</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Dewi Lestari</p>
                                            </td>
                                            <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">19 Nov 2026</td>
                                            <td class="py-3.5 px-3">
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                                    Menunggu
                                                </span>
                                            </td>
                                            <td class="py-3.5 pl-3 text-right">
                                                <a href="#" class="font-extrabold text-rimba-greenText hover:underline">Periksa</a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <p class="mt-5 text-[11px] text-slate-400">
                            Menampilkan 4 dari 8 pesanan baru
                        </p>
                    </section>

                    <!-- Kolom Kanan (5 Kolom): Jadwal Hari Ini -->
                    <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs flex flex-col justify-between">
                        <div>
                            <div class="mb-5">
                                <h3 class="text-base font-extrabold text-slate-900">Jadwal Hari Ini</h3>
                                <p class="text-xs text-slate-400 mt-0.5">Agenda pengambilan dan pengembalian alat</p>
                            </div>

                            <!-- Timeline Agenda -->
                            <div class="space-y-0">
                                <!-- Item 1 -->
                                <div class="relative pl-6 pb-5 border-l-2 border-emerald-700 ml-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-800 absolute -left-[6px] top-1"></span>
                                    <p class="text-xs font-extrabold text-slate-900 leading-none">
                                        09:00 <span class="text-slate-400 font-normal">•</span> Pengambilan alat
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-1">Andi Pratama • 2 item</p>
                                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                        Selesai
                                    </span>
                                </div>

                                <!-- Item 2 -->
                                <div class="relative pl-6 pb-5 border-l-2 border-slate-200 ml-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 absolute -left-[6px] top-1"></span>
                                    <p class="text-xs font-extrabold text-slate-900 leading-none">
                                        13:00 <span class="text-slate-400 font-normal">•</span> Pengembalian
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-1">Siti Rahma • 3 item</p>
                                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-amber-100/90 text-amber-700 text-[10px] font-bold">
                                        Menunggu
                                    </span>
                                </div>

                                <!-- Item 3 -->
                                <div class="relative pl-6 pb-5 border-l-2 border-slate-200 ml-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 absolute -left-[6px] top-1"></span>
                                    <p class="text-xs font-extrabold text-slate-900 leading-none">
                                        15:30 <span class="text-slate-400 font-normal">•</span> Pengambilan alat
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-1">Budi Santoso • 1 item</p>
                                    <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        Terjadwal
                                    </span>
                                </div>

                                <!-- Item 4 -->
                                <div class="relative pl-6 ml-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-800 absolute -left-[6px] top-1"></span>
                                    <p class="text-xs font-extrabold text-slate-900 leading-none">
                                        16:00 <span class="text-slate-400 font-normal">•</span> Pemeriksaan alat
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-1">Area gudang • 3 unit</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="#" class="text-xs font-extrabold text-rimba-greenText hover:underline">
                                Lihat jadwal lengkap
                            </a>
                        </div>
                    </section>

                </div>

            </main>
        </div>

    </div>

    <script>
        function filterOrders() {
            const input = document.getElementById('searchOrderInput').value.toLowerCase();
            const rows = document.querySelectorAll('#ordersTable .order-row');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(input) ? '' : 'none';
            });
        }
    </script>
</body>
</html>