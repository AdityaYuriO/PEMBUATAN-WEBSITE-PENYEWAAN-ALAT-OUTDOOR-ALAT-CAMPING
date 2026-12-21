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
        $statusMap = [
            'non-aktif' => [
                'label' => 'Menunggu Verifikasi',
                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                'dot'   => 'bg-amber-500',
            ],
            'aktif' => [
                'label' => 'Aktif',
                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                'dot'   => 'bg-emerald-500',
            ],
            'banned' => [
                'label' => 'Diblokir',
                'class' => 'bg-rose-50 text-rose-800 border-rose-200',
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
        $jumlahDokumen = collect($dokumenList)->whereNotNull('path')->count();
    @endphp

    <!-- SIDEBAR -->
    @include('layouts.superadmin-sidebar')

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs min-w-0">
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

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-full bg-rimba-primary text-white font-bold text-[11px] flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-semibold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[11px] text-stone-400">Administrator</p>
                </div>
            </div>
        </header>

        <!-- Workspace -->
        <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Alert Flash -->
            @if (session('success'))
                <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Page Header (Langsung di Kanvas) -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-stone-200">
                <div class="flex items-center gap-4 min-w-0">
                    @if ($rental->logo)
                        <button type="button"
                            class="js-lightbox shrink-0 w-14 h-14 rounded-xl bg-white border border-stone-200 p-1 overflow-hidden shadow-sm hover:border-stone-300 transition cursor-pointer"
                            data-src="{{ asset('storage/' . $rental->logo) }}"
                            data-title="Logo Usaha — {{ $rental->nama_usaha }}">
                            <img src="{{ asset('storage/' . $rental->logo) }}" alt="Logo {{ $rental->nama_usaha }}" class="w-full h-full object-contain rounded-lg">
                        </button>
                    @else
                        <div class="shrink-0 w-14 h-14 rounded-xl bg-rimba-soft text-rimba-primary border border-emerald-200/70 font-bold text-lg flex items-center justify-center">
                            {{ strtoupper(substr($rental->nama_usaha ?? 'MR', 0, 2)) }}
                        </div>
                    @endif

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight truncate">
                                {{ $rental->nama_usaha ?? '-' }}
                            </h1>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusInfo['class'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusInfo['dot'] }}"></span>
                                {{ $statusInfo['label'] }}
                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1.5 text-xs text-stone-500">
                            <span class="inline-flex items-center gap-1.5 tabular">
                                <span class="font-medium text-stone-700">{{ $rental->kode_rental ?? '-' }}</span>
                                @if ($rental->kode_rental)
                                    <button type="button"
                                        class="js-copy text-stone-400 hover:text-stone-700 transition cursor-pointer"
                                        data-copy="{{ $rental->kode_rental }}"
                                        title="Salin kode rental">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="9" y="9" width="13" height="13" rx="2"/>
                                            <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                        </svg>
                                    </button>
                                @endif
                            </span>
                            <span class="text-stone-300">•</span>
                            <span class="tabular">Terdaftar {{ $tanggalDaftar }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center gap-2.5 shrink-0">
                    @if ($rental->status !== 'banned')
                        <button type="button"
                            class="js-open-action h-9 px-4 rounded-lg bg-white border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-semibold transition cursor-pointer"
                            data-url="{{ route('superAdmin.blokirMitra', $rental->id) }}"
                            data-title="Blokir mitra ini?"
                            data-desc="Akun {{ $rental->nama_usaha }} akan diubah menjadi diblokir dan pemilik tidak dapat masuk ke dashboard mitra."
                            data-btn="Ya, Blokir Mitra"
                            data-variant="danger">
                            Blokir
                        </button>
                    @endif

                    @if ($rental->status !== 'aktif')
                        <button type="button"
                            class="js-open-action h-9 px-4 rounded-lg bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-semibold shadow-sm transition cursor-pointer"
                            data-url="{{ route('superAdmin.accMitra', $rental->id) }}"
                            data-title="Setujui pengajuan mitra?"
                            data-desc="Status {{ $rental->nama_usaha }} akan diaktifkan sehingga pemilik langsung dapat masuk ke dashboard mitra."
                            data-btn="Ya, Setujui & Aktifkan"
                            data-variant="primary">
                            Setujui Mitra
                        </button>
                    @endif
                </div>
            </div>

            <!-- Grid Utama 8 : 4 -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KOLOM KIRI (Utama: Dokumen + Profil Usaha) -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- Dokumen Verifikasi -->
                    <section class="bg-white rounded-xl border border-stone-200/90 shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100 flex items-center justify-between">
                            <h2 class="text-sm font-bold text-stone-900">Dokumen Verifikasi</h2>
                            <span class="text-xs font-medium text-stone-400 tabular">{{ $jumlahDokumen }}/{{ count($dokumenList) }} berkas</span>
                        </div>

                        <div class="p-5 grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @foreach ($dokumenList as $dok)
                                <div class="flex flex-col gap-2">
                                    @if ($dok['path'])
                                        <button type="button"
                                            class="js-lightbox group relative block w-full aspect-[16/10] rounded-lg bg-stone-50 border border-stone-200 overflow-hidden cursor-pointer focus:outline-none focus:ring-2 focus:ring-rimba-primary"
                                            data-src="{{ asset('storage/' . $dok['path']) }}"
                                            data-title="{{ $dok['label'] }} — {{ $rental->nama_usaha }}">
                                            <img src="{{ asset('storage/' . $dok['path']) }}"
                                                 alt="{{ $dok['alt'] }}"
                                                 class="w-full h-full object-contain p-1">
                                            <span class="absolute inset-0 bg-stone-900/0 group-hover:bg-stone-900/35 flex items-center justify-center transition">
                                                <span class="opacity-0 group-hover:opacity-100 w-8 h-8 rounded-full bg-white text-stone-800 shadow flex items-center justify-center transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"/>
                                                    </svg>
                                                </span>
                                            </span>
                                        </button>
                                        <div class="flex items-center justify-between gap-2 px-0.5">
                                            <span class="text-xs font-medium text-stone-700 truncate">{{ $dok['label'] }}</span>
                                            <a href="{{ asset('storage/' . $dok['path']) }}" target="_blank" rel="noopener"
                                               class="text-[11px] font-semibold text-rimba-primary hover:underline whitespace-nowrap">
                                                Buka
                                            </a>
                                        </div>
                                    @else
                                        <div class="w-full aspect-[16/10] rounded-lg bg-stone-50 border border-dashed border-stone-300 flex items-center justify-center text-xs text-stone-400">
                                            Tidak diunggah
                                        </div>
                                        <span class="text-xs font-medium text-stone-400 px-0.5">{{ $dok['label'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- Profil Usaha & Lokasi -->
                    <section class="bg-white rounded-xl border border-stone-200/90 shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100">
                            <h2 class="text-sm font-bold text-stone-900">Profil Usaha</h2>
                        </div>

                        <dl class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 text-sm">
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Nama Usaha</dt>
                                <dd class="mt-1 font-semibold text-stone-900">{{ $rental->nama_usaha ?? '-' }}</dd>
                            </div>

                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Email Usaha</dt>
                                <dd class="mt-1 font-medium text-stone-800 break-all">
                                    @if ($rental->email)
                                        <a href="mailto:{{ $rental->email }}" class="hover:text-rimba-primary hover:underline transition">
                                            {{ $rental->email }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </dd>
                            </div>

                            <div class="sm:col-span-2 pt-4 border-t border-stone-100">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Alamat</dt>
                                <dd class="mt-1 font-medium text-stone-800 leading-relaxed">{{ $rental->alamat ?? '-' }}</dd>
                            </div>

                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Wilayah Administratif</dt>
                                <dd class="mt-1 font-medium text-stone-800 leading-relaxed">{{ $wilayah }}</dd>
                            </div>

                            <div class="sm:col-span-2 pt-4 border-t border-stone-100 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Koordinat Lokasi</dt>
                                    <dd class="mt-1 font-medium text-stone-800 tabular">
                                        {{ $rental->lintang ?? '-' }}, {{ $rental->bujur ?? '-' }}
                                    </dd>
                                </div>

                                @if ($isValidCoords)
                                    <a href="https://www.google.com/maps?q={{ $rental->lintang }},{{ $rental->bujur }}"
                                       target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-stone-200 bg-stone-50 hover:bg-stone-100 text-xs font-semibold text-stone-700 transition">
                                        <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                            <circle cx="12" cy="11" r="3"/>
                                        </svg>
                                        Lihat di Peta
                                    </a>
                                @endif
                            </div>
                        </dl>
                    </section>

                </div>

                <!-- KOLOM KANAN (Pemilik + Rekening) -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Data Pemilik -->
                    <section class="bg-white rounded-xl border border-stone-200/90 shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100">
                            <h2 class="text-sm font-bold text-stone-900">Pemilik Usaha</h2>
                        </div>

                        <div class="p-5">
                            <div class="flex items-center gap-3 pb-4 border-b border-stone-100">
                                @if ($rental->owner?->foto_profil)
                                    <button type="button"
                                        class="js-lightbox shrink-0 w-11 h-11 rounded-full overflow-hidden border border-stone-200 bg-stone-50 cursor-pointer"
                                        data-src="{{ asset('storage/' . $rental->owner->foto_profil) }}"
                                        data-title="Foto Diri — {{ $rental->owner->nama_lengkap }}">
                                        <img src="{{ asset('storage/' . $rental->owner->foto_profil) }}" alt="Foto Profil" class="w-full h-full object-cover">
                                    </button>
                                @else
                                    <div class="shrink-0 w-11 h-11 rounded-full bg-stone-100 text-stone-600 font-bold text-xs flex items-center justify-center border border-stone-200">
                                        {{ strtoupper(substr($rental->owner?->nama_lengkap ?? 'OW', 0, 2)) }}
                                    </div>
                                @endif

                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-stone-900 truncate">{{ $rental->owner?->nama_lengkap ?? '-' }}</p>
                                    <p class="text-xs text-stone-500">{{ $jenisKelamin }}</p>
                                </div>
                            </div>

                            <dl class="pt-4 space-y-3.5 text-sm">
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Email</dt>
                                    <dd class="mt-0.5 font-medium text-stone-800 break-all">
                                        @if ($rental->owner?->email)
                                            <a href="mailto:{{ $rental->owner->email }}" class="hover:text-rimba-primary hover:underline">
                                                {{ $rental->owner->email }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">No. Telepon</dt>
                                    <dd class="mt-0.5 font-medium text-stone-800 tabular">
                                        @if ($rental->owner?->no_tel)
                                            <a href="tel:{{ $rental->owner->no_tel }}" class="hover:text-rimba-primary hover:underline">
                                                {{ $rental->owner->no_tel }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Tempat, Tanggal Lahir</dt>
                                    <dd class="mt-0.5 font-medium text-stone-800">{{ $ttl }}</dd>
                                </div>

                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Alamat Domisili</dt>
                                    <dd class="mt-0.5 font-medium text-stone-800 leading-relaxed">
                                        {{ $rental->owner?->alamat ?? '-' }}
                                        @if ($rental->owner?->kode_pos)
                                            <span class="text-stone-500 tabular">({{ $rental->owner->kode_pos }})</span>
                                        @endif
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </section>

                    <!-- Rekening Pencairan -->
                    <section class="bg-white rounded-xl border border-stone-200/90 shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 border-b border-stone-100">
                            <h2 class="text-sm font-bold text-stone-900">Rekening Pencairan</h2>
                        </div>

                        <div class="p-5">
                            <div class="rounded-lg bg-stone-50 border border-stone-200/80 p-4 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-stone-500">
                                        {{ $rental->nama_bank ?? '-' }}
                                    </span>
                                    @if ($rental->nomor_rekening)
                                        <button type="button"
                                            class="js-copy inline-flex items-center gap-1 px-2 py-0.5 rounded text-[11px] font-semibold text-rimba-primary hover:bg-rimba-soft transition cursor-pointer"
                                            data-copy="{{ $rental->nomor_rekening }}"
                                            data-feedback="Tersalin">
                                            Salin
                                        </button>
                                    @endif
                                </div>

                                <p class="text-lg font-bold text-stone-900 tracking-wide tabular">
                                    {{ $rental->nomor_rekening ?? '-' }}
                                </p>

                                <p class="text-xs text-stone-500 pt-2 border-t border-stone-200/70">
                                    a.n. <span class="font-semibold text-stone-800">{{ $rental->pemilik_akun_bank ?? '-' }}</span>
                                </p>
                            </div>
                        </div>
                    </section>

                </div>

            </div>
        </main>
    </div>

    <!-- MODAL KONFIRMASI AKSI -->
    <div id="modal-aksi" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-xl border border-stone-200 shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="space-y-1.5">
                <h3 id="modal-aksi-title" class="text-base font-bold text-stone-900">Konfirmasi</h3>
                <p id="modal-aksi-desc" class="text-xs text-stone-500 leading-relaxed"></p>
            </div>

            <form id="modal-aksi-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2">
                @csrf
                <button type="button" id="modal-aksi-cancel" class="h-9 px-4 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-700 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="modal-aksi-submit" class="h-9 px-4 rounded-lg text-xs font-semibold text-white transition cursor-pointer">
                    Lanjutkan
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL LIGHTBOX DOKUMEN -->
    <div id="modal-lightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/80 backdrop-blur-[2px] p-4">
        <div class="w-full max-w-4xl flex flex-col gap-3">
            <div class="flex items-center justify-between gap-4 text-white">
                <p id="lightbox-title" class="text-sm font-semibold truncate"></p>
                <div class="flex items-center gap-3 shrink-0">
                    <a id="lightbox-link" href="#" target="_blank" rel="noopener" class="text-xs font-medium text-stone-300 hover:text-white underline">
                        Tab baru
                    </a>
                    <button type="button" id="lightbox-close" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 flex items-center justify-center transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="bg-stone-900 rounded-xl p-2 flex items-center justify-center max-h-[82vh]">
                <img id="lightbox-img" src="" alt="" class="max-h-[78vh] w-auto object-contain rounded-lg">
            </div>
        </div>
    </div>

    <script>
        // Copy to clipboard
        document.querySelectorAll('.js-copy').forEach((btn) => {
            btn.addEventListener('click', () => {
                const value = btn.dataset.copy;
                const doneText = btn.dataset.feedback;
                const original = btn.innerHTML;

                const finish = () => {
                    if (doneText) {
                        btn.textContent = doneText;
                        setTimeout(() => { btn.innerHTML = original; }, 1400);
                    } else {
                        btn.classList.add('text-emerald-600');
                        setTimeout(() => { btn.classList.remove('text-emerald-600'); }, 1200);
                    }
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(value).then(finish);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = value;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    finish();
                }
            });
        });

        // Modal Konfirmasi ACC / Blokir
        const modalAksi = document.getElementById('modal-aksi');
        const formAksi = document.getElementById('modal-aksi-form');
        const titleAksi = document.getElementById('modal-aksi-title');
        const descAksi = document.getElementById('modal-aksi-desc');
        const submitAksi = document.getElementById('modal-aksi-submit');

        const closeModalAksi = () => {
            modalAksi.classList.add('hidden');
            modalAksi.classList.remove('flex');
        };

        document.querySelectorAll('.js-open-action').forEach((btn) => {
            btn.addEventListener('click', () => {
                formAksi.action = btn.dataset.url;
                titleAksi.textContent = btn.dataset.title;
                descAksi.textContent = btn.dataset.desc;
                submitAksi.textContent = btn.dataset.btn;

                submitAksi.className = 'h-9 px-4 rounded-lg text-xs font-semibold text-white transition cursor-pointer ' + (
                    btn.dataset.variant === 'danger'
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
