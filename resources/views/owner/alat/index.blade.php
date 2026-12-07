@extends('layouts.owner')

@section('title', 'Kelola Alat & Inventaris')
@section('header-title', 'Kelola Alat & Inventaris')

@section('content')

    <!-- Notifikasi Sukses Setelah Tambah / Ubah / Hapus -->
    @if(session('success'))
        <div class="px-5 py-3.5 rounded-2xl bg-rimba-soft border border-rimba-primary/30 text-rimba-primary text-xs font-extrabold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-rimba-primary/70 hover:text-rimba-primary cursor-pointer">✕</button>
        </div>
    @endif

    <!-- Judul Section -->
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Inventaris Alat Outdoor</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola ketersediaan stok, harga sewa harian, dan status kondisi alat.</p>
    </div>

    <!-- Baris Pencarian, Filter Kategori & Tombol Tambah Alat -->
    <div class="flex flex-wrap items-center gap-3">
        <!-- Input Search -->
        <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                </svg>
            </span>
            <input type="text" id="searchAlat" onkeyup="filterAlat()" placeholder="Cari alat atau kategori..."
                   class="w-full h-10 pl-10 pr-4 rounded-xl bg-white border border-slate-200/90 text-xs font-medium text-slate-700 placeholder-slate-400 shadow-2xs focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
        </div>

        <!-- Dropdown Filter Kategori -->
        <div class="relative">
            <select id="filterKategori" onchange="filterAlat()"
                    class="h-10 px-4 pr-8 rounded-xl bg-white border border-slate-200/90 text-xs font-bold text-slate-600 shadow-2xs focus:outline-none focus:ring-2 focus:ring-rimba-primary transition cursor-pointer appearance-none">
                <option value="all">Filter Kategori</option>
                <option value="Tenda & Camping">Tenda & Camping</option>
                <option value="Perlengkapan Tidur">Perlengkapan Tidur</option>
                <option value="Masak & Outdoor">Masak & Outdoor</option>
                <option value="Tas & Carrier">Tas & Carrier</option>
                <option value="Aksesoris & Penerangan">Aksesoris & Penerangan</option>
            </select>
            <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400 text-[10px]">▼</span>
        </div>

        <!-- Tombol + Tambah Alat (Langsung ke Halaman Form Tambah Alat) -->
        <a href="{{ route('owner.alat.tambah') }}"
           class="h-10 px-5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-1.5">
            <span>+</span>
            <span>Tambah Alat</span>
        </a>
    </div>

    <!-- Tabel Daftar Inventaris Alat -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between min-h-[480px]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/40">
                        <th class="py-4 px-6">NAMA ALAT & SPESIFIKASI</th>
                        <th class="py-4 px-4">KATEGORI</th>
                        <th class="py-4 px-4">STOK UNIT</th>
                        <th class="py-4 px-4">HARGA / HARI</th>
                        <th class="py-4 px-4">STATUS KONDISI</th>
                        <th class="py-4 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody id="tabelAlatBody" class="divide-y divide-slate-100">

                    @forelse($alats as $alat)
                        <tr class="baris-alat hover:bg-slate-50/70 transition" data-nama="{{ strtolower($alat->nama_alat . ' ' . $alat->deskripsi) }}" data-kategori="{{ $alat->kategori }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3.5">
                                    @if($alat->foto)
                                        <img src="{{ asset('storage/' . $alat->foto) }}" alt="{{ $alat->nama_alat }}" class="w-10 h-10 rounded-xl object-cover shrink-0 border border-slate-200/70">
                                    @else
                                        <div class="w-10 h-10 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                <path d="M10 3L2 16h16L10 3z" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-extrabold text-slate-900 text-xs">{{ $alat->nama_alat }}</p>
                                        <p class="text-[11px] text-slate-400 font-medium mt-0.5 line-clamp-1">{{ $alat->deskripsi ?? $alat->kode_alat }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-600">{{ $alat->kategori }}</td>
                            <td class="py-4 px-4 font-extrabold text-slate-900">{{ $alat->stok_tersedia }} / {{ $alat->stok_total }} Unit</td>
                            <td class="py-4 px-4 font-extrabold text-slate-900">Rp {{ number_format($alat->harga_sewa, 0, ',', '.') }}</td>
                            <td class="py-4 px-4">
                                @if($alat->status_kondisi === 'Dalam Servis')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Dalam Servis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $alat->status_kondisi }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('owner.alat.detail', $alat->id) }}" class="px-3 py-1.5 rounded-lg bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-extrabold transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('owner.alat.ubah', $alat->id) }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold transition">
                                        Ubah
                                    </a>
                                    <button type="button"
                                            onclick="bukaModalHapusDariTabel('{{ route('owner.alat.destroy', $alat->id) }}', '{{ addslashes($alat->nama_alat) }}')"
                                            class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rimba-coral text-[11px] font-extrabold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-slate-400">
                                <p class="font-extrabold text-sm text-slate-600">Belum ada inventaris alat terdaftar</p>
                                <p class="text-xs mt-1">Klik tombol <strong>+ Tambah Alat</strong> di atas untuk menambahkan perlengkapan pertama.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- Footer Tabel -->
        <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs">
            <p class="text-slate-400 font-medium">Menampilkan total {{ $alats->count() }} alat terdaftar</p>
        </div>
    </section>

    <!-- ================= MODAL POP-UP HAPUS ALAT DARI TABEL ================= -->
    <div id="modalHapusTabel" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-coral w-full"></div>

            <button type="button" onclick="tutupModalHapusDariTabel()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <div class="px-8 pt-10 pb-8 text-center">
                <div class="w-16 h-16 rounded-full bg-rose-50/80 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rose-100/80 text-rimba-coral flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Hapus Alat dari Inventaris?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Data <strong id="namaAlatHapus" class="text-slate-800"></strong> akan dihapus secara permanen dari daftar sewa:
                </p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalHapusDariTabel()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#EAE6D3] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form id="formHapusAlatTabel" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            Ya, Hapus Alat
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function filterAlat() {
        const keyword = document.getElementById('searchAlat').value.toLowerCase();
        const kategori = document.getElementById('filterKategori').value;
        const rows = document.querySelectorAll('.baris-alat');

        rows.forEach(row => {
            const nama = row.dataset.nama;
            const kat = row.dataset.kategori;
            const cocokKeyword = nama.includes(keyword) || kat.toLowerCase().includes(keyword);
            const cocokKategori = kategori === 'all' || kat === kategori;

            row.style.display = (cocokKeyword && cocokKategori) ? '' : 'none';
        });
    }

    const modalHapusTabel = document.getElementById('modalHapusTabel');

    function bukaModalHapusDariTabel(actionUrl, namaAlat) {
        document.getElementById('formHapusAlatTabel').action = actionUrl;
        document.getElementById('namaAlatHapus').textContent = namaAlat;
        modalHapusTabel.classList.remove('hidden');
        modalHapusTabel.classList.add('flex');
    }

    function tutupModalHapusDariTabel() {
        modalHapusTabel.classList.add('hidden');
        modalHapusTabel.classList.remove('flex');
    }

    modalHapusTabel.addEventListener('click', function(e) {
        if (e.target === modalHapusTabel) tutupModalHapusDariTabel();
    });
</script>
@endpush