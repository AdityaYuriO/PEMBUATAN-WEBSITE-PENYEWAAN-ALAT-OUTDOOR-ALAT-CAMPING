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
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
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
                        }
                    },
                    boxShadow: {
                        card: '0 1px 2px rgba(20, 49, 34, 0.03), 0 4px 16px rgba(20, 49, 34, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @php
        $pendingVerifikasi = $jumlahPending ?? 0;

        $awalBulan  = \Carbon\Carbon::now()->startOfMonth()->format('d');
        $akhirBulan = \Carbon\Carbon::now()->endOfMonth()->locale('id')->translatedFormat('d F Y');
        $periodeAktif = $awalBulan . ' – ' . $akhirBulan;
    @endphp

    <!-- SIDEBAR -->
    @include('layouts.superadmin-sidebar')

    <!-- KONTEN KANAN -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white border-b border-stone-200/80 px-6 lg:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-stone-900 tracking-tight truncate">Dashboard Super Admin</h1>
                <p class="text-xs text-stone-400 mt-0.5 truncate">Ringkasan keuangan, moderasi, dan kontrol seluruh platform RimbaRent</p>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <!-- Notifikasi (statis) -->
                <button type="button"
                        aria-label="Notifikasi"
                        class="relative w-10 h-10 rounded-full bg-white border border-stone-200 hover:bg-stone-50 flex items-center justify-center text-amber-500 transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12 22a2.5 2.5 0 002.45-2h-4.9A2.5 2.5 0 0012 22zm6.36-5L17 15.64V11a5 5 0 00-4-4.9V5a1 1 0 10-2 0v1.1A5 5 0 007 11v4.64L5.64 17A1 1 0 006.35 18.7h11.3a1 1 0 00.71-1.7z"/>
                    </svg>
                    <span class="w-2.5 h-2.5 rounded-full bg-rimba-coral border-2 border-white absolute top-1.5 right-1.5"></span>
                </button>

                <!-- Profil Super Admin -->
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SU', 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-bold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[11px] text-stone-400">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Workspace -->
        <main class="p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-6">

            <!-- Greeting + Periode -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-rimba-dark tracking-tight">
                        Selamat datang, {{ Auth::user()->name ?? 'Super Admin' }}
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-500 mt-1">
                        Pantau aktivitas sewa, pencairan saldo mitra, pembayaran Midtrans, dan sengketa dalam satu layar.
                    </p>
                </div>

                <div class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-stone-200/90 shadow-sm text-xs font-semibold text-stone-700 whitespace-nowrap tabular">
                    <svg class="w-4 h-4 text-rimba-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <span>{{ $periodeAktif }}</span>
                </div>
            </div>

            <!-- 4 Kartu Statistik Utama -->
            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <!-- Card 2: Total Pengguna -->
                <a href="{{ route('superadmin.pengguna') }}"
                   class="group bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:border-rimba-primary/40 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pengguna</p>
                        <span class="w-8 h-8 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 tracking-tight">
                        {{ $jumlahUser }}
                    </p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        {{-- <span>{{ number_format($<span>{{ number_format($pertumbuhanTrx, 1, ',', '.') }}% dari bulan lalu</span>, 1, ',', '.') }}% dari bulan lalu</span> --}}
                    </p>
                </a>

                <!-- Card 3: Transaksi Bulan Ini -->
                <a href="{{ Route::has('superadmin.transaksi') ? route('superadmin.transaksi') : '#' }}"
                   class="group bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:border-rimba-primary/40 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Transaksi Bulan Ini</p>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 tracking-tight">
                        {{ $jumlahTransaksi }}
                    </p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        {{-- <span>{{ number_format($pertumbuhanTrx, 1, ',', '.') }}% dari bulan lalu</span> --}}
                    </p>
                </a>

                <!-- Card 4: Pendapatan Bersih Platform -->
                <a href="{{ route('superadmin.laporan') }}"
                   class="group bg-rimba-primary text-white rounded-2xl border border-rimba-dark p-5 shadow-sm hover:bg-rimba-light transition">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[10px] font-bold text-emerald-200/80 uppercase tracking-wider">Pendapatan Platform</p>
                        <span class="w-8 h-8 rounded-xl bg-white/15 text-rimba-coral flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-xl sm:text-2xl font-extrabold text-white mt-2.5 tracking-tight">
                        Rp {{ $keuntungan ?? 0 }}
                    </p>
                    <p class="text-[11px] font-semibold text-emerald-200/90 mt-2 flex items-center gap-1">
                        {{-- <span>↑ {{ number_format($pertumbuhanRev, 1, ',', '.') }}%</span> --}}
                        <span class="opacity-75">• Komisi & langganan</span>
                    </p>
                </a>
            </div>

            <!-- Strip Antrean Prioritas (Sesuai Tabel ERD) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3.5 sm:gap-4">
                <a href="{{ Route::has('superadmin.penarikan') ? route('superadmin.penarikan') : '#' }}"
                   class="bg-white rounded-2xl border border-slate-200/80 px-4 py-3.5 flex items-center justify-between gap-3 shadow-sm hover:border-rimba-coral/60 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-rose-50 text-rimba-coral flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">Penarikan Dana</p>
                            <p class="text-[11px] text-slate-400 truncate">Menunggu transfer manual</p>
                        </div>
                    </div>
                    {{-- <span class="px-2.5 py-1 rounded-full bg-rimba-coral text-white text-xs font-extrabold shrink-0">{{ $pendingPenarikan }}</span> --}}
                </a>

                <a href="{{ Route::has('superadmin.komplain') ? route('superadmin.komplain') : '#' }}"
                   class="bg-white rounded-2xl border border-slate-200/80 px-4 py-3.5 flex items-center justify-between gap-3 shadow-sm hover:border-amber-400 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">Pusat Komplain</p>
                            <p class="text-[11px] text-slate-400 truncate">Tiket sengketa aktif</p>
                        </div>
                    </div>
                    {{-- <span class="px-2.5 py-1 rounded-full bg-amber-400 text-slate-900 text-xs font-extrabold shrink-0">{{ $pendingKomplain }}</span> --}}
                </a>

                <a href="#"
                   class="bg-white rounded-2xl border border-slate-200/80 px-4 py-3.5 flex items-center justify-between gap-3 shadow-sm hover:border-emerald-400 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l1.5-5h15L21 10M4 10v9a1 1 0 001 1h14a1 1 0 001-1v-9M9 20v-5h6v5"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold text-stone-900 tabular">{{ $totalMitra ?? 2 }}</p>
                    <p class="mt-2.5 text-xs font-bold text-emerald-600">↑ 12 mitra bulan ini</p>
                </div>

                <!-- Total Pengguna -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-card">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400 pt-1">Total Pengguna</p>
                        <span class="w-9 h-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="9" cy="8" r="3"/>
                                <path stroke-linecap="round" d="M3 19c1-3 3-4.5 6-4.5s5 1.5 6 4.5M16 11a2.5 2.5 0 100-5M17.5 14.5c2 .5 3 2 3.5 4.5"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold text-stone-900 tabular">{{ $totalPengguna ?? 8 }}</p>
                    <p class="mt-2.5 text-xs font-bold text-emerald-600">↑ 8,6% dari bulan lalu</p>
                </div>

                <!-- Transaksi Bulan Ini -->
                <div class="bg-white rounded-2xl border border-stone-200/80 p-5 shadow-card">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400 pt-1">Transaksi Bulan Ini</p>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5h6m-6 4h6m-6 4h4M6 3h12a1 1 0 011 1v16l-3-2-2 2-2-2-2 2-3-2V4a1 1 0 011-1z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-extrabold text-stone-900 tabular">{{ $transaksiBulanIni ?? 0 }}</p>
                    <p class="mt-2.5 text-xs font-bold text-emerald-600">↑ 14,2% dari bulan lalu</p>
                </div>

                <!-- Pendapatan Platform -->
                <div class="bg-rimba-dark text-white rounded-2xl p-5 shadow-card">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-100/70 pt-1">Pendapatan Platform</p>
                        <span class="w-9 h-9 rounded-xl bg-white/10 text-rimba-coral flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <path stroke-linecap="round" d="M16 12h2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-3 text-2xl sm:text-[26px] font-extrabold tracking-tight tabular">
                        Rp {{ number_format($pendapatanPlatform ?? 18450000, 0, ',', '.') }}
                    </p>
                    <p class="mt-2.5 text-xs font-semibold text-emerald-300">↑ 11,4% • Komisi &amp; langganan</p>
                </div>

            </section>

            <!-- 3 Kartu Aksi Cepat -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <!-- Penarikan Dana (belum disambungkan) -->
                <a href="#"
                   class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-card hover:border-stone-300 flex items-center justify-between gap-4 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-rose-50 text-rimba-coral flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <rect x="3" y="6" width="18" height="12" rx="2"/>
                                <path stroke-linecap="round" d="M3 10h18"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-stone-900 truncate">Penarikan Dana</p>
                            <p class="text-xs text-stone-400 truncate mt-0.5">Menunggu transfer manual</p>
                        </div>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-rimba-coral text-white text-xs font-extrabold flex items-center justify-center shrink-0 tabular">
                        5
                    </span>
                </a>

                <!-- Pusat Komplain (belum disambungkan) -->
                <a href="#"
                   class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-card hover:border-stone-300 flex items-center justify-between gap-4 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.2A2 2 0 003.5 21h17a2 2 0 001.7-2.8L13.7 3.9a2 2 0 00-3.4 0z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-stone-900 truncate">Pusat Komplain</p>
                            <p class="text-xs text-stone-400 truncate mt-0.5">Tiket sengketa aktif</p>
                        </div>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-amber-400 text-stone-900 text-xs font-extrabold flex items-center justify-center shrink-0 tabular">
                        3
                    </span>
                </a>

                <!-- Verifikasi Mitra (DINAMIS & AKTIF) -->
                <a href="{{ route('superAdmin.verifikasiMitra') }}"
                   class="group bg-white rounded-2xl border {{ $pendingVerifikasi > 0 ? 'border-emerald-400 hover:border-rimba-primary' : 'border-stone-200/80 hover:border-emerald-300' }} p-4 shadow-card flex items-center justify-between gap-4 transition">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <span class="w-10 h-10 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6-4.1A11.9 11.9 0 0112 3a11.9 11.9 0 01-8.6 2.9A12 12 0 0012 21a12 12 0 008.6-15.1z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-stone-900 group-hover:text-rimba-primary truncate transition-colors">Verifikasi Mitra</p>
                            <p class="text-xs text-stone-400 truncate mt-0.5">
                                {{ $pendingVerifikasi > 0 ? 'Toko baru perlu ditinjau' : 'Semua toko sudah ditinjau' }}
                            </p>
                        </div>
                    </div>
                    <span class="w-8 h-8 rounded-full text-xs font-extrabold flex items-center justify-center shrink-0 tabular {{ $pendingVerifikasi > 0 ? 'bg-rimba-dark text-white' : 'bg-stone-100 text-stone-500' }}">
                        {{ $pendingVerifikasi }}
                    </span>
                </a>

            </section>

            <!-- 2 Panel Grafik (statis seperti tampilan awal) -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-5">

                <!-- Pertumbuhan Platform -->
                <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200/80 p-6 shadow-card">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="text-base font-extrabold text-stone-900">Pertumbuhan Platform</h3>
                            <p class="text-xs text-stone-400 mt-0.5">Jumlah transaksi selesai &amp; berjalan selama 6 bulan terakhir</p>
                        </div>
                        <a href="#" class="text-xs font-bold text-rimba-primary hover:underline whitespace-nowrap">
                            Monitor Payments →
                        </a>
                    </div>

                    <div class="mt-6 h-64">
                        <canvas id="growthChart"></canvas>
                    </div>
                </div>

                <!-- Status Mitra Rental -->
                <div class="lg:col-span-4 bg-white rounded-2xl border border-stone-200/80 p-6 shadow-card flex flex-col">
                    <div>
                        <h3 class="text-base font-extrabold text-stone-900">Status Mitra Rental</h3>
                        <p class="text-xs text-stone-400 mt-0.5">Proporsi status seluruh toko terdaftar</p>
                    </div>

                    <div class="mt-6 flex-1 flex items-center justify-center">
                        <div class="relative w-52 h-52">
                            <canvas id="statusChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-3xl font-extrabold text-stone-900 tabular">128</span>
                                <span class="text-xs text-stone-400 font-medium mt-0.5">Total mitra</span>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

        </main>
    </div>

    <script>
        // Plugin label angka di titik terakhir grafik garis
        const lastPointLabelPlugin = {
            id: 'lastPointLabel',
            afterDatasetsDraw(chart) {
                const { ctx } = chart;
                const dataset = chart.data.datasets[0];
                const meta = chart.getDatasetMeta(0);
                const lastPoint = meta.data[meta.data.length - 1];
                if (!lastPoint) return;

                const value = Number(dataset.data[dataset.data.length - 1]).toLocaleString('id-ID');
                ctx.save();
                ctx.font = '700 12px "Plus Jakarta Sans", sans-serif';
                ctx.fillStyle = '#143122';
                ctx.textAlign = 'right';
                ctx.fillText(value, lastPoint.x + 8, lastPoint.y - 14);
                ctx.restore();
            }
        };

        const growthCtx = document.getElementById('growthChart')?.getContext('2d');
        if (growthCtx) {
            const gradient = growthCtx.createLinearGradient(0, 0, 0, 240);
            gradient.addColorStop(0, 'rgba(20, 49, 34, 0.14)');
            gradient.addColorStop(1, 'rgba(20, 49, 34, 0.0)');

            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: ['Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                    datasets: [{
                        label: 'Transaksi',
                        data: [910, 1180, 1460, 1740, 2110, 2416],
                        borderColor: '#143122',
                        borderWidth: 2.5,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        pointRadius: [4, 4, 4, 4, 4, 6],
                        pointHoverRadius: 6,
                        pointBackgroundColor: ['#143122', '#143122', '#143122', '#143122', '#143122', '#DC765B'],
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { color: '#9CA3AF', font: { size: 11, family: 'Plus Jakarta Sans' } }
                        },
                        y: {
                            min: 700,
                            max: 2800,
                            grid: { color: '#F3F4F6' },
                            border: { display: false },
                            ticks: {
                                stepSize: 700,
                                color: '#9CA3AF',
                                font: { size: 11, family: 'Plus Jakarta Sans' },
                                callback: (v) => v >= 1000 ? (v / 1000).toFixed(1).replace('.', ',') + 'k' : v
                            }
                        }
                    }
                },
                plugins: [lastPointLabelPlugin]
            });
        }

        const statusCtx = document.getElementById('statusChart')?.getContext('2d');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Aktif', 'Menunggu', 'Diblokir'],
                    datasets: [{
                        data: [98, 17, 13],
                        backgroundColor: ['#143122', '#D97706', '#CBD5E1'],
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '74%',
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    </script>

</body>
</html>
