@extends('layouts.owner')

@section('title', 'Dashboard Utama')
@section('header-title', 'Dashboard Admin Rental Alat')

@section('content')

    <!-- Judul Section -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
        <div>
            <h2 class="text-xl sm:text-2xl font-extrabold text-alpine-navy tracking-tight">Dashboard Utama</h2>
            <p class="text-xs text-slate-500 mt-0.5">Ringkasan operasional rental outdoor hari ini</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-alpine-line text-[11px] font-bold text-slate-600 w-fit">
            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
            Update Real-time
        </span>
    </div>

    <!-- Banner Sapaan Alpine Navy–Blue & Tombol Ekspor -->
    <div class="relative overflow-hidden bg-alpine-navy rounded-3xl p-6 sm:p-8 shadow-card text-white">
        <img src="{{ asset('images/hero-summit.jpg') }}" alt="Alpine Banner" class="absolute inset-0 w-full h-full object-cover object-center opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-[#06182F]/95 via-alpine-navy/85 to-alpine-blue/55"></div>

        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="space-y-2 max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-sky-100 text-[10px] font-extrabold uppercase tracking-wider backdrop-blur-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    SISTEM BERJALAN NORMAL
                </span>
                <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight pt-0.5">
                    Halo, {{ Auth::user()->name ?? 'Pak Budi' }}! Selamat Datang Kembali
                </h3>
                <p class="text-xs sm:text-sm text-slate-200/90">
                    Pantau transaksi sewa, ketersediaan alat camping, dan performa keuangan tokomu dalam satu dashboard.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                @if (Route::has('owner.alat'))
                    <a href="{{ route('owner.alat') }}" class="px-5 py-2.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs font-bold transition backdrop-blur-sm">
                        Kelola Alat
                    </a>
                @endif
                <button type="button"
                        onclick="alpineConfirm({ icon: 'question', title: 'Ekspor Ringkasan?', text: 'Laporan ringkasan operasional hari ini akan disiapkan untuk diunduh.', confirmButtonText: 'Ya, Ekspor', cancelButtonText: 'Batal' }).then(r => { if (r.isConfirmed) alpineToast('success', 'Laporan ringkasan operasional berhasil disiapkan.'); })"
                        class="px-5 py-2.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs font-extrabold shadow-lg shadow-alpine-blue/30 transition cursor-pointer flex items-center gap-2">
                    <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                    </svg>
                    <span>Ekspor</span>
                </button>
            </div>
        </div>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">

        <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card hover:border-alpine-blue/40 transition">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENDAPATAN</p>
                <span class="w-9 h-9 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-alpine-navy mt-3 tracking-tight">Rp 58.400.000</p>
            <p class="text-[11px] font-bold text-emerald-600 mt-2">↗ +18.4% bulan ini</p>
        </div>

        <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card hover:border-alpine-blue/40 transition">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ALAT DISEWAKAN</p>
                <span class="w-9 h-9 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-alpine-navy mt-3 tracking-tight">34 Unit</p>
            <p class="text-[11px] font-bold text-emerald-600 mt-2">✓ 88% Utilisasi Stok</p>
        </div>

        <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card hover:border-alpine-blue/40 transition">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PELANGGAN</p>
                <span class="w-9 h-9 rounded-full bg-alpine-ice text-alpine-blue flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-alpine-navy mt-3 tracking-tight">182 Orang</p>
            <p class="text-[11px] font-bold text-alpine-blue mt-2">+15 member baru</p>
        </div>

        <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-6 shadow-card hover:border-amber-300 transition">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PERAWATAN / RUSAK</p>
                <span class="w-9 h-9 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-alpine-navy mt-3 tracking-tight">3 Unit</p>
            <p class="text-[11px] font-bold text-amber-600 mt-2">⚠ Butuh perbaikan</p>
        </div>

    </div>

    <!-- Grafik Pendapatan & Kategori Alat -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 sm:gap-6">

        <!-- Grafik Pendapatan Bulanan (7 Kolom) -->
        <div class="lg:col-span-7 bg-white rounded-3xl border border-alpine-line p-6 shadow-card flex flex-col justify-between">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy">Grafik Pendapatan Bulanan</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Performa finansial 6 bulan terakhir (dalam Juta Rupiah)</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-alpine-ice text-alpine-blue text-[10px] font-extrabold">6 Bulan</span>
            </div>

            <div class="mt-6">
                <svg viewBox="0 0 500 170" class="w-full h-48 overflow-visible">
                    <defs>
                        <linearGradient id="alpineAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#1565D8" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#1565D8" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>

                    <!-- Garis Grid Horizontal -->
                    <line x1="20" y1="30" x2="470" y2="30" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="65" x2="470" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="100" x2="470" y2="100" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="135" x2="470" y2="135" stroke="#E2E8F0" stroke-width="1"/>

                    <!-- Area Arsir -->
                    <path d="M 30 115 C 70 100, 90 95, 115 95 C 145 95, 175 110, 205 110 C 235 110, 265 80, 295 68 C 325 56, 355 50, 385 42 C 415 34, 440 28, 460 22 L 460 135 L 30 135 Z" fill="url(#alpineAreaGrad)"/>

                    <!-- Kurva Utama -->
                    <path d="M 30 115 C 70 100, 90 95, 115 95 C 145 95, 175 110, 205 110 C 235 110, 265 80, 295 68 C 325 56, 355 50, 385 42 C 415 34, 440 28, 460 22" fill="none" stroke="#1565D8" stroke-width="3" stroke-linecap="round"/>

                    <!-- Titik Akhir (Nov) -->
                    <circle cx="460" cy="22" r="5" fill="#1565D8" stroke="#FFFFFF" stroke-width="2.5"/>

                    <!-- Label Bulan -->
                    <text x="30" y="156" text-anchor="middle" class="fill-slate-400 text-[10px] font-semibold">Jun</text>
                    <text x="115" y="156" text-anchor="middle" class="fill-slate-400 text-[10px] font-semibold">Jul</text>
                    <text x="205" y="156" text-anchor="middle" class="fill-slate-400 text-[10px] font-semibold">Agu</text>
                    <text x="295" y="156" text-anchor="middle" class="fill-slate-400 text-[10px] font-semibold">Sep</text>
                    <text x="385" y="156" text-anchor="middle" class="fill-slate-400 text-[10px] font-semibold">Okt</text>
                    <text x="460" y="156" text-anchor="middle" class="fill-slate-900 text-[10px] font-extrabold">Nov</text>
                </svg>
            </div>
        </div>

        <!-- Kategori Alat & Stok (5 Kolom) -->
        <div class="lg:col-span-5 bg-white rounded-3xl border border-alpine-line p-6 shadow-card flex flex-col justify-between">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-alpine-navy">Kategori Alat &amp; Stok</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Persentase ketersediaan unit</p>
            </div>

            <div class="space-y-5 my-auto pt-5">
                <!-- Item 1 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-alpine-navy">Tenda &amp; Camping</span>
                        <span class="font-bold text-slate-500">14/16</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-alpine-ice overflow-hidden">
                        <div class="h-full bg-alpine-blue rounded-full" style="width: 87.5%"></div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-alpine-navy">Tas &amp; Carrier</span>
                        <span class="font-bold text-slate-500">12/15</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-alpine-ice overflow-hidden">
                        <div class="h-full bg-alpine-navy rounded-full" style="width: 80%"></div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-alpine-navy">Masak &amp; Tidur</span>
                        <span class="font-bold text-slate-500">8/10</span>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-alpine-ice overflow-hidden">
                        <div class="h-full bg-sky-500 rounded-full" style="width: 80%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
