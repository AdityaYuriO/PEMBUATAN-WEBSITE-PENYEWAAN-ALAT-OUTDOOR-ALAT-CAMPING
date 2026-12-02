@extends('layouts.operator')

@section('title', 'Dashboard Petugas Operator')
@section('page_title', 'Dashboard Petugas Operator')
@section('page_subtitle', 'Kelola pesanan, penyewaan, dan pengembalian alat')
@section('search_placeholder', 'Cari pesanan...')
@section('search_handler', 'filterOrders()')
@section('sidebar_footer_divider', true)
@section('sidebar_version', true)

@section('content')
    <!-- Greeting + Tanggal -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Selamat bertugas!</h2>
            <p class="text-xs text-slate-500 mt-0.5">Berikut ringkasan pekerjaan dan aktivitas rental hari ini.</p>
        </div>

        <div class="self-start sm:self-auto px-4 py-2 rounded-xl bg-white border border-slate-200/80 text-xs font-semibold text-slate-600 shadow-2xs">
            Rabu, 18 November 2026
        </div>
    </div>

    <!-- 4 Kartu Statistik -->
    <div class="p-1.5 rounded-2xl border-2 border-dashed border-blue-500/80">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3.5">
            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">PESANAN BARU</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">8</p>
                <p class="text-xs font-bold text-amber-500 mt-2.5">Perlu dikonfirmasi</p>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">SEDANG DISEWA</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">12</p>
                <p class="text-xs font-bold text-emerald-700 mt-2.5">Penyewaan berlangsung</p>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                <p class="text-[11px] font-bold tracking-wider text-slate-400 uppercase">PENGEMBALIAN HARI INI</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">5</p>
                <p class="text-xs font-bold text-amber-500 mt-2.5">Jadwal kembali hari ini</p>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-2xs">
                <p class="text-[11px] font-bold tracking-wider text-transparent uppercase select-none">&nbsp;</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2 leading-none">3</p>
                <p class="text-xs font-bold text-amber-500 mt-2.5">Pemeriksaan kondisi alat</p>
            </div>
        </div>
    </div>

    <!-- Baris Aksi Cepat -->
    <div class="flex flex-col lg:flex-row lg:items-center gap-4 pt-0.5">
        <div class="shrink-0">
            <h3 class="text-sm font-extrabold text-slate-900 leading-tight">Aksi Cepat</h3>
            <p class="text-[11px] text-slate-500 mt-0.5 max-w-[210px] leading-snug">
                Akses pekerjaan operasional yang paling sering dilakukan
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('operator.pesanan.masuk') }}" class="px-5 py-2.5 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-bold shadow-xs transition">
                Proses Pesanan
            </a>
            <a href="{{ route('operator.penyewaan.aktif') }}" class="px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-xs transition">
                Check-out Alat
            </a>
            <a href="{{ route('operator.pengembalian') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold shadow-2xs transition">
                Proses Pengembalian
            </a>
            <a href="{{ route('operator.servis.kondisi') }}" class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold shadow-2xs transition">
                Periksa Kondisi Alat
            </a>
        </div>
    </div>

    <!-- Grid Bawah 2 Kolom -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
        <!-- Pesanan Perlu Diproses -->
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-2 mb-5">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Pesanan Perlu Diproses</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Daftar pesanan terbaru yang menunggu tindakan operator</p>
                    </div>
                    <a href="{{ route('operator.pesanan.masuk') }}" class="text-xs font-bold text-rimba-greenText hover:underline shrink-0">
                        Lihat semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="ordersTable">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                <th class="pb-3 pr-3">KODE / PELANGGAN</th>
                                <th class="pb-3 px-3">TANGGAL SEWA</th>
                                <th class="pb-3 px-3">STATUS</th>
                                <th class="pb-3 pl-3 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @php
                                $pesananList = [
                                    ['kode' => 'RR-2026-081', 'pelanggan' => 'Andi Pratama', 'tanggal' => '18 Nov 2026', 'status' => 'Menunggu', 'aksi' => 'Periksa'],
                                    ['kode' => 'RR-2026-080', 'pelanggan' => 'Siti Rahma', 'tanggal' => '18 Nov 2026', 'status' => 'Menunggu', 'aksi' => 'Periksa'],
                                    ['kode' => 'RR-2026-079', 'pelanggan' => 'Budi Santoso', 'tanggal' => '19 Nov 2026', 'status' => 'Dikonfirmasi', 'aksi' => 'Detail'],
                                    ['kode' => 'RR-2026-078', 'pelanggan' => 'Dewi Lestari', 'tanggal' => '19 Nov 2026', 'status' => 'Menunggu', 'aksi' => 'Periksa'],
                                ];
                            @endphp

                            @foreach ($pesananList as $item)
                                <tr class="order-row hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 pr-3">
                                        <p class="font-extrabold text-rimba-greenText">{{ $item['kode'] }}</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $item['pelanggan'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 text-slate-600 font-medium whitespace-nowrap">{{ $item['tanggal'] }}</td>
                                    <td class="py-3.5 px-3">
                                        @if ($item['status'] === 'Menunggu')
                                            <span class="inline-block px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-700 text-[11px] font-bold">
                                                {{ $item['status'] }}
                                            </span>
                                        @else
                                            <span class="inline-block px-2.5 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                                {{ $item['status'] }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 pl-3 text-right">
                                        <a href="{{ $item['aksi'] === 'Detail' ? route('operator.jadwal.lengkap') : route('operator.pesanan.masuk') }}" class="font-extrabold text-rimba-greenText hover:underline">
                                            {{ $item['aksi'] }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <p class="mt-5 text-[11px] text-slate-400">
                Menampilkan 4 dari 8 pesanan baru
            </p>
        </section>

        <!-- Jadwal Hari Ini -->
        <section class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <div class="mb-5">
                    <h3 class="text-base font-extrabold text-slate-900">Jadwal Hari Ini</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Agenda pengambilan dan pengembalian alat</p>
                </div>

                <div class="space-y-0">
                    <div class="relative pl-6 pb-5 border-l-2 border-emerald-700 ml-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-800 absolute -left-[6px] top-1"></span>
                        <p class="text-xs font-extrabold text-slate-900 leading-none">
                            09:00 <span class="text-slate-400 font-normal">•</span> Pengambilan alat
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Andi Pratama • 2 item</p>
                        <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-emerald-100/90 text-emerald-700 text-[10px] font-bold">
                            Selesai
                        </span>
                    </div>

                    <div class="relative pl-6 pb-5 border-l-2 border-slate-200 ml-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 absolute -left-[6px] top-1"></span>
                        <p class="text-xs font-extrabold text-slate-900 leading-none">
                            13:00 <span class="text-slate-400 font-normal">•</span> Pengembalian
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Siti Rahma • 3 item</p>
                        <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-amber-100/90 text-amber-700 text-[10px] font-bold">
                            Menunggu
                        </span>
                    </div>

                    <div class="relative pl-6 pb-5 border-l-2 border-slate-200 ml-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 absolute -left-[6px] top-1"></span>
                        <p class="text-xs font-extrabold text-slate-900 leading-none">
                            15:30 <span class="text-slate-400 font-normal">•</span> Pengambilan alat
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Budi Santoso • 1 item</p>
                        <span class="inline-block mt-2 px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                            Terjadwal
                        </span>
                    </div>

                    <div class="relative pl-6 ml-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-800 absolute -left-[6px] top-1"></span>
                        <p class="text-xs font-extrabold text-slate-900 leading-none">
                            16:00 <span class="text-slate-400 font-normal">•</span> Pemeriksaan alat
                        </p>
                        <p class="text-[11px] text-slate-500 mt-1">Area gudang • 3 unit</p>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('operator.jadwal.lengkap') }}" class="text-xs font-extrabold text-rimba-greenText hover:underline">
                    Lihat jadwal lengkap
                </a>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script>
    function filterOrders() {
        const input = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#ordersTable .order-row');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }
</script>
@endpush