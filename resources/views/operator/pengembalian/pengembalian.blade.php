@extends('layouts.operator')

@section('title', 'Pengembalian & Pengecekan Alat')
@section('page_title', 'Pengembalian & Pengecekan Alat')
@section('page_subtitle', 'Proses pengembalian unit, pemeriksaan fisik, dan perhitungan denda')
@section('search_placeholder', 'Cari kode kembali...')
@section('search_handler', 'filterReturns()')

@section('content')
    <!-- Header Section -->
    <div>
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Antrean Pengembalian Hari Ini</h2>
        <p class="text-xs text-slate-500 mt-0.5">Periksa kelengkapan dan kondisi setiap unit sebelum menyetujui status kembali.</p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Jadwal Kembali Hari Ini (5)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Terlambat', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Terlambat (1)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Selesai', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Selesai Dicek (3)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="returnsTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE &amp; PENYEWA</th>
                        <th class="py-3.5 px-4">ALAT KEMBALI</th>
                        <th class="py-3.5 px-4">JADWAL &amp; DENDA</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarPengembalian = [
                            [
                                'kode' => 'RR-2026-075',
                                'penyewa' => 'Rizky Ramadhan',
                                'alat' => '2x Tenda Dome 4P, 1x Carrier 60L',
                                'jadwal' => '18 Nov 2026 (17:00 WIB)',
                                'denda' => 'Tidak ada denda',
                                'is_late' => false,
                                'status' => 'Menunggu Cek Fisik',
                                'aksi' => 'Cek & Terima',
                            ],
                            [
                                'kode' => 'RR-2026-069',
                                'penyewa' => 'Bagas Pratama',
                                'alat' => '1x Kompor Portable, 2x Nesting',
                                'jadwal' => '17 Nov 2026 (Terlambat 1 Hari)',
                                'denda' => 'Estimasi Denda: Rp 35.000',
                                'is_late' => true,
                                'status' => 'Terlambat',
                                'aksi' => 'Proses Denda',
                            ],
                            [
                                'kode' => 'RR-2026-071',
                                'penyewa' => 'Rina Melati',
                                'alat' => '4x Sleeping Bag Polar, 2x Matras Angin',
                                'jadwal' => '18 Nov 2026 (10:00 WIB)',
                                'denda' => 'Denda Cuci: Rp 25.000 (Lunas)',
                                'is_late' => false,
                                'status' => 'Selesai',
                                'aksi' => 'Detail',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarPengembalian as $item)
                        <tr class="return-row hover:bg-slate-50/70 transition" data-status="{{ $item['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-rimba-greenText">{{ $item['kode'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $item['penyewa'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium">
                                {{ $item['alat'] }}
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <p class="{{ $item['is_late'] ? 'font-bold text-rose-500' : 'font-medium text-slate-700' }}">
                                    {{ $item['jadwal'] }}
                                </p>
                                <p class="text-[11px] mt-0.5 {{ $item['is_late'] ? 'font-bold text-amber-600' : 'text-slate-400' }}">
                                    {{ $item['denda'] }}
                                </p>
                            </td>
                            <td class="py-4 px-4">
                                @if ($item['status'] === 'Menunggu Cek Fisik')
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Menunggu Cek Fisik
                                    </span>
                                @elseif ($item['status'] === 'Terlambat')
                                    <span class="inline-block px-3 py-1 rounded-full bg-rose-100/90 text-rose-600 text-[11px] font-bold">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($item['aksi'] === 'Cek & Terima')
                                    <a
                                        href="{{ route('operator.detail.pengembalian', $item['kode']) }}"
                                        class="inline-block min-w-[106px] px-4 py-1.5 rounded-lg bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-[11px] font-bold shadow-2xs transition"
                                    >
                                        Cek &amp; Terima
                                    </a>
                                @elseif ($item['aksi'] === 'Proses Denda')
                                    <a
                                        href="{{ route('operator.detail.pengembalian', $item['kode']) }}"
                                        class="inline-block min-w-[106px] px-4 py-1.5 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-bold shadow-2xs transition"
                                    >
                                        Proses Denda
                                    </a>
                                @else
                                    <a
                                        href="{{ route('operator.detail.pengembalian', $item['kode']) }}"
                                        class="inline-block min-w-[106px] px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition"
                                    >
                                        Detail
                                    </a>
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
                Menampilkan 1-3 dari total 5 pengembalian hari ini
            </p>

            <div class="flex items-center gap-1.5">
                <button type="button" class="w-8 h-8 rounded-lg bg-rimba-greenBtn text-white text-xs font-bold flex items-center justify-center shadow-2xs cursor-pointer">
                    1
                </button>
                <button type="button" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center transition cursor-pointer">
                    2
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

        filterReturns();
    }

    function filterReturns() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#returnsTable .return-row');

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