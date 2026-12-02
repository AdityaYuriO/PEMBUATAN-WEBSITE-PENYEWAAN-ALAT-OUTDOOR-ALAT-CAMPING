@extends('layouts.operator')

@section('title', 'Tambah Paket Bundling — RimbaRent')
@section('page_title', 'Tambah Paket Bundling Baru')
@section('page_subtitle', 'Atur paket sewa gabungan (contoh: Paket Tektok, Paket Barbeque) beserta daftar isinya')
@section('search_placeholder', 'Cari...')
@section('search_handler', '')

@section('content')
    <div class="mb-2">
        <a
            href="{{ route('operator.stok.ketersediaan') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-rimba-greenText text-xs font-extrabold shadow-2xs transition"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Stok &amp; Ketersediaan</span>
        </a>
    </div>

    <form id="formTambahPaket" onsubmit="event.preventDefault(); simpanPaketBaru();" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- ================= KOLOM KIRI: INFO PAKET & DAFTAR ISI ================= -->
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-7 shadow-2xs space-y-5">
            <div class="pb-3.5 border-b border-slate-100">
                <h2 class="text-sm font-extrabold text-slate-900">Informasi Paket &amp; Rincian Isi Alat</h2>
                <p class="text-xs text-slate-400 mt-0.5">Tambahkan alat apa saja yang termasuk dalam satu paket sewa.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="namaPaket" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Nama Paket <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="namaPaket"
                        placeholder="Contoh: Paket Tektok Gunung"
                        required
                        class="w-full h-11 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                    >
                </div>

                <div>
                    <label for="hargaPaket" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Harga Sewa / Hari (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="hargaPaket"
                        placeholder="Contoh: 120000"
                        required
                        class="w-full h-11 px-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition"
                    >
                </div>
            </div>

            <!-- Tambah Isi Paket Secara Dinamis -->
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-extrabold text-slate-800">
                        Daftar Isi Alat di Dalam Paket <span class="text-rose-500">*</span>
                    </label>
                    <button
                        type="button"
                        onclick="tambahBarisAlat()"
                        class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-rimba-greenText text-[11px] font-extrabold transition cursor-pointer"
                    >
                        + Tambah Isi Alat
                    </button>
                </div>

                <div id="daftarIsiContainer" class="space-y-2.5">
                    <!-- Baris 1 -->
                    <div class="item-row flex items-center gap-2.5">
                        <select class="flex-1 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn">
                            <option value="Sepatu Gunung / Trekking Shoes" selected>Sepatu Gunung / Trekking Shoes</option>
                            <option value="Daypack / Carrier 30L">Daypack / Carrier 30L</option>
                            <option value="Trekking Pole">Trekking Pole</option>
                            <option value="Headlamp LED">Headlamp LED</option>
                            <option value="Kompor Portable + Grill Pan BBQ">Kompor Portable + Grill Pan BBQ</option>
                            <option value="Meja & Kursi Lipat Camping">Meja &amp; Kursi Lipat Camping</option>
                            <option value="Tenda Dome 4P">Tenda Dome 4P</option>
                        </select>
                        <input
                            type="number"
                            value="1"
                            min="1"
                            class="w-20 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-extrabold text-center text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn"
                            title="Jumlah"
                        >
                        <button
                            type="button"
                            onclick="hapusBarisAlat(this)"
                            class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold text-sm flex items-center justify-center transition cursor-pointer"
                            title="Hapus item"
                        >
                            &times;
                        </button>
                    </div>

                    <!-- Baris 2 -->
                    <div class="item-row flex items-center gap-2.5">
                        <select class="flex-1 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn">
                            <option value="Sepatu Gunung / Trekking Shoes">Sepatu Gunung / Trekking Shoes</option>
                            <option value="Daypack / Carrier 30L" selected>Daypack / Carrier 30L</option>
                            <option value="Trekking Pole">Trekking Pole</option>
                            <option value="Headlamp LED">Headlamp LED</option>
                            <option value="Kompor Portable + Grill Pan BBQ">Kompor Portable + Grill Pan BBQ</option>
                            <option value="Meja & Kursi Lipat Camping">Meja &amp; Kursi Lipat Camping</option>
                            <option value="Tenda Dome 4P">Tenda Dome 4P</option>
                        </select>
                        <input
                            type="number"
                            value="1"
                            min="1"
                            class="w-20 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-extrabold text-center text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn"
                            title="Jumlah"
                        >
                        <button
                            type="button"
                            onclick="hapusBarisAlat(this)"
                            class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold text-sm flex items-center justify-center transition cursor-pointer"
                            title="Hapus item"
                        >
                            &times;
                        </button>
                    </div>
                </div>
            </div>

            <div>
                <label for="catatanPaket" class="block text-xs font-extrabold text-slate-800 mb-2">
                    Keterangan / Syarat Paket
                </label>
                <textarea
                    id="catatanPaket"
                    rows="3"
                    placeholder="Contoh: Ukuran sepatu dicatat saat konfirmasi pesanan. Sudah termasuk baterai headlamp..."
                    class="w-full p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/90 text-xs text-slate-600 focus:outline-none focus:bg-white focus:border-rimba-greenBtn transition resize-none"
                ></textarea>
            </div>
        </section>

        <!-- ================= KOLOM KANAN: KUOTA & SIMPAN ================= -->
        <div class="lg:col-span-5 space-y-5">
            <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900">Ketersediaan Paket</h3>

                <div>
                    <label for="kuotaPaket" class="block text-xs font-extrabold text-slate-800 mb-2">
                        Jumlah Paket Siap Sewa <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="kuotaPaket"
                        value="5"
                        min="1"
                        required
                        class="w-full h-11 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-extrabold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn"
                    >
                </div>

                <div class="p-3.5 rounded-xl bg-amber-50/90 border border-amber-200 text-[11px] text-amber-800 leading-relaxed">
                    Saat paket disewa pelanggan, seluruh rincian alat di dalamnya akan otomatis tercatat pada daftar perlengkapan yang harus disiapkan operator.
                </div>

                <div class="pt-2 flex items-center gap-2.5">
                    <a
                        href="{{ route('operator.stok.ketersediaan') }}"
                        class="flex-1 h-10 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-extrabold text-slate-700 flex items-center justify-center transition"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="flex-1 h-10 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-xs transition cursor-pointer"
                    >
                        Simpan Paket
                    </button>
                </div>
            </section>
        </div>

    </form>
@endsection

@push('scripts')
<script>
    function tambahBarisAlat() {
        const container = document.getElementById('daftarIsiContainer');
        const row = document.createElement('div');
        row.className = 'item-row flex items-center gap-2.5';
        row.innerHTML = `
            <select class="flex-1 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn">
                <option value="Sepatu Gunung / Trekking Shoes">Sepatu Gunung / Trekking Shoes</option>
                <option value="Daypack / Carrier 30L">Daypack / Carrier 30L</option>
                <option value="Trekking Pole" selected>Trekking Pole</option>
                <option value="Headlamp LED">Headlamp LED</option>
                <option value="Kompor Portable + Grill Pan BBQ">Kompor Portable + Grill Pan BBQ</option>
                <option value="Meja & Kursi Lipat Camping">Meja &amp; Kursi Lipat Camping</option>
                <option value="Tenda Dome 4P">Tenda Dome 4P</option>
            </select>
            <input
                type="number"
                value="1"
                min="1"
                class="w-20 h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-extrabold text-center text-slate-800 focus:outline-none focus:bg-white focus:border-rimba-greenBtn"
                title="Jumlah"
            >
            <button
                type="button"
                onclick="hapusBarisAlat(this)"
                class="w-10 h-10 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-extrabold text-sm flex items-center justify-center transition cursor-pointer"
                title="Hapus item"
            >
                &times;
            </button>
        `;
        container.appendChild(row);
    }

    function hapusBarisAlat(btn) {
        const rows = document.querySelectorAll('#daftarIsiContainer .item-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 item alat di dalam paket.');
            return;
        }
        btn.parentElement.remove();
    }

    function simpanPaketBaru() {
        const nama = document.getElementById('namaPaket').value.trim();
        if (!nama) return;

        alert('Paket "' + nama + '" beserta daftar isinya berhasil disimpan!');
        window.location.href = "{{ route('operator.stok.ketersediaan') }}";
    }
</script>
@endpush