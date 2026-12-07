<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Paket Baru — RimbaRent</title>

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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex selection:bg-rimba-coral selection:text-white">

    <!-- ================= MEMANGGIL SIDEBAR MODULAR ================= -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Buat Paket Langganan Baru</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Tambahkan skema tarif langganan baru, kuota unit alat, dan persentase komisi mitra</p>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-2xs">
                        {{ strtoupper(substr(Auth::user()->name ?? 'SA', 0, 2)) }}
                    </div>
                    <div class="text-left leading-tight">
                        <p class="text-xs font-extrabold text-slate-900">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] font-medium text-slate-400 mt-0.5">Administrator</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Workspace -->
        <main class="p-8 space-y-6 max-w-[1400px] w-full mx-auto">

            <!-- Tombol Kembali & Breadcrumb -->
            <div class="flex items-center gap-2 text-xs font-bold text-slate-500">
                <a href="{{ route('langganan.mitra') }}" class="px-3.5 py-1.5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-700 shadow-2xs transition flex items-center gap-1.5">
                    <span>←</span>
                    <span>Kembali ke Katalog Paket</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-slate-400">Paket & Langganan</span>
                <span class="text-slate-300">/</span>
                <span class="text-slate-900">Buat Paket Baru</span>
            </div>

            <!-- Form Tambah Paket (2 Kolom) -->
            <form action="{{ route('tambah.langganan.mitra') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">
                    @csrf
                <!-- KOLOM KIRI (8 Kolom): Detail Tarif & Kuota -->
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Informasi Utama & Skema Tarif</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Tentukan nama paket, biaya berlangganan bulanan, serta batasan operasional toko</p>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div>
                            <label class="block font-extrabold text-slate-700 mb-1.5">Nama Paket Langganan *</label>
                            <input type="text" name="nama" id="inputNama" oninput="updatePreview()" placeholder="Contoh: Expedition Pro" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Tarif Bulanan (Rp) *</label>
                                <input type="number" name="tarif_bulan" id="inputHarga" oninput="updatePreview()" placeholder="349000" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Tarif Tahunan Diskon 20% (Rp)</label>
                                <input type="number" name="tarif_tahun" id="inputHargaTahunan" placeholder="Otomatis terhitung" class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Maksimal Unit Alat *</label>
                                <input type="text" name="max_unit" placeholder="Contoh: 150 atau Unlimited" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Maksimal Cabang Lokasi *</label>
                                <input type="text" name="max_cabang" placeholder="Contoh: 2" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Diskon Bulannan *</label>
                                <input type="text" name="disbul" placeholder="Contoh: 3,5" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Diskon Tahunan *</label>
                                <input type="text" name="distah" placeholder="Contoh: 3,5" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-700 mb-1.5">Daftar Poin Fitur (1 baris per poin) *</label>
                            <textarea id="inputFitur" name="deskripsi" oninput="updatePreview()" rows="4" placeholder="Maks. 150 Unit Alat&#10;2 Cabang Lokasi&#10;Komisi Transaksi 3,5%&#10;Laporan Keuangan Lengkap" class="w-full p-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition"></textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Tekan Enter untuk menambahkan baris poin centang baru pada kartu paket.</p>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100">
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" name="populer" value="ya" id="checkPopuler" class="w-4 h-4 rounded accent-rimba-primary">
                                <span class="font-extrabold text-slate-700">Tandai sebagai "PALING POPULER" (Highlight Border Hijau)</span>
                            </label>

                            <select name="status" class="h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 font-extrabold text-slate-700 cursor-pointer">
                                <option value="aktif">Status: Aktif (Tampil)</option>
                                <option value="non-aktif">Status: Draft (Sembunyikan)</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- KOLOM KANAN (4 Kolom): Live Preview Kartu Paket & Tombol Simpan -->
                <div class="lg:col-span-4 space-y-5">

                    <p class="text-[11px] font-extrabold text-slate-400 uppercase tracking-wider px-1">PRATINJAU KARTU PAKET</p>

                    <!-- Card Preview -->
                    <div id="previewCard" class="bg-white rounded-3xl border border-slate-200/90 p-6 shadow-2xs relative transition-all">
                        <div id="badgePopuler" class="hidden absolute -top-3 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-rimba-primary text-white text-[10px] font-extrabold tracking-wider uppercase shadow-2xs">
                            PALING POPULER
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <h4 id="previewNama" class="text-base font-extrabold text-slate-900">Nama Paket Baru</h4>
                            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold">0 Mitra Aktif</span>
                        </div>

                        <div class="mt-4 flex items-baseline gap-1">
                            <span id="previewHarga" class="text-3xl font-extrabold text-slate-900 tracking-tight">Rp 0</span>
                            <span class="text-xs font-semibold text-slate-400">/bln</span>
                        </div>

                        <ul id="previewFitur" class="mt-6 space-y-3 text-xs font-medium text-slate-600">
                            <li class="flex items-center gap-2.5">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>Fitur paket akan tampil di sini</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Tombol Simpan -->
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-2xs space-y-2.5">
                        <button type="submit" class="w-full py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            ✓ Simpan & Terbitkan Paket
                        </button>
                        <a href="{{ route('langganan.mitra') }}" class="block w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold text-center transition">
                            Batal
                        </a>
                    </div>

                </div>

            </form>

        </main>
    </div>

    <script>
        function updatePreview() {
            const nama = document.getElementById('inputNama').value.trim();
            const harga = document.getElementById('inputHarga').value;
            const fiturText = document.getElementById('inputFitur').value.trim();
            const isPopuler = document.getElementById('checkPopuler').checked;

            document.getElementById('previewNama').textContent = nama || 'Nama Paket Baru';

            if (harga) {
                const formatted = new Intl.NumberFormat('id-ID').format(harga);
                document.getElementById('previewHarga').textContent = 'Rp ' + formatted;
                document.getElementById('inputHargaTahunan').value = Math.round(harga * 12 * 0.8);
            } else {
                document.getElementById('previewHarga').textContent = 'Rp 0';
            }

            const ul = document.getElementById('previewFitur');
            if (fiturText) {
                const lines = fiturText.split('\n').filter(line => line.trim() !== '');
                ul.innerHTML = lines.map(line => `
                    <li class="flex items-center gap-2.5">
                        <span class="text-emerald-600 font-bold">✓</span>
                        <span>${line}</span>
                    </li>
                `).join('');
            } else {
                ul.innerHTML = `<li class="flex items-center gap-2.5"><span class="text-emerald-600 font-bold">✓</span><span>Fitur paket akan tampil di sini</span></li>`;
            }

            const card = document.getElementById('previewCard');
            const badge = document.getElementById('badgePopuler');
            if (isPopuler) {
                card.classList.add('border-2', 'border-rimba-primary');
                badge.classList.remove('hidden');
            } else {
                card.classList.remove('border-2', 'border-rimba-primary');
                badge.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
