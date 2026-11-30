<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RimbaRent — Sewa Alat Outdoor & Camping Terdekat</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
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
                
                <!-- Brand Logo -->
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-md group-hover:scale-105 transition-transform">
                        R
                    </div>
                    <div>
                        <span class="block text-white font-extrabold text-lg tracking-tight leading-none">RimbaRent</span>
                        <span class="block text-[10px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">Sewa Alat Outdoor</span>
                    </div>
                </a>

                <!-- Pemilih Lokasi (Auto-Detect GPS + Manual) -->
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

                <!-- Search Bar Global -->
                <div class="flex-1 max-w-xl hidden sm:block">
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="searchInput"
                            onkeyup="filterMitra()"
                            placeholder="Cari tenda, carrier, atau nama rental outdoor..." 
                            class="w-full h-11 pl-4 pr-12 rounded-xl bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner"
                        >
                        <button type="button" onclick="filterMitra()" class="absolute right-1.5 w-8 h-8 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Tombol Masuk & Daftar -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('halaman.login') }}" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white border border-white/25 hover:bg-white/10 transition">
                        Masuk
                    </a>
                    <a href="{{ route('halaman.registrasi') }}" class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-white bg-rimba-coral hover:bg-rimba-coralHover shadow-md shadow-rimba-coral/25 transition">
                        Daftar
                    </a>
                </div>

            </div>
        </div>
    </header>

    <!-- ================= HERO SECTION SIMPEL & MODERN ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-8">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-rimba-dark via-rimba-primary to-rimba-light p-8 sm:p-12 lg:p-14 shadow-xl">
            
            <!-- Ilustrasi Gunung & Tenda Minimalis -->
            <div class="hidden lg:block absolute right-0 bottom-0 w-[460px] h-full pointer-events-none select-none">
                <svg viewBox="0 0 460 360" fill="none" class="w-full h-full object-cover">
                    <circle cx="340" cy="72" r="24" fill="#FEF3C7" fill-opacity="0.15"/>
                    <path d="M342 58C333.5 58 327 64.5 327 73C327 81.5 333.5 88 342 88C345.5 88 348.7 86.8 351.2 84.8C344.8 84.2 339.8 78.8 339.8 72.2C339.8 66.4 343.6 61.5 348.9 59.9C346.8 58.7 344.5 58 342 58Z" fill="#FDE68A" fill-opacity="0.7"/>
                    <circle cx="240" cy="65" r="2" fill="#FFFFFF" fill-opacity="0.4"/>
                    <circle cx="290" cy="110" r="1.5" fill="#FFFFFF" fill-opacity="0.3"/>
                    <circle cx="395" cy="105" r="2" fill="#FFFFFF" fill-opacity="0.4"/>
                    
                    <path d="M90 360L235 125L380 360H90Z" fill="#235139"/>
                    <path d="M230 360L355 150L480 360H230Z" fill="#183A28"/>
                    
                    <path d="M135 280L155 235L175 280H135Z" fill="#132E20"/>
                    <path d="M130 315L155 260L180 315H130Z" fill="#132E20"/>
                    <rect x="152" y="315" width="6" height="25" fill="#132E20"/>

                    <path d="M250 325L315 215L380 325H250Z" fill="#DC765B"/>
                    <path d="M315 215L380 325H338L315 215Z" fill="#B85A41"/>
                    <path d="M294 325L315 262L336 325H294Z" fill="#132E20"/>
                    
                    <path d="M214 322C214 313 221 306 221 306C221 306 228 313 228 322C228 326 225 329 221 329C217 329 214 326 214 322Z" fill="#F59E0B"/>
                    <path d="M218 323C218 318 221 314 221 314C221 314 224 318 224 323C224 325.5 222.5 327 221 327C219.5 327 218 325.5 218 323Z" fill="#FEF08A"/>
                    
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

                    <a href="{{ route('halaman.registrasi.owner') }}" class="px-5 py-3.5 rounded-xl bg-white/10 hover:bg-white/15 backdrop-blur-sm border border-white/20 text-white text-xs sm:text-sm font-bold transition">
                        Daftar Sebagai Mitra Toko
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ================= KATALOG REKOMENDASI MITRA RENTAL ================= -->
    <main id="katalog-mitra" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        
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

    <!-- ================= FOOTER SIMPEL ================= -->
    <footer class="bg-white border-t border-slate-200/80 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rimba-primary text-white font-extrabold text-sm flex items-center justify-center">R</div>
                <span class="font-extrabold text-slate-900 text-sm">RimbaRent</span>
                <span class="text-xs text-slate-400">• Platform Sewa Alat Outdoor</span>
            </div>
            <p class="text-xs text-slate-500">© 2026 RimbaRent Indonesia. Jelajahi alam dengan aman dan nyaman.</p>
        </div>
    </footer>

    <!-- ================= MODAL PILIH & DETEKSI LOKASI ================= -->
    <div id="locationModal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-slate-900">Atur Lokasi Kamu</h3>
                <button type="button" onclick="toggleLocationModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-500 text-sm font-bold cursor-pointer">✕</button>
            </div>

            <!-- Tombol Deteksi Otomatis GPS -->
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
            {
                id: 4,
                nama: "Jejak Rimba Equip",
                inisial: "JR",
                rating: 4.9,
                ulasan: 412,
                lokasi: "Buah Batu, Kota Bandung",
                lat: -6.9532,
                lng: 107.6389,
                status: "Buka",
                buka24Jam: true,
                populer: true,
                spesialis: "Paket Camping Keluarga, Flysheet, Kursi Lipat",
                hargaMulai: "15.000",
                bannerTheme: "from-[#1B3E2B] to-[#2E6446]"
            },
            {
                id: 1,
                nama: "Rimba Adventure Bandung",
                inisial: "R",
                rating: 4.9,
                ulasan: 340,
                lokasi: "Coblong, Kota Bandung",
                lat: -6.8898,
                lng: 107.6143,
                status: "Buka",
                buka24Jam: false,
                populer: true,
                spesialis: "Tenda Dome, Carrier, Sleeping Bag",
                hargaMulai: "15.000",
                bannerTheme: "from-[#163524] to-[#28593E]"
            },
            {
                id: 6,
                nama: "Nusantara Gear Rental",
                inisial: "NG",
                rating: 4.8,
                ulasan: 276,
                lokasi: "Sukajadi, Kota Bandung",
                lat: -6.8879,
                lng: 107.5961,
                status: "Buka",
                buka24Jam: false,
                populer: true,
                spesialis: "Carrier 60L, Nesting Set, Lampu Tenda",
                hargaMulai: "15.000",
                bannerTheme: "from-[#193A28] to-[#2B5D41]"
            },
            {
                id: 3,
                nama: "Basecamp Camp & Hike",
                inisial: "BC",
                rating: 4.7,
                ulasan: 189,
                lokasi: "Dago Atas, Kota Bandung",
                lat: -6.8685,
                lng: 107.6215,
                status: "Tutup",
                buka24Jam: false,
                populer: false,
                spesialis: "Sepatu Gunung, Jaket Waterproof, Headlamp",
                hargaMulai: "15.000",
                bannerTheme: "from-[#142F21] to-[#234C36]"
            },
            {
                id: 2,
                nama: "Puncak Gear Outdoor",
                inisial: "PG",
                rating: 4.8,
                ulasan: 215,
                lokasi: "Lembang, Bandung Barat",
                lat: -6.8115,
                lng: 107.6175,
                status: "Buka",
                buka24Jam: true,
                populer: true,
                spesialis: "Tenda Kapasitas 4P–6P, Kompor, Tracking Pole",
                hargaMulai: "15.000",
                bannerTheme: "from-[#1E4430] to-[#326B4D]"
            },
            {
                id: 5,
                nama: "Ciwidey Trekking Hub",
                inisial: "CT",
                rating: 4.6,
                ulasan: 128,
                lokasi: "Ciwidey, Kab. Bandung",
                lat: -7.0942,
                lng: 107.4453,
                status: "Buka",
                buka24Jam: false,
                populer: false,
                spesialis: "Tenda Ultralight, Sleeping Bag Polar, Matras",
                hargaMulai: "15.000",
                bannerTheme: "from-[#163524] to-[#27563C]"
            }
        ];

        // Cache rute OSRM agar cepat & hemat request
        const routeDistanceCache = {};

        // Hitung jarak RUTE JALAN RAYA asli via OSRM (sesuai rute jalan Google Maps)
        async function hitungJarakRuteAsli(lat1, lon1, lat2, lon2, mitraId) {
            const cacheKey = `${lat1.toFixed(4)},${lon1.toFixed(4)}-${mitraId}`;
            if (routeDistanceCache[cacheKey]) {
                return routeDistanceCache[cacheKey];
            }

            try {
                const url = `https://router.project-osrm.org/route/v1/driving/${lon1},${lat1};${lon2},${lat2}?overview=false`;
                const res = await fetch(url);
                const data = await res.json();

                if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                    const kmJalanRaya = Number((data.routes[0].distance / 1000).toFixed(1));
                    routeDistanceCache[cacheKey] = kmJalanRaya;
                    return kmJalanRaya;
                }
            } catch (e) {
                // Fallback jika offline/timeout
            }

            return hitungJarakHaversine(lat1, lon1, lat2, lon2);
        }

        function hitungJarakHaversine(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return Number((R * c * 1.35).toFixed(1));
        }

        let currentFilter = 'all';

        async function renderMitras() {
            const grid = document.getElementById('mitraGrid');
            const emptyState = document.getElementById('emptyState');
            const keyword = document.getElementById('searchInput').value.toLowerCase();

            // Hitung jarak rute jalan raya asli untuk setiap mitra & urutkan terdekat
            const mitrasDenganJarak = await Promise.all(
                mitras.map(async (item) => ({
                    ...item,
                    jarakDinamis: await hitungJarakRuteAsli(userLat, userLng, item.lat, item.lng, item.id)
                }))
            );

            mitrasDenganJarak.sort((a, b) => a.jarakDinamis - b.jarakDinamis);

            const filtered = mitrasDenganJarak.filter(item => {
                const matchKeyword = item.nama.toLowerCase().includes(keyword) || 
                                     item.spesialis.toLowerCase().includes(keyword) ||
                                     item.lokasi.toLowerCase().includes(keyword);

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
            grid.innerHTML = filtered.map((mitra, index) => {
                const isBuka = mitra.status === 'Buka';
                const statusBadge = isBuka 
                    ? `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500 text-white shadow-sm"><span class="w-1.5 h-1.5 rounded-full bg-white"></span>Buka</span>`
                    : `<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-slate-800/80 text-slate-200">Tutup</span>`;

                const terdekatTag = index === 0
                    ? `<span class="px-2.5 py-1 rounded-lg bg-rimba-coral text-white text-[10px] font-extrabold shadow-xs">Terdekat</span>`
                    : '';

                const googleMapsUrl = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${mitra.lat},${mitra.lng}`;

                return `
                <article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-32 bg-gradient-to-br ${mitra.bannerTheme} p-4 overflow-hidden">
                            <svg viewBox="0 0 240 120" fill="none" class="absolute right-2 bottom-0 w-44 h-28 opacity-90 group-hover:scale-105 transition-transform duration-500">
                                <path d="M40 120L105 30L170 120H40Z" fill="#235139"/>
                                <path d="M105 120L160 45L215 120H105Z" fill="#143021"/>
                                <path d="M125 110L160 55L195 110H125Z" fill="#DC765B"/>
                                <path d="M148 110L160 76L172 110H148Z" fill="#11271B"/>
                            </svg>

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

                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-rimba-primary transition-colors">
                                ${mitra.nama}
                            </h3>
                            
                            <div class="flex items-center gap-1.5 text-xs text-slate-500 mt-1">
                                <span class="text-amber-500 font-bold">★ ${mitra.rating}</span>
                                <span>(${mitra.ulasan} ulasan)</span>
                                <span>•</span>
                                <span class="font-bold text-rimba-coral">${mitra.jarakDinamis} km rute jalan</span>
                            </div>

                            <div class="mt-3 pt-3 border-t border-slate-100 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs text-slate-600 flex items-center gap-1.5 truncate">
                                        <svg class="w-3.5 h-3.5 text-rimba-coral shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span class="truncate">${mitra.lokasi}</span>
                                    </p>
                                    <a href="${googleMapsUrl}" target="_blank" rel="noopener" class="text-[11px] font-bold text-rimba-primary hover:underline shrink-0">
                                        Lihat Rute ↗
                                    </a>
                                </div>
                                <p class="text-[11px] text-slate-500 line-clamp-1">
                                    <span class="font-semibold text-slate-700">Alat:</span> ${mitra.spesialis}
                                </p>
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
                </article>
                `;
            }).join('');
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

        function filterMitra() {
            renderMitras();
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            currentFilter = 'all';
            const firstBtn = document.querySelector('.filter-btn');
            setFilter('all', firstBtn);
        }

        function toggleLocationModal() {
            document.getElementById('locationModal').classList.toggle('hidden');
        }

        function selectManualCoords(fullName, shortName, lat, lng) {
            userLat = lat;
            userLng = lng;
            document.getElementById('locationStatusLabel').textContent = 'Lokasi Dipilih:';
            document.getElementById('selectedLocation').textContent = fullName;
            document.getElementById('areaLabel').textContent = shortName;
            renderMitras();
            toggleLocationModal();
        }

        // ================= DETEKSI LOKASI GPS + HITUNG RUTE JALAN ASLI =================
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

                    // Langsung hitung jarak rute jalan raya asli dari koordinat GPS user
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

                    if (closeModalAfter) {
                        toggleLocationModal();
                    }
                },
                () => {
                    statusLabel.textContent = 'Lokasi Default:';
                    locationText.textContent = 'Buahbatu, Bandung';
                    areaLabel.textContent = 'Buahbatu, Bandung';
                    renderMitras();
                    if (closeModalAfter) {
                        alert('Izin lokasi browser belum aktif. Aktifkan izin Location di ikon sebelah kiri URL browser.');
                    }
                },
                {
                    enableHighAccuracy: true,
                    timeout: 8000,
                    maximumAge: 0
                }
            );
        }

        renderMitras();
        detectUserLocation(false);
    </script>
</body>
</html>