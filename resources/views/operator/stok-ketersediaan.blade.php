@extends('layouts.operator')

@section('title', 'Stok & Ketersediaan Alat')
@section('page_title', 'Stok & Ketersediaan Alat')
@section('page_subtitle', 'Pantau jumlah unit siap sewa, unit sedang keluar, dan alat dalam servis')
@section('search_placeholder', 'Cari nama alat...')
@section('search_handler', 'filterInventory()')

@section('content')
    <!-- Header Section + Tombol Tambah Unit Alat -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Ringkasan Inventaris Gudang</h2>
            <p class="text-xs text-slate-500 mt-0.5">Status ketersediaan fisik peralatan secara real-time di gudang rental.</p>
        </div>

        <a
            href="{{ route('operator.tambah.unit') }}"
            class="self-start sm:self-auto px-5 py-2.5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-xs transition"
        >
            + Tambah Unit Alat
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua Alat (42)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Aman', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Tersedia Siap Sewa (27)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Stok Menipis', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Stok Menipis (4)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="inventoryTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA ALAT</th>
                        <th class="py-3.5 px-4">TOTAL UNIT</th>
                        <th class="py-3.5 px-4">SIAP SEWA</th>
                        <th class="py-3.5 px-4">DISEWA / SERVIS</th>
                        <th class="py-3.5 px-4 rounded-r-xl">STATUS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarAlat = [
                            [
                                'nama' => 'Tenda Dome 4P Double Layer',
                                'sku' => 'SKU: INV-TND-001',
                                'total' => '15 Unit',
                                'siap' => '11 Unit',
                                'disewa_servis' => '3 Disewa • 1 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Carrier Gunung 60L Waterproof',
                                'sku' => 'SKU: INV-CRR-002',
                                'total' => '10 Unit',
                                'siap' => '2 Unit',
                                'disewa_servis' => '7 Disewa • 1 Servis',
                                'status' => 'Stok Menipis',
                            ],
                            [
                                'nama' => 'Sleeping Bag Polar Bulu Angsa',
                                'sku' => 'SKU: INV-SLB-003',
                                'total' => '20 Unit',
                                'siap' => '14 Unit',
                                'disewa_servis' => '5 Disewa • 1 Servis',
                                'status' => 'Aman',
                            ],
                            [
                                'nama' => 'Kompor Portable Gas Mini',
                                'sku' => 'SKU: INV-KMP-004',
                                'total' => '12 Unit',
                                'siap' => '1 Unit',
                                'disewa_servis' => '11 Disewa • 0 Servis',
                                'status' => 'Stok Menipis',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarAlat as $alat)
                        <tr class="inv-row hover:bg-slate-50/70 transition" data-status="{{ $alat['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $alat['nama'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $alat['sku'] }}</p>
                            </td>
                            <td class="py-4 px-4 font-bold text-slate-700 whitespace-nowrap">
                                {{ $alat['total'] }}
                            </td>
                            <td class="py-4 px-4 font-extrabold whitespace-nowrap {{ $alat['status'] === 'Stok Menipis' ? 'text-amber-600' : 'text-emerald-700' }}">
                                {{ $alat['siap'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-500 font-medium whitespace-nowrap">
                                {{ $alat['disewa_servis'] }}
                            </td>
                            <td class="py-4 px-4">
                                @if ($alat['status'] === 'Aman')
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                        Aman
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Stok Menipis
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel + Pagination -->
        <div class="mt-8 pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-[11px] text-slate-400">
                Menampilkan 1-4 dari total 42 jenis alat terdaftar
            </p>

            <div class="flex items-center gap-1.5">
                <button type="button" class="w-8 h-8 rounded-lg bg-rimba-greenBtn text-white text-xs font-bold flex items-center justify-center shadow-2xs cursor-pointer">
                    1
                </button>
                <button type="button" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center transition cursor-pointer">
                    2
                </button>
                <button type="button" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center transition cursor-pointer">
                    3
                </button>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    let currentStatus = 'all';

    function setStatusFilter(status, btnElement) {
        currentStatus = status;

        document.querySelectorAll('#filterTabs .tab-btn').forEach(btn => {
            btn.className = 'tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer';
        });
        btnElement.className = 'tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer';

        filterInventory();
    }

    function filterInventory() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#inventoryTable .inv-row');

        rows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowText = row.textContent.toLowerCase();

            const matchStatus = (currentStatus === 'all' || rowStatus === currentStatus);
            const matchKeyword = rowText.includes(keyword);

            row.style.display = (matchStatus && matchKeyword) ? '' : 'none';
        });
    }
</script>
@endpush