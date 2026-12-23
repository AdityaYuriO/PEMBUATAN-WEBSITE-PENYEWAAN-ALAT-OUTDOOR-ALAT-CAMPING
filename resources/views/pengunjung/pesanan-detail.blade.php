<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Booking {{ $transaksi->kode_booking }} — {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if ($midtransClientKey)
        <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    @endif
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        rimba: {
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            line: '#E6E2D5',
                            lineSoft: '#EFECE2',
                            coral: '#DC765B',
                            coralHover: '#C86449',
                        }
                    },
                    boxShadow: {
                        soft: '0 1px 2px rgba(20, 49, 34, 0.04), 0 8px 24px rgba(20, 49, 34, 0.05)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-rimba-cream text-stone-800 antialiased pb-16">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.png');

        $steps = [
            1 => 'Bayar',
            2 => 'Konfirmasi',
            3 => 'Siap Diambil',
            4 => 'Disewa',
            5 => 'Selesai',
        ];
    @endphp

    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pesanan') }}"
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 border border-white/10 text-white flex items-center justify-center transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo"
                             onerror="this.src='{{ asset('images/logo-rimbarent.png') }}'"
                             class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover border-2 border-white/20 bg-rimba-cream shrink-0">
                        <div class="min-w-0">
                            <span class="block text-white font-extrabold text-sm sm:text-base leading-none truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-medium text-emerald-200/80 mt-0.5 truncate">{{ $transaksi->kode_booking }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('halaman.pesanan') }}"
                   class="px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-white transition shrink-0">
                    Semua Pesanan
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

        @if (session('sukses'))
            <div class="px-4 py-3.5 rounded-2xl bg-rimba-soft border border-[#C9E2D2] text-xs sm:text-sm font-bold text-rimba-primary">
                ✓ {{ session('sukses') }}
            </div>
        @endif

        @if (session('error'))
            <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs sm:text-sm font-bold text-red-700">
                ⚠ {{ session('error') }}
            </div>
        @endif

        <!-- HEADER KODE BOOKING & STEPPER -->
        <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 sm:p-7 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Kode Booking</p>
                    <div class="flex items-center gap-2.5 mt-0.5 flex-wrap">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-stone-900 tabular">{{ $transaksi->kode_booking }}</h1>
                        <button type="button" onclick="copyText('{{ $transaksi->kode_booking }}', 'Kode booking disalin')"
                                class="px-2.5 py-1 rounded-lg bg-[#FAF9F5] hover:bg-rimba-soft border border-rimba-line text-[11px] font-bold text-stone-600 cursor-pointer">
                            Salin
                        </button>
                    </div>
                </div>

                <span class="self-start sm:self-auto px-3.5 py-1.5 rounded-full border text-xs font-extrabold {{ $statusMeta['badge'] }}">
                    {{ $statusMeta['label'] }}
                </span>
            </div>

            @if ($statusMeta['step'] > 0)
                <div class="grid grid-cols-5 gap-2 pt-2">
                    @foreach ($steps as $num => $label)
                        @php $done = $statusMeta['step'] >= $num; @endphp
                        <div class="space-y-1.5">
                            <div class="h-2 rounded-full {{ $done ? 'bg-rimba-primary' : 'bg-rimba-lineSoft' }}"></div>
                            <p class="text-[10px] sm:text-[11px] font-bold leading-tight {{ $done ? 'text-rimba-primary' : 'text-stone-400' }}">
                                {{ $label }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KIRI (7 Kolom): Jadwal, Basecamp, Rincian Alat & Denda -->
            <div class="lg:col-span-7 space-y-5">

                <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-stone-900">Jadwal &amp; Basecamp Pengambilan</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Mulai Sewa</p>
                            <p class="font-extrabold text-stone-900 mt-1">{{ $mulaiFmt }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-stone-400">Batas Kembali</p>
                            <p class="font-extrabold text-stone-900 mt-1">{{ $berakhirFmt }}</p>
                            <p class="text-stone-500 mt-0.5 tabular">Durasi {{ $transaksi->total_hari }} hari • Toleransi {{ $transaksi->toleransi_terlambat_jam ?? 2 }} jam</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            @if ($rentalLogoUrl)
                                <img src="{{ $rentalLogoUrl }}" alt="{{ $transaksi->nama_usaha }}" class="w-11 h-11 rounded-xl object-cover border border-rimba-line shrink-0">
                            @else
                                <div class="w-11 h-11 rounded-xl bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">{{ $rentalInisial }}</div>
                            @endif
                            <div class="min-w-0 text-xs">
                                <p class="font-extrabold text-stone-900">{{ $transaksi->nama_usaha }}</p>
                                <p class="text-stone-600 mt-0.5 leading-relaxed">{{ $transaksi->rental_alamat }}</p>
                                <p class="text-[11px] font-semibold text-rimba-light mt-1">
                                    Syarat jaminan: {{ $transaksi->syarat_jaminan ?: 'Identitas asli (KTP/SIM)' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if ($mapsUrl)
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                   class="px-3 py-2 rounded-xl bg-white hover:bg-rimba-soft border border-rimba-line text-xs font-bold text-stone-700">
                                    Maps ↗
                                </a>
                            @endif
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                   class="px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold">
                                    Chat WA
                                </a>
                            @endif
                        </div>
                    </div>
                </section>

                <!-- Rincian Alat & Tagihan -->
                <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-stone-900">Rincian Alat &amp; Biaya</h2>

                    <div class="divide-y divide-rimba-lineSoft">
                        @foreach ($items as $it)
                            <div class="py-3 first:pt-0 flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden bg-rimba-soft border border-rimba-lineSoft shrink-0">
                                    @if ($it['foto_url'])
                                        <img src="{{ $it['foto_url'] }}" alt="{{ $it['nama_produk'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-rimba-primary/40">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ $it['detail_url'] }}" class="text-xs sm:text-sm font-extrabold text-stone-900 hover:text-rimba-primary truncate block">
                                        {{ $it['nama_produk'] }}
                                    </a>
                                    <p class="text-[11px] text-stone-500 mt-0.5 tabular">
                                        Rp {{ number_format($it['harga_per_hari'], 0, ',', '.') }} × {{ $it['jumlah'] }} unit × {{ $it['hari'] }} hari
                                    </p>
                                </div>
                                <p class="text-xs sm:text-sm font-extrabold text-stone-900 tabular shrink-0">
                                    Rp {{ number_format($it['total_harga'], 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-rimba-line space-y-2 text-xs">
                        <div class="flex justify-between text-stone-600">
                            <span>Total sewa</span>
                            <span class="font-bold text-stone-900 tabular">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>
                        @if ((float) $transaksi->total_diskon > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon</span>
                                <span class="font-bold tabular">− Rp {{ number_format($transaksi->total_diskon, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ((float) $transaksi->layanan > 0)
                            <div class="flex justify-between text-stone-600">
                                <span>Biaya layanan</span>
                                <span class="font-bold text-stone-900 tabular">Rp {{ number_format($transaksi->layanan, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="pt-2.5 border-t border-rimba-line flex items-baseline justify-between">
                            <span class="text-sm font-extrabold text-stone-900">Total Pembayaran</span>
                            <span class="text-xl font-extrabold text-rimba-primary tabular">
                                Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </section>
@if ($dendas->isNotEmpty())
    <section class="bg-white rounded-3xl border border-red-200 shadow-soft p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-extrabold text-red-700">
                Ada {{ $dendas->count() }} catatan denda pada booking ini
            </h2>
            <p class="text-xs text-stone-500 mt-0.5">
                Cek rincian, bayar via Midtrans, atau ajukan keberatan langsung melalui menu Profil.
            </p>
        </div>
        <a href="{{ route('tagihan.denda', ['q' => $transaksi->kode_booking]) }}"
           class="px-4 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold transition shrink-0">
            Lihat Denda di Profil →
        </a>
    </section>
@endif
            </div>

            <!-- KANAN (5 Kolom): Midtrans Payment / QR Pengambilan -->
            <div class="lg:col-span-5 space-y-5">

                <!-- Panel Pembayaran Midtrans -->
                <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-rimba-light">Pembayaran Midtrans</p>
                            <h2 class="text-sm sm:text-base font-extrabold text-stone-900 mt-0.5 tabular">
                                {{ $payment->midtrans_order_id ?? $transaksi->kode_booking }}
                            </h2>
                        </div>
                        @if ($transaksi->status === 'menunggu_pembayaran' && $expiredIso)
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-amber-700 uppercase">Batas Bayar</p>
                                <p id="countdownTimer" class="text-sm font-extrabold text-amber-700 tabular">--:--:--</p>
                            </div>
                        @endif
                    </div>

                    <div class="p-4 rounded-2xl bg-[#FAF9F5] border border-rimba-lineSoft space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-stone-500">Status Midtrans</span>
                            <span class="font-extrabold uppercase text-stone-900">{{ $payment->transaction_status ?? 'pending' }}</span>
                        </div>
                        @if (!empty($payment->payment_type))
                            <div class="flex justify-between">
                                <span class="text-stone-500">Metode</span>
                                <span class="font-bold text-stone-800 uppercase">{{ str_replace('_', ' ', $payment->payment_type) }}</span>
                            </div>
                        @endif
                        @if (!empty($payment->paid_at))
                            <div class="flex justify-between">
                                <span class="text-stone-500">Dibayar Pada</span>
                                <span class="font-bold text-stone-800 tabular">{{ \Carbon\Carbon::parse($payment->paid_at)->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($transaksi->status === 'menunggu_pembayaran')
                        <button type="button" id="btnPayMidtrans" onclick="startMidtransPayment()"
                                class="w-full h-12 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-sm font-extrabold shadow-md transition cursor-pointer">
                            Bayar Sekarang via Midtrans
                        </button>

                        <form action="{{ route('pesanan.cek-status', $transaksi->kode_booking) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full h-10 rounded-xl bg-rimba-soft hover:bg-[#DCECE3] border border-[#C9E2D2] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                                Sudah Bayar? Cek Status Pembayaran
                            </button>
                        </form>
                    @endif
                </section>

                <!-- QR Pengambilan (muncul setelah dibayar) -->
                @if (!empty($transaksi->qr_pengambilan) && !in_array($transaksi->status, ['menunggu_pembayaran', 'dibatalkan'], true))
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5 sm:p-6 text-center space-y-3">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-rimba-light">QR Serah Terima Alat</p>
                        <h2 class="text-sm sm:text-base font-extrabold text-stone-900">Tunjukkan ke Petugas Basecamp</h2>
                        <div id="qrBox" class="inline-flex p-3.5 rounded-2xl bg-white border border-rimba-line mx-auto"></div>
                        <p class="text-xs font-extrabold text-stone-700 tabular">{{ $transaksi->qr_pengambilan }}</p>
                        <p class="text-[11px] text-stone-500 leading-relaxed">
                            Jangan lupa bawa jaminan fisik ({{ $transaksi->syarat_jaminan ?: 'KTP/SIM Asli' }}) saat pengambilan alat.
                        </p>
                    </section>
                @endif

                <!-- Tombol Batalkan Booking -->
                @if ($transaksi->status === 'menunggu_pembayaran')
                    <section class="bg-white rounded-3xl border border-rimba-line shadow-soft p-5">
                        <form action="{{ route('pesanan.batal', $transaksi->kode_booking) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                            @csrf
                            <button type="submit"
                                    class="w-full h-10 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-red-700 text-xs font-extrabold transition cursor-pointer">
                                Batalkan Booking Ini
                            </button>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </main>

    <!-- Toast -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-xl bg-rimba-dark text-white text-xs font-semibold shadow-xl">
        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        const CSRF_TOKEN     = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const SNAP_TOKEN_URL = @json(route('pesanan.snap', $transaksi->kode_booking));
        const CEK_STATUS_URL = @json(route('pesanan.cek-status', $transaksi->kode_booking));
        const AUTO_PAY       = @json($autoPay && $transaksi->status === 'menunggu_pembayaran');
        const QR_VALUE       = @json($transaksi->qr_pengambilan);
        let currentSnapToken = @json($payment->snap_token ?? null);
        let toastTimer       = null;

        function showToast(msg) {
            const bar  = document.getElementById('toastBar');
            const text = document.getElementById('toastText');
            if (!bar || !text) return;
            text.textContent = msg;
            bar.classList.remove('opacity-0', 'translate-y-2');
            bar.classList.add('opacity-100', 'translate-y-0');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                bar.classList.remove('opacity-100', 'translate-y-0');
                bar.classList.add('opacity-0', 'translate-y-2');
            }, 2400);
        }

        function copyText(val, msg) {
            navigator.clipboard?.writeText(val).then(() => showToast(msg));
        }

        async function syncPaymentStatusAndReload() {
            try {
                await fetch(CEK_STATUS_URL, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                });
            } catch (e) {}
            window.location.href = @json(route('pesanan.detail', $transaksi->kode_booking));
        }

        async function startMidtransPayment() {
            const btn = document.getElementById('btnPayMidtrans');
            if (typeof window.snap === 'undefined') {
                showToast('Midtrans Client Key belum aktif di .env');
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Membuka Pembayaran...';
            }

            try {
                if (!currentSnapToken) {
                    const res  = await fetch(SNAP_TOKEN_URL, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': CSRF_TOKEN,
                        },
                    });
                    const data = await res.json();
                    if (!res.ok || !data.snap_token) {
                        showToast(data.message || 'Gagal menyiapkan Midtrans Snap');
                        return;
                    }
                    currentSnapToken = data.snap_token;
                }

                window.snap.pay(currentSnapToken, {
                    onSuccess: () => syncPaymentStatusAndReload(),
                    onPending: () => syncPaymentStatusAndReload(),
                    onError: () => showToast('Pembayaran gagal diproses. Silakan coba lagi.'),
                    onClose: () => showToast('Popup pembayaran ditutup.'),
                });
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Bayar Sekarang via Midtrans';
                }
            }
        }

        // Render QR Pengambilan
        if (QR_VALUE && document.getElementById('qrBox') && typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('qrBox'), {
                text: QR_VALUE,
                width: 170,
                height: 170,
                colorDark: '#143122',
                colorLight: '#ffffff',
            });
        }

        // Countdown batas pembayaran
        const deadlineIso = @json($expiredIso);
        const timerEl     = document.getElementById('countdownTimer');
        if (deadlineIso && timerEl) {
            const targetTime = new Date(deadlineIso).getTime();
            const tick = () => {
                const diff = targetTime - Date.now();
                if (diff <= 0) {
                    timerEl.textContent = 'Waktu Habis';
                    return;
                }
                const h = String(Math.floor(diff / 3600000)).padStart(2, '0');
                const m = String(Math.floor((diff % 3600000) / 60000)).padStart(2, '0');
                const s = String(Math.floor((diff % 60000) / 1000)).padStart(2, '0');
                timerEl.textContent = `${h}:${m}:${s}`;
            };
            tick();
            setInterval(tick, 1000);
        }

        if (AUTO_PAY && currentSnapToken && typeof window.snap !== 'undefined') {
            setTimeout(() => startMidtransPayment(), 500);
        }

        async function bayarDendaMidtrans(btn, snapUrl, cekUrl) {
    if (typeof window.snap === 'undefined') {
        showToast('Midtrans Client Key belum aktif di .env');
        return;
    }

    const oldText = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Membuka Pembayaran...';

    const syncReload = async () => {
        try {
            await fetch(cekUrl, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
            });
        } catch (e) {}
        window.location.reload();
    };

    try {
        const res  = await fetch(snapUrl, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
        });
        const data = await res.json();
        if (!res.ok || !data.snap_token) {
            showToast(data.message || 'Gagal menyiapkan pembayaran denda');
            return;
        }

        window.snap.pay(data.snap_token, {
            onSuccess: syncReload,
            onPending: syncReload,
            onError: () => showToast('Pembayaran denda gagal diproses.'),
            onClose: () => showToast('Popup pembayaran denda ditutup.'),
        });
    } finally {
        btn.disabled = false;
        btn.textContent = oldText;
    }
}
    </script>
</body>
</html>
