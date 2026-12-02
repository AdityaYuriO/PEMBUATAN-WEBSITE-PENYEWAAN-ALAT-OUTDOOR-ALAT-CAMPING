@extends('layouts.operator')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi')
@section('page_subtitle', 'Rekapitulasi seluruh transaksi penyewaan alat dan pendapatan langsung rental')
@section('search_placeholder', 'Cari kode / penyewa...')
@section('search_handler', 'filterHistory()')

@section('content')
    <!-- Header Section + Tombol Ekspor Data -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Arsip Transaksi Selesai</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total 1.240 transaksi berhasil diselesaikan.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <div class="relative">
                <select
                    aria-label="Rentang Tanggal"
                    class="h-10 pl-3.5 pr-8 rounded-xl bg-white border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs focus:outline-none focus:border-rimba-greenBtn appearance-none cursor-pointer"
                >
                    <option selected>1 Nov – 23 Nov 2026</option>
                    <option>1 Okt – 31 Okt 2026</option>
                    <option>1 Sep – 30 Sep 2026</option>
                </select>
                <svg class="w-3.5 h-3.5 text-slate-400 absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <button
                type="button"
                onclick="window.print()"
                class="h-10 px-4 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-xs transition cursor-pointer"
            >
                Ekspor Data
            </button>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua (1.240)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Selesai', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Selesai (1.210)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Selesai Ber-Denda', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Ber-Denda (30)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="historyTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE &amp; PENYEWA</th>
                        <th class="py-3.5 px-4">TANGGAL SELESAI</th>
                        <th class="py-3.5 px-4">TOTAL PEMBAYARAN</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarRiwayat = [
                            [
                                'kode' => 'RR-2026-067',
                                'penyewa' => 'Rian Utama (+62 812-7788-990)',
                                'tanggal' => '17 Nov 2026 (16:00)',
                                'total' => 'Rp 250.000',
                                'denda_note' => null,
                                'status' => 'Selesai',
                            ],
                            [
                                'kode' => 'RR-2026-065',
                                'penyewa' => 'Sarah Puspita (+62 813-2211-445)',
                                'tanggal' => '17 Nov 2026 (14:30)',
                                'total' => 'Rp 420.000',
                                'denda_note' => '(+Denda)',
                                'status' => 'Selesai Ber-Denda',
                            ],
                            [
                                'kode' => 'RR-2026-064',
                                'penyewa' => 'Dimas Anggara (+62 856-9988-112)',
                                'tanggal' => '16 Nov 2026 (11:15)',
                                'total' => 'Rp 175.000',
                                'denda_note' => null,
                                'status' => 'Selesai',
                            ],
                            [
                                'kode' => 'RR-2026-062',
                                'penyewa' => 'Fajar Nugraha (+62 811-4433-221)',
                                'tanggal' => '15 Nov 2026 (17:20)',
                                'total' => 'Rp 310.000',
                                'denda_note' => null,
                                'status' => 'Selesai',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarRiwayat as $item)
                        <tr class="hist-row hover:bg-slate-50/70 transition" data-status="{{ $item['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-rimba-greenText">{{ $item['kode'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $item['penyewa'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium whitespace-nowrap">
                                {{ $item['tanggal'] }}
                            </td>
                            <td class="py-4 px-4 font-extrabold whitespace-nowrap {{ $item['denda_note'] ? 'text-rimba-greenText' : 'text-slate-900' }}">
                                {{ $item['total'] }}
                                @if ($item['denda_note'])
                                    <span class="text-amber-600 font-bold">{{ $item['denda_note'] }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-4">
                                @if ($item['status'] === 'Selesai Ber-Denda')
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Selesai Ber-Denda
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <a
                                    href="{{ route('operator.detail.transaksi', $item['kode']) }}"
                                    class="inline-block min-w-[104px] px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition"
                                >
                                    Nota / Detail
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel + Pagination -->
        <div class="mt-8 pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-[11px] text-slate-400">
                Menampilkan 1-4 dari total 1.240 transaksi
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

        filterHistory();
    }

    function filterHistory() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#historyTable .hist-row');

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