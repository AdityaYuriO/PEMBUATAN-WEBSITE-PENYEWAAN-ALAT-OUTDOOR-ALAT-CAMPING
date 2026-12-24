@extends('layouts.owner')

@section('title', 'Ulasan & Rating')
@section('header-title', 'Ulasan & Rating Penyewa')

@section('content')
    <!-- Flash Alert -->
    @if (session('sukses'))
        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3.5 flex items-center justify-between gap-3 text-emerald-900 shadow-xs">
            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-semibold">
                <span class="w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 text-xs">✓</span>
                <span>{{ session('sukses') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold cursor-pointer">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-rose-800 text-xs sm:text-sm shadow-xs">
            <p class="font-extrabold">Gagal menyimpan balasan:</p>
            <ul class="list-disc list-inside mt-1 space-y-0.5 font-medium">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!$hasRental)
        <div class="bg-white rounded-3xl border border-slate-200/80 p-10 text-center shadow-xs">
            <div class="w-14 h-14 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-3">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
            </div>
            <h2 class="text-base font-extrabold text-slate-900">Data Toko Belum Tersedia</h2>
            <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                Lengkapi pengaturan toko rental Anda terlebih dahulu untuk mulai menerima ulasan dari penyewa.
            </p>
        </div>
    @else
        <!-- ================= KPI RINGKASAN ================= -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <!-- Rating Rata-Rata -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rating Toko</p>
                        <div class="flex items-baseline gap-1.5 mt-2">
                            <span class="text-3xl font-extrabold text-slate-900 tabular-nums">
                                {{ $stats['total_ulasan'] > 0 ? number_format($stats['rating_avg'], 1) : '0.0' }}
                            </span>
                            <span class="text-xs font-bold text-slate-400">/ 5.0</span>
                        </div>
                        <div class="flex items-center gap-0.5 mt-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($stats['rating_avg']) && $stats['total_ulasan'] > 0 ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Ulasan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Ulasan</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-2 tabular-nums">{{ $stats['total_ulasan'] }}</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1.5">Penilaian penyewa selesai</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Belum Dibalas -->
            <a href="{{ route('owner.ulasan', ['status' => 'belum_dibalas']) }}"
               class="block bg-white rounded-2xl border {{ $stats['belum_dibalas'] > 0 ? 'border-rimba-coral/40 bg-[#FFFBF9]' : 'border-slate-200/80' }} p-5 shadow-xs hover:shadow-sm transition">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider {{ $stats['belum_dibalas'] > 0 ? 'text-rimba-coral' : 'text-slate-400' }}">Perlu Dibalas</p>
                        <p class="text-3xl font-extrabold {{ $stats['belum_dibalas'] > 0 ? 'text-rimba-coral' : 'text-slate-900' }} mt-2 tabular-nums">
                            {{ $stats['belum_dibalas'] }}
                        </p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1.5">
                            {{ $stats['belum_dibalas'] > 0 ? 'Klik untuk langsung balas' : 'Semua ulasan sudah dibalas!' }}
                        </p>
                    </div>
                    <div class="w-10 h-10 rounded-xl {{ $stats['belum_dibalas'] > 0 ? 'bg-orange-100 text-rimba-coral' : 'bg-emerald-50 text-emerald-600' }} flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </a>

            <!-- Tingkat Respons -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tingkat Respons</p>
                        <p class="text-3xl font-extrabold text-rimba-primary mt-2 tabular-nums">{{ $stats['tingkat_respons'] }}%</p>
                        <p class="text-[11px] text-slate-500 font-medium mt-1.5">{{ $stats['sudah_dibalas'] }} dari {{ $stats['total_ulasan'] }} dibalas</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= DISTRIBUSI BINTANG + DAFTAR ULASAN ================= -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- Kiri: Distribusi Bintang -->
            <aside class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-slate-900">Distribusi Rating</h2>
                    @if ($ratingFilter !== 'semua')
                        <a href="{{ route('owner.ulasan', array_filter(['status' => $statusFilter !== 'semua' ? $statusFilter : null, 'produk_id' => $produkFilter !== 'semua' ? $produkFilter : null, 'q' => $searchQuery ?: null])) }}"
                           class="text-[11px] font-bold text-rimba-coral hover:underline">
                            Reset bintang
                        </a>
                    @endif
                </div>

                <div class="space-y-2">
                    @for ($b = 5; $b >= 1; $b--)
                        @php
                            $cnt = (int) ($breakdown[$b] ?? 0);
                            $pct = $stats['total_ulasan'] > 0 ? round(($cnt / $stats['total_ulasan']) * 100) : 0;
                            $isSelected = (string) $ratingFilter === (string) $b;
                            $starUrl = route('owner.ulasan', array_filter([
                                'status'    => $statusFilter !== 'semua' ? $statusFilter : null,
                                'rating'    => $isSelected ? null : $b,
                                'produk_id' => $produkFilter !== 'semua' ? $produkFilter : null,
                                'q'         => $searchQuery ?: null,
                            ]));
                        @endphp
                        <a href="{{ $starUrl }}"
                           class="flex items-center gap-3 px-2.5 py-2 rounded-xl transition text-xs {{ $isSelected ? 'bg-amber-50 border border-amber-200' : 'hover:bg-slate-50 border border-transparent' }}">
                            <span class="w-8 font-extrabold text-slate-700 shrink-0 tabular-nums">{{ $b }} ★</span>
                            <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-amber-400 transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                            <span class="w-10 text-right font-bold text-slate-500 shrink-0 tabular-nums">{{ $cnt }}</span>
                        </a>
                    @endfor
                </div>

                <div class="pt-3 border-t border-slate-100 text-[11px] text-slate-500 leading-relaxed">
                    <p class="font-bold text-slate-700 mb-1">Tips untuk Mitra:</p>
                    Balasan yang ramah dan cepat akan langsung tampil di halaman katalog toko dan meningkatkan kepercayaan calon penyewa.
                </div>
            </aside>

            <!-- Kanan: Filter & Daftar Ulasan -->
            <div class="lg:col-span-8 space-y-4">
                <!-- Bar Filter -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
                    <!-- Tab Status -->
                    <div class="flex flex-wrap items-center gap-2">
                        @php
                            $tabs = [
                                'semua'         => ['label' => 'Semua', 'count' => $stats['total_ulasan']],
                                'belum_dibalas' => ['label' => 'Belum Dibalas', 'count' => $stats['belum_dibalas']],
                                'sudah_dibalas' => ['label' => 'Sudah Dibalas', 'count' => $stats['sudah_dibalas']],
                            ];
                        @endphp
                        @foreach ($tabs as $key => $tab)
                            @php
                                $activeTab = $statusFilter === $key;
                                $tabUrl = route('owner.ulasan', array_filter([
                                    'status'    => $key !== 'semua' ? $key : null,
                                    'rating'    => $ratingFilter !== 'semua' ? $ratingFilter : null,
                                    'produk_id' => $produkFilter !== 'semua' ? $produkFilter : null,
                                    'q'         => $searchQuery ?: null,
                                ]));
                            @endphp
                            <a href="{{ $tabUrl }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition {{ $activeTab ? 'bg-rimba-primary text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-rimba-soft hover:text-rimba-primary' }}">
                                <span>{{ $tab['label'] }}</span>
                                <span class="px-1.5 py-0.5 rounded-2xl text-[10px] {{ $activeTab ? 'bg-white/20 text-white' : 'bg-white text-slate-500' }} tabular-nums">
                                    {{ $tab['count'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>

                    <!-- Form Search & Filter Produk -->
                    <form method="GET" action="{{ route('owner.ulasan') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                        @if ($statusFilter !== 'semua')
                            <input type="hidden" name="status" value="{{ $statusFilter }}">
                        @endif
                        @if ($ratingFilter !== 'semua')
                            <input type="hidden" name="rating" value="{{ $ratingFilter }}">
                        @endif

                        <div class="relative flex-1">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text"
                                   name="q"
                                   value="{{ $searchQuery }}"
                                   placeholder="Cari nama penyewa, nama alat, atau isi ulasan..."
                                   class="w-full h-10 pl-9 pr-3 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary transition">
                        </div>

                        <select name="produk_id"
                                onchange="this.form.submit()"
                                class="h-10 px-3 rounded-xl border border-slate-200 bg-slate-50/70 text-xs font-semibold text-slate-700 focus:outline-none focus:border-rimba-primary sm:max-w-[200px]">
                            <option value="semua">Semua Alat</option>
                            @foreach ($produkList as $prd)
                                <option value="{{ $prd->id }}" {{ (string) $produkFilter === (string) $prd->id ? 'selected' : '' }}>
                                    {{ $prd->nama_produk }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="h-10 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition cursor-pointer shrink-0">
                            Cari
                        </button>

                        @if ($statusFilter !== 'semua' || $ratingFilter !== 'semua' || $produkFilter !== 'semua' || $searchQuery !== '')
                            <a href="{{ route('owner.ulasan') }}"
                               class="h-10 px-3 inline-flex items-center justify-center rounded-xl border border-slate-200 text-xs font-bold text-slate-500 hover:bg-slate-50 transition shrink-0">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Daftar Kartu Ulasan -->
                @if ($ulasanList->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center shadow-xs">
                        <div class="w-12 h-12 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                            </svg>
                        </div>
                        <p class="text-sm font-extrabold text-slate-900">Belum ada ulasan ditemukan</p>
                        <p class="text-xs text-slate-500 mt-1">
                            Ulasan akan muncul di sini setelah penyewa menyelesaikan transaksi dan memberikan penilaian.
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($ulasanList as $u)
                            @php
                                $formOpenOnError = (string) old('ulasan_id') === (string) $u->id;
                            @endphp
                            <article class="bg-white rounded-2xl border {{ !$u->sudah_dibalas ? 'border-amber-200/90' : 'border-slate-200/80' }} p-5 shadow-xs space-y-4">
                                <!-- Header Penyewa & Status -->
                                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        @if ($u->foto_customer)
                                            <img src="{{ $u->foto_customer }}" alt="{{ $u->nama_customer }}"
                                                 class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                                        @else
                                            <div class="w-10 h-10 rounded-full bg-rimba-primary text-white text-xs font-extrabold flex items-center justify-center shrink-0">
                                                {{ $u->inisial }}
                                            </div>
                                        @endif

                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2 flex-wrap">
                                                <p class="text-sm font-extrabold text-slate-900 truncate">{{ $u->nama_customer }}</p>
                                                @if ($u->sudah_dibalas)
                                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-[10px] font-extrabold">
                                                        ✓ Sudah Dibalas
                                                    </span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full bg-orange-50 border border-rimba-coral/30 text-rimba-coral text-[10px] font-extrabold">
                                                        Belum Dibalas
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center gap-2 mt-1 flex-wrap">
                                                <span class="inline-flex items-center gap-0.5">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <svg class="w-3.5 h-3.5 {{ $i <= $u->rating_int ? 'text-amber-400' : 'text-slate-200' }} fill-current" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                        </svg>
                                                    @endfor
                                                </span>
                                                <span class="text-[11px] font-semibold text-slate-400" title="{{ $u->tanggal_fmt }}">
                                                    {{ $u->tanggal_fmt }} ({{ $u->waktu_relatif }})
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    @if ($u->kode_transaksi)
                                        <span class="px-2.5 py-1 rounded-2xl bg-slate-100 text-slate-600 text-[11px] font-bold font-mono shrink-0 self-start">
                                            #{{ $u->kode_transaksi }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Info Produk yang Diulas -->
                                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200/70">
                                    @if ($u->foto_produk)
                                        <img src="{{ $u->foto_produk }}" alt="{{ $u->nama_produk }}"
                                             class="w-10 h-10 rounded-2xl object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-2xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alat yang Disewa</p>
                                        <p class="text-xs font-extrabold text-slate-800 truncate">{{ $u->nama_produk ?: 'Alat Outdoor' }}</p>
                                    </div>
                                </div>

                                <!-- Isi Komentar Penyewa -->
                                <div>
                                    @if ($u->komen_clean)
                                        <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $u->komen_clean }}</p>
                                    @else
                                        <p class="text-xs text-slate-400 italic">Penyewa memberikan rating bintang tanpa komentar tertulis.</p>
                                    @endif
                                </div>

                                <!-- Area Balasan Owner -->
                                <div class="pt-3 border-t border-slate-100">
                                    @if ($u->sudah_dibalas)
                                        <!-- Tampilan Balasan Tersimpan -->
                                        <div id="balasan-view-{{ $u->id }}" class="{{ $formOpenOnError ? 'hidden' : '' }} rounded-xl bg-rimba-soft/80 border border-emerald-200/80 p-4 space-y-2.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-rimba-primary">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                                                    </svg>
                                                    Balasan Anda
                                                </span>
                                                <div class="flex items-center gap-2">
                                                    <button type="button"
                                                            onclick="toggleReplyForm({{ $u->id }}, true)"
                                                            class="text-[11px] font-bold text-rimba-primary hover:underline cursor-pointer">
                                                        Edit
                                                    </button>
                                                    <span class="text-slate-300">•</span>
                                                    <form method="POST"
                                                          action="{{ route('owner.ulasan.balas.hapus', $u->id) }}"
                                                          onsubmit="return confirm('Hapus balasan ulasan ini?');"
                                                          class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                            <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $u->balasan_clean }}</p>
                                        </div>
                                    @else
                                        <!-- Tombol Buka Form Balas -->
                                        <div id="balasan-trigger-{{ $u->id }}" class="{{ $formOpenOnError ? 'hidden' : '' }}">
                                            <button type="button"
                                                    onclick="toggleReplyForm({{ $u->id }}, true)"
                                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3" />
                                                </svg>
                                                <span>Balas Ulasan</span>
                                            </button>
                                        </div>
                                    @endif

                                    <!-- Form Kirim / Edit Balasan -->
                                    <form id="balasan-form-{{ $u->id }}"
                                          method="POST"
                                          action="{{ route('owner.ulasan.balas', $u->id) }}"
                                          class="{{ $formOpenOnError ? '' : 'hidden' }} space-y-3 mt-1">
                                        @csrf
                                        <input type="hidden" name="ulasan_id" value="{{ $u->id }}">

                                        <div>
                                            <div class="flex items-center justify-between gap-2 mb-1.5">
                                                <label for="textarea-balasan-{{ $u->id }}" class="text-xs font-extrabold text-slate-700">
                                                    {{ $u->sudah_dibalas ? 'Edit Balasan Anda' : 'Tulis Balasan untuk ' . $u->nama_customer }}
                                                </label>
                                                <span class="text-[10px] font-semibold text-slate-400">Maks. 1000 karakter</span>
                                            </div>

                                            <!-- Template Balasan Cepat -->
                                            <div class="flex flex-wrap gap-1.5 mb-2">
                                                <button type="button"
                                                        onclick="isiTemplateBalasan({{ $u->id }}, 'Terima kasih banyak atas ulasan dan kepercayaannya! Ditunggu petualangan berikutnya bersama kami.')"
                                                        class="px-2.5 py-1 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-[11px] font-semibold text-slate-600 transition cursor-pointer">
                                                    + Terima kasih
                                                </button>
                                                <button type="button"
                                                        onclick="isiTemplateBalasan({{ $u->id }}, 'Terima kasih atas masukannya! Kami mohon maaf atas ketidaknyamanannya dan akan segera melakukan evaluasi serta pengecekan alat lebih ketat.')"
                                                        class="px-2.5 py-1 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-[11px] font-semibold text-slate-600 transition cursor-pointer">
                                                    + Mohon maaf & evaluasi
                                                </button>
                                                <button type="button"
                                                        onclick="isiTemplateBalasan({{ $u->id }}, 'Senang alatnya bisa menemani perjalanan dengan baik! Semoga sehat selalu dan sampai jumpa di trip selanjutnya.')"
                                                        class="px-2.5 py-1 rounded-2xl bg-slate-100 hover:bg-rimba-soft hover:text-rimba-primary text-[11px] font-semibold text-slate-600 transition cursor-pointer">
                                                    + Sampai jumpa lagi
                                                </button>
                                            </div>

                                            <textarea id="textarea-balasan-{{ $u->id }}"
                                                      name="balasan_owner"
                                                      rows="3"
                                                      maxlength="1000"
                                                      required
                                                      placeholder="Tulis balasan yang sopan dan membantu..."
                                                      class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white p-3 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-primary/30 focus:border-rimba-primary transition">{{ $formOpenOnError ? old('balasan_owner') : ($u->balasan_clean ?? '') }}</textarea>
                                        </div>

                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button"
                                                    onclick="toggleReplyForm({{ $u->id }}, false)"
                                                    class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition cursor-pointer">
                                                Batal
                                            </button>
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                                {{ $u->sudah_dibalas ? 'Simpan Perubahan' : 'Kirim Balasan' }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    @if ($ulasanList->hasPages())
                        <div class="pt-2">
                            {{ $ulasanList->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function toggleReplyForm(id, show) {
        const form    = document.getElementById(`balasan-form-${id}`);
        const trigger = document.getElementById(`balasan-trigger-${id}`);
        const view    = document.getElementById(`balasan-view-${id}`);

        if (form) form.classList.toggle('hidden', !show);
        if (trigger) trigger.classList.toggle('hidden', show);
        if (view) view.classList.toggle('hidden', show);

        if (show) {
            const ta = document.getElementById(`textarea-balasan-${id}`);
            if (ta) {
                ta.focus();
                ta.setSelectionRange(ta.value.length, ta.value.length);
            }
        }
    }

    function isiTemplateBalasan(id, teks) {
        const ta = document.getElementById(`textarea-balasan-${id}`);
        if (!ta) return;
        ta.value = teks;
        ta.focus();
    }
</script>
@endpush
