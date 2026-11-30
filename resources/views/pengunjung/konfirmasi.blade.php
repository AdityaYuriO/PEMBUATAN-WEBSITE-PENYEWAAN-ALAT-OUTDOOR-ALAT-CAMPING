<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Sewa & Kode Booking — RimbaRent</title>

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

    <!-- ================= NAVBAR STEPPER ================= -->
    <header class="sticky top-0 z-50 bg-rimba-primary/95 backdrop-blur-md border-b border-white/10 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-4">

                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-md group-hover:scale-105 transition-transform">
                        R
                    </div>
                    <div>
                        <span class="block text-white font-extrabold text-lg tracking-tight leading-none">RimbaRent</span>
                        <span class="block text-[10px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">Sewa Alat Outdoor</span>
                    </div>
                </a>

                <div class="hidden md:flex items-center gap-3 text-xs font-bold text-white/80">
                    <span class="flex items-center gap-1.5 text-emerald-300">
                        <span class="w-5 h-5 rounded-full bg-emerald-400/20 border border-emerald-300 text-emerald-200 text-[10px] flex items-center justify-center">✓</span>
                        1. Keranjang
                    </span>
                    <span class="w-8 h-px bg-white/20"></span>
                    <span class="flex items-center gap-1.5 text-emerald-300">
                        <span class="w-5 h-5 rounded-full bg-emerald-400/20 border border-emerald-300 text-emerald-200 text-[10px] flex items-center justify-center">✓</span>
                        2. Bayar QRIS & Bukti
                    </span>
                    <span class="w-8 h-px bg-white/20"></span>
                    <span class="flex items-center gap-1.5 text-white">
                        <span class="w-5 h-5 rounded-full bg-rimba-coral text-white text-[10px] flex items-center justify-center">3</span>
                        3. Konfirmasi Mitra
                    </span>
                </div>

                @if(Auth::check())
                    <div class="flex items-center gap-2.5 shrink-0">
                        <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center shrink-0 shadow-xs">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-xs font-extrabold text-white leading-tight">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-medium text-emerald-300/90 leading-tight mt-0.5">Identitas Terverifikasi</p>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20">

        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                    <span>‹</span>
                    <span>Kembali ke Beranda</span>
                </a>
                <div class="text-xs text-slate-500 flex items-center gap-1.5">
                    <span>Pesanan Saya</span>
                    <span>›</span>
                    <span id="breadcrumbBookingCode" class="font-bold text-slate-800">Bukti Konfirmasi Sewa (Menunggu Admin)</span>
                </div>
            </div>

            <button type="button" id="btnToggleStatus" onclick="toggleStatusKonfirmasi()" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold shadow-xs transition cursor-pointer">
                Simulasikan Admin Menyetujui Bukti QRIS →
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI ================= -->
            <div class="lg:col-span-8 space-y-5">

                <!-- Card Status Konfirmasi & Kode Booking Terkunci -->
                <section id="statusBannerCard" class="rounded-3xl bg-gradient-to-r from-amber-500 to-amber-600 p-6 sm:p-7 text-white shadow-md transition-all">
                    <div class="flex items-start gap-4">
                        <div id="statusIconBox" class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-2xl shrink-0">
                            ⏳
                        </div>
                        <div class="flex-1 min-w-0">
                            <span id="statusPillBadge" class="inline-block px-3 py-0.5 rounded-full bg-white/20 text-[10px] font-extrabold uppercase tracking-wider mb-1.5">
                                MENUNGGU KONFIRMASI ADMIN
                            </span>
                            <h1 id="statusMainTitle" class="text-xl sm:text-2xl font-extrabold tracking-tight">
                                Bukti Pembayaran QRIS Sedang Diverifikasi Admin
                            </h1>
                            <p id="statusSubDesc" class="text-xs sm:text-sm text-white/90 mt-1">
                                Kode booking dikunci sementara hingga admin / mitra menyetujui bukti pembayaran QRIS kamu.
                            </p>
                        </div>
                    </div>

                    <!-- Box Kode Booking -->
                    <div class="mt-5 pt-4 border-t border-white/20 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-[10px] uppercase tracking-wider font-bold text-white/80">Kode Booking Penyewaan</p>
                            <div id="bookingLockedBox" class="mt-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-black/20 border border-white/25 text-sm font-extrabold tracking-wide">
                                <span>🔒</span>
                                <span>TERKUNCI • MENUNGGU ADMIN</span>
                            </div>
                            <p id="bookingCodeDisplay" class="hidden text-xl sm:text-2xl font-extrabold tracking-wide mt-0.5">RMB-20261130-089</p>
                            <p id="bookingTimeNote" class="text-[11px] text-white/85 mt-1">Kode booking akan terbuka otomatis setelah dikonfirmasi admin.</p>
                        </div>

                        <button type="button" id="btnSalinKode" onclick="salinKodeBooking()" disabled class="px-4 py-2 rounded-xl bg-white/40 text-white/80 text-xs font-extrabold cursor-not-allowed transition">
                            🔒 Kode Terkunci
                        </button>
                    </div>
                </section>

                <!-- Informasi Pengambilan & Pengembalian -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs">
                    <h2 class="text-base font-extrabold text-slate-900 mb-4">Informasi Pengambilan & Pengembalian Alat</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div class="p-4 rounded-2xl bg-rimba-soft/70 border border-emerald-200/80">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-800">Jadwal Pengambilan Alat</p>
                            <p id="jadwalAmbilText" class="text-sm font-extrabold text-slate-900 mt-1">Selasa, 1 Desember 2026</p>
                            <p class="text-xs font-semibold text-emerald-700 mt-0.5">Pukul 16:00 WIB (Ambil di Toko)</p>
                        </div>

                        <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-800">Batas Pengembalian Alat (<span id="infoDurasiLabel">2 Hari</span>)</p>
                            <p id="jadwalKembaliText" class="text-sm font-extrabold text-slate-900 mt-1">Kamis, 3 Desember 2026</p>
                            <p class="text-xs font-semibold text-amber-700 mt-0.5">Maksimal Pukul 18:00 WIB</p>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100">
                        <p class="text-[11px] text-slate-400 font-semibold">Lokasi Pengambilan Toko Mitra</p>
                        <p id="infoMitraNama" class="text-sm font-extrabold text-slate-900 mt-0.5">Rimba Adventure Bandung</p>
                        <p class="text-xs text-slate-500 mt-0.5">Jl. Dago Asri No. 42, Kec. Coblong, Kota Bandung • Telp/WA: 0821-8899-4422</p>

                        <div class="mt-3 p-3 rounded-xl bg-slate-50 border border-slate-200/70 text-[11px] text-slate-700">
                            <span class="font-extrabold">Syarat Pengambilan:</span> Sebutkan/tunjukkan <span class="font-bold">Kode Booking</span> (setelah dikonfirmasi admin) serta <span class="font-bold">e-KTP asli</span> atas nama <span class="font-bold">{{ Auth::check() ? Auth::user()->name : 'Penyewa' }}</span> kepada petugas toko.
                        </div>
                    </div>
                </section>

                <!-- Daftar Perlengkapan -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <h2 class="text-base font-extrabold text-slate-900">
                            Daftar Perlengkapan (<span id="totalUnitItemList">0 Unit</span>)
                        </h2>
                        <span id="qcBadgeText" class="text-xs font-bold text-amber-600">⏳ Menunggu Konfirmasi Admin</span>
                    </div>

                    <div id="konfirmasiItemsList" class="divide-y divide-slate-100"></div>

                    <div class="mt-4 p-3.5 rounded-2xl bg-rimba-soft/60 border border-emerald-200/70 text-xs text-rimba-primary font-semibold">
                        <span id="mitraNoteText">Pesan Admin/Mitra: "Pesananmu sudah masuk antrean pengecekan bukti QRIS. Kode booking akan terbuka setelah admin menyetujui pembayaranmu."</span>
                    </div>
                </section>

            </div>

            <!-- ================= KOLOM KANAN: RINGKASAN KODE & PEMBAYARAN ================= -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm space-y-5">

                <!-- Kartu Kode Booking Pengambilan (Tanpa QR Code) -->
                <div class="text-center pb-5 border-b border-slate-100">
                    <h2 class="text-base font-extrabold text-slate-900">Kode Booking Pengambilan</h2>
                    <p id="kodeSubInstruction" class="text-xs text-slate-500 mt-1">
                        Kode booking dikunci sampai bukti QRIS dikonfirmasi admin
                    </p>

                    <div id="sidebarKodeBox" class="mt-4 p-4 rounded-2xl border-2 border-dashed border-amber-300 bg-amber-50/70">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Status Kode Booking</p>
                        <p id="sidebarKodeValue" class="text-base font-extrabold text-amber-800 mt-1">
                            🔒 Terkunci • Menunggu Admin
                        </p>
                    </div>
                </div>

                <!-- Detail Pembayaran QRIS -->
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-extrabold text-slate-900">Detail Pembayaran QRIS</h3>
                        <span id="paymentBadge" class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-extrabold">
                            MENUNGGU VERIFIKASI
                        </span>
                    </div>

                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Metode Pembayaran</span>
                            <span class="font-bold text-slate-800">QRIS Mitra</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">No. Referensi / RRN</span>
                            <span class="font-bold text-slate-800">QR202611309981204</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Status Bukti Unggahan</span>
                            <span id="buktiStatusText" class="font-bold text-amber-600">⏳ Menunggu Admin</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500">Biaya Layanan Platform</span>
                            <span class="font-bold text-emerald-600">Rp 0</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline justify-between">
                        <span class="text-xs font-extrabold text-slate-800">Total Tagihan</span>
                        <span id="detailTotalBayar" class="text-lg font-extrabold text-rimba-primary">Rp 0</span>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="space-y-2.5 pt-1">
                    <button type="button" onclick="window.print()" class="w-full py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-xs transition cursor-pointer">
                        ⬇ Unduh Bukti Booking (PDF)
                    </button>
                    <a href="https://maps.google.com/?q=Coblong+Bandung" target="_blank" rel="noopener" class="block w-full py-3 rounded-xl bg-white hover:bg-rimba-soft border border-rimba-primary/30 text-rimba-primary text-center text-xs font-extrabold transition">
                        📍 Buka Rute Toko di Maps
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="block w-full py-3 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-center text-xs font-extrabold shadow-md shadow-rimba-coral/20 transition">
                        Kembali ke Daftar Mitra
                    </a>
                </div>

                <p class="text-[10px] text-center text-slate-400 leading-relaxed">
                    Butuh perubahan jam ambil alat? Hubungi admin/mitra minimal 2 jam sebelum jadwal pengambilan.
                </p>

            </aside>

        </div>
    </main>

    <script>
        let isConfirmedByAdmin = false;
        const lastOrder = JSON.parse(localStorage.getItem('rimbarent_last_order') || 'null');
        const durasiHari = lastOrder?.durasiHari || parseInt(localStorage.getItem('rimbarent_durasi') || '2', 10) || 2;
        const bookingCode = lastOrder?.kodeBooking || 'RMB-20261130-089';

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function salinKodeBooking() {
            if (!isConfirmedByAdmin) return;
            navigator.clipboard?.writeText(bookingCode);
            alert(`Kode booking ${bookingCode} berhasil disalin!`);
        }

        function toggleStatusKonfirmasi() {
            isConfirmedByAdmin = !isConfirmedByAdmin;
            applyConfirmationState();
        }

        function applyConfirmationState() {
            const banner = document.getElementById('statusBannerCard');
            const iconBox = document.getElementById('statusIconBox');
            const pill = document.getElementById('statusPillBadge');
            const title = document.getElementById('statusMainTitle');
            const desc = document.getElementById('statusSubDesc');
            const lockedBox = document.getElementById('bookingLockedBox');
            const codeDisplay = document.getElementById('bookingCodeDisplay');
            const timeNote = document.getElementById('bookingTimeNote');
            const btnSalin = document.getElementById('btnSalinKode');
            const qcBadge = document.getElementById('qcBadgeText');
            const mitraNote = document.getElementById('mitraNoteText');
            const kodeSub = document.getElementById('kodeSubInstruction');
            const sidebarKodeBox = document.getElementById('sidebarKodeBox');
            const sidebarKodeValue = document.getElementById('sidebarKodeValue');
            const payBadge = document.getElementById('paymentBadge');
            const buktiStatus = document.getElementById('buktiStatusText');
            const btnToggle = document.getElementById('btnToggleStatus');
            const breadcrumbCode = document.getElementById('breadcrumbBookingCode');

            if (isConfirmedByAdmin) {
                banner.className = 'rounded-3xl bg-gradient-to-r from-rimba-dark via-rimba-primary to-rimba-light p-6 sm:p-7 text-white shadow-md transition-all';
                iconBox.textContent = '✓';
                pill.textContent = '✓ DIKONFIRMASI ADMIN / MITRA';
                title.textContent = 'Pengajuan Sewa & Pembayaran QRIS Disetujui!';
                desc.textContent = 'Bukti pembayaran telah diverifikasi admin, stok alat telah dikunci, dan kode booking sudah aktif.';
                lockedBox.classList.add('hidden');
                codeDisplay.classList.remove('hidden');
                codeDisplay.textContent = bookingCode;
                breadcrumbCode.textContent = `Bukti Konfirmasi Sewa #${bookingCode}`;
                timeNote.textContent = 'Dikonfirmasi oleh Admin • Tunjukkan kode booking saat ambil alat';
                btnSalin.disabled = false;
                btnSalin.className = 'px-4 py-2 rounded-xl bg-white text-rimba-primary hover:bg-rimba-soft text-xs font-extrabold shadow-xs transition cursor-pointer';
                btnSalin.textContent = '📋 Salin Kode';
                qcBadge.className = 'text-xs font-bold text-emerald-600';
                qcBadge.textContent = '✓ Semua unit lolos cek fisik (QC)';
                mitraNote.textContent = 'Pesan Mitra: "Bukti pembayaran sudah dikonfirmasi admin dan perlengkapanmu sudah kami siapkan. Ditunggu di toko ya!"';
                kodeSub.textContent = 'Tunjukkan kode booking ini ke petugas kasir saat tiba di toko';
                sidebarKodeBox.className = 'mt-4 p-4 rounded-2xl border-2 border-emerald-300 bg-rimba-soft/70';
                sidebarKodeValue.className = 'text-lg font-extrabold text-rimba-primary mt-1 tracking-wide';
                sidebarKodeValue.textContent = `#${bookingCode}`;
                payBadge.className = 'px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold';
                payBadge.textContent = 'LUNAS (100%)';
                buktiStatus.className = 'font-bold text-emerald-600';
                buktiStatus.textContent = '✓ Terverifikasi Admin';
                btnToggle.className = 'px-4 py-2 rounded-xl bg-slate-700 hover:bg-slate-800 text-white text-xs font-extrabold shadow-xs transition cursor-pointer';
                btnToggle.textContent = '← Kembali ke Mode Menunggu Admin';
            } else {
                banner.className = 'rounded-3xl bg-gradient-to-r from-amber-500 to-amber-600 p-6 sm:p-7 text-white shadow-md transition-all';
                iconBox.textContent = '⏳';
                pill.textContent = 'MENUNGGU KONFIRMASI ADMIN';
                title.textContent = 'Bukti Pembayaran QRIS Sedang Diverifikasi Admin';
                desc.textContent = 'Kode booking dikunci sementara hingga admin / mitra menyetujui bukti pembayaran QRIS kamu.';
                lockedBox.classList.remove('hidden');
                codeDisplay.classList.add('hidden');
                breadcrumbCode.textContent = 'Bukti Konfirmasi Sewa (Menunggu Admin)';
                timeNote.textContent = 'Kode booking akan terbuka otomatis setelah dikonfirmasi admin.';
                btnSalin.disabled = true;
                btnSalin.className = 'px-4 py-2 rounded-xl bg-white/40 text-white/80 text-xs font-extrabold cursor-not-allowed transition';
                btnSalin.textContent = '🔒 Kode Terkunci';
                qcBadge.className = 'text-xs font-bold text-amber-600';
                qcBadge.textContent = '⏳ Menunggu Konfirmasi Admin';
                mitraNote.textContent = 'Pesan Admin/Mitra: "Pesananmu sudah masuk antrean pengecekan bukti QRIS. Kode booking akan terbuka setelah admin menyetujui pembayaranmu."';
                kodeSub.textContent = 'Kode booking dikunci sampai bukti QRIS dikonfirmasi admin';
                sidebarKodeBox.className = 'mt-4 p-4 rounded-2xl border-2 border-dashed border-amber-300 bg-amber-50/70';
                sidebarKodeValue.className = 'text-base font-extrabold text-amber-800 mt-1';
                sidebarKodeValue.textContent = '🔒 Terkunci • Menunggu Admin';
                payBadge.className = 'px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-700 text-[10px] font-extrabold';
                payBadge.textContent = 'MENUNGGU VERIFIKASI';
                buktiStatus.className = 'font-bold text-amber-600';
                buktiStatus.textContent = '⏳ Menunggu Admin';
                btnToggle.className = 'px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-extrabold shadow-xs transition cursor-pointer';
                btnToggle.textContent = 'Simulasikan Admin Menyetujui Bukti QRIS →';
            }
        }

        function renderKonfirmasiData() {
            const rawCart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');
            const items = (lastOrder?.items && lastOrder.items.length > 0)
                ? lastOrder.items
                : rawCart.filter(i => i.selected !== false);

            const mitraName = lastOrder?.mitraNama || items[0]?.mitraNama || 'Rimba Adventure Bandung';
            document.getElementById('infoMitraNama').textContent = mitraName;
            document.getElementById('infoDurasiLabel').textContent = `${durasiHari} Hari`;

            const totalUnit = items.reduce((sum, i) => sum + i.qty, 0);
            const computedHarga = items.reduce((sum, i) => sum + (i.harga * i.qty * durasiHari), 0);
            const totalHarga = lastOrder?.nominalTransfer || computedHarga;

            document.getElementById('totalUnitItemList').textContent = `${totalUnit} Unit`;
            document.getElementById('detailTotalBayar').textContent = formatRupiah(totalHarga);

            const listEl = document.getElementById('konfirmasiItemsList');
            if (items.length === 0) {
                listEl.innerHTML = `<p class="py-4 text-xs text-slate-400 italic">Tidak ada item tersimpan di sesi keranjang.</p>`;
                return;
            }

            listEl.innerHTML = items.map(item => {
                const sub = item.harga * item.qty * durasiHari;
                const foto = item.foto || 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=200&q=80';
                return `
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <img src="${foto}" alt="${item.nama}" class="w-12 h-12 rounded-xl object-cover bg-rimba-soft shrink-0">
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-slate-900 truncate">${item.nama}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    ${item.qty} unit × ${formatRupiah(item.harga)} × ${durasiHari} hari${item.catatan ? ` • Catatan: ${item.catatan}` : ''}
                                </p>
                            </div>
                        </div>
                        <p class="text-sm font-extrabold text-slate-900 shrink-0">${formatRupiah(sub)}</p>
                    </div>
                `;
            }).join('');
        }

        applyConfirmationState();
        renderKonfirmasiData();
    </script>
</body>
</html>