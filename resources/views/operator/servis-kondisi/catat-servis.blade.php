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
                                    class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700