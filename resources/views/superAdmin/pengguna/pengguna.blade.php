<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna — RimbaRent</title>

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

    <!-- ================= SIDEBAR MODULAR ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header -->
        <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">
                    Manajemen Pengguna
                </h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1 truncate hidden sm:block">
                    Kelola akun owner &amp; customer, pantau status akses, dan periksa detail profil
                </p>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                <!-- Tombol Notifikasi -->
                <button type="button"
                        title="Notifikasi"
                        class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 hover:border-slate-300 flex items-center justify-center text-amber-500 shadow-sm transition cursor-pointer relative">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <!-- Profil Super Admin -->
                <div class="flex items-center gap-3 pl-2 sm:pl-3 border-l border-slate-200/80">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-rimba-dark to-rimba-light text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="text-left leading-tight hidden sm:block">
                        <p class="text-xs font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Flash Alert (Otomatis muncul jika controller mengirim ->with('success' / 'error')) -->
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold shadow-sm">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">!</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif

            <!-- Header Section -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pengguna Platform</h2>
                    <p class="text-xs text-slate-500 mt-1">Klik salah satu kartu statistik di bawah untuk memfilter daftar pengguna secara instan.</p>
                </div>
                <span class="inline-flex items-center gap-1.5 self-start sm:self-auto px-3 py-1.5 rounded-xl bg-white border border-slate-200/80 text-[11px] font-bold text-slate-600 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Total {{ number_format($totalPengguna, 0, ',', '.') }} akun terdaftar
                </span>
            </div>

            <!-- ================= 4 KARTU STATISTIK (KLIK = FILTER) ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- Total Pengguna -->
                <button type="button" data-stat-filter="all"
                        class="stat-card text-left bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light text-white rounded-2xl p-5 shadow-sm hover:shadow-md transition cursor-pointer relative overflow-hidden ring-2 ring-rimba-primary ring-offset-2 ring-offset-rimba-cream">
                    <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/10"></div>
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] font-bold text-rimba-cream/80 uppercase tracking-wider">Total Pengguna</p>
                        <span class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-extrabold tracking-tight mt-3">{{ number_format($totalPengguna, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-rimba-cream/75 font-medium mt-1">Semua role &amp; status</p>
                </button>

                <!-- Pengguna Aktif -->
                <button type="button" data-stat-filter="aktif"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-emerald-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pengguna Aktif</p>
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-extrabold text-emerald-600 tracking-tight mt-3">{{ number_format($penggunaAktif, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-1">Bisa login &amp; bertransaksi</p>
                </button>

                <!-- Non-Aktif -->
                <button type="button" data-stat-filter="non-aktif"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-amber-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Non-Aktif</p>
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-extrabold text-amber-600 tracking-tight mt-3">{{ number_format($penggunaNonAktif, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-1">Ditangguhkan sementara</p>
                </button>

                <!-- Banned -->
                <button type="button" data-stat-filter="banned"
                        class="stat-card text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rose-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer">
                    <div class="flex items-center justify-between gap-3">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Banned</p>
                        <span class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-3xl font-extrabold text-rose-600 tracking-tight mt-3">{{ number_format($penggunaBlokir, 0, ',', '.') }}</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-1">Akses akun dibekukan</p>
                </button>
            </div>

            <!-- ================= PANEL TABEL & FILTER ================= -->
            <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

                <!-- Toolbar Pencarian & Filter -->
                <div class="p-5 sm:p-6 border-b border-slate-100 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Data Seluruh Pengguna</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Cari berdasarkan nama, email, no. telepon, provinsi, atau ID akun</p>
                        </div>

                        <!-- Filter Controls -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                            <!-- Input Cari -->
                            <div class="relative flex-1 sm:w-64">
                                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                                </svg>
                                <input type="text"
                                       id="searchInput"
                                       placeholder="Cari nama, email, HP..."
                                       class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-primary/20 focus:border-rimba-primary transition">
                            </div>

                            <!-- Filter Role (diisi otomatis dari data tabel) -->
                            <select id="roleFilter"
                                    class="px-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-rimba-primary/20 focus:border-rimba-primary transition cursor-pointer">
                                <option value="all">Semua Role</option>
                            </select>

                            <!-- Jumlah Baris -->
                            <select id="perPageSelect"
                                    class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-rimba-primary/20 focus:border-rimba-primary transition cursor-pointer">
                                <option value="10" selected>10 / hal</option>
                                <option value="25">25 / hal</option>
                                <option value="50">50 / hal</option>
                                <option value="9999">Semua</option>
                            </select>
                        </div>
                    </div>

                    <!-- Pill Filter Status -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <button type="button" data-status-pill="all"
                                    class="status-pill px-3.5 py-1.5 rounded-full text-[11px] font-extrabold bg-rimba-primary text-white shadow-sm transition cursor-pointer">
                                Semua
                            </button>
                            <button type="button" data-status-pill="aktif"
                                    class="status-pill px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition cursor-pointer">
                                Aktif
                            </button>
                            <button type="button" data-status-pill="non-aktif"
                                    class="status-pill px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700 transition cursor-pointer">
                                Non-Aktif
                            </button>
                            <button type="button" data-status-pill="banned"
                                    class="status-pill px-3.5 py-1.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 hover:bg-rose-50 hover:text-rose-700 transition cursor-pointer">
                                Banned
                            </button>
                        </div>

                        <button type="button" id="resetFilterBtn"
                                class="hidden text-[11px] font-extrabold text-rimba-coral hover:text-rimba-coralHover hover:underline cursor-pointer">
                            Reset Filter
                        </button>
                    </div>
                </div>

                <!-- ================= TAMPILAN DESKTOP (TABEL) ================= -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="py-3.5 pl-6 pr-4">Pengguna</th>
                                <th class="py-3.5 px-4">Kontak &amp; Domisili</th>
                                <th class="py-3.5 px-4">Role</th>
                                <th class="py-3.5 px-4">Tanggal Gabung</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 pl-4 pr-6 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody id="desktopTableBody" class="divide-y divide-slate-100 text-xs">
                            @foreach ($pengguna as $pgn)
                                @php
                                    $statusRaw = strtolower(trim($pgn->status ?? ''));
                                    $statusNorm = $statusRaw === 'blokir' ? 'banned' : $statusRaw;
                                    $roleName = $pgn->role?->nama_role ?? 'User';
                                    $roleLower = strtolower($roleName);
                                    $domisili = $pgn->customer?->province ?? '-';
                                    $inisial = collect(explode(' ', trim($pgn->name ?: 'U')))
                                        ->filter()->take(2)
                                        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');

                                    $avatarClass = match (true) {
                                        str_contains($roleLower, 'owner')    => 'bg-rimba-soft text-rimba-primary',
                                        str_contains($roleLower, 'customer') => 'bg-sky-100 text-sky-700',
                                        default                              => 'bg-slate-200 text-slate-700',
                                    };

                                    $roleBadgeClass = match (true) {
                                        str_contains($roleLower, 'owner')    => 'bg-rimba-soft text-rimba-primary border-rimba-primary/15',
                                        str_contains($roleLower, 'customer') => 'bg-sky-50 text-sky-700 border-sky-200/70',
                                        default                              => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };

                                    $searchHaystack = strtolower(implode(' ', [
                                        $pgn->id,
                                        $pgn->name,
                                        $pgn->email,
                                        $pgn->no_tel ?? '',
                                        $domisili,
                                        $roleName,
                                        $statusNorm,
                                    ]));
                                @endphp
                                <tr class="user-row hover:bg-rimba-soft/30 transition"
                                    data-search="{{ $searchHaystack }}"
                                    data-role="{{ $roleLower }}"
                                    data-role-label="{{ ucfirst($roleName) }}"
                                    data-status="{{ $statusNorm }}">

                                    <!-- Nama & ID -->
                                    <td class="py-4 pl-6 pr-4">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-9 h-9 rounded-full {{ $avatarClass }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $inisial }}
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-extrabold text-slate-900 truncate">{{ $pgn->name }}</p>
                                                <p class="text-[10px] font-mono text-slate-400 mt-0.5">ID #{{ $pgn->id }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Kontak & Domisili -->
                                    <td class="py-4 px-4">
                                        <p class="font-semibold text-slate-800">{{ $pgn->email }}</p>
                                        <div class="flex items-center gap-1.5 text-[10px] text-slate-400 mt-0.5 flex-wrap">
                                            @if (!empty($pgn->no_tel))
                                                <span class="font-mono">{{ $pgn->no_tel }}</span>
                                                <span class="text-slate-300">•</span>
                                            @endif
                                            <span>{{ $domisili }}</span>
                                        </div>
                                    </td>

                                    <!-- Role -->
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-2xl border text-[11px] font-extrabold {{ $roleBadgeClass }}">
                                            {{ ucfirst($roleName) }}
                                        </span>
                                    </td>

                                    <!-- Tanggal Gabung -->
                                    <td class="py-4 px-4 text-slate-500 font-medium whitespace-nowrap">
                                        {{ $pgn->created_at ? $pgn->created_at->format('d M Y') : '-' }}
                                    </td>

                                    <!-- Status -->
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if ($statusNorm === 'aktif')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100/80 text-emerald-700 text-[11px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @elseif ($statusNorm === 'non-aktif')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Non-Aktif
                                            </span>
                                        @elseif ($statusNorm === 'banned')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100/80 text-rose-700 text-[11px] font-bold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Banned
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                                {{ ucfirst($pgn->status ?? '-') }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Tindakan -->
                                    <td class="py-4 pl-4 pr-6 text-right whitespace-nowrap">
                                        @if ($pgn->owner?->id)
                                            <a href="{{ route('super.detail.owner', $pgn->owner->id) }}"
                                               class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-rimba-soft text-rimba-primary hover:bg-rimba-primary hover:text-white text-[11px] font-extrabold transition">
                                                Detail
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        @elseif ($pgn->customer?->id)
                                            <a href="{{ route('super.detail.customer', $pgn->customer->id) }}"
                                               class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-rimba-soft text-rimba-primary hover:bg-rimba-primary hover:text-white text-[11px] font-extrabold transition">
                                                Detail
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-2xl bg-slate-100 text-[10px] font-bold text-slate-400">
                                                Akun Sistem
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- ================= TAMPILAN MOBILE (KARTU) ================= -->
                <div id="mobileCardList" class="md:hidden divide-y divide-slate-100">
                    @foreach ($pengguna as $pgn)
                        @php
                            $statusRaw = strtolower(trim($pgn->status ?? ''));
                            $statusNorm = $statusRaw === 'blokir' ? 'banned' : $statusRaw;
                            $roleName = $pgn->role?->nama_role ?? 'User';
                            $roleLower = strtolower($roleName);
                            $domisili = $pgn->customer?->province ?? '-';
                            $inisial = collect(explode(' ', trim($pgn->name ?: 'U')))
                                ->filter()->take(2)
                                ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
                                ->implode('');

                            $avatarClass = match (true) {
                                str_contains($roleLower, 'owner')    => 'bg-rimba-soft text-rimba-primary',
                                str_contains($roleLower, 'customer') => 'bg-sky-100 text-sky-700',
                                default                              => 'bg-slate-200 text-slate-700',
                            };

                            $roleBadgeClass = match (true) {
                                str_contains($roleLower, 'owner')    => 'bg-rimba-soft text-rimba-primary border-rimba-primary/15',
                                str_contains($roleLower, 'customer') => 'bg-sky-50 text-sky-700 border-sky-200/70',
                                default                              => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <div class="user-card p-4 space-y-3 hover:bg-slate-50/70 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full {{ $avatarClass }} font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-slate-900 truncate">{{ $pgn->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ $pgn->email }}</p>
                                    </div>
                                </div>

                                <!-- Badge Status Mobile -->
                                @if ($statusNorm === 'aktif')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Aktif
                                    </span>
                                @elseif ($statusNorm === 'non-aktif')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Non-Aktif
                                    </span>
                                @elseif ($statusNorm === 'banned')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-bold shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Banned
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold shrink-0">
                                        {{ ucfirst($pgn->status ?? '-') }}
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-2 rounded-xl bg-slate-50 p-3 text-[11px]">
                                <div>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">Domisili</p>
                                    <p class="font-semibold text-slate-700 truncate mt-0.5">{{ $domisili }}</p>
                                </div>
                                <div>
                                    <p class="text-[9px] font-bold text-slate-400 uppercase">Gabung</p>
                                    <p class="font-semibold text-slate-700 mt-0.5">{{ $pgn->created_at ? $pgn->created_at->format('d M Y') : '-' }}</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-0.5">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-2xl border text-[10px] font-extrabold {{ $roleBadgeClass }}">
                                        {{ ucfirst($roleName) }}
                                    </span>
                                    <span class="text-[10px] font-mono text-slate-400">#{{ $pgn->id }}</span>
                                </div>

                                @if ($pgn->owner?->id)
                                    <a href="{{ route('super.detail.owner', $pgn->owner->id) }}"
                                       class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-rimba-primary text-white text-[11px] font-extrabold">
                                        Lihat Detail →
                                    </a>
                                @elseif ($pgn->customer?->id)
                                    <a href="{{ route('super.detail.customer', $pgn->customer->id) }}"
                                       class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-xl bg-rimba-primary text-white text-[11px] font-extrabold">
                                        Lihat Detail →
                                    </a>
                                @else
                                    <span class="text-[10px] font-bold text-slate-400">Akun Sistem</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- ================= EMPTY STATE ================= -->
                <div id="emptyState" class="hidden py-14 px-6 text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-extrabold text-slate-800">Pengguna tidak ditemukan</p>
                        <p class="text-xs text-slate-400 mt-1">Coba ubah kata kunci pencarian atau pilih filter status lainnya.</p>
                    </div>
                    <button type="button" id="emptyResetBtn"
                            class="inline-flex items-center px-4 py-2 rounded-xl bg-rimba-soft text-rimba-primary hover:bg-rimba-primary hover:text-white text-xs font-extrabold transition cursor-pointer">
                        Tampilkan Semua Pengguna
                    </button>
                </div>

                <!-- ================= FOOTER & PAGINATION ================= -->
                <div class="px-5 sm:px-6 py-4 bg-slate-50/60 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p id="paginationInfo" class="text-xs text-slate-500 font-medium text-center sm:text-left">
                        Menampilkan data pengguna
                    </p>

                    <div class="flex items-center gap-1.5">
                        <button type="button" id="prevPageBtn"
                                class="px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-600 hover:bg-slate-50 disabled:opacity-45 disabled:cursor-not-allowed transition cursor-pointer">
                            ← Sebelumnya
                        </button>
                        <span id="pageIndicator" class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-slate-700">
                            1 / 1
                        </span>
                        <button type="button" id="nextPageBtn"
                                class="px-3.5 py-1.5 rounded-xl bg-rimba-primary text-xs font-extrabold text-white shadow-sm hover:bg-rimba-dark disabled:opacity-45 disabled:cursor-not-allowed transition cursor-pointer">
                            Selanjutnya →
                        </button>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- ================= JAVASCRIPT FILTER, SEARCH & PAGINATION ================= -->
    <script>
        const rows = Array.from(document.querySelectorAll('.user-row'));
        const cards = Array.from(document.querySelectorAll('.user-card'));

        const searchInput = document.getElementById('searchInput');
        const roleFilter = document.getElementById('roleFilter');
        const perPageSelect = document.getElementById('perPageSelect');
        const statusPills = document.querySelectorAll('.status-pill');
        const statCards = document.querySelectorAll('.stat-card');
        const resetFilterBtn = document.getElementById('resetFilterBtn');
        const emptyResetBtn = document.getElementById('emptyResetBtn');
        const emptyState = document.getElementById('emptyState');

        const paginationInfo = document.getElementById('paginationInfo');
        const pageIndicator = document.getElementById('pageIndicator');
        const prevPageBtn = document.getElementById('prevPageBtn');
        const nextPageBtn = document.getElementById('nextPageBtn');

        let activeStatus = 'all';
        let currentPage = 1;

        // Isi dropdown Role secara otomatis dari data yang tampil
        const roleMap = new Map();
        rows.forEach(row => {
            const val = row.dataset.role;
            const label = row.dataset.roleLabel;
            if (val && !roleMap.has(val)) roleMap.set(val, label);
        });
        roleMap.forEach((label, val) => {
            const opt = document.createElement('option');
            opt.value = val;
            opt.textContent = label;
            roleFilter.appendChild(opt);
        });

        function syncStatusUI() {
            // Update tampilan pill status
            statusPills.forEach(pill => {
                const isActive = pill.dataset.statusPill === activeStatus;
                pill.className = 'status-pill px-3.5 py-1.5 rounded-full text-[11px] transition cursor-pointer ' + (
                    isActive
                        ? 'font-extrabold bg-rimba-primary text-white shadow-sm'
                        : 'font-bold bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary'
                );
            });

            // Highlight ring pada kartu statistik yang sedang dipilih
            statCards.forEach(card => {
                const isActive = card.dataset.statFilter === activeStatus;
                card.classList.toggle('ring-2', isActive);
                card.classList.toggle('ring-rimba-primary', isActive);
                card.classList.toggle('ring-offset-2', isActive);
                card.classList.toggle('ring-offset-rimba-cream', isActive);
            });
        }

        function renderList() {
            const keyword = searchInput.value.trim().toLowerCase();
            const selectedRole = roleFilter.value;
            const perPage = parseInt(perPageSelect.value, 10) || 10;

            const matchedIndices = [];
            rows.forEach((row, idx) => {
                const matchSearch = !keyword || row.dataset.search.includes(keyword);
                const matchRole = selectedRole === 'all' || row.dataset.role === selectedRole;
                const matchStatus = activeStatus === 'all' || row.dataset.status === activeStatus;

                if (matchSearch && matchRole && matchStatus) {
                    matchedIndices.push(idx);
                }
            });

            const totalMatched = matchedIndices.length;
            const totalPages = Math.max(1, Math.ceil(totalMatched / perPage));
            if (currentPage > totalPages) currentPage = totalPages;

            const startIdx = (currentPage - 1) * perPage;
            const endIdx = startIdx + perPage;
            const visibleSet = new Set(matchedIndices.slice(startIdx, endIdx));

            rows.forEach((row, idx) => {
                const show = visibleSet.has(idx);
                row.classList.toggle('hidden', !show);
                if (cards[idx]) cards[idx].classList.toggle('hidden', !show);
            });

            // Empty state & tombol reset
            emptyState.classList.toggle('hidden', totalMatched > 0);
            const hasFilter = keyword !== '' || selectedRole !== 'all' || activeStatus !== 'all';
            resetFilterBtn.classList.toggle('hidden', !hasFilter);

            // Info & tombol pagination
            if (totalMatched === 0) {
                paginationInfo.textContent = 'Menampilkan 0 dari ' + rows.length + ' pengguna';
            } else {
                const from = startIdx + 1;
                const to = Math.min(endIdx, totalMatched);
                paginationInfo.textContent = `Menampilkan ${from}–${to} dari ${totalMatched} pengguna`;
            }

            pageIndicator.textContent = `${currentPage} / ${totalPages}`;
            prevPageBtn.disabled = currentPage <= 1;
            nextPageBtn.disabled = currentPage >= totalPages;
        }

        function resetAllFilters() {
            searchInput.value = '';
            roleFilter.value = 'all';
            activeStatus = 'all';
            currentPage = 1;
            syncStatusUI();
            renderList();
        }

        searchInput.addEventListener('input', () => { currentPage = 1; renderList(); });
        roleFilter.addEventListener('change', () => { currentPage = 1; renderList(); });
        perPageSelect.addEventListener('change', () => { currentPage = 1; renderList(); });

        statusPills.forEach(pill => {
            pill.addEventListener('click', () => {
                activeStatus = pill.dataset.statusPill;
                currentPage = 1;
                syncStatusUI();
                renderList();
            });
        });

        statCards.forEach(card => {
            card.addEventListener('click', () => {
                activeStatus = card.dataset.statFilter;
                currentPage = 1;
                syncStatusUI();
                renderList();
            });
        });

        prevPageBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderList();
            }
        });

        nextPageBtn.addEventListener('click', () => {
            currentPage++;
            renderList();
        });

        resetFilterBtn.addEventListener('click', resetAllFilters);
        emptyResetBtn.addEventListener('click', resetAllFilters);

        syncStatusUI();
        renderList();
    </script>
</body>
</html>
