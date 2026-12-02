<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tambah Unit Alat Baru — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Laravel Vite Tailwind CSS --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{-- Tailwind CSS Configuration --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            sidebar: '#1D442B',
                            cream: '#F4F3DC',
                            coral: '#DF6E50',
                            greenBtn: '#234F32',
                            greenText: '#1F5C35',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased selection:bg-rimba-coral selection:text-white">

    <div class="min-h-screen flex flex-col">

        <!-- ================= TOP NAVBAR PUTIH PENUH ================= -->
        <header class="bg-white border-b border-slate-200/70 px-6 lg:px-10 h-20 flex items-center justify-between gap-4">
            <!-- Kiri: Logo R + Tombol Kembali ke Manajemen Stok -->
            <div class="flex items-center gap-4">
                <a href="{{ route('operator.stok.ketersediaan') }}" class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-xs">
                    R
                </a>

                <a href="{{ route('operator.stok.ketersediaan') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100/90 hover:bg-slate-200/70 text-rimba-greenText text-xs font-extrabold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Manajemen Stok</span>
                </a>
            </div>

            <!-- Kanan: Notifikasi + Profil Operator -->
            <div class="flex items-center gap-3.5">
                <button type="button" class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200/80 flex items-center justify-center text-amber-500 transition cursor-pointer" title="Notifikasi">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                        OP
                    </div>
                    <div class="hidden sm:block text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">
                            {{ Auth::check() ? Auth::user()->name : 'Operator' }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Petugas Rental</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ================= KONTEN UTAMA ================= -->
        <main class="flex-1 px-6 lg:px-10 py-6 max-w-[1440px] w-full mx-auto space-y-5">

            <!-- Breadcrumb + Judul + Tombol Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <div class="flex items-center gap-1.5 text-[11px] mb-1">
                        <a href="{{ route('operator.stok.ketersediaan') }}" class="font-extrabold text-rimba-greenText hover:underline">
                            Stok &amp; Ketersediaan
                        </a>
                        <span class="text-slate-400">/</span>
                        <span class="text-slate-500 font-medium">Tambah Unit Alat Baru</span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Tambah Unit Alat Baru
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftarkan jenis peralatan baru atau tambahkan stok unit ke dalam inventaris RimbaRent.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <a
                        href="{{ route('operator.stok.ketersediaan') }}"
                        class="min-w-[84px] h-10 px-5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-extrabold text-slate-700 flex items-center justify-center shadow-2xs transition"
                    >
                        Batal
                    </a>

                    <button
                        type="button"
                        onclick="simpanUnitAlat(false)"
                        class="min-w-[116px] h-10 px-5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-xs font-extrabold text-white shadow-xs transition cursor-pointer"
                    >
                        Simpan Unit
                    </button>
                </div>
            </div>

            <!-- Grid Form 2 Kolom -->
            <form id="formTambahUnit" onsubmit="event.preventDefault(); simpanUnitAlat(false);" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- ================= KOLOM KIRI: INFORMASI DASAR PERALATAN (7 KOLOM) ================= -->
                <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
                    <div class="pb-3.5 border-b border-slate-100">
                        <h2 class="text-sm font-extrabold text-slate-900">Informasi Dasar Peralatan</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pastikan nama alat dan kode SKU sesuai dengan standar pencatatan gudang.</p>
                    </div>

                    <!-- Nama Peralatan -->
                    <div>
                        <label for="namaPeralatan" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Nama Peralatan <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="namaPeralatan"
                            value="Tenda Ultralight 2P Double Layer"
                            required
                            class="w-full h-11 px-4 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-medium text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                        >
                    </div>

                    <!-- Baris 2 Kolom: Kode SKU & Kategori Peralatan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="kodeSku" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Kode SKU Inventaris <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <input
                                    type="text"
                                    id="kodeSku"
                                    value="INV-TND-005"
                                    required
                                    class="w-full h-11 pl-4 pr-24 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                                >
                                <span class="absolute right-2.5 px-2.5 py-1 rounded-md bg-emerald-100/90 text-emerald-700 text-[10px] font-extrabold">
                                    Otomatis
                                </span>
                            </div>
                        </div>

                        <div>
                            <label for="kategoriAlat" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Kategori Peralatan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    id="kategoriAlat"
                                    class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                                >
                                    <option value="Tenda & Shelter" selected>Tenda &amp; Shelter</option>
                                    <option value="Tas & Carrier">Tas &amp; Carrier</option>
                                    <option value="Alat Tidur & Matras">Alat Tidur &amp; Matras</option>
                                    <option value="Alat Masak & Logistik">Alat Masak &amp; Logistik</option>
                                    <option value="Penerangan & Navigasi">Penerangan &amp; Navigasi</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Baris 2 Kolom: Merek & Lokasi Penyimpanan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="merekAlat" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Merek / Brand
                            </label>
                            <input
                                type="text"
                                id="merekAlat"
                                value="Eiger Adventure"
                                class="w-full h-11 px-4 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-medium text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                            >
                        </div>

                        <div>
                            <label for="lokasiRak" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Lokasi Penyimpanan (Rak)
                            </label>
                            <input
                                type="text"
                                id="lokasiRak"
                                value="Gudang A — Rak 02 (Tenda)"
                                class="w-full h-11 px-4 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-medium text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                            >
                        </div>
                    </div>

                    <!-- Daftar Kelengkapan Wajib (Tag Input Interaktif) -->
                    <div>
                        <label for="inputTagKelengkapan" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Daftar Kelengkapan Wajib (Checklist Check-out/In)
                        </label>
                        <div class="min-h-[44px] px-3 py-2 rounded-xl bg-slate-50/90 border border-slate-200/90 flex flex-wrap items-center gap-2 focus-within:bg-white focus-within:border-rimba-greenBtn transition" id="tagContainer">
                            <span class="tag-pill inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-200/80 text-slate-700 text-[11px] font-extrabold">
                                <span>Outer &amp; Inner</span>
                                <button type="button" onclick="this.parentElement.remove()" class="text-slate-500 hover:text-slate-800 cursor-pointer">&times;</button>
                            </span>

                            <span class="tag-pill inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-200/80 text-slate-700 text-[11px] font-extrabold">
                                <span>Frame Alloy (2)</span>
                                <button type="button" onclick="this.parentElement.remove()" class="text-slate-500 hover:text-slate-800 cursor-pointer">&times;</button>
                            </span>

                            <span class="tag-pill inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-200/80 text-slate-700 text-[11px] font-extrabold">
                                <span>Pasak (12)</span>
                                <button type="button" onclick="this.parentElement.remove()" class="text-slate-500 hover:text-slate-800 cursor-pointer">&times;</button>
                            </span>

                            <input
                                type="text"
                                id="inputTagKelengkapan"
                                onkeydown="handleAddTag(event)"
                                placeholder="+ Tambah item kelengkapan..."
                                class="flex-1 min-w-[160px] bg-transparent text-xs text-slate-600 placeholder-slate-400 focus:outline-none"
                            >
                        </div>
                    </div>

                    <!-- Spesifikasi & Catatan Perawatan -->
                    <div>
                        <label for="spesifikasiAlat" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Spesifikasi &amp; Catatan Perawatan
                        </label>
                        <textarea
                            id="spesifikasiAlat"
                            rows="3"
                            class="w-full p-4 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs text-slate-600 leading-relaxed focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition resize-none"
                        >Kapasitas 2 orang, waterproof PU 3000mm, berat total 2.1 kg.
Pastikan flysheet dalam kondisi kering sempurna sebelum dilipat kembali ke dalam tas.</textarea>
                    </div>

                    <!-- Toggle Langsung Tersedia untuk Disewa -->
                    <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 px-4 py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">Langsung Tersedia untuk Disewa</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">Unit akan langsung muncul di katalog pemesanan pelanggan setelah disimpan.</p>
                        </div>

                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" id="toggleTersedia" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-rimba-greenBtn after:content-[''] after:absolute after:top-0.5 after:left-[3px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </section>

                <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Card Atas: Stok & Tarif Penyewaan -->
                    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
                        <div class="pb-3.5 border-b border-slate-100">
                            <h2 class="text-sm font-extrabold text-slate-900">Stok &amp; Tarif Penyewaan</h2>
                        </div>

                        <!-- Jumlah Unit Masuk & Batas Stok Menipis -->
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label for="jumlahUnit" class="block text-xs font-extrabold text-slate-800 mb-2">
                                    Jumlah Unit Masuk <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative flex items-center">
                                    <input
                                        type="number"
                                        id="jumlahUnit"
                                        value="6"
                                        min="1"
                                        required
                                        class="w-full h-11 pl-4 pr-12 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-900 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                                    >
                                    <span class="absolute right-3.5 text-[11px] text-slate-400 font-medium">Unit</span>
                                </div>
                            </div>

                            <div>
                                <label for="batasStok" class="block text-xs font-extrabold text-slate-800 mb-2">
                                    Batas Stok Menipis
                                </label>
                                <div class="relative flex items-center">
                                    <input
                                        type="number"
                                        id="batasStok"
                                        value="2"
                                        min="0"
                                        class="w-full h-11 pl-4 pr-12 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-amber-600 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                                    >
                                    <span class="absolute right-3.5 text-[11px] text-slate-400 font-medium">Unit</span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Kondisi Awal (2 Pilihan Radio Card) -->
                        <div>
                            <p class="text-xs font-extrabold text-slate-800 mb-2">Status Kondisi Awal</p>
                            <div class="grid grid-cols-2 gap-3" id="kondisiSelector">
                                <button
                                    type="button"
                                    onclick="selectKondisi('siap', this)"
                                    class="kondisi-btn h-11 px-3.5 rounded-xl bg-emerald-50/90 border-2 border-emerald-700 text-rimba-greenText text-xs font-extrabold flex items-center justify-center gap-2 transition cursor-pointer"
                                >
                                    <span class="w-2 h-2 rounded-full bg-rimba-greenBtn"></span>
                                    <span>Siap Sewa (Baik)</span>
                                </button>

                                <button
                                    type="button"
                                    onclick="selectKondisi('inspeksi', this)"
                                    class="kondisi-btn h-11 px-3.5 rounded-xl bg-slate-50/90 hover:bg-slate-100/70 border border-slate-200/90 text-slate-500 text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer"
                                >
                                    <span class="w-2 h-2 rounded-full bg-slate-300"></span>
                                    <span>Perlu Inspeksi</span>
                                </button>
                            </div>
                        </div>

                        <!-- Tarif Sewa per Hari (24 Jam) -->
                        <div>
                            <label for="tarifSewa" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Tarif Sewa per Hari (24 Jam) <span class="text-rose-500">*</span>
                            </label>
                            <div class="h-11 rounded-xl bg-slate-50/90 border border-slate-200/90 flex items-center overflow-hidden focus-within:bg-white focus-within:border-rimba-greenBtn transition">
                                <span class="h-full px-4 bg-slate-200/70 text-slate-600 text-xs font-extrabold flex items-center justify-center">
                                    Rp
                                </span>
                                <input
                                    type="text"
                                    id="tarifSewa"
                                    value="45.000"
                                    oninput="formatRibuan(this)"
                                    required
                                    class="flex-1 h-full px-3.5 bg-transparent text-xs font-extrabold text-slate-900 focus:outline-none"
                                >
                                <span class="pr-4 text-[11px] text-slate-400 font-medium">/ hari</span>
                            </div>
                        </div>
                    </section>

                    <!-- Card Bawah: Foto Dokumentasi Alat -->
                    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-4">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Foto Dokumentasi Alat</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Digunakan untuk katalog &amp; verifikasi kondisi fisik.</p>
                        </div>

                        <label
                            for="fotoAlatInput"
                            class="block rounded-2xl border-2 border-dashed border-slate-300/90 hover:border-rimba-greenBtn bg-slate-50/60 hover:bg-emerald-50/30 p-7 text-center transition cursor-pointer"
                        >
                            <input type="file" id="fotoAlatInput" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="previewFotoAlat(event)">

                            <div id="uploadPlaceholder">
                                <div class="w-11 h-11 rounded-full bg-emerald-100/90 text-rimba-greenText flex items-center justify-center mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-5 5m5-5l5 5"/>
                                    </svg>
                                </div>

                                <p class="text-xs font-extrabold text-slate-800 mt-3.5">
                                    Klik untuk unggah atau seret foto ke sini
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Format PNG, JPG, atau WEBP (Maks. 5MB)
                                </p>
                                <p class="text-[11px] font-extrabold text-rimba-greenText mt-1">
                                    Rasio rekomendasi 4:3
                                </p>
                            </div>

                            <div id="uploadPreview" class="hidden space-y-2">
                                <img id="previewImg" src="" alt="Preview Foto Alat" class="max-h-40 mx-auto rounded-xl object-cover border border-slate-200">
                                <p id="previewFileName" class="text-xs font-bold text-rimba-greenText"></p>
                                <p class="text-[11px] text-slate-400">Klik untuk mengganti foto</p>
                            </div>
                        </label>
                    </section>

                </div>

            </form>

            <!-- ================= FOOTER BAR PUTIH ================= -->
            <div class="bg-white rounded-2xl border border-slate-200/70 px-6 py-4 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Kolom bertanda <span class="text-rose-500 font-bold">*</span> wajib diisi sebelum unit disimpan ke inventaris.
                </p>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button
                        type="button"
                        onclick="simpanUnitAlat(true)"
                        class="h-10 px-5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-extrabold text-slate-700 shadow-2xs transition cursor-pointer"
                    >
                        Simpan &amp; Tambah Lagi
                    </button>

                    <button
                        type="button"
                        onclick="simpanUnitAlat(false)"
                        class="h-10 px-6 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-xs font-extrabold text-white shadow-xs transition cursor-pointer"
                    >
                        Simpan Unit Alat
                    </button>
                </div>
            </div>

        </main>
    </div>

    <script>
        function selectKondisi(mode, btnElement) {
            document.querySelectorAll('#kondisiSelector .kondisi-btn').forEach(btn => {
                btn.className = 'kondisi-btn h-11 px-3.5 rounded-xl bg-slate-50/90 hover:bg-slate-100/70 border border-slate-200/90 text-slate-500 text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer';
                btn.querySelector('span:first-child').className = 'w-2 h-2 rounded-full bg-slate-300';
            });

            btnElement.className = 'kondisi-btn h-11 px-3.5 rounded-xl bg-emerald-50/90 border-2 border-emerald-700 text-rimba-greenText text-xs font-extrabold flex items-center justify-center gap-2 transition cursor-pointer';
            btnElement.querySelector('span:first-child').className = 'w-2 h-2 rounded-full bg-rimba-greenBtn';
        }

        function handleAddTag(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const input = event.target;
                const val = input.value.trim();
                if (!val) return;

                const pill = document.createElement('span');
                pill.className = 'tag-pill inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-200/80 text-slate-700 text-[11px] font-extrabold';
                pill.innerHTML = `<span>${val}</span><button type="button" onclick="this.parentElement.remove()" class="text-slate-500 hover:text-slate-800 cursor-pointer">&times;</button>`;

                input.parentElement.insertBefore(pill, input);
                input.value = '';
            }
        }

        function formatRibuan(input) {
            const angka = input.value.replace(/\D/g, '');
            input.value = angka ? parseInt(angka, 10).toLocaleString('id-ID') : '';
        }

        function previewFotoAlat(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('previewFileName').textContent = file.name;
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('uploadPreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function simpanUnitAlat(tambahLagi) {
            const nama = document.getElementById('namaPeralatan').value.trim();
            const sku = document.getElementById('kodeSku').value.trim();
            if (!nama || !sku) {
                alert('Mohon lengkapi Nama Peralatan dan Kode SKU Inventaris.');
                return;
            }

            if (tambahLagi) {
                alert('Unit alat "' + nama + '" (' + sku + ') berhasil disimpan! Silakan lanjutkan menambah unit berikutnya.');
                document.getElementById('namaPeralatan').value = '';
                document.getElementById('kodeSku').value = 'INV-TND-006';
                document.getElementById('namaPeralatan').focus();
            } else {
                alert('Unit alat "' + nama + '" (' + sku + ') berhasil disimpan ke inventaris!');
                window.location.href = "{{ route('operator.stok.ketersediaan') }}";
            }
        }
    </script>
</body>
</html>