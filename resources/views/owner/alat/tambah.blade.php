@extends('layouts.owner')

@section('title', 'Tambah Alat Baru')
@section('header-title', 'Kelola Alat & Inventaris')

@section('content')

    <!-- Kartu Utama Form Tambah Alat Baru -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6">
        
        <!-- Header Form -->
        <div class="pb-5 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Tambah Alat Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Masukkan detail inventaris perlengkapan outdoor untuk disewakan</p>
        </div>

        <!-- Form Input (2 Kolom: Kiri Foto, Kanan Detail) -->
        <form id="formTambahAlat" onsubmit="event.preventDefault(); bukaModalSimpanAlat();" class="space-y-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
                
                <!-- KOLOM KIRI (4 Kolom): Foto Produk Alat -->
                <div class="lg:col-span-4 space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800">Foto Produk Alat</label>

                    <label for="inputFotoAlat"
                           class="relative flex flex-col items-center justify-center w-full aspect-square max-h-[300px] rounded-2xl border-2 border-dashed border-rimba-primary/50 bg-slate-50/40 hover:bg-rimba-soft/30 transition cursor-pointer overflow-hidden group">
                        
                        <!-- Placeholder Upload -->
                        <div id="placeholderFoto" class="text-center px-4">
                            <div class="w-14 h-14 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto group-hover:scale-105 transition">
                                <svg class="w-6 h-6 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                            </div>
                            <p class="text-xs font-extrabold text-rimba-primary mt-3.5">Unggah Foto Alat</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-1">PNG, JPG maks. 5MB</p>
                            <p class="text-[11px] text-slate-400 font-medium">(Rasio 1:1 disarankan)</p>
                        </div>

                        <!-- Preview Gambar Setelah Dipilih -->
                        <img id="previewFoto" src="" alt="Preview Foto Alat" class="hidden w-full h-full object-cover">

                        <input type="file" id="inputFotoAlat" accept="image/png, image/jpeg, image/jpg" class="hidden" onchange="tampilkanPreviewFoto(event)">
                    </label>
                </div>

                <!-- KOLOM KANAN (8 Kolom): Detail Form Alat -->
                <div class="lg:col-span-8 space-y-4 text-xs">
                    
                    <!-- Nama Alat -->
                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Nama Alat *</label>
                        <input type="text" id="inputNamaAlat" required
                               placeholder="Contoh: Tenda Dome Kapasitas 4 Orang Double Layer"
                               class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                    </div>

                    <!-- Kategori & Jumlah Stok -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Kategori *</label>
                            <div class="relative">
                                <select id="inputKategoriAlat"
                                        class="w-full h-11 px-4 pr-10 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    <option value="Tenda & Camping">Tenda & Camping</option>
                                    <option value="Perlengkapan Tidur">Perlengkapan Tidur</option>
                                    <option value="Masak & Outdoor">Masak & Outdoor</option>
                                    <option value="Tas & Carrier">Tas & Carrier</option>
                                    <option value="Aksesoris & Penerangan">Aksesoris & Penerangan</option>
                                </select>
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">
                                    <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Jumlah Stok (Unit) *</label>
                            <input type="number" id="inputStokAlat" value="10" min="1" required
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                    <!-- Harga Sewa / Hari & Status Kondisi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Harga Sewa / Hari *</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 font-bold text-slate-500 pointer-events-none">Rp</span>
                                <input type="text" id="inputHargaAlat" value="45.000" required
                                       class="w-full h-11 pl-11 pr-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Status Kondisi</label>
                            <div class="relative flex items-center">
                                <span id="dotStatusKondisi" class="w-2 h-2 rounded-full bg-rimba-primary absolute left-4 pointer-events-none"></span>
                                <select id="inputStatusKondisi" onchange="ubahWarnaStatus(this)"
                                        class="w-full h-11 pl-8 pr-10 rounded-xl bg-rimba-soft/70 border border-rimba-primary/40 font-extrabold text-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    <option value="Siap Disewakan">Siap Disewakan</option>
                                    <option value="Dalam Servis">Dalam Servis</option>
                                    <option value="Stok Terbatas">Stok Terbatas</option>
                                </select>
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-rimba-primary">
                                    <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi & Kelengkapan Alat -->
                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Deskripsi & Kelengkapan Alat</label>
                        <textarea id="inputDeskripsiAlat" rows="4"
                                  placeholder="Tuliskan spesifikasi, bahan, dan kelengkapan (misal: pasak, tali, frame cadangan, carry bag)..."
                                  class="w-full p-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition"></textarea>
                    </div>

                </div>

            </div>

            <!-- Footer Form: Tombol Batal & Simpan Alat -->
            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('owner.alat') }}"
                   class="h-11 px-7 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold flex items-center justify-center transition">
                    Batal
                </a>

                <button type="submit"
                        class="h-11 px-7 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                    Simpan Alat
                </button>
            </div>

        </form>

    </section>

    <!-- ================= MODAL POP-UP KONFIRMASI SIMPAN ALAT BARU ================= -->
    <div id="modalSimpanAlat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        
        <!-- Card Modal -->
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            
            <!-- Strip Header Hijau Tua di Atas -->
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <!-- Tombol Close (X) di Pojok Kanan Atas -->
            <button type="button" onclick="tutupModalSimpanAlat()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <!-- Isi Konten Modal -->
            <div class="px-8 pt-9 pb-8 text-center">
                
                <!-- Ikon Simpan (Floppy Disk) Lingkaran Hijau Lembut -->
                <div class="w-16 h-16 rounded-full bg-rimba-soft/60 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h8l4 4v12a2 2 0 01-2 2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v5h6V3M9 21v-6h6v6" />
                        </svg>
                    </div>
                </div>

                <!-- Judul & Subjudul -->
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Simpan Alat Baru?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Pastikan detail inventaris sudah sesuai sebelum ditambahkan:
                </p>

                <!-- Kotak Ringkasan Detail Alat -->
                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 px-4 py-3.5 text-xs divide-y divide-slate-200/70">
                    <div class="pb-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Kategori & Stok</span>
                        <span id="ringkasanKategoriStok" class="font-extrabold text-slate-800">Tenda & Camping • 10 Unit</span>
                    </div>
                    <div class="pt-2.5 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Harga Sewa & Status</span>
                        <span id="ringkasanHargaStatus" class="font-extrabold text-rimba-primary">Rp 45.000/hari • Siap Disewakan</span>
                    </div>
                </div>

                <!-- 2 Tombol Aksi: Periksa Lagi & Ya, Simpan Alat -->
                <div class="grid grid-cols-2 gap-3 mt-6">
                    <button type="button" onclick="tutupModalSimpanAlat()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Periksa Lagi
                    </button>

                    <button type="button" onclick="konfirmasiSimpanAlat()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Simpan Alat
                    </button>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    const modalSimpanAlat = document.getElementById('modalSimpanAlat');

    function tampilkanPreviewFoto(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewFoto');
                const placeholder = document.getElementById('placeholderFoto');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function ubahWarnaStatus(selectEl) {
        const dot = document.getElementById('dotStatusKondisi');
        if (selectEl.value === 'Dalam Servis') {
            selectEl.className = 'w-full h-11 pl-8 pr-10 rounded-xl bg-amber-50 border border-amber-300 font-extrabold text-amber-700 focus:outline-none transition appearance-none cursor-pointer';
            dot.className = 'w-2 h-2 rounded-full bg-amber-500 absolute left-4 pointer-events-none';
        } else {
            selectEl.className = 'w-full h-11 pl-8 pr-10 rounded-xl bg-rimba-soft/70 border border-rimba-primary/40 font-extrabold text-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer';
            dot.className = 'w-2 h-2 rounded-full bg-rimba-primary absolute left-4 pointer-events-none';
        }
    }

    function bukaModalSimpanAlat() {
        const kategori = document.getElementById('inputKategoriAlat').value;
        const stok = document.getElementById('inputStokAlat').value || '0';
        const harga = document.getElementById('inputHargaAlat').value || '0';
        const status = document.getElementById('inputStatusKondisi').value;

        document.getElementById('ringkasanKategoriStok').textContent = `${kategori} • ${stok} Unit`;
        document.getElementById('ringkasanHargaStatus').textContent = `Rp ${harga}/hari • ${status}`;

        modalSimpanAlat.classList.remove('hidden');
        modalSimpanAlat.classList.add('flex');
    }

    function tutupModalSimpanAlat() {
        modalSimpanAlat.classList.add('hidden');
        modalSimpanAlat.classList.remove('flex');
    }

    function konfirmasiSimpanAlat() {
        tutupModalSimpanAlat();
        alert('Alat baru berhasil ditambahkan ke daftar inventaris!');
        window.location.href = "{{ route('owner.alat') }}";
    }

    modalSimpanAlat.addEventListener('click', function(e) {
        if (e.target === modalSimpanAlat) tutupModalSimpanAlat();
    });
</script>
@endpush