<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - RimbaRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            dark: '#1f3b2d',
                            light: '#f9f7f0',
                            accent: '#e07a5f',
                            accentHover: '#c9664d'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        select:disabled { background-color: #f3f4f6; cursor: not-allowed; }
    </style>
</head>
<body class="font-sans text-gray-800 bg-brand-light antialiased">

    <div class="min-h-screen flex justify-center py-8 px-4 sm:px-8">
        <div class="w-full max-w-3xl bg-white rounded-2xl shadow-xl p-6 sm:p-10 my-4">

            <!-- Header + Tombol Kembali -->
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Daftar Akun Penyewa</h2>
                    <p class="text-sm text-gray-500">Lengkapi data diri, alamat, kontak darurat, dan verifikasi identitas anda.</p>
                </div>
                <a href="{{ route('halaman.login') }}" class="inline-flex items-center gap-2 text-xs text-gray-500 hover:text-brand-dark bg-gray-100 hover:bg-gray-200 px-3 py-2 rounded-full transition-colors shrink-0">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
            </div>

            <form id="formRegistrasi" class="space-y-8" method="post" action="{{ route('registrasi.customer') }}" enctype="multipart/form-data">
                @csrf

                <!-- Fallback Alert Box -->
                @if (session('error') || $errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-exclamation text-red-500 mt-0.5"></i>
                            <div class="flex-1">
                                <p class="font-semibold mb-1">Terjadi kesalahan saat pendaftaran:</p>
                                @if (session('error'))
                                    <p>{{ session('error') }}</p>
                                @endif
                                @if ($errors->any())
                                    <ul class="list-disc list-inside space-y-1 text-xs mt-1">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- SECTION 1: DATA PRIBADI & AKUN -->
                <div>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">1. Data Pribadi & Akun</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap (Sesuai Kartu Identitas) <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('nama_lengkap') }}" name="nama_lengkap" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Panggilan <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('nama_panggilan') }}" name="nama_panggilan" required  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" value="{{ old('tanggal_lahir') }}" name="tanggal_lahir" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm text-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('tempat_lahir') }}" name="tempat_lahir" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm text-gray-500 transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm text-gray-600 transition-all bg-white">
                                <option value="" selected disabled>Jenis-Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == "L" ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="P" {{ old('jenis_kelamin') == "P" ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp Aktif <span class="text-red-500">*</span></label>
                            <input type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ old('no_tel') }}" name="no_tel" minlength="10" maxlength="13" required  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Golongan Darah <span class="text-red-500">*</span></label>
                            <select name="golda" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm text-gray-600 transition-all bg-white">
                                <option value="" selected disabled>Pilih Golongan Darah</option>
                                <option value="A" {{ old('golda') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('golda') == 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('golda') == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ old('golda') == 'O' ? 'selected' : '' }}>O</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Email <span class="text-red-500">*</span></label>
                            <input type="email" value="{{ old('email') }}" name="email" required placeholder="sri.rahma@gmail.com" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm transition-all">
                        </div>
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Buat Kata Sandi <span class="text-red-500">*</span></label>
                            <input type="password" value="{{ old('sandi1') }}" name="sandi1" id="pass1" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm pr-10 transition-all">
                            <i class="fa-regular fa-eye absolute right-3 top-[38px] text-gray-400 cursor-pointer hover:text-gray-600" onclick="togglePassword('pass1', this)"></i>
                        </div>
                        <div class="relative">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Kata Sandi <span class="text-red-500">*</span></label>
                            <input type="password" value="{{ old('sandi2') }}" name="sandi2" id="pass2" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm pr-10 transition-all">
                            <i class="fa-regular fa-eye absolute right-3 top-[38px] text-gray-400 cursor-pointer hover:text-gray-600" onclick="togglePassword('pass2', this)"></i>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: ALAMAT DOMISILI & KONTAK DARURAT -->
                <div>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">2. Alamat Domisili & Kontak Darurat</h3>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Provinsi <span class="text-red-500">*</span></label>
                            <select name="province" id="province" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:border-brand-accent bg-white">
                                <option value="">Pilih Provinsi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kota/Kabupaten <span class="text-red-500">*</span></label>
                            <select name="regency" id="regency" required disabled class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:border-brand-accent bg-white">
                                <option value="">Pilih Kota/Kabupaten</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kecamatan <span class="text-red-500">*</span></label>
                            <select name="district" id="district" required disabled class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:border-brand-accent bg-white">
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Desa/Kelurahan <span class="text-red-500">*</span></label>
                            <select name="village" id="village" required disabled class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:border-brand-accent bg-white">
                                <option value="">Pilih Desa/Kelurahan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">Kode Pos <span class="text-red-500">*</span></label>
                            <input type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ old('kode_pos') }}" name="kode_pos" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm outline-none focus:border-brand-accent">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea rows="2" name="alamat" required placeholder="Jl. Cinta Damai No. 28 RT 04 RW 11, Kali Asin, Kec. Coblong, Kota Bandung" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent focus:border-brand-accent outline-none text-sm resize-none transition-all">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kontak Darurat <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('nama_kontak_darurat') }}" name="nama_kontak_darurat" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hubungan Kontak Darurat <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('hub_kontak_darurat') }}" name="hub_kontak_darurat" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon Darurat <span class="text-red-500">*</span></label>
                            <input type="text" value="{{ old('no_tel_kontak_darurat') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" inputmode="numeric" minlength="10" name="no_tel_kontak_darurat" maxlength="13" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent outline-none text-sm">
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: VERIFIKASI IDENTITAS -->
                <div>
                    <h3 class="text-xs font-bold text-gray-800 uppercase tracking-wider mb-4 border-b pb-2">3. Identitas</h3>

                    <div class="flex flex-wrap gap-6 mb-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="identitas" value="ktp" {{ old('identitas', 'ktp') == 'ktp' ? 'checked' : '' }} class="w-4 h-4 text-brand-accent focus:ring-brand-accent border-gray-300" onchange="updateIdForm('ektp')">
                            <span class="text-sm font-medium text-gray-700">KTP</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="radio" name="identitas" value="pelajar" {{ old('identitas') == 'pelajar' ? 'checked' : '' }} class="w-4 h-4 text-brand-accent focus:ring-brand-accent border-gray-300" onchange="updateIdForm('pelajar')">
                            <span class="text-sm font-medium text-gray-700">Kartu Pelajar</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label id="label_id_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor NIK/NISN</label>
                            <input type="text" value="{{ old('nomor_identitas') }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" name="nomor_identitas" minlength="10" maxlength="16" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-accent outline-none text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-semibold text-gray-700 mb-2">1. Foto KTP / Kartu Pelajar</p>
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors relative">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mb-2">
                                        <i class="fa-solid fa-id-card text-red-400"></i>
                                    </div>
                                    <p class="mb-1 text-xs text-gray-500 font-medium" id="file-name-ktp">Unggah Foto KTP / Kartu Pelajar (Maks. 2 MB)</p>
                                    <p class="text-[10px] text-gray-400">Pastikan wajah & informasi terbaca</p>
                                </div>
                                <input type="file" name="foto_identitas" class="hidden" onchange="updateFileName(this, 'file-name-ktp')" />
                            </label>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-gray-700 mb-2">2. Foto Selfie Memegang Kartu</p>
                            <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors relative">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mb-2">
                                        <i class="fa-solid fa-camera text-blue-400"></i>
                                    </div>
                                    <p class="mb-1 text-xs text-gray-500 font-medium" id="file-name-selfie">Unggah Foto Selfie (Maks. 2 MB)</p>
                                    <p class="text-[10px] text-gray-400">Wajah & kartu identitas terlihat jelas</p>
                                </div>
                                <input type="file" name="foto_diri" class="hidden" onchange="updateFileName(this, 'file-name-selfie')" />
                            </label>
                        </div>
                    </div>
                </div>

                <!-- CHECKBOX AGREEMENTS -->
                <div class="space-y-3 mt-6 bg-gray-50 p-4 rounded-lg border border-gray-100">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat1" required checked class="mt-1 w-4 h-4 text-brand-accent rounded border-gray-300 focus:ring-brand-accent">
                        <span class="text-xs text-gray-600 leading-relaxed">Saya menyatakan bahwa data di atas benar. Saya telah membaca, memahami, dan menyetujui <a href="#" class="font-semibold text-brand-dark hover:underline">Syarat & Ketentuan RimbaRent</a>.</span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat2" required checked class="mt-1 w-4 h-4 text-brand-accent rounded border-gray-300 focus:ring-brand-accent">
                        <span class="text-xs text-gray-600 leading-relaxed">Saya menyetujui pemrosesan data pribadi untuk keperluan verifikasi dan pengelolaan akun.</span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat3" required checked class="mt-1 w-4 h-4 text-brand-accent rounded border-gray-300 focus:ring-brand-accent">
                        <span class="text-xs text-gray-600 leading-relaxed">Saya bertanggung jawab penuh atas alat yang disewa dan wajib merawat serta mengembalikannya tepat waktu.</span>
                    </label>
                </div>

                <!-- TOMBOL AKSI: KEMBALI & DAFTAR -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('halaman.login') }}" class="w-full sm:w-1/3 order-2 sm:order-1 inline-flex items-center justify-center gap-2 border-2 border-gray-300 hover:border-gray-400 text-gray-600 hover:text-gray-800 font-semibold py-3.5 rounded-lg transition-colors text-sm">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                    <button type="submit" id="btnDaftar" class="w-full sm:w-2/3 order-1 sm:order-2 bg-brand-accent hover:bg-brand-accentHover text-white font-bold py-3.5 rounded-lg transition-colors shadow-md text-sm">
                        Daftar & Kirim Verifikasi Akun
                    </button>
                </div>
            </form>

            <!-- DIVIDER -->
            <div class="relative flex py-6 items-center">
                <div class="flex-grow border-t border-gray-300"></div>
                <span class="flex-shrink-0 mx-4 text-xs text-gray-400">Atau daftar cepat dengan</span>
                <div class="flex-grow border-t border-gray-300"></div>
            </div>

            <!-- GOOGLE BUTTON -->
            <button type="button" class="w-full bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold py-3 rounded-lg transition-colors flex items-center justify-center gap-3 shadow-sm text-sm">
                <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
                Daftar dengan Akun Google
            </button>

            <!-- FOOTER LINK -->
            <p class="text-center text-sm text-gray-600 mt-8">
                Sudah punya akun RimbaRent? <a href="{{ route('halaman.login') }}" class="font-bold text-brand-dark hover:text-brand-accent transition-colors">Masuk Sekarang</a>
            </p>
            <p class="text-center text-[10px] text-gray-400 mt-2">
                Ingin menawarkan tempat rental anda? <a href="{{ route('halaman.registrasi.owner') }}" class="underline hover:text-gray-600">Gabung Jadi Mitra</a>
            </p>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('formRegistrasi');
            let isConfirmedSubmit = false;

            if (form) {
                form.addEventListener('submit', function (e) {
                    if (isConfirmedSubmit) {
                        return;
                    }

                    e.preventDefault();

                    if (!form.checkValidity()) {
                        form.reportValidity();
                        return;
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'question',
                            title: 'Konfirmasi Pendaftaran',
                            text: 'Apakah data yang Anda isi sudah benar dan ingin mengirim pendaftaran akun?',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Daftar',
                            cancelButtonText: 'Tidak',
                            confirmButtonColor: '#e07a5f',
                            cancelButtonColor: '#6b7280',
                            reverseButtons: true
                        }).then((result) => {
                            if (result.isConfirmed) {
                                isConfirmedSubmit = true;
                                form.submit();
                            }
                        });
                    } else if (confirm('Apakah data yang Anda isi sudah benar dan ingin mengirim pendaftaran akun?')) {
                        isConfirmedSubmit = true;
                        form.submit();
                    }
                });
            }

            @if (session('error') || $errors->any())
                @php
                    $errorMessages = [];
                    if (session('error')) {
                        $errorMessages[] = session('error');
                    }
                    if ($errors->any()) {
                        foreach ($errors->all() as $err) {
                            $errorMessages[] = $err;
                        }
                    }
                @endphp

                const errorList = @json($errorMessages);
                const htmlContent = errorList.length === 1
                    ? `<p class="text-sm text-gray-700">${escapeHtml(errorList[0])}</p>`
                    : `<ul class="text-left text-sm text-gray-700 list-disc pl-5 space-y-1">${errorList.map(msg => `<li>${escapeHtml(msg)}</li>`).join('')}</ul>`;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registrasi Gagal',
                        html: htmlContent,
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#e07a5f'
                    });
                }
            @endif
        });

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = String(text);
            return div.innerHTML;
        }

        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        function updateIdForm(type) {
            const labelNum = document.getElementById('label_id_number');
            const inputNum = labelNum.nextElementSibling;

            if (type === 'ektp') {
                labelNum.innerHTML = 'Nomor NIK (e-KTP)*';
                inputNum.placeholder = '3273010405060008';
            } else {
                labelNum.innerHTML = 'Nomor NISN (Kartu Pelajar)*';
                inputNum.placeholder = '0012345678';
            }
        }

        function updateFileName(input, textId) {
            const fileNameDisplay = document.getElementById(textId);
            if (input.files && input.files.length > 0) {
                let fileName = input.files[0].name;
                if (fileName.length > 25) {
                    fileName = fileName.substring(0, 22) + '...';
                }
                fileNameDisplay.innerHTML = `<i class="fa-solid fa-check-circle text-green-500 mb-1"></i><br><span class="text-brand-dark font-bold">${escapeHtml(fileName)}</span>`;
            } else {
                fileNameDisplay.innerHTML = 'Unggah Foto';
            }
        }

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
</body>
</html>
