<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Lengkap Operasional — RimbaRent</title>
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
                            sidebarActive: '#386346',
                            cream: '#F4F3DC',
                            coral: '#DF6E50',
                            coralHover: '#CC5E41',
                            greenBtn: '#265335',
                            greenText: '#1F5C35',
                            highlightRow: '#FDF5DF',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased selection:bg-rimba-coral selection:text-white">

    <div class="min-h-screen flex flex-col">

        <!-- ================= TOP NAVBAR PUTIH ================= -->
        <header class="bg-white border-b border-slate-200/70 px-6 lg:px-10 h-20 flex items-center justify-between gap-4">
            <!-- Kiri: Logo R + Tombol Kembali ke Dashboard -->
            <div class="flex items-center gap-4">
                <a href="{{ route('halaman.operator') }}" class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shrink-0 shadow-xs">
                    R
                </a>

                <a href="{{ route('halaman.operator') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100/90 hover:bg-slate-200/70 text-rimba-greenText text-xs font-extrabold transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>

            <!-- Kanan: Pencarian, Notifikasi, Profil Operator -->
            <div class="flex items-center gap-3.5">
                <div class="relative hidden sm:block w-60 md:w-72">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        id="searchAgendaInput"
                        onkeyup="filterAgenda()"
                        placeholder="Cari kode pesanan atau pelanggan..."
                        class="w-full h-9 pl-9 pr-3.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                    >
                </div>

                <!-- Notifikasi -->
                <button type="button" class="relative w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200/80 flex items-center justify-center text-amber-500 transition cursor-pointer" title="Notifikasi">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <!-- Profil Operator -->
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                        OP
                    </div>
                    <div class="hidden md:block text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">
                            {{ Auth::check() ? Auth::user()->name : 'Operator' }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Petugas Rental</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- ================= KONTEN UTAMA ================= -->
        <main class="flex-1 px-6 lg:px-10 py-6 space-y-5 max-w-[1440px] w-full mx-auto">

            <!-- Judul Halaman + Pemilih Tanggal & Tombol Unduh Jadwal -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Jadwal Lengkap Operasional
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Agenda pengambilan, pengembalian, dan pemeriksaan kondisi peralatan rental
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <!-- Dropdown Tanggal -->
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-500 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <select
                            aria-label="Pilih Tanggal Operasional"
                            class="h-10 pl-10 pr-9 rounded-xl bg-white border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs focus:outline-none focus:border-rimba-greenBtn appearance-none cursor-pointer"
                        >
                            <option value="2026-11-18" selected>Rabu, 18 Nov 2026</option>
                            <option value="2026-11-19">Kamis, 19 Nov 2026</option>
                            <option value="2026-11-20">Jumat, 20 Nov 2026</option>
                        </select>
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>

                    <!-- Tombol Unduh Jadwal -->
                    <button
                        type="button"
                        onclick="window.print()"
                        class="h-10 px-4 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-bold shadow-xs transition cursor-pointer"
                    >
                        Unduh Jadwal
                    </button>
                </div>
            </div>

            <!-- Bar Navigasi Hari Mingguan -->
            <div class="bg-white rounded-2xl border border-slate-200/70 px-4 py-3 shadow-2xs flex items-center justify-between gap-2 overflow-x-auto">
                <!-- Panah Kiri -->
                <button type="button" class="w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-slate-200/70 flex items-center justify-center text-slate-500 shrink-0 transition cursor-pointer" title="Minggu Sebelumnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- 7 Hari -->
                <div class="flex-1 grid grid-cols-7 gap-2 min-w-[680px] text-center">
                    <button type="button" class="py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="block text-[11px] text-slate-400 font-medium">Senin</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">16 Nov</span>
                    </button>

                    <button type="button" class="py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="block text-[11px] text-slate-400 font-medium">Selasa</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">17 Nov</span>
                    </button>

                    <!-- Hari Aktif: Rabu -->
                    <button type="button" class="py-2 px-3 rounded-xl bg-rimba-greenBtn text-white shadow-xs cursor-pointer">
                        <span class="block text-[10px] text-emerald-200/90 font-semibold">Rabu (Hari Ini)</span>
                        <span class="block text-xs font-extrabold text-white mt-0.5">18 Nov • 6 Agenda</span>
                    </button>

                    <!-- Kamis dengan indikator titik oranye -->
                    <button type="button" class="relative py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="w-1.5 h-1.5 rounded-full bg-rimba-coral absolute top-2 right-6"></span>
                        <span class="block text-[11px] text-slate-400 font-medium">Kamis</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">19 Nov</span>
                    </button>

                    <button type="button" class="py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="block text-[11px] text-slate-400 font-medium">Jumat</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">20 Nov</span>
                    </button>

                    <button type="button" class="py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="block text-[11px] text-slate-400 font-medium">Sabtu</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">21 Nov</span>
                    </button>

                    <button type="button" class="py-2 px-2 rounded-xl hover:bg-slate-50 transition cursor-pointer">
                        <span class="block text-[11px] text-slate-400 font-medium">Minggu</span>
                        <span class="block text-xs font-extrabold text-slate-800 mt-0.5">22 Nov</span>
                    </button>
                </div>

                <!-- Panah Kanan -->
                <button type="button" class="w-8 h-8 rounded-lg bg-slate-100/90 hover:bg-slate-200/70 flex items-center justify-center text-slate-500 shrink-0 transition cursor-pointer" title="Minggu Berikutnya">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>

            <!-- Filter Pills Kategori + Info Tanggal -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2" id="categoryTabs">
                    <button
                        type="button"
                        onclick="setCategoryFilter('all', this)"
                        class="cat-btn px-4 py-2 rounded-full bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
                    >
                        Semua (6)
                    </button>

                    <button
                        type="button"
                        onclick="setCategoryFilter('Pengambilan', this)"
                        class="cat-btn inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
                    >
                        <span class="w-2 h-2 rounded-full bg-emerald-700"></span>
                        <span>Pengambilan (2)</span>
                    </button>

                    <button
                        type="button"
                        onclick="setCategoryFilter('Pengembalian', this)"
                        class="cat-btn inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
                    >
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        <span>Pengembalian (2)</span>
                    </button>

                    <button
                        type="button"
                        onclick="setCategoryFilter('Pemeriksaan', this)"
                        class="cat-btn inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
                    >
                        <span class="w-2 h-2 rounded-full bg-rimba-coral"></span>
                        <span>Pemeriksaan (2)</span>
                    </button>
                </div>

                <p class="text-xs text-slate-500">
                    Menampilkan seluruh agenda untuk <span class="font-extrabold text-slate-800">18 November 2026</span>
                </p>
            </div>

            <!-- Card Utama Timeline Jadwal -->
            <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
                <div class="overflow-x-auto">
                    <div class="min-w-[820px]">
                        <!-- Header Kolom -->
                        <div class="grid grid-cols-12 pb-3.5 px-3 border-b border-slate-100 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                            <div class="col-span-2">WAKTU</div>
                            <div class="col-span-4">AKTIVITAS &amp; KODE PESANAN</div>
                            <div class="col-span-3">PELANGGAN &amp; DETAIL ALAT</div>
                            <div class="col-span-1 text-center">STATUS</div>
                            <div class="col-span-2 text-center">TINDAKAN</div>
                        </div>

                        @php
                            $agendaList = [
                                [
                                    'waktu' => '09:00',
                                    'sub_waktu' => 'WIB',
                                    'is_now' => false,
                                    'dot' => 'green',
                                    'kategori' => 'Pengambilan',
                                    'aktivitas' => 'Pengambilan Alat (Check-out)',
                                    'kode' => 'RR-2026-081',
                                    'kode_is_link' => true,
                                    'pelanggan' => 'Andi Pratama',
                                    'detail' => '2 Item • Tenda Dome 4P, Carrier 60L',
                                    'status' => 'Selesai',
                                    'tindakan' => 'Lihat Bukti',
                                    'tindakan_style' => 'outline',
                                    'url' => route('operator.pesanan.masuk'),
                                ],
                                [
                                    'waktu' => '11:30',
                                    'sub_waktu' => 'WIB',
                                    'is_now' => false,
                                    'dot' => 'green',
                                    'kategori' => 'Pengembalian',
                                    'aktivitas' => 'Pengembalian Alat (Check-in)',
                                    'kode' => 'RR-2026-074',
                                    'kode_is_link' => true,
                                    'pelanggan' => 'Rizky Ramadhan',
                                    'detail' => '4 Item • Kompor Portable, Matras, Sleeping Bag',
                                    'status' => 'Selesai',
                                    'tindakan' => 'Detail',
                                    'tindakan_style' => 'outline',
                                    'url' => route('operator.pengembalian'),
                                ],
                                [
                                    'waktu' => '13:00',
                                    'sub_waktu' => 'Sekarang',
                                    'is_now' => true,
                                    'dot' => 'amber',
                                    'kategori' => 'Pengembalian',
                                    'aktivitas' => 'Pengembalian Alat',
                                    'kode' => 'RR-2026-080',
                                    'kode_is_link' => true,
                                    'pelanggan' => 'Siti Rahma',
                                    'detail' => '3 Item • Kamera Mirrorless, Tripod, Lensa Kit',
                                    'status' => 'Menunggu',
                                    'tindakan' => 'Proses Kembali',
                                    'tindakan_style' => 'coral',
                                    'url' => route('operator.pengembalian'),
                                ],
                                [
                                    'waktu' => '15:20',
                                    'sub_waktu' => 'WIB',
                                    'is_now' => false,
                                    'dot' => 'amber',
                                    'kategori' => 'Pengambilan',
                                    'aktivitas' => 'Pengambilan Alat',
                                    'kode' => 'RR-2026-079',
                                    'kode_is_link' => true,
                                    'pelanggan' => 'Budi Santoso',
                                    'detail' => '1 Item • Proyektor Portable Epson',
                                    'status' => 'Terjadwal',
                                    'tindakan' => 'Check-out Alat',
                                    'tindakan_style' => 'green',
                                    'url' => route('operator.pesanan.masuk'),
                                ],
                                [
                                    'waktu' => '16:00',
                                    'sub_waktu' => 'WIB',
                                    'is_now' => false,
                                    'dot' => 'green',
                                    'kategori' => 'Pemeriksaan',
                                    'aktivitas' => 'Pemeriksaan Kondisi Alat',
                                    'kode' => 'Inspeksi Rutin Gudang',
                                    'kode_is_link' => false,
                                    'pelanggan' => 'Area Gudang Utama',
                                    'detail' => '3 Unit • Tenda Keluarga & Lampu Lentera',
                                    'status' => 'Terjadwal',
                                    'tindakan' => 'Periksa Alat',
                                    'tindakan_style' => 'outline',
                                    'url' => route('operator.servis.kondisi'),
                                ],
                                [
                                    'waktu' => '17:15',
                                    'sub_waktu' => 'WIB',
                                    'is_now' => false,
                                    'dot' => 'green',
                                    'kategori' => 'Pemeriksaan',
                                    'aktivitas' => 'Pemeriksaan Alat Pasca-Sewa',
                                    'kode' => 'RR-2026-074',
                                    'kode_is_link' => true,
                                    'pelanggan' => 'Area Servis & Kebersihan',
                                    'detail' => '4 Item • Pengecekan kelengkapan & pembersihan',
                                    'status' => 'Terjadwal',
                                    'tindakan' => 'Periksa Alat',
                                    'tindakan_style' => 'outline',
                                    'url' => route('operator.servis.kondisi'),
                                ],
                            ];
                        @endphp

                        <!-- Daftar Baris Agenda -->
                        <div class="divide-y divide-slate-100" id="agendaList">
                            @foreach ($agendaList as $index => $agenda)
                                <div
                                    class="agenda-row grid grid-cols-12 items-center py-4 px-3 transition {{ $agenda['is_now'] ? 'bg-rimba-highlightRow rounded-xl my-1 border-y-0' : 'hover:bg-slate-50/70' }}"
                                    data-category="{{ $agenda['kategori'] }}"
                                >
                                    <!-- Kolom 1: Waktu + Titik Garis Vertikal -->
                                    <div class="col-span-2 flex items-center justify-between pr-6">
                                        <div>
                                            <p class="text-sm font-extrabold {{ $agenda['is_now'] ? 'text-amber-600' : 'text-slate-900' }} leading-none">
                                                {{ $agenda['waktu'] }}
                                            </p>
                                            <p class="text-[10px] mt-1 {{ $agenda['is_now'] ? 'font-bold text-amber-600' : 'text-slate-400' }}">
                                                {{ $agenda['sub_waktu'] }}
                                            </p>
                                        </div>

                                        <!-- Titik & Garis Timeline -->
                                        <div class="relative flex items-center justify-center w-5 h-full">
                                            @if ($index > 0)
                                                <span class="w-px h-7 border-l border-dashed border-slate-300 absolute -top-6"></span>
                                            @endif
                                            @if ($index < count($agendaList) - 1)
                                                <span class="w-px h-7 border-l border-dashed border-slate-300 absolute -bottom-6"></span>
                                            @endif

                                            @if ($agenda['dot'] === 'green')
                                                <span class="w-3.5 h-3.5 rounded-full bg-emerald-100 flex items-center justify-center z-10">
                                                    <span class="w-2 h-2 rounded-full bg-emerald-800"></span>
                                                </span>
                                            @else
                                                <span class="w-3.5 h-3.5 rounded-full bg-amber-100 flex items-center justify-center z-10">
                                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Kolom 2: Aktivitas & Kode -->
                                    <div class="col-span-4 pr-3">
                                        <p class="text-xs font-extrabold text-slate-900">{{ $agenda['aktivitas'] }}</p>
                                        <p class="text-[11px] mt-0.5 {{ $agenda['kode_is_link'] ? 'font-extrabold text-rimba-greenText' : 'text-slate-400 font-medium' }}">
                                            {{ $agenda['kode'] }}
                                        </p>
                                    </div>

                                    <!-- Kolom 3: Pelanggan & Detail Alat -->
                                    <div class="col-span-3 pr-3">
                                        <p class="text-xs font-extrabold text-slate-800">{{ $agenda['pelanggan'] }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $agenda['detail'] }}</p>
                                    </div>

                                    <!-- Kolom 4: Status -->
                                    <div class="col-span-1 text-center">
                                        @if ($agenda['status'] === 'Selesai')
                                            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                                Selesai
                                            </span>
                                        @elseif ($agenda['status'] === 'Menunggu')
                                            <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                                Menunggu
                                            </span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                                Terjadwal
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Kolom 5: Tindakan -->
                                    <div class="col-span-2 text-center">
                                        @if ($agenda['tindakan_style'] === 'coral')
                                            <a
                                                href="{{ $agenda['url'] }}"
                                                class="inline-block min-w-[112px] px-4 py-1.5 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-bold shadow-2xs transition"
                                            >
                                                {{ $agenda['tindakan'] }}
                                            </a>
                                        @elseif ($agenda['tindakan_style'] === 'green')
                                            <a
                                                href="{{ $agenda['url'] }}"
                                                class="inline-block min-w-[112px] px-4 py-1.5 rounded-lg bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-[11px] font-bold shadow-2xs transition"
                                            >
                                                {{ $agenda['tindakan'] }}
                                            </a>
                                        @else
                                            <a
                                                href="{{ $agenda['url'] }}"
                                                class="inline-block min-w-[112px] px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition"
                                            >
                                                {{ $agenda['tindakan'] }}
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Footer Card -->
                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px]">
                    <p class="text-slate-400">Menampilkan 6 dari 6 agenda operasional hari ini</p>
                    <p class="font-bold text-slate-500">RimbaRent Platform v2.4.0</p>
                </div>
            </section>

        </main>
    </div>

    <script>
        let currentCategory = 'all';

        function setCategoryFilter(category, btnElement) {
            currentCategory = category;

            document.querySelectorAll('#categoryTabs .cat-btn').forEach(btn => {
                btn.classList.remove('bg-rimba-greenBtn', 'text-white');
                btn.classList.add('bg-white', 'hover:bg-slate-50', 'border', 'border-slate-200/80', 'text-slate-700');
            });

            btnElement.classList.remove('bg-white', 'hover:bg-slate-50', 'border', 'border-slate-200/80', 'text-slate-700');
            btnElement.classList.add('bg-rimba-greenBtn', 'text-white');

            filterAgenda();
        }

        function filterAgenda() {
            const keyword = document.getElementById('searchAgendaInput').value.toLowerCase();
            const rows = document.querySelectorAll('#agendaList .agenda-row');

            rows.forEach(row => {
                const rowCategory = row.getAttribute('data-category');
                const rowText = row.textContent.toLowerCase();

                const matchCategory = (currentCategory === 'all' || rowCategory === currentCategory);
                const matchKeyword = rowText.includes(keyword);

                row.style.display = (matchCategory && matchKeyword) ? '' : 'none';
            });
        }
    </script>
</body>
</html>