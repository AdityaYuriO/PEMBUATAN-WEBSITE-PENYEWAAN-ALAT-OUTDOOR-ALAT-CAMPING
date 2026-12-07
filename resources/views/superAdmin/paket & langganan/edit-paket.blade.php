<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket {{ $langganan->nama }} — RimbaRent</title>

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
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-none">Edit Paket: {{ $langganan->nama }}</h1>
                <p class="text-[11px] text-slate-400 font-medium mt-1">Perbarui tarif langganan, batasan kuota alat, dan daftar keuntungan fitur paket</p>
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
                <span class="text-slate-900">Edit Paket</span>
            </div>

            <!-- Form Edit Paket (2 Kolom) -->
            <form action="{{ route('update.super.paket', $langganan->id ) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                @csrf
                @method('PUT')
                <!-- KOLOM KIRI (8 Kolom) -->
                <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-2xs space-y-6">

                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Ubah Parameter Paket Langganan</h3>
                            <p class="text-[11px] text-slate-400 mt-0.5">Perubahan harga hanya berlaku untuk perpanjangan siklus tagihan berikutnya</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">Paket Aktif</span>
                    </div>

                    <div class="space-y-4 text-xs">
                        <div>
                            <label class="block font-extrabold text-slate-700 mb-1.5">Nama Paket Langganan *</label>
                            <input type="text" name="nama" value="{{ $langganan->nama }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Tarif Bulanan (Rp) *</label>
                                <input type="number" name="tarif_bulan" value="{{ $langganan->tarif_bulan }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Tarif Tahunan Diskon 20% (Rp)</label>
                                <input type="number" name="tarif_tahun" value="{{ $langganan->tarif_tahun }}" class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Maksimal Unit Alat *</label>
                                <input type="text" name="max_unit" value="{{ $langganan->max_unit }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Maksimal Cabang Lokasi *</label>
                                <input type="text" name="max_cabang" value="{{ $langganan->max_cabang }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Komisi Transaksi (%) *</label>
                                <input type="text" name="disbul" value="{{ $langganan->disbul }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                            <div>
                                <label class="block font-extrabold text-slate-700 mb-1.5">Komisi Transaksi (%) *</label>
                                <input type="text" name="distah" value="{{ $langganan->distah }}" required class="w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-700 mb-1.5">Daftar Poin Fitur (1 baris per poin) *</label>
                            <textarea rows="5" name="deskripsi" class="w-full p-3.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">{{ $langganan->deskripsi }}</textarea>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center justify-between gap-4 border-t border-slate-100">
                            <label class="flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" name="populer" value="ya" {{ $langganan->populer ? 'checked' : '' }} class="w-4 h-4 rounded accent-rimba-primary">
                                <span class="font-extrabold text-slate-700">Tandai sebagai "PALING POPULER"</span>
                            </label>

                            <select name="status" class="h-9 px-3 rounded-xl bg-slate-50 border border-slate-200 font-extrabold text-slate-700 cursor-pointer">
                                <option value="aktif" selected>Status: Aktif (Tampil)</option>
                                <option value="non-aktif">Status: Nonaktifkan Paket</option>
                            </select>
                        </div>
                    </div>

                </div>

                <!-- KOLOM KANAN (4 Kolom): Aksi & Hapus Paket -->
                <div class="lg:col-span-4 space-y-5">

                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-2xs space-y-4">
                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Simpan Perubahan</h4>
                        <p class="text-[11px] text-slate-500 leading-relaxed">Pastikan seluruh rincian komisi dan batasan unit sudah sesuai kebijakan platform.</p>

                        <div class="space-y-2.5 pt-1">
                            <button type="submit" class="w-full py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                                ✓ Simpan Perubahan Paket
                            </button>
                            <a href="{{ route('langganan.mitra') }}" class="block w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-extrabold text-center transition">
                                Batal
                            </a>
                        </div>
                    </div>

                    <!-- Zona Berbahaya: Hapus Paket -->
                    <div class="bg-white rounded-2xl border border-rose-200/80 p-5 shadow-2xs space-y-3">
                        <h4 class="text-xs font-extrabold text-rose-700 uppercase tracking-wider">Hapus Paket</h4>
                        <p class="text-[11px] text-slate-500 leading-relaxed">Paket yang masih digunakan oleh mitra aktif tidak dapat dihapus permanen sebelum mitra dipindahkan.</p>
                        <button type="button" onclick="if(confirm('Yakin ingin menghapus paket {{ $langganan->nama }}?')) { window.location.href='{{ route('langganan.mitra') }}'; }" class="w-full py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-extrabold transition cursor-pointer">
                            Hapus Paket Ini
                        </button>
                    </div>

                </div>

            </form>

        </main>
    </div>
</body>
</html>
