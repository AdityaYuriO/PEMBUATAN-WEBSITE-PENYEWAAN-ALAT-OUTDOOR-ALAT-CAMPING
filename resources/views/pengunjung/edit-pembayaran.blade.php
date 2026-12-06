<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbaiki Data & Bukti Pembayaran — RimbaRent</title>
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
<body class="bg-rimba-cream text-slate-800 antialiased min-h-screen py-8 px-4">

    <div class="max-w-3xl mx-auto space-y-6">

        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs font-extrabold text-rimba-primary uppercase tracking-wider">RimbaRent Outdoor</p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Edit Data &amp; Unggah Ulang Bukti</h1>
            </div>
            <a href="{{ route('halaman.konfirmasi', ['id' => $payment->id]) }}"
               class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-xs font-extrabold text-slate-700 shadow-2xs">
                ← Kembali
            </a>
        </div>

        <!-- Catatan Penolakan Operator jika statusnya Ditolak -->
        @if(strtolower($payment->status) === 'ditolak' && $payment->alasan_tolak)
            <div class="p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 space-y-1.5">
                <p class="text-xs font-extrabold text-rose-700 uppercase">✕ Catatan Perbaikan dari Operator:</p>
                <p class="text-xs sm:text-sm font-bold text-slate-800 bg-white p-3.5 rounded-xl border border-rose-200/80">
                    "{{ $payment->alasan_tolak }}"
                </p>
                <p class="text-[11px] text-rose-600">Silakan perbaiki data atau unggah foto bukti transfer yang benar di bawah ini.</p>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Edit -->
        <form id="formEditPembayaran" action="{{ route('pengunjung.pembayaran.update', $payment->id) }}" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-2xs space-y-6">
            @csrf
            @method('PUT')

            <!-- 1. Data Penyewa -->
            <div class="space-y-4">
                <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">1. Data Identitas Penyewa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama_penyewa" required
                               value="{{ old('nama_penyewa', $payment->nama_penyewa ?? $payment->customer_name) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Nomor WhatsApp</label>
                        <input type="text" name="no_wa" required
                               value="{{ old('no_wa', $payment->no_wa) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">NIK e-KTP</label>
                        <input type="text" name="nik_ktp"
                               value="{{ old('nik_ktp', $payment->nik_ktp) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                </div>
            </div>

            <!-- 2. Jadwal Sewa -->
            <div class="space-y-4">
                <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">2. Jadwal &amp; Tujuan Sewa</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Tanggal Mulai Sewa</label>
                        <input type="text" name="tanggal_mulai" required
                               value="{{ old('tanggal_mulai', $payment->tanggal_mulai) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Estimasi Jam Ambil</label>
                        <input type="text" name="jam_ambil" required
                               value="{{ old('jam_ambil', $payment->jam_ambil) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Tanggal Pengembalian</label>
                        <input type="text" name="tanggal_kembali" required
                               value="{{ old('tanggal_kembali', $payment->tanggal_kembali) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Tujuan Pendakian / Camp</label>
                        <input type="text" name="tujuan_pendakian" required
                               value="{{ old('tujuan_pendakian', $payment->tujuan_pendakian) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                </div>
            </div>

            <!-- 3. Detail & Foto Bukti Transfer -->
            <div class="space-y-4">
                <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2.5">3. Detail &amp; Foto Bukti Transfer QRIS</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">Aplikasi / Bank Pengirim</label>
                        <input type="text" name="bank_pengirim" required
                               value="{{ old('bank_pengirim', $payment->bank_pengirim) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1.5">No. Referensi / RRN</label>
                        <input type="text" name="no_referensi" required
                               value="{{ old('no_referensi', $payment->no_referensi) }}"
                               class="w-full h-11 rounded-xl border border-slate-200 px-3.5 font-semibold text-slate-800 focus:outline-none focus:border-rimba-primary">
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3 text-xs">
                    <p class="font-extrabold text-slate-800">Ganti Screenshot Bukti Transfer (Opsional jika foto sudah benar):</p>
                    @php $buktiLama = $payment->bukti_pembayaran ?? $payment->payment_proof; @endphp
                    @if($buktiLama)
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('storage/' . $buktiLama) }}" alt="Bukti Lama" class="w-16 h-16 rounded-xl object-cover border border-slate-200">
                            <span class="text-[11px] text-slate-500">Foto bukti transfer yang tersimpan saat ini. Pilih file baru di bawah jika ingin menggantinya.</span>
                        </div>
                    @endif
                    <input type="file" id="inputBuktiEdit" name="bukti_pembayaran" accept="image/*"
                           class="block w-full text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-extrabold file:bg-rimba-soft file:text-rimba-primary hover:file:bg-emerald-100 cursor-pointer">
                    <div id="statusOcrEdit" class="hidden text-xs font-bold p-3 rounded-xl border"></div>
                </div>
            </div>

            <div class="pt-2 flex flex-col sm:flex-row gap-3">
                <button type="submit" id="btnSubmitEdit"
                        class="flex-1 h-12 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                    ✓ Simpan Perubahan &amp; Kirim Ulang ke Operator
                </button>
            </div>
        </form>

    </div>

    <!-- Library OCR untuk Validasi Screenshot Bukti Transfer -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script>
        const inputBuktiEdit = document.getElementById('inputBuktiEdit');
        const statusOcrEdit = document.getElementById('statusOcrEdit');
        const btnSubmitEdit = document.getElementById('btnSubmitEdit');
        const formEdit = document.getElementById('formEditPembayaran');
        let fotoEditValid = true;

        inputBuktiEdit.addEventListener('change', async function (e) {
            const file = e.target.files[0];
            if (!file) {
                fotoEditValid = true;
                btnSubmitEdit.disabled = false;
                statusOcrEdit.classList.add('hidden');
                return;
            }

            if (!file.type.startsWith('image/')) {
                tampilkanErrorEdit('✕ File harus berupa gambar (JPG/PNG), bukan dokumen atau file lain.');
                inputBuktiEdit.value = '';
                return;
            }

            fotoEditValid = false;
            btnSubmitEdit.disabled = true;
            statusOcrEdit.className = 'text-xs font-bold p-3 rounded-xl border bg-amber-50 border-amber-200 text-amber-800';
            statusOcrEdit.textContent = '⏳ Sedang memindai keaslian bukti transfer... Mohon tunggu sebentar.';
            statusOcrEdit.classList.remove('hidden');

            try {
                const result = await Tesseract.recognize(file, 'ind+eng');
                const teks = result.data.text.toLowerCase();

                const kataKunci = [
                    'berhasil', 'sukses', 'success', 'qris', 'transfer', 'pembayaran',
                    'transaksi', 'rp', 'idr', 'total', 'nominal', 'merchant', 'penerima',
                    'referensi', 'rrn', 'bca', 'bri', 'bni', 'mandiri', 'bsi', 'seabank',
                    'dana', 'ovo', 'gopay', 'shopeepay', 'linkaja', 'rimba'
                ];

                const cocok = kataKunci.filter(k => teks.includes(k));

                if (cocok.length >= 2) {
                    fotoEditValid = true;
                    btnSubmitEdit.disabled = false;
                    statusOcrEdit.className = 'text-xs font-bold p-3 rounded-xl border bg-emerald-50 border-emerald-200 text-emerald-800';
                    statusOcrEdit.textContent = '✓ Bukti pembayaran terdeteksi valid! Silakan simpan perubahan.';
                } else {
                    tampilkanErrorEdit('✕ Foto ditolak! Gambar tidak terdeteksi sebagai struk/screenshot bukti pembayaran QRIS atau transfer.');
                    inputBuktiEdit.value = '';
                }
            } catch (err) {
                tampilkanErrorEdit('✕ File gambar rusak atau tidak terbaca. Gunakan screenshot bukti pembayaran yang asli.');
                inputBuktiEdit.value = '';
            }
        });

        formEdit.addEventListener('submit', function (e) {
            if (inputBuktiEdit.files.length > 0 && !fotoEditValid) {
                e.preventDefault();
                alert('Harap unggah screenshot bukti pembayaran yang valid terlebih dahulu!');
            }
        });

        function tampilkanErrorEdit(pesan) {
            fotoEditValid = false;
            btnSubmitEdit.disabled = true;
            statusOcrEdit.className = 'text-xs font-bold p-3 rounded-xl border bg-rose-50 border-rose-200 text-rose-700';
            statusOcrEdit.textContent = pesan;
            statusOcrEdit.classList.remove('hidden');
        }
    </script>
</body>
</html>