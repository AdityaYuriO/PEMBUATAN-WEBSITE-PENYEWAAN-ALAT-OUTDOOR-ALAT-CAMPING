@extends('layouts.navprof')

@section('title', 'Riwayat Pesan Bantuan — RimbaRent')

@section('page_title', 'Riwayat Pesan Bantuan')
@section('page_subtitle', 'Pantau status dan tanggapan dari tim Super Admin untuk tiket bantuan yang telah kamu kirim.')

@section('content')
@php
    $isPaginator = $riwayatKomplain instanceof \Illuminate\Pagination\LengthAwarePaginator;
    $items       = $isPaginator ? $riwayatKomplain->getCollection() : collect($riwayatKomplain ?? []);

    $cntTotal      = $items->count();
    $cntProses     = $items->where('status', 'proses')->count();
    $cntSelesai    = $items->where('status', 'selesai')->count();
    $cntTidakValid = $items->where('status', 'tidak-valid')->count();
    $cntBaru       = $items->where('status', 'baru')->count();

    $statusMeta = [
        'proses' => [
            'label' => 'Sedang Diproses',
            'badge' => 'bg-sky-50 text-sky-700 ring-1 ring-inset ring-sky-200',
            'dot'   => 'bg-sky-500',
        ],
        'selesai' => [
            'label' => 'Selesai',
            'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200',
            'dot'   => 'bg-emerald-500',
        ],
        'tidak-valid' => [
            'label' => 'Tidak Valid',
            'badge' => 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-200',
            'dot'   => 'bg-slate-400',
        ],
        'baru' => [
            'label' => 'Menunggu Ditinjau',
            'badge' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-200',
            'dot'   => 'bg-amber-500',
        ],
    ];

    $tabs = [
        'semua'       => ['label' => 'Semua', 'count' => $cntTotal],
        'proses'      => ['label' => 'Proses', 'count' => $cntProses],
        'selesai'     => ['label' => 'Selesai', 'count' => $cntSelesai],
        'tidak-valid' => ['label' => 'Tidak Valid', 'count' => $cntTidakValid],
    ];
    if ($cntBaru > 0) {
        $tabs['baru'] = ['label' => 'Menunggu', 'count' => $cntBaru];
    }

    $resolvePhotoUrl = function (?string $path): ?string {
        if (!$path || trim($path) === '') return null;
        $p = trim($path);
        if (str_starts_with($p, 'http://') || str_starts_with($p, 'https://') || str_starts_with($p, '/')) {
            return $p;
        }
        if (str_starts_with($p, 'storage/')) {
            return asset($p);
        }
        return asset('storage/' . ltrim($p, '/'));
    };

    $photosMap = [];
    foreach ($items as $row) {
        $list = [];
        $seen = [];

        $mainUrl = $resolvePhotoUrl($row->foto ?? null);
        if ($mainUrl) {
            $seen[$mainUrl] = true;
            $list[] = [
                'src'  => $mainUrl,
                'name' => basename($row->foto),
            ];
        }

        foreach ($row->fotoKomplain ?? [] as $fk) {
            $fkUrl = $resolvePhotoUrl($fk->path_file ?? null);
            if (!$fkUrl || isset($seen[$fkUrl])) continue;
            $seen[$fkUrl] = true;
            $list[] = [
                'src'  => $fkUrl,
                'name' => $fk->nama_file ?: basename($fk->path_file),
            ];
        }

        $photosMap[(string) $row->id] = $list;
    }

    $bantuanUrl = \Illuminate\Support\Facades\Route::has('bantuan.cus')
        ? route('bantuan.cus')
        : url('/bantuan/pengguna');
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    <!-- ================= BANNER HEADER ================= -->
    <div class="bg-gradient-to-r from-[#173A28] to-[#2A6041] rounded-2xl p-6 sm:p-8 shadow-md relative overflow-hidden">
        <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full blur-2xl transform translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-white mb-1.5">Riwayat Pesan &amp; Tanggapan</h1>
                <p class="text-xs sm:text-sm text-rimba-soft max-w-xl leading-relaxed">
                    Semua tiket bantuan yang sudah diproses atau dibalas oleh tim Super Admin RimbaRent tercatat rapi di sini.
                </p>
            </div>
            <a href="{{ $bantuanUrl }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-sm transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                <span>Ajukan Tiket Baru</span>
            </a>
        </div>
    </div>

    <!-- ================= FLASH ALERT ================= -->
    @if (session('success'))
        <div class="flex items-start gap-2.5 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold">
            <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- ================= KARTU RINGKASAN ================= -->
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan riwayat pesan">
        <button type="button" data-kpi-status="semua"
                class="text-left bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-rimba-primary transition cursor-pointer">
            <span class="text-[11px] font-semibold text-slate-500">Total Riwayat</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ number_format($cntTotal) }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Tiket yang tercatat</p>
        </button>

        <button type="button" data-kpi-status="proses"
                class="text-left bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-sky-400 transition cursor-pointer">
            <span class="text-[11px] font-semibold text-slate-500">Sedang Diproses</span>
            <p class="text-2xl font-extrabold text-sky-700 mt-1.5">{{ number_format($cntProses) }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Ditangani tim admin</p>
        </button>

        <button type="button" data-kpi-status="selesai"
                class="text-left bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-emerald-400 transition cursor-pointer">
            <span class="text-[11px] font-semibold text-slate-500">Selesai</span>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">{{ number_format($cntSelesai) }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Laporan terselesaikan</p>
        </button>

        <button type="button" data-kpi-status="tidak-valid"
                class="text-left bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm hover:border-slate-400 transition cursor-pointer">
            <span class="text-[11px] font-semibold text-slate-500">Tidak Valid</span>
            <p class="text-2xl font-extrabold text-slate-700 mt-1.5">{{ number_format($cntTidakValid) }}</p>
            <p class="text-[10px] text-slate-400 mt-0.5">Ditutup oleh admin</p>
        </button>
    </section>

    <!-- ================= TOOLBAR FILTER & PENCARIAN ================= -->
    <section class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 shadow-sm space-y-3.5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <!-- Tab Status -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-0.5">
                @foreach ($tabs as $key => $tab)
                    <button type="button"
                            data-filter-status="{{ $key }}"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition cursor-pointer {{ $key === 'semua' ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>{{ $tab['label'] }}</span>
                        <span data-tab-count class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $key === 'semua' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                            {{ $tab['count'] }}
                        </span>
                    </button>
                @endforeach
            </div>

            <!-- Kolom Cari -->
            <div class="flex items-center gap-2 w-full md:w-80">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    <input type="text"
                           id="riwayatSearch"
                           autocomplete="off"
                           placeholder="Cari nomor tiket, judul, atau balasan..."
                           class="w-full pl-9 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/20 focus:border-rimba-primary transition">
                </div>
                <button type="button"
                        id="riwayatReset"
                        class="hidden px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:text-rimba-coral hover:bg-rose-50 transition cursor-pointer shrink-0">
                    Reset
                </button>
            </div>
        </div>

        @if ($cntTotal > 0)
            <p class="text-[11px] text-slate-400">
                Menampilkan <span id="riwayatShownCount" class="font-bold text-slate-700">{{ $cntTotal }}</span> dari {{ $cntTotal }} pesan
            </p>
        @endif
    </section>

    <!-- ================= DAFTAR RIWAYAT PESAN ================= -->
    <section id="riwayatList" class="space-y-4">
        @forelse ($items as $item)
            @php
                $badge   = $statusMeta[$item->status] ?? $statusMeta['proses'];
                $photos  = $photosMap[(string) $item->id] ?? [];
                $created = $item->created_at ? \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y, H:i') : '-';
                $updated = $item->updated_at ? \Carbon\Carbon::parse($item->updated_at)->translatedFormat('d M Y, H:i') : null;
                $selesai = $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->translatedFormat('d M Y, H:i') : null;
                $searchText = mb_strtolower('#' . $item->id . ' ' . ($item->judul ?? '') . ' ' . ($item->deskripsi ?? '') . ' ' . ($item->tanggapan ?? ''));
            @endphp

            <article data-ticket-card
                     data-status="{{ $item->status }}"
                     data-search="{{ $searchText }}"
                     class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-sm hover:border-slate-300 transition space-y-4">

                <!-- Header Kartu -->
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2.5">
                    <div class="min-w-0 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-mono text-[11px] font-bold text-rimba-primary bg-emerald-50 px-2 py-0.5 rounded-md">
                                #{{ $item->id }}
                            </span>
                            <h2 class="text-sm sm:text-[15px] font-extrabold text-slate-900 leading-snug break-words">
                                {{ $item->judul }}
                            </h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
                            <span>Dikirim {{ $created }}</span>
                            @if ($selesai)
                                <span class="text-emerald-600 font-semibold">· Selesai {{ $selesai }}</span>
                            @elseif ($updated && $updated !== $created)
                                <span>· Diperbarui {{ $updated }}</span>
                            @endif
                        </div>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold shrink-0 self-start {{ $badge['badge'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $badge['dot'] }}"></span>
                        {{ $badge['label'] }}
                    </span>
                </div>

                <!-- Isi Laporan -->
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1.5">Pesan yang Kamu Kirim</p>
                    <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed whitespace-pre-line break-words">{{ $item->deskripsi }}</p>
                </div>

                <!-- Galeri Lampiran Foto -->
                @if (count($photos) > 0)
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                            Lampiran Foto ({{ count($photos) }})
                        </p>
                        <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-2.5">
                            @foreach ($photos as $idx => $photo)
                                <button type="button"
                                        data-open-lightbox="{{ $item->id }}"
                                        data-photo-index="{{ $idx }}"
                                        class="group relative aspect-square rounded-xl overflow-hidden border border-slate-200 bg-slate-100 hover:border-rimba-primary transition cursor-zoom-in">
                                    <img src="{{ $photo['src'] }}"
                                         alt="{{ $photo['name'] }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Kotak Tanggapan Admin -->
                @if (filled($item->tanggapan))
                    <div class="rounded-xl bg-emerald-50/90 border border-emerald-200/80 p-4">
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-5 h-5 rounded-full bg-rimba-primary text-white flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            </span>
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">Tanggapan Super Admin</p>
                        </div>
                        <p class="text-xs sm:text-[13px] text-emerald-950 leading-relaxed whitespace-pre-line break-words">{{ $item->tanggapan }}</p>
                    </div>
                @elseif ($item->status === 'proses')
                    <div class="rounded-xl bg-sky-50/70 border border-sky-200/70 px-4 py-3 text-[11px] text-sky-800 font-medium">
                        Laporanmu sedang diperiksa oleh tim Super Admin. Tanggapan tertulis akan muncul di sini setelah selesai ditinjau.
                    </div>
                @elseif ($item->status === 'tidak-valid')
                    <div class="rounded-xl bg-slate-100 border border-slate-200 px-4 py-3 text-[11px] text-slate-600 font-medium">
                        Tiket ini ditutup dengan status Tidak Valid tanpa catatan tambahan. Silakan ajukan tiket baru jika masih mengalami kendala.
                    </div>
                @elseif ($item->status === 'baru')
                    <div class="rounded-xl bg-amber-50/70 border border-amber-200/70 px-4 py-3 text-[11px] text-amber-800 font-medium">
                        Tiketmu sudah masuk dan sedang menunggu antrean pemeriksaan Super Admin.
                    </div>
                @endif
            </article>
        @empty
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 px-6 py-14 text-center">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-rimba-primary flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                    </svg>
                </div>
                <p class="text-sm font-extrabold text-slate-800">Belum ada pesan yang diproses</p>
                <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
                    Setelah tiket bantuanmu ditangani atau dibalas oleh Super Admin, seluruh riwayat dan tanggapannya akan muncul di halaman ini.
                </p>
                <a href="{{ $bantuanUrl }}"
                   class="inline-flex items-center gap-1.5 mt-4 px-4 py-2 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold transition">
                    Ke Pusat Bantuan
                </a>
            </div>
        @endforelse

        <!-- Empty State Saat Hasil Filter Kosong -->
        <div id="filteredEmpty" class="hidden bg-white rounded-2xl border border-dashed border-slate-300 px-6 py-12 text-center">
            <p class="text-sm font-bold text-slate-800">Tidak ada pesan yang cocok</p>
            <p class="text-xs text-slate-500 mt-1">Coba ubah kata kunci pencarian atau pilih tab status lain.</p>
            <button type="button"
                    id="filteredEmptyReset"
                    class="mt-4 px-4 py-2 rounded-xl bg-rimba-primary text-white text-xs font-bold hover:opacity-95 transition cursor-pointer">
                Tampilkan Semua
            </button>
        </div>
    </section>

    <!-- ================= PAGINATION OPSIONAL ================= -->
    @if ($isPaginator && $riwayatKomplain->hasPages())
        <div class="pt-1">
            {{ $riwayatKomplain->links() }}
        </div>
    @endif
</div>

<!-- ================= LIGHTBOX PREVIEW FOTO ================= -->
<div id="riwayatLightbox"
     class="fixed inset-0 z-[70] bg-slate-950/90 backdrop-blur-sm hidden flex-col items-center justify-center p-4">
    <button type="button"
            id="lbCloseBtn"
            aria-label="Tutup foto"
            class="absolute top-4 right-4 p-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white transition cursor-pointer">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    <div class="relative flex items-center justify-center w-full max-w-4xl">
        <button type="button"
                id="lbPrevBtn"
                aria-label="Foto sebelumnya"
                class="hidden absolute left-0 sm:left-2 p-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>

        <img id="lbImage" src="" alt="Lampiran komplain" class="max-h-[80vh] max-w-full rounded-xl shadow-2xl object-contain">

        <button type="button"
                id="lbNextBtn"
                aria-label="Foto berikutnya"
                class="hidden absolute right-0 sm:right-2 p-2.5 rounded-full bg-white/15 hover:bg-white/25 text-white transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>
    </div>

    <p id="lbCaption" class="mt-3 text-xs font-medium text-white/85 text-center"></p>
</div>

<script type="application/json" id="riwayatPhotosData">@json($photosMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

<script>
    (function () {
        const photosDataEl = document.getElementById('riwayatPhotosData');
        const PHOTOS = JSON.parse(photosDataEl ? photosDataEl.textContent : '{}');

        const cards         = Array.from(document.querySelectorAll('[data-ticket-card]'));
        const tabBtns       = Array.from(document.querySelectorAll('[data-filter-status]'));
        const kpiBtns       = Array.from(document.querySelectorAll('[data-kpi-status]'));
        const searchInput   = document.getElementById('riwayatSearch');
        const resetBtn      = document.getElementById('riwayatReset');
        const filteredEmpty = document.getElementById('filteredEmpty');
        const emptyResetBtn = document.getElementById('filteredEmptyReset');
        const shownCount    = document.getElementById('riwayatShownCount');

        const lightbox  = document.getElementById('riwayatLightbox');
        const lbImage   = document.getElementById('lbImage');
        const lbCaption = document.getElementById('lbCaption');
        const lbClose   = document.getElementById('lbCloseBtn');
        const lbPrev    = document.getElementById('lbPrevBtn');
        const lbNext    = document.getElementById('lbNextBtn');

        let activeStatus  = 'semua';
        let currentPhotos = [];
        let currentIndex  = 0;

        const applyFilter = () => {
            const q = (searchInput?.value || '').trim().toLowerCase();
            let visible = 0;

            cards.forEach((card) => {
                const matchStatus = activeStatus === 'semua' || card.dataset.status === activeStatus;
                const matchQuery  = !q || (card.dataset.search || '').includes(q);
                const show = matchStatus && matchQuery;
                card.classList.toggle('hidden', !show);
                if (show) visible++;
            });

            if (shownCount) shownCount.textContent = String(visible);
            if (filteredEmpty) {
                filteredEmpty.classList.toggle('hidden', visible > 0 || cards.length === 0);
            }
            if (resetBtn) {
                resetBtn.classList.toggle('hidden', activeStatus === 'semua' && q === '');
            }

            tabBtns.forEach((btn) => {
                const isActive = btn.dataset.filterStatus === activeStatus;
                btn.className = 'inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition cursor-pointer ' +
                    (isActive ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100');
                const badge = btn.querySelector('[data-tab-count]');
                if (badge) {
                    badge.className = 'px-1.5 py-0.5 rounded-full text-[10px] font-bold ' +
                        (isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600');
                }
            });

            kpiBtns.forEach((btn) => {
                const isActive = btn.dataset.kpiStatus === activeStatus && activeStatus !== 'semua';
                btn.classList.toggle('ring-2', isActive);
                btn.classList.toggle('ring-rimba-primary/30', isActive);
                btn.classList.toggle('border-rimba-primary', isActive);
            });
        };

        const resetFilter = () => {
            activeStatus = 'semua';
            if (searchInput) searchInput.value = '';
            applyFilter();
        };

        tabBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.filterStatus || 'semua';
                applyFilter();
            });
        });

        kpiBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeStatus = btn.dataset.kpiStatus || 'semua';
                applyFilter();
            });
        });

        searchInput?.addEventListener('input', applyFilter);
        resetBtn?.addEventListener('click', resetFilter);
        emptyResetBtn?.addEventListener('click', resetFilter);

        const isLightboxOpen = () => !lightbox.classList.contains('hidden');

        const renderLightbox = () => {
            const p = currentPhotos[currentIndex];
            if (!p) return;
            lbImage.src = p.src;
            lbImage.alt = p.name || 'Lampiran komplain';
            lbCaption.textContent = `${p.name || 'Foto'} (${currentIndex + 1} / ${currentPhotos.length})`;
            const multi = currentPhotos.length > 1;
            lbPrev.classList.toggle('hidden', !multi);
            lbNext.classList.toggle('hidden', !multi);
        };

        const openLightbox = (ticketId, idx) => {
            const list = PHOTOS[String(ticketId)] || [];
            if (!list.length) return;
            currentPhotos = list;
            currentIndex  = idx >= 0 && idx < list.length ? idx : 0;
            renderLightbox();
            lightbox.classList.remove('hidden');
            lightbox.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
            lbImage.src = '';
            document.body.classList.remove('overflow-hidden');
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-open-lightbox]');
            if (!btn) return;
            const id  = btn.dataset.openLightbox;
            const idx = parseInt(btn.dataset.photoIndex || '0', 10);
            openLightbox(id, idx);
        });

        lbPrev?.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex - 1 + currentPhotos.length) % currentPhotos.length;
            renderLightbox();
        });

        lbNext?.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex = (currentIndex + 1) % currentPhotos.length;
            renderLightbox();
        });

        lbClose?.addEventListener('click', closeLightbox);
        lightbox?.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (!isLightboxOpen()) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft' && currentPhotos.length > 1) {
                currentIndex = (currentIndex - 1 + currentPhotos.length) % currentPhotos.length;
                renderLightbox();
            }
            if (e.key === 'ArrowRight' && currentPhotos.length > 1) {
                currentIndex = (currentIndex + 1) % currentPhotos.length;
                renderLightbox();
            }
        });
    })();
</script>
@endsection
