<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Sewa — {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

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
                        alpine: {
                            navy: '#0B2347',
                            dark: '#0F172A',
                            blue: '#1565D8',
                            blueDark: '#0B4AB8',
                            blueHover: '#0F4FB5',
                            ice: '#EEF2F7',
                            iceSoft: '#F4F6FA',
                            iceBorder: '#CBD5E1',
                            line: '#E2E8F0',
                            lineSoft: '#F1F5F9',
                        }
                    },
                    boxShadow: {
                        card: '0 2px 10px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-alpine-iceSoft/70 text-slate-900 antialiased selection:bg-alpine-blue selection:text-white pb-24 lg:pb-12">

    @php
        $siteTitle   = $judul ?? 'RimbaRent';
        $logoUrl     = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');

        $checkoutUrl = \Illuminate\Support\Facades\Route::has('halaman.checkout')
            ? route('halaman.checkout')
            : null;
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pengunjung') }}"
                       class="w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Kembali ke Beranda">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                             class="w-8 h-8 md:w-9 md:h-9 rounded-full object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0 leading-none">
                            <span class="block text-alpine-navy font-extrabold text-sm sm:text-base tracking-tight truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-semibold text-slate-400 mt-0.5 truncate">Keranjang Sewa</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-600 tabular">
                        Total tersimpan: <strong id="navCartBadge" class="text-alpine-blue">{{ $totalCartCount }}</strong> unit
                    </span>

                    <a href="{{ route('halaman.pesanan') }}"
                       class="hidden md:inline-flex items-center px-3.5 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy transition">
                        Pesanan Saya
                    </a>

                    <a href="{{ route('profil.datadiri', Auth::id()) }}"
                       class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line transition">
                        <div class="w-7 h-7 rounded-full bg-alpine-navy text-white font-extrabold text-[11px] flex items-center justify-center overflow-hidden">
                            @if(!empty(Auth::user()->foto))
                                <img src="{{ asset('storage/' . Auth::user()->foto) }}" alt="Profil" class="w-full h-full object-cover">
                            @else
                                <span>{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <span class="hidden sm:inline text-xs font-bold text-slate-700 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

        <!-- Heading -->
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h1 class="text-xl sm:text-3xl font-extrabold text-alpine-dark tracking-tight">Keranjang Sewa</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Keranjang dipisahkan per mitra rental agar jadwal ambil, syarat jaminan, dan transaksi tiap toko tetap rapi.
                </p>
            </div>
            <a href="{{ route('halaman.pengunjung') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-alpine-blue hover:underline self-start sm:self-auto">
                <span>+ Cari Mitra Lainnya</span>
            </a>
        </div>

        @if ($profileIncomplete)
            <!-- Profil Customer Belum Lengkap -->
            <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-8 sm:p-12 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-extrabold text-alpine-dark">Lengkapi Data Diri Customer Dulu</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                    Data diri penyewa dibutuhkan untuk menyimpan keranjang dan memproses sewa perlengkapan outdoor di mitra rental.
                </p>
                <a href="{{ route('profil.datadiri', Auth::id()) }}"
                   class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs sm:text-sm font-extrabold shadow-sm transition">
                    <span>Lengkapi Profil Sekarang</span>
                    <span>→</span>
                </a>
            </div>
        @else
            <!-- Container Empty State -->
            <div id="emptyCartState" class="{{ $rentalCarts->isEmpty() ? '' : 'hidden' }} bg-white rounded-3xl border border-alpine-line shadow-card p-10 sm:p-14 text-center max-w-xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-extrabold text-alpine-dark">Keranjang sewamu masih kosong</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                    Yuk pilih mitra rental terdekat dan masukkan tenda, carrier, atau paket camping yang kamu butuhkan.
                </p>
                <a href="{{ route('halaman.pengunjung') }}"
                   class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs sm:text-sm font-extrabold shadow-sm transition">
                    <span>Jelajahi Mitra Rental</span>
                    <span>→</span>
                </a>
            </div>

            <!-- Konten Keranjang Aktif (Per Rental) -->
            <div id="cartWorkspace" class="{{ $rentalCarts->isEmpty() ? 'hidden' : '' }} space-y-6">

                <!-- TAB PEMILIH RENTAL -->
                <div id="rentalTabWrapper" class="bg-white rounded-3xl border border-alpine-line p-3.5 sm:p-4 shadow-card">
                    <div class="flex items-center justify-between gap-2 mb-2.5 px-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                            Pilih Keranjang Mitra (<span id="rentalCountText">{{ $rentalCarts->count() }}</span> toko)
                        </span>
                        <span class="text-[11px] font-semibold text-alpine-blue">1 transaksi = 1 mitra rental</span>
                    </div>
                    <div id="rentalTabs" class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-0.5"></div>
                </div>

                <!-- LAYOUT 2 KOLOM -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- KIRI (8 Kolom): Header Toko + Daftar Alat -->
                    <div class="lg:col-span-8 space-y-4">
                        <div id="activeRentalHeader"></div>

                        <!-- Bar Pilih Semua & Kosongkan Rental Ini -->
                        <div class="bg-white rounded-3xl border border-alpine-line px-4 sm:px-5 py-3 shadow-card flex items-center justify-between gap-3">
                            <label class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-bold text-slate-800 cursor-pointer select-none">
                                <input type="checkbox" id="checkAllRental" onchange="toggleSelectAll(this.checked)"
                                       class="w-4 h-4 accent-alpine-blue rounded cursor-pointer">
                                <span>Pilih semua alat siap sewa (<span id="validItemCount">0</span>)</span>
                            </label>

                            <button type="button" onclick="clearActiveRentalCart()"
                                    class="text-xs font-bold text-rose-600 hover:text-rose-700 hover:underline cursor-pointer shrink-0">
                                Kosongkan Toko Ini
                            </button>
                        </div>

                        <!-- Daftar Kartu Item Produk -->
                        <div id="cartItemsList" class="space-y-3.5"></div>
                    </div>

                    <!-- KANAN (4 Kolom): Panel Ringkasan & Jadwal Sewa -->
                    <aside class="lg:col-span-4 lg:sticky lg:top-24">
                        <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-5">
                            <div class="border-b border-slate-100 pb-3.5">
                                <p class="text-[10px] font-extrabold uppercase tracking-wider text-alpine-blue">Ringkasan Sewa</p>
                                <h2 id="summaryRentalName" class="text-base sm:text-lg font-extrabold text-alpine-dark mt-0.5 truncate">—</h2>
                            </div>

                            <!-- Jadwal Sewa -->
                            <div class="space-y-3">
                                <div class="grid grid-cols-2 gap-2.5">
                                    <div>
                                        <label for="tglAmbil" class="block text-[11px] font-bold text-slate-500 mb-1">Tanggal Ambil</label>
                                        <input type="date" id="tglAmbil" onchange="handleDateChange('ambil')"
                                               class="w-full h-10 px-3 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue">
                                    </div>
                                    <div>
                                        <label for="tglKembali" class="block text-[11px] font-bold text-slate-500 mb-1">Tanggal Kembali</label>
                                        <input type="date" id="tglKembali" onchange="handleDateChange('kembali')"
                                               class="w-full h-10 px-3 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue">
                                    </div>
                                </div>

                                <!-- Pil Durasi Cepat -->
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <span class="text-[11px] font-semibold text-slate-400 mr-1">Cepat:</span>
                                    @foreach ([1, 2, 3, 5, 7] as $hari)
                                        <button type="button" onclick="setQuickDuration({{ $hari }})" data-durasi="{{ $hari }}"
                                                class="js-durasi-btn px-3 py-1 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-[11px] font-bold text-slate-600 transition cursor-pointer">
                                            {{ $hari }}h
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Rincian Harga -->
                            <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs">
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Alat dipilih</span>
                                    <span id="summarySelectedCount" class="font-bold text-alpine-dark tabular">0 produk (0 unit)</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Lama sewa</span>
                                    <span id="summaryDurationText" class="font-bold text-alpine-dark tabular">1 hari</span>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Tarif per hari</span>
                                    <span id="summaryDailyTotal" class="font-bold text-alpine-dark tabular">Rp 0</span>
                                </div>

                                <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between gap-2">
                                    <span class="text-xs font-extrabold text-alpine-dark">Estimasi Total</span>
                                    <span id="summaryGrandTotal" class="text-xl font-extrabold text-alpine-blue tabular">Rp 0</span>
                                </div>
                            </div>

                            <!-- Info Jaminan & Toleransi Mitra -->
                            <div class="p-3.5 rounded-2xl bg-alpine-iceSoft space-y-1.5 text-[11px] text-slate-600">
                                <p><strong class="text-slate-800">Syarat Jaminan:</strong> <span id="summaryJaminan">—</span></p>
                                <p><strong class="text-slate-800">Toleransi Kembali:</strong> <span id="summaryToleransi">—</span></p>
                            </div>

                            <!-- Form Checkout -->
                            <form id="checkoutForm"
                                  action="{{ $checkoutUrl ?? '#' }}"
                                  method="GET"
                                  onsubmit="return handleCheckoutSubmit(event)">
                                <input type="hidden" name="rental_id" id="checkoutRentalId">
                                <input type="hidden" name="tanggal_ambil" id="checkoutTglAmbil">
                                <input type="hidden" name="tanggal_kembali" id="checkoutTglKembali">
                                <div id="checkoutItemInputs"></div>

                                <button type="submit" id="btnCheckoutDesktop"
                                        class="w-full h-12 px-5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white text-sm font-extrabold shadow-md shadow-blue-700/20 transition cursor-pointer flex items-center justify-center gap-2">
                                    <span>Lanjut ke Checkout</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                    </svg>
                                </button>
                            </form>

                            <p id="checkoutBlockedMsg" class="hidden text-[11px] font-semibold text-amber-700 text-center"></p>
                        </div>
                    </aside>
                </div>
            </div>
        @endif
    </main>

    <!-- ================= BAR CHECKOUT STICKY KHUSUS MOBILE ================= -->
    @if (!$profileIncomplete)
        <div id="mobileCheckoutBar" class="{{ $rentalCarts->isEmpty() ? 'hidden' : '' }} lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-alpine-line px-4 py-2.5 shadow-[0_-4px_16px_rgba(15,23,42,0.06)]">
            <div class="max-w-7xl mx-auto flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wide truncate" id="mobileRentalLabel">Estimasi Total</p>
                    <p class="text-base font-extrabold text-alpine-blue tabular" id="mobileGrandTotal">Rp 0</p>
                </div>
                <button type="button" id="btnCheckoutMobile"
                        onclick="document.getElementById('checkoutForm')?.requestSubmit()"
                        class="px-5 h-10 rounded-full bg-alpine-blue hover:bg-alpine-blueHover disabled:bg-slate-200 disabled:text-slate-400 text-white text-xs font-extrabold shadow-sm shrink-0 cursor-pointer">
                    Checkout (<span id="mobileSelectedQty">0</span>)
                </button>
            </div>
        </div>
    @endif

    <!-- ================= TOAST ================= -->
    <div id="toastBar"
         class="fixed bottom-16 lg:bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-full bg-alpine-navy text-white text-xs font-semibold shadow-xl max-w-xs sm:max-w-sm">
        <span id="toastDot" class="w-2 h-2 rounded-full bg-sky-400 shrink-0"></span>
        <span id="toastText">Berhasil</span>
    </div>

    @if (!$profileIncomplete)
    <script>
        const CSRF_TOKEN   = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const CHECKOUT_URL = @json($checkoutUrl);

        let rentalCarts    = @json($rentalCarts);
        let activeRentalId = @json($activeRentalId);

        const selectedByRental = {};
        rentalCarts.forEach(rc => {
            selectedByRental[rc.rental_id] = new Set(
                rc.items.filter(i => i.is_valid).map(i => i.keranjang_id)
            );
        });

        const gpsDistanceByRental = {};
        let toastTimer = null;

        function escapeHtml(str) {
            if (str === null || str === undefined) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatRupiah(num) {
            return new Intl.NumberFormat('id-ID').format(Number(num) || 0);
        }

        function formatJarak(km) {
            if (km < 1) return `${Math.max(50, Math.round(km * 1000))} m`;
            const rounded = Number(km.toFixed(1));
            return `${Number.isInteger(rounded) ? rounded : rounded.toFixed(1).replace('.', ',')} km`;
        }

        function showToast(msg, isWarning = false) {
            const bar  = document.getElementById('toastBar');
            const text = document.getElementById('toastText');
            const dot  = document.getElementById('toastDot');
            if (!bar || !text) return;
            text.textContent = msg;
            if (dot) dot.className = isWarning
                ? 'w-2 h-2 rounded-full bg-amber-400 shrink-0'
                : 'w-2 h-2 rounded-full bg-sky-400 shrink-0';
            bar.classList.remove('opacity-0', 'translate-y-2');
            bar.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                bar.classList.remove('opacity-100', 'translate-y-0');
                bar.classList.add('opacity-0', 'translate-y-2');
            }, 2800);
        }

        function getActiveRental() {
            return rentalCarts.find(rc => rc.rental_id === activeRentalId) || null;
        }

        function toDateInputString(date) {
            const y = date.getFullYear();
            const m = String(date.getMonth() + 1).padStart(2, '0');
            const d = String(date.getDate()).padStart(2, '0');
            return `${y}-${m}-${d}`;
        }

        function initDates() {
            const tglAmbil   = document.getElementById('tglAmbil');
            const tglKembali = document.getElementById('tglKembali');
            if (!tglAmbil || !tglKembali) return;

            const today    = new Date();
            const tomorrow = new Date(today);
            tomorrow.setDate(tomorrow.getDate() + 1);

            const todayStr    = toDateInputString(today);
            const tomorrowStr = toDateInputString(tomorrow);

            tglAmbil.min   = todayStr;
            tglAmbil.value = todayStr;

            tglKembali.min   = tomorrowStr;
            tglKembali.value = tomorrowStr;
            highlightDurationPill(1);
        }

        function getDurationDays() {
            const a = document.getElementById('tglAmbil')?.value;
            const k = document.getElementById('tglKembali')?.value;
            if (!a || !k) return 1;
            const d1   = new Date(a + 'T00:00:00');
            const d2   = new Date(k + 'T00:00:00');
            const diff = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
            return Math.max(1, diff);
        }

        function handleDateChange(source) {
            const aEl = document.getElementById('tglAmbil');
            const kEl = document.getElementById('tglKembali');
            if (!aEl || !kEl) return;

            const d1 = new Date(aEl.value + 'T00:00:00');
            const minReturn = new Date(d1);
            minReturn.setDate(minReturn.getDate() + 1);
            kEl.min = toDateInputString(minReturn);

            const d2 = new Date(kEl.value + 'T00:00:00');
            if (isNaN(d2.getTime()) || d2 <= d1) {
                kEl.value = toDateInputString(minReturn);
            }

            highlightDurationPill(getDurationDays());
            renderSummary();
        }

        function setQuickDuration(days) {
            const aEl = document.getElementById('tglAmbil');
            const kEl = document.getElementById('tglKembali');
            if (!aEl || !kEl) return;

            const d1 = aEl.value ? new Date(aEl.value + 'T00:00:00') : new Date();
            const d2 = new Date(d1);
            d2.setDate(d2.getDate() + days);

            kEl.value = toDateInputString(d2);
            highlightDurationPill(days);
            renderSummary();
        }

        function highlightDurationPill(days) {
            document.querySelectorAll('.js-durasi-btn').forEach(btn => {
                const match = Number(btn.dataset.durasi) === days;
                btn.classList.toggle('bg-alpine-navy', match);
                btn.classList.toggle('text-white', match);
                btn.classList.toggle('border-alpine-navy', match);
                btn.classList.toggle('bg-alpine-iceSoft', !match);
                btn.classList.toggle('text-slate-600', !match);
                btn.classList.toggle('border-alpine-line', !match);
            });
        }

        function renderAll() {
            const emptyEl  = document.getElementById('emptyCartState');
            const workEl   = document.getElementById('cartWorkspace');
            const mobBar   = document.getElementById('mobileCheckoutBar');
            const navBadge = document.getElementById('navCartBadge');

            const grandUnitAll = rentalCarts.reduce((s, rc) => s + rc.total_qty, 0);
            if (navBadge) navBadge.textContent = grandUnitAll;

            if (rentalCarts.length === 0) {
                emptyEl?.classList.remove('hidden');
                workEl?.classList.add('hidden');
                mobBar?.classList.add('hidden');
                return;
            }

            emptyEl?.classList.add('hidden');
            workEl?.classList.remove('hidden');
            mobBar?.classList.remove('hidden');

            if (!rentalCarts.some(rc => rc.rental_id === activeRentalId)) {
                activeRentalId = rentalCarts[0].rental_id;
            }

            renderRentalTabs();
            renderActiveRentalContent();
            renderSummary();
        }

        function renderRentalTabs() {
            const container = document.getElementById('rentalTabs');
            const countText = document.getElementById('rentalCountText');
            if (countText) countText.textContent = rentalCarts.length;
            if (!container) return;

            container.innerHTML = rentalCarts.map(rc => {
                const isActive = rc.rental_id === activeRentalId;
                const namaSafe = escapeHtml(rc.nama_usaha);
                const initSafe = escapeHtml(rc.inisial);
                const avatar   = rc.logo_url
                    ? `<img src="${escapeHtml(rc.logo_url)}" alt="${namaSafe}" class="w-6 h-6 rounded-full object-cover shrink-0">`
                    : `<span class="w-6 h-6 rounded-full ${isActive ? 'bg-white/20 text-white' : 'bg-alpine-ice text-alpine-blue'} font-extrabold text-[10px] flex items-center justify-center shrink-0">${initSafe}</span>`;

                return `
                <button type="button"
                        onclick="switchRental(${rc.rental_id})"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full border text-xs transition whitespace-nowrap shrink-0 cursor-pointer ${
                            isActive
                                ? 'bg-alpine-navy text-white border-alpine-navy font-extrabold shadow-sm'
                                : 'bg-alpine-iceSoft hover:bg-alpine-ice text-slate-700 border-alpine-line font-semibold'
                        }">
                    ${avatar}
                    <span class="max-w-[160px] truncate">${namaSafe}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold tabular ${
                        isActive ? 'bg-white/20 text-white' : 'bg-white text-alpine-blue'
                    }">${rc.total_qty}</span>
                </button>`;
            }).join('');
        }

        function switchRental(rentalId) {
            activeRentalId = rentalId;
            const url = new URL(window.location.href);
            url.searchParams.set('rental', rentalId);
            window.history.replaceState({}, '', url);
            renderAll();
        }

        function renderActiveRentalContent() {
            const rc        = getActiveRental();
            const headerEl  = document.getElementById('activeRentalHeader');
            const listEl    = document.getElementById('cartItemsList');
            const validCnt  = document.getElementById('validItemCount');
            const checkAll  = document.getElementById('checkAllRental');
            if (!rc || !headerEl || !listEl) return;

            const namaSafe  = escapeHtml(rc.nama_usaha);
            const initSafe  = escapeHtml(rc.inisial);
            const distInfo  = gpsDistanceByRental[rc.rental_id];

            const distBadge = distInfo
                ? `<span class="inline-flex items-center gap-1 text-alpine-blue font-bold tabular">
                       • ${distInfo.exact ? '' : '~'}${formatJarak(distInfo.km)} dari lokasimu
                   </span>`
                : '';

            const statusBadge = !rc.is_rental_aktif
                ? `<span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-extrabold">Mitra Non-Aktif</span>`
                : (rc.is_buka
                    ? `<span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-extrabold"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Sedang Buka</span>`
                    : `<span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Tutup Sementara</span>`);

            const warningBanner = (!rc.is_rental_aktif || !rc.is_buka)
                ? `<div class="mt-3.5 px-3.5 py-2.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                       <strong class="font-extrabold">${!rc.is_rental_aktif ? 'Mitra sedang tidak aktif.' : 'Mitra sedang tutup sementara.'}</strong>
                       ${rc.catatan_tutup ? `<span class="ml-1">${escapeHtml(rc.catatan_tutup)}</span>` : 'Checkout untuk toko ini sementara dinonaktifkan.'}
                   </div>`
                : '';

            const logoHtml = rc.logo_url
                ? `<img src="${escapeHtml(rc.logo_url)}" alt="${namaSafe}" class="w-12 h-12 rounded-full object-cover border border-slate-200 shrink-0">`
                : `<div class="w-12 h-12 rounded-full bg-alpine-navy text-white font-extrabold text-sm flex items-center justify-center shrink-0">${initSafe}</div>`;

            headerEl.innerHTML = `
                <div class="bg-white rounded-3xl border border-alpine-line p-4 sm:p-5 shadow-card">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5 min-w-0">
                            ${logoHtml}
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="${escapeHtml(rc.katalog_url)}" class="text-base font-extrabold text-alpine-dark hover:text-alpine-blue truncate">
                                        ${namaSafe}
                                    </a>
                                    ${statusBadge}
                                </div>
                                <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-500">
                                    ${rc.jam_operasional ? `<span class="tabular">${escapeHtml(rc.jam_operasional)}</span>` : '<span>Rental Outdoor Terverifikasi</span>'}
                                    ${distBadge}
                                </div>
                            </div>
                        </div>

                        <a href="${escapeHtml(rc.katalog_url)}"
                           class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-full bg-alpine-ice hover:bg-blue-100 text-alpine-blue text-xs font-bold shrink-0 transition">
                            <span>+ Tambah Alat di Toko Ini</span>
                        </a>
                    </div>
                    ${warningBanner}
                </div>`;

            const selectedSet = selectedByRental[rc.rental_id] || new Set();
            const validItems  = rc.items.filter(i => i.is_valid);
            if (validCnt) validCnt.textContent = validItems.length;
            if (checkAll) {
                checkAll.disabled = validItems.length === 0;
                checkAll.checked  = validItems.length > 0 && validItems.every(i => selectedSet.has(i.keranjang_id));
            }

            listEl.innerHTML = rc.items.map(item => {
                const namaSafe = escapeHtml(item.nama_produk);
                const katSafe  = escapeHtml(item.nama_kategori);
                const checked  = item.is_valid && selectedSet.has(item.keranjang_id);

                const imgHtml = item.foto_url
                    ? `<img src="${escapeHtml(item.foto_url)}" alt="${namaSafe}" class="w-full h-full object-cover">`
                    : `<div class="w-full h-full bg-alpine-iceSoft flex items-center justify-center text-alpine-blue/40">
                           <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                       </div>`;

                const invalidAlert = !item.is_valid
                    ? `<div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 px-3.5 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-[11px] font-semibold text-amber-800">
                           <span>⚠ ${escapeHtml(item.alasan_invalid)}</span>
                           ${item.melebihi_stok && item.stok > 0
                               ? `<button type="button" onclick="updateItemQty(${item.keranjang_id}, ${item.stok})"
                                          class="px-3 py-1 rounded-full bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">
                                      Sesuaikan ke ${item.stok} unit
                                  </button>`
                               : ''}
                       </div>`
                    : '';

                const canMinus = item.jumlah > 1;
                const canPlus  = item.is_produk_aktif && item.jumlah < item.stok;

                return `
                <article class="bg-white rounded-3xl border ${item.is_valid ? 'border-alpine-line' : 'border-amber-200 bg-amber-50/20'} p-4 sm:p-5 shadow-card transition">
                    <div class="flex items-start gap-3 sm:gap-4">
                        <input type="checkbox"
                               ${checked ? 'checked' : ''}
                               ${!item.is_valid ? 'disabled' : ''}
                               onchange="toggleItemSelect(${item.keranjang_id}, this.checked)"
                               class="mt-1 w-4 h-4 accent-alpine-blue rounded cursor-pointer disabled:opacity-40 shrink-0">

                        <a href="${escapeHtml(item.detail_url)}"
                           class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-alpine-iceSoft border border-slate-100 shrink-0">
                            ${imgHtml}
                        </a>

                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-1.5 flex-wrap mb-1">
                                        <span class="px-2.5 py-0.5 rounded-full bg-alpine-iceSoft text-[10px] font-bold text-slate-600">${katSafe}</span>
                                        ${item.is_paket ? '<span class="px-2.5 py-0.5 rounded-full bg-amber-400 text-slate-950 text-[10px] font-extrabold">✦ Paket</span>' : ''}
                                        ${item.jeda > 0 ? `<span class="text-[10px] font-medium text-slate-400 tabular">Jeda ${item.jeda}h</span>` : ''}
                                    </div>
                                    <a href="${escapeHtml(item.detail_url)}" class="block text-sm sm:text-base font-extrabold text-alpine-dark hover:text-alpine-blue transition line-clamp-2">
                                        ${namaSafe}
                                    </a>
                                </div>

                                <button type="button" onclick="deleteItem(${item.keranjang_id})"
                                        title="Hapus dari keranjang"
                                        class="w-8 h-8 rounded-full hover:bg-rose-50 text-slate-400 hover:text-rose-600 flex items-center justify-center transition cursor-pointer shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="mt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <p class="text-xs sm:text-sm font-extrabold text-alpine-blue tabular">
                                        Rp ${formatRupiah(item.harga)} <span class="text-[11px] font-medium text-slate-500">/ hari</span>
                                    </p>
                                    <p class="text-[11px] text-slate-400 tabular mt-0.5">Stok tersedia: ${item.stok} unit</p>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-3">
                                    <div class="inline-flex items-center bg-alpine-iceSoft border border-alpine-line rounded-full overflow-hidden">
                                        <button type="button"
                                                onclick="updateItemQty(${item.keranjang_id}, ${item.jumlah - 1})"
                                                ${!canMinus ? 'disabled' : ''}
                                                class="w-8 h-8 flex items-center justify-center text-slate-700 hover:bg-alpine-ice disabled:opacity-35 font-extrabold cursor-pointer disabled:cursor-not-allowed">
                                            −
                                        </button>
                                        <span class="w-9 text-center text-xs font-extrabold text-alpine-dark tabular">${item.jumlah}</span>
                                        <button type="button"
                                                onclick="updateItemQty(${item.keranjang_id}, ${item.jumlah + 1})"
                                                ${!canPlus ? 'disabled' : ''}
                                                class="w-8 h-8 flex items-center justify-center text-slate-700 hover:bg-alpine-ice disabled:opacity-35 font-extrabold cursor-pointer disabled:cursor-not-allowed">
                                            +
                                        </button>
                                    </div>

                                    <div class="text-right min-w-[92px]">
                                        <p class="text-[10px] text-slate-400 font-semibold">Subtotal/hari</p>
                                        <p class="text-xs sm:text-sm font-extrabold text-alpine-dark tabular">Rp ${formatRupiah(item.harga * item.jumlah)}</p>
                                    </div>
                                </div>
                            </div>

                            ${invalidAlert}
                        </div>
                    </div>
                </article>`;
            }).join('');
        }

        function renderSummary() {
            const rc = getActiveRental();
            if (!rc) return;

            const selectedSet   = selectedByRental[rc.rental_id] || new Set();
            const chosenItems   = rc.items.filter(i => i.is_valid && selectedSet.has(i.keranjang_id));
            const durationDays  = getDurationDays();
            const totalUnits    = chosenItems.reduce((s, i) => s + i.jumlah, 0);
            const dailyTotal    = chosenItems.reduce((s, i) => s + (i.harga * i.jumlah), 0);
            const grandTotal    = dailyTotal * durationDays;

            document.getElementById('summaryRentalName').textContent    = rc.nama_usaha;
            document.getElementById('summarySelectedCount').textContent = `${chosenItems.length} produk (${totalUnits} unit)`;
            document.getElementById('summaryDurationText').textContent  = `${durationDays} hari`;
            document.getElementById('summaryDailyTotal').textContent    = `Rp ${formatRupiah(dailyTotal)}`;
            document.getElementById('summaryGrandTotal').textContent    = `Rp ${formatRupiah(grandTotal)}`;
            document.getElementById('summaryJaminan').textContent       = rc.syarat_jaminan;
            document.getElementById('summaryToleransi').textContent     = `${rc.toleransi_terlambat_jam} jam dari batas kembali`;

            document.getElementById('mobileRentalLabel').textContent = `${rc.nama_usaha} • ${durationDays} hari`;
            document.getElementById('mobileGrandTotal').textContent  = `Rp ${formatRupiah(grandTotal)}`;
            document.getElementById('mobileSelectedQty').textContent = totalUnits;

            document.getElementById('checkoutRentalId').value   = rc.rental_id;
            document.getElementById('checkoutTglAmbil').value   = document.getElementById('tglAmbil')?.value || '';
            document.getElementById('checkoutTglKembali').value = document.getElementById('tglKembali')?.value || '';

            const itemInputs = document.getElementById('checkoutItemInputs');
            if (itemInputs) {
                itemInputs.innerHTML = chosenItems
                    .map(i => `<input type="hidden" name="keranjang_ids[]" value="${i.keranjang_id}">`)
                    .join('');
            }

            const canCheckout = rc.is_rental_aktif && rc.is_buka && chosenItems.length > 0;
            const btnDesk     = document.getElementById('btnCheckoutDesktop');
            const btnMob      = document.getElementById('btnCheckoutMobile');
            const blockedMsg  = document.getElementById('checkoutBlockedMsg');

            if (btnDesk) btnDesk.disabled = !canCheckout;
            if (btnMob) btnMob.disabled = !canCheckout;

            if (blockedMsg) {
                if (!rc.is_rental_aktif || !rc.is_buka) {
                    blockedMsg.textContent = 'Checkout sementara dinonaktifkan karena mitra sedang tutup.';
                    blockedMsg.classList.remove('hidden');
                } else if (chosenItems.length === 0) {
                    blockedMsg.textContent = 'Centang minimal 1 alat yang tersedia untuk melanjutkan.';
                    blockedMsg.classList.remove('hidden');
                } else {
                    blockedMsg.classList.add('hidden');
                }
            }
        }

        function toggleItemSelect(keranjangId, isChecked) {
            const rc = getActiveRental();
            if (!rc) return;
            if (!selectedByRental[rc.rental_id]) selectedByRental[rc.rental_id] = new Set();
            if (isChecked) selectedByRental[rc.rental_id].add(keranjangId);
            else selectedByRental[rc.rental_id].delete(keranjangId);

            renderActiveRentalContent();
            renderSummary();
        }

        function toggleSelectAll(isChecked) {
            const rc = getActiveRental();
            if (!rc) return;
            const validIds = rc.items.filter(i => i.is_valid).map(i => i.keranjang_id);
            selectedByRental[rc.rental_id] = isChecked ? new Set(validIds) : new Set();
            renderActiveRentalContent();
            renderSummary();
        }

        async function updateItemQty(keranjangId, newQty) {
            const rc = getActiveRental();
            if (!rc || newQty < 1) return;
            const item = rc.items.find(i => i.keranjang_id === keranjangId);
            if (!item) return;

            try {
                const res = await fetch(item.update_url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ jumlah: newQty }),
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast(data.message || 'Gagal memperbarui jumlah', true);
                    return;
                }

                item.jumlah         = data.jumlah;
                item.melebihi_stok  = item.jumlah > item.stok;
                item.is_valid       = data.is_valid;
                if (item.is_valid) {
                    item.alasan_invalid = null;
                    selectedByRental[rc.rental_id]?.add(item.keranjang_id);
                }
                rc.total_qty = data.rental_total_qty;

                renderAll();
                showToast('Jumlah alat diperbarui');
            } catch (err) {
                showToast('Gangguan koneksi saat memperbarui jumlah', true);
            }
        }

        async function deleteItem(keranjangId) {
            const rc = getActiveRental();
            if (!rc) return;
            const item = rc.items.find(i => i.keranjang_id === keranjangId);
            if (!item) return;

            try {
                const res = await fetch(item.delete_url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast(data.message || 'Gagal menghapus item', true);
                    return;
                }

                rc.items     = rc.items.filter(i => i.keranjang_id !== keranjangId);
                rc.total_qty = data.rental_total_qty;
                selectedByRental[rc.rental_id]?.delete(keranjangId);

                if (rc.items.length === 0) {
                    rentalCarts = rentalCarts.filter(r => r.rental_id !== rc.rental_id);
                    delete selectedByRental[rc.rental_id];
                }

                renderAll();
                showToast('Alat dihapus dari keranjang');
            } catch (err) {
                showToast('Gangguan koneksi saat menghapus item', true);
            }
        }

        async function clearActiveRentalCart() {
            const rc = getActiveRental();
            if (!rc) return;
            if (!confirm(`Kosongkan semua alat di keranjang ${rc.nama_usaha}?`)) return;

            try {
                const res = await fetch(rc.clear_url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                });

                const data = await res.json();
                if (!res.ok || !data.success) {
                    showToast(data.message || 'Gagal mengosongkan keranjang toko', true);
                    return;
                }

                rentalCarts = rentalCarts.filter(r => r.rental_id !== rc.rental_id);
                delete selectedByRental[rc.rental_id];
                renderAll();
                showToast(`Keranjang ${rc.nama_usaha} dikosongkan`);
            } catch (err) {
                showToast('Gangguan koneksi. Coba lagi.', true);
            }
        }

        function handleCheckoutSubmit(e) {
            const rc = getActiveRental();
            if (!rc) { e.preventDefault(); return false; }

            if (!CHECKOUT_URL) {
                e.preventDefault();
                showToast(`Siap lanjut checkout untuk ${rc.nama_usaha} (tahap halaman checkout berikutnya!)`);
                return false;
            }
            return true;
        }

        function initOptionalGps() {
            const withCoords = rentalCarts.filter(r => r.has_coords);
            if (withCoords.length === 0 || !navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                    const uLat = pos.coords.latitude;
                    const uLng = pos.coords.longitude;
                    const R    = 6371;

                    withCoords.forEach(r => {
                        const dLat = (r.lat - uLat) * Math.PI / 180;
                        const dLon = (r.lng - uLng) * Math.PI / 180;
                        const a = Math.sin(dLat / 2) ** 2 +
                                  Math.cos(uLat * Math.PI / 180) * Math.cos(r.lat * Math.PI / 180) *
                                  Math.sin(dLon / 2) ** 2;
                        gpsDistanceByRental[r.rental_id] = {
                            km: Number((R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 1.35).toFixed(2)),
                            exact: false,
                        };
                    });
                    renderActiveRentalContent();

                    await Promise.all(withCoords.map(async r => {
                        try {
                            const res  = await fetch(`https://router.project-osrm.org/route/v1/driving/${uLng},${uLat};${r.lng},${r.lat}?overview=false`);
                            const data = await res.json();
                            if (data.code === 'Ok' && data.routes?.length) {
                                gpsDistanceByRental[r.rental_id] = {
                                    km: Number((data.routes[0].distance / 1000).toFixed(2)),
                                    exact: true,
                                };
                            }
                        } catch (e) {}
                    }));
                    renderActiveRentalContent();
                },
                () => {},
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 }
            );
        }

        initDates();
        renderAll();
        initOptionalGps();
    </script>
    @endif
</body>
</html>
