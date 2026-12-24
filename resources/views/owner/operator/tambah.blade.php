@extends('layouts.owner') {{-- sesuaikan jika nama layout di file lama berbeda --}}

@section('title', 'Tambah Operator — RimbaRent')

@section('content')
@php
    $adaDataLama = $errors->any() || old('nama_lengkap') || old('email');
    $urlCariKodePos = \Illuminate\Support\Facades\Route::has('owner.operator.kodepos')
        ? route('owner.operator.kodepos')
        : '';
@endphp

<div class="max-w-5xl mx-auto px-4 py-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div class="flex items-center gap-4">
            <a href="{{ route('owner.operator') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-700 shadow-sm hover:bg-stone-50 transition">
                &larr; Kembali
            </a>
            <div>
                <h1 class="text-2xl font-bold text-stone-900 tracking-tight">Tambah Operator</h1>
                <p class="text-sm text-stone-500">
                    Buat akun staf operator baru{{ !empty($rental?->nama_rental) ? ' untuk usaha ' . $rental->nama_rental : '' }}.
                </p>
            </div>
        </div>

        {{-- Indikator 2 Langkah --}}
        <div class="inline-flex items-center gap-2 self-start sm:self-auto rounded-full bg-white border border-stone-200 px-3 py-1.5 shadow-sm text-xs">
            <span id="stepper_1" class="inline-flex items-center gap-1.5 font-semibold text-[#103b26]">
                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#103b26] text-white text-[11px]">1</span>
                Unggah KTP
            </span>
            <span class="h-px w-5 bg-stone-300"></span>
            <span id="stepper_2" class="inline-flex items-center gap-1.5 font-medium text-stone-400">
                <span id="stepper_2_badge" class="flex h-5 w-5 items-center justify-center rounded-full bg-stone-200 text-stone-500 text-[11px]">2</span>
                Lengkapi Data
            </span>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold mb-1">Ada data yang belum valid:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('owner.operator.store') }}"
          method="POST"
          enctype="multipart/form-data"
          autocomplete="off"
          class="space-y-6">
        @csrf

        <input type="hidden" name="identitas" value="KTP">

        {{-- ================= LANGKAH 1: UNGGAH KTP ================= --}}
        <section id="card_ktp" class="rounded-3xl border-2 border-[#103b26]/20 bg-white p-6 md:p-7 shadow-sm transition">
            <div class="mb-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-[#103b26]">
                    Langkah 1 dari 2
                </span>
                <h2 class="mt-2 text-lg font-bold text-stone-900">Unggah Foto KTP Terlebih Dahulu</h2>
                <p class="text-sm text-stone-500 mt-0.5">
                    Saat foto KTP diunggah, NIK, biodata, dan alamat otomatis terisi serta dicek kecocokannya.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                {{-- Dropzone KTP --}}
                <div class="lg:col-span-7">
                    <input type="file"
                           id="foto_identitas"
                           name="foto_identitas"
                           accept="image/jpeg,image/png,image/webp"
                           class="sr-only">

                    <label id="dropzone_ktp"
                           for="foto_identitas"
                           class="group relative flex flex-col items-center justify-center min-h-[210px] w-full cursor-pointer overflow-hidden rounded-2xl border-2 border-dashed border-[#103b26]/30 bg-[#f6f2e9]/60 p-6 text-center transition hover:border-[#103b26] hover:bg-emerald-50/50">

                        {{-- Tampilan Sebelum Ada File --}}
                        <div id="ktp_placeholder" class="flex flex-col items-center">
                            <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#103b26]/10 text-[#103b26] transition group-hover:scale-105 group-hover:bg-[#103b26] group-hover:text-white">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <rect x="3" y="5" width="18" height="14" rx="2.5"></rect>
                                    <circle cx="9" cy="11" r="2"></circle>
                                    <path stroke-linecap="round" d="M6.5 16c.6-1.4 1.6-2 2.5-2s1.9.6 2.5 2M14 10h4M14 13.5h4"></path>
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-stone-800">
                                Klik atau seret foto KTP ke sini
                            </p>
                            <p class="mt-1 text-xs text-stone-500">
                                Format JPG, PNG, atau WEBP &bull; Maks. 5MB
                            </p>
                            <span class="mt-4 inline-flex items-center gap-1.5 rounded-xl bg-[#103b26] px-4 py-2 text-xs font-semibold text-white shadow-sm transition group-hover:bg-[#0b2a1b]">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 12V4m0 0L8.5 7.5M12 4l3.5 3.5"></path>
                                </svg>
                                Pilih Foto KTP
                            </span>
                        </div>

                        {{-- Tampilan Preview Saat File Dipilih --}}
                        <div id="ktp_preview_wrap" class="hidden relative w-full">
                            <img id="preview_foto_identitas"
                                 src=""
                                 alt="Preview KTP"
                                 class="mx-auto max-h-56 w-auto rounded-xl object-contain shadow-sm">
                            <span class="absolute bottom-2 right-2 inline-flex items-center gap-1.5 rounded-lg bg-stone-900/75 px-3 py-1.5 text-[11px] font-medium text-white backdrop-blur-sm">
                                Ganti Foto KTP
                            </span>
                        </div>
                    </label>

                    {{-- Progress Bar & Status Inline Ringkas --}}
                    <div id="ocr_progress_wrap" class="mt-3 h-1.5 w-full rounded-full bg-stone-200 overflow-hidden hidden">
                        <div id="ocr_progress_bar" class="h-full bg-[#103b26] transition-all duration-200" style="width: 0%"></div>
                    </div>
                    <div id="ocr_status_row" class="mt-2.5 flex items-center gap-2 text-xs text-stone-500">
                        <span id="ocr_status_icon" class="hidden shrink-0"></span>
                        <p id="ocr_status_text" class="leading-snug">
                            Tips: ambil foto lurus, terang, dan tanpa pantulan lampu agar terbaca akurat.
                        </p>
                    </div>
                </div>

                {{-- Panel Kanan: NIK & Panduan Ringkas --}}
                <div class="lg:col-span-5 space-y-4">
                    <div>
                        <label for="nomor_identitas" class="block text-sm font-semibold text-stone-700 mb-1.5">
                            Nomor Induk Kependudukan (NIK) *
                        </label>
                        <input type="text"
                               id="nomor_identitas"
                               name="nomor_identitas"
                               required
                               value="{{ old('nomor_identitas') }}"
                               placeholder="Otomatis terisi dari KTP (16 digit)"
                               class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 tracking-wide transition focus:outline-none focus:border-[#103b26]">
                    </div>

                    <div class="rounded-2xl bg-[#f6f2e9] border border-stone-200/80 p-4 space-y-2.5">
                        <p class="text-xs font-bold text-[#103b26]">Yang otomatis dibaca dari KTP:</p>
                        <ul class="space-y-1.5 text-xs text-stone-600">
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-[#103b26]">&#10003;</span>
                                <span>NIK, Nama Lengkap, Tempat &amp; Tanggal Lahir</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-[#103b26]">&#10003;</span>
                                <span>Jenis Kelamin &amp; Golongan Darah</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 text-[#103b26]">&#10003;</span>
                                <span>Provinsi, Kota/Kab, Kecamatan, Desa, Alamat &amp; Kode Pos*</span>
                            </li>
                        </ul>
                        <p class="pt-1 border-t border-stone-200 text-[11px] text-stone-500">
                            Jika ada kolom yang berbeda dengan KTP, sistem akan menandainya warna merah.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Petunjuk Kunci Halus Sebelum KTP Diunggah --}}
        <div id="lock_notice"
             class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 rounded-2xl border border-amber-200 bg-amber-50/80 px-4 py-3 text-xs text-amber-900">
            <div class="flex items-center gap-2.5">
                <svg class="h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="5" y="11" width="14" height="10" rx="2"></rect>
                    <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4"></path>
                </svg>
                <span>Unggah foto KTP di <strong>Langkah 1</strong> agar form di bawah terbuka dan terisi otomatis.</span>
            </div>
            <button type="button" id="btn_isi_manual"
                    class="self-start sm:self-auto shrink-0 font-semibold text-[#103b26] underline underline-offset-2 hover:text-[#0b2a1b]">
                Isi manual dulu
            </button>
        </div>

        {{-- ================= LANGKAH 2: FORM LANJUTAN ================= --}}
        <div id="area_form_lanjutan" class="space-y-6 transition duration-300">

            {{-- 2. Akun Login --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                    2. Akun Login Operator
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email (untuk Login) *</label>
                        <input type="email" id="email" name="email" required
                               autocomplete="off"
                               value="{{ old('email') }}"
                               placeholder="contoh: operator@rimbarent.com"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Password *</label>
                        <input type="password" id="password" name="password" required
                               autocomplete="new-password"
                               placeholder="Minimal 8 karakter"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-stone-700 mb-1">Konfirmasi Password *</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               autocomplete="new-password"
                               placeholder="Ulangi password"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                </div>
            </section>

            {{-- 3. Data Diri & Foto Profil --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-5 border-l-4 border-[#103b26] pl-3">
                    3. Data Diri &amp; Foto Profil
                </h2>

                {{-- Upload Foto Diri Bulat --}}
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center gap-4 rounded-2xl bg-[#f6f2e9]/60 border border-stone-200/80 p-4">
                    <div class="relative h-20 w-20 shrink-0 overflow-hidden rounded-full border-2 border-white bg-stone-200 shadow-sm flex items-center justify-center">
                        <svg id="avatar_placeholder_icon" class="h-9 w-9 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                            <circle cx="12" cy="8.5" r="3.5"></circle>
                            <path stroke-linecap="round" d="M5 19c1.2-3.2 4-5 7-5s5.8 1.8 7 5"></path>
                        </svg>
                        <img id="preview_foto_diri" src="" alt="Preview Foto Diri" class="hidden h-full w-full object-cover">
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-stone-800">Foto Diri Operator <span class="text-xs font-normal text-stone-400">(opsional)</span></p>
                        <p class="text-xs text-stone-500 mt-0.5">Digunakan sebagai foto profil pada daftar staf. Format JPG/PNG/WEBP, maks. 5MB.</p>
                        <label for="foto_diri"
                               class="mt-2.5 inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-stone-300 bg-white px-3.5 py-1.5 text-xs font-semibold text-stone-700 hover:bg-stone-50">
                            Pilih Foto Profil
                        </label>
                        <input type="file" id="foto_diri" name="foto_diri" accept="image/jpeg,image/png,image/webp" class="sr-only">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" required
                               value="{{ old('nama_lengkap') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="nama_panggilan" class="block text-sm font-medium text-stone-700 mb-1">Nama Panggilan *</label>
                        <input type="text" id="nama_panggilan" name="nama_panggilan" required
                               value="{{ old('nama_panggilan') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="tempat_lahir" class="block text-sm font-medium text-stone-700 mb-1">Tempat Lahir *</label>
                        <input type="text" id="tempat_lahir" name="tempat_lahir" required
                               value="{{ old('tempat_lahir') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-medium text-stone-700 mb-1">Tanggal Lahir *</label>
                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" required
                               value="{{ old('tanggal_lahir') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-medium text-stone-700 mb-1">Jenis Kelamin *</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" required
                                class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label for="golda" class="block text-sm font-medium text-stone-700 mb-1">Golongan Darah *</label>
                        <select id="golda" name="golda" required
                                class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                            <option value="">-- Pilih --</option>
                            <option value="A" {{ old('golda') === 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ old('golda') === 'B' ? 'selected' : '' }}>B</option>
                            <option value="AB" {{ old('golda') === 'AB' ? 'selected' : '' }}>AB</option>
                            <option value="O" {{ old('golda') === 'O' ? 'selected' : '' }}>O</option>
                            <option value="-" {{ old('golda') === '-' ? 'selected' : '' }}>Tidak Tahu</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label for="no_tel" class="block text-sm font-medium text-stone-700 mb-1">No. Telepon / WhatsApp *</label>
                        <input type="text" id="no_tel" name="no_tel" required
                               value="{{ old('no_tel') }}"
                               placeholder="contoh: 081234567890"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                </div>
            </section>

            {{-- 4. Alamat & Domisili --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                    4. Alamat &amp; Domisili
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="province" class="block text-sm font-medium text-stone-700 mb-1">Provinsi *</label>
                        <input type="text" id="province" name="province" required
                               value="{{ old('province') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="regency" class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten *</label>
                        <input type="text" id="regency" name="regency" required
                               value="{{ old('regency') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="district" class="block text-sm font-medium text-stone-700 mb-1">Kecamatan *</label>
                        <input type="text" id="district" name="district" required
                               value="{{ old('district') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="village" class="block text-sm font-medium text-stone-700 mb-1">Desa / Kelurahan *</label>
                        <input type="text" id="village" name="village" required
                               value="{{ old('village') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="kode_pos" class="block text-sm font-medium text-stone-700 mb-1">Kode Pos *</label>
                        <input type="text" id="kode_pos" name="kode_pos" required
                               inputmode="numeric"
                               list="opsi_kode_pos"
                               value="{{ old('kode_pos') }}"
                               placeholder="Otomatis dari wilayah / isi manual"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">
                        <datalist id="opsi_kode_pos"></datalist>
                        <p id="kode_pos_status" class="mt-1.5 hidden items-center gap-1 text-[11px] leading-snug"></p>
                    </div>
                    <div class="md:col-span-2">
                        <label for="alamat" class="block text-sm font-medium text-stone-700 mb-1">Alamat Lengkap *</label>
                        <textarea id="alamat" name="alamat" rows="3" required
                                  class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 transition focus:outline-none focus:border-[#103b26]">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </section>

            {{-- 5. Kontak Darurat --}}
            <section class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                    5. Kontak Darurat
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="nama_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">Nama Kontak *</label>
                        <input type="text" id="nama_kontak_darurat" name="nama_kontak_darurat" required
                               value="{{ old('nama_kontak_darurat') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="hub_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">Hubungan *</label>
                        <input type="text" id="hub_kontak_darurat" name="hub_kontak_darurat" required
                               value="{{ old('hub_kontak_darurat') }}"
                               placeholder="contoh: Orang Tua / Adik"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                    <div>
                        <label for="no_tel_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">No. Telepon Darurat *</label>
                        <input type="text" id="no_tel_kontak_darurat" name="no_tel_kontak_darurat" required
                               value="{{ old('no_tel_kontak_darurat') }}"
                               class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                    </div>
                </div>
            </section>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-1">
                <a href="{{ route('owner.operator') }}"
                   class="rounded-xl border border-stone-200 bg-white px-5 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                    Batal
                </a>
                <button type="submit" id="btn_submit_operator"
                        class="rounded-xl bg-[#103b26] px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-[#0b2a1b] disabled:opacity-60 disabled:cursor-not-allowed transition">
                    Simpan Operator
                </button>
            </div>
        </div>
    </form>
</div>

{{-- Library OCR Tesseract.js di browser --}}
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

<script>
    (function () {
        const AWAL_TERBUKA = @json((bool) $adaDataLama);
        const URL_CARI_KODE_POS = @json($urlCariKodePos);
        const TIPE_GAMBAR_VALID = ['image/jpeg', 'image/png', 'image/webp'];
        const MAKS_UKURAN_FILE = 5 * 1024 * 1024; // 5MB

        const KTP_COMPARE_FIELDS = [
            'nomor_identitas',
            'nama_lengkap',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'golda',
            'province',
            'regency',
            'district',
            'village',
            'alamat',
        ];

        const LABEL_NILAI = {
            jenis_kelamin: { L: 'Laki-laki', P: 'Perempuan' },
            golda: { '-': 'Tidak Tahu' },
        };

        const cardKtp         = document.getElementById('card_ktp');
        const dropzone        = document.getElementById('dropzone_ktp');
        const placeholderWrap = document.getElementById('ktp_placeholder');
        const previewWrap     = document.getElementById('ktp_preview_wrap');
        const previewKtp      = document.getElementById('preview_foto_identitas');
        const inputKtp        = document.getElementById('foto_identitas');

        const statusIcon      = document.getElementById('ocr_status_icon');
        const statusText      = document.getElementById('ocr_status_text');
        const progressWrap    = document.getElementById('ocr_progress_wrap');
        const progressBar     = document.getElementById('ocr_progress_bar');

        const inputKodePos    = document.getElementById('kode_pos');
        const datalistKodePos = document.getElementById('opsi_kode_pos');
        const statusKodePos   = document.getElementById('kode_pos_status');

        const stepper2        = document.getElementById('stepper_2');
        const stepper2Badge   = document.getElementById('stepper_2_badge');
        const lockNotice      = document.getElementById('lock_notice');
        const btnIsiManual    = document.getElementById('btn_isi_manual');
        const areaLanjutan    = document.getElementById('area_form_lanjutan');
        const btnSubmit       = document.getElementById('btn_submit_operator');
        const formOperator    = inputKtp ? inputKtp.closest('form') : null;

        const inputFotoDiri   = document.getElementById('foto_diri');
        const previewDiri     = document.getElementById('preview_foto_diri');
        const avatarIcon      = document.getElementById('avatar_placeholder_icon');

        let sedangScan = false;
        let ktpTervalidasi = false;
        let lewatiLock = AWAL_TERBUKA;
        let dataKtp = {};
        let kodePosAutoTerakhir = '';
        let kodePosReqSeq = 0;

        const IKON_MERAH = `<svg class="h-3.5 w-3.5 shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`;
        const IKON_HIJAU = `<svg class="h-3.5 w-3.5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>`;
        const IKON_KUNING = `<svg class="h-3.5 w-3.5 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 8v4m0 4h.01"/></svg>`;

        function perbaruiTampilanKunci() {
            const terbuka = ktpTervalidasi || lewatiLock;

            if (areaLanjutan) {
                areaLanjutan.classList.toggle('opacity-50', !terbuka);
                areaLanjutan.classList.toggle('pointer-events-none', !terbuka);
                areaLanjutan.classList.toggle('select-none', !terbuka);
            }
            if (lockNotice) {
                lockNotice.classList.toggle('hidden', terbuka);
            }
            if (stepper2 && stepper2Badge) {
                stepper2.className = terbuka
                    ? 'inline-flex items-center gap-1.5 font-semibold text-[#103b26]'
                    : 'inline-flex items-center gap-1.5 font-medium text-stone-400';
                stepper2Badge.className = terbuka
                    ? 'flex h-5 w-5 items-center justify-center rounded-full bg-[#103b26] text-white text-[11px]'
                    : 'flex h-5 w-5 items-center justify-center rounded-full bg-stone-200 text-stone-500 text-[11px]';
            }
        }

        function setStatus(pesan, tipe = 'normal', progress = null) {
            if (statusText) {
                statusText.textContent = pesan;
                if (tipe === 'error') statusText.className = 'leading-snug font-medium text-red-600';
                else if (tipe === 'success') statusText.className = 'leading-snug font-medium text-emerald-700';
                else if (tipe === 'warning') statusText.className = 'leading-snug font-medium text-amber-700';
                else statusText.className = 'leading-snug text-stone-500';
            }
            if (statusIcon) {
                if (tipe === 'error') {
                    statusIcon.innerHTML = IKON_MERAH;
                    statusIcon.classList.remove('hidden');
                } else if (tipe === 'success') {
                    statusIcon.innerHTML = IKON_HIJAU;
                    statusIcon.classList.remove('hidden');
                } else if (tipe === 'warning') {
                    statusIcon.innerHTML = IKON_KUNING;
                    statusIcon.classList.remove('hidden');
                } else {
                    statusIcon.classList.add('hidden');
                }
            }
            if (progressWrap && progressBar) {
                if (progress === null) {
                    progressWrap.classList.add('hidden');
                } else {
                    const pct = Math.max(0, Math.min(100, Math.round(progress * 100)));
                    progressWrap.classList.remove('hidden');
                    progressBar.style.width = pct + '%';
                }
            }
        }

        function setStatusKodePos(pesan, tipe = 'normal') {
            if (!statusKodePos) return;
            if (!pesan) {
                statusKodePos.className = 'mt-1.5 hidden items-center gap-1 text-[11px] leading-snug';
                statusKodePos.innerHTML = '';
                return;
            }
            let ikon = '';
            let warna = 'text-stone-500';
            if (tipe === 'success') {
                ikon = IKON_HIJAU;
                warna = 'text-emerald-700 font-medium';
            } else if (tipe === 'warning') {
                ikon = IKON_KUNING;
                warna = 'text-amber-700';
            }
            statusKodePos.innerHTML = '';
            if (ikon) {
                const spanIkon = document.createElement('span');
                spanIkon.innerHTML = ikon;
                spanIkon.className = 'shrink-0';
                statusKodePos.appendChild(spanIkon);
            }
            const spanTeks = document.createElement('span');
            spanTeks.className = warna;
            spanTeks.textContent = pesan;
            statusKodePos.appendChild(spanTeks);
            statusKodePos.className = 'mt-1.5 flex items-center gap-1 text-[11px] leading-snug';
        }

        function isiDatalistKodePos(opsi) {
            if (!datalistKodePos) return;
            datalistKodePos.innerHTML = '';
            if (!Array.isArray(opsi)) return;
            opsi.forEach((kode) => {
                if (!kode) return;
                const opt = document.createElement('option');
                opt.value = String(kode);
                datalistKodePos.appendChild(opt);
            });
        }

        async function cariKodePosOtomatis(paksa = false) {
            if (!inputKodePos || !URL_CARI_KODE_POS) return;

            const village  = (document.getElementById('village')?.value || '').trim();
            const district = (document.getElementById('district')?.value || '').trim();
            const regency  = (document.getElementById('regency')?.value || '').trim();

            if (!village && !district) {
                isiDatalistKodePos([]);
                setStatusKodePos('');
                return;
            }

            const nilaiSekarang = inputKodePos.value.trim();
            const bolehTimpa = paksa || nilaiSekarang === '' || nilaiSekarang === kodePosAutoTerakhir;
            if (!bolehTimpa) return;

            const reqId = ++kodePosReqSeq;
            const params = new URLSearchParams({ village, district, regency });
            setStatusKodePos('Mencari kode pos...', 'normal');

            try {
                const res = await fetch(URL_CARI_KODE_POS + '?' + params.toString(), {
                    headers: { 'Accept': 'application/json' },
                });
                if (reqId !== kodePosReqSeq) return;
                if (!res.ok) {
                    setStatusKodePos('Gagal mencari kode pos otomatis — silakan isi manual.', 'warning');
                    return;
                }

                const data = await res.json();
                if (reqId !== kodePosReqSeq) return;

                const opsi = Array.isArray(data.opsi) ? data.opsi : [];
                isiDatalistKodePos(opsi);

                if (data.kode_pos) {
                    inputKodePos.value = String(data.kode_pos);
                    kodePosAutoTerakhir = String(data.kode_pos);

                    if (opsi.length > 1) {
                        setStatusKodePos(
                            `Ditemukan ${opsi.length} kode pos — klik kolom untuk memilih atau cek ulang.`,
                            'warning'
                        );
                    } else if (data.exact) {
                        setStatusKodePos('Kode pos terisi otomatis dari wilayah — periksa kembali.', 'success');
                    } else {
                        setStatusKodePos('Perkiraan kode pos dari kecamatan — harap cek kembali.', 'warning');
                    }
                } else {
                    setStatusKodePos('Kode pos tidak ditemukan — silakan isi manual.', 'warning');
                }
            } catch (_) {
                if (reqId !== kodePosReqSeq) return;
                setStatusKodePos('Tidak bisa mengambil kode pos — silakan isi manual.', 'warning');
            }
        }

        ['village', 'district', 'regency'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.addEventListener('change', () => cariKodePosOtomatis(false));
        });

        function tampilkanPreviewKtp(file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewKtp.src = e.target.result;
                placeholderWrap.classList.add('hidden');
                previewWrap.classList.remove('hidden');
                dropzone.classList.add('border-[#103b26]', 'bg-emerald-50/30');
            };
            reader.readAsDataURL(file);
        }

        function resetPreviewKtp() {
            inputKtp.value = '';
            previewKtp.src = '';
            previewWrap.classList.add('hidden');
            placeholderWrap.classList.remove('hidden');
            dropzone.classList.remove('border-[#103b26]', 'bg-emerald-50/30');
        }

        // ---- Indikator Merah Jika Input Berbeda dengan KTP ----
        function ambilFeedbackEl(id) {
            const el = document.getElementById(id);
            if (!el || !el.parentElement) return null;
            let fb = el.parentElement.querySelector(`[data-ktp-fb="${id}"]`);
            if (!fb) {
                fb = document.createElement('div');
                fb.dataset.ktpFb = id;
                fb.className = 'mt-1.5 hidden items-start gap-1.5 text-[11px] leading-snug';
                el.parentElement.appendChild(fb);
            }
            return fb;
        }

        function normalisasiBanding(id, val) {
            let s = String(val || '').toUpperCase().trim().replace(/\s+/g, ' ');
            if (id === 'nomor_identitas') return s.replace(/\D/g, '');
            if (id === 'tanggal_lahir' || id === 'jenis_kelamin' || id === 'golda') return s;

            s = s.replace(/[.,;:'"\-/]+/g, ' ').replace(/\s+/g, ' ').trim();
            if (id === 'province') s = s.replace(/^PROVINSI\s+/, '');
            if (id === 'regency') s = s.replace(/^(KABUPATEN|KAB|KOTA(?:\s+ADM)?)\s+/, '');
            if (id === 'district') s = s.replace(/^(KECAMATAN|KEC)\s+/, '');
            if (id === 'village') s = s.replace(/^(KELURAHAN|KEL|DESA)\s+/, '');
            if (id === 'alamat') s = s.replace(/\bRT\s*RW\b.*$/, '').trim();
            return s;
        }

        function formatNilaiTampil(id, nilai) {
            return (LABEL_NILAI[id] && LABEL_NILAI[id][nilai]) ? LABEL_NILAI[id][nilai] : nilai;
        }

        function bersihkanIndikatorField(id) {
            const el = document.getElementById(id);
            const fb = el && el.parentElement ? el.parentElement.querySelector(`[data-ktp-fb="${id}"]`) : null;
            if (el) {
                el.classList.remove('border-red-400', 'bg-red-50/40', 'focus:border-red-500', 'border-emerald-400', 'bg-emerald-50/30');
                el.classList.add('border-stone-200', 'focus:border-[#103b26]');
            }
            if (fb) {
                fb.classList.add('hidden');
                fb.classList.remove('flex');
                fb.innerHTML = '';
            }
        }

        function bersihkanSemuaIndikator() {
            KTP_COMPARE_FIELDS.forEach(bersihkanIndikatorField);
        }

        function cekKecocokanField(id) {
            if (!dataKtp[id]) {
                bersihkanIndikatorField(id);
                return true;
            }
            const el = document.getElementById(id);
            if (!el) return true;

            const nilaiInput = (el.value || '').trim();
            if (!nilaiInput) {
                bersihkanIndikatorField(id);
                return true;
            }

            const cocok = normalisasiBanding(id, nilaiInput) === normalisasiBanding(id, dataKtp[id]);
            const fb = ambilFeedbackEl(id);

            el.classList.remove('border-stone-200', 'border-red-400', 'bg-red-50/40', 'focus:border-red-500', 'border-emerald-400', 'bg-emerald-50/30', 'focus:border-[#103b26]');

            if (cocok) {
                el.classList.add('border-emerald-400', 'bg-emerald-50/30', 'focus:border-[#103b26]');
                if (fb) {
                    fb.innerHTML = `${IKON_HIJAU}<span class="text-emerald-700 font-medium">Cocok dengan KTP</span>`;
                    fb.className = 'mt-1.5 flex items-center gap-1 text-[11px] leading-snug';
                }
                return true;
            }

            el.classList.add('border-red-400', 'bg-red-50/40', 'focus:border-red-500');
            if (fb) {
                const teksKtp = formatNilaiTampil(id, dataKtp[id]);
                fb.innerHTML = '';
                const ikonWrap = document.createElement('span');
                ikonWrap.innerHTML = IKON_MERAH;
                ikonWrap.className = 'mt-0.5 shrink-0';

                const pesan = document.createElement('span');
                pesan.className = 'text-red-600';
                pesan.textContent = `Beda dengan KTP: "${teksKtp}" `;

                const btnSamakan = document.createElement('button');
                btnSamakan.type = 'button';
                btnSamakan.className = 'font-semibold underline underline-offset-2 text-red-700 hover:text-red-900 ml-1';
                btnSamakan.textContent = 'Samakan';
                btnSamakan.addEventListener('click', function () {
                    el.value = dataKtp[id];
                    cekKecocokanField(id);
                    if (id === 'village' || id === 'district' || id === 'regency') {
                        cariKodePosOtomatis(false);
                    }
                });

                pesan.appendChild(btnSamakan);
                fb.appendChild(ikonWrap);
                fb.appendChild(pesan);
                fb.className = 'mt-1.5 flex items-start gap-1.5 text-[11px] leading-snug';
            }
            return false;
        }

        KTP_COMPARE_FIELDS.forEach((id) => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', () => cekKecocokanField(id));
            el.addEventListener('change', () => cekKecocokanField(id));
        });

        // ---- Praproses & Parser OCR KTP ----
        function praprosesGambar(file) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onerror = () => reject(new Error('Gagal membaca gambar.'));
                reader.onload = (e) => {
                    const img = new Image();
                    img.onerror = () => reject(new Error('File bukan gambar valid.'));
                    img.onload = () => {
                        const canvas = document.createElement('canvas');
                        const maxWidth = 1800;
                        const minWidth = 1100;
                        const maxDim = 2200;
                        let scale = 1;

                        if (img.width > maxWidth) scale = maxWidth / img.width;
                        else if (img.width < minWidth) scale = minWidth / img.width;

                        if (Math.max(img.width, img.height) * scale > maxDim) {
                            scale = maxDim / Math.max(img.width, img.height);
                        }

                        canvas.width = Math.round(img.width * scale);
                        canvas.height = Math.round(img.height * scale);

                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

                        const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                        const d = imageData.data;

                        for (let i = 0; i < d.length; i += 4) {
                            const gray = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
                            let enhanced = (gray - 128) * 1.45 + 128;
                            enhanced = enhanced > 155 ? 255 : (enhanced < 0 ? 0 : enhanced);
                            d[i] = enhanced;
                            d[i + 1] = enhanced;
                            d[i + 2] = enhanced;
                        }

                        ctx.putImageData(imageData, 0, 0);
                        resolve(canvas.toDataURL('image/png'));
                    };
                    img.src = e.target.result;
                };
                reader.readAsDataURL(file);
            });
        }

        function rapikanTeks(str) {
            return (str || '').replace(/^[:;=|\-.,\s]+/, '').replace(/[:;=|]+$/g, '').replace(/\s+/g, ' ').trim();
        }

        function toTitleCase(str) {
            return str
                .toLowerCase()
                .replace(/\b([a-z])/g, (c) => c.toUpperCase())
                .replace(/\b(Dki|Diy)\b/g, (w) => w.toUpperCase());
        }

        function koreksiDigitNIK(str) {
            return str.toUpperCase()
                .replace(/[OQ]/g, '0')
                .replace(/[IL]/g, '1')
                .replace(/Z/g, '2')
                .replace(/S/g, '5')
                .replace(/G/g, '6')
                .replace(/B/g, '8');
        }

        function parseTanggal(teks) {
            const m = (teks || '').match(/(\d{2})[\s\-/.](\d{2})[\s\-/.](\d{4})/);
            if (!m) return null;
            const dd = m[1], mm = m[2], yyyy = m[3];
            if (Number(mm) >= 1 && Number(mm) <= 12 && Number(dd) >= 1 && Number(dd) <= 31) {
                return `${yyyy}-${mm}-${dd}`;
            }
            return null;
        }

        function parseTeksKTP(teksMentah) {
            const lines = (teksMentah || '').replace(/\r/g, '').split('\n').map((l) => l.trim()).filter(Boolean);
            const hasil = {};
            let alamatJalan = '';
            let rtRw = '';
            let indexProvinsi = -1;

            for (let i = 0; i < lines.length; i++) {
                const line = lines[i];
                const upper = line.toUpperCase();
                const upperHeader = upper
                    .replace(/\bK0TA\b/g, 'KOTA')
                    .replace(/\bKABUPATEH\b/g, 'KABUPATEN');

                if (!hasil.province && /PROVINSI/.test(upper)) {
                    const m = upper.match(/PROVINSI\s+([A-Z\s.'-]+)/);
                    if (m) {
                        hasil.province = toTitleCase(rapikanTeks(m[1]));
                        indexProvinsi = i;
                    }
                    continue;
                }

                if (!hasil.regency) {
                    const mKota = upperHeader.match(/((?:KABUPATEN|KAB\.?|KOTA(?:\s+ADM\.?)?)\s+[A-Z\s.'-]+)/);
                    const mJakarta = upper.match(/\b(JAKARTA\s+(?:PUSAT|UTARA|BARAT|SELATAN|TIMUR)|KEPULAUAN\s+SERIBU)\b/);

                    if (mKota) {
                        hasil.regency = toTitleCase(rapikanTeks(mKota[1]));
                        continue;
                    }
                    if (mJakarta) {
                        hasil.regency = toTitleCase(rapikanTeks(mJakarta[1]));
                        continue;
                    }
                    if (
                        indexProvinsi !== -1 &&
                        i <= indexProvinsi + 2 &&
                        !/\d/.test(upper) &&
                        !/\b(NIK|NAMA|LAHIR|PROVINSI|INDONESIA|REPUBLIK)\b/.test(upper)
                    ) {
                        const bersihWilayah = rapikanTeks(upper).replace(/[^A-Z\s.'-]/g, '').trim();
                        if (bersihWilayah.length >= 4) {
                            hasil.regency = toTitleCase(bersihWilayah);
                            continue;
                        }
                    }
                }

                if (!hasil.nomor_identitas) {
                    if (/\bNIK\b/.test(upper)) {
                        const afterNik = upper.replace(/.*?\bNIK\b\s*[:;=|\-]*/, '');
                        const normalized = koreksiDigitNIK(afterNik).replace(/[^\d]/g, '');
                        if (normalized.length >= 16) {
                            hasil.nomor_identitas = normalized.slice(0, 16);
                            continue;
                        }
                    } else {
                        const rawNik = upper.match(/\b[\dOIQZLSGB]{16}\b/);
                        if (rawNik && (rawNik[0].match(/\d/g) || []).length >= 12) {
                            hasil.nomor_identitas = koreksiDigitNIK(rawNik[0]);
                            continue;
                        }
                    }
                }

                if (!hasil.nama_lengkap && /\bNAMA\b/.test(upper) && !/DARURAT/.test(upper)) {
                    const after = line.replace(/^.*?\bNAMA\b/i, '');
                    const bersih = rapikanTeks(after).replace(/[^A-Za-z\s.'-]/g, '');
                    if (bersih.length >= 2) hasil.nama_lengkap = toTitleCase(bersih);
                    continue;
                }

                if (!hasil.tempat_lahir && /LAHIR/.test(upper)) {
                    const after = rapikanTeks(line.replace(/^.*?\bLAHIR\b/i, ''));
                    const ttl = after.match(/^([A-Za-z\s.'-]+?)[,;:\s]+(\d{2})[\s\-/.](\d{2})[\s\-/.](\d{4})/);
                    if (ttl) {
                        hasil.tempat_lahir = toTitleCase(rapikanTeks(ttl[1]));
                        const tgl = parseTanggal(`${ttl[2]}/${ttl[3]}/${ttl[4]}`);
                        if (tgl) hasil.tanggal_lahir = tgl;
                    }
                    continue;
                }

                if (/KELAMIN|LAKI|PEREMPUAN/.test(upper) && !hasil.jenis_kelamin) {
                    if (/PEREMPUAN/.test(upper)) hasil.jenis_kelamin = 'P';
                    else if (/LAKI/.test(upper)) hasil.jenis_kelamin = 'L';
                }

                if (!hasil.golda && /DARAH/.test(upper)) {
                    const gm = upper.match(/DARAH\s*[:;=|]*\s*(AB|A|B|O|0|-)(?=\s|$|[^A-Z])/);
                    if (gm) hasil.golda = gm[1] === '0' ? 'O' : gm[1];
                }

                if (!alamatJalan && /\bALAMAT\b/.test(upper)) {
                    alamatJalan = rapikanTeks(line.replace(/^.*?\bALAMAT\b/i, ''));
                    continue;
                }

                if (!rtRw && /\bRT\s*\/?\s*RW\b/.test(upper)) {
                    const rm = upper.match(/\bRT\s*\/?\s*RW\b\s*[:;=|\-]*\s*([\d]{1,3}\s*[/\-]\s*[\d]{1,3})/);
                    if (rm) rtRw = rm[1].replace(/\s+/g, '');
                    continue;
                }

                if (!hasil.village && /(KEL\s*\/?\s*DESA|KELURAHAN|\bDESA\b)/.test(upper)) {
                    const after = line.replace(/^.*?(?:KEL\s*\/?\s*DESA|KELURAHAN|\bDESA\b)/i, '');
                    const bersih = rapikanTeks(after).replace(/[^A-Za-z\s.'-]/g, '');
                    if (bersih.length >= 2) hasil.village = toTitleCase(bersih);
                    continue;
                }

                if (!hasil.district && /KECAMATAN/.test(upper)) {
                    const after = line.replace(/^.*?\bKECAMATAN\b/i, '');
                    const bersih = rapikanTeks(after).replace(/[^A-Za-z\s.'-]/g, '');
                    if (bersih.length >= 2) hasil.district = toTitleCase(bersih);
                    continue;
                }
            }

            if (alamatJalan) {
                hasil.alamat = toTitleCase(alamatJalan) + (rtRw ? `, RT/RW ${rtRw}` : '');
            }
            return hasil;
        }

        function cekApakahKTP(teksMentah, hasil) {
            const upper = (teksMentah || '').toUpperCase();
            if (/SURAT\s*IZIN\s*MENGEMUDI/.test(upper)) return { valid: false, alasan: 'Foto terdeteksi sebagai SIM, bukan KTP.' };
            if (/\bKARTU\s*KELUARGA\b/.test(upper)) return { valid: false, alasan: 'Foto terdeteksi sebagai KK, bukan KTP.' };
            if (/\bPASSPORT\b|\bPASPOR\b|\bIMIGRASI\b/.test(upper)) return { valid: false, alasan: 'Foto terdeteksi sebagai Paspor, bukan KTP.' };

            const ciriKTP = [
                /PROVINSI/, /KABUPATEN|KOTA/, /\bNIK\b/, /\bNAMA\b/, /LAHIR/,
                /JENIS\s*KELAMIN|LAKI|PEREMPUAN/, /ALAMAT/, /RT\s*\/?\s*RW/,
                /KEL\s*\/?\s*DESA|KELURAHAN|\bDESA\b/, /KECAMATAN/,
                /AGAMA/, /STATUS\s*PERKAWINAN|KAWIN/, /PEKERJAAN/,
                /KEWARGANEGARAAN|\bWNI\b/, /BERLAKU\s*HINGGA|SEUMUR\s*HIDUP/,
            ];
            const ciriKuat = [
                /PROVINSI/, /\bNIK\b/, /RT\s*\/?\s*RW/, /AGAMA/,
                /STATUS\s*PERKAWINAN|KAWIN/, /KEWARGANEGARAAN|\bWNI\b/, /BERLAKU\s*HINGGA|SEUMUR\s*HIDUP/,
            ];

            const skor = ciriKTP.reduce((j, rx) => j + (rx.test(upper) ? 1 : 0), 0);
            const punyaKuat = ciriKuat.some((rx) => rx.test(upper));
            const punyaNIK = Boolean(hasil.nomor_identitas && /^\d{16}$/.test(hasil.nomor_identitas));

            if ((skor >= 4 || (punyaNIK && skor >= 3)) && punyaKuat) return { valid: true, alasan: '' };
            return { valid: false, alasan: 'Gambar tidak terdeteksi sebagai KTP. Unggah foto KTP yang lurus, terang, dan tidak silau.' };
        }

        async function jalankanScanKtp(file) {
            if (sedangScan || !file) return;

            if (typeof Tesseract === 'undefined') {
                ktpTervalidasi = false;
                lewatiLock = true;
                perbaruiTampilanKunci();
                setStatus('Mesin pembaca KTP gagal dimuat (cek koneksi internet). Kamu tetap bisa isi manual.', 'warning');
                return;
            }

            sedangScan = true;
            ktpTervalidasi = false;
            dataKtp = {};
            bersihkanSemuaIndikator();
            if (btnSubmit) btnSubmit.disabled = true;
            let worker = null;

            try {
                setStatus('Memproses foto KTP...', 'normal', 0.08);
                const gambarSiap = await praprosesGambar(file);

                setStatus('Memindai KTP otomatis...', 'normal', 0.18);
                worker = await Tesseract.createWorker('ind', 1, {
                    logger: (m) => {
                        if (m.status === 'recognizing text') {
                            const pct = Math.round((0.4 + m.progress * 0.6) * 100);
                            setStatus(`Memindai KTP otomatis... ${pct}%`, 'normal', 0.4 + m.progress * 0.6);
                        } else if (m.progress) {
                            setStatus('Menyiapkan pembacaan KTP...', 'normal', m.progress * 0.4);
                        }
                    }
                });

                const { data } = await worker.recognize(gambarSiap);
                const teksMentah = (data && data.text) ? data.text : '';
                const hasil = parseTeksKTP(teksMentah);
                const cek = cekApakahKTP(teksMentah, hasil);

                if (!cek.valid) {
                    ktpTervalidasi = false;
                    resetPreviewKtp();
                    perbaruiTampilanKunci();
                    setStatus('Ditolak: ' + cek.alasan, 'error');
                    return;
                }

                ktpTervalidasi = true;
                dataKtp = { ...hasil };

                let terisiOtomatis = 0;
                let adaBeda = 0;

                KTP_COMPARE_FIELDS.forEach((id) => {
                    const el = document.getElementById(id);
                    if (!el || !dataKtp[id]) return;

                    if (!(el.value || '').trim()) {
                        el.value = dataKtp[id];
                        if (el.value !== '') terisiOtomatis++;
                    }
                    if (!cekKecocokanField(id)) adaBeda++;
                });

                perbaruiTampilanKunci();
                await cariKodePosOtomatis(false);

                if (adaBeda > 0) {
                    setStatus(
                        `KTP terdeteksi. ${adaBeda} kolom berbeda dari KTP dan ditandai merah — silakan cek kembali.`,
                        'warning'
                    );
                } else if (terisiOtomatis > 0) {
                    setStatus(
                        `KTP terdeteksi! ${terisiOtomatis} kolom terisi otomatis. Periksa kembali lalu lengkapi sisa data.`,
                        'success'
                    );
                } else {
                    setStatus(
                        'KTP terdeteksi, tetapi teks kurang jelas. Silakan lengkapi atau sesuaikan data secara manual.',
                        'warning'
                    );
                }
            } catch (err) {
                console.error(err);
                ktpTervalidasi = false;
                resetPreviewKtp();
                perbaruiTampilanKunci();
                setStatus('Gagal memindai KTP. Cek koneksi internet lalu unggah ulang.', 'error');
            } finally {
                if (worker) {
                    try { await worker.terminate(); } catch (_) {}
                }
                sedangScan = false;
                if (btnSubmit) btnSubmit.disabled = false;
            }
        }

        function prosesFileKtp(file) {
            if (!file) {
                ktpTervalidasi = false;
                dataKtp = {};
                resetPreviewKtp();
                bersihkanSemuaIndikator();
                isiDatalistKodePos([]);
                setStatusKodePos('');
                perbaruiTampilanKunci();
                setStatus('Tips: ambil foto lurus, terang, dan tanpa pantulan lampu agar terbaca akurat.', 'normal');
                return;
            }

            if (!TIPE_GAMBAR_VALID.includes(file.type) || file.size > MAKS_UKURAN_FILE) {
                ktpTervalidasi = false;
                dataKtp = {};
                resetPreviewKtp();
                bersihkanSemuaIndikator();
                perbaruiTampilanKunci();
                setStatus('File ditolak. Gunakan JPG, PNG, atau WEBP maksimal 5MB.', 'error');
                return;
            }

            tampilkanPreviewKtp(file);
            jalankanScanKtp(file);
        }

        if (inputKtp) {
            inputKtp.addEventListener('change', function () {
                prosesFileKtp(this.files && this.files[0]);
            });
        }

        if (dropzone && inputKtp) {
            ['dragenter', 'dragover'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-[#103b26]', 'bg-emerald-50');
                });
            });
            ['dragleave', 'drop'].forEach((evt) => {
                dropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('bg-emerald-50');
                    if (!previewKtp.src) dropzone.classList.remove('border-[#103b26]');
                });
            });
            dropzone.addEventListener('drop', (e) => {
                const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
                if (!file) return;
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    inputKtp.files = dt.files;
                } catch (_) {}
                prosesFileKtp(file);
            });
        }

        if (btnIsiManual) {
            btnIsiManual.addEventListener('click', () => {
                lewatiLock = true;
                perbaruiTampilanKunci();
            });
        }

        if (inputFotoDiri && previewDiri) {
            inputFotoDiri.addEventListener('change', function () {
                const file = this.files && this.files[0];
                if (!file) {
                    previewDiri.src = '';
                    previewDiri.classList.add('hidden');
                    if (avatarIcon) avatarIcon.classList.remove('hidden');
                    return;
                }
                if (!TIPE_GAMBAR_VALID.includes(file.type) || file.size > MAKS_UKURAN_FILE) {
                    alert('Foto diri harus JPG, PNG, atau WEBP maksimal 5MB.');
                    this.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = (e) => {
                    previewDiri.src = e.target.result;
                    previewDiri.classList.remove('hidden');
                    if (avatarIcon) avatarIcon.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        }

        if (formOperator) {
            formOperator.addEventListener('submit', (e) => {
                if (sedangScan) {
                    e.preventDefault();
                    setStatus('Tunggu sebentar, proses scan KTP belum selesai.', 'warning');
                    if (cardKtp) cardKtp.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }

        perbaruiTampilanKunci();
    })();
</script>
@endsection
