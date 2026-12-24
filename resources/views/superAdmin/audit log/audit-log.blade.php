<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Audit Log Aktivitas Sistem — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'] },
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
                        },
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
                        }
                    },
                    boxShadow: {
                        card: '0 10px 30px rgba(11, 35, 71, 0.05)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-alpine-iceSoft text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden selection:bg-alpine-blue selection:text-white">

    <!-- MEMANGGIL SIDEBAR DARI LAYOUTS -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0 w-full">

        <!-- Top Header (Desktop & Tablet) -->
        <header class="hidden lg:flex bg-white/95 backdrop-blur-md border-b border-alpine-line px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-alpine-navy tracking-tight leading-none truncate">Audit Log Aktivitas Sistem</h1>
                <p class="text-xs text-slate-400 font-medium mt-1 truncate">Pantau seluruh rekam jejak aktivitas administratif dan keamanan platform</p>
            </div>

            <div class="flex items-center gap-3.5 shrink-0">
                <!-- Search Bar -->
                <div class="relative w-64">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input id="auditSearchDesktop" type="text" placeholder="Cari aktivitas..."
                           class="w-full h-10 pl-10 pr-4 rounded-full bg-alpine-iceSoft border border-alpine-line text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue transition">
                </div>

                <!-- Profil Super Admin -->
                <div class="flex items-center gap-3 pl-1">
                    <div class="w-10 h-10 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-extrabold text-alpine-navy">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[11px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-5 sm:space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Hero Summary Banner -->
            <section class="relative overflow-hidden rounded-3xl bg-alpine-navy text-white p-6 sm:p-7 shadow-card">
                <img src="{{ asset('images/hero-summit.jpg') }}" alt="Audit Log" class="absolute inset-0 w-full h-full object-cover object-center opacity-25">
                <div class="absolute inset-0 bg-gradient-to-r from-[#06182F]/95 via-alpine-navy/85 to-alpine-blue/55"></div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="max-w-xl">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[10px] font-extrabold uppercase tracking-wider text-sky-100 mb-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            Keamanan &amp; Rekam Jejak
                        </span>
                        <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight leading-tight">Riwayat Log Keamanan &amp; Aktivitas</h2>
                        <p class="text-xs sm:text-sm text-slate-200/90 mt-1">Catatan kronologis tindakan yang dilakukan oleh admin, operator, dan mitra.</p>
                    </div>

                    <button type="button" onclick="openDateFilter()"
                            class="self-start sm:self-auto px-5 py-2.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 backdrop-blur-sm text-xs font-bold text-white transition cursor-pointer inline-flex items-center gap-2 shrink-0">
                        <svg class="w-4 h-4 text-sky-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="3"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                        <span>Filter Tanggal</span>
                    </button>
                </div>
            </section>

            <!-- Tabel Log Aktivitas Terbaru -->
            <section class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">

                <!-- Toolbar Card: Judul + Filter Status + Mobile Search -->
                <div class="p-5 sm:p-6 border-b border-alpine-line flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy">Log Aktivitas Terbaru</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan rekaman sistem secara real-time</p>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                        <!-- Search Mobile -->
                        <div class="relative lg:hidden">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                            </span>
                            <input id="auditSearchMobile" type="text" placeholder="Cari aktivitas..."
                                   class="w-full sm:w-56 h-10 pl-10 pr-4 rounded-full bg-alpine-iceSoft border border-alpine-line text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue transition">
                        </div>

                        <!-- Filter Pills -->
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" data-status-filter="all"
                                    class="audit-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-alpine-blue text-white shadow-sm transition cursor-pointer">
                                Semua
                            </button>
                            <button type="button" data-status-filter="sukses"
                                    class="audit-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-alpine-iceSoft text-slate-600 border border-alpine-line hover:bg-alpine-ice transition cursor-pointer">
                                Sukses
                            </button>
                            <button type="button" data-status-filter="peringatan"
                                    class="audit-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-alpine-iceSoft text-slate-600 border border-alpine-line hover:bg-alpine-ice transition cursor-pointer">
                                Peringatan
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-alpine-iceSoft text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="px-5 py-3.5 whitespace-nowrap">Waktu (WIB)</th>
                                <th class="px-5 py-3.5 whitespace-nowrap">Pengguna / Role</th>
                                <th class="px-5 py-3.5">Aktivitas / Deskripsi</th>
                                <th class="px-5 py-3.5 text-right whitespace-nowrap">Status</th>
                            </tr>
                        </thead>
                        <tbody id="auditTableBody" class="divide-y divide-alpine-line text-xs">

                            <tr class="audit-row hover:bg-alpine-iceSoft/60 transition" data-status="sukses">
                                <td class="px-5 py-4 text-slate-500 font-medium whitespace-nowrap">18 Nov 2026, 14:25</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-alpine-navy">Super Admin</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">admin@rimbarent.com</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700 min-w-[260px]">Menyetujui pendaftaran Mitra 'Outdoor Camp Bogor'</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                        Sukses
                                    </span>
                                </td>
                            </tr>

                            <tr class="audit-row hover:bg-alpine-iceSoft/60 transition" data-status="sukses">
                                <td class="px-5 py-4 text-slate-500 font-medium whitespace-nowrap">18 Nov 2026, 11:10</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-alpine-navy">Petugas Operator</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">operator@rintoo...</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700 min-w-[260px]">Melakukan konfirmasi pesanan sewa kode #RR-2026-081</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                        Sukses
                                    </span>
                                </td>
                            </tr>

                            <tr class="audit-row hover:bg-alpine-iceSoft/60 transition" data-status="sukses">
                                <td class="px-5 py-4 text-slate-500 font-medium whitespace-nowrap">17 Nov 2026, 16:40</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-alpine-navy">Super Admin</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">admin@rimbarent.com</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700 min-w-[260px]">Mengubah konfigurasi sistem (Penghapusan Komisi Sistem)</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                        Sukses
                                    </span>
                                </td>
                            </tr>

                            <tr class="audit-row hover:bg-alpine-iceSoft/60 transition" data-status="sukses">
                                <td class="px-5 py-4 text-slate-500 font-medium whitespace-nowrap">17 Nov 2026, 09:15</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-alpine-navy">Mitra Rental</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">partner@alamadv...</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700 min-w-[260px]">Memperbarui ketersediaan stok alat outdoor</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-bold">
                                        Sukses
                                    </span>
                                </td>
                            </tr>

                            <tr class="audit-row hover:bg-alpine-iceSoft/60 transition" data-status="peringatan">
                                <td class="px-5 py-4 text-slate-500 font-medium whitespace-nowrap">16 Nov 2026, 22:05</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <p class="font-extrabold text-alpine-navy">Sistem Otomatis</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">system@rimbarent.com</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-slate-700 min-w-[260px]">Gagal melakukan sinkronisasi pembayaran (Gateway Timeout)</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-block px-3.5 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold">
                                        Peringatan
                                    </span>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Footer Tabel & Pagination -->
                <div class="px-5 py-4 border-t border-alpine-line bg-alpine-iceSoft/40 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p id="auditCountInfo" class="text-xs text-slate-500 font-medium">Menampilkan 1–5 dari total 1.428 data log</p>

                    <div class="flex items-center gap-2">
                        <button type="button" class="w-9 h-9 rounded-full bg-alpine-blue text-xs font-extrabold text-white shadow-sm cursor-pointer">
                            1
                        </button>
                        <button type="button" class="w-9 h-9 rounded-full border border-alpine-line bg-white text-xs font-bold text-slate-600 hover:bg-alpine-ice transition cursor-pointer">
                            2
                        </button>
                    </div>
                </div>

            </section>

        </main>

    </div>

    <script>
        (function () {
            const rows = Array.from(document.querySelectorAll('.audit-row'));
            const filterBtns = Array.from(document.querySelectorAll('.audit-filter-btn'));
            const searchDesktop = document.getElementById('auditSearchDesktop');
            const searchMobile = document.getElementById('auditSearchMobile');
            const countInfo = document.getElementById('auditCountInfo');

            let activeStatus = 'all';
            let keyword = '';

            function applyFilter() {
                let visible = 0;
                rows.forEach((row) => {
                    const statusMatch = activeStatus === 'all' || row.dataset.status === activeStatus;
                    const textMatch = !keyword || row.textContent.toLowerCase().includes(keyword);
                    const show = statusMatch && textMatch;
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                if (countInfo) {
                    countInfo.textContent = `Menampilkan ${visible} data log${keyword || activeStatus !== 'all' ? ' (terfilter)' : ' dari total 1.428 data log'}`;
                }
            }

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeStatus = btn.dataset.statusFilter;
                    filterBtns.forEach((b) => {
                        const isActive = b === btn;
                        b.className = isActive
                            ? 'audit-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-alpine-blue text-white shadow-sm transition cursor-pointer'
                            : 'audit-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-alpine-iceSoft text-slate-600 border border-alpine-line hover:bg-alpine-ice transition cursor-pointer';
                    });
                    applyFilter();
                });
            });

            function onSearch(val) {
                keyword = val.trim().toLowerCase();
                if (searchDesktop && searchDesktop.value !== val) searchDesktop.value = val;
                if (searchMobile && searchMobile.value !== val) searchMobile.value = val;
                applyFilter();
            }

            if (searchDesktop) searchDesktop.addEventListener('input', (e) => onSearch(e.target.value));
            if (searchMobile) searchMobile.addEventListener('input', (e) => onSearch(e.target.value));

            window.openDateFilter = function () {
                if (typeof Swal === 'undefined') return;
                Swal.fire({
                    title: 'Filter Tanggal Log',
                    html: '<div class="text-left space-y-3 mt-2"><label class="block text-xs font-bold text-slate-600">Dari Tanggal<input id="swalDateFrom" type="date" class="mt-1 w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-sm outline-none focus:border-blue-600"></label><label class="block text-xs font-bold text-slate-600">Sampai Tanggal<input id="swalDateTo" type="date" class="mt-1 w-full px-3.5 py-2.5 rounded-2xl border border-slate-200 text-sm outline-none focus:border-blue-600"></label></div>',
                    showCancelButton: true,
                    confirmButtonText: 'Terapkan',
                    cancelButtonText: 'Batal',
                    customClass: { popup: 'alpine-swal', confirmButton: 'alpine-swal-confirm', cancelButton: 'alpine-swal-cancel' },
                    buttonsStyling: false,
                });
            };
        })();
    </script>
</body>
</html>
