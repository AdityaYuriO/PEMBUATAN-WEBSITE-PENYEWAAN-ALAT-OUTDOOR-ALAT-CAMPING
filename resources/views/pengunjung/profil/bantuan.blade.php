@extends('layouts.navprof')

@section('title', 'Pusat Bantuan Penyewa — RimbaRent')

@section('page_title', 'Pusat Bantuan Penyewa')
@section('page_subtitle', 'Temukan jawaban cepat seputar aturan penyewaan, pembayaran, atau hubungi tim dukungan RimbaRent.')

@section('content')
<div class="max-w-7xl mx-auto">

    <!-- Breadcrumb & Back Button -->
    {{-- <div class="flex items-center gap-3 mb-6">
        <a href="{{ url()->previous() }}" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="flex items-center text-[11px] font-semibold text-slate-400">
            <a href="#" class="hover:text-rimba-primary transition">Beranda</a>
            <span class="mx-1.5">/</span>
            <a href="#" class="hover:text-rimba-primary transition">Akun Saya</a>
            <span class="mx-1.5">/</span>
            <span class="text-rimba-dark">Pusat Bantuan Penyewa</span>
        </div>
    </div> --}}

    <!-- Grid Utama: Kiri (Bantuan & FAQ), Kanan (Form Tiket) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ================= KOLOM KIRI (2/3 Lebar) ================= -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Hero Banner (Pencarian Dihapus, Teks Dipertahankan) -->
            <div class="bg-gradient-to-r from-[#173A28] to-[#2A6041] rounded-2xl p-6 sm:p-8 shadow-md relative overflow-hidden">
                <!-- Ornamen Background -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>

                <div class="relative z-10">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white mb-2">Pusat Bantuan Penyewa RimbaRent</h1>
                    <p class="text-xs sm:text-sm text-rimba-soft max-w-xl leading-relaxed">Butuh bantuan cepat? Cek dulu solusi di bawah atau kirimkan tiket bantuan jika pertanyaanmu belum terjawab oleh tim support.</p>
                </div>
            </div>

            <!-- Kategori Panduan Cepat -->
            <div>
                <h2 class="text-sm font-extrabold text-slate-900 mb-3">Kategori Panduan Cepat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Card 1 -->
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Pengembalian & Kendala</h3>
                        <p class="text-[10px] text-slate-500">Ditolak, Rusak, Hilang, Terlambat</p>
                    </a>
                    <!-- Card 2 -->
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Pembayaran & Denda QRIS</h3>
                        <p class="text-[10px] text-slate-500">Tagihan, QRIS, Denda & Duit</p>
                    </a>
                    <!-- Card 3 -->
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Jaminan & Verifikasi KTP</h3>
                        <p class="text-[10px] text-slate-500">Syarat, KTP & Foto Diri</p>
                    </a>
                    <!-- Card 4 -->
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Keamanan & Ulasan Alat</h3>
                        <p class="text-[10px] text-slate-500">Privasi, Data & Rating</p>
                    </a>
                </div>
            </div>

            <!-- FAQ (Pertanyaan yang Sering Diajukan) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 mb-4">Pertanyaan yang Sering Diajukan (FAQ)</h2>

                <div class="space-y-3">
                    <!-- FAQ 1 -->
                    <details class="group border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition">
                            <span class="text-xs font-bold text-slate-800">Bagaimana jika saya terlambat mengembalikan alat sewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-[11px] text-slate-600 leading-relaxed">Keterlambatan pengembalian akan dikenakan denda sebesar 10% per jam dari harga sewa harian. Jika melebihi 24 jam, maka akan dikenakan tarif denda penuh 1 hari sewa. Pastikan Anda menghubungi pihak rental jika mengalami kendala di jalan.</p>
                        </div>
                    </details>

                    <!-- FAQ 2 -->
                    <details class="group border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition">
                            <span class="text-xs font-bold text-slate-800">Bagaimana cara melihat bukti foto kondisi alat saat disewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-[11px] text-slate-600 leading-relaxed">Foto kondisi alat (checklist serah terima) dapat dilihat pada detail pesanan Anda di menu "Riwayat Pesanan". Baik pihak rental maupun penyewa wajib mengunggah foto saat pengambilan dan pengembalian barang sebagai bukti yang sah.</p>
                        </div>
                    </details>

                    <!-- FAQ 3 -->
                    <details class="group border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition">
                            <span class="text-xs font-bold text-slate-800">Apakah boleh diinapkan saat masih aktif kamu pinjamkan?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-[11px] text-slate-600 leading-relaxed">Kebijakan ini bergantung pada masing-masing mitra rental. Silakan cek deskripsi alat atau hubungi pemilik toko langsung melalui fitur chat di aplikasi sebelum melakukan pemesanan.</p>
                        </div>
                    </details>
                </div>
            </div>

            <!-- Butuh Bantuan Cepat Box -->
            <div class="bg-[#FFF8F3] border border-[#FDE6D8] rounded-2xl p-5">
                <h3 class="text-xs font-extrabold text-[#D97352] mb-2">Butuh Bantuan Cepat? Tersedia Pemandu Awal</h3>
                <p class="text-[11px] text-slate-600 mb-4 leading-relaxed">Tim Customer Service RimbaRent siap membantu kamu setiap hari pada jam kerja (Senin–Minggu, 07.00–22.00 WIB).</p>
                <div class="flex flex-wrap gap-2">
                    <a href="https://wa.me/085961599547?text=Halo%20saya%20ingin%20bertanya" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] font-bold text-slate-700 hover:bg-slate-50 transition">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp Support
                    </a>
                    <a href="mailto:adityanugrahakawali2@gmail.com" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] font-bold text-slate-700 hover:bg-slate-50 transition">
                        <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Email Support
                    </a>
                </div>
            </div>
        </div>

        <!-- ================= KOLOM KANAN (1/3 Lebar) ================= -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Form Ajukan Tiket -->
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Ajukan Tiket Bantuan Baru</h2>
                    <p class="text-[10px] text-slate-500 mt-1 leading-relaxed">Sampaikan kendala secara detail beserta bukti (jika ada).</p>
                </div>

                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <!-- Kategori -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Pilih Kategori Utama <span class="text-rimba-coral">*</span></label>
                        <select class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary bg-white">
                            <option value="">Pilih Kategori...</option>
                            <option value="1">Kendala Pengembalian Alat</option>
                            <option value="2">Masalah Pembayaran / Denda</option>
                            <option value="3">Akun & Verifikasi KTP</option>
                        </select>
                    </div>

                    <!-- Topik -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Topik Kendala <span class="text-rimba-coral">*</span></label>
                        <select class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary bg-white">
                            <option value="">Pilih Topik...</option>
                            <option value="1">Barang Rusak Saat Diterima</option>
                            <option value="2">Denda Tidak Sesuai Kesepakatan</option>
                        </select>
                    </div>

                    <!-- No Rek / HP -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Nomor Rekening / No. HP <span class="text-rimba-coral">*</span></label>
                        <input type="text" placeholder="Masukkan nomor terkait" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                    </div>

                    <!-- Kronologi -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Kronologi Kendala <span class="text-rimba-coral">*</span></label>
                        <textarea rows="4" placeholder="Jelaskan kronologi secara detail..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary resize-none"></textarea>
                    </div>

                    <!-- Upload -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Lampiran Screenshot / Foto (Opsional)</label>
                        <div class="border border-dashed border-slate-300 rounded-lg p-3 text-center hover:bg-slate-50 transition cursor-pointer">
                            <p class="text-[10px] font-bold text-emerald-600 mb-0.5">+ Unggah Bukti Gambar (JPG/PNG - Maks 5 MB)</p>
                            <p class="text-[9px] text-slate-400">Klik area ini untuk memilih file</p>
                        </div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-sm transition">
                        Kirim Tiket Bantuan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection