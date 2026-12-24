<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil & Pengaturan Akun — RimbaRent</title>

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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .swal2-popup.alpine-swal { border-radius: 1.75rem !important; padding: 1.75rem !important; font-family: "Plus Jakarta Sans", system-ui, sans-serif !important; border: 1px solid #E2E8F0 !important; box-shadow: 0 24px 60px rgba(11, 35, 71, 0.16) !important; }
        .swal2-popup.alpine-swal .swal2-title { color: #0B2347 !important; font-weight: 800 !important; font-size: 1.15rem !important; }
        .swal2-confirm.alpine-swal-confirm { background-color: #1565D8 !important; border-radius: 9999px !important; font-weight: 700 !important; font-size: 0.8rem !important; padding: 0.7rem 1.5rem !important; }
        .swal2-cancel.alpine-swal-cancel { background-color: #EEF2F7 !important; color: #0B2347 !important; border-radius: 9999px !important; font-weight: 700 !important; font-size: 0.8rem !important; padding: 0.7rem 1.5rem !important; }
    </style>
</head>
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen selection:bg-rimba-coral selection:text-white">

    <div class="max-w-[1280px] mx-auto px-6 sm:px-8 py-8 space-y-7">

        <!-- Header Atas: Tombol Kembali & Judul -->
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('halaman.owner') }}"
               class="h-11 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center gap-2">
                <span>←</span>
                <span>Kembali</span>
            </a>

            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-rimba-primary tracking-tight leading-none">Profil & Pengaturan Akun</h1>
                <p class="text-xs text-slate-500 mt-1">Kelola identitas akun pengelola, informasi usaha rental outdoor, dan keamanan kata sandi</p>
            </div>
        </div>

        <!-- Grid Utama (Kiri 4 Kolom, Kanan 8 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI: KARTU PROFIL ================= -->
            <div class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
                
                <!-- Banner Hijau Tua di Atas -->
                <div class="h-28 bg-rimba-primary relative overflow-hidden">
                    <div class="w-24 h-24 rounded-full bg-white/5 absolute -top-6 -right-4"></div>
                </div>

                <!-- Konten Kartu Profil -->
                <div class="px-6 pb-6 text-center -mt-14 relative">
                    <!-- Avatar RO + Badge Plus -->
                    <div class="relative inline-block">
                        <div class="w-28 h-28 rounded-full bg-rimba-primary border-4 border-white text-white font-extrabold text-2xl flex items-center justify-center shadow-sm mx-auto">
                            {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                        </div>
                        <button type="button" onclick="alert('Pilih foto profil baru...')" title="Ubah Foto Profil"
                                class="w-8 h-8 rounded-full bg-rimba-coral hover:bg-rimba-coralHover border-2 border-white text-white font-extrabold text-base flex items-center justify-center shadow-sm absolute bottom-1 right-1 transition cursor-pointer">
                            +
                        </button>
                    </div>

                    <!-- Nama, Email & Badge Verified Owner -->
                    <h2 id="displayNamaOwner" class="text-base sm:text-lg font-extrabold text-slate-900 mt-3">
                        {{ Auth::user()->name ?? 'Rental Owner' }}
                    </h2>
                    <p id="displayEmailOwner" class="text-xs text-slate-400 font-medium mt-0.5">
                        {{ Auth::user()->email ?? 'owner@rimbarent.id' }}
                    </p>

                    <div class="mt-3">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">
                            <span class="w-1.5 h-1.5 rounded-full bg-rimba-primary"></span>
                            Verified Owner
                        </span>
                    </div>

                    <hr class="my-5 border-slate-100">

                    <!-- 2 Kotak Statistik Mini -->
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 py-3.5 px-2">
                            <p class="text-base font-extrabold text-rimba-primary">24 Unit</p>
                            <p class="text-[10px] font-medium text-slate-400 mt-0.5">Total Inventaris</p>
                        </div>
                        <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 py-3.5 px-2">
                            <p class="text-base font-extrabold text-rimba-coral">5 Aktif</p>
                            <p class="text-[10px] font-medium text-slate-400 mt-0.5">Sedang Disewa</p>
                        </div>
                    </div>

                    <!-- Detail Info Cabang & Status -->
                    <div class="mt-5 space-y-3 text-xs text-left">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">Cabang Utama</span>
                            <span class="font-extrabold text-slate-800">Bandung, Jawa Barat</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">Bergabung Sejak</span>
                            <span class="font-extrabold text-slate-800">Januari 2024</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">Status Portal</span>
                            <span class="font-extrabold text-rimba-primary">Aktif • v2.4</span>
                        </div>
                    </div>

                    <!-- Tombol Keluar dari Akun -->
                    <div class="mt-6">
                        <button type="button" onclick="bukaModalLogout()"
                                class="w-full py-3 rounded-xl bg-rose-50/80 hover:bg-rose-100 border border-rose-200/80 text-rimba-coral text-xs font-extrabold transition cursor-pointer">
                            Keluar dari Akun
                        </button>
                    </div>
                </div>

            </div>

            <!-- ================= KOLOM KANAN: 2 FORM PENGATURAN ================= -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Kartu 1: Informasi Pribadi & Toko Rental -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Informasi Pribadi & Toko Rental</h3>
                    </div>

                    <form id="formProfilOwner" onsubmit="event.preventDefault(); bukaModalSimpanProfil();" class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Nama Lengkap Pengelola *</label>
                                <input type="text" id="inputNamaPengelola" value="{{ Auth::user()->name ?? 'Rental Owner' }}" required
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>

                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Email Admin *</label>
                                <input type="email" id="inputEmailAdmin" value="{{ Auth::user()->email ?? 'owner@rimbarent.id' }}" required
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Nama Toko / Usaha Rental *</label>
                                <input type="text" id="inputNamaToko" value="RimbaRent Outdoor Gear" required
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>

                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Nomor WhatsApp Operasional *</label>
                                <input type="text" id="inputWaOperasional" value="+62 812-3456-7890" required
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-700 mb-1.5">Alamat Basecamp / Pengambilan Alat</label>
                            <input type="text" id="inputAlamatBasecamp" value="Jl. Raya Lembang No. 142, Kab. Bandung Barat, Jawa Barat"
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div class="pt-2 flex justify-end">
                            <button type="submit"
                                    class="h-10 px-6 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                                Simpan Profil
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Kartu 2: Keamanan & Kata Sandi -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5">
                    <div class="pb-3 border-b border-slate-100">
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Keamanan & Kata Sandi</h3>
                    </div>

                    <form id="formUbahSandi" onsubmit="event.preventDefault(); bukaModalSandi();" class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
                            <div class="sm:col-span-5">
                                <label class="block font-extrabold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                                <input type="password" id="sandiLama" value="••••••••••••"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>

                            <div class="sm:col-span-4">
                                <label class="block font-extrabold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                                <input type="password" id="sandiBaru" placeholder="Minimal 8 karakter"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/70 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>

                            <div class="sm:col-span-3">
                                <button type="submit"
                                        class="w-full h-11 px-4 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                                    Perbarui Sandi
                                </button>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-400 font-medium pt-1">
                            Terakhir diperbarui: 14 November 2026 • Sesi login aktif di Windows
                        </p>
                    </form>
                </section>

            </div>

        </div>

    </div>

    <!-- ================= MODAL POP-UP 1: KONFIRMASI SIMPAN PERUBAHAN PROFIL ================= -->
    <div id="modalSimpanProfil" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        
        <!-- Card Modal -->
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            
            <!-- Strip Header Hijau Tua di Atas -->
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <!-- Tombol Close (X) di Pojok Kanan Atas -->
            <button type="button" onclick="tutupModalSimpanProfil()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <!-- Isi Konten Modal -->
            <div class="px-8 pt-10 pb-8 text-center">
                
                <!-- Ikon Simpan (Floppy Disk) Lingkaran Hijau Lembut -->
                <div class="w-16 h-16 rounded-full bg-rimba-soft/60 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21H7a2 2 0 01-2-2V5a2 2 0 012-2h8l4 4v12a2 2 0 01-2 2z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 3v5h6V3M9 21v-6h6v6" />
                        </svg>
                    </div>
                </div>

                <!-- Judul & Subjudul -->
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Simpan Perubahan Profil?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Periksa kembali ringkasan data akun dan usaha rental Anda:
                </p>

                <!-- 2 Tombol Aksi: Periksa Lagi & Ya, Simpan Profil -->
                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalSimpanProfil()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Periksa Lagi
                    </button>

                    <button type="button" onclick="konfirmasiSimpanProfil()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Simpan Profil
                    </button>
                </div>

            </div>

        </div>

    </div>

    <!-- ================= MODAL POP-UP 2: KONFIRMASI PERBARUI SANDI ================= -->
    <div id="modalPerbaruiSandi" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <button type="button" onclick="tutupModalSandi()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <div class="px-8 pt-10 pb-8 text-center">
                <div class="w-16 h-16 rounded-full bg-rimba-soft/60 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Perbarui Kata Sandi?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">Kata sandi akun pengelola akan diganti untuk keamanan akses:</p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalSandi()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" onclick="konfirmasiPerbaruiSandi()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Perbarui Sandi
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL POP-UP 3: KONFIRMASI KELUAR DARI AKUN ================= -->
    <div id="modalKeluarAkun" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <button type="button" onclick="tutupModalLogout()" title="Tutup"
                    class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:bg-slate-50 text-slate-500 hover:text-slate-800 flex items-center justify-center text-sm font-bold transition cursor-pointer absolute top-7 right-5">
                ✕
            </button>

            <div class="px-8 pt-9 pb-8 text-center">
                <div class="w-16 h-16 rounded-full bg-orange-50/70 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-orange-100/80 text-rimba-coral flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">Keluar dari Akun?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">Anda akan keluar dari portal pengelola RimbaRent:</p>

                <div class="mt-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 px-4 py-3 flex items-center justify-between gap-3 text-left">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-extrabold text-slate-900 truncate">{{ Auth::user()->name ?? 'Rental Owner' }}</p>
                            <p class="text-[11px] text-slate-400 font-medium truncate">{{ Auth::user()->email ?? 'owner@rimbarent.id' }}</p>
                        </div>
                    </div>

                    <span class="px-2.5 py-1 rounded-full bg-rimba-soft text-rimba-primary text-[10px] font-extrabold shrink-0">
                        Aktif • v2.4
                    </span>
                </div>

                <p class="text-[11px] text-slate-400 font-medium mt-4">
                    Pastikan perubahan profil atau kata sandi sudah disimpan.
                </p>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <button type="button" onclick="tutupModalLogout()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            Ya, Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalSimpanProfil = document.getElementById('modalSimpanProfil');
        const modalSandi = document.getElementById('modalPerbaruiSandi');
        const modalLogout = document.getElementById('modalKeluarAkun');

        // Modal Simpan Perubahan Profil
        function bukaModalSimpanProfil() {
            modalSimpanProfil.classList.remove('hidden');
            modalSimpanProfil.classList.add('flex');
        }

        function tutupModalSimpanProfil() {
            modalSimpanProfil.classList.add('hidden');
            modalSimpanProfil.classList.remove('flex');
        }

        function konfirmasiSimpanProfil() {
            // Update tampilan nama & email di kartu profil kiri secara langsung
            const namaBaru = document.getElementById('inputNamaPengelola').value;
            const emailBaru = document.getElementById('inputEmailAdmin').value;
            if (namaBaru) document.getElementById('displayNamaOwner').textContent = namaBaru;
            if (emailBaru) document.getElementById('displayEmailOwner').textContent = emailBaru;

            tutupModalSimpanProfil();
            alert('Perubahan informasi profil & toko rental berhasil disimpan!');
        }

        // Modal Perbarui Sandi
        function bukaModalSandi() {
            modalSandi.classList.remove('hidden');
            modalSandi.classList.add('flex');
        }

        function tutupModalSandi() {
            modalSandi.classList.add('hidden');
            modalSandi.classList.remove('flex');
        }

        function konfirmasiPerbaruiSandi() {
            tutupModalSandi();
            document.getElementById('sandiBaru').value = '';
            alert('Kata sandi akun pengelola berhasil diperbarui!');
        }

        // Modal Keluar dari Akun
        function bukaModalLogout() {
            modalLogout.classList.remove('hidden');
            modalLogout.classList.add('flex');
        }

        function tutupModalLogout() {
            modalLogout.classList.add('hidden');
            modalLogout.classList.remove('flex');
        }

        // Tutup modal jika area gelap di luar kotak diklik
        window.addEventListener('click', function(e) {
            if (e.target === modalSimpanProfil) tutupModalSimpanProfil();
            if (e.target === modalSandi) tutupModalSandi();
            if (e.target === modalLogout) tutupModalLogout();
        });
    </script>

    <script>
        (function () {
            if (typeof Swal === 'undefined') return;
            window.alpinePopup = function (opts = {}) {
                return Swal.fire({
                    confirmButtonText: opts.confirmButtonText || 'Mengerti',
                    customClass: { popup: 'alpine-swal', confirmButton: 'alpine-swal-confirm', cancelButton: 'alpine-swal-cancel' },
                    buttonsStyling: false,
                    ...opts
                });
            };
            window.alpineConfirm = function (opts = {}) {
                return window.alpinePopup({
                    icon: opts.icon || 'question',
                    title: opts.title || 'Konfirmasi Perubahan',
                    text: opts.text || 'Apakah Anda yakin ingin menyimpan perubahan ini?',
                    showCancelButton: true,
                    confirmButtonText: opts.confirmButtonText || 'Ya, Lanjutkan',
                    cancelButtonText: opts.cancelButtonText || 'Batal',
                    reverseButtons: true,
                    ...opts
                });
            };
            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                if (form.dataset.alpineConfirmed === '1' || form.hasAttribute('data-no-confirm')) return;
                if ((form.getAttribute('method') || 'GET').toUpperCase() === 'GET') return;
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;
                const methodInput = form.querySelector('input[name="_method"]');
                const spoof = methodInput ? methodInput.value.toUpperCase() : '';
                const btn = e.submitter || form.querySelector('button[type="submit"], input[type="submit"]');
                const lbl = (btn ? (btn.textContent || btn.value || '') : '').trim().toLowerCase();
                if (!['PUT','PATCH','DELETE'].includes(spoof) && !/(tambah|simpan|edit|ubah|perbarui|update|hapus|delete|konfirmasi|setujui|tolak)/.test(lbl)) return;
                e.preventDefault();
                const isDel = spoof === 'DELETE' || /(hapus|delete|tolak)/.test(lbl);
                window.alpineConfirm({
                    icon: isDel ? 'warning' : 'question',
                    title: isDel ? 'Hapus Data?' : (/(tambah)/.test(lbl) ? 'Simpan Data Baru?' : 'Simpan Perubahan?'),
                    text: isDel ? 'Data yang dihapus tidak dapat dikembalikan. Lanjutkan?' : 'Pastikan data yang Anda masukkan sudah benar sebelum disimpan.',
                    confirmButtonText: isDel ? 'Ya, Hapus' : 'Ya, Simpan',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) {
                        form.dataset.alpineConfirmed = '1';
                        if (btn && btn.name) {
                            const h = document.createElement('input');
                            h.type = 'hidden'; h.name = btn.name; h.value = btn.value || '1';
                            form.appendChild(h);
                        }
                        form.submit();
                    }
                });
            }, true);
            @if (session('success'))
                window.alpinePopup({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), confirmButtonText: 'Oke' });
            @elseif (session('error'))
                window.alpinePopup({ icon: 'error', title: 'Terjadi Kesalahan', text: @json(session('error')), confirmButtonText: 'Mengerti' });
            @elseif (session('warning'))
                window.alpinePopup({ icon: 'warning', title: 'Perhatian', text: @json(session('warning')), confirmButtonText: 'Mengerti' });
            @endif
            @if ($errors->any())
                window.alpinePopup({ icon: 'error', title: 'Validasi Gagal', html: `<ul class="text-left list-disc pl-5 space-y-1 text-xs">@foreach ($errors->all() as $err)<li>{{ addslashes($err) }}</li>@endforeach</ul>`, confirmButtonText: 'Periksa Kembali' });
            @endif
        })();
    </script>
</body>
</html>