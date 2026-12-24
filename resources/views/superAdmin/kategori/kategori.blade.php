<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Kategori — RimbaRent Super Admin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            primary: '#1565D8',
                            coral: '#1565D8',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .rimba-scroll-light::-webkit-scrollbar { width: 6px; height: 6px; }
        .rimba-scroll-light::-webkit-scrollbar-track { background: transparent; }
        .rimba-scroll-light::-webkit-scrollbar-thumb {
            background: rgba(15, 23, 42, 0.14);
            border-radius: 9999px;
        }
        .drag-over-card {
            outline: 2px dashed #1565D8;
            outline-offset: 2px;
            background-color: #ecfdf5 !important;
        }
        .dragging-item {
            opacity: 0.45;
            transform: scale(0.98);
        }
    </style>
</head>
<body class="bg-[#F5F7F6] text-slate-800 antialiased font-sans">

@php
    $indexUrl   = route('index.kategori');
    $storeUrl   = route('store.kategori');
    $bulkUrl    = route('bulk.kategori');
    $reorderUrl = Route::has('reorder.kategori')
        ? route('reorder.kategori')
        : (Route::has('reorder.kategor') ? route('reorder.kategor') : url('/data/kategori/reorder'));

    $updateUrlTemplate  = route('update.kategori', ['id' => '__ID__']);
    $toggleUrlTemplate  = route('toggle.kategori', ['id' => '__ID__']);
    $destroyUrlTemplate = route('destroy.kategori', ['id' => '__ID__']);

    $activeStatus = request('status', 'semua');
    $searchQuery  = request('q', '');
    $filterSort   = request('sort', 'urutan');
    $hasFilter    = ($activeStatus !== 'semua' && $activeStatus !== '') || $searchQuery !== '' || ($filterSort !== 'urutan' && $filterSort !== '');
    $canDrag      = !$hasFilter && $kategori->count() > 1;

    $colorMap = [
        'emerald' => ['label' => 'Hijau Rimba', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'ring' => 'ring-emerald-200', 'swatch' => 'bg-emerald-600'],
        'amber'   => ['label' => 'Amber',       'bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'ring' => 'ring-amber-200',   'swatch' => 'bg-amber-500'],
        'sky'     => ['label' => 'Biru Langit', 'bg' => 'bg-sky-50',     'text' => 'text-sky-700',     'ring' => 'ring-sky-200',     'swatch' => 'bg-sky-500'],
        'coral'   => ['label' => 'Coral',       'bg' => 'bg-orange-50',  'text' => 'text-orange-700',  'ring' => 'ring-orange-200',  'swatch' => 'bg-[#1565D8]'],
        'violet'  => ['label' => 'Ungu',        'bg' => 'bg-violet-50',  'text' => 'text-violet-700',  'ring' => 'ring-violet-200',  'swatch' => 'bg-violet-600'],
        'teal'    => ['label' => 'Toska',       'bg' => 'bg-teal-50',    'text' => 'text-teal-700',    'ring' => 'ring-teal-200',    'swatch' => 'bg-teal-600'],
        'rose'    => ['label' => 'Mawar',       'bg' => 'bg-rose-50',    'text' => 'text-rose-700',    'ring' => 'ring-rose-200',    'swatch' => 'bg-rose-500'],
        'slate'   => ['label' => 'Abu-abu',     'bg' => 'bg-slate-100',  'text' => 'text-slate-700',   'ring' => 'ring-slate-200',   'swatch' => 'bg-slate-600'],
    ];

    $iconLabels = [
        'tent'       => 'Tenda',
        'moon'       => 'Tidur',
        'backpack'   => 'Carrier',
        'flame'      => 'Masak',
        'flashlight' => 'Lampu',
        'shirt'      => 'Pakaian',
        'compass'    => 'Safety',
        'chair'      => 'Santai',
        'package'    => 'Paket',
        'mountain'   => 'Gunung',
    ];

    $resolveImg = function (?string $path): ?string {
        if (!$path || trim($path) === '') return null;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    };

    $kategoriPayloads = [];
    foreach ($kategori as $item) {
        $kategoriPayloads[$item->id] = [
            'id'            => $item->id,
            'nama_kategori' => $item->nama_kategori,
            'slug'          => $item->slug,
            'deskripsi'     => $item->deskripsi ?? '',
            'ikon'          => $item->ikon ?: 'tent',
            'warna'         => $item->warna ?: 'emerald',
            'gambar_url'    => $resolveImg($item->gambar),
            'urutan'        => (int) $item->urutan,
            'is_active'     => (bool) $item->is_active,
            'produk_count'    => (int) ($item->produk_count ?? 0),
            'created_at'    => $item->created_at ? $item->created_at->translatedFormat('d M Y, H:i') : '-',
            'updated_at'    => $item->updated_at ? $item->updated_at->translatedFormat('d M Y, H:i') : '-',
        ];
    }
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    {{-- Sidebar Super Admin --}}
    @include('layouts.superadmin-sidebar', [
        'pendingVerifikasi' => $pendingVerifikasi ?? 0,
        'pendingKomplain'   => $pendingKomplain ?? 0,
        'pendingPenarikan'  => $pendingPenarikan ?? 0,
    ])

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-5 sm:space-y-6 pb-24">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400 mb-1.5" aria-label="Breadcrumb">
                    <a href="{{ Route::has('halaman.super.admin') ? route('halaman.super.admin') : '#' }}" class="hover:text-rimba-primary transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-600 font-semibold">Kelola Kategori</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold tracking-tight text-slate-900">
                        Kelola Kategori Alat
                    </h1>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                        <span id="headerTotalBadge">{{ $totalKategori }}</span> kategori
                    </span>
                </div>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Atur kategori peralatan outdoor & camping, ikon tampilan katalog, status aktif, dan urutan tampil.
                </p>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ $indexUrl }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/90 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Refresh</span>
                </a>

                <button type="button"
                        id="openCreateBtn"
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-rimba-primary hover:opacity-95 text-xs font-bold text-white shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Kategori</span>
                </button>
            </div>
        </div>

        <!-- Flash Success + Tombol UNDO Restore jika baru menghapus kategori kosong -->
        @if (session('success'))
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm shadow-sm">
                <div class="flex items-start gap-2.5">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>

                @if (session('last_deleted_id'))
                    <form method="POST" action="{{ route('restore.kategori', session('last_deleted_id')) }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                            </svg>
                            <span>Undo (Kembalikan)</span>
                        </button>
                    </form>
                @endif
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-sm">
                <p class="font-bold mb-1">Terjadi kesalahan pada input:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ================= 4 KARTU KPI ================= -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan kategori">
            <!-- Total Kategori -->
            <a href="{{ $indexUrl }}"
               class="group block bg-rimba-primary text-white rounded-2xl p-4 sm:p-5 shadow-sm hover:opacity-95 hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-emerald-100/90">Total Kategori</span>
                    <span class="w-9 h-9 rounded-xl bg-white/15 text-emerald-200 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold mt-2.5 sm:mt-3">{{ number_format($totalKategori) }}</p>
                <p class="text-[11px] text-emerald-100/75 mt-0.5">Semua kategori katalog</p>
            </a>

            <!-- Aktif -->
            <a href="{{ $indexUrl }}?status=aktif"
               class="group block bg-white rounded-2xl border {{ $activeStatus === 'aktif' ? 'border-emerald-400 ring-2 ring-emerald-200/70' : 'border-slate-200/80 hover:border-emerald-300' }} p-4 sm:p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Kategori Aktif</span>
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p id="kpiAktif" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($kategoriAktif) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Tampil di halaman pengguna</p>
            </a>

            <!-- Nonaktif -->
            <a href="{{ $indexUrl }}?status=nonaktif"
               class="group block bg-white rounded-2xl border {{ $activeStatus === 'nonaktif' ? 'border-slate-400 ring-2 ring-slate-200' : 'border-slate-200/80 hover:border-slate-300' }} p-4 sm:p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Nonaktif</span>
                    <span class="w-9 h-9 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center group-hover:scale-105 transition shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                        </svg>
                    </span>
                </div>
                <p id="kpiNonaktif" class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($kategoriNonaktif) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Disembunyikan sementara</p>
            </a>

            <!-- Total Alat Terhubung -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-500">Total Alat Terdaftar</span>
                    <span class="w-9 h-9 rounded-xl bg-orange-50 text-rimba-coral flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2.5 sm:mt-3">{{ number_format($totalProduk) }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">Tersebar di seluruh kategori</p>
            </div>
        </section>

        <!-- ================= TOOLBAR + KONTEN KATEGORI ================= -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

            <!-- Toolbar Filter, Search, Sort & Switch Grid/Table -->
            <div class="p-4 sm:p-5 border-b border-slate-100 space-y-3.5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <!-- Tabs Status -->
                    <div class="rimba-scroll-light flex items-center gap-1.5 overflow-x-auto pb-0.5">
                        @php
                            $tabs = [
                                'semua'    => ['label' => 'Semua',    'count' => $totalKategori],
                                'aktif'    => ['label' => 'Aktif',    'count' => $kategoriAktif],
                                'nonaktif' => ['label' => 'Nonaktif', 'count' => $kategoriNonaktif],
                            ];
                        @endphp
                        @foreach ($tabs as $key => $tab)
                            @php
                                $isActive = $activeStatus === $key || ($key === 'semua' && !in_array($activeStatus, ['aktif', 'nonaktif']));
                                $params = array_filter(array_merge(request()->query(), [
                                    'status' => $key === 'semua' ? null : $key,
                                ]));
                                $href = $indexUrl . (count($params) ? '?' . http_build_query($params) : '');
                            @endphp
                            <a href="{{ $href }}"
                               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition
                                      {{ $isActive ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}">
                                <span>{{ $tab['label'] }}</span>
                                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $tab['count'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <!-- Switch Grid <-> Tabel -->
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100 self-start sm:self-auto">
                        <button type="button" data-view-mode="grid"
                                class="view-toggle-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-xs font-semibold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                            </svg>
                            <span>Grid</span>
                        </button>
                        <button type="button" data-view-mode="table"
                                class="view-toggle-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-xs font-semibold transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 010 3.75H5.625a1.875 1.875 0 010-3.75z" />
                            </svg>
                            <span>Tabel</span>
                        </button>
                    </div>
                </div>

                <!-- Form Search & Sort -->
                <form method="GET" action="{{ $indexUrl }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    @if (in_array($activeStatus, ['aktif', 'nonaktif']))
                        <input type="hidden" name="status" value="{{ $activeStatus }}">
                    @endif

                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        <input type="text"
                               name="q"
                               value="{{ $searchQuery }}"
                               placeholder="Cari nama kategori, slug, atau deskripsi..."
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                    </div>

                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                        <select name="sort"
                                onchange="this.form.submit()"
                                aria-label="Urutkan kategori"
                                class="flex-1 sm:flex-none px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200/90 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                            <option value="urutan" @selected($filterSort === 'urutan' || $filterSort === '')>Urutan Tampil (Drag & Drop)</option>
                            <option value="nama_asc" @selected($filterSort === 'nama_asc')>Nama (A–Z)</option>
                            <option value="nama_desc" @selected($filterSort === 'nama_desc')>Nama (Z–A)</option>
                            <option value="terbanyak" @selected($filterSort === 'terbanyak')>Alat Terbanyak</option>
                            <option value="terbaru" @selected($filterSort === 'terbaru')>Terbaru Dibuat</option>
                        </select>

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold shadow-sm transition cursor-pointer shrink-0">
                            Cari
                        </button>

                        @if ($hasFilter)
                            <a href="{{ $indexUrl }}"
                               class="px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-rimba-coral hover:bg-rose-50/70 transition shrink-0">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                <!-- Info Drag & Drop -->
                <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 pt-0.5">
                    @if ($canDrag)
                        <p class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-rimba-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                            </svg>
                            <span>Seret kartu atau baris untuk mengubah urutan tampil di katalog (otomatis tersimpan).</span>
                        </p>
                    @elseif ($hasFilter)
                        <p class="text-amber-700">Reset filter & pakai urutan default untuk mengaktifkan Drag & Drop urutan tampil.</p>
                    @endif

                    @if ($kategori->count() > 0)
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none font-semibold text-slate-600">
                            <input type="checkbox" id="selectAllCheckbox" class="w-4 h-4 rounded border-slate-300 text-rimba-primary focus:ring-rimba-primary">
                            <span>Pilih Semua ({{ $kategori->count() }})</span>
                        </label>
                    @endif
                </div>
            </div>

            @if ($kategori->count() > 0)
                <!-- ================= GRID VIEW ================= -->
                <div id="gridViewContainer" class="p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                    @foreach ($kategori as $item)
                        @php
                            $cKey = array_key_exists($item->warna, $colorMap) ? $item->warna : 'emerald';
                            $c    = $colorMap[$cKey];
                            $img  = $resolveImg($item->gambar);
                        @endphp
                        <article data-cat-id="{{ $item->id }}"
                                 draggable="{{ $canDrag ? 'true' : 'false' }}"
                                 class="cat-draggable group relative bg-white rounded-2xl border border-slate-200/90 hover:border-rimba-primary/40 hover:shadow-md p-4 sm:p-5 flex flex-col justify-between gap-4 transition {{ $canDrag ? 'cursor-grab active:cursor-grabbing' : '' }}">

                            <!-- Baris Atas: Checkbox + Drag Handle + Urutan + Toggle -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <input type="checkbox"
                                           value="{{ $item->id }}"
                                           aria-label="Pilih {{ $item->nama_kategori }}"
                                           class="cat-checkbox w-4 h-4 rounded border-slate-300 text-rimba-primary focus:ring-rimba-primary cursor-pointer">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-2xl bg-slate-100 text-slate-500 font-mono text-[10px] font-bold">
                                        @if ($canDrag)
                                            <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                                            </svg>
                                        @endif
                                        #<span class="urutan-number">{{ $item->urutan }}</span>
                                    </span>
                                </div>

                                <!-- Toggle Status Instan -->
                                <button type="button"
                                        data-toggle-id="{{ $item->id }}"
                                        title="Klik untuk ubah status aktif/nonaktif"
                                        class="status-toggle-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition cursor-pointer
                                               {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200 hover:bg-slate-200' }}">
                                    <span class="status-dot w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    <span class="status-label">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </button>
                            </div>

                            <!-- Isi Kartu (Klik untuk buka Detail Drawer) -->
                            <div data-open-detail="{{ $item->id }}" class="cursor-pointer space-y-3">
                                <div class="flex items-center gap-3.5">
                                    @if ($img)
                                        <img src="{{ $img }}" alt="{{ $item->nama_kategori }}"
                                             class="w-12 h-12 rounded-2xl object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div data-render-icon="{{ $item->ikon ?: 'tent' }}"
                                             class="w-12 h-12 rounded-2xl {{ $c['bg'] }} {{ $c['text'] }} ring-1 ring-inset {{ $c['ring'] }} flex items-center justify-center shrink-0">
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-[15px] font-extrabold text-slate-900 group-hover:text-rimba-primary transition truncate">
                                            {{ $item->nama_kategori }}
                                        </h3>
                                        <p class="font-mono text-[11px] text-slate-400 truncate mt-0.5">/{{ $item->slug }}</p>
                                    </div>
                                </div>

                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-2 min-h-[2.25rem]">
                                    {{ $item->deskripsi ?: 'Belum ada deskripsi kategori.' }}
                                </p>
                            </div>

                            <!-- Footer Kartu: Jumlah Alat + Aksi -->
                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600">
                                    <span class="w-2 h-2 rounded-full {{ $c['swatch'] }}"></span>
                                    {{ number_format($item->produk_count ?? 0) }} alat
                                </span>

                                <div class="flex items-center gap-1">
                                    <button type="button"
                                            data-open-detail="{{ $item->id }}"
                                            title="Detail"
                                            class="p-2 rounded-2xl text-slate-400 hover:text-rimba-primary hover:bg-emerald-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                            data-edit-id="{{ $item->id }}"
                                            title="Edit kategori"
                                            class="p-2 rounded-2xl text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                        </svg>
                                    </button>
                                    <button type="button"
                                            data-delete-id="{{ $item->id }}"
                                            title="Hapus kategori"
                                            class="p-2 rounded-2xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- ================= TABLE VIEW ================= -->
                <div id="tableViewContainer" class="hidden overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="py-3.5 pl-5 pr-2 w-10"></th>
                                <th class="py-3.5 px-2 w-16">Urutan</th>
                                <th class="py-3.5 px-3">Kategori</th>
                                <th class="py-3.5 px-3">Slug</th>
                                <th class="py-3.5 px-3">Alat</th>
                                <th class="py-3.5 px-3">Status</th>
                                <th class="py-3.5 pl-3 pr-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tableSortableBody" class="divide-y divide-slate-100">
                            @foreach ($kategori as $item)
                                @php
                                    $cKey = array_key_exists($item->warna, $colorMap) ? $item->warna : 'emerald';
                                    $c    = $colorMap[$cKey];
                                    $img  = $resolveImg($item->gambar);
                                @endphp
                                <tr data-cat-id="{{ $item->id }}"
                                    draggable="{{ $canDrag ? 'true' : 'false' }}"
                                    class="cat-draggable group hover:bg-emerald-50/40 transition {{ $canDrag ? 'cursor-grab active:cursor-grabbing' : '' }}">
                                    <td class="py-3.5 pl-5 pr-2">
                                        <input type="checkbox"
                                               value="{{ $item->id }}"
                                               aria-label="Pilih {{ $item->nama_kategori }}"
                                               class="cat-checkbox w-4 h-4 rounded border-slate-300 text-rimba-primary focus:ring-rimba-primary cursor-pointer">
                                    </td>
                                    <td class="py-3.5 px-2 whitespace-nowrap">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-2xl bg-slate-100 text-slate-500 font-mono text-[11px] font-bold">
                                            #<span class="urutan-number">{{ $item->urutan }}</span>
                                        </span>
                                    </td>
                                    <td data-open-detail="{{ $item->id }}" class="py-3.5 px-3 cursor-pointer max-w-[340px]">
                                        <div class="flex items-center gap-3">
                                            @if ($img)
                                                <img src="{{ $img }}" alt="{{ $item->nama_kategori }}"
                                                     class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div data-render-icon="{{ $item->ikon ?: 'tent' }}"
                                                     class="w-10 h-10 rounded-xl {{ $c['bg'] }} {{ $c['text'] }} ring-1 ring-inset {{ $c['ring'] }} flex items-center justify-center shrink-0">
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="text-[13px] font-bold text-slate-900 group-hover:text-rimba-primary transition truncate">{{ $item->nama_kategori }}</p>
                                                <p class="text-xs text-slate-400 truncate">{{ $item->deskripsi ?: 'Belum ada deskripsi' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-3 whitespace-nowrap">
                                        <code class="text-[11px] px-2 py-1 rounded-2xl bg-slate-100 text-slate-600">/{{ $item->slug }}</code>
                                    </td>
                                    <td class="py-3.5 px-3 whitespace-nowrap text-xs font-semibold text-slate-700">
                                        {{ number_format($item->produk_count ?? 0) }} alat
                                    </td>
                                    <td class="py-3.5 px-3 whitespace-nowrap">
                                        <button type="button"
                                                data-toggle-id="{{ $item->id }}"
                                                class="status-toggle-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition cursor-pointer
                                                       {{ $item->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200 hover:bg-slate-200' }}">
                                            <span class="status-dot w-1.5 h-1.5 rounded-full {{ $item->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                            <span class="status-label">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    </td>
                                    <td class="py-3.5 pl-3 pr-5 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-1">
                                            {{-- <button type="button" data-open-detail="{{ $item->id }}" title="Detail"
                                                    class="p-2 rounded-2xl text-slate-400 hover:text-rimba-primary hover:bg-emerald-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                </svg>
                                            </button> --}}
                                            <button type="button" data-edit-id="{{ $item->id }}" title="Edit"
                                                    class="p-2 rounded-2xl text-slate-400 hover:text-sky-600 hover:bg-sky-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z" />
                                                </svg>
                                            </button>
                                            <button type="button" data-delete-id="{{ $item->id }}" title="Hapus"
                                                    class="p-2 rounded-2xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State -->
                <div class="py-16 px-6 text-center">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-rimba-primary flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6z" />
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-slate-800">
                        {{ $hasFilter ? 'Kategori tidak ditemukan' : 'Belum ada kategori alat' }}
                    </p>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                        {{ $hasFilter ? 'Coba ubah kata kunci pencarian atau reset filter aktif.' : 'Mulai dengan menambahkan kategori pertama untuk peralatan outdoor RimbaRent.' }}
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-2">
                        @if ($hasFilter)
                            <a href="{{ $indexUrl }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                                Reset Filter
                            </a>
                        @endif
                        <button type="button" id="emptyCreateBtn"
                                class="px-4 py-2 rounded-xl bg-rimba-primary text-white text-xs font-bold hover:opacity-95 transition cursor-pointer">
                            + Tambah Kategori
                        </button>
                    </div>
                </div>
            @endif

            <!-- Footer Info -->
            <div class="px-5 py-3.5 bg-slate-50/60 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-500">
                <div>Menampilkan <span class="font-bold text-slate-800">{{ $kategori->count() }}</span> dari <span class="font-bold text-slate-800">{{ $totalKategori }}</span> kategori</div>
                <p class="text-[11px] text-slate-400">Klik nama kategori untuk melihat detail cepat</p>
            </div>
        </section>
    </main>
</div>

<!-- ================= FLOATING BULK ACTION BAR ================= -->
<div id="bulkBar"
     class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[calc(100%-2rem)] max-w-xl bg-slate-900 text-white rounded-2xl shadow-2xl px-4 py-3 flex flex-wrap items-center justify-between gap-3 transition-all duration-200 translate-y-24 opacity-0 pointer-events-none">
    <div class="flex items-center gap-2.5 text-xs font-semibold">
        <span id="bulkCount" class="px-2 py-0.5 rounded-2xl bg-emerald-500 text-white font-extrabold">0</span>
        <span>kategori dipilih</span>
        <button type="button" id="bulkClearBtn" class="text-slate-400 hover:text-white underline text-[11px] ml-1 cursor-pointer">Batal</button>
    </div>

    <form id="bulkActionForm" method="POST" action="{{ $bulkUrl }}" class="flex items-center gap-1.5">
        @csrf
        <input type="hidden" name="action" id="bulkActionInput" value="">
        <div id="bulkIdsContainer"></div>

        <button type="button" data-bulk-submit="aktif"
                class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-xs font-bold transition cursor-pointer">
            Aktifkan
        </button>
        <button type="button" data-bulk-submit="nonaktif"
                class="px-3 py-1.5 rounded-xl bg-slate-700 hover:bg-slate-600 text-xs font-bold transition cursor-pointer">
            Nonaktifkan
        </button>
        <button type="button" data-bulk-submit="hapus"
                class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-xs font-bold transition cursor-pointer">
            Hapus
        </button>
    </form>
</div>

<!-- ================= MODAL TAMBAH / EDIT KATEGORI (DENGAN LIVE PREVIEW) ================= -->
<div id="formModalBackdrop"
     class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] hidden items-center justify-center p-4 overflow-y-auto">
    <div role="dialog" aria-modal="true" aria-labelledby="formModalTitle"
         class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl my-8 overflow-hidden">

        <div class="px-5 sm:px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 id="formModalTitle" class="text-base sm:text-lg font-extrabold text-slate-900">Tambah Kategori Baru</h2>
                <p class="text-xs text-slate-400 mt-0.5">Isi detail kategori dan cek tampilan kartu secara langsung.</p>
            </div>
            <button type="button" id="closeFormModalBtn" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <form id="kategoriForm" method="POST" action="{{ $storeUrl }}" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-5 max-h-[82vh] overflow-y-auto rimba-scroll-light">
            @csrf
            <input type="hidden" name="_method" id="formMethodInput" value="POST">
            <input type="hidden" name="ikon" id="inputIkon" value="tent">
            <input type="hidden" name="warna" id="inputWarna" value="emerald">

            <!-- Live Preview Kartu Katalog -->
            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Live Preview Kartu Katalog</p>
                <div class="bg-white rounded-xl border border-slate-200 p-3.5 flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <div id="previewBadge" class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200 flex items-center justify-center shrink-0 overflow-hidden">
                        </div>
                        <div class="min-w-0">
                            <p id="previewNama" class="text-sm font-extrabold text-slate-900 truncate">Nama Kategori</p>
                            <p id="previewSlug" class="font-mono text-[11px] text-slate-400 truncate">/nama-kategori</p>
                        </div>
                    </div>
                    <span id="previewStatus" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200 shrink-0">
                        Aktif
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Nama Kategori -->
                <div>
                    <label for="inputNama" class="block text-xs font-bold text-slate-700 mb-1.5">Nama Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" id="inputNama" name="nama_kategori" required maxlength="100"
                           placeholder="Contoh: Tenda & Shelter"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                </div>

                <!-- Slug -->
                <div>
                    <label for="inputSlug" class="block text-xs font-bold text-slate-700 mb-1.5">Slug URL <span class="text-slate-400 font-normal">(otomatis)</span></label>
                    <input type="text" id="inputSlug" name="slug" maxlength="120"
                           placeholder="tenda-shelter"
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-mono text-xs text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="inputDeskripsi" class="block text-xs font-bold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea id="inputDeskripsi" name="deskripsi" rows="2" maxlength="1000"
                          placeholder="Tenda dome 2P–6P, ultralight, flysheet, footprint, dan hammock..."
                          class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition"></textarea>
            </div>

            <!-- Pilih Ikon -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Ikon</label>
                <div id="iconPickerGrid" class="grid grid-cols-5 gap-2">
                    @foreach ($iconLabels as $iKey => $iLabel)
                        <button type="button" data-pick-icon="{{ $iKey }}"
                                class="icon-pick-btn flex flex-col items-center justify-center gap-1 py-2.5 px-2 rounded-xl border border-slate-200 bg-white hover:border-rimba-primary/50 text-slate-600 transition cursor-pointer">
                            <span data-render-icon="{{ $iKey }}" class="w-5 h-5 flex items-center justify-center"></span>
                            <span class="text-[10px] font-semibold">{{ $iLabel }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Pilih Warna -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Warna Aksen</label>
                <div id="colorPickerRow" class="flex flex-wrap items-center gap-2">
                    @foreach ($colorMap as $cKey => $cMeta)
                        <button type="button" data-pick-color="{{ $cKey }}"
                                class="color-pick-btn inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:border-slate-300 transition cursor-pointer">
                            <span class="w-3.5 h-3.5 rounded-full {{ $cMeta['swatch'] }}"></span>
                            <span>{{ $cMeta['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Upload Gambar Opsional & Status Aktif -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label for="inputGambar" class="block text-xs font-bold text-slate-700 mb-1.5">Thumbnail Gambar <span class="text-slate-400 font-normal">(opsional, maks 2MB)</span></label>
                    <input type="file" id="inputGambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-rimba-primary hover:file:bg-emerald-100 cursor-pointer">
                </div>

                <div class="pt-2 sm:pt-5">
                    <input type="hidden" name="is_active" value="0">
                    <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                        <input type="checkbox" id="inputIsActive" name="is_active" value="1" checked
                               class="w-4 h-4 rounded border-slate-300 text-rimba-primary focus:ring-rimba-primary">
                        <span class="text-xs font-bold text-slate-700">Tampilkan aktif di katalog pengguna</span>
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:justify-end gap-2">
                <button type="button" id="cancelFormModalBtn"
                        class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" id="submitFormBtn"
                        class="px-5 py-2.5 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= SLIDE-OVER DRAWER DETAIL KATEGORI ================= -->
<div id="detailBackdrop"
     class="fixed inset-0 z-50 bg-slate-900/45 backdrop-blur-[2px] opacity-0 pointer-events-none transition-opacity duration-200 flex justify-end">
    <aside id="detailPanel"
           role="dialog" aria-modal="true"
           class="w-full sm:max-w-md bg-white h-full shadow-2xl flex flex-col transform translate-x-full transition-transform duration-300 ease-out">

        <div class="px-6 py-5 border-b border-slate-100 flex items-start justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div id="drawerIconBox" class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 overflow-hidden"></div>
                <div class="min-w-0">
                    <h2 id="drawerNama" class="text-base font-extrabold text-slate-900 truncate">-</h2>
                    <p id="drawerSlug" class="font-mono text-xs text-slate-400 truncate">/-</p>
                </div>
            </div>
            <button type="button" id="closeDetailBtn" class="p-2 -mr-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5 rimba-scroll-light">
            <div class="grid grid-cols-3 gap-2.5 text-center">
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Urutan</p>
                    <p id="drawerUrutan" class="text-lg font-extrabold text-slate-900 mt-0.5">#0</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Alat</p>
                    <p id="drawerAlatCount" class="text-lg font-extrabold text-slate-900 mt-0.5">0</p>
                </div>
                <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-3">
                    <p class="text-[10px] font-bold uppercase text-slate-400">Status</p>
                    <p id="drawerStatus" class="text-xs font-extrabold mt-1.5">-</p>
                </div>
            </div>

            <div>
                <h3 class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Deskripsi</h3>
                <p id="drawerDeskripsi" class="text-xs leading-relaxed text-slate-700 bg-slate-50 border border-slate-200/70 rounded-2xl p-4 whitespace-pre-line">-</p>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-4 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-400">Dibuat</span>
                    <span id="drawerCreated" class="font-semibold text-slate-700">-</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Terakhir Diubah</span>
                    <span id="drawerUpdated" class="font-semibold text-slate-700">-</span>
                </div>
            </div>
        </div>

        <div class="p-5 border-t border-slate-100 flex items-center gap-2">
            <button type="button" id="drawerEditBtn"
                    class="flex-1 py-2.5 px-4 rounded-xl bg-rimba-primary hover:opacity-95 text-white text-xs font-bold transition cursor-pointer">
                Edit Kategori
            </button>
            <button type="button" id="drawerDeleteBtn"
                    class="py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer">
                Hapus
            </button>
        </div>
    </aside>
</div>

<!-- ================= MODAL HAPUS CERDAS (PINDAH ALAT JIKA ADA ISI) ================= -->
<div id="deleteModalBackdrop"
     class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-[2px] hidden items-center justify-center p-4">
    <div role="dialog" aria-modal="true" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden">
        <form id="deleteForm" method="POST" action="#" class="p-6 space-y-4">
            @csrf
            @method('DELETE')

            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Hapus Kategori?</h3>
                    <p id="deleteModalDesc" class="text-xs text-slate-500 mt-1 leading-relaxed"></p>
                </div>
            </div>

            <!-- Muncul otomatis hanya jika kategori masih memiliki alat -->
            <div id="relocateWrap" class="hidden rounded-xl bg-amber-50 border border-amber-200 p-3.5 space-y-2">
                <label for="targetKategoriSelect" class="block text-xs font-bold text-amber-900">
                    Pindahkan semua alat ke kategori lain terlebih dahulu:
                </label>
                <select id="targetKategoriSelect" name="target_kategori_id"
                        class="w-full px-3 py-2 rounded-xl bg-white border border-amber-300 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-amber-400">
                </select>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" id="cancelDeleteBtn"
                        class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                    Ya, Hapus Kategori
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ================= TOAST CONTAINER ================= -->
<div id="toastContainer" class="fixed bottom-4 left-4 right-4 sm:left-auto sm:right-5 sm:bottom-5 z-[70] flex flex-col gap-2 pointer-events-none"></div>

<!-- ================= SCRIPT INTERAKSI & INTEGRASI BACKEND ================= -->
<script>
    (function () {
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const DATA = @json($kategoriPayloads);
        const ALL_CATS = @json($semuaKategori);

        const URLS = {
            store:   @json($storeUrl),
            reorder: @json($reorderUrl),
            update:  @json($updateUrlTemplate),
            toggle:  @json($toggleUrlTemplate),
            destroy: @json($destroyUrlTemplate),
        };

        const COLORS = {
            emerald: { bg: 'bg-emerald-50', text: 'text-emerald-700', ring: 'ring-emerald-200' },
            amber:   { bg: 'bg-amber-50',   text: 'text-amber-700',   ring: 'ring-amber-200' },
            sky:     { bg: 'bg-sky-50',     text: 'text-sky-700',     ring: 'ring-sky-200' },
            coral:   { bg: 'bg-orange-50',  text: 'text-orange-700',  ring: 'ring-orange-200' },
            violet:  { bg: 'bg-violet-50',  text: 'text-violet-700',  ring: 'ring-violet-200' },
            teal:    { bg: 'bg-teal-50',    text: 'text-teal-700',    ring: 'ring-teal-200' },
            rose:    { bg: 'bg-rose-50',    text: 'text-rose-700',    ring: 'ring-rose-200' },
            slate:   { bg: 'bg-slate-100',  text: 'text-slate-700',   ring: 'ring-slate-200' },
        };

        const ICONS = {
            tent:       '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L12 4 3 20zm9-7v7m0-7l-3.5 7m3.5-7l3.5 7"/></svg>',
            moon:       '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>',
            backpack:   '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5a3 3 0 016 0v1h1.5A2.5 2.5 0 0119 8.5v10A2.5 2.5 0 0116.5 21h-9A2.5 2.5 0 015 18.5v-10A2.5 2.5 0 017.5 6H9V5zm0 7h6m-6 4h6"/></svg>',
            flame:      '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z"/></svg>',
            flashlight: '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18"/></svg>',
            shirt:      '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0M4 8l4-3h8l4 3-2 4-2-1v9H8v-9l-2 1-2-4z"/></svg>',
            compass:    '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18zm3-12l-2 5-5 2 2-5 5-2z"/></svg>',
            chair:      '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 5h12v7H6V5zm0 7l-1.5 7M18 12l1.5 7M5 15h14"/></svg>',
            package:    '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>',
            mountain:   '<svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 20l6-11 4 7 3-5 5 9H3z"/></svg>',
        };

        // Render semua ikon SVG yang bertanda data-render-icon
        document.querySelectorAll('[data-render-icon]').forEach((el) => {
            el.innerHTML = ICONS[el.dataset.renderIcon] || ICONS.tent;
        });

        const showToast = (msg, isError = false) => {
            const box = document.getElementById('toastContainer');
            const el = document.createElement('div');
            el.className = `pointer-events-auto px-4 py-3 rounded-xl text-white text-xs font-semibold shadow-lg transition-all duration-300 ${isError ? 'bg-rose-600' : 'bg-slate-900'}`;
            el.textContent = msg;
            box.appendChild(el);
            setTimeout(() => {
                el.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => el.remove(), 250);
            }, 2600);
        };

        const slugify = (str) => String(str || '')
            .toLowerCase().trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');

        // ================= 1. SWITCH VIEW GRID <-> TABEL =================
        const gridView  = document.getElementById('gridViewContainer');
        const tableView = document.getElementById('tableViewContainer');
        const viewBtns  = document.querySelectorAll('.view-toggle-btn');

        const setViewMode = (mode) => {
            if (!gridView || !tableView) return;
            const isGrid = mode !== 'table';
            gridView.classList.toggle('hidden', !isGrid);
            tableView.classList.toggle('hidden', isGrid);
            localStorage.setItem('rimba_kategori_view', isGrid ? 'grid' : 'table');

            viewBtns.forEach((btn) => {
                const active = btn.dataset.viewMode === (isGrid ? 'grid' : 'table');
                btn.className = 'view-toggle-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-2xl text-xs font-semibold transition cursor-pointer ' +
                    (active ? 'bg-white text-rimba-primary shadow-sm' : 'text-slate-500 hover:text-slate-800');
            });
        };

        viewBtns.forEach((btn) => btn.addEventListener('click', () => setViewMode(btn.dataset.viewMode)));
        setViewMode(localStorage.getItem('rimba_kategori_view') || 'grid');

        // ================= 2. TOGGLE STATUS INSTAN (AJAX PATCH) =================
        document.querySelectorAll('[data-toggle-id]').forEach((btn) => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const id = btn.dataset.toggleId;
                const url = URLS.toggle.replace('__ID__', id);

                btn.disabled = true;
                try {
                    const res = await fetch(url, {
                        method: 'PATCH',
                        headers: {
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal mengubah status.');

                    const active = Boolean(json.is_active);
                    if (DATA[id]) DATA[id].is_active = active;

                    // Sinkronkan tombol status di Grid dan Tabel sekaligus
                    document.querySelectorAll(`[data-toggle-id="${id}"]`).forEach((b) => {
                        b.className = 'status-toggle-btn inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold transition cursor-pointer ' +
                            (active
                                ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200 hover:bg-emerald-100'
                                : 'bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200 hover:bg-slate-200');
                        b.querySelector('.status-dot').className = 'status-dot w-1.5 h-1.5 rounded-full ' + (active ? 'bg-emerald-500' : 'bg-slate-400');
                        b.querySelector('.status-label').textContent = active ? 'Aktif' : 'Nonaktif';
                    });

                    // Update angka KPI aktif & nonaktif
                    const kpiAktif    = document.getElementById('kpiAktif');
                    const kpiNonaktif = document.getElementById('kpiNonaktif');
                    const curA = parseInt(kpiAktif.textContent.replace(/\D/g, ''), 10) || 0;
                    const curN = parseInt(kpiNonaktif.textContent.replace(/\D/g, ''), 10) || 0;
                    kpiAktif.textContent    = (active ? curA + 1 : Math.max(0, curA - 1)).toLocaleString('id-ID');
                    kpiNonaktif.textContent = (active ? Math.max(0, curN - 1) : curN + 1).toLocaleString('id-ID');

                    showToast(json.message);
                } catch (err) {
                    showToast(err.message || 'Gagal mengubah status.', true);
                } finally {
                    btn.disabled = false;
                }
            });
        });

        // ================= 3. DRAG & DROP REORDER (AJAX PATCH) =================
        const setupDragContainer = (container) => {
            if (!container) return;
            let draggedEl = null;

            container.addEventListener('dragstart', (e) => {
                const item = e.target.closest('.cat-draggable');
                if (!item || item.getAttribute('draggable') !== 'true') return;
                draggedEl = item;
                item.classList.add('dragging-item');
                e.dataTransfer.effectAllowed = 'move';
            });

            container.addEventListener('dragend', () => {
                if (draggedEl) draggedEl.classList.remove('dragging-item');
                container.querySelectorAll('.drag-over-card').forEach((el) => el.classList.remove('drag-over-card'));
                draggedEl = null;
            });

            container.addEventListener('dragover', (e) => {
                if (!draggedEl) return;
                e.preventDefault();
                const target = e.target.closest('.cat-draggable');
                container.querySelectorAll('.drag-over-card').forEach((el) => el.classList.remove('drag-over-card'));
                if (target && target !== draggedEl) {
                    target.classList.add('drag-over-card');
                }
            });

            container.addEventListener('drop', async (e) => {
                if (!draggedEl) return;
                e.preventDefault();
                const target = e.target.closest('.cat-draggable');
                container.querySelectorAll('.drag-over-card').forEach((el) => el.classList.remove('drag-over-card'));
                if (!target || target === draggedEl) return;

                const items = Array.from(container.querySelectorAll('.cat-draggable'));
                const fromIdx = items.indexOf(draggedEl);
                const toIdx   = items.indexOf(target);

                if (fromIdx < toIdx) {
                    target.after(draggedEl);
                } else {
                    target.before(draggedEl);
                }

                // Ambil urutan ID terbaru & perbarui nomor #urutan di UI
                const newOrder = Array.from(container.querySelectorAll('.cat-draggable')).map((el, idx) => {
                    const id = Number(el.dataset.catId);
                    document.querySelectorAll(`[data-cat-id="${id}"] .urutan-number`).forEach((n) => n.textContent = idx + 1);
                    if (DATA[id]) DATA[id].urutan = idx + 1;
                    return id;
                });

                try {
                    const res = await fetch(URLS.reorder, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': CSRF,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ order: newOrder }),
                    });
                    const json = await res.json();
                    if (!res.ok) throw new Error(json.message || 'Gagal menyimpan urutan.');
                    showToast(json.message);
                } catch (err) {
                    showToast(err.message || 'Gagal menyimpan urutan.', true);
                }
            });
        };

        setupDragContainer(gridView);
        setupDragContainer(document.getElementById('tableSortableBody'));

        // ================= 4. BULK SELECTION & ACTION =================
        const bulkBar    = document.getElementById('bulkBar');
        const bulkCount  = document.getElementById('bulkCount');
        const selectAll  = document.getElementById('selectAllCheckbox');
        const selectedIds = new Set();

        const syncBulkUI = () => {
            document.querySelectorAll('.cat-checkbox').forEach((cb) => {
                cb.checked = selectedIds.has(cb.value);
            });
            const count = selectedIds.size;
            bulkCount.textContent = count;
            bulkBar.classList.toggle('translate-y-24', count === 0);
            bulkBar.classList.toggle('opacity-0', count === 0);
            bulkBar.classList.toggle('pointer-events-none', count === 0);
            if (selectAll) {
                const totalUnique = Object.keys(DATA).length;
                selectAll.checked = totalUnique > 0 && count === totalUnique;
            }
        };

        document.querySelectorAll('.cat-checkbox').forEach((cb) => {
            cb.addEventListener('change', (e) => {
                e.stopPropagation();
                if (cb.checked) selectedIds.add(cb.value);
                else selectedIds.delete(cb.value);
                syncBulkUI();
            });
        });

        selectAll?.addEventListener('change', () => {
            selectedIds.clear();
            if (selectAll.checked) {
                Object.keys(DATA).forEach((id) => selectedIds.add(String(id)));
            }
            syncBulkUI();
        });

        document.getElementById('bulkClearBtn')?.addEventListener('click', () => {
            selectedIds.clear();
            syncBulkUI();
        });

        document.querySelectorAll('[data-bulk-submit]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (selectedIds.size === 0) return;
                const action = btn.dataset.bulkSubmit;
                if (action === 'hapus' && !confirm(`Yakin ingin menghapus ${selectedIds.size} kategori terpilih? (Kategori yang masih berisi alat akan otomatis dilewati)`)) {
                    return;
                }
                document.getElementById('bulkActionInput').value = action;
                const container = document.getElementById('bulkIdsContainer');
                container.innerHTML = '';
                selectedIds.forEach((id) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = id;
                    container.appendChild(input);
                });
                document.getElementById('bulkActionForm').submit();
            });
        });

        // ================= 5. MODAL TAMBAH / EDIT + LIVE PREVIEW =================
        const formModal    = document.getElementById('formModalBackdrop');
        const kategoriForm = document.getElementById('kategoriForm');
        const methodInput  = document.getElementById('formMethodInput');
        const modalTitle   = document.getElementById('formModalTitle');
        const submitBtn    = document.getElementById('submitFormBtn');

        const inputNama      = document.getElementById('inputNama');
        const inputSlug      = document.getElementById('inputSlug');
        const inputDeskripsi = document.getElementById('inputDeskripsi');
        const inputIkon      = document.getElementById('inputIkon');
        const inputWarna     = document.getElementById('inputWarna');
        const inputGambar    = document.getElementById('inputGambar');
        const inputIsActive  = document.getElementById('inputIsActive');

        const previewBadge  = document.getElementById('previewBadge');
        const previewNama   = document.getElementById('previewNama');
        const previewSlug   = document.getElementById('previewSlug');
        const previewStatus = document.getElementById('previewStatus');

        let slugTouchedManually = false;
        let currentPreviewImage = null;

        const updateLivePreview = () => {
            const nama   = inputNama.value.trim() || 'Nama Kategori';
            const slug   = inputSlug.value.trim() || slugify(nama) || 'nama-kategori';
            const ikon   = inputIkon.value || 'tent';
            const warna  = COLORS[inputWarna.value] || COLORS.emerald;
            const active = inputIsActive.checked;

            previewNama.textContent = nama;
            previewSlug.textContent = '/' + slug;
            previewStatus.textContent = active ? 'Aktif' : 'Nonaktif';
            previewStatus.className = 'px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 ' +
                (active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-200' : 'bg-slate-100 text-slate-500 ring-1 ring-inset ring-slate-200');

            if (currentPreviewImage) {
                previewBadge.className = 'w-11 h-11 rounded-xl border border-slate-200 shrink-0 overflow-hidden';
                previewBadge.innerHTML = `<img src="${currentPreviewImage}" alt="Preview" class="w-full h-full object-cover">`;
            } else {
                previewBadge.className = `w-11 h-11 rounded-xl ${warna.bg} ${warna.text} ring-1 ring-inset ${warna.ring} flex items-center justify-center shrink-0`;
                previewBadge.innerHTML = ICONS[ikon] || ICONS.tent;
            }

            // Highlight pilihan ikon & warna aktif
            document.querySelectorAll('.icon-pick-btn').forEach((b) => {
                const picked = b.dataset.pickIcon === ikon;
                b.className = 'icon-pick-btn flex flex-col items-center justify-center gap-1 py-2.5 px-2 rounded-xl border transition cursor-pointer ' +
                    (picked ? 'border-rimba-primary bg-emerald-50 text-rimba-primary ring-1 ring-rimba-primary' : 'border-slate-200 bg-white hover:border-slate-300 text-slate-600');
            });

            document.querySelectorAll('.color-pick-btn').forEach((b) => {
                const picked = b.dataset.pickColor === (inputWarna.value || 'emerald');
                b.className = 'color-pick-btn inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border text-xs font-semibold transition cursor-pointer ' +
                    (picked ? 'border-rimba-primary bg-emerald-50 text-rimba-primary ring-1 ring-rimba-primary' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300');
            });
        };

        const openCreateModal = () => {
            slugTouchedManually = false;
            currentPreviewImage = null;
            kategoriForm.action = URLS.store;
            methodInput.value   = 'POST';
            modalTitle.textContent = 'Tambah Kategori Baru';
            submitBtn.textContent  = 'Simpan Kategori';

            inputNama.value      = '';
            inputSlug.value      = '';
            inputDeskripsi.value = '';
            inputIkon.value      = 'tent';
            inputWarna.value     = 'emerald';
            inputGambar.value    = '';
            inputIsActive.checked = true;

            updateLivePreview();
            formModal.classList.remove('hidden');
            formModal.classList.add('flex');
            setTimeout(() => inputNama.focus(), 50);
        };

        const openEditModal = (id) => {
            const item = DATA[id];
            if (!item) return;

            slugTouchedManually = true;
            currentPreviewImage = item.gambar_url || null;
            kategoriForm.action = URLS.update.replace('__ID__', id);
            methodInput.value   = 'PUT';
            modalTitle.textContent = `Edit Kategori: ${item.nama_kategori}`;
            submitBtn.textContent  = 'Perbarui Kategori';

            inputNama.value       = item.nama_kategori;
            inputSlug.value       = item.slug;
            inputDeskripsi.value  = item.deskripsi || '';
            inputIkon.value       = item.ikon || 'tent';
            inputWarna.value      = item.warna || 'emerald';
            inputGambar.value     = '';
            inputIsActive.checked = Boolean(item.is_active);

            updateLivePreview();
            formModal.classList.remove('hidden');
            formModal.classList.add('flex');
        };

        const closeFormModal = () => {
            formModal.classList.add('hidden');
            formModal.classList.remove('flex');
        };

        inputNama.addEventListener('input', () => {
            if (!slugTouchedManually) inputSlug.value = slugify(inputNama.value);
            updateLivePreview();
        });
        inputSlug.addEventListener('input', () => {
            slugTouchedManually = inputSlug.value.trim() !== '';
            updateLivePreview();
        });
        inputIsActive.addEventListener('change', updateLivePreview);
        inputGambar.addEventListener('change', () => {
            const file = inputGambar.files?.[0];
            if (file) {
                currentPreviewImage = URL.createObjectURL(file);
            } else {
                currentPreviewImage = null;
            }
            updateLivePreview();
        });

        document.querySelectorAll('.icon-pick-btn').forEach((b) => {
            b.addEventListener('click', () => {
                inputIkon.value = b.dataset.pickIcon;
                currentPreviewImage = null;
                updateLivePreview();
            });
        });

        document.querySelectorAll('.color-pick-btn').forEach((b) => {
            b.addEventListener('click', () => {
                inputWarna.value = b.dataset.pickColor;
                updateLivePreview();
            });
        });

        document.getElementById('openCreateBtn')?.addEventListener('click', openCreateModal);
        document.getElementById('emptyCreateBtn')?.addEventListener('click', openCreateModal);
        document.getElementById('closeFormModalBtn')?.addEventListener('click', closeFormModal);
        document.getElementById('cancelFormModalBtn')?.addEventListener('click', closeFormModal);
        formModal.addEventListener('click', (e) => { if (e.target === formModal) closeFormModal(); });

        document.querySelectorAll('[data-edit-id]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                openEditModal(btn.dataset.editId);
            });
        });

        // ================= 6. SLIDE-OVER DETAIL DRAWER =================
        const detailBackdrop = document.getElementById('detailBackdrop');
        const detailPanel    = document.getElementById('detailPanel');
        let activeDetailId   = null;

        const openDetail = (id) => {
            const item = DATA[id];
            if (!item) return;
            activeDetailId = id;

            const c = COLORS[item.warna] || COLORS.emerald;
            const iconBox = document.getElementById('drawerIconBox');
            if (item.gambar_url) {
                iconBox.className = 'w-12 h-12 rounded-2xl border border-slate-200 shrink-0 overflow-hidden';
                iconBox.innerHTML = `<img src="${item.gambar_url}" alt="" class="w-full h-full object-cover">`;
            } else {
                iconBox.className = `w-12 h-12 rounded-2xl ${c.bg} ${c.text} ring-1 ring-inset ${c.ring} flex items-center justify-center shrink-0`;
                iconBox.innerHTML = ICONS[item.ikon] || ICONS.tent;
            }

            document.getElementById('drawerNama').textContent      = item.nama_kategori;
            document.getElementById('drawerSlug').textContent      = '/' + item.slug;
            document.getElementById('drawerUrutan').textContent    = '#' + item.urutan;
            document.getElementById('drawerAlatCount').textContent = item.produk_count;
            document.getElementById('drawerStatus').textContent    = item.is_active ? 'Aktif' : 'Nonaktif';
            document.getElementById('drawerStatus').className      = 'text-xs font-extrabold mt-1.5 ' + (item.is_active ? 'text-emerald-600' : 'text-slate-500');
            document.getElementById('drawerDeskripsi').textContent = item.deskripsi || 'Belum ada deskripsi.';
            document.getElementById('drawerCreated').textContent   = item.created_at;
            document.getElementById('drawerUpdated').textContent   = item.updated_at;

            detailBackdrop.classList.remove('opacity-0', 'pointer-events-none');
            detailPanel.classList.remove('translate-x-full');
        };

        const closeDetail = () => {
            detailBackdrop.classList.add('opacity-0', 'pointer-events-none');
            detailPanel.classList.add('translate-x-full');
        };

        document.querySelectorAll('[data-open-detail]').forEach((el) => {
            el.addEventListener('click', (e) => {
                if (e.target.closest('input, button')) return;
                openDetail(el.dataset.openDetail);
            });
        });

        document.getElementById('closeDetailBtn')?.addEventListener('click', closeDetail);
        detailBackdrop.addEventListener('click', (e) => { if (e.target === detailBackdrop) closeDetail(); });

        document.getElementById('drawerEditBtn')?.addEventListener('click', () => {
            const id = activeDetailId;
            closeDetail();
            if (id) openEditModal(id);
        });

        document.getElementById('drawerDeleteBtn')?.addEventListener('click', () => {
            const id = activeDetailId;
            closeDetail();
            if (id) openDeleteModal(id);
        });

        // ================= 7. MODAL HAPUS CERDAS =================
        const deleteBackdrop = document.getElementById('deleteModalBackdrop');
        const deleteForm     = document.getElementById('deleteForm');
        const deleteDesc     = document.getElementById('deleteModalDesc');
        const relocateWrap   = document.getElementById('relocateWrap');
        const targetSelect   = document.getElementById('targetKategoriSelect');

        const openDeleteModal = (id) => {
            const item = DATA[id];
            if (!item) return;

            deleteForm.action = URLS.destroy.replace('__ID__', id);

            if (item.produk_count > 0) {
                deleteDesc.textContent = `Kategori "${item.nama_kategori}" masih memiliki ${item.produk_count} alat terdaftar. Alat akan dipindahkan dulu ke kategori tujuan sebelum kategori ini dihapus.`;
                relocateWrap.classList.remove('hidden');
                targetSelect.required = true;
                targetSelect.innerHTML = '';

                ALL_CATS.filter((c) => Number(c.id) !== Number(id)).forEach((c) => {
                    const opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.nama_kategori;
                    targetSelect.appendChild(opt);
                });
            } else {
                deleteDesc.textContent = `Kategori "${item.nama_kategori}" akan dihapus (soft delete). Kamu masih bisa membatalkannya lewat tombol Undo setelah dihapus.`;
                relocateWrap.classList.add('hidden');
                targetSelect.required = false;
                targetSelect.innerHTML = '';
            }

            deleteBackdrop.classList.remove('hidden');
            deleteBackdrop.classList.add('flex');
        };

        const closeDeleteModal = () => {
            deleteBackdrop.classList.add('hidden');
            deleteBackdrop.classList.remove('flex');
        };

        document.querySelectorAll('[data-delete-id]').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                openDeleteModal(btn.dataset.deleteId);
            });
        });

        document.getElementById('cancelDeleteBtn')?.addEventListener('click', closeDeleteModal);
        deleteBackdrop.addEventListener('click', (e) => { if (e.target === deleteBackdrop) closeDeleteModal(); });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeFormModal();
                closeDetail();
                closeDeleteModal();
            }
        });
    })();
</script>
</body>
</html>
