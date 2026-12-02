<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Pengembalian &amp; Riwayat Denda: {{ $kode ?? 'RR-2026-071' }} — RimbaRent</title>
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

    <div class="min-h-screen px-6 lg:px-12 py-7 max-w-[1440px] mx-auto space-y-6">

        <!-- Breadcrumb & Tombol Kembali -->
        <div class="flex flex-wrap items-center gap-3.5 text-xs">
            <a href="{{ route('operator.pengembalian') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-rimba-greenText font-extrabold shadow-2xs transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Pengembalian</span>
            </a>

            <div class="flex items-center gap-2 text-slate-400 font-medium">
                <a href="{{ route('operator.pengembalian') }}" class="hover:text-slate-600">Pengembalian</a>
                <span>/</span>
                <span class="font-extrabold text-slate-800">Detail Pengembalian {{ $kode ?? 'RR-2026-071' }}</span>
            </div>
        </div>

        <!-- Judul Utama + Badge Selesai & Tuntas -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Detail Pengembalian &amp; Riwayat Denda: {{ $kode ?? 'RR-2026-071' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Berita acara pemeriksaan kondisi fisik alat, pengembalian jaminan e-KTP, dan rincian penyelesaian denda.
                </p>
            </div>

            <span class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-100/90 border border-emerald-200/80 text-emerald-700 text-xs font-extrabold shadow-2xs">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Selesai &amp; Tuntas</span>
            </span>
        </div>

        <!-- Grid 2 Kolom Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-6">

                <!-- Bagian 1: Identitas Penyewa & Waktu Pengembalian -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                        1. Identitas Penyewa &amp; Waktu Pengembalian
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <!-- Kartu Penyewa -->
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-4 flex flex-col justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                    RM
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Rina Melati</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">+62 857-8899-001</p>
                                </div>
                            </div>

                            <div class="mt-3.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>e-KTP Asli Sudah Dikembalikan</span>
                                </span>
                            </div>
                        </div>

                        <!-- Kartu Waktu Pengembalian Aktual -->
                        <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/60 p-4">
                            <p class="text-[10px] font-extrabold tracking-wider text-emerald-800 uppercase">
                                WAKTU PENGEMBALIAN AKTUAL
                            </p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">
                                18 Nov 2026 • 09:48 WIB
                            </p>
                            <p class="text-[11px] font-extrabold text-emerald-700 mt-1">
                                Tepat Waktu (Jadwal: 10:00 WIB)
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                Diperiksa oleh: Operator (Petugas Rental)
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Hasil Pemeriksaan Kondisi Fisik Alat -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                        2. Hasil Pemeriksaan Kondisi Fisik Alat (Total 6 Unit)
                    </h2>

                    <div class="space-y-3">
                        <!-- Item 1: Sleeping Bag (Kondisi Baik) -->
                        <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center shrink-0">
                                    <div class="w-5 h-7 rounded-full bg-rimba-greenBtn"></div>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">4x Sleeping Bag Polar Bulu Angsa</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Kelengkapan: 4 unit sleeping bag + 4 kantong kompresi lengkap</p>
                                </div>
                            </div>

                            <span class="self-start sm:self-auto inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold whitespace-nowrap">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Kondisi Baik</span>
                            </span>
                        </div>

                        <!-- Item 2: Matras Angin Inflatable (Denda Cuci) -->
                        <div class="rounded-xl border border-amber-300/80 bg-amber-50/70 px-4 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                                    <div class="w-6 h-4 rounded-md bg-rimba-coral"></div>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">2x Matras Angin Inflatable</p>
                                    <p class="text-[11px] font-bold text-amber-700 mt-0.5">
                                        Temuan: 1 unit terkena lumpur tebal &amp; basah (perlu cuci khusus)
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        Katup angin aman, tidak ada kebocoran • 1 unit lainnya bersih
                                    </p>
                                </div>
                            </div>

                            <span class="self-start sm:self-auto inline-flex items-center gap-1 px-3 py-1 rounded-full bg-amber-100 border border-amber-300/80 text-amber-800 text-[11px] font-bold whitespace-nowrap">
                                <span>! Denda Cuci Rp 25.000</span>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Berita Acara Serah Terima & Jaminan -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                        3. Berita Acara Serah Terima &amp; Jaminan
                    </h2>

                    <div class="space-y-2.5 text-xs">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-emerald-600 cursor-pointer">
                            <span class="font-bold text-slate-800">Seluruh unit &amp; aksesoris (6/6 unit) telah diterima kembali di gudang</span>
                        </label>

                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-emerald-600 cursor-pointer">
                            <span class="font-bold text-slate-800">Denda pembersihan Rp 25.000 telah dilunasi penyewa di tempat</span>
                        </label>

                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-emerald-600 cursor-pointer">
                            <span class="font-bold text-slate-800">Kartu identitas jaminan (e-KTP asli Rina Melati) telah diserahkan kembali</span>
                        </label>
                    </div>

                    <!-- Catatan Pemeriksaan Operator -->
                    <div class="mt-4">
                        <p class="text-[11px] font-bold text-slate-600 mb-1.5">Catatan Pemeriksaan Operator</p>
                        <div id="catatanOperatorDisplay" class="rounded-xl bg-slate-50/90 border border-slate-200/80 px-4 py-3 text-xs text-slate-700 leading-relaxed">
                            “4 Sleeping Bag masuk keranjang laundry reguler. 1 Matras Angin dialihkan ke antrian pencucian &amp; pengeringan sebelum masuk stok siap sewa kembali.”
                        </div>
                    </div>

                    <p class="mt-3.5 text-[11px] text-slate-400">
                        * Stok 5 unit bersih otomatis kembali tersedia di katalog, sedangkan 1 unit matras masuk status <span class="font-bold text-slate-600">Perawatan / Laundry</span>.
                    </p>
                </div>

            </section>

            <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">

                <!-- Header Rincian Denda -->
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900">Rincian Denda &amp; Penyelesaian</h2>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Denda Lunas</span>
                    </span>
                </div>

                <!-- Box Rincian Biaya & Denda -->
                <div class="rounded-2xl bg-emerald-50/75 border border-emerald-200/60 p-5 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Biaya Sewa Awal (Lunas QRIS)</span>
                        <span class="font-extrabold text-slate-900">Rp 160.000</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Denda Keterlambatan (0 Jam)</span>
                        <span class="font-extrabold text-emerald-700">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Denda Kerusakan Berat / Hilang</span>
                        <span id="dendaKerusakanDisplay" class="font-extrabold text-emerald-700">Rp 0</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-amber-700">Biaya Pembersihan Lumpur (1 Matras)</span>
                        <span class="font-extrabold text-amber-700">+ Rp 25.000</span>
                    </div>

                    <div class="border-t border-emerald-200/70 pt-3 mt-1 flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900">Total Denda Dibayarkan</span>
                        <span id="totalDendaDisplay" class="text-lg font-extrabold text-slate-900">Rp 25.000</span>
                    </div>

                    <p class="text-[11px] font-bold text-emerald-700 pt-0.5">
                        Metode Bayar Denda: QRIS di Toko • 18 Nov 2026 (09:50 WIB)
                    </p>
                </div>

                <!-- Dokumentasi Kondisi Alat Kembali -->
                <div>
                    <h3 class="text-xs font-extrabold text-slate-900 mb-3">Dokumentasi Kondisi Alat Kembali</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Foto 1: Bersih -->
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 p-3 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                                <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-extrabold text-slate-800 truncate">foto_sb_ok.jpg</p>
                                <p class="text-[10px] text-slate-400">Kondisi bersih</p>
                                <button type="button" onclick="openFotoModal('foto_sb_ok.jpg', '4x Sleeping Bag Polar Bulu Angsa dalam kondisi bersih dan lengkap.')" class="text-[10px] font-extrabold text-rimba-greenText hover:underline mt-0.5 cursor-pointer">
                                    Lihat Foto
                                </button>
                            </div>
                        </div>

                        <!-- Foto 2: Kotor -->
                        <div class="rounded-xl bg-amber-50/75 border border-amber-200/80 p-3 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center shrink-0 text-amber-700 font-extrabold text-sm">
                                !
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-extrabold text-amber-800 truncate">matras_kotor.jpg</p>
                                <p class="text-[10px] text-amber-700/80">Bukti denda cuci</p>
                                <button type="button" onclick="openFotoModal('matras_kotor.jpg', '1x Matras Angin Inflatable terkena lumpur tebal & basah, dikenakan biaya cuci khusus Rp 25.000.')" class="text-[10px] font-extrabold text-amber-800 hover:underline mt-0.5 cursor-pointer">
                                    Lihat Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="space-y-2.5 pt-1">
                    <button
                        type="button"
                        onclick="window.print()"
                        class="w-full h-11 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold flex items-center justify-center shadow-xs transition cursor-pointer"
                    >
                        Cetak Bukti Pengembalian &amp; Kwitansi Denda
                    </button>

                    <button
                        type="button"
                        onclick="openDendaModal()"
                        class="w-full h-10 rounded-xl bg-amber-50 hover:bg-amber-100/80 border border-amber-300/80 text-amber-800 text-xs font-extrabold transition cursor-pointer"
                    >
                        + Tambah / Sesuaikan Catatan Denda
                    </button>

                    <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                        <a
                            href="https://wa.me/628578899001?text=Halo%20Rina%20Melati,%20bukti%20pengembalian%20dan%20kwitansi%20denda%20{{ $kode ?? 'RR-2026-071' }}%20telah%20selesai%20diproses."
                            target="_blank"
                            class="h-10 rounded-xl bg-white hover:bg-slate-50 border border-rimba-greenBtn/70 text-rimba-greenText text-xs font-extrabold flex items-center justify-center transition"
                        >
                            Chat WA Penyewa
                        </a>

                        <a
                            href="{{ route('operator.pengembalian') }}"
                            class="h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-extrabold flex items-center justify-center transition"
                        >
                            Tutup Detail
                        </a>
                    </div>

                    <p class="text-center text-[11px] text-slate-400 pt-1">
                        Transaksi ini telah tercatat otomatis pada menu Riwayat Transaksi.
                    </p>
                </div>

            </section>
        </div>
    </div>

    <!-- Modal Lihat Foto Dokumentasi -->
    <div id="fotoModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50" onclick="closeFotoModal()">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl space-y-3" onclick="event.stopPropagation()">
            <h3 id="fotoModalTitle" class="text-sm font-extrabold text-slate-900">Dokumentasi Foto</h3>
            <div class="rounded-xl bg-slate-100 border border-slate-200 p-6 text-center">
                <p id="fotoModalDesc" class="text-xs text-slate-600 leading-relaxed"></p>
            </div>
            <button type="button" onclick="closeFotoModal()" class="w-full py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>

    <!-- ================= MODAL TAMBAH DENDA KERUSAKAN UNIT ================= -->
    <div id="dendaModal" class="fixed inset-0 bg-slate-900/45 hidden items-center justify-center p-4 z-50" onclick="closeDendaModal()">
        <div class="bg-white rounded-2xl max-w-[490px] w-full shadow-2xl border border-slate-200/80 overflow-hidden" onclick="event.stopPropagation()">

            <!-- Header Modal -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">
                        Tambah Denda Kerusakan Unit
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">
                        Kode Pesanan:
                        <span class="font-extrabold text-rimba-greenText">{{ $kode ?? 'RR-2026-080' }}</span>
                        <span class="mx-1 text-slate-400">•</span>
                        <span>Siti Rahma</span>
                    </p>
                </div>

                <button
                    type="button"
                    onclick="closeDendaModal()"
                    aria-label="Tutup modal"
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200/80 flex items-center justify-center text-slate-500 transition shrink-0 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Body Modal -->
            <div class="px-6 py-5 space-y-4">
                <!-- Field 1: Jenis / Kategori Kerusakan -->
                <div>
                    <label for="jenisKerusakanInput" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Jenis / Kategori Kerusakan
                    </label>
                    <div class="relative">
                        <select
                            id="jenisKerusakanInput"
                            class="w-full h-11 pl-3.5 pr-10 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-semibold text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn appearance-none cursor-pointer transition"
                        >
                            <option value="Resleting Rusak / Kain Robek (Tenda/Carrier)" selected>Resleting Rusak / Kain Robek (Tenda/Carrier)</option>
                            <option value="Frame Tenda Patah / Bengkok">Frame Tenda Patah / Bengkok</option>
                            <option value="Aksesoris / Pasak / Kantong Hilang">Aksesoris / Pasak / Kantong Hilang</option>
                            <option value="Alat Kotor Lumpur Berat (Cuci Khusus)">Alat Kotor Lumpur Berat (Cuci Khusus)</option>
                        </select>
                        <svg class="w-4 h-4 text-slate-400 absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </div>
                </div>

                <!-- Field 2: Nominal Biaya Denda (Rp) -->
                <div>
                    <label for="nominalDendaInput" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Nominal Biaya Denda (Rp)
                    </label>
                    <input
                        type="text"
                        id="nominalDendaInput"
                        value="Rp 75.000"
                        oninput="formatRupiahInput(this)"
                        class="w-full h-11 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-rose-600 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                    >
                </div>

                <!-- Field 3: Catatan Pemeriksaan Operator -->
                <div>
                    <label for="catatanOperatorInput" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Catatan Pemeriksaan Operator
                    </label>
                    <textarea
                        id="catatanOperatorInput"
                        rows="3"
                        class="w-full p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs text-slate-600 leading-relaxed focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition resize-none"
                    >Resleting pada pintu utama tenda macet karena tersangkut kain flysheet, butuh perbaikan jahit ringan.</textarea>
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <button
                    type="button"
                    onclick="closeDendaModal()"
                    class="min-w-[92px] h-10 px-5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-extrabold text-slate-700 transition cursor-pointer"
                >
                    Batal
                </button>

                <button
                    type="button"
                    onclick="simpanDendaKerusakan()"
                    class="min-w-[96px] h-10 px-5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-xs font-extrabold text-white shadow-xs transition cursor-pointer"
                >
                    Simpan
                </button>
            </div>

        </div>
    </div>

    <script>
        function openFotoModal(title, desc) {
            document.getElementById('fotoModalTitle').textContent = title;
            document.getElementById('fotoModalDesc').textContent = desc;
            const modal = document.getElementById('fotoModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeFotoModal() {
            const modal = document.getElementById('fotoModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function openDendaModal() {
            const modal = document.getElementById('dendaModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDendaModal() {
            const modal = document.getElementById('dendaModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function formatRupiahInput(input) {
            const angka = input.value.replace(/\D/g, '');
            if (!angka) {
                input.value = 'Rp 0';
                return;
            }
            input.value = 'Rp ' + parseInt(angka, 10).toLocaleString('id-ID');
        }

        function simpanDendaKerusakan() {
            const nominalText = document.getElementById('nominalDendaInput').value;
            const nominalAngka = parseInt(nominalText.replace(/\D/g, ''), 10) || 0;
            const catatanBaru = document.getElementById('catatanOperatorInput').value.trim();

            document.getElementById('dendaKerusakanDisplay').textContent = '+ Rp ' + nominalAngka.toLocaleString('id-ID');
            document.getElementById('dendaKerusakanDisplay').className = 'font-extrabold text-rose-600';

            const totalAkhir = 25000 + nominalAngka;
            document.getElementById('totalDendaDisplay').textContent = 'Rp ' + totalAkhir.toLocaleString('id-ID');

            if (catatanBaru) {
                document.getElementById('catatanOperatorDisplay').textContent = '“' + catatanBaru + '”';
            }

            closeDendaModal();
        }
    </script>
</body>
</html>