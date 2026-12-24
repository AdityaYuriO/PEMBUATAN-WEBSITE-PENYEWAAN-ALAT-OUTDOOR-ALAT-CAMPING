@extends('layouts.navprof')

@section('title', 'Pusat Bantuan Penyewa — RimbaRent')

@section('page_title', 'Pusat Bantuan Penyewa')
@section('page_subtitle', 'Temukan jawaban cepat seputar aturan penyewaan, pembayaran, atau hubungi tim dukungan RimbaRent.')

@section('content')
<div class="space-y-6">

    <!-- Grid Utama: Kiri (Bantuan & FAQ), Kanan (Form Tiket) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ================= KOLOM KIRI (2/3 Lebar) ================= -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Hero Banner -->
            <div class="bg-gradient-to-br from-[#06182F] via-alpine-navy to-alpine-blue rounded-3xl p-6 sm:p-8 shadow-card relative overflow-hidden">
                <img src="{{ asset('images/hero-summit.jpg') }}" alt="" aria-hidden="true"
                     class="absolute inset-0 w-full h-full object-cover opacity-20 pointer-events-none">
                <div class="relative z-10">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[10px] font-bold uppercase tracking-wider text-blue-100 mb-3">
                        Dukungan Pelanggan
                    </span>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white mb-2">Pusat Bantuan Penyewa RimbaRent</h2>
                    <p class="text-xs sm:text-sm text-blue-100/90 max-w-xl leading-relaxed">Butuh bantuan cepat? Cek dulu solusi di bawah atau kirimkan tiket bantuan jika pertanyaanmu belum terjawab oleh tim support.</p>
                </div>
            </div>

            <!-- Kategori Panduan Cepat -->
            <div>
                <h2 class="text-sm font-extrabold text-alpine-dark mb-3">Kategori Panduan Cepat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <a href="#faq" class="bg-white rounded-3xl p-4 sm:p-5 border border-alpine-line hover:border-alpine-blue hover:shadow-md transition group">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark group-hover:text-alpine-blue transition mb-1">Pengembalian &amp; Kendala</h3>
                        <p class="text-[11px] text-slate-500">Ditolak, Rusak, Hilang, Terlambat</p>
                    </a>
                    <a href="#faq" class="bg-white rounded-3xl p-4 sm:p-5 border border-alpine-line hover:border-alpine-blue hover:shadow-md transition group">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark group-hover:text-alpine-blue transition mb-1">Pembayaran &amp; Denda QRIS</h3>
                        <p class="text-[11px] text-slate-500">Tagihan, QRIS, Denda &amp; Dana</p>
                    </a>
                    <a href="#faq" class="bg-white rounded-3xl p-4 sm:p-5 border border-alpine-line hover:border-alpine-blue hover:shadow-md transition group">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark group-hover:text-alpine-blue transition mb-1">Jaminan &amp; Verifikasi KTP</h3>
                        <p class="text-[11px] text-slate-500">Syarat, KTP &amp; Foto Diri</p>
                    </a>
                    <a href="#faq" class="bg-white rounded-3xl p-4 sm:p-5 border border-alpine-line hover:border-alpine-blue hover:shadow-md transition group">
                        <h3 class="text-xs sm:text-sm font-bold text-alpine-dark group-hover:text-alpine-blue transition mb-1">Keamanan &amp; Ulasan Alat</h3>
                        <p class="text-[11px] text-slate-500">Privasi, Data &amp; Rating</p>
                    </a>
                </div>
            </div>

            <!-- FAQ -->
            <div id="faq" class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card">
                <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark mb-4">Pertanyaan yang Sering Diajukan (FAQ)</h2>

                <div class="space-y-3">
                    <details class="group border border-alpine-line rounded-2xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-alpine-iceSoft hover:bg-alpine-ice transition gap-3">
                            <span class="text-xs font-bold text-alpine-dark">Bagaimana jika saya terlambat mengembalikan alat sewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-xs text-slate-600 leading-relaxed">Keterlambatan pengembalian akan dikenakan denda sebesar 10% per jam dari harga sewa harian. Jika melebihi 24 jam, maka akan dikenakan tarif denda penuh 1 hari sewa. Pastikan Anda menghubungi pihak rental jika mengalami kendala di jalan.</p>
                        </div>
                    </details>

                    <details class="group border border-alpine-line rounded-2xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-alpine-iceSoft hover:bg-alpine-ice transition gap-3">
                            <span class="text-xs font-bold text-alpine-dark">Bagaimana cara melihat bukti foto kondisi alat saat disewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-xs text-slate-600 leading-relaxed">Foto kondisi alat (checklist serah terima) dapat dilihat pada detail pesanan Anda di menu "Riwayat Pesanan". Baik pihak rental maupun penyewa wajib mengunggah foto saat pengambilan dan pengembalian barang sebagai bukti yang sah.</p>
                        </div>
                    </details>

                    <details class="group border border-alpine-line rounded-2xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-alpine-iceSoft hover:bg-alpine-ice transition gap-3">
                            <span class="text-xs font-bold text-alpine-dark">Apakah boleh memperpanjang durasi sewa saat alat masih dipinjam?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-xs text-slate-600 leading-relaxed">Kebijakan ini bergantung pada masing-masing mitra rental dan ketersediaan jadwal alat. Silakan hubungi pemilik toko langsung melalui kontak WhatsApp yang tertera sebelum batas waktu pengembalian berakhir.</p>
                        </div>
                    </details>
                </div>
            </div>

            <!-- Butuh Bantuan Cepat Box -->
            <div class="bg-alpine-ice border border-blue-200/70 rounded-3xl p-5 sm:p-6">
                <h3 class="text-xs sm:text-sm font-extrabold text-alpine-navy mb-1.5">Butuh Bantuan Cepat? Hubungi Customer Support</h3>
                <p class="text-xs text-slate-600 mb-4 leading-relaxed">Tim Customer Service RimbaRent siap membantu kamu setiap hari pada jam kerja (Senin–Minggu, 07.00–22.00 WIB).</p>
                <div class="flex flex-wrap gap-2.5">
                    <a href="https://wa.me/085961599547?text=Halo%20saya%20ingin%20bertanya" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-alpine-line rounded-full text-xs font-bold text-alpine-navy hover:bg-alpine-blue hover:text-white hover:border-alpine-blue transition">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.885-9.885 9.885m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        WhatsApp Support
                    </a>
                    <a href="mailto:adityanugrahakawali2@gmail.com" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-alpine-line rounded-full text-xs font-bold text-alpine-navy hover:bg-alpine-blue hover:text-white hover:border-alpine-blue transition">
                        <svg class="w-3.5 h-3.5 text-alpine-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Email Support
                    </a>
                </div>
            </div>
        </div>

        <!-- ================= KOLOM KANAN (1/3 Lebar) ================= -->
        <div class="lg:col-span-1 space-y-6">

            <!-- Form Ajukan Tiket -->
            <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card">
                <div class="mb-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">Ajukan Tiket Bantuan Baru</h2>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Sampaikan kendala secara detail beserta bukti (jika ada).</p>
                </div>

                <form action="#" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Pilih Kategori Utama <span class="text-alpine-blue">*</span></label>
                        <select class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue bg-white">
                            <option value="">Pilih Kategori...</option>
                            <option value="1">Kendala Pengembalian Alat</option>
                            <option value="2">Masalah Pembayaran / Denda</option>
                            <option value="3">Akun &amp; Verifikasi KTP</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Topik Kendala <span class="text-alpine-blue">*</span></label>
                        <select class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue bg-white">
                            <option value="">Pilih Topik...</option>
                            <option value="1">Barang Rusak Saat Diterima</option>
                            <option value="2">Denda Tidak Sesuai Kesepakatan</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Nomor Rekening / No. HP <span class="text-alpine-blue">*</span></label>
                        <input type="text" placeholder="Masukkan nomor terkait" class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Kronologi Kendala <span class="text-alpine-blue">*</span></label>
                        <textarea rows="4" placeholder="Jelaskan kronologi secara detail..." class="w-full px-3.5 py-2.5 rounded-2xl border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue resize-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Lampiran Screenshot / Foto (Opsional)</label>
                        <div class="border border-dashed border-slate-300 rounded-2xl p-3.5 text-center bg-alpine-iceSoft hover:bg-alpine-ice transition cursor-pointer">
                            <p class="text-[11px] font-bold text-alpine-blue mb-0.5">+ Unggah Bukti Gambar (JPG/PNG - Maks 5 MB)</p>
                            <p class="text-[10px] text-slate-400">Klik area ini untuk memilih file</p>
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Kirim Tiket Bantuan
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
