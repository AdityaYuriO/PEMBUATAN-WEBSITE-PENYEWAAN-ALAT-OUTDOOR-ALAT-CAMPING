<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mitra Rental — {{ $rental->nama_usaha ?? 'RimbaRent' }}</title>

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

        .masked-value {
            filter: blur(5px);
            user-select: none;
            transition: filter 180ms ease;
        }

        .panel-animate {
            animation: panelFadeIn 220ms ease-out;
        }
        @keyframes panelFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            #panel-toko,
            #panel-owner {
                display: grid !important;
                break-inside: avoid;
                margin-top: 1.25rem !important;
            }
        }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

@php
    $owner   = $rental->owner ?? null;
    $ownerId = $rental->owner_id ?? $owner?->id;

    // Normalisasi status
    $rawStatus     = strtolower(trim($rental->status ?? ''));
    $currentStatus = $rawStatus === 'blokir' ? 'banned' : $rawStatus;

    [$badgeClass, $dotClass, $statusLabel, $statusNoteBg, $statusDescRingkas] = match ($currentStatus) {
        'aktif'     => ['bg-emerald-100/90 text-emerald-700', 'bg-emerald-500 animate-pulse', 'Aktif',     'bg-emerald-50 border-emerald-200 text-emerald-800', 'Toko tayang di katalog pengunjung & aktif menerima pesanan sewa.'],
        'pending'   => ['bg-amber-100/90 text-amber-700',     'bg-amber-500 animate-pulse',   'Pending',   'bg-amber-50 border-amber-200 text-amber-800',       'Pendaftaran mitra ini menunggu verifikasi & persetujuan admin.'],
        'non-aktif' => ['bg-slate-200/80 text-slate-700',     'bg-slate-500',                 'Non-Aktif', 'bg-slate-100 border-slate-200 text-slate-700',      'Toko dinonaktifkan sementara dan disembunyikan dari pencarian penyewa.'],
        'banned'    => ['bg-rose-100/90 text-rose-700',       'bg-rose-500',                  'Banned',    'bg-rose-50 border-rose-200 text-rose-800',          'Akses operasional toko dibekukan karena pelanggaran ketentuan.'],
        default     => ['bg-slate-100 text-slate-500',        'bg-slate-400',                 ucfirst($rawStatus ?: '-'), 'bg-slate-50 border-slate-200 text-slate-600', 'Status toko saat ini belum terklasifikasi.'],
    };

    $aktifLabel = match ($currentStatus) {
        'pending'             => 'Verifikasi & Aktifkan',
        'non-aktif', 'banned' => 'Aktifkan Kembali',
        default               => 'Status Sudah Aktif',
    };
    $aktifDesc = match ($currentStatus) {
        'pending'             => 'Setujui toko agar tampil di katalog',
        'non-aktif', 'banned' => 'Pulihkan operasional & tampilkan toko',
        default               => 'Toko tampil di katalog & terima sewa',
    };

    // Format Rupiah aman
    $formatRp = function ($val): string {
        if ($val === null || $val === '') return 'Rp 0';
        if (is_numeric($val)) return 'Rp ' . number_format((float) $val, 0, ',', '.');
        return 'Rp ' . ltrim((string) $val, 'Rp. ');
    };

    $saldoNum   = is_numeric($rental->saldo) ? (float) $rental->saldo : 0;
    $tundaNum   = is_numeric($rental->pembayaran_tertunda) ? (float) $rental->pembayaran_tertunda : 0;
    $totalDana  = $saldoNum + $tundaNum;

    // Format tanggal aman dalam Bahasa Indonesia
    $parseDate = function ($val): ?\Carbon\Carbon {
        if (empty($val)) return null;
        try {
            return \Carbon\Carbon::parse($val)->locale('id');
        } catch (\Throwable) {
            return null;
        }
    };

    $tglGabung  = $parseDate($rental->tanggal_bergabung);
    $tglLahir   = $parseDate($owner?->tanggal_lahir);
    $rCreatedAt = $parseDate($rental->created_at);
    $rUpdatedAt = $parseDate($rental->updated_at);
    $oCreatedAt = $parseDate($owner?->created_at);
    $oUpdatedAt = $parseDate($owner?->updated_at);

    // Normalisasi WhatsApp (08... -> 628...)
    $formatWa = function (?string $phone): ?string {
        if (! $phone) return null;
        $digits = preg_replace('/\D+/', '', $phone);
        if (! $digits) return null;
        if (str_starts_with($digits, '0')) return '62' . substr($digits, 1);
        if (str_starts_with($digits, '8')) return '62' . $digits;
        return $digits;
    };
    $ownerWa = $formatWa($owner?->no_tel);

    // Inisial fallback
    $makeInisial = function (?string $text, string $fallback = 'RR'): string {
        $init = collect(explode(' ', trim($text ?? '')))
            ->filter()->take(2)
            ->map(fn ($w) => strtoupper(mb_substr($w, 0, 1)))
            ->implode('');
        return $init ?: $fallback;
    };
    $logoInisial  = $makeInisial($rental->nama_usaha, 'RT');
    $ownerInisial = $makeInisial($owner?->nama_lengkap, 'OW');

    // URL Asset Storage (aman bila kosong)
    $logoUrl       = $rental->logo ? asset('storage/' . $rental->logo) : null;
    $ktpUrl        = $owner?->foto_identitas ? asset('storage/' . $owner->foto_identitas) : null;
    $fotoProfilUrl = $owner?->foto_profil ? asset('storage/' . $owner->foto_profil) : null;
    $fotoDiriUrl   = $owner?->foto_diri ? asset('storage/' . $owner->foto_diri) : null;
    $avatarOwnerUrl = $fotoDiriUrl ?: $fotoProfilUrl;

    // Jenis kelamin aman
    $jenisKelaminLabel = match (strtoupper(trim($owner?->jenis_kelamin ?? ''))) {
        'L' => 'Laki-Laki',
        'P' => 'Perempuan',
        default => $owner?->jenis_kelamin ?: '-',
    };

    // Koordinat & URL Google Maps
    $hasCoords = filled($rental->lintang) && filled($rental->bujur);
    $coordText = $hasCoords ? trim($rental->lintang) . ', ' . trim($rental->bujur) : '';
    $mapsQuery = $hasCoords
        ? urlencode($coordText)
        : urlencode(trim(implode(' ', array_filter([$rental->nama_usaha, $rental->alamat, $rental->regency, $rental->province]))));
    $mapsUrl   = "https://www.google.com/maps/search/?api=1&query={$mapsQuery}";
    $dirUrl    = $hasCoords ? "https://www.google.com/maps/dir/?api=1&destination=" . urlencode($coordText) : null;

    // Alamat lengkap 1 baris untuk salin cepat
    $alamatTokoFull = trim(implode(', ', array_filter([
        $rental->alamat,
        $rental->village,
        $rental->district,
        $rental->regency,
        $rental->province,
    ])));

    // Info transfer 1 baris
    $infoTransfer = trim(implode(' | ', array_filter([
        $rental->nama_bank,
        $rental->nomor_rekening,
        $rental->pemilik_akun_bank ? 'a.n. ' . $rental->pemilik_akun_bank : null,
    ])));

    // Ringkasan teks siap tempel ke WA/catatan
    $ringkasanTeks = implode("\n", [
        "*Detail Mitra RimbaRent*",
        "Nama Usaha: " . ($rental->nama_usaha ?: '-'),
        "Kode Rental: " . ($rental->kode_rental ?: '-'),
        "Status: {$statusLabel}",
        "Email Toko: " . ($rental->email ?: '-'),
        "Lokasi: " . trim(implode(', ', array_filter([$rental->regency, $rental->province]))),
        "Saldo: " . $formatRp($rental->saldo),
        "Bank: " . ($infoTransfer ?: '-'),
        "Owner: " . ($owner?->nama_lengkap ?: '-'),
        "No. Telp/WA: " . ($owner?->no_tel ?: '-'),
    ]);

    // Kelengkapan berkas owner
    $totalBerkas = 3;
    $berkasTerisi = (int) filled($owner?->foto_identitas) + (int) filled($owner?->foto_profil) + (int) filled($owner?->foto_diri);
@endphp

    <!-- ================= SIDEBAR MODULAR ================= -->
    <div class="print:hidden">
        @include('layouts.superadmin-sidebar')
    </div>

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header -->
        <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30 print:hidden">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('superadmin.data.rental') }}"
                   title="Kembali ke Data Rental"
                   class="w-9 h-9 rounded-xl border border-slate-200 bg-white hover:bg-rimba-soft hover:border-rimba-primary/30 text-slate-600 hover:text-rimba-primary flex items-center justify-center transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">Detail Mitra Rental</h1>
                    <p class="text-[11px] text-slate-400 font-medium mt-1 truncate hidden sm:block">Pantau profil usaha, lokasi toko, rekening pencairan, dan data pemilik</p>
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
                    <div class="text-left leading-tight hidden sm:block">
                        <p class="text-xs font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1440px] w-full mx-auto">

            <!-- Header Khusus Cetak Browser -->
            <div class="hidden print:block border-b-2 border-rimba-primary pb-3 mb-4">
                <p class="text-lg font-extrabold text-rimba-dark">RIMBARENT — Detail Mitra Rental</p>
                <p class="text-xs text-slate-500">{{ $rental->nama_usaha }} ({{ $rental->kode_rental }}) • Dicetak {{ now()->locale('id')->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>

            <!-- Flash Alert & Validation Errors -->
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
            @if ($errors->any())
                <div data-flash class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold shadow-sm space-y-1 print:hidden">
                    @foreach ($errors->all() as $err)
                        <p>• {{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Breadcrumb & Aksi Cepat -->
            <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
                <nav class="flex items-center gap-2 text-xs font-medium text-slate-400 min-w-0">
                    <a href="{{ route('superadmin.data.rental') }}" class="hover:text-rimba-primary transition shrink-0">Data Rental</a>
                    <span>/</span>
                    <span class="text-slate-700 font-bold truncate max-w-[260px]">{{ $rental->nama_usaha }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            data-copy="{{ $ringkasanTeks }}"
                            data-copy-msg="Ringkasan mitra disalin!"
                            class="copy-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-rimba-soft hover:text-rimba-primary hover:border-rimba-primary/30 shadow-sm transition cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        Salin Ringkasan
                    </button>

                    @if ($ownerWa)
                        <a href="https://wa.me/{{ $ownerWa }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rimba-soft text-rimba-primary border border-rimba-primary/15 text-xs font-extrabold hover:bg-rimba-primary hover:text-white transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            Hubungi Owner
                        </a>
                    @endif

                    <a href="{{ route('cetak.rental', $rental->id) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 shadow-sm transition">
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Cetak
                    </a>
                </div>
            </div>

            <!-- ================= HERO BANNER USAHA ================= -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                    <!-- Kiri: Logo + Identitas Toko -->
                    <div class="flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5 min-w-0">
                        <button type="button"
                                @if ($logoUrl)
                                    data-lightbox-src="{{ $logoUrl }}"
                                    data-lightbox-download="{{ $logoUrl }}"
                                    data-lightbox-title="Logo Usaha — {{ $rental->nama_usaha }}"
                                @endif
                                class="{{ $logoUrl ? 'lightbox-trigger cursor-pointer' : 'cursor-default' }} w-20 h-20 rounded-2xl overflow-hidden border-2 border-rimba-soft shadow-sm shrink-0 group relative bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light flex items-center justify-center">
                            @if ($logoUrl)
                                <img src="{{ $logoUrl }}"
                                     alt="Logo {{ $rental->nama_usaha }}"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                     class="w-full h-full object-cover">
                                <span class="hidden text-lg font-extrabold text-rimba-cream tracking-wide">{{ $logoInisial }}</span>
                                <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/35 flex items-center justify-center transition print:hidden">
                                    <svg class="w-4 h-4 text-white opacity-0 group-hover:opacity-100 transition" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16zm0-11v6m-3-3h6"/>
                                    </svg>
                                </span>
                            @else
                                <span class="text-lg font-extrabold text-rimba-cream tracking-wide">{{ $logoInisial }}</span>
                            @endif
                        </button>

                        <div class="space-y-2 min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $rental->nama_usaha }}</h2>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold {{ $badgeClass }}">
                                    <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dotClass }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <!-- Kode Rental & ID -->
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-xs text-slate-500 font-medium">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-2xl bg-slate-100 text-slate-700 font-mono font-bold text-[11px]">
                                    <span>{{ $rental->kode_rental ?: '-' }}</span>
                                    @if ($rental->kode_rental)
                                        <button type="button" data-copy="{{ $rental->kode_rental }}"
                                                class="copy-btn text-slate-400 hover:text-rimba-primary transition cursor-pointer print:hidden"
                                                title="Salin kode rental">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                        </button>
                                    @endif
                                </span>
                                <span class="text-slate-300">•</span>
                                <span>ID Rental: <strong class="text-slate-700 font-mono">#{{ $rental->id }}</strong></span>
                                <span class="text-slate-300">•</span>
                                <span>Owner ID: <strong class="text-slate-700 font-mono">#{{ $ownerId ?: '-' }}</strong></span>
                            </div>

                            <!-- Email & Domisili singkat -->
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="truncate">{{ $rental->email ?: '-' }}</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span>{{ trim(implode(', ', array_filter([$rental->regency, $rental->province]))) ?: '-' }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Tombol Aksi Status Cepat Kontekstual -->
                    <div class="flex flex-wrap items-center gap-2 lg:border-l lg:border-slate-100 lg:pl-6 shrink-0 print:hidden">
                        @if ($currentStatus !== 'aktif')
                            <button type="button"
                                    data-open-status-modal
                                    data-status="aktif"
                                    data-action="{{ route('status.aktif', $rental->id) }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $currentStatus === 'pending' ? 'ACC & Aktifkan' : 'Aktifkan Kembali' }}
                            </button>
                        @endif
                        @if ($currentStatus !== 'non-aktif')
                            <button type="button"
                                    data-open-status-modal
                                    data-status="non-aktif"
                                    data-action="{{ route('status.nonaktif', $rental->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                                Nonaktifkan
                            </button>
                        @endif
                        @if ($currentStatus !== 'banned')
                            <button type="button"
                                    data-open-status-modal
                                    data-status="banned"
                                    data-action="{{ route('status.banned', $rental->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200/80 hover:border-rose-600 text-xs font-bold transition cursor-pointer">
                                Banned
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Banner Status Ringkas -->
                <div class="rounded-xl border px-4 py-3 flex items-center justify-between gap-3 text-xs {{ $statusNoteBg }}">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="font-semibold leading-relaxed">{{ $statusDescRingkas }}</p>
                    </div>
                    @if ($rUpdatedAt)
                        <span class="hidden md:inline-block text-[10px] font-bold opacity-75 whitespace-nowrap shrink-0">
                            Update {{ $rUpdatedAt->diffForHumans() }}
                        </span>
                    @endif
                </div>
            </section>

            <!-- ================= 4 KARTU RINGKASAN ================= -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <!-- Saldo -->
                <div class="bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light text-white rounded-2xl p-5 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-6 -top-6 w-24 h-24 rounded-full bg-white/10"></div>
                    <p class="text-[10px] font-bold text-rimba-cream/75 uppercase tracking-wider">Saldo Tersedia</p>
                    <p class="text-2xl font-extrabold tracking-tight mt-2">{{ $formatRp($rental->saldo) }}</p>
                    <p class="text-[11px] text-rimba-cream/80 mt-2 font-medium truncate">
                        Siap ditarik ke {{ $rental->nama_bank ?: 'rekening tujuan' }}
                    </p>
                </div>

                <!-- Pembayaran Tertunda -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pembayaran Tertunda</p>
                        <span class="w-7 h-7 rounded-2xl bg-amber-100/80 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-2xl font-extrabold text-slate-900 tracking-tight mt-2">{{ $formatRp($rental->pembayaran_tertunda) }}</p>
                    <p class="text-[11px] text-amber-600 mt-2 font-semibold">
                        @if ($totalDana > 0)
                            Total dana: {{ $formatRp($totalDana) }}
                        @else
                            Menunggu penyelesaian sewa
                        @endif
                    </p>
                </div>

                <!-- Tanggal Bergabung -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Bergabung</p>
                        <span class="w-7 h-7 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </span>
                    </div>
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-2 truncate">
                        {{ $tglGabung ? $tglGabung->translatedFormat('d M Y') : ($rental->tanggal_bergabung ?: '-') }}
                    </p>
                    <p class="text-[11px] text-slate-400 mt-2 font-medium">
                        {{ $tglGabung ? 'Bergabung ' . $tglGabung->diffForHumans() : 'Mitra resmi terdaftar' }}
                    </p>
                </div>

                <!-- Ringkasan Owner (Klik pindah tab) -->
                <button type="button" id="jumpOwnerBtn"
                        class="text-left bg-white rounded-2xl border border-slate-200/80 hover:border-rimba-primary/40 hover:bg-rimba-soft/30 p-5 shadow-sm transition cursor-pointer group">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemilik Usaha</p>
                        <span class="text-[10px] font-extrabold text-rimba-primary group-hover:translate-x-0.5 transition">Lihat →</span>
                    </div>
                    <p class="text-lg font-extrabold text-slate-900 tracking-tight mt-2 truncate">{{ $owner?->nama_lengkap ?: '-' }}</p>
                    <p class="text-[11px] text-slate-500 mt-2 font-medium truncate">
                        {{ $owner?->no_tel ?: '-' }} • {{ $owner?->jenis_identitas ?: 'Identitas' }}
                    </p>
                </button>
            </div>

            <!-- ================= NAVIGASI TAB ================= -->
            <div class="flex items-center gap-1 border-b border-slate-200/80 overflow-x-auto no-scrollbar print:hidden">
                <button type="button" data-tab="toko"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-extrabold border-b-2 border-rimba-primary text-rimba-primary whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 6h14a2 2 0 012 2v11a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z"/>
                    </svg>
                    Data Toko &amp; Rekening
                </button>
                <button type="button" data-tab="owner"
                        class="tab-btn inline-flex items-center gap-2 px-4 sm:px-5 py-3 text-xs sm:text-sm font-bold border-b-2 border-transparent text-slate-500 hover:text-slate-800 whitespace-nowrap transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Profil Owner &amp; Dokumen
                    <span class="px-1.5 py-0.5 rounded-2xl text-[10px] font-extrabold {{ $berkasTerisi === $totalBerkas ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $berkasTerisi }}/{{ $totalBerkas }}
                    </span>
                </button>
            </div>

            <!-- ========================================================= -->
            <!-- PANEL TAB 1: DATA TOKO, LOKASI & REKENING                 -->
            <!-- ========================================================= -->
            <div id="panel-toko" class="panel-animate grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Kolom Kiri (2/3) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Card: Informasi Usaha -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                            <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Informasi Usaha</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Identitas resmi toko penyewaan alat outdoor di platform</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Usaha</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $rental->nama_usaha ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Rental</p>
                                <div class="flex items-center gap-2 mt-1">
                                    <p class="text-sm font-extrabold text-slate-900 font-mono">{{ $rental->kode_rental ?: '-' }}</p>
                                    @if ($rental->kode_rental)
                                        <button type="button" data-copy="{{ $rental->kode_rental }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Operasional Usaha</p>
                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                    @if ($rental->email)
                                        <a href="mailto:{{ $rental->email }}" class="text-sm font-semibold text-rimba-primary hover:underline break-all">{{ $rental->email }}</a>
                                        <button type="button" data-copy="{{ $rental->email }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Bergabung</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">
                                    {{ $tglGabung ? $tglGabung->translatedFormat('d F Y') : ($rental->tanggal_bergabung ?: '-') }}
                                </p>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">File Logo Usaha</p>
                                <div class="flex items-center justify-between gap-4 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-11 h-11 rounded-xl overflow-hidden bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light flex items-center justify-center text-rimba-cream font-extrabold text-xs shrink-0">
                                            @if ($logoUrl)
                                                <img src="{{ $logoUrl }}"
                                                     alt="Logo {{ $rental->nama_usaha }}"
                                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                                     class="w-full h-full object-cover">
                                                <span class="hidden">{{ $logoInisial }}</span>
                                            @else
                                                {{ $logoInisial }}
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-slate-800 truncate">{{ $rental->nama_usaha }}</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5 truncate">{{ $rental->logo ? basename($rental->logo) : 'Belum ada file logo' }}</p>
                                        </div>
                                    </div>
                                    @if ($logoUrl)
                                        <button type="button"
                                                data-lightbox-src="{{ $logoUrl }}"
                                                data-lightbox-download="{{ $logoUrl }}"
                                                data-lightbox-title="Logo Usaha — {{ $rental->nama_usaha }}"
                                                class="lightbox-trigger px-3 py-1.5 rounded-2xl border border-slate-200 bg-white hover:bg-rimba-soft hover:text-rimba-primary text-[11px] font-bold text-slate-600 transition shrink-0 cursor-pointer print:hidden">
                                            Preview
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Card: Lokasi Toko & Titik Koordinat -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Lokasi Toko &amp; Titik Peta</h3>
                                    <p class="text-[11px] text-slate-400 mt-1">Alamat pengambilan alat serta koordinat geografis toko</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 print:hidden">
                                @if ($dirUrl)
                                    <a href="{{ $dirUrl }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl border border-slate-200 bg-white text-slate-600 text-[11px] font-bold hover:bg-slate-50 transition">
                                        Rute ↗
                                    </a>
                                @endif
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-rimba-soft text-rimba-primary text-[11px] font-extrabold hover:bg-rimba-primary hover:text-white transition">
                                    Buka di Google Maps
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Provinsi</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $rental->province ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kabupaten / Kota</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $rental->regency ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kecamatan</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $rental->district ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelurahan / Desa</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $rental->village ?: '-' }}</p>
                            </div>
                        </div>

                        <!-- Alamat Lengkap -->
                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4 flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap Toko</p>
                                <p class="text-sm font-medium text-slate-700 mt-1.5 leading-relaxed">{{ $rental->alamat ?: '-' }}</p>
                            </div>
                            @if ($alamatTokoFull)
                                <button type="button" data-copy="{{ $alamatTokoFull }}" data-copy-msg="Alamat lengkap disalin!"
                                        class="copy-btn px-2.5 py-1 rounded-2xl border border-slate-200 bg-white text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer shrink-0 print:hidden">
                                    Salin
                                </button>
                            @endif
                        </div>

                        <!-- Koordinat -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lintang (Latitude)</p>
                                    <p class="text-sm font-extrabold font-mono text-slate-900 mt-0.5 truncate">{{ $rental->lintang ?: '-' }}</p>
                                </div>
                                @if ($rental->lintang)
                                    <button type="button" data-copy="{{ $rental->lintang }}"
                                            class="copy-btn px-2.5 py-1 rounded-2xl border border-slate-200 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer shrink-0 print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                            <div class="rounded-xl border border-slate-200/80 p-3.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Bujur (Longitude)</p>
                                    <p class="text-sm font-extrabold font-mono text-slate-900 mt-0.5 truncate">{{ $rental->bujur ?: '-' }}</p>
                                </div>
                                @if ($rental->bujur)
                                    <button type="button" data-copy="{{ $rental->bujur }}"
                                            class="copy-btn px-2.5 py-1 rounded-2xl border border-slate-200 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer shrink-0 print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>
                        </div>

                        @if ($hasCoords)
                            <div class="flex justify-end print:hidden">
                                <button type="button" data-copy="{{ $coordText }}" data-copy-msg="Koordinat disalin: {{ $coordText }}"
                                        class="copy-btn text-[11px] font-bold text-rimba-primary hover:underline cursor-pointer">
                                    Salin titik koordinat lengkap ({{ $coordText }})
                                </button>
                            </div>
                        @endif

                        <!-- Preview Peta Embed -->
                        <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-100 h-60 sm:h-72 relative print:hidden">
                            @if ($hasCoords)
                                <iframe
                                    src="https://maps.google.com/maps?q={{ urlencode($coordText) }}&z=15&output=embed"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    title="Lokasi {{ $rental->nama_usaha }}">
                                </iframe>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-center p-6 text-slate-400 gap-2">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <p class="text-xs font-bold text-slate-600">Titik koordinat belum diisi</p>
                                    <p class="text-[11px]">Gunakan tombol "Buka di Google Maps" untuk mencari berdasarkan alamat.</p>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (1/3) -->
                <div class="space-y-6">

                    <!-- Card: Rekening Bank Pencairan -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none truncate">Rekening Pencairan</h3>
                                    <p class="text-[11px] text-slate-400 mt-1">Tujuan transfer saldo mitra</p>
                                </div>
                            </div>

                            <!-- Tombol Sembunyikan / Tampilkan Rekening -->
                            <button type="button" id="toggleBankPrivacy" title="Sembunyikan/tampilkan nomor rekening"
                                    class="w-8 h-8 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-rimba-soft hover:text-rimba-primary text-slate-500 flex items-center justify-center transition cursor-pointer shrink-0 print:hidden">
                                <svg id="iconEyeOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg id="iconEyeClosed" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>

                        <!-- Visual Kartu Bank -->
                        <div class="rounded-2xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-5 text-white shadow-md relative overflow-hidden">
                            <div class="absolute -right-8 -bottom-10 w-32 h-32 rounded-full bg-white/10"></div>
                            <div class="absolute right-6 top-5 w-8 h-6 rounded-2xl border border-amber-200/50 bg-amber-200/20"></div>

                            <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-rimba-cream/75">Bank Tujuan</p>
                            <p class="text-lg font-extrabold tracking-wide mt-0.5">{{ $rental->nama_bank ?: '-' }}</p>

                            <div class="mt-6 flex items-center justify-between gap-2">
                                <p class="bank-sensitive text-base sm:text-lg font-extrabold font-mono tracking-wider truncate">{{ $rental->nomor_rekening ?: '-' }}</p>
                                @if ($rental->nomor_rekening)
                                    <button type="button" data-copy="{{ $rental->nomor_rekening }}"
                                            class="copy-btn px-2.5 py-1 rounded-2xl bg-white/15 hover:bg-white/25 text-[10px] font-bold text-white transition cursor-pointer shrink-0 print:hidden">
                                        Salin
                                    </button>
                                @endif
                            </div>

                            <div class="mt-5 pt-3 border-t border-white/15">
                                <p class="text-[9px] font-bold uppercase tracking-widest text-rimba-cream/65">Atas Nama</p>
                                <p class="text-xs font-extrabold tracking-wide mt-0.5 uppercase truncate">{{ $rental->pemilik_akun_bank ?: '-' }}</p>
                            </div>
                        </div>

                        <dl class="space-y-3 text-xs pt-1">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Nama Bank</dt>
                                <dd class="font-bold text-slate-900 text-right">{{ $rental->nama_bank ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Nomor Rekening</dt>
                                <dd class="bank-sensitive font-bold font-mono text-slate-900 text-right">{{ $rental->nomor_rekening ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Pemilik Akun</dt>
                                <dd class="font-bold text-slate-900 text-right">{{ $rental->pemilik_akun_bank ?: '-' }}</dd>
                            </div>
                        </dl>

                        @if ($infoTransfer)
                            <button type="button"
                                    data-copy="{{ $infoTransfer }}"
                                    data-copy-msg="Info transfer disalin!"
                                    class="copy-btn w-full py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-xs font-bold text-slate-600 transition cursor-pointer print:hidden">
                                Salin Info Transfer Lengkap
                            </button>
                        @endif
                    </section>

                    <!-- Card: Informasi Sistem & Kontrol Status -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Informasi Sistem</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Status operasional &amp; catatan waktu database</p>
                            </div>
                        </div>

                        <dl class="space-y-3.5 text-xs">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Rental ID</dt>
                                <dd class="font-extrabold font-mono text-slate-900">#{{ $rental->id }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Owner ID</dt>
                                <dd class="font-extrabold font-mono text-slate-900">#{{ $ownerId ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Status Toko</dt>
                                <dd>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $badgeClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $dotClass }}"></span>
                                        {{ $statusLabel }}
                                    </span>
                                </dd>
                            </div>

                            <hr class="border-slate-100">

                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Data Dibuat</dt>
                                <dd class="font-medium text-slate-700 text-right">
                                    {{ $rCreatedAt ? $rCreatedAt->translatedFormat('d M Y, H:i') : ($rental->created_at ?: '-') }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Terakhir Diperbarui</dt>
                                <dd class="font-medium text-slate-700 text-right">
                                    {{ $rUpdatedAt ? $rUpdatedAt->translatedFormat('d M Y, H:i') : ($rental->updated_at ?: '-') }}
                                </dd>
                            </div>
                        </dl>

                        <!-- Kelola Status Toko -->
                        <div class="pt-4 border-t border-slate-100 space-y-3 print:hidden">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelola Status Toko</p>
                                @if ($currentStatus === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-100/80 text-amber-700 text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Perlu Ditinjau
                                    </span>
                                @endif
                            </div>

                            <div class="space-y-2">
                                <!-- AKTIF -->
                                <button type="button"
                                        @if ($currentStatus === 'aktif') disabled @else data-open-status-modal data-status="aktif" data-action="{{ route('status.aktif', $rental->id) }}" @endif
                                        class="w-full group flex items-center gap-3 p-3 rounded-xl border text-left transition {{ $currentStatus === 'aktif' ? 'border-emerald-300 bg-emerald-50/70 cursor-default opacity-90' : 'border-emerald-200/80 bg-white hover:bg-emerald-50 hover:border-emerald-300 cursor-pointer' }}">
                                    <span class="w-8 h-8 rounded-2xl bg-emerald-100/80 text-emerald-600 flex items-center justify-center shrink-0 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-extrabold text-emerald-700 leading-tight">{{ $aktifLabel }}</span>
                                        <span class="block text-[10px] font-medium text-slate-500 mt-0.5 truncate">{{ $aktifDesc }}</span>
                                    </span>
                                    @if ($currentStatus === 'aktif')
                                        <span class="px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[9px] font-extrabold shrink-0">Saat Ini</span>
                                    @endif
                                </button>

                                <!-- NON-AKTIF -->
                                <button type="button"
                                        @if ($currentStatus === 'non-aktif') disabled @else data-open-status-modal data-status="non-aktif" data-action="{{ route('status.nonaktif', $rental->id) }}" @endif
                                        class="w-full group flex items-center gap-3 p-3 rounded-xl border text-left transition {{ $currentStatus === 'non-aktif' ? 'border-slate-300 bg-slate-100/80 cursor-default opacity-90' : 'border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 cursor-pointer' }}">
                                    <span class="w-8 h-8 rounded-2xl bg-slate-100 group-hover:bg-slate-200/80 text-slate-600 flex items-center justify-center shrink-0 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-extrabold text-slate-700 leading-tight">{{ $currentStatus === 'non-aktif' ? 'Sedang Non-Aktif' : 'Nonaktifkan Sementara' }}</span>
                                        <span class="block text-[10px] font-medium text-slate-500 mt-0.5 truncate">Wajib sertakan catatan admin</span>
                                    </span>
                                    @if ($currentStatus === 'non-aktif')
                                        <span class="px-2 py-0.5 rounded-full bg-slate-600 text-white text-[9px] font-extrabold shrink-0">Saat Ini</span>
                                    @endif
                                </button>

                                <!-- BANNED -->
                                <button type="button"
                                        @if ($currentStatus === 'banned') disabled @else data-open-status-modal data-status="banned" data-action="{{ route('status.banned', $rental->id) }}" @endif
                                        class="w-full group flex items-center gap-3 p-3 rounded-xl border text-left transition {{ $currentStatus === 'banned' ? 'border-rose-300 bg-rose-50/70 cursor-default opacity-90' : 'border-rose-200/80 bg-white hover:bg-rose-50 hover:border-rose-300 cursor-pointer' }}">
                                    <span class="w-8 h-8 rounded-2xl bg-rose-100/80 text-rose-600 flex items-center justify-center shrink-0 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-xs font-extrabold text-rose-700 leading-tight">{{ $currentStatus === 'banned' ? 'Sedang Di-Banned' : 'Banned Toko' }}</span>
                                        <span class="block text-[10px] font-medium text-rose-500/85 mt-0.5 truncate">Wajib sertakan alasan pelanggaran</span>
                                    </span>
                                    @if ($currentStatus === 'banned')
                                        <span class="px-2 py-0.5 rounded-full bg-rose-600 text-white text-[9px] font-extrabold shrink-0">Saat Ini</span>
                                    @endif
                                </button>
                            </div>
                        </div>
                    </section>

                    <a href="{{ route('superadmin.data.rental') }}"
                       class="block w-full py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-center text-xs font-extrabold shadow-sm transition print:hidden">
                        ← Kembali ke Data Rental
                    </a>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- PANEL TAB 2: PROFIL OWNER & DOKUMEN                       -->
            <!-- ========================================================= -->
            <div id="panel-owner" class="hidden panel-animate grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- Kolom Kiri (2/3) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Card: Biodata Lengkap Owner -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <button type="button"
                                        @if ($avatarOwnerUrl)
                                            data-lightbox-src="{{ $avatarOwnerUrl }}"
                                            data-lightbox-download="{{ $avatarOwnerUrl }}"
                                            data-lightbox-title="Foto Owner — {{ $owner?->nama_lengkap ?: '-' }}"
                                        @endif
                                        class="{{ $avatarOwnerUrl ? 'lightbox-trigger cursor-pointer' : 'cursor-default' }} w-14 h-14 rounded-2xl overflow-hidden border-2 border-rimba-soft shadow-sm shrink-0 group relative bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center text-white font-extrabold text-base">
                                    @if ($avatarOwnerUrl)
                                        <img src="{{ $avatarOwnerUrl }}"
                                             alt="Foto {{ $owner?->nama_lengkap }}"
                                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                             class="w-full h-full object-cover">
                                        <span class="hidden">{{ $ownerInisial }}</span>
                                    @else
                                        <span>{{ $ownerInisial }}</span>
                                    @endif
                                </button>
                                <div class="min-w-0">
                                    <h3 class="text-base font-extrabold text-slate-900 leading-tight truncate">{{ $owner?->nama_lengkap ?: 'Data owner belum terhubung' }}</h3>
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Owner ID: <strong class="text-slate-600 font-mono">#{{ $owner?->id ?: '-' }}</strong>
                                        <span class="mx-1.5 text-slate-300">•</span>
                                        User ID: <strong class="text-slate-600 font-mono">#{{ $owner?->user_id ?: '-' }}</strong>
                                    </p>
                                </div>
                            </div>

                            @if ($ownerWa)
                                <a href="https://wa.me/{{ $ownerWa }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-rimba-soft text-rimba-primary hover:bg-rimba-primary hover:text-white text-[11px] font-extrabold transition print:hidden">
                                    Chat WhatsApp ↗
                                </a>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-1">{{ $owner?->nama_lengkap ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Kelamin</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $jenisKelaminLabel }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tempat Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">{{ $owner?->tempat_lahir ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Lahir</p>
                                <p class="text-sm font-semibold text-slate-800 mt-1">
                                    @if ($tglLahir)
                                        {{ $tglLahir->translatedFormat('d F Y') }}
                                        <span class="text-xs text-slate-400 font-medium ml-1">({{ $tglLahir->age }} tahun)</span>
                                    @else
                                        <span class="text-slate-400 font-medium">-</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jenis Identitas</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $owner?->jenis_identitas ?: '-' }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Telepon</p>
                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                    <p class="text-sm font-extrabold text-slate-900">{{ $owner?->no_tel ?: '-' }}</p>
                                    @if ($owner?->no_tel)
                                        <a href="tel:{{ $owner->no_tel }}" class="text-[11px] font-bold text-rimba-primary hover:underline print:hidden">Telepon</a>
                                        @if ($ownerWa)
                                            <span class="text-slate-300 print:hidden">•</span>
                                            <a href="https://wa.me/{{ $ownerWa }}" target="_blank" rel="noopener" class="text-[11px] font-bold text-rimba-coral hover:underline print:hidden">WhatsApp</a>
                                        @endif
                                        <button type="button" data-copy="{{ $owner->no_tel }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                    @endif
                                </div>
                            </div>
                            <div class="sm:col-span-2">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email Pribadi Owner</p>
                                <div class="flex items-center gap-2 mt-1 flex-wrap">
                                    @if ($owner?->email)
                                        <a href="mailto:{{ $owner->email }}" class="text-sm font-semibold text-rimba-primary hover:underline break-all">{{ $owner->email }}</a>
                                        <button type="button" data-copy="{{ $owner->email }}"
                                                class="copy-btn px-2 py-0.5 rounded-2xl border border-slate-200 bg-slate-50 text-[10px] font-bold text-slate-500 hover:text-rimba-primary hover:border-rimba-primary/40 transition cursor-pointer print:hidden">
                                            Salin
                                        </button>
                                    @else
                                        <span class="text-sm text-slate-400">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Card: Alamat Domisili Owner -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                            <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none">Alamat Domisili Pemilik</h3>
                                <p class="text-[11px] text-slate-400 mt-1">Sesuai keterangan tempat tinggal pemilik usaha</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-5">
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

                        <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap Pemilik</p>
                            <p class="text-sm font-medium text-slate-700 mt-1.5 leading-relaxed">{{ $owner?->alamat ?: '-' }}</p>
                        </div>
                    </section>
                </div>

                <!-- Kolom Kanan (1/3) -->
                <div class="space-y-6">

                    <!-- Card: Berkas Verifikasi Owner -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-none truncate">Berkas Verifikasi</h3>
                                    <p class="text-[11px] text-slate-400 mt-1">Klik gambar untuk zoom &amp; putar</p>
                                </div>
                            </div>
                        </div>

                        @php
                            $dokumenList = [
                                [
                                    'label' => 'Foto ' . ($owner?->jenis_identitas ?: 'Identitas'),
                                    'url'   => $ktpUrl,
                                    'title' => 'Foto ' . ($owner?->jenis_identitas ?: 'Identitas') . ' — ' . ($owner?->nama_lengkap ?: '-'),
                                ],
                                [
                                    'label' => 'Foto Diri (Swafoto)',
                                    'url'   => $fotoDiriUrl,
                                    'title' => 'Foto Diri — ' . ($owner?->nama_lengkap ?: '-'),
                                ],
                                [
                                    'label' => 'Foto Profil Owner',
                                    'url'   => $fotoProfilUrl,
                                    'title' => 'Foto Profil Owner — ' . ($owner?->nama_lengkap ?: '-'),
                                ],
                            ];
                        @endphp

                        @foreach ($dokumenList as $dok)
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">{{ $dok['label'] }}</p>
                                    @if ($dok['url'])
                                        <span class="text-[10px] font-bold text-rimba-primary print:hidden">Klik perbesar</span>
                                    @else
                                        <span class="text-[10px] font-bold text-rose-500">Belum diunggah</span>
                                    @endif
                                </div>

                                @if ($dok['url'])
                                    <button type="button"
                                            data-lightbox-src="{{ $dok['url'] }}"
                                            data-lightbox-download="{{ $dok['url'] }}"
                                            data-lightbox-title="{{ $dok['title'] }}"
                                            class="lightbox-trigger block w-full aspect-[16/10] rounded-xl overflow-hidden border border-slate-200 bg-slate-100 group relative cursor-pointer">
                                        <img src="{{ $dok['url'] }}"
                                             alt="{{ $dok['label'] }}"
                                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                             class="w-full h-full object-cover transition duration-200 group-hover:scale-[1.02]">
                                        <div class="hidden w-full h-full flex flex-col items-center justify-center text-slate-400 text-[11px] font-semibold">
                                            File tidak dapat dimuat
                                        </div>
                                        <span class="absolute inset-0 bg-slate-900/0 group-hover:bg-slate-900/35 flex items-center justify-center transition print:hidden">
                                            <span class="opacity-0 group-hover:opacity-100 px-3 py-1.5 rounded-2xl bg-white/95 text-[11px] font-extrabold text-slate-900 shadow-sm transition">
                                                Perbesar / Putar
                                            </span>
                                        </span>
                                    </button>
                                @else
                                    <div class="w-full aspect-[16/8] rounded-xl border border-dashed border-slate-200 bg-slate-50 flex items-center justify-center text-xs font-semibold text-slate-400">
                                        Tidak ada file
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </section>

                    <!-- Card: Catatan Data Owner -->
                    <section class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                        <h3 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-3">Catatan Data Owner</h3>
                        <dl class="space-y-3 text-xs">
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Owner ID</dt>
                                <dd class="font-extrabold font-mono text-slate-900">#{{ $owner?->id ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">User ID (Akun Login)</dt>
                                <dd class="font-extrabold font-mono text-slate-900">#{{ $owner?->user_id ?: '-' }}</dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Profil Dibuat</dt>
                                <dd class="font-medium text-slate-700 text-right">
                                    {{ $oCreatedAt ? $oCreatedAt->translatedFormat('d M Y, H:i') : ($owner?->created_at ?: '-') }}
                                </dd>
                            </div>
                            <div class="flex items-center justify-between gap-4">
                                <dt class="text-slate-400 font-semibold">Terakhir Diperbarui</dt>
                                <dd class="font-medium text-slate-700 text-right">
                                    {{ $oUpdatedAt ? $oUpdatedAt->translatedFormat('d M Y, H:i') : ($owner?->updated_at ?: '-') }}
                                </dd>
                            </div>
                        </dl>
                        @if ($owner?->id)
                            <a href="{{ route('super.detail.owner', $owner->id) }}"
                               class="block w-full mt-2 py-2.5 rounded-xl bg-rimba-soft hover:bg-rimba-primary text-rimba-primary hover:text-white text-center text-xs font-extrabold transition print:hidden">
                                Lihat Akun Pengguna
                            </a>
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>

    <!-- ================= MODAL LIGHTBOX (ZOOM, ROTATE, DOWNLOAD) ================= -->
    <div id="lightboxModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-3 sm:p-6 print:hidden">
        <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl flex flex-col max-h-[92vh]">
            <!-- Header & Kontrol -->
            <div class="flex flex-wrap items-center justify-between gap-2 px-4 sm:px-5 py-3 border-b border-slate-100 bg-white">
                <p id="lightboxTitle" class="text-xs sm:text-sm font-extrabold text-slate-900 truncate max-w-[240px] sm:max-w-md"></p>

                <div class="flex items-center gap-1.5">
                    <button type="button" id="lbRotateLeft" title="Putar kiri 90°"
                            class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-slate-700 flex items-center justify-center text-sm font-bold cursor-pointer transition">↺</button>
                    <button type="button" id="lbRotateRight" title="Putar kanan 90°"
                            class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-slate-700 flex items-center justify-center text-sm font-bold cursor-pointer transition">↻</button>
                    <button type="button" id="lbZoomOut" title="Perkecil"
                            class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-slate-700 flex items-center justify-center text-sm font-extrabold cursor-pointer transition">−</button>
                    <span id="lbZoomLabel" class="text-[11px] font-mono font-bold text-slate-500 w-10 text-center">100%</span>
                    <button type="button" id="lbZoomIn" title="Perbesar"
                            class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-slate-700 flex items-center justify-center text-sm font-extrabold cursor-pointer transition">+</button>
                    <button type="button" id="lbReset" title="Reset tampilan"
                            class="px-2.5 h-8 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[10px] font-bold cursor-pointer transition">Reset</button>
                    <a id="lbDownload" href="#" download target="_blank" rel="noopener" title="Unduh file"
                       class="px-2.5 h-8 rounded-2xl bg-rimba-soft hover:bg-rimba-primary text-rimba-primary hover:text-white inline-flex items-center text-[10px] font-extrabold transition">Unduh</a>
                    <button type="button" id="lightboxClose" title="Tutup (Esc)"
                            class="w-8 h-8 rounded-2xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white flex items-center justify-center font-bold cursor-pointer transition ml-1">✕</button>
                </div>
            </div>

            <!-- Area Gambar -->
            <div class="bg-slate-900/5 p-6 flex items-center justify-center flex-1 overflow-auto min-h-[280px]">
                <img id="lightboxImg" src="" alt="Preview dokumen"
                     title="Klik dua kali untuk zoom cepat"
                     class="max-h-[68vh] w-auto rounded-xl object-contain shadow-md transition-transform duration-200 cursor-zoom-in">
            </div>
        </div>
    </div>

    <!-- ================= MODAL KONFIRMASI UBAH STATUS ================= -->
    <div id="statusModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4 print:hidden">
        <form id="statusModalForm"
              method="POST"
              action="{{ route('status.aktif', $rental->id) }}"
              novalidate
              class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span id="statusModalIconWrap" class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 bg-rimba-soft text-rimba-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <div>
                        <h3 id="statusModalTitle" class="text-base font-extrabold text-slate-900">Ubah Status Rental</h3>
                        <p id="statusModalTransition" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-0.5"></p>
                    </div>
                </div>
                <button type="button" id="statusModalClose"
                        class="w-8 h-8 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center font-bold cursor-pointer shrink-0">✕</button>
            </div>

            <p id="statusModalDesc" class="text-xs text-slate-500 leading-relaxed"></p>

            <!-- Area Catatan (muncul untuk Non-Aktif & Banned) -->
            <div id="statusReasonWrapper" class="space-y-3">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pilih Cepat (Opsional)</p>
                    <div id="statusQuickReasons" class="flex flex-wrap gap-1.5"></div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <label for="statusReasonInput" class="block text-[11px] font-bold text-slate-600">
                            Catatan / Alasan Admin <span class="text-rose-500 font-extrabold">*</span>
                        </label>
                        <span id="statusReasonCount" class="text-[10px] font-semibold text-slate-400">0 / 1000</span>
                    </div>
                    <textarea id="statusReasonInput"
                              name="catatan"
                              rows="4"
                              maxlength="1000"
                              placeholder="Tuliskan alasan perubahan status secara jelas..."
                              class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-primary/25 focus:border-rimba-primary resize-none"></textarea>
                    <p id="statusReasonError" class="hidden text-[11px] font-bold text-rose-600">
                        Catatan wajib diisi minimal 5 karakter.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 pt-2 border-t border-slate-100">
                <button type="button" id="statusModalCancel"
                        class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-600 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="statusModalConfirm"
                        class="px-4 py-2 rounded-xl text-xs font-extrabold text-white shadow-sm transition cursor-pointer bg-rimba-primary hover:bg-rimba-dark">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- ================= TOAST NOTIFIKASI ================= -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-2.5 px-4 py-3 rounded-xl bg-rimba-dark text-white text-xs font-bold shadow-xl print:hidden">
        <span class="w-2 h-2 rounded-full bg-emerald-400 shrink-0"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        // -------- 1. Toast Helper --------
        let toastTimer = null;
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastText').textContent = message;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 2500);
        }

        // Auto-sembunyikan flash alert
        setTimeout(() => {
            document.querySelectorAll('[data-flash]').forEach(el => {
                el.style.transition = 'opacity 300ms ease';
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 320);
            });
        }, 5500);

        // -------- 2. Navigasi Tab + Simpan di URL Hash --------
        const tabButtons = document.querySelectorAll('.tab-btn');
        const panels = {
            toko: document.getElementById('panel-toko'),
            owner: document.getElementById('panel-owner'),
        };

        function activateTab(tabName, updateHash = true) {
            const validTab = panels[tabName] ? tabName : 'toko';
            tabButtons.forEach(btn => {
                const isActive = btn.dataset.tab === validTab;
                btn.classList.toggle('border-rimba-primary', isActive);
                btn.classList.toggle('text-rimba-primary', isActive);
                btn.classList.toggle('font-extrabold', isActive);
                btn.classList.toggle('border-transparent', !isActive);
                btn.classList.toggle('text-slate-500', !isActive);
                btn.classList.toggle('font-bold', !isActive);
            });
            Object.entries(panels).forEach(([key, el]) => {
                el.classList.toggle('hidden', key !== validTab);
            });
            if (updateHash && history.replaceState) {
                history.replaceState(null, '', '#' + validTab);
            }
        }

        tabButtons.forEach(btn => {
            btn.addEventListener('click', () => activateTab(btn.dataset.tab));
        });

        document.getElementById('jumpOwnerBtn')?.addEventListener('click', () => {
            activateTab('owner');
            document.getElementById('panel-owner').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // Buka tab sesuai hash URL (reload tetap di tab yang sama)
        const initialHash = location.hash.replace('#', '');
        activateTab(panels[initialHash] ? initialHash : 'toko', false);

        // -------- 3. Salin ke Clipboard --------
        async function copyText(text) {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
                return;
            }
            const ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            ta.remove();
        }

        document.querySelectorAll('.copy-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                try {
                    await copyText(btn.dataset.copy);
                    const shortVal = btn.dataset.copy.length > 36 ? btn.dataset.copy.slice(0, 36) + '…' : btn.dataset.copy;
                    showToast(btn.dataset.copyMsg || ('Disalin: ' + shortVal));
                } catch {
                    showToast('Gagal menyalin teks.');
                }
            });
        });

        // -------- 4. Privasi Blur Nomor Rekening --------
        const toggleBankBtn = document.getElementById('toggleBankPrivacy');
        const iconEyeOpen   = document.getElementById('iconEyeOpen');
        const iconEyeClosed = document.getElementById('iconEyeClosed');
        let bankHidden = false;

        toggleBankBtn?.addEventListener('click', () => {
            bankHidden = !bankHidden;
            document.querySelectorAll('.bank-sensitive').forEach(el => {
                el.classList.toggle('masked-value', bankHidden);
            });
            iconEyeOpen.classList.toggle('hidden', bankHidden);
            iconEyeClosed.classList.toggle('hidden', !bankHidden);
            showToast(bankHidden ? 'Nomor rekening disembunyikan' : 'Nomor rekening ditampilkan');
        });

        // -------- 5. Lightbox Preview (Zoom, Rotate, Download) --------
        const lightboxModal = document.getElementById('lightboxModal');
        const lightboxTitle = document.getElementById('lightboxTitle');
        const lightboxImg   = document.getElementById('lightboxImg');
        const lbDownload    = document.getElementById('lbDownload');
        const lbZoomLabel   = document.getElementById('lbZoomLabel');

        let lbScale = 1;
        let lbAngle = 0;

        function applyLightboxTransform() {
            lightboxImg.style.transform = `scale(${lbScale}) rotate(${lbAngle}deg)`;
            lbZoomLabel.textContent = `${Math.round(lbScale * 100)}%`;
            lightboxImg.classList.toggle('cursor-zoom-in', lbScale <= 1);
            lightboxImg.classList.toggle('cursor-zoom-out', lbScale > 1);
        }

        function resetLightboxView() {
            lbScale = 1;
            lbAngle = 0;
            applyLightboxTransform();
        }

        function closeLightbox() {
            lightboxModal.classList.add('hidden');
            lightboxModal.classList.remove('flex');
            lightboxImg.src = '';
            resetLightboxView();
        }

        document.querySelectorAll('.lightbox-trigger').forEach(btn => {
            btn.addEventListener('click', () => {
                const src = btn.dataset.lightboxSrc;
                if (!src) return;
                lightboxTitle.textContent = btn.dataset.lightboxTitle || 'Preview Dokumen';
                lightboxImg.src = src;
                lbDownload.href = btn.dataset.lightboxDownload || src;
                resetLightboxView();
                lightboxModal.classList.remove('hidden');
                lightboxModal.classList.add('flex');
            });
        });

        document.getElementById('lbRotateLeft').addEventListener('click', () => { lbAngle -= 90; applyLightboxTransform(); });
        document.getElementById('lbRotateRight').addEventListener('click', () => { lbAngle += 90; applyLightboxTransform(); });
        document.getElementById('lbZoomIn').addEventListener('click', () => { lbScale = Math.min(3, +(lbScale + 0.25).toFixed(2)); applyLightboxTransform(); });
        document.getElementById('lbZoomOut').addEventListener('click', () => { lbScale = Math.max(0.5, +(lbScale - 0.25).toFixed(2)); applyLightboxTransform(); });
        document.getElementById('lbReset').addEventListener('click', resetLightboxView);
        lightboxImg.addEventListener('dblclick', () => {
            lbScale = lbScale > 1 ? 1 : 2;
            applyLightboxTransform();
        });

        document.getElementById('lightboxClose').addEventListener('click', closeLightbox);
        lightboxModal.addEventListener('click', e => { if (e.target === lightboxModal) closeLightbox(); });

        // -------- 6. Modal Form Ubah Status --------
        const NAMA_USAHA   = @json($rental->nama_usaha ?? 'Mitra');
        const STATUS_LABEL = @json($statusLabel);

        const MODAL_CONFIG = {
            aktif: {
                title: 'Aktifkan Mitra Rental',
                targetLabel: 'Aktif',
                desc: `Toko ${NAMA_USAHA} akan tampil kembali di katalog dan dapat menerima pesanan sewa.`,
                btnText: 'Ya, Aktifkan',
                btnClass: 'bg-emerald-600 hover:bg-emerald-700',
                iconWrap: 'bg-emerald-100 text-emerald-700',
                requireReason: false,
                quickReasons: [],
            },
            'non-aktif': {
                title: 'Nonaktifkan Sementara',
                targetLabel: 'Non-Aktif',
                desc: `Toko ${NAMA_USAHA} akan disembunyikan sementara dari pencarian penyewa.`,
                btnText: 'Simpan & Nonaktifkan',
                btnClass: 'bg-slate-700 hover:bg-slate-800',
                iconWrap: 'bg-slate-200 text-slate-700',
                requireReason: true,
                quickReasons: [
                    'Dokumen identitas buram / perlu revisi',
                    'Toko tutup sementara atas permintaan owner',
                    'Sedang dalam pengecekan ulang admin',
                    'Data rekening pencairan belum sesuai',
                ],
            },
            banned: {
                title: 'Banned Mitra Rental',
                targetLabel: 'Banned',
                desc: `Operasional toko ${NAMA_USAHA} akan dihentikan karena pelanggaran berat.`,
                btnText: 'Ya, Banned Toko',
                btnClass: 'bg-rose-600 hover:bg-rose-700',
                iconWrap: 'bg-rose-100 text-rose-700',
                requireReason: true,
                quickReasons: [
                    'Terindikasi penipuan atau listing fiktif',
                    'Laporan penyewa berulang tanpa penyelesaian',
                    'Dokumen identitas tidak sah / dipalsukan',
                    'Melanggar ketentuan transaksi di luar platform',
                ],
            },
        };

        const statusModal           = document.getElementById('statusModal');
        const statusModalForm       = document.getElementById('statusModalForm');
        const statusModalTitle      = document.getElementById('statusModalTitle');
        const statusModalTransition = document.getElementById('statusModalTransition');
        const statusModalDesc       = document.getElementById('statusModalDesc');
        const statusModalIconWrap   = document.getElementById('statusModalIconWrap');
        const statusReasonWrapper   = document.getElementById('statusReasonWrapper');
        const statusQuickReasons    = document.getElementById('statusQuickReasons');
        const statusReasonInput     = document.getElementById('statusReasonInput');
        const statusReasonCount     = document.getElementById('statusReasonCount');
        const statusReasonError     = document.getElementById('statusReasonError');
        const statusModalConfirm    = document.getElementById('statusModalConfirm');
        let activeConfig = null;

        function updateCharCount() {
            statusReasonCount.textContent = `${statusReasonInput.value.length} / 1000`;
        }

        function openStatusModal(status, actionUrl) {
            const cfg = MODAL_CONFIG[status];
            if (!cfg) return;
            activeConfig = cfg;

            statusModalForm.action = actionUrl;
            statusModalTitle.textContent = cfg.title;
            statusModalTransition.textContent = `${STATUS_LABEL} → ${cfg.targetLabel}`;
            statusModalDesc.textContent = cfg.desc;
            statusModalIconWrap.className = `w-9 h-9 rounded-xl flex items-center justify-center shrink-0 ${cfg.iconWrap}`;

            statusModalConfirm.textContent = cfg.btnText;
            statusModalConfirm.className = `px-4 py-2 rounded-xl text-xs font-extrabold text-white shadow-sm transition cursor-pointer ${cfg.btnClass}`;
            statusModalConfirm.disabled = false;

            statusReasonWrapper.classList.toggle('hidden', !cfg.requireReason);
            statusReasonInput.disabled = !cfg.requireReason;
            statusReasonInput.required = cfg.requireReason;
            statusReasonInput.value = '';
            statusReasonError.classList.add('hidden');
            updateCharCount();

            statusQuickReasons.innerHTML = '';
            cfg.quickReasons.forEach(text => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.textContent = text;
                chip.className = 'px-2.5 py-1 rounded-2xl border border-slate-200 bg-slate-50 hover:bg-rimba-soft hover:border-rimba-primary/30 hover:text-rimba-primary text-[10px] font-semibold text-slate-600 transition cursor-pointer';
                chip.addEventListener('click', () => {
                    statusReasonInput.value = text;
                    updateCharCount();
                    statusReasonError.classList.add('hidden');
                    statusReasonInput.focus();
                });
                statusQuickReasons.appendChild(chip);
            });

            statusModal.classList.remove('hidden');
            statusModal.classList.add('flex');
            if (cfg.requireReason) setTimeout(() => statusReasonInput.focus(), 50);
        }

        function closeStatusModal() {
            statusModal.classList.add('hidden');
            statusModal.classList.remove('flex');
            activeConfig = null;
        }

        document.querySelectorAll('[data-open-status-modal]').forEach(btn => {
            btn.addEventListener('click', () => openStatusModal(btn.dataset.status, btn.dataset.action));
        });

        statusReasonInput.addEventListener('input', () => {
            updateCharCount();
            if (statusReasonInput.value.trim().length >= 5) {
                statusReasonError.classList.add('hidden');
            }
        });

        statusModalForm.addEventListener('submit', e => {
            if (activeConfig?.requireReason) {
                const val = statusReasonInput.value.trim();
                if (val.length < 5) {
                    e.preventDefault();
                    statusReasonError.textContent = val.length === 0
                        ? 'Catatan wajib diisi untuk status ini.'
                        : 'Catatan minimal 5 karakter agar alasan jelas.';
                    statusReasonError.classList.remove('hidden');
                    statusReasonInput.focus();
                    return;
                }
            }
            statusModalConfirm.disabled = true;
            statusModalConfirm.textContent = 'Menyimpan...';
        });

        document.getElementById('statusModalClose').addEventListener('click', closeStatusModal);
        document.getElementById('statusModalCancel').addEventListener('click', closeStatusModal);
        statusModal.addEventListener('click', e => { if (e.target === statusModal) closeStatusModal(); });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeLightbox();
                closeStatusModal();
            }
        });
    </script>
</body>
</html>
