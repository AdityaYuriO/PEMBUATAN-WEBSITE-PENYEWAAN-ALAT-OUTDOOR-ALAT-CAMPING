<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Operator — RimbaRent</title>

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

        <!-- Baris Judul & Tombol Aksi Kanan -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('owner.operator') }}"
                   class="h-10 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center gap-2">
                    <span>←</span>
                    <span>Kembali</span>
                </a>

                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-none">Detail Operator</h1>
                    <p class="text-xs text-slate-500 mt-1">Informasi lengkap profil staf operasional, jadwal shift, dan catatan penugasan.</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('owner.operator.ubah', $operator->id) }}"
                   class="h-10 px-5 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center justify-center">
                    Ubah Data
                </a>

                <button type="button" onclick="bukaModalHapusDetailOp()"
                        class="h-10 px-5 rounded-xl bg-rose-50/90 hover:bg-rose-100 border border-rose-200/80 text-rimba-coral text-xs font-extrabold transition cursor-pointer">
                    Hapus
                </button>
            </div>
        </div>

        @php
            $parts = explode(' ', trim($operator->nama_lengkap));
            $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
        @endphp

        <!-- Grid Utama (Kiri 4 Kolom, Kanan 8 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KARTU KIRI: PROFIL RINGKAS & STATISTIK OPERATOR -->
            <section class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-2xs">
                <div class="h-24 bg-rimba-primary relative overflow-hidden">
                    <div class="w-20 h-20 rounded-full bg-white/10 absolute -top-4 right-2"></div>
                </div>

                <div class="px-6 pb-6 -mt-12 text-center">
                    @if($operator->foto)
                        <img src="{{ asset('storage/' . $operator->foto) }}" alt="{{ $operator->nama_lengkap }}"
                             class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md mx-auto">
                    @else
                        <div class="w-24 h-24 rounded-full bg-rimba-primary text-white font-extrabold text-2xl flex items-center justify-center border-4 border-white shadow-md mx-auto">
                            {{ $inisial }}
                        </div>
                    @endif

                    <h2 class="text-base font-extrabold text-slate-900 mt-3">{{ $operator->nama_lengkap }}</h2>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">{{ $operator->email }}</p>

                    <div class="mt-3">
                        @if($operator->status_akun === 'Aktif')
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rimba-soft text-emerald-700 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                Akun Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-rose-100/80 text-rose-600 text-[11px] font-extrabold">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                Non-Aktif
                            </span>
                        @endif
                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <div class="rounded-2xl bg-slate-50/80 border border-slate-200/80 py-4 px-4">
                            <p class="text-xl font-extrabold text-rimba-primary">{{ $operator->total_sewa }} Sewa</p>
                            <p class="text-[11px] text-slate-400 font-medium mt-0.5">Total Transaksi Diproses</p>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3 text-xs text-left">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">ID Operator</span>
                            <span class="font-extrabold text-slate-900">{{ $operator->kode_operator }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">Bergabung Sejak</span>
                            <span class="font-extrabold text-slate-900">{{ $operator->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-400 font-medium">Diperbarui Terakhir</span>
                            <span class="font-extrabold text-rimba-primary">{{ $operator->updated_at->format('d M Y, H:i') }} WIB</span>
                        </div>
                    </div>

                    <a href="{{ route('owner.operator.ubah', $operator->id) }}"
                       class="mt-6 w-full h-11 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition flex items-center justify-center">
                        Ubah Data Operator
                    </a>
                </div>
            </section>

            <!-- KARTU KANAN: INFORMASI OPERATOR & PENUGASAN -->
            <section class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-2xs space-y-5 text-xs">
                
                <div class="flex items-center gap-2.5 pb-3.5 border-b border-slate-100">
                    <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                    <h2 class="text-sm font-extrabold text-slate-900">Informasi Operator &amp; Penugasan</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Nama Lengkap Operator</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-slate-900">
                            {{ $operator->nama_lengkap }}
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Email Login Portal</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-semibold text-slate-800">
                            {{ $operator->email }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Peran / Jabatan</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-rimba-primary">
                            {{ $operator->jabatan }}
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Shift Operasional</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-slate-900">
                            {{ $operator->shift }}
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Nomor WhatsApp Aktif</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-extrabold text-slate-900">
                            +62 {{ ltrim($operator->no_wa, '+62 ') }}
                        </div>
                    </div>

                    <div>
                        <label class="block font-bold text-slate-500 mb-1.5">Cabang / Basecamp Tugas</label>
                        <div class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-slate-200/80 font-semibold text-slate-800">
                            {{ $operator->cabang }}
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-500 mb-1.5">Catatan Penugasan / Keterangan</label>
                    <div class="w-full p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 text-slate-700 leading-relaxed whitespace-pre-line font-medium min-h-[110px]">
                        {{ $operator->catatan ?: 'Belum ada catatan penugasan khusus untuk operator ini.' }}
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-400 space-y-0.5">
                    <p>Perubahan data dan status akun operator dikelola langsung oleh <strong class="text-rimba-primary">Rental Owner</strong>.</p>
                    <p>Terakhir diperbarui: {{ $operator->updated_at->format('d M Y') }} • ID Referensi: {{ $operator->kode_operator }}</p>
                </div>

            </section>

        </div>

    </main>

    <!-- MODAL POP-UP HAPUS OPERATOR -->
    <div id="modalHapusDetailOp" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/45 backdrop-blur-[2px] p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-[440px] overflow-hidden relative">
            <div class="h-3.5 bg-rimba-coral w-full"></div>
            <div class="px-8 pt-10 pb-8 text-center">
                <h3 class="text-lg sm:text-xl font-extrabold text-rimba-primary">Hapus Akun Operator?</h3>
                <p class="text-xs text-slate-500 font-medium mt-1.5">
                    Akun <strong class="text-slate-800">{{ $operator->nama_lengkap }}</strong> akan dihapus secara permanen:
                </p>

                <div class="grid grid-cols-2 gap-3 mt-7">
                    <button type="button" onclick="tutupModalHapusDetailOp()"
                            class="h-11 px-4 rounded-xl bg-rimba-cream hover:bg-[#E2E8F0] text-rimba-primary text-xs font-extrabold transition cursor-pointer">
                        Batal
                    </button>

                    <form action="{{ route('owner.operator.destroy', $operator->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full h-11 px-4 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-2xs transition cursor-pointer">
                            Ya, Hapus Akun
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalHapusDetailOp = document.getElementById('modalHapusDetailOp');
        function bukaModalHapusDetailOp() { modalHapusDetailOp.classList.remove('hidden'); modalHapusDetailOp.classList.add('flex'); }
        function tutupModalHapusDetailOp() { modalHapusDetailOp.classList.add('hidden'); modalHapusDetailOp.classList.remove('flex'); }
        modalHapusDetailOp.addEventListener('click', e => { if (e.target === modalHapusDetailOp) tutupModalHapusDetailOp(); });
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