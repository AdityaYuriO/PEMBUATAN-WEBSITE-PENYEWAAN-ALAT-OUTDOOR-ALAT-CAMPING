@extends('layouts.operator')

@section('title', 'Pesanan Masuk')
@section('page_title', 'Pesanan Masuk')
@section('page_subtitle', 'Verifikasi pembayaran dan konfirmasi pesanan baru pelanggan')
@section('search_placeholder', 'Cari kode / nama...')
@section('search_handler', 'filterOrders()')

@section('content')
    <!-- Header Section -->
    <div>
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Antrean Pesanan Baru</h2>
        <p class="text-xs text-slate-500 mt-0.5">Total 8 pesanan menunggu tindakan pengecekan &amp; konfirmasi.</p>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua (8)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Menunggu Konfirmasi', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Menunggu Konfirmasi (6)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Bukti Bayar Valid', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Sudah Bayar (2)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="ordersTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE &amp; PELANGGAN</th>
                        <th class="py-3.5 px-4">DAFTAR ALAT</th>
                        <th class="py-3.5 px-4">TANGGAL SEWA</th>
                        <th class="py-3.5 px-4">TOTAL &amp; STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarPesanan = [
                            [
                                'kode' => 'RR-2026-081',
                                'pelanggan' => 'Andi Pratama (+62 812-3456-789)',
                                'alat' => '2x Tenda Dome 4P, 2x Sleeping Bag',
                                'tanggal' => '18 Nov – 20 Nov 2026 (2 Hari)',
                                'total' => 'Rp 240.000',
                                'status' => 'Menunggu Konfirmasi',
                                'aksi' => 'Konfirmasi',
                            ],
                            [
                                'kode' => 'RR-2026-080',
                                'pelanggan' => 'Siti Rahma (+62 813-9876-543)',
                                'alat' => '1x Carrier 60L, 1x Kompor Portable, 1x Matras',
                                'tanggal' => '18 Nov – 19 Nov 2026 (1 Hari)',
                                'total' => 'Rp 95.000',
                                'status' => 'Menunggu Konfirmasi',
                                'aksi' => 'Konfirmasi',
                            ],
                            [
                                'kode' => 'RR-2026-079',
                                'pelanggan' => 'Budi Santoso (+62 857-1122-334)',
                                'alat' => '1x Tenda Kapasitas 6P Family',
                                'tanggal' => '19 Nov – 22 Nov 2026 (3 Hari)',
                                'total' => 'Rp 300.000',
                                'status' => 'Bukti Bayar Valid',
                                'aksi' => 'Setujui',
                            ],
                            [
                                'kode' => 'RR-2026-078',
                                'pelanggan' => 'Dewi Lestari (+62 811-5566-778)',
                                'alat' => '3x Headlamp, 2x Trekking Pole, 1x Nesting',
                                'tanggal' => '19 Nov – 21 Nov 2026 (2 Hari)',
                                'total' => 'Rp 150.000',
                                'status' => 'Menunggu Konfirmasi',
                                'aksi' => 'Konfirmasi',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarPesanan as $pesanan)
                        <tr class="order-row hover:bg-slate-50/70 transition" data-status="{{ $pesanan['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-rimba-greenText">{{ $pesanan['kode'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $pesanan['pelanggan'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium">
                                {{ $pesanan['alat'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium whitespace-nowrap">
                                {{ $pesanan['tanggal'] }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $pesanan['total'] }}</p>
                                @if ($pesanan['status'] === 'Menunggu Konfirmasi')
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-amber-100/90 text-amber-700 text-[10px] font-bold">
                                        Menunggu Konfirmasi
                                    </span>
                                @else
                                    <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                                        Bukti Bayar Valid
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <a
                                    href="{{ route('operator.konfirmasi.pesanan', $pesanan['kode']) }}"
                                    class="inline-block min-w-[92px] px-4 py-1.5 rounded-lg bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-[11px] font-bold shadow-2xs transition"
                                >
                                    {{ $pesanan['aksi'] }}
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
                Menampilkan 1-4 dari total 8 pesanan masuk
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

        filterOrders();
    }

    function filterOrders() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#ordersTable .order-row');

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