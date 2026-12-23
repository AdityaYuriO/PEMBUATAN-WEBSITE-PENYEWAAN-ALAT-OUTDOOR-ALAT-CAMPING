@extends('layouts.owner')

@section('title', 'Pengaturan Toko')
@section('header-title', 'Pengaturan Toko & Basecamp')

@php
    $logoUrl = null;
    if (!empty($rental->logo)) {
        $logoUrl = \Illuminate\Support\Str::startsWith($rental->logo, ['http://', 'https://'])
            ? $rental->logo
            : asset('storage/' . ltrim($rental->logo, '/'));
    }

    $jamBukaVal  = $rental->jam_buka ? substr((string) $rental->jam_buka, 0, 5) : '';
    $jamTutupVal = $rental->jam_tutup ? substr((string) $rental->jam_tutup, 0, 5) : '';

    $statusMeta = match ($rental->status) {
        'aktif'   => ['bg-emerald-400/20 text-emerald-100 border-emerald-300/30', 'bg-emerald-400', 'Terverifikasi Aktif'],
        'pending' => ['bg-amber-400/20 text-amber-100 border-amber-300/30', 'bg-amber-400', 'Menunggu Verifikasi'],
        'banned'  => ['bg-rose-500/25 text-rose-100 border-rose-300/30', 'bg-rose-400', 'Dibekukan (Banned)'],
        default   => ['bg-white/10 text-slate-200 border-white/20', 'bg-slate-300', 'Non-Aktif'],
    };

    // Tentukan tab aktif otomatis (jika ada error validasi atau flash session)
    $activeTab = session('active_tab', 'identitas');
    if ($errors->hasAny(['alamat', 'province', 'regency', 'district', 'village', 'lintang', 'bujur'])) {
        $activeTab = 'lokasi';
    } elseif ($errors->hasAny(['syarat_jaminan', 'toleransi_terlambat_jam', 'aturan_toko'])) {
        $activeTab = 'aturan';
    } elseif ($errors->hasAny(['nama_bank', 'nomor_rekening', 'pemilik_akun_bank', 'password_konfirmasi'])) {
        $activeTab = 'rekening';
    }

    $daftarBank = ['BCA', 'BRI', 'BNI', 'Mandiri', 'BSI', 'CIMB Niaga', 'Bank Danamon', 'Permata Bank', 'SeaBank', 'Bank Jago', 'BJB', 'Lainnya'];
@endphp

@section('content')

    <!-- ================= FLASH MESSAGE & VALIDASI ================= -->
    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-xs font-semibold text-emerald-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="opacity-60 hover:opacity-100 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-xs text-rose-800 space-y-1">
            <p class="font-extrabold">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ================= KARTU RINGKASAN TOKO (READ-ONLY) ================= -->
    <section class="relative overflow-hidden rounded-3xl bg-rimba-primary text-white p-6 sm:p-7 shadow-sm">
        <div class="pointer-events-none absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-16 h-16 rounded-2xl bg-white/10 border border-white/15 overflow-hidden shrink-0 flex items-center justify-center">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $rental->nama_usaha }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-xl font-extrabold text-white">{{ strtoupper(substr($rental->nama_usaha ?? 'R', 0, 2)) }}</span>
                    @endif
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-emerald-100 text-[10px] font-mono font-bold">
                            {{ $rental->kode_rental }}
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full border text-[10px] font-bold {{ $statusMeta[0] }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $statusMeta[1] }}"></span>
                            {{ $statusMeta[2] }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold {{ $rental->is_buka ? 'bg-emerald-500/25 text-emerald-100' : 'bg-rimba-coral text-white' }}">
                            {{ $rental->is_buka ? 'Toko Buka' : 'Tutup Sementara' }}
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight truncate">{{ $rental->nama_usaha }}</h2>
                    <p class="text-[11px] text-emerald-100/75">
                        Bergabung sejak <strong>{{ optional($rental->tanggal_bergabung)->format('d M Y') ?? '-' }}</strong>
                        @if ($langgananAktif && $langgananAktif->paket)
                            • Paket aktif: <strong class="text-white">{{ $langgananAktif->paket->name }}</strong>
                        @endif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:min-w-[300px]">
                <div class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200/75">Saldo Tersedia</p>
                    <p class="text-base sm:text-lg font-extrabold mt-0.5">Rp {{ number_format((int) $rental->saldo, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3">
                    <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200/75">Dana Tertunda</p>
                    <p class="text-base sm:text-lg font-extrabold mt-0.5">Rp {{ number_format((int) $rental->pembayaran_tertunda, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NAVIGASI TAB PENGATURAN ================= -->
    <div class="flex flex-wrap items-center gap-2 bg-white p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <button type="button" data-tab-btn="identitas" onclick="pindahTab('identitas')"
                class="tab-btn px-4 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
            Identitas & Operasional
        </button>
        <button type="button" data-tab-btn="lokasi" onclick="pindahTab('lokasi')"
                class="tab-btn px-4 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
            Lokasi Basecamp
        </button>
        <button type="button" data-tab-btn="aturan" onclick="pindahTab('aturan')"
                class="tab-btn px-4 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
            Aturan Toko
        </button>
        <button type="button" data-tab-btn="rekening" onclick="pindahTab('rekening')"
                class="tab-btn px-4 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer">
            Rekening Pencairan
        </button>
    </div>

    <!-- ================= TAB 1: IDENTITAS & OPERASIONAL ================= -->
    <section data-tab-panel="identitas" class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        <div class="pb-5 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-900">Identitas & Jam Operasional</h3>
            <p class="text-xs text-slate-500 mt-0.5">Informasi utama yang dilihat penyewa di halaman toko dan katalog alat.</p>
        </div>

        <form action="{{ route('owner.pengaturan.identitas') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <!-- Logo Upload + Preview -->
            <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-2xl bg-rimba-cream/60 border border-slate-200/70">
                <div class="w-20 h-20 rounded-2xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center">
                    <img id="previewLogoToko" src="{{ $logoUrl ?? '' }}" alt="Logo Toko"
                         class="w-full h-full object-cover {{ $logoUrl ? '' : 'hidden' }}">
                    <span id="placeholderLogoToko" class="text-xs font-extrabold text-rimba-primary/50 {{ $logoUrl ? 'hidden' : '' }}">LOGO</span>
                </div>
                <div class="flex-1 space-y-1.5">
                    <label for="inputLogoToko" class="block text-xs font-extrabold text-slate-800">Logo Toko</label>
                    <input id="inputLogoToko" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp"
                           onchange="previewLogo(this)"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-rimba-soft file:text-rimba-primary file:text-xs file:font-bold hover:file:bg-emerald-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WebP (maks. 2 MB). Disarankan rasio 1:1.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="namaUsaha" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nama Usaha / Rental <span class="text-rose-500">*</span></label>
                    <input id="namaUsaha" type="text" name="nama_usaha" value="{{ old('nama_usaha', $rental->nama_usaha) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="kodeRental" class="block text-[11px] font-bold text-slate-700 mb-1.5">Kode Rental</label>
                    <input id="kodeRental" type="text" value="{{ $rental->kode_rental }}" readonly
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50 text-xs font-mono font-bold text-slate-500 cursor-not-allowed">
                </div>

                <div>
                    <label for="emailToko" class="block text-[11px] font-bold text-slate-700 mb-1.5">Email Toko <span class="text-rose-500">*</span></label>
                    <input id="emailToko" type="email" name="email" value="{{ old('email', $rental->email) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="noWaToko" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nomor WhatsApp Basecamp</label>
                    <input id="noWaToko" type="text" name="no_whatsapp" value="{{ old('no_whatsapp', $rental->no_whatsapp) }}"
                           placeholder="Contoh: 081234567890"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="jamBuka" class="block text-[11px] font-bold text-slate-700 mb-1.5">Jam Buka</label>
                    <input id="jamBuka" type="time" name="jam_buka" value="{{ old('jam_buka', $jamBukaVal) }}"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="jamTutup" class="block text-[11px] font-bold text-slate-700 mb-1.5">Jam Tutup</label>
                    <input id="jamTutup" type="time" name="jam_tutup" value="{{ old('jam_tutup', $jamTutupVal) }}"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div class="sm:col-span-2">
                    <label for="deskripsiToko" class="block text-[11px] font-bold text-slate-700 mb-1.5">Deskripsi Singkat Toko</label>
                    <textarea id="deskripsiToko" name="deskripsi" rows="3"
                              placeholder="Ceritakan keunggulan perlengkapan outdoor dan layanan toko Anda..."
                              class="w-full p-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 resize-y">{{ old('deskripsi', $rental->deskripsi) }}</textarea>
                </div>
            </div>

            <!-- Toggle Status Buka / Tutup Operasional -->
            <div class="rounded-2xl border border-slate-200/80 p-4 space-y-3 bg-slate-50/60">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold text-slate-900">Status Operasional Toko</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Matikan sementara jika basecamp sedang libur atau tutup sementara.</p>
                    </div>
                    <label class="inline-flex items-center gap-2.5 cursor-pointer shrink-0">
                        <input type="hidden" name="is_buka" value="0">
                        <input id="toggleIsBuka" type="checkbox" name="is_buka" value="1"
                               @checked(old('is_buka', $rental->is_buka))
                               onchange="cekToggleBuka()"
                               class="w-4 h-4 rounded border-slate-300 accent-rimba-primary cursor-pointer">
                        <span id="labelIsBuka" class="text-xs font-extrabold text-rimba-primary">
                            {{ old('is_buka', $rental->is_buka) ? 'Buka' : 'Tutup Sementara' }}
                        </span>
                    </label>
                </div>

                <div id="wrapCatatanTutup" class="{{ old('is_buka', $rental->is_buka) ? 'hidden' : '' }}">
                    <label for="catatanTutup" class="block text-[11px] font-bold text-slate-700 mb-1.5">Catatan Tutup Sementara</label>
                    <input id="catatanTutup" type="text" name="catatan_tutup" value="{{ old('catatan_tutup', $rental->catatan_tutup) }}"
                           placeholder="Contoh: Libur hari raya, buka kembali tanggal 28 Desember"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 bg-white text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit"
                        class="h-10 px-6 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    Simpan Identitas Toko
                </button>
            </div>
        </form>
    </section>

    <!-- ================= TAB 2: LOKASI BASECAMP ================= -->
    <section data-tab-panel="lokasi" class="hidden rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        <div class="pb-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Alamat & Titik Koordinat Basecamp</h3>
                <p class="text-xs text-slate-500 mt-0.5">Digunakan sebagai panduan lokasi pengambilan dan pengembalian alat oleh penyewa.</p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="ambilKoordinatGPS(this)"
                        class="px-3.5 py-2 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-xs font-bold transition cursor-pointer">
                    Ambil Koordinat GPS
                </button>
                @if ($rental->lintang && $rental->bujur)
                    <a id="linkPreviewMaps"
                       href="https://www.google.com/maps?q={{ urlencode($rental->lintang . ',' . $rental->bujur) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold transition">
                        Buka Google Maps
                    </a>
                @endif
            </div>
        </div>

        <form action="{{ route('owner.pengaturan.lokasi') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="alamatBasecamp" class="block text-[11px] font-bold text-slate-700 mb-1.5">Alamat Lengkap Basecamp <span class="text-rose-500">*</span></label>
                <textarea id="alamatBasecamp" name="alamat" rows="3" required
                          placeholder="Nama jalan, nomor rumah/ruko, RT/RW, patokan terdekat..."
                          class="w-full p-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 resize-y">{{ old('alamat', $rental->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="inputProvince" class="block text-[11px] font-bold text-slate-700 mb-1.5">Provinsi <span class="text-rose-500">*</span></label>
                    <input id="inputProvince" type="text" name="province" value="{{ old('province', $rental->province) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="inputRegency" class="block text-[11px] font-bold text-slate-700 mb-1.5">Kota / Kabupaten <span class="text-rose-500">*</span></label>
                    <input id="inputRegency" type="text" name="regency" value="{{ old('regency', $rental->regency) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="inputDistrict" class="block text-[11px] font-bold text-slate-700 mb-1.5">Kecamatan <span class="text-rose-500">*</span></label>
                    <input id="inputDistrict" type="text" name="district" value="{{ old('district', $rental->district) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="inputVillage" class="block text-[11px] font-bold text-slate-700 mb-1.5">Kelurahan / Desa <span class="text-rose-500">*</span></label>
                    <input id="inputVillage" type="text" name="village" value="{{ old('village', $rental->village) }}" required
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="inputLintang" class="block text-[11px] font-bold text-slate-700 mb-1.5">Lintang (Latitude) <span class="text-rose-500">*</span></label>
                    <input id="inputLintang" type="text" name="lintang" value="{{ old('lintang', $rental->lintang) }}" required
                           placeholder="Contoh: -6.973316"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-mono font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="inputBujur" class="block text-[11px] font-bold text-slate-700 mb-1.5">Bujur (Longitude) <span class="text-rose-500">*</span></label>
                    <input id="inputBujur" type="text" name="bujur" value="{{ old('bujur', $rental->bujur) }}" required
                           placeholder="Contoh: 107.630348"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-mono font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit"
                        class="h-10 px-6 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    Simpan Lokasi Basecamp
                </button>
            </div>
        </form>
    </section>

    <!-- ================= TAB 3: ATURAN TOKO (SYARAT & KETENTUAN SENDIRI) ================= -->
    <section data-tab-panel="aturan" class="hidden rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        <div class="pb-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Aturan Tersendiri & Kebijakan Sewa Toko</h3>
                <p class="text-xs text-slate-500 mt-0.5">Ditampilkan ke penyewa sebelum checkout agar ketentuan jaminan, denda, dan perawatan alat jelas sejak awal.</p>
            </div>

            <button type="button" onclick="sisipkanTemplateAturan()"
                    class="px-3.5 py-2 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-xs font-bold transition cursor-pointer shrink-0">
                Pakai Contoh Template
            </button>
        </div>

        <form action="{{ route('owner.pengaturan.aturan') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="syaratJaminan" class="block text-[11px] font-bold text-slate-700 mb-1.5">Syarat Jaminan Pengambilan</label>
                    <input id="syaratJaminan" type="text" name="syarat_jaminan"
                           value="{{ old('syarat_jaminan', $rental->syarat_jaminan) }}"
                           placeholder="Contoh: e-KTP Asli / SIM C Asli (wajib masih berlaku)"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div>
                    <label for="toleransiJam" class="block text-[11px] font-bold text-slate-700 mb-1.5">Toleransi Terlambat (Jam) <span class="text-rose-500">*</span></label>
                    <input id="toleransiJam" type="number" name="toleransi_terlambat_jam" min="0" max="72" required
                           value="{{ old('toleransi_terlambat_jam', $rental->toleransi_terlambat_jam ?? 2) }}"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                    <p class="text-[10px] text-slate-400 mt-1">Isi 0 jika tanpa batas toleransi.</p>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="aturanToko" class="block text-[11px] font-bold text-slate-700">Aturan Lengkap Toko</label>
                    <span id="hitungKarakterAturan" class="text-[10px] font-semibold text-slate-400">0 karakter</span>
                </div>
                <textarea id="aturanToko" name="aturan_toko" rows="10"
                          oninput="updateHitungKarakter()"
                          placeholder="Tuliskan aturan khusus toko Anda di sini (jaminan, pengecekan barang saat ambil/kembali, aturan keterlambatan, kerusakan/hilang, dan kebijakan pembatalan)..."
                          class="w-full p-4 rounded-2xl border border-slate-200 text-xs leading-relaxed font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 resize-y">{{ old('aturan_toko', $rental->aturan_toko) }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1.5">Gunakan poin bernomor per baris agar mudah dibaca oleh calon penyewa.</p>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit"
                        class="h-10 px-6 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    Simpan Aturan Toko
                </button>
            </div>
        </form>
    </section>

    <!-- ================= TAB 4: REKENING PENCAIRAN DANA ================= -->
    <section data-tab-panel="rekening" class="hidden rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-7 shadow-2xs">
        <div class="pb-5 border-b border-slate-100">
            <h3 class="text-base font-extrabold text-slate-900">Rekening Bank Pencairan Dana</h3>
            <p class="text-xs text-slate-500 mt-0.5">Rekening tujuan saat Anda mengajukan penarikan saldo hasil sewa dari platform.</p>
        </div>

        <div class="mt-5 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-xs text-amber-900">
            Demi keamanan dana toko, perubahan data rekening bank mewajibkan <strong>konfirmasi kata sandi akun Owner</strong>.
        </div>

        <form action="{{ route('owner.pengaturan.rekening') }}" method="POST" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="namaBank" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nama Bank <span class="text-rose-500">*</span></label>
                    <input id="namaBank" type="text" name="nama_bank" list="daftarBankList" required
                           value="{{ old('nama_bank', $rental->nama_bank) }}"
                           placeholder="Pilih atau ketik nama bank..."
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                    <datalist id="daftarBankList">
                        @foreach ($daftarBank as $bank)
                            <option value="{{ $bank }}"></option>
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label for="nomorRekening" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nomor Rekening <span class="text-rose-500">*</span></label>
                    <input id="nomorRekening" type="text" name="nomor_rekening" required
                           value="{{ old('nomor_rekening', $rental->nomor_rekening) }}"
                           placeholder="Masukkan nomor rekening tanpa spasi"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-mono font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div class="sm:col-span-2">
                    <label for="pemilikBank" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nama Pemilik Rekening <span class="text-rose-500">*</span></label>
                    <input id="pemilikBank" type="text" name="pemilik_akun_bank" required
                           value="{{ old('pemilik_akun_bank', $rental->pemilik_akun_bank) }}"
                           placeholder="Sesuai buku tabungan / rekening bank"
                           class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>

                <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                    <label for="passwordKonfirmasi" class="block text-[11px] font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Akun <span class="text-rose-500">*</span></label>
                    <input id="passwordKonfirmasi" type="password" name="password_konfirmasi" required
                           placeholder="Masukkan kata sandi login Anda saat ini"
                           class="w-full sm:max-w-md h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit"
                        class="h-10 px-6 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    Simpan Perubahan Rekening
                </button>
            </div>
        </form>
    </section>

@endsection

@push('scripts')
<script>
    const initialTab = @json($activeTab);

    function pindahTab(namaTab) {
        document.querySelectorAll('[data-tab-panel]').forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.tabPanel !== namaTab);
        });

        document.querySelectorAll('[data-tab-btn]').forEach((btn) => {
            const aktif = btn.dataset.tabBtn === namaTab;
            btn.className = 'tab-btn px-4 py-2.5 rounded-xl text-xs font-extrabold transition cursor-pointer ' +
                (aktif ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100');
        });
    }

    function previewLogo(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.getElementById('previewLogoToko');
                const ph  = document.getElementById('placeholderLogoToko');
                img.src = e.target.result;
                img.classList.remove('hidden');
                ph.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function cekToggleBuka() {
        const checked = document.getElementById('toggleIsBuka').checked;
        document.getElementById('labelIsBuka').textContent = checked ? 'Buka' : 'Tutup Sementara';
        document.getElementById('wrapCatatanTutup').classList.toggle('hidden', checked);
    }

    function ambilKoordinatGPS(btn) {
        if (!navigator.geolocation) {
            alert('Browser Anda tidak mendukung fitur GPS.');
            return;
        }
        const teksAsli = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Mengambil lokasi...';

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                document.getElementById('inputLintang').value = pos.coords.latitude.toFixed(6);
                document.getElementById('inputBujur').value   = pos.coords.longitude.toFixed(6);
                btn.disabled = false;
                btn.textContent = teksAsli;
            },
            () => {
                alert('Gagal mengambil lokasi. Pastikan izin lokasi browser sudah diaktifkan.');
                btn.disabled = false;
                btn.textContent = teksAsli;
            },
            { enableHighAccuracy: true, timeout: 10000 }
        );
    }

    function updateHitungKarakter() {
        const area = document.getElementById('aturanToko');
        const info = document.getElementById('hitungKarakterAturan');
        if (area && info) {
            info.textContent = `${area.value.length.toLocaleString('id-ID')} karakter`;
        }
    }

    function sisipkanTemplateAturan() {
        const area = document.getElementById('aturanToko');
        if (area.value.trim() !== '' && !confirm('Ganti isi aturan saat ini dengan contoh template?')) {
            return;
        }

        area.value = [
            '1. Penyewa wajib meninggalkan identitas asli (e-KTP / SIM masih berlaku) saat pengambilan alat.',
            '2. Wajib memeriksa kondisi dan kelengkapan alat bersama petugas sebelum meninggalkan basecamp.',
            '3. Keterlambatan pengembalian melewati batas toleransi akan dikenakan biaya denda sesuai tarif sewa harian.',
            '4. Kerusakan ringan/berat akibat kelalaian penggunaan atau kehilangan komponen menjadi tanggung jawab penyewa.',
            '5. Alat tidak perlu dicuci sebelum dikembalikan, cukup dibersihkan dari sampah dan sisa makanan.',
            '6. Pembatalan atau perubahan jadwal sewa maksimal H-1 sebelum tanggal pengambilan.'
        ].join('\n');

        updateHitungKarakter();
    }

    pindahTab(initialTab);
    updateHitungKarakter();
</script>
@endpush
