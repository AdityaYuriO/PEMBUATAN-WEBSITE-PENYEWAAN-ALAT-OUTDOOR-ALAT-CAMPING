<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Sewa — RimbaRent</title>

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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- ================= NAVBAR ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="javascript:history.back()" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold border border-white/15 transition">
                    ← Kembali ke Katalog
                </a>
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-base">R</div>
                    <span class="text-white font-extrabold text-base tracking-tight">RimbaRent</span>
                </a>
            </div>

            <!-- Stepper Alur -->
            <div class="hidden sm:flex items-center gap-2 text-xs font-bold">
                <span class="px-3 py-1 rounded-full bg-rimba-coral text-white">1. Keranjang</span>
                <span class="text-emerald-200/60">→</span>
                <span class="px-3 py-1 rounded-full bg-white/10 text-emerald-100/70">2. Jadwal & Pembayaran</span>
            </div>
        </div>
    </header>

    <!-- ================= KONTEN KERANJANG ================= -->
    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex-1">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Keranjang Perlengkapan Sewa</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Periksa kembali jumlah unit paket dan alat sebelum menentukan tanggal sewa di halaman pembayaran.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Kiri: Daftar Item Keranjang -->
            <div class="lg:col-span-8 space-y-4" id="cartListContainer"></div>

            <!-- Kolom Kanan: Ringkasan Keranjang -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm sticky top-28">
                <h2 class="text-base font-extrabold text-slate-900 pb-4 border-b border-slate-100">Ringkasan Keranjang</h2>
                
                <div class="py-4 space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between text-slate-500">
                        <span>Total Item Dipilih</span>
                        <span id="summaryQty" class="font-bold text-slate-800">0 Unit</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Mitra Penyedia</span>
                        <span id="summaryMitra" class="font-bold text-rimba-primary text-right">-</span>
                    </div>
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                        <span class="font-bold text-slate-800">Subtotal Tarif / Hari</span>
                        <span id="summaryPerHari" class="text-lg font-extrabold text-rimba-primary">Rp 0</span>
                    </div>
                </div>

                <p class="text-[11px] text-slate-400 bg-rimba-cream/80 p-3 rounded-xl border border-slate-200/60 mb-5">
                    Tanggal pengambilan, tanggal pengembalian, dan total durasi hari akan dihitung di halaman pembayaran berikutnya.
                </p>

                <a id="btnLanjutBayar" href="{{ route('halaman.pembayaran') }}" class="block w-full py-3.5 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-center text-sm font-bold shadow-lg shadow-rimba-coral/25 transition">
                    Lanjut ke Pembayaran →
                </a>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-slate-200/80 py-6 text-center text-xs text-slate-500">
        © 2026 RimbaRent Indonesia • Sewa Perlengkapan Outdoor
    </footer>

    <script>
        let cart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function saveAndRender() {
            localStorage.setItem('rimbarent_cart', JSON.stringify(cart));
            renderCartPage();
        }

        function changeQty(id, delta) {
            const item = cart.find(c => c.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) {
                cart = cart.filter(c => c.id !== id);
            }
            saveAndRender();
        }

        function removeItem(id) {
            cart = cart.filter(c => c.id !== id);
            saveAndRender();
        }

        function renderCartPage() {
            const container = document.getElementById('cartListContainer');
            const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPerHari = cart.reduce((sum, item) => sum + (item.harga * item.qty), 0);

            document.getElementById('summaryQty').textContent = `${totalQty} Unit`;
            document.getElementById('summaryPerHari').textContent = formatRupiah(totalPerHari);
            document.getElementById('summaryMitra').textContent = cart.length > 0 ? (cart[0].mitraNama || 'Rimba Adventure') : '-';

            const btnPay = document.getElementById('btnLanjutBayar');
            if (cart.length === 0) {
                btnPay.classList.add('opacity-50', 'pointer-events-none');
                container.innerHTML = `
                    <div class="bg-white rounded-3xl border border-slate-200/80 p-12 text-center">
                        <p class="text-base font-extrabold text-slate-800">Keranjang sewa kamu masih kosong</p>
                        <p class="text-xs text-slate-500 mt-1">Pilih paket camping atau perlengkapan satuan dari katalog mitra terlebih dahulu.</p>
                        <a href="{{ route('mitra.katalog', ['id' => 1]) }}" class="inline-block mt-5 px-6 py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold transition">
                            Jelajahi Katalog Alat
                        </a>
                    </div>
                `;
                return;
            }

            btnPay.classList.remove('opacity-50', 'pointer-events-none');
            container.innerHTML = cart.map(item => `
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
                    <div class="flex items-center gap-4">
                        <img src="${item.foto}" alt="${item.nama}" class="w-20 h-20 rounded-2xl object-cover bg-slate-100 shrink-0">
                        <div>
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-rimba-soft text-rimba-primary text-[10px] font-bold mb-1">
                                ${item.kategori || 'Perlengkapan Outdoor'}
                            </span>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">${item.nama}</h3>
                            <p class="text-xs sm:text-sm font-bold text-rimba-coral mt-1">${formatRupiah(item.harga)} <span class="text-xs font-normal text-slate-400">/ hari</span></p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between sm:justify-end gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                        <div class="flex items-center gap-2 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                            <button type="button" onclick="changeQty('${item.id}', -1)" class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-xs font-extrabold hover:bg-slate-100 cursor-pointer">-</button>
                            <span class="text-xs sm:text-sm font-extrabold text-slate-800 px-2">${item.qty}</span>
                            <button type="button" onclick="changeQty('${item.id}', 1)" class="w-7 h-7 rounded-lg bg-rimba-primary text-white text-xs font-extrabold hover:bg-rimba-dark cursor-pointer">+</button>
                        </div>

                        <button type="button" onclick="removeItem('${item.id}')" class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>
            `).join('');
        }

        renderCartPage();
    </script>
</body>
</html>