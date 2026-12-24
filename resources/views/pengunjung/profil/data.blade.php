@extends('layouts.navprof')

@section('title', 'Ubah Profil — RimbaRent')

@section('page_title', 'Ubah Profil')
@section('page_subtitle', 'Lengkapi data diri Anda dengan benar untuk kelancaran proses penyewaan.')

@section('content')
<div class="space-y-6">

    @if (session('success'))
        <div class="px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-bold text-emerald-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-bold text-rose-700">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Form Start -->
    <form action="{{ route('ubah.profil.cus') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- ================= CARD 1: DATA DIRI & FOTO PROFIL ================= -->
        <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-alpine-iceSoft/60">
                <h2 class="text-sm font-extrabold text-alpine-dark flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </span>
                    Data Pribadi &amp; Foto Profil
                </h2>
            </div>

            <div class="p-5 sm:p-6 space-y-6">
                <!-- UPLOAD FOTO DIRI & PREVIEW -->
                <div class="flex flex-col sm:flex-row items-center gap-5 p-4 sm:p-5 bg-alpine-iceSoft rounded-3xl border border-alpine-line">
                    <div class="relative shrink-0">
                        <img id="avatarPreview"
                             src="{{ !empty($customer->foto_diri) ? asset('storage/' . $customer->foto_diri) : 'https://ui-avatars.com/api/?name=' . urlencode($customer->nama_lengkap ?? 'User') . '&background=0B2347&color=fff' }}"
                             alt="Foto Profil"
                             class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <label class="block text-xs font-extrabold text-alpine-dark mb-1">Foto Profil / Diri</label>
                        <p class="text-[11px] text-slate-500 mb-3">Format JPG, JPEG, atau PNG. Maksimal 2MB.</p>
                        <label class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-alpine-line text-alpine-navy text-xs font-bold hover:bg-alpine-ice hover:text-alpine-blue cursor-pointer transition shadow-sm">
                            <svg class="w-4 h-4 text-alpine-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Pilih Foto Baru</span>
                            <input type="file" name="foto_diri" id="avatarInput" class="sr-only" accept="image/*" onchange="previewAvatar(event)">
                        </label>
                    </div>
                </div>

                <!-- Grid Input Data Pribadi -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-alpine-blue">*</span></label>
                        <input type="text" name="nama_lengkap" value="{{ $customer->nama_lengkap }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">User ID</label>
                        <input type="text" name="user_id" value="{{ old('user_id', 'RR-CUST-00123') }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-alpine-iceSoft text-sm text-slate-500 cursor-not-allowed tabular" readonly>
                        <p class="text-[10px] text-slate-400 mt-1">ID unik tidak dapat diubah.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Panggilan <span class="text-alpine-blue">*</span></label>
                        <input type="text" name="nama_panggilan" value="{{ $customer->nama_panggilan }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email <span class="text-alpine-blue">*</span></label>
                        <input type="email" name="email" value="{{ $customer->email }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP / WhatsApp <span class="text-alpine-blue">*</span></label>
                        <input type="tel" name="no_tel" value="{{ trim($customer->no_tel) }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition tabular" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir <span class="text-alpine-blue">*</span></label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $customer->tempat_lahir ?? '') }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir <span class="text-alpine-blue">*</span></label>
                        <input type="date" name="tanggal_lahir" value="{{ $customer->tanggal_lahir }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-alpine-blue">*</span></label>
                        <select name="jenis_kelamin" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white" required>
                            <option value="L" {{ $customer->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ $customer->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Golongan Darah</label>
                        <select name="golda" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white">
                            <option value="">- Pilih Golongan Darah -</option>
                            <option value="A" {{ $customer->golda == 'A' ? 'selected' : '' }}>A</option>
                            <option value="B" {{ $customer->golda == 'B' ? 'selected' : '' }}>B</option>
                            <option value="AB" {{ $customer->golda == 'AB' ? 'selected' : '' }}>AB</option>
                            <option value="O" {{ $customer->golda == 'O' ? 'selected' : '' }}>O</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= CARD 2: ALAMAT LENGKAP ================= -->
        <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-alpine-iceSoft/60">
                <h2 class="text-sm font-extrabold text-alpine-dark flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </span>
                    Alamat Lengkap
                </h2>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi <span class="text-alpine-blue">*</span></label>
                    <select name="province" id="province" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white">
                        <option value="">Pilih Provinsi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kota/Kabupaten <span class="text-alpine-blue">*</span></label>
                    <select name="regency" id="regency" required disabled class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white disabled:bg-alpine-iceSoft disabled:text-slate-400">
                        <option value="">Pilih Kota/Kabupaten</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan <span class="text-alpine-blue">*</span></label>
                    <select name="district" id="district" required disabled class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white disabled:bg-alpine-iceSoft disabled:text-slate-400">
                        <option value="">Pilih Kecamatan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Desa/Kelurahan <span class="text-alpine-blue">*</span></label>
                    <select name="village" id="village" required disabled class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white disabled:bg-alpine-iceSoft disabled:text-slate-400">
                        <option value="">Pilih Desa/Kelurahan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Pos <span class="text-alpine-blue">*</span></label>
                    <input type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ $customer->kode_pos }}" name="kode_pos" required class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition tabular">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Detail (Jalan, RT/RW, No. Rumah) <span class="text-alpine-blue">*</span></label>
                    <textarea name="alamat" rows="3" class="w-full px-4 py-3 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>{{ $customer->alamat }}</textarea>
                </div>
            </div>
        </div>

        <!-- ================= CARD 3: KONTAK DARURAT ================= -->
        <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-alpine-iceSoft/60">
                <h2 class="text-sm font-extrabold text-alpine-dark flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </span>
                    Kontak Darurat
                </h2>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kontak <span class="text-alpine-blue">*</span></label>
                    <input type="text" name="nama_kontak_darurat" value="{{ $customer->nama_kontak_darurat }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Hubungan <span class="text-alpine-blue">*</span></label>
                    <input type="text" name="hub_kontak_darurat" value="{{ $customer->hub_kontak_darurat }}" placeholder="Misal: Ayah, Ibu, Saudara" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP Darurat <span class="text-alpine-blue">*</span></label>
                    <input type="tel" name="no_tel_kontak_darurat" value="{{ $customer->no_tel_kontak_darurat }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition tabular" required>
                </div>
            </div>
        </div>

        <!-- ================= CARD 4: IDENTITAS ================= -->
        <div class="bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">
            <div class="px-5 sm:px-6 py-4 border-b border-slate-100 bg-alpine-iceSoft/60">
                <h2 class="text-sm font-extrabold text-alpine-dark flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                    </span>
                    Identitas Diri
                </h2>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4 sm:space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Identitas <span class="text-alpine-blue">*</span></label>
                        <select name="identitas" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition bg-white" required>
                            <option value="KTP" {{ $customer->identitas == 'KTP' ? 'selected' : '' }}>KTP</option>
                            <option value="Pelajar" {{ $customer->identitas == 'Pelajar' ? 'selected' : '' }}>Pelajar</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor NIK / NISN <span class="text-alpine-blue">*</span></label>
                        <input type="text" name="nomor_identitas" value="{{ $customer->nomor_identitas }}" class="w-full px-4 py-2.5 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition tabular" required>
                    </div>
                </div>

                <!-- Upload Foto Identitas -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Identitas <span class="text-alpine-blue">*</span></label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-3xl hover:border-alpine-blue transition group relative bg-alpine-iceSoft">
                        <div class="space-y-1 text-center">
                            <img id="imgPreview"
                                 src="{{ !empty($customer->foto_identitas) ? asset('storage/' . $customer->foto_identitas) : '' }}"
                                 alt="Preview Identitas"
                                 class="mx-auto h-24 object-contain {{ empty($customer->foto_identitas) ? 'hidden' : '' }} mb-3 rounded-2xl border border-slate-200 bg-white">

                            <svg id="uploadIcon" class="mx-auto h-10 w-10 text-slate-400 group-hover:text-alpine-blue transition {{ !empty($customer->foto_identitas) ? 'hidden' : '' }}" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div id="uploadText" class="flex text-sm text-slate-600 justify-center items-center flex-wrap">
                                <label for="file-upload" class="relative cursor-pointer bg-white rounded-full font-bold text-alpine-blue hover:text-alpine-blueHover focus-within:outline-none px-3 py-1 border border-alpine-line shadow-sm">
                                    <span>Pilih file</span>
                                    <input id="file-upload" name="foto_identitas" type="file" class="sr-only" accept="image/*" onchange="previewImage(event)">
                                </label>
                                <p class="pl-2 py-1 text-xs">atau seret ke sini</p>
                            </div>
                            <p class="text-[10px] text-slate-500">PNG, JPG, JPEG maksimal 2MB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= ACTION BUTTONS ================= -->
        <div class="flex items-center justify-end gap-3 pt-2 pb-8">
            <button type="submit" class="w-full sm:w-auto px-8 py-3 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-sm font-bold shadow-md shadow-blue-700/20 transition cursor-pointer">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
    function previewAvatar(event) {
        const input = event.target;
        const preview = document.getElementById('avatarPreview');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('imgPreview');
        const icon = document.getElementById('uploadIcon');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if(icon) icon.classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // ================= LOGIKA WILAYAH INDONESIA =================
    async function loadWilayah(url, selectId, placeholder) {
        const select = document.getElementById(selectId);
        if (!select) return;

        select.disabled = true;
        select.innerHTML = `<option value="">Memuat...</option>`;

        try {
            const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!response.ok) throw new Error('Gagal mengambil data wilayah (' + response.status + ')');
            const data = await response.json();

            select.innerHTML = `<option value="">${placeholder}</option>`;
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.name;
                option.dataset.id = item.id;
                option.textContent = item.name;
                select.appendChild(option);
            });
            select.disabled = false;
        } catch (error) {
            console.error(error);
            select.innerHTML = `<option value="">Gagal memuat data</option>`;
        }
    }

    function getSelectedId(select) {
        const opt = select.options[select.selectedIndex];
        return opt ? opt.dataset.id : '';
    }

    function resetSelect(select, placeholder) {
        if (!select) return;
        select.innerHTML = `<option value="">${placeholder}</option>`;
        select.disabled = true;
    }

    const province = document.getElementById('province');
    const regency  = document.getElementById('regency');
    const district = document.getElementById('district');
    const village  = document.getElementById('village');

    loadWilayah('/wilayah/provinces', 'province', 'Pilih Provinsi');

    province.addEventListener('change', function () {
        resetSelect(regency, 'Pilih Kota/Kabupaten');
        resetSelect(district, 'Pilih Kecamatan');
        resetSelect(village, 'Pilih Desa/Kelurahan');
        const id = getSelectedId(this);
        if (id) loadWilayah(`/wilayah/regencies/${id}`, 'regency', 'Pilih Kota/Kabupaten');
    });

    regency.addEventListener('change', function () {
        resetSelect(district, 'Pilih Kecamatan');
        resetSelect(village, 'Pilih Desa/Kelurahan');
        const id = getSelectedId(this);
        if (id) loadWilayah(`/wilayah/districts/${id}`, 'district', 'Pilih Kecamatan');
    });

    district.addEventListener('change', function () {
        resetSelect(village, 'Pilih Desa/Kelurahan');
        const id = getSelectedId(this);
        if (id) loadWilayah(`/wilayah/villages/${id}`, 'village', 'Pilih Desa/Kelurahan');
    });
</script>
@endpush
