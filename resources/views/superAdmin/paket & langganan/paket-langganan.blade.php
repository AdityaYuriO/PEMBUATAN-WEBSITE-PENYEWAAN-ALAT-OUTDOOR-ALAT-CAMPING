<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paket & Langganan — RimbaRent</title>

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
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden selection:bg-rimba-coral selection:text-white">

    @include('layouts.superadmin-sidebar')

    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Bar -->
        <header class="bg-white/95 backdrop-blur border-b border-stone-200/80 px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="min-w-0">
                <p class="text-xs font-semibold text-stone-900 truncate">Paket & Langganan</p>
                <p class="text-[11px] text-stone-400 hidden sm:block">Kelola paket mitra dan masa aktif langganan</p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-8 h-8 rounded-full bg-rimba-primary text-white font-bold text-[11px] flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-semibold text-stone-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                    <p class="text-[11px] text-stone-400">Administrator</p>
                </div>
            </div>
        </header>

        <main class="p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6">

            <!-- Alert Flash -->
            @if (session('success'))
                <div class="flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="flex items-center gap-2.5 px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="px-4 py-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium space-y-1">
                    @foreach ($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Page Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-stone-200">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-stone-900 tracking-tight">Paket & Langganan</h1>
                    <p class="text-xs text-stone-500 mt-1">Atur harga bulanan, batas produk, komisi transaksi, slot iklan, dan langganan mitra aktif.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <button type="button" id="btn-open-assign"
                        class="h-9 px-4 rounded-2xl bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 text-xs font-semibold transition cursor-pointer">
                        + Aktifkan Langganan Mitra
                    </button>
                    <a href="{{ route('superAdmin.tambahPaket') }}"
                        class="inline-flex items-center h-9 px-4 rounded-2xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-semibold shadow-sm transition">
                        + Tambah Paket
                    </a>
                </div>
            </div>

            <!-- 4 Kartu Statistik -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl border border-stone-200/90 p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Total Paket</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular">{{ $totalPaket }}</p>
                    <p class="text-[11px] text-stone-500 mt-1">Tersedia di database</p>
                </div>

                <div class="bg-white rounded-xl border border-stone-200/90 p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Mitra Berlangganan</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular">{{ $totalSubscriberAktif }}</p>
                    <p class="text-[11px] text-emerald-700 font-medium mt-1">Status aktif</p>
                </div>

                <div class="bg-white rounded-xl border border-stone-200/90 p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Lencana Aktif</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular">{{ $paketBerlencana }}</p>
                    <p class="text-[11px] text-stone-500 mt-1">Paket unggulan</p>
                </div>

                <div class="bg-white rounded-xl border border-stone-200/90 p-5 shadow-sm">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-stone-400">Tagihan Aktif / Bln</p>
                    <p class="text-2xl font-bold text-stone-900 mt-1.5 tabular">
                        Rp {{ number_format($totalTagihanAktif, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-stone-500 mt-1">Dari langganan aktif</p>
                </div>
            </div>

            <!-- Grid Kartu Paket -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-stone-900">Daftar Paket</h2>
                    <span class="text-xs text-stone-400 tabular">{{ $pakets->count() }} paket</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                    @forelse ($pakets as $paket)
                        @php
                            $komisiText = rtrim(rtrim(number_format((float) $paket->komisi, 2, ',', '.'), '0'), ',');
                            $fiturList = is_array($paket->fitur) ? $paket->fitur : [];
                            $isUnggulan = $paket->lencana === 'aktif';
                        @endphp

                        <article class="flex flex-col bg-white rounded-xl border {{ $isUnggulan ? 'border-rimba-primary ring-1 ring-rimba-primary/20' : 'border-stone-200/90' }} shadow-sm overflow-hidden">
                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="text-base font-bold text-stone-900">{{ $paket->name }}</h3>
                                    @if ($isUnggulan)
                                        <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-rimba-soft text-rimba-primary border border-emerald-200 text-[10px] font-bold">
                                            Lencana Aktif
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-3 flex items-baseline gap-1">
                                    <span class="text-2xl font-extrabold text-stone-900 tabular">
                                        Rp {{ number_format((float) $paket->harga_bulanan, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs text-stone-400 font-medium">/bulan</span>
                                </div>

                                <div class="mt-4 grid grid-cols-3 gap-2 py-3 px-3 rounded-2xl bg-stone-50 border border-stone-200/70 text-center">
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase text-stone-400">Produk</p>
                                        <p class="text-xs font-bold text-stone-900 mt-0.5 tabular">{{ $paket->max_produk }}</p>
                                    </div>
                                    <div class="border-x border-stone-200/70">
                                        <p class="text-[10px] font-semibold uppercase text-stone-400">Komisi</p>
                                        <p class="text-xs font-bold text-stone-900 mt-0.5 tabular">{{ $komisiText }}%</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-semibold uppercase text-stone-400">Iklan</p>
                                        <p class="text-xs font-bold text-stone-900 mt-0.5 tabular">{{ $paket->slot_iklan }}</p>
                                    </div>
                                </div>

                                <ul class="mt-4 space-y-2 text-xs text-stone-600 flex-1">
                                    @foreach ($fiturList as $fitur)
                                        <li class="flex items-start gap-2">
                                            <svg class="w-4 h-4 shrink-0 text-rimba-primary mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            <span>{{ $fitur }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="mt-5 pt-4 border-t border-stone-100 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-medium text-stone-400 tabular">
                                        {{ $paket->subscriber_aktif_count }} mitra aktif
                                    </span>

                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('superAdmin.editPaket', $paket->id) }}"
                                            class="h-8 px-3 rounded-2xl bg-stone-50 hover:bg-stone-100 border border-stone-200 text-xs font-semibold text-stone-700 inline-flex items-center transition">
                                            Edit
                                        </a>
                                        <button type="button"
                                            class="js-open-delete h-8 px-3 rounded-2xl bg-white hover:bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 transition cursor-pointer"
                                            data-url="{{ route('superAdmin.destroyPaket', $paket->id) }}"
                                            data-name="{{ $paket->name }}">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="md:col-span-3 bg-white rounded-xl border border-dashed border-stone-300 p-10 text-center">
                            <p class="text-sm font-bold text-stone-700">Belum ada paket langganan</p>
                            <p class="text-xs text-stone-500 mt-1">Tambahkan paket pertama atau jalankan <code>PaketLanggananSeeder</code>.</p>
                            <a href="{{ route('superAdmin.tambahPaket') }}" class="mt-4 inline-flex items-center h-9 px-4 rounded-2xl bg-rimba-primary text-white text-xs font-semibold">
                                + Tambah Paket
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- Tabel Langganan Mitra (owner_langganan) -->
            <section class="bg-white rounded-xl border border-stone-200/90 shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Langganan Mitra</h2>
                        <p class="text-[11px] text-stone-400 mt-0.5">Riwayat dan masa aktif paket yang dipakai setiap usaha rental</p>
                    </div>
                    <span class="text-xs font-medium text-stone-400 tabular">{{ $ownerLangganans->count() }} data</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-stone-100 bg-stone-50/70 text-[10px] font-bold text-stone-400 uppercase tracking-wider">
                                <th class="px-5 py-3">Mitra & Owner</th>
                                <th class="px-5 py-3">Paket</th>
                                <th class="px-5 py-3">Periode</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 text-xs">
                            @forelse ($ownerLangganans as $row)
                                <tr class="hover:bg-stone-50/70 transition">
                                    <td class="px-5 py-3.5">
                                        <p class="font-bold text-stone-900">{{ $row->rental->nama_usaha ?? '-' }}</p>
                                        <p class="text-[11px] text-stone-400 mt-0.5">
                                            {{ $row->rental->kode_rental ?? '-' }} • {{ $row->owner->nama_lengkap ?? '-' }}
                                        </p>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <p class="font-semibold text-stone-800">{{ $row->paketLangganan->name ?? '-' }}</p>
                                        @if ($row->paketLangganan)
                                            <p class="text-[11px] text-stone-400 tabular">
                                                Rp {{ number_format((float) $row->paketLangganan->harga_bulanan, 0, ',', '.') }}/bln
                                            </p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-stone-600 tabular whitespace-nowrap">
                                        {{ $row->mulai ? \Carbon\Carbon::parse($row->mulai)->format('d M Y') : '-' }}
                                        —
                                        {{ $row->berakhir ? \Carbon\Carbon::parse($row->berakhir)->format('d M Y') : '-' }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if ($row->status === 'aktif')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-stone-100 text-stone-600 border border-stone-200 text-[11px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-stone-400"></span>
                                                Non-Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="{{ route('superAdmin.toggleOwnerLangganan', $row->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="h-8 px-3 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-[11px] font-semibold text-stone-700 transition cursor-pointer">
                                                {{ $row->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-10 text-center text-stone-400 font-medium">
                                        Belum ada data langganan mitra di tabel <code>owner_langganan</code>.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <!-- Modal Konfirmasi Hapus Paket -->
    <div id="modal-delete" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-xl border border-stone-200 shadow-xl w-full max-w-md p-6 space-y-4">
            <div class="space-y-1.5">
                <h3 class="text-base font-bold text-stone-900">Hapus paket ini?</h3>
                <p id="delete-desc" class="text-xs text-stone-500 leading-relaxed"></p>
            </div>

            <form id="delete-form" method="POST" action="" class="flex items-center justify-end gap-2.5 pt-2">
                @csrf
                @method('DELETE')
                <button type="button" id="btn-cancel-delete" class="h-9 px-4 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 text-xs font-semibold text-stone-700 cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="h-9 px-4 rounded-2xl bg-rose-600 hover:bg-rose-700 text-xs font-semibold text-white cursor-pointer">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Aktifkan Langganan Mitra -->
    <div id="modal-assign" class="fixed inset-0 z-50 hidden items-center justify-center bg-stone-950/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-xl border border-stone-200 shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900">Aktifkan Langganan Mitra</h3>
                <button type="button" id="btn-close-assign" class="text-stone-400 hover:text-stone-700 cursor-pointer" aria-label="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @if ($rentalsAktif->isEmpty() || $pakets->isEmpty())
                <div class="p-6 space-y-4">
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Pastikan sudah ada minimal 1 <strong>mitra berstatus aktif</strong> (di-ACC dari Verifikasi Mitra) dan 1 <strong>paket langganan</strong> terlebih dahulu.
                    </p>
                    <div class="flex justify-end">
                        <button type="button" id="btn-close-assign-alt" class="h-9 px-4 rounded-2xl border border-stone-200 text-xs font-semibold text-stone-700 cursor-pointer">
                            Mengerti
                        </button>
                    </div>
                </div>
            @else
                <form action="{{ route('superAdmin.storeOwnerLangganan') }}" method="POST" class="p-6 space-y-4 text-xs">
                    @csrf

                    <div class="space-y-1.5">
                        <label for="rental_id" class="block font-semibold text-stone-700">Mitra Rental (Aktif)</label>
                        <select id="rental_id" name="rental_id" required class="w-full h-10 px-3 rounded-2xl border border-stone-200 bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                            @foreach ($rentalsAktif as $r)
                                <option value="{{ $r->id }}">
                                    {{ $r->nama_usaha }} — {{ $r->owner->nama_lengkap ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="paket_langganan_id" class="block font-semibold text-stone-700">Pilih Paket</label>
                        <select id="paket_langganan_id" name="paket_langganan_id" required class="w-full h-10 px-3 rounded-2xl border border-stone-200 bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                            @foreach ($pakets as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->name }} — Rp {{ number_format((float) $p->harga_bulanan, 0, ',', '.') }}/bln
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-1.5">
                            <label for="mulai" class="block font-semibold text-stone-700">Tanggal Mulai</label>
                            <input type="date" id="mulai" name="mulai" value="{{ now()->toDateString() }}" required
                                class="w-full h-10 px-3 rounded-2xl border border-stone-200 bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        </div>

                        <div class="space-y-1.5">
                            <label for="durasi_bulan" class="block font-semibold text-stone-700">Durasi (Bulan)</label>
                            <input type="number" id="durasi_bulan" name="durasi_bulan" value="1" min="1" max="24" required
                                class="w-full h-10 px-3 rounded-2xl border border-stone-200 bg-white tabular focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-2">
                        <button type="button" id="btn-cancel-assign" class="h-9 px-4 rounded-2xl border border-stone-200 bg-white hover:bg-stone-50 font-semibold text-stone-700 cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="h-9 px-4 rounded-2xl bg-rimba-primary hover:bg-rimba-dark font-semibold text-white cursor-pointer">
                            Aktifkan
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <script>
        const modalDelete = document.getElementById('modal-delete');
        const deleteForm = document.getElementById('delete-form');
        const deleteDesc = document.getElementById('delete-desc');

        const closeDelete = () => {
            modalDelete.classList.add('hidden');
            modalDelete.classList.remove('flex');
        };

        document.querySelectorAll('.js-open-delete').forEach((btn) => {
            btn.addEventListener('click', () => {
                deleteForm.action = btn.dataset.url;
                deleteDesc.textContent = `Paket "${btn.dataset.name}" akan dihapus permanen dari database.`;
                modalDelete.classList.remove('hidden');
                modalDelete.classList.add('flex');
            });
        });

        document.getElementById('btn-cancel-delete')?.addEventListener('click', closeDelete);
        modalDelete.addEventListener('click', (e) => { if (e.target === modalDelete) closeDelete(); });

        const modalAssign = document.getElementById('modal-assign');
        const closeAssign = () => {
            modalAssign.classList.add('hidden');
            modalAssign.classList.remove('flex');
        };

        document.getElementById('btn-open-assign')?.addEventListener('click', () => {
            modalAssign.classList.remove('hidden');
            modalAssign.classList.add('flex');
        });
        ['btn-close-assign', 'btn-close-assign-alt', 'btn-cancel-assign'].forEach((id) => {
            document.getElementById(id)?.addEventListener('click', closeAssign);
        });
        modalAssign.addEventListener('click', (e) => { if (e.target === modalAssign) closeAssign(); });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeDelete();
                closeAssign();
            }
        });
    </script>
</body>
</html>
