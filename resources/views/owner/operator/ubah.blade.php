<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Operator — RimbaRent</title>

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

    <!-- TOP NAVBAR -->
    <header class="bg-white border-b border-slate-200/80 px-6 sm:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
        <a href="{{ route('halaman.owner') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shadow-2xs shrink-0">R</div>
            <div class="leading-tight">
                <p class="text-sm font-extrabold tracking-tight text-rimba-primary">RimbaRent Admin</p>
                <p class="text-[11px] font-medium text-slate-400 mt-0.5">Owner Portal v2.4</p>
            </div>
        </a>

        <div class="flex items-center gap-4">
            <button type="button" class="w-9 h-9 rounded-full bg-amber-50 border border-amber-100 hover:bg-amber-100/70 flex items-center justify-center text-amber-500 transition cursor-pointer">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg>
            </button>
            <a href="{{ route('owner.profil') }}" class="flex items-center gap-3 px-2 py-1 rounded-2xl hover:bg-slate-50 transition group">
                <div class="text-right leading-tight">
                    <p class="text-xs font-extrabold text-slate-900 group-hover:text-rimba-primary transition">{{ Auth::user()->name ?? 'Rental Owner' }}</p>
                    <p class="text-[10px] font-medium text-slate-400 mt-0.5">Owner Portal v2.4</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center shadow-2xs">
                    {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                </div>
            </a>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="max-w-[1320px] w-full mx-auto px-6 sm:px-8 py-7 space-y-6">

        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('owner.operator') }}"
               class="h-10 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center gap-2">
                <span>←</span>
                <span>Kembali</span>
            </a>

            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-none">Ubah Operator</h1>
                <p class="text-xs text-slate-500 mt-1">Perbarui data staf operasional, peran tugas, jadwal shift, dan hak akses akun portal.</p>
            </div>
        </div>

        @php
            $parts = explode(' ', trim($operator->nama_lengkap));
            $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
        @endphp

        <form id="formUbahOperator" action="{{ route('owner.operator.update', $operator->id) }}" method="POST" enctype="multipart/form-data"
              onsubmit="event.preventDefault(); bukaModalUbahOp();" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KARTU KIRI: INFORMASI OPERATOR & KONTAK -->
                <section class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5 text-xs">
                    
                    <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Informasi Operator &amp; Kontak</h2>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Nama Lengkap Operator *</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $operator->nama_lengkap) }}" required
                               class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Email Login Operator *</label>
                            <input type="email" name="email" value="{{ old('email', $operator->email) }}" required
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Nomor WhatsApp Aktif *</label>
                            <div class="flex items-center gap-2">
                                <span class="h-11 px-3.5 rounded-xl bg-rimba-soft/80 border border-rimba-primary/20 text-rimba-primary font-extrabold flex items-center justify-center shrink-0">
                                    +62
                                </span>
                                <input type="text" name="no_wa" value="{{ old('no_wa', ltrim($operator->no_wa, '+62 ')) }}" required
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Peran / Jabatan *</label>
                            <div class="relative">
                                <select name="jabatan" class="w-full h-11 px-4 pr-10 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    @foreach(['Admin Gudang', 'Kasir & Serah Terima', 'Teknisi Perawatan Alat'] as $jab)
                                        <option value="{{ $jab }}" {{ $operator->jabatan === $jab ? 'selected' : '' }}>{{ $jab }}</option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">▼</span>
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Shift Operasional *</label>
                            <div class="relative">
                                <select name="shift" class="w-full h-11 px-4 pr-10 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition appearance-none cursor-pointer">
                                    @foreach(['Pagi (08.00 – 16.00 WIB)', 'Siang / Sore (14.00 – 22.00 WIB)', 'Full Shift (09.00 – 20.00 WIB)'] as $sh)
                                        <option value="{{ $sh }}" {{ $operator->shift === $sh ? 'selected' : '' }}>{{ $sh }}</option>
                                    @endforeach
                                </select>
                                <span class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-500">▼</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Kata Sandi Baru (Opsional)</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengganti sandi"
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Cabang / Basecamp Tugas</label>
                            <input type="text" name="cabang" value="{{ old('cabang', $operator->cabang) }}"
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Catatan Penugasan / Keterangan</label>
                        <textarea name="catatan" rows="4"
                                  class="w-full p-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-medium text-slate-700 leading-relaxed focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">{{ old('catatan', $operator->catatan) }}</textarea>
                    </div>

                </section>

                <!-- KARTU KANAN: AKSES MODUL & FOTO OPERATOR -->
                <section class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5 text-xs">
                    
                    <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Akses Modul &amp; Foto Operator</h2>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-2">Status Akun</label>
                        <input type="hidden" name="status_akun" id="statusAkunUbah" value="{{ $operator->status_akun }}">

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" id="btnStatusAktifUbah" onclick="pilihStatusAkunUbah('Aktif')"
                                    class="h-11 px-4 rounded-xl {{ $operator->status_akun === 'Aktif' ? 'bg-rimba-soft/80 border border-rimba-primary/50 text-rimba-primary font-extrabold' : 'bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold' }} flex items-center gap-2.5 transition cursor-pointer">
                                <span id="dotAktifUbah" class="w-2 h-2 rounded-full {{ $operator->status_akun === 'Aktif' ? 'bg-rimba-primary' : 'bg-slate-400' }}"></span>
                                <span>Aktif</span>
                            </button>

                            <button type="button" id="btnStatusNonAktifUbah" onclick="pilihStatusAkunUbah('Non-Aktif')"
                                    class="h-11 px-4 rounded-xl {{ $operator->status_akun === 'Non-Aktif' ? 'bg-rose-50/80 border border-rimba-coral/50 text-rimba-coral font-extrabold' : 'bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold' }} flex items-center gap-2.5 transition cursor-pointer">
                                <span id="dotNonAktifUbah" class="w-2 h-2 rounded-full {{ $operator->status_akun === 'Non-Aktif' ? 'bg-rimba-coral' : 'bg-slate-400' }}"></span>
                                <span>Non-Aktif</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-2">Foto Profil Operator</label>

                        <label for="inputGantiFotoOp"
                               class="relative flex flex-col items-center justify-center w-full py-9 px-4 rounded-2xl border-2 border-dashed border-rimba-primary/50 bg-slate-50/30 hover:bg-rimba-soft/30 transition cursor-pointer overflow-hidden group">
                            
                            @if($operator->foto)
                                <img id="previewGantiFotoOp" src="{{ asset('storage/' . $operator->foto) }}" alt="Foto Operator" class="w-14 h-14 rounded-full object-cover mb-2 border-2 border-rimba-primary">
                            @else
                                <div id="inisialGantiFotoOp" class="w-12 h-12 rounded-full bg-rimba-primary text-white font-extrabold text-xs flex items-center justify-center mx-auto">
                                    {{ $inisial }}
                                </div>
                                <img id="previewGantiFotoOp" src="" alt="Preview" class="hidden w-14 h-14 rounded-full object-cover mb-2 border-2 border-rimba-primary">
                            @endif

                            <p class="text-xs font-extrabold text-slate-800 mt-3">Klik untuk ganti foto operator</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Format JPG atau PNG (Maks. 2MB)</p>

                            <span class="inline-block mt-3.5 px-4 py-2 rounded-lg bg-rimba-primary group-hover:bg-rimba-dark text-white text-[11px] font-extrabold shadow-2xs transition">
                                Ganti Berkas
                            </span>

                            <input type="file" name="foto" id="inputGantiFotoOp" accept="image/png, image/jpeg, image/jpg" class="hidden" onchange="tampilkanPreviewGantiFotoOp(event)">
                        </label>
                    </div>

                </section>

            </div>

            <!-- FOOTER BAR AKSI -->
            <div class="bg-white rounded-2xl border border-slate-200/80 px-6 py-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                <p class="text-xs text-slate-400 font-medium">
                    Pastikan perubahan data operator, shift kerja, dan hak akses modul sudah sesuai sebelum disimpan.
                </p>

                <div class="flex items-center gap-3">
                    <a href="{{ route('owner.operator') }}"
                       class="h-10 px-6 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold flex items-center justify-center transition">
                        Batal
                    </a>

                    <button type="submit"
                            class="h-10 px-6 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer flex items-center gap-1.5">
                        <span>✓</span>
                        <span>Simpan</span>
                    </button>
                </div>
            </div>

        </form>

    </main>

    <!-- POP-UP KONFIRMASI SIMPAN PERUBAHAN OPERATOR -->
    <div id="modalUbahOperator" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/35 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-primary w-full"></div>
            <div class="px-8 pt-10 pb-9 text-center">
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary">Simpan Perubahan Data Operator?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">Perubahan profil dan jadwal shift operator akan langsung diterapkan:</p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalUbahOp()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Periksa Lagi
                    </button>

                    <button type="button" onclick="document.getElementById('formUbahOperator').submit()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalUbahOp = document.getElementById('modalUbahOperator');
        function bukaModalUbahOp() { modalUbahOp.classList.remove('hidden'); modalUbahOp.classList.add('flex'); }
        function tutupModalUbahOp() { modalUbahOp.classList.add('hidden'); modalUbahOp.classList.remove('flex'); }
        modalUbahOp.addEventListener('click', e => { if (e.target === modalUbahOp) tutupModalUbahOp(); });

        function pilihStatusAkunUbah(status) {
            document.getElementById('statusAkunUbah').value = status;
            const btnAktif = document.getElementById('btnStatusAktifUbah');
            const btnNonAktif = document.getElementById('btnStatusNonAktifUbah');
            const dotAktif = document.getElementById('dotAktifUbah');
            const dotNonAktif = document.getElementById('dotNonAktifUbah');

            if (status === 'Aktif') {
                btnAktif.className = 'h-11 px-4 rounded-xl bg-rimba-soft/80 border border-rimba-primary/50 text-rimba-primary font-extrabold flex items-center gap-2.5 transition cursor-pointer';
                dotAktif.className = 'w-2 h-2 rounded-full bg-rimba-primary';
                btnNonAktif.className = 'h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold flex items-center gap-2.5 transition cursor-pointer';
                dotNonAktif.className = 'w-2 h-2 rounded-full bg-slate-400';
            } else {
                btnNonAktif.className = 'h-11 px-4 rounded-xl bg-rose-50/80 border border-rimba-coral/50 text-rimba-coral font-extrabold flex items-center gap-2.5 transition cursor-pointer';
                dotNonAktif.className = 'w-2 h-2 rounded-full bg-rimba-coral';
                btnAktif.className = 'h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold flex items-center gap-2.5 transition cursor-pointer';
                dotAktif.className = 'w-2 h-2 rounded-full bg-slate-400';
            }
        }

        function tampilkanPreviewGantiFotoOp(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('previewGantiFotoOp');
                    const inisial = document.getElementById('inisialGantiFotoOp');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (inisial) inisial.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>

</body>
</html>