@extends('layouts.operator')

@section('title', 'Detail Transaksi & Nota — ' . $kode)
@section('page_title', 'Detail Transaksi')
@section('page_subtitle', 'Rincian nota pembayaran, daftar alat yang disewa, dan riwayat pelunasan')
@section('search_placeholder', 'Cari sesuatu...')
@section('search_handler', '')

@section('content')
    <!-- Tombol Kembali & Aksi Atas -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-2">
        <a
            href="{{ route('operator.riwayat.transaksi') }}"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-rimba-greenText text-xs font-extrabold shadow-2xs transition self-start"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Riwayat Transaksi</span>
        </a>

        <div class="flex items-center gap-2.5">
            <button
                type="button"
                onclick="window.print()"
                class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/90 text-slate-700 text-xs font-extrabold shadow-2xs transition cursor-pointer"
            >
                Cetak Nota / PDF
            </button>
            <a
                href="{{ route('operator.riwayat.transaksi') }}"
                class="px-5 py-2 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-xs transition"
            >
                Selesai
            </a>
        </div>
    </div>

    <!-- Grid Konten Detail Transaksi (2 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- ================= KOLOM KIRI: NOTA & RINCIAN BIAYA (7 KOLOM) ================= -->
        <section class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 p-6 sm:p-8 shadow-2xs space-y-6">
            <!-- Header Nota -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-8 h-8 rounded-lg bg-rimba-greenBtn text-white font-extrabold text-xs flex items-center justify-center">R</span>
                        <h2 class="text-base font-extrabold text-slate-900 tracking-tight">RimbaRent Outdoor Rental</h2>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Nota Resmi Transaksi Pelanggan</p>
                </div>

                <div class="text-left sm:text-right">
                    <p class="text-xs font-extrabold text-rimba-greenText">{{ $kode }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">Tanggal Selesai: 17 Nov 2026</p>
                </div>
            </div>

            <!-- Info Pelanggan & Petugas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs bg-slate-50/70 p-4 rounded-xl border border-slate-100">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Penyewa / Pemesan</p>
                    <p class="font-extrabold text-slate-900 mt-1">Rian Utama</p>
                    <p class="text-slate-500 text-[11px] mt-0.5">+62 812-7788-990</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Petugas / Kasir</p>
                    <p class="font-extrabold text-slate-900 mt-1">Operator Utama (Gudang)</p>
                    <p class="text-slate-500 text-[11px] mt-0.5">Metode: Transfer QRIS / Lunas</p>
                </div>
            </div>

            <!-- Tabel Daftar Alat yang Disewa -->
            <div>
                <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider mb-3">Daftar Alat Disewa</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                                <th class="py-2.5 px-3 rounded-l-lg">NAMA ALAT</th>
                                <th class="py-2.5 px-3 text-center">QTY / HARI</th>
                                <th class="py-2.5 px-3 text-right rounded-r-lg">SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <tr>
                                <td class="py-3 px-3">
                                    <p class="font-bold text-slate-900">Tenda Dome 4P Waterproof</p>
                                    <p class="text-[11px] text-slate-400">Durasi: 2 Hari (15 - 17 Nov)</p>
                                </td>
                                <td class="py-3 px-3 text-center font-semibold text-slate-700">1 unit (2x)</td>
                                <td class="py-3 px-3 text-right font-extrabold text-slate-900">Rp 180.000</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-3">
                                    <p class="font-bold text-slate-900">Sleeping Bag Polar Bulu</p>
                                    <p class="text-[11px] text-slate-400">Durasi: 2 Hari (15 - 17 Nov)</p>
                                </td>
                                <td class="py-3 px-3 text-center font-semibold text-slate-700">2 unit (2x)</td>
                                <td class="py-3 px-3 text-right font-extrabold text-slate-900">Rp 70.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Rincian Total Biaya -->
            <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal Sewa Alat</span>
                    <span class="font-extrabold text-slate-900">Rp 250.000</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Biaya Layanan &amp; Antar</span>
                    <span class="font-extrabold text-slate-900">Rp 0</span>
                </div>
                <div class="flex justify-between text-slate-600">
                    <span>Denda Keterlambatan / Kerusakan</span>
                    <span class="font-extrabold text-emerald-600">Rp 0 (NIHIL)</span>
                </div>
                <div class="flex justify-between text-sm font-extrabold text-slate-900 pt-3 border-t border-slate-200">
                    <span>Total Pembayaran</span>
                    <span class="text-rimba-greenText text-base">Rp 250.000</span>
                </div>
            </div>
        </section>

        <!-- ================= KOLOM KANAN: STATUS & CATATAN (5 KOLOM) ================= -->
        <div class="lg:col-span-5 space-y-5">

            <!-- Card Status Transaksi -->
            <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900">Status Transaksi</h3>

                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center font-extrabold shrink-0">
                        ✓
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-emerald-900">Transaksi Selesai &amp; Lunas</p>
                        <p class="text-[11px] text-emerald-700 mt-0.5">Seluruh unit telah dikembalikan dalam kondisi lengkap dan bersih.</p>
                    </div>
                </div>

                <div class="space-y-2.5 pt-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-400">ID Transaksi</span>
                        <span class="font-extrabold text-slate-800">{{ $kode }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-100">
                        <span class="text-slate-400">Jaminan Ditahan</span>
                        <span class="font-extrabold text-slate-800">KTP Asli (Sudah Dikembalikan)</span>
                    </div>
                    <div class="flex justify-between py-1">
                        <span class="text-slate-400">Arsip Sistem</span>
                        <span class="font-extrabold text-rimba-greenText">Tersimpan Permanen</span>
                    </div>
                </div>
            </section>

            <!-- Card Catatan Operator -->
            <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs space-y-3">
                <h3 class="text-sm font-extrabold text-slate-900">Catatan Pemeriksaan Akhir</h3>
                <p class="text-xs text-slate-600 leading-relaxed bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                    Pemeriksaan fisik tenda dan sleeping bag saat pengembalian tanggal 17 November 2026 pukul 16:00 WIB dinyatakan lengkap tanpa ada cacat atau noda berat. Jaminan KTP telah diserahkan kembali kepada penyewa.
                </p>
            </section>

        </div>

    </div>
@endsection