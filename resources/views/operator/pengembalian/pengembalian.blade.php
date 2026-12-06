@extends('layouts.operator')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-extrabold">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">Antrean Pengembalian Hari Ini</h2>
            <p class="text-xs text-slate-500 mt-0.5">Periksa kelengkapan dan kondisi setiap unit sebelum menyetujui status kembali.</p>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('operator.pengembalian') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari kode kembali / penyewa..."
                   class="h-10 rounded-xl border border-slate-200 bg-white px-3.5 text-xs font-semibold text-slate-700 focus:outline-none focus:border-[#1C422E]">
            <button type="submit" class="h-10 px-4 rounded-xl bg-[#1C422E] text-white text-xs font-extrabold cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    @php
        $menungguCount  = $pengembalians->where('status_pengembalian', 'Menunggu Cek Fisik')->count();
        $terlambatCount = $pengembalians->where('status_pengembalian', 'Terlambat')->count();
        $selesaiCount   = $pengembalians->where('status_pengembalian', 'Selesai')->count();
    @endphp

    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center gap-2.5" id="filterTabsPengembalian">
        <button type="button" onclick="filterPengembalian('Semua', this)"
                class="tab-btn px-4 py-2 rounded-xl bg-[#1C422E] text-white text-xs font-extrabold transition cursor-pointer">
            Semua Antrean ({{ $pengembalians->count() }})
        </button>
        <button type="button" onclick="filterPengembalian('Menunggu Cek Fisik', this)"
                class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Jadwal Kembali ({{ $menungguCount }})
        </button>
        <button type="button" onclick="filterPengembalian('Terlambat', this)"
                class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Terlambat ({{ $terlambatCount }})
        </button>
        <button type="button" onclick="filterPengembalian('Selesai', this)"
                class="tab-btn px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-extrabold transition cursor-pointer">
            Selesai Dicek ({{ $selesaiCount }})
        </button>
    </div>

    <!-- Tabel Pengembalian -->
    <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50/40">
                        <th class="py-4 px-6">KODE &amp; PENYEWA</th>
                        <th class="py-4 px-4">ALAT KEMBALI</th>
                        <th class="py-4 px-4">JADWAL &amp; DENDA</th>
                        <th class="py-4 px-4">STATUS</th>
                        <th class="py-4 px-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pengembalians as $item)
                        @php
                            $itemsAlat = json_decode($item->detail_items, true) ?? [];
                            $ringkasanAlat = collect($itemsAlat)->map(fn($i) => ($i['qty'] ?? 1) . '× ' . ($i['nama'] ?? 'Alat'))->implode(', ');
                            if (empty($ringkasanAlat)) {
                                $ringkasanAlat = 'Paket Perlengkapan Outdoor (' . ($item->durasi_hari ?? 1) . ' Hari)';
                            }
                            $statusKembali = $item->status_pengembalian ?? 'Menunggu Cek Fisik';
                        @endphp
                        <tr class="row-pengembalian hover:bg-slate-50/70 transition" data-status="{{ $statusKembali }}">
                            <!-- Kode & Penyewa -->
                            <td class="py-4 px-6">
                                <p class="font-extrabold text-slate-900">{{ $item->kode_booking ?? $item->transaction_code }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">{{ $item->nama_penyewa ?? $item->customer_name }}</p>
                            </td>

                            <!-- Alat Kembali -->
                            <td class="py-4 px-4 font-semibold text-slate-700 max-w-[260px]">
                                {{ $ringkasanAlat }}
                            </td>

                            <!-- Jadwal & Denda -->
                            <td class="py-4 px-4">
                                <p class="font-bold {{ $statusKembali === 'Terlambat' ? 'text-rose-600' : 'text-slate-800' }}">
                                    {{ $item->tanggal_kembali ?? '-' }}
                                </p>
                                @if(($item->denda ?? 0) > 0)
                                    <p class="text-[11px] font-bold {{ $statusKembali === 'Selesai' ? 'text-slate-500' : 'text-rose-600' }} mt-0.5">
                                        {{ $item->jenis_denda ?? 'Denda' }}: Rp {{ number_format($item->denda, 0, ',', '.') }}
                                        {{ $statusKembali === 'Selesai' ? '(Lunas)' : '' }}
                                    </p>
                                @else
                                    <p class="text-[11px] text-slate-400 mt-0.5">Tidak ada denda</p>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4">
                                @if($statusKembali === 'Selesai')
                                    <span class="px-3 py-1 rounded-full bg-[#EAF2EE] text-emerald-700 font-extrabold text-[11px]">
                                        Selesai
                                    </span>
                                @elseif($statusKembali === 'Terlambat')
                                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 font-extrabold text-[11px]">
                                        Terlambat
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 font-extrabold text-[11px]">
                                        Menunggu Cek Fisik
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-6 text-center">
                                @if($statusKembali === 'Selesai')
                                    <button type="button"
                                            onclick="bukaModalCek({{ json_encode([
                                                'id' => $item->id,
                                                'kode' => $item->kode_booking,
                                                'penyewa' => $item->nama_penyewa ?? $item->customer_name,
                                                'alat' => $ringkasanAlat,
                                                'jadwal' => $item->tanggal_kembali,
                                                'status' => $statusKembali,
                                                'kondisi' => $item->kondisi_alat ?? 'Baik & Lengkap',
                                                'denda' => $item->denda ?? 0,
                                                'jenis_denda' => $item->jenis_denda ?? '',
                                                'catatan' => $item->catatan_pengembalian ?? '',
                                            ]) }})"
                                            class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-extrabold text-[11px] transition cursor-pointer">
                                        Detail
                                    </button>
                                @elseif($statusKembali === 'Terlambat')
                                    <button type="button"
                                            onclick="bukaModalCek({{ json_encode([
                                                'id' => $item->id,
                                                'kode' => $item->kode_booking,
                                                'penyewa' => $item->nama_penyewa ?? $item->customer_name,
                                                'alat' => $ringkasanAlat,
                                                'jadwal' => $item->tanggal_kembali,
                                                'status' => $statusKembali,
                                                'kondisi' => 'Terlambat Kembali',
                                                'denda' => $item->denda > 0 ? $item->denda : 35000,
                                                'jenis_denda' => 'Denda Keterlambatan',
                                                'catatan' => '',
                                            ]) }})"
                                            class="px-4 py-2 rounded-xl bg-[#DC765B] hover:bg-[#C96348] text-white font-extrabold text-[11px] transition cursor-pointer">
                                        Proses Denda
                                    </button>
                                @else
                                    <button type="button"
                                            onclick="bukaModalCek({{ json_encode([
                                                'id' => $item->id,
                                                'kode' => $item->kode_booking,
                                                'penyewa' => $item->nama_penyewa ?? $item->customer_name,
                                                'alat' => $ringkasanAlat,
                                                'jadwal' => $item->tanggal_kembali,
                                                'status' => $statusKembali,
                                                'kondisi' => 'Baik & Lengkap',
                                                'denda' => 0,
                                                'jenis_denda' => '',
                                                'catatan' => '',
                                            ]) }})"
                                            class="px-4 py-2 rounded-xl bg-[#1C422E] hover:bg-[#143122] text-white font-extrabold text-[11px] transition cursor-pointer">
                                        Cek &amp; Terima
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-14 text-center text-slate-400 font-medium">
                                Belum ada penyewaan aktif yang masuk antrean pengembalian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
            <span>Menampilkan {{ $pengembalians->count() }} data pengembalian</span>
        </div>
    </section>

</div>

<!-- MODAL CEK FISIK, TERIMA ALAT & DETAIL PENGEMBALIAN -->
<div id="modalPengembalian" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl border border-slate-200 max-w-lg w-full p-6 shadow-xl space-y-5">

        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <div>
                <p class="text-[11px] font-extrabold text-[#1C422E] uppercase">Pengecekan Fisik &amp; Pengembalian</p>
                <h3 id="modalJudulKode" class="text-base font-extrabold text-slate-900 mt-0.5">#BKG-000</h3>
            </div>
            <button type="button" onclick="tutupModalCek()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs cursor-pointer">
                ✕
            </button>
        </div>

        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs space-y-1">
            <p><span class="text-slate-400">Penyewa:</span> <strong id="modalNamaPenyewa" class="text-slate-900"></strong></p>
            <p><span class="text-slate-400">Daftar Alat:</span> <strong id="modalDaftarAlat" class="text-slate-800"></strong></p>
            <p><span class="text-slate-400">Batas Kembali:</span> <strong id="modalBatasKembali" class="text-slate-800"></strong></p>
        </div>

        <form id="formProsesPengembalian" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Hasil Cek Kondisi Fisik Alat</label>
                <select name="kondisi_alat" id="inputKondisiAlat" required
                        class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 bg-white focus:outline-none focus:border-[#1C422E]">
                    <option value="Baik & Lengkap">Baik &amp; Lengkap (Tanpa Kerusakan)</option>
                    <option value="Kotor / Basah (Perlu Cuci)">Kotor / Basah (Denda Cuci)</option>
                    <option value="Terlambat Kembali">Terlambat Mengembalikan</option>
                    <option value="Rusak Ringan / Komponen Hilang">Rusak Ringan / Komponen Hilang</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Jenis Denda (Jika Ada)</label>
                    <input type="text" name="jenis_denda" id="inputJenisDenda"
                           placeholder="Contoh: Denda Cuci / Terlambat"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-[#1C422E]">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nominal Denda (Rp)</label>
                    <input type="number" name="denda" id="inputNominalDenda" min="0" step="1000" value="0"
                           class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-[#1C422E]">
                </div>
            </div>

            <div>
                <label class="block font-bold text-slate-700 mb-1.5">Catatan Pengecekan Operator</label>
                <textarea name="catatan_pengembalian" id="inputCatatanKembali" rows="2"
                          placeholder="Contoh: Tenda lengkap dengan pasak & frame, e-KTP jaminan sudah dikembalikan ke penyewa."
                          class="w-full rounded-xl border border-slate-200 p-3 font-medium text-slate-800 focus:outline-none focus:border-[#1C422E]"></textarea>
            </div>

            <div class="flex items-center gap-2.5 pt-2">
                <button type="submit"
                        class="flex-1 h-11 rounded-xl bg-[#1C422E] hover:bg-[#143122] text-white font-extrabold transition cursor-pointer">
                    ✓ Simpan &amp; Selesaikan Pengembalian
                </button>
            </div>
        </form>

        <!-- Form Reset jika status sudah Selesai -->
        <form id="formResetPengembalian" method="POST" class="hidden pt-2 border-t border-slate-100"
              onsubmit="return confirm('Kembalikan status pengembalian ini ke antrean Cek Fisik?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-extrabold transition cursor-pointer">
                ↺ Batalkan Status Selesai (Cek Ulang)
            </button>
        </form>

    </div>
</div>

<script>
    function filterPengembalian(status, btn) {
        document.querySelectorAll('#filterTabsPengembalian .tab-btn').forEach(b => {
            b.classList.remove('bg-[#1C422E]', 'text-white');
            b.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600');
        });
        btn.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600');
        btn.classList.add('bg-[#1C422E]', 'text-white');

        document.querySelectorAll('.row-pengembalian').forEach(row => {
            if (status === 'Semua' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function bukaModalCek(data) {
        document.getElementById('modalJudulKode').textContent = '#' + data.kode;
        document.getElementById('modalNamaPenyewa').textContent = data.penyewa;
        document.getElementById('modalDaftarAlat').textContent = data.alat;
        document.getElementById('modalBatasKembali').textContent = data.jadwal || '-';

        document.getElementById('inputKondisiAlat').value = data.kondisi || 'Baik & Lengkap';
        document.getElementById('inputJenisDenda').value = data.jenis_denda || '';
        document.getElementById('inputNominalDenda').value = data.denda || 0;
        document.getElementById('inputCatatanKembali').value = data.catatan || '';

        const formProses = document.getElementById('formProsesPengembalian');
        formProses.action = '/halaman/operator/pengembalian/proses/' + data.id;

        const formReset = document.getElementById('formResetPengembalian');
        if (data.status === 'Selesai') {
            formReset.action = '/halaman/operator/pengembalian/reset/' + data.id;
            formReset.classList.remove('hidden');
        } else {
            formReset.classList.add('hidden');
        }

        document.getElementById('modalPengembalian').classList.remove('hidden');
    }

    function tutupModalCek() {
        document.getElementById('modalPengembalian').classList.add('hidden');
    }
</script>
@endsection