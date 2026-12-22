<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $rental->nama_usaha ?? 'Detail Mitra' }} — Verifikasi RimbaRent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sansa: ['"Plus Jakarta Sans"', 'sans-serif'] },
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
                        card: '0 1px 2px rgba(20, 49, 34, 0.04), 0 4px 16px rgba(20, 49, 34, 0.04)',
                        hero: '0 2px 6px rgba(20, 49, 34, 0.05), 0 12px 30px rgba(20, 49, 34, 0.06)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        @keyframes modalPop {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-pop { animation: modalPop 0.18s ease-out; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @php
        $statusMap = [
            'non-aktif' => [
                'label' => 'Menunggu Verifikasi',
                'short' => 'Menunggu',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200/90',
                'dot'   => 'bg-amber-500',
            ],
            'aktif' => [
                'label' => 'Aktif',
                'short' => 'Aktif',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200/90',
                'dot'   => 'bg-emerald-500',
            ],
            'banned' => [
                'label' => 'Diblokir',
                'short' => 'Diblokir',
                'class' => 'bg-rose-50 text-rose-800 border-rose-200/90',
                'dot'   => 'bg-rose-500',
            ],
        ];
        $statusInfo = $statusMap[$rental->status] ?? $statusMap['banned'];

        $tanggalDaftar = $rental->tanggal_bergabung
            ? \Carbon\Carbon::parse($rental->tanggal_bergabung)->translatedFormat('d M Y')
            : ($rental->created_at ? $rental->created_at->translatedFormat('d M Y') : '-');

        $tglLahir = $rental->owner?->tanggal_lahir
            ? \Carbon\Carbon::parse($rental->owner->tanggal_lahir)->translatedFormat('d M Y')
            : null;
        $ttl = collect([$rental->owner?->tempat_lahir, $tglLahir])->filter()->implode(', ') ?: '-';

        $jkRaw = strtoupper(trim($rental->owner?->jenis_kelamin ?? ''));
        $jenisKelamin = match ($jkRaw) {
            'L', 'LAKI-LAKI' => 'Laki-laki',
            'P', 'PEREMPUAN' => 'Perempuan',
            default => $rental->owner?->jenis_kelamin ?: '-',
        };

        $wilayah = collect([
            $rental->village,
            $rental->district,
            $rental->regency,
            $rental->province,
        ])->filter()->implode(', ') ?: '-';

        $isValidCoords = is_numeric($rental->lintang)
            && is_numeric($rental->bujur)
            && abs((float) $rental->lintang) <= 90
            && abs((float) $rental->bujur) <= 180;

        $dokumenList = [
            [
                'label' => 'Logo Usaha',
                'path'  => $rental->logo,
                'alt'   => 'Logo ' . ($rental->nama_usaha ?? 'Usaha'),
            ],
            [
                'label' => 'Foto Diri',
                'path'  => $rental->owner?->foto_profil,
                'alt'   => 'Foto diri ' . ($rental->owner?->nama_lengkap ?? 'Owner'),
            ],
            [
                'label' => 'Identitas (' . strtoupper($rental->owner?->jenis_identitas ?? 'KTP') . ')',
                'path'  => $rental->owner?->foto_identitas,
                'alt'   => 'Foto identitas ' . ($rental->owner?->nama_lengkap ?? 'Owner'),
            ],
        ];

        $totalDokumen  = count($dokumenList);
        $jumlahDokumen = collect($dokumenList)->filter(fn ($d) => !empty($d['path']))->count();
        $persenDokumen = $totalDokumen > 0 ? (int) round(($jumlahDokumen / $totalDokumen) * 100) : 0;

        $hasIdentitas  = !empty($rental->owner?->foto_identitas);
        $hasRekening   = !empty($rental->nama_bank) && !empty($rental->nomor_rekening) && !empty($rental->pemilik_akun_bank);
    @endphp

    <!-- SIDEBAR -->
    @include('layouts.superadmin-sidebar')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white/90 backdrop-blur-md border-b border-stone-200/80 px-5 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('superAdmin.verifikasiMitra') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 h-9 px-3 rounded-lg border border-stone-300 bg-white text-xs font-semibold text-stone-700 hover:border-rimba-primary hover:text-rimba-primary hover:bg-rimba-soft/60 shadow-sm transition whitespace-nowrap">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>

                <span class="h-4 w-px bg-stone-200 hidden sm:block"></span>

                <nav aria-label="Breadcrumb" class="hidden sm:flex items-center gap-2 text-xs min-w-0">
                    <a href="{{ route('superAdmin.verifikasiMitra') }}" class="text-stone-500 hover:text-rimba-primary font-medium transition whitespace-nowrap">
                        Verifikasi Mitra
                    </a>
                    <svg class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-stone-900 font-semibold truncate tabular">
                        {{ $rental->kode_rental ?? 'Detail #' . $rental->id }}
                    </span>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 shrink-0 pl-3 border-l border-stone-200/70">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-rimba-primary to-rimba-dark text-white font-bold text-[11px] flex items-center justify-center ring-2 ring-rimba-soft">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-bold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[11px] text-stone-400">Administrator</p>
                </div>
            </div>
        </header>

        <!-- Workspace -->
        <main class="p-5 sm:p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Alert Flash -->
            @if (session('success'))
                <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl bg-emerald-50 border border-emerald-200/90 text-emerald-900 text-xs font-medium shadow-sm">
                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                    </span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-3 px-4 py-3.5 rounded-xl bg-rose-50 border border-rose-200/90 text-rose-900 text-xs font-medium shadow-sm">
                    <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- HERO HEADER CARD -->
            <section class="bg-white rounded-2xl border border-stone-200/90 shadow-hero overflow-hidden">
                <!-- Aksen Garis Atas Rimba -->
                <div class="h-1.5 w-full bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light"></div>

                <div class="p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                    <div class="flex items-center gap-4 min-w-0">
                        @if ($rental->logo)
                            <button type="button"
                                class="js-lightbox shrink-0 w-16 h-16 rounded-2xl bg-white border border-stone-200 p-1.5 overflow-hidden shadow-sm ring-4 ring-stone-50 hover:border-rimba-primary/40 transition cursor-pointer"
                                data-src="{{ asset('storage/' . $rental->logo) }}"
                                data-title="Logo Usaha — {{ $rental->nama_usaha }}">
                                <img src="{{ asset('storage/' . $rental->logo) }}" alt="Logo {{ $rental->nama_usaha }}" class="w-full h-full object-contain rounded-xl">
                            </button>
                        @else
                            <div class="shrink-0 w-16 h-16 rounded-2xl bg-gradient-to-br from-rimba-soft to-emerald-100/70 text-rimba-primary border border-emerald-200/80 ring-4 ring-stone-50 font-extrabold text-xl flex items-center justify-center">
                                {{ strtoupper(substr($rental->nama_usaha ?? 'MR', 0, 2)) }}
                            </div>
                        @endif

                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tracking-tight truncate">
                                    {{ $rental->nama_usaha ?? '-' }}
                                </h1>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $statusInfo['class'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $statusInfo['dot'] }} {{ $rental->status === 'non-aktif' ? 'animate-pulse' : '' }}"></span>
                                    {{ $statusInfo['label'] }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 mt-2 text-xs text-stone-500">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-md bg-stone-100/90 border border-stone-200/70 tabular">
                                    <span class="font-semibold text-stone-700">{{ $rental->kode_rental ?? '-' }}</span>
                                    @if ($rental->kode_rental)
                                        <button type="button"
                                            class="js-copy text-stone-400 hover:text-rimba-primary transition cursor-pointer"
                                            data-copy="{{ $rental->kode_rental }}"
                                            data-toast="Kode rental berhasil disalin"
                                            title="Salin kode rental">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                            </svg>
                                        </button>
                                    @endif
                                </span>
                                <span class="inline-flex items-center gap-1.5 tabular">
                                    <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                    </svg>
                                    Terdaftar {{ $tanggalDaftar }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                        @if ($rental->status !== 'banned')
                            <button type="button"
                                class="js-open-action inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-white border border-rose-200 text-rose-700 hover:bg-rose-50 hover:border-rose-300 text-xs font-bold transition cursor-pointer"
                                data-url="{{ route('superAdmin.blokirMitra', $rental->id) }}"
                                data-title="Blokir mitra ini?"
                                data-desc="Akun {{ $rental->nama_usaha }} akan diubah menjadi diblokir dan pemilik tidak dapat masuk ke dashboard mitra."
                                data-btn="Ya, Blokir Mitra"
                                data-variant="danger">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" d="M5.6 5.6l12.8 12.8"/>
                                </svg>
                                Blokir
                            </button>
                        @endif

                        @if ($rental->status !== 'aktif')
                            <button type="button"
                                class="js-open-action inline-flex items-center gap-1.5 h-10 px-5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm hover:shadow transition cursor-pointer"
                                data-url="{{ route('superAdmin.accMitra', $rental->id) }}"
                                data-title="Setujui pengajuan mitra?"
                                data-desc="Status {{ $rental->nama_usaha }} akan diaktifkan sehingga pemilik langsung dapat masuk ke dashboard mitra."
                                data-btn="Ya, Setujui & Aktifkan"
                                data-variant="primary">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                Setujui Mitra
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Ringkasan Cepat (Quick Stats Strip) -->
                <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-stone-100 border-t border-stone-100 bg-stone-50/55">
                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Kelengkapan Berkas</p>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="text-sm font-bold text-stone-900 tabular">{{ $jumlahDokumen }}/{{ $totalDokumen }}</span>
                            <span class="text-[11px] font-semibold {{ $jumlahDokumen === $totalDokumen ? 'text-emerald-700' : 'text-amber-600' }}">
                                {{ $jumlahDokumen === $totalDokumen ? 'Lengkap' : 'Belum lengkap' }}
                            </span>
                        </div>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Titik Koordinat</p>
                        <p class="mt-1 text-sm font-bold {{ $isValidCoords ? 'text-emerald-700' : 'text-stone-400' }}">
                            {{ $isValidCoords ? 'Tersedia' : 'Belum ada' }}
                        </p>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Bank Pencairan</p>
                        <p class="mt-1 text-sm font-bold text-stone-900 truncate">
                            {{ $rental->nama_bank ?? '-' }}
                        </p>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Kota / Kabupaten</p>
                        <p class="mt-1 text-sm font-bold text-stone-900 truncate">
                            {{ $rental->regency ?? '-' }}
                        </p>
                    </div>
                </div>
            </section>

            <!-- Grid Utama 8 : 4 -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI (Utama: Dokumen + Profil Usaha) -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- Dokumen Verifikasi -->
                    <section class="bg-white rounded-2xl border border-stone-200/90 shadow-card overflow-hidden">
                        <div class="px-6 py-4 border-b border-stone-100 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-bold text-stone-900">Dokumen Verifikasi</h2>
                                    <p class="text-[11px] text-stone-500">Klik gambar untuk melihat ukuran penuh</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <div class="w-20 h-1.5 rounded-full bg-stone-100 overflow-hidden hidden sm:block">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $jumlahDokumen === $totalDokumen ? 'bg-emerald-500' : 'bg-amber-500' }}"
                                         style="width: {{ $persenDokumen }}%"></div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold tabular border {{ $jumlahDokumen === $totalDokumen ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ $jumlahDokumen }}/{{ $totalDokumen }} berkas
                                </span>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach ($dokumenList as $dok)
                                <article class="flex flex-col rounded-xl border {{ !empty($dok['path']) ? 'border-stone-200 bg-white' : 'border-dashed border-stone-300 bg-stone-50/70' }} overflow-hidden transition hover:shadow-sm">
                                    @if (!empty($dok['path']))
                                        <button type="button"
                                            class="js-lightbox group relative block w-full aspect-[16/10] bg-stone-100/70 overflow-hidden cursor-pointer focus:outline-none focus:ring-2 focus:ring-inset focus:ring-rimba-primary"
                                            data-src="{{ asset('storage/' . $dok['path']) }}"
                                            data-title="{{ $dok['label'] }} — {{ $rental->nama_usaha }}">
                                            <img src="{{ asset('storage/' . $dok['path']) }}"
                                                 alt="{{ $dok['alt'] }}"
                                                 class="w-full h-full object-contain p-1.5 transition duration-300 group-hover:scale-[1.03]">
                                            <span class="absolute inset-0 bg-rimba-dark/0 group-hover:bg-rimba-dark/40 flex items-center justify-center transition">
                                                <span class="opacity-0 group-hover:opacity-100 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white text-stone-800 text-[11px] font-bold shadow-md transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                                                    </svg>
                                                    Perbesar
                                                </span>
                                            </span>
                                        </button>
                                        <div class="p-3 border-t border-stone-100 flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-stone-800 truncate">{{ $dok['label'] }}</p>
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-700 mt-0.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Terlampir
                                                </span>
                                            </div>
                                            <a href="{{ asset('storage/' . $dok['path']) }}" target="_blank" rel="noopener"
                                               class="shrink-0 px-2.5 py-1 rounded-lg bg-rimba-soft/80 hover:bg-rimba-soft text-[11px] font-bold text-rimba-primary transition">
                                                Buka
                                            </a>
                                        </div>
                                    @else
                                        <div class="w-full aspect-[16/10] flex flex-col items-center justify-center gap-1.5 text-stone-400">
                                            <svg class="w-7 h-7 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                                <circle cx="8.5" cy="10" r="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/>
                                            </svg>
                                            <span class="text-[11px] font-medium">Tidak diunggah</span>
                                        </div>
                                        <div class="p-3 border-t border-dashed border-stone-200 flex items-center justify-between gap-2">
                                            <p class="text-xs font-semibold text-stone-500 truncate">{{ $dok['label'] }}</p>
                                            <span class="text-[10px] font-semibold text-stone-400 shrink-0">Kosong</span>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <!-- Profil Usaha & Lokasi -->
                    <section class="bg-white rounded-2xl border border-stone-200/90 shadow-card overflow-hidden">
                        <div class="px-6 py-4 border-b border-stone-100 flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900">Profil Usaha &amp; Lokasi</h2>
                                <p class="text-[11px] text-stone-500">Informasi identitas usaha dan titik operasional rental</p>
                            </div>
                        </div>

                        <div class="p-6 space-y-5">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="rounded-xl bg-stone-50/80 border border-stone-100 p-4">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Nama Usaha</dt>
                                    <dd class="mt-1.5 text-sm font-bold text-stone-900">{{ $rental->nama_usaha ?? '-' }}</dd>
                                </div>

                                <div class="rounded-xl bg-stone-50/80 border border-stone-100 p-4">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Email Usaha</dt>
                                    <dd class="mt-1.5 text-sm font-semibold text-stone-800 break-all">
                                        @if ($rental->email)
                                            <a href="mailto:{{ $rental->email }}" class="hover:text-rimba-primary hover:underline transition">
                                                {{ $rental->email }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>

                                <div class="sm:col-span-2 rounded-xl bg-stone-50/80 border border-stone-100 p-4 space-y-3">
                                    <div>
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Alamat Lengkap</dt>
                                        <dd class="mt-1 text-sm font-semibold text-stone-800 leading-relaxed">{{ $rental->alamat ?? '-' }}</dd>
                                    </div>
                                    <div class="pt-3 border-t border-stone-200/70">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Wilayah Administratif</dt>
                                        <dd class="mt-1 text-xs font-medium text-stone-600 leading-relaxed">{{ $wilayah }}</dd>
                                    </div>
                                </div>
                            </dl>

                            <!-- Strip Koordinat Lokasi -->
                            <div class="rounded-xl border border-emerald-200/70 bg-rimba-soft/45 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-10 h-10 rounded-xl bg-white border border-emerald-200/70 text-rimba-primary flex items-center justify-center shrink-0 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                            <circle cx="12" cy="11" r="3"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-rimba-primary/70">Koordinat Lokasi</p>
                                        <div class="mt-0.5 flex items-center gap-2">
                                            <p class="text-sm font-bold text-stone-900 tabular truncate">
                                                {{ $rental->lintang ?? '-' }}, {{ $rental->bujur ?? '-' }}
                                            </p>
                                            @if ($isValidCoords)
                                                <button type="button"
                                                    class="js-copy shrink-0 text-stone-400 hover:text-rimba-primary transition cursor-pointer"
                                                    data-copy="{{ $rental->lintang }}, {{ $rental->bujur }}"
                                                    data-toast="Koordinat berhasil disalin"
                                                    title="Salin koordinat">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                        <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                @if ($isValidCoords)
                                    <a href="https://www.google.com/maps?q={{ $rental->lintang }},{{ $rental->bujur }}"
                                       target="_blank" rel="noopener"
                                       class="shrink-0 inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-xl bg-white border border-emerald-200 hover:border-rimba-primary hover:bg-rimba-primary hover:text-white text-xs font-bold text-rimba-primary shadow-sm transition">
                                        Lihat di Peta
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M5 9v10a2 2 0 002 2h10"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </section>

                </div>

                <!-- KOLOM KANAN (Pemilik + Rekening + Checklist) -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Data Pemilik -->
                    <section class="bg-white rounded-2xl border border-stone-200/90 shadow-card overflow-hidden">
                        <div class="px-5 py-4 border-b border-stone-100 flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path stroke-linecap="round" d="M5 20c1.5-3.5 4.2-5 7-5s5.5 1.5 7 5"/>
                                </svg>
                            </span>
                            <h2 class="text-sm font-bold text-stone-900">Pemilik Usaha</h2>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3.5 pb-4 border-b border-stone-100">
                                @if ($rental->owner?->foto_profil)
                                    <button type="button"
                                        class="js-lightbox shrink-0 w-12 h-12 rounded-full overflow-hidden border border-stone-200 ring-2 ring-rimba-soft bg-stone-50 cursor-pointer"
                                        data-src="{{ asset('storage/' . $rental->owner->foto_profil) }}"
                                        data-title="Foto Diri — {{ $rental->owner->nama_lengkap }}">
                                        <img src="{{ asset('storage/' . $rental->owner->foto_profil) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                    </button>
                                @else
                                    <div class="shrink-0 w-12 h-12 rounded-full bg-rimba-soft text-rimba-primary font-bold text-sm flex items-center justify-center border border-emerald-200/70">
                                        {{ strtoupper(substr($rental->owner?->nama_lengkap ?? 'OW', 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-stone-900 truncate">{{ $rental->owner?->nama_lengkap ?? '-' }}</p>
                                    <span class="inline-flex mt-0.5 px-2 py-0.5 rounded-md bg-stone-100 text-[10px] font-semibold text-stone-600">
                                        {{ $jenisKelamin }}
                                    </span>
                                </div>
                            </div>

                            <dl class="pt-4 space-y-3.5 text-sm">
                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-stone-100 text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Email</dt>
                                        <dd class="mt-0.5 text-xs font-semibold text-stone-800 break-all">
                                            @if ($rental->owner?->email)
                                                <a href="mailto:{{ $rental->owner->email }}" class="hover:text-rimba-primary hover:underline">
                                                    {{ $rental->owner->email }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </dd>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-stone-100 text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.6a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.24 1.02L7.7 10.1a11 11 0 006.2 6.2l1.8-1.8a1 1 0 011.02-.24l3.6 1.2a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.8 21 3 14.2 3 6V5z"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">No. Telepon</dt>
                                        <dd class="mt-0.5 text-xs font-semibold text-stone-800 tabular">
                                            @if ($rental->owner?->no_tel)
                                                <a href="tel:{{ $rental->owner->no_tel }}" class="hover:text-rimba-primary hover:underline">
                                                    {{ $rental->owner->no_tel }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </dd>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-stone-100 text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Tempat, Tanggal Lahir</dt>
                                        <dd class="mt-0.5 text-xs font-semibold text-stone-800">{{ $ttl }}</dd>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-lg bg-stone-100 text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Alamat Domisili</dt>
                                        <dd class="mt-0.5 text-xs font-semibold text-stone-800 leading-relaxed">
                                            {{ $rental->owner?->alamat ?? '-' }}
                                            @if ($rental->owner?->kode_pos)
                                                <span class="text-stone-500 tabular">({{ $rental->owner->kode_pos }})</span>
                                            @endif
                                        </dd>
                                    </div>
                                </div>
                            </dl>
                        </div>
                    </section>

                    <!-- Rekening Pencairan (Bank Card Style) -->
                    <section class="bg-white rounded-2xl border border-stone-200/90 shadow-card overflow-hidden">
                        <div class="px-5 py-4 border-b border-stone-100 flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-lg bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="5" width="20" height="14" rx="2.5"/>
                                    <path stroke-linecap="round" d="M2 10h20M6 15h4"/>
                                </svg>
                            </span>
                            <h2 class="text-sm font-bold text-stone-900">Rekening Pencairan</h2>
                        </div>

                        <div class="p-5">
                            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-5 text-white shadow-sm">
                                <!-- Ornamen Halus -->
                                <span class="pointer-events-none absolute -top-8 -right-8 w-28 h-28 rounded-full bg-white/10"></span>
                                <span class="pointer-events-none absolute -bottom-10 -left-8 w-24 h-24 rounded-full bg-rimba-coral/20"></span>

                                <div class="relative space-y-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-white/15 border border-white/20 text-[10px] font-bold uppercase tracking-widest backdrop-blur-sm">
                                            {{ $rental->nama_bank ?? '-' }}
                                        </span>
                                        @if ($rental->nomor_rekening)
                                            <button type="button"
                                                class="js-copy inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 border border-white/20 text-[11px] font-semibold text-white transition cursor-pointer"
                                                data-copy="{{ $rental->nomor_rekening }}"
                                                data-feedback="Tersalin"
                                                data-toast="Nomor rekening berhasil disalin">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                    <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                </svg>
                                                Salin
                                            </button>
                                        @endif
                                    </div>

                                    <div>
                                        <p class="text-[10px] uppercase tracking-wider text-emerald-100/70">Nomor Rekening</p>
                                        <p class="mt-0.5 text-lg font-extrabold tracking-widest tabular break-all">
                                            {{ $rental->nomor_rekening ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="pt-3 border-t border-white/15 flex items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="text-[10px] uppercase tracking-wider text-emerald-100/70">Atas Nama</p>
                                            <p class="text-xs font-bold text-white truncate">
                                                {{ $rental->pemilik_akun_bank ?? '-' }}
                                            </p>
                                        </div>
                                        <svg class="w-6 h-6 text-white/30 shrink-0" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.6-4.1A11.9 11.9 0 0112 3a11.9 11.9 0 01-8.6 2.9A12 12 0 0012 21a12 12 0 008.6-15.1z"/>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Ringkasan Kesiapan Verifikasi -->
                    <section class="bg-white rounded-2xl border border-stone-200/90 shadow-card p-5 space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-stone-400">Ringkasan Kesiapan</h3>
                        <ul class="space-y-2.5 text-xs">
                            <li class="flex items-center justify-between gap-2">
                                <span class="text-stone-600 font-medium">Dokumen identitas</span>
                                <span class="inline-flex items-center gap-1 font-bold {{ $hasIdentitas ? 'text-emerald-700' : 'text-amber-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $hasIdentitas ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $hasIdentitas ? 'Ada' : 'Kosong' }}
                                </span>
                            </li>
                            <li class="flex items-center justify-between gap-2">
                                <span class="text-stone-600 font-medium">Koordinat lokasi</span>
                                <span class="inline-flex items-center gap-1 font-bold {{ $isValidCoords ? 'text-emerald-700' : 'text-amber-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isValidCoords ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $isValidCoords ? 'Valid' : 'Belum valid' }}
                                </span>
                            </li>
                            <li class="flex items-center justify-between gap-2">
                                <span class="text-stone-600 font-medium">Data rekening bank</span>
                                <span class="inline-flex items-center gap-1 font-bold {{ $hasRekening ? 'text-emerald-700' : 'text-amber-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $hasRekening ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $hasRekening ? 'Lengkap' : 'Belum lengkap' }}
                                </span>
                            </li>
                        </ul>
                    </section>

                </div>

            </div>
        </main>
    </div>

    <!-- MODAL KONFIRMASI AKSI -->
    <div id="modal-aksi" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/55 backdrop-blur-[3px] p-4">
        <div class="modal-pop bg-white rounded-2xl border border-stone-200 shadow-2xl w-full max-w-md p-6 space-y-5">
            <div class="flex items-start gap-4">
                <span id="modal-aksi-icon" class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 bg-rimba-soft text-rimba-primary"></span>
                <div class="space-y-1.5 min-w-0">
                    <h3 id="modal-aksi-title" class="text-base font-extrabold text-stone-900">Konfirmasi</h3>
                    <p id="modal-aksi-desc" class="text-xs text-stone-500 leading-relaxed"></p>
                </div>
            </div>

            <form id="modal-aksi-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2 border-t border-stone-100">
                @csrf
                <button type="button" id="modal-aksi-cancel" class="h-10 px-4 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-xs font-bold text-stone-700 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="modal-aksi-submit" class="h-10 px-5 rounded-xl text-xs font-bold text-white shadow-sm transition cursor-pointer">
                    Lanjutkan
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL LIGHTBOX DOKUMEN -->
    <div id="modal-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/85 backdrop-blur-sm p-4">
        <div class="modal-pop w-full max-w-4xl flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4 text-white">
                <p id="lightbox-title" class="text-sm font-bold truncate"></p>
                <div class="flex items-center gap-2.5 shrink-0">
                    <a id="lightbox-link" href="#" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition">
                        Tab baru
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M5 9v10a2 2 0 002 2h10"/>
                        </svg>
                    </a>
                    <button type="button" id="lightbox-close"
                            class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition cursor-pointer"
                            aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="bg-stone-900/90 border border-white/10 rounded-2xl p-2.5 flex items-center justify-center max-h-[82vh]">
                <img id="lightbox-img" src="" alt="" class="max-h-[78vh] w-auto object-contain rounded-xl">
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="toast-copy"
         class="fixed bottom-5 right-5 z-[60] pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-lg">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toast-copy-text">Berhasil disalin</span>
    </div>

    <script>
        // Toast helper
        let toastTimer = null;
        const showToast = (msg) => {
            const toast = document.getElementById('toast-copy');
            const text = document.getElementById('toast-copy-text');
            if (!toast || !text) return;
            text.textContent = msg || 'Berhasil disalin';
            toast.classList.remove('opacity-0', 'translate-y-2');
            toast.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.classList.remove('opacity-100', 'translate-y-0');
                toast.classList.add('opacity-0', 'translate-y-2');
            }, 1800);
        };

        // Copy to clipboard
        document.querySelectorAll('.js-copy').forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.dataset.copy;
                const doneText = btn.dataset.feedback;
                const toastMsg = btn.dataset.toast || 'Berhasil disalin';
                const original = btn.innerHTML;

                const finish = () => {
                    showToast(toastMsg);
                    if (doneText) {
                        btn.textContent = doneText;
                        setTimeout(() => { btn.innerHTML = original; }, 1400);
                    } else {
                        btn.classList.add('text-emerald-600');
                        setTimeout(() => { btn.classList.remove('text-emerald-600'); }, 1200);
                    }
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(value).then(finish).catch(() => fallbackCopy(value, finish));
                } else {
                    fallbackCopy(value, finish);
                }
            });
        });

        function fallbackCopy(value, cb) {
            const ta = document.createElement('textarea');
            ta.value = value;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            cb();
        }

        // Modal Konfirmasi ACC / Blokir
        const modalAksi = document.getElementById('modal-aksi');
        const formAksi = document.getElementById('modal-aksi-form');
        const titleAksi = document.getElementById('modal-aksi-title');
        const descAksi = document.getElementById('modal-aksi-desc');
        const submitAksi = document.getElementById('modal-aksi-submit');
        const iconAksi = document.getElementById('modal-aksi-icon');

        const SVG_CHECK = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
        const SVG_BAN   = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M5.6 5.6l12.8 12.8"/></svg>';

        const closeModalAksi = () => {
            modalAksi.classList.add('hidden');
            modalAksi.classList.remove('flex');
        };

        document.querySelectorAll('.js-open-action').forEach((btn) => {
            btn.addEventListener('click', () => {
                const isDanger = btn.dataset.variant === 'danger';
                formAksi.action = btn.dataset.url;
                titleAksi.textContent = btn.dataset.title;
                descAksi.textContent = btn.dataset.desc;
                submitAksi.textContent = btn.dataset.btn;

                iconAksi.className = 'w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 ' + (
                    isDanger
                        ? 'bg-rose-50 text-rose-600 border border-rose-200'
                        : 'bg-rimba-soft text-rimba-primary border border-emerald-200'
                );
                iconAksi.innerHTML = isDanger ? SVG_BAN : SVG_CHECK;

                submitAksi.className = 'h-10 px-5 rounded-xl text-xs font-bold text-white shadow-sm transition cursor-pointer ' + (
                    isDanger
                        ? 'bg-rose-600 hover:bg-rose-700'
                        : 'bg-rimba-primary hover:bg-rimba-dark'
                );

                modalAksi.classList.remove('hidden');
                modalAksi.classList.add('flex');
            });
        });

        document.getElementById('modal-aksi-cancel').addEventListener('click', closeModalAksi);
        modalAksi.addEventListener('click', (e) => {
            if (e.target === modalAksi) closeModalAksi();
        });

        // Modal Lightbox Gambar
        const modalLightbox = document.getElementById('modal-lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxLink = document.getElementById('lightbox-link');

        const closeLightbox = () => {
            modalLightbox.classList.add('hidden');
            modalLightbox.classList.remove('flex');
            lightboxImg.src = '';
        };

        document.querySelectorAll('.js-lightbox').forEach((el) => {
            el.addEventListener('click', () => {
                lightboxImg.src = el.dataset.src;
                lightboxImg.alt = el.dataset.title;
                lightboxTitle.textContent = el.dataset.title;
                lightboxLink.href = el.dataset.src;
                modalLightbox.classList.remove('hidden');
                modalLightbox.classList.add('flex');
            });
        });

        document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
        modalLightbox.addEventListener('click', (e) => {
            if (e.target === modalLightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModalAksi();
                closeLightbox();
            }
        });
    </script>

</body>
</html>
