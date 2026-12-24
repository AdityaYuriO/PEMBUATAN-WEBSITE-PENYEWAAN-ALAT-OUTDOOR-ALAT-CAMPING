@extends('layouts.owner') {{-- sesuaikan jika nama layout di tambah.blade.php berbeda --}}

@section('title', 'Ubah Operator — RimbaRent')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-6">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('owner.operator') }}"
           class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">
            &larr; Kembali
        </a>
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Ubah Operator</h1>
            <p class="text-sm text-stone-500">Perbarui akun login, biodata, kontak darurat, dan identitas staf operator.</p>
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

    <form action="{{ route('owner.operator.update', $operator->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. Akun Login --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                1. Akun Login
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email (untuk Login) *</label>
                    <input type="email" id="email" name="email" required
                           value="{{ old('email', $operator->email) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-stone-700 mb-1">
                        Password Baru <span class="text-xs text-stone-400">(opsional, kosongkan jika tidak diganti)</span>
                    </label>
                    <input type="password" id="password" name="password"
                           placeholder="Minimal 8 karakter"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-stone-700 mb-1">
                        Konfirmasi Password Baru
                    </label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           placeholder="Ulangi password baru"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
            </div>
        </div>

        {{-- 2. Data Diri --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                2. Data Diri
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required
                           value="{{ old('nama_lengkap', $operator->nama_lengkap) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="nama_panggilan" class="block text-sm font-medium text-stone-700 mb-1">Nama Panggilan *</label>
                    <input type="text" id="nama_panggilan" name="nama_panggilan" required
                           value="{{ old('nama_panggilan', $operator->nama_panggilan) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="tempat_lahir" class="block text-sm font-medium text-stone-700 mb-1">Tempat Lahir *</label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" required
                           value="{{ old('tempat_lahir', $operator->tempat_lahir) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="tanggal_lahir" class="block text-sm font-medium text-stone-700 mb-1">Tanggal Lahir *</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" required
                           value="{{ old('tanggal_lahir', $operator->tanggal_lahir ? \Illuminate\Support\Carbon::parse($operator->tanggal_lahir)->format('Y-m-d') : '') }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="jenis_kelamin" class="block text-sm font-medium text-stone-700 mb-1">Jenis Kelamin *</label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="L" {{ old('jenis_kelamin', $operator->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $operator->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label for="golda" class="block text-sm font-medium text-stone-700 mb-1">Golongan Darah *</label>
                    <select id="golda" name="golda" required
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                        <option value="">-- Pilih Golongan Darah --</option>
                        <option value="A" {{ old('golda', $operator->golda) === 'A' ? 'selected' : '' }}>A</option>
                        <option value="B" {{ old('golda', $operator->golda) === 'B' ? 'selected' : '' }}>B</option>
                        <option value="AB" {{ old('golda', $operator->golda) === 'AB' ? 'selected' : '' }}>AB</option>
                        <option value="O" {{ old('golda', $operator->golda) === 'O' ? 'selected' : '' }}>O</option>
                        <option value="-" {{ old('golda', $operator->golda) === '-' ? 'selected' : '' }}>Tidak Tahu</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- 3. Kontak & Alamat --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                3. Kontak &amp; Alamat
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="no_tel" class="block text-sm font-medium text-stone-700 mb-1">No. Telepon / WA *</label>
                    <input type="text" id="no_tel" name="no_tel" required
                           value="{{ old('no_tel', $operator->no_tel) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="province" class="block text-sm font-medium text-stone-700 mb-1">Provinsi *</label>
                    <input type="text" id="province" name="province" required
                           value="{{ old('province', $operator->province) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="regency" class="block text-sm font-medium text-stone-700 mb-1">Kota / Kabupaten *</label>
                    <input type="text" id="regency" name="regency" required
                           value="{{ old('regency', $operator->regency) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="district" class="block text-sm font-medium text-stone-700 mb-1">Kecamatan *</label>
                    <input type="text" id="district" name="district" required
                           value="{{ old('district', $operator->district) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="village" class="block text-sm font-medium text-stone-700 mb-1">Desa / Kelurahan *</label>
                    <input type="text" id="village" name="village" required
                           value="{{ old('village', $operator->village) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="kode_pos" class="block text-sm font-medium text-stone-700 mb-1">Kode Pos *</label>
                    <input type="text" id="kode_pos" name="kode_pos" required
                           value="{{ old('kode_pos', $operator->kode_pos) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-sm font-medium text-stone-700 mb-1">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" rows="3" required
                              class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">{{ old('alamat', $operator->alamat) }}</textarea>
                </div>
            </div>
        </div>

        {{-- 4. Kontak Darurat --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                4. Kontak Darurat
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="nama_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">Nama Kontak *</label>
                    <input type="text" id="nama_kontak_darurat" name="nama_kontak_darurat" required
                           value="{{ old('nama_kontak_darurat', $operator->nama_kontak_darurat) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="hub_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">Hubungan *</label>
                    <input type="text" id="hub_kontak_darurat" name="hub_kontak_darurat" required
                           value="{{ old('hub_kontak_darurat', $operator->hub_kontak_darurat) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
                <div>
                    <label for="no_tel_kontak_darurat" class="block text-sm font-medium text-stone-700 mb-1">No. Telepon Darurat *</label>
                    <input type="text" id="no_tel_kontak_darurat" name="no_tel_kontak_darurat" required
                           value="{{ old('no_tel_kontak_darurat', $operator->no_tel_kontak_darurat) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>
            </div>
        </div>

        {{-- 5. Identitas & Foto --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="text-base font-bold text-stone-900 mb-4 border-l-4 border-[#103b26] pl-3">
                5. Identitas &amp; Foto
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="identitas" class="block text-sm font-medium text-stone-700 mb-1">Jenis Identitas *</label>
                    <select id="identitas" name="identitas" required
                            class="w-full rounded-xl border border-stone-200 bg-white px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                        <option value="">-- Pilih Jenis Identitas --</option>
                        <option value="KTP" {{ old('identitas', $operator->identitas) === 'KTP' ? 'selected' : '' }}>KTP</option>
                        <option value="SIM" {{ old('identitas', $operator->identitas) === 'SIM' ? 'selected' : '' }}>SIM</option>
                        <option value="Paspor" {{ old('identitas', $operator->identitas) === 'Paspor' ? 'selected' : '' }}>Paspor</option>
                    </select>
                </div>
                <div>
                    <label for="nomor_identitas" class="block text-sm font-medium text-stone-700 mb-1">Nomor Identitas *</label>
                    <input type="text" id="nomor_identitas" name="nomor_identitas" required
                           value="{{ old('nomor_identitas', $operator->nomor_identitas) }}"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2.5 text-sm text-stone-800 focus:outline-none focus:border-[#103b26]">
                </div>

                <div>
                    <label for="foto_identitas" class="block text-sm font-medium text-stone-700 mb-1">
                        Foto Identitas (JPG/PNG/WEBP, maks. 5MB) <span class="text-xs text-stone-400">(opsional)</span>
                    </label>
                    <img id="preview_foto_identitas"
                         src="{{ $operator->foto_identitas ? asset('storage/' . ltrim($operator->foto_identitas, '/')) . '?v=' . ($operator->updated_at?->timestamp ?? time()) : '' }}"
                         alt="Foto Identitas"
                         class="mb-2 h-28 w-44 rounded-xl border border-stone-200 object-cover {{ $operator->foto_identitas ? '' : 'hidden' }}">
                    <p id="label_foto_identitas" class="mb-2 text-xs text-emerald-700 hidden"></p>
                    <input type="file" id="foto_identitas" name="foto_identitas" accept="image/jpeg,image/png,image/webp"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm text-stone-700">
                </div>

                <div>
                    <label for="foto_diri" class="block text-sm font-medium text-stone-700 mb-1">
                        Foto Diri (JPG/PNG/WEBP, maks. 5MB) <span class="text-xs text-stone-400">(opsional)</span>
                    </label>
                    <img id="preview_foto_diri"
                         src="{{ $operator->foto_diri ? asset('storage/' . ltrim($operator->foto_diri, '/')) . '?v=' . ($operator->updated_at?->timestamp ?? time()) : '' }}"
                         alt="Foto Diri"
                         class="mb-2 h-24 w-24 rounded-full border border-stone-200 object-cover {{ $operator->foto_diri ? '' : 'hidden' }}">
                    <p id="label_foto_diri" class="mb-2 text-xs text-emerald-700 hidden"></p>
                    <input type="file" id="foto_diri" name="foto_diri" accept="image/jpeg,image/png,image/webp"
                           class="w-full rounded-xl border border-stone-200 px-3.5 py-2 text-sm text-stone-700">
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('owner.operator') }}"
               class="rounded-xl border border-stone-200 bg-white px-5 py-2.5 text-sm font-medium text-stone-700 hover:bg-stone-50">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-[#103b26] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#0b2a1b]">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    function pasangPreviewFoto(inputId, previewId, labelId) {
        const input = document.getElementById(inputId);
        const preview = document.getElementById(previewId);
        const label = document.getElementById(labelId);

        if (!input || !preview) return;

        input.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                if (label) {
                    label.textContent = 'Ukuran file melebihi 5MB. Pilih file yang lebih kecil.';
                    label.className = 'mb-2 text-xs text-red-600';
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);

            if (label) {
                label.textContent = 'Foto baru siap disimpan: ' + file.name;
                label.className = 'mb-2 text-xs text-emerald-700';
            }
        });
    }

    pasangPreviewFoto('foto_identitas', 'preview_foto_identitas', 'label_foto_identitas');
    pasangPreviewFoto('foto_diri', 'preview_foto_diri', 'label_foto_diri');
</script>
@endsection
