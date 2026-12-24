<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi & Verifikasi Pesanan — RimbaRent Operator</title>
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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen">

    @php
        $statusLower = strtolower($payment->status ?? 'pending');
    @endphp

    <header class="bg-white border-b border-slate-200/80 px-6 sm:px-8 h-20 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-rimba-coral text-white font-extrabold flex items-center justify-center">R</div>
            <div>
                <p class="text-sm font-extrabold text-rimba-primary">RimbaRent Operator</p>
                <p class="text-[11px] text-slate-400">Verifikasi Pembayaran &amp; Jaminan</p>
            </div>
        </div>
        <a href="{{ route('operator.pesanan.masuk') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-extrabold text-slate-700 transition">
            ← Kembali ke Pesanan Masuk
        </a>
    </header>

    <main class="max-w-[1320px] mx-auto px-6 sm:px-8 py-7 space-y-6">

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Verifikasi Pesanan #{{ $payment->kode_booking ?? $payment->transaction_code }}</h1>
                    @if($statusLower === 'pending')
                        <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-700 text-xs font-extrabold">Pending</span>
                    @elseif(in_array($statusLower, ['lunas', 'disetujui', 'approved', 'confirmed', 'dikonfirmasi']))
                        <span class="px-3 py-1 rounded-full bg-rimba-soft text-emerald-700 text-xs font-extrabold">Lunas</span>
                    @else
                        <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-extrabold">{{ $payment->status }}</span>
                    @endif
                </div>
                <p class="text-xs text-slate-500 mt-1">Cocokkan identitas e-KTP penyewa dan mutasi bukti transfer QRIS sebelum menyetujui pengambilan alat.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- KOLOM KIRI: IDENTITAS, JADWAL & ALAT -->
            <div class="lg:col-span-7 space-y-6">

                <!-- 1. Identitas & e-KTP -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">1. Identitas Penyewa &amp; Kartu Jaminan (e-KTP)</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-2xl bg-rimba-soft text-rimba-primary text-[11px] font-extrabold">Wajib Cocok Saat Ambil</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400 font-medium">Nama Lengkap</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">{{ $payment->nama_penyewa ?? $payment->customer_name }}</p>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400 font-medium">WhatsApp</p>
                            @if($payment->no_wa)
                                <a href="https://wa.me/62{{ ltrim($payment->no_wa, '0+62') }}" target="_blank"
                                   class="font-extrabold text-emerald-700 hover:underline mt-0.5 inline-block">
                                    {{ $payment->no_wa }} ↗
                                </a>
                            @else
                                <p class="font-extrabold text-slate-900 mt-0.5">-</p>
                            @endif
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400 font-medium">NIK e-KTP</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">{{ $payment->nik_ktp ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <p class="text-xs font-extrabold text-slate-800">Foto e-KTP Akun Penyewa:</p>
                        @if($payment->foto_ktp)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3 text-center">
                                <img src="{{ asset('storage/' . $payment->foto_ktp) }}" alt="Foto e-KTP Penyewa"
                                     onclick="bukaZoomGambar(this.src)"
                                     class="max-h-64 mx-auto rounded-xl object-contain cursor-zoom-in shadow-2xs">
                                <p class="text-[11px] text-slate-400 mt-2">Klik gambar e-KTP untuk memperbesar detail</p>
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-amber-300 bg-amber-50 p-4 text-xs text-amber-700 font-bold text-center">
                                Foto e-KTP tidak ditemukan di database akun. Wajib periksa KTP fisik saat di basecamp!
                            </div>
                        @endif
                    </div>
                </section>

                <!-- 2. Jadwal & Tujuan -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">2. Jadwal Pengambilan &amp; Pengembalian Alat</h2>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-orange-50 text-rimba-coral text-xs font-extrabold">
                            Durasi: {{ $payment->durasi_hari ?? 1 }} Hari
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">Tanggal Mulai Sewa</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">{{ $payment->tanggal_mulai ?? '-' }}</p>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">Estimasi Jam Ambil</p>
                            <p class="font-extrabold text-rimba-primary mt-0.5">{{ $payment->jam_ambil ?? '-' }}</p>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">Tanggal &amp; Batas Pengembalian</p>
                            <p class="font-extrabold text-rimba-coral mt-0.5">{{ $payment->tanggal_kembali ?? '-' }}</p>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">Tujuan Pendakian / Lokasi Camp</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">{{ $payment->tujuan_pendakian ?? '-' }}</p>
                        </div>
                    </div>
                </section>

                <!-- 3. Daftar Alat -->
                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-1 h-4 rounded-full bg-rimba-primary"></span>
                        <h2 class="text-sm font-extrabold text-slate-900">3. Daftar Alat yang Diajukan</h2>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        @forelse($items as $item)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <p class="font-extrabold text-slate-900">{{ $item['nama'] ?? 'Alat Outdoor' }}</p>
                                    <p class="text-[11px] text-slate-400">{{ $item['qty'] ?? 1 }} unit × Rp {{ number_format($item['harga'] ?? 0, 0, ',', '.') }} × {{ $payment->durasi_hari ?? 1 }} hari</p>
                                </div>
                                <p class="font-extrabold text-slate-900">Rp {{ number_format($item['subtotal'] ?? 0, 0, ',', '.') }}</p>
                            </div>
                        @empty
                            <p class="py-3 text-slate-500">Durasi sewa: {{ $payment->durasi_hari ?? 1 }} Hari.</p>
                        @endforelse
                    </div>

                    <div class="pt-3 border-t border-dashed border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-slate-900">Total Pembayaran</span>
                        <span class="text-xl font-extrabold text-rimba-primary">Rp {{ number_format($payment->total_harga ?? $payment->amount ?? 0, 0, ',', '.') }}</span>
                    </div>
                </section>

            </div>

            <!-- KOLOM KANAN: BUKTI QRIS & TOMBOL AKSI -->
            <div class="lg:col-span-5 space-y-6">

                <section class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-2xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <span class="w-1 h-4 rounded-full bg-rimba-coral"></span>
                            <h2 class="text-sm font-extrabold text-slate-900">4. Bukti Pembayaran QRIS</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-2xl bg-emerald-50 text-emerald-700 text-[11px] font-extrabold">QRIS Resmi</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">Bank / E-Wallet</p>
                            <p class="font-extrabold text-slate-900 mt-0.5">{{ $payment->bank_pengirim ?? '-' }}</p>
                        </div>

                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[11px] text-slate-400">No. Referensi / RRN</p>
                            <p class="font-extrabold text-rimba-primary mt-0.5">{{ $payment->no_referensi ?? '-' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-xs font-extrabold text-slate-800 mb-2">Screenshot Bukti Transfer:</p>
                        @php $bukti = $payment->bukti_pembayaran ?? $payment->payment_proof; @endphp
                        @if($bukti)
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3 text-center">
                                <img src="{{ asset('storage/' . $bukti) }}" alt="Bukti Transfer QRIS"
                                     onclick="bukaZoomGambar(this.src)"
                                     class="max-h-80 mx-auto rounded-xl object-contain cursor-zoom-in shadow-2xs">
                                <p class="text-[11px] text-slate-400 mt-2">Klik gambar untuk memperbesar</p>
                            </div>
                        @else
                            <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 p-6 text-center text-xs text-slate-400">
                                Tidak ada file bukti transfer.
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi Operator -->
                    <div class="pt-3 border-t border-slate-100 space-y-4">
                        @if($statusLower === 'pending')
                            <form action="{{ route('operator.pesanan.proses', $payment->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full h-12 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                    ✓ Verifikasi Lunas &amp; Siap Diambil
                                </button>
                            </form>

                            <form action="{{ route('operator.pesanan.tolak', $payment->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menolak pesanan ini dengan alasan tersebut?')"
                                  class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200 space-y-2.5">
                                @csrf
                                <label for="alasan_tolak" class="block text-xs font-extrabold text-rose-800">
                                    Alasan Penolakan (Wajib diisi jika ditolak):
                                </label>
                                <textarea name="alasan_tolak" id="alasan_tolak" rows="3" required
                                          placeholder="Contoh: Bukti transfer buram / nominal transfer tidak sesuai total tagihan..."
                                          class="w-full rounded-xl border border-rose-200 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-rimba-coral"></textarea>
                                <button type="submit"
                                        class="w-full h-11 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold transition cursor-pointer">
                                    ✕ Tolak Pesanan
                                </button>
                            </form>
                        @elseif($statusLower === 'ditolak')
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 space-y-1.5">
                                <p class="text-xs font-extrabold text-rose-700">✕ Pesanan Ini Telah Ditolak</p>
                                <p class="text-xs text-slate-700 bg-white p-3 rounded-xl border border-rose-100">
                                    <span class="font-bold text-rose-800">Alasan Operator:</span> {{ $payment->alasan_tolak ?? 'Tidak ada keterangan.' }}
                                </p>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-rimba-soft border border-rimba-primary/30">
                                <p class="text-xs font-extrabold text-rimba-primary">✓ Pesanan Sudah Diverifikasi Lunas</p>
                            </div>
                        @endif
                    </div>
                </section>

            </div>

        </div>
    </main>

    <!-- Modal Zoom Gambar -->
    <div id="modalZoom" onclick="this.classList.add('hidden')" class="fixed inset-0 z-50 hidden bg-slate-900/80 backdrop-blur-xs flex items-center justify-center p-4 cursor-zoom-out">
        <img id="imgZoom" src="" alt="Preview Besar" class="max-w-full max-h-[90vh] rounded-2xl shadow-2xl">
    </div>

    <script>
        function bukaZoomGambar(src) {
            document.getElementById('imgZoom').src = src;
            document.getElementById('modalZoom').classList.remove('hidden');
        }
    </script>
</body>
</html>