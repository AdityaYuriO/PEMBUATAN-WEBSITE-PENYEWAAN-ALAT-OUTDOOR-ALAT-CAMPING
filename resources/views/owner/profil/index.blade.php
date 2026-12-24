<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Pengaturan Akun — RimbaRent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#122C1E',
                            primary: '#1C422E',
                            mid: '#24523A',
                            light: '#2F6A4A',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            creamDark: '#ECE8D6',
                            coral: '#DC765B',
                            coralHover: '#C75E43',
                            coralSoft: '#FDF0EC',
                        }
                    },
                    boxShadow: {
                        card: '0 6px 24px -10px rgba(28, 66, 46, 0.10), 0 2px 6px -2px rgba(15, 23, 42, 0.04)',
                        soft: '0 2px 10px -2px rgba(15, 23, 42, 0.06)',
                        glow: '0 8px 20px -6px rgba(220, 118, 91, 0.45)',
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F5F3E7;
            background-image:
                radial-gradient(at 0% 0%, rgba(28, 66, 46, 0.05) 0px, transparent 42%),
                radial-gradient(at 100% 10%, rgba(220, 118, 91, 0.06) 0px, transparent 36%);
        }
        input[type="date"]::-webkit-calendar-picker-indicator {
            opacity: 0.55;
            cursor: pointer;
            transition: opacity 0.15s;
        }
        input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body class="text-slate-800 antialiased min-h-screen selection:bg-rimba-coral selection:text-white">

@php
    $user  = $user ?? Auth::user();
    $owner = $owner ?? $user?->owner;

    $resolveFoto = function (?string $path): ?string {
        if (!$path || trim($path) === '') return null;
        $p = trim($path);
        if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, '/')) {
            return $p;
        }
        if (str_starts_with($p, 'storage/')) {
            return asset($p);
        }
        return asset('storage/' . ltrim($p, '/'));
    };

    $fotoProfilUrl    = $resolveFoto($owner?->foto_profil ?? null);
    $fotoIdentitasUrl = $resolveFoto($owner?->foto_identitas ?? null);

    // Baca background custom langsung dari storage (tanpa migration)
    $fotoBackgroundUrl = null;
    $bgDir             = 'owner/background';
    $bgUserId          = $user?->id ?? $owner?->user_id ?? \Illuminate\Support\Facades\Auth::id();
    if ($bgUserId && \Illuminate\Support\Facades\Storage::disk('public')->exists($bgDir)) {
        $bgPrefix = 'bg_' . $bgUserId . '.';
        $bgFile   = collect(\Illuminate\Support\Facades\Storage::disk('public')->files($bgDir))
            ->first(fn ($path) => str_starts_with(basename($path), $bgPrefix));

        if ($bgFile) {
            $version           = \Illuminate\Support\Facades\Storage::disk('public')->lastModified($bgFile);
            $fotoBackgroundUrl = asset('storage/' . $bgFile) . '?v=' . $version;
        }
    }

    $displayNama  = $owner?->nama_lengkap ?? $user?->name ?? 'Rental Owner';
    $displayEmail = $owner?->email ?? $user?->email ?? 'owner@rimbarent.id';

    $initials = collect(preg_split('/\s+/', trim($displayNama)))
        ->filter()
        ->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
        ->implode('') ?: 'RO';

    $tanggalLahirVal = old(
        'tanggal_lahir',
        $owner?->tanggal_lahir ? \Carbon\Carbon::parse($owner->tanggal_lahir)->format('Y-m-d') : ''
    );

    $jenisKelaminVal   = old('jenis_kelamin', $owner?->jenis_kelamin ?? '');
    $jenisIdentitasVal = old('jenis_identitas', $owner?->jenis_identitas ?? '');
    $opsiIdentitas     = ['KTP', 'SIM', 'Paspor'];
    if ($jenisIdentitasVal !== '' && !in_array($jenisIdentitasVal, $opsiIdentitas, true)) {
        $opsiIdentitas[] = $jenisIdentitasVal;
    }

    $wilayahSingkat = collect([$owner?->regency ?? null, $owner?->province ?? null])
        ->filter(fn ($v) => $v && trim($v) !== '')
        ->implode(', ');

    // Hitung kelengkapan 15 kolom wajib di tabel owners
    $wajibFields = [
        $owner?->nama_lengkap ?? $user?->name,
        $owner?->email ?? $user?->email,
        $owner?->tempat_lahir,
        $owner?->tanggal_lahir,
        $owner?->jenis_kelamin,
        $owner?->jenis_identitas,
        $owner?->no_tel,
        $owner?->foto_profil,
        $owner?->foto_identitas,
        $owner?->alamat,
        $owner?->province,
        $owner?->regency,
        $owner?->district,
        $owner?->village,
        $owner?->kode_pos,
    ];
    $totalWajib    = count($wajibFields);
    $terisiCount   = collect($wajibFields)->filter(fn ($v) => !is_null($v) && trim((string) $v) !== '')->count();
    $persenLengkap = (int) round(($terisiCount / $totalWajib) * 100);
@endphp

    <div class="max-w-[1320px] mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6">

        <!-- ================= HEADER ATAS ================= -->
        <header class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start sm:items-center gap-3.5 sm:gap-4">
                <a href="{{ Route::has('halaman.owner') ? route('halaman.owner') : url('/halaman/owner') }}"
                   class="group h-11 px-4 rounded-2xl bg-white border border-slate-200/80 hover:border-rimba-primary/30 hover:bg-rimba-soft/40 text-rimba-primary text-xs font-extrabold shadow-soft transition flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali</span>
                </a>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-rimba-primary tracking-tight leading-tight">
                            Profil & Pengaturan Akun
                        </h1>
                        <span class="hidden sm:inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white/80 border border-rimba-primary/15 text-[10px] font-extrabold text-rimba-primary uppercase tracking-wider">
                            RimbaRent Owner
                        </span>
                    </div>
                    <p class="text-xs sm:text-[13px] text-slate-500 mt-0.5">
                        Lengkapi identitas pengelola, unggah dokumen verifikasi, dan atur keamanan kata sandi akun Anda.
                    </p>
                </div>
            </div>

            <!-- Pintasan Section (Desktop) -->
            <nav class="hidden xl:flex items-center gap-1 bg-white/80 backdrop-blur border border-slate-200/70 p-1.5 rounded-2xl shadow-soft shrink-0" aria-label="Pintasan bagian">
                <a href="#sec-pribadi" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-rimba-primary hover:bg-rimba-soft transition">Data Diri</a>
                <a href="#sec-dokumen" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-rimba-primary hover:bg-rimba-soft transition">Dokumen</a>
                <a href="#sec-alamat" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-rimba-primary hover:bg-rimba-soft transition">Alamat</a>
                <a href="#sec-keamanan" class="px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-rimba-primary hover:bg-rimba-soft transition">Keamanan</a>
            </nav>
        </header>

        <!-- ================= FLASH NOTIFICATIONS ================= -->
        @if (session('success'))
            <div class="flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-emerald-900 shadow-soft">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <p class="text-xs sm:text-sm font-bold">{{ session('success') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 shadow-soft">
                <div class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs sm:text-sm font-extrabold mb-1">Periksa kembali data berikut:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs font-medium text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- ================= GRID UTAMA ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI: KARTU PROFIL (STICKY) ================= -->
            <aside class="lg:col-span-4 lg:sticky lg:top-6 bg-white rounded-[28px] border border-slate-200/75 shadow-card overflow-hidden">

                <!-- BANNER ATAS KARTU PROFIL -->
                <div class="h-36 relative z-0 overflow-hidden bg-gradient-to-br from-[#0E261A] via-[#1C422E] to-[#275A3E]">

                    <!-- Glow cahaya lembut (hijau zamrud kiri atas + aksen hangat coral kanan bawah) -->
                    <div class="absolute -top-14 -left-12 w-48 h-48 rounded-full bg-emerald-400/20 blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-12 right-0 w-44 h-44 rounded-full bg-rimba-coral/25 blur-3xl pointer-events-none"></div>

                    <!-- Tekstur titik halus editorial -->
                    <div class="absolute inset-0 opacity-[0.07] pointer-events-none"
                         style="background-image: radial-gradient(circle, #ffffff 1px, transparent 1px); background-size: 16px 16px;"></div>

                    <!-- Ilustrasi SVG Pegunungan Berlapis + Kontur RimbaRent -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none"
                         viewBox="0 0 420 144" fill="none" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                        <defs>
                            <linearGradient id="rimbaRidgeFar" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.16"/>
                                <stop offset="100%" stop-color="#ffffff" stop-opacity="0.02"/>
                            </linearGradient>
                            <linearGradient id="rimbaRidgeMid" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#0A1D13" stop-opacity="0.28"/>
                                <stop offset="100%" stop-color="#0A1D13" stop-opacity="0.58"/>
                            </linearGradient>
                            <linearGradient id="rimbaSunGlow" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#FDF0EC" stop-opacity="0.45"/>
                                <stop offset="100%" stop-color="#DC765B" stop-opacity="0.18"/>
                            </linearGradient>
                        </defs>

                        <!-- Matahari / penanda koordinat halus di kiri -->
                        <circle cx="84" cy="54" r="28" stroke="#ffffff" stroke-opacity="0.10" stroke-width="1" stroke-dasharray="3 4"/>
                        <circle cx="84" cy="54" r="17" fill="url(#rimbaSunGlow)"/>
                        <circle cx="84" cy="54" r="10" fill="#FDF0EC" fill-opacity="0.18"/>

                        <!-- Garis kontur topografi tipis -->
                        <path d="M-10 88 C60 40, 140 112, 220 74 C300 36, 360 88, 430 48"
                              stroke="#ffffff" stroke-opacity="0.10" stroke-width="1"/>
                        <path d="M-10 104 C70 58, 150 124, 232 88 C314 52, 368 100, 430 64"
                              stroke="#ffffff" stroke-opacity="0.07" stroke-width="1"/>

                        <!-- Layer Gunung Jauh (highlight tipis di punggung bukit) -->
                        <path d="M0 112 L52 78 L98 96 L152 58 L206 90 L258 56 L310 84 L360 44 L420 82 L420 144 L0 144 Z"
                              fill="url(#rimbaRidgeFar)"/>
                        <path d="M0 112 L52 78 L98 96 L152 58 L206 90 L258 56 L310 84 L360 44 L420 82"
                              stroke="#ffffff" stroke-opacity="0.18" stroke-width="1"/>

                        <!-- Layer Gunung Dekat -->
                        <path d="M0 126 L44 96 L88 112 L140 82 L192 110 L244 86 L296 106 L346 70 L392 98 L420 88 L420 144 L0 144 Z"
                              fill="url(#rimbaRidgeMid)"/>

                        <!-- Siluet pohon pinus minimalis di sisi kiri & kanan -->
                        <g fill="#0A1D13" fill-opacity="0.45">
                            <path d="M22 126 L28 108 L34 126 Z"/>
                            <path d="M32 128 L39 102 L46 128 Z"/>
                            <path d="M372 118 L378 98 L384 118 Z"/>
                            <path d="M383 122 L391 92 L399 122 Z"/>
                            <path d="M398 124 L404 106 L410 124 Z"/>
                        </g>
                    </svg>

                    <!-- Gambar Background Custom (menutupi SVG jika di-upload) -->
                    <img id="previewBannerImg"
                         @if ($fotoBackgroundUrl) src="{{ $fotoBackgroundUrl }}" @endif
                         data-initial-src="{{ $fotoBackgroundUrl ?? '' }}"
                         alt="Background Banner Profil"
                         onerror="this.classList.add('hidden'); document.getElementById('bannerOverlay')?.classList.add('hidden'); document.getElementById('btnHapusBanner')?.classList.add('hidden');"
                         class="absolute inset-0 w-full h-full object-cover {{ $fotoBackgroundUrl ? '' : 'hidden' }}">

                    <!-- Overlay tipis agar badge tetap terbaca -->
                    <div id="bannerOverlay"
                         class="absolute inset-0 bg-gradient-to-b from-black/45 via-black/15 to-black/40 pointer-events-none {{ $fotoBackgroundUrl ? '' : 'hidden' }}"></div>

                    <!-- Garis kilau tipis di tepi bawah banner -->
                    <div class="absolute inset-x-0 bottom-0 h-px bg-gradient-to-r from-transparent via-white/30 to-transparent pointer-events-none"></div>

                    <!-- Baris Badge Atas: Kiri (Brand) & Kanan (Status) -->
                    <div class="absolute inset-x-4 top-3.5 flex items-center justify-between gap-2 z-10">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[10px] font-bold text-white/90 tracking-wide shadow-sm">
                            <svg class="w-3 h-3 text-emerald-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 19l6-11 4.5 7 3-4.5L21 19H3z" />
                            </svg>
                            RimbaRent
                        </span>

                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#0B2015]/45 backdrop-blur-md border border-white/20 text-[10px] font-bold text-white tracking-wide shadow-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-300 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                            </span>
                            Portal Aktif
                        </span>
                    </div>

                    <!-- Kontrol Upload / Hapus Background Manual -->
                    <div class="absolute inset-x-3 bottom-3 flex items-center justify-between z-10">
                        <button type="button"
                                id="btnHapusBanner"
                                onclick="hapusBackgroundBanner()"
                                title="Kembalikan ke background default"
                                class="{{ $fotoBackgroundUrl ? 'flex' : 'hidden' }} items-center justify-center w-8 h-8 rounded-full bg-black/45 hover:bg-rose-600 backdrop-blur-md border border-white/25 text-white shadow-sm transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                            </svg>
                        </button>

                        <label for="foto_background"
                               title="Ganti Background Banner (JPG/PNG/WEBP, maks. 2 MB)"
                               class="ml-auto inline-flex items-center justify-center gap-1.5 h-8 min-w-[32px] px-2 sm:px-3 rounded-full bg-black/45 hover:bg-black/70 backdrop-blur-md border border-white/25 text-[10.5px] font-bold text-white shadow-sm transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                            <span class="hidden sm:inline">Latar</span>
                        </label>
                    </div>
                </div>

                <!-- KONTEN KARTU PROFIL (AVATAR OVERLAP) -->
                <div class="px-6 pb-6 -mt-[58px] relative z-10 pointer-events-none">

                    <!-- Avatar dengan Bingkai Berlapis & Tombol Kamera -->
                    <div class="flex flex-col items-center text-center">
                        <div class="relative inline-block group pointer-events-auto">
                            <div class="p-1.5 rounded-full bg-white shadow-[0_12px_28px_-8px_rgba(14,38,26,0.35)] ring-1 ring-slate-200/70">
                                <div class="w-[104px] h-[104px] rounded-full bg-gradient-to-br from-rimba-mid to-rimba-dark text-white font-extrabold text-3xl tracking-tight flex items-center justify-center overflow-hidden ring-2 ring-rimba-soft">
                                    {{-- Ubah object-cover ke "object-contain bg-slate-900" jika foto berupa logo/teks agar tidak terpotong --}}
                                    <img id="previewAvatarImg"
                                         src="{{ $fotoProfilUrl ?? '' }}"
                                         alt="Foto Profil"
                                         class="w-full h-full object-cover {{ $fotoProfilUrl ? '' : 'hidden' }}">
                                    <span id="previewAvatarInitials" class="{{ $fotoProfilUrl ? 'hidden' : '' }}">
                                        {{ $initials }}
                                    </span>
                                </div>
                            </div>

                            <label for="foto_profil"
                                   title="Ubah Foto Profil"
                                   class="w-9 h-9 rounded-full bg-rimba-coral hover:bg-rimba-coralHover ring-[3px] ring-white text-white flex items-center justify-center shadow-glow absolute bottom-1 right-1 transition transform hover:scale-105 active:scale-95 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                                </svg>
                            </label>
                        </div>

                        <p id="bannerNotice" class="hidden mt-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-[10.5px] font-bold text-amber-700 pointer-events-auto"></p>
                        @error('foto_background')
                            <p class="mt-2 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-[10.5px] font-bold text-rose-700 pointer-events-auto">{{ $message }}</p>
                        @enderror

                        <h2 id="displayNamaOwner" class="text-lg font-extrabold text-slate-900 mt-3.5 leading-tight break-words max-w-full pointer-events-auto">
                            {{ $displayNama }}
                        </h2>
                        <p id="displayEmailOwner" class="text-xs text-slate-400 font-medium mt-0.5 truncate max-w-full pointer-events-auto">
                            {{ $displayEmail }}
                        </p>

                        <div class="mt-3 pointer-events-auto">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[11px] font-extrabold ring-1 ring-inset ring-rimba-primary/15">
                                <svg class="w-3.5 h-3.5 text-rimba-primary" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                </svg>
                                Verified Owner
                            </span>
                        </div>
                    </div>

                    <!-- Progress Kelengkapan Profil -->
                    <div class="mt-5 p-3.5 rounded-2xl bg-slate-50/90 border border-slate-200/70 pointer-events-auto">
                        <div class="flex items-center justify-between text-[11px] mb-2">
                            <span class="font-bold text-slate-600">Kelengkapan Profil</span>
                            <span class="font-extrabold {{ $persenLengkap === 100 ? 'text-emerald-700' : 'text-rimba-coral' }}">
                                {{ $persenLengkap }}%
                                <span class="text-slate-400 font-semibold">({{ $terisiCount }}/{{ $totalWajib }})</span>
                            </span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-200/80 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $persenLengkap === 100 ? 'bg-rimba-primary' : 'bg-gradient-to-r from-rimba-coral to-amber-500' }}"
                                 style="width: {{ max($persenLengkap, 4) }}%"></div>
                        </div>
                        @if ($persenLengkap < 100)
                            <p class="text-[10.5px] text-slate-500 mt-1.5 font-medium">
                                Lengkapi data & foto identitas di sebelah kanan agar profil mencapai 100%.
                            </p>
                        @endif
                    </div>

                    <!-- 2 Kotak Statistik Mini -->
                    <div class="mt-4 grid grid-cols-2 gap-3 pointer-events-auto">
                        <div class="rounded-2xl border border-slate-200/75 bg-gradient-to-b from-white to-slate-50/70 p-3.5 text-center hover:border-rimba-primary/25 transition">
                            <div class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                                </svg>
                            </div>
                            <p class="text-base font-extrabold text-rimba-primary leading-tight">{{ $totalUnit ?? 24 }} Unit</p>
                            <p class="text-[10.5px] font-medium text-slate-400 mt-0.5">Total Inventaris</p>
                        </div>

                        <div class="rounded-2xl border border-orange-100 bg-gradient-to-b from-white to-rimba-coralSoft/50 p-3.5 text-center hover:border-rimba-coral/35 transition">
                            <div class="w-8 h-8 rounded-xl bg-orange-100/75 text-rimba-coral flex items-center justify-center mx-auto mb-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                            </div>
                            <p class="text-base font-extrabold text-rimba-coral leading-tight">{{ $sedangDisewa ?? 5 }} Aktif</p>
                            <p class="text-[10.5px] font-medium text-slate-400 mt-0.5">Sedang Disewa</p>
                        </div>
                    </div>

                    <!-- Detail Info dengan Ikon -->
                    <div class="mt-5 pt-4 border-t border-slate-100 space-y-3 text-xs pointer-events-auto">
                        <div class="flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-slate-500 font-medium">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                Wilayah
                            </span>
                            <span class="font-bold text-slate-800 text-right truncate">{{ $wilayahSingkat ?: 'Belum diisi' }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-slate-500 font-medium">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                Bergabung
                            </span>
                            <span class="font-bold text-slate-800">
                                {{ $owner?->created_at ? \Carbon\Carbon::parse($owner->created_at)->translatedFormat('F Y') : '-' }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-slate-500 font-medium">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                                </svg>
                                Identitas
                            </span>
                            <span class="font-bold text-slate-800">{{ $owner?->jenis_identitas ?: 'Belum diisi' }}</span>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <span class="flex items-center gap-2 text-slate-500 font-medium">
                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                                Versi Portal
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-rimba-soft text-rimba-primary text-[10.5px] font-extrabold">Aktif • v2.4</span>
                        </div>
                    </div>

                    <!-- Tombol Keluar dari Akun -->
                    <div class="mt-6 pointer-events-auto">
                        <button type="button" onclick="bukaModalLogout()"
                                class="w-full py-2.5 rounded-xl bg-rose-50/75 hover:bg-rose-100/90 border border-rose-200/80 text-rimba-coral text-xs font-extrabold transition flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                            </svg>
                            <span>Keluar dari Akun</span>
                        </button>
                    </div>
                </div>
            </aside>

            <!-- ================= KOLOM KANAN: FORM PENGATURAN ================= -->
            <div class="lg:col-span-8 space-y-6">

                <form id="formProfilOwner"
                      method="POST"
                      action="{{ Route::has('owner.profil.update') ? route('owner.profil.update') : url('/halaman/owner/profil') }}"
                      enctype="multipart/form-data"
                      onsubmit="event.preventDefault(); bukaModalSimpanProfil();"
                      class="bg-white rounded-[28px] border border-slate-200/75 shadow-card overflow-hidden text-xs">
                    @csrf
                    @method('PUT')

                    <!-- Input background banner di dalam form agar selalu ikut terkirim -->
                    <input type="file" id="foto_background" name="foto_background" accept="image/png,image/jpeg,image/webp" class="sr-only">
                    <input type="hidden" id="hapus_background" name="hapus_background" value="0">

                    <!-- Header Card Form -->
                    <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-rimba-soft/65 via-white to-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rimba-primary text-white flex items-center justify-center shadow-sm shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Informasi Pribadi & Identitas Pengelola</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Pastikan seluruh data sesuai dokumen identitas resmi Anda.</p>
                            </div>
                        </div>

                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10.5px] font-bold">
                            <span class="text-rose-500">*</span> Wajib diisi
                        </span>
                    </div>

                    <div class="p-6 sm:p-8 space-y-8">

                        <!-- ===== SEKSI 01: DATA DIRI ===== -->
                        <div id="sec-pribadi" class="space-y-4 scroll-mt-6">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-rimba-soft text-rimba-primary text-[11px] font-extrabold flex items-center justify-center">01</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-rimba-primary">Data Pribadi</h4>
                                <span class="flex-1 h-px bg-slate-100"></span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Nama Lengkap -->
                                <div>
                                    <label for="nama_lengkap" class="block font-bold text-slate-700 mb-1.5">
                                        Nama Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                                               value="{{ old('nama_lengkap', $displayNama) }}" required
                                               placeholder="Nama sesuai KTP/identitas"
                                               class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>
                                    @error('nama_lengkap') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="email" class="block font-bold text-slate-700 mb-1.5">
                                        Email <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                        </svg>
                                        <input type="email" id="email" name="email"
                                               value="{{ old('email', $displayEmail) }}" required
                                               placeholder="email@domain.com"
                                               class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>
                                    @error('email') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Tempat Lahir -->
                                <div>
                                    <label for="tempat_lahir" class="block font-bold text-slate-700 mb-1.5">
                                        Tempat Lahir <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="tempat_lahir" name="tempat_lahir"
                                           value="{{ old('tempat_lahir', $owner?->tempat_lahir) }}" required
                                           placeholder="Contoh: Bandung"
                                           class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    @error('tempat_lahir') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Tanggal Lahir -->
                                <div>
                                    <label for="tanggal_lahir" class="block font-bold text-slate-700 mb-1.5">
                                        Tanggal Lahir <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                                           value="{{ $tanggalLahirVal }}" required
                                           class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    @error('tanggal_lahir') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Jenis Kelamin (Kartu Radio Pill) -->
                                <div id="groupJenisKelamin">
                                    <span class="block font-bold text-slate-700 mb-1.5">
                                        Jenis Kelamin <span class="text-rose-500">*</span>
                                    </span>
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="jenis_kelamin" value="L" class="peer sr-only" @checked($jenisKelaminVal === 'L')>
                                            <div class="h-11 px-3 rounded-xl border border-slate-200/90 bg-slate-50/70 flex items-center justify-center gap-2 text-[12.5px] font-bold text-slate-600 hover:border-rimba-primary/40 peer-checked:bg-rimba-soft peer-checked:border-rimba-primary peer-checked:text-rimba-primary peer-checked:shadow-soft peer-checked:[&_.dot]:bg-rimba-primary transition">
                                                <span class="dot w-2 h-2 rounded-full bg-slate-300 transition"></span>
                                                Laki-laki
                                            </div>
                                        </label>

                                        <label class="cursor-pointer">
                                            <input type="radio" name="jenis_kelamin" value="P" class="peer sr-only" @checked($jenisKelaminVal === 'P')>
                                            <div class="h-11 px-3 rounded-xl border border-slate-200/90 bg-slate-50/70 flex items-center justify-center gap-2 text-[12.5px] font-bold text-slate-600 hover:border-rimba-primary/40 peer-checked:bg-rimba-soft peer-checked:border-rimba-primary peer-checked:text-rimba-primary peer-checked:shadow-soft peer-checked:[&_.dot]:bg-rimba-primary transition">
                                                <span class="dot w-2 h-2 rounded-full bg-slate-300 transition"></span>
                                                Perempuan
                                            </div>
                                        </label>
                                    </div>
                                    <p id="errorGenderJs" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Pilih jenis kelamin terlebih dahulu.</p>
                                    @error('jenis_kelamin') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Jenis Identitas (Kartu Radio Pill) -->
                                <div id="groupJenisIdentitas">
                                    <span class="block font-bold text-slate-700 mb-1.5">
                                        Jenis Identitas <span class="text-rose-500">*</span>
                                    </span>
                                    <div class="grid grid-cols-3 gap-2">
                                        @foreach ($opsiIdentitas as $tipe)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="jenis_identitas" value="{{ $tipe }}" class="peer sr-only" @checked($jenisIdentitasVal === $tipe)>
                                                <div class="h-11 px-2 rounded-xl border border-slate-200/90 bg-slate-50/70 flex items-center justify-center text-[12.5px] font-bold text-slate-600 hover:border-rimba-primary/40 peer-checked:bg-rimba-primary peer-checked:border-rimba-primary peer-checked:text-white peer-checked:shadow-soft transition">
                                                    {{ $tipe }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                    <p id="errorIdentitasJs" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Pilih jenis identitas terlebih dahulu.</p>
                                    @error('jenis_identitas') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Nomor Telepon / WhatsApp -->
                                <div class="sm:col-span-2">
                                    <label for="no_tel" class="block font-bold text-slate-700 mb-1.5">
                                        Nomor Telepon / WhatsApp <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                        </svg>
                                        <input type="tel" id="no_tel" name="no_tel"
                                               value="{{ old('no_tel', $owner?->no_tel) }}" required
                                               placeholder="Contoh: 081234567890"
                                               class="w-full h-11 pl-10 pr-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>
                                    @error('no_tel') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ===== SEKSI 02: UPLOAD FOTO & DOKUMEN ===== -->
                        <div id="sec-dokumen" class="space-y-4 scroll-mt-6">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-rimba-soft text-rimba-primary text-[11px] font-extrabold flex items-center justify-center">02</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-rimba-primary">Foto Profil & Dokumen Identitas</h4>
                                <span class="flex-1 h-px bg-slate-100"></span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Dropzone Foto Profil -->
                                <div>
                                    <span class="block font-bold text-slate-700 mb-1.5">
                                        Foto Profil @if(!$fotoProfilUrl)<span class="text-rose-500">*</span>@endif
                                    </span>
                                    <label id="dropzoneProfil"
                                           for="foto_profil"
                                           data-has-existing="{{ $fotoProfilUrl ? '1' : '0' }}"
                                           class="group relative flex flex-col items-center justify-center text-center min-h-[168px] p-4 rounded-2xl border-2 border-dashed border-slate-200 hover:border-rimba-primary/60 bg-slate-50/60 hover:bg-rimba-soft/35 transition cursor-pointer overflow-hidden">
                                        <input type="file" id="foto_profil" name="foto_profil" accept="image/png,image/jpeg,image/webp" class="sr-only">

                                        <!-- Placeholder saat belum ada foto -->
                                        <div id="placeholderProfil" class="{{ $fotoProfilUrl ? 'hidden' : 'flex' }} flex-col items-center gap-2">
                                            <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200/80 text-rimba-primary shadow-soft flex items-center justify-center group-hover:scale-105 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-700">
                                                    <span class="text-rimba-primary underline decoration-rimba-primary/30 underline-offset-2">Pilih file</span> atau tarik ke sini
                                                </p>
                                                <p class="text-[10.5px] text-slate-400 mt-0.5">JPG, PNG, WEBP • Maks. 2 MB</p>
                                            </div>
                                        </div>

                                        <!-- Preview saat sudah ada foto -->
                                        <div id="previewProfilBox" class="{{ $fotoProfilUrl ? 'flex' : 'hidden' }} flex-col items-center gap-2.5 w-full">
                                            <img id="previewProfilDzImg" src="{{ $fotoProfilUrl ?? '' }}" alt="Foto Profil"
                                                 class="w-20 h-20 rounded-full object-cover ring-4 ring-white shadow-md">
                                            <div class="min-w-0 max-w-full">
                                                <p id="previewProfilName" class="text-[11.5px] font-bold text-slate-700 truncate px-2">
                                                    {{ $fotoProfilUrl ? 'Foto profil tersimpan' : '' }}
                                                </p>
                                                <span class="inline-flex items-center gap-1 mt-1 px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-[10px] font-extrabold text-rimba-primary group-hover:bg-rimba-primary group-hover:text-white group-hover:border-rimba-primary transition">
                                                    Ganti Foto
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                    <p id="errorFotoProfilJs" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Foto profil wajib diunggah untuk pengisian pertama.</p>
                                    @error('foto_profil') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <!-- Dropzone Foto Identitas -->
                                <div>
                                    <span class="block font-bold text-slate-700 mb-1.5">
                                        Foto Identitas (KTP/SIM/Paspor) @if(!$fotoIdentitasUrl)<span class="text-rose-500">*</span>@endif
                                    </span>
                                    <label id="dropzoneIdentitas"
                                           for="foto_identitas"
                                           data-has-existing="{{ $fotoIdentitasUrl ? '1' : '0' }}"
                                           class="group relative flex flex-col items-center justify-center text-center min-h-[168px] p-4 rounded-2xl border-2 border-dashed border-slate-200 hover:border-rimba-primary/60 bg-slate-50/60 hover:bg-rimba-soft/35 transition cursor-pointer overflow-hidden">
                                        <input type="file" id="foto_identitas" name="foto_identitas" accept="image/png,image/jpeg,image/webp" class="sr-only">

                                        <!-- Placeholder -->
                                        <div id="placeholderIdentitas" class="{{ $fotoIdentitasUrl ? 'hidden' : 'flex' }} flex-col items-center gap-2">
                                            <div class="w-11 h-11 rounded-2xl bg-white border border-slate-200/80 text-rimba-primary shadow-soft flex items-center justify-center group-hover:scale-105 transition">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs font-bold text-slate-700">
                                                    <span class="text-rimba-primary underline decoration-rimba-primary/30 underline-offset-2">Upload dokumen</span> atau tarik ke sini
                                                </p>
                                                <p class="text-[10.5px] text-slate-400 mt-0.5">JPG, PNG, WEBP • Pastikan tulisan terbaca</p>
                                            </div>
                                        </div>

                                        <!-- Preview -->
                                        <div id="previewIdentitasBox" class="{{ $fotoIdentitasUrl ? 'flex' : 'hidden' }} flex-col items-center gap-2 w-full">
                                            <img id="previewIdentitasImg" src="{{ $fotoIdentitasUrl ?? '' }}" alt="Preview Foto Identitas"
                                                 class="h-24 w-auto max-w-full rounded-xl object-cover ring-2 ring-white shadow-md">
                                            <div class="min-w-0 max-w-full">
                                                <p id="previewIdentitasName" class="text-[11.5px] font-bold text-slate-700 truncate px-2">
                                                    {{ $fotoIdentitasUrl ? 'Dokumen identitas tersimpan' : '' }}
                                                </p>
                                                <span class="inline-flex items-center gap-1 mt-1 px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-[10px] font-extrabold text-rimba-primary group-hover:bg-rimba-primary group-hover:text-white group-hover:border-rimba-primary transition">
                                                    Ganti Dokumen
                                                </span>
                                            </div>
                                        </div>
                                    </label>
                                    <p id="errorFotoIdJs" class="hidden text-[11px] text-rose-600 font-semibold mt-1">Foto identitas wajib diunggah untuk pengisian pertama.</p>
                                    @error('foto_identitas') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- ===== SEKSI 03: ALAMAT & WILAYAH ===== -->
                        <div id="sec-alamat" class="space-y-4 scroll-mt-6">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-rimba-soft text-rimba-primary text-[11px] font-extrabold flex items-center justify-center">03</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-rimba-primary">Alamat & Wilayah Domisili</h4>
                                <span class="flex-1 h-px bg-slate-100"></span>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="alamat" class="block font-bold text-slate-700 mb-1.5">
                                        Alamat Lengkap <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="alamat" name="alamat" rows="2" required
                                              placeholder="Nama jalan, nomor rumah, RT/RW, patokan lokasi"
                                              class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">{{ old('alamat', $owner?->alamat) }}</textarea>
                                    @error('alamat') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="province" class="block font-bold text-slate-700 mb-1.5">Provinsi <span class="text-rose-500">*</span></label>
                                        <input type="text" id="province" name="province"
                                               value="{{ old('province', $owner?->province) }}" required
                                               placeholder="Contoh: Jawa Barat"
                                               class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        @error('province') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="regency" class="block font-bold text-slate-700 mb-1.5">Kota / Kabupaten <span class="text-rose-500">*</span></label>
                                        <input type="text" id="regency" name="regency"
                                               value="{{ old('regency', $owner?->regency) }}" required
                                               placeholder="Contoh: Kab. Bandung Barat"
                                               class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        @error('regency') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="district" class="block font-bold text-slate-700 mb-1.5">Kecamatan <span class="text-rose-500">*</span></label>
                                        <input type="text" id="district" name="district"
                                               value="{{ old('district', $owner?->district) }}" required
                                               placeholder="Contoh: Lembang"
                                               class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        @error('district') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="village" class="block font-bold text-slate-700 mb-1.5">Kelurahan / Desa <span class="text-rose-500">*</span></label>
                                        <input type="text" id="village" name="village"
                                               value="{{ old('village', $owner?->village) }}" required
                                               placeholder="Contoh: Jayagiri"
                                               class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        @error('village') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                    </div>

                                    <div>
                                        <label for="kode_pos" class="block font-bold text-slate-700 mb-1.5">Kode Pos <span class="text-rose-500">*</span></label>
                                        <input type="text" id="kode_pos" name="kode_pos"
                                               inputmode="numeric" maxlength="10"
                                               value="{{ old('kode_pos', $owner?->kode_pos) }}" required
                                               placeholder="Contoh: 40391"
                                               class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 tracking-wide placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        @error('kode_pos') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ===== SEKSI 04: CATATAN ===== -->
                        <div class="space-y-4">
                            <div class="flex items-center gap-2.5">
                                <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-500 text-[11px] font-extrabold flex items-center justify-center">04</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Catatan Tambahan</h4>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-400 text-[10px] font-semibold">Opsional</span>
                                <span class="flex-1 h-px bg-slate-100"></span>
                            </div>

                            <div>
                                <textarea id="catatan" name="catatan" rows="2"
                                          placeholder="Tulis catatan operasional atau keterangan tambahan (boleh dikosongkan)..."
                                          class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">{{ old('catatan', $owner?->catatan) }}</textarea>
                                @error('catatan') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar Bawah Form -->
                    <div class="px-6 sm:px-8 py-4 bg-slate-50/85 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <p class="flex items-center gap-2 text-[11.5px] text-slate-500 font-medium">
                            <svg class="w-4 h-4 text-rimba-primary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <span>Data yang disimpan akan langsung disinkronkan ke akun pengelola.</span>
                        </p>

                        <div class="flex items-center justify-end gap-2.5 shrink-0">
                            <button type="reset"
                                    class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 text-xs font-extrabold transition cursor-pointer">
                                Reset
                            </button>
                            <button type="submit"
                                    class="h-11 px-6 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-glow transition flex items-center gap-2 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h8l4 4v12a2 2 0 01-2 2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v5h6V3M9 21v-6h6v6" />
                                </svg>
                                <span>Simpan Profil</span>
                            </button>
                        </div>
                    </div>
                </form>

                <!-- ================= KARTU 2: KEAMANAN & KATA SANDI ================= -->
                <section id="sec-keamanan" class="scroll-mt-6 bg-white rounded-[28px] border border-slate-200/75 shadow-card overflow-hidden">
                    <div class="px-6 sm:px-8 py-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Keamanan & Kata Sandi</h3>
                                <p class="text-[11px] text-slate-500 mt-0.5">Perbarui sandi secara berkala untuk melindungi akses portal owner.</p>
                            </div>
                        </div>

                        <span class="text-[11px] text-slate-400 font-semibold">
                            Update: {{ $user?->updated_at ? \Carbon\Carbon::parse($user->updated_at)->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>

                    <form id="formUbahSandi"
                          method="POST"
                          action="{{ Route::has('owner.password.update') ? route('owner.password.update') : '#' }}"
                          onsubmit="event.preventDefault(); bukaModalSandi();"
                          class="p-6 sm:p-8 text-xs">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                            <!-- Kata Sandi Saat Ini -->
                            <div class="sm:col-span-5">
                                <label for="sandiLama" class="block font-bold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                                <div class="relative">
                                    <input type="password" id="sandiLama" name="current_password" required
                                           placeholder="Masukkan kata sandi lama"
                                           class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    <button type="button" data-toggle-pw="sandiLama" aria-label="Tampilkan sandi"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rimba-primary transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                </div>
                                @error('current_password') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Kata Sandi Baru -->
                            <div class="sm:col-span-4">
                                <label for="sandiBaru" class="block font-bold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                                <div class="relative">
                                    <input type="password" id="sandiBaru" name="password" required minlength="8"
                                           placeholder="Minimal 8 karakter"
                                           class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/70 border border-slate-200/90 text-[13px] font-semibold text-slate-800 placeholder-slate-400 hover:border-slate-300 focus:bg-white focus:outline-none focus:ring-[3px] focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    <button type="button" data-toggle-pw="sandiBaru" aria-label="Tampilkan sandi baru"
                                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-rimba-primary transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                </div>
                                <p id="pwHint" class="text-[10.5px] text-slate-400 mt-1.5 font-medium">Gunakan minimal 8 karakter.</p>
                                @error('password') <p class="text-[11px] text-rose-600 font-semibold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Submit -->
                            <div class="sm:col-span-3 sm:pt-6">
                                <button type="submit"
                                        class="w-full h-11 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-soft transition cursor-pointer">
                                    Perbarui Sandi
                                </button>
                            </div>
                        </div>
                    </form>
                </section>

            </div>
        </div>
    </div>

    <!-- ================= MODAL 1: KONFIRMASI SIMPAN PROFIL ================= -->
    <div id="modalSimpanProfil" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[3px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-2.5 bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light w-full"></div>

            <button type="button" onclick="tutupModalSimpanProfil()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs font-bold transition cursor-pointer absolute top-6 right-5">
                ✕
            </button>

            <div class="px-7 sm:px-8 pt-9 pb-7 text-center">
                <div class="w-16 h-16 rounded-2xl bg-rimba-soft/75 flex items-center justify-center mx-auto rotate-3">
                    <div class="w-12 h-12 rounded-xl bg-rimba-primary text-white flex items-center justify-center shadow-sm -rotate-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h8l4 4v12a2 2 0 01-2 2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v5h6V3M9 21v-6h6v6" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Simpan Perubahan Profil?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1">Periksa kembali ringkasan identitas yang akan disimpan:</p>

                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/80 px-4 py-3.5 text-left text-xs space-y-2">
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Nama Lengkap</span>
                        <span id="ringkasanNama" class="font-extrabold text-slate-800 text-right truncate">-</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Email</span>
                        <span id="ringkasanEmail" class="font-bold text-slate-700 text-right truncate">-</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">No. Telepon</span>
                        <span id="ringkasanNoTel" class="font-bold text-slate-700 text-right truncate">-</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Identitas</span>
                        <span id="ringkasanIdentitas" class="font-bold text-slate-700 text-right truncate">-</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-slate-400">Wilayah</span>
                        <span id="ringkasanWilayah" class="font-bold text-slate-700 text-right truncate">-</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-6">
                    <button type="button" onclick="tutupModalSimpanProfil()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Periksa Lagi
                    </button>
                    <button type="button" onclick="konfirmasiSimpanProfil()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-glow transition cursor-pointer">
                        Ya, Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 2: KONFIRMASI PERBARUI SANDI ================= -->
    <div id="modalPerbaruiSandi" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[3px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[420px] overflow-hidden relative">
            <div class="h-2.5 bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light w-full"></div>

            <button type="button" onclick="tutupModalSandi()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs font-bold transition cursor-pointer absolute top-6 right-5">
                ✕
            </button>

            <div class="px-8 pt-9 pb-7 text-center">
                <div class="w-16 h-16 rounded-2xl bg-rimba-soft/75 flex items-center justify-center mx-auto">
                    <div class="w-12 h-12 rounded-xl bg-rimba-primary text-white flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Perbarui Kata Sandi?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">Kata sandi login akun pengelola akan diganti dengan sandi baru.</p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalSandi()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" onclick="konfirmasiPerbaruiSandi()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-glow transition cursor-pointer">
                        Ya, Perbarui
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 3: KONFIRMASI KELUAR ================= -->
    <div id="modalKeluarAkun" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[3px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[420px] overflow-hidden relative">
            <div class="h-2.5 bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light w-full"></div>

            <button type="button" onclick="tutupModalLogout()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-slate-50 border border-slate-200 hover:bg-slate-100 text-slate-500 hover:text-slate-800 flex items-center justify-center text-xs font-bold transition cursor-pointer absolute top-6 right-5">
                ✕
            </button>

            <div class="px-8 pt-9 pb-7 text-center">
                <div class="w-16 h-16 rounded-2xl bg-orange-50 flex items-center justify-center mx-auto">
                    <div class="w-12 h-12 rounded-xl bg-rimba-coral text-white flex items-center justify-center shadow-glow">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Keluar dari Akun?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1">Sesi Anda di portal pengelola RimbaRent akan diakhiri:</p>

                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/75 px-4 py-3 flex items-center gap-3 text-left">
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0 overflow-hidden">
                        @if ($fotoProfilUrl)
                            <img src="{{ $fotoProfilUrl }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ $initials }}
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-extrabold text-slate-900 truncate">{{ $displayNama }}</p>
                        <p class="text-[11px] text-slate-400 font-medium truncate">{{ $displayEmail }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 mt-6">
                    <button type="button" onclick="tutupModalLogout()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-rimba-creamDark text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>
                    <form action="{{ Route::has('logout') ? route('logout') : url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-glow transition cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const formProfilOwner   = document.getElementById('formProfilOwner');
        const formUbahSandi     = document.getElementById('formUbahSandi');
        const modalSimpanProfil = document.getElementById('modalSimpanProfil');
        const modalSandi        = document.getElementById('modalPerbaruiSandi');
        const modalLogout       = document.getElementById('modalKeluarAkun');

        const formatBytes = (bytes) => {
            if (!bytes) return '';
            if (bytes < 1024) return `${bytes} B`;
            if (bytes < 1048576) return `${Math.round(bytes / 1024)} KB`;
            return `${(bytes / 1048576).toFixed(1)} MB`;
        };

        // Helper Dropzone (klik + drag & drop + preview)
        const setupDropzone = ({ inputId, zoneId, placeholderId, previewBoxId, imgId, nameId, errorId, extraPreview }) => {
            const input       = document.getElementById(inputId);
            const zone        = document.getElementById(zoneId);
            const placeholder = document.getElementById(placeholderId);
            const previewBox  = document.getElementById(previewBoxId);
            const img         = document.getElementById(imgId);
            const nameEl      = document.getElementById(nameId);
            const errorEl     = document.getElementById(errorId);

            const applyFile = (file) => {
                if (!file || !file.type.startsWith('image/')) return;
                const url = URL.createObjectURL(file);
                img.src = url;
                placeholder.classList.add('hidden');
                placeholder.classList.remove('flex');
                previewBox.classList.remove('hidden');
                previewBox.classList.add('flex');
                if (nameEl) nameEl.textContent = `${file.name} (${formatBytes(file.size)})`;
                zone.classList.remove('border-rose-400', 'bg-rose-50/40');
                errorEl?.classList.add('hidden');
                if (typeof extraPreview === 'function') extraPreview(url);
            };

            input?.addEventListener('change', (e) => applyFile(e.target.files?.[0]));

            ['dragenter', 'dragover'].forEach((evt) => {
                zone?.addEventListener(evt, (e) => {
                    e.preventDefault();
                    zone.classList.add('border-rimba-primary', 'bg-rimba-soft/60');
                });
            });

            ['dragleave', 'drop'].forEach((evt) => {
                zone?.addEventListener(evt, (e) => {
                    e.preventDefault();
                    zone.classList.remove('border-rimba-primary', 'bg-rimba-soft/60');
                });
            });

            zone?.addEventListener('drop', (e) => {
                const file = e.dataTransfer?.files?.[0];
                if (!file || !input) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                applyFile(file);
            });
        };

        setupDropzone({
            inputId: 'foto_profil',
            zoneId: 'dropzoneProfil',
            placeholderId: 'placeholderProfil',
            previewBoxId: 'previewProfilBox',
            imgId: 'previewProfilDzImg',
            nameId: 'previewProfilName',
            errorId: 'errorFotoProfilJs',
            extraPreview: (url) => {
                const avatarImg = document.getElementById('previewAvatarImg');
                const avatarInit = document.getElementById('previewAvatarInitials');
                if (avatarImg) {
                    avatarImg.src = url;
                    avatarImg.classList.remove('hidden');
                }
                avatarInit?.classList.add('hidden');
            },
        });

        setupDropzone({
            inputId: 'foto_identitas',
            zoneId: 'dropzoneIdentitas',
            placeholderId: 'placeholderIdentitas',
            previewBoxId: 'previewIdentitasBox',
            imgId: 'previewIdentitasImg',
            nameId: 'previewIdentitasName',
            errorId: 'errorFotoIdJs',
        });

        // Sembunyikan error radio saat user sudah memilih opsi
        document.querySelectorAll('input[name="jenis_kelamin"]').forEach((el) => {
            el.addEventListener('change', () => document.getElementById('errorGenderJs')?.classList.add('hidden'));
        });
        document.querySelectorAll('input[name="jenis_identitas"]').forEach((el) => {
            el.addEventListener('change', () => document.getElementById('errorIdentitasJs')?.classList.add('hidden'));
        });

        // Toggle tampilkan/sembunyikan password
        document.querySelectorAll('[data-toggle-pw]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = document.getElementById(btn.dataset.togglePw);
                if (!target) return;
                target.type = target.type === 'password' ? 'text' : 'password';
                btn.classList.toggle('text-rimba-primary', target.type === 'text');
            });
        });

        // Hint panjang sandi baru
        const sandiBaru = document.getElementById('sandiBaru');
        const pwHint    = document.getElementById('pwHint');
        sandiBaru?.addEventListener('input', () => {
            const len = sandiBaru.value.length;
            if (len === 0) {
                pwHint.textContent = 'Gunakan minimal 8 karakter.';
                pwHint.className = 'text-[10.5px] text-slate-400 mt-1.5 font-medium';
            } else if (len < 8) {
                pwHint.textContent = `Kurang ${8 - len} karakter lagi.`;
                pwHint.className = 'text-[10.5px] text-amber-600 mt-1.5 font-semibold';
            } else {
                pwHint.textContent = 'Panjang kata sandi memenuhi syarat.';
                pwHint.className = 'text-[10.5px] text-emerald-700 mt-1.5 font-semibold';
            }
        });

        // Validasi radio & dropzone wajib sebelum membuka modal simpan
        function bukaModalSimpanProfil() {
            const genderChecked = document.querySelector('input[name="jenis_kelamin"]:checked');
            const idChecked     = document.querySelector('input[name="jenis_identitas"]:checked');
            const dzProfil      = document.getElementById('dropzoneProfil');
            const dzId          = document.getElementById('dropzoneIdentitas');
            const inProfil      = document.getElementById('foto_profil');
            const inId          = document.getElementById('foto_identitas');

            const errGender = document.getElementById('errorGenderJs');
            const errIdType = document.getElementById('errorIdentitasJs');
            const errProfil = document.getElementById('errorFotoProfilJs');
            const errId     = document.getElementById('errorFotoIdJs');

            let firstInvalid = null;

            if (!genderChecked) {
                errGender?.classList.remove('hidden');
                firstInvalid = firstInvalid || document.getElementById('groupJenisKelamin');
            }
            if (!idChecked) {
                errIdType?.classList.remove('hidden');
                firstInvalid = firstInvalid || document.getElementById('groupJenisIdentitas');
            }
            if (dzProfil.dataset.hasExisting === '0' && !inProfil.files?.length) {
                dzProfil.classList.add('border-rose-400', 'bg-rose-50/40');
                errProfil?.classList.remove('hidden');
                firstInvalid = firstInvalid || dzProfil;
            }
            if (dzId.dataset.hasExisting === '0' && !inId.files?.length) {
                dzId.classList.add('border-rose-400', 'bg-rose-50/40');
                errId?.classList.remove('hidden');
                firstInvalid = firstInvalid || dzId;
            }

            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            const nama    = document.getElementById('nama_lengkap').value || '-';
            const email   = document.getElementById('email').value || '-';
            const noTel   = document.getElementById('no_tel').value || '-';
            const idVal   = idChecked.value || '-';
            const regency = document.getElementById('regency').value.trim();
            const prov    = document.getElementById('province').value.trim();
            const wilayah = [regency, prov].filter(Boolean).join(', ') || '-';

            document.getElementById('ringkasanNama').textContent      = nama;
            document.getElementById('ringkasanEmail').textContent     = email;
            document.getElementById('ringkasanNoTel').textContent     = noTel;
            document.getElementById('ringkasanIdentitas').textContent = idVal;
            document.getElementById('ringkasanWilayah').textContent   = wilayah;

            modalSimpanProfil.classList.remove('hidden');
            modalSimpanProfil.classList.add('flex');
        }

        function tutupModalSimpanProfil() {
            modalSimpanProfil.classList.add('hidden');
            modalSimpanProfil.classList.remove('flex');
        }

        function konfirmasiSimpanProfil() {
            tutupModalSimpanProfil();
            formProfilOwner.submit();
        }

        function bukaModalSandi() {
            modalSandi.classList.remove('hidden');
            modalSandi.classList.add('flex');
        }

        function tutupModalSandi() {
            modalSandi.classList.add('hidden');
            modalSandi.classList.remove('flex');
        }

        function konfirmasiPerbaruiSandi() {
            tutupModalSandi();
            formUbahSandi.submit();
        }

        function bukaModalLogout() {
            modalLogout.classList.remove('hidden');
            modalLogout.classList.add('flex');
        }

        function tutupModalLogout() {
            modalLogout.classList.add('hidden');
            modalLogout.classList.remove('flex');
        }

        window.addEventListener('click', (e) => {
            if (e.target === modalSimpanProfil) tutupModalSimpanProfil();
            if (e.target === modalSandi) tutupModalSandi();
            if (e.target === modalLogout) tutupModalLogout();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                tutupModalSimpanProfil();
                tutupModalSandi();
                tutupModalLogout();
            }
        });

        // Preview, hapus & reset background banner manual
        const inputBanner    = document.getElementById('foto_background');
        const hiddenHapusBg  = document.getElementById('hapus_background');
        const imgBanner      = document.getElementById('previewBannerImg');
        const overlayBanner  = document.getElementById('bannerOverlay');
        const btnHapusBanner = document.getElementById('btnHapusBanner');
        const bannerNotice   = document.getElementById('bannerNotice');
        let activeBannerBlob = null;

        const tampilkanPesanBanner = (teks, isError = false) => {
            if (!bannerNotice) return;
            bannerNotice.textContent = teks;
            bannerNotice.className = isError
                ? 'mt-2 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-[10.5px] font-bold text-rose-700 pointer-events-auto'
                : 'mt-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-[10.5px] font-bold text-amber-700 pointer-events-auto';
        };

        inputBanner?.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;

            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
                inputBanner.value = '';
                tampilkanPesanBanner('Format harus JPG, PNG, atau WEBP.', true);
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                inputBanner.value = '';
                tampilkanPesanBanner('Ukuran banner maksimal 2 MB.', true);
                return;
            }

            if (activeBannerBlob) URL.revokeObjectURL(activeBannerBlob);
            activeBannerBlob = URL.createObjectURL(file);

            hiddenHapusBg.value = '0';
            imgBanner.src = activeBannerBlob;
            imgBanner.classList.remove('hidden');
            overlayBanner?.classList.remove('hidden');
            btnHapusBanner?.classList.remove('hidden');
            btnHapusBanner?.classList.add('flex');
            tampilkanPesanBanner('Pratinjau latar baru — klik Simpan Profil untuk menyimpan.');
        });

        function hapusBackgroundBanner() {
            if (activeBannerBlob) {
                URL.revokeObjectURL(activeBannerBlob);
                activeBannerBlob = null;
            }
            if (inputBanner) inputBanner.value = '';
            hiddenHapusBg.value = '1';
            imgBanner.removeAttribute('src');
            imgBanner.classList.add('hidden');
            overlayBanner?.classList.add('hidden');
            btnHapusBanner?.classList.add('hidden');
            btnHapusBanner?.classList.remove('flex');
            tampilkanPesanBanner('Latar dikembalikan ke default — klik Simpan Profil untuk menyimpan.');
        }

        formProfilOwner?.addEventListener('reset', () => {
            if (activeBannerBlob) {
                URL.revokeObjectURL(activeBannerBlob);
                activeBannerBlob = null;
            }
            const initialSrc = imgBanner?.dataset.initialSrc || '';
            if (inputBanner) inputBanner.value = '';
            if (hiddenHapusBg) hiddenHapusBg.value = '0';
            if (bannerNotice) bannerNotice.classList.add('hidden');

            if (initialSrc) {
                imgBanner.src = initialSrc;
                imgBanner.classList.remove('hidden');
                overlayBanner?.classList.remove('hidden');
                btnHapusBanner?.classList.remove('hidden');
                btnHapusBanner?.classList.add('flex');
            } else {
                imgBanner.removeAttribute('src');
                imgBanner.classList.add('hidden');
                overlayBanner?.classList.add('hidden');
                btnHapusBanner?.classList.add('hidden');
                btnHapusBanner?.classList.remove('flex');
            }
        });
    </script>

</body>
</html>
