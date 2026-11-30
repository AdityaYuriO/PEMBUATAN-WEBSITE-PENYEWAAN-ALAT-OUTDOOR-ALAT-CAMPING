<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Sewa Alat Outdoor — RimbaRent</title>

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

                <!-- Lokasi Kamu -->
                <div class="hidden md:flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-white/10 border border-white/10 max-w-xs">
                    <svg class="w-4 h-4 text-rimba-coral shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-left min-w-0">
                        <p class="text-[10px] text-emerald-200/80 leading-none">Lokasi Kamu:</p>
                        <p class="text-xs font-bold text-white mt-0.5 truncate">Bandung, Jawa Barat</p>
                    </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 max-w-xl hidden sm:block">
                    <div class="relative flex items-center">
                        <input 
                            type="text" 
                            id="searchCartInput"
                            onkeyup="renderKeranjang()"
                            placeholder="Cari alat outdoor di keranjangmu..." 
                            class="w-full h-11 pl-4 pr-12 rounded-xl bg-white text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-rimba-coral shadow-inner"
                        >
                        <button type="button" onclick="renderKeranjang()" class="absolute right-1.5 w-8 h-8 rounded-lg bg-rimba-coral hover:bg-rimba-coralHover text-white flex items-center justify-center transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Kanan: Ikon Keranjang + Profil Terverifikasi -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    <a href="{{ route('halaman.keranjang') }}" class="relative p-2 text-white hover:text-emerald-200 transition">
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
                                <a href="{{ route('halaman.pengunjung') }}" class="block px-4 py-2.5 font-bold text-slate-700 hover:bg-rimba-soft hover:text-rimba-primary transition">
                                    Daftar Mitra Rental
                                </a>
                                <a href="{{ route('halaman.pembayaran') }}" class="block px-4 py-2.5 font-bold text-slate-700 hover:bg-rimba-soft hover:text-rimba-primary transition">
                                    Lanjut Pembayaran QRIS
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
                    @endif
                </div>

            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20">

        <!-- Tombol Kembali & Breadcrumb -->
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a id="btnBackToCatalog" href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span>‹</span>
                <span>Kembali ke Katalog Toko</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <a href="{{ route('halaman.pengunjung') }}" class="hover:text-rimba-primary">Beranda</a>
                <span>›</span>
                <span id="breadcrumbMitra" class="text-slate-600">Mitra Rental</span>
                <span>›</span>
                <span class="font-bold text-slate-900">Keranjang Sewa</span>
            </div>
        </div>

        <!-- Judul Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Keranjang Sewa Alat Outdoor</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Periksa kembali daftar perlengkapan, jumlah unit, dan durasi hari sebelum mengajukan pesanan ke mitra.</p>
        </div>

        <!-- Layout 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI (8 KOLOM) ================= -->
            <div class="lg:col-span-8 space-y-4">

                <!-- Bar Pilih Semua & Durasi Hari Sewa -->
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="checkAllItems" checked onchange="toggleSelectAll(this.checked)" class="w-4 h-4 rounded accent-rimba-primary cursor-pointer">
                        <label for="checkAllItems" class="text-xs sm:text-sm font-extrabold text-slate-800 cursor-pointer">
                            Pilih Semua Alat (<span id="totalJenisLabel">0</span> Item)
                        </label>
                        <button type="button" onclick="hapusTerpilih()" class="text-xs font-bold text-rose-500 hover:text-rose-600 hover:underline cursor-pointer">
                            Hapus Terpilih
                        </button>
                    </div>

                    <!-- Pemilih Tanggal & Durasi -->
                    <div class="flex items-center gap-2 bg-rimba-soft/70 border border-emerald-200/80 px-3 py-1.5 rounded-xl">
                        <span class="text-xs">📅</span>
                        <input type="date" id="tglMulaiInput" onchange="hitungDurasiTanggal()" class="bg-transparent text-xs font-bold text-rimba-primary focus:outline-none">
                        <span class="text-xs text-slate-400">–</span>
                        <input type="date" id="tglSelesaiInput" onchange="hitungDurasiTanggal()" class="bg-transparent text-xs font-bold text-rimba-primary focus:outline-none">
                        <span id="durasiBadge" class="px-2 py-0.5 rounded-lg bg-rimba-primary text-white text-[11px] font-extrabold">
                            2 Hari
                        </span>
                    </div>
                </div>

                <!-- Card Kontainer Mitra & Daftar Item -->
                <div id="cartStoreCard" class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <input type="checkbox" checked onchange="toggleSelectAll(this.checked)" class="w-4 h-4 rounded accent-rimba-primary cursor-pointer">
                            <div id="storeAvatar" class="w-7 h-7 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center">
                                R
                            </div>
                            <span id="storeNameTitle" class="text-sm font-extrabold text-slate-900">Rimba Adventure Bandung</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-bold">
                                ✓ Mitra Resmi
                            </span>
                        </div>
                        <span id="storeAddressSubtitle" class="text-[11px] text-slate-400 font-medium">Bandung, Jawa Barat</span>
                    </div>

                    <div id="cartItemsList" class="divide-y divide-slate-100"></div>

                    <div class="mt-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-extrabold text-slate-800">Masih ada perlengkapan yang kurang?</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Kamu bisa menambahkan Sleeping Bag, Matras, atau Headlamp dalam satu jadwal sewa yang sama.</p>
                        </div>
                        <a id="btnAddMoreItems" href="{{ route('halaman.pengunjung') }}" class="px-4 py-2.5 rounded-xl bg-white hover:bg-rimba-soft border border-rimba-primary/30 text-rimba-primary text-xs font-extrabold text-center shrink-0 transition">
                            + Tambah Alat Lain di Toko Ini
                        </a>
                    </div>
                </div>

                <!-- State Jika Keranjang Kosong -->
                <div id="emptyCartBox" class="hidden bg-white rounded-3xl border border-slate-200/80 p-12 text-center shadow-2xs">
                    <div class="w-14 h-14 rounded-2xl bg-rimba-soft text-rimba-primary text-2xl flex items-center justify-center mx-auto mb-3">
                        🎒
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Keranjang Sewamu Masih Kosong</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Pilih mitra rental terdekat dan tambahkan paket camping atau perlengkapan gunung terlebih dahulu.</p>
                    <a href="{{ route('halaman.pengunjung') }}" class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition">
                        Jelajahi Katalog Alat →
                    </a>
                </div>

            </div>

            <!-- ================= KOLOM KANAN: RINGKASAN PESANAN (4 KOLOM) ================= -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm sticky top-24">
                <h2 class="text-base font-extrabold text-slate-900 mb-4">Ringkasan Pesanan Sewa</h2>

                <!-- Metode Pengambilan Alat (Khusus Ambil di Toko) -->
                <div class="mb-5">
                    <p class="text-xs font-bold text-slate-700 mb-2">Metode Pengambilan Alat</p>
                    <div class="p-3.5 rounded-2xl border-2 border-rimba-primary bg-rimba-soft/40">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-rimba-primary inline-block"></span>
                                <span class="text-xs font-extrabold text-slate-900">Ambil di Toko</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Gratis</span>
                        </div>
                        <p id="pickupStoreNote" class="text-[11px] text-slate-600 mt-1.5 leading-relaxed">
                            Ambil langsung ke lokasi mitra rental sambil membawa dokumen identitas asli.
                        </p>
                    </div>
                </div>

                <!-- Jaminan Identitas Penyewa -->
                <div class="mb-5">
                    <p class="text-xs font-bold text-slate-700 mb-2">Jaminan Identitas Penyewa</p>
                    <div class="p-3 rounded-2xl bg-rimba-soft/70 border border-emerald-200 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-white text-rimba-primary flex items-center justify-center text-base shrink-0 shadow-2xs">
                            🪪
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">
                                e-KTP • {{ Auth::check() ? Auth::user()->name : 'Penyewa Terdaftar' }}
                            </p>
                            <p class="text-[10px] font-bold text-emerald-700 mt-0.5">✓ Dokumen Terverifikasi (Tunjukkan asli saat ambil)</p>
                        </div>
                    </div>
                </div>

                <!-- Rincian Biaya Sewa -->
                <div class="pt-4 border-t border-slate-100">
                    <p class="text-xs font-extrabold text-slate-800 mb-3">
                        Rincian Biaya Sewa (Durasi <span id="summaryDurasiText">2</span> Hari)
                    </p>
                    <div id="summaryItemBreakdown" class="space-y-2 text-xs text-slate-600"></div>

                    <div class="mt-2 pt-2 border-t border-dashed border-slate-200 space-y-1.5 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Biaya Layanan Platform RimbaRent</span>
                            <span class="font-bold text-emerald-600">Rp 0 (Gratis)</span>
                        </div>
                    </div>
                </div>

                <!-- Total Tagihan Sewa -->
                <div class="mt-4 pt-4 border-t border-slate-200 flex items-baseline justify-between">
                    <span class="text-sm font-extrabold text-slate-900">Total Tagihan Sewa</span>
                    <span id="summaryGrandTotal" class="text-xl font-extrabold text-rimba-primary">Rp 0</span>
                </div>

                <!-- Info Pembayaran QRIS -->
                <div class="mt-4 p-3 rounded-2xl bg-amber-50/90 border border-amber-200/80 text-[11px] text-amber-900 leading-relaxed">
                    <p class="font-extrabold">Info Pembayaran QRIS RimbaRent</p>
                    <p class="text-amber-800 mt-0.5">Lanjutkan ke halaman pembayaran untuk scan QRIS dan unggah bukti transaksi.</p>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="mt-5 space-y-2.5">
                    <a href="{{ route('halaman.pembayaran') }}" id="btnLanjutBayar" class="block w-full py-3.5 rounded-2xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-center text-xs sm:text-sm font-extrabold shadow-lg shadow-rimba-coral/25 transition transform hover:-translate-y-0.5">
                        Lanjut Pembayaran QRIS (<span id="btnTotalUnit">0</span> Unit) →
                    </a>
                    <a id="btnTanyaMitra" href="{{ route('halaman.pengunjung') }}" class="block w-full py-3 rounded-2xl bg-white hover:bg-rimba-soft border border-rimba-primary/30 text-rimba-primary text-center text-xs font-extrabold transition">
                        Tambah / Ubah Alat di Katalog
                    </a>
                </div>
            </aside>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-500">
        © 2026 RimbaRent Indonesia • Sewa Perlengkapan Outdoor & Camping
    </footer>

    <script>
        let durasiHari = 2;

        (function initDefaultDates() {
            const today = new Date();
            const start = new Date(today);
            start.setDate(today.getDate() + 1);
            const end = new Date(start);
            end.setDate(start.getDate() + 2);

            document.getElementById('tglMulaiInput').value = start.toISOString().split('T')[0];
            document.getElementById('tglSelesaiInput').value = end.toISOString().split('T')[0];
        })();

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function getCart() {
            return JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');
        }

        function saveCart(cart) {
            localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            renderKeranjang();
        }

        function hitungDurasiTanggal() {
            const tglMulai = new Date(document.getElementById('tglMulaiInput').value);
            const tglSelesai = new Date(document.getElementById('tglSelesaiInput').value);
            if (!isNaN(tglMulai) && !isNaN(tglSelesai)) {
                const diffDays = Math.ceil((tglSelesai - tglMulai) / (1000 * 60 * 60 * 24));
                durasiHari = diffDays > 0 ? diffDays : 1;
            }
            document.getElementById('durasiBadge').textContent = `${durasiHari} Hari`;
            document.getElementById('summaryDurasiText').textContent = durasiHari;
            localStorage.setItem('rimbarent_durasi', durasiHari);
            renderKeranjang();
        }

        function toggleItemSelect(idx) {
            let cart = getCart();
            cart[idx].selected = cart[idx].selected === false ? true : false;
            saveCart(cart);
        }

        function toggleSelectAll(checked) {
            let cart = getCart();
            cart.forEach(item => item.selected = checked);
            saveCart(cart);
        }

        function ubahQty(idx, delta) {
            let cart = getCart();
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) {
                cart.splice(idx, 1);
            }
            saveCart(cart);
        }

        function hapusItem(idx) {
            let cart = getCart();
            cart.splice(idx, 1);
            saveCart(cart);
        }

        function hapusTerpilih() {
            let cart = getCart().filter(item => item.selected === false);
            saveCart(cart);
        }

        function simpanCatatan(idx, text) {
            let cart = getCart();
            if (cart[idx]) {
                cart[idx].catatan = text;
                localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            }
        }

        function renderKeranjang() {
            const keyword = (document.getElementById('searchCartInput')?.value || '').toLowerCase();
            let cart = getCart();

            cart.forEach(item => {
                if (typeof item.selected === 'undefined') item.selected = true;
            });

            const totalAllQty = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('navCartBadge').textContent = totalAllQty;
            document.getElementById('totalJenisLabel').textContent = cart.length;

            const storeCard = document.getElementById('cartStoreCard');
            const emptyBox = document.getElementById('emptyCartBox');

            if (cart.length === 0) {
                storeCard.classList.add('hidden');
                emptyBox.classList.remove('hidden');
                document.getElementById('summaryItemBreakdown').innerHTML = '<p class="text-slate-400 italic">Belum ada item dipilih.</p>';
                document.getElementById('summaryGrandTotal').textContent = 'Rp 0';
                document.getElementById('btnTotalUnit').textContent = '0';
                return;
            }

            storeCard.classList.remove('hidden');
            emptyBox.classList.add('hidden');

            const firstMitraName = cart[0].mitraNama || 'Rimba Adventure Bandung';
            const firstMitraId = cart[0].mitraId || 1;
            const katalogUrl = `/mitra/${firstMitraId}/katalog`;

            document.getElementById('storeNameTitle').textContent = firstMitraName;
            document.getElementById('breadcrumbMitra').textContent = firstMitraName;
            document.getElementById('storeAvatar').textContent = firstMitraName.substring(0, 2).toUpperCase();
            document.getElementById('pickupStoreNote').textContent = `Ambil langsung ke ${firstMitraName} sambil membawa dokumen identitas asli.`;
            document.getElementById('btnBackToCatalog').href = katalogUrl;
            document.getElementById('btnAddMoreItems').href = katalogUrl;
            document.getElementById('btnTanyaMitra').href = katalogUrl;

            const filteredCart = cart.map((item, idx) => ({ ...item, originalIndex: idx }))
                                     .filter(item => item.nama.toLowerCase().includes(keyword));

            document.getElementById('cartItemsList').innerHTML = filteredCart.map(item => {
                const subtotalItem = item.harga * item.qty * durasiHari;
                const fotoUrl = item.foto || 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=300&q=80';

                return `
                    <div class="py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3.5 min-w-0 flex-1">
                            <input type="checkbox" ${item.selected ? 'checked' : ''} onchange="toggleItemSelect(${item.originalIndex})" class="mt-2 w-4 h-4 rounded accent-rimba-primary cursor-pointer shrink-0">
                            
                            <img src="${fotoUrl}" alt="${item.nama}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover bg-rimba-soft border border-slate-200/70 shrink-0">

                            <div class="min-w-0 flex-1">
                                <h3 class="text-sm font-extrabold text-slate-900 leading-snug">${item.nama}</h3>
                                <p class="text-xs font-extrabold text-rimba-primary mt-1">
                                    ${formatRupiah(item.harga)} <span class="font-normal text-slate-400">/ hari</span>
                                </p>
                                <input 
                                    type="text" 
                                    value="${item.catatan || ''}"
                                    onchange="simpanCatatan(${item.originalIndex}, this.value)"
                                    placeholder="+ Tambah catatan untuk alat ini..."
                                    class="mt-2 w-full max-w-xs px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-200/80 text-[11px] text-slate-700 placeholder-slate-400 focus:outline-none focus:border-rimba-primary"
                                >
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0 pl-7 sm:pl-0">
                            <div class="text-left sm:text-right">
                                <p class="text-[10px] text-slate-400">Subtotal (${item.qty} Unit × ${durasiHari} Hari)</p>
                                <p class="text-sm sm:text-base font-extrabold text-slate-900">${formatRupiah(subtotalItem)}</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <div class="flex items-center border border-slate-200 rounded-xl bg-white overflow-hidden">
                                    <button type="button" onclick="ubahQty(${item.originalIndex}, -1)" class="w-7 h-7 flex items-center justify-center text-slate-600 hover:bg-slate-100 font-extrabold text-xs cursor-pointer">−</button>
                                    <span class="w-8 text-center text-xs font-extrabold text-slate-900">${item.qty}</span>
                                    <button type="button" onclick="ubahQty(${item.originalIndex}, 1)" class="w-7 h-7 flex items-center justify-center text-rimba-primary hover:bg-rimba-soft font-extrabold text-xs cursor-pointer">+</button>
                                </div>

                                <button type="button" onclick="hapusItem(${item.originalIndex})" class="w-7 h-7 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-500 flex items-center justify-center text-xs cursor-pointer" title="Hapus Alat">
                                    🗑️
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');

            const selectedItems = cart.filter(i => i.selected);
            const totalSelectedUnits = selectedItems.reduce((sum, i) => sum + i.qty, 0);
            const grandTotal = selectedItems.reduce((sum, i) => sum + (i.harga * i.qty * durasiHari), 0);

            document.getElementById('summaryItemBreakdown').innerHTML = selectedItems.length > 0
                ? selectedItems.map(i => `
                    <div class="flex justify-between gap-2">
                        <span class="truncate">${i.nama} (${i.qty} unit × ${durasiHari} hari)</span>
                        <span class="font-bold text-slate-800 shrink-0">${formatRupiah(i.harga * i.qty * durasiHari)}</span>
                    </div>
                  `).join('')
                : '<p class="text-slate-400 italic">Centang minimal 1 alat untuk menghitung biaya.</p>';

            document.getElementById('summaryGrandTotal').textContent = formatRupiah(grandTotal);
            document.getElementById('btnTotalUnit').textContent = totalSelectedUnits;
        }

        renderKeranjang();
    </script>
</body>
</html>