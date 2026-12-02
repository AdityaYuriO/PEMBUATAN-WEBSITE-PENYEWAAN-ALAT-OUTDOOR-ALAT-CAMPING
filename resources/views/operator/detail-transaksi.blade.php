<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nota &amp; Detail Transaksi: {{ $kode ?? 'RR-2026-067' }} — RimbaRent</title>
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
            <a href="{{ route('operator.riwayat.transaksi') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-rimba-greenText font-extrabold shadow-2xs transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Riwayat Transaksi</span>
            </a>

            <div class="flex items-center gap-2 text-slate-400 font-medium">
                <a href="{{ route('operator.riwayat.transaksi') }}" class="hover:text-slate-600">Riwayat Transaksi</a>
                <span>/</span>
                <span class="font-extrabold text-slate-800">Detail Transaksi {{ $kode ?? 'RR-2026-067' }}</span>
            </div>
        </div>

        <!-- Judul Utama + Badge Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Nota &amp; Detail Transaksi: {{ $kode ?? 'RR-2026-067' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Arsip lengkap rincian penyewaan, durasi pemakaian, status pengembalian jaminan, dan bukti pembayaran.
                </p>
            </div>

            @if (($kode ?? '') === 'RR-2026-065')
                <span class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-amber-100/90 border border-amber-300/80 text-amber-800 text-xs font-extrabold shadow-2xs">
                    <span>Selesai Ber-Denda</span>
                </span>
            @else
                <span class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-emerald-100/90 border border-emerald-200/80 text-emerald-700 text-xs font-extrabold shadow-2xs">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Selesai</span>
                </span>
            @endif
        </div>

        <!-- Grid 2 Kolom Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-6">

                <!-- Bagian 1: Informasi Pelanggan & Periode Transaksi -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                        1. Informasi Pelanggan &amp; Periode Sewa
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-4 flex flex-col justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                    RU
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Rian Utama</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">+62 812-7788-990</p>
                                </div>
                            </div>

                            <div class="mt-3.5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>e-KTP Sudah Dikembalikan</span>
                                </span>
                            </div>
                        </div>

                        <div class="rounded-xl bg-emerald-50/70 border border-emerald-200/60 p-4">
                            <p class="text-[10px] font-extrabold tracking-wider text-emerald-800 uppercase">
                                RINGKASAN WAKTU SELESAI
                            </p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">
                                17 Nov 2026 • 16:00 WIB
                            </p>
                            <p class="text-[11px] text-slate-600 mt-1">
                                Periode Sewa: 15 Nov – 17 Nov 2026 (2 Hari)
                            </p>
                            <p class="text-[11px] font-bold text-emerald-700 mt-0.5">
                                Pengembalian tepat waktu • Tanpa denda
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Rincian Peralatan Disewa -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                        2. Rincian Peralatan yang Disewa
                    </h2>

                    <div class="space-y-3">
                        <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">2x Tenda Dome 4P Double Layer Waterproof</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">2 unit × Rp 45.000/hari × 2 hari • Kembali dalam kondisi baik</p>
                            </div>
                            <p class="text-xs font-extrabold text-slate-900 whitespace-nowrap">Rp 180.000</p>
                        </div>

                        <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">1x Carrier Gunung 60L + 1x Matras Foil</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Paket perlengkapan pendakian • Kembali lengkap &amp; bersih</p>
                            </div>
                            <p class="text-xs font-extrabold text-slate-900 whitespace-nowrap">Rp 70.000</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 3: Catatan Arsip -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-3">
                        3. Catatan Penyelesaian Transaksi
                    </h2>
                    <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 px-4 py-3 text-xs text-slate-600 leading-relaxed">
                        Seluruh unit alat telah diperiksa kelengkapannya oleh petugas operator, denda nihil, dan pembayaran tercatat pada rekap kas harian RimbaRent.
                    </div>
                </div>
            </section>

            <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
                <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900">Ringkasan Pembayaran &amp; Nota</h2>
                    <span class="px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                        Lunas
                    </span>
                </div>

                <div class="rounded-2xl bg-emerald-50/75 border border-emerald-200/60 p-5 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Biaya Sewa (2 Hari)</span>
                        <span class="font-extrabold text-slate-900">Rp 250.000</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-600">Denda / Biaya Tambahan</span>
                        <span class="font-extrabold text-emerald-700">Rp 0</span>
                    </div>
                    <div class="border-t border-emerald-200/70 pt-3 mt-1 flex items-center justify-between">
                        <span class="text-xs font-extrabold text-slate-900">Total Pembayaran</span>
                        <span class="text-lg font-extrabold text-rimba-greenText">Rp 250.000</span>
                    </div>
                    <p class="text-[11px] font-bold text-emerald-700 pt-0.5">
                        Metode Pembayaran: QRIS • Terverifikasi Lunas
                    </p>
                </div>

                <div class="space-y-2.5 pt-1">
                    <button
                        type="button"
                        onclick="window.print()"
                        class="w-full h-11 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold flex items-center justify-center shadow-xs transition cursor-pointer"
                    >
                        Cetak Nota Transaksi
                    </button>

                    <a
                        href="{{ route('operator.riwayat.transaksi') }}"
                        class="w-full h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-extrabold flex items-center justify-center transition"
                    >
                        Kembali ke Riwayat Transaksi
                    </a>
                </div>
            </section>
        </div>
    </div>
</body>
</html>