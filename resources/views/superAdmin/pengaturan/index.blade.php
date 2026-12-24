<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan Sistem — {{ $settings['nama_platform'] ?? 'RimbaRent' }} Super Admin</title>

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
                            deep: '#0B2347',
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
        input[type="range"].rimba-range {
            accent-color: #1565D8;
        }
    </style>
</head>
<body class="bg-[#F4F6FA] text-slate-800 antialiased font-sans">

@php
    $currentTab = old('group', $activeTab ?? 'umum');
    $validTabs  = ['umum', 'transaksi', 'pembayaran', 'operasional'];
    if (!in_array($currentTab, $validTabs, true)) {
        $currentTab = 'umum';
    }

    $isOldGroup = fn (string $g): bool => old('group') === $g;

    $val = function (string $group, string $key, mixed $default = '') use ($settings, $isOldGroup) {
        if ($isOldGroup($group)) {
            return old($key, $settings[$key] ?? $default);
        }
        return $settings[$key] ?? $default;
    };

    $boolVal = function (string $group, string $key, bool $default = false) use ($settings, $isOldGroup): bool {
        if ($isOldGroup($group)) {
            return (bool) old($key, false);
        }
        return array_key_exists($key, $settings) ? (bool) $settings[$key] : $default;
    };

    $metodeAktif = $isOldGroup('pembayaran')
        ? (array) old('metode_pembayaran_aktif', [])
        : (array) ($settings['metode_pembayaran_aktif'] ?? ['qris', 'bca_va', 'bri_va', 'mandiri_va', 'bni_va', 'gopay']);

    $resolveImg = function (?string $path): ?string {
        if (!$path || trim($path) === '') return null;
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        return asset('storage/' . ltrim($path, '/'));
    };

    $logoUrl    = $resolveImg($settings['logo'] ?? null);
    $faviconUrl = $resolveImg($settings['favicon'] ?? null);

    $updateUrl = route('update.pengaturan.sistem');
    $cekUrl    = route('cek.koneksi.pembayaran');
    $indexUrl  = route('pengaturan.sistem');

    $namaPlatform    = $val('umum', 'nama_platform', 'RimbaRent');
    $tagline         = $val('umum', 'tagline', 'Sewa Alat Outdoor & Camping Terpercaya');
    $tipeLayanan     = $val('transaksi', 'tipe_biaya_layanan', 'nominal');
    $biayaLayanan    = $val('transaksi', 'biaya_layanan', 5000);
    $komisiDefault   = $val('transaksi', 'komisi_default', 5);
    $paymentMode     = $val('pembayaran', 'payment_mode', 'sandbox');
    $maintenanceOn   = $boolVal('operasional', 'maintenance_mode', false);
    $maintenanceText = $val('operasional', 'maintenance_pesan', 'Sistem RimbaRent sedang dalam pemeliharaan berkala untuk meningkatkan kenyamanan Anda. Silakan kembali beberapa saat lagi.');
    $maxUploadMb     = (int) $val('operasional', 'max_upload_mb', 2);

    $metodeGroups = [
        'Pembayaran Instan' => [
            'qris' => ['label' => 'QRIS', 'desc' => 'Scan dari semua e-wallet & m-banking', 'badge' => 'Populer'],
        ],
        'Virtual Account (Transfer Bank)' => [
            'bca_va'     => ['label' => 'BCA Virtual Account',     'desc' => 'Verifikasi otomatis 24 jam', 'badge' => 'VA'],
            'bri_va'     => ['label' => 'BRI Virtual Account',     'desc' => 'BRIVA otomatis',             'badge' => 'VA'],
            'mandiri_va' => ['label' => 'Mandiri Virtual Account', 'desc' => 'Livin / ATM Mandiri',        'badge' => 'VA'],
            'bni_va'     => ['label' => 'BNI Virtual Account',     'desc' => 'Mobile / ATM BNI',           'badge' => 'VA'],
        ],
        'E-Wallet' => [
            'gopay' => ['label' => 'GoPay', 'desc' => 'Bayar langsung via aplikasi Gojek', 'badge' => 'E-Wallet'],
            'ovo'   => ['label' => 'OVO',   'desc' => 'Notifikasi push ke aplikasi OVO',   'badge' => 'E-Wallet'],
            'dana'  => ['label' => 'DANA',  'desc' => 'Checkout cepat saldo DANA',         'badge' => 'E-Wallet'],
        ],
    ];

    $tabsMeta = [
        'umum' => [
            'label' => 'Umum & Identitas',
            'short' => 'Umum',
            'desc'  => 'Nama, logo, kontak & sosmed',
        ],
        'transaksi' => [
            'label' => 'Transaksi & Biaya',
            'short' => 'Transaksi',
            'desc'  => 'Komisi, layanan, withdraw & denda',
        ],
        'pembayaran' => [
            'label' => 'Pembayaran',
            'short' => 'Pembayaran',
            'desc'  => 'Midtrans & metode bayar aktif',
        ],
        'operasional' => [
            'label' => 'Operasional',
            'short' => 'Operasional',
            'desc'  => 'Verifikasi mitra, maintenance & notif',
        ],
    ];
@endphp

<div class="min-h-screen flex flex-col lg:flex-row">

    {{-- Sidebar Super Admin --}}
    @include('layouts.superadmin-sidebar', [
        'pendingVerifikasi' => $pendingVerifikasi ?? 0,
        'pendingKomplain'   => $pendingKomplain ?? 0,
        'pendingPenarikan'  => $pendingPenarikan ?? 0,
    ])

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 max-w-[1400px] w-full mx-auto space-y-5 sm:space-y-6 pb-20">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400 mb-1.5" aria-label="Breadcrumb">
                    <a href="{{ Route::has('halaman.super.admin') ? route('halaman.super.admin') : '#' }}" class="hover:text-rimba-primary transition">Dashboard</a>
                    <span>/</span>
                    <span class="text-slate-600 font-semibold">Pengaturan Sistem</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl lg:text-[26px] font-extrabold tracking-tight text-slate-900">
                        Pengaturan Sistem
                    </h1>

                    @if ($maintenanceOn)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700 ring-1 ring-inset ring-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                            Mode Maintenance Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Sistem Online
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Pusat konfigurasi identitas platform, skema biaya & komisi, payment gateway, dan saklar operasional RimbaRent.
                </p>
            </div>

            <!-- Info Update Terakhir -->
            <div class="flex items-center gap-2.5 shrink-0">
                @if ($lastUpdated)
                    <div class="hidden sm:flex flex-col items-end text-right px-3.5 py-2 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Terakhir Diubah</span>
                        <span class="text-xs font-semibold text-slate-700">
                            {{ $lastUpdated->translatedFormat('d M Y, H:i') }}
                            @if ($lastUpdatedBy)
                                <span class="text-slate-400">·</span> {{ $lastUpdatedBy }}
                            @endif
                        </span>
                    </div>
                @endif

                <a href="{{ $indexUrl }}?tab={{ $currentTab }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white border border-slate-200/90 text-xs font-semibold text-slate-600 hover:text-slate-900 hover:bg-slate-50 shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span>Refresh</span>
                </a>
            </div>
        </div>

        <!-- Ringkasan Status Cepat (4 Kartu Mini) -->
        <section class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4" aria-label="Status pengaturan aktif">
            <div class="bg-rimba-primary text-white rounded-2xl p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-emerald-100/80">Biaya Layanan</p>
                <p class="text-lg sm:text-xl font-extrabold mt-1">
                    @if ($tipeLayanan === 'persen')
                        {{ rtrim(rtrim(number_format((float) $biayaLayanan, 2, ',', '.'), '0'), ',') }}%
                    @else
                        Rp {{ number_format((float) $biayaLayanan, 0, ',', '.') }}
                    @endif
                </p>
                <p class="text-[11px] text-emerald-100/70 mt-0.5">
                    Komisi mitra: {{ rtrim(rtrim(number_format((float) $komisiDefault, 2, ',', '.'), '0'), ',') }}%
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-400">Payment Gateway</p>
                <div class="flex items-center gap-2 mt-1">
                    <p class="text-lg sm:text-xl font-extrabold text-slate-900">{{ ucfirst($paymentMode) }}</p>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $paymentMode === 'production' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                        {{ $paymentMode === 'production' ? 'Live' : 'Testing' }}
                    </span>
                </div>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ count($metodeAktif) }} metode pembayaran aktif</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm">
                <p class="text-[11px] font-semibold text-slate-400">Verifikasi Mitra Baru</p>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 mt-1">
                    {{ $boolVal('operasional', 'wajib_verifikasi_mitra', true) ? 'Wajib ACC' : 'Otomatis Aktif' }}
                </p>
                <p class="text-[11px] text-slate-400 mt-0.5">Batas upload: maks {{ $maxUploadMb }} MB</p>
            </div>

            <div class="bg-white rounded-2xl border {{ $maintenanceOn ? 'border-rose-300 bg-rose-50/40' : 'border-slate-200/80' }} p-4 shadow-sm">
                <p class="text-[11px] font-semibold {{ $maintenanceOn ? 'text-rose-500' : 'text-slate-400' }}">Akses Publik</p>
                <p class="text-lg sm:text-xl font-extrabold {{ $maintenanceOn ? 'text-rose-700' : 'text-slate-900' }} mt-1">
                    {{ $maintenanceOn ? 'Maintenance' : 'Terbuka Normal' }}
                </p>
                <p class="text-[11px] {{ $maintenanceOn ? 'text-rose-500' : 'text-slate-400' }} mt-0.5">
                    {{ $maintenanceOn ? 'Pengguna melihat halaman jeda' : 'Pelanggan & mitra dapat akses' }}
                </p>
            </div>
        </section>

        <!-- Flash Success -->
        @if (session('success'))
            <div class="flex items-start gap-2.5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Flash Error -->
        @if (session('error'))
            <div class="flex items-start gap-2.5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span class="font-semibold">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm shadow-sm">
                <p class="font-bold mb-1">Periksa kembali data yang kamu masukkan:</p>
                <ul class="list-disc list-inside space-y-0.5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Peringatan jika tabel belum di-seed -->
        @if (empty($settings))
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs sm:text-sm flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
                <div>
                    <p class="font-bold">Data awal tabel <code class="font-mono">pengaturan_sistems</code> masih kosong.</p>
                    <p class="text-xs text-amber-800 mt-0.5">Jalankan seeder pengaturan terlebih dahulu agar perubahan dari form di bawah bisa tersimpan ke database.</p>
                </div>
            </div>
        @endif

        <!-- ================= LAYOUT TAB + PANEL PENGATURAN ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6 items-start">

            <!-- Navigasi Tab (Horizontal di Mobile, Vertikal Sticky di Desktop) -->
            <aside class="lg:col-span-3 lg:sticky lg:top-6">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-2 sm:p-2.5">
                    <p class="hidden lg:block px-3 pt-1.5 pb-2 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        Menu Pengaturan
                    </p>

                    <nav class="rimba-scroll-light flex lg:flex-col gap-1.5 overflow-x-auto lg:overflow-visible pb-0.5 lg:pb-0" role="tablist">
                        @foreach ($tabsMeta as $tabKey => $tab)
                            @php $isAct = $currentTab === $tabKey; @endphp
                            <button type="button"
                                    role="tab"
                                    data-tab-target="{{ $tabKey }}"
                                    aria-selected="{{ $isAct ? 'true' : 'false' }}"
                                    class="tab-nav-btn group flex items-center gap-3 px-3.5 py-2.5 lg:py-3 rounded-xl text-left whitespace-nowrap lg:whitespace-normal transition cursor-pointer shrink-0 lg:shrink
                                           {{ $isAct ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100/90 hover:text-slate-900' }}">
                                <span class="tab-icon-wrap w-8 h-8 rounded-2xl flex items-center justify-center shrink-0 transition
                                             {{ $isAct ? 'bg-white/15 text-emerald-100' : 'bg-slate-100 text-slate-500 group-hover:bg-white' }}">
                                    @if ($tabKey === 'umum')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253" />
                                        </svg>
                                    @elseif ($tabKey === 'transaksi')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    @elseif ($tabKey === 'pembayaran')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    @endif
                                </span>

                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-bold lg:hidden">{{ $tab['short'] }}</span>
                                        <span class="hidden lg:inline text-xs font-bold">{{ $tab['label'] }}</span>
                                        <span data-dirty-dot="{{ $tabKey }}" class="hidden w-1.5 h-1.5 rounded-full bg-rimba-coral shrink-0" title="Ada perubahan belum disimpan"></span>
                                    </div>
                                    <p class="tab-desc hidden lg:block text-[11px] truncate mt-0.5 {{ $isAct ? 'text-emerald-100/80' : 'text-slate-400' }}">
                                        {{ $tab['desc'] }}
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </nav>
                </div>

                <!-- Tips Kartu Kecil (Desktop) -->
                <div class="hidden lg:block mt-4 p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 text-xs text-emerald-900 space-y-1.5">
                    <p class="font-bold flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-rimba-primary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <span>Penyimpanan per Tab</span>
                    </p>
                    <p class="text-[11px] leading-relaxed text-emerald-800/85">
                        Setiap tab disimpan terpisah. Setelah disimpan, cache sistem otomatis diperbarui dan langsung berlaku di seluruh aplikasi.
                    </p>
                </div>
            </aside>

            <!-- Konten Panel 4 Tab -->
            <div class="lg:col-span-9 space-y-5">

                <!-- ========================================================= -->
                <!-- TAB 1: UMUM & IDENTITAS                                   -->
                <!-- ========================================================= -->
                <section id="panel-umum" data-tab-panel="umum" class="{{ $currentTab === 'umum' ? '' : 'hidden' }}">
                    <form method="POST" action="{{ $updateUrl }}" enctype="multipart/form-data" data-settings-form="umum"
                          class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="umum">

                        <!-- Header Card -->
                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Umum & Identitas Platform</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Tampil di header situs, footer, invoice transaksi, dan halaman bantuan pelanggan.</p>
                            </div>
                            <span data-dirty-badge="umum" class="hidden self-start sm:self-auto px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                Perubahan belum disimpan
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-6">

                            <!-- Live Preview Header & Browser Tab -->
                            <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Live Preview Tampilan Brand</span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-2xl bg-white border border-slate-200 text-[11px] font-semibold text-slate-600 shadow-xs">
                                        <span id="previewFaviconWrap" class="w-4 h-4 rounded overflow-hidden flex items-center justify-center bg-rimba-primary text-white text-[9px] font-bold shrink-0">
                                            @if ($faviconUrl)
                                                <img src="{{ $faviconUrl }}" alt="Favicon" class="w-full h-full object-contain">
                                            @else
                                                {{ strtoupper(substr($namaPlatform, 0, 1)) }}
                                            @endif
                                        </span>
                                        <span id="previewBrowserTitle" class="max-w-[140px] sm:max-w-[200px] truncate">{{ $namaPlatform }}</span>
                                    </span>
                                </div>

                                <div class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex items-center justify-between gap-3 shadow-xs">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div id="previewLogoWrap" class="w-11 h-11 rounded-xl bg-rimba-primary text-white flex items-center justify-center font-extrabold text-base shrink-0 overflow-hidden">
                                            @if ($logoUrl)
                                                <img src="{{ $logoUrl }}" alt="Logo" class="w-full h-full object-contain bg-white p-1">
                                            @else
                                                {{ strtoupper(substr($namaPlatform, 0, 2)) }}
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p id="previewNamaPlatform" class="text-sm font-extrabold text-slate-900 truncate">{{ $namaPlatform }}</p>
                                            <p id="previewTagline" class="text-xs text-slate-500 truncate">{{ $tagline ?: 'Belum ada tagline' }}</p>
                                        </div>
                                    </div>
                                    <span class="hidden sm:inline-flex px-3 py-1.5 rounded-2xl bg-emerald-50 text-rimba-primary text-[11px] font-bold shrink-0">
                                        Katalog Alat
                                    </span>
                                </div>
                            </div>

                            <!-- Nama & Tagline -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="nama_platform" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Nama Platform <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="nama_platform" name="nama_platform" required maxlength="100"
                                           value="{{ $namaPlatform }}"
                                           placeholder="RimbaRent"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                </div>

                                <div>
                                    <label for="tagline" class="block text-xs font-bold text-slate-700 mb-1.5">Tagline Singkat</label>
                                    <input type="text" id="tagline" name="tagline" maxlength="200"
                                           value="{{ $tagline }}"
                                           placeholder="Sewa Alat Outdoor & Camping Terpercaya"
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                </div>
                            </div>

                            <!-- Upload Logo & Favicon -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Logo -->
                                <div class="rounded-2xl border border-slate-200/80 p-4 space-y-3 bg-slate-50/50">
                                    <div class="flex items-center justify-between gap-2">
                                        <div>
                                            <label for="inputLogo" class="block text-xs font-bold text-slate-700">Logo Utama</label>
                                            <p class="text-[11px] text-slate-400">PNG, JPG, WebP · Maks 2 MB</p>
                                        </div>
                                        <input type="hidden" name="hapus_logo" id="hapusLogoInput" value="0">
                                        <button type="button" id="btnHapusLogo"
                                                class="{{ $logoUrl ? '' : 'hidden' }} px-2.5 py-1 rounded-2xl text-[11px] font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>

                                    <input type="file" id="inputLogo" name="logo" accept="image/png,image/jpeg,image/webp"
                                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-rimba-primary hover:file:bg-emerald-100 cursor-pointer">
                                </div>

                                <!-- Favicon -->
                                <div class="rounded-2xl border border-slate-200/80 p-4 space-y-3 bg-slate-50/50">
                                    <div class="flex items-center justify-between gap-2">
                                        <div>
                                            <label for="inputFavicon" class="block text-xs font-bold text-slate-700">Favicon Tab Browser</label>
                                            <p class="text-[11px] text-slate-400">PNG, ICO, WebP · Maks 1 MB</p>
                                        </div>
                                        <input type="hidden" name="hapus_favicon" id="hapusFaviconInput" value="0">
                                        <button type="button" id="btnHapusFavicon"
                                                class="{{ $faviconUrl ? '' : 'hidden' }} px-2.5 py-1 rounded-2xl text-[11px] font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </div>

                                    <input type="file" id="inputFavicon" name="favicon" accept="image/png,image/x-icon,image/webp,.ico"
                                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-rimba-primary hover:file:bg-emerald-100 cursor-pointer">
                                </div>
                            </div>

                            <hr class="border-slate-100">

                            <!-- Kontak Resmi -->
                            <div class="space-y-4">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Kontak Resmi & Jam Layanan</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="email_support" class="block text-xs font-bold text-slate-700 mb-1.5">Email Support</label>
                                        <input type="email" id="email_support" name="email_support" maxlength="150"
                                               value="{{ $val('umum', 'email_support', 'cs@rimbarent.id') }}"
                                               placeholder="cs@rimbarent.id"
                                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>

                                    <div>
                                        <label for="no_whatsapp" class="block text-xs font-bold text-slate-700 mb-1.5">WhatsApp CS</label>
                                        <input type="text" id="no_whatsapp" name="no_whatsapp" maxlength="25"
                                               value="{{ $val('umum', 'no_whatsapp', '6281234567890') }}"
                                               placeholder="081234567890 atau 62812..."
                                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-mono text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        <p class="text-[11px] text-slate-400 mt-1">Otomatis dirapikan ke format <code class="font-mono">628xxx</code> saat disimpan.</p>
                                    </div>

                                    <div>
                                        <label for="jam_operasional" class="block text-xs font-bold text-slate-700 mb-1.5">Jam Operasional CS</label>
                                        <input type="text" id="jam_operasional" name="jam_operasional" maxlength="100"
                                               value="{{ $val('umum', 'jam_operasional', '08:00 - 21:00 WIB') }}"
                                               placeholder="08:00 - 21:00 WIB"
                                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>
                                </div>

                                <div>
                                    <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Kantor / Basecamp</label>
                                    <textarea id="alamat" name="alamat" rows="2" maxlength="500"
                                              placeholder="Jl. Terusan Buah Batu No. 12, Bojongsoang, Kab. Bandung"
                                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">{{ $val('umum', 'alamat', '') }}</textarea>
                                </div>
                            </div>

                            <hr class="border-slate-100">

                            <!-- Media Sosial -->
                            <div class="space-y-4">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Media Sosial Resmi</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="link_instagram" class="block text-xs font-bold text-slate-700 mb-1.5">Link Instagram</label>
                                        <input type="url" id="link_instagram" name="link_instagram" maxlength="255"
                                               value="{{ $val('umum', 'link_instagram', '') }}"
                                               placeholder="https://instagram.com/rimbarent"
                                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>

                                    <div>
                                        <label for="link_tiktok" class="block text-xs font-bold text-slate-700 mb-1.5">Link TikTok</label>
                                        <input type="url" id="link_tiktok" name="link_tiktok" maxlength="255"
                                               value="{{ $val('umum', 'link_tiktok', '') }}"
                                               placeholder="https://tiktok.com/@rimbarent"
                                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Submit -->
                        <div class="px-5 sm:px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400">Pastikan link sosmed diawali <code class="font-mono">https://</code>.</p>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-deep text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Simpan Pengaturan Umum</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- ========================================================= -->
                <!-- TAB 2: TRANSAKSI & BIAYA                                  -->
                <!-- ========================================================= -->
                <section id="panel-transaksi" data-tab-panel="transaksi" class="{{ $currentTab === 'transaksi' ? '' : 'hidden' }}">
                    <form method="POST" action="{{ $updateUrl }}" data-settings-form="transaksi"
                          class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="transaksi">

                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Aturan Transaksi, Biaya & Komisi</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Menjadi acuan otomatis untuk biaya layanan checkout, potongan komisi, dan penarikan saldo mitra.</p>
                            </div>
                            <span data-dirty-badge="transaksi" class="hidden self-start sm:self-auto px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                Perubahan belum disimpan
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-6">

                            <!-- Biaya Layanan & Komisi -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Tipe Biaya Layanan -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Biaya Layanan Pelanggan</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <label class="cursor-pointer">
                                            <input type="radio" name="tipe_biaya_layanan" value="nominal" class="peer sr-only" @checked($tipeLayanan === 'nominal')>
                                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 peer-checked:border-rimba-primary peer-checked:bg-emerald-50 peer-checked:ring-1 peer-checked:ring-rimba-primary transition">
                                                <p class="text-xs font-bold text-slate-800">Nominal Tetap</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Contoh: Rp 5.000</p>
                                            </div>
                                        </label>
                                        <label class="cursor-pointer">
                                            <input type="radio" name="tipe_biaya_layanan" value="persen" class="peer sr-only" @checked($tipeLayanan === 'persen')>
                                            <div class="p-3 rounded-xl border border-slate-200 bg-slate-50/70 peer-checked:border-rimba-primary peer-checked:bg-emerald-50 peer-checked:ring-1 peer-checked:ring-rimba-primary transition">
                                                <p class="text-xs font-bold text-slate-800">Persentase (%)</p>
                                                <p class="text-[11px] text-slate-500 mt-0.5">Contoh: 2,5% subtotal</p>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <!-- Nominal / Persentase Biaya Layanan -->
                                <div>
                                    <label for="biaya_layanan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Nilai Biaya Layanan <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative flex items-center">
                                        <span id="prefixLayanan" class="absolute left-3.5 text-xs font-bold text-slate-400 {{ $tipeLayanan === 'persen' ? 'hidden' : '' }}">Rp</span>
                                        <input type="number" step="any" min="0" id="biaya_layanan" name="biaya_layanan" required
                                               value="{{ $biayaLayanan }}"
                                               class="w-full {{ $tipeLayanan === 'persen' ? 'pl-3.5 pr-9' : 'pl-10 pr-3.5' }} py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        <span id="suffixLayanan" class="absolute right-3.5 text-xs font-bold text-slate-400 {{ $tipeLayanan === 'persen' ? '' : 'hidden' }}">%</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Dibebankan kepada penyewa pada halaman checkout.</p>
                                </div>
                            </div>

                            <!-- Komisi Default & Denda -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="komisi_default" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Komisi Default Platform (%) <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative flex items-center">
                                        <input type="number" step="0.1" min="0" max="100" id="komisi_default" name="komisi_default" required
                                               value="{{ $komisiDefault }}"
                                               class="w-full pl-3.5 pr-9 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        <span class="absolute right-3.5 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Potongan otomatis dari subtotal sewa mitra rental.</p>
                                </div>

                                <div>
                                    <label for="denda_terlambat_persen" class="block text-xs font-bold text-slate-700 mb-1.5">
                                        Denda Keterlambatan / Hari (%) <span class="text-rose-500">*</span>
                                    </label>
                                    <div class="relative flex items-center">
                                        <input type="number" step="0.5" min="0" max="100" id="denda_terlambat_persen" name="denda_terlambat_persen" required
                                               value="{{ $val('transaksi', 'denda_terlambat_persen', 10) }}"
                                               class="w-full pl-3.5 pr-9 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        <span class="absolute right-3.5 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Persentase dari harga sewa harian per hari keterlambatan.</p>
                                </div>
                            </div>

                            <!-- Simulasi Kalkulator Real-Time -->
                            <div class="rounded-2xl bg-gradient-to-br from-emerald-950 to-rimba-primary text-white p-4 sm:p-5 space-y-4 shadow-sm">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-200/80">Simulasi Perhitungan Real-Time</p>
                                        <p class="text-xs text-emerald-100/80 mt-0.5">Ubah contoh subtotal sewa untuk mengecek rincian biaya secara langsung.</p>
                                    </div>
                                    <div class="flex items-center gap-2 bg-white/10 rounded-xl px-3 py-1.5 border border-white/15">
                                        <span class="text-[11px] font-semibold text-emerald-100">Subtotal: Rp</span>
                                        <input type="number" id="simSubtotalInput" value="200000" min="10000" step="10000"
                                               class="w-24 bg-transparent text-right text-xs font-extrabold text-white focus:outline-none">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5">
                                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                                        <p class="text-[10px] text-emerald-100/75">Biaya Layanan</p>
                                        <p id="simLayanan" class="text-sm font-extrabold mt-0.5">Rp 0</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                                        <p class="text-[10px] text-emerald-100/75">Total Bayar Penyewa</p>
                                        <p id="simTotalBayar" class="text-sm font-extrabold text-emerald-200 mt-0.5">Rp 0</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                                        <p class="text-[10px] text-emerald-100/75">Pendapatan Platform</p>
                                        <p id="simPendapatan" class="text-sm font-extrabold text-amber-200 mt-0.5">Rp 0</p>
                                    </div>
                                    <div class="rounded-xl bg-white/10 border border-white/10 p-3">
                                        <p class="text-[10px] text-emerald-100/75">Bersih untuk Mitra</p>
                                        <p id="simBersihMitra" class="text-sm font-extrabold mt-0.5">Rp 0</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="border-slate-100">

                            <!-- Batas Waktu & Penarikan Saldo -->
                            <div class="space-y-4">
                                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Batas Waktu & Penarikan Saldo (Withdraw)</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="batas_bayar_jam" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Batas Waktu Pembayaran <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative flex items-center">
                                            <input type="number" min="1" max="168" id="batas_bayar_jam" name="batas_bayar_jam" required
                                                   value="{{ $val('transaksi', 'batas_bayar_jam', 24) }}"
                                                   class="w-full pl-3.5 pr-12 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                            <span class="absolute right-3.5 text-xs font-semibold text-slate-400">jam</span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">Pesanan otomatis kedaluwarsa jika melewati batas ini (1–168 jam).</p>
                                    </div>

                                    <div>
                                        <label for="batas_komplain_jam" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Batas Pengajuan Komplain <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative flex items-center">
                                            <input type="number" min="1" max="168" id="batas_komplain_jam" name="batas_komplain_jam" required
                                                   value="{{ $val('transaksi', 'batas_komplain_jam', 24) }}"
                                                   class="w-full pl-3.5 pr-12 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                            <span class="absolute right-3.5 text-xs font-semibold text-slate-400">jam</span>
                                        </div>
                                        <p class="text-[11px] text-slate-400 mt-1">Batas waktu penyewa melapor setelah alat diterima.</p>
                                    </div>

                                    <div>
                                        <label for="min_withdraw" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Minimal Penarikan Saldo Mitra <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative flex items-center">
                                            <span class="absolute left-3.5 text-xs font-bold text-slate-400">Rp</span>
                                            <input type="number" min="0" step="1000" id="min_withdraw" name="min_withdraw" required
                                                   value="{{ $val('transaksi', 'min_withdraw', 50000) }}"
                                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        </div>
                                    </div>

                                    <div>
                                        <label for="biaya_admin_withdraw" class="block text-xs font-bold text-slate-700 mb-1.5">
                                            Biaya Admin Transfer Withdraw <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="relative flex items-center">
                                            <span class="absolute left-3.5 text-xs font-bold text-slate-400">Rp</span>
                                            <input type="number" min="0" step="500" id="biaya_admin_withdraw" name="biaya_admin_withdraw" required
                                                   value="{{ $val('transaksi', 'biaya_admin_withdraw', 2500) }}"
                                                   class="w-full pl-10 pr-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400">Perubahan biaya hanya berlaku untuk transaksi baru yang dibuat setelah disimpan.</p>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-deep text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Simpan Aturan Transaksi</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- ========================================================= -->
                <!-- TAB 3: PEMBAYARAN & PAYMENT GATEWAY                       -->
                <!-- ========================================================= -->
                <section id="panel-pembayaran" data-tab-panel="pembayaran" class="{{ $currentTab === 'pembayaran' ? '' : 'hidden' }}">
                    <form method="POST" action="{{ $updateUrl }}" data-settings-form="pembayaran"
                          class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="pembayaran">

                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Pembayaran & Payment Gateway</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Kelola mode lingkungan Midtrans serta kanal pembayaran yang muncul saat checkout.</p>
                            </div>
                            <span data-dirty-badge="pembayaran" class="hidden self-start sm:self-auto px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                Perubahan belum disimpan
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-6">

                            <!-- Mode Lingkungan Sandbox vs Production -->
                            <div class="space-y-2.5">
                                <label class="block text-xs font-bold text-slate-700">Mode Lingkungan Midtrans</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_mode" value="sandbox" class="peer sr-only" @checked($paymentMode === 'sandbox')>
                                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 peer-checked:border-amber-500 peer-checked:bg-amber-50/70 peer-checked:ring-1 peer-checked:ring-amber-400 transition">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-extrabold text-slate-900">Sandbox (Testing)</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Simulasi</span>
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1">Gunakan saat pengembangan & uji coba. Tidak memotong saldo asli.</p>
                                        </div>
                                    </label>

                                    <label class="cursor-pointer">
                                        <input type="radio" name="payment_mode" value="production" class="peer sr-only" @checked($paymentMode === 'production')>
                                        <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 peer-checked:border-rimba-primary peer-checked:bg-emerald-50/70 peer-checked:ring-1 peer-checked:ring-rimba-primary transition">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-sm font-extrabold text-slate-900">Production (Live)</span>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Transaksi Asli</span>
                                            </div>
                                            <p class="text-xs text-slate-500 mt-1">Memproses pembayaran uang asli pelanggan secara langsung.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Status Kredensial .env + Tombol Tes Koneksi API -->
                            <div class="rounded-2xl border border-slate-200/90 bg-slate-50/80 p-4 sm:p-5 space-y-3.5">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ ($midtransInfo['configured'] ?? false) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs font-extrabold text-slate-800">Kredensial API Midtrans (.env)</p>
                                            <p class="text-[11px] text-slate-500">Kunci rahasia disimpan aman di server dan tidak disimpan ke database.</p>
                                        </div>
                                    </div>

                                    <button type="button" id="btnCekKoneksi"
                                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:border-rimba-primary hover:text-rimba-primary text-xs font-bold text-slate-700 shadow-xs transition cursor-pointer shrink-0">
                                        <svg id="cekKoneksiSpinner" class="hidden w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                        <span>Tes Koneksi API</span>
                                    </button>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs">
                                    <div class="bg-white rounded-xl border border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-slate-400 font-semibold">Server Key</span>
                                        <code id="maskedServerKey" class="font-mono text-[11px] font-bold text-slate-700 truncate">
                                            {{ $midtransInfo['server_key_masked'] ?? 'Belum dikonfigurasi' }}
                                        </code>
                                    </div>
                                    <div class="bg-white rounded-xl border border-slate-200/80 px-3.5 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-slate-400 font-semibold">Client Key</span>
                                        <code id="maskedClientKey" class="font-mono text-[11px] font-bold text-slate-700 truncate">
                                            {{ $midtransInfo['client_key_masked'] ?? 'Belum dikonfigurasi' }}
                                        </code>
                                    </div>
                                </div>

                                <div id="cekKoneksiResult" class="hidden rounded-xl px-3.5 py-2.5 text-xs font-semibold"></div>
                            </div>

                            <hr class="border-slate-100">

                            <!-- Metode Pembayaran Aktif -->
                            <div class="space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Metode Pembayaran Aktif</h3>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Minimal 1 metode wajib diaktifkan agar pelanggan dapat melakukan checkout.</p>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span id="metodeCountBadge" class="px-2.5 py-1 rounded-full bg-emerald-50 text-rimba-primary text-[11px] font-bold">
                                            {{ count($metodeAktif) }} aktif
                                        </span>
                                        <button type="button" id="btnToggleAllMetode"
                                                class="text-[11px] font-bold text-rimba-primary hover:underline cursor-pointer">
                                            Pilih Semua
                                        </button>
                                    </div>
                                </div>

                                @foreach ($metodeGroups as $groupLabel => $methods)
                                    <div class="space-y-2">
                                        <p class="text-[11px] font-bold text-slate-500">{{ $groupLabel }}</p>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                            @foreach ($methods as $code => $m)
                                                @php $checked = in_array($code, $metodeAktif, true); @endphp
                                                <label class="cursor-pointer">
                                                    <input type="checkbox"
                                                           name="metode_pembayaran_aktif[]"
                                                           value="{{ $code }}"
                                                           class="metode-checkbox peer sr-only"
                                                           @checked($checked)>
                                                    <div class="p-3.5 rounded-xl border border-slate-200 bg-white hover:border-slate-300 peer-checked:border-rimba-primary peer-checked:bg-emerald-50/50 peer-checked:ring-1 peer-checked:ring-rimba-primary flex items-center justify-between gap-3 transition">
                                                        <div class="min-w-0">
                                                            <div class="flex items-center gap-2">
                                                                <span class="text-xs font-extrabold text-slate-900">{{ $m['label'] }}</span>
                                                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-[10px] font-bold text-slate-500">{{ $m['badge'] }}</span>
                                                            </div>
                                                            <p class="text-[11px] text-slate-400 truncate mt-0.5">{{ $m['desc'] }}</p>
                                                        </div>
                                                        <span class="w-5 h-5 rounded-2xl border border-slate-300 peer-checked:border-rimba-primary peer-checked:bg-rimba-primary flex items-center justify-center shrink-0 text-white transition">
                                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400">Pastikan metode yang dicentang juga sudah aktif di dashboard Midtrans kamu.</p>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-deep text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Simpan Pengaturan Pembayaran</span>
                            </button>
                        </div>
                    </form>
                </section>

                <!-- ========================================================= -->
                <!-- TAB 4: OPERASIONAL & MAINTENANCE                          -->
                <!-- ========================================================= -->
                <section id="panel-operasional" data-tab-panel="operasional" class="{{ $currentTab === 'operasional' ? '' : 'hidden' }}">
                    <form method="POST" action="{{ $updateUrl }}" data-settings-form="operasional"
                          class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="group" value="operasional">

                        <div class="px-5 sm:px-6 py-4 sm:py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Operasional, Mitra & Maintenance</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Saklar kontrol harian untuk alur pendaftaran mitra, notifikasi, batas unggah, dan pemeliharaan.</p>
                            </div>
                            <span data-dirty-badge="operasional" class="hidden self-start sm:self-auto px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                Perubahan belum disimpan
                            </span>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5">

                            <!-- Toggle Verifikasi Mitra -->
                            <div class="flex items-start justify-between gap-4 p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50">
                                <div>
                                    <p class="text-xs sm:text-sm font-extrabold text-slate-900">Wajib Verifikasi Mitra Baru</p>
                                    <p class="text-xs text-slate-500 mt-0.5">Jika aktif, toko rental baru harus disetujui Super Admin dulu di halaman Verifikasi Mitra sebelum bisa beroperasi.</p>
                                </div>
                                <div class="shrink-0 pt-0.5">
                                    <input type="hidden" name="wajib_verifikasi_mitra" value="0">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="wajib_verifikasi_mitra" value="1" class="sr-only peer"
                                               @checked($boolVal('operasional', 'wajib_verifikasi_mitra', true))>
                                        <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-rimba-primary after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                    </label>
                                </div>
                            </div>

                            <!-- Toggle Notifikasi -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div class="flex items-start justify-between gap-3 p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50">
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">Notifikasi Email</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Kirim email saat ada mitra baru, komplain, atau transaksi masuk.</p>
                                    </div>
                                    <div class="shrink-0">
                                        <input type="hidden" name="notif_email" value="0">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="notif_email" value="1" class="sr-only peer"
                                                   @checked($boolVal('operasional', 'notif_email', true))>
                                            <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-rimba-primary after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
                                        </label>
                                    </div>
                                </div>

                                <div class="flex items-start justify-between gap-3 p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50">
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-900">Notifikasi WhatsApp</p>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Aktifkan pengiriman pengingat WA untuk status sewa & komplain.</p>
                                    </div>
                                    <div class="shrink-0">
                                        <input type="hidden" name="notif_whatsapp" value="0">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" name="notif_whatsapp" value="1" class="sr-only peer"
                                                   @checked($boolVal('operasional', 'notif_whatsapp', false))>
                                            <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:bg-rimba-primary after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-full"></div>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Batas Upload File -->
                            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/50 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <label for="max_upload_mb" class="block text-xs font-extrabold text-slate-900">Batas Ukuran Upload Foto</label>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Berlaku untuk foto produk mitra, dokumen verifikasi, dan bukti komplain.</p>
                                    </div>
                                    <span id="maxUploadLabel" class="px-3 py-1 rounded-xl bg-emerald-100 text-rimba-primary text-xs font-extrabold shrink-0">
                                        {{ $maxUploadMb }} MB
                                    </span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <input type="range" id="maxUploadRange" min="1" max="20" value="{{ $maxUploadMb }}"
                                           class="rimba-range flex-1 cursor-pointer">
                                    <input type="number" id="max_upload_mb" name="max_upload_mb" min="1" max="20" required
                                           value="{{ $maxUploadMb }}"
                                           class="w-16 px-2.5 py-1.5 rounded-xl bg-white border border-slate-200 text-center text-xs font-extrabold text-slate-800">
                                </div>
                            </div>

                            <!-- Zona Maintenance Mode -->
                            <div id="maintenanceCard"
                                 class="rounded-2xl border p-4 sm:p-5 space-y-4 transition {{ $maintenanceOn ? 'border-rose-300 bg-rose-50/60' : 'border-slate-200 bg-slate-50/60' }}">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">Mode Pemeliharaan (Maintenance Mode)</p>
                                            <span id="maintenanceStatusPill"
                                                  class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $maintenanceOn ? 'bg-rose-200 text-rose-800' : 'bg-slate-200 text-slate-600' }}">
                                                {{ $maintenanceOn ? 'AKTIF' : 'NONAKTIF' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-slate-600 mt-1">
                                            Menutup sementara akses halaman pelanggan & mitra. Dashboard Super Admin tetap bisa diakses seperti biasa.
                                        </p>
                                    </div>
                                    <div class="shrink-0 pt-0.5">
                                        <input type="hidden" name="maintenance_mode" value="0">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" id="maintenanceToggle" name="maintenance_mode" value="1" class="sr-only peer"
                                                   @checked($maintenanceOn)>
                                            <div class="w-11 h-6 bg-slate-300 rounded-full peer peer-checked:bg-rose-600 after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-full"></div>
                                        </label>
                                    </div>
                                </div>

                                <div class="space-y-2">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="maintenance_pesan" class="text-xs font-bold text-slate-700">Pesan Pengumuman Maintenance</label>
                                        <button type="button" id="btnPreviewMaintenance"
                                                class="inline-flex items-center gap-1 text-[11px] font-bold text-rimba-primary hover:underline cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <span>Pratinjau Tampilan</span>
                                        </button>
                                    </div>
                                    <textarea id="maintenance_pesan" name="maintenance_pesan" rows="3" maxlength="500"
                                              placeholder="Tuliskan pesan yang akan dibaca pengguna selama pemeliharaan..."
                                              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary/15 focus:border-rimba-primary transition">{{ $maintenanceText }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="px-5 sm:px-6 py-4 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row sm:items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400">Hati-hati saat mengaktifkan Mode Maintenance di jam ramai penyewaan.</p>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-deep text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Simpan Pengaturan Operasional</span>
                            </button>
                        </div>
                    </form>
                </section>

            </div>
        </div>
    </main>
</div>

<!-- ================= MODAL PRATINJAU HALAMAN MAINTENANCE ================= -->
<div id="maintenanceModal"
     class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-[2px] hidden items-center justify-center p-4">
    <div role="dialog" aria-modal="true" class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-rimba-primary px-6 py-8 text-center text-white relative">
            <button type="button" id="closeMaintenanceModal"
                    class="absolute top-3.5 right-3.5 p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="w-14 h-14 mx-auto rounded-2xl bg-white/15 flex items-center justify-center mb-3">
                <svg class="w-7 h-7 text-emerald-200" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                </svg>
            </div>
            <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-200">Pratinjau Halaman Pengunjung</p>
            <h3 id="modalMaintBrand" class="text-xl font-extrabold mt-1">{{ $namaPlatform }}</h3>
        </div>
        <div class="p-6 text-center space-y-4">
            <h4 class="text-base font-extrabold text-slate-900">Kami Sedang Bersiap Lebih Baik</h4>
            <p id="modalMaintMsg" class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
            <div class="pt-2">
                <button type="button" id="closeMaintenanceModalBtn"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition cursor-pointer">
                    Tutup Pratinjau
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ================= SCRIPT INTERAKSI ================= -->
<script>
    (function () {
        const CSRF    = document.querySelector('meta[name="csrf-token"]').content;
        const CEK_URL = @json($cekUrl);

        // ================= 1. NAVIGASI TAB =================
        const tabButtons = document.querySelectorAll('.tab-nav-btn');
        const tabPanels  = document.querySelectorAll('[data-tab-panel]');

        const activateTab = (target) => {
            tabPanels.forEach((p) => p.classList.toggle('hidden', p.dataset.tabPanel !== target));

            tabButtons.forEach((btn) => {
                const active = btn.dataset.tabTarget === target;
                btn.setAttribute('aria-selected', active ? 'true' : 'false');
                btn.className = 'tab-nav-btn group flex items-center gap-3 px-3.5 py-2.5 lg:py-3 rounded-xl text-left whitespace-nowrap lg:whitespace-normal transition cursor-pointer shrink-0 lg:shrink ' +
                    (active ? 'bg-rimba-primary text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100/90 hover:text-slate-900');

                const iconWrap = btn.querySelector('.tab-icon-wrap');
                if (iconWrap) {
                    iconWrap.className = 'tab-icon-wrap w-8 h-8 rounded-2xl flex items-center justify-center shrink-0 transition ' +
                        (active ? 'bg-white/15 text-emerald-100' : 'bg-slate-100 text-slate-500 group-hover:bg-white');
                }
                const desc = btn.querySelector('.tab-desc');
                if (desc) {
                    desc.className = 'tab-desc hidden lg:block text-[11px] truncate mt-0.5 ' +
                        (active ? 'text-emerald-100/80' : 'text-slate-400');
                }
            });

            // Perbarui query string ?tab=... tanpa reload
            const url = new URL(window.location.href);
            url.searchParams.set('tab', target);
            window.history.replaceState({}, '', url);
        };

        tabButtons.forEach((btn) => {
            btn.addEventListener('click', () => activateTab(btn.dataset.tabTarget));
        });

        // ================= 2. PENANDA PERUBAHAN BELUM DISIMPAN =================
        document.querySelectorAll('[data-settings-form]').forEach((form) => {
            const group = form.dataset.settingsForm;
            const markDirty = () => {
                document.querySelector(`[data-dirty-dot="${group}"]`)?.classList.remove('hidden');
                document.querySelector(`[data-dirty-badge="${group}"]`)?.classList.remove('hidden');
            };
            form.addEventListener('input', markDirty);
            form.addEventListener('change', markDirty);
        });

        // ================= 3. LIVE PREVIEW TAB UMUM =================
        const inputNama    = document.getElementById('nama_platform');
        const inputTagline = document.getElementById('tagline');
        const inputLogo    = document.getElementById('inputLogo');
        const inputFavicon = document.getElementById('inputFavicon');

        const previewNama  = document.getElementById('previewNamaPlatform');
        const previewTag   = document.getElementById('previewTagline');
        const previewTitle = document.getElementById('previewBrowserTitle');
        const logoWrap     = document.getElementById('previewLogoWrap');
        const favWrap      = document.getElementById('previewFaviconWrap');

        const hapusLogoInput    = document.getElementById('hapusLogoInput');
        const hapusFaviconInput = document.getElementById('hapusFaviconInput');
        const btnHapusLogo      = document.getElementById('btnHapusLogo');
        const btnHapusFavicon   = document.getElementById('btnHapusFavicon');

        const getInitials = (txt, len = 2) => (txt.trim().replace(/[^a-zA-Z0-9]/g, '').slice(0, len) || 'RR').toUpperCase();

        inputNama?.addEventListener('input', () => {
            const v = inputNama.value.trim() || 'RimbaRent';
            previewNama.textContent  = v;
            previewTitle.textContent = v;
            if (!logoWrap.querySelector('img')) logoWrap.textContent = getInitials(v, 2);
            if (!favWrap.querySelector('img')) favWrap.textContent = getInitials(v, 1);
        });

        inputTagline?.addEventListener('input', () => {
            previewTag.textContent = inputTagline.value.trim() || 'Belum ada tagline';
        });

        inputLogo?.addEventListener('change', () => {
            const file = inputLogo.files?.[0];
            if (!file) return;
            hapusLogoInput.value = '0';
            btnHapusLogo.classList.remove('hidden');
            logoWrap.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="Logo" class="w-full h-full object-contain bg-white p-1">`;
        });

        btnHapusLogo?.addEventListener('click', () => {
            inputLogo.value = '';
            hapusLogoInput.value = '1';
            btnHapusLogo.classList.add('hidden');
            logoWrap.textContent = getInitials(inputNama.value || 'RR', 2);
            document.querySelector('[data-dirty-dot="umum"]')?.classList.remove('hidden');
            document.querySelector('[data-dirty-badge="umum"]')?.classList.remove('hidden');
        });

        inputFavicon?.addEventListener('change', () => {
            const file = inputFavicon.files?.[0];
            if (!file) return;
            hapusFaviconInput.value = '0';
            btnHapusFavicon.classList.remove('hidden');
            favWrap.innerHTML = `<img src="${URL.createObjectURL(file)}" alt="Favicon" class="w-full h-full object-contain">`;
        });

        btnHapusFavicon?.addEventListener('click', () => {
            inputFavicon.value = '';
            hapusFaviconInput.value = '1';
            btnHapusFavicon.classList.add('hidden');
            favWrap.textContent = getInitials(inputNama.value || 'R', 1);
            document.querySelector('[data-dirty-dot="umum"]')?.classList.remove('hidden');
            document.querySelector('[data-dirty-badge="umum"]')?.classList.remove('hidden');
        });

        // ================= 4. SIMULASI TRANSAKSI REAL-TIME =================
        const formatRp = (num) => 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');

        const tipeRadios    = document.querySelectorAll('input[name="tipe_biaya_layanan"]');
        const inputLayanan  = document.getElementById('biaya_layanan');
        const inputKomisi   = document.getElementById('komisi_default');
        const simSubtotal   = document.getElementById('simSubtotalInput');
        const prefixLayanan = document.getElementById('prefixLayanan');
        const suffixLayanan = document.getElementById('suffixLayanan');

        const recalcSimulasi = () => {
            const tipe     = document.querySelector('input[name="tipe_biaya_layanan"]:checked')?.value || 'nominal';
            const subtotal = Math.max(0, parseFloat(simSubtotal?.value) || 0);
            const rawLay   = Math.max(0, parseFloat(inputLayanan?.value) || 0);
            const komisiP  = Math.min(100, Math.max(0, parseFloat(inputKomisi?.value) || 0));

            const isPersen = tipe === 'persen';
            prefixLayanan?.classList.toggle('hidden', isPersen);
            suffixLayanan?.classList.toggle('hidden', !isPersen);
            if (inputLayanan) {
                inputLayanan.classList.toggle('pl-10', !isPersen);
                inputLayanan.classList.toggle('pr-3.5', !isPersen);
                inputLayanan.classList.toggle('pl-3.5', isPersen);
                inputLayanan.classList.toggle('pr-9', isPersen);
                if (isPersen) inputLayanan.max = '100';
                else inputLayanan.removeAttribute('max');
            }

            const layanan     = isPersen ? (subtotal * Math.min(100, rawLay) / 100) : rawLay;
            const komisi      = subtotal * (komisiP / 100);
            const totalBayar  = subtotal + layanan;
            const pendapatan  = layanan + komisi;
            const bersihMitra = Math.max(0, subtotal - komisi);

            document.getElementById('simLayanan').textContent     = formatRp(layanan);
            document.getElementById('simTotalBayar').textContent  = formatRp(totalBayar);
            document.getElementById('simPendapatan').textContent  = formatRp(pendapatan);
            document.getElementById('simBersihMitra').textContent = formatRp(bersihMitra);
        };

        tipeRadios.forEach((r) => r.addEventListener('change', recalcSimulasi));
        inputLayanan?.addEventListener('input', recalcSimulasi);
        inputKomisi?.addEventListener('input', recalcSimulasi);
        simSubtotal?.addEventListener('input', recalcSimulasi);
        recalcSimulasi();

        // ================= 5. TES KONEKSI MIDTRANS & METODE BAYAR =================
        const btnCek      = document.getElementById('btnCekKoneksi');
        const cekSpinner  = document.getElementById('cekKoneksiSpinner');
        const cekResult   = document.getElementById('cekKoneksiResult');

        btnCek?.addEventListener('click', async () => {
            const mode = document.querySelector('input[name="payment_mode"]:checked')?.value || 'sandbox';
            btnCek.disabled = true;
            cekSpinner.classList.remove('hidden');
            cekResult.classList.add('hidden');

            try {
                const res = await fetch(CEK_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ payment_mode: mode }),
                });

                const json = await res.json();
                cekResult.classList.remove('hidden');

                if (res.ok && json.ok) {
                    cekResult.className = 'rounded-xl px-3.5 py-2.5 text-xs font-semibold bg-emerald-100 text-emerald-900 border border-emerald-200';
                    cekResult.textContent = json.message;
                    if (json.server_key_masked) document.getElementById('maskedServerKey').textContent = json.server_key_masked;
                    if (json.client_key_masked) document.getElementById('maskedClientKey').textContent = json.client_key_masked;
                } else {
                    cekResult.className = 'rounded-xl px-3.5 py-2.5 text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200';
                    cekResult.textContent = json.message || 'Gagal memeriksa koneksi Midtrans.';
                }
            } catch (err) {
                cekResult.classList.remove('hidden');
                cekResult.className = 'rounded-xl px-3.5 py-2.5 text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200';
                cekResult.textContent = 'Tidak dapat terhubung ke server untuk memeriksa konfigurasi.';
            } finally {
                btnCek.disabled = false;
                cekSpinner.classList.add('hidden');
            }
        });

        const metodeCheckboxes  = document.querySelectorAll('.metode-checkbox');
        const metodeCountBadge  = document.getElementById('metodeCountBadge');
        const btnToggleAllMetod = document.getElementById('btnToggleAllMetode');

        const syncMetodeUI = () => {
            const checkedCount = Array.from(metodeCheckboxes).filter((c) => c.checked).length;
            if (metodeCountBadge) metodeCountBadge.textContent = `${checkedCount} aktif`;
            if (btnToggleAllMetod) {
                btnToggleAllMetod.textContent = checkedCount === metodeCheckboxes.length ? 'Sisakan 1 (QRIS)' : 'Pilih Semua';
            }
        };

        metodeCheckboxes.forEach((cb) => cb.addEventListener('change', syncMetodeUI));
        btnToggleAllMetod?.addEventListener('click', () => {
            const allChecked = Array.from(metodeCheckboxes).every((c) => c.checked);
            metodeCheckboxes.forEach((c) => {
                c.checked = allChecked ? (c.value === 'qris') : true;
            });
            syncMetodeUI();
            document.querySelector('[data-dirty-dot="pembayaran"]')?.classList.remove('hidden');
            document.querySelector('[data-dirty-badge="pembayaran"]')?.classList.remove('hidden');
        });
        syncMetodeUI();

        // ================= 6. OPERASIONAL: SLIDER UPLOAD & PRATINJAU MAINTENANCE =================
        const maxRange = document.getElementById('maxUploadRange');
        const maxInput = document.getElementById('max_upload_mb');
        const maxLabel = document.getElementById('maxUploadLabel');

        const syncMaxUpload = (val) => {
            const clamped = Math.min(20, Math.max(1, parseInt(val, 10) || 1));
            if (maxRange) maxRange.value = clamped;
            if (maxInput) maxInput.value = clamped;
            if (maxLabel) maxLabel.textContent = `${clamped} MB`;
        };
        maxRange?.addEventListener('input', () => syncMaxUpload(maxRange.value));
        maxInput?.addEventListener('input', () => syncMaxUpload(maxInput.value));

        const maintToggle = document.getElementById('maintenanceToggle');
        const maintCard   = document.getElementById('maintenanceCard');
        const maintPill   = document.getElementById('maintenanceStatusPill');

        maintToggle?.addEventListener('change', () => {
            const on = maintToggle.checked;
            maintCard.className = 'rounded-2xl border p-4 sm:p-5 space-y-4 transition ' +
                (on ? 'border-rose-300 bg-rose-50/60' : 'border-slate-200 bg-slate-50/60');
            maintPill.className = 'px-2 py-0.5 rounded-full text-[10px] font-bold ' +
                (on ? 'bg-rose-200 text-rose-800' : 'bg-slate-200 text-slate-600');
            maintPill.textContent = on ? 'AKTIF' : 'NONAKTIF';
        });

        const maintModal = document.getElementById('maintenanceModal');
        const openMaintModal = () => {
            document.getElementById('modalMaintBrand').textContent = inputNama?.value.trim() || @json($namaPlatform);
            document.getElementById('modalMaintMsg').textContent   = document.getElementById('maintenance_pesan')?.value.trim() || 'Sistem sedang dalam pemeliharaan sementara.';
            maintModal.classList.remove('hidden');
            maintModal.classList.add('flex');
        };
        const closeMaintModal = () => {
            maintModal.classList.add('hidden');
            maintModal.classList.remove('flex');
        };

        document.getElementById('btnPreviewMaintenance')?.addEventListener('click', openMaintModal);
        document.getElementById('closeMaintenanceModal')?.addEventListener('click', closeMaintModal);
        document.getElementById('closeMaintenanceModalBtn')?.addEventListener('click', closeMaintModal);
        maintModal?.addEventListener('click', (e) => { if (e.target === maintModal) closeMaintModal(); });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeMaintModal(); });
    })();
</script>
</body>
</html>
