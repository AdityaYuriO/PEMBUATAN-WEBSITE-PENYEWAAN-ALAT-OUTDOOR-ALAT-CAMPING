@extends('layouts.operator')

@section('content')
<div class="space-y-6">

    <!-- Header Sambutan & Tanggal Real-time -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Selamat bertugas!</h2>
            <p class="text-xs text-slate-500 mt-0.5">Berikut ringkasan pekerjaan dan aktivitas rental hari ini.</p>
        </div>

        <div class="px-4 py-2 rounded-full bg-white border border-slate-200/80 text-xs font-bold text-slate-700 shadow-2xs">
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="p-3 rounded-3xl border border-dashed border-sky-300/80 bg-sky-50/20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <!-- Card 1: Pesanan Baru -->
            <a href="{{ route('operator.pesanan.masuk') }}" class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-2xs hover:border-[#1C422E]/40 transition block">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PESANAN BARU</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $pesananBaruCount ?? 0 }}</p>
                <p class="text-xs font-bold text-amber-600 mt-2">Perlu dikonfirmasi</p>
            </a>

            <!-- Card 2: Sedang Disewa -->
            <a href="{{ route('operator.pengembalian') }}" class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-2xs hover:border-[#1C422E]/40 transition block">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">SEDANG DISEWA</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $sedangDisewaCount ?? 0 }}</p>
                <p class="text-xs font-bold text-emerald-600 mt-2">Penyewaan berlangsung</p>
            </a>

            <!-- Card 3: Pengembalian Hari Ini -->
            <a href="{{ route('operator.pengembalian') }}" class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-2xs hover:border-[#1C422E]/40 transition block">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PENGEMBALIAN HARI INI</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $pengembalianHariIniCount ?? 0 }}</p>
                <p class="text-xs font-bold text-amber-600 mt-2">Jadwal kembali hari ini</p>
            </a>

            <!-- Card 4: Cek Kondisi Alat (Judul atas sudah dilengkapi) -->
            <a href="{{ route('operator.pengembalian') }}" class="bg-white rounded-2xl border border-slate-200/70 p-5 shadow-2xs hover:border-[#1C422E]/40 transition block">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">ANTREAN CEK FISIK</p>
                <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $perluCekKondisiCount ?? 0 }}</p>
                <p class="text-xs font-bold text-amber-600 mt-2">Pemeriksaan kondisi alat</p>
            </a>

        </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="flex flex-wrap items-center justify-between gap-4 py-1">
        <div>
            <h3 class="text-sm font-extrabold text-slate-900">Aksi Cepat</h3>
            <p class="text-[11px] text-slate-500">Akses pekerjaan operasional yang paling sering dilakukan</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 text-xs font-extrabold">
            <a href="{{ route('operator.pesanan.masuk') }}"
               class="px-5 py-2.5 rounded-xl bg-[#1C422E] hover:bg-[#143122] text-white shadow-2xs transition">
                Proses Pesanan
            </a>
            <a href="{{ route('operator.pesanan.masuk') }}"
               class="px-5 py-2.5 rounded-xl bg-[#DC765B] hover:bg-[#C96348] text-white shadow-2xs transition">
                Check-out Alat
            </a>
            <a href="{{ route('operator.pengembalian') }}"
               class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 shadow-2xs transition">
                Proses Pengembalian
            </a>
            <a href="{{ route('operator.pengembalian') }}"
               class="px-5 py-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 shadow-2xs transition">
                Periksa Kondisi Alat
            </a>
        </div>
    </div>

    <!-- Grid Bawah: Pesanan Perlu Diproses (Kiri) & Jadwal Hari Ini (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Kolom Kiri (8 Kolom): Pesanan Perlu Diproses -->
        <section class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Pesanan Perlu Diproses</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar pesanan terbaru yang menunggu tindakan operator</p>
                </div>
                <a href="{{ route('operator.pesanan.masuk') }}" class="text-xs font-extrabold text-emerald-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3 pr-4">KODE / PELANGGAN</th>
                            <th class="py-3 px-4">TANGGAL SEWA</th>
                            <th class="py-3 px-4">STATUS</th>
                            <th class="py-3 pl-4 text-right">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($pesananTerbaru as $pesanan)
                            @php
                                $st = strtolower($pesanan->status ?? 'pending');
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pr-4">
                                    <p class="font-extrabold text-slate-900">{{ $pesanan->kode_booking ?? $pesanan->transaction_code }}</p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ $pesanan->nama_penyewa ?? $pesanan->customer_name }}</p>
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-700">
                                    {{ $pesanan->tanggal_mulai ?? '-' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($st === 'pending')
                                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[11px]">
                                            Menunggu
                                        </span>
                                    @elseif(in_array($st, ['lunas', 'disetujui', 'approved', 'confirmed']))
                                        <span class="px-3 py-1 rounded-full bg-[#EAF2EE] text-emerald-700 font-extrabold text-[11px]">
                                            Dikonfirmasi
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 font-extrabold text-[11px]">
                                            {{ $pesanan->status }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 pl-4 text-right">
                                    <a href="{{ route('operator.pesanan.konfirmasi', $pesanan->id) }}"
                                       class="font-extrabold text-emerald-700 hover:text-emerald-900 hover:underline">
                                        {{ $st === 'pending' ? 'Periksa' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-400">
                                    Belum ada pesanan masuk saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Kolom Kanan (4 Kolom): Jadwal Hari Ini -->
        <section class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Jadwal Hari Ini</h3>
                <p class="text-xs text-slate-400 mt-0.5">Agenda pengambilan dan pengembalian alat</p>
            </div>

            <div class="relative pl-5 border-l-2 border-slate-200 space-y-6">
                @forelse($jadwalHariIni as $jadwal)
                    @php
                        $items = json_decode($jadwal->detail_items, true) ?? [];
                        $jumlahItem = count($items) > 0 ? count($items) : 1;
                        $sudahKembali = ($jadwal->status_pengembalian ?? '') === 'Selesai';
                    @endphp
                    <div class="relative">
                        <!-- Titik Timeline -->
                        <span class="absolute -left-[25px] top-1 w-2.5 h-2.5 rounded-full {{ $sudahKembali ? 'bg-[#1C422E]' : 'bg-amber-500' }} ring-4 ring-white"></span>

                        <p class="text-xs font-extrabold text-slate-900">
                            {{ $jadwal->jam_ambil ?? '09:00 WIB' }} • {{ $sudahKembali ? 'Pengembalian selesai' : 'Pengambilan / Sewa Aktif' }}
                        </p>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            {{ $jadwal->nama_penyewa ?? $jadwal->customer_name }} • {{ $jumlahItem }} item
                        </p>

                        <div class="mt-2">
                            @if($sudahKembali)
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#EAF2EE] text-emerald-700 text-[10px] font-extrabold">
                                    Selesai
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">
                                    Menunggu Kembali
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada jadwal pengambilan atau pengembalian alat hari ini.</p>
                @endforelse
            </div>
        </section>

    </div>

</div>
@endsection