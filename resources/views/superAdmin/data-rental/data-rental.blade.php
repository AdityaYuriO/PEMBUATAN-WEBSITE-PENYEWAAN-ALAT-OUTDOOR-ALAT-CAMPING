<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rental & Mitra — RimbaRent</title>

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

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Default: Card Layout (Mobile, Tablet, dan Mode Kartu Desktop) */
        #daftarMitra {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 1rem;
        }
        #headerTabel { display: none; }

        .mitra-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "mitra status"
                "lokasi lokasi"
                "owner owner"
                "aksi aksi";
            gap: 0.75rem;
            padding: 1.125rem;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            background: #ffffff;
            transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
        }
        .mitra-row:hover {
            border-color: rgba(28, 66, 46, 0.35);
            box-shadow: 0 6px 20px -10px rgba(20, 49, 34, 0.16);
        }

        .cell-no     { grid-area: no; display: none; }
        .cell-mitra  { grid-area: mitra; min-width: 0; }
        .cell-lokasi {
            grid-area: lokasi;
            min-width: 0;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 0.75rem;
            padding: 0.625rem 0.75rem;
        }
        .cell-owner  {
            grid-area: owner;
            min-width: 0;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 0.75rem;
            padding: 0.625rem 0.75rem;
        }
        .cell-status { grid-area: status; justify-self: end; align-self: start; }
        .cell-aksi   {
            grid-area: aksi;
            border-top: 1px solid #f1f5f9;
            padding-top: 0.75rem;
        }

        @media (min-width: 640px) {
            .mitra-row {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                grid-template-areas:
                    "mitra status"
                    "lokasi owner"
                    "aksi aksi";
            }
        }

        @media (min-width: 768px) {
            #daftarMitra {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* Desktop Mode Kartu: 3 Kolom */
        @media (min-width: 1280px) {
            #pembungkusMitra[data-view="card"] #daftarMitra {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 1rem;
            }

            /* Desktop Mode Tabel: 1 baris grid sejajar rapi */
            #pembungkusMitra[data-view="table"] #headerTabel {
                display: grid;
                grid-template-columns: 36px minmax(195px, 2fr) minmax(125px, 1.25fr) minmax(115px, 1.15fr) 108px 226px;
                gap: 0.625rem;
                align-items: center;
                padding: 0.625rem 0.75rem;
                border-bottom: 1px solid #e2e8f0;
                background: #f8fafc;
                border-radius: 0.75rem 0.75rem 0 0;
            }
            #pembungkusMitra[data-view="table"] #daftarMitra {
                grid-template-columns: minmax(0, 1fr);
                gap: 0;
                border-bottom: 1px solid #e2e8f0;
            }
            #pembungkusMitra[data-view="table"] .mitra-row {
                grid-template-columns: 36px minmax(195px, 2fr) minmax(125px, 1.25fr) minmax(115px, 1.15fr) 108px 226px;
                grid-template-areas: "no mitra lokasi owner status aksi";
                gap: 0.625rem;
                align-items: center;
                padding: 0.9rem 0.75rem;
                border: 0;
                border-bottom: 1px solid #f1f5f9;
                border-radius: 0;
                box-shadow: none;
                background: #ffffff;
            }
            #pembungkusMitra[data-view="table"] .mitra-row:last-child {
                border-bottom: 0;
            }
            #pembungkusMitra[data-view="table"] .mitra-row:hover {
                background: rgba(234, 242, 238, 0.45);
            }
            #pembungkusMitra[data-view="table"] .cell-no { display: block; }
            #pembungkusMitra[data-view="table"] .cell-lokasi,
            #pembungkusMitra[data-view="table"] .cell-owner {
                background: transparent;
                border: 0;
                padding: 0;
            }
            #pembungkusMitra[data-view="table"] .cell-status { justify-self: start; align-self: center; }
            #pembungkusMitra[data-view="table"] .cell-aksi {
                border-top: 0;
                padding-top: 0;
                justify-self: end;
            }
            #pembungkusMitra[data-view="table"] .cell-label { display: none; }
        }

        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .mitra-row { display: grid !important; break-inside: avoid; }
        }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

@php
    $totalMitra = $rental->count();
    $persen = fn (int $n): int => $totalMitra > 0 ? (int) round(($n / $totalMitra) * 100) : 0;

    // Hitung status pending langsung dari koleksi $rental (jika ada)
    $rentalPending = $rental->filter(fn ($r) => strtolower(trim($r->status ?? '')) === 'pending')->count();

    // Kumpulkan daftar provinsi unik untuk dropdown filter
    $daftarProvinsi = $rental->pluck('province')
        ->filter()
        ->map(fn ($p) => trim($p))
        ->unique()
        ->sort()
        ->values();

    // Palet warna avatar berdasarkan ID agar variatif & konsisten
    $avatarPalette = [
        'bg-emerald-100 text-emerald-700 border-emerald-200/70',
        'bg-amber-100 text-amber-700 border-amber-200/70',
        'bg-sky-100 text-sky-700 border-sky-200/70',
        'bg-teal-100 text-teal-700 border-teal-200/70',
        'bg-orange-100 text-orange-700 border-orange-200/70',
    ];

    $formatWa = function (?string $phone): ?string {
        if (! $phone) return null;
        $digits = preg_replace('/\D+/', '', $phone);
        if (! $digits) return null;
        if (str_starts_with($digits, '0')) return '62' . substr($digits, 1);
        if (str_starts_with($digits, '8')) return '62' . $digits;
        return $digits;
    };
@endphp

    <!-- ================= SIDEBAR ================= -->
    <div class="print:hidden">
        @include('layouts.superadmin-sidebar')
    </div>

    <!-- ================= KONTEN UTAMA ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header Atas -->
        <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">Data Rental &amp; Mitra</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1 truncate hidden sm:block">Kelola status operasional toko, data pemilik usaha, dan verifikasi mitra RimbaRent</p>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <button type="button" title="Notifikasi"
                        class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-amber-500 shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <div class="flex items-center gap-3 pl-2 sm:pl-3 border-l border-slate-200/80">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rimba-dark to-rimba-light text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1440px] w-full mx-auto">

            <!-- Header Khusus Cetak -->
            <div class="hidden print:block border-b-2 border-rimba-primary pb-3 mb-4">
                <p class="text-lg font-extrabold text-rimba-dark">RIMBARENT — Laporan Data Rental &amp; Mitra</p>
                <p class="text-xs text-slate-500">Dicetak pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <!-- Flash Alert -->
            @if (session('success'))
                <div data-flash class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif
            @if (session('error'))
                <div data-flash class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">!</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif

            <!-- Judul Halaman & Tombol Utilitas -->
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Mitra &amp; Kontrol Status Rental</h2>
                    <p class="text-xs text-slate-500 mt-1">Klik kartu status di bawah untuk menyaring cepat, atau ubah status akun owner langsung dari setiap baris.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <button type="button" id="btnExportCsv"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-xs font-bold text-slate-700 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Export CSV
                    </button>

                    {{-- <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-xs font-bold text-slate-700 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak
                    </button> --}}
                </div>
            </div>

            <!-- 4 Kartu Statistik Interaktif (Klik untuk Filter Cepat) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- Total Mitra -->
                <button type="button" data-status-card="semua"
                        class="stat-card text-left bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light text-white rounded-2xl p-5 shadow-sm hover:shadow-md transition cursor-pointer relative overflow-hidden group">
                    <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/10"></div>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-rimba-cream/80 uppercase tracking-wider">Total Mitra</p>
                        <span class="w-7 h-7 rounded-2xl bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4m-9 4v6"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-extrabold tracking-tight mt-2">{{ $totalMitra }}</p>
                    <p class="text-[11px] font-medium text-rimba-cream/80 mt-2">
                        Tampilkan semua mitra terdaftar →
                    </p>
                </button>

                <!-- Mitra Aktif -->
                <button type="button" data-status-card="aktif"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mitra Aktif</p>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">{{ $persen($rentalAktif) }}%</span>
                    </div>
                    <p class="text-3xl font-extrabold text-emerald-700 mt-2">{{ $rentalAktif }}</p>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2.5 overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $persen($rentalAktif) }}%"></div>
                    </div>
                    <p class="text-[11px] font-semibold text-emerald-600 mt-2">Tayang di katalog pengunjung</p>
                </button>

                <!-- Mitra Non-Aktif -->
                <button type="button" data-status-card="non-aktif"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-slate-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mitra Non-Aktif</p>
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-extrabold">{{ $persen($rentalNonaktif) }}%</span>
                    </div>
                    <p class="text-3xl font-extrabold text-slate-700 mt-2">{{ $rentalNonaktif }}</p>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2.5 overflow-hidden">
                        <div class="h-full bg-slate-500 rounded-full" style="width: {{ $persen($rentalNonaktif) }}%"></div>
                    </div>
                    <p class="text-[11px] font-semibold text-slate-500 mt-2">Tidak beroperasi sementara</p>
                </button>

                <!-- Mitra Banned -->
                <button type="button" data-status-card="banned"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rose-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mitra Diblokir</p>
                        <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 text-[10px] font-extrabold">{{ $persen($rentalBan) }}%</span>
                    </div>
                    <p class="text-3xl font-extrabold text-rose-600 mt-2">{{ $rentalBan }}</p>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2.5 overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full" style="width: {{ $persen($rentalBan) }}%"></div>
                    </div>
                    <p class="text-[11px] font-semibold text-rose-500 mt-2">Akses toko dibekukan</p>
                </button>
            </div>

            <!-- Alert Otomatis jika ada Mitra Pending -->
            @if ($rentalPending > 0)
                <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5 text-xs font-bold">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse shrink-0"></span>
                        <span>Ada <strong>{{ $rentalPending }} mitra</strong> berstatus Pending yang menunggu verifikasi.</span>
                    </div>
                    <button type="button" onclick="filterStatus('pending')"
                            class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-[11px] font-extrabold transition cursor-pointer">
                        Lihat Pending →
                    </button>
                </div>
            @endif

            <!-- ================= PANEL DATA MITRA ================= -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-6 shadow-sm space-y-5">

                <!-- Baris Judul + Toggle View -->
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Data Mitra &amp; Inventaris Toko</h3>
                        <p id="ringkasanToolbar" class="text-[11px] text-slate-400 mt-0.5">
                            Ubah status akun owner langsung dari tombol tindakan di setiap baris
                        </p>
                    </div>

                    <!-- Toggle Tampilan Tabel / Kartu (Desktop) -->
                    <div class="hidden xl:inline-flex items-center bg-slate-100 p-1 rounded-xl gap-1 print:hidden">
                        <button type="button" data-view-btn="table"
                                class="view-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-[11px] font-bold transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            Tabel
                        </button>
                        <button type="button" data-view-btn="card"
                                class="view-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-[11px] font-bold transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"/>
                            </svg>
                            Kartu
                        </button>
                    </div>
                </div>

                <!-- Baris Filter Tab + Pencarian + Provinsi + Sort -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 print:hidden">
                    <!-- Tab Status dengan Badge Jumlah -->
                    <div class="bg-slate-100 p-1 rounded-xl flex items-center gap-1 overflow-x-auto no-scrollbar text-xs font-bold text-slate-600 shrink-0">
                        <button type="button" data-tab="semua" onclick="filterStatus('semua')"
                                class="tab-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl whitespace-nowrap transition cursor-pointer">
                            <span>Semua</span>
                            <span class="tab-count px-1.5 py-0.2 rounded-2xl text-[10px] font-extrabold">{{ $totalMitra }}</span>
                        </button>
                        <button type="button" data-tab="aktif" onclick="filterStatus('aktif')"
                                class="tab-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl whitespace-nowrap transition cursor-pointer">
                            <span>Aktif</span>
                            <span class="tab-count px-1.5 py-0.2 rounded-2xl text-[10px] font-extrabold">0</span>
                        </button>
                        @if ($rentalPending > 0)
                            <button type="button" data-tab="pending" onclick="filterStatus('pending')"
                                    class="tab-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl whitespace-nowrap transition cursor-pointer">
                                <span>Pending</span>
                                <span class="tab-count px-1.5 py-0.2 rounded-2xl text-[10px] font-extrabold">{{ $rentalPending }}</span>
                            </button>
                        @endif
                        <button type="button" data-tab="non-aktif" onclick="filterStatus('non-aktif')"
                                class="tab-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl whitespace-nowrap transition cursor-pointer">
                            <span>Non-Aktif</span>
                            <span class="tab-count px-1.5 py-0.2 rounded-2xl text-[10px] font-extrabold">0</span>
                        </button>
                        <button type="button" data-tab="banned" onclick="filterStatus('banned')"
                                class="tab-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl whitespace-nowrap transition cursor-pointer">
                            <span>Banned</span>
                            <span class="tab-count px-1.5 py-0.2 rounded-2xl text-[10px] font-extrabold">0</span>
                        </button>
                    </div>

                    <!-- Kontrol Pencarian, Provinsi, Urutkan -->
                    <div class="flex flex-wrap items-center gap-2 flex-1 lg:justify-end">
                        <div class="relative flex-1 min-w-[200px] lg:max-w-[260px]">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                                </svg>
                            </span>
                            <input type="text" id="cariMitra" autocomplete="off"
                                   placeholder="Cari mitra, kode, kota, owner... (/)"
                                   class="w-full h-9 pl-8 pr-8 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary transition">
                            <button type="button" id="clearSearchBtn" title="Hapus pencarian"
                                    class="hidden absolute inset-y-0 right-0 pr-2.5 items-center text-slate-400 hover:text-slate-700 text-xs font-extrabold cursor-pointer">
                                ✕
                            </button>
                        </div>

                        @if ($daftarProvinsi->isNotEmpty())
                            <select id="filterProvinsi"
                                    class="h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary transition cursor-pointer">
                                <option value="">Semua Provinsi</option>
                                @foreach ($daftarProvinsi as $prov)
                                    <option value="{{ strtolower($prov) }}">{{ $prov }}</option>
                                @endforeach
                            </select>
                        @endif

                        <select id="urutkanMitra"
                                class="h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary transition cursor-pointer">
                            <option value="default">Urutan Default</option>
                            <option value="nama-asc">Nama A → Z</option>
                            <option value="nama-desc">Nama Z → A</option>
                            <option value="owner-asc">Owner A → Z</option>
                            <option value="kota-asc">Kota A → Z</option>
                        </select>

                        <button type="button" id="btnResetFilter"
                                class="hidden h-9 px-3 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[11px] font-extrabold text-rose-600 transition cursor-pointer">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- ================= PEMBUNGKUS DAFTAR (TABEL / KARTU) ================= -->
                <div id="pembungkusMitra" data-view="table">
                    <!-- Header Tabel (Hanya muncul di desktop xl+ saat Mode Tabel) -->
                    <div id="headerTabel" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                        <div>No</div>
                        <div>Nama Mitra Rental</div>
                        <div>Lokasi Usaha</div>
                        <div>Owner</div>
                        <div>Status</div>
                        <div class="text-right">Aksi Kontrol Status</div>
                    </div>

                    <!-- Daftar Baris / Kartu Mitra -->
                    <div id="daftarMitra">
                        @foreach ($rental as $rtl)
                            @php
                                $owner = $rtl->owner ?? null;
                                $ownerId = $rtl->owner_id ?? $owner?->id;
                                $ownerNama = $owner?->nama_lengkap ?: '-';
                                $ownerWa = $formatWa($owner?->no_tel ?? null);

                                $rawStatus = strtolower(trim($rtl->status ?? ''));
                                $statusNorm = $rawStatus === 'blokir' ? 'banned' : $rawStatus;

                                [$badgeClass, $dotClass, $labelStatus, $pulse] = match ($statusNorm) {
                                    'aktif'     => ['bg-emerald-100/90 text-emerald-700', 'bg-emerald-600', 'Aktif',     true],
                                    'pending'   => ['bg-amber-100/90 text-amber-700',     'bg-amber-500',   'Pending',   true],
                                    'non-aktif' => ['bg-slate-200/80 text-slate-600',     'bg-slate-500',   'Non-Aktif', false],
                                    'banned'    => ['bg-rose-100/90 text-rose-700',       'bg-rose-600',    'Banned',    false],
                                    default     => ['bg-slate-100 text-slate-500',        'bg-slate-400',   ucfirst($rawStatus ?: '-'), false],
                                };

                                // Inisial dinamis dari nama usaha
                                $inisial = collect(explode(' ', trim($rtl->nama_usaha ?? '')))
                                    ->filter()->take(2)
                                    ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                    ->implode('') ?: 'RT';
                                $avatarClass = $avatarPalette[($rtl->id ?? $loop->index) % count($avatarPalette)];

                                $lokasiQuery = trim(implode(' ', array_filter([$rtl->nama_usaha, $rtl->regency, $rtl->province])));
                                $searchIndex = strtolower(implode(' ', array_filter([
                                    $rtl->nama_usaha,
                                    $rtl->kode_rental,
                                    $rtl->province,
                                    $rtl->regency,
                                    $ownerNama,
                                ])));
                            @endphp

                            <article class="mitra-row"
                                     data-idx="{{ $loop->index }}"
                                     data-status="{{ $statusNorm }}"
                                     data-provinsi="{{ strtolower(trim($rtl->province ?? '')) }}"
                                     data-nama="{{ strtolower($rtl->nama_usaha ?? '') }}"
                                     data-kode="{{ $rtl->kode_rental ?? '' }}"
                                     data-nama-asli="{{ $rtl->nama_usaha ?? '' }}"
                                     data-prov-asli="{{ $rtl->province ?? '' }}"
                                     data-kota-asli="{{ $rtl->regency ?? '' }}"
                                     data-owner-asli="{{ $ownerNama }}"
                                     data-status-label="{{ $labelStatus }}"
                                     data-owner="{{ strtolower($ownerNama) }}"
                                     data-kota="{{ strtolower($rtl->regency ?? '') }}"
                                     data-search="{{ $searchIndex }}">

                                <!-- 1. No (Mode Tabel) -->
                                <div class="cell-no text-xs font-bold text-slate-400 nomor-urut"></div>

                                <!-- 2. Mitra Rental -->
                                <div class="cell-mitra flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl border {{ $avatarClass }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-[13px] font-extrabold text-slate-900 truncate" title="{{ $rtl->nama_usaha }}">
                                            {{ $rtl->nama_usaha }}
                                        </p>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="text-[10px] font-mono font-bold text-slate-400 truncate">{{ $rtl->kode_rental }}</span>
                                            <button type="button"
                                                    data-copy="{{ $rtl->kode_rental }}"
                                                    title="Salin kode rental"
                                                    class="copy-btn text-[9px] font-bold text-slate-400 hover:text-rimba-primary transition cursor-pointer print:hidden">
                                                Salin
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. Lokasi Usaha -->
                                <div class="cell-lokasi">
                                    <p class="cell-label text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Lokasi</p>
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $rtl->regency ?: '-' }}</p>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="text-[10px] text-slate-400 truncate">{{ $rtl->province ?: '-' }}</span>
                                        @if ($rtl->regency || $rtl->province)
                                            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lokasiQuery) }}"
                                               target="_blank" rel="noopener"
                                               title="Buka di Google Maps"
                                               class="text-[10px] font-extrabold text-rimba-primary hover:underline shrink-0 print:hidden">
                                                Maps ↗
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- 4. Owner -->
                                <div class="cell-owner">
                                    <p class="cell-label text-[9px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Owner</p>
                                    <p class="text-xs font-extrabold text-slate-900 truncate" title="{{ $ownerNama }}">{{ $ownerNama }}</p>
                                    @if ($ownerWa)
                                        <a href="https://wa.me/{{ $ownerWa }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center gap-1 text-[10px] font-extrabold text-rimba-coral hover:underline mt-0.5 print:hidden">
                                            WA Owner ↗
                                        </a>
                                    @else
                                        <span class="text-[10px] text-slate-400">{{ $ownerId ? 'ID Owner #' . $ownerId : 'Belum terhubung' }}</span>
                                    @endif
                                </div>

                                <!-- 5. Status -->
                                <div class="cell-status">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold whitespace-nowrap {{ $badgeClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dotClass }} {{ $pulse ? 'animate-pulse' : '' }}"></span>
                                        {{ $labelStatus }}
                                    </span>
                                </div>

                                <!-- 6. Aksi Kontrol Status -->
                                <div class="cell-aksi print:hidden">
                                    <div class="flex flex-wrap items-center justify-end gap-1.5">
                                        <a href="{{ route('detail.data.rental', $rtl->id) }}"
                                           class="px-2.5 py-1.5 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-slate-700 font-bold text-[11px] transition">
                                            Detail
                                        </a>

                                        @if ($ownerId)
                                            @if ($statusNorm !== 'aktif')
                                                <button type="button"
                                                        data-status="aktif"
                                                        data-action="{{ route('status.aktif', $ownerId) }}"
                                                        data-mitra="{{ $rtl->nama_usaha }}"
                                                        data-owner="{{ $ownerNama }}"
                                                        class="btn-status px-2.5 py-1.5 rounded-2xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200/70 hover:border-emerald-600 font-bold text-[11px] transition cursor-pointer">
                                                    Aktifkan
                                                </button>
                                            @endif
                                            @if ($statusNorm !== 'non-aktif')
                                                <button type="button"
                                                        data-status="non-aktif"
                                                        data-action="{{ route('status.nonaktif', $ownerId) }}"
                                                        data-mitra="{{ $rtl->nama_usaha }}"
                                                        data-owner="{{ $ownerNama }}"
                                                        class="btn-status px-2.5 py-1.5 rounded-2xl bg-amber-50 hover:bg-amber-600 text-amber-700 hover:text-white border border-amber-200/70 hover:border-amber-600 font-bold text-[11px] transition cursor-pointer">
                                                    Nonaktif
                                                </button>
                                            @endif
                                            @if ($statusNorm !== 'banned')
                                                <button type="button"
                                                        data-status="banned"
                                                        data-action="{{ route('status.banned', $ownerId) }}"
                                                        data-mitra="{{ $rtl->nama_usaha }}"
                                                        data-owner="{{ $ownerNama }}"
                                                        class="btn-status px-2.5 py-1.5 rounded-2xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200/70 hover:border-rose-600 font-bold text-[11px] transition cursor-pointer">
                                                    Banned
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- State Kosong saat filter/search tidak cocok -->
                    <div id="barisKosong" class="hidden py-14 px-6 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200 mt-4 space-y-2.5">
                        <div class="w-12 h-12 rounded-2xl bg-white border border-slate-200 text-slate-400 mx-auto flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-extrabold text-slate-700">Mitra tidak ditemukan</p>
                        <p class="text-xs text-slate-400">Tidak ada data rental yang cocok dengan filter atau kata kunci pencarian saat ini.</p>
                        <button type="button" onclick="resetSemuaFilter()"
                                class="mt-1 px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                            Reset Semua Filter
                        </button>
                    </div>
                </div>

                <!-- Footer Tabel: Per Halaman + Info + Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2 print:hidden">
                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500">
                        <p id="infoHalaman" class="font-medium">Menampilkan data mitra terdaftar</p>
                        <span class="text-slate-300 hidden sm:inline">•</span>
                        <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-500">
                            <span>Tampilkan</span>
                            <select id="perHalaman"
                                    class="h-8 px-2 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 cursor-pointer">
                                <option value="8" selected>8</option>
                                <option value="15">15</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="all">Semua</option>
                            </select>
                            <span>/ hal</span>
                        </label>
                    </div>

                    <div id="paginasi" class="flex flex-wrap items-center gap-1.5"></div>
                </div>
            </section>
        </main>
    </div>

    <!-- ================= MODAL UBAH STATUS (AKTIF / NON-AKTIF / BANNED) ================= -->
    <div id="modalStatus" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 print:hidden">
        <form id="formStatus" action="#" method="POST" novalidate class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" id="inputStatus">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="modalStatusJudul" class="text-base font-extrabold text-slate-900">Ubah Status Mitra</h3>
                    <p id="modalStatusDesc" class="text-xs text-slate-500 mt-1 leading-relaxed"></p>
                </div>
                <button type="button" id="tutupStatus" class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-slate-200 font-bold text-slate-700 cursor-pointer shrink-0">✕</button>
            </div>

            <div id="alasanWrapper" class="space-y-3">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alasan Cepat</p>
                    <div id="quickReasonWrap" class="flex flex-wrap gap-1.5"></div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="catatanStatus" class="text-xs font-bold text-slate-700">
                            Catatan Admin <span class="text-rose-500">*</span>
                        </label>
                        <span id="charCount" class="text-[10px] font-semibold text-slate-400">0 / 500</span>
                    </div>
                    <textarea id="catatanStatus" name="catatan" rows="3" maxlength="500"
                              placeholder="Tulis alasan perubahan status..."
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary resize-none"></textarea>
                    <p id="errorCatatan" class="hidden text-[11px] font-bold text-rose-600 mt-1">
                        Catatan wajib diisi minimal 5 karakter.
                    </p>
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" id="batalStatus" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 cursor-pointer">Batal</button>
                <button type="submit" id="btnSimpanStatus" class="px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>

    <!-- ================= TOAST NOTIFIKASI ================= -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-rimba-dark text-white text-xs font-bold shadow-xl print:hidden">
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <!-- ================= JAVASCRIPT INTERAKTIF ================= -->
    <script>
        const daftarEl        = document.getElementById('daftarMitra');
        const pembungkusEl    = document.getElementById('pembungkusMitra');
        const inputCari       = document.getElementById('cariMitra');
        const clearSearchBtn  = document.getElementById('clearSearchBtn');
        const selectProvinsi  = document.getElementById('filterProvinsi');
        const selectUrutkan   = document.getElementById('urutkanMitra');
        const selectPerHal    = document.getElementById('perHalaman');
        const btnResetFilter  = document.getElementById('btnResetFilter');
        const semuaBaris      = Array.from(daftarEl.querySelectorAll('.mitra-row'));

        let statusAktif   = 'semua';
        let halaman       = 1;
        let barisCocok    = [];

        // -------- 1. Toast --------
        let toastTimer = null;
        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toastText').textContent = msg;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2600);
        }

        // Auto-sembunyikan flash alert setelah 5 detik
        setTimeout(() => {
            document.querySelectorAll('[data-flash]').forEach(el => {
                el.style.transition = 'opacity 300ms ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 320);
            });
        }, 5000);

        // -------- 2. Salin Kode Rental --------
        async function copyToClipboard(text) {
            try {
                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(text);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    ta.remove();
                }
                showToast('Kode disalin: ' + text);
            } catch {
                showToast('Gagal menyalin teks.');
            }
        }

        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', () => copyToClipboard(btn.dataset.copy));
        });

        // -------- 3. Toggle Mode Tabel / Kartu (Desktop) --------
        function terapkanView(mode) {
            const valid = mode === 'card' ? 'card' : 'table';
            pembungkusEl.dataset.view = valid;
            localStorage.setItem('rimba_rental_view', valid);

            document.querySelectorAll('.view-btn').forEach(btn => {
                const aktif = btn.dataset.viewBtn === valid;
                btn.classList.toggle('bg-white', aktif);
                btn.classList.toggle('text-rimba-primary', aktif);
                btn.classList.toggle('shadow-sm', aktif);
                btn.classList.toggle('text-slate-500', !aktif);
            });
        }

        document.querySelectorAll('.view-btn').forEach(btn => {
            btn.addEventListener('click', () => terapkanView(btn.dataset.viewBtn));
        });
        terapkanView(localStorage.getItem('rimba_rental_view') || 'table');

        // -------- 4. Hitung Jumlah Status pada Tab --------
        function perbaruiBadgeTab() {
            const hitung = { semua: semuaBaris.length, aktif: 0, pending: 0, 'non-aktif': 0, banned: 0 };
            semuaBaris.forEach(r => {
                const st = r.dataset.status;
                if (hitung[st] !== undefined) hitung[st]++;
            });

            document.querySelectorAll('.tab-btn').forEach(btn => {
                const st = btn.dataset.tab;
                const badge = btn.querySelector('.tab-count');
                if (badge && hitung[st] !== undefined) badge.textContent = hitung[st];
            });
        }

        // -------- 5. Highlight Tab & Kartu Statistik Aktif --------
        function updateVisualAktif() {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                const aktif = btn.dataset.tab === statusAktif;
                btn.classList.toggle('bg-rimba-primary', aktif);
                btn.classList.toggle('text-white', aktif);
                btn.classList.toggle('shadow-sm', aktif);
                btn.classList.toggle('hover:text-slate-900', !aktif);

                const badge = btn.querySelector('.tab-count');
                if (badge) {
                    badge.classList.toggle('bg-white/20', aktif);
                    badge.classList.toggle('text-white', aktif);
                    badge.classList.toggle('bg-slate-200/80', !aktif);
                    badge.classList.toggle('text-slate-600', !aktif);
                }
            });

            document.querySelectorAll('.stat-card').forEach(card => {
                const aktif = card.dataset.statusCard === statusAktif;
                const isTotal = card.dataset.statusCard === 'semua';
                card.classList.toggle('ring-2', aktif);
                card.classList.toggle('ring-rimba-primary', aktif && !isTotal);
                card.classList.toggle('ring-rimba-dark', aktif && isTotal);
                card.classList.toggle('ring-offset-2', aktif);
            });
        }

        // -------- 6. Filter + Sort + Pagination --------
        function filterStatus(status) {
            statusAktif = status;
            updateVisualAktif();
            terapkanFilter(true);
        }

        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', () => {
                filterStatus(card.dataset.statusCard);
                pembungkusEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        });

        function resetSemuaFilter() {
            statusAktif = 'semua';
            inputCari.value = '';
            if (selectProvinsi) selectProvinsi.value = '';
            selectUrutkan.value = 'default';
            updateVisualAktif();
            terapkanFilter(true);
            showToast('Semua filter direset');
        }
        btnResetFilter.addEventListener('click', resetSemuaFilter);

        function terapkanFilter(resetHalaman = true) {
            if (resetHalaman) halaman = 1;

            const kata = inputCari.value.trim().toLowerCase();
            const prov = selectProvinsi ? selectProvinsi.value : '';
            const sort = selectUrutkan.value;
            const perVal = selectPerHal.value;
            const perHal = perVal === 'all' ? Math.max(1, semuaBaris.length) : parseInt(perVal, 10);

            clearSearchBtn.classList.toggle('hidden', kata === '');
            clearSearchBtn.classList.toggle('flex', kata !== '');

            const adaFilter = statusAktif !== 'semua' || kata !== '' || prov !== '' || sort !== 'default';
            btnResetFilter.classList.toggle('hidden', !adaFilter);

            barisCocok = semuaBaris.filter(row => {
                const okStatus = statusAktif === 'semua' || row.dataset.status === statusAktif;
                const okCari   = kata === '' || row.dataset.search.includes(kata);
                const okProv   = prov === '' || row.dataset.provinsi === prov;
                return okStatus && okCari && okProv;
            });

            // Urutkan
            barisCocok.sort((a, b) => {
                switch (sort) {
                    case 'nama-asc':  return a.dataset.nama.localeCompare(b.dataset.nama, 'id');
                    case 'nama-desc': return b.dataset.nama.localeCompare(a.dataset.nama, 'id');
                    case 'owner-asc': return a.dataset.owner.localeCompare(b.dataset.owner, 'id');
                    case 'kota-asc':  return a.dataset.kota.localeCompare(b.dataset.kota, 'id');
                    default:          return Number(a.dataset.idx) - Number(b.dataset.idx);
                }
            });

            // Sembunyikan semua baris lalu susun ulang yang cocok sesuai urutan sort
            semuaBaris.forEach(r => r.style.display = 'none');
            barisCocok.forEach(r => daftarEl.appendChild(r));

            const total = barisCocok.length;
            const totalHalaman = Math.max(1, Math.ceil(total / perHal));
            if (halaman > totalHalaman) halaman = totalHalaman;

            const mulai = (halaman - 1) * perHal;
            barisCocok.slice(mulai, mulai + perHal).forEach((row, i) => {
                row.style.display = '';
                const noEl = row.querySelector('.nomor-urut');
                if (noEl) noEl.textContent = mulai + i + 1;
            });

            document.getElementById('barisKosong').classList.toggle('hidden', total > 0);

            document.getElementById('infoHalaman').textContent = total > 0
                ? `Menampilkan ${mulai + 1}–${Math.min(mulai + perHal, total)} dari ${total} mitra`
                : 'Tidak ada data mitra';

            document.getElementById('ringkasanToolbar').textContent = adaFilter
                ? `${total} dari ${semuaBaris.length} mitra cocok dengan filter aktif`
                : 'Ubah status akun owner langsung dari tombol tindakan di setiap baris';

            renderPaginasi(totalHalaman, total > 0);
        }

        function gantiHalaman(nomor) {
            halaman = nomor;
            terapkanFilter(false);
            pembungkusEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function renderPaginasi(totalHalaman, adaData) {
            const wadah = document.getElementById('paginasi');
            if (!adaData) {
                wadah.innerHTML = '';
                return;
            }

            const tombol = (label, tujuan, aktif = false, nonaktif = false) => {
                let cls = 'px-3 py-1.5 rounded-2xl text-xs font-bold transition ';
                if (aktif)         cls += 'bg-rimba-primary text-white shadow-sm';
                else if (nonaktif) cls += 'border border-slate-200 bg-white text-slate-300 cursor-not-allowed';
                else               cls += 'border border-slate-200 bg-white text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary hover:border-rimba-primary/30 cursor-pointer';

                return nonaktif
                    ? `<button type="button" disabled class="${cls}">${label}</button>`
                    : `<button type="button" onclick="gantiHalaman(${tujuan})" class="${cls}">${label}</button>`;
            };

            const daftar = [];
            for (let i = 1; i <= totalHalaman; i++) {
                if (i === 1 || i === totalHalaman || Math.abs(i - halaman) <= 1) {
                    daftar.push(i);
                } else if (daftar[daftar.length - 1] !== '...') {
                    daftar.push('...');
                }
            }

            let html = tombol('‹ Prev', halaman - 1, false, halaman === 1);
            daftar.forEach(n => {
                html += n === '...'
                    ? '<span class="px-1 text-xs text-slate-400">…</span>'
                    : tombol(n, n, n === halaman);
            });
            html += tombol('Next ›', halaman + 1, false, halaman === totalHalaman);
            wadah.innerHTML = html;
        }

        inputCari.addEventListener('input', () => terapkanFilter(true));
        clearSearchBtn.addEventListener('click', () => {
            inputCari.value = '';
            inputCari.focus();
            terapkanFilter(true);
        });
        if (selectProvinsi) selectProvinsi.addEventListener('change', () => terapkanFilter(true));
        selectUrutkan.addEventListener('change', () => terapkanFilter(true));
        selectPerHal.addEventListener('change', () => terapkanFilter(true));

        // -------- 7. Export CSV (sesuai filter aktif) --------
        document.getElementById('btnExportCsv').addEventListener('click', () => {
            if (barisCocok.length === 0) {
                showToast('Tidak ada data untuk diekspor.');
                return;
            }
            const esc = v => `"${String(v ?? '').replace(/"/g, '""')}"`;
            const header = ['No', 'Kode Rental', 'Nama Usaha', 'Provinsi', 'Kota/Kabupaten', 'Owner', 'Status'];
            const lines = [header.map(esc).join(',')];

            barisCocok.forEach((r, idx) => {
                lines.push([
                    idx + 1,
                    r.dataset.kode,
                    r.dataset.namaAsli,
                    r.dataset.provAsli,
                    r.dataset.kotaAsli,
                    r.dataset.ownerAsli,
                    r.dataset.statusLabel,
                ].map(esc).join(','));
            });

            const blob = new Blob(['\uFEFF' + lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            const tgl = new Date().toISOString().slice(0, 10);
            a.href = url;
            a.download = `data-rental-rimbarent-${tgl}.csv`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
            showToast(`Berhasil export ${barisCocok.length} mitra ke CSV`);
        });

        // -------- 8. Modal Ubah Status Akun Owner --------
        const modalStatus     = document.getElementById('modalStatus');
        const formStatus      = document.getElementById('formStatus');
        const inputStatus     = document.getElementById('inputStatus');
        const catatanStatus   = document.getElementById('catatanStatus');
        const errorCatatan    = document.getElementById('errorCatatan');
        const alasanWrapper   = document.getElementById('alasanWrapper');
        const quickReasonWrap = document.getElementById('quickReasonWrap');
        const charCount       = document.getElementById('charCount');
        const btnSimpanStatus = document.getElementById('btnSimpanStatus');

        const buatKonfigStatus = (mitra, owner) => ({
            aktif: {
                judul: 'Aktifkan Mitra Rental',
                desc: `Akun owner ${owner} (${mitra}) akan diaktifkan kembali sehingga toko dapat beroperasi.`,
                btnTeks: 'Ya, Aktifkan',
                btnWarna: 'bg-emerald-600 hover:bg-emerald-700',
                wajibCatatan: false,
                alasan: [],
            },
            'non-aktif': {
                judul: 'Nonaktifkan Sementara',
                desc: `Akses akun owner ${owner} (${mitra}) akan ditangguhkan sementara.`,
                btnTeks: 'Simpan & Nonaktifkan',
                btnWarna: 'bg-amber-600 hover:bg-amber-700',
                wajibCatatan: true,
                alasan: [
                    'Dokumen identitas / toko perlu diperbarui',
                    'Permintaan nonaktif sementara dari owner',
                    'Toko sedang tutup / perbaikan inventaris',
                    'Data alamat atau kontak belum valid',
                ],
            },
            banned: {
                judul: 'Banned Mitra Rental',
                desc: `Akses akun owner ${owner} (${mitra}) akan diblokir dari platform RimbaRent.`,
                btnTeks: 'Ya, Banned Akun',
                btnWarna: 'bg-rose-600 hover:bg-rose-700',
                wajibCatatan: true,
                alasan: [
                    'Pelanggaran berat syarat & ketentuan mitra',
                    'Identitas atau legalitas usaha tidak valid',
                    'Keluhan pelanggan berulang tanpa penyelesaian',
                ],
            },
        });

        let activeCfg = null;

        function tutupModalStatus() {
            modalStatus.classList.add('hidden');
            modalStatus.classList.remove('flex');
            activeCfg = null;
        }

        document.querySelectorAll('.btn-status').forEach(btn => {
            btn.addEventListener('click', () => {
                const st    = btn.dataset.status;
                const mitra = btn.dataset.mitra || 'Mitra';
                const owner = btn.dataset.owner || 'Owner';
                const cfg   = buatKonfigStatus(mitra, owner)[st];
                if (!cfg) return;
                activeCfg = cfg;

                formStatus.action = btn.dataset.action;
                inputStatus.value = st;
                document.getElementById('modalStatusJudul').textContent = cfg.judul;
                document.getElementById('modalStatusDesc').textContent = cfg.desc;

                btnSimpanStatus.disabled = false;
                btnSimpanStatus.textContent = cfg.btnTeks;
                btnSimpanStatus.className = 'px-4 py-2 rounded-xl text-white text-xs font-extrabold cursor-pointer ' + cfg.btnWarna;

                alasanWrapper.classList.toggle('hidden', !cfg.wajibCatatan);
                catatanStatus.disabled = !cfg.wajibCatatan;
                catatanStatus.value = '';
                charCount.textContent = '0 / 500';
                errorCatatan.classList.add('hidden');

                quickReasonWrap.innerHTML = '';
                cfg.alasan.forEach(txt => {
                    const chip = document.createElement('button');
                    chip.type = 'button';
                    chip.textContent = txt;
                    chip.className = 'px-2.5 py-1 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-[10px] font-semibold text-slate-600 transition cursor-pointer';
                    chip.addEventListener('click', () => {
                        catatanStatus.value = txt;
                        charCount.textContent = `${txt.length} / 500`;
                        errorCatatan.classList.add('hidden');
                        catatanStatus.focus();
                    });
                    quickReasonWrap.appendChild(chip);
                });

                modalStatus.classList.remove('hidden');
                modalStatus.classList.add('flex');
                if (cfg.wajibCatatan) setTimeout(() => catatanStatus.focus(), 50);
            });
        });

        catatanStatus.addEventListener('input', () => {
            charCount.textContent = `${catatanStatus.value.length} / 500`;
            if (catatanStatus.value.trim().length >= 5) errorCatatan.classList.add('hidden');
        });

        formStatus.addEventListener('submit', e => {
            if (activeCfg?.wajibCatatan && catatanStatus.value.trim().length < 5) {
                e.preventDefault();
                errorCatatan.classList.remove('hidden');
                catatanStatus.focus();
                return;
            }
            btnSimpanStatus.disabled = true;
            btnSimpanStatus.textContent = 'Menyimpan...';
        });

        document.getElementById('tutupStatus').addEventListener('click', tutupModalStatus);
        document.getElementById('batalStatus').addEventListener('click', tutupModalStatus);
        modalStatus.addEventListener('click', e => { if (e.target === modalStatus) tutupModalStatus(); });

        // -------- 9. Shortcut Keyboard (/ cari, Esc tutup modal/clear) --------
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                if (!modalStatus.classList.contains('hidden')) {
                    tutupModalStatus();
                } else if (document.activeElement === inputCari && inputCari.value !== '') {
                    inputCari.value = '';
                    terapkanFilter(true);
                }
            } else if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
                e.preventDefault();
                inputCari.focus();
            }
        });

        // Inisialisasi awal
        perbaruiBadgeTab();
        updateVisualAktif();
        terapkanFilter(true);
    </script>
</body>
</html>
