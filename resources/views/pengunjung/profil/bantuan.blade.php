@extends('layouts.navprof')

@section('title', 'Pusat Bantuan Penyewa — RimbaRent')

@section('page_title', 'Pusat Bantuan Penyewa')
@section('page_subtitle', 'Temukan jawaban cepat seputar aturan penyewaan, pembayaran, atau hubungi tim dukungan RimbaRent.')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- ================= KOLOM KIRI ================= -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-gradient-to-r from-[#173A28] to-[#2A6041] rounded-2xl p-6 sm:p-8 shadow-md relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl transform translate-x-1/2 -translate-y-1/2"></div>
                <div class="relative z-10">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-white mb-2">Pusat Bantuan Penyewa RimbaRent</h1>
                    <p class="text-xs sm:text-sm text-rimba-soft max-w-xl leading-relaxed">Butuh bantuan cepat? Cek dulu solusi di bawah atau kirimkan tiket bantuan jika pertanyaanmu belum terjawab oleh tim support.</p>
                </div>
            </div>

            <div>
                <h2 class="text-sm font-extrabold text-slate-900 mb-3">Kategori Panduan Cepat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Pengembalian & Kendala</h3>
                        <p class="text-[10px] text-slate-500">Ditolak, Rusak, Hilang, Terlambat</p>
                    </a>
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Pembayaran & Denda QRIS</h3>
                        <p class="text-[10px] text-slate-500">Tagihan, QRIS, Denda & Duit</p>
                    </a>
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Jaminan & Verifikasi KTP</h3>
                        <p class="text-[10px] text-slate-500">Syarat, KTP & Foto Diri</p>
                    </a>
                    <a href="#" class="bg-white rounded-xl p-4 border border-slate-200 hover:border-rimba-primary hover:shadow-md transition group">
                        <h3 class="text-xs font-bold text-slate-800 group-hover:text-rimba-primary transition mb-1">Keamanan & Ulasan Alat</h3>
                        <p class="text-[10px] text-slate-500">Privasi, Data & Rating</p>
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 mb-4">Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <div class="space-y-3">
                    <details class="group border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition">
                            <span class="text-xs font-bold text-slate-800">Bagaimana jika saya terlambat mengembalikan alat sewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-[11px] text-slate-600 leading-relaxed">Keterlambatan pengembalian akan dikenakan denda sebesar 10% per jam dari harga sewa harian. Jika melebihi 24 jam, maka akan dikenakan tarif denda penuh 1 hari sewa. Pastikan Anda menghubungi pihak rental jika mengalami kendala di jalan.</p>
                        </div>
                    </details>

                    <details class="group border border-slate-200 rounded-xl overflow-hidden [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-4 cursor-pointer bg-slate-50/50 hover:bg-slate-50 transition">
                            <span class="text-xs font-bold text-slate-800">Bagaimana cara melihat bukti foto kondisi alat saat disewa?</span>
                            <svg class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="p-4 border-t border-slate-100 bg-white">
                            <p class="text-[11px] text-slate-600 leading-relaxed">Foto kondisi alat (checklist serah terima) dapat dilihat pada detail pesanan Anda di menu "Riwayat Pesanan". Baik pihak rental maupun penyewa wajib mengunggah foto saat pengambilan dan pengembalian barang sebagai bukti yang sah.</p>
                        </div>
                    </details>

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

            <div class="bg-[#FFF8F3] border border-[#FDE6D8] rounded-2xl p-5">
                <h3 class="text-xs font-extrabold text-[#D97352] mb-2">Butuh Bantuan Cepat? Tersedia Pemandu Awal</h3>
                <p class="text-[11px] text-slate-600 mb-4 leading-relaxed">Tim Customer Service RimbaRent siap membantu kamu setiap hari pada jam kerja (Senin–Minggu, 07.00–22.00 WIB).</p>
                <div class="flex flex-wrap gap-2">
                    <a href="https://wa.me/6285961599547?text=Halo%20saya%20ingin%20bertanya" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] font-bold text-slate-700 hover:bg-slate-50 transition">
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

        <!-- ================= KOLOM KANAN ================= -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900">Ajukan Tiket Bantuan Baru</h2>
                    <p class="text-[10px] text-slate-500 mt-1 leading-relaxed">Sampaikan kendala secara detail beserta bukti foto (bisa lebih dari satu).</p>
                </div>

                @if (session('success'))
                    <div class="mb-4 px-3 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 px-3 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-[11px] font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 px-3 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-[11px] space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('komplain.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="kategori_utama" class="block text-[11px] font-bold text-slate-700 mb-1">Pilih Kategori Utama <span class="text-rimba-coral">*</span></label>
                        <select id="kategori_utama" name="kategori_utama" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary bg-white">
                            <option value="">Pilih Kategori...</option>
                            <option value="Kendala Pengembalian Alat" @selected(old('kategori_utama') === 'Kendala Pengembalian Alat')>Kendala Pengembalian Alat</option>
                            <option value="Masalah Pembayaran / Denda" @selected(old('kategori_utama') === 'Masalah Pembayaran / Denda')>Masalah Pembayaran / Denda</option>
                            <option value="Akun & Verifikasi KTP" @selected(old('kategori_utama') === 'Akun & Verifikasi KTP')>Akun & Verifikasi KTP</option>
                        </select>
                    </div>

                    <div>
                        <label for="topik_kendala" class="block text-[11px] font-bold text-slate-700 mb-1">Topik Kendala <span class="text-rimba-coral">*</span></label>
                        <select id="topik_kendala" name="topik_kendala" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary bg-white">
                            <option value="">Pilih Topik...</option>
                            <option value="Barang Rusak Saat Diterima" @selected(old('topik_kendala') === 'Barang Rusak Saat Diterima')>Barang Rusak Saat Diterima</option>
                            <option value="Denda Tidak Sesuai Kesepakatan" @selected(old('topik_kendala') === 'Denda Tidak Sesuai Kesepakatan')>Denda Tidak Sesuai Kesepakatan</option>
                            <option value="Alat Hilang / Terlambat Kembali" @selected(old('topik_kendala') === 'Alat Hilang / Terlambat Kembali')>Alat Hilang / Terlambat Kembali</option>
                            <option value="Kendala Pembayaran QRIS / Tagihan" @selected(old('topik_kendala') === 'Kendala Pembayaran QRIS / Tagihan')>Kendala Pembayaran QRIS / Tagihan</option>
                            <option value="Kendala Verifikasi KTP / Akun" @selected(old('topik_kendala') === 'Kendala Verifikasi KTP / Akun')>Kendala Verifikasi KTP / Akun</option>
                            <option value="Lainnya" @selected(old('topik_kendala') === 'Lainnya')>Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label for="nomor_terkait" class="block text-[11px] font-bold text-slate-700 mb-1">Nomor Rekening / No. HP <span class="text-rimba-coral">*</span></label>
                        <input type="text" id="nomor_terkait" name="nomor_terkait" value="{{ old('nomor_terkait') }}" required maxlength="50" placeholder="Masukkan nomor terkait" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                    </div>

                    <div>
                        <label for="kronologi" class="block text-[11px] font-bold text-slate-700 mb-1">Kronologi Kendala <span class="text-rimba-coral">*</span></label>
                        <textarea id="kronologi" name="kronologi" rows="4" required maxlength="2000" placeholder="Jelaskan kronologi secara detail..." class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-rimba-primary resize-none">{{ old('kronologi') }}</textarea>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="input-foto-komplain" class="text-[11px] font-bold text-slate-700">Lampiran Screenshot / Foto (Opsional)</label>
                            <span id="foto-counter" class="text-[10px] font-semibold text-slate-400">0 / 10</span>
                        </div>

                        <label id="dropzone-foto" for="input-foto-komplain" class="block border border-dashed border-slate-300 rounded-lg p-3.5 text-center hover:border-rimba-primary hover:bg-slate-50 transition cursor-pointer">
                            <p class="text-[10px] font-bold text-emerald-600 mb-0.5">+ Unggah Bukti Gambar (JPG/PNG/WEBP - Maks 5 MB)</p>
                            <p class="text-[9px] text-slate-400">Klik atau seret beberapa foto sekaligus (maks. 10 foto)</p>
                        </label>

                        <input type="file" id="input-foto-komplain" name="foto[]" multiple accept="image/jpeg,image/png,image/webp" class="sr-only">
                        <p id="foto-warning" class="hidden mt-1.5 text-[10px] font-semibold text-rose-600"></p>
                        <div id="preview-grid-komplain" class="hidden mt-2.5 grid grid-cols-2 gap-2.5"></div>
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Kirim Tiket Bantuan
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const MAX_FILES = 10;
        const MAX_BYTES = 5 * 1024 * 1024;
        const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        const input    = document.getElementById('input-foto-komplain');
        const dropzone = document.getElementById('dropzone-foto');
        const grid     = document.getElementById('preview-grid-komplain');
        const counter  = document.getElementById('foto-counter');
        const warning  = document.getElementById('foto-warning');

        if (!input || !dropzone || !grid) return;

        let selectedFiles = [];

        const showWarning = (msg) => {
            warning.textContent = msg || '';
            warning.classList.toggle('hidden', !msg);
        };

        const syncInputFiles = () => {
            const dt = new DataTransfer();
            selectedFiles.forEach((f) => dt.items.add(f));
            input.files = dt.files;
        };

        const renderPreview = () => {
            if (counter) counter.textContent = `${selectedFiles.length} / ${MAX_FILES}`;
            grid.innerHTML = '';
            if (selectedFiles.length === 0) {
                grid.classList.add('hidden');
                return;
            }
            grid.classList.remove('hidden');

            selectedFiles.forEach((file, idx) => {
                const card = document.createElement('div');
                card.className = 'relative rounded-lg border border-slate-200 bg-white overflow-hidden';

                const img = document.createElement('img');
                img.className = 'w-full h-20 object-cover bg-slate-50';
                img.alt = file.name;
                const url = URL.createObjectURL(file);
                img.src = url;
                img.onload = () => URL.revokeObjectURL(url);

                const nameEl = document.createElement('p');
                nameEl.className = 'px-2 py-1 text-[9px] text-slate-600 truncate border-t border-slate-100';
                nameEl.textContent = file.name;

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'w-5 h-5 rounded-full bg-slate-900/75 hover:bg-rose-600 text-white text-[11px] font-bold flex items-center justify-center absolute top-1 right-1 transition cursor-pointer';
                removeBtn.setAttribute('aria-label', 'Hapus foto');
                removeBtn.textContent = '×';
                removeBtn.addEventListener('click', () => {
                    selectedFiles.splice(idx, 1);
                    syncInputFiles();
                    renderPreview();
                    showWarning('');
                });

                card.appendChild(img);
                card.appendChild(nameEl);
                card.appendChild(removeBtn);
                grid.appendChild(card);
            });
        };

        const addFiles = (fileList) => {
            const incoming = Array.from(fileList || []);
            let msg = '';

            for (const file of incoming) {
                if (selectedFiles.length >= MAX_FILES) {
                    msg = `Maksimal ${MAX_FILES} foto yang dapat dilampirkan.`;
                    break;
                }
                if (!ALLOWED_TYPES.includes(file.type)) {
                    msg = 'Beberapa file dilewati karena format bukan JPG, PNG, atau WEBP.';
                    continue;
                }
                if (file.size > MAX_BYTES) {
                    msg = 'Beberapa foto dilewati karena ukuran melebihi 5 MB.';
                    continue;
                }
                const exists = selectedFiles.some(
                    (f) => f.name === file.name && f.size === file.size && f.lastModified === file.lastModified
                );
                if (!exists) selectedFiles.push(file);
            }

            syncInputFiles();
            renderPreview();
            showWarning(msg);
        };

        input.addEventListener('change', () => addFiles(input.files));

        ['dragenter', 'dragover'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add('border-rimba-primary', 'bg-emerald-50/40');
            });
        });

        ['dragleave', 'drop'].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-rimba-primary', 'bg-emerald-50/40');
            });
        });

        dropzone.addEventListener('drop', (e) => {
            if (e.dataTransfer?.files?.length) addFiles(e.dataTransfer.files);
        });
    })();
</script>
@endpush
