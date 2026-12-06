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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col selection:bg-rimba-coral selection:text-white">

    @php
        $user = Auth::user();
        $namaUser = $user->name ?? 'hamdan hamdun';
        $waUser   = $user->no_wa ?? $user->telepon ?? '0812-3456-7890';
        $nikUser  = $user->nik ?? $user->nik_ktp ?? '32730145••••0004';
    @endphp

    <!-- ================= NAVBAR TOP ================= -->
    <header class="bg-rimba-primary text-white px-6 sm:px-10 h-20 flex items-center justify-between gap-4 sticky top-0 z-30 shadow-sm">
        <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shadow-2xs">
                R
            </div>
            <div class="leading-tight">
                <p class="text-sm font-extrabold tracking-tight">RimbaRent</p>
                <p class="text-[10px] font-bold tracking-wider text-emerald-200/80 uppercase">SEWA ALAT OUTDOOR</p>
            </div>
        </a>

        <!-- Stepper Progress -->
        <div class="hidden md:flex items-center gap-3 text-xs font-extrabold">
            <a href="{{ route('halaman.keranjang') }}" class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-800/80 text-emerald-100 hover:bg-emerald-700 transition">
                <span class="w-5 h-5 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px]">✓</span>
                <span>1. Keranjang</span>
            </a>
            <span class="w-8 h-[1px] bg-emerald-700"></span>
            <div class="flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-rimba-primary shadow-2xs">
                <span class="w-5 h-5 rounded-full bg-rimba-coral text-white flex items-center justify-center text-[10px]">2</span>
                <span>2. Bayar QRIS &amp; Unggah Bukti</span>
            </div>
            <span class="w-8 h-[1px] bg-emerald-700"></span>
            <div class="flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-900/50 text-emerald-300/60">
                <span class="w-5 h-5 rounded-full bg-emerald-800 text-emerald-300/70 flex items-center justify-center text-[10px]">3</span>
                <span>3. Konfirmasi Mitra</span>
            </div>
        </div>

        <!-- Profil User -->
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center">
                {{ strtoupper(substr($namaUser, 0, 2)) }}
            </div>
            <div class="hidden sm:block leading-tight">
                <p class="text-xs font-extrabold">{{ $namaUser }}</p>
                <p class="text-[10px] text-emerald-200">Identitas Terverifikasi</p>
            </div>
        </div>
    </header>

    <!-- ================= KONTEN UTAMA ================= -->
    <main class="max-w-[1320px] w-full mx-auto px-6 sm:px-10 py-7">

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                <p class="font-extrabold mb-1">Periksa kembali isian berikut:</p>
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formPembayaran" action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Data Otomatis dari Akun yang Sudah Terverifikasi Saat Registrasi -->
            <input type="hidden" name="nama_penyewa" value="{{ $namaUser }}">
            <input type="hidden" name="no_wa" value="{{ $waUser }}">
            <input type="hidden" name="nik_ktp" value="{{ $nikUser }}">
            <input type="hidden" name="durasi_hari" id="inputDurasiHari" value="2">
            <input type="hidden" name="total_harga" id="inputTotalHarga" value="250000">
            <input type="hidden" name="detail_items" id="inputDetailItems" value="">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- ================= KOLOM KIRI (7 KOLOM) ================= -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- KARTU 1: IDENTITAS & E-KTP JAMINAN (OTOMATIS DARI REGISTRASI, TIDAK PERLU UNGGAH ULANG) -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div>
                                <p class="text-[11px] font-medium text-slate-400">Nama Lengkap Penyewa</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $namaUser }}</p>
                            </div>

                            <div>
                                <p class="text-[11px] font-medium text-slate-400">Nomor WhatsApp Aktif</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $waUser }}</p>
                            </div>

                            <div>
                                <p class="text-[11px] font-medium text-slate-400">Kartu Identitas Jaminan</p>
                                <p class="text-sm font-extrabold text-slate-900 mt-0.5">e-KTP ({{ $nikUser }})</p>
                            </div>
                        </div>

                        <div class="px-4 py-3 rounded-xl bg-rimba-soft/80 text-rimba-primary text-xs font-semibold flex items-center gap-2.5">
                            <span class="w-4 h-4 rounded-full bg-rimba-primary text-white text-[10px] font-extrabold flex items-center justify-center shrink-0">i</span>
                            <span>Wajib menunjukkan <strong>e-KTP asli</strong> atas nama {{ $namaUser }} saat mengambil alat di lokasi mitra rental.</span>
                        </div>
                    </section>

                    <!-- KARTU 2: JADWAL PENGAMBILAN & PENGEMBALIAN ALAT -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                                <h2 class="text-sm font-extrabold text-slate-900">2. Jadwal Pengambilan &amp; Pengembalian Alat</h2>
                            </div>

                            <select id="selectDurasi" onchange="ubahDurasiSewa()"
                                    class="px-3.5 py-1.5 rounded-full bg-orange-50 border border-orange-200/70 text-rimba-coral text-xs font-extrabold cursor-pointer focus:outline-none">
                                <option value="1">Durasi: 1 Hari</option>
                                <option value="2" selected>Durasi: 2 Hari</option>
                                <option value="3">Durasi: 3 Hari</option>
                                <option value="4">Durasi: 4 Hari</option>
                                <option value="5">Durasi: 5 Hari</option>
                                <option value="7">Durasi: 7 Hari</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label class="block font-extrabold text-slate-800 mb-1.5">Tanggal Mulai Sewa (Pengambilan) *</label>
                                <input type="date" name="tanggal_mulai" id="tglMulai" required
                                       value="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                                       onchange="hitungTanggalKembali()"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200 font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                            </div>

                            <div>
                                <label class="block font-extrabold text-slate-800 mb-1.5">Estimasi Jam Ambil di Toko *</label>
                                <select name="jam_ambil" required
                                        class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200 font-bold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                    <option value="08:00 WIB (Pagi)">08:00 WIB (Pagi)</option>
                                    <option value="10:00 WIB (Pagi)">10:00 WIB (Pagi)</option>
                                    <option value="13:00 WIB (Siang)">13:00 WIB (Siang)</option>
                                    <option value="16:00 WIB (Sore)" selected>16:00 WIB (Sore)</option>
                                    <option value="19:00 WIB (Malam)">19:00 WIB (Malam)</option>
                                </select>
                            </div>

                            <div>
                                <label class="block font-extrabold text-slate-800 mb-1.5">Tanggal &amp; Batas Pengembalian</label>
                                <input type="text" name="tanggal_kembali" id="tglKembali" readonly
                                       value="Senin, 7 Desember 2026 • Maks. 18:00 WIB"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-100/80 border border-slate-200 font-extrabold text-slate-800 cursor-not-allowed">
                            </div>

                            <div>
                                <label class="block font-extrabold text-slate-800 mb-1.5">Tujuan Pendakian / Lokasi Camp *</label>
                                <input type="text" name="tujuan_pendakian" value="{{ old('tujuan_pendakian') }}" required
                                       placeholder="Contoh: Gunung Papandayan, Garut"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200 font-bold text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                            </div>
                        </div>

                        <p class="text-[11px] text-emerald-700 font-semibold">
                            Lokasi Ambil: <strong class="text-slate-800">Rimba Adventure Bandung</strong> — Jl. Tubagus Ismail No. 42, Coblong, Kota Bandung (07:00 - 22:00 WIB)
                        </p>
                    </section>

                    <!-- KARTU 3: PEMBAYARAN QRIS & UNGGAH BUKTI -->
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5">
                                <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                                <h2 class="text-sm font-extrabold text-slate-900">3. Pembayaran QRIS &amp; Unggah Detail Transaksi</h2>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">100% QRIS Resmi</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start text-xs">
                            <!-- Kiri: Kotak QRIS -->
                            <div class="md:col-span-5 rounded-2xl border border-slate-200 p-4 text-center bg-slate-50/40">
                                <p class="font-extrabold text-slate-900 text-sm">QRIS</p>
                                <p class="text-[10px] text-slate-400">QR Code Standar Pembayaran Nasional</p>
                                <p class="text-[11px] font-extrabold text-slate-800 mt-1">boking outdoor, Mainan</p>

                                <div class="my-3 w-36 h-36 mx-auto bg-white border border-slate-200 rounded-xl flex items-center justify-center p-2">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=RimbaRent-QRIS-Payment" alt="QRIS RimbaRent" class="w-full h-full object-contain">
                                </div>

                                <p class="text-[10px] text-slate-500 font-semibold">Scan via GoPay, OVO, DANA, ShopeePay, atau Mobile Banking</p>
                            </div>

                            <!-- Kanan: Form Detail Bukti Transfer -->
                            <div class="md:col-span-7 space-y-3.5">
                                <div>
                                    <p class="font-extrabold text-slate-900">Detail &amp; Bukti Pembayaran QRIS</p>
                                    <p class="text-[11px] text-slate-400">Scan QRIS di samping menggunakan M-Banking atau E-Wallet, lalu isi detailnya:</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block font-extrabold text-slate-800 mb-1">Aplikasi / Bank Pengirim *</label>
                                        <input type="text" name="bank_pengirim" value="{{ old('bank_pengirim') }}" required
                                               placeholder="Contoh: BCA Mobile / DANA / GoPay"
                                               class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                    </div>

                                    <div>
                                        <label class="block font-extrabold text-slate-800 mb-1">No. Referensi / RRN Transaksi *</label>
                                        <input type="text" name="no_referensi" value="{{ old('no_referensi') }}" required
                                               placeholder="Contoh: 412988310294"
                                               class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary">
                                    </div>
                                </div>

                                <div>
                                    <label class="block font-extrabold text-slate-800 mb-1.5">Unggah Screenshot Bukti Transfer QRIS *</label>
                                    <label for="inputBuktiQris" id="boxUploadBukti"
                                           class="flex flex-col items-center justify-center p-4 rounded-2xl border-2 border-dashed border-rimba-primary/50 bg-slate-50/50 hover:bg-rimba-soft/40 transition cursor-pointer text-center">
                                        <p id="namaFileBukti" class="text-xs font-extrabold text-rimba-primary">+ Klik untuk pilih gambar bukti transfer</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Format JPG atau PNG (Maks. 5MB)</p>
                                        <input type="file" name="bukti_pembayaran" id="inputBuktiQris" accept="image/png, image/jpeg, image/jpg" class="hidden"
                                               onchange="document.getElementById('namaFileBukti').textContent = '✓ ' + (this.files[0]?.name || 'File dipilih')">
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                </div>

                <!-- ================= KOLOM KANAN (5 KOLOM): RINGKASAN & TOMBOL AJUKAN ================= -->
                <div class="lg:col-span-5">
                    <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5 sticky top-24">

                        <!-- Header Mitra -->
                        <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                            <div class="w-11 h-11 rounded-full bg-rimba-primary text-white font-extrabold text-sm flex items-center justify-center shrink-0">
                                R
                            </div>
                            <div>
                                <p class="text-sm font-extrabold text-slate-900">Rimba Adventure Bandung</p>
                                <p class="text-[11px] text-emerald-700 font-bold">✓ Mitra Resmi • QRIS: boking outdoor, Mainan</p>
                            </div>
                        </div>

                        <!-- Daftar Item Alat -->
                        <div>
                            <p id="labelJumlahUnit" class="text-xs font-extrabold text-slate-800 mb-3">Alat yang Diajukan (4 Unit • 2 Hari)</p>
                            <div id="daftarItemRingkasan" class="space-y-3 text-xs"></div>
                        </div>

                        <!-- Rincian Biaya -->
                        <div class="pt-4 border-t border-slate-100 space-y-2 text-xs">
                            <div class="flex items-center justify-between text-slate-500">
                                <span id="labelSubtotalDurasi">Subtotal Sewa Alat (2 Hari)</span>
                                <span id="textSubtotal" class="font-extrabold text-slate-800">Rp 250.000</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-500">
                                <span>Metode Pembayaran</span>
                                <span class="font-extrabold text-slate-800">QRIS (boking outdoor, Mainan)</span>
                            </div>
                            <div class="flex items-center justify-between text-slate-500">
                                <span>Biaya Layanan Platform</span>
                                <span class="font-extrabold text-emerald-600">Gratis (Rp 0)</span>
                            </div>
                        </div>

                        <!-- Total Dibayar -->
                        <div class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                            <span class="text-xs font-extrabold text-slate-900">Total Dibayar via QRIS</span>
                            <span id="textTotalBayar" class="text-2xl font-extrabold text-rimba-primary">Rp 250.000</span>
                        </div>

                        <!-- Info Proses Verifikasi -->
                        <div class="p-4 rounded-2xl bg-rimba-soft/70 text-[11px] text-slate-700 space-y-1">
                            <p class="font-extrabold text-rimba-primary">Proses Verifikasi Pembayaran QRIS:</p>
                            <p>1. Mitra mencocokkan bukti &amp; mutasi QRIS (±10 menit).</p>
                            <p>2. Status berubah menjadi <strong>"Lunas &amp; Siap Diambil"</strong>.</p>
                            <p>3. Tunjukkan kode booking &amp; e-KTP asli saat ambil alat.</p>
                        </div>

                        <!-- TOMBOL AJUKAN SEWA & KIRIM BUKTI -->
                        <button type="submit" id="btnAjukanSewa"
                                class="w-full h-12 rounded-2xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs sm:text-sm font-extrabold shadow-md transition cursor-pointer flex items-center justify-center gap-2">
                            <span>Ajukan Sewa &amp; Kirim Bukti Pembayaran</span>
                            <span>→</span>
                        </button>

                    </section>
                </div>

            </div>
        </form>

    </main>

    <script>
        const defaultItems = [
            { nama: 'Tenda Dome 4P Waterproof', qty: 1, harga: 45000 },
            { nama: 'Carrier Gunung 60L + Raincover', qty: 2, harga: 30000 },
            { nama: 'Paket Kompor + Nesting Set', qty: 1, harga: 20000 }
        ];

        function ambilKeranjang() {
            try {
                const raw = localStorage.getItem('rimbarent_cart');
                const parsed = raw ? JSON.parse(raw) : null;
                return (Array.isArray(parsed) && parsed.length > 0) ? parsed : defaultItems;
            } catch (e) {
                return defaultItems;
            }
        }

        function formatRupiah(angka) {
            return 'Rp ' + Number(angka).toLocaleString('id-ID');
        }

        function renderRingkasan() {
            const durasi = parseInt(document.getElementById('selectDurasi').value) || 2;
            const items = ambilKeranjang();
            const container = document.getElementById('daftarItemRingkasan');

            let totalUnit = 0;
            let grandTotal = 0;
            let itemsForServer = [];

            container.innerHTML = items.map(item => {
                const qty = parseInt(item.qty || item.jumlah || 1);
                const harga = parseInt(item.harga || 0);
                const subtotal = qty * harga * durasi;

                totalUnit += qty;
                grandTotal += subtotal;

                itemsForServer.push({
                    nama: item.nama,
                    qty: qty,
                    harga: harga,
                    subtotal: subtotal
                });

                return `
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="font-extrabold text-slate-900">${item.nama}</p>
                            <p class="text-[11px] text-slate-400">${qty} unit × ${formatRupiah(harga)} × ${durasi} hari</p>
                        </div>
                        <p class="font-extrabold text-slate-900 shrink-0">${formatRupiah(subtotal)}</p>
                    </div>
                `;
            }).join('');

            document.getElementById('labelJumlahUnit').textContent = `Alat yang Diajukan (${totalUnit} Unit • ${durasi} Hari)`;
            document.getElementById('labelSubtotalDurasi').textContent = `Subtotal Sewa Alat (${durasi} Hari)`;
            document.getElementById('textSubtotal').textContent = formatRupiah(grandTotal);
            document.getElementById('textTotalBayar').textContent = formatRupiah(grandTotal);

            document.getElementById('inputDurasiHari').value = durasi;
            document.getElementById('inputTotalHarga').value = grandTotal;
            document.getElementById('inputDetailItems').value = JSON.stringify(itemsForServer);
        }

        function hitungTanggalKembali() {
            const tglStr = document.getElementById('tglMulai').value;
            const durasi = parseInt(document.getElementById('selectDurasi').value) || 2;
            if (!tglStr) return;

            const date = new Date(tglStr);
            date.setDate(date.getDate() + durasi);

            const opsi = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
            const hasil = date.toLocaleDateString('id-ID', opsi);
            document.getElementById('tglKembali').value = `${hasil} • Maks. 18:00 WIB`;
        }

        function ubahDurasiSewa() {
            renderRingkasan();
            hitungTanggalKembali();
        }

        document.getElementById('formPembayaran').addEventListener('submit', function(e) {
            const buktiInput = document.getElementById('inputBuktiQris');

            if (!buktiInput.files || buktiInput.files.length === 0) {
                e.preventDefault();
                alert('Screenshot bukti transfer QRIS wajib diunggah terlebih dahulu!');
                document.getElementById('boxUploadBukti').scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            const btn = document.getElementById('btnAjukanSewa');
            btn.disabled = true;
            btn.innerHTML = '<span>Mengirim Pengajuan & Bukti...</span>';
        });

        renderRingkasan();
        hitungTanggalKembali();
    </script>

</body>
</html>