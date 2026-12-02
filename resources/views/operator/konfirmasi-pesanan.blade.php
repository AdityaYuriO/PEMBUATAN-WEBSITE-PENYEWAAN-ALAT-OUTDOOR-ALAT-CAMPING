<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfirmasi &amp; Verifikasi Pesanan: {{ $kode ?? 'RR-2026-081' }} — RimbaRent</title>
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
                            softGreen: '#EBF4EE',
                            softMint: '#E8F3EC',
                            softAmber: '#FEF8E7',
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
            <a href="{{ route('operator.pesanan.masuk') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/80 text-rimba-greenText font-extrabold shadow-2xs transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali ke Pesanan Masuk</span>
            </a>

            <div class="flex items-center gap-2 text-slate-400 font-medium">
                <a href="{{ route('operator.pesanan.masuk') }}" class="hover:text-slate-600">Pesanan Masuk</a>
                <span>/</span>
                <span class="font-extrabold text-slate-800">Konfirmasi Pesanan {{ $kode ?? 'RR-2026-081' }}</span>
            </div>
        </div>

        <!-- Judul Utama + Badge Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Konfirmasi &amp; Verifikasi Pesanan: {{ $kode ?? 'RR-2026-081' }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Periksa kecocokan pembayaran QRIS, identitas penyewa, dan ketersediaan stok sebelum menyetujui pesanan.
                </p>
            </div>

            <div class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-amber-100/90 border border-amber-300/80 text-amber-800 text-xs font-extrabold shadow-2xs">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Menunggu Konfirmasi</span>
            </div>
        </div>

        <!-- Grid 2 Kolom Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-6">

                <!-- Bagian 1: Data Penyewa & Jadwal Penyewaan -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3.5">1. Data Penyewa &amp; Jadwal Penyewaan</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <!-- Kartu Identitas Penyewa -->
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-4 flex flex-col justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                    AP
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">Andi Pratama</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">+62 812-3456-789</p>
                                </div>
                            </div>

                            <div class="mt-3.5 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>e-KTP Terverifikasi</span>
                                </span>

                                <button type="button" onclick="openKtpModal()" class="text-[11px] font-extrabold text-rimba-greenText hover:underline cursor-pointer">
                                    Lihat KTP
                                </button>
                            </div>
                        </div>

                        <!-- Kartu Periode Sewa -->
                        <div class="rounded-xl bg-rimba-softGreen/75 border border-emerald-200/60 p-4">
                            <p class="text-[10px] font-extrabold tracking-wider text-emerald-800 uppercase">PERIODE SEWA (2 HARI)</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">18 Nov – 20 Nov 2026</p>
                            <div class="mt-1.5 space-y-0.5 text-[11px] text-slate-600">
                                <p>Ambil: 18 Nov, 15:00 WIB</p>
                                <p>Kembali: 20 Nov, Maks. 18:00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Daftar Alat yang Dipesan -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3.5">
                        <h2 class="text-sm font-extrabold text-slate-900">2. Daftar Alat yang Dipesan (Total 4 Unit)</h2>
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Semua Stok Tersedia</span>
                        </span>
                    </div>

                    <div class="space-y-3">
                        <!-- Item 1: Tenda -->
                        <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
                                        <path d="M12 3L3 20H21L12 3Z" fill="#DF6E50"/>
                                        <path d="M12 11L8.5 20H15.5L12 11Z" fill="#1D442B"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">2x Tenda Dome 4P Double Layer Waterproof</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        2 unit × Rp 45.000/hari × 2 hari •
                                        <span class="font-bold text-emerald-700">Stok Gudang: 11 Unit</span>
                                    </p>
                                </div>
                            </div>

                            <p class="text-xs font-extrabold text-slate-900 whitespace-nowrap">Rp 180.000</p>
                        </div>

                        <!-- Item 2: Sleeping Bag -->
                        <div class="rounded-xl border border-slate-200/80 bg-white px-4 py-3.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-emerald-100/70 flex items-center justify-center shrink-0">
                                    <div class="w-5 h-7 rounded-full bg-rimba-greenBtn"></div>
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">2x Sleeping Bag Polar Bulu Angsa</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        2 unit × Rp 15.000/hari × 2 hari •
                                        <span class="font-bold text-emerald-700">Stok Gudang: 14 Unit</span>
                                    </p>
                                </div>
                            </div>

                            <p class="text-xs font-extrabold text-slate-900 whitespace-nowrap">Rp 60.000</p>
                        </div>
                    </div>

                    <!-- Catatan dari Penyewa -->
                    <div class="mt-3.5 rounded-xl bg-rimba-softAmber border border-amber-300/70 px-4 py-3">
                        <p class="text-[11px] font-extrabold text-amber-800">Catatan dari Penyewa:</p>
                        <p class="text-[11px] text-amber-900/90 mt-0.5">
                            “Tolong pastikan pasak tenda lengkap dan kondisi resleting aman ya min.”
                        </p>
                    </div>
                </div>

                <!-- Bagian 3: Checklist Konfirmasi Operator -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3">3. Checklist Konfirmasi Operator</h2>

                    <div class="space-y-2.5 text-xs">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-emerald-600 cursor-pointer">
                            <span class="font-bold text-slate-800">Nominal pembayaran Rp 240.000 sudah cocok dengan mutasi QRIS masuk</span>
                        </label>

                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-emerald-600 cursor-pointer">
                            <span class="font-bold text-slate-800">Stok 2 Tenda Dome 4P &amp; 2 Sleeping Bag siap dikunci (booked) untuk 18–20 Nov 2026</span>
                        </label>
                    </div>

                    <!-- Input Pesan Konfirmasi -->
                    <div class="mt-4">
                        <label for="pesanKonfirmasi" class="block text-[11px] font-bold text-slate-600 mb-1.5">
                            Pesan Konfirmasi ke Penyewa (Opsional)
                        </label>
                        <input
                            type="text"
                            id="pesanKonfirmasi"
                            value="Pembayaran lunas terverifikasi. Alat sudah disiapkan, silakan tunjukkan QR & e-KTP asli saat ambil."
                            class="w-full h-10 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs text-slate-700 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                        >
                    </div>

                    <p class="mt-3 text-[11px] text-slate-400">
                        * Setelah dikonfirmasi, pesanan otomatis berpindah ke menu <span class="font-bold text-slate-600">Penyewaan Aktif</span> dan Kode QR booking penyewa langsung aktif.
                    </p>
                </div>

            </section>

            <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">

                <!-- Header Bukti Pembayaran -->
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-slate-900">Bukti Pembayaran QRIS</h2>
                    <span class="px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                        Nominal Cocok
                    </span>
                </div>

                <!-- Box Bukti Transaksi QRIS -->
                <div class="rounded-2xl bg-rimba-softMint/75 border border-emerald-200/60 p-5">
                    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-2xs text-center">
                        <!-- Ikon Centang Hijau -->
                        <div class="w-11 h-11 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <p class="text-xs font-extrabold text-emerald-600 mt-3">Transaksi QRIS Berhasil</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-1 tracking-tight">Rp 240.000</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">18 Nov 2026 • 09:42:11 WIB</p>

                        <div class="border-t border-slate-100 my-4"></div>

                        <!-- Detail Mutasi -->
                        <div class="space-y-2 text-[11px]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Pengirim</span>
                                <span class="font-extrabold text-slate-800">ANDI PRATAMA (Mandiri)</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">No. Referensi (RRN)</span>
                                <span class="font-semibold text-slate-700">QR20261118094281</span>
                            </div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400">Tagihan Sistem</span>
                                <span class="font-extrabold text-emerald-600">Rp 240.000 (Sesuai)</span>
                            </div>
                        </div>

                        <button
                            type="button"
                            onclick="openQrisModal()"
                            class="mt-5 px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition cursor-pointer"
                        >
                            Perbesar Bukti Screenshot
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Nominal -->
                <div class="rounded-xl bg-rimba-softGreen/70 border border-emerald-200/60 p-4 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Subtotal Sewa (4 Unit × 2 Hari)</span>
                        <span class="font-extrabold text-slate-800">Rp 240.000</span>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-xs font-extrabold text-slate-900">Total Diterima Mitra</span>
                        <span class="text-base font-extrabold text-rimba-greenText">Rp 240.000</span>
                    </div>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="space-y-2.5 pt-1">
                    <a
                        href="{{ route('operator.penyewaan.aktif') }}"
                        class="w-full h-11 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-xs transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Konfirmasi &amp; Terima Pesanan</span>
                    </a>

                    <button
                        type="button"
                        onclick="alert('Permintaan unggah ulang bukti QRIS telah dikirimkan ke penyewa.')"
                        class="w-full h-10 rounded-xl bg-amber-50 hover:bg-amber-100/80 border border-amber-300/80 text-amber-800 text-xs font-extrabold transition cursor-pointer"
                    >
                        Minta Unggah Ulang Bukti QRIS
                    </button>

                    <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                        <button
                            type="button"
                            onclick="if(confirm('Yakin ingin menolak pesanan {{ $kode ?? 'RR-2026-081' }}?')) window.location.href='{{ route('operator.pesanan.masuk') }}';"
                            class="h-10 rounded-xl bg-rose-50 hover:bg-rose-100/80 border border-rose-200 text-rose-600 text-xs font-extrabold transition cursor-pointer"
                        >
                            Tolak Pesanan
                        </button>

                        <a
                            href="https://wa.me/628123456789?text=Halo%20Andi%20Pratama,%20pesanan%20RimbaRent%20{{ $kode ?? 'RR-2026-081' }}%20sedang%20kami%20verifikasi."
                            target="_blank"
                            class="h-10 rounded-xl bg-white hover:bg-slate-50 border border-rimba-greenBtn/70 text-rimba-greenText text-xs font-extrabold flex items-center justify-center transition"
                        >
                            Chat WA Penyewa
                        </a>
                    </div>
                </div>

            </section>
        </div>
    </div>

    <!-- Modal Preview Bukti QRIS -->
    <div id="qrisModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50" onclick="closeQrisModal()">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl" onclick="event.stopPropagation()">
            <div class="w-12 h-12 rounded-full bg-emerald-500 text-white flex items-center justify-center mx-auto">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-sm font-extrabold text-emerald-600 mt-3">Transaksi QRIS Berhasil</h3>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp 240.000</p>
            <p class="text-xs text-slate-400 mt-0.5">18 Nov 2026 • 09:42:11 WIB</p>
            <div class="border-t border-slate-100 my-4 text-left space-y-2 text-xs">
                <div class="flex justify-between"><span class="text-slate-400">Pengirim</span><span class="font-bold">ANDI PRATAMA (Mandiri)</span></div>
                <div class="flex justify-between"><span class="text-slate-400">RRN</span><span class="font-semibold">QR20261118094281</span></div>
                <div class="flex justify-between"><span class="text-slate-400">Status</span><span class="font-bold text-emerald-600">Sesuai Tagihan</span></div>
            </div>
            <button type="button" onclick="closeQrisModal()" class="w-full py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>

    <!-- Modal Preview e-KTP -->
    <div id="ktpModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50" onclick="closeKtpModal()">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl" onclick="event.stopPropagation()">
            <h3 class="text-sm font-extrabold text-slate-900">Verifikasi Identitas e-KTP</h3>
            <div class="mt-3 rounded-xl bg-sky-50 border border-sky-200 p-4 text-xs space-y-1.5">
                <p class="font-extrabold text-sky-900">PROVINSI JAWA BARAT</p>
                <p><span class="text-slate-500">Nama:</span> <span class="font-bold">ANDI PRATAMA</span></p>
                <p><span class="text-slate-500">No. HP:</span> <span class="font-bold">+62 812-3456-789</span></p>
                <p><span class="text-slate-500">Status:</span> <span class="font-bold text-emerald-700">Terverifikasi Sistem</span></p>
            </div>
            <button type="button" onclick="closeKtpModal()" class="mt-4 w-full py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>

    <script>
        function openQrisModal() {
            const modal = document.getElementById('qrisModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeQrisModal() {
            const modal = document.getElementById('qrisModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function openKtpModal() {
            const modal = document.getElementById('ktpModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeKtpModal() {
            const modal = document.getElementById('ktpModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>