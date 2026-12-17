@extends('layouts.owner')

@section('title', 'Laporan Keuangan')
@section('header-title', 'Rincian Pendapatan & Pengeluaran')

@section('content')

    <!-- Baris Periode Laporan & Tombol Ekspor -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <p class="text-xs font-semibold text-slate-500">
            Periode Laporan: <span class="font-extrabold text-rimba-primary">November 2026</span>
        </p>

        <div class="flex items-center gap-3">
            <!-- Tombol Ekspor Excel -->
            <button type="button" onclick="alert('Mengekspor Laporan Keuangan periode November 2026 ke format Excel (.xlsx)...')"
                    class="h-10 px-4 rounded-xl bg-white border border-rimba-primary/40 hover:bg-rimba-soft text-rimba-primary text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-2">
                <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v11.25m0 0l4.5-4.5m-4.5 4.5l-4.5-4.5M4.5 19.5h15" />
                </svg>
                <span>Ekspor Excel</span>
            </button>

            <!-- Tombol Ekspor PDF -->
            <button type="button" onclick="alert('Mengekspor Laporan Keuangan periode November 2026 ke format PDF...')"
                    class="h-10 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-2">
                <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v11.25m0 0l4.5-4.5m-4.5 4.5l-4.5-4.5M4.5 19.5h15" />
                </svg>
                <span>Ekspor PDF</span>
            </button>
        </div>
    </div>

    <!-- 3 Kartu Ringkasan Keuangan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        
        <!-- Card 1: Total Pendapatan Bulanan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENDAPATAN BULANAN</p>
                <p class="text-xl sm:text-2xl font-extrabold text-rimba-primary mt-1">Rp 18.400.000</p>
            </div>
        </div>

        <!-- Card 2: Total Pengeluaran Bulanan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.286-4.286a11.948 11.948 0 014.306 6.43l.776 2.898m0 0l3.182-5.511m-3.182 5.51l-5.511-3.181" />
                </svg>
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENGELUARAN BULANAN</p>
                <p class="text-xl sm:text-2xl font-extrabold text-rose-600 mt-1">Rp 2.150.000</p>
            </div>
        </div>

        <!-- Card 3: Laba Bersih (Net Profit) -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs flex items-center gap-4">
            <div class="w-11 h-11 rounded-full bg-rimba-primary text-white flex items-center justify-center shrink-0">
            </div>
            <div>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">LABA BERSIH (NET PROFIT)</p>
                <p class="text-xl sm:text-2xl font-extrabold text-rimba-primary mt-1">Rp 16.250.000</p>
            </div>
        </div>

    </div>

    <!-- 2 Panel Rincian Sumber Pendapatan & Pos Pengeluaran -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Panel Kiri: Rincian Sumber Pendapatan -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-rimba-primary">Rincian Sumber Pendapatan</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Berdasarkan kategori penyewaan alat</p>
            </div>

            <div class="space-y-4">
                <!-- Item 1 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Tenda & Camping (52%)</span>
                        <span class="font-extrabold text-slate-900">Rp 9.550.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-primary rounded-full" style="width: 52%"></div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Tas & Carrier (30%)</span>
                        <span class="font-extrabold text-slate-900">Rp 5.520.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-light rounded-full" style="width: 30%"></div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Aksesoris & Lainnya (18%)</span>
                        <span class="font-extrabold text-slate-900">Rp 3.330.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-coral rounded-full" style="width: 18%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel Kanan: Rincian Pos Pengeluaran -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-rose-600">Rincian Pos Pengeluaran</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Biaya operasional dan perawatan unit</p>
            </div>

            <div class="space-y-4">
                <!-- Item 1 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Servis & Perbaikan Alat Rusak</span>
                        <span class="font-extrabold text-rose-600">Rp 1.200.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rose-600 rounded-full" style="width: 56%"></div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Laundry & Waterproofing Tenda</span>
                        <span class="font-extrabold text-rose-600">Rp 650.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full" style="width: 30%"></div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Pembelian Perlengkapan Pendukung</span>
                        <span class="font-extrabold text-rose-600">Rp 300.000</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: 14%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Riwayat Pendapatan & Pengeluaran Terbaru -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Riwayat Pendapatan & Pengeluaran Terbaru</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/60">
                        <th class="py-3.5 px-4 rounded-l-xl">TANGGAL</th>
                        <th class="py-3.5 px-4">KETERANGAN</th>
                        <th class="py-3.5 px-4">METODE</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-right rounded-r-xl">NOMINAL</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">

                    <!-- Baris 1 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-medium text-slate-500 whitespace-nowrap">19 Nov 2026</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900">Pembayaran Sewa #TRX-2084 (Rizky Pratama)</td>
                        <td class="py-4 px-4 font-medium text-slate-500">Transfer Bank</td>
                        <td class="py-4 px-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                Pendapatan
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">+ Rp 260.000</td>
                    </tr>

                    <!-- Baris 2 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-medium text-slate-500 whitespace-nowrap">18 Nov 2026</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900">Laundry & Pembersihan Sleeping Bag (25 Unit)</td>
                        <td class="py-4 px-4 font-medium text-slate-500">Kas Tunai</td>
                        <td class="py-4 px-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-rose-100/80 text-rose-600 text-[11px] font-extrabold">
                                Pengeluaran
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right font-extrabold text-rose-600 whitespace-nowrap">- Rp 250.000</td>
                    </tr>

                    <!-- Baris 3 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-medium text-slate-500 whitespace-nowrap">16 Nov 2026</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900">Pembayaran Sewa #TRX-2079 (Aulia Rahman)</td>
                        <td class="py-4 px-4 font-medium text-slate-500">QRIS</td>
                        <td class="py-4 px-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                Pendapatan
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right font-extrabold text-emerald-700 whitespace-nowrap">+ Rp 150.000</td>
                    </tr>

                    <!-- Baris 4 -->
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-4 px-4 font-medium text-slate-500 whitespace-nowrap">15 Nov 2026</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900">Servis Penggantian Frame Tenda Rusak</td>
                        <td class="py-4 px-4 font-medium text-slate-500">Transfer Mandiri</td>
                        <td class="py-4 px-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-rose-100/80 text-rose-600 text-[11px] font-extrabold">
                                Pengeluaran
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right font-extrabold text-rose-600 whitespace-nowrap">- Rp 450.000</td>
                    </tr>

                </tbody>
            </table>
        </div>
    </section>

@endsection