@extends('layouts.owner')

@section('title', 'Detail ' . $transaksi->kode_booking)
@section('header-title', 'Detail Transaksi ' . $transaksi->kode_booking)

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('owner.transaksi') }}"
           class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-rimba-primary">
            ← Kembali ke Daftar Transaksi
        </a>

        <div class="flex items-center gap-2">
            @if ($transaksi->status === 'menunggu_konfirmasi')
                <form action="{{ route('owner.transaksi.konfirmasi', $transaksi->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                        ✓ Konfirmasi &amp; Siapkan Alat
                    </button>
                </form>
            @elseif (in_array($transaksi->status, ['siap_diambil', 'sedang_disewa', 'terlambat'], true))
                <a href="{{ route('owner.serah-terima', ['kode' => $transaksi->kode_booking]) }}"
                   class="px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition">
                    {{ $transaksi->status === 'siap_diambil' ? 'Buka Serah Terima (Ambil) →' : 'Buka Serah Terima (Kembali) →' }}
                </a>
            @endif
        </div>
    </div>

    @if (session('sukses'))
        <div class="px-4 py-3.5 rounded-2xl bg-rimba-soft border border-emerald-200 text-xs sm:text-sm font-bold text-rimba-primary">
            ✓ {{ session('sukses') }}
        </div>
    @endif
    @if (session('error'))
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs sm:text-sm font-bold text-red-700">
            ⚠ {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- KOLOM KIRI -->
        <div class="lg:col-span-7 space-y-5">
            <!-- Header Status & Jadwal -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kode Booking</p>
                        <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $transaksi->kode_booking }}</h2>
                        @if ($transaksi->qr_pengambilan)
                            <p class="text-[11px] text-slate-500 mt-0.5">Kode QR: <strong class="text-slate-700">{{ $transaksi->qr_pengambilan }}</strong></p>
                        @endif
                    </div>
                    <span class="px-3 py-1.5 rounded-full border text-xs font-extrabold {{ $statusMeta['badge'] }}">
                        {{ $statusMeta['label'] }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[10px] font-bold uppercase text-slate-400">Jadwal Ambil</p>
                        <p class="font-extrabold text-slate-900 mt-1">{{ \Carbon\Carbon::parse($transaksi->mulai)->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        @if ($transaksi->waktu_pengambilan)
                            <p class="text-[11px] text-emerald-700 font-semibold mt-1">Diambil: {{ \Carbon\Carbon::parse($transaksi->waktu_pengambilan)->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        @endif
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[10px] font-bold uppercase text-slate-400">Batas Kembali ({{ $transaksi->total_hari }} Hari)</p>
                        <p class="font-extrabold text-slate-900 mt-1">{{ \Carbon\Carbon::parse($transaksi->berakhir)->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        @if ($transaksi->waktu_pengembalian)
                            <p class="text-[11px] text-emerald-700 font-semibold mt-1">Dikembalikan: {{ \Carbon\Carbon::parse($transaksi->waktu_pengembalian)->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                        @endif
                    </div>
                </div>
            </section>

            <!-- Daftar Alat -->
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
                <h3 class="text-sm font-extrabold text-slate-900">Alat yang Disewa ({{ $items->count() }})</h3>
                <div class="divide-y divide-slate-100">
                    @foreach ($items as $it)
                        <div class="py-3 first:pt-0 flex items-center justify-between gap-3 text-xs">
                            <div>
                                <p class="font-extrabold text-slate-900">{{ $it->nama_produk }}</p>
                                <p class="text-slate-500 mt-0.5">{{ $it->jumlah }} unit × {{ (int) $it->hari }} hari</p>
                            </div>
                            <p class="font-extrabold text-slate-900">Rp {{ number_format($it->total_harga, 0, ',', '.') }}</p>
                        </div>
                    @endforeach
                </div>

                <!-- Rincian Keuangan -->
                <div class="pt-4 border-t border-slate-200 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal Sewa</span>
                        <span class="font-bold text-slate-900">Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</span>
                    </div>
                    @if ((float) $transaksi->total_diskon > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Diskon Voucher</span>
                            <span class="font-bold">- Rp {{ number_format((float) $transaksi->total_diskon, 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-slate-600">
                        <span>Komisi Platform ({{ $transaksi->komisi }}%)</span>
                        <span class="font-bold text-red-600">- Rp {{ number_format((float) $transaksi->total_komisi, 0, ',', '.') }}</span>
                    </div>
                    <div class="pt-2.5 border-t border-slate-200 flex items-baseline justify-between">
                        <span class="text-sm font-extrabold text-slate-900">Pemasukan Bersih Owner</span>
                        <span class="text-xl font-extrabold text-rimba-primary">
                            Rp {{ number_format((float) $transaksi->owner_pemasukan, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </section>

            <!-- Bukti Foto Serah Terima -->
            @if ($fotoAmbil || $fotoKembali)
                <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
                    <h3 class="text-sm font-extrabold text-slate-900">Dokumentasi Serah Terima</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($fotoAmbil)
                            <div>
                                <p class="text-[11px] font-bold text-slate-500 mb-1.5">Foto Pengambilan</p>
                                <a href="{{ $fotoAmbil }}" target="_blank">
                                    <img src="{{ $fotoAmbil }}" alt="Foto Pengambilan" class="w-full h-44 object-cover rounded-2xl border border-slate-200">
                                </a>
                            </div>
                        @endif
                        @if ($fotoKembali)
                            <div>
                                <p class="text-[11px] font-bold text-slate-500 mb-1.5">Foto Pengembalian</p>
                                <a href="{{ $fotoKembali }}" target="_blank">
                                    <img src="{{ $fotoKembali }}" alt="Foto Pengembalian" class="w-full h-44 object-cover rounded-2xl border border-slate-200">
                                </a>
                            </div>
                        @endif
                    </div>
                </section>
            @endif
        </div>

        <!-- KOLOM KANAN: Penyewa, Pembayaran & Denda -->
        <div class="lg:col-span-5 space-y-5">
            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4 text-xs">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="text-sm font-extrabold text-slate-900">Data &amp; Identitas Penyewa</h3>
                    @if ($waUrl)
                        <a href="{{ $waUrl }}" target="_blank"
                           class="px-3 py-1.5 rounded-xl bg-rimba-soft text-rimba-primary font-extrabold hover:bg-emerald-100">
                            Chat WA ↗
                        </a>
                    @endif
                </div>

                <div class="space-y-2">
                    <p><span class="text-slate-400">Nama:</span> <strong class="text-slate-900">{{ $transaksi->nama_lengkap }}</strong></p>
                    <p><span class="text-slate-400">Kontak:</span> <strong class="text-slate-800">{{ $transaksi->no_tel }}</strong> • {{ $transaksi->customer_email }}</p>
                    <p><span class="text-slate-400">Identitas:</span> <strong class="text-slate-800">{{ $transaksi->identitas }} ({{ $transaksi->nomor_identitas }})</strong></p>
                    <p><span class="text-slate-400">Alamat:</span> {{ $transaksi->customer_alamat }}</p>
                    <p><span class="text-slate-400">Kontak Darurat:</span> {{ $transaksi->nama_kontak_darurat }} ({{ $transaksi->hub_kontak_darurat }}) — {{ $transaksi->no_tel_kontak_darurat }}</p>
                </div>

                @if ($fotoKtpUrl || $fotoDiriUrl)
                    <div class="grid grid-cols-2 gap-3 pt-2">
                        @if ($fotoKtpUrl)
                            <a href="{{ $fotoKtpUrl }}" target="_blank" class="block">
                                <p class="text-[10px] font-bold text-slate-400 mb-1">Foto Identitas</p>
                                <img src="{{ $fotoKtpUrl }}" alt="Identitas" class="w-full h-24 object-cover rounded-xl border border-slate-200">
                            </a>
                        @endif
                        @if ($fotoDiriUrl)
                            <a href="{{ $fotoDiriUrl }}" target="_blank" class="block">
                                <p class="text-[10px] font-bold text-slate-400 mb-1">Foto Diri</p>
                                <img src="{{ $fotoDiriUrl }}" alt="Foto Diri" class="w-full h-24 object-cover rounded-xl border border-slate-200">
                            </a>
                        @endif
                    </div>
                @endif
            </section>

            <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-2.5 text-xs">
                <h3 class="text-sm font-extrabold text-slate-900">Info Pembayaran Midtrans</h3>
                <div class="flex justify-between">
                    <span class="text-slate-500">Order ID</span>
                    <span class="font-bold text-slate-800">{{ $payment->midtrans_order_id ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Status</span>
                    <span class="font-extrabold uppercase text-rimba-primary">{{ $payment->transaction_status ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Metode</span>
                    <span class="font-bold uppercase text-slate-800">{{ $payment && $payment->payment_type ? str_replace('_', ' ', $payment->payment_type) : '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Dibayar Pada</span>
                    <span class="font-bold text-slate-800">{{ $payment && $payment->paid_at ? \Carbon\Carbon::parse($payment->paid_at)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}</span>
                </div>
            </section>

            @if ($dendas->isNotEmpty())
                <section class="bg-white rounded-3xl border border-red-200 p-5 sm:p-6 space-y-3 text-xs">
                    <h3 class="text-sm font-extrabold text-red-700">Riwayat Denda Transaksi</h3>
                    @foreach ($dendas as $d)
                        <div class="p-3 rounded-2xl bg-red-50 border border-red-200 flex items-start justify-between gap-2">
                            <div>
                                <p class="font-extrabold text-red-800 uppercase">{{ str_replace('_', ' ', $d->tipe) }} • {{ str_replace('_', ' ', $d->status) }}</p>
                                <p class="text-slate-700 mt-0.5">{{ $d->deskripsi }}</p>
                            </div>
                            <span class="font-extrabold text-red-700 shrink-0">Rp {{ number_format((float) $d->harga, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>
    </div>
@endsection
