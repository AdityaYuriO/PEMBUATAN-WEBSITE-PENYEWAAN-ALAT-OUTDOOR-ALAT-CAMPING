@extends('layouts.owner')

@section('title', 'Kelola Alat')
@section('header-title', 'Kelola Alat & Stok Rental')

@section('content')

    <!-- ================= FLASH MESSAGES & VALIDASI ================= -->
    @if (session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-xs font-semibold text-emerald-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="opacity-60 hover:opacity-100 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-xs font-semibold text-rose-800 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-rose-500 shrink-0"></span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="opacity-60 hover:opacity-100 font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-xs text-rose-800 space-y-1">
            <p class="font-extrabold">Periksa kembali data alat yang diisi:</p>
            <ul class="list-disc list-inside space-y-0.5 font-medium">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- ================= BANNER KUOTA LANGGANAN ================= -->
    @php
        $limitProduk = $maxProdukInfo['limit'];
        $persenKuota = $limitProduk ? min(100, (int) round(($totalAlat / $limitProduk) * 100)) : 0;
    @endphp
    <div class="rounded-2xl bg-rimba-primary text-white p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-sm">
        <div class="space-y-1.5 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-emerald-100 text-[10px] font-bold uppercase tracking-wider">
                    {{ $langgananAktif && $langgananAktif->paket ? 'Paket ' . $langgananAktif->paket->name : 'Mode Reguler' }}
                </span>
                @if ($kuotaPenuh)
                    <span class="px-2.5 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">
                        Kuota Penuh
                    </span>
                @endif
            </div>

            <p class="text-xs sm:text-sm font-semibold text-emerald-50">
                @if ($limitProduk)
                    Terpakai <strong>{{ $totalAlat }}</strong> dari <strong>{{ $limitProduk }}</strong> kuota jenis alat di paket Anda.
                @elseif ($langgananAktif && $langgananAktif->paket)
                    Kuota produk paket Anda: <strong>{{ $maxProdukInfo['label'] }}</strong> (saat ini {{ $totalAlat }} alat terdaftar).
                @else
                    Belum ada paket langganan aktif. Aktifkan paket untuk mendapatkan batas kuota dan lencana mitra.
                @endif
            </p>

            @if ($limitProduk)
                <div class="w-full max-w-md h-2 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-300 {{ $persenKuota >= 90 ? 'bg-rimba-coral' : 'bg-emerald-400' }}"
                         style="width: {{ $persenKuota }}%"></div>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            @if (Route::has('owner.langganan.index'))
                <a href="{{ route('owner.langganan.index') }}"
                   class="px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/20 text-white text-xs font-bold transition">
                    {{ $kuotaPenuh ? 'Upgrade Paket' : 'Lihat Paket' }}
                </a>
            @endif

            <button type="button"
                    onclick="bukaModalTambah()"
                    @disabled($kuotaPenuh)
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-extrabold shadow-sm transition
                           {{ $kuotaPenuh
                               ? 'bg-slate-400/50 text-white/70 cursor-not-allowed'
                               : 'bg-rimba-coral hover:bg-rimba-coralHover text-white cursor-pointer' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Tambah Alat</span>
            </button>
        </div>
    </div>

    <!-- ================= KARTU RINGKASAN ================= -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jenis Alat</p>
            <p class="text-2xl font-extrabold text-rimba-primary mt-1.5">{{ number_format($totalAlat) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Total item di katalog</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Unit Stok</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ number_format($totalStok) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi seluruh unit</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Tersedia</p>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">{{ number_format($alatTersedia) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Siap tampil & disewa</p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Item Paket</p>
            <p class="text-2xl font-extrabold text-rimba-coral mt-1.5">{{ number_format($alatPaket) }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Tipe bundling / paket</p>
        </div>
    </div>

    <!-- ================= FILTER & PENCARIAN ================= -->
    <section class="rounded-3xl bg-white border border-slate-200/80 p-5 shadow-2xs">
        <form action="{{ route('owner.alat') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-4">
                <label class="sr-only" for="filterQ">Cari Alat</label>
                <div class="relative">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input id="filterQ"
                           type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Cari nama alat atau deskripsi..."
                           class="w-full h-10 pl-10 pr-4 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                </div>
            </div>

            <div class="lg:col-span-3">
                <select name="kategori_id"
                        class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 bg-white">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" @selected((string) request('kategori_id') === (string) $kat->id)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <select name="status"
                        class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 bg-white">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $val => $label)
                        <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-1">
                <select name="paket"
                        class="w-full h-10 px-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-700 focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 bg-white">
                    <option value="">Tipe</option>
                    @foreach ($paketOptions as $val => $label)
                        <option value="{{ $val }}" @selected(request('paket') === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition cursor-pointer">
                    Filter
                </button>
                @if (request()->hasAny(['q', 'kategori_id', 'status', 'paket']))
                    <a href="{{ route('owner.alat') }}"
                       class="h-10 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold flex items-center justify-center transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </section>

    <!-- ================= TABEL DAFTAR ALAT ================= -->
    <section class="rounded-3xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Daftar Alat Rental</h3>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan {{ $produks->count() }} dari {{ $produks->total() }} alat.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Alat</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5">Harga / Hari</th>
                        <th class="px-4 py-3.5">Stok & Jeda</th>
                        <th class="px-4 py-3.5">Tipe</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($produks as $item)
                        @php
                            $fotoUrl = null;
                            if (!empty($item->foto)) {
                                $fotoUrl = \Illuminate\Support\Str::startsWith($item->foto, ['http://', 'https://'])
                                    ? $item->foto
                                    : asset('storage/' . ltrim($item->foto, '/'));
                            }

                            $katWarna = ($item->kategori && preg_match('/^#[0-9a-fA-F]{3,6}$/', (string) $item->kategori->warna))
                                ? $item->kategori->warna
                                : '#1565D8';

                            $isTersedia = $item->status === \App\Http\Controllers\OwnerAlatController::STATUS_TERSEDIA;
                            $isPaket    = $item->paket === \App\Http\Controllers\OwnerAlatController::PAKET_BUNDLING;

                            $payload = [
                                'id'          => $item->id,
                                'nama_produk' => $item->nama_produk,
                                'kategori_id' => $item->kategori_id,
                                'harga'       => (float) $item->harga,
                                'stok'        => (int) $item->stok,
                                'jeda'        => (int) ($item->jeda ?? 0),
                                'paket'       => $item->paket,
                                'status'      => $item->status,
                                'deskripsi'   => $item->deskripsi ?? '',
                                'foto_url'    => $fotoUrl,
                                'update_url'  => route('owner.alat.update', $item->id),
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <!-- Foto + Nama Alat -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5 min-w-[230px]">
                                    <div class="w-14 h-14 rounded-2xl bg-rimba-soft border border-slate-200/70 overflow-hidden shrink-0 flex items-center justify-center">
                                        @if ($fotoUrl)
                                            <img src="{{ $fotoUrl }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-rimba-primary/40" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5z" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-extrabold text-slate-900 truncate">{{ $item->nama_produk }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5 line-clamp-1">
                                            {{ $item->deskripsi ?: 'Belum ada deskripsi.' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if ($item->kategori)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">
                                        <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $katWarna }}"></span>
                                        {{ $item->kategori->nama_kategori }}
                                    </span>
                                @else
                                    <span class="text-slate-400 italic">Tanpa Kategori</span>
                                @endif
                            </td>

                            <!-- Harga -->
                            <td class="px-4 py-4 font-extrabold text-rimba-primary whitespace-nowrap">
                                Rp {{ number_format((float) $item->harga, 0, ',', '.') }}
                            </td>

                            <!-- Stok & Jeda -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <p class="font-bold {{ $item->stok <= 0 ? 'text-rose-600' : 'text-slate-800' }}">
                                    {{ $item->stok }} unit
                                </p>
                                <p class="text-[10px] text-slate-400 mt-0.5">
                                    Jeda: {{ (int) ($item->jeda ?? 0) }} hari
                                </p>
                            </td>

                            <!-- Tipe Paket / Satuan -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $isPaket ? 'bg-orange-50 text-rimba-coral' : 'bg-rimba-soft text-rimba-primary' }}">
                                    {{ $isPaket ? 'Paket' : 'Satuan' }}
                                </span>
                            </td>

                            <!-- Status (Toggle Cepat) -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <form action="{{ route('owner.alat.toggle-status', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Klik untuk ubah status"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border text-[11px] font-bold transition cursor-pointer
                                                   {{ $isTersedia
                                                       ? 'bg-emerald-50 border-emerald-200 text-emerald-700 hover:bg-emerald-100'
                                                       : 'bg-slate-100 border-slate-200 text-slate-600 hover:bg-slate-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $isTersedia ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $isTersedia ? 'Tersedia' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>

                            <!-- Aksi Edit & Hapus -->
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            data-produk="{{ json_encode($payload) }}"
                                            onclick="bukaModalEdit(this)"
                                            class="px-3 py-1.5 rounded-2xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-[11px] font-bold transition cursor-pointer">
                                        Edit
                                    </button>
                                    <button type="button"
                                            data-nama="{{ $item->nama_produk }}"
                                            data-url="{{ route('owner.alat.destroy', $item->id) }}"
                                            onclick="bukaModalHapus(this)"
                                            class="px-3 py-1.5 rounded-2xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-sm font-bold text-slate-700">Belum ada data alat yang sesuai.</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    {{ request()->hasAny(['q', 'kategori_id', 'status', 'paket']) ? 'Coba ubah atau reset filter pencarian Anda.' : 'Klik tombol "Tambah Alat" untuk mulai mengisi katalog toko.' }}
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($produks->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $produks->links() }}
            </div>
        @endif
    </section>

    <!-- ================= MODAL TAMBAH / EDIT ALAT ================= -->
    <div id="modalFormAlat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden relative">
            <div class="h-2.5 bg-rimba-primary w-full shrink-0"></div>

            <!-- Header Modal -->
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div>
                    <h3 id="modalAlatTitle" class="text-base sm:text-lg font-extrabold text-rimba-primary">Tambah Alat Baru</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Lengkapi detail alat yang akan tampil di katalog penyewa.</p>
                </div>
                <button type="button" onclick="tutupModalAlat()"
                        class="w-8 h-8 rounded-full border border-slate-200 hover:bg-slate-50 text-slate-500 text-sm font-bold flex items-center justify-center transition cursor-pointer">
                    ✕
                </button>
            </div>

            <!-- Form Body -->
            <form id="formAlat" action="{{ route('owner.alat.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 overflow-y-auto px-6 py-5 space-y-4">
                @csrf
                <input type="hidden" name="_method" id="formAlatMethod" value="PUT" disabled>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Nama Produk -->
                    <div class="sm:col-span-2">
                        <label for="inputNama" class="block text-[11px] font-bold text-slate-700 mb-1.5">Nama Alat <span class="text-rose-500">*</span></label>
                        <input id="inputNama" name="nama_produk" type="text" required
                               placeholder="Contoh: Tenda Dome Eiger Kapasitas 4 Orang"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="inputKategori" class="block text-[11px] font-bold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                        <select id="inputKategori" name="kategori_id" required
                                class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-white focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Harga Sewa -->
                    <div>
                        <label for="inputHarga" class="block text-[11px] font-bold text-slate-700 mb-1.5">Harga Sewa / Hari (Rp) <span class="text-rose-500">*</span></label>
                        <input id="inputHarga" name="harga" type="number" min="0" step="500" required
                               placeholder="Contoh: 45000"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                    </div>

                    <!-- Stok -->
                    <div>
                        <label for="inputStok" class="block text-[11px] font-bold text-slate-700 mb-1.5">Stok Unit <span class="text-rose-500">*</span></label>
                        <input id="inputStok" name="stok" type="number" min="0" required
                               placeholder="Contoh: 5"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                    </div>

                    <!-- Jeda Perawatan -->
                    <div>
                        <label for="inputJeda" class="block text-[11px] font-bold text-slate-700 mb-1.5">Jeda Perawatan (Hari)</label>
                        <input id="inputJeda" name="jeda" type="number" min="0" max="365" value="0"
                               placeholder="Contoh: 1"
                               class="w-full h-10 px-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                        <p class="text-[10px] text-slate-400 mt-1">Waktu bersih-bersih/cek alat setelah dikembalikan.</p>
                    </div>

                    <!-- Tipe Paket -->
                    <div>
                        <label for="inputPaket" class="block text-[11px] font-bold text-slate-700 mb-1.5">Tipe Penyewaan <span class="text-rose-500">*</span></label>
                        <select id="inputPaket" name="paket" required
                                class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-white focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                            @foreach ($paketOptions as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="inputStatus" class="block text-[11px] font-bold text-slate-700 mb-1.5">Status Alat <span class="text-rose-500">*</span></label>
                        <select id="inputStatus" name="status" required
                                class="w-full h-10 px-3 rounded-xl border border-slate-200 text-xs font-medium bg-white focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15">
                            @foreach ($statusOptions as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="sm:col-span-2">
                        <label for="inputDeskripsi" class="block text-[11px] font-bold text-slate-700 mb-1.5">Deskripsi & Kelengkapan</label>
                        <textarea id="inputDeskripsi" name="deskripsi" rows="3"
                                  placeholder="Tuliskan spesifikasi, isi kelengkapan, atau catatan penting alat..."
                                  class="w-full p-3.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-rimba-primary focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 resize-none"></textarea>
                    </div>

                    <!-- Upload Foto -->
                    <div class="sm:col-span-2">
                        <label for="inputFoto" class="block text-[11px] font-bold text-slate-700 mb-1.5">Foto Alat <span class="text-slate-400 font-normal">(JPG/PNG/WebP, maks. 2 MB)</span></label>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                            <div class="w-20 h-20 rounded-2xl bg-rimba-soft border border-dashed border-slate-300 overflow-hidden shrink-0 flex items-center justify-center">
                                <img id="previewFoto" src="" alt="Preview" class="w-full h-full object-cover hidden">
                                <span id="placeholderFoto" class="text-[10px] font-semibold text-slate-400 text-center px-1">Belum ada foto</span>
                            </div>
                            <div class="flex-1 w-full space-y-2">
                                <input id="inputFoto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp"
                                       onchange="tampilkanPreviewFoto(this)"
                                       class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:bg-rimba-soft file:text-rimba-primary file:text-xs file:font-bold hover:file:bg-emerald-100 cursor-pointer">
                                <label id="wrapHapusFoto" class="hidden inline-flex items-center gap-2 text-[11px] text-rose-600 font-semibold cursor-pointer">
                                    <input id="inputHapusFoto" type="checkbox" name="hapus_foto" value="1" class="rounded border-slate-300">
                                    <span>Hapus foto saat ini</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Tombol -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <button type="button" onclick="tutupModalAlat()"
                            class="h-10 px-5 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>
                    <button id="btnSubmitAlat" type="submit"
                            class="h-10 px-5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                        Simpan Alat
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ================= MODAL KONFIRMASI HAPUS ================= -->
    <div id="modalHapusAlat" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm overflow-hidden relative">
            <div class="h-2.5 bg-rose-600 w-full"></div>
            <div class="px-6 py-7 text-center">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                    </svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mt-4">Hapus Alat?</h3>
                <p class="text-xs text-slate-500 mt-1.5">
                    Alat <strong id="hapusNamaAlat" class="text-slate-800"></strong> akan dihapus dari katalog toko Anda.
                </p>

                <div class="grid grid-cols-2 gap-3 mt-6">
                    <button type="button" onclick="tutupModalHapus()"
                            class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>
                    <form id="formHapusAlat" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full h-10 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition cursor-pointer">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const modalAlat       = document.getElementById('modalFormAlat');
    const modalHapus      = document.getElementById('modalHapusAlat');
    const formAlat        = document.getElementById('formAlat');
    const formAlatMethod  = document.getElementById('formAlatMethod');
    const modalTitle      = document.getElementById('modalAlatTitle');
    const btnSubmitAlat   = document.getElementById('btnSubmitAlat');
    const previewFoto     = document.getElementById('previewFoto');
    const placeholderFoto = document.getElementById('placeholderFoto');
    const wrapHapusFoto   = document.getElementById('wrapHapusFoto');
    const inputHapusFoto  = document.getElementById('inputHapusFoto');
    const storeUrl        = @json(route('owner.alat.store'));

    function setPreview(url) {
        if (url) {
            previewFoto.src = url;
            previewFoto.classList.remove('hidden');
            placeholderFoto.classList.add('hidden');
        } else {
            previewFoto.src = '';
            previewFoto.classList.add('hidden');
            placeholderFoto.classList.remove('hidden');
        }
    }

    function tampilkanPreviewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => setPreview(e.target.result);
            reader.readAsDataURL(input.files[0]);
            inputHapusFoto.checked = false;
        }
    }

    function bukaModalTambah() {
        formAlat.reset();
        formAlat.action = storeUrl;
        formAlatMethod.disabled = true;
        modalTitle.textContent = 'Tambah Alat Baru';
        btnSubmitAlat.textContent = 'Simpan Alat';
        document.getElementById('inputJeda').value = 0;
        wrapHapusFoto.classList.add('hidden');
        inputHapusFoto.checked = false;
        setPreview(null);

        modalAlat.classList.remove('hidden');
        modalAlat.classList.add('flex');
    }

    function bukaModalEdit(btn) {
        const data = JSON.parse(btn.dataset.produk);
        formAlat.reset();
        formAlat.action = data.update_url;
        formAlatMethod.disabled = false;
        formAlatMethod.value = 'PUT';
        modalTitle.textContent = 'Edit Alat';
        btnSubmitAlat.textContent = 'Simpan Perubahan';

        document.getElementById('inputNama').value      = data.nama_produk || '';
        document.getElementById('inputKategori').value  = data.kategori_id || '';
        document.getElementById('inputHarga').value     = data.harga ?? 0;
        document.getElementById('inputStok').value      = data.stok ?? 0;
        document.getElementById('inputJeda').value      = data.jeda ?? 0;
        document.getElementById('inputPaket').value  = data.paket || @json(\App\Http\Controllers\OwnerAlatController::PAKET_SATUAN);
        document.getElementById('inputStatus').value = data.status || @json(\App\Http\Controllers\OwnerAlatController::STATUS_TERSEDIA);
        document.getElementById('inputDeskripsi').value = data.deskripsi || '';

        inputHapusFoto.checked = false;
        setPreview(data.foto_url);
        wrapHapusFoto.classList.toggle('hidden', !data.foto_url);

        modalAlat.classList.remove('hidden');
        modalAlat.classList.add('flex');
    }

    function tutupModalAlat() {
        modalAlat.classList.add('hidden');
        modalAlat.classList.remove('flex');
    }

    function bukaModalHapus(btn) {
        document.getElementById('hapusNamaAlat').textContent = btn.dataset.nama;
        document.getElementById('formHapusAlat').action = btn.dataset.url;
        modalHapus.classList.remove('hidden');
        modalHapus.classList.add('flex');
    }

    function tutupModalHapus() {
        modalHapus.classList.add('hidden');
        modalHapus.classList.remove('flex');
    }

    modalAlat.addEventListener('click', (e) => {
        if (e.target === modalAlat) tutupModalAlat();
    });
    modalHapus.addEventListener('click', (e) => {
        if (e.target === modalHapus) tutupModalHapus();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (!modalAlat.classList.contains('hidden')) tutupModalAlat();
            if (!modalHapus.classList.contains('hidden')) tutupModalHapus();
        }
    });
</script>
@endpush
