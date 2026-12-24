<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Booking {{ $transaksi->kode_booking }} — {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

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
        /* Sinkronkan popup Midtrans Snap agar selalu di tengah & penuh rapi di mobile/desktop */
        iframe#snap-midtrans {
            position: fixed !important;
            inset: 0 !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100dvh !important;
            max-width: 100vw !important;
            max-height: 100dvh !important;
            margin: 0 !important;
            border: 0 !important;
            z-index: 999999 !important;
            background: rgba(11, 35, 71, 0.45) !important;
            backdrop-filter: blur(4px) !important;
        }
        body {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="bg-alpine-iceSoft/70 text-slate-900 antialiased pb-16 selection:bg-alpine-blue selection:text-white">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');

        $steps = [
            1 => 'Bayar',
            2 => 'Konfirmasi',
            3 => 'Siap Diambil',
            4 => 'Disewa',
            5 => 'Selesai',
        ];
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.pesanan') }}"
                       class="w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Kembali ke Pesanan Saya">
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
                            <span class="block text-[10px] font-semibold text-slate-400 mt-0.5 truncate tabular">{{ $transaksi->kode_booking }}</span>
                        </div>
                    </a>
                </div>

                <a href="{{ route('halaman.pesanan') }}"
                   class="px-4 py-2 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy hover:text-alpine-blue transition shrink-0">
                    Semua Pesanan
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">

        @if (session('sukses'))
            <div class="px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-bold text-emerald-700">
                ✓ {{ session('sukses') }}
            </div>
        @endif

        @if (session('error'))
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-bold text-rose-700">
                ⚠ {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 space-y-1">
                <p class="font-extrabold">Periksa kembali data yang dikirim:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- HEADER KODE BOOKING & STEPPER -->
        <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-7 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode Booking</p>
                    <div class="flex items-center gap-2.5 mt-0.5 flex-wrap">
                        <h1 class="text-xl sm:text-2xl font-extrabold text-alpine-dark tabular">{{ $transaksi->kode_booking }}</h1>
                        <button type="button" onclick="copyText('{{ $transaksi->kode_booking }}', 'Kode booking disalin')"
                                class="px-3 py-1 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-[11px] font-bold text-alpine-navy cursor-pointer transition">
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
                            <div class="h-2 rounded-full {{ $done ? 'bg-alpine-blue' : 'bg-slate-200' }}"></div>
                            <p class="text-[10px] sm:text-[11px] font-bold leading-tight {{ $done ? 'text-alpine-blue' : 'text-slate-400' }}">
                                {{ $label }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KIRI (7 Kolom): Jadwal, Basecamp, Rincian Alat, Denda & Komplain -->
            <div class="lg:col-span-7 space-y-5">

                <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">Jadwal &amp; Basecamp Pengambilan</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Mulai Sewa</p>
                            <p class="font-extrabold text-alpine-dark mt-1">{{ $mulaiFmt }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Batas Kembali</p>
                            <p class="font-extrabold text-alpine-dark mt-1">{{ $berakhirFmt }}</p>
                            <p class="text-slate-500 mt-0.5 tabular">Durasi {{ $transaksi->total_hari }} hari • Toleransi {{ $transaksi->toleransi_terlambat_jam ?? 2 }} jam</p>
                        </div>
                    </div>

                    <div class="p-4 rounded-2xl bg-alpine-iceSoft flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            @if ($rentalLogoUrl)
                                <img src="{{ $rentalLogoUrl }}" alt="{{ $transaksi->nama_usaha }}" class="w-11 h-11 rounded-full object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-11 h-11 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center shrink-0">{{ $rentalInisial }}</div>
                            @endif
                            <div class="min-w-0 text-xs">
                                <p class="font-extrabold text-alpine-dark">{{ $transaksi->nama_usaha }}</p>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">{{ $transaksi->rental_alamat }}</p>
                                <p class="text-[11px] font-semibold text-alpine-blue mt-1">
                                    Syarat jaminan: {{ $transaksi->syarat_jaminan ?: 'Identitas asli (KTP/SIM)' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if ($mapsUrl)
                                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                                   class="px-3.5 py-2 rounded-full bg-white hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy transition">
                                    Maps ↗
                                </a>
                            @endif
                            @if ($waUrl)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                   class="px-4 py-2 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-bold transition">
                                    Chat WA
                                </a>
                            @endif
                        </div>
                    </div>
                </section>

                <!-- Rincian Alat & Tagihan -->
                <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                    <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">Rincian Alat &amp; Biaya</h2>

                    <div class="divide-y divide-slate-100">
                        @foreach ($items as $it)
                            <div class="py-3 first:pt-0 flex items-center gap-3.5">
                                <div class="w-14 h-14 rounded-2xl overflow-hidden bg-alpine-iceSoft border border-slate-100 shrink-0">
                                    @if ($it['foto_url'])
                                        <img src="{{ $it['foto_url'] }}" alt="{{ $it['nama_produk'] }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-alpine-blue/40">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ $it['detail_url'] }}" class="text-xs sm:text-sm font-extrabold text-alpine-dark hover:text-alpine-blue truncate block">
                                        {{ $it['nama_produk'] }}
                                    </a>
                                    <p class="text-[11px] text-slate-500 mt-0.5 tabular">
                                        Rp {{ number_format($it['harga_per_hari'], 0, ',', '.') }} × {{ $it['jumlah'] }} unit × {{ $it['hari'] }} hari
                                    </p>
                                </div>
                                <p class="text-xs sm:text-sm font-extrabold text-alpine-dark tabular shrink-0">
                                    Rp {{ number_format($it['total_harga'], 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Total sewa</span>
                            <span class="font-bold text-alpine-dark tabular">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                        </div>
                        @if ((float) $transaksi->total_diskon > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Diskon</span>
                                <span class="font-bold tabular">− Rp {{ number_format($transaksi->total_diskon, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if ((float) $transaksi->layanan > 0)
                            <div class="flex justify-between text-slate-600">
                                <span>Biaya layanan</span>
                                <span class="font-bold text-alpine-dark tabular">Rp {{ number_format($transaksi->layanan, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="pt-2.5 border-t border-slate-100 flex items-baseline justify-between">
                            <span class="text-sm font-extrabold text-alpine-dark">Total Pembayaran</span>
                            <span class="text-xl font-extrabold text-alpine-blue tabular">
                                Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </section>

                @if ($dendas->isNotEmpty())
                    <section class="bg-white rounded-3xl border border-rose-200 shadow-card p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-extrabold text-rose-700">
                                Ada {{ $dendas->count() }} catatan denda pada booking ini
                            </h2>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Cek rincian, bayar via Midtrans, atau ajukan keberatan langsung melalui menu Profil.
                            </p>
                        </div>
                        <a href="{{ route('tagihan.denda', ['q' => $transaksi->kode_booking]) }}"
                           class="px-4 py-2 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition shrink-0">
                            Lihat Denda di Profil →
                        </a>
                    </section>
                @endif

                <!-- KOMPLAIN & KENDALA TRANSAKSI -->
                @if ($showKomplainSection)
                    <section id="bagianKomplain" class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">Komplain &amp; Kendala Pesanan</h2>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    Alat bermasalah, kelengkapan kurang, atau tidak sesuai pesanan? Laporkan langsung ke mitra rental.
                                </p>
                            </div>

                            @if ($canCreateKomplain)
                                <button type="button" onclick="bukaModalKomplain()"
                                        class="px-4 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer shrink-0">
                                    + Ajukan Komplain
                                </button>
                            @endif
                        </div>

                        @if ($komplainHint)
                            <div class="px-4 py-2.5 rounded-2xl bg-alpine-iceSoft text-[11px] font-semibold text-slate-600">
                                {{ $komplainHint }}
                            </div>
                        @endif

                        @if ($komplains->isNotEmpty())
                            <div class="space-y-3.5">
                                @foreach ($komplains as $k)
                                    @php $isOpen = in_array($k->status, ['baru', 'proses'], true); @endphp
                                    <article class="rounded-2xl border border-slate-100 bg-alpine-iceSoft p-4 space-y-3">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="text-xs font-extrabold text-slate-400">#{{ $k->id }}</span>
                                                <span class="px-2.5 py-0.5 rounded-full bg-white border border-alpine-line text-[10px] font-bold text-slate-600">
                                                    {{ $k->kategori_label }}
                                                </span>
                                                <span class="text-[11px] text-slate-400">{{ $k->created_fmt }}</span>
                                            </div>
                                            <span class="px-2.5 py-1 rounded-full border text-[10px] font-extrabold {{ $k->status_meta['badge'] }}">
                                                {{ $k->status_meta['label'] }}
                                            </span>
                                        </div>

                                        <div class="space-y-1">
                                            <p class="text-xs sm:text-sm font-extrabold text-alpine-dark">{{ $k->judul }}</p>
                                            <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $k->deskripsi }}</p>
                                        </div>

                                        @if ($k->fotos->isNotEmpty())
                                            <div class="flex flex-wrap gap-2">
                                                @foreach ($k->fotos as $foto)
                                                    <button type="button"
                                                            onclick="bukaLightbox(@json($foto['url']), @json('Bukti Komplain #' . $k->id))"
                                                            class="w-16 h-16 rounded-2xl overflow-hidden border border-alpine-line hover:border-alpine-blue transition cursor-pointer">
                                                        <img src="{{ $foto['url'] }}" alt="{{ $foto['nama_file'] }}" class="w-full h-full object-cover">
                                                    </button>
                                                @endforeach
                                            </div>
                                        @endif

                                        @if (!empty($k->eskalasi_admin))
                                            <div class="rounded-2xl bg-purple-50 border border-purple-200 px-3.5 py-2.5 text-xs space-y-0.5">
                                                <p class="font-extrabold text-purple-800">Sedang Dimediasi SuperAdmin</p>
                                                @if (!empty($k->alasan_eskalasi))
                                                    <p class="text-purple-700 leading-relaxed">{{ $k->alasan_eskalasi }}</p>
                                                @endif
                                            </div>
                                        @endif

                                        @if ($k->tanggapan_owner !== '')
                                            <div class="rounded-2xl bg-alpine-ice border border-blue-200/70 px-3.5 py-2.5 text-xs space-y-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="font-extrabold text-alpine-blue">Tanggapan {{ $transaksi->nama_usaha }}</p>
                                                    @if ($k->owner_reply_fmt)
                                                        <span class="text-[10px] text-slate-500 font-semibold">{{ $k->owner_reply_fmt }}</span>
                                                    @endif
                                                </div>
                                                <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $k->tanggapan_owner }}</p>
                                            </div>
                                        @endif

                                        @if ($k->tanggapan_admin !== '')
                                            <div class="rounded-2xl bg-blue-50 border border-blue-200 px-3.5 py-2.5 text-xs space-y-0.5">
                                                <p class="font-extrabold text-blue-800">Keputusan / Tanggapan SuperAdmin</p>
                                                <p class="text-blue-900 leading-relaxed whitespace-pre-line">{{ $k->tanggapan_admin }}</p>
                                            </div>
                                        @endif

                                        @if ($isOpen)
                                            <div class="pt-2 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2">
                                                <form action="{{ route('pesanan.komplain.selesai', ['kode' => $transaksi->kode_booking, 'komplainId' => $k->id]) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Konfirmasi bahwa kendala komplain ini sudah selesai?')">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-4 py-2 rounded-full bg-alpine-navy hover:bg-alpine-blue text-white text-xs font-extrabold transition cursor-pointer">
                                                        ✓ Masalah Selesai
                                                    </button>
                                                </form>

                                                @if (empty($k->eskalasi_admin))
                                                    <button type="button"
                                                            onclick="bukaModalEskalasiCustomer({{ $k->id }})"
                                                            class="px-4 py-2 rounded-full bg-white hover:bg-purple-50 border border-purple-200 text-purple-700 text-xs font-bold transition cursor-pointer">
                                                        Minta Mediasi SuperAdmin
                                                    </button>
                                                @endif
                                            </div>
                                        @elseif ($k->selesai_fmt)
                                            <p class="text-[11px] font-semibold text-slate-400">
                                                Ditutup pada {{ $k->selesai_fmt }}
                                            </p>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-alpine-iceSoft px-4 py-4 text-xs text-slate-500">
                                Belum ada komplain pada pesanan ini.
                                @if ($transaksi->status === 'selesai' && $canCreateKomplain && $batasKomplainJam > 0)
                                    Anda dapat mengajukan komplain maksimal <strong class="text-slate-700">{{ $batasKomplainJam }} jam</strong> setelah sewa selesai.
                                @endif
                            </div>
                        @endif
                    </section>
                @endif
            </div>

            <!-- KANAN (5 Kolom): Midtrans Payment / QR Pengambilan -->
            <div class="lg:col-span-5 space-y-5">

                <!-- Panel Pembayaran Midtrans -->
                <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-alpine-blue">Pembayaran Midtrans</p>
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark mt-0.5 tabular">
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

                    <div class="p-4 rounded-2xl bg-alpine-iceSoft space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status Midtrans</span>
                            <span class="font-extrabold uppercase text-alpine-dark">{{ $payment->transaction_status ?? 'pending' }}</span>
                        </div>
                        @if (!empty($payment->payment_type))
                            <div class="flex justify-between">
                                <span class="text-slate-500">Metode</span>
                                <span class="font-bold text-slate-800 uppercase">{{ str_replace('_', ' ', $payment->payment_type) }}</span>
                            </div>
                        @endif
                        @if (!empty($payment->paid_at))
                            <div class="flex justify-between">
                                <span class="text-slate-500">Dibayar Pada</span>
                                <span class="font-bold text-slate-800 tabular">{{ \Carbon\Carbon::parse($payment->paid_at)->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                        @endif
                    </div>

                    @if ($transaksi->status === 'menunggu_pembayaran')
                        <button type="button" id="btnPayMidtrans" onclick="startMidtransPayment()"
                                class="w-full h-12 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-sm font-extrabold shadow-md shadow-blue-700/20 transition cursor-pointer">
                            Bayar Sekarang via Midtrans
                        </button>

                        <form action="{{ route('pesanan.cek-status', $transaksi->kode_booking) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full h-10 rounded-full bg-alpine-ice hover:bg-blue-100 text-alpine-navy text-xs font-extrabold transition cursor-pointer">
                                Sudah Bayar? Cek Status Pembayaran
                            </button>
                        </form>
                    @endif
                </section>

                <!-- QR Pengambilan (muncul setelah dibayar) -->
                @if (!empty($transaksi->qr_pengambilan) && !in_array($transaksi->status, ['menunggu_pembayaran', 'dibatalkan'], true))
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 text-center space-y-3">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-alpine-blue">QR Serah Terima Alat</p>
                        <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">Tunjukkan ke Petugas Basecamp</h2>
                        <div id="qrBox" class="inline-flex p-4 rounded-2xl bg-white border border-alpine-line mx-auto"></div>
                        <p class="text-xs font-extrabold text-slate-700 tabular">{{ $transaksi->qr_pengambilan }}</p>
                        <p class="text-[11px] text-slate-500 leading-relaxed">
                            Jangan lupa bawa jaminan fisik ({{ $transaksi->syarat_jaminan ?: 'KTP/SIM Asli' }}) saat pengambilan alat.
                        </p>
                    </section>
                @endif

                <!-- Tombol Batalkan Booking -->
                @if ($transaksi->status === 'menunggu_pembayaran')
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5">
                        <form action="{{ route('pesanan.batal', $transaksi->kode_booking) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                            @csrf
                            <button type="submit"
                                    class="w-full h-10 rounded-full bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-extrabold transition cursor-pointer">
                                Batalkan Booking Ini
                            </button>
                        </form>
                    </section>
                @endif
            </div>
        </div>
    </main>

    <!-- MODAL AJUKAN KOMPLAIN -->
    @if ($canCreateKomplain)
        <div id="modalAjukanKomplain" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#06182F] via-alpine-navy to-alpine-blue text-white flex items-center justify-between shrink-0">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold">Ajukan Komplain Pesanan</h3>
                        <p class="text-[11px] text-blue-200">{{ $transaksi->kode_booking }} • {{ $transaksi->nama_usaha }}</p>
                    </div>
                    <button type="button" onclick="tutupModalKomplain()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold cursor-pointer">✕</button>
                </div>

                <form action="{{ route('pesanan.komplain.store', $transaksi->kode_booking) }}" method="POST" enctype="multipart/form-data"
                      class="p-6 space-y-4 overflow-y-auto">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Kendala *</label>
                        <select name="kategori" required
                                class="w-full h-10 px-4 rounded-2xl border border-alpine-line bg-alpine-iceSoft text-xs font-semibold text-slate-800 focus:bg-white focus:border-alpine-blue focus:outline-none">
                            <option value="kondisi_alat" {{ old('kategori') === 'kondisi_alat' ? 'selected' : '' }}>Alat Rusak / Tidak Layak Pakai</option>
                            <option value="kelengkapan_kurang" {{ old('kategori') === 'kelengkapan_kurang' ? 'selected' : '' }}>Kelengkapan Kurang (Pasak, Frame, dll.)</option>
                            <option value="salah_barang" {{ old('kategori') === 'salah_barang' ? 'selected' : '' }}>Alat Tidak Sesuai Pesanan</option>
                            <option value="pelayanan" {{ old('kategori') === 'pelayanan' ? 'selected' : '' }}>Kendala Pelayanan / Jadwal Pengambilan</option>
                            <option value="denda_biaya" {{ old('kategori') === 'denda_biaya' ? 'selected' : '' }}>Keberatan Denda / Biaya</option>
                            <option value="lainnya" {{ old('kategori') === 'lainnya' ? 'selected' : '' }}>Kendala Lainnya</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Judul Singkat Komplain *</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required minlength="5" maxlength="150"
                               placeholder="Contoh: Resleting tenda macet dan pasak kurang 3 buah"
                               class="w-full h-10 px-4 rounded-2xl border border-alpine-line bg-alpine-iceSoft text-xs text-slate-800 focus:bg-white focus:border-alpine-blue focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kronologi &amp; Detail Kendala *</label>
                        <textarea name="deskripsi" rows="4" required minlength="15" maxlength="2000"
                                  placeholder="Jelaskan kondisi alat yang diterima dan solusi yang diharapkan (misal: ganti unit / pengurangan biaya)..."
                                  class="w-full px-4 py-3 rounded-2xl border border-alpine-line bg-alpine-iceSoft text-xs text-slate-800 focus:bg-white focus:border-alpine-blue focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Bukti (Opsional, maks. 4 foto • JPG/PNG/WebP)</label>
                        <input type="file" name="foto[]" id="inputFotoKomplain" multiple accept="image/jpeg,image/png,image/webp"
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-alpine-ice file:text-alpine-blue hover:file:bg-blue-100 cursor-pointer">
                        <p id="hintFotoKomplain" class="text-[11px] text-slate-400 mt-1">Foto kondisi alat akan mempercepat penanganan mitra.</p>
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                        <button type="button" onclick="tutupModalKomplain()"
                                class="px-5 py-2.5 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-slate-700 text-xs font-extrabold cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-extrabold cursor-pointer">
                            Kirim Komplain
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL ESKALASI MEDIASI SUPERADMIN -->
    <div id="modalEskalasiCustomer" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-purple-700 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold">Minta Mediasi SuperAdmin</h3>
                <button type="button" onclick="tutupModalEskalasiCustomer()" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold cursor-pointer">✕</button>
            </div>
            <form id="formEskalasiCustomer" method="POST" class="p-6 space-y-4">
                @csrf
                <p class="text-xs text-slate-600 leading-relaxed">
                    Jika solusi dari mitra belum sesuai kesepakatan, SuperAdmin akan ikut meninjau bukti dan membantu mediasi.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Permintaan Mediasi *</label>
                    <textarea name="alasan_eskalasi" rows="3" required minlength="10" maxlength="1000"
                              placeholder="Jelaskan kendala atau poin yang belum menemukan titik temu dengan mitra..."
                              class="w-full px-4 py-3 rounded-2xl border border-alpine-line bg-alpine-iceSoft text-xs focus:bg-white focus:border-purple-600 focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="tutupModalEskalasiCustomer()"
                            class="px-5 py-2.5 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice text-slate-700 text-xs font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-full bg-purple-700 hover:bg-purple-800 text-white text-xs font-extrabold cursor-pointer">
                        Ajukan Mediasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LIGHTBOX FOTO BUKTI -->
    <div id="modalLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/75 backdrop-blur-xs p-4">
        <div class="relative max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100">
                <p id="lightboxCaption" class="text-xs font-extrabold text-alpine-dark truncate">Foto Bukti</p>
                <button type="button" onclick="tutupLightbox()"
                        class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-sm flex items-center justify-center cursor-pointer">
                    ✕
                </button>
            </div>
            <div class="bg-slate-950 flex items-center justify-center max-h-[75vh]">
                <img id="lightboxImg" src="" alt="Bukti Komplain" class="max-h-[75vh] w-auto object-contain">
            </div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toastBar"
         class="fixed bottom-5 right-5 z-50 pointer-events-none opacity-0 translate-y-2 transition-all duration-200 flex items-center gap-2 px-4 py-2.5 rounded-full bg-alpine-navy text-white text-xs font-semibold shadow-xl">
        <span class="w-2 h-2 rounded-full bg-sky-400"></span>
        <span id="toastText">Berhasil</span>
    </div>

    <script>
        const CSRF_TOKEN     = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const SNAP_TOKEN_URL = @json(route('pesanan.snap', $transaksi->kode_booking));
        const CEK_STATUS_URL = @json(route('pesanan.cek-status', $transaksi->kode_booking));
        const BASE_ESKALASI_URL = @json(url('/pesanan/' . $transaksi->kode_booking . '/komplain'));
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

        function bukaModalKomplain() {
            const modal = document.getElementById('modalAjukanKomplain');
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalKomplain() {
            const modal = document.getElementById('modalAjukanKomplain');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function bukaModalEskalasiCustomer(komplainId) {
            const modal = document.getElementById('modalEskalasiCustomer');
            const form  = document.getElementById('formEskalasiCustomer');
            if (!modal || !form) return;
            form.action = `${BASE_ESKALASI_URL}/${komplainId}/eskalasi`;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalEskalasiCustomer() {
            const modal = document.getElementById('modalEskalasiCustomer');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function bukaLightbox(url, caption) {
            const modal = document.getElementById('modalLightbox');
            document.getElementById('lightboxImg').src = url;
            document.getElementById('lightboxCaption').textContent = caption || 'Foto Bukti';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupLightbox() {
            const modal = document.getElementById('modalLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const inputFotoKomplain = document.getElementById('inputFotoKomplain');
        inputFotoKomplain?.addEventListener('change', function () {
            const hint = document.getElementById('hintFotoKomplain');
            if (this.files.length > 4) {
                showToast('Maksimal 4 foto bukti yang bisa dipilih.');
                this.value = '';
                if (hint) hint.textContent = 'Maksimal 4 foto bukti (JPG/PNG/WebP).';
                return;
            }
            if (hint) {
                hint.textContent = this.files.length > 0
                    ? `${this.files.length} foto bukti siap diunggah.`
                    : 'Foto kondisi alat akan mempercepat penanganan mitra.';
            }
        });

        ['modalAjukanKomplain', 'modalEskalasiCustomer', 'modalLightbox'].forEach((id) => {
            const el = document.getElementById(id);
            el?.addEventListener('click', (e) => {
                if (e.target === el) {
                    el.classList.add('hidden');
                    el.classList.remove('flex');
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                tutupModalKomplain();
                tutupModalEskalasiCustomer();
                tutupLightbox();
            }
        });

        @if ($errors->hasAny(['kategori', 'judul', 'deskripsi', 'foto', 'foto.*']) && $canCreateKomplain)
            bukaModalKomplain();
        @endif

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

        if (QR_VALUE && document.getElementById('qrBox') && typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('qrBox'), {
                text: QR_VALUE,
                width: 170,
                height: 170,
                colorDark: '#0B2347',
                colorLight: '#ffffff',
            });
        }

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
