<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi & Status Sewa — RimbaRent</title>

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
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-rimba-coral selection:text-white">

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
                <div class="w-10 h-px bg-white/25"></div>
                <span class="flex items-center gap-2 text-emerald-100">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[11px]">✓</span>
                    <span>2. Bayar QRIS & Unggah Bukti</span>
                </span>
                <div class="w-10 h-px bg-white/25"></div>
                <span class="flex items-center gap-2 text-white">
                    <span class="w-6 h-6 rounded-full bg-rimba-coral text-white flex items-center justify-center text-[11px] font-extrabold">3</span>
                    <span>3. Konfirmasi Mitra</span>
                </span>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SR', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-extrabold text-white leading-none">{{ Auth::user()->name ?? 'Siti Rahmawati' }}</p>
                    <p class="text-[10px] text-emerald-200/80 mt-1">Identitas Terverifikasi</p>
                </div>
            </div>

        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
        
        <!-- Breadcrumb -->
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span>‹</span>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <span>Pesanan Saya</span>
                <span>›</span>
                <span class="font-bold text-slate-800">
                    @if(isset($payment) && $payment->status === 'lunas')
                        Bukti Konfirmasi Sewa (Berhasil / Lunas)
                    @else
                        Bukti Konfirmasi Sewa (Menunggu Admin)
                    @endif
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-800 shadow-2xs">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            
            <!-- KOLOM KIRI: STATUS & INFO PENGAMBILAN (7 KOLOM) -->
            <div class="lg:col-span-7 space-y-6">
                
                @if(isset($payment) && $payment->status === 'lunas')
                    <!-- KONDISI JIKA SUDAH LUNAS / DISETUJUI -->
                    <section class="bg-emerald-800 text-white rounded-3xl p-6 sm:p-7 shadow-lg space-y-5 relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-emerald-700/40 rounded-full blur-2xl pointer-events-none"></div>
                        
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-2xl bg-white/15 flex items-center justify-center text-xl font-extrabold shrink-0">
                                ✓
                            </div>
                            <div>
                                <span class="px-2.5 py-0.5 rounded-md bg-emerald-600 text-[10px] font-extrabold uppercase tracking-wider">Status: Lunas & Terverifikasi</span>
                                <h1 class="text-xl sm:text-2xl font-extrabold tracking-tight mt-1">Pembayaran QRIS Telah Disetujui!</h1>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-emerald-100">
                            Pesananmu sudah masuk ke jadwal penyewaan aktif. Silakan tunjukkan kode booking dan e-KTP asli saat mengambil alat di toko mitra.
                        </p>

                        <div class="p-4 rounded-2xl bg-white/10 border border-white/20 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-emerald-200 font-bold">Kode Transaksi Resmi</p>
                                <p class="text-xl sm:text-2xl font-extrabold tracking-wider mt-0.5 text-white">{{ $payment->transaction_code }}</p>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-white text-emerald-900 text-xs font-extrabold shadow-xs">
                                ✓ Siap Diambil
                            </span>
                        </div>
                    </section>
                @else
                    <!-- KONDISI JIKA MASIH MENUNGGU / PENDING -->
                    <section class="bg-rimba-coral text-white rounded-3xl p-6 sm:p-7 shadow-lg space-y-5 relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-black/10 rounded-full blur-2xl pointer-events-none"></div>
                        
                        <span class="inline-block px-3 py-1 rounded-full bg-black/20 text-[11px] font-extrabold uppercase tracking-wider">
                            MENUNGGU KONFIRMASI ADMIN
                        </span>

                        <div>
                            <h1 class="text-2xl sm:text-[28px] font-extrabold tracking-tight">Bukti Pembayaran QRIS Sedang Diverifikasi Admin</h1>
                            <p class="text-xs sm:text-sm text-white/90 mt-1">
                                Kode booking dikunci sementara hingga admin/mitra menyetujui bukti pembayaran QRIS kamu.
                            </p>
                        </div>

                        <div class="p-4 rounded-2xl bg-white/10 border border-white/20 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-[10px] uppercase tracking-widest text-white/80 font-bold">KODE BOOKING PENYEWAAN</p>
                                <p class="text-xl sm:text-2xl font-extrabold tracking-wider mt-0.5">🔒 TERKUNCI • MENUNGGU ADMIN</p>
                            </div>
                            <span class="px-3 py-1.5 rounded-xl bg-white/20 text-white text-xs font-bold">
                                Kode Terkunci
                            </span>
                        </div>
                    </section>
                @endif

                <!-- INFORMASI PENGAMBILAN & PENGEMBALIAN -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <h2 class="text-base font-extrabold text-slate-900">Informasi Pengambilan & Pengembalian Alat</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jadwal Pengambilan Alat</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-1">Besok, 08:00 WIB</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Ambil di Toko Mitra</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Batas Pengembalian (2 Hari)</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-1">Sesuai Durasi Sewa</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Maksimal Pukul 18:00 WIB</p>
                        </div>
                    </div>

                    <div class="pt-2">
                        <p class="text-xs font-bold text-slate-700">Lokasi Pengambilan Toko Mitra</p>
                        <p class="text-xs font-extrabold text-rimba-primary mt-0.5">Rimba Adventure Bandung</p>
                        <p class="text-[11px] text-slate-500">Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung • Telp/WA: 0821-8899-4422</p>
                    </div>
                </section>

            </div>

            <!-- ================= KOLOM KANAN: DETAIL PEMBAYARAN (5 KOLOM) ================= -->
            <aside class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-5 sticky top-28">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900">Detail Pembayaran QRIS</h2>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase {{ isset($payment) && $payment->status === 'lunas' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ isset($payment) ? strtoupper($payment->status) : 'MENUNGGU' }}
                    </span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between text-slate-500">
                        <span>Nama Penyewa</span>
                        <span class="font-extrabold text-slate-900">{{ optional($payment)->customer_name ?? (Auth::user()->name ?? 'Siti Rahmawati') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Metode Pembayaran</span>
                        <span class="font-extrabold text-slate-900">{{ optional($payment)->payment_method ?? 'QRIS Mitra' }}</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Status Verifikasi</span>
                        <span class="font-extrabold text-slate-900">
                            @if(isset($payment) && $payment->status === 'lunas')
                                Disetujui Admin
                            @else
                                Menunggu Admin
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Biaya Layanan Platform</span>
                        <span class="font-extrabold text-emerald-600">Gratis (Rp 0)</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-extrabold text-slate-900">Total Tagihan</span>
                    <span class="text-xl sm:text-2xl font-extrabold text-rimba-primary">
                        Rp {{ number_format(optional($payment)->amount ?? 250000, 0, ',', '.') }}
                    </span>
                </div>

                <div class="space-y-2.5 pt-2">
                    <a href="{{ route('halaman.pengunjung') }}" class="block w-full py-3.5 rounded-2xl bg-rimba-primary hover:bg-rimba-dark text-white text-center text-xs sm:text-sm font-extrabold transition shadow-md">
                        Kembali ke Beranda Utama
                    </a>
                </div>

            </aside>

        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-400 mt-12">
        <p>&copy; 2026 RimbaRent Outdoor Gear Rental System. Hak Cipta Dilindungi.</p>
    </footer>

</body>
</html>