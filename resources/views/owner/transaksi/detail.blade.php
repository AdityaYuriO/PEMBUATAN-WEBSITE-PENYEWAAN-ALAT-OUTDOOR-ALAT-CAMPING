<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi Sewa — RimbaRent</title>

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

    <!-- ================= TOP NAVBAR HEADER ================= -->
    <header class="bg-white border-b border-slate-200/80 px-6 sm:px-8 h-20 flex items-center justify-between gap-4 sticky top-0 z-30">
        <!-- Kiri: Brand Logo -->
        <a href="{{ route('halaman.owner') }}" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold text-base flex items-center justify-center shadow-2xs shrink-0">
                R
            </div>
            <div class="leading-tight">
                <p class="text-sm font-extrabold tracking-tight text-rimba-primary">RimbaRent Admin</p>
                <p class="text-[11px] font-medium text-slate-400 mt-0.5">Owner Portal v2.4</p>
            </div>
        </a>

        <!-- Kanan: Notifikasi & Profil Owner -->
        <div class="flex items-center gap-4">
            <button type="button" class="w-9 h-9 rounded-full bg-amber-50 border border-amber-100 hover:bg-amber-100/70 flex items-center justify-center text-amber-500 transition cursor-pointer">
                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                    <path d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z"/>
                </svg>
            </button>

            <a href="{{ route('owner.profil') }}" class="flex items-center gap-3 px-2 py-1 rounded-2xl hover:bg-slate-50 transition group">
                <div class="text-right leading-tight">
                    <p class="text-xs font-extrabold text-slate-900 group-hover:text-rimba-primary transition">{{ Auth::user()->name ?? 'Rental Owner' }}</p>
                    <p class="text-[10px] font-medium text-slate-400 mt-0.5">Owner Portal v2.4</p>
                </div>
                <div class="w-10 h-10 rounded-full bg-rimba-primary group-hover:bg-rimba-dark text-white font-extrabold text-xs flex items-center justify-center shadow-2xs transition">
                    {{ strtoupper(substr(Auth::user()->name ?? 'RO', 0, 2)) }}
                </div>
            </a>
        </div>
    </header>

    <!-- ================= KONTEN UTAMA ================= -->
    <main class="max-w-[1320px] w-full mx-auto px-6 sm:px-8 py-7 space-y-6">

        <!-- Baris Judul & Tombol Kembali -->
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('owner.transaksi') }}"
               class="h-10 px-4 rounded-xl bg-white border border-slate-200/90 hover:bg-slate-50 text-slate-800 text-xs font-extrabold shadow-2xs transition flex items-center gap-2">
                <span>←</span>
                <span>Kembali</span>
            </a>

            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight leading-none">Detail Transaksi Sewa</h1>
                <p class="text-xs text-slate-500 mt-1">Rincian kode pesanan, relasi penyewa &amp; operator, jadwal sewa, serta total pembayaran.</p>
            </div>
        </div>

        <!-- Grid Utama (Kiri 4 Kolom, Kanan 8 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- ================= KOLOM KIRI: INFORMASI & RELASI TRANSAKSI ================= -->
            <section class="lg:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                
                <!-- Judul Kartu -->
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                    <h2 class="text-sm font-extrabold text-slate-900">Informasi &amp; Relasi Transaksi</h2>
                </div>

                <!-- Box Kode Transaksi Hijau Lembut -->
                <div class="rounded-2xl bg-rimba-soft/80 border border-rimba-primary/15 px-4 py-3.5 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">KODE TRANSAKSI</p>
                        <p class="text-lg font-extrabold text-rimba-primary tracking-tight mt-0.5">#{{ ltrim($kode ?? 'TRX-2084', '#') }}</p>
                    </div>
                    <span class="px-3 py-1.5 rounded-2xl bg-rimba-primary text-white text-[11px] font-extrabold shrink-0">
                        3 Hari Sewa
                    </span>
                </div>

                <!-- Daftar Relasi & Tanggal -->
                <div class="divide-y divide-slate-100 text-xs">
                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Pelanggan (pelanggan_id)</span>
                        <span class="font-extrabold text-slate-900 text-right">PLG-014 • Rizky Pratama</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Cabang Rental (rental_id)</span>
                        <span class="font-extrabold text-slate-900 text-right">RNT-01 • Basecamp Bandung</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Operator Bertugas (operator_id)</span>
                        <span class="font-extrabold text-rimba-primary text-right">OPR-002 • Nadia Safitri</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Tanggal Pemesanan</span>
                        <span class="font-extrabold text-slate-900 text-right">19 Nov 2026, 14:20 WIB</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Tanggal Mulai Sewa</span>
                        <span class="font-extrabold text-rimba-primary text-right">20 Nov 2026, 09:00 WIB</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Tanggal Selesai Sewa</span>
                        <span class="font-extrabold text-rimba-coral text-right">23 Nov 2026, 09:00 WIB</span>
                    </div>

                    <div class="py-3 flex items-center justify-between gap-2">
                        <span class="text-slate-400 font-medium">Status Transaksi</span>
                        <span class="px-3 py-1 rounded-full bg-amber-100/80 text-amber-700 text-[11px] font-extrabold">
                            Konfirmasi
                        </span>
                    </div>
                </div>

                <!-- Catatan Transaksi -->
                <div class="space-y-2 pt-1">
                    <p class="text-xs font-extrabold text-slate-800">Catatan Transaksi</p>
                    <div class="rounded-2xl bg-slate-50/80 border border-slate-200/80 p-3.5 text-xs text-slate-600 leading-relaxed font-medium">
                        Penyewa meminta pengecekan pasak tenda dan isi ulang tabung gas portable sebelum diambil besok pagi pukul 09.00 WIB.
                    </div>
                </div>

            </section>

            <!-- ================= KOLOM KANAN: DAFTAR ALAT & RINCIAN BIAYA ================= -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Kartu 1: Daftar Perlengkapan Disewa (3 Item) -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Daftar Perlengkapan Disewa (3 Item)</h2>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                    <th class="pb-3 pr-4">NAMA ALAT</th>
                                    <th class="pb-3 px-4 text-center">JUMLAH</th>
                                    <th class="pb-3 px-4 text-center">TARIF / HARI</th>
                                    <th class="pb-3 pl-4 text-right">SUBTOTAL (3 HARI)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <!-- Item 1 -->
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-rimba-soft text-rimba-primary flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M10 3L2 16h16L10 3z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900">Tenda Dome Kapasitas 4 Orang</p>
                                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Double Layer • Waterproof</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-extrabold text-slate-800">1 Unit</td>
                                    <td class="py-3.5 px-4 text-center font-semibold text-slate-600">Rp 45.000</td>
                                    <td class="py-3.5 pl-4 text-right font-extrabold text-slate-900">Rp 135.000</td>
                                </tr>

                                <!-- Item 2 -->
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-orange-50 text-rimba-coral flex items-center justify-center shrink-0">
                                                <svg class="w-4 h-4 stroke-current" fill="none" stroke-width="2.2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900">Sleeping Bag Polar Bulu</p>
                                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Hangat &amp; Nyaman untuk Gunung</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-extrabold text-slate-800">2 Unit</td>
                                    <td class="py-3.5 px-4 text-center font-semibold text-slate-600">Rp 15.000</td>
                                    <td class="py-3.5 pl-4 text-right font-extrabold text-slate-900">Rp 90.000</td>
                                </tr>

                                <!-- Item 3 -->
                                <tr>
                                    <td class="py-3.5 pr-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                                                <span class="w-3.5 h-3.5 rounded-full border-2 border-slate-500"></span>
                                            </div>
                                            <div>
                                                <p class="font-extrabold text-slate-900">Kompor Portable Mini + Gas</p>
                                                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Termasuk 1 Tabung Gas Kaleng</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center font-extrabold text-slate-800">1 Unit</td>
                                    <td class="py-3.5 px-4 text-center font-semibold text-slate-600">Rp 20.000</td>
                                    <td class="py-3.5 pl-4 text-right font-extrabold text-slate-900">Rp 60.000</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Banner Durasi Sewa Dihitung Otomatis -->
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-2.5 text-xs text-slate-500 font-medium">
                        Durasi Sewa Dihitung Otomatis: <strong class="text-rimba-primary font-extrabold">3 Hari</strong> (20 Nov 2026 – 23 Nov 2026)
                    </div>

                </section>

                <!-- Kartu 2: Rincian Biaya & Total Harga -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-coral"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">Rincian Biaya &amp; Total Harga</h2>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-medium">Subtotal Sewa Alat (3 Hari)</span>
                            <span class="font-extrabold text-slate-900">Rp 285.000</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-medium">Diskon Promo / Paket Sewa</span>
                            <span class="font-extrabold text-emerald-600">- Rp 25.000</span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-dashed border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-slate-900">Total Harga Akhir</span>
                        <span class="text-xl sm:text-2xl font-extrabold text-rimba-coral tracking-tight">Rp 260.000</span>
                    </div>

                </section>

            </div>

        </div>

    </main>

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