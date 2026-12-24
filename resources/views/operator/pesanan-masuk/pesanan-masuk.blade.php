@extends('layouts.operator')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-extrabold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Section + Ringkasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Antrean Pembayaran Masuk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi yang menunggu pengecekan mutasi QRIS dan identitas penyewa.</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button type="button" onclick="filterStatus('Semua', this)" class="tab-btn px-4 py-2 rounded-xl bg-[#1565D8] text-white text-xs font-extrabold transition cursor-pointer">
            Semua ({{ $payments->count() }})
        </button>
        <button type="button" onclick="filterStatus('Pending', this)" class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Menunggu Verifikasi ({{ $payments->where('status', 'Pending')->count() }})
        </button>
        <button type="button" onclick="filterStatus('Lunas', this)" class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Lunas ({{ $payments->where('status', 'Lunas')->count() }})
        </button>
        <button type="button" onclick="filterStatus('Ditolak', this)" class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Ditolak ({{ $payments->where('status', 'Ditolak')->count() }})
        </button>
    </div>

    <!-- Tabel Pesanan -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/40">
                        <th class="py-4 px-6">KODE BOOKING</th>
                        <th class="py-4 px-4">PENYEWA & WA</th>
                        <th class="py-4 px-4">TANGGAL SEWA</th>
                        <th class="py-4 px-4">TOTAL PEMBAYARAN</th>
                        <th class="py-4 px-4">STATUS & KETERANGAN</th>
                        <th class="py-4 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" id="tabelPesanan">
                    @forelse($payments as $p)
                        <tr class="row-pesanan hover:bg-slate-50/70 transition" data-status="{{ $p->status }}">
                            <td class="py-4 px-6 font-extrabold text-[#1565D8]">
                                {{ $p->kode_booking ?? $p->transaction_code }}
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $p->nama_penyewa ?? $p->customer_name }}</p>
                                <p class="text-[11px] text-slate-400">{{ $p->no_wa ?? '-' }}</p>
                            </td>
                            <td class="py-4 px-4 font-semibold text-slate-700">
                                {{ $p->tanggal_mulai ?? '-' }} ({{ $p->durasi_hari ?? 1 }} Hari)
                            </td>
                            <td class="py-4 px-4 font-extrabold text-slate-900">
                                Rp {{ number_format($p->total_harga ?? $p->amount ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-4">
                                @if($p->status === 'Pending')
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 font-extrabold text-[11px]">Pending</span>
                                @elseif($p->status === 'Lunas')
                                    <span class="px-3 py-1 rounded-full bg-[#EEF2F7] text-emerald-700 font-extrabold text-[11px]">Lunas</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 font-extrabold text-[11px]">{{ $p->status }}</span>
                                    @if($p->alasan_tolak)
                                        <p class="text-[11px] text-rose-600 mt-1.5 max-w-[230px] leading-snug bg-rose-50/80 px-2.5 py-1.5 rounded-2xl border border-rose-100">
                                            <span class="font-bold">Alasan:</span> {{ $p->alasan_tolak }}
                                        </p>
                                    @endif
                                @endif
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('operator.pesanan.konfirmasi', $p->id) }}"
                                   class="px-4 py-2 rounded-xl bg-[#1565D8] hover:bg-[#0B2347] text-white font-extrabold text-[11px] transition inline-block">
                                    {{ $p->status === 'Pending' ? 'Periksa & Verifikasi' : 'Lihat Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-16 text-center text-slate-400 font-medium">
                                Belum ada pesanan atau transaksi pembayaran yang masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    function filterStatus(status, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => {
            b.classList.remove('bg-[#1565D8]', 'text-white');
            b.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600');
        });
        btn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600');
        btn.classList.add('bg-[#1565D8]', 'text-white');

        document.querySelectorAll('.row-pesanan').forEach(row => {
            if (status === 'Semua' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
</script>
@endsection