<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Customer — RimbaRent</title>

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
    $akun = $pengguna->user ?? null;

    // Normalisasi status akun (aktif | non-aktif | banned)
    $rawStatus = strtolower(trim($akun?->status ?? ''));
    $statusNorm = $rawStatus === 'blokir' ? 'banned' : $rawStatus;

    [$statusBadge, $statusDot, $statusText, $statusColor, $statusDesc] = match ($statusNorm) {
        'aktif'     => ['bg-emerald-100/90 text-emerald-700', 'bg-emerald-500', 'Aktif',     'text-emerald-600', 'Customer dapat login & menyewa'],
        'non-aktif' => ['bg-amber-100/90 text-amber-700',     'bg-amber-500',   'Non-Aktif', 'text-amber-600',   'Akses login ditangguhkan sementara'],
        'banned'    => ['bg-rose-100/90 text-rose-700',       'bg-rose-500',    'Banned',    'text-rose-600',    'Akses akun diblokir permanen'],
        default     => ['bg-slate-100 text-slate-600',        'bg-slate-400',   ucfirst($rawStatus ?: '-'), 'text-slate-600', 'Akses login customer'],
    };

    // Helper: URL gambar aman
    $imgUrl = function (?string $path): ?string {
        if (! $path) return null;
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://')
            ? $path
            : asset('storage/' . ltrim($path, '/'));
    };

    // Helper: format nomor HP ke 62xxx untuk link WhatsApp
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

    $namaTampil = $pengguna->nama_lengkap ?: ($akun?->name ?? 'Customer');
    $inisial = collect(explode(' ', trim($namaTampil)))
        ->filter()->take(2)
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->implode('') ?: 'CS';

    $jenisKelamin = match ($pengguna->jenis_kelamin) {
        'L' => 'Laki-Laki',
        'P' => 'Perempuan',
        default => '-',
    };

    $umur = null;
    if ($pengguna->tanggal_lahir) {
        try { $umur = \Carbon\Carbon::parse($pengguna->tanggal_lahir)->age; } catch (\Throwable) {}
    }

    // Kontak utama & darurat
    $noTelUtama = $pengguna->no_tel ?: ($akun?->no_tel ?? null);
    $emailUtama = $pengguna->email ?: ($akun?->email ?? null);
    $waLink = $formatWa($noTelUtama);

    $noTelDarurat = $pengguna->no_tel_kontak_darurat ?? null;
    $telDaruratHref = $noTelDarurat ? 'tel:' . preg_replace('/\D+/', '', $noTelDarurat) : null;
    $waDaruratLink = $formatWa($noTelDarurat);

    // Masking nomor identitas
    $nomorIdentitas = (string) ($pengguna->nomor_identitas ?? '');
    $nomorMasked = strlen($nomorIdentitas) > 8
        ? substr($nomorIdentitas, 0, 4) . str_repeat('•', max(4, strlen($nomorIdentitas) - 8)) . substr($nomorIdentitas, -4)
        : ($nomorIdentitas ?: '-');

    // Foto aman (mendukung nama kolom foto_diri / foto_profil / poto_profil)
    $fotoDiriRaw = $pengguna->foto_diri ?? $pengguna->foto_profil ?? $pengguna->poto_profil ?? null;
    $fotoDiriUrl = $imgUrl($fotoDiriRaw);
    $fotoIdentitasUrl = $imgUrl($pengguna->foto_identitas ?? null);
    $fotoAkunUrl = $imgUrl($akun?->foto ?? null);
    $avatarHeroUrl = $fotoDiriUrl ?: $fotoAkunUrl;

    $catatanAdmin = $pengguna->catatan ?? $akun?->catatan ?? null;

    $domisiliSingkat = implode(', ', array_filter([$pengguna->regency ?? null, $pengguna->province ?? null]));
    $alamatLengkapText = implode(', ', array_filter([
        $pengguna->alamat ?? null,
        !empty($pengguna->village) ? 'Kel./Desa ' . $pengguna->village : null,
        !empty($pengguna->district) ? 'Kec. ' . $pengguna->district : null,
        $pengguna->regency ?? null,
        $pengguna->province ?? null,
        $pengguna->kode_pos ?? null,
    ]));

    // Checklist kelengkapan data customer
    $checklist = [
        ['label' => 'Biodata pribadi lengkap',      'ok' => (bool) ($pengguna->nama_lengkap && $pengguna->jenis_kelamin && $pengguna->tanggal_lahir)],
        ['label' => 'Golongan darah tercatat',      'ok' => (bool) $pengguna->golda],
        ['label' => 'Kontak darurat (SOS) lengkap', 'ok' => (bool) ($pengguna->nama_kontak_darurat && $pengguna->hub_kontak_darurat && $noTelDarurat)],
        ['label' => 'Alamat domisili terisi',       'ok' => (bool) ($pengguna->alamat && $pengguna->regency && $pengguna->kode_pos)],
        ['label' => 'Foto identitas terunggah',     'ok' => (bool) $pengguna->foto_identitas],
        ['label' => 'Foto diri (selfie) tersedia',  'ok' => (bool) $fotoDiriRaw],
    ];
    $jumlahLengkap = collect($checklist)->where('ok', true)->count();
    $persenLengkap = (int) round(($jumlahLengkap / count($checklist)) * 100);

    $ringkasanCopy = implode("\n", [
        "=== RINGKASAN CUSTOMER RIMBARENT ===",
        "Nama          : " . $namaTampil . ($pengguna->nama_panggilan ? ' ("' . $pengguna->nama_panggilan . '")' : ''),
        "ID Customer   : #" . $pengguna->id . " (User #" . ($akun?->id ?? '-') . ")",
        "Status        : " . $statusText,
        "Gol. Darah    : " . ($pengguna->golda ?: '-'),
        "Email         : " . ($emailUtama ?: '-'),
        "No. Telp      : " . ($noTelUtama ?: '-'),
        "Domisili      : " . ($domisiliSingkat ?: '-'),
        "Identitas     : " . ($pengguna->identitas ?: '-') . " — " . $nomorMasked,
        "Kontak SOS    : " . ($pengguna->nama_kontak_darurat ?: '-') . " (" . ($pengguna->hub_kontak_darurat ?: '-') . ") • " . ($noTelDarurat ?: '-'),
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
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">Detail Customer</h1>
                    <p class="text-[11px] text-slate-400 font-medium mt-1 truncate hidden sm:block">Biodata penyewa, golongan darah, kontak darurat, dan dokumen identitas</p>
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
                <p class="text-lg font-extrabold text-rimba-dark">RIMBARENT — Data Profil Customer</p>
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

            <!-- Breadcrumb & Tombol Aksi -->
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

                                @if ($pengguna->nama_panggilan)
                                    <span class="px-2.5 py-0.5 rounded-2xl bg-rimba-soft text-rimba-primary border border-rimba-primary/15 text-[11px] font-bold">
                                        "{{ $pengguna->nama_panggilan }}"
                                    </span>
                                @endif

                                <span class="px-2.5 py-0.5 rounded-2xl bg-sky-50 text-sky-700 border border-sky-200/70 text-[11px] font-extrabold">
                                    Customer
                                </span>

                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full text-[11px] font-bold {{ $statusBadge }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusDot }}"></span>
                                    {{ $statusText }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-500 font-medium">
                                <span class="px-2 py-0.5 rounded-2xl bg-slate-100 text-slate-700 font-mono font-bold text-[11px]">
                                    CST-{{ str_pad($pengguna->id, 4, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-slate-300">•</span>
                                <span>ID Customer: <strong class="text-slate-700">#{{ $pengguna->id }}</strong></span>
                                <span class="text-slate-300">•</span>
                                <span>User ID: <strong class="text-slate-700">#{{ $akun?->id ?? '-' }}</strong></span>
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
                                    data-action="{{ route('pengguna.aktif', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                Aktifkan Akun
                            </button>
                        @endif
                        @if ($statusNorm !== 'non-aktif')
                            <button type="button"
                                    data-status="non-aktif"
                                    data-action="{{ route('pengguna.nonaktif', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-amber-50 hover:border-amber-300 text-slate-700 hover:text-amber-800 text-xs font-extrabold transition cursor-pointer">
                                Nonaktifkan
                            </button>
                        @endif
                        @if ($statusNorm !== 'banned')
                            <button type="button"
                                    data-status="banned"
                                    data-action="{{ route('pengguna.banned', $pengguna->id) }}"
                                    class="btn-status px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                Banned
                            </button>
                        @endif
                    </div>
                </div>
            </section>

            <!-- ================= 4 KARTU RINGKASAN INTERAKTIF ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
                <!-- 1. Status Akun -->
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

                <!-- 2. Golongan Darah -->
                <button type="button" data-jump="checklist"
                        class="text-left bg-gradient-to-br from-rose-50/90 via-white to-white rounded-2xl border border-rose-200/70 hover:border-rose-300 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-rose-500 uppercase tracking-wider">Golongan Darah</p>
                        <span class="w-7 h-7 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 2.69l5.66 5.66a8 8 0 11-11.31 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-rose-600 mt-2">{{ $pengguna->golda ?: '-' }}</p>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium">Data darurat pendakian</p>
                </button>

                <!-- 3. Dokumen Identitas -->
                <button type="button" data-jump="dokumen"
                        class="text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rimba-primary/40 hover:bg-rimba-soft/20 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Identitas</p>
                        <span class="text-[10px] font-extrabold text-rimba-primary group-hover:translate-x-0.5 transition">Periksa →</span>
                    </div>
                    <p class="text-xl font-extrabold text-slate-900 mt-2 truncate">{{ $pengguna->identitas ?: '-' }}</p>
                    <p class="text-[11px] font-mono text-slate-500 mt-2 truncate">{{ $nomorMasked }}</p>
                </button>

                <!-- 4. Kontak Darurat (SOS) -->
                <button type="button" data-jump="darurat"
                        class="text-left bg-white rounded-2xl border border-orange-200/80 hover:border-rimba-coral hover:bg-orange-50/40 p-5 shadow-sm hover:shadow-md transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-rimba-coral uppercase tracking-wider">Kontak Darurat</p>
                        <span class="text-[10px] font-extrabold text-rimba-coral group-hover:translate-x-0.5 transition">SOS →</span>
                    </div>
                    <p class="text-lg font-extrabold text-slate-900 mt-2 truncate">{{ $pengguna->nama_kontak_darurat ?: '-' }}</p>
                    <p class="text-[11px] text-slate-500 mt-2 truncate font-medium">
                        {{ $pengguna->hub_kontak_darurat ?: '-' }}
                        @if ($noTelDarurat)
                            <span class="mx-1 text-slate-300">•</span>
                            <span class="font-mono">{{ $noTelDarurat }}</span>
                        @endif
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
                    Profil &amp; Kontak Darurat
                </button>
                <button type="button" data-tab="dokumen"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                    </svg>
                    Dokumen Identitas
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
            <!-- TAB 1: PROFIL, ALAMAT, SOS, CATATAN & CHECKLIST           -->
            <!-- ========================================================= -->
            <div id="tab-profil" class="tab-panel grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Kolom Kiri (2/3) -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Biodata Customer -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                            <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </span>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Biodata Pribadi</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Data diri penyewa sesuai kartu identitas</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $pengguna->nama_lengkap ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Panggilan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->nama_panggilan ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $jenisKelamin }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Golongan Darah</p>
                                <span class="inline-flex items-center gap-1.5 mt-1 px-2.5 py-0.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-extrabold text-rose-700">
                                    {{ $pengguna->golda ?: '-' }}
                                </span>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->tempat_lahir ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1 flex items-center flex-wrap gap-1.5">
                                    <span>{{ $formatTgl($pengguna->tanggal_lahir, 'd F Y') ?? '-' }}</span>
                                    @if ($umur !== null)
                                        <span class="px-2 py-0.5 rounded-2xl bg-slate-100 text-[11px] font-semibold text-slate-500">
                                            {{ $umur }} tahun
                                        </span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon</p>
                                <div class="flex items-center flex-wrap gap-2 mt-1">
                                    <p class="text-sm font-extrabold font-mono text-slate-900">{{ $pengguna->no_tel ?: '-' }}</p>
                                    @if ($pengguna->no_tel)
                                        <button type="button" data-copy="{{ $pengguna->no_tel }}"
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
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Customer</p>
                                <div class="flex items-center flex-wrap gap-2 mt-1">
                                    @if ($pengguna->email)
                                        <a href="mailto:{{ $pengguna->email }}" class="text-sm font-semibold text-rimba-primary hover:underline break-all">{{ $pengguna->email }}</a>
                                        <button type="button" data-copy="{{ $pengguna->email }}"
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
                                    <p class="text-[11px] text-slate-400 mt-1">Alamat tempat tinggal customer saat ini</p>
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
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->province ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kabupaten / Kota</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->regency ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kecamatan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->district ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelurahan / Desa</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->village ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Pos</p>
                                <p class="text-sm font-extrabold font-mono text-slate-900 mt-1">{{ $pengguna->kode_pos ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</p>
                                <p class="text-sm text-slate-700 mt-1 leading-relaxed">{{ $pengguna->alamat ?: '-' }}</p>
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
                    <!-- Kontak Darurat (SOS) -->
                    <section id="cardDarurat" class="bg-white rounded-2xl border border-orange-200/80 p-5 sm:p-6 shadow-sm space-y-4 relative overflow-hidden">
                        <div class="absolute inset-x-0 top-0 h-1 bg-rimba-coral"></div>

                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 pt-1">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-orange-100 text-rimba-coral flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                    </svg>
                                </span>
                                <h3 class="text-sm font-extrabold text-slate-900">Kontak Darurat (SOS)</h3>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-600 text-[10px] font-extrabold">Prioritas</span>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Kontak</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $pengguna->nama_kontak_darurat ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Hubungan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $pengguna->hub_kontak_darurat ?: '-' }}</p>
                            </div>
                            <div class="rounded-xl bg-orange-50/70 border border-orange-100 p-3.5 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Telepon Darurat</p>
                                    <p class="text-sm font-extrabold font-mono text-slate-900 mt-0.5 truncate">{{ $noTelDarurat ?: '-' }}</p>
                                </div>
                                @if ($noTelDarurat)
                                    <button type="button" data-copy="{{ $noTelDarurat }}"
                                            class="copy-btn shrink-0 px-2 py-1 rounded-2xl border border-orange-200 bg-white hover:bg-orange-100/70 text-[10px] font-bold text-slate-600 transition cursor-pointer print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-1 print:hidden">
                            @if ($telDaruratHref)
                                <a href="{{ $telDaruratHref }}"
                                   class="py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-center text-xs font-extrabold text-slate-700 transition">
                                    Telepon SOS
                                </a>
                            @else
                                <span class="py-2.5 rounded-xl border border-slate-100 bg-slate-50 text-center text-xs font-bold text-slate-300 cursor-not-allowed">
                                    Telepon SOS
                                </span>
                            @endif

                            @if ($waDaruratLink)
                                <a href="https://wa.me/{{ $waDaruratLink }}" target="_blank" rel="noopener"
                                   class="py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-center text-xs font-extrabold text-white shadow-sm transition">
                                    WhatsApp SOS
                                </a>
                            @else
                                <span class="py-2.5 rounded-xl bg-slate-100 text-center text-xs font-bold text-slate-400 cursor-not-allowed">
                                    WhatsApp SOS
                                </span>
                            @endif
                        </div>
                    </section>

                    <!-- Catatan Admin -->
                    @if ($catatanAdmin)
                        <section class="bg-white rounded-2xl border border-amber-200/80 p-5 sm:p-6 shadow-sm space-y-3">
                            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                                <h3 class="text-sm font-extrabold text-slate-900">Catatan Admin</h3>
                                <span class="px-2 py-0.5 rounded-2xl bg-amber-100 text-amber-700 text-[10px] font-bold">Ada Catatan</span>
                            </div>
                            <div class="rounded-xl bg-amber-50/80 border border-amber-200 p-3.5 text-xs text-amber-900 leading-relaxed whitespace-pre-line">
                                {{ $catatanAdmin }}
                            </div>
                        </section>
                    @endif

                    <!-- Kelengkapan Data Customer -->
                    <section id="cardChecklist" class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <h3 class="text-sm font-extrabold text-slate-900">Kelengkapan Verifikasi</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $jumlahLengkap }} dari {{ count($checklist) }} poin terpenuhi</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $persenLengkap === 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $persenLengkap }}%
                            </span>
                        </div>

                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all {{ $persenLengkap === 100 ? 'bg-emerald-500' : 'bg-rimba-primary' }}"
                                 style="width: {{ $persenLengkap }}%"></div>
                        </div>

                        <ul class="space-y-2.5 text-xs pt-1">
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
            <!-- TAB 2: DOKUMEN IDENTITAS (MASKING + ZOOM + PUTAR 90°)     -->
            <!-- ========================================================= -->
            <div id="tab-dokumen" class="tab-panel hidden grid grid-cols-1 gap-6">
                <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Dokumen Identitas &amp; Foto Diri</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Klik gambar untuk memperbesar, zoom in/out, atau memutar foto saat verifikasi</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">
                            {{ $pengguna->identitas ?: 'Identitas' }}
                        </span>
                    </div>

                    <!-- Nomor & Jenis Identitas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Identitas</p>
                            <p class="text-base font-extrabold text-slate-900 mt-1">{{ $pengguna->identitas ?: '-' }}</p>
                        </div>

                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Identitas</p>
                                <p id="nomorIdentitas"
                                   data-masked="{{ $nomorMasked }}"
                                   data-full="{{ $nomorIdentitas ?: '-' }}"
                                   class="text-sm sm:text-base font-extrabold font-mono text-slate-900 mt-1 truncate">
                                    {{ $nomorMasked }}
                                </p>
                            </div>
                            @if ($nomorIdentitas)
                                <div class="flex items-center gap-1.5 shrink-0 print:hidden">
                                    <button type="button" id="toggleNomor"
                                            class="px-2.5 py-1.5 rounded-2xl border border-slate-200 bg-white hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-[10px] font-bold text-slate-600 transition cursor-pointer">
                                        Lihat
                                    </button>
                                    <button type="button" data-copy="{{ $nomorIdentitas }}"
                                            class="copy-btn px-2.5 py-1.5 rounded-2xl border border-slate-200 bg-white hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-[10px] font-bold text-slate-600 transition cursor-pointer">
                                        Salin
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Foto Identitas & Foto Diri -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-1">
                        <!-- Foto Identitas -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto {{ $pengguna->identitas ?: 'Identitas' }}</p>
                                @if ($fotoIdentitasUrl)
                                    <a href="{{ $fotoIdentitasUrl }}" target="_blank" rel="noopener"
                                       class="text-[11px] font-extrabold text-rimba-primary hover:underline print:hidden">Buka File ↗</a>
                                @endif
                            </div>

                            <button type="button"
                                    @if ($fotoIdentitasUrl)
                                        data-zoom-src="{{ $fotoIdentitasUrl }}"
                                        data-zoom-title="Foto {{ $pengguna->identitas ?: 'Identitas' }} — {{ $namaTampil }}"
                                    @endif
                                    class="{{ $fotoIdentitasUrl ? 'zoom-trigger cursor-pointer group' : 'cursor-default' }} block w-full aspect-[16/10] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 relative">
                                @if ($fotoIdentitasUrl)
                                    <img src="{{ $fotoIdentitasUrl }}"
                                         alt="Foto Identitas {{ $namaTampil }}"
                                         class="w-full h-full object-cover"
                                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden w-full h-full flex-col items-center justify-center text-slate-400 gap-1.5 p-4 text-center">
                                        <span class="text-xs font-bold">File gambar tidak ditemukan</span>
                                        <span class="text-[10px] font-mono">{{ $pengguna->foto_identitas }}</span>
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

                        <!-- Foto Diri -->
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto Diri (Selfie)</p>
                                @if ($fotoDiriUrl)
                                    <a href="{{ $fotoDiriUrl }}" target="_blank" rel="noopener"
                                       class="text-[11px] font-extrabold text-rimba-primary hover:underline print:hidden">Buka File ↗</a>
                                @endif
                            </div>

                            <button type="button"
                                    @if ($fotoDiriUrl)
                                        data-zoom-src="{{ $fotoDiriUrl }}"
                                        data-zoom-title="Foto Diri — {{ $namaTampil }}"
                                    @endif
                                    class="{{ $fotoDiriUrl ? 'zoom-trigger cursor-pointer group' : 'cursor-default' }} block w-full aspect-[16/10] rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 relative">
                                @if ($fotoDiriUrl)
                                    <img src="{{ $fotoDiriUrl }}"
                                         alt="Foto Diri {{ $namaTampil }}"
                                         class="w-full h-full object-cover"
                                         onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                    <div class="hidden w-full h-full flex-col items-center justify-center text-slate-400 gap-1.5 p-4 text-center">
                                        <span class="text-xs font-bold">File gambar tidak ditemukan</span>
                                        <span class="text-[10px] font-mono">{{ $fotoDiriRaw }}</span>
                                    </div>
                                    <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/40 flex items-center justify-center transition print:hidden">
                                        <span class="opacity-0 group-hover:opacity-100 px-3.5 py-2 rounded-xl bg-white/95 text-xs font-extrabold text-slate-900 shadow-sm transition">
                                            🔍 Perbesar Foto
                                        </span>
                                    </span>
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-slate-400 gap-1">
                                        <span class="text-xs font-semibold">Belum ada foto diri</span>
                                    </div>
                                @endif
                            </button>
                        </div>
                    </div>
                </section>
            </div>

            <!-- ========================================================= -->
            <!-- TAB 3: AKUN LOGIN (users)                                 -->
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
                            <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $akun?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Role Akun</p>
                            <p class="text-sm font-bold text-slate-800 mt-1">{{ ucfirst($akun?->role?->nama_role ?? 'Customer') }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Login</p>
                            <div class="flex items-center flex-wrap gap-2 mt-1">
                                <p class="text-sm font-semibold text-rimba-primary break-all">{{ $akun?->email ?? '-' }}</p>
                                @if (!empty($akun?->email))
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
                                <p class="text-sm font-extrabold font-mono text-slate-900">{{ $akun?->no_tel ?? '-' }}</p>
                                @if (!empty($akun?->no_tel))
                                    <button type="button" data-copy="{{ $akun->no_tel }}"
                                            class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary transition cursor-pointer print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                        </div>
                        @if ($fotoAkunUrl)
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Foto Akun</p>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <button type="button"
                                            data-zoom-src="{{ $fotoAkunUrl }}"
                                            data-zoom-title="Foto Akun — {{ $akun?->name ?? 'Customer' }}"
                                            class="zoom-trigger w-12 h-12 rounded-xl overflow-hidden border border-slate-200 bg-slate-100 shrink-0 cursor-pointer">
                                        <img src="{{ $fotoAkunUrl }}" alt="Foto Akun" class="w-full h-full object-cover"
                                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                        <span class="hidden w-full h-full items-center justify-center text-xs font-bold text-slate-500">{{ $inisial }}</span>
                                    </button>
                                    <p class="text-[11px] font-mono text-slate-500 truncate">{{ $akun->foto }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                <!-- Metadata Sistem -->
                <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3">Catatan Sistem</h3>
                    <dl class="space-y-3 text-xs">
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">User ID</dt>
                            <dd class="font-mono font-extrabold text-slate-900">#{{ $akun?->id ?? '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Customer ID</dt>
                            <dd class="font-mono font-extrabold text-slate-900">#{{ $pengguna->id }}</dd>
                        </div>
                        <hr class="border-slate-100">
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Akun Dibuat</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $formatTgl($akun?->created_at ?? null, 'd M Y, H:i') ?? '-' }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <dt class="text-slate-400 font-semibold">Diperbarui</dt>
                            <dd class="text-right font-semibold text-slate-700">{{ $formatTgl($akun?->updated_at ?? null, 'd M Y, H:i') ?? '-' }}</dd>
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
                            Catatan <span class="text-rose-500">*</span>
                        </label>
                        <span id="charCount" class="text-[10px] font-semibold text-slate-400">0 / 500</span>
                    </div>
                    <textarea id="catatanStatus" name="catatan" rows="3" maxlength="500"
                              placeholder="Tulis alasan penonaktifan atau banned..."
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary resize-none"></textarea>
                    <p id="errorCatatan" class="hidden text-[11px] font-bold text-rose-600 mt-1">
                        Catatan wajib diisi sebelum menyimpan.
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
            copyToClipboard(SUMMARY_TEXT, 'Ringkasan data customer disalin ke clipboard');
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
                if (dest === 'darurat') {
                    bukaTab('profil');
                    document.getElementById('cardDarurat').scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else if (dest === 'checklist') {
                    bukaTab('profil');
                    document.getElementById('cardChecklist').scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    bukaTab(dest);
                    document.getElementById('tab-' + dest).scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        const initialHash = window.location.hash.replace('#', '');
        if (['profil', 'dokumen', 'akun'].includes(initialHash)) {
            bukaTab(initialHash, false);
        }

        // -------- 4. Toggle Lihat / Sembunyikan Nomor Identitas --------
        const nomorEl = document.getElementById('nomorIdentitas');
        const toggleBtn = document.getElementById('toggleNomor');
        if (toggleBtn && nomorEl) {
            let nomorTampil = false;
            toggleBtn.addEventListener('click', () => {
                nomorTampil = !nomorTampil;
                nomorEl.textContent = nomorTampil ? nomorEl.dataset.full : nomorEl.dataset.masked;
                toggleBtn.textContent = nomorTampil ? 'Tutup' : 'Lihat';
            });
        }

        // -------- 5. Lightbox Foto dengan Zoom & Putar --------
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

        // -------- 6. Modal Ubah Status Akun (Aktif / Non-Aktif / Banned) --------
        const NAMA_CUSTOMER = @json($namaTampil);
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
                judul: 'Aktifkan Akun Customer',
                desc: `Akun ${NAMA_CUSTOMER} akan kembali aktif dan dapat login serta menyewa.`,
                btnTeks: 'Ya, Aktifkan',
                btnWarna: 'bg-emerald-600 hover:bg-emerald-700',
                wajibCatatan: false,
                alasan: [],
            },
            'non-aktif': {
                judul: 'Nonaktifkan Akun Customer',
                desc: `Akses login akun ${NAMA_CUSTOMER} akan ditangguhkan sementara.`,
                btnTeks: 'Simpan & Nonaktifkan',
                btnWarna: 'bg-amber-600 hover:bg-amber-700',
                wajibCatatan: true,
                alasan: [
                    'Foto identitas buram / perlu diunggah ulang',
                    'Data kontak darurat belum valid',
                    'Permintaan nonaktif sementara dari penyewa',
                ],
            },
            banned: {
                judul: 'Banned Akun Customer',
                desc: `Akses akun ${NAMA_CUSTOMER} akan diblokir permanen dari RimbaRent.`,
                btnTeks: 'Ya, Banned Akun',
                btnWarna: 'bg-rose-600 hover:bg-rose-700',
                wajibCatatan: true,
                alasan: [
                    'Dokumen identitas palsu / tidak sesuai wajah',
                    'Kerusakan atau kehilangan alat tanpa tanggung jawab',
                    'Pelanggaran berat syarat & ketentuan penyewaan',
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
            if (catatanStatus.value.trim().length > 0) errorCatatan.classList.add('hidden');
        });

        formStatus.addEventListener('submit', e => {
            if (activeCfg?.wajibCatatan && catatanStatus.value.trim() === '') {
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

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                tutupModalFoto();
                tutupModalStatus();
            }
        });
    </script>
</body>
</html>
