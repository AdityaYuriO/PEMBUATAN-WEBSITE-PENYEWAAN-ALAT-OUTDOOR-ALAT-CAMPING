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
                            dark: '#163524',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F6F4E8',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased pb-28 selection:bg-rimba-coral selection:text-white">

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-50 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">
                
                <!-- Brand Logo -->
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0 group">
                    <img 
                        src="{{ asset('images/logo-rimbarent.jpeg') }}" 
                        alt="Logo RimbaRent" 
                        class="w-10 h-10 rounded-full object-cover shadow-md border-2 border-white/25 group-hover:scale-105 transition-transform bg-rimba-cream"
                    > 
                    <div>
                        <span class="block text-white font-extrabold text-lg tracking-tight leading-none">outdoorre</span>
                        <span class="block text-[10px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">Sewa Alat Outdoor</span>
                    </div>
                </a>

                <!-- Search Bar Alat di Mitra -->
                <div class="flex-1 max-w-2xl">
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="searchAlatInput"
                            onkeyup="renderKatalog()"
                            placeholder="Cari alat di mitra ini..." 
                            class="w-full h-11 pl-4 pr-12 rounded-xl bg-white text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner"
                        >
                        <button type="button" onclick="renderKatalog()" class="absolute right-1.5 w-8 h-8 rounded-2xl bg-rimba-coral hover:bg-rimba-coralHover text-white flex items-center justify-center transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Kanan: Ikon Keranjang + Profil Akun -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    
                    <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}" 
                       class="relative p-2 text-white hover:text-emerald-200 transition" title="Keranjang Sewa">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span id="cartBadge" class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-rimba-coral text-white text-[10px] font-extrabold flex items-center justify-center shadow-xs">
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
                        <a href="{{ route('halaman.login') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-white border border-white/25 hover:bg-white/10 transition">
                            Masuk
                        </a>
                        <a href="{{ route('halaman.registrasi') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rimba-coral hover:bg-rimba-coralHover shadow-md shadow-rimba-coral/25 transition">
                            Daftar
                        </a>
                    @endif

                </div>

            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span>‹</span>
                <span>Kembali ke Daftar Mitra</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <a href="{{ route('halaman.pengunjung') }}" class="hover:text-rimba-primary">Beranda</a>
                <span>›</span>
                <span id="breadcrumbMitraNama" class="font-bold text-slate-800">Rimba Adventure Bandung</span>
            </div>
        </div>

        <section class="rounded-3xl bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light p-6 sm:p-8 text-white shadow-lg mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center gap-4">
                    <div id="mitraAvatar" class="w-16 h-16 rounded-2xl bg-rimba-coral text-white font-extrabold text-xl flex items-center justify-center shrink-0 shadow-md">
                        R
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-400/30 text-emerald-200 text-[10px] font-bold">
                                ✓ Mitra Terverifikasi
                            </span>
                            <span class="text-xs font-bold text-amber-300">★ <span id="mitraRating">4.9</span> (<span id="mitraUlasan">340</span> ulasan)</span>
                        </div>
                        <h1 id="mitraTitle" class="text-xl sm:text-2xl font-extrabold tracking-tight mt-1">Rimba Adventure Bandung</h1>
                        <p id="mitraAlamat" class="text-xs text-emerald-100/85 mt-1">Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung • Buka 07.00 – 22.00 WIB</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="px-4 py-2.5 rounded-2xl bg-white/10 border border-white/15 text-xs">
                        <p class="text-[10px] text-emerald-200/80">Jaminan Identitas</p>
                        <p class="font-extrabold mt-0.5">e-KTP / SIM / Kartu Pelajar</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900">Pilih Paket & Perlengkapan Outdoor</h2>
                <p class="text-xs text-slate-500 mt-0.5">Harga tertera adalah tarif sewa per 1 hari (24 jam)</p>
            </div>

            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <button type="button" onclick="setKategori('semua', this)" class="kat-btn px-4 py-2 rounded-full bg-rimba-primary text-white text-xs font-bold shadow-xs shrink-0 cursor-pointer">
                    Semua Item
                </button>
                <button type="button" onclick="setKategori('paket', this)" class="kat-btn px-4 py-2 rounded-full bg-white text-slate-600 border border-slate-200 text-xs font-semibold hover:bg-rimba-soft shrink-0 cursor-pointer">
                    Paket Hemat
                </button>
                <button type="button" onclick="setKategori('tenda', this)" class="kat-btn px-4 py-2 rounded-full bg-white text-slate-600 border border-slate-200 text-xs font-semibold hover:bg-rimba-soft shrink-0 cursor-pointer">
                    Tenda & Shelter
                </button>
                <button type="button" onclick="setKategori('carrier', this)" class="kat-btn px-4 py-2 rounded-full bg-white text-slate-600 border border-slate-200 text-xs font-semibold hover:bg-rimba-soft shrink-0 cursor-pointer">
                    Carrier & Tidur
                </button>
                <button type="button" onclick="setKategori('masak', this)" class="kat-btn px-4 py-2 rounded-full bg-white text-slate-600 border border-slate-200 text-xs font-semibold hover:bg-rimba-soft shrink-0 cursor-pointer">
                    Alat Masak & BBQ
                </button>
            </div>
        </div>

        <div id="katalogGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5"></div>

    </main>

    <!-- ================= FLOATING CART BAR BAWAH ================= -->
    <div id="floatingCartBar" class="hidden fixed bottom-4 inset-x-4 z-40 max-w-4xl mx-auto">
        <div class="bg-rimba-dark text-white rounded-2xl p-4 shadow-2xl border border-white/15 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-sm flex items-center justify-center">
                    🛒
                </div>
                <div>
                    <p id="floatingCartCount" class="text-xs font-bold text-emerald-200">0 item dipilih</p>
                    <p id="floatingCartTotal" class="text-sm sm:text-base font-extrabold">Rp 0 <span class="text-xs font-normal text-emerald-200/80">/ hari</span></p>
                </div>
            </div>

            <a href="{{ Auth::check() ? route('halaman.keranjang') : route('halaman.registrasi') }}" 
               class="px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs sm:text-sm font-extrabold shadow-md transition">
                {{ Auth::check() ? 'Buka Halaman Keranjang →' : 'Daftar Akun & Buka Keranjang →' }}
            </a>
        </div>
    </div>

    <script>
        const mitraId = {{ $mitraId ?? 1 }};

        const mitraMap = {
            1: { nama: "Rimba Adventure Bandung", inisial: "R", rating: "4.9", ulasan: "340", alamat: "Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung • Buka 07.00 – 22.00 WIB" },
            2: { nama: "Puncak Gear Outdoor", inisial: "PG", rating: "4.8", ulasan: "215", alamat: "Jl. Raya Lembang No. 118, Lembang, Bandung Barat • Buka 06.30 – 21.00 WIB" },
            3: { nama: "Basecamp Camp & Hike", inisial: "BC", rating: "4.7", ulasan: "189", alamat: "Jl. Ir. H. Juanda (Dago Atas) No. 190, Bandung • Buka 07.00 – 23.00 WIB" },
            4: { nama: "Jejak Rimba Equip", inisial: "JR", rating: "4.9", ulasan: "412", alamat: "Jl. Buah Batu No. 210, Lengkong, Kota Bandung • Buka 24 Jam" },
            5: { nama: "Ciwidey Trekking Hub", inisial: "CT", rating: "4.6", ulasan: "128", alamat: "Jl. Raya Ciwidey KM 28, Kab. Bandung • Buka 06.00 – 21.00 WIB" },
            6: { nama: "Nusantara Gear Rental", inisial: "NG", rating: "4.8", ulasan: "276", alamat: "Jl. Sukajadi No. 89, Sukajadi, Kota Bandung • Buka 07.30 – 22.00 WIB" },
        };

        const currentMitra = mitraMap[mitraId] || mitraMap[1];
        document.getElementById('mitraTitle').textContent = currentMitra.nama;
        document.getElementById('breadcrumbMitraNama').textContent = currentMitra.nama;
        document.getElementById('mitraAvatar').textContent = currentMitra.inisial;
        document.getElementById('mitraRating').textContent = currentMitra.rating;
        document.getElementById('mitraUlasan').textContent = currentMitra.ulasan;
        document.getElementById('mitraAlamat').textContent = currentMitra.alamat;
        document.getElementById('searchAlatInput').placeholder = `Cari alat di ${currentMitra.nama} (Tenda, Carrier, Kompor)...`;

        const produkList = [
            { id: 'pkt-1', nama: 'Paket Camping Berdua Lengkap', kategori: 'paket', harga: 85000, stok: 6, deskripsi: '1 Tenda Dome 2-3P, 2 Sleeping Bag Polar, 2 Matras Spons, 1 Lampu Tenda, 1 Kompor + Nesting.', foto: 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=600&q=80', badge: 'Paket Terlaris' },
            { id: 'pkt-2', nama: 'Paket Tektok / Summit Ringan', kategori: 'paket', harga: 45000, stok: 8, deskripsi: '1 Daypack 30L + Raincover, 1 Sepasang Trekking Pole, 1 Headlamp LED Rechargeable.', foto: 'https://images.unsplash.com/photo-1551632811-561732d1e306?auto=format&fit=crop&w=600&q=80', badge: 'Hemat 20%' },
            { id: 'pkt-3', nama: 'Paket Barbeque & Grill Camp', kategori: 'masak', harga: 55000, stok: 5, deskripsi: '1 Alat Panggang Portable, 1 Kompor Gas Kaleng, 2 Kursi Lipat, 1 Meja Lipat Aluminium.', foto: 'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=600&q=80', badge: 'Paket Grill' },
            { id: 'alt-1', nama: 'Tenda Dome 4P Double Layer', kategori: 'tenda', harga: 45000, stok: 10, deskripsi: 'Kapasitas 4 orang, frame alloy kokoh, waterproof PU 3000mm tahan hujan lebat.', foto: 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=600&q=80', badge: 'Waterproof' },
            { id: 'alt-2', nama: 'Carrier Gunung 60L + Raincover', kategori: 'carrier', harga: 30000, stok: 12, deskripsi: 'Backsystem empuk dengan rangka aluminium, sudah termasuk cover hujan bawaan.', foto: 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=600&q=80', badge: 'Best Seller' },
            { id: 'alt-3', nama: 'Sleeping Bag Bulu Angsa / Polar', kategori: 'carrier', harga: 15000, stok: 20, deskripsi: 'Hangat hingga suhu 5°C, bersih dan sudah dicuci wangi setiap selesai sewa.', foto: 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=600&q=80', badge: 'Higienis' },
            { id: 'alt-4', nama: 'Kompor Windproof + Nesting Set', kategori: 'masak', harga: 20000, stok: 14, deskripsi: 'Kompor bunga anti angin + 2 panci & 1 wajan aluminium lengkap dengan sendok lipat.', foto: 'https://images.unsplash.com/photo-1510312305653-8ed4962ae754?auto=format&fit=crop&w=600&q=80', badge: 'Lengkap' },
            { id: 'alt-5', nama: 'Flysheet 3x4 Meter + 2 Tiang', kategori: 'tenda', harga: 25000, stok: 7, deskripsi: 'Pelindung teras tenda atau ruang kumpul dari hujan & terik matahari, lengkap dengan pasak.', foto: 'https://images.unsplash.com/photo-1537905569824-f89f14cceb68?auto=format&fit=crop&w=600&q=80', badge: 'Ready' }
        ];

        let activeKategori = 'semua';

        function formatRupiah(angka) { return 'Rp ' + angka.toLocaleString('id-ID'); }
        function getCart() { return JSON.parse(localStorage.getItem('rimbarent_cart') || '[]'); }
        function saveCart(cart) {
            localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            updateCartUI();
        }

        function addToCart(produkId) {
            const item = produkList.find(p => p.id === produkId);
            if (!item) return;

            let cart = getCart();

            // Pengecekan ketat: Jika keranjang sudah ada isinya dan dari MITRA YANG BERBEDA
            if (cart.length > 0) {
                const existingMitraId = cart[0].mitraId || 1;
                if (existingMitraId !== mitraId) {
                    const gantiMitra = confirm(`Keranjangmu berisi alat dari "${cart[0].mitraNama}". Ingin mengosongkan keranjang untuk menyewa dari "${currentMitra.nama}"?`);
                    if (!gantiMitra) {
                        return; // Jika user menolak, batalkan penambahan
                    }
                    cart = []; // Kosongkan keranjang lama karena pindah mitra
                }
            }

            const existing = cart.find(c => c.id === produkId);
            if (existing) {
                if (existing.qty < item.stok) existing.qty += 1;
            } else {
                cart.push({ id: item.id, nama: item.nama, harga: item.harga, qty: 1, mitraId: mitraId, mitraNama: currentMitra.nama, foto: item.foto });
            }
            saveCart(cart);
            renderKatalog();
        }

        function updateQty(produkId, delta) {
            let cart = getCart();
            // Hanya ambil item yang sesuai dengan mitra aktif di halaman ini
            const idx = cart.findIndex(c => c.id === produkId && (c.mitraId || 1) === mitraId);
            if (idx === -1) return;
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) cart.splice(idx, 1);
            saveCart(cart);
            renderKatalog();
        }

        function updateCartUI() {
            const cart = getCart();
            // Hitung hanya item yang berasal dari mitra yang sedang aktif dibuka
            const cartCurrentMitra = cart.filter(i => (i.mitraId || 1) === mitraId);
            const totalQty = cartCurrentMitra.reduce((sum, i) => sum + i.qty, 0);
            const totalHarga = cartCurrentMitra.reduce((sum, i) => sum + (i.harga * i.qty), 0);

            document.getElementById('cartBadge').textContent = totalQty;
            const floatingBar = document.getElementById('floatingCartBar');
            if (totalQty > 0) {
                floatingBar.classList.remove('hidden');
                document.getElementById('floatingCartCount').textContent = `${totalQty} item dipilih di keranjang`;
                document.getElementById('floatingCartTotal').innerHTML = `${formatRupiah(totalHarga)} <span class="text-xs font-normal text-emerald-200/80">/ hari</span>`;
            } else {
                floatingBar.classList.add('hidden');
            }
        }

        function setKategori(kat, btn) {
            activeKategori = kat;
            document.querySelectorAll('.kat-btn').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-xs');
                el.classList.add('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            });
            btn.classList.remove('bg-white', 'text-slate-600', 'font-semibold', 'border', 'border-slate-200');
            btn.classList.add('bg-rimba-primary', 'text-white', 'font-bold', 'shadow-xs');
            renderKatalog();
        }

        function renderKatalog() {
            const keyword = document.getElementById('searchAlatInput').value.toLowerCase();
            const cart = getCart();
            const filtered = produkList.filter(p => {
                const matchKat = activeKategori === 'semua' || p.kategori === activeKategori;
                const matchKey = p.nama.toLowerCase().includes(keyword) || p.deskripsi.toLowerCase().includes(keyword);
                return matchKat && matchKey;
            });

            const grid = document.getElementById('katalogGrid');
            grid.innerHTML = filtered.map(item => {
                const inCart = cart.find(c => c.id === item.id && (c.mitraId || 1) === mitraId);
                const actionButton = inCart
                    ? `<div class="flex items-center gap-2 bg-rimba-soft px-2.5 py-1.5 rounded-xl border border-emerald-200">
                            <button type="button" onclick="updateQty('${item.id}', -1)" class="w-6 h-6 rounded-2xl bg-white text-rimba-primary font-extrabold text-xs shadow-2xs hover:bg-slate-100 cursor-pointer">-</button>
                            <span class="text-xs font-extrabold text-rimba-primary min-w-[20px] text-center">${inCart.qty}</span>
                            <button type="button" onclick="updateQty('${item.id}', 1)" class="w-6 h-6 rounded-2xl bg-rimba-primary text-white font-extrabold text-xs shadow-2xs hover:bg-rimba-dark cursor-pointer">+</button>
                       </div>`
                    : `<button type="button" onclick="addToCart('${item.id}')" class="px-3.5 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-xs transition cursor-pointer">+ Keranjang</button>`;

                return `
                    <article class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-2xs hover:shadow-lg transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-44 bg-slate-100 overflow-hidden">
                                <img src="${item.foto}" alt="${item.nama}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-2xl bg-rimba-primary/90 text-white text-[10px] font-bold backdrop-blur-xs">${item.badge}</span>
                                <span class="absolute bottom-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-slate-900/75 text-white text-[10px] font-semibold">Stok: ${item.stok}</span>
                            </div>
                            <div class="p-4">
                                <h3 class="text-sm font-extrabold text-slate-900 leading-snug">${item.nama}</h3>
                                <p class="text-[11px] text-slate-500 mt-1.5 line-clamp-2 leading-relaxed">${item.deskripsi}</p>
                            </div>
                        </div>
                        <div class="px-4 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <p class="text-[10px] text-slate-400">Tarif Sewa</p>
                                <p class="text-sm font-extrabold text-rimba-primary">${formatRupiah(item.harga)}<span class="text-[10px] font-normal text-slate-500">/hari</span></p>
                            </div>
                            ${actionButton}
                        </div>
                    </article>`;
            }).join('');
        }

        renderKatalog();
        updateCartUI();
    </script>
</body>
</html>