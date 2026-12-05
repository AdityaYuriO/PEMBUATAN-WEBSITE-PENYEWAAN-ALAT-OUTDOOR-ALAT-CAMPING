@extends('layouts.operator')

@section('title', 'Stok & Ketersediaan Alat')
@section('page_title', 'Stok & Ketersediaan Alat')
@section('page_subtitle', 'Status ketersediaan fisik peralatan & paket bundling secara real-time di gudang')
@section('search_placeholder', 'Cari nama alat / paket...')
@section('search_handler', 'filterStok()')

@section('content')
    <!-- Header Section + Tombol Tambah Paket & Tambah Unit -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Ringkasan Inventaris Gudang</h2>
            <p class="text-xs text-slate-500 mt-0.5">Status ketersediaan fisik peralatan satuan dan paket bundling di gudang rental.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a
                href="{{ route('operator.tambah.paket') }}"
                class="px-4 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-xs transition"
            >
                + Tambah Paket Bundling
            </a>

            <a
                href="{{ route('operator.tambah.unit') }}"
                class="px-5 py-2.5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-xs transition"
            >
                + Tambah Unit Alat
            </a>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStokFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua Item (6)
        </button>
        <button
            type="button"
            onclick="setStokFilter('Satuan', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Alat Satuan (4)
        </button>
        <button
            type="button"
            onclick="setStokFilter('Paket', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Paket Bundling (2)
        </button>
        <button
            type="button"
            onclick="setStokFilter('Stok Menipis', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Stok Menipis (2)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="stokTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA ALAT / PAKET</th>
                        <th class="py-3.5 px-4">KATEGORI</th>
                        <th class="py-3.5 px-4">TOTAL UNIT</th>
                        <th class="py-3.5 px-4">SIAP SEWA</th>
                        <th class="py-3.5 px-4">DISEWA / SERVIS</th>
                        <th class="py-3.5 px-4 rounded-r-xl">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarInventaris = [
                            [
                                'nama' => 'Paket Tektok Cepat (Gunung)',
                                'sub' => 'Isi: Sepatu Gunung, Daypack 30L, Trekking Pole, Headlamp',
                                'kategori' => 'Paket',
                                'total' => '8 Paket',
                                'siap' => '6 Paket',
                                'info' => '2 Disewa • 0 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Paket Barbeque & Grill Outdoor',
                                'sub' => 'Isi: Kompor Portable, Grill Pan, Capit, Gas Kaleng 2x, Meja Lipat',
                                'kategori' => 'Paket',
                                'total' => '6 Paket',
                                'siap' => '5 Paket',
                                'info' => '1 Disewa • 0 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Tenda Dome 4P Double Layer',
                                'sub' => 'SKU: INV-TND-001',
                                'kategori' => 'Satuan',
                                'total' => '15 Unit',
                                'siap' => '11 Unit',
                                'info' => '3 Disewa • 1 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Carrier Gunung 60L Waterproof',
                                'sub' => 'SKU: INV-CRR-002',
                                'kategori' => 'Satuan',
                                'total' => '10 Unit',
                                'siap' => '2 Unit',
                                'info' => '7 Disewa • 1 Servis',
                                'status' => 'Stok Menipis',
                            ],
                            [
                                'nama' => 'Sleeping Bag Polar Bulu Angsa',
                                'sub' => 'SKU: INV-SLB-003',
                                'kategori' => 'Satuan',
                                'total' => '20 Unit',
                                'siap' => '14 Unit',
                                'info' => '5 Disewa • 1 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Kompor Portable Gas Mini',
                                'sub' => 'SKU: INV-KMP-004',
                                'kategori' => 'Satuan',
                                'total' => '12 Unit',
                                'siap' => '1 Unit',
                                'info' => '11 Disewa • 0 Servis',
                                'status' => 'Stok Menipis',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarInventaris as $item)
                        <tr class="stok-row hover:bg-slate-50/70 transition" data-kategori="{{ $item['kategori'] }}" data-status="{{ $item['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $item['nama'] }}</p>
                                <p class="text-[11px] {{ $item['kategori'] === 'Paket' ? 'text-rimba-greenText font-semibold' : 'text-slate-400' }} mt-0.5">
                                    {{ $item['sub'] }}
                                </p>
                            </td>
                            <td class="py-4 px-4">
                                @if ($item['kategori'] === 'Paket')
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-amber-100/90 text-amber-800 text-[10px] font-extrabold">
                                        Paket Bundling
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 text-[10px] font-bold">
                                        Satuan
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-700">{{ $item['total'] }}</td>
                            <td class="py-4 px-4 font-extrabold {{ $item['status'] === 'Stok Menipis' ? 'text-amber-600' : 'text-rimba-greenText' }}">
                                {{ $item['siap'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">{{ $item['info'] }}</td>
                            <td class="py-4 px-4">
                                @if ($item['status'] === 'Stok Menipis')
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Stok Menipis
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                        Aman
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-2">
            <p class="text-[11px] text-slate-400">Menampilkan inventaris satuan dan paket bundling RimbaRent</p>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    let activeFilter = 'all';

    function setStokFilter(filter, btnElement) {
        activeFilter = filter;

        document.querySelectorAll('#filterTabs .tab-btn').forEach(btn => {
            btn.className = 'tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer';
        });
        btnElement.className = 'tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer';

        filterStok();
    }

    function filterStok() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#stokTable .stok-row');

        rows.forEach(row => {
            const kategori = row.getAttribute('data-kategori');
            const status = row.getAttribute('data-status');
            const text = row.textContent.toLowerCase();

            let matchFilter = false;
            if (activeFilter === 'all') matchFilter = true;
            else if (activeFilter === 'Satuan' || activeFilter === 'Paket') matchFilter = (kategori === activeFilter);
            else if (activeFilter === 'Stok Menipis') matchFilter = (status === 'Stok Menipis');

            const matchKeyword = text.includes(keyword);
            row.style.display = (matchFilter && matchKeyword) ? '' : 'none';
        });
    }
</script>
@endpush