<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Penyewaan: {{ $kode ?? 'RR-2026-072' }} — RimbaRent</title>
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

        <!-- ================= TOP NAVBAR PUTIH PENUH (TANPA SIDEBAR) ================= -->
        <header class="bg-white border-b border-slate-200/70 px-6 lg:px-10 h-20 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight truncate">
                    Manajemen Penyewaan Aktif
                </h1>
                <p class="text-xs text-slate-400 mt-0.5 truncate">
                    Pantau alat yang sedang disewa dan masa peminjaman pelanggan
                </p>
            </div>

            <div class="flex items-center gap-3.5 shrink-0">
                <!-- Search Input -->
                <div class="relative hidden sm:block w-56 md:w-64">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input
                        type="text"
                        placeholder="Cari penyewa..."
                        class="w-full h-9 pl-9 pr-3.5 rounded-xl bg-slate-100/90 border border-slate-200/70 text-xs text-slate-700 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                    >
                </div>

                <!-- Tombol Notifikasi -->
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
        <main class="flex-1 px-6 lg:px-10 py-6 max-w-[1440px] w-full mx-auto space-y-6">

            <!-- Breadcrumb & Tombol Kembali -->
            <div class="flex flex-wrap items-center gap-3.5 text-xs">
                <a href="{{ route('operator.penyewaan.aktif') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-rimba-greenText font-extrabold shadow-2xs transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    <span>Kembali ke Daftar Aktif</span>
                </a>

                <div class="flex items-center gap-2 text-slate-400 font-medium">
                    <a href="{{ route('operator.penyewaan.aktif') }}" class="hover:text-slate-600">Penyewaan Aktif</a>
                    <span>/</span>
                    <span class="font-extrabold text-slate-800">Detail Penyewaan {{ $kode ?? 'RR-2026-072' }}</span>
                </div>
            </div>

            <!-- Judul Utama + Badge Status Berjalan -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                        Detail Penyewaan: {{ $kode ?? 'RR-2026-072' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Informasi lengkap penyewa, jaminan identitas, jadwal peminjaman, rincian item alat, dan riwayat log petugas.
                    </p>
                </div>

                <span class="self-start sm:self-auto px-5 py-1.5 rounded-full bg-emerald-100/90 border border-emerald-200/80 text-emerald-700 text-xs font-extrabold shadow-2xs">
                    Berjalan
                </span>
            </div>

            <!-- Grid 2 Kolom Utama -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
                <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-6">

                    <!-- Bagian 1: Informasi Penyewa & Jaminan Identitas -->
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                            1. Informasi Penyewa &amp; Jaminan Identitas
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                            <!-- Kartu Penyewa -->
                            <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-4 flex flex-col justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                        NS
                                    </div>
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">Nicholas Saputra</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">+62 811-3322-114</p>
                                    </div>
                                </div>

                                <p class="mt-4 text-[11px] font-bold text-slate-700">
                                    Jaminan Ditahan: <span class="text-slate-900">e-KTP Asli (Loker #A-04)</span>
                                </p>
                            </div>

                            <!-- Kartu Periode Peminjaman Aktif -->
                            <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/60 p-4">
                                <p class="text-[10px] font-extrabold tracking-wider text-emerald-800 uppercase">
                                    PERIODE PEMINJAMAN AKTIF
                                </p>
                                <p class="text-xs font-extrabold text-slate-900 mt-1.5">
                                    Diambil: 19 Nov 2026 • 10:15 WIB
                                </p>
                                <p class="text-xs font-extrabold text-emerald-700 mt-1">
                                    Batas Kembali: 21 Nov 2026 • 10:00 WIB
                                </p>
                                <p class="text-[11px] text-slate-500 mt-1.5">
                                    Durasi: 2 Hari • Status: Masih dalam masa sewa
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 2: Daftar Alat yang Sedang Disewa -->
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                            2. Daftar Alat yang Sedang Disewa (2 Item / 3 Unit)
                        </h3>

                        <div class="space-y-3">
                            <!-- Item 1: Set Alat Masak Outdoor -->
                            <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center shrink-0">
                                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                                            <rect x="6" y="11" width="12" height="7" rx="1.5" fill="#1D442B"/>
                                            <path d="M12 5C12 5 10 7.2 10 8.5C10 9.6 10.9 10.5 12 10.5C13.1 10.5 14 9.6 14 8.5C14 7.2 12 5 12 5Z" fill="#DF6E50"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">1x Set Alat Masak Outdoor</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Kode Unit: MSK-018 • Termasuk kompor portable, panci nesting &amp; tas jaring</p>
                                        <p class="text-[11px] font-bold text-emerald-700 mt-0.5">Kondisi saat serah terima: Baik &amp; Lengkap</p>
                                    </div>
                                </div>

                                <div class="text-right whitespace-nowrap">
                                    <p class="text-xs font-extrabold text-slate-900">Rp 40.000</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Rp 20.000 × 2 hari</p>
                                </div>
                            </div>

                            <!-- Item 2: Headlamp -->
                            <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center shrink-0">
                                        <div class="w-6 h-4 rounded-md bg-amber-500 flex items-center justify-center">
                                            <span class="w-2 h-2 rounded-full bg-white"></span>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">2x Headlamp</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Kode Unit: HLP-041, HLP-042 • Baterai penuh + strap elastis</p>
                                        <p class="text-[11px] font-bold text-emerald-700 mt-0.5">Kondisi saat serah terima: Menyala normal &amp; lengkap</p>
                                    </div>
                                </div>

                                <div class="text-right whitespace-nowrap">
                                    <p class="text-xs font-extrabold text-slate-900">Rp 30.000</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Rp 7.500/unit × 2 hari</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bagian 3: Catatan Petugas & Riwayat Aktivitas -->
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                            3. Catatan Petugas &amp; Riwayat Aktivitas
                        </h3>

                        <!-- Box Catatan Serah Terima -->
                        <div class="rounded-xl bg-amber-50/90 border border-amber-300/70 px-4 py-3">
                            <p class="text-[11px] font-extrabold text-amber-800">Catatan Serah Terima Petugas:</p>
                            <p class="text-[11px] text-amber-900/90 mt-0.5">
                                Penyewa sudah mengecek nyala kompor portable dan fungsi 2 headlamp di kasir sebelum berangkat.
                            </p>
                        </div>

                        <!-- Log Riwayat -->
                        <ul class="mt-4 space-y-2 text-xs text-slate-600">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-extrabold">•</span>
                                <span><strong class="text-slate-900">19 Nov 2026 (10:15 WIB)</strong> — Alat diserahkan oleh Operator &amp; e-KTP asli ditahan di Loker #A-04.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-extrabold">•</span>
                                <span><strong class="text-slate-900">19 Nov 2026 (09:50 WIB)</strong> — Pembayaran sewa awal Rp 70.000 terverifikasi lunas.</span>
                            </li>
                        </ul>

                        <p class="mt-5 text-[11px] text-slate-400">
                            * Klik "Proses Kembali" di panel kanan saat penyewa datang mengembalikan alat ke toko.
                        </p>
                    </div>

                </section>

                <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
                <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">

                    <!-- Header Ringkasan -->
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <h3 class="text-sm font-extrabold text-slate-900">Ringkasan Sewa &amp; Aksi Petugas</h3>
                        <span class="px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                            Sewa Lunas
                        </span>
                    </div>

                    <!-- Box Rincian Biaya -->
                    <div class="rounded-2xl bg-emerald-50/75 border border-emerald-200/60 p-5 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">1x Set Alat Masak Outdoor (2 Hari)</span>
                            <span class="font-extrabold text-slate-900">Rp 40.000</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">2x Headlamp (2 Hari)</span>
                            <span class="font-extrabold text-slate-900">Rp 30.000</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Denda Berjalan Saat Ini</span>
                            <span class="font-extrabold text-emerald-700">Rp 0</span>
                        </div>

                        <div class="border-t border-emerald-200/70 pt-3 mt-1 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-900">Total Sewa Terbayar</span>
                            <span class="text-lg font-extrabold text-rimba-greenText">Rp 70.000</span>
                        </div>

                        <p class="text-[11px] font-bold text-emerald-700 pt-0.5">
                            Status Pembayaran: Lunas • Jaminan e-KTP Aktif
                        </p>
                    </div>

                    <!-- Box Status Jadwal Pengembalian -->
                    <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-4">
                        <p class="text-[10px] font-extrabold tracking-wider text-slate-500 uppercase">
                            STATUS JADWAL PENGEMBALIAN
                        </p>
                        <p class="text-xs font-extrabold text-slate-900 mt-1">
                            Batas Kembali: 21 Nov 2026 (10:00 WIB)
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Belum melewati batas waktu • Tidak ada denda telat
                        </p>
                    </div>

                    <!-- Tombol Aksi Petugas -->
                    <div class="space-y-2.5 pt-1">
                        <a
                            href="{{ route('operator.pengembalian') }}"
                            class="w-full h-11 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-xs transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Proses Kembali &amp; Cek Alat</span>
                        </a>

                        <button
                            type="button"
                            onclick="openDendaModal()"
                            class="w-full h-10 rounded-xl bg-amber-50 hover:bg-amber-100/80 border border-amber-300/80 text-amber-800 text-xs font-extrabold transition cursor-pointer"
                        >
                            Catat Denda / Kerusakan Alat
                        </button>

                        <a
                            href="https://wa.me/628113322114?text=Halo%20Nicholas%20Saputra,%20mengingatkan%20untuk%20penyewaan%20RimbaRent%20{{ $kode ?? 'RR-2026-072' }}."
                            target="_blank"
                            class="w-full h-10 rounded-xl bg-white hover:bg-slate-50 border border-rimba-greenBtn/70 text-rimba-greenText text-xs font-extrabold flex items-center justify-center transition"
                        >
                            Hubungi Penyewa (+62 811-3322-114)
                        </a>

                        <a
                            href="{{ route('operator.penyewaan.aktif') }}"
                            class="w-full h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-extrabold flex items-center justify-center transition"
                        >
                            Kembali ke Daftar
                        </a>
                    </div>

                </section>
            </div>

        </main>
    </div>

    <!-- Modal Catat Denda / Kerusakan Alat -->
    <div id="dendaModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50" onclick="closeDendaModal()">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4" onclick="event.stopPropagation()">
            <h3 class="text-sm font-extrabold text-slate-900">Catat Denda / Kerusakan Alat ({{ $kode ?? 'RR-2026-072' }})</h3>
            <div class="space-y-3 text-xs">
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Jenis Kendala</label>
                    <select class="w-full h-9 px-3 rounded-xl border border-slate-200 bg-slate-50 font-semibold text-slate-700">
                        <option>Kerusakan Ringan / Komponen Hilang</option>
                        <option>Keterlambatan Pengembalian</option>
                        <option>Alat Kotor Berat (Biaya Cuci Khusus)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Nominal Denda (Rp)</label>
                    <input type="number" placeholder="Contoh: 25000" class="w-full h-9 px-3 rounded-xl border border-slate-200 bg-slate-50">
                </div>
                <div>
                    <label class="block font-bold text-slate-600 mb-1">Catatan Petugas</label>
                    <textarea rows="2" placeholder="Tuliskan detail kerusakan atau keterlambatan..." class="w-full p-3 rounded-xl border border-slate-200 bg-slate-50"></textarea>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeDendaModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="closeDendaModal(); alert('Catatan denda berhasil disimpan.');" class="px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold cursor-pointer">
                    Simpan Catatan
                </button>
            </div>
        </div>
    </div>

    <script>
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
    </script>
</body>
</html>