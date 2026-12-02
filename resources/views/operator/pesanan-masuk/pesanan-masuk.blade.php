@extends('layouts.operator')

@section('title', 'Pesanan Masuk — RimbaRent')
@section('page_title', 'Pesanan Masuk & Verifikasi Pembayaran')
@section('page_subtitle', 'Kelola daftar pesanan baru dan verifikasi bukti transfer pembayaran dari pelanggan')
@section('search_placeholder', 'Cari nama penyewa / kode...')
@section('search_handler', 'filterPesanan()')

@section('content')
    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-bold text-emerald-800 shadow-2xs">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs font-bold text-rose-800 shadow-2xs">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header Section + Ringkasan -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Antrean Pembayaran Masuk</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi yang menunggu pengecekan mutasi dan konfirmasi operator.</p>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabs">
        <button
            type="button"
            onclick="setPesananFilter('all', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Semua Pesanan
        </button>
        <button
            type="button"
            onclick="setPesananFilter('pending', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Menunggu Konfirmasi
        </button>
        <button
            type="button"
            onclick="setPesananFilter('lunas', this)"
            class="tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer"
        >
            Terkonfirmasi (Lunas)
        </button>
    </div>

    <!-- Card Tabel Pesanan Masuk -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="pesananTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">KODE &amp; PENYEWA</th>
                        <th class="py-3.5 px-4">METODE &amp; TOTAL</th>
                        <th class="py-3.5 px-4">BUKTI BAYAR</th>
                        <th class="py-3.5 px-4">STATUS</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI OPERATOR</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($payments as $payment)
                        <tr class="pesanan-row hover:bg-slate-50/70 transition" data-status="{{ $payment->status }}">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $payment->transaction_code }}</p>
                                <p class="text-[11px] text-slate-500 font-bold mt-0.5">{{ $payment->customer_name }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-rimba-greenText">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $payment->payment_method }}</p>
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[10px] font-bold">
                                    {{ $payment->payment_proof ? 'Terlampir' : 'QRIS / Transfer' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                @if ($payment->status === 'pending')
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/90 text-amber-800 text-[11px] font-extrabold">
                                        Menunggu Konfirmasi
                                    </span>
                                @elseif ($payment->status === 'lunas')
                                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-800 text-[11px] font-extrabold">
                                        Terkonfirmasi (Lunas)
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 rounded-full bg-rose-100/90 text-rose-800 text-[11px] font-extrabold">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-center">
                                @if ($payment->status === 'pending')
                                    <a
                                        href="{{ route('operator.pesanan.konfirmasi', $payment->id) }}"
                                        class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-rimba-greenBtn hover:bg-rimba-sidebar text-white text-xs font-extrabold shadow-2xs transition"
                                    >
                                        Periksa &amp; Konfirmasi
                                    </a>
                                @else
                                    <span class="text-slate-400 text-[11px] font-medium">Selesai Diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                Belum ada antrean pesanan masuk di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6 pt-2">
            <p class="text-[11px] text-slate-400">Menampilkan seluruh data pembayaran real-time dari sistem database RimbaRent</p>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    let activeFilter = 'all';

    function setPesananFilter(filter, btnElement) {
        activeFilter = filter;

        document.querySelectorAll('#filterTabs .tab-btn').forEach(btn => {
            btn.className = 'tab-btn px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200/80 text-slate-700 text-xs font-bold shadow-2xs transition cursor-pointer';
        });
        btnElement.className = 'tab-btn px-4 py-2 rounded-xl bg-rimba-greenBtn text-white text-xs font-bold shadow-2xs transition cursor-pointer';

        filterPesanan();
    }

    function filterPesanan() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#pesananTable .pesanan-row');

        rows.forEach(row => {
            const status = row.getAttribute('data-status');
            const text = row.textContent.toLowerCase();

            let matchFilter = false;
            if (activeFilter === 'all') matchFilter = true;
            else if (activeFilter === 'pending') matchFilter = (status === 'pending');
            else if (activeFilter === 'lunas') matchFilter = (status === 'lunas');

            const matchKeyword = text.includes(keyword);
            row.style.display = (matchFilter && matchKeyword) ? '' : 'none';
        });
    }
</script>
@endpush