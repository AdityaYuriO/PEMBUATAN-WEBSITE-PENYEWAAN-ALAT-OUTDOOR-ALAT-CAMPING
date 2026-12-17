<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Owner - RimbaRent</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: {
                            primary: '#D96B4B',
                            primaryHover: '#C25839',
                            forest: '#1B432B',
                            forestDark: '#173824',
                            cream: '#F2EED9',
                            dark: '#1F2937',
                            bg: '#F2EED9'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #E8E2C5; }
        ::-webkit-scrollbar-thumb { background: #94a3b8; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
    </style>
</head>
<body class="bg-brand-cream font-sans text-slate-700 antialiased min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-sm sticky top-0 z-40 border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between h-16 items-center">
            <div class="flex items-center gap-2.5 cursor-pointer">
                <div class="bg-brand-primary text-white p-2 rounded-lg">
                    <i class="fa-solid fa-tent text-sm"></i>
                </div>
                <div>
                    <h1 class="font-bold text-lg text-brand-forest leading-tight">RimbaRent</h1>
                    <p class="text-[9px] text-gray-500 uppercase tracking-widest leading-none">Platform Rental Outdoor</p>
                </div>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm text-gray-500 hidden sm:block">Sudah punya akun owner?</span>
                <a href="{{ route('halaman.login') }}" class="bg-brand-cream hover:bg-[#E5DFC3] text-brand-forest border border-[#DDD5B4] px-5 py-2 rounded-md text-sm font-semibold transition-colors">Login</a>
            </div>
        </div>
    </nav>

    <!-- POP-UP MODAL SESSION ERROR / VALIDASI -->
    @if (session('error') || $errors->any())
    <div id="errorPopupModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#F2EED9]/85 backdrop-blur-[2px]">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl border border-gray-200 overflow-hidden animate-[fadeIn_0.2s_ease-out]">
            <!-- Aksen Garis Atas Terakota -->
            <div class="h-2 bg-brand-primary w-full"></div>

            <div class="p-6">
                <!-- Header Modal -->
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-[#FDF2EE] border border-[#F8D5C8] flex items-center justify-center flex-shrink-0">
                            <i class="fa-solid fa-triangle-exclamation text-brand-primary text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-brand-forest leading-snug">Gagal Menyimpan Data</h3>
                            <p class="text-xs text-gray-500">Periksa kembali pesan kesalahan dari sistem</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeErrorPopup()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center transition-colors" aria-label="Tutup">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Isi Pesan Session Error & Validasi -->
                <div class="bg-[#FAF8EE] border border-[#E5DFC3] rounded-xl p-4 mb-5 max-h-56 overflow-y-auto space-y-2">
                    @if (session('error'))
                        <p class="text-sm font-semibold text-brand-primary">
                            {{ session('error') }}
                        </p>
                    @endif

                    @if ($errors->any())
                        <ul class="list-disc list-inside text-xs text-brand-dark space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end">
                    <button type="button" onclick="closeErrorPopup()" class="w-full sm:w-auto px-6 py-2.5 bg-brand-primary hover:bg-brand-primaryHover text-white rounded-lg text-sm font-semibold shadow-sm transition-colors">
                        Mengerti, Periksa Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- MAIN CONTENT -->
    <main class="flex-grow max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-brand-forest mb-1">Daftar Akun Owner &amp; Usaha Rental</h2>
            <p class="text-sm text-gray-600">Lengkapi formulir di bawah ini untuk mendaftarkan profil perusahaan Anda.</p>
        </div>

        <!-- Banner Notifikasi Ringkas Jika Ada Session Error -->
        @if (session('error'))
        <div class="mb-6 bg-white border-l-4 border-brand-primary rounded-xl p-4 shadow-sm flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-circle-exclamation text-brand-primary text-lg flex-shrink-0"></i>
                <p class="text-sm font-medium text-brand-dark">{{ session('error') }}</p>
            </div>
            <button type="button" onclick="openErrorPopup()" class="text-xs font-semibold text-brand-primary hover:underline whitespace-nowrap">
                Lihat Detail
            </button>
        </div>
        @endif

        <form action="{{ route('registrasi.owner') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            @csrf

            <div class="p-6 sm:p-8 space-y-10">

                <!-- SECTION 1: IDENTITAS & DATA PRIBADI -->
                <section>
                    <h3 class="text-base font-bold text-brand-forest mb-4 flex items-center gap-2 border-b border-gray-100 pb-3">
                        <span class="bg-[#EEF7F1] text-brand-forest w-6 h-6 rounded flex items-center justify-center text-xs">1</span>
                        Identitas &amp; Data Pribadi
                    </h3>

                    <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
                        <!-- Kiri: Form Inputs -->
                        <div class="flex-grow space-y-4">

                            <!-- Baris 1: Nama Lengkap -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Lengkap Owner (sesuai KTP) <span class="text-brand-primary">*</span></label>
                                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none transition-all">
                                </div>
                            </div>

                            <!-- Baris 2: Email & No HP -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Profil/Owner (pribadi) <span class="text-brand-primary">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}" placeholder="owner@email.com" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor HP/WhatsApp Owner <span class="text-brand-primary">*</span></label>
                                    <div class="flex">
                                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-[#EEF7F1] text-brand-forest font-semibold text-sm">+62</span>
                                        <input type="text" name="no_tel" value="{{ old('no_tel') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md border border-gray-300 text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Baris 3: Password & Konfirmasi -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Password (min. 8 karakter) <span class="text-brand-primary">*</span></label>
                                    <input type="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Konfirmasi Password <span class="text-brand-primary">*</span></label>
                                    <input type="password" name="password2" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                            </div>

                            <!-- Baris 4: Data Lahir & Gender -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tempat Lahir <span class="text-brand-primary">*</span></label>
                                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Lahir <span class="text-brand-primary">*</span></label>
                                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Jenis Kelamin <span class="text-brand-primary">*</span></label>
                                    <select name="jenis_kelamin" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none bg-white">
                                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>

                            <p class="text-[11px] text-gray-400 mt-2">Pastikan informasi profil, foto profil, dan foto KTP terlihat jelas untuk proses verifikasi akun owner.</p>
                        </div>

                        <!-- Kanan: File Uploads -->
                        <div class="lg:w-[320px] grid grid-cols-2 gap-4">
                            <!-- Foto Profil -->
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-center bg-[#FAFDFB] hover:bg-[#EEF7F1]/50 transition-colors relative cursor-pointer group">
                                <div class="w-10 h-10 bg-[#E6F2EB] rounded-full flex items-center justify-center mb-2 transition-colors">
                                    <i class="fa-solid fa-camera text-brand-forest"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700 mb-0.5">Foto Profil</p>
                                <p class="text-[10px] text-gray-400 mb-3">JPG, PNG (Maks. 2MB)</p>
                                <button type="button" class="bg-brand-forest text-white text-[11px] px-4 py-1.5 rounded-md font-medium w-full">Pilih File</button>
                                <input type="file" name="foto_profil" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-foto-profil')">
                                <span id="label-foto-profil" class="hidden absolute bottom-2 text-[10px] text-brand-forest font-bold bg-white px-2 py-0.5 rounded shadow-sm border border-[#CFE5D7]">Terpilih</span>
                            </div>

                            <!-- Foto KTP -->
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 flex flex-col items-center justify-center text-center bg-[#FAFDFB] hover:bg-[#EEF7F1]/50 transition-colors relative cursor-pointer group">
                                <div class="w-10 h-10 bg-[#E6F2EB] rounded-full flex items-center justify-center mb-2 transition-colors">
                                    <i class="fa-solid fa-id-card text-brand-forest"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700 mb-0.5">Foto KTP</p>
                                <p class="text-[10px] text-gray-400 mb-3">JPG, PNG (Maks. 2MB)</p>
                                <button type="button" class="bg-brand-forest text-white text-[11px] px-4 py-1.5 rounded-md font-medium w-full">Unggah</button>
                                <input type="file" name="foto_identitas" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-foto-ktp')">
                                <span id="label-foto-ktp" class="hidden absolute bottom-2 text-[10px] text-brand-forest font-bold bg-white px-2 py-0.5 rounded shadow-sm border border-[#CFE5D7]">Terpilih</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- SECTION 2: ALAMAT DOMISILI OWNER -->
                <section>
                    <h3 class="text-base font-bold text-brand-forest mb-4 flex items-center gap-2 border-b border-gray-100 pb-3">
                        <span class="bg-[#EEF7F1] text-brand-forest w-6 h-6 rounded flex items-center justify-center text-xs">2</span>
                        Alamat Domisili Owner
                    </h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Provinsi (domisili) <span class="text-brand-primary">*</span></label>
                                <select name="province" id="province" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 focus:ring-1 focus:ring-brand-forest outline-none bg-white">
                                    <option value="">Pilih Provinsi</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kabupaten / Kota Domisili <span class="text-brand-primary">*</span></label>
                                <select name="regency" id="regency" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 focus:ring-1 focus:ring-brand-forest outline-none bg-white">
                                    <option value="">Pilih Kab/Kota</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kecamatan Domisili <span class="text-brand-primary">*</span></label>
                                <select name="district" id="district" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 focus:ring-1 focus:ring-brand-forest outline-none bg-white">
                                    <option value="">Pilih Kecamatan</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Desa / Kelurahan <span class="text-brand-primary">*</span></label>
                                <select name="village" id="village" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-600 focus:ring-1 focus:ring-brand-forest outline-none bg-white">
                                    <option value="">Pilih Desa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Pos <span class="text-brand-primary">*</span></label>
                                <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" placeholder="40261" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Detail Alamat Domisili <span class="text-brand-primary">*</span></label>
                                <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Cempaka Griya No. 15, RT 04/RW 06" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                            </div>
                        </div>

                        <p class="text-[11px] text-gray-400">Alamat domisili diperlukan sebagai syarat verifikasi identitas pemilik akun rental.</p>
                    </div>
                </section>

                <!-- SECTION 3: PROFIL USAHA RENTAL & LOGO -->
                <section>
                    <h3 class="text-base font-bold text-brand-forest mb-4 flex items-center gap-2 border-b border-gray-100 pb-3">
                        <span class="bg-[#EEF7F1] text-brand-forest w-6 h-6 rounded flex items-center justify-center text-xs">3</span>
                        Profil Usaha Rental &amp; Logo
                    </h3>

                    <div class="flex flex-col lg:flex-row gap-6">
                        <div class="flex-grow space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Usaha Rental (unik) <span class="text-brand-primary">*</span></label>
                                    <input type="text" name="nama_usaha" value="{{ old('nama_usaha') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Email Usaha <span class="text-brand-primary">*</span></label>
                                    <input type="email" name="email_usaha" value="{{ old('email_usaha') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">No. HP / WhatsApp Usaha <span class="text-brand-primary">*</span></label>
                                    <div class="flex">
                                        <span class="inline-flex items-center px-3 rounded-l-md border border-r-0 border-gray-300 bg-[#EEF7F1] text-brand-forest font-semibold text-sm">+62</span>
                                        <input type="tel" name="no_tel_usaha" value="{{ old('no_tel_usaha') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="flex-1 min-w-0 block w-full px-3 py-2 rounded-none rounded-r-md border border-gray-300 text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Tanggal Bergabung (otomatis)</label>
                                    <input type="text" name="tanggal_bergabung" value="29 November 2026" readonly class="w-full px-3 py-2 border border-[#CFE5D7] bg-[#EEF7F1] text-brand-forest font-semibold rounded-md text-sm outline-none cursor-not-allowed">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Alamat Usaha / Perusahaan (lengkap) <span class="text-brand-primary">*</span></label>
                                <textarea name="alamat_usaha" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none resize-none">{{ old('alamat_usaha') }}</textarea>
                            </div>

                            <!-- Tambahan Sesuai Controller Terbaru: Kode Rental & Status -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                                <label class="block text-xs font-semibold text-gray-600 mb-1.5">Kode Rental</label>
                                                <input type="text" name="kode_rental" value="{{ old('kode_rental') }}" placeholder="Contoh: RNT-0001"
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                            </div>
                                <div>
                                </div>
                            </div>

                            <!-- Tambahan Sesuai Controller Terbaru: Lintang & Bujur -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Lintang (Latitude)</label>
                                    <input type="text" name="lintang" value="{{ old('lintang') }}" placeholder="Contoh: -6.9175" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Bujur (Longitude)</label>
                                    <input type="text" name="bujur" value="{{ old('bujur') }}" placeholder="Contoh: 107.6191" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                            </div>

                            <!-- Tambahan Sesuai Controller Terbaru: Informasi Rekening Bank -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Bank</label>
                                    <input type="text" name="nama_bank" value="{{ old('nama_bank') }}" placeholder="Contoh: BCA / Mandiri" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nomor Rekening</label>
                                    <input type="text" name="nomor_rekening" value="{{ old('nomor_rekening') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-gray-600 mb-1.5">Pemilik Akun Bank</label>
                                    <input type="text" name="pemilik_nama_bank" value="{{ old('pemilik_nama_bank') }}" placeholder="Nama sesuai rekening" class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:ring-1 focus:ring-brand-forest outline-none">
                                </div>
                            </div>

                            <!-- Default Saldo & Pembayaran Tertunda -->
                            <input type="hidden" name="saldo" value="0">
                            <input type="hidden" name="pembayaran_tertunda" value="0">
                        </div>

                        <!-- Kanan: Upload Logo -->
                        <div class="lg:w-[250px]">
                            <div class="border-2 border-dashed border-[#E8B4A5] rounded-xl p-6 flex flex-col items-center justify-center text-center bg-[#FDF2EE]/40 hover:bg-[#FDF2EE] transition-colors relative cursor-pointer h-full group">
                                <div class="w-12 h-12 bg-[#FCE5DD] rounded-full flex items-center justify-center mb-3 transition-colors">
                                    <i class="fa-solid fa-image text-brand-primary text-lg"></i>
                                </div>
                                <p class="text-sm font-bold text-gray-700 mb-1">Logo Usaha</p>
                                <p class="text-[11px] text-gray-400 mb-4">PNG, JPG (Maks. 2MB)</p>
                                <button type="button" class="bg-brand-primary text-white text-xs px-6 py-2 rounded-md font-medium shadow-sm hover:bg-brand-primaryHover transition-colors w-full">Unggah Logo</button>
                                <input type="file" name="logo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="updateFileName(this, 'label-logo-usaha')">
                                <span id="label-logo-usaha" class="hidden absolute bottom-4 text-xs text-brand-forest font-bold bg-white px-2 py-1 rounded shadow-sm border border-[#CFE5D7]">Logo terpilih</span>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- FOOTER / ACTION BAR -->
            <div class="bg-[#FAF8EE] px-6 sm:px-8 py-5 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-xs text-gray-500 max-w-lg text-center sm:text-left">
                    Dengan mengirimkan formulir ini, Anda menyatakan bahwa seluruh data yang diisi adalah benar dan sah.
                </p>
                <div class="flex gap-3 w-full sm:w-auto">
                    <button type="submit" class="flex-1 sm:flex-none px-6 py-2.5 bg-brand-primary hover:bg-brand-primaryHover text-white rounded-md text-sm font-bold shadow-sm transition-colors">
                        Daftar Owner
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
            if (input.files && input.files.length > 0) {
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
