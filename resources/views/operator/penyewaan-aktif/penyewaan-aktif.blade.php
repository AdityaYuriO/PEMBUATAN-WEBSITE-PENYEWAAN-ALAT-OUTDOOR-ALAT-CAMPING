@extends('layouts.operator')

@section('title', 'Manajemen Penyewaan Aktif')
@section('page_title', 'Manajemen Penyewaan Aktif')
@section('page_subtitle', 'Pantau alat yang sedang disewa dan masa peminjaman pelanggan')
@section('search_placeholder', 'Cari penyewa...')
@section('search_handler', 'filterRentals()')

@section('content')
    <!-- Header Section -->
    <div>
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Daftar Penyewaan Sedang Berjalan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Total 12 transaksi aktif yang peralatan fisiknya masih berada di tangan pelanggan.</p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua (12)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Berjalan', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Masa Sewa Normal (9)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Hampir Jatuh Tempo', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Jatuh Tempo Hari Ini (3)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="rentalsTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE &amp; PENYEWA</th>
                        <th class="py-3.5 px-4">ALAT DISEWA</th>
                        <th class="py-3.5 px-4">BATAS KEMBALI</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarSewa = [
                            [
                                'kode' => 'RR-2026-075',
                                'penyewa' => 'Rizky Ramadhan',
                                'alat' => '2x Tenda Dome 4P, 1x Carrier 60L',
                                'batas_kembali' => '18 Nov 2026 • 17:00 WIB',
                                'is_urgent' => true,
                                'status' => 'Hampir Jatuh Tempo',
                                'aksi' => 'Proses Kembali',
                                'url' => route('operator.pengembalian'),
                            ],
                            [
                                'kode' => 'RR-2026-074',
                                'penyewa' => 'Nadia Putri',
                                'alat' => '1x Tenda Kapasitas 6P Family',
                                'batas_kembali' => '18 Nov 2026 • 19:00 WIB',
                                'is_urgent' => true,
                                'status' => 'Hampir Jatuh Tempo',
                                'aksi' => 'Proses Kembali',
                                'url' => route('operator.pengembalian'),
                            ],
                            [
                                'kode' => 'RR-2026-072',
                                'penyewa' => 'Nicholas Saputra',
                                'alat' => '1x Set Alat Masak Outdoor, 2x Headlamp',
                                'batas_kembali' => '21 Nov 2026 • 10:00 WIB',
                                'is_urgent' => false,
                                'status' => 'Berjalan',
                                'aksi' => 'Detail',
                                'url' => route('operator.detail.penyewaan', 'RR-2026-072'),
                            ],
                            [
                                'kode' => 'RR-2026-071',
                                'penyewa' => 'Aulia Rahman',
                                'alat' => '2x Sleeping Bag Polar, 2x Matras Foil',
                                'batas_kembali' => '22 Nov 2026 • 15:00 WIB',
                                'is_urgent' => false,
                                'status' => 'Berjalan',
                                'aksi' => 'Detail',
                                'url' => route('operator.detail.penyewaan', 'RR-2026-071'),
                            ],
                        ];
                    @endphp

                    @foreach ($daftarSewa as $sewa)
                        <tr class="rental-row hover:bg-slate-50/70 transition" data-status="{{ $sewa['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-rimba-greenText">{{ $sewa['kode'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $sewa['penyewa'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium">
                                {{ $sewa['alat'] }}
                            </td>
                            <td class="py-4 px-4 font-bold whitespace-nowrap {{ $sewa['is_urgent'] ? 'text-rose-500' : 'text-slate-600' }}">
                                {{ $sewa['batas_kembali'] }}
                            </td>
                            <td class="py-4 px-4">
                                @if ($sewa['status'] === 'Hampir Jatuh Tempo')
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Hampir Jatuh Tempo
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                        Berjalan
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($sewa['aksi'] === 'Proses Kembali')
                                    <a
                                        href="{{ $sewa['url'] }}"
                                        class="inline-block min-w-[104px] px-4 py-1.5 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-bold shadow-2xs transition"
                                    >
                                        Proses Kembali
                                    </a>
                                @else
                                    <a
                                        href="{{ $sewa['url'] }}"
                                        class="inline-block min-w-[104px] px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition"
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
                Menampilkan 1-4 dari total 12 penyewaan aktif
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

        filterRentals();
    }

    function filterRentals() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#rentalsTable .rental-row');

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