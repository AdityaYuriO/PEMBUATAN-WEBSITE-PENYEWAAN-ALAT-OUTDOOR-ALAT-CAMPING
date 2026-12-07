@extends('layouts.owner')

@section('title', 'Detail Alat & Inventaris')
@section('header-title', 'Kelola Alat & Inventaris')

@section('content')

    <!-- Kartu Utama Detail Alat & Inventaris -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6">
        
        <!-- Header Atas: Kembali, Judul & Tombol Ubah / Hapus -->
        <div class="pb-5 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('owner.alat') }}"
                   class="h-10 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center gap-2">
                    <span>←</span>
                    <span>Kembali</span>
                </a>

                <div>
                    <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Detail Alat & Inventaris</h2>
                    <p class="text-xs text-slate-500 mt-1">Informasi lengkap unit, stok tersedia, tarif sewa harian, dan kelengkapan perlengkapan</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('owner.alat.ubah', $id ?? 1) }}"
                   class="h-10 px-5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center justify-center">
                    Ubah Data
                </a>

                <button type="button" onclick="bukaModalHapusAlat()"
                        class="h-10 px-5 rounded-xl bg-rose-50/90 hover:bg-rose-100 border border-rose-200/80 text-rimba-coral text-xs font-extrabold transition cursor-pointer">
                    Hapus Alat
                </button>
            </div>
        </div>

        <!-- Grid Utama (Kiri 4 Kolom, Kanan 8 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            
            <!-- KOLOM KIRI: Kartu Visual Produk & Ringkasan Unit -->
            <div class="lg:col-span-4 rounded-2xl border border-slate-200/80 p-4 space-y-4">
                
                <!-- Kotak Preview Visual -->
                <div class="rounded-xl bg-rimba-soft/60 border border-rimba-primary/15 py-10 px-4 text-center">
                    <div class="w-16 h-16 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7 fill-current" viewBox="0 0 20 20">
                            <path d="M10 3L2 16h16L10 3z" />
                        </svg>
                    </div>
                    <p class="text-xs font-extrabold text-rimba-primary mt-3.5">ALT-001 • Tenda Dome</p>
                    <p class="text-[11px] text-slate-400 font-medium mt-0.5">Foto Produk Terverifikasi</p>
                </div>

                <!-- Strip Status Siap Disewakan -->
                <div class="rounded-xl bg-rimba-soft/80 px-4 py-2.5 flex items-center justify-between text-xs">
                    <span class="inline-flex items-center gap-2 font-extrabold text-rimba-primary">
                        <span class="w-2 h-2 rounded-full bg-rimba-primary"></span>
                        Siap Disewakan
                    </span>
                    <span class="font-extrabold text-rimba-primary">10 / 12 Unit</span>
                </div>

                <!-- Rincian Metadata Inventaris -->
                <div class="pt-1 space-y-3 text-xs px-1">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-medium">Kode Inventaris</span>
                        <span class="font-extrabold text-slate-900">ALT-001</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-medium">Sedang Disewakan</span>
                        <span class="font-extrabold text-rimba-coral">2 Unit</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-medium">Perlu Servis</span>
                        <span class="font-extrabold text-slate-900">0 Unit</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-400 font-medium">Update Terakhir</span>
                        <span class="font-extrabold text-slate-900">14 Nov 2026</span>
                    </div>
                </div>

            </div>

            <!-- KOLOM KANAN: Detail Spesifikasi Read-Only -->
            <div class="lg:col-span-8 space-y-4 text-xs">
                
                <!-- Nama Alat -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">NAMA ALAT</label>
                    <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-slate-900 text-sm">
                        Tenda Dome Kapasitas 4 Orang Double Layer
                    </div>
                </div>

                <!-- Kategori & Stok Tersedia -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">KATEGORI</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-slate-900">
                            Tenda & Camping
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">STOK TERSEDIA / TOTAL UNIT</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-rimba-primary">
                            10 Unit Tersedia <span class="text-slate-500 font-bold">(dari 12 Unit)</span>
                        </div>
                    </div>
                </div>

                <!-- Harga Sewa / Hari & Status Kondisi -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">HARGA SEWA / HARI</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-rimba-coral text-sm">
                            Rp 45.000 <span class="text-slate-500 text-xs font-bold">/ hari</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">STATUS KONDISI</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-rimba-soft/70 border border-rimba-primary/40 font-extrabold text-rimba-primary flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rimba-primary"></span>
                            <span>Siap Disewakan</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi & Kelengkapan Alat -->
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1.5">DESKRIPSI & KELENGKAPAN ALAT</label>
                    <div class="w-full p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 space-y-2 text-slate-700 leading-relaxed">
                        <p class="font-medium">Tenda dome double layer tahan angin dan hujan, nyaman untuk kapasitas 4 orang dewasa.</p>
                        <p class="font-extrabold text-rimba-primary pt-1">Kelengkapan Bawaan:</p>
                        <ul class="space-y-1 text-slate-600 font-medium">
                            <li>• 12 pasak aluminium, tali guyline lengkap, frame alloy, dan carry bag original</li>
                            <li>• Sudah dicek kebersihan dan kondisi ritsleting sebelum masuk rak</li>
                        </ul>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- ================= MODAL POP-UP KONFIRMASI HAPUS ALAT ================= -->
    <div id="modalHapusAlat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        
        <!-- Card Modal -->
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            
            <!-- Strip Header Coral di Atas -->
            <div class="h-3.5 bg-rimba-coral w-full"></div>

            <!-- Tombol Close (X) di Pojok Kanan Atas -->
            <button type="button" onclick="tutupModalHapusAlat()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <!-- Isi Konten Modal -->
            <div class="px-8 pt-10 pb-8 text-center">
                
                <!-- Ikon Tempat Sampah Lingkaran Coral Lembut -->
                <div class="w-16 h-16 rounded-full bg-rose-50/80 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rose-100/80 text-rimba-coral flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                </div>

                <!-- Judul & Subjudul -->
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Hapus Alat dari Inventaris?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Data alat berikut akan dihapus secara permanen dari daftar sewa:
                </p>

                <!-- 2 Tombol Aksi: Batal & Ya, Hapus Alat -->
                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalHapusAlat()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#EAE6D3] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <button type="button" onclick="konfirmasiHapusAlat()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Hapus Alat
                    </button>
                </div>

            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    const modalHapusAlat = document.getElementById('modalHapusAlat');

    function bukaModalHapusAlat() {
        modalHapusAlat.classList.remove('hidden');
        modalHapusAlat.classList.add('flex');
    }

    function tutupModalHapusAlat() {
        modalHapusAlat.classList.add('hidden');
        modalHapusAlat.classList.remove('flex');
    }

    function konfirmasiHapusAlat() {
        tutupModalHapusAlat();
        alert('Alat berhasil dihapus secara permanen dari daftar inventaris!');
        window.location.href = "{{ route('owner.alat') }}";
    }

    modalHapusAlat.addEventListener('click', function(e) {
        if (e.target === modalHapusAlat) tutupModalHapusAlat();
    });
</script>
@endpush