@extends('layouts.owner')

@section('title', 'Transaksi & Sewa Alat')
@section('header-title', 'Transaksi & Sewa Alat')

@section('content')

    <!-- Judul Section -->
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Transaksi & Sewa Alat</h2>
        <p class="text-xs text-slate-500 mt-0.5">Pantau pesanan masuk, jadwal pengambilan, dan status pengembalian unit</p>
    </div>

    <!-- Baris Filter Tab Status & Tombol Ekspor -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <!-- Tab Filter -->
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-extrabold">
            <button type="button" onclick="filterTransaksi('all', this)"
                    class="tab-trx px-4 py-2.5 rounded-xl bg-rimba-primary text-white shadow-2xs transition cursor-pointer">
                Semua (18)
            </button>

            <button type="button" onclick="filterTransaksi('konfirmasi', this)"
                    class="tab-trx px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-600 shadow-2xs transition cursor-pointer flex items-center gap-2">
                <span>Perlu Konfirmasi</span>
                <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">5</span>
            </button>

            <button type="button" onclick="filterTransaksi('sewa', this)"
                    class="tab-trx px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-600 shadow-2xs transition cursor-pointer">
                Sedang Disewa
            </button>

            <button type="button" onclick="filterTransaksi('selesai', this)"
                    class="tab-trx px-4 py-2.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-600 shadow-2xs transition cursor-pointer">
                Selesai
            </button>
        </div>

        <!-- Tombol Ekspor -->
        <button type="button" onclick="alert('Mengekspor data transaksi penyewaan...')"
                class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-2">
            <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Ekspor</span>
        </button>
    </div>

    <!-- Tabel Daftar Transaksi & Sewa Alat -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden flex flex-col justify-between min-h-[480px]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/40">
                        <th class="py-4 px-6">ID & PENYEWA</th>
                        <th class="py-4 px-4">ALAT DISEWA</th>
                        <th class="py-4 px-4">DURASI & TANGGAL</th>
                        <th class="py-4 px-4">STATUS PESANAN</th>
                        <th class="py-4 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">

                    <!-- Baris 1: #TRX-2084 -->
                    <tr class="baris-trx hover:bg-slate-50/70 transition" data-status="konfirmasi">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-emerald-700 text-xs">#TRX-2084</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">Rizky Pratama</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">Tenda Dome 4P (1x)</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">+ 2 item lainnya (Sleeping Bag, Kompor)</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">3 Hari</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">20 Nov - 23 Nov 2026</p>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Konfirmasi
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('owner.transaksi.detail', 'TRX-2084') }}"
                               class="px-4 py-1.5 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold shadow-2xs transition inline-block">
                                Detail
                            </a>
                        </td>
                    </tr>

                    <!-- Baris 2: #TRX-2083 -->
                    <tr class="baris-trx hover:bg-slate-50/70 transition" data-status="sewa">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-emerald-700 text-xs">#TRX-2083</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">Nadia Safitri</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">Carrier 60L Eiger (2x)</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Termasuk Rain Cover & Tracking Pole</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">2 Hari</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">18 Nov - 20 Nov 2026</p>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                Sedang Sewa
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('owner.transaksi.detail', 'TRX-2083') }}"
                               class="px-4 py-1.5 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold shadow-2xs transition inline-block">
                                Detail
                            </a>
                        </td>
                    </tr>

                    <!-- Baris 3: #TRX-2081 -->
                    <tr class="baris-trx hover:bg-slate-50/70 transition" data-status="sewa">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-emerald-700 text-xs">#TRX-2081</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">Dimas Anggara</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">Tenda Kapasitas 6P (1x)</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Flysheet + Matras Aluminium (4x)</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">4 Hari</p>
                            <p class="text-[11px] text-rose-500 font-bold mt-0.5">Lewat batas 3 jam</p>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100/80 text-rose-600 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Jatuh Tempo
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('owner.transaksi.detail', 'TRX-2081') }}"
                               class="px-4 py-1.5 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold shadow-2xs transition inline-block">
                                Detail
                            </a>
                        </td>
                    </tr>

                    <!-- Baris 4: #TRX-2079 -->
                    <tr class="baris-trx hover:bg-slate-50/70 transition" data-status="selesai">
                        <td class="py-4 px-6">
                            <p class="font-extrabold text-emerald-700 text-xs">#TRX-2079</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">Aulia Rahman</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">Paket Camping Berdua</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Tenda 2P, 2 Sleeping Bag, Lampu Tenda</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-extrabold text-slate-900">2 Hari</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">15 Nov - 17 Nov 2026</p>
                        </td>
                        <td class="py-4 px-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-500"></span>
                                Dikembalikan
                            </span>
                        </td>
                        <td class="py-4 px-6 text-center">
                            <a href="{{ route('owner.transaksi.detail', 'TRX-2079') }}"
                               class="px-4 py-1.5 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-[11px] font-extrabold shadow-2xs transition inline-block">
                                Detail
                            </a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        <!-- Footer Tabel & Pagination -->
        <div class="px-6 py-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs">
            <p class="text-slate-400 font-medium">Menampilkan 1–4 dari total 18 transaksi aktif</p>

            <div class="flex items-center gap-1.5">
                <button type="button" class="w-8 h-8 rounded-2xl bg-rimba-primary text-white font-extrabold text-xs shadow-2xs cursor-pointer">1</button>
                <button type="button" class="w-8 h-8 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-xs transition cursor-pointer">2</button>
                <button type="button" class="w-8 h-8 rounded-2xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-600 font-bold text-xs transition cursor-pointer">&gt;</button>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    function filterTransaksi(status, activeBtn) {
        // Reset gaya semua tombol tab
        document.querySelectorAll('.tab-trx').forEach(btn => {
            btn.classList.remove('bg-rimba-primary', 'text-white');
            btn.classList.add('bg-white', 'border', 'border-slate-200/90', 'text-slate-600');
        });

        // Aktifkan tombol tab yang dipilih
        activeBtn.classList.remove('bg-white', 'border', 'border-slate-200/90', 'text-slate-600');
        activeBtn.classList.add('bg-rimba-primary', 'text-white');

        // Filter baris tabel sesuai status
        document.querySelectorAll('.baris-trx').forEach(row => {
            row.style.display = (status === 'all' || row.dataset.status === status) ? '' : 'none';
        });
    }
</script>
@endpush