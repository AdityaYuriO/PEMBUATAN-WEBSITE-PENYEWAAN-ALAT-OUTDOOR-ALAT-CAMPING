@extends('layouts.owner')

@section('title', 'Transaksi / Sewa')
@section('header-title', 'Transaksi & Daftar Sewa')

@section('content')
    @if (session('sukses'))
        <div class="px-4 py-3.5 rounded-2xl bg-rimba-soft border border-emerald-200 text-xs sm:text-sm font-bold text-rimba-primary">
            ✓ {{ session('sukses') }}
        </div>
    @endif
    @if (session('error'))
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs sm:text-sm font-bold text-red-700">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <!-- RINGKASAN KPI -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Perlu Konfirmasi</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $counts['menunggu_konfirmasi'] }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Sudah dibayar customer</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Siap Diambil</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $counts['siap_diambil'] }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Menunggu scan QR ambil</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sedang Disewa</p>
            <p class="text-2xl font-extrabold text-rimba-primary mt-1">{{ $counts['sedang_disewa'] }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Alat di tangan penyewa</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Dana Tertahan (Escrow)</p>
            <p class="text-xl sm:text-2xl font-extrabold text-rimba-coral mt-1">
                Rp {{ number_format((float) $rental->pembayaran_tertunda, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-0.5">Cair ke saldo saat selesai</p>
        </div>
    </div>

    <!-- FILTER TAB & PENCARIAN -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            @php
                $tabs = [
                    'semua'               => 'Semua (' . $counts['semua'] . ')',
                    'menunggu_konfirmasi' => 'Perlu Konfirmasi (' . $counts['menunggu_konfirmasi'] . ')',
                    'siap_diambil'        => 'Siap Diambil (' . $counts['siap_diambil'] . ')',
                    'sedang_disewa'       => 'Disewa / Telat (' . $counts['sedang_disewa'] . ')',
                    'menunggu_pembayaran' => 'Belum Bayar (' . $counts['menunggu_pembayaran'] . ')',
                    'selesai'             => 'Selesai (' . $counts['selesai'] . ')',
                    'dibatalkan'          => 'Batal (' . $counts['dibatalkan'] . ')',
                ];
            @endphp

            <div class="flex items-center gap-1.5 flex-wrap">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('owner.transaksi', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $q ?: null])) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('owner.transaksi') }}" method="GET" class="flex items-center gap-2">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode booking / penyewa..."
                       class="h-10 w-full sm:w-60 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium focus:outline-none focus:border-rimba-primary">
                <button type="submit"
                        class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition cursor-pointer shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- TABEL TRANSAKSI -->
        @if ($transaksis->isEmpty())
            <div class="py-12 text-center">
                <p class="text-sm font-extrabold text-slate-800">Belum ada transaksi di kategori ini</p>
                <p class="text-xs text-slate-500 mt-1">Transaksi baru dari penyewa akan otomatis muncul di sini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Booking &amp; Penyewa</th>
                            <th class="py-3 px-4">Alat &amp; Jadwal</th>
                            <th class="py-3 px-4">Pemasukan Bersih</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($transaksis as $t)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 pr-4 align-top">
                                    <p class="font-extrabold text-slate-900">{{ $t->kode_booking }}</p>
                                    <p class="font-bold text-slate-700 mt-0.5">{{ $t->nama_lengkap }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $t->no_tel }} • {{ $t->created_human }}</p>
                                </td>
                                <td class="py-4 px-4 align-top">
                                    <p class="font-bold text-slate-800">
                                        {{ $t->item_utama }}
                                        @if ($t->item_lainnya > 0)
                                            <span class="text-rimba-primary font-extrabold">+{{ $t->item_lainnya }} lainnya</span>
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">
                                        {{ $t->mulai }} → {{ $t->berakhir }} ({{ $t->total_hari }} hari • {{ $t->total_unit }} unit)
                                    </p>
                                </td>
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <p class="font-extrabold text-rimba-primary">
                                        Rp {{ number_format($t->owner_pemasukan, 0, ',', '.') }}
                                    </p>
                                    <p class="text-[11px] text-slate-400">
                                        Total bayar: Rp {{ number_format($t->total_bayar, 0, ',', '.') }}
                                    </p>
                                </td>
                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $t->status_meta['badge'] }}">
                                        {{ $t->status_meta['label'] }}
                                    </span>
                                </td>
                                <td class="py-4 pl-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($t->status === 'menunggu_konfirmasi')
                                            <form action="{{ route('owner.transaksi.konfirmasi', $t->id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-extrabold transition cursor-pointer">
                                                    Konfirmasi
                                                </button>
                                            </form>
                                        @elseif (in_array($t->status, ['siap_diambil', 'sedang_disewa', 'terlambat'], true))
                                            <a href="{{ route('owner.serah-terima', ['kode' => $t->kode_booking]) }}"
                                               class="px-3 py-1.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-[11px] font-extrabold transition">
                                                {{ $t->status === 'siap_diambil' ? 'Proses Ambil' : 'Proses Kembali' }}
                                            </a>
                                        @endif

                                        <a href="{{ route('owner.transaksi.detail', $t->id) }}"
                                           class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rimba-soft text-slate-700 hover:text-rimba-primary text-[11px] font-bold transition">
                                            Detail
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
