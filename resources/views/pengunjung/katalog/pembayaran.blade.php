<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Sewa & Pembayaran QRIS — RimbaRent</title>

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
                            dark: '#143122',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F5F3E7',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col justify-between selection:bg-rimba-coral selection:text-white">

    <!-- ================= NAVBAR STEPPER ================= -->
    <header class="sticky top-0 z-40 bg-rimba-primary text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-sm">
                    R
                </div>
                <div>
                    <span class="block font-extrabold text-base sm:text-lg tracking-tight leading-none">RimbaRent</span>
                    <span class="block text-[9px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">SEWA ALAT OUTDOOR</span>
                </div>
            </a>

            <!-- 3-Step Indicator -->
            <div class="hidden md:flex items-center gap-3 text-xs font-bold">
                <a href="{{ route('halaman.keranjang') }}" class="flex items-center gap-2 text-emerald-100 hover:text-white transition">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[11px]">✓</span>
                    <span>1. Keranjang</span>
                </a>
                <div class="w-10 h-px bg-white/25"></div>
                <div class="flex items-center gap-2 text-white">
                    <span class="w-6 h-6 rounded-full bg-rimba-coral text-white flex items-center justify-center text-[11px] font-extrabold">2</span>
                    <span>2. Bayar QRIS & Unggah Bukti</span>
                </div>
                <div class="w-10 h-px bg-white/25"></div>
                <div class="flex items-center gap-2 text-emerald-200/60">
                    <span class="w-6 h-6 rounded-full bg-white/15 text-emerald-200/80 flex items-center justify-center text-[11px]">3</span>
                    <span>3. Konfirmasi Mitra</span>
                </div>
            </div>

            <!-- Profil Akun Terverifikasi -->
            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'SR', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-extrabold text-white leading-none">{{ Auth::user()->name ?? 'Siti Rahmawati' }}</p>
                    <p class="text-[10px] text-emerald-200/80 mt-1">Identitas Terverifikasi</p>
                </div>
            </div>

        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 flex-1">
        
        <!-- Breadcrumb & Tombol Kembali -->
        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.keranjang') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span class="w-4 h-4 rounded-full bg-slate-100 flex items-center justify-center text-[10px]">‹</span>
                <span>Kembali ke Keranjang</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <a href="{{ route('halaman.keranjang') }}" class="hover:text-rimba-primary">Keranjang Sewa</a>
                <span>›</span>
                <span class="font-bold text-slate-800">Ajukan Sewa & Pembayaran QRIS</span>
            </div>
        </div>

        <!-- Judul Halaman -->
        <div class="mb-6">
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tracking-tight">Ajukan Sewa & Pembayaran QRIS</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Selesaikan pembayaran via QRIS dan unggah detail bukti transaksi agar pesanan langsung diproses mitra.</p>
        </div>

        <form onsubmit="submitPengajuanQRIS(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            
            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <div class="lg:col-span-7 space-y-6">
                
                <!-- CARD 1: DATA PENYEWA & JAMINAN IDENTITAS -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                        <h2 class="text-base font-extrabold text-slate-900">1. Data Penyewa & Jaminan Identitas</h2>
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                            ✓ Akun Terverifikasi
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <p class="text-[11px] text-slate-400 font-medium">Nama Lengkap Penyewa</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">{{ Auth::user()->name ?? 'Siti Rahmawati' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-medium">Nomor WhatsApp Aktif</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">{{ Auth::user()->no_hp ?? '0812-3456-7890' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-slate-400 font-medium">Kartu Identitas Jaminan</p>
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900 mt-0.5">e-KTP (32730145••••0004)</p>
                        </div>
                    </div>

                    <div class="px-4 py-3 rounded-xl bg-rimba-soft/80 border border-emerald-200/60 flex items-center gap-2.5 text-xs text-emerald-900">
                        <span class="w-4 h-4 rounded-full bg-emerald-700 text-white text-[10px] font-bold flex items-center justify-center shrink-0">i</span>
                        <p>Wajib menunjukkan <strong class="font-extrabold">e-KTP asli</strong> atas nama {{ Auth::user()->name ?? 'Siti Rahmawati' }} saat mengambil alat di lokasi mitra rental.</p>
                    </div>
                </section>

                <!-- CARD 2: JADWAL PENGAMBILAN & PENGEMBALIAN ALAT -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                        <h2 class="text-base font-extrabold text-slate-900">2. Jadwal Pengambilan & Pengembalian Alat</h2>
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-orange-50 border border-orange-200 text-rimba-coral text-xs font-extrabold">
                            <span>Durasi:</span>
                            <select id="durasiSelect" onchange="updateTanggalKembali()" class="bg-transparent font-extrabold text-rimba-coral focus:outline-none cursor-pointer">
                                <option value="1">1 Hari</option>
                                <option value="2" selected>2 Hari</option>
                                <option value="3">3 Hari</option>
                                <option value="4">4 Hari</option>
                                <option value="5">5 Hari</option>
                                <option value="7">7 Hari</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Mulai Sewa (Pengambilan) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="tglMulai" onchange="updateTanggalKembali()" required class="w-full h-11 px-3.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Estimasi Jam Ambil di Toko <span class="text-rose-500">*</span>
                            </label>
                            <select id="jamAmbil" onchange="updateTanggalKembali()" class="w-full h-11 px-3.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                <option value="08:00">08:00 WIB (Pagi)</option>
                                <option value="10:00">10:00 WIB (Pagi)</option>
                                <option value="13:00">13:00 WIB (Siang)</option>
                                <option value="16:00" selected>16:00 WIB (Sore)</option>
                                <option value="19:00">19:00 WIB (Malam)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal & Batas Pengembalian
                            </label>
                            <div id="tglKembaliBox" class="w-full h-11 px-3.5 rounded-xl bg-slate-100/90 border border-slate-200/80 flex items-center text-xs sm:text-sm font-bold text-slate-800">
                                Kamis, 26 November 2026 • Maks. 18:00 WIB
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tujuan Pendakian / Lokasi Camp <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="tujuanCamp" required placeholder="Contoh: Gunung Papandayan, Garut" value="Gunung Papandayan, Garut" class="w-full h-11 px-3.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                        </div>
                    </div>

                    <p class="text-[11px] text-slate-500">
                        <span class="font-bold text-emerald-700">Lokasi Ambil:</span> <span id="lokasiMitraText">Rimba Adventure Bandung — Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung</span> (07:00 – 22:00 WIB)
                    </p>
                </section>

                <!-- CARD 3: PEMBAYARAN QRIS & UNGGAH DETAIL TRANSAKSI -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-base font-extrabold text-slate-900">3. Pembayaran QRIS & Unggah Detail Transaksi</h2>
                        <span class="px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                            100% QRIS Resmi
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                        
                        <!-- Kiri: Kartu Gambar QRIS Merchant via Route Storage -->
                        <div class="md:col-span-5 rounded-2xl border border-slate-200/90 bg-slate-50/60 p-4 text-center">
                            <p class="text-xs font-extrabold text-slate-900 tracking-wide">QRIS</p>
                            <p class="text-[9px] text-slate-400">QR Code Standar Pembayaran Nasional</p>
                            <p class="text-[11px] font-extrabold text-rimba-primary mt-2">boking outdoor, Mainan</p>
                            <p class="text-[9px] text-slate-500 font-semibold mb-3">NMID: ID1026650837812 • A01</p>

                            <!-- Gambar QRIS dari storage/app/public/qris/cdd8033e-e88f-40fe-bed7-3a7bd6928307.jpg -->
                            <div onclick="openQrisModal()" title="Klik untuk memperbesar QRIS" class="w-44 mx-auto bg-white p-2 rounded-2xl border border-slate-200 shadow-2xs cursor-zoom-in hover:ring-2 hover:ring-rimba-primary transition">
                                <img id="qrisImage" src="{{ route('qris.image', ['filename' => 'cdd8033e-e88f-40fe-bed7-3a7bd6928307.jpg']) }}" alt="QRIS boking outdoor, Mainan" class="w-full h-auto rounded-xl object-contain">
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1.5">Klik gambar untuk memperbesar QRIS</p>

                            <p class="text-[10px] text-slate-400 mt-3">Total Nominal Pembayaran:</p>
                            <p id="qrisCardAmount" class="text-base font-extrabold text-rimba-primary">Rp 250.000</p>

                            <a href="{{ route('qris.image', ['filename' => 'cdd8033e-e88f-40fe-bed7-3a7bd6928307.jpg']) }}" download="QRIS-boking-outdoor-Mainan.jpg" class="mt-3 w-full py-2 px-3 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-700 flex items-center justify-center gap-1.5 transition">
                                <span>↓</span>
                                <span>Unduh Gambar QRIS</span>
                            </a>
                        </div>

                        <!-- Kanan: Detail & Bukti Pembayaran QRIS -->
                        <div class="md:col-span-7 space-y-3.5">
                            <div>
                                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900">Detail & Bukti Pembayaran QRIS</h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Scan QRIS di samping menggunakan M-Banking atau E-Wallet (GoPay, OVO, DANA, ShopeePay).</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Aplikasi / Bank Pengirim <span class="text-rose-500">*</span>
                                    </label>
                                    <select required class="w-full h-10 px-3 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                        <option value="BCA Mobile / Blu">BCA Mobile / Blu</option>
                                        <option value="BRI / BRImo">BRI / BRImo</option>
                                        <option value="Mandiri / Livin">Mandiri / Livin'</option>
                                        <option value="GoPay">GoPay</option>
                                        <option value="DANA">DANA</option>
                                        <option value="OVO">OVO</option>
                                        <option value="ShopeePay">ShopeePay</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        No. Referensi / RRN Transaksi <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" required placeholder="Contoh: QR202611249981204" class="w-full h-10 px-3 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Nama Pemilik Akun Pengirim <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" required value="{{ Auth::user()->name ?? 'Siti Rahmawati' }}" class="w-full h-10 px-3 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Nominal Ditransfer <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="nominalInput" readonly value="Rp 250.000" class="w-full h-10 px-3 rounded-xl bg-rimba-soft/70 border border-emerald-600/40 text-xs font-extrabold text-rimba-primary focus:outline-none">
                                </div>
                            </div>

                            <!-- Dropzone Upload Bukti QRIS -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1.5">
                                    Unggah Bukti / Screenshot Detail Transaksi QRIS <span class="text-rose-500">*</span>
                                </label>
                                <label for="buktiQrisFile" class="block border-2 border-dashed border-emerald-700/35 hover:border-rimba-primary bg-rimba-soft/30 hover:bg-rimba-soft/60 rounded-2xl p-4 text-center cursor-pointer transition">
                                    <input type="file" id="buktiQrisFile" accept="image/png,image/jpeg,image/webp" required onchange="previewBukti(event)" class="hidden">
                                    
                                    <div id="uploadPlaceholder">
                                        <div class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-rimba-primary flex items-center justify-center mx-auto mb-2 shadow-2xs">
                                            📄
                                        </div>
                                        <p class="text-xs font-bold text-slate-800">
                                            Klik untuk unggah bukti transaksi QRIS <span class="text-rimba-coral underline">(Pilih Gambar)</span>
                                        </p>
                                        <p class="text-[10px] text-slate-400 mt-1">
                                            Pastikan status "Berhasil", nominal sesuai, & nama merchant <strong class="text-slate-600">boking outdoor, Mainan</strong> terlihat jelas.
                                        </p>
                                    </div>

                                    <div id="uploadPreviewBox" class="hidden space-y-2">
                                        <img id="buktiPreviewImg" src="" alt="Preview Bukti QRIS" class="max-h-36 mx-auto rounded-xl border border-slate-200 shadow-xs">
                                        <p id="buktiFileName" class="text-[11px] font-bold text-emerald-700"></p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="pt-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Tambahan untuk Mitra (Opsional)</label>
                        <input type="text" placeholder="Mohon siapkan unit tenda warna terakota/hijau jika tersedia, terima kasih." class="w-full h-11 px-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                    </div>
                </section>

                <!-- Checkbox Persetujuan -->
                <label class="flex items-center gap-3 px-1 cursor-pointer select-none">
                    <input type="checkbox" required checked class="w-4 h-4 rounded accent-rimba-primary">
                    <span class="text-xs font-semibold text-slate-700">
                        Saya menyatakan bukti transaksi QRIS di atas valid dan menyetujui aturan pengembalian alat sesuai jadwal yang dipilih.
                    </span>
                </label>

            </div>

            <!-- ================= KOLOM KANAN: RINGKASAN PESANAN (5 KOLOM) ================= -->
            <aside class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm sticky top-28 space-y-5">
                
                <!-- Info Mitra -->
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div id="summaryMitraBadge" class="w-11 h-11 rounded-full bg-rimba-primary text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                        R
                    </div>
                    <div>
                        <h3 id="summaryMitraNama" class="text-sm sm:text-base font-extrabold text-slate-900">Rimba Adventure Bandung</h3>
                        <p class="text-[11px] font-bold text-emerald-700 mt-0.5">✓ Mitra Resmi • QRIS: boking outdoor, Mainan</p>
                    </div>
                </div>

                <!-- Daftar Alat yang Diajukan -->
                <div>
                    <p id="summaryItemsTitle" class="text-xs font-bold text-slate-500 mb-3">Alat yang Diajukan (0 Unit • 2 Hari)</p>
                    <div id="checkoutItemsList" class="space-y-3 max-h-64 overflow-y-auto pr-1"></div>
                </div>

                <!-- Rincian Biaya -->
                <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs">
                    <div class="flex justify-between text-slate-500">
                        <span id="subtotalLabel">Subtotal Sewa Alat (2 Hari)</span>
                        <span id="subtotalNominal" class="font-bold text-slate-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Metode Pembayaran</span>
                        <span class="font-bold text-slate-800">QRIS (boking outdoor, Mainan)</span>
                    </div>
                    <div class="flex justify-between text-slate-500">
                        <span>Biaya Layanan Platform</span>
                        <span class="font-bold text-emerald-600">Gratis (Rp 0)</span>
                    </div>
                </div>

                <!-- Total Dibayar via QRIS -->
                <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-extrabold text-slate-900">Total Dibayar via QRIS</span>
                    <span id="grandTotalText" class="text-xl sm:text-2xl font-extrabold text-rimba-primary">Rp 0</span>
                </div>

                <!-- Box Proses Verifikasi -->
                <div class="p-4 rounded-2xl bg-rimba-soft/80 border border-emerald-200/70 text-[11px] text-emerald-950 space-y-1">
                    <p class="font-extrabold text-emerald-900">Proses Verifikasi Pembayaran QRIS:</p>
                    <p>1. Mitra mencocokkan bukti & mutasi QRIS (±10 menit).</p>
                    <p>2. Status berubah menjadi "Lunas & Siap Diambil".</p>
                    <p>3. Tunjukkan kode booking & e-KTP asli saat ambil alat.</p>
                </div>

                <!-- Tombol Submit Utama -->
                <button type="submit" class="w-full py-4 rounded-2xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-sm font-extrabold shadow-lg shadow-rimba-coral/25 transition transform hover:-translate-y-0.5 cursor-pointer">
                    Kirim Pengajuan & Bukti QRIS
                </button>

                <p class="text-[10px] text-center text-slate-400">
                    Dana masuk 100% langsung ke rekening QRIS mitra rental
                </p>
            </aside>

        </form>
    </main>

    <!-- ================= MODAL ZOOM QRIS ================= -->
    <div id="qrisZoomModal" onclick="closeQrisModal()" class="hidden fixed inset-0 z-50 bg-slate-900/75 backdrop-blur-xs flex items-center justify-center p-4">
        <div onclick="event.stopPropagation()" class="bg-white rounded-3xl max-w-sm w-full p-5 text-center shadow-2xl">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-extrabold text-slate-800">Scan QRIS Pembayaran</span>
                <button type="button" onclick="closeQrisModal()" class="w-7 h-7 rounded-full bg-slate-100 hover:bg-slate-200 text-xs font-bold cursor-pointer">✕</button>
            </div>
            <img src="{{ route('qris.image', ['filename' => 'cdd8033e-e88f-40fe-bed7-3a7bd6928307.jpg']) }}" alt="QRIS Full" class="w-full rounded-2xl border border-slate-200">
            <a href="{{ route('qris.image', ['filename' => 'cdd8033e-e88f-40fe-bed7-3a7bd6928307.jpg']) }}" download="QRIS-boking-outdoor-Mainan.jpg" class="mt-4 block w-full py-2.5 rounded-xl bg-rimba-primary text-white text-xs font-bold">
                ↓ Simpan QRIS ke Galeri
            </a>
        </div>
    </div>

    <!-- ================= MODAL SUKSES PENGAJUAN ================= -->
    <div id="successModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-7 text-center shadow-2xl">
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-2xl font-extrabold mx-auto mb-4">
                ✓
            </div>
            <h3 class="text-xl font-extrabold text-slate-900">Bukti QRIS Berhasil Dikirim!</h3>
            <p class="text-xs sm:text-sm text-slate-500 mt-2">
                Mitra sedang memverifikasi pembayaranmu (±10 menit). Simpan kode booking berikut untuk pengambilan alat:
            </p>
            <div class="my-5 p-4 rounded-2xl bg-rimba-cream border-2 border-dashed border-rimba-primary/40">
                <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Kode Booking Pengambilan</p>
                <p id="kodeBookingText" class="text-2xl font-extrabold text-rimba-primary tracking-widest mt-1">RMB-8492</p>
            </div>
            <a href="{{ route('halaman.pengunjung') }}" onclick="localStorage.removeItem('rimbarent_cart')" class="block w-full py-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs sm:text-sm font-bold transition">
                Selesai & Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem('rimbarent_cart') || '[]');

        if (cart.length === 0) {
            cart = [
                { id: 'alt-1', nama: 'Tenda Dome 4P Waterproof', harga: 45000, qty: 1, mitraNama: 'Rimba Adventure Bandung', foto: 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=400&q=80' },
                { id: 'alt-2', nama: 'Carrier Gunung 60L + Raincover', harga: 30000, qty: 2, mitraNama: 'Rimba Adventure Bandung', foto: 'https://images.unsplash.com/photo-1501555088652-021faa106b9b?auto=format&fit=crop&w=400&q=80' },
                { id: 'alt-4', nama: 'Paket Kompor + Nesting Set', harga: 20000, qty: 1, mitraNama: 'Rimba Adventure Bandung', foto: 'https://images.unsplash.com/photo-1537225228614-56cc3556d7ed?auto=format&fit=crop&w=400&q=80' }
            ];
        }

        const namaMitra = cart[0].mitraNama || 'Rimba Adventure Bandung';
        document.getElementById('summaryMitraNama').textContent = namaMitra;
        document.getElementById('summaryMitraBadge').textContent = namaMitra.charAt(0).toUpperCase();

        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        document.getElementById('tglMulai').value = tomorrow.toISOString().split('T')[0];

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function formatTanggalIndo(dateObj) {
            return dateObj.toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function updateTanggalKembali() {
            const durasi = parseInt(document.getElementById('durasiSelect').value, 10) || 2;
            const tglMulaiVal = document.getElementById('tglMulai').value;
            const jamAmbil = document.getElementById('jamAmbil').value;

            if (tglMulaiVal) {
                const start = new Date(tglMulaiVal + 'T00:00:00');
                const end = new Date(start);
                end.setDate(start.getDate() + durasi);

                const [hh, mm] = jamAmbil.split(':').map(Number);
                const batasJam = String(Math.min(hh + 2, 22)).padStart(2, '0') + ':' + String(mm).padStart(2, '0');

                document.getElementById('tglKembaliBox').textContent = `${formatTanggalIndo(end)} • Maks. ${batasJam} WIB`;
            }

            renderRingkasan(durasi);
        }

        function renderRingkasan(durasi) {
            const totalUnit = cart.reduce((sum, i) => sum + i.qty, 0);
            const totalPerHari = cart.reduce((sum, i) => sum + (i.harga * i.qty), 0);
            const grandTotal = totalPerHari * durasi;

            document.getElementById('summaryItemsTitle').textContent = `Alat yang Diajukan (${totalUnit} Unit • ${durasi} Hari)`;
            document.getElementById('subtotalLabel').textContent = `Subtotal Sewa Alat (${durasi} Hari)`;
            document.getElementById('subtotalNominal').textContent = formatRupiah(grandTotal);
            document.getElementById('grandTotalText').textContent = formatRupiah(grandTotal);
            document.getElementById('qrisCardAmount').textContent = formatRupiah(grandTotal);
            document.getElementById('nominalInput').value = formatRupiah(grandTotal);

            const listContainer = document.getElementById('checkoutItemsList');
            listContainer.innerHTML = cart.map(item => `
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="${item.foto}" alt="${item.nama}" class="w-11 h-11 rounded-xl object-cover bg-rimba-soft shrink-0">
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">${item.nama}</p>
                            <p class="text-[11px] text-slate-400 mt-0.5">${item.qty} unit × ${formatRupiah(item.harga)} × ${durasi} hari</p>
                        </div>
                    </div>
                    <span class="text-xs font-extrabold text-slate-900 shrink-0">${formatRupiah(item.harga * item.qty * durasi)}</span>
                </div>
            `).join('');
        }

        function previewBukti(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('buktiPreviewImg').src = e.target.result;
                document.getElementById('buktiFileName').textContent = `✓ ${file.name} siap dikirim`;
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('uploadPreviewBox').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function openQrisModal() {
            document.getElementById('qrisZoomModal').classList.remove('hidden');
        }

        function closeQrisModal() {
            document.getElementById('qrisZoomModal').classList.add('hidden');
        }

        function submitPengajuanQRIS(e) {
            e.preventDefault();
            const randomCode = 'RMB-' + Math.floor(1000 + Math.random() * 9000);
            document.getElementById('kodeBookingText').textContent = randomCode;
            document.getElementById('successModal').classList.remove('hidden');
        }

        updateTanggalKembali();
    </script>
</body>
</html>