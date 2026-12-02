<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat & Paket Camping — RimbaRent</title>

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
                            dark: '#122B1E',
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
<body class="bg-rimba-cream text-slate-800 antialiased selection:bg-rimba-coral selection:text-white pb-28">

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Kiri: Kembali & Logo -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span class="hidden sm:inline">Semua Mitra</span>
                    </a>

                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-base shadow-md group-hover:scale-105 transition-transform">
                            R
                        </div>
                        <div class="hidden xs:block">
                            <span class="block text-white font-extrabold text-base tracking-tight leading-none">RimbaRent</span>
                            <span class="block text-[9px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-0.5">Katalog Mitra</span>
                        </div>
                    </a>
                </div>

                <!-- Tengah: Search Alat / Paket -->
                <div class="flex-1 max-w-lg">
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="searchKatalog"
                            onkeyup="renderAll()"
                            placeholder="Cari tenda dome, carrier 60L, paket camping, BBQ..." 
                            class="w-full h-11 pl-4 pr-11 rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner"
                        >
                        <div class="absolute right-2 w-7 h-7 rounded-lg bg-rimba-soft text-rimba-primary flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Link ke Halaman Keranjang & Masuk -->
                <div class="flex items-center gap-2.5 shrink-0">
                    <a href="{{ route('halaman.keranjang') }}" class="relative px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 flex items-center gap-2 transition">
                        <svg class="w-4 h-4 text-rimba-coral" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span class="hidden sm:inline">Keranjang</span>
                        <span id="cartBadge" class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">0</span>
                    </a>

                    <a href="{{ route('halaman.login') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-rimba-coral hover:bg-rimba-coralHover shadow-md shadow-rimba-coral/25 transition">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- ================= HERO PROFIL MITRA RENTAL ================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
            <div class="relative h-40 sm:h-48 bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light p-6 sm:p-8 flex flex-col justify-between overflow-hidden">
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/95 text-white text-xs font-bold shadow-sm backdrop-blur-xs">
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        Buka Hari Ini • 07.00 – 22.00 WIB
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-black/25 text-emerald-100 text-xs font-semibold border border-white/15 backdrop-blur-xs">
                        🛡️ Jaminan Identitas (KTP / SIM / KTM)
                    </span>
                </div>

                <svg viewBox="0 0 420 180" fill="none" class="hidden md:block absolute right-4 bottom-0 w-96 h-44 pointer-events-none select-none opacity-90">
                    <circle cx="320" cy="40" r="18" fill="#FEF3C7" fill-opacity="0.2"/>
                    <path d="M50 180L155 35L260 180H50Z" fill="#235139"/>
                    <path d="M165 180L265 45L365 180H165Z" fill="#132E20"/>
                    <path d="M210 172L265 80L320 172H210Z" fill="#DC765B"/>
                    <path d="M248 172L265 112L282 172H248Z" fill="#11271B"/>
                    <circle cx="185" cy="166" r="5" fill="#F59E0B"/>
                </svg>
            </div>

            <div class="px-6 sm:px-8 pb-7 relative">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12 relative z-10">
                        <div id="mitraInisial" class="w-24 h-24 rounded-3xl bg-rimba-primary border-4 border-white text-white font-extrabold text-3xl flex items-center justify-center shadow-xl shrink-0">
                            R
                        </div>
                        <div class="pt-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h1 id="mitraNama" class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Rimba Adventure Bandung</h1>
                                <span class="text-xs font-bold text-emerald-700 bg-rimba-soft px-3 py-1 rounded-full border border-emerald-200/60">
                                    ✓ Mitra Terverifikasi
                                </span>
                            </div>
                            <p id="mitraAlamat" class="text-xs sm:text-sm text-slate-500 mt-1.5 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-rimba-coral shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                </svg>
                                <span>Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung</span>
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-xs sm:text-sm bg-rimba-cream/80 px-5 py-3.5 rounded-2xl border border-slate-200/80 w-fit">
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Rating Toko</p>
                            <p class="font-extrabold text-slate-900 mt-0.5"><span class="text-amber-500">★ 4.9</span> <span class="text-xs font-normal text-slate-500">(340 ulasan)</span></p>
                        </div>
                        <div class="h-8 w-px bg-slate-200"></div>
                        <div>
                            <p class="text-[10px] text-slate-400 uppercase font-bold tracking-wider">Total Unit</p>
                            <p class="font-extrabold text-rimba-primary mt-0.5">48 Alat Siap Sewa</p>
                        </div>
                    </div>
                </div>

                <div class="mt-7 pt-5 border-t border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="inline-flex items-center gap-1.5 bg-rimba-cream p-1.5 rounded-2xl border border-slate-200/70 w-fit">
                        <button type="button" id="tabBtnAll" onclick="switchMainTab('all')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold bg-rimba-primary text-white shadow-xs transition cursor-pointer">
                            Semua Katalog
                        </button>
                        <button type="button" id="tabBtnPaket" onclick="switchMainTab('paket')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-rimba-primary flex items-center gap-1.5 transition cursor-pointer">
                            <span>🔥 Paket Camping</span>
                            <span class="px-2 py-0.5 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold">Hemat 25%</span>
                        </button>
                        <button type="button" id="tabBtnAlat" onclick="switchMainTab('alat')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-rimba-primary transition cursor-pointer">
                            Alat Satuan
                        </button>
                    </div>

                    <div class="flex flex-wrap items-center gap-2" id="subCategoryBar">
                        <button type="button" onclick="setKategori('semua', this)" class="kat-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-rimba-soft text-rimba-primary border border-rimba-primary/25 cursor-pointer">Semua</button>
                        <button type="button" onclick="setKategori('tenda', this)" class="kat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 cursor-pointer">⛺ Tenda & Shelter</button>
                        <button type="button" onclick="setKategori('tas', this)" class="kat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 cursor-pointer">🎒 Carrier & Daypack</button>
                        <button type="button" onclick="setKategori('tidur', this)" class="kat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 cursor-pointer">🛌 Sleeping Gear</button>
                        <button type="button" onclick="setKategori('masak', this)" class="kat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white text-slate-600 border border-slate-200 hover:bg-slate-50 cursor-pointer">🔥 Masak & BBQ</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= SECTION 1: PAKET CAMPING & BUNDLING ================= -->
    <section id="sectionPaket" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-coral/15 text-rimba-coral text-[11px] font-extrabold uppercase tracking-wider mb-2">
                ✨ Rekomendasi Hemat
            </span>
            <h2 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Paket Camping, Pendakian & BBQ Lengkap
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Tinggal angkut! Semua perlengkapan sudah dikemas per paket dengan harga jauh lebih hemat dibanding sewa satuan.
            </p>
        </div>

        <div id="paketGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"></div>
    </section>

    <!-- ================= SECTION 2: KATALOG ALAT SATUAN ================= -->
    <section id="sectionAlat" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14">
        <div class="mb-6">
            <h2 class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tracking-tight">
                Katalog Perlengkapan Satuan
            </h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pilih satuan perlengkapan tambahan sesuai kebutuhan perjalananmu.
            </p>
        </div>

        <div id="alatGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>

        <div id="emptyState" class="hidden text-center py-16 bg-white rounded-3xl border border-slate-200/70 mt-4">
            <p class="text-base font-bold text-slate-800">Perlengkapan atau paket tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain atau klik tombol reset filter.</p>
            <button type="button" onclick="resetKatalog()" class="mt-4 px-5 py-2.5 rounded-xl bg-rimba-primary text-white text-xs font-bold hover:bg-rimba-dark transition cursor-pointer">
                Tampilkan Semua
            </button>
        </div>
    </section>

    <!-- ================= FLOATING LINK KE HALAMAN KERANJANG ================= -->
    <div id="floatingCartBar" class="hidden fixed bottom-5 left-1/2 -translate-x-1/2 z-30 w-[92%] max-w-2xl bg-rimba-dark/95 backdrop-blur-md text-white px-5 py-3.5 rounded-2xl shadow-2xl border border-white/15 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center font-extrabold text-sm" id="floatingQty">0</div>
            <div>
                <p class="text-[11px] text-emerald-200/80">Tarif Sewa per Hari (24 Jam)</p>
                <p class="text-sm sm:text-base font-extrabold" id="floatingTotal">Rp 0 <span class="text-xs font-normal text-emerald-200">/ hari</span></p>
            </div>
        </div>
        <a href="{{ route('halaman.keranjang') }}" class="px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs sm:text-sm font-bold shadow-md transition">
            Buka Halaman Keranjang →
        </a>
    </div>

    <!-- ================= MODAL DETAIL PAKET / ALAT ================= -->
    <div id="detailModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-slate-100">
            <div class="relative h-60 bg-slate-100">
                <img id="modalImg" src="" alt="Preview Alat" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>
                <button type="button" onclick="closeDetailModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-900/75 hover:bg-slate-900 text-white flex items-center justify-center text-sm font-bold cursor-pointer">✕</button>
                <span id="modalBadge" class="absolute bottom-4 left-4 px-3.5 py-1 rounded-full bg-rimba-coral text-white text-xs font-extrabold shadow-md"></span>
            </div>
            <div class="p-6 sm:p-7">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 id="modalTitle" class="text-lg sm:text-xl font-extrabold text-slate-900 leading-snug"></h3>
                        <p id="modalSubtitle" class="text-xs text-slate-500 mt-1"></p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-lg font-extrabold text-rimba-primary" id="modalPrice"></p>
                        <p class="text-[11px] text-slate-400">per hari (24 jam)</p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-800 mb-2.5">Kelengkapan & Spesifikasi Alat:</p>
                    <ul id="modalSpecs" class="space-y-2 text-xs text-slate-600"></ul>
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <button type="button" onclick="closeDetailModal()" class="px-4 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition cursor-pointer">
                        Tutup
                    </button>
                    <button type="button" id="modalAddBtn" class="flex-1 py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs sm:text-sm font-bold shadow-md transition cursor-pointer">
                        + Masukkan ke Keranjang Sewa
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const mitraProfiles = {
            1: { nama: "Rimba Adventure Bandung", inisial: "R", alamat: "Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung" },
            2: { nama: "Puncak Gear Outdoor", inisial: "PG", alamat: "Jl. Raya Lembang No. 118, Bandung Barat" },
            3: { nama: "Basecamp Camp & Hike", inisial: "BC", alamat: "Jl. Ir. H. Juanda (Dago Atas), Bandung" },
            4: { nama: "Jejak Rimba Equip", inisial: "JR", alamat: "Jl. Buah Batu No. 210, Kota Bandung" },
            5: { nama: "Ciwidey Trekking Hub", inisial: "CT", alamat: "Jl. Raya Ciwidey KM 28, Kab. Bandung" },
            6: { nama: "Nusantara Gear Rental", inisial: "NG", alamat: "Jl. Sukajadi No. 89, Kota Bandung" }
        };

        const currentMitraId = {{ $mitraId ?? 1 }};
        const activeMitra = mitraProfiles[currentMitraId] || mitraProfiles[1];
        document.getElementById('mitraNama').textContent = activeMitra.nama;
        document.getElementById('mitraInisial').textContent = activeMitra.inisial;
        document.querySelector('#mitraAlamat span').textContent = activeMitra.alamat;

        const pakets = [
            {
                id: 'pkt-1',
                nama: "Paket Camping Berdua (2 Orang)",
                kategoriLabel: "Terlaris • 2 Orang",
                diskonBadge: "Hemat 25%",
                harga: 75000,
                hargaCoret: 100000,
                stok: 6,
                foto: "https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=800&q=80",
                isiPaket: [
                    "1x Tenda Dome 2-3P Double Layer Waterproof",
                    "2x Sleeping Bag Polar Tebal & Wangi",
                    "2x Matras Spons Gulung",
                    "1x Lampu Tenda LED + Baterai",
                    "1x Kompor Portable + Nesting Set"
                ]
            },
            {
                id: 'pkt-2',
                nama: "Paket Pendakian Gunung (Summit Trek)",
                kategoriLabel: "Pendakian • 1-2 Orang",
                diskonBadge: "Hemat 24%",
                harga: 110000,
                hargaCoret: 145000,
                stok: 4,
                foto: "https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=800&q=80",
                isiPaket: [
                    "1x Carrier 60L + Raincover Waterproof",
                    "1x Tenda Ultralight Kapasitas 2 Orang",
                    "1x Sepasang Trekking Pole Aluminium",
                    "1x Headlamp Waterproof High Lumen",
                    "1x Sleeping Bag & Matras Aluminium Foil"
                ]
            },
            {
                id: 'pkt-3',
                nama: "Paket Family Camp & BBQ (4-6 Orang)",
                kategoriLabel: "Keluarga • 4-6 Orang",
                diskonBadge: "Hemat 25%",
                harga: 165000,
                hargaCoret: 220000,
                stok: 3,
                foto: "https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=800&q=80",
                isiPaket: [
                    "1x Tenda Keluarga Kapasitas 6P + Teras Luas",
                    "1x Flysheet 3x4m + Tiang Penyangga",
                    "4x Kursi Lipat Outdoor + 1x Meja Lipat",
                    "1x Alat Panggang BBQ Grill + Penjepit",
                    "4x Sleeping Bag & 4x Matras"
                ]
            },
            {
                id: 'pkt-4',
                nama: "Paket Malam BBQ & Chill",
                kategoriLabel: "Spesial BBQ",
                diskonBadge: "Hemat 23%",
                harga: 65000,
                hargaCoret: 85000,
                stok: 8,
                foto: "https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80",
                isiPaket: [
                    "1x Grill Pan / Panggangan BBQ Stainless",
                    "1x Kompor Portable 2-in-1 Windproof",
                    "2x Kursi Lipat Camping Moon Chair",
                    "1x Meja Lipat Portable",
                    "1x Lampu Gantung Warm White"
                ]
            }
        ];

        const alats = [
            {
                id: 'alt-1',
                nama: "Tenda Dome Eiger 4P Double Layer",
                kategori: "tenda",
                kategoriText: "Tenda & Shelter",
                harga: 45000,
                stok: 5,
                foto: "https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Kapasitas maksimal 4 orang dewasa", "Bahan waterproof PU 3000mm tahan hujan lebat", "Frame fiber lentur & pasak lengkap"]
            },
            {
                id: 'alt-2',
                nama: "Carrier Osprey Atmos 65L",
                kategori: "tas",
                kategoriText: "Carrier & Daypack",
                harga: 35000,
                stok: 4,
                foto: "https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Kapasitas 65 Liter + Raincover bawaan", "Backsystem jaring anti-gerah", "Cocok untuk pendakian 2-4 hari"]
            },
            {
                id: 'alt-3',
                nama: "Sleeping Bag Mummy Polar",
                kategori: "tidur",
                kategoriText: "Sleeping Gear",
                harga: 15000,
                stok: 12,
                foto: "https://images.unsplash.com/photo-1510312305653-8ed4962ae754?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Lapisan dalam bahan polar hangat hingga suhu 5°C", "Sudah dicuci bersih & wangi (higienis)", "Ukuran ringkas masuk tas"]
            },
            {
                id: 'alt-4',
                nama: "Kompor Portable + Nesting Set",
                kategori: "masak",
                kategoriText: "Masak & BBQ",
                harga: 20000,
                stok: 9,
                foto: "https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Kompor windproof tahan angin gunung", "2 panci aluminium + 1 teko + 3 mangkuk mini", "Termasuk tas jaring penyimpanan"]
            },
            {
                id: 'alt-5',
                nama: "Tenda Ultralight 2P Alloy",
                kategori: "tenda",
                kategoriText: "Tenda & Shelter",
                harga: 40000,
                stok: 3,
                foto: "https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Berat super ringan hanya 1.6 kg", "Frame aluminium alloy kokoh", "2 pintu akses kanan-kiri"]
            },
            {
                id: 'alt-6',
                nama: "Kursi Lipat Camping Moon Chair",
                kategori: "tidur",
                kategoriText: "Sleeping Gear",
                harga: 15000,
                stok: 10,
                foto: "https://images.unsplash.com/photo-1533873984035-25970ab07461?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Rangka besi kokoh beban hingga 110 kg", "Dilengkapi kantong minuman di samping", "Sudah termasuk tas sarung"]
            },
            {
                id: 'alt-7',
                nama: "Alat Panggang BBQ Portable Set",
                kategori: "masak",
                kategoriText: "Masak & BBQ",
                harga: 25000,
                stok: 6,
                foto: "https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Jaring panggangan stainless steel food grade", "Kaki lipat praktis dibawa", "Gratis penjepit makanan"]
            },
            {
                id: 'alt-8',
                nama: "Daypack 30L Summit Pack",
                kategori: "tas",
                kategoriText: "Carrier & Daypack",
                harga: 20000,
                stok: 7,
                foto: "https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=700&q=80",
                spesifikasi: ["Cocok untuk tektok / pendakian 1 hari", "Slot khusus water bladder", "Ringan dan tahan percikan air"]
            }
        ];

        let selectedKategori = 'semua';
        let cart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function renderAll() {
            const keyword = document.getElementById('searchKatalog').value.toLowerCase();

            const paketGrid = document.getElementById('paketGrid');
            const filteredPakets = pakets.filter(p => 
                p.nama.toLowerCase().includes(keyword) || 
                p.isiPaket.some(i => i.toLowerCase().includes(keyword))
            );

            paketGrid.innerHTML = filteredPakets.map(pkt => `
                <article class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-slate-100">
                            <img src="${pkt.foto}" alt="${pkt.nama}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/15 to-transparent"></div>
                            <span class="absolute top-3 left-3 px-3 py-1 rounded-full bg-rimba-primary/90 text-white text-[10px] font-bold backdrop-blur-xs">
                                ${pkt.kategoriLabel}
                            </span>
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold shadow-sm">
                                ${pkt.diskonBadge}
                            </span>
                            <span class="absolute bottom-3 left-3.5 text-white text-[11px] font-semibold flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                Tersedia ${pkt.stok} paket
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-base font-extrabold text-slate-900 group-hover:text-rimba-primary transition-colors leading-snug">
                                ${pkt.nama}
                            </h3>
                            <ul class="mt-3 space-y-1.5 text-xs text-slate-600">
                                ${pkt.isiPaket.slice(0, 3).map(item => `
                                    <li class="flex items-start gap-2">
                                        <span class="text-emerald-600 font-bold shrink-0">✓</span>
                                        <span class="line-clamp-1">${item}</span>
                                    </li>
                                `).join('')}
                                ${pkt.isiPaket.length > 3 ? `<li class="text-[11px] font-bold text-rimba-coral pt-0.5">+ ${pkt.isiPaket.length - 3} perlengkapan lainnya</li>` : ''}
                            </ul>
                        </div>
                    </div>

                    <div class="px-5 py-4 bg-slate-50/90 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[11px] text-slate-400 line-through">${formatRupiah(pkt.hargaCoret)}</p>
                            <p class="text-base font-extrabold text-rimba-primary">${formatRupiah(pkt.harga)}<span class="text-[11px] font-normal text-slate-500">/hr</span></p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="openDetail('paket', '${pkt.id}')" class="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700 transition cursor-pointer">
                                Detail
                            </button>
                            <button type="button" onclick="addToCart('${pkt.id}', '${pkt.nama}', ${pkt.harga}, '${pkt.foto}', 'Paket Bundling')" class="px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-xs transition cursor-pointer">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </article>
            `).join('');

            const alatGrid = document.getElementById('alatGrid');
            const filteredAlats = alats.filter(a => {
                const matchKat = selectedKategori === 'semua' || a.kategori === selectedKategori;
                const matchKey = a.nama.toLowerCase().includes(keyword) || a.kategoriText.toLowerCase().includes(keyword);
                return matchKat && matchKey;
            });

            alatGrid.innerHTML = filteredAlats.map(alt => `
                <article class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="relative h-48 overflow-hidden bg-slate-100">
                            <img src="${alt.foto}" alt="${alt.nama}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent"></div>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-[10px] font-bold backdrop-blur-xs">
                                ${alt.kategoriText}
                            </span>
                            <span class="absolute bottom-3 left-3 px-2.5 py-0.5 rounded-full bg-emerald-500 text-white text-[10px] font-bold shadow-xs">
                                Stok: ${alt.stok} unit
                            </span>
                        </div>

                        <div class="p-5">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 line-clamp-2 group-hover:text-rimba-primary transition-colors">
                                ${alt.nama}
                            </h3>
                            <p class="text-xs text-slate-500 mt-1.5 line-clamp-2">
                                ${alt.spesifikasi[0]}
                            </p>
                        </div>
                    </div>

                    <div class="px-5 py-3.5 bg-slate-50/90 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] text-slate-400">Harga Sewa</p>
                            <p class="text-sm sm:text-base font-extrabold text-slate-900">${formatRupiah(alt.harga)}<span class="text-[11px] font-normal text-slate-500">/hr</span></p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="openDetail('alat', '${alt.id}')" class="px-3 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-xs font-bold text-slate-700 cursor-pointer">
                                Info
                            </button>
                            <button type="button" onclick="addToCart('${alt.id}', '${alt.nama}', ${alt.harga}, '${alt.foto}', '${alt.kategoriText}')" class="px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold cursor-pointer">
                                + Keranjang
                            </button>
                        </div>
                    </div>
                </article>
            `).join('');

            const emptyState = document.getElementById('emptyState');
            if (filteredPakets.length === 0 && filteredAlats.length === 0) {
                emptyState.classList.remove('hidden');
            } else {
                emptyState.classList.add('hidden');
            }
        }

        function switchMainTab(tab) {
            const secPaket = document.getElementById('sectionPaket');
            const secAlat = document.getElementById('sectionAlat');
            const subBar = document.getElementById('subCategoryBar');

            ['tabBtnAll', 'tabBtnPaket', 'tabBtnAlat'].forEach(id => {
                const btn = document.getElementById(id);
                btn.classList.remove('bg-rimba-primary', 'text-white', 'shadow-xs');
                btn.classList.add('text-slate-600');
            });

            if (tab === 'all') {
                document.getElementById('tabBtnAll').classList.add('bg-rimba-primary', 'text-white', 'shadow-xs');
                secPaket.classList.remove('hidden');
                secAlat.classList.remove('hidden');
                subBar.classList.remove('hidden');
            } else if (tab === 'paket') {
                document.getElementById('tabBtnPaket').classList.add('bg-rimba-primary', 'text-white', 'shadow-xs');
                secPaket.classList.remove('hidden');
                secAlat.classList.add('hidden');
                subBar.classList.add('hidden');
            } else {
                document.getElementById('tabBtnAlat').classList.add('bg-rimba-primary', 'text-white', 'shadow-xs');
                secPaket.classList.add('hidden');
                secAlat.classList.remove('hidden');
                subBar.classList.remove('hidden');
            }
        }

        function setKategori(kat, btn) {
            selectedKategori = kat;
            document.querySelectorAll('.kat-btn').forEach(el => {
                el.classList.remove('bg-rimba-soft', 'text-rimba-primary', 'font-bold', 'border-rimba-primary/25');
                el.classList.add('bg-white', 'text-slate-600', 'font-semibold', 'border-slate-200');
            });
            btn.classList.remove('bg-white', 'text-slate-600', 'font-semibold', 'border-slate-200');
            btn.classList.add('bg-rimba-soft', 'text-rimba-primary', 'font-bold', 'border-rimba-primary/25');
            renderAll();
        }

        function resetKatalog() {
            document.getElementById('searchKatalog').value = '';
            selectedKategori = 'semua';
            switchMainTab('all');
            renderAll();
        }

        function openDetail(type, id) {
            const item = type === 'paket' ? pakets.find(p => p.id === id) : alats.find(a => a.id === id);
            if (!item) return;

            document.getElementById('modalImg').src = item.foto;
            document.getElementById('modalBadge').textContent = type === 'paket' ? `${item.kategoriLabel} • ${item.diskonBadge}` : item.kategoriText;
            document.getElementById('modalTitle').textContent = item.nama;
            document.getElementById('modalSubtitle').textContent = `Tersedia ${item.stok} unit di ${activeMitra.nama}`;
            document.getElementById('modalPrice').textContent = formatRupiah(item.harga);

            const list = type === 'paket' ? item.isiPaket : item.spesifikasi;
            document.getElementById('modalSpecs').innerHTML = list.map(s => `<li class="flex items-start gap-2"><span class="text-emerald-600 font-bold">✓</span><span>${s}</span></li>`).join('');

            document.getElementById('modalAddBtn').onclick = () => {
                addToCart(item.id, item.nama, item.harga, item.foto, type === 'paket' ? 'Paket Bundling' : item.kategoriText);
                closeDetailModal();
            };

            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        function addToCart(id, nama, harga, foto, kategori) {
            const existing = cart.find(c => c.id === id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ id, nama, harga, foto, kategori, mitraNama: activeMitra.nama, mitraId: currentMitraId, qty: 1 });
            }
            localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            updateCartBadge();
        }

        function updateCartBadge() {
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPerHari = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);

            document.getElementById('cartBadge').textContent = totalQty;
            document.getElementById('floatingQty').textContent = totalQty;
            document.getElementById('floatingTotal').innerHTML = `${formatRupiah(totalPerHari)} <span class="text-xs font-normal text-emerald-200">/ hari</span>`;

            const floatingBar = document.getElementById('floatingCartBar');
            if (totalQty > 0) {
                floatingBar.classList.remove('hidden');
            } else {
                floatingBar.classList.add('hidden');
            }
        }

        renderAll();
        updateCartBadge();
    </script>
</body>
</html>