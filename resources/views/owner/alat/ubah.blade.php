@extends('layouts.owner')

@section('title', 'Ubah Data Alat')
@section('header-title', 'Kelola Alat & Inventaris')

@section('content')

    <!-- Kartu Utama Form Ubah Data Alat -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6">
        
        <!-- Header Form -->
        <div class="pb-5 border-b border-slate-100">
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Ubah Data Alat</h2>
            <p class="text-xs text-slate-500 mt-1">Perbarui detail inventaris perlengkapan outdoor yang sudah terdaftar</p>
        </div>

        <!-- Form Input (2 Kolom: Kiri Foto, Kanan Detail) -->
        <form id="formUbahAlat" onsubmit="event.preventDefault(); bukaModalUbahAlat();" class="space-y-6">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
                
                <!-- KOLOM KIRI (4 Kolom): Ganti Foto Produk Alat -->
                <div class="lg:col-span-4 space-y-2">
                    <label class="block text-xs font-extrabold text-slate-800">Foto Produk Alat</label>

                    <label for="inputGantiFotoAlat"
                           class="relative flex flex-col items-center justify-center w-full aspect-square max-h-[300px] rounded-2xl border-2 border-dashed border-rimba-primary/50 bg-rimba-soft/30 hover:bg-rimba-soft/60 transition cursor-pointer overflow-hidden group">
                        
                        <!-- Placeholder Ganti Foto -->
                        <div id="placeholderGantiFoto" class="text-center px-4">
                            <div class="w-14 h-14 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto group-hover:scale-105 transition">
                                <svg class="w-6 h-6 fill-current" viewBox="0 0 20 20">
                                    <path d="M10 3L2 16h16L10 3z" />
                                </svg>
                            </div>
                            <p class="text-xs font-extrabold text-rimba-primary mt-3.5">Ganti Foto Alat</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-1">PNG, JPG maks. 5MB</p>
                            <p class="text-[11px] text-slate-400 font-medium">(Rasio 1:1 disarankan)</p>
                        </div>

                        <!-- Preview Gambar Baru -->
                        <img id="previewGantiFoto" src="" alt="Preview Foto Baru" class="hidden w-full h-full object-cover">

                        <input type="file" id="inputGantiFotoAlat" accept="image/png, image/jpeg, image/jpg" class="hidden" onchange="tampilkanPreviewGantiFoto(event)">
                    </label>
                </div>

                <!-- KOLOM KANAN (8 Kolom): Detail Form Alat -->
                <div class="lg:col-span-8 space-y-4 text-xs">
                    
                    <!-- Nama Alat -->
                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Nama Alat *</label>
                        <input type="text" value="Tenda Dome Kapasitas 4 Orang Double Layer" required
                               class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                    </div>

                    <!-- Kategori & Jumlah Stok -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Kategori *</label>
                            <div class="relative">
                                <select class="w-full h-11 px-4 pr-10 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    <option value="Tenda & Camping" selected>Tenda & Camping</option>
                                    <option value="Perlengkapan Tidur">Perlengkapan Tidur</option>
                                    <option value="Masak & Outdoor">Masak & Outdoor</option>
                                    <option value="Tas & Carrier">Tas & Carrier</option>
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
                            <input type="number" value="10" min="1" required
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                    <!-- Harga Sewa / Hari & Status Kondisi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Harga Sewa / Hari *</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-4 font-bold text-slate-500 pointer-events-none">Rp</span>
                                <input type="text" value="45.000" required
                                       class="w-full h-11 pl-11 pr-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Status Kondisi</label>
                            <div class="relative flex items-center">
                                <span id="dotStatusUbah" class="w-2 h-2 rounded-full bg-rimba-primary absolute left-4 pointer-events-none"></span>
                                <select onchange="ubahWarnaStatusUbah(this)"
                                        class="w-full h-11 pl-8 pr-10 rounded-xl bg-rimba-soft/70 border border-rimba-primary/40 font-extrabold text-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    <option value="Siap Disewakan" selected>Siap Disewakan</option>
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
                        <textarea rows="4"
                                  class="w-full p-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-medium text-slate-700 leading-relaxed focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">Double layer tahan angin dan hujan, kapasitas 4 orang dewasa.
Kelengkapan: 12 pasak aluminium, tali guyline, frame alloy, dan carry bag.</textarea>
                    </div>

                </div>

            </div>

            <!-- Footer Form: Tombol Batal & Simpan Perubahan -->
            <div class="pt-5 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('owner.alat') }}"
                   class="h-11 px-7 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold flex items-center justify-center transition">
                    Batal
                </a>

                <button type="submit"
                        class="h-11 px-7 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </section>

    <!-- ================= MODAL POP-UP KONFIRMASI SIMPAN PERUBAHAN ALAT ================= -->
    <div id="modalUbahAlat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        
        <!-- Card Modal -->
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            
            <!-- Strip Header Hijau Tua di Atas -->
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <!-- Tombol Close (X) di Pojok Kanan Atas -->
            <button type="button" onclick="tutupModalUbahAlat()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <!-- Isi Konten Modal -->
            <div class="px-8 pt-10 pb-8 text-center">
                
                <!-- Ikon Pensil Edit Lingkaran Hijau Lembut -->
                <div class="w-16 h-16 rounded-full bg-rimba-soft/60 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125" />
                        </svg>
                    </div>
                </div>

                <!-- Judul & Subjudul -->
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Simpan Perubahan Alat?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Perubahan data perlengkapan berikut akan diterapkan ke inventaris:
                </p>

                <!-- 2 Tombol Aksi: Batal & Ya, Simpan Perubahan -->
                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalUbahAlat()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#EAE6D3] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <button type="button" onclick="konfirmasiUbahAlat()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Simpan Perubahan
                    </button>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    const modalUbahAlat = document.getElementById('modalUbahAlat');

    function tampilkanPreviewGantiFoto(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('previewGantiFoto');
                const placeholder = document.getElementById('placeholderGantiFoto');
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    }

    function ubahWarnaStatusUbah(selectEl) {
        const dot = document.getElementById('dotStatusUbah');
        if (selectEl.value === 'Dalam Servis') {
            selectEl.className = 'w-full h-11 pl-8 pr-10 rounded-xl bg-amber-50 border border-amber-300 font-extrabold text-amber-700 focus:outline-none transition appearance-none cursor-pointer';
            dot.className = 'w-2 h-2 rounded-full bg-amber-500 absolute left-4 pointer-events-none';
        } else {
            selectEl.className = 'w-full h-11 pl-8 pr-10 rounded-xl bg-rimba-soft/70 border border-rimba-primary/40 font-extrabold text-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer';
            dot.className = 'w-2 h-2 rounded-full bg-rimba-primary absolute left-4 pointer-events-none';
        }
    }

    function bukaModalUbahAlat() {
        modalUbahAlat.classList.remove('hidden');
        modalUbahAlat.classList.add('flex');
    }

    function tutupModalUbahAlat() {
        modalUbahAlat.classList.add('hidden');
        modalUbahAlat.classList.remove('flex');
    }

    function konfirmasiUbahAlat() {
        tutupModalUbahAlat();
        alert('Perubahan data alat berhasil disimpan ke inventaris!');
        window.location.href = "{{ route('owner.alat') }}";
    }

    modalUbahAlat.addEventListener('click', function(e) {
        if (e.target === modalUbahAlat) tutupModalUbahAlat();
    });
</script>
@endpush