<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konfirmasi &amp; Verifikasi Pesanan: {{ $payment->transaction_code ?? 'RR-2026' }} — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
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
                <span class="font-extrabold text-slate-800">Konfirmasi Pesanan {{ $payment->transaction_code }}</span>
            </div>
        </div>

        <!-- Judul Utama + Badge Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Konfirmasi &amp; Verifikasi Pesanan: {{ $payment->transaction_code }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Periksa kecocokan pembayaran QRIS, identitas penyewa, dan ketersediaan stok sebelum menyetujui pesanan.
                </p>
            </div>

            <div class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-amber-100/90 border border-amber-300/80 text-amber-800 text-xs font-extrabold shadow-2xs">
                <span>Status: {{ strtoupper($payment->status) }}</span>
            </div>
        </div>

        <!-- Grid 2 Kolom Utama -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-6">

                <!-- Bagian 1: Data Penyewa -->
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 mb-3.5">1. Data Penyewa &amp; Jaminan Identitas</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <div class="rounded-xl bg-slate-50/90 border border-slate-200/60 p-4 flex flex-col justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($payment->customer_name, 0, 2)) }}
                                </div>
                                <div>
                                    <p class="text-xs font-extrabold text-slate-900">{{ $payment->customer_name }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Metode: {{ $payment->payment_method }}</p>
                                </div>
                            </div>

                            <div class="mt-3.5 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                    ✓ e-KTP Terverifikasi
                                </span>
                                <button type="button" onclick="openKtpModal()" class="text-[11px] font-extrabold text-rimba-greenText hover:underline cursor-pointer">
                                    Lihat KTP
                                </button>
                            </div>
                        </div>

                        <div class="rounded-xl bg-rimba-softGreen/75 border border-emerald-200/60 p-4">
                            <p class="text-[10px] font-extrabold tracking-wider text-emerald-800 uppercase">INFORMASI TRANSAKSI</p>
                            <p class="text-xs font-extrabold text-slate-900 mt-1">Dibuat: {{ $payment->created_at->format('d M Y, H:i') }} WIB</p>
                            <p class="text-[11px] text-slate-600 mt-1">Catatan: {{ $payment->operator_notes ?? '-' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian 2: Form Aksi & Proses Konfirmasi Database -->
                <form action="{{ route('operator.pesanan.proses', $payment->id) }}" method="POST" class="space-y-4 pt-2 border-t border-slate-100">
                    @csrf
                    <h2 class="text-sm font-extrabold text-slate-900">2. Proses Persetujuan &amp; Kode Transaksi</h2>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1.5">
                            Kode Transaksi Unik Resmi <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="transaction_code"
                            value="{{ $payment->transaction_code ?? $kodeOtomatis }}"
                            readonly
                            class="w-full h-11 px-3.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-extrabold text-rimba-greenBtn tracking-wider focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="operator_notes" class="block text-[11px] font-bold text-slate-600 mb-1.5">
                            Catatan Verifikasi Operator
                        </label>
                        <textarea
                            name="operator_notes"
                            id="operator_notes"
                            rows="3"
                            placeholder="Contoh: Pembayaran sudah dicek melalui mutasi, dana masuk pas."
                            class="w-full p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-greenBtn"
                        >Pembayaran terverifikasi lunas.</textarea>
                    </div>

                    <button
                        type="submit"
                        class="w-full h-11 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold flex items-center justify-center gap-2 shadow-xs transition cursor-pointer"
                    >
                        ✓ Setujui &amp; Konfirmasi (Lunas)
                    </button>
                </form>

                <!-- Tombol Tolak Pembayaran -->
                <div class="pt-2">
                    <form action="{{ route('operator.pesanan.tolak', $payment->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak pembayaran ini?');">
                        @csrf
                        <button
                            type="submit"
                            class="w-full h-10 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-600 text-xs font-extrabold transition cursor-pointer"
                        >
                            ✕ Tolak Pembayaran (Minta Unggah Ulang)
                        </button>
                    </form>
                </div>

            </section>

            <!-- ================= KOLOM KANAN (5 KOLOM): BUKTI PEMBAYARAN ================= -->
            <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">

                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-sm font-extrabold text-slate-900">Bukti Pembayaran QRIS</h2>
                    <span class="px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                        Terlampir
                    </span>
                </div>

                <div class="rounded-2xl bg-rimba-softMint/75 border border-emerald-200/60 p-5 text-center">
                    @if ($payment->payment_proof)
                        <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-2xs">
                            <a href="{{ asset('storage/' . $payment->payment_proof) }}" target="_blank">
                                <img src="{{ asset('storage/' . $payment->payment_proof) }}" alt="Bukti Pembayaran" class="w-full max-h-72 object-contain rounded-xl border border-slate-200 hover:opacity-95 transition">
                            </a>
                            <p class="text-[10px] text-slate-400 mt-2">Klik gambar untuk memperbesar</p>
                        </div>
                    @else
                        <div class="py-10 text-slate-400 text-xs font-semibold">
                            Tidak ada file bukti pembayaran yang diunggah.
                        </div>
                    @endif

                    <p class="text-2xl font-extrabold text-slate-900 mt-4 tracking-tight">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                </div>

                <div class="rounded-xl bg-rimba-softGreen/70 border border-emerald-200/60 p-4 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-slate-500">Metode</span>
                        <span class="font-extrabold text-slate-800">{{ $payment->payment_method }}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-xs font-extrabold text-slate-900">Total Tagihan</span>
                        <span class="text-base font-extrabold text-rimba-greenText">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
                    </div>
                </div>

            </section>
        </div>
    </div>

    <!-- Modal e-KTP -->
    <div id="ktpModal" class="fixed inset-0 bg-slate-900/60 hidden items-center justify-center p-4 z-50" onclick="closeKtpModal()">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-xl" onclick="event.stopPropagation()">
            <h3 class="text-sm font-extrabold text-slate-900">Verifikasi Identitas e-KTP</h3>
            <div class="mt-3 rounded-xl bg-sky-50 border border-sky-200 p-4 text-xs space-y-1.5">
                <p class="font-extrabold text-sky-900">PROVINSI JAWA BARAT</p>
                <p><span class="text-slate-500">Nama:</span> <span class="font-bold">{{ $payment->customer_name }}</span></p>
                <p><span class="text-slate-500">Status:</span> <span class="font-bold text-emerald-700">Terverifikasi Sistem</span></p>
            </div>
            <button type="button" onclick="closeKtpModal()" class="mt-4 w-full py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold cursor-pointer">
                Tutup
            </button>
        </div>
    </div>

    <script>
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