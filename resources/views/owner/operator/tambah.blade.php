<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Operator — RimbaRent</title>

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
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-none">Tambah Operator</h1>
                <p class="text-xs text-slate-500 mt-1">Daftarkan staf operasional baru, atur peran tugas, jadwal shift, dan akses akun portal.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="px-5 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                <ul class="list-disc pl-4 space-y-0.5">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="formTambahOperator" action="{{ route('owner.operator.store') }}" method="POST" enctype="multipart/form-data"
              onsubmit="event.preventDefault(); bukaModalSimpanOp();" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- KARTU KIRI: INFORMASI OPERATOR & KONTAK -->
                <section class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5 text-xs">
                    
                    <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Informasi Operator &amp; Kontak</h2>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Nama Lengkap Operator *</label>
                        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Contoh: Bagas Pratama Putra"
                               class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Email Login Operator *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama.operator@rimbarent.id"
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Nomor WhatsApp Aktif *</label>
                            <div class="flex items-center gap-2">
                                <span class="h-11 px-3.5 rounded-xl bg-rimba-soft/80 border border-rimba-primary/20 text-rimba-primary font-extrabold flex items-center justify-center shrink-0">
                                    +62
                                </span>
                                <input type="text" name="no_wa" value="{{ old('no_wa') }}" required placeholder="812-3456-7890"
                                       class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Peran / Jabatan *</label>
                            <select name="jabatan" class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                                <option value="Admin Gudang">Admin Gudang</option>
                                <option value="Kasir & Serah Terima">Kasir &amp; Serah Terima</option>
                                <option value="Teknisi Perawatan Alat">Teknisi Perawatan Alat</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Shift Operasional *</label>
                            <select name="shift" class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                                <option value="Pagi (08.00 – 16.00 WIB)">Pagi (08.00 – 16.00 WIB)</option>
                                <option value="Siang / Sore (14.00 – 22.00 WIB)">Siang / Sore (14.00 – 22.00 WIB)</option>
                                <option value="Full Shift (09.00 – 20.00 WIB)">Full Shift (09.00 – 20.00 WIB)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Kata Sandi Awal Akun *</label>
                            <div class="relative flex items-center">
                                <input type="password" name="password" id="inputSandiOperator" required minlength="8"
                                       placeholder="Minimal 8 karakter (huruf & angka)"
                                       class="w-full h-11 pl-4 pr-10 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                                <button type="button" onclick="toggleSandiOperator()" class="absolute right-3 text-slate-500 hover:text-slate-800 cursor-pointer">▼</button>
                            </div>
                        </div>

                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Cabang / Basecamp Tugas</label>
                            <input type="text" name="cabang" value="{{ old('cabang', 'Basecamp Utama Bandung') }}"
                                   class="w-full h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-semibold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">
                        </div>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-1.5">Catatan Penugasan / Keterangan</label>
                        <textarea name="catatan" rows="4"
                                  placeholder="Contoh: Menangani serah terima alat tenda & carrier serta pencatatan transaksi harian..."
                                  class="w-full p-4 rounded-xl bg-slate-50/60 border border-slate-200/90 font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-rimba-primary transition">{{ old('catatan') }}</textarea>
                    </div>

                </section>

                <!-- KARTU KANAN: AKSES MODUL & FOTO OPERATOR -->
                <section class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5 text-xs">
                    
                    <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Akses Modul &amp; Foto Operator</h2>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-2">Status Akun Awal</label>
                        <input type="hidden" name="status_akun" id="statusAkunAwal" value="Aktif">

                        <div class="grid grid-cols-2 gap-3">
                            <button type="button" id="btnStatusAktif" onclick="pilihStatusAkun('Aktif')"
                                    class="h-11 px-4 rounded-xl bg-rimba-soft/80 border border-rimba-primary/50 text-rimba-primary font-extrabold flex items-center gap-2.5 transition cursor-pointer">
                                <span id="dotAktif" class="w-2 h-2 rounded-full bg-rimba-primary"></span>
                                <span>Aktif</span>
                            </button>

                            <button type="button" id="btnStatusNonAktif" onclick="pilihStatusAkun('Non-Aktif')"
                                    class="h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold flex items-center gap-2.5 hover:bg-slate-100/70 transition cursor-pointer">
                                <span id="dotNonAktif" class="w-2 h-2 rounded-full bg-slate-400"></span>
                                <span>Non-Aktif</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label class="block font-extrabold text-slate-800 mb-2">Foto Profil Operator</label>

                        <label for="inputFotoOperator"
                               class="relative flex flex-col items-center justify-center w-full py-9 px-4 rounded-2xl border-2 border-dashed border-rimba-primary/50 bg-slate-50/30 hover:bg-rimba-soft/30 transition cursor-pointer overflow-hidden group">
                            
                            <div id="placeholderFotoOperator" class="text-center">
                                <div class="w-12 h-12 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center mx-auto group-hover:scale-105 transition">
                                    <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                    </svg>
                                </div>

                                <p class="text-xs font-extrabold text-slate-800 mt-3">Klik untuk unggah foto operator</p>
                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Format JPG atau PNG (Maks. 2MB)</p>

                                <span class="inline-block mt-3.5 px-4 py-2 rounded-2xl bg-rimba-primary group-hover:bg-rimba-dark text-white text-[11px] font-extrabold shadow-2xs transition">
                                    Pilih Berkas
                                </span>
                            </div>

                            <img id="previewFotoOperator" src="" alt="Preview Foto Operator" class="hidden w-32 h-32 rounded-full object-cover border-4 border-rimba-soft shadow-sm">

                            <input type="file" name="foto" id="inputFotoOperator" accept="image/png, image/jpeg, image/jpg" class="hidden" onchange="tampilkanPreviewFotoOperator(event)">
                        </label>
                    </div>

                </section>

            </div>

            <!-- FOOTER BAR AKSI -->
            <div class="bg-white rounded-2xl border border-slate-200/80 px-6 py-4 shadow-2xs flex flex-wrap items-center justify-between gap-4">
                <p class="text-xs text-slate-400 font-medium">
                    Pastikan email login, shift kerja, dan hak akses modul sudah sesuai sebelum menyimpan operator.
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

    <!-- ================= POP-UP KONFIRMASI SIMPAN OPERATOR BARU ================= -->
    <div id="modalSimpanOperator" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/35 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-primary w-full"></div>

            <div class="px-8 pt-10 pb-9 text-center">
                <div class="w-16 h-16 rounded-full bg-rimba-soft/70 flex items-center justify-center mx-auto">
                    <div class="w-11 h-11 rounded-full bg-rimba-soft text-rimba-primary flex items-center justify-center">
                        <svg class="w-5 h-5 stroke-current" fill="none" stroke-width="2.1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 8l1.5 1.5L23 7" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary mt-5">
                    Simpan Operator Baru?
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Periksa kembali detail akun dan penugasan staf operator:
                </p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalSimpanOp()"
                            class="h-11 px-4 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-extrabold transition cursor-pointer">
                        Periksa Lagi
                    </button>

                    <button type="button" onclick="document.getElementById('formTambahOperator').submit()"
                            class="h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                        Ya, Simpan Operator
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalSimpanOp = document.getElementById('modalSimpanOperator');

        function bukaModalSimpanOp() {
            modalSimpanOp.classList.remove('hidden');
            modalSimpanOp.classList.add('flex');
        }

        function tutupModalSimpanOp() {
            modalSimpanOp.classList.add('hidden');
            modalSimpanOp.classList.remove('flex');
        }

        modalSimpanOp.addEventListener('click', function(e) {
            if (e.target === modalSimpanOp) tutupModalSimpanOp();
        });

        function pilihStatusAkun(status) {
            document.getElementById('statusAkunAwal').value = status;
            const btnAktif = document.getElementById('btnStatusAktif');
            const btnNonAktif = document.getElementById('btnStatusNonAktif');
            const dotAktif = document.getElementById('dotAktif');
            const dotNonAktif = document.getElementById('dotNonAktif');

            if (status === 'Aktif') {
                btnAktif.className = 'h-11 px-4 rounded-xl bg-rimba-soft/80 border border-rimba-primary/50 text-rimba-primary font-extrabold flex items-center gap-2.5 transition cursor-pointer';
                dotAktif.className = 'w-2 h-2 rounded-full bg-rimba-primary';

                btnNonAktif.className = 'h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold flex items-center gap-2.5 hover:bg-slate-100/70 transition cursor-pointer';
                dotNonAktif.className = 'w-2 h-2 rounded-full bg-slate-400';
            } else {
                btnNonAktif.className = 'h-11 px-4 rounded-xl bg-rose-50/80 border border-rimba-coral/50 text-rimba-coral font-extrabold flex items-center gap-2.5 transition cursor-pointer';
                dotNonAktif.className = 'w-2 h-2 rounded-full bg-rimba-coral';

                btnAktif.className = 'h-11 px-4 rounded-xl bg-slate-50/60 border border-slate-200/90 text-slate-500 font-bold flex items-center gap-2.5 hover:bg-slate-100/70 transition cursor-pointer';
                dotAktif.className = 'w-2 h-2 rounded-full bg-slate-400';
            }
        }

        function toggleSandiOperator() {
            const input = document.getElementById('inputSandiOperator');
            input.type = input.type === 'password' ? 'text' : 'password';
        }

        function tampilkanPreviewFotoOperator(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById('previewFotoOperator');
                    const placeholder = document.getElementById('placeholderFotoOperator');
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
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