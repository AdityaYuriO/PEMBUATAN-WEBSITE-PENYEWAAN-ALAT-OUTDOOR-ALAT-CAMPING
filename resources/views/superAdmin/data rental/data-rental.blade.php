<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Rental & Mitra — RimbaRent</title>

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
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Data Rental & Mitra</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Kelola persetujuan pendaftaran mitra baru, inventaris unit, dan status operasional toko</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Search Bar Atas -->
                <div class="relative hidden md:block w-64">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari mitra atau lokasi..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

                <!-- Tombol Notifikasi -->
                <button type="button" class="w-10 h-10 rounded-full bg-white border border-slate-200 hover:bg-slate-50 flex items-center justify-center text-amber-500 shadow-2xs transition cursor-pointer relative">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                    </svg>
                </button>

                <!-- Profil Super Admin -->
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
            
            <!-- Judul Halaman -->
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Mitra & Kontrol Status Rental</h2>
                <p class="text-xs text-slate-500 mt-0.5">Verifikasi pendaftaran mitra dari halaman pengunjung, kelola status ACC, Pending, Tolak, maupun Blokir.</p>
            </div>

            <!-- 4 Kartu Statistik Status Mitra -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MITRA AKTIF (DI-ACC)</p>
                    <p class="text-3xl font-extrabold text-emerald-700 mt-2">96</p>
                    <p class="text-[11px] font-bold text-emerald-600 mt-2">Tayang di katalog pengunjung</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PENDING (MENUNGGU)</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">17</p>
                    <p class="text-[11px] font-bold text-amber-600 mt-2">Perlu ditinjau & diverifikasi</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PENDAFTARAN DITOLAK</p>
                    <p class="text-3xl font-extrabold text-slate-700 mt-2">9</p>
                    <p class="text-[11px] font-bold text-slate-400 mt-2">Dokumen / syarat tidak valid</p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">MITRA DIBLOKIR</p>
                    <p class="text-3xl font-extrabold text-rose-600 mt-2">6</p>
                    <p class="text-[11px] font-bold text-rose-500 mt-2">Akses toko dibekukan</p>
                </div>

            </div>

            <!-- Tabel Data Mitra & Aksi Status -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">
                
                <!-- Filter Tab Status & Search -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Data Mitra & Inventaris Alat</h3>
                        <p class="text-[11px] text-slate-400 mt-0.5">Ubah status mitra secara langsung melalui tombol tindakan di setiap baris</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <!-- Tab Filter 4 Status -->
                        <div class="bg-slate-100 p-1 rounded-xl flex flex-wrap items-center text-xs font-bold text-slate-600">
                            <button type="button" onclick="filterStatus('semua', this)" class="tab-btn px-3 py-1.5 rounded-lg bg-rimba-primary text-white shadow-2xs transition cursor-pointer">Semua</button>
                            <button type="button" onclick="filterStatus('acc', this)" class="tab-btn px-3 py-1.5 rounded-lg hover:text-slate-900 transition cursor-pointer">ACC (Aktif)</button>
                            <button type="button" onclick="filterStatus('pending', this)" class="tab-btn px-3 py-1.5 rounded-lg hover:text-slate-900 transition cursor-pointer">Pending</button>
                            <button type="button" onclick="filterStatus('ditolak', this)" class="tab-btn px-3 py-1.5 rounded-lg hover:text-slate-900 transition cursor-pointer">Ditolak</button>
                            <button type="button" onclick="filterStatus('blokir', this)" class="tab-btn px-3 py-1.5 rounded-lg hover:text-slate-900 transition cursor-pointer">Blokir</button>
                        </div>

                        <div class="relative w-60">
                            <input type="text" placeholder="Cari nama mitra atau kota..." class="w-full h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">NAMA MITRA RENTAL</th>
                                <th class="pb-3">KOTA & LOKASI</th>
                                <th class="pb-3">JUMLAH UNIT</th>
                                <th class="pb-3">STATUS SAAT INI</th>
                                <th class="pb-3 text-right">AKSI KONTROL STATUS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs" id="tabelMitra">
                            
                            <!-- Baris 1: Status PENDING (Pendaftar Baru) -->
                            <tr class="mitra-row hover:bg-slate-50/70 transition" data-status="pending">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        AA
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Alam Adventure Rental</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: MTR-0129 • Daftar: Hari ini</p>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-700 font-semibold">Kab. Sleman, Yogyakarta</td>
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">98 Unit</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">(Tracking Pole, Jaket)</p>
                                </td>
                                <td class="py-4">
                                    <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="ubahStatus(this, 'acc', 'Alam Adventure Rental')" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition cursor-pointer">
                                            ✓ ACC
                                        </button>
                                        <button type="button" onclick="bukaModalAlasan('tolak', 'Alam Adventure Rental')" class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] transition cursor-pointer">
                                            ✕ Tolak
                                        </button>
                                        <button type="button" onclick="bukaModalAlasan('blokir', 'Alam Adventure Rental')" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Blokir
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 2: Status ACC (Aktif) -->
                            <tr class="mitra-row hover:bg-slate-50/70 transition" data-status="acc">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                                        OC
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Outdoor Camp Bogor</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: MTR-0128 • 642 Sewa</p>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-700 font-semibold">Kota Bogor, Jawa Barat</td>
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">145 Unit</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">(Tenda, Carrier)</p>
                                </td>
                                <td class="py-4">
                                    <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        ACC (Aktif)
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="ubahStatus(this, 'pending', 'Outdoor Camp Bogor')" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-[11px] transition cursor-pointer">
                                            Set Pending
                                        </button>
                                        <button type="button" onclick="bukaModalAlasan('blokir', 'Outdoor Camp Bogor')" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] transition cursor-pointer">
                                            Blokir
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 3: Status DITOLAK -->
                            <tr class="mitra-row hover:bg-slate-50/70 transition" data-status="ditolak">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-600 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        BG
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Borneo Gear Samarinda</p>
                                        <p class="text-[10px] text-rose-500 mt-0.5">Alasan: Foto QRIS & KTP tidak terbaca</p>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-700 font-semibold">Kota Samarinda, Kaltim</td>
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">40 Unit</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">(Tenda, Sleeping Bag)</p>
                                </td>
                                <td class="py-4">
                                    <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-200/80 text-slate-700 text-[11px] font-bold">
                                        Ditolak
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="ubahStatus(this, 'acc', 'Borneo Gear Samarinda')" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition cursor-pointer">
                                            ✓ ACC Ulang
                                        </button>
                                        <button type="button" onclick="ubahStatus(this, 'pending', 'Borneo Gear Samarinda')" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold text-[11px] transition cursor-pointer">
                                            Pending
                                        </button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Baris 4: Status BLOKIR -->
                            <tr class="mitra-row hover:bg-slate-50/70 transition" data-status="blokir">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                        RB
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Rimba Basecamp Jakarta</p>
                                        <p class="text-[10px] text-rose-500 mt-0.5">Alasan: Pelanggaran SOP pengembalian dana</p>
                                    </div>
                                </td>
                                <td class="py-4 text-slate-700 font-semibold">Jakarta Selatan, DKI</td>
                                <td class="py-4">
                                    <p class="font-extrabold text-slate-900">64 Unit</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">(Hammock, Headlamp)</p>
                                </td>
                                <td class="py-4">
                                    <span class="status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">
                                        Diblokir
                                    </span>
                                </td>
                                <td class="py-4 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" onclick="ubahStatus(this, 'acc', 'Rimba Basecamp Jakarta')" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] transition cursor-pointer">
                                            Buka Blokir (ACC)
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Footer Tabel & Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <p class="text-xs text-slate-400 font-medium">Menampilkan data mitra terdaftar</p>

                    <div class="flex items-center gap-2">
                        <button type="button" class="px-3.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs font-bold text-slate-400 cursor-not-allowed">
                            Sebelumnya
                        </button>
                        <button type="button" class="px-3.5 py-1.5 rounded-lg bg-rimba-primary text-xs font-extrabold text-white shadow-2xs hover:bg-rimba-dark transition cursor-pointer">
                            Selanjutnya
                        </button>
                    </div>
                </div>

            </section>

        </main>
    </div>

    <!-- ================= MODAL ALASAN TOLAK / BLOKIR ================= -->
    <div id="modalAlasan" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 hidden items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 max-w-md w-full p-6 shadow-xl space-y-4">
            <div>
                <h3 id="modalJudul" class="text-base font-extrabold text-slate-900">Konfirmasi Tindakan</h3>
                <p id="modalSubjudul" class="text-xs text-slate-500 mt-1">Berikan catatan alasan untuk mitra ini.</p>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-700 mb-1.5">Catatan / Alasan *</label>
                <textarea id="inputAlasan" rows="3" placeholder="Contoh: Dokumen KTP buram atau QRIS tidak sesuai nama toko..." class="w-full p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary resize-none"></textarea>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2">
                <button type="button" onclick="tutupModal()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition cursor-pointer">
                    Batal
                </button>
                <button type="button" id="btnKonfirmasiModal" onclick="simpanAlasan()" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-extrabold text-white transition cursor-pointer">
                    Simpan & Terapkan
                </button>
            </div>
        </div>
    </div>

    <!-- Script Interaktif Filter & Simulasi Status -->
    <script>
        function filterStatus(status, btn) {
            // Reset style tab
            document.querySelectorAll('.tab-btn').forEach(el => {
                el.classList.remove('bg-rimba-primary', 'text-white', 'shadow-2xs');
            });
            btn.classList.add('bg-rimba-primary', 'text-white', 'shadow-2xs');

            // Filter baris tabel
            document.querySelectorAll('.mitra-row').forEach(row => {
                if (status === 'semua' || row.dataset.status === status) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        function ubahStatus(btn, statusBaru, namaMitra) {
            const row = btn.closest('tr');
            const badge = row.querySelector('.status-badge');
            row.dataset.status = statusBaru;

            if (statusBaru === 'acc') {
                badge.className = 'status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span> ACC (Aktif)';
                alert(`Mitra "${namaMitra}" berhasil di-ACC dan sekarang aktif!`);
            } else if (statusBaru === 'pending') {
                badge.className = 'status-badge inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold';
                badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending';
                alert(`Status mitra "${namaMitra}" diubah menjadi Pending.`);
            }
        }

        let targetMitra = '';
        let tipeAksi = '';

        function bukaModalAlasan(tipe, namaMitra) {
            tipeAksi = tipe;
            targetMitra = namaMitra;
            const modal = document.getElementById('modalAlasan');
            const judul = document.getElementById('modalJudul');
            const subjudul = document.getElementById('modalSubjudul');
            const btnKonfirmasi = document.getElementById('btnKonfirmasiModal');

            if (tipe === 'tolak') {
                judul.textContent = `Tolak Pendaftaran: ${namaMitra}`;
                subjudul.textContent = 'Pendaftaran mitra akan ditolak dan tidak ditayangkan di katalog.';
                btnKonfirmasi.className = 'px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-xs font-extrabold text-white transition cursor-pointer';
                btnKonfirmasi.textContent = 'Tolak Pendaftaran';
            } else {
                judul.textContent = `Blokir Mitra: ${namaMitra}`;
                subjudul.textContent = 'Akses toko mitra akan dibekukan sementara dari platform.';
                btnKonfirmasi.className = 'px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-extrabold text-white transition cursor-pointer';
                btnKonfirmasi.textContent = 'Blokir Mitra';
            }

            document.getElementById('inputAlasan').value = '';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModal() {
            const modal = document.getElementById('modalAlasan');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function simpanAlasan() {
            const alasan = document.getElementById('inputAlasan').value.trim();
            if (!alasan) {
                alert('Harap isi alasan terlebih dahulu.');
                return;
            }
            alert(`Berhasil menerapkan status ${tipeAksi.toUpperCase()} untuk "${targetMitra}".\nAlasan: ${alasan}`);
            tutupModal();
        }
    </script>

</body>
</html>