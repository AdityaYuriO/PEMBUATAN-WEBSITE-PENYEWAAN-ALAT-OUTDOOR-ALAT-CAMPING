@extends('layouts.owner')

@section('title', 'Tagihan Denda')
@section('header-title', 'Manajemen Tagihan Denda')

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
    @if ($errors->any())
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- KPI RINGKASAN DENDA -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Belum Dibayar</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $counts['menunggu_pembayaran'] }}</p>
            <p class="text-[11px] font-semibold text-slate-500 mt-0.5">
                Rp {{ number_format($nominalMenunggu, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Perlu Tinjak (Sengketa)</p>
            <p class="text-2xl font-extrabold text-orange-600 mt-1">{{ $counts['sengketa'] }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Keberatan dari penyewa</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lunas (Masuk Saldo)</p>
            <p class="text-2xl font-extrabold text-rimba-primary mt-1">{{ $counts['lunas'] }}</p>
            <p class="text-[11px] font-semibold text-emerald-700 mt-0.5">
                Rp {{ number_format($nominalLunas, 0, ',', '.') }}
            </p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Dibatalkan</p>
            <p class="text-2xl font-extrabold text-slate-500 mt-1">{{ $counts['dibatalkan'] }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Dihapus / diselesaikan</p>
        </div>
    </div>

    <!-- PANEL TABEL & FILTER -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Daftar Tagihan Denda Toko</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Denda otomatis tercatat dari pengembalian atau dapat ditambahkan manual. Pembayaran lunas langsung masuk 100% ke Saldo Rental.
                </p>
            </div>

            <button type="button" onclick="bukaModalTambah()"
                    class="px-4 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer shrink-0">
                + Catat Denda Baru
            </button>
        </div>

        <!-- TAB STATUS & FORM CARI -->
        <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3 pt-1">
            @php
                $tabs = [
                    'semua'               => 'Semua (' . $counts['semua'] . ')',
                    'menunggu_pembayaran' => 'Belum Bayar (' . $counts['menunggu_pembayaran'] . ')',
                    'sengketa'            => 'Sengketa (' . $counts['sengketa'] . ')',
                    'lunas'               => 'Lunas (' . $counts['lunas'] . ')',
                    'dibatalkan'          => 'Batal (' . $counts['dibatalkan'] . ')',
                ];
            @endphp

            <div class="flex items-center gap-1.5 flex-wrap">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('owner.denda', array_filter(['status' => $key === 'semua' ? null : $key, 'tipe' => $tipe === 'semua' ? null : $tipe, 'q' => $q ?: null])) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('owner.denda') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                @if ($status !== 'semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <select name="tipe" onchange="this.form.submit()"
                        class="h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:border-rimba-primary">
                    <option value="semua" {{ $tipe === 'semua' ? 'selected' : '' }}>Semua Tipe</option>
                    <option value="terlambat" {{ $tipe === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="rusak_ringan" {{ $tipe === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ $tipe === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                    <option value="hilang" {{ $tipe === 'hilang' ? 'selected' : '' }}>Hilang</option>
                </select>
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode / penyewa..."
                       class="h-10 w-full sm:w-52 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium focus:outline-none focus:border-rimba-primary">
                <button type="submit"
                        class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition cursor-pointer shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- TABEL -->
        @if ($dendas->isEmpty())
            <div class="py-12 text-center">
                <p class="text-sm font-extrabold text-slate-800">Tidak ada tagihan denda di kategori ini</p>
                <p class="text-xs text-slate-500 mt-1">Semua penyewaan aman terkendali tanpa tunggakan denda.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                            <th class="py-3 pr-4">Booking &amp; Penyewa</th>
                            <th class="py-3 px-4">Tipe &amp; Keterangan</th>
                            <th class="py-3 px-4">Nominal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 pl-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($dendas as $d)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 pr-4 align-top whitespace-nowrap">
                                    <a href="{{ route('owner.transaksi.detail', $d->transaksi_id) }}"
                                       class="font-extrabold text-rimba-primary hover:underline">
                                        {{ $d->kode_booking }}
                                    </a>
                                    <p class="font-bold text-slate-800 mt-0.5">{{ $d->nama_lengkap }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $d->created_fmt }}</p>
                                    @if ($d->wa_url && in_array($d->status, ['menunggu_pembayaran', 'sengketa'], true))
                                        <a href="{{ $d->wa_url }}" target="_blank" rel="noopener"
                                           class="inline-block mt-1 text-[11px] font-bold text-emerald-700 hover:underline">
                                            Ingatkan via WA ↗
                                        </a>
                                    @endif
                                </td>

                                <td class="py-4 px-4 align-top max-w-sm">
                                    <div class="flex items-start gap-3">
                                        @if ($d->foto_url)
                                            <a href="{{ $d->foto_url }}" target="_blank" class="shrink-0">
                                                <img src="{{ $d->foto_url }}" alt="Bukti denda"
                                                     class="w-12 h-12 rounded-xl object-cover border border-slate-200 hover:opacity-90 transition">
                                            </a>
                                        @endif
                                        <div class="min-w-0">
                                            <span class="inline-flex px-2 py-0.5 rounded-2xl border text-[10px] font-extrabold {{ $d->tipe_meta['badge'] }}">
                                                {{ $d->tipe_meta['label'] }}
                                            </span>
                                            <p class="text-slate-700 mt-1 leading-relaxed whitespace-pre-line">{{ $d->deskripsi }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <p class="text-sm font-extrabold text-slate-900">
                                        Rp {{ number_format($d->harga, 0, ',', '.') }}
                                    </p>
                                    @if ($d->status === 'lunas')
                                        <p class="text-[10px] font-bold text-emerald-700 mt-0.5">
                                            {{ $d->via_midtrans ? 'Via Midtrans' : 'Lunas Manual / Tunai' }}
                                        </p>
                                    @endif
                                </td>

                                <td class="py-4 px-4 align-top whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $d->status_meta['badge'] }}">
                                        {{ $d->status_meta['label'] }}
                                    </span>
                                </td>

                                <td class="py-4 pl-4 align-top text-right whitespace-nowrap">
                                    @if (in_array($d->status, ['menunggu_pembayaran', 'sengketa'], true))
                                        <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                            <form action="{{ route('owner.denda.lunas', $d->id) }}" method="POST"
                                                  onsubmit="return confirm('Tandai denda Rp {{ number_format($d->harga, 0, ',', '.') }} sebagai LUNAS (tunai/transfer langsung)? Nominal akan masuk ke Saldo Rental.')">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-[11px] font-extrabold transition cursor-pointer">
                                                    Tandai Lunas
                                                </button>
                                            </form>

                                            <button type="button"
                                                    data-action="{{ route('owner.denda.update', $d->id) }}"
                                                    data-kode="{{ $d->kode_booking }}"
                                                    data-tipe="{{ $d->tipe }}"
                                                    data-harga="{{ (int) round($d->harga) }}"
                                                    data-deskripsi="{{ $d->deskripsi }}"
                                                    data-status="{{ $d->status }}"
                                                    onclick="bukaModalEdit(this)"
                                                    class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rimba-soft text-slate-700 hover:text-rimba-primary text-[11px] font-bold transition cursor-pointer">
                                                {{ $d->status === 'sengketa' ? 'Selesaikan' : 'Revisi' }}
                                            </button>

                                            <form action="{{ route('owner.denda.batal', $d->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin membatalkan tagihan denda ini?')">
                                                @csrf
                                                <button type="submit"
                                                        class="px-2.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold transition cursor-pointer">
                                                    Batal
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[11px] font-semibold text-slate-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- ================= MODAL TAMBAH DENDA BARU ================= -->
    <div id="modalTambahDenda" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 bg-rimba-primary text-white flex items-center justify-between">
                <h3 class="text-sm sm:text-base font-extrabold">Catat Tagihan Denda Baru</h3>
                <button type="button" onclick="tutupModal('modalTambahDenda')"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-sm font-bold cursor-pointer">✕</button>
            </div>

            <form action="{{ route('owner.denda.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Pilih Transaksi / Booking *</label>
                    <select name="transaksi_id" required
                            class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        <option value="">-- Pilih Booking --</option>
                        @foreach ($transaksiOptions as $trx)
                            <option value="{{ $trx->id }}">
                                {{ $trx->kode_booking }} — {{ $trx->nama_lengkap }} ({{ str_replace('_', ' ', $trx->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Tipe Denda *</label>
                        <select name="tipe" required
                                class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
                            <option value="terlambat">Terlambat</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                            <option value="hilang">Barang Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Nominal Denda (Rp) *</label>
                        <input type="number" name="harga" min="1000" step="1000" required placeholder="50000"
                               class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Keterangan / Kronologi *</label>
                    <textarea name="deskripsi" rows="3" required
                              placeholder="Misal: Frame tenda nomor 3 bengkok / terlambat pengembalian 6 jam..."
                              class="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:border-rimba-primary"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Foto Bukti (Opsional)</label>
                    <input type="file" name="foto" accept="image/*"
                           class="w-full file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rimba-soft file:text-rimba-primary bg-slate-50 rounded-xl border border-slate-200 p-1.5">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" onclick="tutupModal('modalTambahDenda')"
                            class="h-11 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white font-extrabold shadow-sm cursor-pointer">
                        Simpan Tagihan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL REVISI / SELESAIKAN SENGKETA ================= -->
    <div id="modalEditDenda" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 bg-rimba-primary text-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold" id="editModalTitle">Revisi Tagihan Denda</h3>
                    <p class="text-[11px] text-emerald-200" id="editModalSubtitle"></p>
                </div>
                <button type="button" onclick="tutupModal('modalEditDenda')"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-sm font-bold cursor-pointer">✕</button>
            </div>

            <form id="formEditDenda" action="#" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-[11px] leading-relaxed">
                    Menyimpan revisi akan mengembalikan status denda menjadi <strong>Belum Dibayar</strong>. Jika nominal diubah, sesi pembayaran Midtrans lama otomatis diganti dengan nominal terbaru.
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Tipe Denda *</label>
                        <select name="tipe" id="editTipe" required
                                class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
                            <option value="terlambat">Terlambat</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                            <option value="hilang">Barang Hilang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Nominal Denda (Rp) *</label>
                        <input type="number" name="harga" id="editHarga" min="1000" step="1000" required
                               class="w-full h-10 px-3 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Keterangan / Hasil Keputusan *</label>
                    <textarea name="deskripsi" id="editDeskripsi" rows="4" required
                              class="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:border-rimba-primary"></textarea>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Ganti Foto Bukti (Opsional)</label>
                    <input type="file" name="foto" accept="image/*"
                           class="w-full file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rimba-soft file:text-rimba-primary bg-slate-50 rounded-xl border border-slate-200 p-1.5">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <button type="button" onclick="tutupModal('modalEditDenda')"
                            class="h-11 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white font-extrabold shadow-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function bukaModalTambah() {
            const modal = document.getElementById('modalTambahDenda');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function bukaModalEdit(btn) {
            const modal = document.getElementById('modalEditDenda');
            document.getElementById('formEditDenda').action = btn.dataset.action;
            document.getElementById('editModalTitle').textContent = btn.dataset.status === 'sengketa'
                ? 'Selesaikan Sengketa Denda'
                : 'Revisi Tagihan Denda';
            document.getElementById('editModalSubtitle').textContent = 'Booking ' + btn.dataset.kode;
            document.getElementById('editTipe').value = btn.dataset.tipe;
            document.getElementById('editHarga').value = btn.dataset.harga;
            document.getElementById('editDeskripsi').value = btn.dataset.deskripsi;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        ['modalTambahDenda', 'modalEditDenda'].forEach((id) => {
            document.getElementById(id)?.addEventListener('click', (e) => {
                if (e.target.id === id) tutupModal(id);
            });
        });
    </script>
@endpush
