@extends('layouts.operator')

@section('title', 'Manajemen Data Pelanggan')
@section('page_title', 'Manajemen Data Pelanggan')
@section('page_subtitle', 'Direktori profil dan riwayat penyewa alat outdoor')
@section('search_placeholder', 'Cari nama / telepon...')
@section('search_handler', 'filterCustomers()')

@section('content')
    <!-- Judul Section -->
    <div>
        <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Direktori Pelanggan</h2>
        <p class="text-xs text-slate-500 mt-0.5">Total 480 akun terdaftar secara otomatis melalui aplikasi.</p>
    </div>

    <!-- Card Tabel Utama -->
    <section class="bg-white rounded-2xl border border-slate-200/70 p-6 shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="customersTable">
                <thead>
                    <tr class="bg-slate-50/90 text-[10px] font-bold tracking-wider text-slate-400 uppercase">
                        <th class="py-3.5 px-4 rounded-l-xl">NAMA &amp; KONTAK</th>
                        <th class="py-3.5 px-4">TOTAL SEWA</th>
                        <th class="py-3.5 px-4">STATUS AKUN</th>
                        <th class="py-3.5 px-4">TERAKHIR TRANSAKSI</th>
                        <th class="py-3.5 px-4 text-center rounded-r-xl">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @php
                        $daftarPelanggan = [
                            [
                                'nama' => 'Andi Pratama',
                                'kontak' => '+62 812-3456-789 • andi.p@gmail.com',
                                'total_sewa' => '5 Kali Sewa',
                                'status' => 'Aktif',
                                'terakhir_transaksi' => '18 Nov 2026',
                            ],
                            [
                                'nama' => 'Siti Rahma',
                                'kontak' => '+62 813-9876-543 • sitirahma@yahoo.com',
                                'total_sewa' => '8 Kali Sewa',
                                'status' => 'Aktif',
                                'terakhir_transaksi' => '18 Nov 2026',
                            ],
                            [
                                'nama' => 'Budi Santoso',
                                'kontak' => '+62 811-2233-445 • budi.santoso@outlook.com',
                                'total_sewa' => '2 Kali Sewa',
                                'status' => 'Aktif',
                                'terakhir_transaksi' => '19 Nov 2026',
                            ],
                            [
                                'nama' => 'Dewi Lestari',
                                'kontak' => '+62 856-7788-990 • dewi.llestari@gmail.com',
                                'total_sewa' => '1 Kali Sewa',
                                'status' => 'Aktif',
                                'terakhir_transaksi' => '19 Nov 2026',
                            ],
                        ];
                    @endphp

                    @foreach ($daftarPelanggan as $pelanggan)
                        <tr class="customer-row hover:bg-slate-50/70 transition">
                            <td class="py-4 px-4">
                                <p class="font-extrabold text-slate-900">{{ $pelanggan['nama'] }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $pelanggan['kontak'] }}</p>
                            </td>
                            <td class="py-4 px-4 font-extrabold text-rimba-greenText whitespace-nowrap">
                                {{ $pelanggan['total_sewa'] }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="inline-block px-3 py-1 rounded-full bg-emerald-100/90 text-emerald-700 text-[11px] font-bold">
                                    {{ $pelanggan['status'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium whitespace-nowrap">
                                {{ $pelanggan['terakhir_transaksi'] }}
                            </td>
                            <td class="py-4 px-4 text-center">
                                <button
                                    type="button"
                                    class="min-w-[84px] px-4 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[11px] font-bold shadow-2xs transition cursor-pointer"
                                >
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer Tabel + Pagination -->
        <div class="mt-8 pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-[11px] text-slate-400">
                Menampilkan 1-4 dari total 480 pelanggan terdaftar
            </p>

            <div class="flex items-center gap-1.5">
                <button type="button" class="w-8 h-8 rounded-lg bg-rimba-greenBtn text-white text-xs font-bold flex items-center justify-center shadow-2xs cursor-pointer">
                    1
                </button>
                <button type="button" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center transition cursor-pointer">
                    2
                </button>
                <button type="button" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-600 text-xs font-bold flex items-center justify-center transition cursor-pointer">
                    3
                </button>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function filterCustomers() {
        const keyword = document.getElementById('searchOrderInput').value.toLowerCase();
        const rows = document.querySelectorAll('#customersTable .customer-row');

        rows.forEach(row => {
            const rowText = row.textContent.toLowerCase();
            row.style.display = rowText.includes(keyword) ? '' : 'none';
        });
    }
</script>
@endpush