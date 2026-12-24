@extends('layouts.owner')

@section('title', 'Paket & Langganan')
@section('header-title', 'Paket & Langganan Mitra')

@php
    $komisiDefault = (float) \App\Models\PengaturanSistem::getValue('komisi_default', 5);
    $paymentMode   = \App\Models\PengaturanSistem::getValue('payment_mode', 'sandbox');

    $formatKomisi = function ($val) {
        return rtrim(rtrim(number_format((float) $val, 2, ',', '.'), '0'), ',') . '%';
    };

    $sisaHari     = 0;
    $persenDurasi = 0;
    if ($langgananAktif && $langgananAktif->berakhir) {
        $sisaHari = max(0, (int) ceil(now()->floatDiffInDays($langgananAktif->berakhir, false)));
        $totalHari = ($langgananAktif->mulai && $langgananAktif->berakhir)
            ? max(1, (int) $langgananAktif->mulai->diffInDays($langgananAktif->berakhir))
            : 30;
        $persenDurasi = min(100, max(0, (int) round(($sisaHari / $totalHari) * 100)));
    }

    // Cari tagihan pending terakhir jika ada
    $tagihanPending = $riwayat->first(function ($item) {
        return $item->status === 'menunggu_pembayaran'
            && $item->latestPayment
            && $item->latestPayment->transaction_status === 'pending'
            && $item->latestPayment->snap_token
            && (!$item->latestPayment->expired_at || $item->latestPayment->expired_at->isFuture());
    });
@endphp

@section('content')

    <!-- ================= TOAST NOTIFIKASI DINAMIS ================= -->
    <div id="langgananToast" class="hidden rounded-2xl border px-4 py-3.5 text-xs font-semibold flex items-center justify-between gap-3 shadow-sm transition">
        <div class="flex items-center gap-2.5">
            <span id="langgananToastDot" class="w-2.5 h-2.5 rounded-full shrink-0"></span>
            <p id="langgananToastMsg"></p>
        </div>
        <button type="button" onclick="tutupToast()" class="text-current opacity-60 hover:opacity-100 font-bold cursor-pointer">✕</button>
    </div>

    <!-- Peringatan jika Client Key Midtrans belum diisi di .env -->
    @if (empty($clientKey))
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3.5 text-xs text-amber-800 flex items-start gap-3">
            <svg class="w-5 h-5 shrink-0 text-amber-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
            </svg>
            <div>
                <p class="font-bold">Konfigurasi Midtrans Client Key belum terpasang.</p>
                <p class="mt-0.5 text-amber-700">Pastikan <code>MIDTRANS_CLIENT_KEY</code> dan <code>MIDTRANS_SERVER_KEY</code> sudah diisi di file <code>.env</code> serta didaftarkan di <code>config/services.php</code>.</p>
            </div>
        </div>
    @endif

    <!-- ================= BANNER TAGIHAN PENDING (JIKA ADA) ================= -->
    @if ($tagihanPending)
        <div class="rounded-2xl border border-amber-200 bg-amber-50/90 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-sm font-extrabold text-amber-950">Menunggu Pembayaran — Paket {{ $tagihanPending->paket->name ?? '-' }}</p>
                        <span class="px-2 py-0.5 rounded-full bg-amber-200/80 text-amber-900 text-[10px] font-extrabold">
                            {{ $tagihanPending->latestPayment->midtrans_order_id }}
                        </span>
                    </div>
                    <p class="text-xs text-amber-800 mt-1">
                        Total tagihan <strong class="font-extrabold">Rp {{ number_format($tagihanPending->latestPayment->gross_amount, 0, ',', '.') }}</strong>
                        @if ($tagihanPending->latestPayment->expired_at)
                            • Batas bayar sampai <strong>{{ $tagihanPending->latestPayment->expired_at->format('d M Y, H:i') }} WIB</strong>
                        @endif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="button"
                        onclick="lanjutkanBayar('{{ $tagihanPending->latestPayment->snap_token }}', {{ $tagihanPending->latestPayment->id }}, this)"
                        class="px-4 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    Bayar Sekarang
                </button>
                <button type="button"
                        onclick="cekStatusPembayaran({{ $tagihanPending->latestPayment->id }}, this)"
                        class="px-3.5 py-2.5 rounded-xl bg-white border border-amber-300 hover:bg-amber-100 text-amber-900 text-xs font-bold transition cursor-pointer">
                    Cek Status
                </button>
            </div>
        </div>
    @endif

    <!-- ================= KARTU STATUS LANGGANAN AKTIF ================= -->
    <section class="relative overflow-hidden rounded-3xl bg-rimba-primary text-white p-6 sm:p-8 shadow-sm">
        <!-- Dekorasi halus -->
        <div class="pointer-events-none absolute -right-12 -top-12 w-56 h-56 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute right-24 -bottom-16 w-40 h-40 rounded-full bg-rimba-coral/15"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-2.5 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold {{ $langgananAktif ? 'bg-emerald-400/20 text-emerald-100 border border-emerald-300/30' : 'bg-white/10 text-emerald-100/80 border border-white/15' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $langgananAktif ? 'bg-emerald-400' : 'bg-amber-400' }}"></span>
                        {{ $langgananAktif ? 'Langganan Aktif' : 'Belum Berlangganan (Mode Reguler)' }}
                    </span>

                    @if ($langgananAktif && ($langgananAktif->paket->lencana ?? 'tidak') === 'aktif')
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            Lencana Mitra Aktif
                        </span>
                    @endif

                    @if ($paymentMode === 'sandbox')
                        <span class="px-2.5 py-1 rounded-full bg-amber-400/20 text-amber-200 border border-amber-300/30 text-[10px] font-bold">
                            Mode Sandbox
                        </span>
                    @endif
                </div>

                @if ($langgananAktif && $langgananAktif->paket)
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Paket {{ $langgananAktif->paket->name }}
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/80">
                        Aktif sejak <strong>{{ optional($langgananAktif->mulai)->format('d M Y') ?? '-' }}</strong>
                        hingga <strong>{{ optional($langgananAktif->berakhir)->format('d M Y, H:i') ?? '-' }} WIB</strong>.
                        Perpanjang paket yang sama sebelum habis untuk langsung menambah +30 hari masa aktif.
                    </p>
                @else
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Tingkatkan Performa Rental Anda
                    </h2>
                    <p class="text-xs sm:text-sm text-emerald-100/80">
                        Saat ini toko Anda memakai tarif komisi standar platform (<strong>{{ $formatKomisi($komisiDefault) }}</strong> per transaksi).
                        Pilih paket langganan di bawah untuk menurunkan potongan komisi, menambah kuota alat, dan mendapatkan slot iklan.
                    </p>
                @endif
            </div>

            <!-- Ringkasan Benefit Paket Aktif -->
            <div class="grid grid-cols-3 gap-3 sm:min-w-[330px]">
                <div class="rounded-2xl bg-white/10 border border-white/10 p-3.5 text-center">
                    <p class="text-[10px] font-semibold text-emerald-200/75 uppercase tracking-wider">Komisi</p>
                    <p class="text-lg sm:text-xl font-extrabold mt-1">
                        {{ $langgananAktif && $langgananAktif->paket ? $formatKomisi($langgananAktif->paket->komisi) : $formatKomisi($komisiDefault) }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/10 p-3.5 text-center">
                    <p class="text-[10px] font-semibold text-emerald-200/75 uppercase tracking-wider">Max Alat</p>
                    <p class="text-lg sm:text-xl font-extrabold mt-1">
                        {{ $langgananAktif && $langgananAktif->paket ? $langgananAktif->paket->max_produk : '-' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 border border-white/10 p-3.5 text-center">
                    <p class="text-[10px] font-semibold text-emerald-200/75 uppercase tracking-wider">Slot Iklan</p>
                    <p class="text-lg sm:text-xl font-extrabold mt-1">
                        {{ $langgananAktif && $langgananAktif->paket ? $langgananAktif->paket->slot_iklan : '0' }}
                    </p>
                </div>
            </div>
        </div>

        @if ($langgananAktif && $langgananAktif->berakhir)
            <div class="relative z-10 mt-6 pt-5 border-t border-white/10">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="text-emerald-100/80 font-medium">Sisa Masa Aktif Langganan</span>
                    <span class="font-extrabold {{ $sisaHari <= 5 ? 'text-amber-300' : 'text-white' }}">
                        {{ $sisaHari }} hari tersisa
                    </span>
                </div>
                <div class="w-full h-2 rounded-full bg-white/15 overflow-hidden">
                    <div class="h-full rounded-full transition-all duration-500 {{ $sisaHari <= 5 ? 'bg-amber-400' : 'bg-rimba-coral' }}"
                         style="width: {{ $persenDurasi }}%"></div>
                </div>
            </div>
        @endif
    </section>

    <!-- ================= PILIHAN PAKET LANGGANAN ================= -->
    <section class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900 tracking-tight">Pilihan Paket Langganan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Masa aktif berlaku 30 hari sejak pembayaran terverifikasi otomatis oleh Midtrans.</p>
            </div>
            <span class="text-[11px] font-semibold text-slate-400">
                {{ $pakets->count() }} paket tersedia
            </span>
        </div>

        @if ($pakets->isEmpty())
            <div class="rounded-3xl bg-white border border-slate-200/80 p-10 text-center">
                <p class="text-sm font-bold text-slate-700">Belum ada paket langganan yang tersedia.</p>
                <p class="text-xs text-slate-400 mt-1">Hubungi Super Admin untuk menambahkan katalog paket langganan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($pakets as $paket)
                    @php
                        $harga       = (float) $paket->harga_bulanan;
                        $isAktifIni  = $langgananAktif && (int) $langgananAktif->paket_langganan_id === (int) $paket->id;
                        $hargaAktif  = $langgananAktif && $langgananAktif->paket ? (float) $langgananAktif->paket->harga_bulanan : null;
                        $isFeatured  = !$isAktifIni && $paket->lencana === 'aktif';
                        $daftarFitur = is_array($paket->fitur)
                            ? $paket->fitur
                            : (json_decode($paket->fitur ?? '[]', true) ?: []);

                        if ($isAktifIni) {
                            $labelTombol = 'Perpanjang (+30 Hari)';
                        } elseif ($harga <= 0) {
                            $labelTombol = 'Aktifkan Paket Gratis';
                        } elseif ($hargaAktif !== null && $harga > $hargaAktif) {
                            $labelTombol = 'Upgrade ke Paket Ini';
                        } elseif ($hargaAktif !== null && $harga < $hargaAktif) {
                            $labelTombol = 'Pindah ke Paket Ini';
                        } else {
                            $labelTombol = 'Pilih & Bayar Paket';
                        }
                    @endphp

                    <div class="relative flex flex-col justify-between rounded-3xl bg-white p-6 transition hover:-translate-y-0.5 hover:shadow-md
                                {{ $isAktifIni
                                    ? 'border-2 border-rimba-primary ring-4 ring-rimba-primary/10'
                                    : ($isFeatured ? 'border-2 border-rimba-coral/70 shadow-sm' : 'border border-slate-200/80') }}">

                        <!-- Badge Atas -->
                        <div class="flex items-center justify-between gap-2 mb-4">
                            @if ($isAktifIni)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold uppercase tracking-wider">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Paket Aktif Anda
                                </span>
                            @elseif ($paket->lencana === 'aktif')
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-orange-50 text-rimba-coral text-[10px] font-extrabold uppercase tracking-wider">
                                    ★ Rekomendasi • Lencana Aktif
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold uppercase tracking-wider">
                                    Paket Mitra
                                </span>
                            @endif

                            <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold">
                                Komisi {{ $formatKomisi($paket->komisi) }}
                            </span>
                        </div>

                        <!-- Nama & Harga -->
                        <div>
                            <h4 class="text-xl font-extrabold text-slate-900">{{ $paket->name }}</h4>

                            <div class="mt-3 flex items-baseline gap-1.5">
                                @if ($harga <= 0)
                                    <span class="text-3xl font-extrabold text-rimba-primary">Gratis</span>
                                    <span class="text-xs font-medium text-slate-400">/ 30 hari</span>
                                @else
                                    <span class="text-xs font-bold text-slate-400">Rp</span>
                                    <span class="text-3xl font-extrabold text-rimba-primary tracking-tight">
                                        {{ number_format($harga, 0, ',', '.') }}
                                    </span>
                                    <span class="text-xs font-medium text-slate-400">/ bulan</span>
                                @endif
                            </div>

                            <!-- Kuota Utama dari Database -->
                            <div class="mt-5 grid grid-cols-3 gap-2 rounded-2xl bg-rimba-cream/70 border border-slate-200/60 p-3 text-center">
                                <div>
                                    <p class="text-[10px] font-semibold text-slate-500">Max Produk</p>
                                    <p class="text-xs font-extrabold text-slate-900 mt-0.5 truncate">{{ $paket->max_produk }}</p>
                                </div>
                                <div class="border-x border-slate-200/80">
                                    <p class="text-[10px] font-semibold text-slate-500">Slot Iklan</p>
                                    <p class="text-xs font-extrabold text-slate-900 mt-0.5 truncate">{{ $paket->slot_iklan }}</p>
                                </div>
                                <div>
                                    <p class="text-[10px] font-semibold text-slate-500">Lencana</p>
                                    <p class="text-xs font-extrabold mt-0.5 {{ $paket->lencana === 'aktif' ? 'text-emerald-700' : 'text-slate-400' }}">
                                        {{ $paket->lencana === 'aktif' ? 'Aktif' : 'Tidak' }}
                                    </p>
                                </div>
                            </div>

                            <!-- Daftar Fitur (Kolom JSON `fitur`) -->
                            <div class="mt-5 space-y-2.5">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Fasilitas Paket</p>
                                @if (!empty($daftarFitur))
                                    <ul class="space-y-2 text-xs text-slate-600">
                                        @foreach ($daftarFitur as $fitur)
                                            <li class="flex items-start gap-2">
                                                <svg class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                </svg>
                                                <span>{{ is_array($fitur) ? implode(' — ', $fitur) : $fitur }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-xs text-slate-400 italic">Termasuk fasilitas standar mitra RimbaRent.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Tombol Aksi Checkout -->
                        <div class="mt-6 pt-5 border-t border-slate-100">
                            <button type="button"
                                    onclick="pilihPaket({{ $paket->id }}, @js($paket->name), this)"
                                    class="w-full h-11 px-4 rounded-xl text-xs font-extrabold transition flex items-center justify-center gap-2 cursor-pointer
                                           {{ $isAktifIni
                                               ? 'bg-rimba-soft hover:bg-emerald-100 text-rimba-primary'
                                               : ($isFeatured
                                                   ? 'bg-rimba-coral hover:bg-rimba-coralHover text-white shadow-sm'
                                                   : 'bg-rimba-primary hover:bg-rimba-dark text-white shadow-sm') }}">
                                <span>{{ $labelTombol }}</span>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- ================= TABEL RIWAYAT LANGGANAN & PEMBAYARAN ================= -->
    <section class="rounded-3xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Riwayat Langganan & Tagihan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Menampilkan 10 riwayat transaksi paket terakhir milik toko Anda.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-100 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-3.5">Paket & Order ID</th>
                        <th class="px-6 py-3.5">Nominal</th>
                        <th class="px-6 py-3.5">Metode</th>
                        <th class="px-6 py-3.5">Masa Aktif</th>
                        <th class="px-6 py-3.5">Status Langganan</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse ($riwayat as $item)
                        @php
                            $pay = $item->latestPayment;

                            $statusBadge = match ($item->status) {
                                'aktif'               => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Aktif'],
                                'menunggu_pembayaran' => ['bg-amber-50 text-amber-800 border-amber-200', 'Menunggu Bayar'],
                                'expired'             => ['bg-rose-50 text-rose-700 border-rose-200', 'Kedaluwarsa'],
                                default               => ['bg-slate-100 text-slate-600 border-slate-200', 'Non-Aktif'],
                            };

                            $bisaLanjutBayar = $item->status === 'menunggu_pembayaran'
                                && $pay
                                && $pay->transaction_status === 'pending'
                                && $pay->snap_token
                                && (!$pay->expired_at || $pay->expired_at->isFuture());
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4">
                                <p class="font-extrabold text-slate-900">{{ $item->paket->name ?? 'Paket Dihapus' }}</p>
                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">
                                    {{ $pay->midtrans_order_id ?? 'Aktivasi Gratis' }}
                                </p>
                            </td>

                            <td class="px-6 py-4 font-extrabold text-slate-800 whitespace-nowrap">
                                @if ($pay)
                                    Rp {{ number_format($pay->gross_amount, 0, ',', '.') }}
                                @else
                                    Rp {{ number_format((float) ($item->paket->harga_bulanan ?? 0), 0, ',', '.') }}
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                @if ($pay && $pay->payment_type)
                                    <span class="uppercase font-bold text-[11px] px-2 py-0.5 rounded-2xl bg-slate-100 text-slate-700">
                                        {{ str_replace('_', ' ', $pay->payment_type) }}
                                    </span>
                                @elseif ($pay)
                                    <span class="text-slate-400">Midtrans Snap</span>
                                @else
                                    <span class="text-slate-400">Gratis</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                @if ($item->mulai && $item->berakhir)
                                    <span>{{ $item->mulai->format('d M Y') }}</span>
                                    <span class="text-slate-400 mx-1">→</span>
                                    <span class="font-semibold text-slate-800">{{ $item->berakhir->format('d M Y') }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum aktif</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-bold {{ $statusBadge[0] }}">
                                    {{ $statusBadge[1] }}
                                </span>
                                @if ($pay && $pay->paid_at)
                                    <p class="text-[10px] text-slate-400 mt-1">Dibayar {{ $pay->paid_at->format('d M Y, H:i') }}</p>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                @if ($bisaLanjutBayar)
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button"
                                                onclick="lanjutkanBayar('{{ $pay->snap_token }}', {{ $pay->id }}, this)"
                                                class="px-3 py-1.5 rounded-2xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-bold transition cursor-pointer">
                                            Bayar
                                        </button>
                                        <button type="button"
                                                onclick="cekStatusPembayaran({{ $pay->id }}, this)"
                                                class="px-2.5 py-1.5 rounded-2xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-[11px] font-bold transition cursor-pointer">
                                            Cek Status
                                        </button>
                                    </div>
                                @elseif ($pay && $pay->transaction_status === 'pending')
                                    <button type="button"
                                            onclick="cekStatusPembayaran({{ $pay->id }}, this)"
                                            class="px-2.5 py-1.5 rounded-2xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-[11px] font-bold transition cursor-pointer">
                                        Sinkronkan
                                    </button>
                                @else
                                    <span class="text-[11px] text-slate-400">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                Belum ada riwayat langganan untuk toko ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection

@push('scripts')
    <!-- Midtrans Snap JS (otomatis Sandbox / Production sesuai PengaturanSistem) -->
    @if (!empty($clientKey))
        <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    @endif

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
        const checkoutUrlTemplate = @json(route('owner.langganan.checkout', ['paket' => '__ID__']));
        const syncUrlTemplate     = @json(route('owner.langganan.sync', ['payment' => '__ID__']));

        function tampilkanToast(pesan, tipe = 'info') {
            const box = document.getElementById('langgananToast');
            const dot = document.getElementById('langgananToastDot');
            const msg = document.getElementById('langgananToastMsg');

            box.className = 'rounded-2xl border px-4 py-3.5 text-xs font-semibold flex items-center justify-between gap-3 shadow-sm transition';
            dot.className = 'w-2.5 h-2.5 rounded-full shrink-0';

            if (tipe === 'success') {
                box.classList.add('bg-emerald-50', 'border-emerald-200', 'text-emerald-800');
                dot.classList.add('bg-emerald-500');
            } else if (tipe === 'error') {
                box.classList.add('bg-rose-50', 'border-rose-200', 'text-rose-800');
                dot.classList.add('bg-rose-500');
            } else {
                box.classList.add('bg-amber-50', 'border-amber-200', 'text-amber-900');
                dot.classList.add('bg-amber-500');
            }

            msg.textContent = pesan;
            box.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function tutupToast() {
            document.getElementById('langgananToast').classList.add('hidden');
        }

        function setLoadingButton(btn, loading, teksAsli = '') {
            if (!btn) return;
            if (loading) {
                btn.dataset.originalHtml = btn.innerHTML;
                btn.disabled = true;
                btn.classList.add('opacity-70', 'cursor-not-allowed');
                btn.innerHTML = `
                    <svg class="w-4 h-4 animate-spin inline-block" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                    </svg>
                    <span>Memproses...</span>
                `;
            } else {
                btn.disabled = false;
                btn.classList.remove('opacity-70', 'cursor-not-allowed');
                btn.innerHTML = btn.dataset.originalHtml || teksAsli;
            }
        }

        async function pilihPaket(paketId, namaPaket, btn) {
            setLoadingButton(btn, true);

            try {
                const url = checkoutUrlTemplate.replace('__ID__', paketId);
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                const data = await res.json();

                if (!res.ok) {
                    throw new Error(data.message || 'Gagal membuat transaksi pembayaran.');
                }

                // Jika paket gratis (harga Rp 0)
                if (data.free) {
                    tampilkanToast(data.message || `Paket ${namaPaket} berhasil diaktifkan!`, 'success');
                    setTimeout(() => window.location.reload(), 1000);
                    return;
                }

                if (!data.snap_token) {
                    throw new Error('Snap Token tidak ditemukan dari server.');
                }

                bukaPopupMidtrans(data.snap_token, data.payment_id, btn);
            } catch (err) {
                tampilkanToast(err.message || 'Terjadi kesalahan saat memproses checkout.', 'error');
                setLoadingButton(btn, false);
            }
        }

        function lanjutkanBayar(snapToken, paymentId, btn) {
            setLoadingButton(btn, true);
            bukaPopupMidtrans(snapToken, paymentId, btn);
        }

        function bukaPopupMidtrans(snapToken, paymentId, btn) {
            if (typeof window.snap === 'undefined') {
                tampilkanToast('Script Midtrans Snap belum termuat. Periksa MIDTRANS_CLIENT_KEY di .env atau koneksi internet.', 'error');
                setLoadingButton(btn, false);
                return;
            }

            window.snap.pay(snapToken, {
                onSuccess: async function () {
                    tampilkanToast('Pembayaran berhasil! Sedang mengaktifkan paket langganan Anda...', 'success');
                    await cekStatusPembayaran(paymentId, null, true);
                },
                onPending: async function () {
                    tampilkanToast('Tagihan dibuat. Silakan selesaikan pembayaran sesuai instruksi yang dipilih.', 'info');
                    await cekStatusPembayaran(paymentId, null, true);
                },
                onError: function () {
                    tampilkanToast('Pembayaran gagal atau ditolak. Silakan coba metode pembayaran lain.', 'error');
                    setLoadingButton(btn, false);
                },
                onClose: function () {
                    tampilkanToast('Jendela pembayaran ditutup. Anda masih bisa melanjutkan pembayaran dari tabel riwayat di bawah.', 'info');
                    setLoadingButton(btn, false);
                    setTimeout(() => window.location.reload(), 900);
                }
            });
        }

        async function cekStatusPembayaran(paymentId, btn = null, autoReload = false) {
            if (btn) setLoadingButton(btn, true);

            try {
                const url = syncUrlTemplate.replace('__ID__', paymentId);
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                });

                const data = await res.json();

                if (!res.ok || !data.ok) {
                    throw new Error(data.message || 'Status belum berubah di Midtrans.');
                }

                if (data.paid) {
                    tampilkanToast('Pembayaran terverifikasi lunas! Paket langganan Anda sudah aktif.', 'success');
                    setTimeout(() => window.location.reload(), 900);
                } else {
                    tampilkanToast(`Status pembayaran saat ini: ${data.status}.`, 'info');
                    if (autoReload) {
                        setTimeout(() => window.location.reload(), 1100);
                    } else {
                        setLoadingButton(btn, false);
                    }
                }
            } catch (err) {
                tampilkanToast(err.message || 'Gagal memeriksa status ke Midtrans.', 'error');
                if (autoReload) {
                    setTimeout(() => window.location.reload(), 1200);
                } else {
                    setLoadingButton(btn, false);
                }
            }
        }
    </script>
@endpush
