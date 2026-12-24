<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Daftar Owner &amp; Usaha Rental — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <!-- Fonts: Plus Jakarta Sans & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
<body class="bg-alpine-iceSoft font-sans text-slate-800 antialiased min-h-screen flex flex-col selection:bg-alpine-blue selection:text-white">

    <!-- ==================== NAVBAR STICKY ==================== -->
    <nav class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-alpine-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center gap-3">
            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent" class="w-9 h-9 rounded-full object-cover border border-alpine-line bg-white">
                <div>
                    <h1 class="font-extrabold text-base sm:text-lg text-alpine-navy leading-none tracking-tight">RimbaRent</h1>
                    <p class="text-[9px] font-bold text-alpine-blue uppercase tracking-[0.18em] mt-0.5">Mitra Rental Outdoor</p>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                <span class="text-xs font-medium text-slate-500 hidden sm:block">Sudah punya akun owner?</span>
                <a href="{{ route('halaman.pengunjung') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full text-xs font-bold text-slate-600 hover:bg-alpine-ice transition">
                    <i class="fa-solid fa-house text-[11px]"></i>
                    <span>Beranda</span>
                </a>
                <a href="{{ route('halaman.login') }}" class="bg-alpine-ice hover:bg-alpine-blue text-alpine-navy hover:text-white px-5 py-2 rounded-full text-xs font-bold transition-colors">
                    Masuk
                </a>
            </div>
        </div>
    </nav>

    <!-- ==================== POP-UP MODAL SESSION ERROR / VALIDASI ==================== -->
    @if (session('error') || $errors->any())
    <div id="errorPopupModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-alpine-navy/60 backdrop-blur-sm">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl border border-alpine-line overflow-hidden animate-[fadeIn_0.2s_ease-out]">
            <div class="h-2 bg-alpine-blue w-full"></div>

            <div class="p-6">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-rose-50 border border-rose-200 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-rose-500 text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-alpine-navy leading-snug">Gagal Menyimpan Data</h3>
                            <p class="text-xs text-slate-500">Periksa kembali pesan kesalahan dari sistem</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeErrorPopup()" class="w-8 h-8 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-slate-500 flex items-center justify-center transition-colors" aria-label="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="bg-rose-50 border border-rose-200 rounded-2xl p-4 mb-5 max-h-56 overflow-y-auto space-y-2">
                    @if (session('error'))
                        <p class="text-sm font-bold text-rose-600">
                            {{ session('error') }}
                        </p>
                    @endif

                    @if ($errors->any())
                        <ul class="list-disc list-inside text-xs text-rose-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="flex justify-end">
                    <button type="button" onclick="closeErrorPopup()" class="w-full sm:w-auto px-6 py-2.5 bg-alpine-blue hover:bg-alpine-blueHover text-white rounded-full text-xs font-bold shadow-md transition-colors">
                        Mengerti, Periksa Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-9 space-y-6">

        <!-- Hero Header Banner -->
        <section class="relative overflow-hidden rounded-3xl bg-alpine-navy text-white p-6 sm:p-8 shadow-card">
            <img src="{{ asset('images/hero-summit.jpg') }}" alt="Mitra RimbaRent" class="absolute inset-0 w-full h-full object-cover object-center opacity-35">
            <div class="absolute inset-0 bg-gradient-to-br from-[#06182F]/92 via-alpine-navy/85 to-alpine-blue/55"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold text-sky-100 mb-3">
                        <i class="fa-solid fa-store"></i> Pendaftaran Mitra Rental
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">Daftar Akun Owner &amp; Usaha Rental</h2>
                    <p class="text-xs sm:text-sm text-slate-200/90 mt-1.5 leading-relaxed">
                        Lengkapi formulir di bawah ini untuk mendaftarkan profil pemilik dan basecamp rental alat outdoor Anda di RimbaRent.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">1</span>
                        Data Owner
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">2</span>
                        Domisili
                    </span>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-semibold backdrop-blur-sm">
                        <span class="w-4 h-4 rounded-full bg-alpine-blue text-white text-[10px] font-extrabold flex items-center justify-center">3</span>
                        Profil Usaha &amp; Bank
                    </span>
                </div>
            </div>
        </section>

        <!-- Banner Notifikasi Ringkas Jika Ada Session Error -->
        @if (session('error'))
        <div class="bg-white border border-rose-200 border-l-4 border-l-rose-500 rounded-2xl p-4 shadow-sm flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg shrink-0"></i>
                <p class="text-xs sm:text-sm font-semibold text-slate-800">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="openErrorPopup()" class="text-xs font-bold text-alpine-blue hover:underline whitespace-nowrap shrink-0">
                Lihat Detail
            </button>
        </div>
        @endif

        <form action="{{ route('registrasi.owner') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-card border border-alpine-line overflow-hidden">
            @csrf

            <div class="p-5 sm:p-8 lg:p-10 space-y-10">

                <!-- SECTION 1: IDENTITAS & DATA PRIBADI -->
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">1</span>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Identitas &amp; Data Pribadi</h3>
                            <p class="text-[11px] text-slate-500">Data resmi pemilik usaha rental untuk verifikasi akun owner.</p>
                        </div>
                    </div>

                    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                        <!-- Kiri: Form Inputs -->
                        <div class="flex-grow space-y-4">

                            <!-- Baris 1: Nama Lengkap -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap Owner (sesuai KTP) <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Contoh: Budi Santoso"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                            </div>

                            <!-- Baris 2: Email & No HP -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Profil/Owner (pribadi) <span class="text-rose-500">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="owner@email.com"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor HP/WhatsApp Owner <span class="text-rose-500">*</span></label>
                                    <div class="flex items-stretch rounded-2xl border border-alpine-iceBorder overflow-hidden bg-alpine-iceSoft/60 focus-within:bg-white focus-within:border-alpine-blue focus-within:ring-4 focus-within:ring-alpine-blue/10 transition-all">
                                        <span class="inline-flex items-center px-3.5 bg-alpine-ice text-alpine-navy font-extrabold text-xs border-r border-alpine-iceBorder">+62</span>
                                        <input type="text" name="no_tel" value="{{ old('no_tel') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="81234567890"
                                               class="flex-1 min-w-0 block w-full px-3.5 py-3 bg-transparent text-sm outline-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Baris 3: Password & Konfirmasi -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password (min. 8 karakter) <span class="text-rose-500">*</span></label>
                                    <input type="password" name="password" placeholder="Minimal 8 karakter"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Password <span class="text-rose-500">*</span></label>
                                    <input type="password" name="password2" placeholder="Ulangi password"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                            </div>

                            <!-- Baris 4: Data Lahir & Gender -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tempat Lahir <span class="text-rose-500">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Garut"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir <span class="text-rose-500">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm text-slate-700 focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                                    <select name="jenis_kelamin"
                                            class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <p class="text-[11px] text-slate-400 pt-1">Pastikan informasi profil, foto profil, dan foto KTP terlihat jelas untuk proses verifikasi akun owner.</p>
                        </div>

                        <!-- Kanan: File Uploads -->
                        <div class="lg:w-[320px] grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-4 shrink-0">
                            <!-- Foto Profil -->
                            <div class="border-2 border-dashed border-alpine-iceBorder rounded-3xl p-4 flex flex-col items-center justify-center text-center bg-alpine-iceSoft/60 hover:bg-alpine-ice hover:border-alpine-blue transition-colors relative cursor-pointer group">
                                <div class="w-11 h-11 bg-alpine-ice rounded-full flex items-center justify-center mb-2 text-alpine-blue">
                                    <i class="fa-solid fa-camera"></i>
                                </div>
                                <p class="text-xs font-extrabold text-alpine-navy mb-0.5">Foto Profil</p>
                                <p class="text-[10px] text-slate-400 mb-3">JPG, PNG (Maks. 2MB)</p>
                                <button type="button" class="bg-alpine-blue text-white text-[11px] px-4 py-2 rounded-full font-bold w-full shadow-sm">Pilih File</button>
                                <input type="file" name="foto_profil" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-foto-profil')">
                                <span id="label-foto-profil" class="hidden mt-2 text-[10px] text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200 max-w-full truncate">Terpilih</span>
                            </div>

                            <!-- Foto KTP -->
                            <div class="border-2 border-dashed border-alpine-iceBorder rounded-3xl p-4 flex flex-col items-center justify-center text-center bg-alpine-iceSoft/60 hover:bg-alpine-ice hover:border-alpine-blue transition-colors relative cursor-pointer group">
                                <div class="w-11 h-11 bg-alpine-ice rounded-full flex items-center justify-center mb-2 text-alpine-blue">
                                    <i class="fa-solid fa-id-card"></i>
                                </div>
                                <p class="text-xs font-extrabold text-alpine-navy mb-0.5">Foto KTP</p>
                                <p class="text-[10px] text-slate-400 mb-3">JPG, PNG (Maks. 2MB)</p>
                                <button type="button" class="bg-alpine-blue text-white text-[11px] px-4 py-2 rounded-full font-bold w-full shadow-sm">Unggah</button>
                                <input type="file" name="foto_identitas" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-foto-ktp')">
                                <span id="label-foto-ktp" class="hidden mt-2 text-[10px] text-emerald-700 font-bold bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200 max-w-full truncate">Terpilih</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 2: ALAMAT DOMISILI OWNER -->
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">2</span>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Alamat Domisili Owner</h3>
                            <p class="text-[11px] text-slate-500">Alamat domisili diperlukan sebagai syarat verifikasi pemilik akun rental.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Provinsi (domisili) <span class="text-rose-500">*</span></label>
                                <select name="province" id="province"
                                        class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm text-slate-700 focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                    <option value="">Pilih Provinsi</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kabupaten / Kota Domisili <span class="text-rose-500">*</span></label>
                                <select name="regency" id="regency"
                                        class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm text-slate-700 focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                    <option value="">Pilih Kab/Kota</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kecamatan Domisili <span class="text-rose-500">*</span></label>
                                <select name="district" id="district"
                                        class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm text-slate-700 focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Desa / Kelurahan <span class="text-rose-500">*</span></label>
                                <select name="village" id="village"
                                        class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm text-slate-700 focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                    <option value="">Pilih Desa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kode Pos <span class="text-rose-500">*</span></label>
                                <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" placeholder="40261"
                                       class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Detail Alamat Domisili <span class="text-rose-500">*</span></label>
                                <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Cempaka Griya No. 15, RT 04/RW 06"
                                       class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 3: PROFIL USAHA RENTAL & LOGO -->
                <section>
                    <div class="flex items-center gap-3 pb-3 mb-5 border-b border-alpine-line">
                        <span class="w-7 h-7 rounded-full bg-alpine-ice text-alpine-blue font-extrabold text-xs flex items-center justify-center shrink-0">3</span>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy tracking-tight">Profil Usaha Rental &amp; Logo</h3>
                            <p class="text-[11px] text-slate-500">Informasi toko, koordinat basecamp untuk fitur jarak terdekat, dan rekening pencairan dana.</p>
                        </div>
                    </div>

                    <div class="flex flex-col lg:flex-row gap-6">
                        <div class="flex-grow space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Usaha Rental (unik) <span class="text-rose-500">*</span></label>
                                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" placeholder="Contoh: Puncak Basecamp Gear"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Usaha <span class="text-rose-500">*</span></label>
                                    <input type="email" name="email_usaha" value="{{ old('email_usaha') }}" placeholder="toko@email.com"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP / WhatsApp Usaha <span class="text-rose-500">*</span></label>
                                    <div class="flex items-stretch rounded-2xl border border-alpine-iceBorder overflow-hidden bg-alpine-iceSoft/60 focus-within:bg-white focus-within:border-alpine-blue focus-within:ring-4 focus-within:ring-alpine-blue/10 transition-all">
                                        <span class="inline-flex items-center px-3.5 bg-alpine-ice text-alpine-navy font-extrabold text-xs border-r border-alpine-iceBorder">+62</span>
                                        <input type="tel" name="no_tel_usaha" value="{{ old('no_tel_usaha') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="81234567890"
                                               class="flex-1 min-w-0 block w-full px-3.5 py-3 bg-transparent text-sm outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Bergabung (otomatis)</label>
                                    <input type="text" name="tanggal_bergabung" value="29 November 2026" readonly
                                           class="w-full px-4 py-3 border border-alpine-iceBorder bg-alpine-ice text-alpine-navy font-bold rounded-2xl text-sm outline-none cursor-not-allowed">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Usaha / Perusahaan (lengkap) <span class="text-rose-500">*</span></label>
                                <textarea name="alamat_usaha" rows="3" placeholder="Jl. Raya Puncak No. 12, Patokan dekat SPBU..."
                                          class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none resize-none transition-all">{{ old('alamat_usaha') }}</textarea>
                            </div>

                            <!-- Lintang & Bujur -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Lintang (Latitude)</label>
                                    <input type="text" name="lintang" value="{{ old('lintang') }}" placeholder="Contoh: -6.9175"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bujur (Longitude)</label>
                                    <input type="text" name="bujur" value="{{ old('bujur') }}" placeholder="Contoh: 107.6191"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                            </div>

                            <!-- Informasi Rekening Bank -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Bank</label>
                                    <input type="text" name="nama_bank" value="{{ old('nama_bank') }}" placeholder="Contoh: BCA / Mandiri"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nomor Rekening</label>
                                    <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" placeholder="1234567890"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Pemilik Akun Bank</label>
                                    <input type="text" name="pemilik_nama_bank" value="{{ old('pemilik_nama_bank') }}" placeholder="Nama sesuai rekening"
                                           class="w-full px-4 py-3 bg-alpine-iceSoft/60 border border-alpine-iceBorder rounded-2xl text-sm focus:bg-white focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue outline-none transition-all">
                                </div>
                            </div>

                            <!-- Default Saldo & Pembayaran Tertunda -->
                            <input type="hidden" name="saldo" value="0">
                            <input type="hidden" name="pembayaran_tertunda" value="0">
                        </div>

                        <!-- Kanan: Upload Logo -->
                        <div class="lg:w-[260px] shrink-0">
                            <div class="border-2 border-dashed border-alpine-iceBorder rounded-3xl p-6 flex flex-col items-center justify-center text-center bg-alpine-iceSoft/60 hover:bg-alpine-ice hover:border-alpine-blue transition-colors relative cursor-pointer h-full min-h-[220px] group">
                                <div class="w-12 h-12 bg-alpine-ice rounded-full flex items-center justify-center mb-3 text-alpine-blue">
                                    <i class="fa-solid fa-image text-lg"></i>
                                </div>
                                <p class="text-sm font-extrabold text-alpine-navy mb-1">Logo Usaha</p>
                                <p class="text-[11px] text-slate-400 mb-4">PNG, JPG (Maks. 2MB)</p>
                                <button type="button" class="bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs px-6 py-2.5 rounded-full font-bold shadow-sm transition-colors w-full">Unggah Logo</button>
                                <input type="file" name="logo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-logo-usaha')">
                                <span id="label-logo-usaha" class="hidden mt-3 text-[11px] text-emerald-700 font-bold bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200 max-w-full truncate">Logo terpilih</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- FOOTER / ACTION BAR -->
            <div class="bg-alpine-iceSoft px-5 sm:px-8 lg:px-10 py-5 border-t border-alpine-line flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-xs text-slate-500 max-w-lg text-center sm:text-left leading-relaxed">
                    Dengan mengirimkan formulir ini, Anda menyatakan bahwa seluruh data pribadi dan data usaha yang diisi adalah benar dan sah.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <a href="{{ route('halaman.login') }}" class="px-6 py-3 rounded-full border border-alpine-iceBorder bg-white hover:bg-alpine-ice text-alpine-navy text-xs font-bold text-center transition">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-alpine-blue hover:bg-alpine-blueHover text-white rounded-full text-xs sm:text-sm font-bold shadow-lg shadow-alpine-blue/25 transition-all">
                        Daftar Owner Sekarang
                    </button>
                </div>
            </div>

        </form>
    </main>

    <!-- JAVASCRIPT INTERAKSI -->
    <script>
        function openErrorPopup() {
            const modal = document.getElementById('errorPopupModal');
            if (modal) modal.classList.remove('hidden');
        }

        function closeErrorPopup() {
            const modal = document.getElementById('errorPopupModal');
            if (modal) modal.classList.add('hidden');
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeErrorPopup();
        });

        function updateFileName(input, labelId) {
            const label = document.getElementById(labelId);
            if (!label) return;
            if (input.files && input.files.length > 0) {
                label.textContent = input.files[0].name;
                label.classList.remove('hidden');
            } else {
                label.classList.add('hidden');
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
