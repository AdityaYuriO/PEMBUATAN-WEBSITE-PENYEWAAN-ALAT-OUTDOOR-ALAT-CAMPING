<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Akun Penyewa — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <!-- Fonts: Plus Jakarta Sans & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome & SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        script: ['"Caveat"', 'cursive'],
                    },
                    colors: {
                        alpine: {
                            navy: '#0B2347',
                            dark: '#0F172A',
                            blue: '#1565D8',
                            blueDark: '#0B4AB8',
                            blueHover: '#0F4FB5',
                            ice: '#EEF2F7',
                            iceSoft: '#F4F6FA',
                            iceBorder: '#CBD5E1',
                            line: '#E2E8F0',
                            lineSoft: '#F1F5F9',
                        }
                    },
                    boxShadow: {
                        card: '0 18px 45px rgba(11, 35, 71, 0.08)',
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #EEF2F7; }
        ::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94A3B8; }
        select:disabled { background-color: #EEF2F7; color: #94A3B8; cursor: not-allowed; }
    </style>
</head>
<body class="bg-alpine-iceSoft text-slate-800 font-sans antialiased selection:bg-alpine-blue selection:text-white min-h-screen flex flex-col">

    <!-- ==================== NAVBAR STICKY ==================== -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent" class="w-9 h-9 rounded-full object-cover border border-alpine-line bg-white">
                <div>
                    <span class="text-base sm:text-lg font-extrabold text-alpine-navy tracking-tight block leading-none">RimbaRent</span>
                    <span class="text-[9px] font-bold tracking-[0.18em] text-alpine-blue uppercase">Pendaftaran Penyewa</span>
                </div>
            </a>

            <div class="flex items-center gap-2">
                <a href="{{ route('halaman.pengunjung') }}" class="hidden sm:inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-alpine-navy px-3.5 py-2 rounded-full hover:bg-alpine-ice transition">
                    <i class="fa-solid fa-house text-[11px]"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('halaman.login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-alpine-navy bg-alpine-ice hover:bg-alpine-blue hover:text-white px-4 py-2 rounded-full transition-colors shrink-0">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Login</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ==================== MAIN CONTAINER ==================== -->
    <main class="flex-1 w-full max-w-4xl mx-auto px-4 sm:px-6 py-6 sm:py-9 space-y-6">

        <!-- Hero Banner Header -->
        <section class="relative overflow-hidden rounded-3xl bg-alpine-navy text-white p-6 sm:p-8 shadow-card">
            <img src="{{ asset('images/hero-camping.jpg') }}" alt="Camping RimbaRent" class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
            <div class="absolute inset-0 bg-gradient-to-br from-[#06182F]/90 via-alpine-navy/85 to-alpine-blue/55"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold text-sky-100 mb-3">
                        <i class="fa-solid fa-compass"></i> Akun Penyewa Outdoor
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">Daftar Akun Penyewa</h1>
                    <p class="text-xs sm:text-sm text-slate-200/90 mt-1.5 leading-relaxed">
                        Lengkapi data diri, alamat domisili, kontak darurat, dan verifikasi identitas agar proses sewa alat makin aman & cepat.
                    </p>
                </div>

                <!-- Ringkasan Step Pills -->
                <div class="flex flex-wrap md:flex-col gap-2 shrink-0">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">1</span>
                        Data Pribadi
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">2</span>
                        Alamat & Darurat
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">3</span>
                        Verifikasi KTP
                    </span>
                </div>
            </div>
        </section>

        <!-- Form Card -->
        <div class="w-full bg-white rounded-3xl shadow-card border border-alpine-line p-5 sm:p-8 lg:p-10">

            <form id="formRegistrasi" class="space-y-8" method="post" action="{{ route('registrasi.customer') }}" enctype="multipart/form-data">
                @csrf

                <!-- Fallback Alert Box -->
                @if (session('error') || $errors->any())
                    <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5 shrink-0"></i>
                            <div class="flex-1">
                                <p class="font-bold mb-1">Terjadi kesalahan saat pendaftaran:</p>
                                @if (session('error'))
                                    <p class="text-xs font-medium">{{ session('error') }}</p>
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
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Data Pribadi &amp; Akun</h2>
                            <p class="text-[11px] text-slate-500">Pastikan nama dan tanggal lahir sesuai kartu identitas resmi.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap (Sesuai Kartu Identitas) <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('nama_lengkap') }}" name="nama_lengkap" required placeholder="Contoh: Raka Pratama"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Panggilan <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('nama_panggilan') }}" name="nama_panggilan" required placeholder="Contoh: Raka"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir <span class="text-rose-500">*</span></label>
                            <input type="date" value="{{ old('tanggal_lahir') }}" name="tanggal_lahir" required
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm text-slate-700 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('tempat_lahir') }}" name="tempat_lahir" required placeholder="Contoh: Bandung"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm text-slate-700 transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select name="jenis_kelamin" required
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm text-slate-700 transition-all">
                                <option value="" selected disabled>Pilih Jenis Kelamin</option>
                                <option value="L" {{ old('jenis_kelamin') == "L" ? 'selected' : '' }}>Laki-Laki</option>
                                <option value="P" {{ old('jenis_kelamin') == "P" ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor WhatsApp Aktif <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ old('no_tel') }}" name="no_tel" minlength="10" maxlength="13" required placeholder="081234567890"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Golongan Darah <span class="text-rose-500">*</span></label>
                            <select name="golda" required
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm text-slate-700 transition-all">
                                <option value="" selected disabled>Pilih Golongan Darah</option>
                                <option value="A" {{ old('golda') == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ old('golda') == 'B' ? 'selected' : '' }}>B</option>
                                <option value="AB" {{ old('golda') == 'AB' ? 'selected' : '' }}>AB</option>
                                <option value="O" {{ old('golda') == 'O' ? 'selected' : '' }}>O</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                            <input type="email" value="{{ old('email') }}" name="email" required placeholder="nama@email.com"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div class="relative">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Buat Kata Sandi <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="password" value="{{ old('sandi1') }}" name="sandi1" id="pass1" required placeholder="Minimal 8 karakter"
                                       class="w-full px-4 py-3 pr-11 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                                <i class="fa-regular fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 cursor-pointer hover:text-alpine-blue transition-colors" onclick="togglePassword('pass1', this)"></i>
                            </div>
                        </div>
                        <div class="relative">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Ulangi Kata Sandi <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <input type="password" value="{{ old('sandi2') }}" name="sandi2" id="pass2" required placeholder="Ketik ulang kata sandi"
                                       class="w-full px-4 py-3 pr-11 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                                <i class="fa-regular fa-eye absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 cursor-pointer hover:text-alpine-blue transition-colors" onclick="togglePassword('pass2', this)"></i>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 2: ALAMAT DOMISILI & KONTAK DARURAT -->
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Alamat Domisili &amp; Kontak Darurat</h2>
                            <p class="text-[11px] text-slate-500">Digunakan untuk perhitungan jarak basecamp & keamanan darurat selama pendakian.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi <span class="text-rose-500">*</span></label>
                            <select name="province" id="province" required
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm outline-none focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all">
                                <option value="">Pilih Provinsi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kota/Kabupaten <span class="text-rose-500">*</span></label>
                            <select name="regency" id="regency" required disabled
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm outline-none focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all">
                                <option value="">Pilih Kota/Kabupaten</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan <span class="text-rose-500">*</span></label>
                            <select name="district" id="district" required disabled
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm outline-none focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all">
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Desa/Kelurahan <span class="text-rose-500">*</span></label>
                            <select name="village" id="village" required disabled
                                    class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm outline-none focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all">
                                <option value="">Pilih Desa/Kelurahan</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Pos <span class="text-rose-500">*</span></label>
                            <input type="text" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="{{ old('kode_pos') }}" name="kode_pos" required placeholder="40132"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm outline-none focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-rose-500">*</span></label>
                        <textarea rows="2" name="alamat" required placeholder="Jl. Cinta Damai No. 28 RT 04 RW 11, Kali Asin, Kec. Coblong, Kota Bandung"
                                  class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm resize-none transition-all">{{ old('alamat') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kontak Darurat <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('nama_kontak_darurat') }}" name="nama_kontak_darurat" required placeholder="Nama keluarga / wali"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Hubungan Kontak Darurat <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('hub_kontak_darurat') }}" name="hub_kontak_darurat" required placeholder="Contoh: Orang Tua / Kakak"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon Darurat <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('no_tel_kontak_darurat') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" inputmode="numeric" minlength="10" name="no_tel_kontak_darurat" maxlength="13" required placeholder="081234567890"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                    </div>
                </section>

                <!-- SECTION 3: VERIFIKASI IDENTITAS -->
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">3</span>
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Verifikasi Identitas</h2>
                            <p class="text-[11px] text-slate-500">Pilih dokumen jaminan identitas yang aktif saat pengambilan alat.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 mb-5">
                        <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-full border border-alpine-iceBorder bg-alpine-iceSoft/60 hover:border-alpine-blue cursor-pointer transition has-[:checked]:bg-alpine-ice has-[:checked]:border-alpine-blue">
                            <input type="radio" name="identitas" value="ktp" {{ old('identitas', 'ktp') == 'ktp' ? 'checked' : '' }} class="w-4 h-4 text-alpine-blue focus:ring-alpine-blue accent-alpine-blue border-alpine-iceBorder" onchange="updateIdForm('ektp')">
                            <span class="text-xs sm:text-sm font-bold text-alpine-navy">KTP (e-KTP)</span>
                        </label>
                        <label class="flex items-center gap-2.5 px-4 py-2.5 rounded-full border border-alpine-iceBorder bg-alpine-iceSoft/60 hover:border-alpine-blue cursor-pointer transition has-[:checked]:bg-alpine-ice has-[:checked]:border-alpine-blue">
                            <input type="radio" name="identitas" value="pelajar" {{ old('identitas') == 'pelajar' ? 'checked' : '' }} class="w-4 h-4 text-alpine-blue focus:ring-alpine-blue accent-alpine-blue border-alpine-iceBorder" onchange="updateIdForm('pelajar')">
                            <span class="text-xs sm:text-sm font-bold text-alpine-navy">Kartu Pelajar / Mahasiswa</span>
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
                        <div>
                            <label id="label_id_number" class="block text-xs font-bold text-slate-700 mb-1.5">Nomor NIK / NISN <span class="text-rose-500">*</span></label>
                            <input type="text" value="{{ old('nomor_identitas') }}" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')" name="nomor_identitas" minlength="10" maxlength="16" required placeholder="Masukkan nomor identitas"
                                   class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none text-sm transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs font-bold text-slate-700 mb-2">1. Foto KTP / Kartu Pelajar</p>
                            <label class="flex flex-col items-center justify-center w-full h-36 border-2 border-alpine-iceBorder border-dashed rounded-3xl cursor-pointer bg-alpine-iceSoft/50 hover:bg-alpine-ice hover:border-alpine-blue transition-colors relative">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <div class="w-11 h-11 bg-alpine-ice rounded-full flex items-center justify-center mb-2 text-alpine-blue">
                                        <i class="fa-solid fa-id-card text-base"></i>
                                    </div>
                                    <p class="mb-1 text-xs text-slate-600 font-semibold" id="file-name-ktp">Unggah Foto KTP / Kartu Pelajar (Maks. 2 MB)</p>
                                    <p class="text-[10px] text-slate-400">Pastikan teks & nomor identitas terbaca jelas</p>
                                </div>
                                <input type="file" name="foto_identitas" class="hidden" onchange="updateFileName(this, 'file-name-ktp')" />
                            </label>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-slate-700 mb-2">2. Foto Selfie Memegang Kartu</p>
                            <label class="flex flex-col items-center justify-center w-full h-36 border-2 border-alpine-iceBorder border-dashed rounded-3xl cursor-pointer bg-alpine-iceSoft/50 hover:bg-alpine-ice hover:border-alpine-blue transition-colors relative">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-4">
                                    <div class="w-11 h-11 bg-alpine-ice rounded-full flex items-center justify-center mb-2 text-alpine-blue">
                                        <i class="fa-solid fa-camera text-base"></i>
                                    </div>
                                    <p class="mb-1 text-xs text-slate-600 font-semibold" id="file-name-selfie">Unggah Foto Selfie (Maks. 2 MB)</p>
                                    <p class="text-[10px] text-slate-400">Wajah & kartu identitas terlihat jelas</p>
                                </div>
                                <input type="file" name="foto_diri" class="hidden" onchange="updateFileName(this, 'file-name-selfie')" />
                            </label>
                        </div>
                    </div>
                </section>

                <!-- CHECKBOX AGREEMENTS -->
                <div class="space-y-3 mt-6 bg-alpine-iceSoft p-4 sm:p-5 rounded-2xl border border-alpine-line">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat1" required checked class="mt-0.5 w-4 h-4 text-alpine-blue rounded border-alpine-iceBorder focus:ring-alpine-blue accent-alpine-blue">
                        <span class="text-xs text-slate-600 leading-relaxed">Saya menyatakan bahwa data di atas benar. Saya telah membaca, memahami, dan menyetujui <a href="#" class="font-bold text-alpine-blue hover:underline">Syarat &amp; Ketentuan RimbaRent</a>.</span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat2" required checked class="mt-0.5 w-4 h-4 text-alpine-blue rounded border-alpine-iceBorder focus:ring-alpine-blue accent-alpine-blue">
                        <span class="text-xs text-slate-600 leading-relaxed">Saya menyetujui pemrosesan data pribadi untuk keperluan verifikasi dan pengelolaan akun.</span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" value="1" name="syarat3" required checked class="mt-0.5 w-4 h-4 text-alpine-blue rounded border-alpine-iceBorder focus:ring-alpine-blue accent-alpine-blue">
                        <span class="text-xs text-slate-600 leading-relaxed">Saya bertanggung jawab penuh atas alat yang disewa dan wajib merawat serta mengembalikannya tepat waktu.</span>
                    </label>
                </div>

                <!-- TOMBOL AKSI: KEMBALI & DAFTAR -->
                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <a href="{{ route('halaman.login') }}" class="w-full sm:w-1/3 order-2 sm:order-1 inline-flex items-center justify-center gap-2 border border-alpine-iceBorder hover:bg-alpine-iceSoft text-slate-700 font-bold py-3.5 rounded-full transition-colors text-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i> Kembali
                    </a>
                    <button type="submit" id="btnDaftar" class="w-full sm:w-2/3 order-1 sm:order-2 bg-alpine-blue hover:bg-alpine-blueHover text-white font-bold py-3.5 rounded-full transition-all shadow-lg shadow-alpine-blue/25 text-sm">
                        Daftar &amp; Kirim Verifikasi Akun
                    </button>
                </div>
            </form>

            <!-- FOOTER LINK -->
            <div class="text-center mt-7 pt-6 border-t border-alpine-line space-y-2">
                <p class="text-sm text-slate-600">
                    Sudah punya akun RimbaRent? <a href="{{ route('halaman.login') }}" class="font-extrabold text-alpine-blue hover:underline ml-1">Masuk Sekarang</a>
                </p>
                <p class="text-xs text-slate-400">
                    Ingin menawarkan tempat rental anda? <a href="{{ route('halaman.registrasi.owner') }}" class="font-bold text-alpine-navy hover:text-alpine-blue underline">Gabung Jadi Mitra</a>
                </p>
            </div>

        </div>
    </main>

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
                            confirmButtonColor: '#1565D8',
                            cancelButtonColor: '#64748b',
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
                    ? `<p class="text-sm text-slate-700">${escapeHtml(errorList[0])}</p>`
                    : `<ul class="text-left text-sm text-slate-700 list-disc pl-5 space-y-1">${errorList.map(msg => `<li>${escapeHtml(msg)}</li>`).join('')}</ul>`;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Registrasi Gagal',
                        html: htmlContent,
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#1565D8'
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
                labelNum.innerHTML = 'Nomor NIK (e-KTP) <span class="text-rose-500">*</span>';
                inputNum.placeholder = '3273010405060008';
            } else {
                labelNum.innerHTML = 'Nomor NISN (Kartu Pelajar) <span class="text-rose-500">*</span>';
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
                fileNameDisplay.innerHTML = `<i class="fa-solid fa-check-circle text-emerald-500 mb-1"></i><br><span class="text-alpine-navy font-extrabold">${escapeHtml(fileName)}</span>`;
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
