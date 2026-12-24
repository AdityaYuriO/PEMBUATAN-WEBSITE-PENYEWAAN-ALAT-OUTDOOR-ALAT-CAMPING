<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Owner — RimbaRent</title>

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
        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .tab-panel { display: grid !important; margin-bottom: 1.5rem; }
        }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

@php
    $owner = $pengguna;
    $akun = $user ?? $pengguna->user ?? $pengguna;
    $rental = $owner?->rental ?? null;

    // Normalisasi status akun (aktif | non-aktif | banned)
    $rawStatus = strtolower(trim($akun->status ?? $pengguna->status ?? ''));
    $statusNorm = $rawStatus === 'blokir' ? 'banned' : $rawStatus;

    [$statusBadge, $statusDot, $statusText, $statusColor, $statusDesc] = match ($statusNorm) {
        'aktif'     => ['bg-emerald-100/90 text-emerald-700', 'bg-emerald-500', 'Aktif',     'text-emerald-600', 'Owner bisa login & kelola rental'],
        'non-aktif' => ['bg-amber-100/90 text-amber-700',     'bg-amber-500',   'Non-Aktif', 'text-amber-600',   'Akses akun ditangguhkan sementara'],
        'banned'    => ['bg-rose-100/90 text-rose-700',       'bg-rose-500',    'Banned',    'text-rose-600',    'Akses akun diblokir'],
        default     => ['bg-slate-100 text-slate-600',        'bg-slate-400',   ucfirst($rawStatus ?: '-'), 'text-slate-600', 'Status akun owner'],
    };

    // Helper: URL gambar aman
    $imgUrl = function (?string $path): ?string {
        if (! $path) return null;
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    };

    // Helper: format nomor ke 62xxx untuk link WhatsApp
    $formatWa = function (?string $phone): ?string {
        if (! $phone) return null;
        $digits = preg_replace('/\D+/', '', $phone);
        if (! $digits) return null;
        if (str_starts_with($digits, '0')) return '62' . substr($digits, 1);
        if (str_starts_with($digits, '8')) return '62' . $digits;
        return $digits;
    };

    // Helper: format tanggal aman
    $formatTgl = function ($value, string $format = 'd M Y') {
        if (! $value) return null;
        try {
            return \Carbon\Carbon::parse($value)->locale('id')->translatedFormat($format);
        } catch (\Throwable) {
            return (string) $value;
        }
    };

    $namaTampil = $owner?->nama_lengkap ?: ($akun->name ?? 'Owner');
    $inisial = collect(explode(' ', trim($namaTampil)))
        ->filter()->take(2)
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->implode('') ?: 'OW';

    $jenisKelamin = match ($owner?->jenis_kelamin) {
        'L' => 'Laki-Laki',
        'P' => 'Perempuan',
        default => '-',
    };

    $umur = null;
    if ($owner?->tanggal_lahir) {
        try { $umur = \Carbon\Carbon::parse($owner->tanggal_lahir)->age; } catch (\Throwable) {}
    }

    $noTelUtama = $owner?->no_tel ?: ($akun->no_tel ?? null);
    $emailUtama = $owner?->email ?: ($akun->email ?? null);
    $waLink = $formatWa($noTelUtama);

    $fotoProfilUrl = $imgUrl($owner?->foto_profil);
    $fotoIdentitasUrl = $imgUrl($owner?->foto_identitas);
    $fotoAkunUrl = $imgUrl($akun->foto ?? null);
    $avatarHeroUrl = $fotoProfilUrl ?: $fotoAkunUrl;

    $domisiliSingkat = implode(', ', array_filter([$owner?->regency, $owner?->province]));
    $alamatLengkapText = implode(', ', array_filter([
        $owner?->alamat,
        $owner?->village ? 'Kel./Desa ' . $owner->village : null,
        $owner?->district ? 'Kec. ' . $owner->district : null,
        $owner?->regency,
        $owner?->province,
        $owner?->kode_pos,
    ]));

    // Status badge rental
    $rentalStatusRaw = strtolower(trim($rental?->status ?? ''));
    $rentalBadgeClass = match (true) {
        in_array($rentalStatusRaw, ['aktif', 'disetujui', 'terverifikasi', 'buka']) => 'bg-emerald-100 text-emerald-700',
        in_array($rentalStatusRaw, ['pending', 'menunggu', 'review', 'non-aktif'])  => 'bg-amber-100 text-amber-700',
        in_array($rentalStatusRaw, ['ditolak', 'banned', 'blokir', 'tutup'])        => 'bg-rose-100 text-rose-700',
        default => 'bg-slate-100 text-slate-600',
    };

    // Checklist kelengkapan profil owner
    $checklist = [
        ['label' => 'Biodata owner lengkap',        'ok' => (bool) ($owner?->nama_lengkap && $owner?->jenis_kelamin && $owner?->tanggal_lahir)],
        ['label' => 'Kontak telepon & email aktif', 'ok' => (bool) ($noTelUtama && $emailUtama)],
        ['label' => 'Alamat domisili terisi',       'ok' => (bool) ($owner?->alamat && $owner?->regency && $owner?->kode_pos)],
        ['label' => 'Foto identitas terunggah',     'ok' => (bool) $owner?->foto_identitas],
        ['label' => 'Foto profil owner tersedia',   'ok' => (bool) $owner?->foto_profil],
        ['label' => 'Toko rental terdaftar',        'ok' => (bool) $rental],
    ];
    $jumlahLengkap = collect($checklist)->where('ok', true)->count();
    $persenLengkap = (int) round(($jumlahLengkap / count($checklist)) * 100);

    $ringkasanCopy = implode("\n", [
        "=== RINGKASAN OWNER RIMBARENT ===",
        "Nama       : " . $namaTampil,
        "ID Owner   : #" . ($owner?->id ?? '-') . " (User #" . ($akun->id ?? '-') . ")",
        "Status     : " . $statusText,
        "Email      : " . ($emailUtama ?: '-'),
        "No. Telp   : " . ($noTelUtama ?: '-'),
        "Domisili   : " . ($domisiliSingkat ?: '-'),
        "Toko Rental: " . ($rental?->nama_usaha ? $rental->nama_usaha . ' (' . $rental->kode_rental . ')' : 'Belum terdaftar'),
    ]);
@endphp

    <!-- ================= SIDEBAR ================= -->
    <div class="print:hidden">
        @include('layouts.superadmin-sidebar')
    </div>

    <!-- ================= KONTEN UTAMA ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header Atas -->
        <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('superadmin.pengguna') }}"
                   title="Kembali ke Data Pengguna"
                   class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-rimba-soft hover:border-rimba-primary/30 text-slate-600 hover:text-rimba-primary flex items-center justify-center transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">Detail Owner</h1>
                    <p class="text-[11px] text-slate-400 font-medium mt-1 truncate hidden sm:block">Kelola biodata pemilik usaha, dokumen identitas, toko rental, dan status akses akun</p>
                </div>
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
                        <p class="text-[10px] text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Header Khusus Cetak -->
            <div class="hidden print:block border-b-2 border-rimba-primary pb-3 mb-4">
                <p class="text-lg font-extrabold text-rimba-dark">RIMBARENT — Data Profil Owner</p>
                <p class="text-xs text-slate-500">Dicetak pada {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <!-- Flash Alert -->
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif
            @if (session('error'))
                <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold shadow-sm print:hidden">
                    <div class="flex items-center gap-2.5">
                        <span class="w-6 h-6 rounded-2xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">!</span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-rose-600 hover:text-rose-900 font-extrabold cursor-pointer">✕</button>
                </div>
            @endif

            <!-- Breadcrumb & Aksi Cepat -->
            <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
                <nav class="flex items-center gap-2 text-xs text-slate-400 font-medium min-w-0">
                    <a href="{{ route('superadmin.pengguna') }}" class="hover:text-rimba-primary transition shrink-0">Data Pengguna</a>
                    <span>/</span>
                    <span class="text-slate-700 font-bold truncate">{{ $namaTampil }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($waLink)
                        <a href="https://wa.me/{{ $waLink }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rimba-soft text-rimba-primary border border-rimba-primary/15 text-xs font-extrabold hover:bg-rimba-primary hover:text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Hubungi WA
                        </a>
                    @endif

                    <button type="button" id="copySummaryBtn"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Salin Ringkasan
                    </button>

                    <button type="button" onclick="window.print()"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak
                    </button>
                </div>
            </div>

            <!-- ================= KARTU PROFIL UTAMA (HERO) ================= -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-coral"></div>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pt-1">
                    <!-- Kiri: Foto & Info Utama -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-5 min-w-0">
                        <button type="button"
                                @if ($avatarHeroUrl)
                                    data-zoom-src="{{ $avatarHeroUrl }}"
                                    data-zoom-title="Foto Profil — {{ $namaTampil }}"
                                @endif
                                class="{{ $avatarHeroUrl ? 'zoom-trigger cursor-pointer group' : 'cursor-default' }} w-20 h-20 rounded-2xl overflow-hidden bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light text-white border-2 border-rimba-soft shadow-sm shrink-0 relative flex items-center justify-center">
                            @if ($avatarHeroUrl)
                                <img src="{{ $avatarHeroUrl }}"
                                     alt="Foto {{ $namaTampil }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                <span class="hidden w-full h-full items-center justify-center text-xl font-extrabold">{{ $inisial }}</span>
                                <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/40 flex items-center justify-center transition print:hidden">
                                    <svg class="w-5 h-5 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                    </svg>
                                </span>
                            @else
                                <span class="text-xl font-extrabold">{{ $inisial }}</span>
                            @endif
                        </button>

                        <div class="space-y-2 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $namaTampil }}</h2>

                                <span class="px-2.5 py-0.5 rounded-2xl bg-rimba-soft text-rimba-primary border border-rimba-primary/15 text-[11px] font-extrabold">
                                    Owner
                                </span>

                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold {{ $statusBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                                    {{ $statusText }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 font-medium">
                                <span class="px-2 py-0.5 rounded-2xl bg-slate-100 text-slate-700 font-mono font-bold text-[11px]">
                                    OWN-{{ str_pad($owner?->id ?? 0, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-slate-300">•</span>
                                <span>ID Owner: <strong class="text-slate-700">#{{ $owner?->id ?? '-' }}</strong></span>
                                <span class="text-slate-300">•</span>
                                <span>User ID: <strong class="text-slate-700">#{{ $akun->id ?? '-' }}</strong></span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                @if ($emailUtama)
                                    <button type="button" data-copy="{{ $emailUtama }}"
                                            title="Klik untuk menyalin email"
                                            class="copy-btn inline-flex items-center gap-1.5 hover:text-rimba-primary transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $emailUtama }}</span>
                                    </button>
                                @endif
                                @if ($domisiliSingkat)
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        {{ $domisiliSingkat }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Tombol Aksi Status Cepat -->
                    <div class="flex flex-wrap items-center gap-2 lg:border-l lg:border-slate-100 lg:pl-6 shrink-0 print:hidden">
                        @if ($statusNorm !== 'aktif')
                            <button type="button"
                                    data-status="aktif"
                                    data-action="{{ route('status.aktif', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                Aktifkan Akun
                            </button>
                        @endif
                        @if ($statusNorm !== 'non-aktif')
                            <button type="button"
                                    data-status="non-aktif"
                                    data-action="{{ route('status.nonaktif', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:border-amber-300 text-slate-700 hover:text-amber-800 text-xs font-extrabold transition cursor-pointer">
                                Nonaktifkan
                            </button>
                        @endif
                        @if ($statusNorm !== 'banned')
                            <button type="button"
                                    data-status="banned"
                                    data-action="{{ route('status.banned', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                Banned
                            </button>
                        @endif
                    </div>
                </div>
            </section>

            <!-- ================= 4 KARTU RINGKASAN INTERAKTIF ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- 1. Kelengkapan Data -->
                <button type="button" data-jump="checklist"
                        class="text-left bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light text-white rounded-2xl p-5 shadow-sm hover:shadow-md transition cursor-pointer relative overflow-hidden group">
                    <div class="absolute -right-5 -top-5 w-24 h-24 rounded-full bg-white/10"></div>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-rimba-cream/80 uppercase tracking-wider">Kelengkapan Data</p>
                        <span class="text-[10px] font-bold text-rimba-cream/90 group-hover:translate-x-0.5 transition">Cek →</span>
                    </div>
                    <p class="text-2xl font-extrabold tracking-tight mt-2">{{ $persenLengkap }}%</p>
                    <div class="w-full h-1.5 bg-white/20 rounded-full mt-2.5 overflow-hidden">
                        <div class="h-full bg-emerald-300 rounded-full transition-all" style="width: {{ $persenLengkap }}%"></div>
                    </div>
                    <p class="text-[11px] text-rimba-cream/80 mt-2 font-medium">{{ $jumlahLengkap }} dari {{ count($checklist) }} poin terpenuhi</p>
                </button>

                <!-- 2. Status Akun -->
                <button type="button" data-jump="akun"
                        class="text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rimba-primary/40 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Akun</p>
                        <span class="text-[10px] font-extrabold text-slate-400 group-hover:text-rimba-primary transition">Akun →</span>
                    </div>
                    <p class="text-xl font-extrabold {{ $statusColor }} mt-2 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $statusDot }}"></span>
                        {{ $statusText }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-2 font-medium">{{ $statusDesc }}</p>
                </button>

                <!-- 3. Toko Rental -->
                <button type="button" data-jump="rental"
                        class="text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rimba-primary/40 hover:bg-rimba-soft/20 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Toko Rental</p>
                        <span class="text-[10px] font-extrabold text-rimba-primary group-hover:translate-x-0.5 transition">Lihat →</span>
                    </div>
                    <p class="text-lg font-extrabold text-slate-900 mt-2 truncate">
                        {{ $rental?->nama_usaha ?? 'Belum Ada Toko' }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium truncate">
                        @if ($rental)
                            <span class="font-mono">{{ $rental->kode_rental }}</span> • {{ ucfirst($rental->status ?? '-') }}
                        @else
                            Owner belum mendaftarkan rental
                        @endif
                    </p>
                </button>

                <!-- 4. Dokumen Identitas -->
                <button type="button" data-jump="dokumen"
                        class="text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rimba-coral/50 hover:bg-orange-50/30 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dokumen Identitas</p>
                        <span class="text-[10px] font-extrabold text-rimba-coral group-hover:translate-x-0.5 transition">Periksa →</span>
                    </div>
                    <p class="text-xl font-extrabold text-slate-900 mt-2 truncate">{{ $owner?->jenis_identitas ?: '-' }}</p>
                    <p class="text-[11px] mt-2 font-semibold {{ $fotoIdentitasUrl ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $fotoIdentitasUrl ? '✓ Berkas foto tersedia' : '• Belum unggah berkas' }}
                    </p>
                </button>
            </div>

            <!-- ================= NAVIGASI TAB ================= -->
            <div class="flex items-center gap-1 sm:gap-2 border-b border-slate-200/80 overflow-x-auto no-scrollbar print:hidden">
                <button type="button" data-tab="profil"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-extrabold border-b-2 border-rimba-primary text-rimba-primary whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil &amp; Alamat
                </button>
                <button type="button" data-tab="dokumen"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                    </svg>
                    Dokumen Identitas
                </button>
                <button type="button" data-tab="rental"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9-4 9 4-9 4-9-4zm0 5l9 4 9-4m-9 4v6"/>
                    </svg>
                    Toko Rental
                    @if ($rental)
                        <span class="px-2 py-0.5 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold">1</span>
                    @endif
                </button>
                <button type="button" data-tab="akun"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                    </svg>
                    Akun Login
                </button>
            </div>

            <!-- ========================================================= -->
            <!-- TAB 1: PROFIL, ALAMAT, CATATAN & CHECKLIST                -->
            <!-- ========================================================= -->
            <div id="tab-profil" class="tab-panel grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Kolom Kiri (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Biodata Owner -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                            <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Biodata Owner</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Informasi pribadi pemilik usaha rental</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $owner?->nama_lengkap ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $jenisKelamin }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->tempat_lahir ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 flex items-center flex-wrap gap-1.5">
                                    <span>{{ $formatTgl($owner?->tanggal_lahir, 'd F Y') ?? '-' }}</span>
                                    @if ($umur !== null)
                                        <span class="px-2 py-0.5 rounded-2xl bg-slate-100 text-[11px] font-semibold text-slate-500">
                                            {{ $umur }} tahun
                                        </span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Identitas</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $owner?->jenis_identitas ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon</p>
                                <div class="flex items-center flex-wrap gap-2 mt-1">
                                    <p class="text-sm font-extrabold font-mono text-slate-900">{{ $owner?->no_tel ?: '-' }}</p>
                                    @if ($owner?->no_tel)
                                        <button type="button" data-copy="{{ $owner->no_tel }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-rimba-primary/40 hover:text-rimba-primary text-[10px] font-bold text-slate-500 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                        @if ($waLink)
                                            <a href="https://wa.me/{{ $waLink }}" target="_blank" rel="noopener"
                                               class="text-[11px] font-extrabold text-rimba-coral hover:underline print:hidden">WA ↗</a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Owner</p>
                                <div class="flex items-center flex-wrap gap-2 mt-1">
                                    @if ($owner?->email)
                                        <a href="mailto:{{ $owner->email }}" class="text-sm font-semibold text-rimba-primary hover:underline break-all">{{ $owner->email }}</a>
                                        <button type="button" data-copy="{{ $owner->email }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 hover:border-rimba-primary/40 hover:text-rimba-primary text-[10px] font-bold text-slate-500 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Alamat Domisili -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Alamat Domisili</h3>
                                    <p class="text-[11px] text-slate-400 mt-1">Lokasi tempat tinggal pemilik usaha</p>
                                </div>
                            </div>

                            @if ($alamatLengkapText)
                                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($alamatLengkapText) }}"
                                   target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rimba-soft text-rimba-primary hover:bg-rimba-primary hover:text-white text-[11px] font-extrabold transition print:hidden">
                                    Buka Google Maps ↗
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Provinsi</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->province ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kabupaten / Kota</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->regency ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kecamatan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->district ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelurahan / Desa</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->village ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Pos</p>
                                <p class="text-sm font-extrabold font-mono text-slate-900 mt-1">{{ $owner?->kode_pos ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</p>
                                <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $owner?->alamat ?: '-' }}</p>
                            </div>
                            @if ($alamatLengkapText)
                                <button type="button" data-copy="{{ $alamatLengkapText }}"
                                        class="copy-btn shrink-0 px-2.5 py-1 rounded-2xl border border-slate-200 bg-white hover:border-rimba-primary/40 hover:text-rimba-primary text-[10px] font-bold text-slate-500 transition cursor-pointer print:hidden">
                                    Salin
                                </button>
                            @endif
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (1/3) -->
                <div class="space-y-6">
                    <!-- Catatan -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-3.5">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <h3 class="text-sm font-extrabold text-slate-900">Catatan Admin</h3>
                            <span class="px-2 py-0.5 rounded-2xl text-[10px] font-bold {{ $owner?->catatan ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-400' }}">
                                {{ $owner?->catatan ? 'Ada Catatan' : 'Kosong' }}
                            </span>
                        </div>
                        @if ($owner?->catatan)
                            <div class="rounded-xl bg-amber-50/80 border border-amber-200 p-4 text-xs text-amber-900 leading-relaxed whitespace-pre-line">
                                {{ $owner->catatan }}
                            </div>
                        @else
                            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-200 p-5 text-center text-xs text-slate-400 font-medium">
                                Belum ada catatan pada profil owner ini.
                            </div>
                        @endif
                    </section>

                    <!-- Checklist Kelengkapan -->
                    <section id="cardChecklist" class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Kelengkapan Verifikasi</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Ringkasan kesiapan data owner</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $persenLengkap === 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $persenLengkap }}%
                            </span>
                        </div>

                        <ul class="space-y-2.5 text-xs">
                            @foreach ($checklist as $item)
                                <li class="flex items-center gap-2.5">
                                    @if ($item['ok'])
                                        <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 text-[10px] font-extrabold">✓</span>
                                        <span class="font-semibold text-slate-700">{{ $item['label'] }}</span>
                                    @else
                                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center shrink-0 text-[10px] font-extrabold">!</span>
                                        <span class="font-medium text-slate-400">{{ $item['label'] }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <a href="{{ route('superadmin.pengguna') }}"
                       class="block w-full py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-center text-xs font-extrabold shadow-sm transition print:hidden">
                        ← Kembali ke Data Pengguna
                    </a>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- TAB 2: DOKUMEN IDENTITAS (ZOOM + PUTAR 90°)               -->
            <!-- ========================================================= -->
            <div id="tab-dokumen" class="tab-panel hidden grid grid-cols-1 gap-6">
                <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Dokumen Identitas &amp; Foto Profil</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Klik gambar untuk memperbesar, zoom in/out, atau memutar foto saat verifikasi</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">
                            {{ $owner?->jenis_identitas ?: 'Identitas' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Foto Identitas -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto {{ $owner?->jenis_identitas ?: 'Identitas' }}</p>
                                @if ($fotoIdentitasUrl)
                                    <a href="{{ $fotoIdentitasUrl }}" target="_blank" rel="noopener"
                                       class="text-[11px] font-extrabold text-rimba-primary hover:underline print:hidden">Buka File ↗</a>
                                @endif
                            </div>

                            <button type="button"
                                    @if ($fotoIdentitasUrl)
                                        data-zoom-src="{{ $fotoIdentitasUrl }}"
                                        data-zoom-title="Foto {{ $owner?->jenis_identitas ?: 'Identitas' }} — {{ $namaTampil }}"
                                    @endif
                                    class="{{ $fotoIdentitasUrl ? 'zoom-trigger cursor-pointer group' : 'cursor-default' }} block w-full aspect-[16/10] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 relative">
                                @if ($fotoIdentitasUrl)
                                    <img src="{{ $fotoIdentitasUrl }}"
                                         alt="Foto Identitas {{ $namaTampil }}"
                                         class="w-full h-full object-cover"
                                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden w-full h-full flex-col items-center justify-center text-slate-400 gap-1.5 p-4 text-center">
                                        <span class="text-xs font-bold">File gambar tidak ditemukan</span>
                                        <span class="text-[10px] font-mono">{{ $owner->foto_identitas }}</span>
                                    </div>
                                    <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/40 flex items-center justify-center transition print:hidden">
                                        <span class="opacity-0 group-hover:opacity-100 px-3.5 py-2 rounded-xl bg-white/95 text-xs font-extrabold text-slate-900 shadow-sm transition">
                                            🔍 Perbesar &amp; Periksa
                                        </span>
                                    </span>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 gap-1">
                                        <span class="text-xs font-semibold">Belum ada foto identitas</span>
                                    </div>
                                @endif
                            </button>
                        </div>

                        <!-- Foto Profil -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto Profil Owner</p>
                                @if ($fotoProfilUrl)
                                    <a href="{{ $fotoProfilUrl }}" target="_blank" rel="noopener"
                                       class="text-[11px] font-extrabold text-rimba-primary hover:underline print:hidden">Buka File ↗</a>
                                @endif
                            </div>

                            <button type="button"
                                    @if ($fotoProfilUrl)
                                        data-zoom-src="{{ $fotoProfilUrl }}"
                                        data-zoom-title="Foto Profil — {{ $namaTampil }}"
                                    @endif
                                    class="{{ $fotoProfilUrl ? 'zoom-trigger cursor-pointer group' : 'cursor-default' }} block w-full aspect-[16/10] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 relative">
                                @if ($fotoProfilUrl)
                                    <img src="{{ $fotoProfilUrl }}"
                                         alt="Foto Profil {{ $namaTampil }}"
                                         class="w-full h-full object-cover"
                                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden w-full h-full flex-col items-center justify-center text-slate-400 gap-1.5 p-4 text-center">
                                        <span class="text-xs font-bold">File gambar tidak ditemukan</span>
                                        <span class="text-[10px] font-mono">{{ $owner->foto_profil }}</span>
                                    </div>
                                    <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/40 flex items-center justify-center transition print:hidden">
                                        <span class="opacity-0 group-hover:opacity-100 px-3.5 py-2 rounded-xl bg-white/95 text-xs font-extrabold text-slate-900 shadow-sm transition">
                                            🔍 Perbesar Foto
                                        </span>
                                    </span>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 gap-1">
                                        <span class="text-xs font-semibold">Belum ada foto profil</span>
                                    </div>
                                @endif
                            </button>
                        </div>
                    </div>
                </section>
            </div>

            <!-- ========================================================= -->
            <!-- TAB 3: TOKO RENTAL                                        -->
            <!-- ========================================================= -->
            <div id="tab-rental" class="tab-panel hidden grid grid-cols-1 gap-6">
                <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Toko Rental Milik Owner</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Usaha penyewaan alat outdoor yang dikelola oleh owner ini</p>
                        </div>
                        @if ($rental)
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold capitalize {{ $rentalBadgeClass }}">
                                {{ $rental->status }}
                            </span>
                        @endif
                    </div>

                    @if ($rental)
                        @php
                            $lokasiRental = implode(', ', array_filter([$rental->regency ?? null, $rental->province ?? null]));
                        @endphp
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                            <article class="rounded-2xl border border-slate-200/80 bg-gradient-to-br from-white to-rimba-soft/30 p-5 sm:p-6 space-y-5 hover:border-rimba-primary/40 transition">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <div class="w-12 h-12 rounded-2xl bg-rimba-primary text-white font-extrabold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                            {{ strtoupper(substr($rental->nama_usaha ?? 'RN', 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <h4 class="text-base font-extrabold text-slate-900 truncate">{{ $rental->nama_usaha }}</h4>
                                            <div class="flex items-center gap-1.5 mt-1">
                                                <span class="text-[11px] font-mono font-bold text-slate-500">{{ $rental->kode_rental }}</span>
                                                <button type="button" data-copy="{{ $rental->kode_rental }}"
                                                        class="copy-btn px-1.5 py-0.5 rounded bg-white border border-slate-200 text-[9px] font-bold text-slate-500 hover:text-rimba-primary transition cursor-pointer print:hidden">
                                                    Salin
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold capitalize shrink-0 {{ $rentalBadgeClass }}">
                                        {{ $rental->status }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div class="rounded-xl bg-white border border-slate-100 p-3.5">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi Usaha</p>
                                        <p class="font-bold text-slate-800 mt-1">{{ $lokasiRental ?: '-' }}</p>
                                    </div>
                                    <div class="rounded-xl bg-white border border-slate-100 p-3.5">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ID Rental</p>
                                        <p class="font-mono font-extrabold text-slate-800 mt-1">#{{ $rental->id ?? '-' }}</p>
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2.5 pt-1 print:hidden">
                                    <!-- BACKEND: ganti href="#" dengan route('detail.data.rental', $rental->id) -->
                                    <a href="#"
                                       class="flex-1 py-2.5 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-center text-xs font-extrabold shadow-sm transition">
                                        Lihat Detail Rental →
                                    </a>
                                    @if ($lokasiRental)
                                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($rental->nama_usaha . ' ' . $lokasiRental) }}"
                                           target="_blank" rel="noopener"
                                           class="py-2.5 px-4 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                                            Maps ↗
                                        </a>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @else
                        <div class="py-12 px-6 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200 space-y-2">
                            <p class="text-sm font-extrabold text-slate-700">Belum Ada Toko Rental</p>
                            <p class="text-xs text-slate-400">Owner ini belum mendaftarkan atau terhubung dengan toko rental mana pun.</p>
                        </div>
                    @endif
                </section>
            </div>

            <!-- ========================================================= -->
            <!-- TAB 4: AKUN LOGIN (users)                                 -->
            <!-- ========================================================= -->
            <div id="tab-akun" class="tab-panel hidden grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <!-- Info Akun -->
                <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Informasi Akun Login</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Kredensial autentikasi pada tabel <span class="font-mono">users</span></p>
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold {{ $statusBadge }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                            {{ $statusText }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Akun</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $akun->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Role Akun</p>
                            <p class="text-sm font-bold text-slate-800 mt-1">{{ ucfirst($akun->role?->nama_role ?? 'Owner') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Login</p>
                            <div class="flex items-center flex-wrap gap-2 mt-1">
                                <p class="text-sm font-semibold text-rimba-primary break-all">{{ $akun->email ?? '-' }}</p>
                                @if (!empty($akun->email))
                                    <button type="button" data-copy="{{ $akun->email }}"
                                            class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary transition cursor-pointer print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon Akun</p>
                            <div class="flex items-center flex-wrap gap-2 mt-1">
                                <p class="text-sm font-extrabold font-mono text-slate-900">{{ $akun->no_tel ?? '-' }}</p>
                                @if (!empty($akun->no_tel))
                                    <button type="button" data-copy="{{ $akun->no_tel }}"
                                            class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary transition cursor-pointer print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto Akun</p>
                            <div class="flex items-center gap-3 mt-1.5">
                                @if ($fotoAkunUrl)
                                    <button type="button"
                                            data-zoom-src="{{ $fotoAkunUrl }}"
                                            data-zoom-title="Foto Akun — {{ $akun->name ?? 'Owner' }}"
                                            class="zoom-trigger w-12 h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0 cursor-pointer">
                                        <img src="{{ $fotoAkunUrl }}" alt="Foto Akun" class="w-full h-full object-cover"
                                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                        <span class="hidden w-full h-full items-center justify-center text-xs font-bold text-slate-500">{{ $inisial }}</span>
                                    </button>
                                    <p class="text-[11px] font-mono text-slate-500 truncate">{{ $akun->foto }}</p>
                                @else
                                    <span class="text-xs text-slate-400 font-medium">Tidak ada foto akun</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Metadata Sistem -->
                <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3">Catatan Sistem</h3>
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">User ID</dt>
                            <dd class="font-mono font-extrabold text-slate-900">#{{ $akun->id ?? '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Owner ID</dt>
                            <dd class="font-mono font-extrabold text-slate-900">#{{ $owner?->id ?? '-' }}</dd>
                        </div>
                        <hr class="border-slate-100">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Akun Dibuat</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $formatTgl($akun->created_at ?? null, 'd M Y, H:i') ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Diperbarui</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $formatTgl($akun->updated_at ?? null, 'd M Y, H:i') ?? '-' }}</dd>
                        </div>
                    </dl>
                </section>
            </div>
        </main>
    </div>

    <!-- ================= MODAL LIGHTBOX (ZOOM & ROTATE) ================= -->
    <div id="modalFoto" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4 print:hidden">
        <div class="bg-white rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl flex flex-col max-h-[90vh]">
            <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-3.5 border-b border-slate-100">
                <p id="modalFotoJudul" class="text-sm font-extrabold text-slate-900 truncate"></p>
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button" id="zoomOutBtn" title="Perkecil" class="px-2.5 py-1 rounded-2xl border border-slate-200 hover:bg-slate-100 text-xs font-extrabold text-slate-700 cursor-pointer">−</button>
                    <button type="button" id="zoomInBtn" title="Perbesar" class="px-2.5 py-1 rounded-2xl border border-slate-200 hover:bg-slate-100 text-xs font-extrabold text-slate-700 cursor-pointer">+</button>
                    <button type="button" id="rotateBtn" title="Putar 90°" class="px-2.5 py-1 rounded-2xl border border-slate-200 hover:bg-slate-100 text-xs font-extrabold text-slate-700 cursor-pointer">↻ Putar</button>
                    <button type="button" id="resetViewBtn" title="Reset tampilan" class="px-2.5 py-1 rounded-2xl border border-slate-200 hover:bg-slate-100 text-[11px] font-bold text-slate-600 cursor-pointer">Reset</button>
                    <a id="openImgNewTab" href="#" target="_blank" rel="noopener" class="px-2.5 py-1 rounded-2xl bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">Tab Baru ↗</a>
                    <button type="button" id="tutupFoto" class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-slate-200 font-bold text-slate-700 cursor-pointer ml-1">✕</button>
                </div>
            </div>
            <div class="p-6 bg-slate-900/5 flex-1 overflow-auto flex items-center justify-center min-h-[300px]">
                <img id="modalFotoImg" src="" alt="Preview"
                     class="max-h-[65vh] rounded-xl object-contain transition-transform duration-200 shadow-sm">
            </div>
        </div>
    </div>

    <!-- ================= MODAL UBAH STATUS (AKTIF / NON-AKTIF / BANNED) ================= -->
    <div id="modalStatus" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 print:hidden">
        <form id="formStatus" action="#" method="POST" novalidate class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            @csrf
            @method('PUT')
            <input type="hidden" name="status" id="inputStatus">

            <div class="flex items-start justify-between gap-3">
                <div>
                    <h3 id="modalStatusJudul" class="text-base font-extrabold text-slate-900">Ubah Status Akun</h3>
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
        // -------- 1. Toast Helper --------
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

        // -------- 2. Copy ke Clipboard --------
        async function copyToClipboard(text, label = null) {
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
                showToast(label || ('Disalin: ' + text));
            } catch {
                showToast('Gagal menyalin teks.');
            }
        }

        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', () => copyToClipboard(btn.dataset.copy));
        });

        const SUMMARY_TEXT = @json($ringkasanCopy);
        document.getElementById('copySummaryBtn').addEventListener('click', () => {
            copyToClipboard(SUMMARY_TEXT, 'Ringkasan data owner disalin ke clipboard');
        });

        // -------- 3. Navigasi Tab + Hash URL --------
        function bukaTab(namaTab, updateHash = true) {
            const target = document.getElementById('tab-' + namaTab);
            if (!target) return;

            document.querySelectorAll('.tab-btn').forEach(b => {
                const aktif = b.dataset.tab === namaTab;
                b.classList.toggle('border-rimba-primary', aktif);
                b.classList.toggle('text-rimba-primary', aktif);
                b.classList.toggle('font-extrabold', aktif);
                b.classList.toggle('border-transparent', !aktif);
                b.classList.toggle('text-slate-500', !aktif);
                b.classList.toggle('font-bold', !aktif);
            });

            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            target.classList.remove('hidden');

            if (updateHash) history.replaceState(null, '', '#' + namaTab);
        }

        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => bukaTab(btn.dataset.tab));
        });

        // Shortcut dari 4 Kartu Ringkasan
        document.querySelectorAll('[data-jump]').forEach(btn => {
            btn.addEventListener('click', () => {
                const dest = btn.dataset.jump;
                if (dest === 'checklist') {
                    bukaTab('profil');
                    document.getElementById('cardChecklist').scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    bukaTab(dest);
                    document.getElementById('tab-' + dest).scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Buka tab sesuai hash jika ada (mis. #rental / #dokumen)
        const initialHash = window.location.hash.replace('#', '');
        if (['profil', 'dokumen', 'rental', 'akun'].includes(initialHash)) {
            bukaTab(initialHash, false);
        }

        // -------- 4. Lightbox Foto dengan Zoom & Putar --------
        const modalFoto = document.getElementById('modalFoto');
        const modalFotoImg = document.getElementById('modalFotoImg');
        const modalFotoJudul = document.getElementById('modalFotoJudul');
        const openImgNewTab = document.getElementById('openImgNewTab');
        let scale = 1;
        let rotation = 0;

        function applyImgTransform() {
            modalFotoImg.style.transform = `scale(${scale}) rotate(${rotation}deg)`;
        }

        function tutupModalFoto() {
            modalFoto.classList.add('hidden');
            modalFoto.classList.remove('flex');
            modalFotoImg.src = '';
        }

        document.querySelectorAll('.zoom-trigger').forEach(btn => {
            btn.addEventListener('click', () => {
                const src = btn.dataset.zoomSrc;
                if (!src) return;
                scale = 1;
                rotation = 0;
                applyImgTransform();
                modalFotoImg.src = src;
                modalFotoJudul.textContent = btn.dataset.zoomTitle || 'Preview Foto';
                openImgNewTab.href = src;
                modalFoto.classList.remove('hidden');
                modalFoto.classList.add('flex');
            });
        });

        document.getElementById('zoomInBtn').addEventListener('click', () => { scale = Math.min(3, +(scale + 0.25).toFixed(2)); applyImgTransform(); });
        document.getElementById('zoomOutBtn').addEventListener('click', () => { scale = Math.max(0.5, +(scale - 0.25).toFixed(2)); applyImgTransform(); });
        document.getElementById('rotateBtn').addEventListener('click', () => { rotation = (rotation + 90) % 360; applyImgTransform(); });
        document.getElementById('resetViewBtn').addEventListener('click', () => { scale = 1; rotation = 0; applyImgTransform(); });
        document.getElementById('tutupFoto').addEventListener('click', tutupModalFoto);
        modalFoto.addEventListener('click', e => { if (e.target === modalFoto) tutupModalFoto(); });

        // -------- 5. Modal Ubah Status Akun --------
        const NAMA_OWNER = @json($namaTampil);
        const modalStatus = document.getElementById('modalStatus');
        const formStatus = document.getElementById('formStatus');
        const inputStatus = document.getElementById('inputStatus');
        const catatanStatus = document.getElementById('catatanStatus');
        const errorCatatan = document.getElementById('errorCatatan');
        const alasanWrapper = document.getElementById('alasanWrapper');
        const quickReasonWrap = document.getElementById('quickReasonWrap');
        const charCount = document.getElementById('charCount');
        const btnSimpanStatus = document.getElementById('btnSimpanStatus');

        const STATUS_CFG = {
            aktif: {
                judul: 'Aktifkan Akun Owner',
                desc: `Akun ${NAMA_OWNER} akan kembali aktif dan dapat mengelola toko rental.`,
                btnTeks: 'Ya, Aktifkan',
                btnWarna: 'bg-emerald-600 hover:bg-emerald-700',
                wajibCatatan: false,
                alasan: [],
            },
            'non-aktif': {
                judul: 'Nonaktifkan Sementara',
                desc: `Akses akun ${NAMA_OWNER} akan ditangguhkan sementara.`,
                btnTeks: 'Simpan & Nonaktifkan',
                btnWarna: 'bg-amber-600 hover:bg-amber-700',
                wajibCatatan: true,
                alasan: [
                    'Dokumen identitas buram / perlu diperbarui',
                    'Data alamat atau toko rental belum lengkap',
                    'Permintaan nonaktif sementara dari owner',
                ],
            },
            banned: {
                judul: 'Banned Akun Owner',
                desc: `Akses akun ${NAMA_OWNER} akan diblokir dari platform RimbaRent.`,
                btnTeks: 'Ya, Banned Akun',
                btnWarna: 'bg-rose-600 hover:bg-rose-700',
                wajibCatatan: true,
                alasan: [
                    'Pelanggaran berat syarat & ketentuan mitra',
                    'Identitas atau legalitas usaha tidak valid',
                    'Keluhan pelanggan berulang tanpa penyelesaian',
                ],
            },
        };

        let activeCfg = null;

        function tutupModalStatus() {
            modalStatus.classList.add('hidden');
            modalStatus.classList.remove('flex');
            activeCfg = null;
        }

        document.querySelectorAll('.btn-status').forEach(btn => {
            btn.addEventListener('click', () => {
                const st = btn.dataset.status;
                const cfg = STATUS_CFG[st];
                if (!cfg) return;
                activeCfg = cfg;

                formStatus.action = btn.dataset.action || '#';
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
            if (formStatus.getAttribute('action') === '#') {
                e.preventDefault();
                tutupModalStatus();
                showToast('Tinggal pasang route update status di atribut data-action tombol.');
                return;
            }
            btnSimpanStatus.disabled = true;
            btnSimpanStatus.textContent = 'Menyimpan...';
        });

        document.getElementById('tutupStatus').addEventListener('click', tutupModalStatus);
        document.getElementById('batalStatus').addEventListener('click', tutupModalStatus);
        modalStatus.addEventListener('click', e => { if (e.target === modalStatus) tutupModalStatus(); });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                tutupModalFoto();
                tutupModalStatus();
            }
        });
    </script>
</body>
</html>
