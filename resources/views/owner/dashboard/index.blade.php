@extends('layouts.owner')

@section('title', 'Dashboard Utama')
@section('header-title', 'Dashboard Admin Rental Alat')

@section('content')

    <!-- Judul Section -->
    <div>
        <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Dashboard Utama</h2>
        <p class="text-xs text-slate-500 mt-0.5">Ringkasan operasional rental outdoor hari ini</p>
    </div>

    <!-- Banner Sapaan & Tombol Ekspor -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-wrap items-center justify-between gap-4">
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[10px] font-extrabold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                SISTEM BERJALAN NORMAL
            </span>
            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 pt-1">
                Halo, {{ Auth::user()->name ?? 'Pak Budi' }}! Selamat Datang Kembali 👋
            </h3>
            <p class="text-xs text-slate-500">Selamat Datang di website</p>
        </div>

        <button type="button" onclick="alert('Mengekspor laporan ringkasan operasional hari ini...')" class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-2">
            <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
            </svg>
            <span>Ekspor</span>
        </button>
    </div>

    <!-- 4 Kartu Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        
        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENDAPATAN</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">Rp 58.400.000</p>
            <p class="text-[11px] font-bold text-emerald-600 mt-2">↗ +18.4% bulan ini</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">ALAT DISEWAKAN</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">34 Unit</p>
            <p class="text-[11px] font-bold text-emerald-600 mt-2">✓ 88% Utilisasi Stok</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PELANGGAN</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">182 Orang</p>
            <p class="text-[11px] font-bold text-emerald-600 mt-2">+15 member baru</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PERAWATAN / RUSAK</p>
            <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">3 Unit</p>
            <p class="text-[11px] font-bold text-rimba-coral mt-2">⚠ Butuh perbaikan</p>
        </div>

    </div>

    <!-- Grafik Pendapatan & Kategori Alat -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Grafik Pendapatan Bulanan (7 Kolom) -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Grafik Pendapatan Bulanan</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Performa finansial 6 bulan terakhir (dalam Juta Rupiah)</p>
            </div>

            <div class="mt-6">
                <svg viewBox="0 0 500 170" class="w-full h-44 overflow-visible">
                    <defs>
                        <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#1C422E" stop-opacity="0.18"/>
                            <stop offset="100%" stop-color="#1C422E" stop-opacity="0.0"/>
                        </linearGradient>
                    </defs>

                    <!-- Garis Grid Horizontal -->
                    <line x1="20" y1="30" x2="470" y2="30" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="65" x2="470" y2="65" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="100" x2="470" y2="100" stroke="#F1F5F9" stroke-width="1"/>
                    <line x1="20" y1="135" x2="470" y2="135" stroke="#E2E8F0" stroke-width="1"/>

                    <!-- Area Arsir -->
                    <path d="M 30 115 C 70 100, 90 95, 115 95 C 145 95, 175 110, 205 110 C 235 110, 265 80, 295 68 C 325 56, 355 50, 385 42 C 415 34, 440 28, 460 22 L 460 135 L 30 135 Z" fill="url(#areaGrad)"/>

                    <!-- Kurva Utama -->
                    <path d="M 30 115 C 70 100, 90 95, 115 95 C 145 95, 175 110, 205 110 C 235 110, 265 80, 295 68 C 325 56, 355 50, 385 42 C 415 34, 440 28, 460 22" fill="none" stroke="#1C422E" stroke-width="2.5" stroke-linecap="round"/>

                    <!-- Titik Akhir (Nov) -->
                    <circle cx="460" cy="22" r="4.5" fill="#1C422E" stroke="#FFFFFF" stroke-width="2"/>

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
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Kategori Alat & Stok</h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Persentase ketersediaan unit</p>
            </div>

            <div class="space-y-5 my-auto pt-4">
                <!-- Item 1 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">R Tenda & Camping</span>
                        <span class="font-bold text-slate-400">14/16</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-primary rounded-full" style="width: 87.5%"></div>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Tas & Carrier</span>
                        <span class="font-bold text-slate-400">12/15</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-primary rounded-full" style="width: 80%"></div>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-extrabold text-slate-800">Masak & Tidur</span>
                        <span class="font-bold text-slate-400">8/10</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full bg-rimba-coral rounded-full" style="width: 80%"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection