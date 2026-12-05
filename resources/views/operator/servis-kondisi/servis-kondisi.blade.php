@extends('layouts.operator')

@section('title', 'Servis & Kondisi Alat')
@section('page_title', 'Servis & Kondisi Alat')
@section('page_subtitle', 'Pengecekan kualitas fisik, perawatan berkala, dan perbaikan unit rusak')
@section('search_placeholder', 'Cari unit servis...')
@section('search_handler', 'filterService()')

@section('content')
    <!-- Header Section + Tombol Catat Servis Baru -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Daftar Pemeriksaan &amp; Perbaikan Alat</h2>
            <p class="text-xs text-slate-500 mt-0.5">3 unit alat sedang dikunci dari katalog untuk proses pengecekan atau perawatan.</p>
        </div>

        <a
            href="{{ route('operator.catat.servis') }}"
            class="self-start sm:self-auto px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-xs transition"
        >
            + Catat Servis Baru
        </a>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setStatusFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua Unit (3)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Menunggu Inspeksi', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Perlu Inspeksi (1)
        </button>
        <button
            type="button"
            onclick="setStatusFilter('Dalam Servis', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Sedang Diperbaiki (2)
        </button>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="serviceTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">UNIT ALAT</th>
                        <th class="py-3.5 px-4">KENDALA / KETERANGAN</th>
                        <th class="py-3.5 px-4">TANGGAL MASUK</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarServis = [
                            [
                                'nama' => 'Tenda Dome 4P (Unit #05)',
                                'sku' => 'SKU: INV-TND-001',
                                'kendala' => 'Resleting pintu utama macet & seal alas lepas',
                                'tanggal' => '17 Nov 2026',
                                'status' => 'Dalam Servis',
                                'aksi' => 'Selesai Servis',
                            ],
                            [
                                'nama' => 'Carrier 60L Eiger (Unit #03)',
                                'sku' => 'SKU: INV-CRR-002',
                                'kendala' => 'Pencucian lumpur berat & pengeringan pasca-sewa',
                                'tanggal' => '18 Nov 2026',
                                'status' => 'Dalam Servis',
                                'aksi' => 'Selesai Servis',
                            ],
                            [
                                'nama' => 'Sleeping Bag Polar (Unit #12)',
                                'sku' => 'SKU: INV-SLB-003',
                                'kendala' => 'Pengecekan kebersihan & kelengkapan kantong kompresi',
                                'tanggal' => '18 Nov 2026',
                                'status' => 'Menunggu Inspeksi',
                                'aksi' => 'Lolos Cek',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarServis as $item)
                        <tr class="srv-row hover:bg-slate-50/70 transition" data-status="{{ $item['status'] }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $item['nama'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $item['sku'] }}</p>
                            </td>
                            <td class="py-4 px-4 text-slate-700 font-medium">
                                {{ $item['kendala'] }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium whitespace-nowrap">
                                {{ $item['tanggal'] }}
                            </td>
                            <td class="py-4 px-4">
                                @if ($item['status'] === 'Dalam Servis')
                                    <span class="inline-block px-3 py-1 rounded-full bg-rose-100/90 text-rose-600 text-[11px] font-bold">
                                        Dalam Servis
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                        Menunggu Inspeksi
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                <button
                                    type="button"
                                    onclick="alert('Status {{ $item['nama'] }} berhasil diperbarui menjadi Siap Sewa!')"
                                    class="min-w-[104px] px-4 py-1.5 rounded-lg bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-[11px] font-bold shadow-2xs transition cursor-pointer"
                                >
                                    {{ $item['aksi'] }}
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel -->
        <div class="mt-8 pt-2">
            <p class="text-[11px] text-slate-400">
                Menampilkan 3 unit dalam antrean pemeriksaan kondisi
            </p>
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

        filterService();
    }

    function filterService() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#serviceTable .srv-row');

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