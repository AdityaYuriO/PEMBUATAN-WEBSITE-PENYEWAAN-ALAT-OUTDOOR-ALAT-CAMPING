@extends('layouts.owner')

@section('title', 'Komplain & Diskusi')
@section('header-title', 'Komplain & Diskusi')

@section('content')
    {{-- ALERT NOTIFIKASI --}}
    @if (session('sukses'))
        <div class="flex items-start gap-3 px-4 py-3.5 rounded-2xl bg-rimba-soft border border-emerald-200 text-rimba-primary text-xs sm:text-sm font-bold shadow-2xs">
            <span class="w-5 h-5 rounded-full bg-rimba-primary text-white flex items-center justify-center text-[11px] shrink-0 mt-0.5">✓</span>
            <span>{{ session('sukses') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs sm:text-sm font-bold shadow-2xs">
            <span class="w-5 h-5 rounded-full bg-red-600 text-white flex items-center justify-center text-[11px] shrink-0 mt-0.5">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-semibold space-y-1">
            <p class="font-extrabold">Periksa kembali input Anda:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$hasRental)
        <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center space-y-3 shadow-2xs">
            <div class="w-14 h-14 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .415.336.75.75.75z" />
                </svg>
            </div>
            <h2 class="text-base font-extrabold text-slate-900">Data Toko Rental Belum Ditemukan</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto">
                Lengkapi pengaturan toko rental Anda terlebih dahulu agar dapat mengelola komplain dan diskusi produk.
            </p>
        </div>
    @else
        {{-- ================= KARTU RINGKASAN ATAS ================= --}}
        <section class="grid grid-cols-2 xl:grid-cols-4 gap-3.5 sm:gap-4">
            <a href="{{ route('owner.komplain', ['tab' => 'komplain', 'status' => 'baru']) }}"
               class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 hover:border-rimba-coral/60 transition shadow-2xs group">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Komplain Aktif</p>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $komplainStats['aktif'] }}</p>
                <p class="text-[11px] font-semibold mt-1 {{ $komplainStats['baru'] > 0 ? 'text-rimba-coral' : 'text-slate-400' }}">
                    {{ $komplainStats['baru'] }} menunggu tanggapan awal
                </p>
            </a>

            <a href="{{ route('owner.komplain', ['tab' => 'komplain', 'status' => 'eskalasi']) }}"
               class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 hover:border-purple-300 transition shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Mediasi Admin</p>
                    <span class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $komplainStats['eskalasi'] }}</p>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Ditinjau SuperAdmin</p>
            </a>

            <a href="{{ route('owner.komplain', ['tab' => 'diskusi', 'status_diskusi' => 'belum_dibalas']) }}"
               class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 hover:border-rimba-coral/60 transition shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Diskusi Belum Dibalas</p>
                    <span class="w-8 h-8 rounded-xl bg-orange-50 text-rimba-coral flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $diskusiStats['belum_dibalas'] }}</p>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Dari {{ $diskusiStats['total'] }} pertanyaan produk</p>
            </a>

            <a href="{{ route('owner.komplain', ['tab' => 'komplain', 'status' => 'selesai']) }}"
               class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 hover:border-emerald-300 transition shadow-2xs">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Komplain Selesai</p>
                    <span class="w-8 h-8 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </span>
                </div>
                <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">{{ $komplainStats['selesai'] }}</p>
                <p class="text-[11px] font-medium text-slate-400 mt-1">Dari total {{ $komplainStats['total'] }} laporan</p>
            </a>
        </section>

        {{-- ================= NAVIGASI 2 TAB UTAMA ================= --}}
        <section class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="border-b border-slate-200/80 px-4 sm:px-6 pt-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2 -mb-px">
                    <a href="{{ route('owner.komplain', ['tab' => 'komplain']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-extrabold border-b-2 transition {{ $activeTab === 'komplain' ? 'border-rimba-primary text-rimba-primary' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Komplain Transaksi</span>
                        @if ($komplainStats['aktif'] > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'komplain' ? 'bg-rimba-coral text-white' : 'bg-amber-100 text-amber-800' }}">
                                {{ $komplainStats['aktif'] }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('owner.komplain', ['tab' => 'diskusi']) }}"
                       class="inline-flex items-center gap-2 px-4 py-3 text-xs sm:text-sm font-extrabold border-b-2 transition {{ $activeTab === 'diskusi' ? 'border-rimba-primary text-rimba-primary' : 'border-transparent text-slate-500 hover:text-slate-800' }}">
                        <span>Diskusi Produk</span>
                        @if ($diskusiStats['belum_dibalas'] > 0)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $activeTab === 'diskusi' ? 'bg-rimba-coral text-white' : 'bg-orange-100 text-rimba-coral' }}">
                                {{ $diskusiStats['belum_dibalas'] }}
                            </span>
                        @endif
                    </a>
                </div>

                <p class="text-[11px] font-medium text-slate-400 pb-3 hidden sm:block">
                    @if ($activeTab === 'komplain')
                        Tanggapi kendala sewa dengan cepat untuk menjaga reputasi toko
                    @else
                        Balasan Anda akan tampil dengan lencana <strong class="text-rimba-primary">Mitra Toko</strong> di halaman produk
                    @endif
                </p>
            </div>

            {{-- ===================================================================== --}}
            {{-- TAB 1: KOMPLAIN TRANSAKSI --}}
            {{-- ===================================================================== --}}
            @if ($activeTab === 'komplain')
                <div class="p-4 sm:p-6 space-y-5">
                    {{-- Filter & Pencarian Komplain --}}
                    <form method="GET" action="{{ route('owner.komplain') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                        <input type="hidden" name="tab" value="komplain">

                        @php
                            $komplainFilters = [
                                'semua'       => 'Semua (' . $komplainStats['total'] . ')',
                                'baru'        => 'Menunggu (' . $komplainStats['baru'] . ')',
                                'proses'      => 'Diproses (' . $komplainStats['proses'] . ')',
                                'eskalasi'    => 'Mediasi Admin (' . $komplainStats['eskalasi'] . ')',
                                'selesai'     => 'Selesai',
                                'tidak-valid' => 'Ditolak',
                            ];
                        @endphp

                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach ($komplainFilters as $key => $label)
                                <a href="{{ route('owner.komplain', array_filter(['tab' => 'komplain', 'status' => $key, 'q' => $searchQuery])) }}"
                                   class="px-3 py-1.5 rounded-xl text-xs font-bold border transition {{ $statusKomplain === $key ? 'bg-rimba-primary text-white border-rimba-primary shadow-2xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-2 w-full lg:w-80">
                            <input type="hidden" name="status" value="{{ $statusKomplain }}">
                            <div class="relative flex-1">
                                <input type="text" name="q" value="{{ $searchQuery }}"
                                       placeholder="Cari kode booking, penyewa, judul..."
                                       class="w-full h-10 pl-3.5 pr-9 rounded-xl border border-slate-200 bg-slate-50/70 text-xs font-medium text-slate-800 focus:bg-white focus:border-rimba-primary focus:outline-none">
                                <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                                </svg>
                            </div>
                            <button type="submit"
                                    class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer shrink-0">
                                Cari
                            </button>
                        </div>
                    </form>

                    {{-- Daftar Kartu Komplain --}}
                    @if ($komplainList->isEmpty())
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-14 px-6 text-center space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="text-sm font-extrabold text-slate-800">Tidak ada komplain ditemukan</p>
                            <p class="text-xs text-slate-500">
                                {{ $searchQuery !== '' || $statusKomplain !== 'semua' ? 'Coba ubah filter status atau kata kunci pencarian.' : 'Bagus! Belum ada laporan kendala dari penyewa untuk toko Anda.' }}
                            </p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($komplainList as $k)
                                @php $isOpen = in_array($k->status, ['baru', 'proses'], true); @endphp
                                <article class="rounded-2xl border {{ $k->status === 'baru' ? 'border-amber-200 bg-amber-50/15' : 'border-slate-200/80 bg-white' }} p-4 sm:p-5 space-y-4">
                                    {{-- Header Komplain --}}
                                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                        <div class="flex items-start gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                                {{ $k->inisial }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="text-xs font-extrabold text-slate-400">#{{ $k->id }}</span>
                                                    <h3 class="text-sm font-extrabold text-slate-900 truncate">{{ $k->nama_lengkap }}</h3>
                                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">
                                                        {{ $k->kategori_label }}
                                                    </span>
                                                </div>
                                                <p class="text-[11px] text-slate-500 mt-0.5">
                                                    {{ $k->email }} • Dilaporkan {{ $k->created_fmt }} ({{ $k->waktu_relatif }})
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0 flex-wrap">
                                            <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold {{ $k->status_meta['badge'] }}">
                                                {{ $k->status_meta['label'] }}
                                            </span>
                                            @if ($k->wa_url)
                                                <a href="{{ $k->wa_url }}" target="_blank" rel="noopener"
                                                   class="px-3 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[11px] font-bold transition">
                                                    Chat WA ↗
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Info Transaksi Terkait --}}
                                    @if ($k->kode_booking)
                                        <div class="rounded-xl bg-rimba-cream/60 border border-slate-200/70 px-3.5 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                                <span class="font-extrabold text-rimba-primary">Booking: {{ $k->kode_booking }}</span>
                                                @if ($k->transaksi_total_bayar)
                                                    <span class="text-slate-500">Total Rp {{ number_format((float) $k->transaksi_total_bayar, 0, ',', '.') }}</span>
                                                @endif
                                                @if ($k->items->isNotEmpty())
                                                    <span class="text-slate-600">
                                                        • Alat: {{ $k->items->map(fn ($it) => $it->nama_produk . ' (' . $it->jumlah . 'x)')->implode(', ') }}
                                                    </span>
                                                @endif
                                            </div>
                                            @if ($k->transaksi_id && Route::has('owner.transaksi.detail'))
                                                <a href="{{ route('owner.transaksi.detail', $k->transaksi_id) }}"
                                                   class="text-[11px] font-extrabold text-rimba-primary hover:underline shrink-0">
                                                    Lihat Transaksi →
                                                </a>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Isi Keluhan + Bukti Foto --}}
                                    <div class="space-y-2.5">
                                        <p class="text-sm font-extrabold text-slate-900">{{ $k->judul }}</p>
                                        <p class="text-xs sm:text-[13px] text-slate-600 leading-relaxed whitespace-pre-line">{{ $k->deskripsi }}</p>

                                        @if ($k->fotos->isNotEmpty())
                                            <div class="pt-1">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                                                    Lampiran Foto Bukti ({{ $k->fotos->count() }})
                                                </p>
                                                <div class="flex flex-wrap gap-2">
                                                    @foreach ($k->fotos as $foto)
                                                        <button type="button"
                                                                onclick="bukaLightbox(@json($foto['url']), @json('Bukti Komplain #' . $k->id . ' - ' . $foto['nama_file']))"
                                                                class="w-20 h-20 rounded-xl overflow-hidden border border-slate-200 hover:border-rimba-primary transition cursor-pointer group relative">
                                                            <img src="{{ $foto['url'] }}" alt="{{ $foto['nama_file'] }}"
                                                                 class="w-full h-full object-cover group-hover:scale-105 transition">
                                                        </button>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Info Eskalasi SuperAdmin --}}
                                    @if (!empty($k->eskalasi_admin))
                                        <div class="rounded-xl bg-purple-50 border border-purple-200 px-4 py-3 text-xs space-y-1">
                                            <p class="font-extrabold text-purple-800">Sedang dalam Mediasi SuperAdmin</p>
                                            @if (!empty($k->alasan_eskalasi))
                                                <p class="text-purple-700 leading-relaxed">Catatan eskalasi: {{ $k->alasan_eskalasi }}</p>
                                            @endif
                                        </div>
                                    @endif

                                    {{-- Keputusan / Tanggapan SuperAdmin --}}
                                    @if ($k->tanggapan_admin !== '')
                                        <div class="rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 text-xs space-y-1">
                                            <p class="font-extrabold text-blue-800">Keputusan / Tanggapan SuperAdmin</p>
                                            <p class="text-blue-900 leading-relaxed whitespace-pre-line">{{ $k->tanggapan_admin }}</p>
                                        </div>
                                    @endif

                                    {{-- Tanggapan Owner Tersimpan --}}
                                    @if ($k->tanggapan_owner !== '')
                                        <div class="rounded-xl bg-rimba-soft border border-emerald-200 px-4 py-3 text-xs space-y-1">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="font-extrabold text-rimba-primary">Tanggapan Toko Anda</p>
                                                @if ($k->owner_reply_fmt)
                                                    <span class="text-[10px] font-semibold text-rimba-light">{{ $k->owner_reply_fmt }}</span>
                                                @endif
                                            </div>
                                            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $k->tanggapan_owner }}</p>
                                        </div>
                                    @endif

                                    {{-- Form Tanggapan & Tombol Aksi (jika masih aktif) --}}
                                    @if ($isOpen)
                                        <div class="pt-3 border-t border-slate-200/70 space-y-3">
                                            <form action="{{ route('owner.komplain.tanggapi', $k->id) }}" method="POST" class="space-y-2.5">
                                                @csrf
                                                <label class="block text-[11px] font-bold text-slate-600">
                                                    {{ $k->tanggapan_owner !== '' ? 'Perbarui Tanggapan / Solusi ke Penyewa' : 'Tulis Tanggapan / Klarifikasi untuk Penyewa' }}
                                                </label>
                                                <textarea name="tanggapan_owner" rows="2" required minlength="5" maxlength="2000"
                                                          placeholder="Contoh: Mohon maaf atas ketidaknyamanannya. Unit pengganti sudah kami siapkan di basecamp atau kami berikan potongan biaya sewa..."
                                                          class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-xs text-slate-800 focus:bg-white focus:border-rimba-primary focus:outline-none">{{ $k->tanggapan_owner }}</textarea>

                                                <div class="flex flex-wrap items-center justify-between gap-2">
                                                    <div class="flex flex-wrap items-center gap-2">
                                                        <button type="submit"
                                                                class="px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer">
                                                            {{ $k->tanggapan_owner !== '' ? 'Simpan Perubahan Tanggapan' : 'Kirim Tanggapan' }}
                                                        </button>

                                                        <button type="button"
                                                                onclick="bukaModalSelesai({{ $k->id }}, @json($k->kode_booking ?: '#' . $k->id), {{ $k->tanggapan_owner !== '' ? 'true' : 'false' }})"
                                                                class="px-3.5 py-2 rounded-xl bg-rimba-soft hover:bg-emerald-100 border border-emerald-200 text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                                                            ✓ Tandai Selesai
                                                        </button>
                                                    </div>

                                                    @if (empty($k->eskalasi_admin))
                                                        <button type="button"
                                                                onclick="bukaModalEskalasi({{ $k->id }}, @json($k->kode_booking ?: '#' . $k->id))"
                                                                class="px-3.5 py-2 rounded-xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-700 text-xs font-bold transition cursor-pointer">
                                                            Minta Mediasi SuperAdmin
                                                        </button>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    @elseif ($k->selesai_fmt)
                                        <p class="text-[11px] font-semibold text-slate-400 pt-2 border-t border-slate-100">
                                            Komplain ditutup pada {{ $k->selesai_fmt }}
                                        </p>
                                    @endif
                                </article>
                            @endforeach
                        </div>

                        @if (method_exists($komplainList, 'hasPages') && $komplainList->hasPages())
                            <div class="pt-2">
                                {{ $komplainList->links() }}
                            </div>
                        @endif
                    @endif
                </div>

            {{-- ===================================================================== --}}
            {{-- TAB 2: DISKUSI PRODUK (TANYA JAWAB PRA-SEWA) --}}
            {{-- ===================================================================== --}}
            @else
                <div class="p-4 sm:p-6 space-y-5">
                    {{-- Filter & Pencarian Diskusi --}}
                    <form method="GET" action="{{ route('owner.komplain') }}" class="flex flex-col xl:flex-row xl:items-center justify-between gap-3">
                        <input type="hidden" name="tab" value="diskusi">

                        @php
                            $diskusiFilters = [
                                'semua'         => 'Semua (' . $diskusiStats['total'] . ')',
                                'belum_dibalas' => 'Belum Dibalas (' . $diskusiStats['belum_dibalas'] . ')',
                                'sudah_dibalas' => 'Sudah Dibalas (' . $diskusiStats['sudah_dibalas'] . ')',
                            ];
                        @endphp

                        <div class="flex flex-wrap items-center gap-1.5">
                            @foreach ($diskusiFilters as $key => $label)
                                <a href="{{ route('owner.komplain', array_filter(['tab' => 'diskusi', 'status_diskusi' => $key, 'produk_id' => $produkFilter !== 'semua' ? $produkFilter : null, 'q' => $searchQuery])) }}"
                                   class="px-3 py-1.5 rounded-xl text-xs font-bold border transition {{ $statusDiskusi === $key ? 'bg-rimba-primary text-white border-rimba-primary shadow-2xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                            <input type="hidden" name="status_diskusi" value="{{ $statusDiskusi }}">

                            <select name="produk_id" onchange="this.form.submit()"
                                    class="h-10 px-3 rounded-xl border border-slate-200 bg-slate-50/70 text-xs font-semibold text-slate-700 focus:bg-white focus:border-rimba-primary focus:outline-none sm:w-52">
                                <option value="semua">Semua Alat</option>
                                @foreach ($produkList as $prd)
                                    <option value="{{ $prd->id }}" {{ (string) $produkFilter === (string) $prd->id ? 'selected' : '' }}>
                                        {{ $prd->nama_produk }}
                                    </option>
                                @endforeach
                            </select>

                            <div class="flex items-center gap-2">
                                <input type="text" name="q" value="{{ $searchQuery }}"
                                       placeholder="Cari pertanyaan atau penanya..."
                                       class="h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs font-medium text-slate-800 focus:bg-white focus:border-rimba-primary focus:outline-none flex-1 sm:w-56">
                                <button type="submit"
                                        class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer shrink-0">
                                    Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    {{-- Daftar Diskusi Produk --}}
                    @if ($diskusiList->isEmpty())
                        <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50/50 py-14 px-6 text-center space-y-2">
                            <div class="w-12 h-12 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" />
                                </svg>
                            </div>
                            <p class="text-sm font-extrabold text-slate-800">Belum ada diskusi produk</p>
                            <p class="text-xs text-slate-500">
                                Pertanyaan dari calon penyewa di halaman detail alat akan otomatis masuk ke sini.
                            </p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($diskusiList as $d)
                                <article class="rounded-2xl border {{ !$d->sudah_dibalas ? 'border-orange-200 bg-orange-50/15' : 'border-slate-200/80 bg-white' }} p-4 sm:p-5 space-y-4">
                                    {{-- Strip Produk yang Ditanyakan --}}
                                    <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-11 h-11 rounded-xl overflow-hidden bg-rimba-soft border border-slate-200/70 shrink-0">
                                                @if ($d->foto_produk)
                                                    <img src="{{ $d->foto_produk }}" alt="{{ $d->nama_produk }}" class="w-full h-full object-cover">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-rimba-primary/40 text-xs font-extrabold">AL</div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Produk Ditanyakan</p>
                                                <a href="{{ $d->produk_url }}" target="_blank" rel="noopener"
                                                   class="text-xs sm:text-sm font-extrabold text-slate-900 hover:text-rimba-primary truncate block">
                                                    {{ $d->nama_produk }} ↗
                                                </a>
                                            </div>
                                        </div>

                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border shrink-0 {{ $d->sudah_dibalas ? 'bg-rimba-soft text-rimba-primary border-emerald-200' : 'bg-orange-50 text-rimba-coral border-orange-200' }}">
                                            {{ $d->sudah_dibalas ? 'Sudah Dibalas' : 'Belum Dibalas' }}
                                        </span>
                                    </div>

                                    {{-- Pertanyaan Utama --}}
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-start gap-3 min-w-0">
                                            @if ($d->foto_penanya)
                                                <img src="{{ $d->foto_penanya }}" alt="{{ $d->nama_penanya }}"
                                                     class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                                            @else
                                                <div class="w-9 h-9 rounded-full bg-slate-800 text-white font-extrabold text-[11px] flex items-center justify-center shrink-0">
                                                    {{ $d->inisial }}
                                                </div>
                                            @endif
                                            <div class="min-w-0 space-y-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="text-xs font-extrabold text-slate-900">{{ $d->nama_penanya }}</span>
                                                    @if ($d->is_owner_post)
                                                        <span class="px-2 py-0.5 rounded-full bg-rimba-primary text-white text-[10px] font-bold">Mitra Toko</span>
                                                    @endif
                                                    <span class="text-[11px] text-slate-400">{{ $d->waktu_relatif }} • {{ $d->tanggal_fmt }}</span>
                                                </div>
                                                <p class="text-xs sm:text-[13px] text-slate-700 leading-relaxed whitespace-pre-line">{{ $d->pesan_text }}</p>
                                            </div>
                                        </div>

                                        <form action="{{ route('owner.diskusi.hapus', $d->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus pertanyaan ini beserta seluruh balasannya?')" class="shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus diskusi"
                                                    class="px-2.5 py-1.5 rounded-2xl text-[11px] font-bold text-slate-400 hover:text-red-600 hover:bg-red-50 transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Daftar Balasan --}}
                                    @if ($d->replies->isNotEmpty())
                                        <div class="ml-6 sm:ml-12 space-y-2.5 pl-3.5 border-l-2 border-slate-200">
                                            @foreach ($d->replies as $r)
                                                <div class="rounded-xl px-3.5 py-2.5 flex items-start justify-between gap-2 {{ $r->is_owner ? 'bg-rimba-soft border border-emerald-200/80' : 'bg-slate-50 border border-slate-200/70' }}">
                                                    <div class="min-w-0 space-y-0.5">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="text-xs font-extrabold {{ $r->is_owner ? 'text-rimba-primary' : 'text-slate-800' }}">
                                                                {{ $r->nama }}
                                                            </span>
                                                            @if ($r->is_owner)
                                                                <span class="px-2 py-0.5 rounded-full bg-rimba-primary text-white text-[9px] font-extrabold uppercase tracking-wide">
                                                                    Mitra Toko
                                                                </span>
                                                            @endif
                                                            <span class="text-[10px] text-slate-400">{{ $r->waktu_relatif }}</span>
                                                        </div>
                                                        <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line">{{ $r->pesan }}</p>
                                                    </div>

                                                    <form action="{{ route('owner.diskusi.hapus', $r->id) }}" method="POST"
                                                          onsubmit="return confirm('Hapus balasan ini?')" class="shrink-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-[10px] font-bold text-slate-400 hover:text-red-600 px-1.5 py-1 rounded cursor-pointer">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    {{-- Form Balas Inline --}}
                                    <form action="{{ route('owner.diskusi.balas', $d->id) }}" method="POST"
                                          class="ml-0 sm:ml-12 flex flex-col sm:flex-row items-stretch sm:items-center gap-2 pt-1">
                                        @csrf
                                        <input type="hidden" name="status_diskusi" value="{{ $statusDiskusi }}">
                                        <input type="hidden" name="produk_id" value="{{ $produkFilter }}">
                                        <input type="hidden" name="q" value="{{ $searchQuery }}">

                                        <input type="text" name="pesan" required minlength="2" maxlength="1000"
                                               placeholder="Tulis balasan sebagai Mitra Toko..."
                                               class="flex-1 h-10 px-3.5 rounded-xl border border-slate-200 bg-slate-50/70 text-xs text-slate-800 focus:bg-white focus:border-rimba-primary focus:outline-none">
                                        <button type="submit"
                                                class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer shrink-0">
                                            Kirim Balasan
                                        </button>
                                    </form>
                                </article>
                            @endforeach
                        </div>

                        @if (method_exists($diskusiList, 'hasPages') && $diskusiList->hasPages())
                            <div class="pt-2">
                                {{ $diskusiList->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            @endif
        </section>
    @endif

    {{-- ================= MODAL LIGHTBOX FOTO BUKTI ================= --}}
    <div id="modalLightbox" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/75 backdrop-blur-xs p-4">
        <div class="relative max-w-3xl w-full bg-white rounded-3xl overflow-hidden shadow-2xl">
            <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100">
                <p id="lightboxCaption" class="text-xs font-extrabold text-slate-800 truncate">Foto Bukti</p>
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

    {{-- ================= MODAL TANDAI KOMPLAIN SELESAI ================= --}}
    <div id="modalSelesaiKomplain" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-rimba-primary text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold">Tandai Komplain Selesai</h3>
                <button type="button" onclick="tutupModalSelesai()" class="text-white/80 hover:text-white font-bold cursor-pointer">✕</button>
            </div>
            <form id="formSelesaiKomplain" method="POST" class="p-6 space-y-4">
                @csrf
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pastikan kendala untuk <strong id="labelSelesaiKode" class="text-slate-900"></strong> sudah disepakati bersama penyewa. Status transaksi yang sempat tertahan akan otomatis dikembalikan.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Catatan Penyelesaian <span id="hintSelesaiOpsional" class="text-slate-400 font-medium">(opsional jika sudah menanggapi)</span>
                    </label>
                    <textarea id="inputSelesaiTanggapan" name="tanggapan_owner" rows="3" maxlength="2000"
                              placeholder="Contoh: Unit sudah diganti dan penyewa telah mengonfirmasi kendala selesai."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs focus:bg-white focus:border-rimba-primary focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="tutupModalSelesai()"
                            class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold cursor-pointer">
                        Ya, Tandai Selesai
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= MODAL ESKALASI KE SUPERADMIN ================= --}}
    <div id="modalEskalasiKomplain" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-6 py-4 bg-purple-700 text-white flex items-center justify-between">
                <h3 class="text-sm font-extrabold">Minta Mediasi SuperAdmin</h3>
                <button type="button" onclick="tutupModalEskalasi()" class="text-white/80 hover:text-white font-bold cursor-pointer">✕</button>
            </div>
            <form id="formEskalasiKomplain" method="POST" class="p-6 space-y-4">
                @csrf
                <p class="text-xs text-slate-600 leading-relaxed">
                    Gunakan mediasi jika komplain <strong id="labelEskalasiKode" class="text-slate-900"></strong> belum menemukan titik temu agar SuperAdmin dapat meninjau bukti kedua belah pihak.
                </p>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan & Kronologi untuk SuperAdmin *</label>
                    <textarea name="alasan_eskalasi" rows="3" required minlength="10" maxlength="1000"
                              placeholder="Jelaskan kondisi alat saat serah terima dan poin yang perlu dimediasi..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-xs focus:bg-white focus:border-purple-600 focus:outline-none"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" onclick="tutupModalEskalasi()"
                            class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-purple-700 hover:bg-purple-800 text-white text-xs font-extrabold cursor-pointer">
                        Kirim ke SuperAdmin
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const baseKomplainUrl = @json(url('/owner/komplain'));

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

    function bukaModalSelesai(id, kode, hasReply) {
        const modal = document.getElementById('modalSelesaiKomplain');
        const form  = document.getElementById('formSelesaiKomplain');
        const input = document.getElementById('inputSelesaiTanggapan');
        const hint  = document.getElementById('hintSelesaiOpsional');

        form.action = `${baseKomplainUrl}/${id}/selesai`;
        document.getElementById('labelSelesaiKode').textContent = kode;
        input.value = '';
        input.required = !hasReply;
        hint.textContent = hasReply ? '(opsional, sudah ada tanggapan)' : '(wajib diisi)';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalSelesai() {
        const modal = document.getElementById('modalSelesaiKomplain');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function bukaModalEskalasi(id, kode) {
        const modal = document.getElementById('modalEskalasiKomplain');
        const form  = document.getElementById('formEskalasiKomplain');

        form.action = `${baseKomplainUrl}/${id}/eskalasi`;
        document.getElementById('labelEskalasiKode').textContent = kode;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalEskalasi() {
        const modal = document.getElementById('modalEskalasiKomplain');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    ['modalLightbox', 'modalSelesaiKomplain', 'modalEskalasiKomplain'].forEach((id) => {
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
            tutupLightbox();
            tutupModalSelesai();
            tutupModalEskalasi();
        }
    });
</script>
@endpush
