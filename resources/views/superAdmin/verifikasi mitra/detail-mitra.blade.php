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
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            line: '#E6E2D5',
                            lineSoft: '#EFECE2',
                            muted: '#F3F0E6',
                            coral: '#1565D8',
                            coralHover: '#C86449',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 8px 24px rgba(20, 49, 34, 0.04)',
                        hero: '0 4px 12px rgba(20, 49, 34, 0.08), 0 16px 36px rgba(20, 49, 34, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        @keyframes modalPop {
            from { opacity: 0; transform: translateY(8px) scale(0.98); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .modal-pop { animation: modalPop 0.18s ease-out; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @php
        $resolveAsset = function (?string $path): ?string {
            if (empty($path)) return null;
            return \Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])
                ? $path
                : asset('storage/' . ltrim($path, '/'));
        };

        $isMenunggu = in_array($rental->status, ['non-aktif', 'pending'], true);
        $statusKey  = $isMenunggu ? 'menunggu' : ($rental->status === 'aktif' ? 'aktif' : 'banned');

        $statusMap = [
            'menunggu' => [
                'label'      => 'Menunggu Verifikasi',
                'heroBadge'  => 'bg-amber-400/20 text-amber-100 border-amber-300/35',
                'dot'        => 'bg-amber-400',
                'pulse'      => true,
            ],
            'aktif' => [
                'label'      => 'Mitra Aktif',
                'heroBadge'  => 'bg-emerald-400/20 text-emerald-100 border-emerald-300/35',
                'dot'        => 'bg-emerald-400',
                'pulse'      => false,
            ],
            'banned' => [
                'label'      => 'Diblokir',
                'heroBadge'  => 'bg-rose-500/25 text-rose-100 border-rose-300/35',
                'dot'        => 'bg-rose-400',
                'pulse'      => false,
            ],
        ];
        $statusInfo = $statusMap[$statusKey];

        $carbonDaftar = $rental->tanggal_bergabung
            ? \Carbon\Carbon::parse($rental->tanggal_bergabung)
            : ($rental->created_at ? \Carbon\Carbon::parse($rental->created_at) : null);
        $tanggalDaftar = $carbonDaftar ? $carbonDaftar->copy()->locale('id')->translatedFormat('d M Y') : '-';
        $daftarRelatif = $carbonDaftar ? $carbonDaftar->copy()->locale('id')->diffForHumans() : null;

        $tglLahir = $rental->owner?->tanggal_lahir
            ? \Carbon\Carbon::parse($rental->owner->tanggal_lahir)->locale('id')->translatedFormat('d M Y')
            : null;
        $ttl = collect([$rental->owner?->tempat_lahir, $tglLahir])->filter()->implode(', ') ?: '-';

        $jkRaw = strtoupper(trim($rental->owner?->jenis_kelamin ?? ''));
        $jenisKelamin = match ($jkRaw) {
            'L', 'LAKI-LAKI' => 'Laki-laki',
            'P', 'PEREMPUAN' => 'Perempuan',
            default          => $rental->owner?->jenis_kelamin ?: '-',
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

        $logoUrl       = $resolveAsset($rental->logo);
        $fotoProfilUrl = $resolveAsset($rental->owner?->foto_profil);
        $fotoIdUrl     = $resolveAsset($rental->owner?->foto_identitas);

        $dokumenList = [
            [
                'key'   => 'logo',
                'label' => 'Logo Usaha',
                'sub'   => 'Identitas visual toko',
                'url'   => $logoUrl,
                'alt'   => 'Logo ' . ($rental->nama_usaha ?? 'Usaha'),
            ],
            [
                'key'   => 'profil',
                'label' => 'Foto Diri Pemilik',
                'sub'   => $rental->owner?->nama_lengkap ?? 'Pemilik usaha',
                'url'   => $fotoProfilUrl,
                'alt'   => 'Foto diri ' . ($rental->owner?->nama_lengkap ?? 'Owner'),
            ],
            [
                'key'   => 'identitas',
                'label' => 'Identitas (' . strtoupper($rental->owner?->jenis_identitas ?? 'KTP') . ')',
                'sub'   => 'Verifikasi jati diri',
                'url'   => $fotoIdUrl,
                'alt'   => 'Foto identitas ' . ($rental->owner?->nama_lengkap ?? 'Owner'),
            ],
        ];

        $galleryItems = collect($dokumenList)
            ->filter(fn ($d) => !empty($d['url']))
            ->map(fn ($d) => [
                'key'   => $d['key'],
                'src'   => $d['url'],
                'title' => $d['label'] . ' — ' . ($rental->nama_usaha ?? 'Mitra'),
            ])
            ->values();

        $totalDokumen  = count($dokumenList);
        $jumlahDokumen = $galleryItems->count();
        $persenDokumen = $totalDokumen > 0 ? (int) round(($jumlahDokumen / $totalDokumen) * 100) : 0;

        $hasIdentitas  = !empty($fotoIdUrl);
        $hasRekening   = !empty($rental->nama_bank) && !empty($rental->nomor_rekening) && !empty($rental->pemilik_akun_bank);
        $hasAlamat     = !empty($rental->alamat) && !empty($rental->regency);

        $checklistItems = [
            ['label' => 'Dokumen identitas (' . strtoupper($rental->owner?->jenis_identitas ?? 'KTP') . ')', 'ok' => $hasIdentitas, 'okText' => 'Terlampir', 'noText' => 'Kosong'],
            ['label' => 'Alamat & wilayah basecamp', 'ok' => $hasAlamat, 'okText' => 'Lengkap', 'noText' => 'Belum lengkap'],
            ['label' => 'Koordinat lokasi GPS', 'ok' => $isValidCoords, 'okText' => 'Valid', 'noText' => 'Belum valid'],
            ['label' => 'Data rekening pencairan', 'ok' => $hasRekening, 'okText' => 'Lengkap', 'noText' => 'Belum lengkap'],
        ];
        $skorSiap   = collect($checklistItems)->where('ok', true)->count();
        $totalSiap  = count($checklistItems);
        $persenSiap = (int) round(($skorSiap / $totalSiap) * 100);

        // Format nomor WA dari no_tel pemilik / no_whatsapp toko
        $rawPhone = $rental->owner?->no_tel ?: ($rental->no_whatsapp ?? null);
        $waLink   = null;
        if ($rawPhone) {
            $digits = preg_replace('/\D+/', '', $rawPhone);
            if ($digits) {
                if (str_starts_with($digits, '0')) {
                    $digits = '62' . substr($digits, 1);
                }
                $waLink = 'https://wa.me/' . $digits;
            }
        }

        $jamBuka  = !empty($rental->jam_buka) ? substr((string) $rental->jam_buka, 0, 5) : null;
        $jamTutup = !empty($rental->jam_tutup) ? substr((string) $rental->jam_tutup, 0, 5) : null;
    @endphp

    <!-- ================= SIDEBAR ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN UTAMA ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white/90 backdrop-blur-md border-b border-rimba-line/90 px-5 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('superAdmin.verifikasiMitra') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 h-9 px-3 rounded-xl border border-rimba-line bg-white text-xs font-bold text-stone-700 hover:border-rimba-primary hover:text-rimba-primary hover:bg-rimba-soft/50 transition whitespace-nowrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali</span>
                </a>

                <span class="h-4 w-px bg-rimba-line hidden sm:block"></span>

                <nav aria-label="Breadcrumb" class="hidden sm:flex items-center gap-2 text-xs min-w-0">
                    <span class="text-stone-400 font-medium whitespace-nowrap">Super Admin</span>
                    <svg class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                    <a href="{{ route('superAdmin.verifikasiMitra') }}" class="text-stone-400 hover:text-rimba-primary font-medium transition whitespace-nowrap">
                        Verifikasi Mitra
                    </a>
                    <svg class="w-3.5 h-3.5 text-stone-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="text-rimba-dark font-bold truncate tabular">
                        {{ $rental->kode_rental ?? 'Detail #' . $rental->id }}
                    </span>
                </nav>
            </div>

            <div class="flex items-center gap-2.5 shrink-0 pl-3 border-l border-rimba-line">
                <div class="w-8 h-8 rounded-full bg-rimba-primary text-white font-bold text-[11px] flex items-center justify-center shadow-xs">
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
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-[#EDF6F0] border border-[#C9E2D2] text-[#1565D8] text-xs font-semibold shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-rimba-light text-white flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" class="js-close-alert text-[#1565D8]/60 hover:text-[#1565D8] p-1 rounded-2xl transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="js-alert flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" class="js-close-alert text-rose-500 hover:text-rose-800 p-1 rounded-2xl transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            @endif

            <!-- ================= HERO HEADER MITRA ================= -->
            <section class="rounded-3xl bg-white border border-rimba-line shadow-hero overflow-hidden">
                <!-- Banner Hijau Rimba -->
                <div class="relative overflow-hidden bg-rimba-primary text-white p-6 sm:p-7">
                    <div class="pointer-events-none absolute -right-14 -top-14 w-56 h-56 rounded-full bg-white/[0.06]"></div>
                    <div class="pointer-events-none absolute right-28 -bottom-20 w-44 h-44 rounded-full bg-rimba-coral/15"></div>

                    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                        <div class="flex items-start sm:items-center gap-4 min-w-0">
                            @if ($logoUrl)
                                <button type="button"
                                        class="js-open-gallery shrink-0 w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl bg-white p-1.5 overflow-hidden shadow-md ring-4 ring-white/15 hover:scale-[1.03] transition cursor-pointer"
                                        data-gallery-key="logo"
                                        title="Perbesar logo usaha">
                                    <img src="{{ $logoUrl }}" alt="Logo {{ $rental->nama_usaha }}" class="w-full h-full object-cover rounded-xl">
                                </button>
                            @else
                                <div class="shrink-0 w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl bg-white/15 border border-white/20 ring-4 ring-white/10 text-white font-extrabold text-xl flex items-center justify-center">
                                    {{ strtoupper(substr($rental->nama_usaha ?? 'MR', 0, 2)) }}
                                </div>
                            @endif

                            <div class="min-w-0 space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $statusInfo['heroBadge'] }}">
                                        <span class="relative flex h-1.5 w-1.5">
                                            @if ($statusInfo['pulse'])
                                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full {{ $statusInfo['dot'] }} opacity-75"></span>
                                            @endif
                                            <span class="relative inline-flex rounded-full h-1.5 w-1.5 {{ $statusInfo['dot'] }}"></span>
                                        </span>
                                        {{ $statusInfo['label'] }}
                                    </span>

                                    @if ($rental->kode_rental)
                                        <button type="button"
                                                class="js-copy inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 text-[11px] font-mono font-semibold text-emerald-100 tabular transition cursor-pointer"
                                                data-copy="{{ $rental->kode_rental }}"
                                                data-toast="Kode {{ $rental->kode_rental }} disalin"
                                                title="Klik untuk salin kode rental">
                                            <span>{{ $rental->kode_rental }}</span>
                                            <svg class="w-3 h-3 opacity-80" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>

                                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight truncate">
                                    {{ $rental->nama_usaha ?? '-' }}
                                </h1>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-emerald-100/80">
                                    <span class="inline-flex items-center gap-1.5 tabular">
                                        <svg class="w-3.5 h-3.5 text-emerald-200/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                                        </svg>
                                        Daftar {{ $tanggalDaftar }}
                                        @if ($daftarRelatif)
                                            <span class="text-emerald-200/60">({{ $daftarRelatif }})</span>
                                        @endif
                                    </span>

                                    @if ($rental->regency)
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="w-3.5 h-3.5 text-emerald-200/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                            </svg>
                                            {{ $rental->regency }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Aksi Verifikasi -->
                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            @if ($rental->status !== 'banned')
                                <button type="button"
                                        class="js-open-action inline-flex items-center gap-1.5 h-10 px-4 rounded-xl bg-white/10 hover:bg-rose-500/90 border border-white/20 hover:border-rose-400 text-white text-xs font-bold transition cursor-pointer"
                                        data-url="{{ route('superAdmin.blokirMitra', $rental->id) }}"
                                        data-title="Blokir mitra ini?"
                                        data-desc="Akun {{ $rental->nama_usaha }} akan diubah menjadi diblokir dan pemilik tidak dapat mengakses dashboard mitra."
                                        data-btn="Ya, Blokir Mitra"
                                        data-variant="danger">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" d="M5.6 5.6l12.8 12.8"/>
                                    </svg>
                                    <span>Blokir</span>
                                </button>
                            @endif

                            @if ($rental->status !== 'aktif')
                                @php
                                    $isUnban = $rental->status === 'banned';
                                @endphp
                                <button type="button"
                                        class="js-open-action inline-flex items-center gap-1.5 h-10 px-5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer"
                                        data-url="{{ route('superAdmin.accMitra', $rental->id) }}"
                                        data-title="{{ $isUnban ? 'Aktifkan kembali mitra?' : 'Setujui pengajuan mitra?' }}"
                                        data-desc="{{ $isUnban
                                            ? 'Status blokir pada ' . $rental->nama_usaha . ' akan dicabut sehingga pemilik bisa kembali masuk ke dashboard mitra.'
                                            : 'Status ' . $rental->nama_usaha . ' akan diaktifkan sehingga pemilik langsung dapat masuk ke dashboard dan mengelola alat.' }}"
                                        data-btn="{{ $isUnban ? 'Ya, Aktifkan Kembali' : 'Ya, Setujui & Aktifkan' }}"
                                        data-variant="primary">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>{{ $isUnban ? 'Aktifkan Kembali' : 'Setujui Mitra' }}</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Cepat (4 Metrik) -->
                <div class="grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-rimba-lineSoft bg-[#FCFBF7]">
                    <div class="px-5 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Kelengkapan Berkas</p>
                        <div class="mt-1.5 flex items-center gap-2">
                            <span class="text-sm font-extrabold text-stone-900 tabular">{{ $jumlahDokumen }}/{{ $totalDokumen }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $jumlahDokumen === $totalDokumen ? 'bg-[#EDF6F0] text-rimba-primary' : 'bg-amber-50 text-amber-700' }}">
                                {{ $jumlahDokumen === $totalDokumen ? 'Lengkap' : 'Kurang' }}
                            </span>
                        </div>
                    </div>

                    <div class="px-5 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Titik GPS Basecamp</p>
                        <p class="mt-1.5 text-sm font-extrabold {{ $isValidCoords ? 'text-rimba-light' : 'text-amber-600' }}">
                            {{ $isValidCoords ? 'Terdeteksi Valid' : 'Belum Valid' }}
                        </p>
                    </div>

                    <div class="px-5 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Bank Pencairan</p>
                        <p class="mt-1.5 text-sm font-extrabold text-stone-900 truncate">
                            {{ $rental->nama_bank ?: 'Belum diisi' }}
                        </p>
                    </div>

                    <div class="px-5 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Skor Kesiapan</p>
                        <div class="mt-1.5 flex items-center gap-2.5">
                            <span class="text-sm font-extrabold text-stone-900 tabular">{{ $persenSiap }}%</span>
                            <div class="flex-1 max-w-[90px] h-1.5 rounded-full bg-rimba-line overflow-hidden">
                                <div class="h-full rounded-full {{ $persenSiap === 100 ? 'bg-rimba-light' : 'bg-amber-500' }}"
                                     style="width: {{ $persenSiap }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ================= GRID UTAMA 8 : 4 ================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI (Dokumen + Profil Usaha & Peta + Info Tambahan) -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- 1. Dokumen Verifikasi -->
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">
                        <div class="px-6 py-4 border-b border-rimba-lineSoft flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-extrabold text-stone-900">Dokumen Verifikasi</h2>
                                    <p class="text-[11px] text-stone-500">Klik foto untuk memperbesar &amp; menggeser antar dokumen</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2.5">
                                <div class="w-20 h-1.5 rounded-full bg-rimba-muted overflow-hidden hidden sm:block">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $jumlahDokumen === $totalDokumen ? 'bg-rimba-light' : 'bg-amber-500' }}"
                                         style="width: {{ $persenDokumen }}%"></div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold tabular border {{ $jumlahDokumen === $totalDokumen ? 'bg-[#EDF6F0] text-rimba-primary border-[#C9E2D2]' : 'bg-amber-50 text-amber-800 border-amber-200' }}">
                                    {{ $jumlahDokumen }}/{{ $totalDokumen }} berkas
                                </span>
                            </div>
                        </div>

                        <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach ($dokumenList as $dok)
                                <article class="flex flex-col rounded-2xl border {{ !empty($dok['url']) ? 'border-rimba-line bg-white hover:border-rimba-primary/40 hover:shadow-sm' : 'border-dashed border-stone-300 bg-[#FAF9F5]' }} overflow-hidden transition">
                                    @if (!empty($dok['url']))
                                        <button type="button"
                                                class="js-open-gallery group relative block w-full aspect-[16/11] bg-[#F7F5EE] overflow-hidden cursor-pointer focus:outline-none focus:ring-2 focus:ring-inset focus:ring-rimba-primary"
                                                data-gallery-key="{{ $dok['key'] }}">
                                            <img src="{{ $dok['url'] }}"
                                                 alt="{{ $dok['alt'] }}"
                                                 class="w-full h-full object-contain p-2 transition duration-300 group-hover:scale-[1.04]">
                                            <span class="absolute inset-0 bg-rimba-dark/0 group-hover:bg-rimba-dark/45 flex items-center justify-center transition">
                                                <span class="opacity-0 group-hover:opacity-100 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white text-rimba-dark text-[11px] font-bold shadow-md transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                                                    </svg>
                                                    Perbesar
                                                </span>
                                            </span>
                                        </button>

                                        <div class="p-3.5 border-t border-rimba-lineSoft flex items-center justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-stone-800 truncate">{{ $dok['label'] }}</p>
                                                <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-rimba-light mt-0.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rimba-light"></span>
                                                    Terlampir
                                                </span>
                                            </div>
                                            <a href="{{ $dok['url'] }}" target="_blank" rel="noopener"
                                               class="shrink-0 px-2.5 py-1 rounded-2xl bg-rimba-soft hover:bg-[#DCEBE3] text-[11px] font-bold text-rimba-primary transition">
                                                Buka
                                            </a>
                                        </div>
                                    @else
                                        <div class="w-full aspect-[16/11] flex flex-col items-center justify-center gap-1.5 text-stone-400">
                                            <svg class="w-7 h-7 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <rect x="3" y="5" width="18" height="14" rx="2"/>
                                                <circle cx="8.5" cy="10" r="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15l-5-5L5 19"/>
                                            </svg>
                                            <span class="text-[11px] font-medium">Tidak diunggah</span>
                                        </div>
                                        <div class="p-3.5 border-t border-dashed border-stone-200 flex items-center justify-between gap-2">
                                            <p class="text-xs font-semibold text-stone-500 truncate">{{ $dok['label'] }}</p>
                                            <span class="text-[10px] font-bold text-amber-600 shrink-0">Kosong</span>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </section>

                    <!-- 2. Profil Usaha & Lokasi Basecamp -->
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">
                        <div class="px-6 py-4 border-b border-rimba-lineSoft flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6"/>
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-sm font-extrabold text-stone-900">Profil Usaha &amp; Lokasi Basecamp</h2>
                                    <p class="text-[11px] text-stone-500">Detail informasi toko, wilayah administratif, dan titik peta</p>
                                </div>
                            </div>

                            @if ($jamBuka && $jamTutup)
                                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-muted text-stone-700 text-[11px] font-bold tabular">
                                    <svg class="w-3.5 h-3.5 text-rimba-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                    </svg>
                                    {{ $jamBuka }} – {{ $jamTutup }}
                                </span>
                            @endif
                        </div>

                        <div class="p-6 space-y-5">
                            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft p-4">
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Nama Usaha</dt>
                                    <dd class="mt-1.5 text-sm font-extrabold text-stone-900">{{ $rental->nama_usaha ?? '-' }}</dd>
                                </div>

                                <div class="rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft p-4">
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

                                @if (!empty($rental->deskripsi))
                                    <div class="sm:col-span-2 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft p-4">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Deskripsi Toko</dt>
                                        <dd class="mt-1.5 text-xs font-medium text-stone-700 leading-relaxed whitespace-pre-line">{{ $rental->deskripsi }}</dd>
                                    </div>
                                @endif

                                <div class="sm:col-span-2 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft p-4 space-y-3">
                                    <div>
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Alamat Lengkap Basecamp</dt>
                                        <dd class="mt-1 text-sm font-semibold text-stone-800 leading-relaxed">{{ $rental->alamat ?? '-' }}</dd>
                                    </div>
                                    <div class="pt-3 border-t border-rimba-lineSoft">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Wilayah Administratif</dt>
                                        <dd class="mt-1 text-xs font-medium text-stone-600 leading-relaxed">{{ $wilayah }}</dd>
                                    </div>
                                </div>
                            </dl>

                            <!-- Koordinat + Preview Peta Langsung -->
                            <div class="rounded-2xl border border-[#C9E2D2] bg-rimba-soft/45 overflow-hidden">
                                <div class="p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="w-10 h-10 rounded-xl bg-white border border-[#C9E2D2] text-rimba-primary flex items-center justify-center shrink-0 shadow-2xs">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                                <circle cx="12" cy="11" r="3"/>
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-rimba-primary/70">Koordinat Lokasi</p>
                                            <div class="mt-0.5 flex items-center gap-2">
                                                <p class="text-sm font-extrabold text-stone-900 font-mono tabular truncate">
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
                                           class="shrink-0 inline-flex items-center justify-center gap-1.5 h-9 px-4 rounded-xl bg-white border border-[#C9E2D2] hover:border-rimba-primary hover:bg-rimba-primary hover:text-white text-xs font-bold text-rimba-primary shadow-2xs transition">
                                            <span>Buka Google Maps</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M5 9v10a2 2 0 002 2h10"/>
                                            </svg>
                                        </a>
                                    @endif
                                </div>

                                @if ($isValidCoords)
                                    <div class="border-t border-[#C9E2D2]/80 bg-stone-100">
                                        <iframe
                                            title="Peta Lokasi {{ $rental->nama_usaha }}"
                                            src="https://maps.google.com/maps?q={{ urlencode($rental->lintang . ',' . $rental->bujur) }}&z=15&output=embed"
                                            class="w-full h-56 border-0 block"
                                            loading="lazy"
                                            referrerpolicy="no-referrer-when-downgrade">
                                        </iframe>
                                    </div>
                                @endif
                            </div>

                            <!-- Aturan Toko (tampil jika Owner sudah mengisi) -->
                            @if (!empty($rental->aturan_toko))
                                <div class="rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft p-4 space-y-2">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Aturan Sewa Toko</p>
                                    <p class="text-xs font-medium text-stone-700 leading-relaxed whitespace-pre-line">{{ $rental->aturan_toko }}</p>
                                </div>
                            @endif
                        </div>
                    </section>

                </div>

                <!-- KOLOM KANAN (Sticky: Pemilik + Rekening + Checklist Kesiapan) -->
                <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                    <!-- 1. Data Pemilik -->
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">
                        <div class="px-5 py-4 border-b border-rimba-lineSoft flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path stroke-linecap="round" d="M5 20c1.5-3.5 4.2-5 7-5s5.5 1.5 7 5"/>
                                    </svg>
                                </span>
                                <h2 class="text-sm font-extrabold text-stone-900">Pemilik Usaha</h2>
                            </div>

                            @if ($waLink)
                                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-2xl bg-[#EDF6F0] hover:bg-[#DCEBE3] text-rimba-primary text-[11px] font-bold transition"
                                   title="Hubungi via WhatsApp">
                                    <span>WhatsApp</span>
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9"/>
                                    </svg>
                                </a>
                            @endif
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3.5 pb-4 border-b border-rimba-lineSoft">
                                @if ($fotoProfilUrl)
                                    <button type="button"
                                            class="js-open-gallery shrink-0 w-12 h-12 rounded-2xl overflow-hidden border border-rimba-line ring-2 ring-rimba-soft bg-stone-50 hover:scale-[1.03] transition cursor-pointer"
                                            data-gallery-key="profil"
                                            title="Perbesar foto diri">
                                        <img src="{{ $fotoProfilUrl }}" alt="Foto Profil" class="w-full h-full object-cover">
                                    </button>
                                @else
                                    <div class="shrink-0 w-12 h-12 rounded-2xl bg-rimba-soft text-rimba-primary font-extrabold text-sm flex items-center justify-center border border-[#D4E4DA]">
                                        {{ strtoupper(substr($rental->owner?->nama_lengkap ?? 'OW', 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="text-sm font-extrabold text-stone-900 truncate">{{ $rental->owner?->nama_lengkap ?? '-' }}</p>
                                    <span class="inline-flex mt-1 px-2 py-0.5 rounded-2xl bg-rimba-muted text-[10px] font-bold text-stone-600">
                                        {{ $jenisKelamin }}
                                    </span>
                                </div>
                            </div>

                            <dl class="pt-4 space-y-3.5 text-sm">
                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Email Pemilik</dt>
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
                                    <span class="w-7 h-7 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h2.6a1 1 0 01.95.68l1.2 3.6a1 1 0 01-.24 1.02L7.7 10.1a11 11 0 006.2 6.2l1.8-1.8a1 1 0 011.02-.24l3.6 1.2a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.8 21 3 14.2 3 6V5z"/>
                                        </svg>
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <dt class="text-[10px] font-bold uppercase tracking-wider text-stone-400">No. Telepon</dt>
                                        <dd class="mt-0.5 flex items-center gap-1.5 text-xs font-semibold text-stone-800 tabular">
                                            @if ($rental->owner?->no_tel)
                                                <a href="tel:{{ $rental->owner->no_tel }}" class="hover:text-rimba-primary hover:underline">
                                                    {{ $rental->owner->no_tel }}
                                                </a>
                                                <button type="button"
                                                        class="js-copy text-stone-400 hover:text-rimba-primary transition cursor-pointer"
                                                        data-copy="{{ $rental->owner->no_tel }}"
                                                        data-toast="Nomor telepon disalin"
                                                        title="Salin nomor telepon">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <rect x="9" y="9" width="13" height="13" rx="2"/>
                                                        <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                    </svg>
                                                </button>
                                            @else
                                                -
                                            @endif
                                        </dd>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <span class="w-7 h-7 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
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
                                    <span class="w-7 h-7 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft text-stone-500 flex items-center justify-center shrink-0 mt-0.5">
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

                    <!-- 2. Rekening Pencairan (Bank Card Style) -->
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft overflow-hidden">
                        <div class="px-5 py-4 border-b border-rimba-lineSoft flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="5" width="20" height="14" rx="2.5"/>
                                    <path stroke-linecap="round" d="M2 10h20M6 15h4"/>
                                </svg>
                            </span>
                            <h2 class="text-sm font-extrabold text-stone-900">Rekening Pencairan</h2>
                        </div>

                        <div class="p-5">
                            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-5 text-white shadow-sm">
                                <span class="pointer-events-none absolute -top-8 -right-8 w-28 h-28 rounded-full bg-white/10"></span>
                                <span class="pointer-events-none absolute -bottom-10 -left-8 w-24 h-24 rounded-full bg-rimba-coral/20"></span>

                                <div class="relative space-y-4">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-2xl bg-white/15 border border-white/20 text-[10px] font-bold uppercase tracking-widest backdrop-blur-sm">
                                            {{ $rental->nama_bank ?: 'BELUM DIISI' }}
                                        </span>
                                        @if ($rental->nomor_rekening)
                                            <button type="button"
                                                    class="js-copy inline-flex items-center gap-1 px-2.5 py-1 rounded-2xl bg-white/15 hover:bg-white/25 border border-white/20 text-[11px] font-bold text-white transition cursor-pointer"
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
                                        <p class="mt-0.5 text-lg font-extrabold font-mono tracking-wider tabular break-all">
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

                    <!-- 3. Ringkasan Kesiapan Verifikasi -->
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-stone-500">Kesiapan Verifikasi</h3>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold tabular {{ $skorSiap === $totalSiap ? 'bg-[#EDF6F0] text-rimba-primary' : 'bg-amber-50 text-amber-800' }}">
                                {{ $skorSiap }}/{{ $totalSiap }} terpenuhi
                            </span>
                        </div>

                        <div class="w-full h-1.5 rounded-full bg-rimba-muted overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-300 {{ $skorSiap === $totalSiap ? 'bg-rimba-light' : 'bg-amber-500' }}"
                                 style="width: {{ $persenSiap }}%"></div>
                        </div>

                        <ul class="space-y-2.5 text-xs">
                            @foreach ($checklistItems as $item)
                                <li class="flex items-center justify-between gap-2">
                                    <span class="text-stone-600 font-medium">{{ $item['label'] }}</span>
                                    <span class="inline-flex items-center gap-1 font-bold shrink-0 {{ $item['ok'] ? 'text-rimba-light' : 'text-amber-600' }}">
                                        @if ($item['ok'])
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        @endif
                                        {{ $item['ok'] ? $item['okText'] : $item['noText'] }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                </div>

            </div>
        </main>
    </div>

    <!-- ================= MODAL KONFIRMASI AKSI ================= -->
    <div id="modal-aksi" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/55 backdrop-blur-[3px] p-4">
        <div class="modal-pop bg-white rounded-3xl border border-rimba-line shadow-2xl w-full max-w-md overflow-hidden">
            <div id="modal-aksi-bar" class="h-2 w-full bg-rimba-primary"></div>
            <div class="p-6 space-y-5">
                <div class="flex items-start gap-4">
                    <span id="modal-aksi-icon" class="w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 bg-rimba-soft text-rimba-primary"></span>
                    <div class="space-y-1.5 min-w-0">
                        <h3 id="modal-aksi-title" class="text-base font-extrabold text-stone-900">Konfirmasi</h3>
                        <p id="modal-aksi-desc" class="text-xs text-stone-500 leading-relaxed"></p>
                    </div>
                </div>

                <form id="modal-aksi-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-3 border-t border-rimba-lineSoft">
                    @csrf
                    <button type="button" id="modal-aksi-cancel"
                            class="h-10 px-4 rounded-xl border border-rimba-line bg-white hover:bg-stone-50 text-xs font-bold text-stone-700 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="modal-aksi-submit"
                            class="h-10 px-5 rounded-xl text-xs font-bold text-white shadow-sm transition cursor-pointer">
                        Lanjutkan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL LIGHTBOX GALERI DOKUMEN ================= -->
    <div id="modal-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/88 backdrop-blur-sm p-4">
        <div class="modal-pop w-full max-w-4xl flex flex-col gap-3">
            <!-- Header Lightbox -->
            <div class="flex items-center justify-between gap-4 text-white">
                <div class="min-w-0">
                    <p id="lightbox-title" class="text-sm font-bold truncate"></p>
                    <p id="lightbox-counter" class="text-[11px] text-white/60 tabular mt-0.5"></p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" id="lightbox-zoom"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition cursor-pointer">
                        <span id="lightbox-zoom-label">Perbesar</span>
                    </button>
                    <a id="lightbox-link" href="#" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white transition">
                        <span>Tab baru</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M19 5l-9 9M5 9v10a2 2 0 002 2h10"/>
                        </svg>
                    </a>
                    <button type="button" id="lightbox-close"
                            class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition cursor-pointer"
                            aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Area Gambar + Tombol Geser -->
            <div class="relative bg-stone-900/95 border border-white/10 rounded-2xl p-3 flex items-center justify-center h-[76vh] overflow-auto">
                <button type="button" id="lightbox-prev"
                        aria-label="Dokumen sebelumnya"
                        class="hidden absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-black/55 hover:bg-black/80 border border-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <img id="lightbox-img" src="" alt=""
                     class="max-h-full max-w-full w-auto object-contain rounded-xl transition-transform duration-200 cursor-zoom-in select-none">

                <button type="button" id="lightbox-next"
                        aria-label="Dokumen berikutnya"
                        class="hidden absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-black/55 hover:bg-black/80 border border-white/15 text-white flex items-center justify-center transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- ================= TOAST NOTIFICATION ================= -->
    <div id="toast-copy"
         class="fixed bottom-5 right-5 z-[60] pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-lg">
        <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
        </svg>
        <span id="toast-copy-text">Berhasil disalin</span>
    </div>

    <script>
        (function () {
            // Toast helper
            let toastTimer = null;
            const showToast = (msg) => {
                const toast = document.getElementById('toast-copy');
                const text  = document.getElementById('toast-copy-text');
                if (!toast || !text) return;
                text.textContent = msg || 'Berhasil disalin';
                toast.classList.remove('opacity-0', 'translate-y-2');
                toast.classList.add('opacity-100', 'translate-y-0');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toast.classList.remove('opacity-100', 'translate-y-0');
                    toast.classList.add('opacity-0', 'translate-y-2');
                }, 1900);
            };

            // Copy to clipboard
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

            document.querySelectorAll('.js-copy').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const value    = btn.dataset.copy;
                    const doneText = btn.dataset.feedback;
                    const toastMsg = btn.dataset.toast || 'Berhasil disalin';
                    const original = btn.innerHTML;

                    const finish = () => {
                        showToast(toastMsg);
                        if (doneText) {
                            btn.textContent = doneText;
                            setTimeout(() => { btn.innerHTML = original; }, 1400);
                        }
                    };

                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(value).then(finish).catch(() => fallbackCopy(value, finish));
                    } else {
                        fallbackCopy(value, finish);
                    }
                });
            });

            // Tutup flash alert
            document.querySelectorAll('.js-close-alert').forEach((btn) => {
                btn.addEventListener('click', () => btn.closest('.js-alert')?.remove());
            });

            // Modal Konfirmasi ACC / Blokir
            const modalAksi  = document.getElementById('modal-aksi');
            const barAksi    = document.getElementById('modal-aksi-bar');
            const formAksi   = document.getElementById('modal-aksi-form');
            const titleAksi  = document.getElementById('modal-aksi-title');
            const descAksi   = document.getElementById('modal-aksi-desc');
            const submitAksi = document.getElementById('modal-aksi-submit');
            const iconAksi   = document.getElementById('modal-aksi-icon');

            const SVG_CHECK = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            const SVG_BAN   = '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M5.6 5.6l12.8 12.8"/></svg>';

            const closeModalAksi = () => {
                modalAksi.classList.add('hidden');
                modalAksi.classList.remove('flex');
            };

            document.querySelectorAll('.js-open-action').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const isDanger = btn.dataset.variant === 'danger';
                    formAksi.action        = btn.dataset.url;
                    titleAksi.textContent  = btn.dataset.title;
                    descAksi.textContent   = btn.dataset.desc;
                    submitAksi.textContent = btn.dataset.btn;
                    submitAksi.disabled    = false;

                    barAksi.className = 'h-2 w-full ' + (isDanger ? 'bg-rose-600' : 'bg-rimba-primary');
                    iconAksi.className = 'w-11 h-11 rounded-2xl flex items-center justify-center shrink-0 ' + (
                        isDanger
                            ? 'bg-rose-50 text-rose-600 border border-rose-200'
                            : 'bg-rimba-soft text-rimba-primary border border-[#C9E2D2]'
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

            formAksi?.addEventListener('submit', () => {
                submitAksi.disabled = true;
                submitAksi.textContent = 'Memproses...';
            });

            document.getElementById('modal-aksi-cancel')?.addEventListener('click', closeModalAksi);
            modalAksi?.addEventListener('click', (e) => {
                if (e.target === modalAksi) closeModalAksi();
            });

            // Modal Lightbox Galeri dengan Next/Prev & Zoom
            const gallery        = @json($galleryItems);
            const modalLightbox  = document.getElementById('modal-lightbox');
            const lightboxImg    = document.getElementById('lightbox-img');
            const lightboxTitle  = document.getElementById('lightbox-title');
            const lightboxCount  = document.getElementById('lightbox-counter');
            const lightboxLink   = document.getElementById('lightbox-link');
            const lightboxPrev   = document.getElementById('lightbox-prev');
            const lightboxNext   = document.getElementById('lightbox-next');
            const lightboxZoom   = document.getElementById('lightbox-zoom');
            const lightboxZoomLb = document.getElementById('lightbox-zoom-label');

            let currentIndex = 0;
            let isZoomed     = false;

            function setZoom(nextZoom) {
                isZoomed = nextZoom;
                if (isZoomed) {
                    lightboxImg.classList.remove('max-h-full', 'max-w-full', 'cursor-zoom-in');
                    lightboxImg.classList.add('max-w-none', 'w-[145%]', 'cursor-zoom-out');
                    lightboxZoomLb.textContent = 'Normal';
                } else {
                    lightboxImg.classList.add('max-h-full', 'max-w-full', 'cursor-zoom-in');
                    lightboxImg.classList.remove('max-w-none', 'w-[145%]', 'cursor-zoom-out');
                    lightboxZoomLb.textContent = 'Perbesar';
                }
            }

            function renderGallery(index) {
                if (!gallery.length) return;
                currentIndex = (index + gallery.length) % gallery.length;
                const item = gallery[currentIndex];

                setZoom(false);
                lightboxImg.src           = item.src;
                lightboxImg.alt           = item.title;
                lightboxTitle.textContent = item.title;
                lightboxLink.href         = item.src;
                lightboxCount.textContent = gallery.length > 1
                    ? `Dokumen ${currentIndex + 1} dari ${gallery.length} • Gunakan panah ← / → untuk berpindah`
                    : '1 dokumen terlampir';

                const showNav = gallery.length > 1;
                lightboxPrev.classList.toggle('hidden', !showNav);
                lightboxNext.classList.toggle('hidden', !showNav);
            }

            const closeLightbox = () => {
                modalLightbox.classList.add('hidden');
                modalLightbox.classList.remove('flex');
                lightboxImg.src = '';
                setZoom(false);
            };

            document.querySelectorAll('.js-open-gallery').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const key = btn.dataset.galleryKey;
                    const idx = gallery.findIndex((g) => g.key === key);
                    if (idx === -1) return;
                    renderGallery(idx);
                    modalLightbox.classList.remove('hidden');
                    modalLightbox.classList.add('flex');
                });
            });

            lightboxPrev?.addEventListener('click', () => renderGallery(currentIndex - 1));
            lightboxNext?.addEventListener('click', () => renderGallery(currentIndex + 1));
            lightboxZoom?.addEventListener('click', () => setZoom(!isZoomed));
            lightboxImg?.addEventListener('click', () => setZoom(!isZoomed));

            document.getElementById('lightbox-close')?.addEventListener('click', closeLightbox);
            modalLightbox?.addEventListener('click', (e) => {
                if (e.target === modalLightbox) closeLightbox();
            });

            document.addEventListener('keydown', (e) => {
                const lightboxOpen = !modalLightbox.classList.contains('hidden');
                if (e.key === 'Escape') {
                    closeModalAksi();
                    closeLightbox();
                } else if (lightboxOpen && gallery.length > 1 && e.key === 'ArrowRight') {
                    renderGallery(currentIndex + 1);
                } else if (lightboxOpen && gallery.length > 1 && e.key === 'ArrowLeft') {
                    renderGallery(currentIndex - 1);
                }
            });
        })();
    </script>

</body>
</html>
