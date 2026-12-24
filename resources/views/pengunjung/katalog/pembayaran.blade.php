<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran & Unggah Bukti QRIS — RimbaRent</title>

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
                            dark: '#0B2347',
                            primary: '#1565D8',
                            light: '#0B4AB8',
                            soft: '#EEF2F7',
                            cream: '#F4F6FA',
                            coral: '#1565D8',
                            coralHover: '#0F4FB5',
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
            
            <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 shrink-0">
                <div class="w-10 h-10 rounded-xl bg-rimba-coral flex items-center justify-center text-white font-extrabold text-lg shadow-sm">
                    R
                </div>
                <div>
                    <span class="block font-extrabold text-base sm:text-lg tracking-tight leading-none">RimbaRent</span>
                    <span class="block text-[9px] font-semibold text-emerald-200/80 tracking-widest uppercase mt-1">SEWA ALAT OUTDOOR</span>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-3 text-xs font-bold">
                <span class="flex items-center gap-2 text-emerald-100">
                    <span class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[11px]">✓</span>
                    <span>1. Keranjang</span>
                </span>
                <div class="w-10 h-px bg-emerald-500/50"></div>
                <div class="flex items-center gap-2 text-white">
                    <span class="w-6 h-6 rounded-full bg-rimba-coral text-white flex items-center justify-center text-[11px] font-extrabold">2</span>
                    <span>2. Bayar QRIS &amp; Bukti</span>
                </div>
                <div class="w-10 h-px bg-emerald-500/50"></div>
                <span class="flex items-center gap-2 text-emerald-200/60">
                    <span class="w-6 h-6 rounded-full bg-white/10 text-emerald-200 flex items-center justify-center text-[11px]">3</span>
                    <span>3. Konfirmasi Operator</span>
                </span>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center">
                    {{ strtoupper(substr(Auth::user()->name ?? 'PY', 0, 2)) }}
                </div>
                <div class="hidden sm:block text-left">
                    <p class="text-xs font-extrabold text-white leading-none">{{ Auth::user()->name ?? 'Penyewa' }}</p>
                    <p class="text-[10px] text-emerald-200/80 mt-1">Checkout Penyewaan</p>
                </div>
            </div>

        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-7 flex-1">

        <div class="flex flex-wrap items-center gap-3 mb-5">
            <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white hover:bg-slate-50 border border-slate-200/90 text-xs font-bold text-slate-700 shadow-2xs transition">
                <span class="w-4 h-4 rounded-full bg-slate-100 flex items-center justify-center text-[10px]">‹</span>
                <span>Kembali ke Katalog</span>
            </a>
            <div class="text-xs text-slate-500 flex items-center gap-1.5">
                <span>Keranjang</span>
                <span>›</span>
                <span class="font-bold text-slate-800">Pembayaran &amp; Unggah Bukti QRIS</span>
            </div>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="formPembayaran" action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data"
              class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">
            @csrf

            <input type="hidden" name="total_harga" id="inputTotalHarga" value="{{ old('total_harga', 0) }}">
            <input type="hidden" name="detail_items" id="inputDetailItems" value="{{ old('detail_items', '[]') }}">

            <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Identitas Penyewa -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">1. Identitas Penyewa &amp; Jaminan e-KTP</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-2xl bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">Wajib Sesuai e-KTP</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_penyewa" required
                                   value="{{ old('nama_penyewa', Auth::user()->name ?? '') }}"
                                   placeholder="Nama sesuai e-KTP"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="text" name="no_wa" required
                                   value="{{ old('no_wa', Auth::user()->no_hp ?? '') }}"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">NIK e-KTP <span class="text-rose-500">*</span></label>
                            <input type="text" name="nik_ktp" required maxlength="16"
                                   value="{{ old('nik_ktp', Auth::user()->nik ?? '') }}"
                                   placeholder="16 digit NIK"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>
                    </div>
                </section>

                <!-- 2. Jadwal Sewa -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">2. Jadwal Pengambilan &amp; Pengembalian</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-2xl bg-orange-50 text-rimba-coral text-[11px] font-extrabold">Maks. Kembali 18:00 WIB</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Tanggal Mulai Sewa <span class="text-rose-500">*</span></label>
                            <input type="date" name="tanggal_mulai" id="tanggalMulai" required
                                   value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Estimasi Jam Ambil <span class="text-rose-500">*</span></label>
                            <select name="jam_ambil" required
                                    class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 bg-white focus:outline-none focus:border-rimba-primary">
                                <option value="08:00 WIB (Pagi)">08:00 WIB (Pagi)</option>
                                <option value="10:00 WIB (Pagi)">10:00 WIB (Pagi)</option>
                                <option value="13:00 WIB (Siang)">13:00 WIB (Siang)</option>
                                <option value="16:00 WIB (Sore)">16:00 WIB (Sore)</option>
                                <option value="19:00 WIB (Malam)">19:00 WIB (Malam)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Durasi Sewa (Hari) <span class="text-rose-500">*</span></label>
                            <input type="number" name="durasi_hari" id="durasiHari" min="1" max="30" required
                                   value="{{ old('durasi_hari', 2) }}"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1.5">Tanggal &amp; Batas Pengembalian <span class="text-rose-500">*</span></label>
                            <input type="text" name="tanggal_kembali" id="tanggalKembali" required readonly
                                   value="{{ old('tanggal_kembali') }}"
                                   class="w-full h-11 rounded-xl border border-slate-200 bg-slate-50 px-3.5 font-extrabold text-rimba-coral focus:outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1.5">Tujuan Pendakian / Lokasi Camp <span class="text-rose-500">*</span></label>
                            <input type="text" name="tujuan_pendakian" required
                                   value="{{ old('tujuan_pendakian') }}"
                                   placeholder="Contoh: Gunung Gede via Putri / Ranca Upas Ciwidey"
                                   class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>
                    </div>
                </section>

                <!-- 3. Ringkasan Alat yang Disewa -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">3. Ringkasan Alat yang Disewa</h2>
                        </div>
                        <span id="badgeJumlahItem" class="text-[11px] font-bold text-slate-500">0 Item</span>
                    </div>

                    <div id="listKeranjangCheckout" class="divide-y divide-slate-100 text-xs">
                        <p class="py-4 text-slate-400 text-center">Memuat daftar alat dari keranjang...</p>
                    </div>
                </section>

            </div>

            <!-- ================= KOLOM KANAN (5 KOLOM) ================= -->
            <aside class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm sticky top-28 space-y-5">

                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Pembayaran QRIS Resmi</h3>
                        <p class="text-[11px] text-slate-400">Scan QRIS di bawah menggunakan m-Banking / E-Wallet</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-2xl bg-emerald-50 text-emerald-700 text-[11px] font-extrabold">QRIS</span>
                </div>

                <!-- Barcode QRIS -->
                <div class="p-4 rounded-2xl bg-rimba-soft/50 border border-emerald-200/70 text-center space-y-2.5">
                    <div class="w-48 h-48 mx-auto bg-white p-2.5 rounded-2xl border border-slate-200 shadow-2xs flex items-center justify-center">
                        <img src="{{ asset('images/qris.jpg') }}"
                             onerror="this.onerror=null; this.src='{{ asset('storage/qris/qris.jpg') }}';"
                             alt="QRIS RimbaRent" class="w-full h-full object-contain rounded-xl">
                    </div>
                    <div>
                        <p class="text-xs font-extrabold text-rimba-primary">RIMBARENT OUTDOOR BANDUNG</p>
                        <p class="text-[11px] text-slate-500">NMID: ID1020304050607 • Mendukung DANA, GoPay, OVO, ShopeePay &amp; Semua Bank</p>
                    </div>
                </div>

                <!-- Total Tagihan -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-[11px] text-slate-500 font-semibold">Total Pembayaran (<span id="labelDurasiTotal">2</span> Hari)</p>
                        <p class="text-[10px] text-slate-400">Transfer sesuai nominal hingga digit terakhir</p>
                    </div>
                    <p id="tampilanTotalHarga" class="text-xl font-extrabold text-rimba-primary">Rp 0</p>
                </div>

                <!-- Input Detail & Bukti Transfer -->
                <div class="space-y-3.5 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Bank / E-Wallet Pengirim <span class="text-rose-500">*</span></label>
                            <input type="text" name="bank_pengirim" required
                                   value="{{ old('bank_pengirim') }}"
                                   placeholder="Contoh: DANA / BCA / GoPay"
                                   class="w-full h-10 rounded-xl border border-slate-200 px-3 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">No. Referensi / RRN <span class="text-rose-500">*</span></label>
                            <input type="text" name="no_referensi" required
                                   value="{{ old('no_referensi') }}"
                                   placeholder="Nomor transaksi di struk"
                                   class="w-full h-10 rounded-xl border border-slate-200 px-3 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">
                            Unggah Screenshot Bukti Transfer <span class="text-rose-500">*</span>
                        </label>
                        <input type="file" id="inputBuktiBayar" name="bukti_pembayaran" accept="image/*" required
                               class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-rimba-soft file:text-rimba-primary hover:file:bg-emerald-100 cursor-pointer border border-slate-200 rounded-xl p-1.5">

                        <!-- Kotak Status Hasil Deteksi Keaslian Bukti Transfer (OCR) -->
                        <div id="statusOcrBukti" class="hidden mt-2 text-xs font-bold p-3 rounded-xl border leading-relaxed"></div>

                        <!-- Preview Gambar Bukti -->
                        <div id="previewWrapper" class="hidden mt-3 p-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-center">
                            <img id="imgPreviewBukti" src="" alt="Preview Bukti Transfer" class="max-h-44 mx-auto rounded-xl object-contain">
                        </div>
                    </div>
                </div>

                <button type="submit" id="btnSubmitBayar"
                        class="w-full h-12 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    ✓ Ajukan Sewa &amp; Konfirmasi Pembayaran
                </button>

                <p class="text-[10px] text-center text-slate-400 leading-relaxed">
                    Pengajuan sewa akan diverifikasi terlebih dahulu oleh operator sebelum kode booking diterbitkan.
                </p>

            </aside>

        </form>
    </main>

    <!-- Library Tesseract.js OCR untuk Deteksi Otomatis Keaslian Bukti Pembayaran -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

    <script>
        const tglMulaiInput = document.getElementById('tanggalMulai');
        const durasiInput = document.getElementById('durasiHari');
        const tglKembaliInput = document.getElementById('tanggalKembali');
        const listKeranjangEl = document.getElementById('listKeranjangCheckout');
        const totalHargaDisplay = document.getElementById('tampilanTotalHarga');
        const inputTotalHarga = document.getElementById('inputTotalHarga');
        const inputDetailItems = document.getElementById('inputDetailItems');
        const badgeJumlahItem = document.getElementById('badgeJumlahItem');
        const labelDurasiTotal = document.getElementById('labelDurasiTotal');

        let cartItems = [];
        try {
            const rawCart = localStorage.getItem('rimbarent_cart');
            if (rawCart) {
                const parsed = JSON.parse(rawCart);
                cartItems = Array.isArray(parsed) ? parsed : Object.values(parsed);
            }
        } catch (e) {
            cartItems = [];
        }

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        function hitungJadwalDanTotal() {
            const durasi = Math.max(1, parseInt(durasiInput.value) || 1);
            labelDurasiTotal.textContent = durasi;

            if (tglMulaiInput.value) {
                const startDate = new Date(tglMulaiInput.value + 'T00:00:00');
                startDate.setDate(startDate.getDate() + durasi);
                const opsiTgl = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
                tglKembaliInput.value = startDate.toLocaleDateString('id-ID', opsiTgl) + ' • Maks. 18:00 WIB';
            }

            let grandTotal = 0;
            const detailUntukDb = [];

            if (cartItems.length > 0) {
                badgeJumlahItem.textContent = cartItems.length + ' Item';
                listKeranjangEl.innerHTML = cartItems.map(item => {
                    const nama = item.nama || item.name || 'Peralatan Outdoor';
                    const qty = parseInt(item.qty || item.quantity || 1);
                    const harga = parseInt(item.harga || item.price || 0);
                    const subtotal = harga * qty * durasi;
                    grandTotal += subtotal;

                    detailUntukDb.push({ nama, qty, harga, subtotal });

                    return `
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-extrabold text-slate-900">${nama}</p>
                                <p class="text-[11px] text-slate-400">${qty} unit × ${formatRupiah(harga)} × ${durasi} hari</p>
                            </div>
                            <p class="font-extrabold text-slate-900">${formatRupiah(subtotal)}</p>
                        </div>
                    `;
                }).join('');
            } else {
                badgeJumlahItem.textContent = '1 Paket';
                grandTotal = 50000 * durasi;
                detailUntukDb.push({
                    nama: 'Paket Sewa Peralatan Outdoor RimbaRent',
                    qty: 1,
                    harga: 50000,
                    subtotal: grandTotal
                });
                listKeranjangEl.innerHTML = `
                    <div class="py-3 flex items-center justify-between">
                        <div>
                            <p class="font-extrabold text-slate-900">Paket Sewa Peralatan Outdoor RimbaRent</p>
                            <p class="text-[11px] text-slate-400">1 paket × Rp 50.000 × ${durasi} hari</p>
                        </div>
                        <p class="font-extrabold text-slate-900">${formatRupiah(grandTotal)}</p>
                    </div>
                `;
            }

            totalHargaDisplay.textContent = formatRupiah(grandTotal);
            inputTotalHarga.value = grandTotal;
            inputDetailItems.value = JSON.stringify(detailUntukDb);
        }

        tglMulaiInput.addEventListener('change', hitungJadwalDanTotal);
        durasiInput.addEventListener('input', hitungJadwalDanTotal);
        hitungJadwalDanTotal();

        // DETEKSI KEASLIAN FOTO BUKTI TRANSFER (ATURAN KETAT)
        const inputBukti = document.getElementById('inputBuktiBayar');
        const statusOcr = document.getElementById('statusOcrBukti');
        const btnSubmit = document.getElementById('btnSubmitBayar');
        const formPembayaran = document.getElementById('formPembayaran');
        const previewWrapper = document.getElementById('previewWrapper');
        const imgPreview = document.getElementById('imgPreviewBukti');

        let buktiValid = false;

        inputBukti.addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file) {
                buktiValid = false;
                previewWrapper.classList.add('hidden');
                statusOcr.classList.add('hidden');
                return;
            }

            if (!file.type.startsWith('image/')) {
                tolakFoto('✕ File harus berupa gambar screenshot (JPG/PNG), bukan file teks atau dokumen.');
                return;
            }

            const imgUrl = URL.createObjectURL(file);
            const dimensiOk = await new Promise(resolve => {
                const tempImg = new Image();
                tempImg.onload = () => resolve(tempImg.width >= 250 && tempImg.height >= 350);
                tempImg.onerror = () => resolve(false);
                tempImg.src = imgUrl;
            });

            if (!dimensiOk) {
                tolakFoto('✕ Resolusi foto terlalu kecil atau bukan screenshot transaksi HP. Unggah screenshot bukti pembayaran yang jelas.');
                return;
            }

            buktiValid = false;
            btnSubmit.disabled = true;
            previewWrapper.classList.add('hidden');
            statusOcr.className = 'mt-2 text-xs font-bold p-3 rounded-xl border bg-amber-50 border-amber-200 text-amber-800';
            statusOcr.textContent = '⏳ Sedang memindai keaslian bukti pembayaran... Mohon tunggu sebentar.';
            statusOcr.classList.remove('hidden');

            try {
                const result = await Tesseract.recognize(file, 'ind+eng');
                const teksTerbaca = result.data.text.toLowerCase();

                // 1. Tolak screenshot halaman katalog / inventaris / web sendiri
                const kataTerlarang = [
                    'detail alat', 'inventaris', 'stok tersedia', 'harga sewa',
                    'katalog', 'keranjang', 'daftar alat', 'sedang disewa', 'perlu servis'
                ];
                if (kataTerlarang.some(kata => teksTerbaca.includes(kata))) {
                    tolakFoto('✕ Foto ditolak! Itu screenshot halaman katalog/inventaris, bukan bukti pembayaran.');
                    return;
                }

                // 2. Wajib cocok minimal 2 kata kunci khusus struk pembayaran
                const kataKunciStruk = [
                    'berhasil', 'sukses', 'success', 'qris', 'transfer', 'pembayaran',
                    'transaksi', 'nominal', 'merchant', 'penerima', 'referensi', 'rrn',
                    'bca', 'bri', 'bni', 'mandiri', 'bsi', 'seabank', 'dana', 'ovo',
                    'gopay', 'shopeepay', 'linkaja', 'saldo', 'biaya admin', 'total bayar'
                ];
                const jumlahCocok = kataKunciStruk.filter(kata => teksTerbaca.includes(kata)).length;

                // 3. Wajib ada nominal rupiah
                const adaNominal = teksTerbaca.includes('rp') || teksTerbaca.includes('idr');

                if (jumlahCocok >= 2 && adaNominal) {
                    buktiValid = true;
                    btnSubmit.disabled = false;
                    statusOcr.className = 'mt-2 text-xs font-bold p-3 rounded-xl border bg-emerald-50 border-emerald-200 text-emerald-800';
                    statusOcr.textContent = '✓ Bukti transfer terdeteksi valid! Silakan klik Ajukan Sewa.';

                    imgPreview.src = imgUrl;
                    previewWrapper.classList.remove('hidden');
                } else {
                    tolakFoto('✕ Foto ditolak! Gambar tidak terdeteksi sebagai struk bukti pembayaran QRIS/transfer yang sah.');
                }
            } catch (error) {
                tolakFoto('✕ Gambar gagal dipindai atau file rusak. Gunakan screenshot bukti pembayaran yang asli.');
            }
        });

        formPembayaran.addEventListener('submit', function (e) {
            if (!buktiValid) {
                e.preventDefault();
                alert('Harap unggah screenshot bukti pembayaran QRIS/transfer yang valid terlebih dahulu!');
            }
        });

        function tolakFoto(pesan) {
            buktiValid = false;
            btnSubmit.disabled = false;
            inputBukti.value = '';
            previewWrapper.classList.add('hidden');
            statusOcr.className = 'mt-2 text-xs font-bold p-3 rounded-xl border bg-rose-50 border-rose-200 text-rose-700';
            statusOcr.textContent = pesan;
            statusOcr.classList.remove('hidden');
        }
    </script>
</body>
</html>