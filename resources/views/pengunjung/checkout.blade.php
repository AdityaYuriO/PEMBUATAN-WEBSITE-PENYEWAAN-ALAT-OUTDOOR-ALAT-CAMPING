<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Sewa — {{ $mitra['nama_usaha'] }} | {{ $judul ?? 'RimbaRent' }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">
    <link rel="shortcut icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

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
                        alpine: {
                            navy: '#0B2347',
                            dark: '#0F172A',
                            blue: '#1565D8',
                            blueDark: '#0B4AB8',
                            blueHover: '#0F4FB5',
                            ice: '#EEF2F7',
                            iceSoft: '#F4F6FA',
                            iceBorder: '#CBD5E1',
                            line: '#E2E8F0',
                            lineSoft: '#F1F5F9',
                        }
                    },
                    boxShadow: {
                        card: '0 2px 10px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        .tabular { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="bg-alpine-iceSoft/70 text-slate-900 antialiased selection:bg-alpine-blue selection:text-white pb-16">

    @php
        $siteTitle = $judul ?? 'RimbaRent';
        $logoUrl   = !empty($logo)
            ? (\Illuminate\Support\Str::startsWith($logo, ['http://', 'https://']) ? $logo : asset('storage/' . ltrim($logo, '/')))
            : asset('images/logo-rimbarent.jpeg');
    @endphp

    <!-- ================= NAVBAR STICKY ================= -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-alpine-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-14 md:h-[68px] gap-3">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <a href="{{ route('halaman.keranjang', ['rental' => $mitra['id']]) }}"
                       class="w-9 h-9 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-alpine-navy hover:text-alpine-blue flex items-center justify-center transition shrink-0"
                       title="Kembali ke Keranjang">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5 min-w-0">
                        <img src="{{ $logoUrl }}" alt="Logo {{ $siteTitle }}"
                             onerror="this.src='{{ asset('images/logo-rimbarent.jpeg') }}'"
                             class="w-8 h-8 md:w-9 md:h-9 rounded-full object-cover border border-slate-200 bg-white shrink-0">
                        <div class="min-w-0 leading-none">
                            <span class="block text-alpine-navy font-extrabold text-sm sm:text-base tracking-tight truncate">{{ $siteTitle }}</span>
                            <span class="block text-[10px] font-semibold text-slate-400 mt-0.5 truncate">Konfirmasi Checkout</span>
                        </div>
                    </a>
                </div>

                <a href="{{ route('halaman.pesanan') }}"
                   class="px-4 py-2 rounded-full bg-alpine-iceSoft hover:bg-alpine-ice border border-alpine-line text-xs font-bold text-alpine-navy hover:text-alpine-blue transition shrink-0">
                    Pesanan Saya
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 space-y-6">
        <div>
            <h1 class="text-xl sm:text-3xl font-extrabold text-alpine-dark tracking-tight">Checkout Sewa</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Periksa jadwal pengambilan &amp; daftar alat dari <strong class="text-alpine-dark">{{ $mitra['nama_usaha'] }}</strong> sebelum lanjut bayar via Midtrans.
            </p>
        </div>

        @if (session('error'))
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-bold text-rose-700">
                ⚠ {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-700 space-y-1">
                <p class="font-extrabold">Periksa kembali data checkout:</p>
                <ul class="list-disc pl-5 text-xs">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($hasConflict)
            <div class="px-4 py-3.5 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900">
                <p class="font-extrabold">Beberapa alat tidak cukup stok pada tanggal pilihanmu</p>
                <p class="mt-0.5 text-xs">Ubah jadwal sewa di bawah ini atau sesuaikan jumlah unit di keranjang.</p>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf
            <input type="hidden" name="rental_id" value="{{ $mitra['id'] }}">
            @foreach ($items as $item)
                <input type="hidden" name="keranjang_ids[]" value="{{ $item['keranjang_id'] }}">
            @endforeach

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-8 space-y-5">

                    <!-- 1. Data Penyewa -->
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">1. Data Penyewa</h2>
                            <a href="{{ route('profil.datadiri', Auth::id()) }}" class="text-xs font-bold text-alpine-blue hover:underline">Ubah Profil</a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                            <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</p>
                                <p class="font-bold text-alpine-dark mt-0.5">{{ $customer->nama_lengkap }}</p>
                                <p class="text-slate-500 mt-0.5 tabular">{{ $customer->no_tel }} • {{ $customer->email }}</p>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-alpine-iceSoft">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Identitas &amp; Kontak Darurat</p>
                                <p class="font-bold text-alpine-dark mt-0.5">{{ $customer->identitas }} ({{ $customer->nomor_identitas }})</p>
                                <p class="text-slate-500 mt-0.5">Darurat: {{ $customer->nama_kontak_darurat }} ({{ $customer->no_tel_kontak_darurat }})</p>
                            </div>
                        </div>
                    </section>

                    <!-- 2. Jadwal Sewa & Lokasi Basecamp -->
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">2. Jadwal Ambil &amp; Kembali</h2>
                            <span class="px-3 py-1 rounded-full bg-alpine-ice text-alpine-blue text-[11px] font-extrabold tabular">
                                Lama Sewa: {{ $lamaSewa }} Hari
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="inputTglAmbil" class="block text-[11px] font-bold text-slate-500 mb-1">Tanggal Ambil</label>
                                <input type="date" id="inputTglAmbil" name="tanggal_ambil"
                                       value="{{ old('tanggal_ambil', $tanggalAmbil) }}"
                                       min="{{ now()->format('Y-m-d') }}"
                                       onchange="reloadWithDates()"
                                       class="w-full h-10 px-3.5 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue">
                            </div>
                            <div>
                                <label for="inputTglKembali" class="block text-[11px] font-bold text-slate-500 mb-1">Tanggal Kembali</label>
                                <input type="date" id="inputTglKembali" name="tanggal_kembali"
                                       value="{{ old('tanggal_kembali', $tanggalKembali) }}"
                                       min="{{ \Carbon\Carbon::parse($tanggalAmbil)->addDay()->format('Y-m-d') }}"
                                       onchange="reloadWithDates()"
                                       class="w-full h-10 px-3.5 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue">
                            </div>
                            <div>
                                <label for="jam_ambil" class="block text-[11px] font-bold text-slate-500 mb-1">Estimasi Jam Ambil</label>
                                <input type="time" id="jam_ambil" name="jam_ambil"
                                       value="{{ old('jam_ambil', $mitra['jam_buka']) }}"
                                       class="w-full h-10 px-3.5 rounded-2xl bg-alpine-iceSoft border border-alpine-line text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:border-alpine-blue">
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-alpine-iceSoft flex items-start gap-3 text-xs">
                            @if ($mitra['logo_url'])
                                <img src="{{ $mitra['logo_url'] }}" alt="{{ $mitra['nama_usaha'] }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-10 h-10 rounded-full bg-alpine-navy text-white font-extrabold text-xs flex items-center justify-center shrink-0">{{ $mitra['inisial'] }}</div>
                            @endif
                            <div class="min-w-0">
                                <p class="font-extrabold text-alpine-dark">Pengambilan di Basecamp {{ $mitra['nama_usaha'] }}</p>
                                <p class="text-slate-600 mt-0.5 leading-relaxed">{{ $mitra['alamat'] }}</p>
                                <p class="text-[11px] text-alpine-blue font-semibold mt-1">
                                    Jam operasional: {{ $mitra['jam_operasional'] }} • Toleransi keterlambatan {{ $mitra['toleransi_terlambat_jam'] }} jam
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- 3. Daftar Alat -->
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">3. Daftar Alat Disewa ({{ $items->count() }})</h2>
                            <a href="{{ route('halaman.keranjang', ['rental' => $mitra['id']]) }}" class="text-xs font-bold text-alpine-blue hover:underline">Ubah di Keranjang</a>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @foreach ($items as $item)
                                <div class="py-3.5 first:pt-0 last:pb-0 flex items-start gap-3.5">
                                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl overflow-hidden bg-alpine-iceSoft border border-slate-100 shrink-0">
                                        @if ($item['foto_url'])
                                            <img src="{{ $item['foto_url'] }}" alt="{{ $item['nama_produk'] }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-alpine-blue/40">
                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 18l9-14 9 14H3z"/></svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <p class="text-sm font-extrabold text-alpine-dark truncate">{{ $item['nama_produk'] }}</p>
                                                <p class="text-xs text-slate-500 mt-0.5 tabular">
                                                    Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['jumlah'] }} unit × {{ $lamaSewa }} hari
                                                </p>
                                            </div>
                                            <p class="text-sm font-extrabold text-alpine-dark tabular shrink-0">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <div class="mt-1.5 flex items-center gap-2 flex-wrap text-[11px]">
                                            @if ($item['stok_cukup'])
                                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold tabular">
                                                    ✓ Tersedia {{ $item['tersedia'] }} unit di tanggal ini
                                                </span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-700 font-extrabold tabular">
                                                    ✕ Sisa {{ $item['tersedia'] }} unit (butuh {{ $item['jumlah'] }})
                                                </span>
                                            @endif
                                            @if ($item['jeda'] > 0)
                                                <span class="text-slate-400">Jeda perawatan {{ $item['jeda'] }}h</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <!-- 4. Info Pembayaran Midtrans & Syarat Jaminan -->
                    <section class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-3">
                        <h2 class="text-sm sm:text-base font-extrabold text-alpine-dark">4. Pembayaran &amp; Jaminan Fisik</h2>
                        <div class="p-4 rounded-2xl bg-alpine-ice border border-blue-200/70 text-xs text-slate-700 space-y-1.5">
                            <p class="font-extrabold text-alpine-blue">Pembayaran Aman via Midtrans Snap</p>
                            <p class="leading-relaxed">
                                Mendukung QRIS, GoPay, ShopeePay, Virtual Account (BCA, BNI, BRI, Mandiri, Permata), dan metode pembayaran digital lainnya dengan verifikasi otomatis.
                            </p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-alpine-iceSoft text-xs text-slate-600">
                            <strong class="text-slate-800">Syarat Jaminan saat Pengambilan:</strong> {{ $mitra['syarat_jaminan'] }}
                        </div>
                    </section>
                </div>

                <!-- KOLOM KANAN: Ringkasan Tagihan -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-white rounded-3xl border border-alpine-line shadow-card p-5 sm:p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3.5">
                            <p class="text-[10px] font-extrabold uppercase tracking-wider text-alpine-blue">Rincian Tagihan</p>
                            <h2 class="text-base font-extrabold text-alpine-dark mt-0.5">{{ $mitra['nama_usaha'] }}</h2>
                        </div>

                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center justify-between text-slate-600">
                                <span>Total sewa ({{ $lamaSewa }} hari)</span>
                                <span class="font-bold text-alpine-dark tabular">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                            </div>

                            @if ($biayaLayanan > 0)
                                <div class="flex items-center justify-between text-slate-600">
                                    <span>Biaya layanan</span>
                                    <span class="font-bold text-alpine-dark tabular">Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            <div class="pt-3 border-t border-slate-100 flex items-baseline justify-between gap-2">
                                <span class="text-xs font-extrabold text-alpine-dark">Total Bayar</span>
                                <span class="text-2xl font-extrabold text-alpine-blue tabular">
                                    Rp {{ number_format($totalBayar, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-alpine-iceSoft space-y-2.5">
                            @if ($mitra['aturan_toko'])
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Aturan Sewa Mitra</p>
                                    <p class="text-[11px] text-slate-600 mt-1 leading-relaxed whitespace-pre-line max-h-28 overflow-y-auto">{{ $mitra['aturan_toko'] }}</p>
                                </div>
                            @endif

                            <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer select-none pt-1">
                                <input type="checkbox" name="setuju_aturan" value="1" required
                                       {{ old('setuju_aturan') ? 'checked' : '' }}
                                       class="mt-0.5 w-4 h-4 accent-alpine-blue rounded cursor-pointer shrink-0">
                                <span class="leading-snug">
                                    Saya menyetujui <strong>syarat jaminan</strong>, batas toleransi keterlambatan ({{ $mitra['toleransi_terlambat_jam'] }} jam), dan <strong>aturan sewa</strong> {{ $mitra['nama_usaha'] }}.
                                </span>
                            </label>
                        </div>

                        <button type="submit"
                                {{ $hasConflict ? 'disabled' : '' }}
                                class="w-full h-12 px-5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover disabled:bg-slate-200 disabled:text-slate-400 disabled:cursor-not-allowed text-white text-sm font-extrabold shadow-md shadow-blue-700/20 transition cursor-pointer">
                            {{ $hasConflict ? 'Sesuaikan Jadwal / Stok Dulu' : 'Lanjut Bayar Sekarang' }}
                        </button>
                    </div>
                </aside>
            </div>
        </form>
    </main>

    <script>
        function reloadWithDates() {
            const ambilEl   = document.getElementById('inputTglAmbil');
            const kembaliEl = document.getElementById('inputTglKembali');
            if (!ambilEl || !kembaliEl || !ambilEl.value) return;

            const d1 = new Date(ambilEl.value + 'T00:00:00');
            const minRet = new Date(d1);
            minRet.setDate(minRet.getDate() + 1);
            const minRetStr = minRet.toISOString().slice(0, 10);

            if (!kembaliEl.value || new Date(kembaliEl.value + 'T00:00:00') <= d1) {
                kembaliEl.value = minRetStr;
            }

            const url = new URL(window.location.href);
            url.searchParams.set('tanggal_ambil', ambilEl.value);
            url.searchParams.set('tanggal_kembali', kembaliEl.value);
            window.location.href = url.toString();
        }
    </script>
</body>
</html>
