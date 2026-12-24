<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Konfirmasi Sewa — RimbaRent</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-rimba-coral selection:text-white">

    @php
        // Membaca data asli dari variabel $payment yang dikirim oleh route /konfirmasi
        $statusSewa = $payment->status ?? 'pending'; 
        
        // Deteksi otomatis berbagai variasi status disetujui dari PaymentController
        $isApproved = in_array(strtolower($statusSewa), [
            'disetujui', 'approved', 'lunas', 'confirmed', 'dikonfirmasi', 'selesai', 'sukses', 'verified'
        ]);

        // Deteksi otomatis status ditolak dari PaymentController
        $isRejected = in_array(strtolower($statusSewa), [
            'ditolak', 'rejected', 'batal', 'dibatalkan', 'gagal'
        ]);

        // Ambil alasan penolakan dari operator
        $alasanTolak = $payment->alasan_tolak ?? $payment->operator_notes ?? 'Bukti transfer atau data identitas belum sesuai. Silakan ajukan ulang atau hubungi admin basecamp.';

        // Ambil kode booking dari database atau buat format otomatis dari ID payment
        $kodeBooking = $payment->booking_code 
            ?? $payment->kode_booking 
            ?? ('RMB-' . date('Ymd') . '-' . str_pad($payment->id ?? 1, 3, '0', STR_PAD_LEFT));

        $nominalBayar = isset($payment->amount) ? 'Rp ' . number_format($payment->amount, 0, ',', '.') : 'Rp 250.000';
        $aplikasiBayar = $payment->payment_app ?? $payment->payment_method ?? 'QRIS Mitra';
        $noReferensi = $payment->reference_no ?? $payment->no_referensi ?? '-';
        $namaPenyewa = $payment->customer_name ?? $payment->nama_penyewa ?? Auth::user()->name ?? 'Penyewa';
    @endphp

    <!-- ================= NAVBAR STEPPER ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-sm">
                    R
                </div>
                <div>
                    <span class="block font-extrabold text-base sm:text-lg tracking-tight leading-none">RimbaRent</span>
                    <span class="block text-[9px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">SEWA ALAT OUTDOOR</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-3 text-xs font-bold">
                <span class="flex items-center gap-2 text-emerald-100">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[11px]">✓</span>
                    <span>1. Keranjang</span>
                </span>
                <div class="w-10 h-px bg-emerald-500/50"></div>
                <span class="flex items-center gap-2 text-emerald-100">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[11px]">✓</span>
                    <span>2. Bayar QRIS & Bukti</span>
                </span>
                <div class="w-10 h-px bg-emerald-500/50"></div>
                <div class="flex items-center gap-2 text-white">
                    @if($isApproved)
                        <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[11px] font-extrabold">✓</span>
                        <span>3. Disetujui Operator</span>
                    @elseif($isRejected)
                        <span class="w-6 h-6 rounded-full bg-rose-500 text-white flex items-center justify-center text-[11px] font-extrabold">✕</span>
                        <span>3. Ditolak Operator</span>
                    @else
                        <span class="w-6 h-6 rounded-full bg-amber-500 text-white flex items-center justify-center text-[11px] font-extrabold">3</span>
                        <span>3. Menunggu Konfirmasi Operator</span>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr($namaPenyewa, 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-extrabold text-white leading-none">{{ $namaPenyewa }}</p>
                    <p class="text-[10px] text-emerald-200/80 mt-1">Identitas Terverifikasi</p>
                </div>
            </div>

        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 flex-1">
        
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span class="w-4 h-4 rounded-full bg-slate-100 flex items-center justify-center text-[10px]">‹</span>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <span>Pesanan Saya</span>
                <span>›</span>
                <span class="font-bold text-slate-800">
                    @if($isApproved)
                        Bukti Konfirmasi Sewa #{{ $kodeBooking }}
                    @elseif($isRejected)
                        Pesanan Ditolak Operator
                    @else
                        Status Verifikasi Pembayaran
                    @endif
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            
            <!-- ================= KOLOM KIRI (8 KOLOM) ================= -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- CARD 1: BANNER STATUS & KODE BOOKING -->
                <section class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-2xs">
                    @if($isApproved)
                        <div class="bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light p-6 text-white flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-emerald-500/25 border border-emerald-400/40 flex items-center justify-center text-xl font-extrabold shrink-0">
                                ✓
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-extrabold tracking-wide uppercase">
                                    ✓ DISETUJUI OPERATOR
                                </span>
                                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mt-1">Pengajuan Sewa & Pembayaran Disetujui!</h1>
                                <p class="text-xs text-emerald-100/85 mt-0.5">Stok alat telah dikunci dan siap diambil sesuai jadwal dengan menunjukkan kode booking di bawah.</p>
                            </div>
                        </div>

                        <div class="p-6 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">KODE BOOKING PENYEWAAN</p>
                                <p id="kodeBookingText" class="text-2xl sm:text-3xl font-extrabold text-rimba-primary tracking-tight mt-0.5">{{ $kodeBooking }}</p>
                                <p class="text-[11px] text-slate-500 mt-1">Disetujui oleh Operator • Tunjukkan kode ini saat pengambilan alat di toko</p>
                            </div>

                            <button type="button" onclick="salinKodeBooking()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-soft hover:bg-emerald-100 border border-emerald-200 text-xs font-extrabold text-rimba-primary transition cursor-pointer">
                                <span>📋</span>
                                <span id="btnSalinText">Salin Kode</span>
                            </button>
                        </div>
                    @elseif($isRejected)
                        <div class="bg-gradient-to-r from-rose-700 via-rose-600 to-red-500 p-6 text-white flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/20 border border-white/30 flex items-center justify-center text-xl font-extrabold shrink-0">
                                ✕
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-950/40 text-white text-[10px] font-extrabold tracking-wide uppercase">
                                    ✕ DITOLAK OPERATOR
                                </span>
                                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mt-1">Pengajuan Sewa & Pembayaran Ditolak</h1>
                                <p class="text-xs text-rose-100 mt-0.5">Mohon periksa catatan dari operator di bawah ini sebelum mengajukan penyewaan ulang.</p>
                            </div>
                        </div>

                        <div class="p-6 bg-rose-50/60 space-y-3">
                            <div class="p-4 rounded-2xl bg-white border border-rose-200 shadow-2xs space-y-1.5">
                                <p class="text-[11px] font-extrabold text-rose-700 uppercase tracking-wider">Catatan / Alasan Penolakan dari Operator:</p>
                                <p class="text-xs sm:text-sm font-bold text-slate-800 leading-relaxed">
                                    "{{ $alasanTolak }}"
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                <p class="text-[11px] text-slate-500">Silakan ajukan ulang dengan bukti transfer yang sesuai atau hubungi operator via WhatsApp.</p>
                                @if(isset($payment->id))
                                    <a href="{{ route('pengunjung.pembayaran.edit', $payment->id) }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold transition">
                                        ✎ Edit Data &amp; Kirim Ulang Bukti
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="bg-gradient-to-r from-amber-600 via-amber-500 to-orange-500 p-6 text-white flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-white/20 border border-white/30 flex items-center justify-center text-xl font-extrabold shrink-0">
                                ⏳
                            </div>
                            <div>
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-900/40 text-white text-[10px] font-extrabold tracking-wide uppercase">
                                    ⏳ MENUNGGU VERIFIKASI OPERATOR
                                </span>
                                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mt-1">Bukti Pembayaran Sedang Dicek Operator</h1>
                                <p class="text-xs text-amber-50 mt-0.5">Operator sedang memverifikasi bukti transfer QRIS kamu. Kode booking akan otomatis diterbitkan setelah disetujui.</p>
                            </div>
                        </div>

                        <div class="p-6 flex flex-wrap items-center justify-between gap-4 bg-amber-50/40">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">KODE BOOKING PENYEWAAN</p>
                                <div class="flex items-center gap-2.5 mt-1">
                                    <span class="px-3.5 py-1.5 rounded-xl bg-slate-200/80 text-slate-500 font-extrabold text-sm tracking-widest select-none">
                                        🔒 MENUNGGU PERSETUJUAN OPERATOR
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1.5">Klik muat ulang setelah operator menyetujui pesanan untuk melihat kode bookingmu.</p>
                            </div>

                            <button type="button" onclick="window.location.reload()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-xs font-extrabold text-slate-700 shadow-2xs transition cursor-pointer">
                                <span>↻</span>
                                <span>Muat Ulang Status</span>
                            </button>
                        </div>
                    @endif
                </section>

                <!-- CARD 2: INFORMASI PENGAMBILAN & PENGEMBALIAN -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">Informasi Pengambilan & Pengembalian Alat</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-rimba-soft/70 border border-emerald-200/70">
                            <p class="text-[10px] font-extrabold text-emerald-700 uppercase">JADWAL PENGAMBILAN ALAT</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">Sesuai Jadwal Pengajuan</p>
                            <p class="text-xs font-bold text-emerald-800 mt-0.5">Ambil Langsung di Toko Mitra</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-orange-50/80 border border-orange-200/80">
                            <p class="text-[10px] font-extrabold text-rimba-coral uppercase">BATAS PENGEMBALIAN ALAT</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-1">Sesuai Durasi Sewa</p>
                            <p class="text-xs font-bold text-rimba-coral mt-0.5">Maksimal Pukul 18:00 WIB</p>
                        </div>
                    </div>

                    <div class="pt-1">
                        <p class="text-[11px] text-slate-400">Lokasi Pengambilan Toko Mitra</p>
                        <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">Rimba Adventure Bandung</p>
                        <p class="text-xs text-slate-500 mt-0.5">Jl. Dago Asri No. 42, Kec. Coblong, Kota Bandung • Telp/WA: 0821-8899-4422</p>
                    </div>

                    <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200/80 text-xs text-slate-700">
                        <strong class="font-extrabold text-slate-900">Syarat Pengambilan:</strong> Tunjukkan <strong class="font-extrabold text-rimba-primary">Kode Booking</strong> yang telah disetujui operator serta <strong class="font-extrabold text-slate-900">e-KTP asli</strong> atas nama {{ $namaPenyewa }} kepada petugas toko.
                    </div>
                </section>

                <!-- CARD 3: DAFTAR PERLENGKAPAN -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-slate-900">Daftar Perlengkapan Disewa</h2>
                        <span class="text-[11px] font-bold text-emerald-700">✓ Semua unit lolos cek fisik (QC)</span>
                    </div>

                    <div class="divide-y divide-slate-100">
                        <div class="py-3.5 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-3.5">
                                <div class="w-11 h-11 rounded-xl bg-rimba-soft flex items-center justify-center text-rimba-coral font-extrabold text-base shrink-0">▲</div>
                                <div>
                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900">Paket & Perlengkapan Outdoor RimbaRent</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">Pesanan atas nama {{ $namaPenyewa }}</p>
                                </div>
                            </div>
                            <span class="text-xs sm:text-sm font-extrabold text-slate-900 shrink-0">{{ $nominalBayar }}</span>
                        </div>
                    </div>

                    @if($isApproved)
                        <div class="px-4 py-3 rounded-xl bg-rimba-soft/80 border border-emerald-200/70 text-xs text-emerald-900">
                            <strong class="font-extrabold">Pesan Operator:</strong> "Halo Kak {{ $namaPenyewa }}, pembayaran sudah kami terima dan seluruh unit sudah kami siapkan. Ditunggu di toko sesuai jadwal ya!"
                        </div>
                    @elseif($isRejected)
                        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200/80 text-xs text-rose-900">
                            <strong class="font-extrabold">Catatan Operator:</strong> "{{ $alasanTolak }}"
                        </div>
                    @endif
                </section>

            </div>

            <!-- ================= KOLOM KANAN: KODE PENGAMBILAN & DETAIL PEMBAYARAN (4 KOLOM) ================= -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm sticky top-28 space-y-5">
                
                <div class="text-center">
                    <h3 class="text-sm font-extrabold text-slate-900">Kode Pengambilan Alat</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Sebutkan atau tunjukkan kode ini ke petugas kasir saat tiba di toko</p>

                    @if($isApproved)
                        <div class="my-4 p-5 rounded-2xl border-2 border-dashed border-rimba-primary bg-rimba-soft/50 text-center space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase">
                                KODE AKTIF
                            </span>
                            <p id="kodeBookingSidebar" class="text-xl sm:text-2xl font-extrabold text-rimba-primary tracking-wider select-all">
                                {{ $kodeBooking }}
                            </p>
                            <button type="button" onclick="salinKodeSidebar()" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 text-[11px] font-bold text-slate-700 shadow-2xs transition cursor-pointer">
                                <span>📋</span>
                                <span id="btnSalinSidebarText">Salin Kode Booking</span>
                            </button>
                        </div>
                    @elseif($isRejected)
                        <div class="my-4 p-5 rounded-2xl border-2 border-dashed border-rose-300 bg-rose-50/70 text-center space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-extrabold uppercase">
                                PENGAJUAN DITOLAK
                            </span>
                            <p class="text-sm font-extrabold text-rose-900 mt-1">
                                Kode Booking Tidak Diterbitkan
                            </p>
                            <p class="text-[11px] text-rose-700/90 leading-relaxed">
                                {{ $alasanTolak }}
                            </p>
                        </div>
                    @else
                        <div class="my-4 p-5 rounded-2xl border-2 border-dashed border-amber-300 bg-amber-50/70 text-center space-y-2">
                            <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold uppercase">
                                BELUM TERSEDIA
                            </span>
                            <p class="text-sm font-extrabold text-amber-900 mt-1">
                                Menunggu Persetujuan Operator
                            </p>
                            <p class="text-[11px] text-amber-700/90 leading-relaxed">
                                Kode booking akan otomatis diterbitkan di sini setelah operator memverifikasi bukti pembayaranmu.
                            </p>
                        </div>
                    @endif
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-extrabold text-slate-900">Detail Pembayaran QRIS</span>
                        @if($isApproved)
                            <span class="px-2.5 py-0.5 rounded-full bg-rimba-soft text-emerald-700 text-[10px] font-extrabold">LUNAS (100%)</span>
                        @elseif($isRejected)
                            <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-extrabold">DITOLAK</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">DIVERIFIKASI</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-slate-500">
                        <span>Metode Pembayaran</span>
                        <span class="font-bold text-slate-800">QRIS ({{ $aplikasiBayar }})</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>No. Referensi / RRN</span>
                        <span class="font-bold text-slate-800">{{ $noReferensi }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Status Bukti Unggahan</span>
                        @if($isApproved)
                            <span class="font-bold text-emerald-700">✓ Disetujui Operator</span>
                        @elseif($isRejected)
                            <span class="font-bold text-rose-600">✕ Ditolak Operator</span>
                        @else
                            <span class="font-bold text-amber-600">⏳ Menunggu Cek Operator</span>
                        @endif
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Biaya Layanan Platform</span>
                        <span class="font-bold text-slate-800">Rp 0</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-extrabold text-slate-900">Total Dibayar</span>
                    <span class="text-xl font-extrabold text-rimba-primary">{{ $nominalBayar }}</span>
                </div>

                <div class="space-y-2.5 pt-1">
                    @if($isApproved)
                        <button type="button" onclick="window.print()" class="w-full py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                            ↓ Unduh Bukti Booking (PDF)
                        </button>
                    @elseif($isRejected)
                        @if(isset($payment->id))
                            <a href="{{ route('pengunjung.pembayaran.edit', $payment->id) }}" class="w-full py-3 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold flex items-center justify-center shadow-sm transition">
                                ✎ Edit Data &amp; Kirim Ulang Bukti
                            </a>
                        @endif
                    @else
                        <button type="button" disabled class="w-full py-3 rounded-xl bg-slate-200 text-slate-400 text-xs font-extrabold cursor-not-allowed">
                            Bukti Booking Tersedia Setelah Disetujui
                        </button>
                        @if(isset($payment->id))
                            <a href="{{ route('pengunjung.pembayaran.edit', $payment->id) }}" class="w-full py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-900 text-xs font-extrabold flex items-center justify-center gap-1.5 transition">
                                <span>✎</span>
                                <span>Edit Data / Ganti Foto Bukti</span>
                            </a>
                        @endif
                    @endif

                    <a href="https://maps.google.com/?q=Jl.+Dago+Asri+No.+42+Bandung" target="_blank" class="w-full py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 text-xs font-bold flex items-center justify-center gap-1.5 transition">
                        <span>📍</span>
                        <span>Buka Rute Toko di Maps</span>
                    </a>

                    <a href="https://wa.me/6282188994422" target="_blank" class="w-full py-2.5 rounded-xl bg-white hover:bg-emerald-50 border border-emerald-600/40 text-emerald-800 text-xs font-bold flex items-center justify-center transition">
                        Hubungi Operator via WhatsApp
                    </a>

                    <a href="{{ route('halaman.pengunjung') }}" class="w-full py-3 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold flex items-center justify-center shadow-sm transition">
                        Kembali ke Halaman Utama
                    </a>
                </div>

                <p class="text-[10px] text-center text-slate-400 leading-relaxed">
                    Butuh percepatan verifikasi? Hubungi operator melalui tombol WhatsApp di atas.
                </p>
            </aside>

        </div>
    </main>

    <script>
        localStorage.removeItem('rimbarent_cart');
        localStorage.removeItem('rimbarent_checkout_active');

        function salinKodeBooking() {
            const kodeEl = document.getElementById('kodeBookingText');
            if (!kodeEl) return;
            navigator.clipboard.writeText(kodeEl.textContent.trim());
            const btnText = document.getElementById('btnSalinText');
            btnText.textContent = '✓ Tersalin!';
            setTimeout(() => {
                btnText.textContent = 'Salin Kode';
            }, 2000);
        }

        function salinKodeSidebar() {
            const kodeEl = document.getElementById('kodeBookingSidebar');
            if (!kodeEl) return;
            navigator.clipboard.writeText(kodeEl.textContent.trim());
            const btnText = document.getElementById('btnSalinSidebarText');
            btnText.textContent = '✓ Kode Tersalin!';
            setTimeout(() => {
                btnText.textContent = 'Salin Kode Booking';
            }, 2000);
        }
    </script>
</body>
</html>