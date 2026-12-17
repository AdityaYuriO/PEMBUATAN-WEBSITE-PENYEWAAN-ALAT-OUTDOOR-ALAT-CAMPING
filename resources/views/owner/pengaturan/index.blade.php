@extends('layouts.owner')

@section('title', 'Pengaturan Sistem & Toko')
@section('header-title', 'Pengaturan Sistem & Toko')

@section('content')

    <!-- Baris Judul & Tombol Profil Usaha Rental -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Konfigurasi Portal & Profil Toko</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kelola aturan sewa & denda rental serta preferensi notifikasi operasional.</p>
        </div>

        <button type="button" onclick="alert('Membuka halaman detail Profil Usaha Rental...')"
                class="h-10 px-4 rounded-xl bg-white border border-rimba-primary/40 hover:bg-rimba-soft text-rimba-primary text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-2">
            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                <path d="M10 3L2 16h16L10 3z" />
            </svg>
            <span>Profil Usaha Rental</span>
        </button>
    </div>

    <!-- Kartu 1: Aturan Sewa & Kebijakan Rental -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-6">
        <div>
            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Aturan Sewa & Kebijakan Rental</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Atur ketentuan batas waktu pengembalian, denda, dokumen jaminan, dan penomoran transaksi.</p>
        </div>

        <form onsubmit="event.preventDefault(); alert('Perubahan aturan sewa & kebijakan rental berhasil disimpan!');" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-xs">
                
                <!-- Input 1: Toleransi Keterlambatan -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                        TOLERANSI KETERLAMBATAN (JAM)
                    </label>
                    <div class="relative flex items-center">
                        <input type="text" value="2 Jam"
                               class="w-full h-11 pl-4 pr-28 rounded-xl bg-slate-50/70 border border-slate-200/90 font-extrabold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        <span class="absolute right-4 text-[11px] font-medium text-slate-400 pointer-events-none">
                            masa tenggang
                        </span>
                    </div>
                </div>

                <!-- Input 2: Denda Keterlambatan / Hari -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                        DENDA KETERLAMBATAN / HARI
                    </label>
                    <div class="relative flex items-center">
                        <input type="text" value="Rp 25.000"
                               class="w-full h-11 pl-4 pr-24 rounded-xl bg-slate-50/70 border border-slate-200/90 font-extrabold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        <span class="absolute right-4 text-[11px] font-medium text-slate-400 pointer-events-none">
                            per unit / hari
                        </span>
                    </div>
                </div>

                <!-- Input 3: Dokumen Jaminan Penyewa -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                        DOKUMEN JAMINAN PENYEWA
                    </label>
                    <input type="text" value="e-KTP Asli / SIM A atau C"
                           class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

                <!-- Input 4: Format Awalan Kode Transaksi -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">
                        FORMAT AWALAN KODE TRANSAKSI
                    </label>
                    <input type="text" value="TRX-"
                           class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-extrabold text-rimba-primary focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

            </div>

            <!-- Footer Form & Tombol Simpan Aturan -->
            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <p class="text-[11px] text-slate-400 font-medium">
                    Perubahan aturan akan diterapkan pada transaksi penyewaan baru dan perhitungan keterlambatan otomatis.
                </p>

                <button type="submit"
                        class="h-10 px-6 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                    Simpan Aturan
                </button>
            </div>
        </form>
    </section>

    <!-- Kartu 2: Preferensi & Notifikasi Sistem -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
        <div>
            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Preferensi & Notifikasi Sistem</h3>
        </div>

        <div class="divide-y divide-slate-100">
            
            <!-- Toggle 1: Notifikasi WhatsApp Pesanan Masuk -->
            <div class="py-4 first:pt-1 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Notifikasi WhatsApp Pesanan Masuk</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Kirim pesan otomatis ke WhatsApp toko saat ada transaksi sewa baru masuk</p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:bg-rimba-primary after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                </label>
            </div>

            <!-- Toggle 2: Pengingat Otomatis Jatuh Tempo Sewa -->
            <div class="py-4 last:pb-1 flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Pengingat Otomatis Jatuh Tempo Sewa</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Kirim pengingat WhatsApp ke pelanggan sebelum batas waktu pengembalian alat berakhir</p>
                </div>

                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 rounded-full peer peer-checked:bg-rimba-primary after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                </label>
            </div>

        </div>
    </section>

@endsection