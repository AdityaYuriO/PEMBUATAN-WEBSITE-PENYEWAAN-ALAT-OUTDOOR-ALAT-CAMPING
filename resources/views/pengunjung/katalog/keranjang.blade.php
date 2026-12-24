<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja Sewa — RimbaRent</title>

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

                <!-- Kanan: Profil Akun -->
                <div class="flex items-center gap-3 sm:gap-4 shrink-0">
                    @if(Auth::check())
                        <div class="flex items-center gap-2.5 text-left py-1">
                            <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-xs font-extrabold text-white leading-tight">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-medium text-emerald-300/90 leading-tight mt-0.5">Identitas Terverifikasi</p>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('halaman.login') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-white border border-white/25 hover:bg-white/10 transition">
                            Masuk
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        
        <!-- Breadcrumb -->
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span>‹</span>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <span>Keranjang Belanja</span>
                <span>›</span>
                <span class="font-bold text-slate-800">Dikelompokkan Berdasarkan Mitra Toko</span>
            </div>
        </div>

        <div class="mb-6">
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight">Keranjang Sewa Alat Outdoor</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Alat dari mitra atau toko yang berbeda dikelompokkan secara terpisah agar proses pengambilan dan pengembalian lebih teratur.</p>
        </div>

        <!-- Container Keranjang Per Mitra -->
        <div id="cartContainer" class="space-y-6">
            <!-- Dirender secara dinamis oleh JavaScript -->
        </div>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-400 mt-12">
        <p>&copy; 2026 RimbaRent Outdoor Gear Rental System. Hak Cipta Dilindungi.</p>
    </footer>

    <script>
        function formatRupiah(angka) { return 'Rp ' + angka.toLocaleString('id-ID'); }
        function getCart() { return JSON.parse(localStorage.getItem('rimbarent_cart') || '[]'); }
        function saveCart(cart) {
            localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            renderKeranjangPerMitra();
        }

        function updateQty(id, delta) {
            let cart = getCart();
            const idx = cart.findIndex(i => i.id === id);
            if (idx > -1) {
                cart[idx].qty += delta;
                if (cart[idx].qty <= 0) {
                    cart.splice(idx, 1);
                }
                saveCart(cart);
            }
        }

        function hapusItem(id) {
            let cart = getCart();
            cart = cart.filter(i => i.id !== id);
            saveCart(cart);
        }

        function checkoutMitra(mitraNama) {
            let cart = getCart();
            const itemsMitra = cart.filter(i => (i.mitraNama || 'Rimba Adventure Bandung') === mitraNama);
            localStorage.setItem('rimbarent_checkout_active', JSON.stringify(itemsMitra));
            window.location.href = "{{ route('halaman.pembayaran') }}";
        }

        function renderKeranjangPerMitra() {
            const cart = getCart();
            const container = document.getElementById('cartContainer');

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="bg-white p-12 rounded-3xl text-center border border-slate-200 shadow-2xs">
                        <p class="text-base font-extrabold text-slate-700">Keranjang belanja kamu masih kosong.</p>
                        <p class="text-xs text-slate-400 mt-1">Yuk pilih alat camping dari mitra rental favoritmu!</p>
                        <a href="{{ route('halaman.pengunjung') }}" class="mt-5 inline-block px-6 py-3 rounded-xl bg-rimba-primary text-white text-xs font-extrabold shadow-md hover:bg-rimba-dark transition">Cari Alat Outdoor Sekarang</a>
                    </div>
                `;
                return;
            }

            // Kelompokkan item berdasarkan mitraNama
            const groupedByMitra = cart.reduce((acc, item) => {
                const mitra = item.mitraNama || 'Rimba Adventure Bandung';
                if (!acc[mitra]) {
                    acc[mitra] = [];
                }
                acc[mitra].push(item);
                return acc;
            }, {});

            container.innerHTML = Object.keys(groupedByMitra).map(mitraNama => {
                const items = groupedByMitra[mitraNama];
                const subtotalMitra = items.reduce((sum, i) => sum + (i.harga * i.qty), 0);

                return `
                    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                        <!-- Header Toko / Mitra -->
                        <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-rimba-primary text-white font-extrabold text-sm flex items-center justify-center">
                                    ${mitraNama.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">${mitraNama}</h3>
                                    <p class="text-[11px] text-emerald-700 font-bold">✓ Mitra Resmi Penyewaan Alat Outdoor</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-rimba-soft text-emerald-800 text-xs font-bold">${items.length} Jenis Alat</span>
                        </div>

                        <!-- List Alat per Toko -->
                        <div class="space-y-3">
                            ${items.map(item => `
                                <div class="flex items-center justify-between gap-4 py-3 border-b border-slate-50 last:border-0">
                                    <div class="flex items-center gap-3.5 min-w-0">
                                        <img src="${item.foto}" alt="${item.nama}" class="w-14 h-14 rounded-xl object-cover bg-rimba-soft shrink-0 border border-slate-100">
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 truncate">${item.nama}</p>
                                            <p class="text-[11px] text-slate-400 mt-0.5">${formatRupiah(item.harga)} / hari</p>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-4 shrink-0">
                                        <!-- Pengatur Qty -->
                                        <div class="flex items-center gap-2 bg-slate-50 px-2.5 py-1.5 rounded-xl border border-slate-200">
                                            <button type="button" onclick="updateQty('${item.id}', -1)" class="w-6 h-6 rounded-2xl bg-white text-rimba-primary font-extrabold text-xs shadow-2xs hover:bg-slate-100 cursor-pointer">-</button>
                                            <span class="text-xs font-extrabold text-rimba-primary min-w-[20px] text-center">${item.qty}</span>
                                            <button type="button" onclick="updateQty('${item.id}', 1)" class="w-6 h-6 rounded-2xl bg-rimba-primary text-white font-extrabold text-xs shadow-2xs hover:bg-rimba-dark cursor-pointer">+</button>
                                        </div>

                                        <div class="text-right min-w-[90px]">
                                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">${formatRupiah(item.harga * item.qty)}</p>
                                            <button onclick="hapusItem('${item.id}')" class="text-[10px] text-rose-500 hover:underline font-bold mt-0.5 cursor-pointer">Hapus</button>
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>

                        <!-- Footer / Checkout per Mitra -->
                        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="text-[11px] text-slate-400 font-medium">Subtotal Pembayaran Toko Ini:</p>
                                <p class="text-base sm:text-lg font-extrabold text-rimba-primary">${formatRupiah(subtotalMitra)} <span class="text-xs font-normal text-slate-400">/ hari</span></p>
                            </div>
                            <button onclick="checkoutMitra('${mitraNama}')" class="px-6 py-3 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs sm:text-sm font-extrabold shadow-md transition cursor-pointer">
                                Checkout Toko Ini →
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        renderKeranjangPerMitra();
    </script>
</body>
</html>