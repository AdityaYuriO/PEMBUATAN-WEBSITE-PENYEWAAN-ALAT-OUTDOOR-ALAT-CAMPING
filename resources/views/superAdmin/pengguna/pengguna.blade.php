<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pengguna — RimbaRent</title>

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
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Manajemen Pengguna</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Kelola akun penyewa, verifikasi identitas e-KTP, dan status akses pengguna</p>
            </div>

            <div class="flex items-center gap-4">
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
            
            <!-- Judul Halaman Saja (Tanpa Button Tambah Pengguna) -->
            <div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Daftar Pengguna Platform</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau aktivitas penyewaan, status verifikasi e-KTP, dan riwayat transaksi pengguna.</p>
            </div>

            <!-- 4 Kartu Statistik Pengguna -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">TOTAL PENGGUNA</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">8.542</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PENGGUNA AKTIF</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">7.910</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">NON-AKTIF</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">34</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">BLOKIR</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">12</p>
                </div>
            </div>

            <!-- Tabel Data Seluruh Pengguna -->
            <section class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">
                <div>
                    <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Data Seluruh Pengguna</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan pengguna terdaftar beserta status dokumen dan aktivitas sewa terakhir</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">NAMA PENGGUNA</th>
                                <th class="pb-3">KONTAK & DOMISILI</th>
                                <th class="pb-3">Role</th>
                                <th class="pb-3">TANGGAL GABUNG</th>
                                <th class="pb-3">STATUS</th>
                                <th class="pb-3 text-right">TINDAKAN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">
                            <!-- Baris 1 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center shrink-0">NP</div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Nadya Putri</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: USR-8542</p>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <p class="font-semibold text-slate-800">nadya.putri@email.com</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Kota Bandung</p>
                                </td>
                                <td class="py-4 font-extrabold text-slate-900">Owner</td>
                                <td class="py-4 text-slate-500 font-medium">18 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">Non-Aktif</span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>
                            <!-- Baris 2 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">RP</div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Raka Pratama</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: USR-8539</p>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <p class="font-semibold text-slate-800">raka.pratama@email.com</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Kab. Bogor</p>
                                </td>
                                <td class="py-4 font-extrabold text-slate-900">Customer</td>
                                <td class="py-4 text-slate-500 font-medium">17 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">Aktif</span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>
                            <!-- Baris 3 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-200 text-slate-700 font-extrabold text-xs flex items-center justify-center shrink-0">DA</div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Dimas Anggara</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: USR-8535</p>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <p class="font-semibold text-slate-800">dimas.anggara@email.com</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Kota Yogyakarta</p>
                                </td>
                                <td class="py-4 font-extrabold text-slate-900">Operator</td>
                                <td class="py-4 text-slate-500 font-medium">16 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-bold">Non-Aktif</span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>
                            <!-- Baris 4 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rimba-coral text-white font-extrabold text-xs flex items-center justify-center shrink-0">CL</div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Citra Lestari</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: USR-8530</p>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <p class="font-semibold text-slate-800">citra.lestari@email.com</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Kota Malang</p>
                                </td>
                                <td class="py-4 font-extrabold text-slate-900">Operator</td>
                                <td class="py-4 text-slate-500 font-medium">14 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-bold">Aktif</span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>
                            <!-- Baris 5 -->
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-rose-100 text-rose-700 font-extrabold text-xs flex items-center justify-center shrink-0">BS</div>
                                    <div>
                                        <p class="font-extrabold text-slate-900">Bagas Saputra</p>
                                        <p class="text-[10px] text-slate-400 mt-0.5">ID: USR-8518</p>
                                    </div>
                                </td>
                                <td class="py-4">
                                    <p class="font-semibold text-slate-800">bagas.saputra@email.com</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">Jakarta Selatan</p>
                                </td>
                                <td class="py-4 font-extrabold text-slate-900">Owner</td>
                                <td class="py-4 text-slate-500 font-medium">10 Nov 2026</td>
                                <td class="py-4">
                                    <span class="inline-block px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-bold">Blokir</span>
                                </td>
                                <td class="py-4 text-right">
                                    <a href="#" class="font-extrabold text-rimba-primary hover:underline">Detail</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer & Pagination -->
                <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                    <p class="text-xs text-slate-400 font-medium">Menampilkan 1-5 dari 8.542 pengguna</p>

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

</body>
</html>