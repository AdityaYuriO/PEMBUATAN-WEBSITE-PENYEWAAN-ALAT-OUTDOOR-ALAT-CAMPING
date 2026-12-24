<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Sistem — RimbaRent</title>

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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen flex flex-col lg:flex-row selection:bg-rimba-coral selection:text-white">

    <!-- MEMANGGIL SIDEBAR DARI LAYOUTS -->
    @include('layouts.superadmin-sidebar')

    <!-- ================= KONTEN KANAN ================= -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Header -->
        <header class="bg-white border-b border-slate-200/80 px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Pengaturan Sistem</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Kelola konfigurasi platform, kebijakan, dan parameter operasional</p>
            </div>

            <div class="flex items-center gap-4">
                <!-- Search Bar -->
                <div class="relative hidden md:block w-64">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M12.9 14.32a8 8 0 1 1 1.41-1.41l5.35 5.33-1.42 1.42-5.33-5.34zM8 14A6 6 0 1 0 8 2a6 6 0 0 0 0 12z"/></svg>
                    </span>
                    <input type="text" placeholder="Cari pengaturan..." class="w-full h-10 pl-9 pr-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                </div>

                <!-- Tombol Mikrofon/Suara -->
                <button type="button" class="w-10 h-10 rounded-full bg-slate-50 hover:bg-slate-100 flex items-center justify-center text-slate-500 border border-slate-200 transition cursor-pointer">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M12 14c1.66 0 3-1.34 3-3V5c0-1.66-1.34-3-3-3S9 3.34 9 5v6c0 1.66 1.34 3 3 3z"/><path d="M17 11c0 2.76-2.24 5-5 5s-5-2.24-5-5H5c0 3.53 2.61 6.43 6 6.92V21h2v-3.08c3.39-.49 6-3.39 6-6.92h-2z"/>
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
            
            <!-- Judul & Tombol Simpan Perubahan -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">Konfigurasi Umum Platform</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Atur parameter sistem, notifikasi, dan model bisnis operasional RimbaRent.</p>
                </div>

                <button type="button" class="px-4 py-2.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>

            <!-- Card Konten Pengaturan -->
            <section class="bg-white rounded-2xl border border-slate-200/85 p-6 shadow-2xs space-y-6">
                
                <!-- Sub-bagian 1 -->
                <div>
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Pengaturan Model & Operasional</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Kelola aturan bisnis, verifikasi otomatis, dan preferensi platform</p>
                </div>

                <div class="divide-y divide-slate-100 text-xs">
                    
                    <!-- Item 1: Model Potongan Komisi -->
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-slate-900">Model Potongan Komisi Sistem</p>
                            <p class="text-[11px] text-slate-400 font-medium">Nonaktifkan komisi transaksi agar seluruh pendapatan langsung ke mitra (model berlangganan)</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rimba-primary"></div>
                        </label>
                    </div>

                    <!-- Item 2: Verifikasi Dokumen Mitra Otomatis -->
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-slate-900">Verifikasi Dokumen Mitra Otomatis</p>
                            <p class="text-[11px] text-slate-400 font-medium">Sistem melakukan pra-cek dokumen KTP & Izin usaha menggunakan AI</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" checked class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rimba-primary"></div>
                        </label>
                    </div>

                    <!-- Item 3: Mode Pemeliharaan -->
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-slate-900">Mode Pemeliharaan (Maintenance Mode)</p>
                            <p class="text-[11px] text-slate-400 font-medium">Tutup akses aplikasi sementara untuk pembaruan sistem berkala</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0">
                            <input type="checkbox" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-rimba-primary"></div>
                        </label>
                    </div>

                    <!-- Item 4: Batas Maksimal Durasi Sewa -->
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-slate-900">Batas Maksimal Durasi Sewa Alat (Hari)</p>
                            <p class="text-[11px] text-slate-400 font-medium">Batasan maksimal hari untuk satu kali transaksi peminjaman alat outdoor</p>
                        </div>
                        <div class="w-28 shrink-0">
                            <input type="text" value="30 Hari" class="w-full h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-extrabold text-center text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                    <!-- Item 5: Email Kontak Laporan -->
                    <div class="py-4 flex items-center justify-between gap-4">
                        <div class="space-y-0.5">
                            <p class="font-extrabold text-slate-900">Email Kontak Laporan & Notifikasi Sistem</p>
                            <p class="text-[11px] text-slate-400 font-medium">Alamat email tujuan laporan ringkasan harian dan peringatan keamanan</p>
                        </div>
                        <div class="w-64 shrink-0">
                            <input type="email" value="admin@rimbarent.com" class="w-full h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                </div>

                <!-- Footer Status Sistem -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-[11px] text-slate-500 font-medium flex flex-wrap items-center justify-between gap-2">
                    <span>Sistem berjalan pada environment <strong>**Production**</strong> • Versi Platform v2.4.0</span>
                    <span class="text-slate-400">Terakhir diperbarui 18 Nov 2026</span>
                </div>

            </section>

        </main>

    </div>

</body>
</html>