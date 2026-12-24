<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Detail Audit {{ $transaksi->kode_booking }} — RimbaRent Super Admin</title>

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
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @media print {
            body { background: #ffffff !important; }
            #superadminSidebar, #sidebarBackdrop, header, .no-print { display: none !important; }
            main { padding: 0 !important; max-width: 100% !important; }
            section { box-shadow: none !important; break-inside: avoid; border-color: #cbd5e1 !important; }
        }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    @include('layouts.superadmin-sidebar')

    @php
        $headerAdminName = auth()->user()->name ?? 'Super Admin';
        $headerAdminInit = strtoupper(substr($headerAdminName, 0, 1));
        $totalBadge      = ($pendingVerifikasi ?? 0) + ($pendingKomplain ?? 0) + ($pendingPenarikan ?? 0);
        $platformShare   = (float) $transaksi->total_komisi + (float) $transaksi->layanan;
    @endphp

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header (Desktop) -->
        <header class="hidden lg:flex bg-white border-b border-slate-200/80 px-8 h-20 items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ route('superadmin.transaksi') }}"
                   class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-rimba-soft text-slate-600 hover:text-rimba-primary flex items-center justify-center transition shrink-0"
                   title="Kembali ke Riwayat Transaksi">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                </a>
                <div class="min-w-0">
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-lg font-extrabold text-slate-900 tracking-tight leading-none tabular-nums truncate">
                            Audit Transaksi {{ $transaksi->kode_booking }}
                        </h1>
                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold shrink-0 {{ $statusMeta['badge'] }}">
                            {{ $statusMeta['label'] }}
                        </span>
                    </div>
                    <p class="text-[11px] font-medium text-slate-400 mt-1 truncate">
                        {{ $transaksi->nama_usaha }} • Penyewa: {{ $transaksi->customer_nama }}
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659" />
                    </svg>
                    <span>Cetak Audit</span>
                </button>

                <div class="relative w-9 h-9 rounded-full bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-500">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                    @if ($totalBadge > 0)
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rimba-coral ring-2 ring-white"></span>
                    @endif
                </div>

                <div class="flex items-center gap-3 pl-1">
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

            <!-- Header Mobile -->
            <div class="lg:hidden flex items-center justify-between gap-3 no-print">
                <a href="{{ route('superadmin.transaksi') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-slate-700">
                    ← Kembali
                </a>
                <span class="px-2.5 py-1 rounded-full border text-[11px] font-extrabold {{ $statusMeta['badge'] }}">
                    {{ $statusMeta['label'] }}
                </span>
            </div>

            <!-- TIMELINE JEJAK TRANSAKSI -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Jejak Audit &amp; Timeline Transaksi</h2>
                        <p class="text-[11px] text-slate-400">
                            Jadwal Sewa:
                            <strong class="text-slate-700">{{ $transaksi->mulai ? \Carbon\Carbon::parse($transaksi->mulai)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</strong>
                            s/d
                            <strong class="text-slate-700">{{ $transaksi->berakhir ? \Carbon\Carbon::parse($transaksi->berakhir)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</strong>
                            ({{ (int) $transaksi->total_hari }} hari)
                        </p>
                    </div>
                    @if ($transaksi->qr_pengambilan)
                        <span class="px-3 py-1 rounded-xl bg-rimba-soft text-rimba-primary text-[11px] font-extrabold tabular-nums self-start sm:self-auto">
                            QR: {{ $transaksi->qr_pengambilan }}
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach ($timeline as $idx => $step)
                        <div class="p-4 rounded-2xl border {{ $step['done'] ? 'bg-rimba-soft/45 border-emerald-200' : 'bg-slate-50 border-slate-200/80' }}">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full text-[11px] font-extrabold flex items-center justify-center shrink-0 {{ $step['done'] ? 'bg-rimba-primary text-white' : 'bg-slate-200 text-slate-500' }}">
                                    {{ $step['done'] ? '✓' : ($idx + 1) }}
                                </span>
                                <p class="text-xs font-extrabold {{ $step['done'] ? 'text-rimba-primary' : 'text-slate-500' }}">
                                    {{ $step['label'] }}
                                </p>
                            </div>
                            <p class="text-xs font-bold text-slate-800 mt-2.5">{{ $step['time'] }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">{{ $step['note'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <!-- GRID UTAMA: KIRI (8 COL) + KANAN (4 COL) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- ================= KOLOM KIRI (8) ================= -->
                <div class="lg:col-span-8 space-y-6">

                    <!-- 1. Rincian Item & Breakdown Keuangan -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-5">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Rincian Alat Disewa &amp; Pembagian Dana</h2>
                            <p class="text-[11px] text-slate-400">Daftar item dalam booking beserta pembagian pendapatan platform dan mitra</p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                        <th class="py-2.5 pr-4">Produk / Alat</th>
                                        <th class="py-2.5 px-3 text-center">Qty</th>
                                        <th class="py-2.5 px-3 text-center">Durasi</th>
                                        <th class="py-2.5 pl-3 text-right">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs">
                                    @forelse ($items as $item)
                                        <tr>
                                            <td class="py-3 pr-4">
                                                <div class="flex items-center gap-3">
                                                    @if ($item->foto_url)
                                                        <img src="{{ $item->foto_url }}" alt="{{ $item->nama_produk }}"
                                                             class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0 bg-slate-50">
                                                    @else
                                                        <div class="w-10 h-10 rounded-xl bg-rimba-soft text-rimba-primary font-extrabold text-xs flex items-center justify-center shrink-0">
                                                            {{ strtoupper(substr($item->nama_produk, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="font-extrabold text-slate-900">{{ $item->nama_produk }}</p>
                                                        <p class="text-[11px] text-slate-400 tabular-nums">
                                                            Tarif dasar: Rp {{ number_format($item->harga_satuan ?? 0, 0, ',', '.') }}/hari
                                                        </p>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="py-3 px-3 text-center font-bold text-slate-700 tabular-nums">{{ (int) $item->jumlah }}</td>
                                            <td class="py-3 px-3 text-center text-slate-600 tabular-nums">{{ (int) $item->hari }} hari</td>
                                            <td class="py-3 pl-3 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="py-6 text-center text-slate-400">Tidak ada rincian item tercatat.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Breakdown Keuangan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-xs">
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 space-y-2 tabular-nums">
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400 mb-1">Tagihan Penyewa</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Subtotal Sewa</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">
                                        Diskon
                                        @if ($voucherLabel)
                                            <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-bold">{{ $voucherLabel }}</span>
                                        @endif
                                    </span>
                                    <span class="font-bold text-emerald-700">- Rp {{ number_format($transaksi->total_diskon, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Biaya Layanan</span>
                                    <span class="font-bold text-slate-800">Rp {{ number_format($transaksi->layanan, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-extrabold text-slate-900">
                                    <span>Total Dibayar Penyewa</span>
                                    <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            <div class="p-4 rounded-2xl bg-rimba-soft/55 border border-emerald-200/80 space-y-2 tabular-nums">
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-rimba-primary mb-1">Distribusi Revenue</p>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Komisi Platform ({{ (float) $transaksi->komisi }}%)</span>
                                    <span class="font-bold text-rimba-primary">Rp {{ number_format($transaksi->total_komisi, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-600">Biaya Layanan Platform</span>
                                    <span class="font-bold text-rimba-primary">Rp {{ number_format($transaksi->layanan, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-700 font-bold">Total Pendapatan Platform</span>
                                    <span class="font-extrabold text-rimba-primary">Rp {{ number_format($platformShare, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between pt-2 border-t border-emerald-200 text-sm font-extrabold text-slate-900">
                                    <span>Hak Bersih Mitra</span>
                                    <span>Rp {{ number_format($transaksi->owner_pemasukan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- 2. Bukti Foto Serah-Terima -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Bukti Foto Serah-Terima Alat</h2>
                            <p class="text-[11px] text-slate-400">Dokumentasi kondisi alat saat pengambilan dan pengembalian untuk verifikasi sengketa</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Foto Pengambilan -->
                            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold text-slate-800">Foto Pengambilan</span>
                                    <span class="text-[10px] font-semibold text-slate-400">
                                        {{ $transaksi->waktu_pengambilan ? \Carbon\Carbon::parse($transaksi->waktu_pengambilan)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum diambil' }}
                                    </span>
                                </div>
                                @if ($fotoAmbilUrl)
                                    <button type="button" onclick="bukaLightbox('{{ $fotoAmbilUrl }}', 'Bukti Pengambilan — {{ $transaksi->kode_booking }}')"
                                            class="block w-full overflow-hidden rounded-xl border border-slate-200 bg-white group cursor-pointer">
                                        <img src="{{ $fotoAmbilUrl }}" alt="Bukti Pengambilan"
                                             class="w-full h-48 object-cover group-hover:scale-[1.02] transition">
                                    </button>
                                @else
                                    <div class="h-48 rounded-xl border border-dashed border-slate-300 flex items-center justify-center text-xs text-slate-400">
                                        Belum ada foto pengambilan
                                    </div>
                                @endif
                            </div>

                            <!-- Foto Pengembalian -->
                            <div class="p-4 rounded-2xl border border-slate-200/80 bg-slate-50/70 space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold text-slate-800">Foto Pengembalian</span>
                                    <span class="text-[10px] font-semibold text-slate-400">
                                        {{ $transaksi->waktu_pengembalian ? \Carbon\Carbon::parse($transaksi->waktu_pengembalian)->locale('id')->translatedFormat('d M Y, H:i') : 'Belum dikembalikan' }}
                                    </span>
                                </div>
                                @if ($fotoKembaliUrl)
                                    <button type="button" onclick="bukaLightbox('{{ $fotoKembaliUrl }}', 'Bukti Pengembalian — {{ $transaksi->kode_booking }}')"
                                            class="block w-full overflow-hidden rounded-xl border border-slate-200 bg-white group cursor-pointer">
                                        <img src="{{ $fotoKembaliUrl }}" alt="Bukti Pengembalian"
                                             class="w-full h-48 object-cover group-hover:scale-[1.02] transition">
                                    </button>
                                @else
                                    <div class="h-48 rounded-xl border border-dashed border-slate-300 flex items-center justify-center text-xs text-slate-400">
                                        Belum ada foto pengembalian
                                    </div>
                                @endif
                            </div>
                        </div>
                    </section>

                    <!-- 3. Riwayat Pembayaran Midtrans -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-4">
                        <div>
                            <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Log Pembayaran Midtrans</h2>
                            <p class="text-[11px] text-slate-400">Seluruh percobaan &amp; status settlement gateway pembayaran untuk booking ini</p>
                        </div>

                        @if ($payments->isEmpty())
                            <div class="py-8 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 text-xs text-slate-500">
                                Belum ada catatan payment Midtrans untuk transaksi ini.
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-400">
                                            <th class="py-2.5 pr-3">Midtrans Order ID</th>
                                            <th class="py-2.5 px-3">Metode</th>
                                            <th class="py-2.5 px-3">Status</th>
                                            <th class="py-2.5 px-3">Waktu Bayar</th>
                                            <th class="py-2.5 pl-3 text-right">Nominal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs">
                                        @foreach ($payments as $p)
                                            <tr>
                                                <td class="py-3 pr-3 font-extrabold text-slate-900 tabular-nums whitespace-nowrap">{{ $p->midtrans_order_id }}</td>
                                                <td class="py-3 px-3 uppercase font-semibold text-slate-600 whitespace-nowrap">{{ str_replace('_', ' ', $p->payment_type ?: '-') }}</td>
                                                <td class="py-3 px-3 whitespace-nowrap">
                                                    <span class="px-2 py-0.5 rounded-md border text-[10px] font-extrabold {{ $p->status_meta['badge'] }}">
                                                        {{ $p->status_meta['label'] }}
                                                    </span>
                                                </td>
                                                <td class="py-3 px-3 text-[11px] text-slate-500 whitespace-nowrap">{{ $p->paid_fmt ?: $p->created_fmt }}</td>
                                                <td class="py-3 pl-3 text-right font-extrabold text-slate-900 tabular-nums whitespace-nowrap">
                                                    Rp {{ number_format($p->gross_amount, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>

                    <!-- 4. Catatan Denda & Komplain -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Denda -->
                        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-sm space-y-3.5">
                            <h2 class="text-sm font-extrabold text-slate-900">Tagihan Denda ({{ $dendas->count() }})</h2>

                            @if ($dendas->isEmpty())
                                <p class="text-xs text-slate-400 py-4 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                                    Tidak ada tagihan denda pada transaksi ini.
                                </p>
                            @else
                                <div class="space-y-3">
                                    @foreach ($dendas as $d)
                                        @php
                                            $dBadge = match ($d->status) {
                                                'lunas'               => 'bg-rimba-soft text-rimba-primary border-emerald-200',
                                                'sengketa'            => 'bg-red-50 text-red-700 border-red-200',
                                                'menunggu_pembayaran' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default               => 'bg-slate-100 text-slate-600 border-slate-200',
                                            };
                                        @endphp
                                        <div class="p-3.5 rounded-2xl border border-slate-200/80 bg-slate-50/70 space-y-2 text-xs">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-extrabold text-slate-900 uppercase">{{ str_replace('_', ' ', $d->tipe) }}</span>
                                                <span class="px-2 py-0.5 rounded-full border text-[10px] font-extrabold {{ $dBadge }}">
                                                    {{ ucwords(str_replace('_', ' ', $d->status)) }}
                                                </span>
                                            </div>
                                            <p class="text-sm font-extrabold text-rimba-coral tabular-nums">
                                                Rp {{ number_format($d->harga, 0, ',', '.') }}
                                            </p>
                                            @if ($d->deskripsi)
                                                <p class="text-[11px] text-slate-600 leading-relaxed">{{ $d->deskripsi }}</p>
                                            @endif
                                            <div class="flex items-center justify-between pt-1 text-[10px] text-slate-400">
                                                <span>{{ $d->created_fmt }}</span>
                                                @if ($d->foto_url)
                                                    <button type="button" onclick="bukaLightbox('{{ $d->foto_url }}', 'Bukti Denda — {{ ucwords(str_replace('_', ' ', $d->tipe)) }}')"
                                                            class="font-extrabold text-rimba-primary hover:underline cursor-pointer">
                                                        Lihat Bukti ↗
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <!-- Komplain -->
                        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-sm space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <h2 class="text-sm font-extrabold text-slate-900">Riwayat Komplain ({{ $komplains->count() }})</h2>
                                @if ($komplains->isNotEmpty() && Route::has('data.komplain'))
                                    <a href="{{ route('data.komplain') }}" class="text-[11px] font-extrabold text-rimba-coral hover:underline no-print">
                                        Pusat Komplain ↗
                                    </a>
                                @endif
                            </div>

                            @if ($komplains->isEmpty())
                                <p class="text-xs text-slate-400 py-4 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200">
                                    Tidak ada komplain untuk transaksi ini.
                                </p>
                            @else
                                <div class="space-y-3">
                                    @foreach ($komplains as $k)
                                        <div class="p-3.5 rounded-2xl border {{ !empty($k->eskalasi_admin) ? 'border-orange-300 bg-orange-50/50' : 'border-slate-200/80 bg-slate-50/70' }} space-y-2 text-xs">
                                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                                <span class="font-extrabold text-slate-900">{{ $k->judul ?: ucfirst($k->kategori ?? 'Komplain') }}</span>
                                                <div class="flex items-center gap-1">
                                                    @if (!empty($k->eskalasi_admin))
                                                        <span class="px-2 py-0.5 rounded-full bg-orange-600 text-white text-[10px] font-extrabold">Eskalasi</span>
                                                    @endif
                                                    <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 text-[10px] font-extrabold text-slate-700">
                                                        {{ ucfirst($k->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <p class="text-[11px] text-slate-600 leading-relaxed">{{ $k->deskripsi }}</p>
                                            @if (!empty($k->tanggapan_owner))
                                                <p class="text-[11px] text-slate-700 bg-white p-2 rounded-xl border border-slate-200/80">
                                                    <strong>Mitra:</strong> {{ $k->tanggapan_owner }}
                                                </p>
                                            @endif
                                            @if (!empty($k->tanggapan))
                                                <p class="text-[11px] text-rimba-primary bg-rimba-soft/70 p-2 rounded-xl border border-emerald-200">
                                                    <strong>Admin:</strong> {{ $k->tanggapan }}
                                                </p>
                                            @endif
                                            <p class="text-[10px] text-slate-400">{{ $k->created_fmt }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </section>
                    </div>
                </div>

                <!-- ================= KOLOM KANAN (4): MITRA & PENYEWA ================= -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Kartu Info Mitra Rental -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm font-extrabold text-slate-900">Mitra Rental</h2>
                            @if (Route::has('detail.data.rental'))
                                <a href="{{ route('detail.data.rental', $transaksi->rental_id) }}"
                                   class="text-[11px] font-extrabold text-rimba-primary hover:underline no-print">
                                    Profil Toko ↗
                                </a>
                            @endif
                        </div>

                        <div class="space-y-2 text-xs">
                            <p class="text-sm font-extrabold text-rimba-primary">{{ $transaksi->nama_usaha }}</p>
                            <p class="text-[11px] text-slate-400">{{ $transaksi->kode_rental ?: ('RNTL-' . $transaksi->rental_id) }}</p>
                            @if ($transaksi->rental_alamat)
                                <p class="text-[11px] text-slate-600 leading-relaxed">{{ $transaksi->rental_alamat }}</p>
                            @endif
                            @if ($transaksi->rental_email)
                                <p class="text-[11px] text-slate-500">Email: {{ $transaksi->rental_email }}</p>
                            @endif
                            @if ($transaksi->rental_wa)
                                <p class="text-[11px] text-slate-500 tabular-nums">WA: {{ $transaksi->rental_wa }}</p>
                            @endif
                        </div>

                        @if ($waRentalUrl)
                            <a href="{{ $waRentalUrl }}" target="_blank" rel="noopener"
                               class="w-full inline-flex items-center justify-center gap-2 h-10 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-xs font-extrabold transition no-print">
                                Hubungi Mitra via WhatsApp ↗
                            </a>
                        @endif
                    </section>

                    <!-- Kartu Info Penyewa & Identitas -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm font-extrabold text-slate-900">Data Penyewa</h2>
                            @if (Route::has('super.detail.customer'))
                                <a href="{{ route('super.detail.customer', $transaksi->customer_pk) }}"
                                   class="text-[11px] font-extrabold text-rimba-primary hover:underline no-print">
                                    Profil User ↗
                                </a>
                            @endif
                        </div>

                        <div class="space-y-2 text-xs">
                            <p class="text-sm font-extrabold text-slate-900">{{ $transaksi->customer_nama }}</p>
                            @if ($transaksi->customer_tel)
                                <p class="text-[11px] text-slate-600 tabular-nums">Telp: {{ $transaksi->customer_tel }}</p>
                            @endif
                            @if ($transaksi->customer_email)
                                <p class="text-[11px] text-slate-500">Email: {{ $transaksi->customer_email }}</p>
                            @endif
                            @if ($transaksi->customer_alamat)
                                <p class="text-[11px] text-slate-600 leading-relaxed">{{ $transaksi->customer_alamat }}</p>
                            @endif

                            @if ($transaksi->customer_identitas || $transaksi->customer_nomor_identitas)
                                <div class="pt-2.5 mt-2 border-t border-slate-100">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Identitas Terdaftar</p>
                                    <p class="text-xs font-bold text-slate-800 mt-0.5 tabular-nums">
                                        {{ strtoupper($transaksi->customer_identitas ?: 'ID') }} — {{ $transaksi->customer_nomor_identitas ?: '-' }}
                                    </p>
                                </div>
                            @endif

                            @if ($transaksi->nama_kontak_darurat)
                                <div class="pt-2.5 mt-2 border-t border-slate-100">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kontak Darurat</p>
                                    <p class="text-xs font-bold text-slate-800 mt-0.5">
                                        {{ $transaksi->nama_kontak_darurat }}
                                        @if ($transaksi->hub_kontak_darurat)
                                            <span class="font-medium text-slate-500">({{ $transaksi->hub_kontak_darurat }})</span>
                                        @endif
                                    </p>
                                    @if ($transaksi->no_tel_kontak_darurat)
                                        <p class="text-[11px] text-slate-500 tabular-nums">{{ $transaksi->no_tel_kontak_darurat }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>

                        @if ($fotoKtpUrl || $fotoDiriUrl)
                            <div class="grid grid-cols-2 gap-2.5 pt-2 border-t border-slate-100">
                                @if ($fotoKtpUrl)
                                    <button type="button" onclick="bukaLightbox('{{ $fotoKtpUrl }}', 'Foto Identitas — {{ $transaksi->customer_nama }}')"
                                            class="p-2 rounded-xl border border-slate-200 bg-slate-50 hover:border-rimba-primary text-center transition cursor-pointer">
                                        <img src="{{ $fotoKtpUrl }}" alt="Identitas" class="w-full h-20 object-cover rounded-lg">
                                        <span class="block text-[10px] font-bold text-slate-600 mt-1.5">Foto Identitas</span>
                                    </button>
                                @endif
                                @if ($fotoDiriUrl)
                                    <button type="button" onclick="bukaLightbox('{{ $fotoDiriUrl }}', 'Foto Diri — {{ $transaksi->customer_nama }}')"
                                            class="p-2 rounded-xl border border-slate-200 bg-slate-50 hover:border-rimba-primary text-center transition cursor-pointer">
                                        <img src="{{ $fotoDiriUrl }}" alt="Foto Diri" class="w-full h-20 object-cover rounded-lg">
                                        <span class="block text-[10px] font-bold text-slate-600 mt-1.5">Foto Diri</span>
                                    </button>
                                @endif
                            </div>
                        @endif

                        @if ($waCustomerUrl)
                            <a href="{{ $waCustomerUrl }}" target="_blank" rel="noopener"
                               class="w-full inline-flex items-center justify-center gap-2 h-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-extrabold transition no-print">
                                Hubungi Penyewa via WhatsApp ↗
                            </a>
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>

    <!-- ================= LIGHTBOX PREVIEW FOTO ================= -->
    <div id="photoLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4 no-print">
        <div class="max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl">
            <div class="px-5 py-3.5 bg-rimba-primary text-white flex items-center justify-between gap-3">
                <p id="lightboxCaption" class="text-xs sm:text-sm font-extrabold truncate"></p>
                <button type="button" onclick="tutupLightbox()"
                        class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold text-sm cursor-pointer shrink-0">✕</button>
            </div>
            <div class="p-4 bg-slate-950/5 flex items-center justify-center max-h-[78vh]">
                <img id="lightboxImg" src="" alt="Preview" class="max-h-[72vh] w-auto object-contain rounded-xl">
            </div>
        </div>
    </div>

    <script>
        function bukaLightbox(url, caption) {
            const modal = document.getElementById('photoLightbox');
            document.getElementById('lightboxImg').src = url;
            document.getElementById('lightboxCaption').textContent = caption || 'Preview Foto';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupLightbox() {
            const modal = document.getElementById('photoLightbox');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('photoLightbox')?.addEventListener('click', (e) => {
            if (e.target.id === 'photoLightbox') tutupLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') tutupLightbox();
        });
    </script>
</body>
</html>
