<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Penarikan Dana — RimbaRent Super Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    {{-- ✅ Ganti path ini sesuai lokasi file navbar Super Admin kamu --}}
    @include('layouts.superadmin-sidebar')

    @php
        $headerAdminName = auth()->user()->name ?? 'Super Admin';
        $headerAdminInit = strtoupper(substr($headerAdminName, 0, 1));
        $totalBadge      = ($pendingVerifikasi ?? 0) + ($pendingKomplain ?? 0) + ($pendingPenarikan ?? 0);
    @endphp

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header (Desktop) -->
        <header class="hidden lg:flex bg-white border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none truncate">
                    Kelola Penarikan Dana Mitra
                </h1>
                <p class="text-[11px] font-medium text-slate-400 mt-1">
                    Proses pengajuan pencairan saldo, unggah bukti transfer, atau tolak dengan refund otomatis.
                </p>
            </div>

            <div class="flex items-center gap-3.5 shrink-0">
                <div class="relative w-9 h-9 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-500">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    @if ($totalBadge > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rimba-coral ring-2 ring-white"></span>
                    @endif
                </div>

                <div class="flex items-center gap-3 px-2 py-1">
                    <div class="text-right leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ $headerAdminName }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-sm">
                        {{ $headerAdminInit }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Judul Mobile -->
            <div class="lg:hidden">
                <h1 class="text-lg font-extrabold text-slate-900 tracking-tight">Kelola Penarikan Dana Mitra</h1>
                <p class="text-xs text-slate-500 mt-0.5">Proses pencairan saldo &amp; unggah bukti transfer.</p>
            </div>

            <!-- Alert Flash -->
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

            <!-- 4 KPI PENARIKAN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Antrian Baru (Diajukan)</p>
                    <p class="text-2xl font-extrabold text-amber-600 mt-1.5 tabular-nums">
                        Rp {{ number_format($totalDiajukan, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $counts['diajukan'] }} pengajuan menunggu</p>
                </div>

                <div class="bg-white rounded-2xl border border-blue-200 p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Sedang Diproses</p>
                    <p class="text-2xl font-extrabold text-blue-600 mt-1.5 tabular-nums">
                        Rp {{ number_format($totalDiproses, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">{{ $counts['diproses'] }} menunggu upload bukti</p>
                </div>

                <div class="bg-rimba-primary text-white rounded-2xl p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Total Sudah Ditransfer</p>
                    <p class="text-2xl font-extrabold mt-1.5 tabular-nums">
                        Rp {{ number_format($totalDicairkan, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-emerald-100/80 mt-1">{{ $counts['selesai'] }} pencairan selesai</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ditolak / Batal</p>
                    <p class="text-2xl font-extrabold text-slate-700 mt-1.5 tabular-nums">
                        {{ $counts['ditolak'] + $counts['dibatalkan'] }}
                    </p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Ditolak: {{ $counts['ditolak'] }} • Batal owner: {{ $counts['dibatalkan'] }}
                    </p>
                </div>
            </div>

            <!-- PANEL FILTER & TABEL -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-4 sm:p-6 space-y-5 shadow-sm">
                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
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
                            <a href="{{ route('superadmin.penarikan', array_filter(['status' => $key === 'semua' ? null : $key, 'q' => $q ?: null])) }}"
                               class="px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $status === $key ? 'bg-rimba-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <form action="{{ route('superadmin.penarikan') }}" method="GET" class="flex items-center gap-2">
                        @if ($status !== 'semua')
                            <input type="hidden" name="status" value="{{ $status }}">
                        @endif
                        <input type="text" name="q" value="{{ $q }}" placeholder="Cari WD / toko / bank / rek..."
                               class="h-10 w-full sm:w-60 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:border-rimba-primary">
                        <button type="submit"
                                class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold cursor-pointer shrink-0 transition">
                            Cari
                        </button>
                    </form>
                </div>

                @if ($penarikans->isEmpty())
                    <div class="py-12 text-center">
                        <p class="text-sm font-extrabold text-slate-800">Belum ada data penarikan pada kategori ini</p>
                        <p class="text-xs text-slate-500 mt-1">Pengajuan pencairan dari mitra rental akan otomatis muncul di sini.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                    <th class="py-3 pr-4">Kode &amp; Mitra</th>
                                    <th class="py-3 px-4">Rekening Tujuan</th>
                                    <th class="py-3 px-4 text-right">Nominal</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 pl-4 text-right">Aksi Admin</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs">
                                @foreach ($penarikans as $p)
                                    <tr class="hover:bg-slate-50/80 transition">
                                        <!-- Kode & Mitra -->
                                        <td class="py-4 pr-4 align-top whitespace-nowrap">
                                            <p class="font-extrabold text-slate-900 tabular-nums">{{ $p->kode }}</p>
                                            <p class="font-bold text-rimba-primary mt-0.5">{{ $p->nama_usaha }}</p>
                                            <p class="text-[11px] text-slate-400">
                                                Sisa saldo: Rp {{ number_format($p->rental_saldo, 0, ',', '.') }}
                                            </p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $p->created_fmt }}</p>
                                            @if ($p->diproses_fmt)
                                                <p class="text-[10px] font-semibold text-emerald-700 mt-0.5">Diproses: {{ $p->diproses_fmt }}</p>
                                            @endif
                                            @if ($p->wa_url)
                                                <a href="{{ $p->wa_url }}" target="_blank" rel="noopener"
                                                   class="inline-block mt-1 text-[11px] font-bold text-emerald-700 hover:underline">
                                                    Chat WA Mitra ↗
                                                </a>
                                            @endif
                                        </td>

                                        <!-- Rekening Tujuan -->
                                        <td class="py-4 px-4 align-top min-w-[230px]">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <span class="px-2 py-0.5 rounded-2xl bg-rimba-soft text-rimba-primary text-[10px] font-extrabold uppercase">
                                                    {{ $p->nama_bank }}
                                                </span>
                                                <span class="font-extrabold text-slate-900 tabular-nums">{{ $p->nomor_rekening }}</span>
                                                <button type="button"
                                                        onclick="salinRekening('{{ $p->nomor_rekening }}')"
                                                        class="px-2 py-0.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-[10px] font-bold transition cursor-pointer">
                                                    Salin
                                                </button>
                                            </div>
                                            <p class="text-[11px] text-slate-600 mt-1">a.n. <strong>{{ $p->pemilik_akun_bank }}</strong></p>

                                            @if ($p->catatan)
                                                <p class="text-[11px] text-slate-400 mt-1 italic">"{{ $p->catatan }}"</p>
                                            @endif
                                            @if ($p->catatan_admin)
                                                <p class="mt-1.5 px-2.5 py-1 rounded-2xl bg-slate-100 text-[11px] text-slate-700">
                                                    <strong>Catatan Admin:</strong> {{ $p->catatan_admin }}
                                                </p>
                                            @endif
                                        </td>

                                        <!-- Nominal -->
                                        <td class="py-4 px-4 align-top text-right whitespace-nowrap tabular-nums">
                                            <p class="text-sm font-extrabold text-slate-900">
                                                Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                            </p>
                                        </td>

                                        <!-- Status -->
                                        <td class="py-4 px-4 align-top whitespace-nowrap">
                                            <span class="inline-flex px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $p->status_meta['badge'] }}">
                                                {{ $p->status_meta['label'] }}
                                            </span>
                                        </td>

                                        <!-- Aksi Admin -->
                                        <td class="py-4 pl-4 align-top text-right whitespace-nowrap">
                                            @if (in_array($p->status, ['diajukan', 'diproses'], true))
                                                <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                                    @if ($p->status === 'diajukan')
                                                        <form action="{{ route('superadmin.penarikan.proses', $p->id) }}" method="POST"
                                                              onsubmit="return confirm('Tandai pengajuan {{ $p->kode }} sedang diproses?')">
                                                            @csrf
                                                            <button type="submit"
                                                                    class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-extrabold transition cursor-pointer">
                                                                Proses
                                                            </button>
                                                        </form>
                                                    @endif

                                                    <button type="button"
                                                            data-action="{{ route('superadmin.penarikan.selesai', $p->id) }}"
                                                            data-kode="{{ $p->kode }}"
                                                            data-toko="{{ $p->nama_usaha }}"
                                                            data-bank="{{ $p->nama_bank }}"
                                                            data-norek="{{ $p->nomor_rekening }}"
                                                            data-pemilik="{{ $p->pemilik_akun_bank }}"
                                                            data-nominal="Rp {{ number_format($p->jumlah, 0, ',', '.') }}"
                                                            onclick="bukaModalSelesai(this)"
                                                            class="px-3 py-1.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-[11px] font-extrabold transition cursor-pointer">
                                                        Selesai Transfer
                                                    </button>

                                                    <button type="button"
                                                            data-action="{{ route('superadmin.penarikan.tolak', $p->id) }}"
                                                            data-kode="{{ $p->kode }}"
                                                            data-toko="{{ $p->nama_usaha }}"
                                                            data-nominal="Rp {{ number_format($p->jumlah, 0, ',', '.') }}"
                                                            onclick="bukaModalTolak(this)"
                                                            class="px-2.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 text-[11px] font-bold transition cursor-pointer">
                                                        Tolak
                                                    </button>
                                                </div>
                                            @elseif ($p->bukti_url)
                                                <a href="{{ $p->bukti_url }}" target="_blank" rel="noopener"
                                                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-extrabold transition">
                                                    Lihat Bukti ↗
                                                </a>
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
            </section>
        </main>
    </div>

    <!-- ================= MODAL SELESAI TRANSFER (UPLOAD BUKTI) ================= -->
    <div id="modalSelesaiPenarikan" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-rimba-primary text-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold">Konfirmasi Transfer Selesai</h3>
                    <p class="text-[11px] text-emerald-200" id="selesaiSubtitle"></p>
                </div>
                <button type="button" onclick="tutupModal('modalSelesaiPenarikan')"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-sm font-bold cursor-pointer">✕</button>
            </div>

            <form id="formSelesaiPenarikan" action="#" method="POST" enctype="multipart/form-data" class="p-6 space-y-4 text-xs">
                @csrf

                <div class="p-3.5 rounded-2xl bg-rimba-soft/70 border border-emerald-200 space-y-1">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Tujuan:</span>
                        <strong class="text-slate-900 text-right" id="selesaiTujuan"></strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-500">Atas Nama:</span>
                        <strong class="text-slate-800 text-right" id="selesaiPemilik"></strong>
                    </div>
                    <div class="flex justify-between gap-2 pt-1.5 border-t border-emerald-200/80">
                        <span class="text-slate-600 font-bold">Nominal Transfer:</span>
                        <strong class="text-sm text-rimba-primary tabular-nums" id="selesaiNominal"></strong>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Upload Bukti Transfer *</label>
                    <input type="file" name="bukti_transfer" accept="image/*" required onchange="previewBukti(this)"
                           class="w-full file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rimba-primary file:text-white bg-slate-50 rounded-xl border border-slate-200 p-1.5">
                    <img id="previewBuktiImg" alt="Preview bukti transfer" class="hidden mt-3 w-full max-h-48 object-contain rounded-xl border border-slate-200 bg-slate-50">
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Catatan Admin (Opsional)</label>
                    <input type="text" name="catatan_admin" maxlength="300" placeholder="Misal: Ref transfer 2026122399812"
                           class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-rimba-primary">
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" onclick="tutupModal('modalSelesaiPenarikan')"
                            class="h-11 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white font-extrabold shadow-sm cursor-pointer">
                        Simpan &amp; Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL TOLAK PENGAJUAN (AUTO-REFUND) ================= -->
    <div id="modalTolakPenarikan" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-red-600 text-white flex items-center justify-between">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold">Tolak Pengajuan Penarikan</h3>
                    <p class="text-[11px] text-red-100" id="tolakSubtitle"></p>
                </div>
                <button type="button" onclick="tutupModal('modalTolakPenarikan')"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white text-sm font-bold cursor-pointer">✕</button>
            </div>

            <form id="formTolakPenarikan" action="#" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <div class="p-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-800 leading-relaxed">
                    Nominal <strong id="tolakNominal"></strong> akan otomatis dikembalikan penuh ke <strong>Saldo Siap Ditarik</strong> milik mitra.
                </div>

                <div>
                    <label class="block font-bold text-slate-700 mb-1.5">Alasan Penolakan *</label>
                    <textarea name="catatan_admin" rows="3" required minlength="5" maxlength="300"
                              placeholder="Misal: Nomor rekening tidak sesuai dengan nama pemilik akun / rekening tidak aktif..."
                              class="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:border-red-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <button type="button" onclick="tutupModal('modalTolakPenarikan')"
                            class="h-11 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="h-11 rounded-xl bg-red-600 hover:bg-red-700 text-white font-extrabold shadow-sm cursor-pointer">
                        Ya, Tolak &amp; Refund
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Salin Rekening -->
    <div id="toastCopy"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-bold shadow-xl">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span id="toastCopyText">Nomor rekening disalin</span>
    </div>

    <script>
        function bukaModalSelesai(btn) {
            document.getElementById('formSelesaiPenarikan').action = btn.dataset.action;
            document.getElementById('selesaiSubtitle').textContent = btn.dataset.kode + ' • ' + btn.dataset.toko;
            document.getElementById('selesaiTujuan').textContent   = btn.dataset.bank + ' — ' + btn.dataset.norek;
            document.getElementById('selesaiPemilik').textContent  = btn.dataset.pemilik;
            document.getElementById('selesaiNominal').textContent  = btn.dataset.nominal;

            const preview = document.getElementById('previewBuktiImg');
            preview.src = '';
            preview.classList.add('hidden');
            document.getElementById('formSelesaiPenarikan').reset();

            const modal = document.getElementById('modalSelesaiPenarikan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function bukaModalTolak(btn) {
            document.getElementById('formTolakPenarikan').action = btn.dataset.action;
            document.getElementById('tolakSubtitle').textContent = btn.dataset.kode + ' • ' + btn.dataset.toko;
            document.getElementById('tolakNominal').textContent  = btn.dataset.nominal;
            document.getElementById('formTolakPenarikan').reset();

            const modal = document.getElementById('modalTolakPenarikan');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function previewBukti(input) {
            const preview = document.getElementById('previewBuktiImg');
            if (!input.files || !input.files[0]) {
                preview.classList.add('hidden');
                return;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }

        let copyTimer = null;
        function salinRekening(norek) {
            const show = (msg) => {
                const toast = document.getElementById('toastCopy');
                document.getElementById('toastCopyText').textContent = msg;
                toast.classList.remove('opacity-0', 'translate-y-2');
                toast.classList.add('opacity-100', 'translate-y-0');
                clearTimeout(copyTimer);
                copyTimer = setTimeout(() => {
                    toast.classList.remove('opacity-100', 'translate-y-0');
                    toast.classList.add('opacity-0', 'translate-y-2');
                }, 2000);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(norek)
                    .then(() => show('No. rekening disalin: ' + norek))
                    .catch(() => show('Gagal menyalin otomatis'));
            } else {
                const ta = document.createElement('textarea');
                ta.value = norek;
                document.body.appendChild(ta);
                ta.select();
                document.execCommand('copy');
                ta.remove();
                show('No. rekening disalin: ' + norek);
            }
        }

        ['modalSelesaiPenarikan', 'modalTolakPenarikan'].forEach((id) => {
            document.getElementById(id)?.addEventListener('click', (e) => {
                if (e.target.id === id) tutupModal(id);
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                tutupModal('modalSelesaiPenarikan');
                tutupModal('modalTolakPenarikan');
            }
        });
    </script>
</body>
</html>
