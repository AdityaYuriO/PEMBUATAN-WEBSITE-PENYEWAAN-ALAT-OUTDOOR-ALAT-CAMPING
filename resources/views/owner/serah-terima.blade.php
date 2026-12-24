@extends('layouts.owner')

@section('title', 'Ambil & Kembali')
@section('header-title', 'Serah Terima Alat (Ambil & Kembali)')

@section('content')
    @if (session('sukses'))
        <div class="px-4 py-3.5 rounded-2xl bg-rimba-soft border border-emerald-200 text-xs sm:text-sm font-bold text-rimba-primary">
            ✓ {{ session('sukses') }}
        </div>
    @endif
    @if (session('error'))
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs sm:text-sm font-bold text-red-700">
            ⚠ {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="px-4 py-3.5 rounded-2xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- PANEL PENCARIAN & SCANNER QR -->
    <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-slate-900">Cari Kode Booking atau Scan QR Penyewa</h2>
                <p class="text-xs text-slate-500 mt-0.5">Masukkan kode booking / kode QR dari HP customer, atau aktifkan kamera untuk scan otomatis.</p>
            </div>
            <button type="button" id="btnToggleScanner" onclick="toggleQrScanner()"
                    class="px-4 py-2.5 rounded-xl bg-rimba-soft hover:bg-emerald-100 text-rimba-primary text-xs font-extrabold transition cursor-pointer shrink-0">
                📷 Buka Kamera Scan QR
            </button>
        </div>

        <form action="{{ route('owner.serah-terima') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" name="kode" id="inputKodeQr" value="{{ $kodeInput }}"
                   placeholder="Contoh: RMB-20261223-XXXXX atau QR-RMB-..."
                   class="flex-1 h-11 px-4 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-800 focus:outline-none focus:border-rimba-primary">
            <button type="submit"
                    class="h-11 px-6 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold transition cursor-pointer shrink-0">
                Cek Transaksi
            </button>
        </form>

        <div id="qrScannerWrapper" class="hidden pt-2">
            <div id="qrReader" class="max-w-sm mx-auto rounded-2xl overflow-hidden border border-slate-200"></div>
        </div>

        @if ($notFoundMsg)
            <div class="px-4 py-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs font-bold text-amber-800">
                {{ $notFoundMsg }}
            </div>
        @endif
    </section>

    <!-- HASIL PENCARIAN / PANEL EKSEKUSI AMBIL ATAU KEMBALI -->
    @if ($selected)
        <section class="bg-white rounded-3xl border-2 border-rimba-primary/30 p-5 sm:p-6 space-y-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200 pb-4">
                <div>
                    <p class="text-[11px] font-bold uppercase text-slate-400">Transaksi Ditemukan</p>
                    <h3 class="text-lg sm:text-xl font-extrabold text-slate-900">{{ $selected->kode_booking }} — {{ $selected->nama_lengkap }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $selected->identitas }} ({{ $selected->nomor_identitas }}) • {{ $selected->no_tel }}
                    </p>
                </div>
                <span class="px-3.5 py-1.5 rounded-full border text-xs font-extrabold {{ $selectedMeta['badge'] }}">
                    {{ $selectedMeta['label'] }}
                </span>
            </div>

            <!-- Checklist Alat -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-6 space-y-3">
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Checklist Kelengkapan Alat</h4>
                    <div class="space-y-2">
                        @foreach ($selectedItems as $it)
                            <label class="flex items-center justify-between gap-3 p-3 rounded-2xl bg-slate-50 border border-slate-200/70 text-xs cursor-pointer">
                                <span class="flex items-center gap-2.5 font-bold text-slate-800">
                                    <input type="checkbox" class="w-4 h-4 accent-rimba-primary rounded">
                                    <span>{{ $it->nama_produk }}</span>
                                </span>
                                <span class="px-2.5 py-0.5 rounded-2xl bg-rimba-soft text-rimba-primary font-extrabold">{{ $it->jumlah }} unit</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="p-3.5 rounded-2xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900">
                        <p class="font-extrabold">Jadwal Sewa &amp; Syarat Jaminan</p>
                        <p class="mt-1">
                            Ambil: <strong>{{ \Carbon\Carbon::parse($selected->mulai)->locale('id')->translatedFormat('d M Y, H:i') }}</strong><br>
                            Kembali: <strong>{{ \Carbon\Carbon::parse($selected->berakhir)->locale('id')->translatedFormat('d M Y, H:i') }}</strong><br>
                            Jaminan toko: <strong>{{ $rental->syarat_jaminan ?: 'KTP / SIM Asli' }}</strong>
                        </p>
                    </div>
                </div>

                <!-- FORM AKSI SESUAI STATUS -->
                <div class="lg:col-span-6">
                    @if ($selected->status === 'siap_diambil')
                        <form action="{{ route('owner.serah-terima.ambil', $selected->id) }}" method="POST" enctype="multipart/form-data"
                              class="p-5 rounded-2xl bg-rimba-soft/60 border border-emerald-200 space-y-4">
                            @csrf
                            <h4 class="text-sm font-extrabold text-rimba-primary">Form Pengambilan Alat (Check-out)</h4>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Bukti Serah Terima &amp; Kondisi Alat *</label>
                                <input type="file" name="poto_pengambilan" accept="image/*" required
                                       class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rimba-primary file:text-white bg-white rounded-xl border border-slate-200 p-1.5">
                            </div>

                            <label class="flex items-start gap-2.5 text-xs text-slate-700 cursor-pointer">
                                <input type="checkbox" name="cek_jaminan" value="1" required class="mt-0.5 w-4 h-4 accent-rimba-primary rounded">
                                <span>Jaminan fisik asli penyewa sudah diterima dan semua unit alat sudah dicek lengkap bersama penyewa.</span>
                            </label>

                            <button type="submit"
                                    class="w-full h-11 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                ✓ Serahkan Alat (Mulai Sewa)
                            </button>
                        </form>

                    @elseif (in_array($selected->status, ['sedang_disewa', 'terlambat'], true))
                        <form action="{{ route('owner.serah-terima.kembali', $selected->id) }}" method="POST" enctype="multipart/form-data"
                              class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                            @csrf
                            <h4 class="text-sm font-extrabold text-slate-900">Form Pengembalian Alat (Check-in)</h4>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Foto Bukti Kondisi Alat Saat Kembali *</label>
                                <input type="file" name="poto_pengembalian" accept="image/*" required
                                       class="w-full text-xs file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-rimba-primary file:text-white bg-white rounded-xl border border-slate-200 p-1.5">
                            </div>

                            <!-- Opsi Catat Denda -->
                            <div class="pt-2 border-t border-slate-200 space-y-3">
                                <label class="flex items-center gap-2.5 text-xs font-extrabold text-red-700 cursor-pointer">
                                    <input type="checkbox" name="ada_denda" value="1" id="toggleAdaDenda"
                                           {{ $selected->status === 'terlambat' ? 'checked' : '' }}
                                           onchange="document.getElementById('boxDenda').classList.toggle('hidden', !this.checked)"
                                           class="w-4 h-4 accent-red-600 rounded">
                                    <span>Catat Denda (Keterlambatan / Kerusakan / Hilang)</span>
                                </label>

                                <div id="boxDenda" class="{{ $selected->status === 'terlambat' ? '' : 'hidden' }} space-y-3 p-3.5 rounded-2xl bg-red-50/70 border border-red-200">
                                    <div class="grid grid-cols-2 gap-2.5">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Tipe Denda</label>
                                            <select name="denda_tipe" class="w-full h-9 px-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold">
                                                <option value="terlambat" {{ $selected->status === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                                                <option value="rusak_ringan">Rusak Ringan</option>
                                                <option value="rusak_berat">Rusak Berat</option>
                                                <option value="hilang">Hilang</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                                            <input type="number" name="denda_harga" min="1000" step="1000" placeholder="50000"
                                                   class="w-full h-9 px-3 rounded-xl bg-white border border-slate-200 text-xs font-bold">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Keterangan Denda</label>
                                        <input type="text" name="denda_deskripsi" placeholder="Misal: Terlambat 5 jam / frame tenda patah"
                                               class="w-full h-9 px-3 rounded-xl bg-white border border-slate-200 text-xs">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Foto Bukti Kerusakan (Opsional)</label>
                                        <input type="file" name="denda_foto" accept="image/*" class="w-full text-[11px] bg-white rounded-xl border border-slate-200 p-1">
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full h-11 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                                ✓ Selesaikan Sewa &amp; Cairkan ke Saldo (Rp {{ number_format((float) $selected->owner_pemasukan, 0, ',', '.') }})
                            </button>
                        </form>

                    @else
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-2">
                            <p class="font-extrabold text-slate-900">Tidak ada aksi serah terima pada status ini.</p>
                            <p class="text-slate-500">
                                @if ($selected->status === 'menunggu_konfirmasi')
                                    Konfirmasi pesanan ini terlebih dahulu di halaman Transaksi sebelum menyerahkan alat.
                                @elseif ($selected->status === 'selesai')
                                    Transaksi ini sudah selesai pada {{ $selected->waktu_pengembalian ? \Carbon\Carbon::parse($selected->waktu_pengembalian)->locale('id')->translatedFormat('d M Y, H:i') : '-' }}.
                                @else
                                    Status saat ini: {{ $selectedMeta['label'] }}.
                                @endif
                            </p>
                            <a href="{{ route('owner.transaksi.detail', $selected->id) }}" class="inline-block font-extrabold text-rimba-primary hover:underline pt-1">
                                Lihat Detail Transaksi →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    <!-- DUA KOLOM ANTRIAN: SIAP DIAMBIL & SEDANG DISEWA -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Antrian Pengambilan -->
        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900">Antrian Siap Diambil ({{ $siapDiambil->count() }})</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-extrabold">Check-out</span>
            </div>

            @if ($siapDiambil->isEmpty())
                <p class="text-xs text-slate-400 py-6 text-center">Belum ada pesanan yang menunggu diambil.</p>
            @else
                <div class="space-y-3">
                    @foreach ($siapDiambil as $row)
                        @php $u = $unitCounts->get($row->id); @endphp
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-3">
                            <div class="min-w-0 text-xs">
                                <p class="font-extrabold text-slate-900 truncate">{{ $row->kode_booking }} • {{ $row->nama_lengkap }}</p>
                                <p class="text-slate-500 mt-0.5">
                                    Ambil: {{ \Carbon\Carbon::parse($row->mulai)->locale('id')->translatedFormat('d M Y, H:i') }} • {{ $u->total_unit ?? 0 }} unit
                                </p>
                            </div>
                            <a href="{{ route('owner.serah-terima', ['kode' => $row->kode_booking]) }}"
                               class="px-3.5 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-[11px] font-extrabold shrink-0">
                                Proses Ambil
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Antrian Pengembalian -->
        <section class="bg-white rounded-3xl border border-slate-200/80 p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold text-slate-900">Sedang Disewa / Menunggu Kembali ({{ $sedangDisewa->count() }})</h3>
                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-extrabold">Check-in</span>
            </div>

            @if ($sedangDisewa->isEmpty())
                <p class="text-xs text-slate-400 py-6 text-center">Tidak ada alat yang sedang disewa saat ini.</p>
            @else
                <div class="space-y-3">
                    @foreach ($sedangDisewa as $row)
                        @php $u = $unitCounts->get($row->id); @endphp
                        <div class="p-4 rounded-2xl {{ $row->status === 'terlambat' ? 'bg-red-50/70 border-red-200' : 'bg-slate-50 border-slate-200/70' }} border flex items-center justify-between gap-3">
                            <div class="min-w-0 text-xs">
                                <div class="flex items-center gap-2">
                                    <p class="font-extrabold text-slate-900 truncate">{{ $row->kode_booking }} • {{ $row->nama_lengkap }}</p>
                                    @if ($row->status === 'terlambat')
                                        <span class="px-2 py-0.5 rounded-full bg-red-600 text-white text-[10px] font-extrabold">TELAT</span>
                                    @endif
                                </div>
                                <p class="text-slate-500 mt-0.5">
                                    Batas kembali: {{ \Carbon\Carbon::parse($row->berakhir)->locale('id')->translatedFormat('d M Y, H:i') }} • {{ $u->total_unit ?? 0 }} unit
                                </p>
                            </div>
                            <a href="{{ route('owner.serah-terima', ['kode' => $row->kode_booking]) }}"
                               class="px-3.5 py-2 rounded-xl bg-rimba-coral hover:bg-rimba-coralHover text-white text-[11px] font-extrabold shrink-0">
                                Proses Kembali
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        let qrScanner = null;
        let scannerActive = false;

        function toggleQrScanner() {
            const wrap = document.getElementById('qrScannerWrapper');
            const btn  = document.getElementById('btnToggleScanner');

            if (scannerActive) {
                stopQrScanner();
                return;
            }

            wrap.classList.remove('hidden');
            btn.textContent = '✕ Tutup Kamera';
            scannerActive = true;

            qrScanner = new Html5Qrcode('qrReader');
            qrScanner.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: { width: 220, height: 220 } },
                (decodedText) => {
                    stopQrScanner();
                    window.location.href = @json(route('owner.serah-terima')) + '?kode=' + encodeURIComponent(decodedText.trim());
                },
                () => {}
            ).catch(() => {
                alert('Kamera tidak tersedia atau izin kamera ditolak. Silakan ketik kode booking secara manual.');
                stopQrScanner();
            });
        }

        function stopQrScanner() {
            const wrap = document.getElementById('qrScannerWrapper');
            const btn  = document.getElementById('btnToggleScanner');
            if (qrScanner) {
                qrScanner.stop().then(() => qrScanner.clear()).catch(() => {});
                qrScanner = null;
            }
            wrap.classList.add('hidden');
            btn.textContent = '📷 Buka Kamera Scan QR';
            scannerActive = false;
        }
    </script>
@endpush
