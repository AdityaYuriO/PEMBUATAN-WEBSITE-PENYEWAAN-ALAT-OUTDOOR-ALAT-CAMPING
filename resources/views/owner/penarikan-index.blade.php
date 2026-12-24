@extends('layouts.owner')

@section('title', 'Penarikan Dana')
@section('header-title', 'Penarikan Dana & Pencairan Saldo')

@section('content')
    @php
        $saldoAktif = (int) round((float) $rental->saldo);
        $bisaTarik  = $saldoAktif >= $minPenarikan;
    @endphp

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

    <!-- 4 KPI SALDO & PENARIKAN -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-rimba-primary text-white rounded-2xl p-5 shadow-sm">
            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Saldo Siap Ditarik</p>
            <p class="text-2xl font-extrabold mt-1.5 tabular-nums">
                Rp {{ number_format($saldoAktif, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-emerald-100/80 mt-1">
                Min. tarik Rp {{ number_format($minPenarikan, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sedang Diproses</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1.5 tabular-nums">
                Rp {{ number_format($totalSedangProses, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">
                {{ $counts['diajukan'] + $counts['diproses'] }} pengajuan aktif
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Sudah Cair</p>
            <p class="text-2xl font-extrabold text-rimba-primary mt-1.5 tabular-nums">
                Rp {{ number_format($totalDicairkan, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">{{ $counts['selesai'] }} transfer selesai</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dana Tertahan (Escrow)</p>
            <p class="text-2xl font-extrabold text-rimba-coral mt-1.5 tabular-nums">
                Rp {{ number_format((float) $rental->pembayaran_tertunda, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-500 mt-1">Masuk saldo saat sewa selesai</p>
        </div>
    </div>

    <!-- DUA KOLOM: FORM PENGAJUAN & RIWAYAT -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

        <!-- FORM AJUKAN PENARIKAN -->
        <section class="xl:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Ajukan Penarikan Dana</h2>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                    Saldo akan ditahan saat pengajuan dikirim dan otomatis kembali jika kamu membatalkan atau pengajuan ditolak admin.
                </p>
            </div>

            @if (!$bisaTarik)
                <div class="p-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-800 leading-relaxed">
                    Saldo siap tarik saat ini belum mencapai batas minimum <strong>Rp {{ number_format($minPenarikan, 0, ',', '.') }}</strong>. Selesaikan pesanan aktif atau tagihan denda untuk menambah saldo.
                </div>
            @endif

            <form action="{{ route('owner.penarikan.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="font-bold text-slate-700">Nominal Penarikan (Rp) *</label>
                        <span class="text-[11px] font-semibold text-slate-400">
                            Maks: Rp {{ number_format($saldoAktif, 0, ',', '.') }}
                        </span>
                    </div>
                    <input type="number"
                           id="inputNominal"
                           name="nominal"
                           value="{{ old('nominal') }}"
                           min="{{ $minPenarikan }}"
                           max="{{ $saldoAktif }}"
                           step="1000"
                           required
                           {{ !$bisaTarik ? 'disabled' : '' }}
                           placeholder="Contoh: 100000"
                           class="w-full h-11 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-extrabold text-slate-900 tabular-nums focus:outline-none focus:border-rimba-primary disabled:opacity-60">

                    @if ($bisaTarik)
                        <div class="grid grid-cols-3 gap-1.5 mt-2">
                            <button type="button" onclick="isiNominal(0.25)"
                                    class="py-1.5 rounded-2xl bg-slate-100 hover:bg-rimba-soft text-slate-600 hover:text-rimba-primary text-[11px] font-bold transition cursor-pointer">
                                25%
                            </button>
                            <button type="button" onclick="isiNominal(0.5)"
                                    class="py-1.5 rounded-2xl bg-slate-100 hover:bg-rimba-soft text-slate-600 hover:text-rimba-primary text-[11px] font-bold transition cursor-pointer">
                                50%
                            </button>
                            <button type="button" onclick="isiNominal(1)"
                                    class="py-1.5 rounded-2xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-extrabold transition cursor-pointer">
                                Tarik Semua
                            </button>
                        </div>
                    @endif
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Bank / E-Wallet Tujuan *</label>
                    <input type="text" name="nama_bank" list="daftarBank" value="{{ old('nama_bank', $defaultBank) }}"
                           required {{ !$bisaTarik ? 'disabled' : '' }}
                           placeholder="Contoh: BCA, BRI, Mandiri, BNI, Dana"
                           class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary disabled:opacity-60">
                    <datalist id="daftarBank">
                        <option value="BCA">
                        <option value="BRI">
                        <option value="Mandiri">
                        <option value="BNI">
                        <option value="BSI">
                        <option value="CIMB Niaga">
                        <option value="SeaBank">
                        <option value="Bank Jago">
                        <option value="GoPay">
                        <option value="OVO">
                        <option value="DANA">
                    </datalist>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nomor Rekening / E-Wallet *</label>
                    <input type="text" name="no_rekening" value="{{ old('no_rekening', $defaultNoRek) }}"
                           required {{ !$bisaTarik ? 'disabled' : '' }}
                           placeholder="Contoh: 1234567890"
                           class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 tabular-nums focus:outline-none focus:border-rimba-primary disabled:opacity-60">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Nama Pemilik Rekening *</label>
                    <input type="text" name="nama_rekening" value="{{ old('nama_rekening', $defaultNamaRek) }}"
                           required {{ !$bisaTarik ? 'disabled' : '' }}
                           placeholder="Sesuai buku tabungan / akun e-wallet"
                           class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-800 focus:outline-none focus:border-rimba-primary disabled:opacity-60">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Catatan (Opsional)</label>
                    <textarea name="catatan" rows="2" {{ !$bisaTarik ? 'disabled' : '' }}
                              placeholder="Misal: Pencairan pendapatan minggu ke-4 Desember"
                              class="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:border-rimba-primary disabled:opacity-60">{{ old('catatan') }}</textarea>
                </div>

                <button type="submit" {{ !$bisaTarik ? 'disabled' : '' }}
                        class="w-full h-11 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover disabled:bg-slate-200 disabled:text-slate-400 text-white text-xs font-extrabold shadow-sm transition cursor-pointer disabled:cursor-not-allowed">
                    Ajukan Pencairan Saldo
                </button>
            </form>
        </section>

        <!-- RIWAYAT PENARIKAN -->
        <section class="xl:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Riwayat Penarikan Dana</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pantau status transfer &amp; unduh bukti transfer dari Super Admin.</p>
                </div>

                <form action="{{ route('owner.penarikan') }}" method="GET" class="flex items-center gap-2">
                    @if ($status !== 'semua')
                        <input type="hidden" name="status" value="{{ $status }}">
                    @endif
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode / bank / rek..."
                           class="h-10 w-full sm:w-52 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:border-rimba-primary">
                    <button type="submit"
                            class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold cursor-pointer shrink-0">
                        Cari
                    </button>
                </form>
            </div>

            @php
                $tabs = [
                    'semua'      => 'Semua (' . $counts['semua'] . ')',
                    'diajukan'   => 'Diajukan (' . $counts['diajukan'] . ')',
                    'diproses'   => 'Diproses (' . $counts['diproses'] . ')',
                    'selesai'    => 'Selesai (' . $counts['selesai'] . ')',
                    'ditolak'    => 'Ditolak (' . $counts['ditolak'] . ')',
                    'dibatalkan' => 'Batal (' . $counts['dibatalkan'] . ')',
                ];
            @endphp

            <div class="flex items-center gap-1.5 flex-wrap">
                @foreach ($tabs as $key => $label)
                    <a href="{{ route('owner.penarikan', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $q ?: null])) }}"
                       class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </div>

            @if ($penarikans->isEmpty())
                <div class="py-12 text-center">
                    <p class="text-sm font-extrabold text-slate-800">Belum ada riwayat penarikan</p>
                    <p class="text-xs text-slate-500 mt-1">Pengajuan pencairan saldo yang kamu kirim akan tampil di sini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                <th class="py-3 pr-4">Kode &amp; Waktu</th>
                                <th class="py-3 px-4">Rekening Tujuan</th>
                                <th class="py-3 px-4 text-right">Nominal</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 pl-4 text-right">Aksi / Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            @foreach ($penarikans as $p)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="py-4 pr-4 align-top whitespace-nowrap">
                                        <p class="font-extrabold text-slate-900 tabular-nums">{{ $p->kode }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_fmt }}</p>
                                        @if ($p->diproses_fmt)
                                            <p class="text-[10px] font-semibold text-emerald-700 mt-0.5">Diproses: {{ $p->diproses_fmt }}</p>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4 align-top">
                                        <p class="font-extrabold text-slate-800">{{ $p->nama_bank }} — <span class="tabular-nums">{{ $p->no_rekening }}</span></p>
                                        <p class="text-[11px] text-slate-500">a.n. {{ $p->nama_rekening }}</p>
                                        @if ($p->catatan)
                                            <p class="text-[11px] text-slate-400 mt-1 italic">"{{ $p->catatan }}"</p>
                                        @endif
                                        @if ($p->catatan_admin)
                                            <p class="mt-1.5 px-2.5 py-1 rounded-2xl bg-slate-100 text-[11px] text-slate-700">
                                                <strong>Catatan Admin:</strong> {{ $p->catatan_admin }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="py-4 px-4 align-top text-right whitespace-nowrap tabular-nums">
                                        <p class="text-sm font-extrabold text-slate-900">
                                            Rp {{ number_format($p->nominal, 0, ',', '.') }}
                                        </p>
                                    </td>

                                    <td class="py-4 px-4 align-top whitespace-nowrap">
                                        <span class="inline-flex px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $p->status_meta['badge'] }}">
                                            {{ $p->status_meta['label'] }}
                                        </span>
                                    </td>

                                    <td class="py-4 pl-4 align-top text-right whitespace-nowrap">
                                        @if ($p->status === 'diajukan')
                                            <form action="{{ route('owner.penarikan.batal', $p->id) }}" method="POST"
                                                  onsubmit="return confirm('Batalkan pengajuan {{ $p->kode }} sebesar Rp {{ number_format($p->nominal, 0, ',', '.') }}? Saldo akan dikembalikan ke toko.')">
                                                @csrf
                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-[11px] font-bold transition cursor-pointer">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @elseif ($p->bukti_url)
                                            <a href="{{ $p->bukti_url }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-extrabold transition">
                                                Bukti Transfer ↗
                                            </a>
                                        @else
                                            <span class="text-[11px] text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        function isiNominal(rasio) {
            const input = document.getElementById('inputNominal');
            if (!input || input.disabled) return;

            const saldo = {{ $saldoAktif }};
            const min   = {{ $minPenarikan }};
            let hasil   = Math.floor(saldo * rasio);
            if (rasio < 1) {
                hasil = Math.floor(hasil / 1000) * 1000;
            }
            if (hasil < min) hasil = min;
            if (hasil > saldo) hasil = saldo;

            input.value = hasil;
        }
    </script>
@endpush
