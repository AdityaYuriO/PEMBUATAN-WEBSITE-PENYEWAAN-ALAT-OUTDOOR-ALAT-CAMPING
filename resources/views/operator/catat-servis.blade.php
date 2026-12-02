<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Catat Servis &amp; Pemeliharaan Baru — RimbaRent</title>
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
            <!-- Kiri: Logo R + Tombol Kembali ke Servis & Kondisi -->
            <div class="flex items-center gap-4">
                <a href="{{ route('operator.servis.kondisi') }}" class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-xs">
                    R
                </a>

                <a href="{{ route('operator.servis.kondisi') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100/90 hover:bg-slate-200/70 text-rimba-greenText text-xs font-extrabold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Servis &amp; Kondisi</span>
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
                        <a href="{{ route('operator.servis.kondisi') }}" class="font-extrabold text-rimba-greenText hover:underline">
                            Servis &amp; Kondisi Alat
                        </a>
                        <span class="text-slate-400">/</span>
                        <span class="text-slate-500 font-medium">Catat Servis Baru</span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Catat Servis &amp; Pemeliharaan Baru
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Catat laporan kerusakan unit atau jadwalkan pemeliharaan rutin agar status ketersediaan stok terbaru.
                    </p>
                </div>

                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <a
                        href="{{ route('operator.servis.kondisi') }}"
                        class="min-w-[84px] h-10 px-5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-extrabold text-slate-700 flex items-center justify-center shadow-2xs transition"
                    >
                        Batal
                    </a>

                    <button
                        type="button"
                        onclick="simpanCatatanServis()"
                        class="min-w-[122px] h-10 px-5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-xs font-extrabold text-white shadow-xs transition cursor-pointer"
                    >
                        Simpan Servis
                    </button>
                </div>
            </div>

            <!-- Grid Form 2 Kolom -->
            <form id="formCatatServis" onsubmit="event.preventDefault(); simpanCatatanServis();" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                <!-- ================= KOLOM KIRI: INFORMASI UNIT & DETAIL KERUSAKAN (7 KOLOM) ================= -->
                <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
                    <div class="pb-3.5 border-b border-slate-100">
                        <h2 class="text-sm font-extrabold text-slate-900">Informasi Unit &amp; Detail Kerusakan</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Pilih kode unit spesifik yang memerlukan perbaikan atau perawatan berkala.</p>
                    </div>

                    <!-- Pilih Nama Alat & Nomor Unit -->
                    <div>
                        <label for="pilihUnitAlat" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Pilih Nama Alat &amp; Nomor Unit <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative flex items-center">
                            <select
                                id="pilihUnitAlat"
                                onchange="updateSkuBadge(this)"
                                class="w-full h-11 pl-4 pr-36 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                            >
                                <option value="Tenda Dome 4P Waterproof (Unit #05)" data-sku="SKU: INV-TND-001" selected>Tenda Dome 4P Waterproof (Unit #05)</option>
                                <option value="Carrier 60L Eiger (Unit #03)" data-sku="SKU: INV-CRR-002">Carrier 60L Eiger (Unit #03)</option>
                                <option value="Sleeping Bag Polar (Unit #12)" data-sku="SKU: INV-SLB-003">Sleeping Bag Polar (Unit #12)</option>
                                <option value="Kompor Portable Gas Mini (Unit #07)" data-sku="SKU: INV-KMP-004">Kompor Portable Gas Mini (Unit #07)</option>
                            </select>

                            <span id="skuBadgeDisplay" class="absolute right-9 px-2.5 py-1 rounded-md bg-slate-200/80 text-slate-600 text-[10px] font-extrabold pointer-events-none">
                                SKU: INV-TND-001
                            </span>

                            <svg class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Baris 2 Kolom: Kategori Tindakan & Sumber Laporan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="kategoriTindakan" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Kategori Tindakan <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <select
                                    id="kategoriTindakan"
                                    class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                                >
                                    <option value="Perbaikan Kerusakan Fisik" selected>Perbaikan Kerusakan Fisik</option>
                                    <option value="Pencucian & Laundry Khusus">Pencucian &amp; Laundry Khusus</option>
                                    <option value="Inspeksi Kelengkapan Rutin">Inspeksi Kelengkapan Rutin</option>
                                    <option value="Penggantian Sparepart / Komponen">Penggantian Sparepart / Komponen</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <div>
                            <label for="sumberLaporan" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Sumber Laporan
                            </label>
                            <div class="relative">
                                <select
                                    id="sumberLaporan"
                                    class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                                >
                                    <option value="Pemeriksaan Pasca-Sewa (RR-2026-080)" selected>Pemeriksaan Pasca-Sewa (RR-2026-080)</option>
                                    <option value="Pemeriksaan Pasca-Sewa (RR-2026-071)">Pemeriksaan Pasca-Sewa (RR-2026-071)</option>
                                    <option value="Inspeksi Berkala Gudang">Inspeksi Berkala Gudang</option>
                                    <option value="Laporan Penyewa Saat Check-in">Laporan Penyewa Saat Check-in</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Komponen / Bagian yang Diperiksa (Tag Pills Kuning) -->
                    <div>
                        <label for="inputKomponen" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Komponen / Bagian yang Diperiksa
                        </label>
                        <div class="min-h-[44px] px-3 py-2 rounded-xl bg-slate-50/90 border border-slate-200/90 flex flex-wrap items-center gap-2 focus-within:bg-white focus-within:border-rimba-greenBtn transition" id="komponenContainer">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100/90 text-amber-800 text-[11px] font-extrabold">
                                <span>Resleting Pintu</span>
                                <button type="button" onclick="this.parentElement.remove()" class="text-amber-700 hover:text-amber-950 cursor-pointer">&times;</button>
                            </span>

                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100/90 text-amber-800 text-[11px] font-extrabold">
                                <span>Seam Seal Alas</span>
                                <button type="button" onclick="this.parentElement.remove()" class="text-amber-700 hover:text-amber-950 cursor-pointer">&times;</button>
                            </span>

                            <input
                                type="text"
                                id="inputKomponen"
                                onkeydown="handleAddKomponen(event)"
                                placeholder="+ Tambah komponen lainnya..."
                                class="flex-1 min-w-[160px] bg-transparent text-xs text-slate-600 placeholder-slate-400 focus:outline-none"
                            >
                        </div>
                    </div>

                    <!-- Deskripsi Kendala & Rencana Perbaikan -->
                    <div>
                        <label for="deskripsiKendala" class="block text-xs font-extrabold text-slate-800 mb-2">
                            Deskripsi Kendala &amp; Rencana Perbaikan <span class="text-rose-500">*</span>
                        </label>
                        <textarea
                            id="deskripsiKendala"
                            rows="3"
                            required
                            class="w-full p-4 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs text-slate-600 leading-relaxed focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition resize-none"
                        >Kepala resleting pintu utama macet dan lapisan seam seal pada sudut alas mulai terkelupas.
Tindakan: Penggantian kepala resleting YKK #5 dan pelapisan ulang seam sealer waterproof.</textarea>
                    </div>

                    <!-- Banner Kunci Unit dari Ketersediaan Sewa -->
                    <div class="rounded-xl bg-amber-50/90 border border-amber-300/80 px-4 py-3.5 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-extrabold text-amber-800">Kunci Unit dari Ketersediaan Sewa (Status: Dalam Servis)</p>
                            <p class="text-[11px] text-amber-700/90 mt-0.5">Stok siap sewa pada inventaris akan otomatis berkurang 1 unit hingga servis ditandai selesai.</p>
                        </div>

                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" id="toggleKunciUnit" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-amber-200 rounded-full peer peer-checked:bg-rimba-greenBtn after:content-[''] after:absolute after:top-0.5 after:left-[3px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>

                    <p class="text-[11px] text-slate-400">
                        ID Pencatatan Servis otomatis dibuat setelah disimpan: <span class="font-extrabold text-rimba-greenText">SRV-2026-019</span>
                    </p>
                </section>

                <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Card Atas: Jadwal & Penanganan -->
                    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
                        <div class="pb-3.5 border-b border-slate-100">
                            <h2 class="text-sm font-extrabold text-slate-900">Jadwal &amp; Penanganan</h2>
                        </div>

                        <!-- Tanggal Masuk & Estimasi Selesai -->
                        <div class="grid grid-cols-2 gap-3.5">
                            <div>
                                <label for="tanggalMasuk" class="block text-xs font-extrabold text-slate-800 mb-2">
                                    Tanggal Masuk <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="tanggalMasuk"
                                    value="23 Nov 2026"
                                    required
                                    class="w-full h-11 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                                >
                            </div>

                            <div>
                                <label for="estimasiSelesai" class="block text-xs font-extrabold text-slate-800 mb-2">
                                    Estimasi Selesai <span class="text-rose-500">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="estimasiSelesai"
                                    value="25 Nov 2026"
                                    required
                                    class="w-full h-11 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                                >
                            </div>
                        </div>

                        <!-- Tingkat Prioritas Pengerjaan -->
                        <div>
                            <p class="text-xs font-extrabold text-slate-800 mb-2">Tingkat Prioritas Pengerjaan</p>
                            <div class="grid grid-cols-3 gap-2.5" id="prioritasSelector">
                                <button
                                    type="button"
                                    onclick="selectPrioritas('normal', this)"
                                    class="prio-btn h-10 rounded-xl bg-slate-50/90 hover:bg-slate-100/70 border border-slate-200/90 text-xs font-bold text-slate-500 transition cursor-pointer"
                                >
                                    Normal
                                </button>

                                <button
                                    type="button"
                                    onclick="selectPrioritas('tinggi', this)"
                                    class="prio-btn h-10 rounded-xl bg-amber-50 border-2 border-amber-400 text-xs font-extrabold text-amber-700 transition cursor-pointer"
                                >
                                    Tinggi
                                </button>

                                <button
                                    type="button"
                                    onclick="selectPrioritas('mendesak', this)"
                                    class="prio-btn h-10 rounded-xl bg-slate-50/90 hover:bg-slate-100/70 border border-slate-200/90 text-xs font-bold text-slate-500 transition cursor-pointer"
                                >
                                    Mendesak
                                </button>
                            </div>
                        </div>

                        <!-- Penanggung Jawab / Teknisi -->
                        <div>
                            <label for="teknisiServis" class="block text-xs font-extrabold text-slate-800 mb-2">
                                Penanggung Jawab / Teknisi
                            </label>
                            <div class="relative">
                                <select
                                    id="teknisiServis"
                                    class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                                >
                                    <option value="Tim Workshop Internal (Gudang Utama)" selected>Tim Workshop Internal (Gudang Utama)</option>
                                    <option value="Vendor Jahit & Seam Seal Outdoor">Vendor Jahit &amp; Seam Seal Outdoor</option>
                                    <option value="Tim Laundry & Perawatan Tenda">Tim Laundry &amp; Perawatan Tenda</option>
                                </select>
                                <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>

                            <p class="mt-2.5 text-[11px] text-slate-500">
                                Estimasi Biaya Perbaikan (Opsional): <span class="font-extrabold text-slate-800">Rp 35.000</span>
                            </p>
                        </div>
                    </section>

                    <!-- Card Bawah: Foto Dokumentasi Kondisi -->
                    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-4">
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900">Foto Dokumentasi Kondisi</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Lampirkan foto bagian yang rusak sebagai bukti laporan.</p>
                        </div>

                        <label
                            for="fotoKerusakanInput"
                            class="block rounded-2xl border-2 border-dashed border-slate-300/90 hover:border-amber-400 bg-slate-50/60 hover:bg-amber-50/25 p-7 text-center transition cursor-pointer"
                        >
                            <input type="file" id="fotoKerusakanInput" accept="image/png,image/jpeg" multiple class="hidden" onchange="previewFotoKerusakan(event)">

                            <div id="uploadPlaceholder">
                                <div class="w-11 h-11 rounded-full bg-amber-100/90 text-amber-600 flex items-center justify-center mx-auto">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-5 5m5-5l5 5"/>
                                    </svg>
                                </div>

                                <p class="text-xs font-extrabold text-slate-800 mt-3.5">
                                    Unggah foto kerusakan alat
                                </p>
                                <p class="text-[11px] text-slate-400 mt-1">
                                    Maksimal 3 foto (JPG, PNG, maks. 5MB)
                                </p>
                                <p class="text-[11px] font-extrabold text-rimba-greenText mt-1">
                                    Klik atau seret file ke area ini
                                </p>
                            </div>

                            <div id="uploadPreviewList" class="hidden space-y-2 text-center">
                                <p id="previewFileSummary" class="text-xs font-extrabold text-rimba-greenText"></p>
                                <p class="text-[11px] text-slate-400">Klik untuk mengganti file foto</p>
                            </div>
                        </label>
                    </section>

                </div>

            </form>

            <!-- ================= FOOTER BAR PUTIH ================= -->
            <div class="bg-white rounded-2xl border border-slate-200/70 px-6 py-4 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-slate-500">
                    Status unit akan langsung tercatat pada daftar <span class="font-extrabold text-slate-800">Dalam Servis</span> setelah disimpan.
                </p>

                <div class="flex flex-wrap items-center gap-2.5">
                    <a
                        href="{{ route('operator.servis.kondisi') }}"
                        class="min-w-[84px] h-10 px-5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-extrabold text-slate-700 flex items-center justify-center shadow-2xs transition"
                    >
                        Batal
                    </a>

                    <button
                        type="button"
                        onclick="simpanCatatanServis()"
                        class="h-10 px-6 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-xs font-extrabold text-white shadow-xs transition cursor-pointer"
                    >
                        Simpan Catatan Servis
                    </button>
                </div>
            </div>

        </main>
    </div>

    <script>
        function updateSkuBadge(selectEl) {
            const selectedOption = selectEl.options[selectEl.selectedIndex];
            const sku = selectedOption.getAttribute('data-sku') || 'SKU: INV-TND-001';
            document.getElementById('skuBadgeDisplay').textContent = sku;
        }

        function selectPrioritas(level, btnElement) {
            document.querySelectorAll('#prioritasSelector .prio-btn').forEach(btn => {
                btn.className = 'prio-btn h-10 rounded-xl bg-slate-50/90 hover:bg-slate-100/70 border border-slate-200/90 text-xs font-bold text-slate-500 transition cursor-pointer';
            });

            if (level === 'tinggi') {
                btnElement.className = 'prio-btn h-10 rounded-xl bg-amber-50 border-2 border-amber-400 text-xs font-extrabold text-amber-700 transition cursor-pointer';
            } else if (level === 'mendesak') {
                btnElement.className = 'prio-btn h-10 rounded-xl bg-rose-50 border-2 border-rose-400 text-xs font-extrabold text-rose-700 transition cursor-pointer';
            } else {
                btnElement.className = 'prio-btn h-10 rounded-xl bg-emerald-50 border-2 border-emerald-600 text-xs font-extrabold text-rimba-greenText transition cursor-pointer';
            }
        }

        function handleAddKomponen(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                const input = event.target;
                const val = input.value.trim();
                if (!val) return;

                const pill = document.createElement('span');
                pill.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-100/90 text-amber-800 text-[11px] font-extrabold';
                pill.innerHTML = `<span>${val}</span><button type="button" onclick="this.parentElement.remove()" class="text-amber-700 hover:text-amber-950 cursor-pointer">&times;</button>`;

                input.parentElement.insertBefore(pill, input);
                input.value = '';
            }
        }

        function previewFotoKerusakan(event) {
            const files = event.target.files;
            if (!files || files.length === 0) return;

            const names = Array.from(files).slice(0, 3).map(f => f.name).join(', ');
            document.getElementById('previewFileSummary').textContent = files.length + ' file dipilih: ' + names;
            document.getElementById('uploadPlaceholder').classList.add('hidden');
            document.getElementById('uploadPreviewList').classList.remove('hidden');
        }

        function simpanCatatanServis() {
            const unit = document.getElementById('pilihUnitAlat').value;
            const deskripsi = document.getElementById('deskripsiKendala').value.trim();

            if (!deskripsi) {
                alert('Mohon isi Deskripsi Kendala & Rencana Perbaikan terlebih dahulu.');
                return;
            }

            alert('Catatan servis SRV-2026-019 untuk "' + unit + '" berhasil disimpan!');
            window.location.href = "{{ route('operator.servis.kondisi') }}";
        }
    </script>
</body>
</html>