<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RimbaRent — Sewa Alat Outdoor & Camping Terdekat</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-rimbarent.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            dark: '#163524',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F6F4E8',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased selection:bg-rimba-coral selection:text-white">

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-50 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0 group">
                    <img 
                        src="{{ asset('images/logo-rimbarent.png') }}" 
                        alt="Logo RimbaRent" 
                        class="w-10 h-10 rounded-full object-cover shadow-md border-2 border-white/25 group-hover:scale-105 transition-transform bg-rimba-cream"
                    >
                    <div>
                        <span class="block text-white font-extrabold text-lg tracking-tight leading-none">RimbaRent</span>
                        <span class="block text-[10px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">Sewa Alat Outdoor</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/15 transition cursor-pointer border border-white/10 max-w-xs" onclick="toggleLocationModal()">
                    <svg class="w-4 h-4 text-rimba-coral shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-left min-w-0">
                        <p id="locationStatusLabel" class="text-[10px] text-emerald-200/80 leading-none">Mendeteksi lokasi...</p>
                        <p class="text-xs font-bold text-white mt-0.5 flex items-center gap-1">
                            <span id="selectedLocation" class="truncate">Mencari GPS...</span>
                            <svg class="w-3.5 h-3.5 text-emerald-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </p>
                    </div>
                </div>

                <div class="flex-1 max-w-xl hidden sm:block">
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="searchInput"
                            onkeyup="filterMitra()"
                            placeholder="Cari tenda, carrier, atau nama rental outdoor..." 
                            class="w-full h-11 pl-4 pr-12 rounded-xl bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner"
                        >
                        <button type="button" onclick="filterMitra()" class="absolute right-1.5 w-8 h-8 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white flex items-center justify-center transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}" 
                       class="relative p-2 text-white hover:text-emerald-200 transition" title="Keranjang Sewa">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="navCartBadge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold flex items-center justify-center shadow-xs">
                            0
                        </span>
                    </a>

                    @if(Auth::check())
                        <div class="h-7 w-px bg-white/15"></div>

                        <div class="relative group">
                            <button type="button" class="flex items-center gap-2.5 text-left focus:outline-none cursor-pointer py-1">
                                <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>

                                <div class="hidden sm:block">
                                    <p class="text-xs font-extrabold text-white leading-tight">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] font-medium text-emerald-300/90 leading-tight mt-0.5">Identitas Terverifikasi</p>
                                </div>

                                <svg class="w-3.5 h-3.5 text-emerald-200/80 ml-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div class="hidden group-hover:block absolute right-0 mt-1 w-48 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-xs">
                                <a href="{{ route('halaman.keranjang') }}" class="block px-4 py-2.5 font-bold text-slate-700 hover:bg-rimba-soft hover:text-rimba-primary transition">
                                    Keranjang Sewa Saya
                                </a>
                                <a href="{{ route('halaman.pembayaran') }}" class="block px-4 py-2.5 font-bold text-slate-700 hover:bg-rimba-soft hover:text-rimba-primary transition">
                                    Lanjut Pembayaran
                                </a>
                                <div class="my-1 border-t border-slate-100"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                        Keluar (Logout)
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('halaman.login') }}" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white border border-white/25 hover:bg-white/10 transition">
                            Masuk
                        </a>
                        <a href="{{ route('halaman.registrasi') }}" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-rimba-coral hover:bg-rimba-coralHover shadow-md shadow-rimba-coral/25 transition">
                            Daftar
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </header>

    <!-- ================= HERO SECTION ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-6">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-8 sm:p-12 lg:p-14 shadow-xl">
            <div class="hidden lg:block absolute right-0 bottom-0 w-[460px] h-full pointer-events-none select-none">
                <svg viewBox="0 0 460 360" fill="none" class="w-full h-full object-cover">
                    <circle cx="340" cy="72" r="24" fill="#FEF3C7" fill-opacity="0.15"/>
                    <path d="M90 360L235 125L380 360H90Z" fill="#235139"/>
                    <path d="M230 360L355 150L480 360H230Z" fill="#183A28"/>
                    <path d="M250 325L315 215L380 325H250Z" fill="#DC765B"/>
                    <path d="M315 215L380 325H338L315 215Z" fill="#B85A41"/>
                    <path d="M294 325L315 262L336 325H294Z" fill="#132E20"/>
                    <rect x="60" y="325" width="400" height="35" fill="#122B1E"/>
                </svg>
            </div>

            <div class="relative z-10 max-w-xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-emerald-200 text-xs font-semibold mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Platform Sewa Perlengkapan Outdoor Terverifikasi
                </span>
                
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-[1.15]">
                    Jelajahi Alam Tanpa Ribet Beli Alat!
                </h1>
                
                <p class="mt-4 text-sm sm:text-base text-emerald-100/85 leading-relaxed">
                    Pilih mitra rental outdoor terdekat dari lokasimu, cek ketersediaan stok secara real-time, dan langsung angkut perlengkapan camping terbaik.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#katalog-mitra" class="px-6 py-3.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-sm font-bold shadow-lg shadow-rimba-coral/30 transition transform hover:-translate-y-0.5">
                        Jelajahi Rental Terdekat
                    </a>

                    @if(!Auth::check())
                        <a href="{{ route('halaman.registrasi.owner') }}" class="px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 text-white text-xs sm:text-sm font-bold transition">
                            Daftar Sebagai Mitra Toko
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ================= KATALOG REKOMENDASI MITRA RENTAL ================= -->
    <main id="katalog-mitra" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">

        <!-- ================= IKLAN UTAMA FULL-WIDTH ================= -->
        <div class="mb-8 w-full">
            <div class="group relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 shadow-lg hover:shadow-xl transition-all duration-300 grid grid-cols-1 lg:grid-cols-12">
                
                <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between bg-gradient-to-br from-white via-white to-rimba-soft/60">
                    <div>
                        <div class="flex items-center gap-2 mb-2.5">
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold uppercase tracking-wider">
                                ★ Iklan Utama
                            </span>
                            <span class="text-xs font-bold text-rimba-primary">
                                • Info Sewa Outdoor
                            </span>
                        </div>

                        <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            Sewa Paket Camping 3 Hari, <span class="text-rimba-coral">Bonus Headlamp & Matras!</span>
                        </h3>

                        <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed max-w-2xl">
                            Berlaku untuk ambil langsung di toko mitra terverifikasi RimbaRent selama kuota promo tersedia.
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs font-bold text-emerald-700">
                            ✓ Ambil di Toko Gratis • Unit Tercek
                        </span>

                        <a href="#mitraGrid" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-xs transition">
                            <span>Jelajahi Mitra</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 relative min-h-[190px] sm:min-h-[220px] bg-rimba-dark overflow-hidden">
                    <img 
                        src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=900&q=80" 
                        alt="Promo Camping RimbaRent" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 opacity-90"
                    >
                    <div class="absolute inset-0 bg-gradient-to-t from-rimba-dark/80 via-rimba-dark/20 to-transparent"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <span class="inline-block px-2.5 py-0.5 rounded-md bg-rimba-coral text-[10px] font-extrabold uppercase">
                            Paket Lengkap
                        </span>
                        <p class="text-xs font-bold text-white/95 mt-1 leading-tight">
                            Tenda • Carrier • Alat Masak
                        </p>
                    </div>
                </div>

            </div>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Rekomendasi Mitra Rental di Sekitarmu
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Jarak rute jalan raya dihitung otomatis dari <span id="areaLabel" class="font-bold text-rimba-primary">lokasi kamu</span>
                </p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-1" id="filterContainer">
                <button type="button" onclick="setFilter('all', this)" class="filter-btn active px-4 py-2 rounded-full text-xs font-bold bg-rimba-primary text-white shadow-sm transition shrink-0 cursor-pointer">
                    Terdekat Otomatis
                </button>
                <button type="button" onclick="setFilter('terdekat', this)" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 hover:bg-rimba-soft border border-slate-200/80 transition shrink-0 cursor-pointer">
                    Radius &lt; 15 km
                </button>
                <button type="button" onclick="setFilter('rating', this)" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 hover:bg-rimba-soft border border-slate-200/80 transition shrink-0 cursor-pointer">
                    Rating 4.8+
                </button>
                <button type="button" onclick="setFilter('24jam', this)" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 hover:bg-rimba-soft border border-slate-200/80 transition shrink-0 cursor-pointer">
                    Buka 24 Jam
                </button>
                <button type="button" onclick="setFilter('populer', this)" class="filter-btn px-4 py-2 rounded-full text-xs font-semibold bg-white text-slate-600 hover:bg-rimba-soft border border-slate-200/80 transition shrink-0 cursor-pointer">
                    Terpopuler
                </button>
            </div>
        </div>

        <div id="mitraGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"></div>

        <div id="emptyState" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200/70">
            <p class="text-base font-bold text-slate-800">Mitra rental atau alat tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci lain atau ubah filter pencarianmu.</p>
            <button type="button" onclick="resetFilters()" class="mt-4 px-5 py-2.5 rounded-xl bg-rimba-primary text-white text-xs font-bold hover:bg-rimba-dark transition cursor-pointer">
                Reset Pencarian
            </button>
        </div>
    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-white border-t border-slate-200/80 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('images/logo-rimbarent.png') }}" alt="Logo RimbaRent" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                <span class="font-extrabold text-slate-900 text-sm">RimbaRent</span>
                <span class="text-xs text-slate-400">• Platform Sewa Alat Outdoor</span>
            </div>
            <p class="text-xs text-slate-500">© 2026 RimbaRent Indonesia. Jelajahi alam dengan aman dan nyaman.</p>
        </div>
    </footer>

    <!-- ================= MODAL LOKASI ================= -->
    <div id="locationModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-900">Atur Lokasi Kamu</h3>
                <button type="button" onclick="toggleLocationModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 text-sm font-bold cursor-pointer">✕</button>
            </div>

            <button type="button" onclick="detectUserLocation(true)" class="w-full mb-4 px-4 py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs sm:text-sm font-bold flex items-center justify-center gap-2 shadow-sm transition cursor-pointer">
                <svg class="w-4 h-4 text-rimba-coral" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                </svg>
                <span>Gunakan Lokasi GPS Saya Sekarang</span>
            </button>

            <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Atau Pilih Wilayah Manual</p>
            <div class="space-y-2">
                <button type="button" onclick="selectManualCoords('Buahbatu / Bojongsoang, Bandung', 'Buahbatu, Bandung', -6.9875, 107.6705)" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-rimba-soft text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200 flex justify-between items-center cursor-pointer">
                    <span>Buahbatu / Bojongsoang, Bandung</span>
                    <span class="text-[11px] text-emerald-600 font-bold">Pilih</span>
                </button>
                <button type="button" onclick="selectManualCoords('Coblong / Dago, Bandung', 'Coblong, Bandung', -6.8898, 107.6143)" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-rimba-soft text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200 flex justify-between items-center cursor-pointer">
                    <span>Coblong / Dago, Bandung</span>
                    <span class="text-[11px] text-emerald-600 font-bold">Pilih</span>
                </button>
                <button type="button" onclick="selectManualCoords('Lembang, Bandung Barat', 'Lembang, Bandung Barat', -6.8115, 107.6175)" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-rimba-soft text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200 flex justify-between items-center cursor-pointer">
                    <span>Lembang, Bandung Barat</span>
                    <span class="text-[11px] text-emerald-600 font-bold">Pilih</span>
                </button>
                <button type="button" onclick="selectManualCoords('Ciamis, Jawa Barat', 'Ciamis, Jawa Barat', -7.3274, 108.3531)" class="w-full text-left px-4 py-2.5 rounded-xl hover:bg-rimba-soft text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200 flex justify-between items-center cursor-pointer">
                    <span>Ciamis, Jawa Barat</span>
                    <span class="text-[11px] text-emerald-600 font-bold">Pilih</span>
                </button>
            </div>
        </div>
    </div>

    <script>
        let userLat = -6.9875;
        let userLng = 107.6705;

        const mitras = [
            { id: 4, nama: "Jejak Rimba Equip", inisial: "JR", rating: 4.9, ulasan: 412, lokasi: "Buah Batu, Kota Bandung", lat: -6.9532, lng: 107.6389, status: "Buka", buka24Jam: true, populer: true, spesialis: "Paket Camping Keluarga, Flysheet, Kursi Lipat", hargaMulai: "15.000", bannerTheme: "from-[#1B3E2B] to-[#2E6446]" },
            { id: 1, nama: "Rimba Adventure Bandung", inisial: "R", rating: 4.9, ulasan: 340, lokasi: "Coblong, Kota Bandung", lat: -6.8898, lng: 107.6143, status: "Buka", buka24Jam: false, populer: true, spesialis: "Tenda Dome, Carrier, Sleeping Bag", hargaMulai: "15.000", bannerTheme: "from-[#163524] to-[#28593E]" },
            { id: 6, nama: "Nusantara Gear Rental", inisial: "NG", rating: 4.8, ulasan: 276, lokasi: "Sukajadi, Kota Bandung", lat: -6.8879, lng: 107.5961, status: "Buka", buka24Jam: false, populer: true, spesialis: "Carrier 60L, Nesting Set, Lampu Tenda", hargaMulai: "15.000", bannerTheme: "from-[#193A28] to-[#2B5D41]" },
            { id: 3, nama: "Basecamp Camp & Hike", inisial: "BC", rating: 4.7, ulasan: 189, lokasi: "Dago Atas, Kota Bandung", lat: -6.8685, lng: 107.6215, status: "Tutup", buka24Jam: false, populer: false, spesialis: "Sepatu Gunung, Jaket Waterproof, Headlamp", hargaMulai: "15.000", bannerTheme: "from-[#142F21] to-[#234C36]" },
            { id: 2, nama: "Puncak Gear Outdoor", inisial: "PG", rating: 4.8, ulasan: 215, lokasi: "Lembang, Bandung Barat", lat: -6.8115, lng: 107.6175, status: "Buka", buka24Jam: true, populer: true, spesialis: "Tenda Kapasitas 4P–6P, Kompor, Tracking Pole", hargaMulai: "15.000", bannerTheme: "from-[#1E4430] to-[#326B4D]" },
            { id: 5, nama: "Ciwidey Trekking Hub", inisial: "CT", rating: 4.6, ulasan: 128, lokasi: "Ciwidey, Kab. Bandung", lat: -7.0942, lng: 107.4453, status: "Buka", buka24Jam: false, populer: false, spesialis: "Tenda Ultralight, Sleeping Bag Polar, Matras", hargaMulai: "15.000", bannerTheme: "from-[#163524] to-[#27563C]" },
            { id: 7, nama: "Rinjani Basecamp Rental", inisial: "RB", rating: 4.8, ulasan: 194, lokasi: "Antapani, Kota Bandung", lat: -6.9154, lng: 107.6612, status: "Buka", buka24Jam: false, populer: true, spesialis: "Paket Tektok, Daypack 30L, Trekking Pole", hargaMulai: "15.000", bannerTheme: "from-[#1B3E2B] to-[#2E6446]" },
            { id: 8, nama: "Sunda Camp Supply", inisial: "SC", rating: 4.7, ulasan: 156, lokasi: "Cibiru, Kota Bandung", lat: -6.9218, lng: 107.7215, status: "Buka", buka24Jam: true, populer: false, spesialis: "Kompor Windproof, Grill Set, Kursi Lipat", hargaMulai: "15.000", bannerTheme: "from-[#142F21] to-[#234C36]" }
        ];

        const routeDistanceCache = {};

        function updateNavCartBadge() {
            const cart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            const badge = document.getElementById('navCartBadge');
            if (badge) badge.textContent = totalQty;
        }

        async function hitungJarakRuteAsli(lat1, lon1, lat2, lon2, mitraId) {
            const cacheKey = `${lat1.toFixed(4)},${lon1.toFixed(4)}-${mitraId}`;
            if (routeDistanceCache[cacheKey]) return routeDistanceCache[cacheKey];
            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=false`;
                const res = await fetch(url);
                const data = await res.json();
                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const kmJalanRaya = Number((data.routes[0].distance / 1000).toFixed(1));
                    routeDistanceCache[cacheKey] = kmJalanRaya;
                    return kmJalanRaya;
                }
            } catch (e) {}
            return hitungJarakHaversine(lat1, lon1, lat2, lon2);
        }

        function hitungJarakHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) + Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) * Math.sin(dLon / 2) * Math.sin(dLon / 2);
            return Number((R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a)) * 1.35).toFixed(1));
        }

        let currentFilter = 'all';

        function renderIklanSisipan(iklanKe) {
            return `
                <div class="col-span-full my-2 group relative overflow-hidden rounded-3xl bg-white border border-slate-200/90 shadow-md hover:shadow-xl transition-all duration-300 grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-8 p-6 sm:p-7 flex flex-col justify-between bg-gradient-to-r from-[#132E20] via-rimba-primary to-[#235439] text-white">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                <span class="px-2.5 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold uppercase tracking-wider">
                                    ✦ Rekomendasi Sponsor #${iklanKe}
                                </span>
                                <span class="text-[11px] font-semibold text-emerald-200/90">
                                    Booking Lebih Awal • Stok Terjamin
                                </span>
                            </div>

                            <h3 class="text-lg sm:text-xl font-extrabold tracking-tight leading-snug">
                                Rencanakan Trip Akhir Pekanmu Tanpa Takut Kehabisan Tenda & Carrier!
                            </h3>

                            <p class="text-xs sm:text-sm text-emerald-100/85 mt-1.5 max-w-2xl">
                                Semua perlengkapan di mitra RimbaRent telah melalui proses pembersihan dan cek fisik sebelum jadwal pengambilan di toko.
                            </p>
                        </div>

                        <div class="mt-5 flex flex-wrap items-center gap-3">
                            <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}" class="px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-md transition">
                                Cek Keranjang Sewa →
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-4 relative min-h-[170px] bg-rimba-dark overflow-hidden">
                        <img 
                            src="https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=800&q=80" 
                            alt="Tenda Camping Malam" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/15 to-transparent"></div>
                        <div class="absolute bottom-3.5 left-4 right-4 text-white">
                            <p class="text-xs font-extrabold">Paket Lengkap Mulai Rp 45.000/hari</p>
                            <p class="text-[11px] text-white/80 mt-0.5">Tenda Dome • Sleeping Bag • Kompor</p>
                        </div>
                    </div>
                </div>
            `;
        }

        async function renderMitras() {
            const grid = document.getElementById('mitraGrid');
            const emptyState = document.getElementById('emptyState');
            const keyword = document.getElementById('searchInput').value.toLowerCase();

            const mitrasDenganJarak = await Promise.all(
                mitras.map(async (item) => ({
                    ...item,
                    jarakDinamis: await hitungJarakRuteAsli(userLat, userLng, item.lat, item.lng, item.id)
                }))
            );

            mitrasDenganJarak.sort((a, b) => a.jarakDinamis - b.jarakDinamis);

            const filtered = mitrasDenganJarak.filter(item => {
                const matchKeyword = item.nama.toLowerCase().includes(keyword) || item.spesialis.toLowerCase().includes(keyword) || item.lokasi.toLowerCase().includes(keyword);
                if (!matchKeyword) return false;
                if (currentFilter === 'terdekat') return item.jarakDinamis <= 15;
                if (currentFilter === 'rating') return item.rating >= 4.8;
                if (currentFilter === '24jam') return item.buka24Jam;
                if (currentFilter === 'populer') return item.populer;
                return true;
            });

            if (filtered.length === 0) {
                grid.innerHTML = '';
                emptyState.classList.remove('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            let html = '';

            filtered.forEach((mitra, index) => {
                const isBuka = mitra.status === 'Buka';
                const statusBadge = isBuka 
                    ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500 text-white shadow-sm"><span class="w-1.5 h-1.5 rounded-full bg-white"></span>Buka</span>`
                    : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-800/80 text-slate-200">Tutup</span>`;
                const terdekatTag = index === 0 ? `<span class="px-2.5 py-1 rounded-lg bg-rimba-coral text-white text-[10px] font-extrabold shadow-xs">Terdekat</span>` : '';
                const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${mitra.lat},${mitra.lng}`;

                html += `
                <article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-32 bg-gradient-to-br ${mitra.bannerTheme} p-4 overflow-hidden">
                            <div class="relative z-10 flex justify-between items-start gap-2">
                                <div class="flex items-center gap-1.5">
                                    ${terdekatTag}
                                    ${mitra.buka24Jam ? '<span class="px-2.5 py-1 rounded-lg bg-white/15 text-[10px] font-bold text-emerald-100 border border-white/15">24 Jam</span>' : ''}
                                </div>
                                ${statusBadge}
                            </div>
                        </div>

                        <div class="px-5 pb-5 relative">
                            <div class="-mt-7 mb-3 flex items-end justify-between">
                                <div class="w-14 h-14 rounded-2xl bg-rimba-primary border-4 border-white text-white font-extrabold text-base flex items-center justify-center shadow-md">
                                    ${mitra.inisial}
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-700 bg-rimba-soft px-2.5 py-1 rounded-lg">
                                    ✓ Mitra Terverifikasi
                                </span>
                            </div>

                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-rimba-primary transition-colors">${mitra.nama}</h3>
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 mt-1">
                                <span class="text-amber-500 font-bold">★ ${mitra.rating}</span>
                                <span>(${mitra.ulasan} ulasan)</span>
                                <span>•</span>
                                <span class="font-bold text-rimba-coral">${mitra.jarakDinamis} km rute jalan</span>
                            </div>

                            <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs text-slate-600 truncate">${mitra.lokasi}</p>
                                    <a href="${googleMapsUrl}" target="_blank" rel="noopener" class="text-[11px] font-bold text-rimba-primary hover:underline shrink-0">Lihat Rute ↗</a>
                                </div>
                                <p class="text-[11px] text-slate-500 line-clamp-1"><span class="font-semibold text-slate-700">Alat:</span> ${mitra.spesialis}</p>
                            </div>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] text-slate-400 font-medium">Mulai dari</p>
                            <p class="text-sm font-extrabold text-slate-900">Rp ${mitra.hargaMulai} <span class="text-[11px] font-normal text-slate-500">/ hari</span></p>
                        </div>
                        <a href="/mitra/${mitra.id}/katalog" class="px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-xs transition">
                            Kunjungi Rental
                        </a>
                    </div>
                </article>`;

                // Tiap setelah 6 item munculkan iklan
                if ((index + 1) % 6 === 0 && index !== filtered.length - 1) {
                    html += renderIklanSisipan(Math.floor((index + 1) / 6));
                }
            });

            grid.innerHTML = html;
        }

        function setFilter(filter, btn) {
            currentFilter = filter;
            document.querySelectorAll('.filter-btn').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
                el.classList.add('bg-white', 'text-slate-600', 'font-semibold');
            });
            btn.classList.remove('bg-white', 'text-slate-600', 'font-semibold');
            btn.classList.add('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-sm');
            renderMitras();
        }

        function filterMitra() { renderMitras(); }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            currentFilter = 'all';
            setFilter('all', document.querySelector('.filter-btn'));
        }

        function toggleLocationModal() { document.getElementById('locationModal').classList.toggle('hidden'); }

        function selectManualCoords(fullName, shortName, lat, lng) {
            userLat = lat;
            userLng = lng;
            document.getElementById('locationStatusLabel').textContent = 'Lokasi Dipilih:';
            document.getElementById('selectedLocation').textContent = fullName;
            document.getElementById('areaLabel').textContent = shortName;
            renderMitras();
            toggleLocationModal();
        }

        function detectUserLocation(closeModalAfter = false) {
            const statusLabel = document.getElementById('locationStatusLabel');
            const locationText = document.getElementById('selectedLocation');
            const areaLabel = document.getElementById('areaLabel');

            statusLabel.textContent = 'Mendeteksi GPS...';
            locationText.textContent = 'Mencari koordinat...';

            if (!navigator.geolocation) {
                statusLabel.textContent = 'Lokasi Default:';
                locationText.textContent = 'Buahbatu, Bandung';
                areaLabel.textContent = 'Buahbatu, Bandung';
                renderMitras();
                return;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    userLat = position.coords.latitude;
                    userLng = position.coords.longitude;
                    renderMitras();
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${userLat}&lon=${userLng}&accept-language=id`);
                        const data = await response.json();
                        const addr = data.address || {};
                        const kecamatan = addr.suburb || addr.village || addr.town || addr.city_district || '';
                        const kota = addr.city || addr.county || addr.regency || addr.state || 'Jawa Barat';
                        const lokasiLengkap = kecamatan ? `${kecamatan}, ${kota}` : kota;
                        statusLabel.textContent = 'Lokasi Kamu Saat Ini:';
                        locationText.textContent = lokasiLengkap;
                        areaLabel.textContent = lokasiLengkap;
                    } catch (error) {
                        statusLabel.textContent = 'GPS Aktif:';
                        locationText.textContent = `${userLat.toFixed(4)}, ${userLng.toFixed(4)}`;
                        areaLabel.textContent = 'titik GPS kamu';
                    }
                    if (closeModalAfter) toggleLocationModal();
                },
                () => {
                    statusLabel.textContent = 'Lokasi Default:';
                    locationText.textContent = 'Buahbatu, Bandung';
                    areaLabel.textContent = 'Buahbatu, Bandung';
                    renderMitras();
                },
                { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
            );
        }

        updateNavCartBadge();
        renderMitras();
        detectUserLocation(false);
    </script>
</body>
</html>