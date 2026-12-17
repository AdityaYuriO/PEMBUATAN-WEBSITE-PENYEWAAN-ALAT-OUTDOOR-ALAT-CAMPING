@php
    // Default data preview (otomatis tertimpa jika Controller mengirim variabel)
    $periodeLabel = $periodeLabel ?? '01 – 31 Desember 2026';

    $totalMitra        = $totalMitra ?? 128;
    $mitraBaruBulanIni = $mitraBaruBulanIni ?? 12;
    $mitraAktif        = $mitraAktif ?? 96;
    $mitraReview       = $mitraReview ?? 17;
    $mitraNonaktif     = $mitraNonaktif ?? 15;

    $totalPengguna     = $totalPengguna ?? 8542;
    $pertumbuhanUser   = $pertumbuhanUser ?? 8.6;

    $transaksiBulanIni = $transaksiBulanIni ?? 2416;
    $pertumbuhanTrx    = $pertumbuhanTrx ?? 14.2;

    $pendapatanPlatform = $pendapatanPlatform ?? 18450000;
    $pertumbuhanRev     = $pertumbuhanRev ?? 11.4;

    $pendingVerifikasi = $pendingVerifikasi ?? $mitraReview;
    $pendingPenarikan  = $pendingPenarikan ?? 5;
    $pendingKomplain   = $pendingKomplain ?? 3;
    $totalPending      = $pendingVerifikasi + $pendingPenarikan + $pendingKomplain;

    $chartData = $chartData ?? [
        ['label' => 'Jul', 'total' => 820],
        ['label' => 'Agu', 'total' => 1180],
        ['label' => 'Sep', 'total' => 1490],
        ['label' => 'Okt', 'total' => 1760],
        ['label' => 'Nov', 'total' => 2115],
        ['label' => 'Des', 'total' => 2416],
    ];

    $verifikasiTerbaru = $verifikasiTerbaru ?? [
        ['id' => 1, 'nama' => 'Outdoor Camp Bogor', 'kota' => 'Bogor', 'tanggal' => '17 Des 2026', 'status' => 'menunggu'],
        ['id' => 2, 'nama' => 'Sewa Tenda Nusantara', 'kota' => 'Bandung', 'tanggal' => '16 Des 2026', 'status' => 'menunggu'],
        ['id' => 3, 'nama' => 'Alam Adventure Rental', 'kota' => 'Yogyakarta', 'tanggal' => '15 Des 2026', 'status' => 'ditinjau'],
        ['id' => 4, 'nama' => 'Puncak Gear Station', 'kota' => 'Cianjur', 'tanggal' => '14 Des 2026', 'status' => 'menunggu'],
    ];

    $penarikanTerbaru = $penarikanTerbaru ?? [
        ['id' => 1, 'toko' => 'Basecamp Bandung', 'bank' => 'BCA •• 4821', 'nominal' => 1250000, 'waktu' => '2 jam lalu', 'status' => 'diajukan'],
        ['id' => 2, 'toko' => 'Merapi Gear Rent', 'bank' => 'Mandiri •• 9910', 'nominal' => 750000, 'waktu' => '5 jam lalu', 'status' => 'diajukan'],
        ['id' => 3, 'toko' => 'Lembah Outdoor ID', 'bank' => 'BRI •• 3104', 'nominal' => 480000, 'waktu' => '1 hari lalu', 'status' => 'diproses'],
    ];

    // Perhitungan dinamis Line Chart SVG (6 titik)
    $startX = 62;
    $endX   = 568;
    $topY   = 22;
    $botY   = 150;
    $count  = count($chartData);
    $stepX  = $count > 1 ? ($endX - $startX) / ($count - 1) : 0;
    $rawMax = max(array_column($chartData, 'total') ?: [1]);

    if ($rawMax <= 20) {
        $chartMax = max(8, (int) (ceil($rawMax / 4) * 4));
    } elseif ($rawMax <= 100) {
        $chartMax = (int) (ceil($rawMax / 20) * 20);
    } elseif ($rawMax <= 1000) {
        $chartMax = (int) (ceil($rawMax / 200) * 200);
    } else {
        $chartMax = (int) (ceil($rawMax / 400) * 400);
    }

    $svgPoints = [];
    foreach ($chartData as $idx => $item) {
        $x = $count > 1 ? $startX + ($idx * $stepX) : ($startX + $endX) / 2;
        $y = $botY - (($item['total'] / $chartMax) * ($botY - $topY));
        $svgPoints[] = [
            'x'     => round($x, 1),
            'y'     => round($y, 1),
            'label' => $item['label'],
            'total' => $item['total'],
        ];
    }

    $linePath = '';
    $areaPath = '';
    if ($count > 0) {
        $linePath = "M {$svgPoints[0]['x']} {$svgPoints[0]['y']}";
        for ($i = 1; $i < $count; $i++) {
            $prev = $svgPoints[$i - 1];
            $curr = $svgPoints[$i];
            $midX = round(($prev['x'] + $curr['x']) / 2, 1);
            $linePath .= " C {$midX} {$prev['y']}, {$midX} {$curr['y']}, {$curr['x']} {$curr['y']}";
        }
        $lastPt   = $svgPoints[$count - 1];
        $firstPt  = $svgPoints[0];
        $areaPath = "{$linePath} L {$lastPt['x']} {$botY} L {$firstPt['x']} {$botY} Z";
    }

    // Perhitungan dinamis Donut Chart SVG (r = 54)
    $donutSum      = $mitraAktif + $mitraReview + $mitraNonaktif;
    $donutTotal    = max(1, $donutSum);
    $circ          = 2 * pi() * 54;
    $nonZeroSlices = count(array_filter([$mitraAktif, $mitraReview, $mitraNonaktif], fn ($v) => $v > 0));
    $gap           = $nonZeroSlices > 1 ? 3 : 0;

    $lenAktif    = ($mitraAktif / $donutTotal) * $circ;
    $lenReview   = ($mitraReview / $donutTotal) * $circ;
    $lenNonaktif = ($mitraNonaktif / $donutTotal) * $circ;

    $adminName = Auth::user()?->name ?? 'Super Admin';
    $adminInit = strtoupper(substr($adminName, 0, 2));
@endphp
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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    <!-- ================= SIDEBAR MODULAR (TERMASUK MOBILE TOP BAR) ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header Khusus Desktop (di mobile sudah ada top bar dari sidebar) -->
        <header class="hidden lg:flex bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-20">
            <div class="min-w-0">
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight leading-none">Dashboard Super Admin</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Ringkasan keuangan, moderasi, dan kontrol seluruh platform RimbaRent</p>
            </div>

            <div class="flex items-center gap-4 shrink-0">
                <!-- Dropdown Notifikasi Antrean -->
                <div class="relative">
                    <button type="button"
                            id="notifBtn"
                            aria-label="Notifikasi antrean"
                            aria-expanded="false"
                            class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-amber-500 shadow-sm transition cursor-pointer relative">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                            <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                        </svg>
                        @if ($totalPending > 0)
                            <span class="absolute top-1.5 right-1.5 w-2.5 h-2.5 rounded-full bg-rimba-coral ring-2 ring-white"></span>
                        @endif
                    </button>

                    <div id="notifDropdown"
                         class="hidden absolute right-0 mt-2.5 w-72 bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden z-30">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-900">Antrean Tugas</span>
                            <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-rimba-soft text-rimba-primary">{{ $totalPending }} menunggu</span>
                        </div>
                        <div class="divide-y divide-slate-100 text-xs">
                            <a href="{{ Route::has('superadmin.penarikan') ? route('superadmin.penarikan') : '#' }}"
                               class="flex items-center justify-between px-4 py-3 hover:bg-slate-50 transition">
                                <span class="font-semibold text-slate-700">Penarikan dana diajukan</span>
                                <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold">{{ $pendingPenarikan }}</span>
                            </a>
                            <a href="{{ Route::has('superadmin.komplain') ? route('superadmin.komplain') : '#' }}"
                               class="flex items-center justify-between px-4 py-3 hover:bg-slate-50 transition">
                                <span class="font-semibold text-slate-700">Komplain perlu mediasi</span>
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">{{ $pendingKomplain }}</span>
                            </a>
                            <a href="{{ route('superadmin.verifikasi') }}"
                               class="flex items-center justify-between px-4 py-3 hover:bg-slate-50 transition">
                                <span class="font-semibold text-slate-700">Mitra menunggu verifikasi</span>
                                <span class="px-2 py-0.5 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-bold">{{ $pendingVerifikasi }}</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Profil Super Admin -->
                <div class="flex items-center gap-3 pl-3 border-l border-slate-200/80">
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ $adminInit }}
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ $adminName }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-5 sm:space-y-6 max-w-[1440px] w-full mx-auto">

            <!-- Banner Sapaan & Periode -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="text-lg sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Selamat datang, {{ $adminName }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pantau aktivitas sewa, pencairan saldo mitra, pembayaran Midtrans, dan sengketa dalam satu layar.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 self-start sm:self-auto px-3.5 py-2 rounded-xl bg-white border border-slate-200/90 text-xs font-bold text-slate-700 shadow-sm shrink-0">
                    <svg class="w-3.5 h-3.5 text-rimba-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                    </svg>
                    <span>{{ $periodeLabel }}</span>
                </div>
            </div>

            <!-- 4 KPI Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- Card 1: Total Mitra Rental -->
                <a href="{{ route('superadmin.data.rental') }}"
                   class="group bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:border-rimba-primary/40 hover:shadow-md transition">
                    <div class="flex items-start justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Mitra Rental</p>
                        <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0 group-hover:scale-105 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 tracking-tight">
                        {{ number_format($totalMitra, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>{{ $mitraBaruBulanIni }} mitra bulan ini</span>
                    </p>
                </a>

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
                        {{ number_format($totalPengguna, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>{{ number_format($pertumbuhanUser, 1, ',', '.') }}% dari bulan lalu</span>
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
                        {{ number_format($transaksiBulanIni, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2 flex items-center gap-1">
                        <span>↑</span>
                        <span>{{ number_format($pertumbuhanTrx, 1, ',', '.') }}% dari bulan lalu</span>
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
                        Rp {{ number_format($pendapatanPlatform, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] font-semibold text-emerald-200/90 mt-2 flex items-center gap-1">
                        <span>↑ {{ number_format($pertumbuhanRev, 1, ',', '.') }}%</span>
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
                    <span class="px-2.5 py-1 rounded-full bg-rimba-coral text-white text-xs font-extrabold shrink-0">{{ $pendingPenarikan }}</span>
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
                    <span class="px-2.5 py-1 rounded-full bg-amber-400 text-slate-900 text-xs font-extrabold shrink-0">{{ $pendingKomplain }}</span>
                </a>

                <a href="{{ route('superadmin.verifikasi') }}"
                   class="bg-white rounded-2xl border border-slate-200/80 px-4 py-3.5 flex items-center justify-between gap-3 shadow-sm hover:border-emerald-400 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">Verifikasi Mitra</p>
                            <p class="text-[11px] text-slate-400 truncate">Toko baru perlu ditinjau</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-rimba-primary text-white text-xs font-extrabold shrink-0">{{ $pendingVerifikasi }}</span>
                </a>
            </div>

            <!-- Baris Tengah: Grafik Pertumbuhan & Donut Chart Status Mitra -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-stretch">

                <!-- Kiri (8 Kolom): Pertumbuhan Platform -->
                <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm flex flex-col justify-between">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Pertumbuhan Platform</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Jumlah transaksi selesai & berjalan selama 6 bulan terakhir</p>
                        </div>
                        <a href="{{ Route::has('superadmin.payments') ? route('superadmin.payments') : route('superadmin.laporan') }}"
                           class="text-[11px] font-bold text-rimba-primary hover:underline">
                            Monitor Payments →
                        </a>
                    </div>

                    <!-- Grafik Kurva SVG Dinamis -->
                    <div class="mt-5 w-full overflow-x-auto">
                        <svg viewBox="0 0 600 190" class="w-full min-w-[440px] h-52">
                            <defs>
                                <linearGradient id="areaGradient" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#1C422E" stop-opacity="0.18"/>
                                    <stop offset="100%" stop-color="#1C422E" stop-opacity="0.01"/>
                                </linearGradient>
                            </defs>

                            <!-- Garis Grid Horizontal + Label Y-Axis -->
                            @for ($g = 0; $g <= 4; $g++)
                                @php
                                    $gy   = $botY - ($g * (($botY - $topY) / 4));
                                    $gVal = (int) round(($chartMax / 4) * $g);
                                @endphp
                                <line x1="48" y1="{{ $gy }}" x2="582" y2="{{ $gy }}" stroke="#F1F5F9" stroke-width="1"/>
                                <text x="40" y="{{ $gy + 4 }}" text-anchor="end" class="fill-slate-400 text-[10px] font-medium">
                                    {{ $gVal >= 1000 ? rtrim(rtrim(number_format($gVal / 1000, 1, ',', ''), '0'), ',') . 'k' : $gVal }}
                                </text>
                            @endfor

                            @if ($areaPath)
                                <path d="{{ $areaPath }}" fill="url(#areaGradient)"/>
                                <path d="{{ $linePath }}" fill="none" stroke="#1C422E" stroke-width="2.5" stroke-linecap="round"/>
                            @endif

                            <!-- Titik Data & Label X-Axis -->
                            @foreach ($svgPoints as $idx => $pt)
                                @php $isLast = $idx === count($svgPoints) - 1; @endphp
                                <g>
                                    <title>{{ $pt['label'] }}: {{ number_format($pt['total'], 0, ',', '.') }} transaksi</title>
                                    <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}"
                                            r="{{ $isLast ? 5 : 3.5 }}"
                                            fill="{{ $isLast ? '#DC765B' : '#1C422E' }}"
                                            stroke="#FFFFFF"
                                            stroke-width="2"/>
                                    @if ($isLast)
                                        <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 11 }}" text-anchor="middle" class="fill-slate-900 text-[10px] font-extrabold">
                                            {{ number_format($pt['total'], 0, ',', '.') }}
                                        </text>
                                    @endif
                                    <text x="{{ $pt['x'] }}" y="176" text-anchor="middle"
                                          class="{{ $isLast ? 'fill-slate-900 font-extrabold' : 'fill-slate-400 font-medium' }} text-[11px]">
                                        {{ $pt['label'] }}
                                    </text>
                                </g>
                            @endforeach
                        </svg>
                    </div>
                </section>

                <!-- Kanan (4 Kolom): Status Mitra Rental -->
                <section class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Status Mitra Rental</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Proporsi status seluruh toko terdaftar</p>
                    </div>

                    <!-- Proportional Donut Chart -->
                    <div class="my-5 flex items-center justify-center relative">
                        <svg viewBox="0 0 160 160" class="w-40 h-40 -rotate-90">
                            <circle cx="80" cy="80" r="54" fill="none" stroke="#F1F5F9" stroke-width="16"/>

                            @if ($donutSum > 0)
                                @if ($mitraAktif > 0)
                                    <circle cx="80" cy="80" r="54" fill="none" stroke="#1C422E" stroke-width="16"
                                            stroke-dasharray="{{ round(max(0, $lenAktif - $gap), 2) }} {{ round($circ, 2) }}"
                                            stroke-dashoffset="0"/>
                                @endif
                                @if ($mitraReview > 0)
                                    <circle cx="80" cy="80" r="54" fill="none" stroke="#D97706" stroke-width="16"
                                            stroke-dasharray="{{ round(max(0, $lenReview - $gap), 2) }} {{ round($circ, 2) }}"
                                            stroke-dashoffset="{{ round(-$lenAktif, 2) }}"/>
                                @endif
                                @if ($mitraNonaktif > 0)
                                    <circle cx="80" cy="80" r="54" fill="none" stroke="#CBD5E1" stroke-width="16"
                                            stroke-dasharray="{{ round(max(0, $lenNonaktif - $gap), 2) }} {{ round($circ, 2) }}"
                                            stroke-dashoffset="{{ round(-($lenAktif + $lenReview), 2) }}"/>
                                @endif
                            @endif
                        </svg>

                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                            <span class="text-2xl font-extrabold text-slate-900 leading-none">{{ number_format($donutSum, 0, ',', '.') }}</span>
                            <span class="text-[10px] font-medium text-slate-400 mt-1">Total mitra</span>
                        </div>
                    </div>

                    <!-- Legenda Bawah Lengkap -->
                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                        <div>
                            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-rimba-primary"></span>
                                <span>Aktif</span>
                            </div>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $mitraAktif }}</p>
                        </div>
                        <div>
                            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-amber-600"></span>
                                <span>Review</span>
                            </div>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $mitraReview }}</p>
                        </div>
                        <div>
                            <div class="flex items-center justify-center gap-1.5 text-[11px] text-slate-500 font-medium">
                                <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                <span>Nonaktif</span>
                            </div>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $mitraNonaktif }}</p>
                        </div>
                    </div>
                </section>
            </div>

            <!-- Baris Bawah: Verifikasi Mitra (7 Kolom) & Penarikan Dana (5 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">

                <!-- Verifikasi Mitra Terbaru -->
                <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Verifikasi Mitra Terbaru</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Mitra yang baru mengajukan pendaftaran toko</p>
                        </div>

                        <a href="{{ route('superadmin.verifikasi') }}" class="text-xs font-extrabold text-rimba-primary hover:underline shrink-0">
                            Lihat semua
                        </a>
                    </div>

                    <div class="overflow-x-auto -mx-5 px-5 sm:mx-0 sm:px-0">
                        <table class="w-full min-w-[460px] text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                    <th class="pb-3 pr-3">Nama Mitra</th>
                                    <th class="pb-3 pr-3">Tanggal</th>
                                    <th class="pb-3 pr-3">Status</th>
                                    <th class="pb-3 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @forelse ($verifikasiTerbaru as $mitra)
                                    @php
                                        $isDitinjau = ($mitra['status'] ?? '') === 'ditinjau';
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 pr-3">
                                            <p class="font-extrabold text-slate-900">{{ $mitra['nama'] }}</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">{{ $mitra['kota'] ?? '-' }}</p>
                                        </td>
                                        <td class="py-3.5 pr-3 text-slate-500 whitespace-nowrap">{{ $mitra['tanggal'] }}</td>
                                        <td class="py-3.5 pr-3 whitespace-nowrap">
                                            @if ($isDitinjau)
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                                                    Ditinjau
                                                </span>
                                            @else
                                                <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                                    Menunggu
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 text-right whitespace-nowrap">
                                            <a href="{{ route('superadmin.verifikasi') }}" class="font-extrabold text-rimba-primary hover:underline">
                                                {{ $isDitinjau ? 'Detail' : 'Periksa' }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-8 text-center text-slate-400 font-medium">
                                            Belum ada pengajuan verifikasi baru.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Pengajuan Penarikan Dana Terbaru -->
                <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm flex flex-col">
                    <div class="flex items-center justify-between gap-4 mb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Penarikan Dana Terbaru</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Pengajuan pencairan saldo dari Owner</p>
                        </div>

                        <a href="{{ Route::has('superadmin.penarikan') ? route('superadmin.penarikan') : '#' }}"
                           class="text-xs font-extrabold text-rimba-primary hover:underline shrink-0">
                            Kelola
                        </a>
                    </div>

                    <div class="divide-y divide-slate-100 flex-1">
                        @forelse ($penarikanTerbaru as $tarik)
                            @php
                                $statusTarik = $tarik['status'] ?? 'diajukan';
                                $badgeClass  = match ($statusTarik) {
                                    'diproses' => 'bg-sky-50 text-sky-700',
                                    'selesai'  => 'bg-rimba-soft text-emerald-700',
                                    'ditolak'  => 'bg-rose-50 text-rose-700',
                                    default    => 'bg-amber-100/80 text-amber-700',
                                };
                            @endphp
                            <div class="py-3.5 first:pt-1 last:pb-1 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-xs font-extrabold text-slate-900 truncate">{{ $tarik['toko'] }}</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $tarik['bank'] }} • {{ $tarik['waktu'] }}</p>
                                    <span class="inline-block mt-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold capitalize {{ $badgeClass }}">
                                        {{ $statusTarik }}
                                    </span>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-xs font-extrabold text-slate-900">
                                        Rp {{ number_format($tarik['nominal'], 0, ',', '.') }}
                                    </p>
                                    <a href="{{ Route::has('superadmin.penarikan') ? route('superadmin.penarikan') : '#' }}"
                                       class="inline-block mt-1.5 text-[11px] font-extrabold text-rimba-coral hover:text-rimba-coralHover hover:underline">
                                        Proses →
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="py-8 text-center text-xs text-slate-400 font-medium">
                                Tidak ada pengajuan penarikan baru.
                            </div>
                        @endforelse
                    </div>
                </section>

            </div>
        </main>
    </div>

    <!-- Script Interaksi Notifikasi Dropdown -->
    <script>
        (function () {
            const btn = document.getElementById('notifBtn');
            const dd  = document.getElementById('notifDropdown');
            if (!btn || !dd) return;

            const close = () => {
                dd.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            };

            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = dd.classList.contains('hidden');
                dd.classList.toggle('hidden', !isHidden);
                btn.setAttribute('aria-expanded', String(isHidden));
            });

            document.addEventListener('click', (e) => {
                if (!dd.contains(e.target) && !btn.contains(e.target)) close();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') close();
            });
        })();
    </script>
</body>
</html>
