<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Data Mitra — {{ $rental->kode_rental }}</title>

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
                        }
                    }
                }
            }
        }
    </script>

    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 14mm;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .paper-sheet {
            width: 210mm;
            min-height: 297mm;
            padding: 13mm 15mm;
        }

        .avoid-break {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        @media print {
            html, body {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .paper-wrapper {
                padding: 0 !important;
                margin: 0 !important;
            }

            .paper-sheet {
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                margin: 0 !important;
                border: none !important;
                box-shadow: none !important;
                border-radius: 0 !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200/80 text-slate-800 antialiased">

@php
    $owner = $rental->owner;
    $sekarang = \Carbon\Carbon::now()->locale('id');

    $bulanRomawi = [
        1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
        5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
        9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
    ];
    $nomorSurat = sprintf('%04d/RBR-MTR/%s/%s', $rental->id, $bulanRomawi[$sekarang->month], $sekarang->year);

    $tglBergabung = $rental->tanggal_bergabung
        ? \Carbon\Carbon::parse($rental->tanggal_bergabung)->locale('id')->translatedFormat('d F Y')
        : '-';

    $tglLahir = $owner?->tanggal_lahir
        ? \Carbon\Carbon::parse($owner->tanggal_lahir)->locale('id')
        : null;

    $updatedAt = $rental->updated_at
        ? \Carbon\Carbon::parse($rental->updated_at)->locale('id')->translatedFormat('d F Y, H:i')
        : '-';

    $statusKey = strtolower(trim($rental->status ?? ''));
    [$statusLabel, $statusStyle] = match ($statusKey) {
        'aktif'     => ['Aktif',     'bg-emerald-50 text-emerald-700 border-emerald-200'],
        'pending'   => ['Pending',   'bg-amber-50 text-amber-700 border-amber-200'],
        'non-aktif' => ['Non-Aktif', 'bg-slate-100 text-slate-700 border-slate-300'],
        'banned'    => ['Banned',    'bg-rose-50 text-rose-700 border-rose-200'],
        default     => [ucfirst($rental->status ?? '-'), 'bg-slate-100 text-slate-600 border-slate-200'],
    };

    $jenisKelamin = match ($owner?->jenis_kelamin) {
        'L' => 'Laki-Laki',
        'P' => 'Perempuan',
        default => '-',
    };

    $wilayahToko = implode(', ', array_filter([
        $rental->village ? 'Kel./Desa ' . $rental->village : null,
        $rental->district ? 'Kec. ' . $rental->district : null,
        $rental->regency,
        $rental->province,
    ]));

    $wilayahOwner = implode(', ', array_filter([
        $owner?->village ? 'Kel./Desa ' . $owner->village : null,
        $owner?->district ? 'Kec. ' . $owner->district : null,
        $owner?->regency,
        $owner?->province,
        $owner?->kode_pos,
    ]));

    $inisialUsaha = collect(explode(' ', trim($rental->nama_usaha ?? 'RR')))
        ->filter()
        ->take(2)
        ->map(fn ($w) => strtoupper(substr($w, 0, 1)))
        ->implode('');

    // Aman meski kolom catatan_status belum dibuat di database
    $catatanStatus = data_get($rental, 'catatan_status');
@endphp

    <!-- ================= TOOLBAR AKSI (TIDAK IKUT TERCETAK) ================= -->
    <div class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200 shadow-sm print:hidden">
        <div class="max-w-[210mm] mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('detail.data.rental', $rental->id) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-bold text-slate-700 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Detail
            </a>

            <div class="flex items-center gap-2.5">
                <span class="hidden sm:inline text-[11px] font-semibold text-slate-400">Preview Surat A4 • {{ $rental->kode_rental }}</span>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-extrabold shadow-sm transition cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>

    <!-- ================= LEMBAR SURAT A4 ================= -->
    <div class="paper-wrapper py-8 px-4 flex justify-center">
        <article class="paper-sheet bg-white rounded-2xl shadow-xl border border-slate-200/80 flex flex-col justify-between text-[12px] leading-relaxed text-slate-800">

            <div class="space-y-4">

                <!-- 1. KOP SURAT RESMI -->
                <header class="pb-3.5 border-b-[3px] border-rimba-primary relative avoid-break">
                    <div class="flex items-start justify-between gap-4">
                        <!-- Logo & Nama Platform -->
                        <div class="flex items-center gap-3.5">
                            <div class="w-12 h-12 rounded-xl bg-rimba-primary text-rimba-cream flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18L14 6l-3.5 6L8 9 3 20z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[20px] font-extrabold tracking-[0.06em] text-rimba-dark leading-none">RIMBARENT</p>
                                <p class="text-[11px] font-semibold text-rimba-primary mt-1">Platform Penyewaan Alat Outdoor &amp; Camping</p>
                                <p class="text-[10px] text-slate-500 mt-0.5">Portal Super Admin • Bandung, Jawa Barat • admin@rimbarent.test</p>
                            </div>
                        </div>

                        <!-- Metadata Pojok Kanan Kop -->
                        <div class="text-right shrink-0 space-y-1">
                            <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-slate-400">Dokumen Internal</p>
                            <p class="text-[12px] font-extrabold font-mono text-slate-900">{{ $rental->kode_rental }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10px] font-bold {{ $statusStyle }}">
                                Status: {{ $statusLabel }}
                            </span>
                        </div>
                    </div>
                    <!-- Garis Ganda Tipis di Bawah Kop -->
                    <div class="absolute inset-x-0 -bottom-[5px] border-b border-rimba-primary/40"></div>
                </header>

                <!-- 2. JUDUL & NOMOR SURAT -->
                <section class="text-center pt-2 space-y-1 avoid-break">
                    <h1 class="text-[14px] font-extrabold uppercase tracking-[0.08em] text-slate-900 underline underline-offset-4 decoration-rimba-primary/70">
                        Surat Keterangan Data Mitra Rental
                    </h1>
                    <p class="text-[11px] font-semibold text-slate-500">Nomor: {{ $nomorSurat }}</p>
                </section>

                <!-- 3. PARAGRAF PEMBUKA -->
                <p class="text-[11.5px] text-slate-700 leading-relaxed text-justify">
                    Dengan hormat, bersama surat ini Administrator Portal Super Admin <strong>RimbaRent</strong> menerangkan ringkasan data resmi mitra usaha penyewaan alat outdoor beserta identitas pemilik usaha (<em>owner</em>) yang tercatat pada basis data sistem per tanggal <strong>{{ $sekarang->translatedFormat('d F Y') }}</strong>, dengan rincian sebagai berikut:
                </p>

                <!-- 4. BAGIAN I: DATA USAHA & REKENING -->
                <section class="avoid-break space-y-2">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-1">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.08em] text-rimba-primary">
                            I. Data Mitra Usaha &amp; Rekening Pencairan
                        </h2>
                        <span class="text-[10px] font-medium text-slate-400">ID Rental: #{{ $rental->id }}</span>
                    </div>

                    <div class="flex items-start gap-4 rounded-2xl border border-slate-200 p-3.5 bg-slate-50/40">
                        <!-- Logo Usaha dengan Fallback Inisial -->
                        <div class="w-16 h-16 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0 flex items-center justify-center">
                            @if ($rental->logo)
                                <img src="{{ asset('storage/' . $rental->logo) }}"
                                     alt="Logo {{ $rental->nama_usaha }}"
                                     class="w-full h-full object-cover"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');">
                                <div class="hidden w-full h-full bg-rimba-soft text-rimba-primary font-extrabold text-sm items-center justify-center">
                                    {{ $inisialUsaha }}
                                </div>
                            @else
                                <div class="w-full h-full bg-rimba-soft text-rimba-primary font-extrabold text-sm flex items-center justify-center">
                                    {{ $inisialUsaha }}
                                </div>
                            @endif
                        </div>

                        <table class="w-full text-[11px] border-collapse">
                            <tbody class="divide-y divide-slate-200/70">
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold w-[32%]">Nama Usaha</td>
                                    <td class="py-1 font-extrabold text-slate-900 w-[68%]">: {{ $rental->nama_usaha }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold">Kode Rental / Bergabung</td>
                                    <td class="py-1 font-semibold text-slate-800">: <span class="font-mono font-bold">{{ $rental->kode_rental }}</span> &nbsp;•&nbsp; {{ $tglBergabung }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold">Email Operasional</td>
                                    <td class="py-1 font-semibold text-slate-800">: {{ $rental->email ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold align-top">Alamat Toko</td>
                                    <td class="py-1 text-slate-800">
                                        : {{ $rental->alamat ?: '-' }}
                                        @if ($wilayahToko)
                                            <span class="block pl-2 text-[10.5px] text-slate-600">{{ $wilayahToko }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold">Koordinat Peta</td>
                                    <td class="py-1 font-mono text-[10.5px] text-slate-700">: {{ $rental->lintang ?? '-' }}, {{ $rental->bujur ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold">Rekening Pencairan</td>
                                    <td class="py-1 font-semibold text-slate-800">
                                        : <strong>{{ $rental->nama_bank ?: '-' }}</strong> — <span class="font-mono">{{ $rental->nomor_rekening ?: '-' }}</span> (a.n. {{ $rental->pemilik_akun_bank ?: '-' }})
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1 pr-3 text-slate-500 font-semibold">Ringkasan Keuangan</td>
                                    <td class="py-1 text-slate-800">
                                        : Saldo Tersedia <strong>Rp {{ number_format((int) ($rental->saldo ?? 0), 0, ',', '.') }}</strong>
                                        &nbsp;|&nbsp;
                                        Tertunda <strong>Rp {{ number_format((int) ($rental->pembayaran_tertunda ?? 0), 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 5. BAGIAN II: DATA PEMILIK USAHA (OWNER) -->
                <section class="avoid-break space-y-2">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-1">
                        <h2 class="text-[11px] font-extrabold uppercase tracking-[0.08em] text-rimba-primary">
                            II. Data Pemilik Usaha (Owner)
                        </h2>
                        <span class="text-[10px] font-medium text-slate-400">
                            Owner ID: #{{ $owner?->id ?? '-' }} &nbsp;•&nbsp; User ID: #{{ $owner?->user_id ?? '-' }}
                        </span>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-3.5 bg-white">
                        <table class="w-full text-[11px] border-collapse">
                            <tbody class="divide-y divide-slate-200/70">
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold w-[30%]">Nama Lengkap</td>
                                    <td class="py-1.5 font-extrabold text-slate-900 w-[70%]">: {{ $owner?->nama_lengkap ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold">Jenis Kelamin</td>
                                    <td class="py-1.5 font-semibold text-slate-800">: {{ $jenisKelamin }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold">Tempat, Tanggal Lahir</td>
                                    <td class="py-1.5 font-semibold text-slate-800">
                                        : {{ $owner?->tempat_lahir ?? '-' }},
                                        @if ($tglLahir)
                                            {{ $tglLahir->translatedFormat('d F Y') }}
                                            <span class="text-slate-500 font-medium">({{ $tglLahir->age }} tahun)</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold">Jenis Identitas</td>
                                    <td class="py-1.5 font-bold text-slate-900">: {{ $owner?->jenis_identitas ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold">Nomor Telepon / WA</td>
                                    <td class="py-1.5 font-semibold text-slate-800">: {{ $owner?->no_tel ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold">Email Pribadi</td>
                                    <td class="py-1.5 font-semibold text-slate-800">: {{ $owner?->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-1.5 pr-3 text-slate-500 font-semibold align-top">Alamat Domisili</td>
                                    <td class="py-1.5 text-slate-800">
                                        : {{ $owner?->alamat ?? '-' }}
                                        @if ($wilayahOwner)
                                            <span class="block pl-2 text-[10.5px] text-slate-600">{{ $wilayahOwner }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- 6. CATATAN STATUS (MUNCUL OTOMATIS JIKA ADA) -->
                @if (in_array($statusKey, ['non-aktif', 'banned']) && $catatanStatus)
                    <section class="avoid-break rounded-2xl border p-3 text-[11px] {{ $statusKey === 'banned' ? 'bg-rose-50/70 border-rose-200 text-rose-900' : 'bg-slate-100/80 border-slate-300 text-slate-800' }}">
                        <p class="text-[10px] font-extrabold uppercase tracking-wider">
                            Catatan Status ({{ $statusLabel }})
                        </p>
                        <p class="mt-1 leading-relaxed whitespace-pre-line">{{ $catatanStatus }}</p>
                    </section>
                @endif

                <!-- 7. PARAGRAF PENUTUP -->
                <p class="text-[11.5px] text-slate-700 leading-relaxed text-justify pt-1">
                    Demikian surat keterangan data mitra rental ini diterbitkan dengan sebenar-benarnya sesuai catatan pada sistem <strong>RimbaRent</strong> untuk keperluan administrasi, arsip internal, maupun verifikasi mitra sebagaimana mestinya.
                </p>

            </div>

            <!-- 8. BLOK TANDA TANGAN & FOOTER -->
            <div class="pt-6 space-y-6 avoid-break">
                <div class="grid grid-cols-2 gap-8 text-[11.5px]">
                    <!-- Kolom Kiri: Pemilik Usaha -->
                    <div class="text-center">
                        <p class="text-slate-500">&nbsp;</p>
                        <p class="font-semibold text-slate-700">Pemilik Usaha (Owner),</p>
                        <div class="h-16"></div>
                        <p class="font-extrabold text-slate-900 underline underline-offset-4">{{ $owner?->nama_lengkap ?? '...........................' }}</p>
                        <p class="text-[10px] text-slate-500 mt-1">{{ $rental->nama_usaha }}</p>
                    </div>

                    <!-- Kolom Kanan: Super Admin -->
                    <div class="text-center">
                        <p class="text-slate-600">Bandung, {{ $sekarang->translatedFormat('d F Y') }}</p>
                        <p class="font-semibold text-slate-700">Super Admin RimbaRent,</p>
                        <div class="h-16"></div>
                        <p class="font-extrabold text-slate-900 underline underline-offset-4">{{ Auth::user()->name ?? 'Super Admin' }}</p>
                        <p class="text-[10px] text-slate-500 mt-1">Administrator Sistem</p>
                    </div>
                </div>

                <!-- Footer Dokumen -->
                <footer class="pt-2.5 border-t border-slate-200 flex items-center justify-between gap-4 text-[9.5px] text-slate-400">
                    <span>Dokumen dibuat otomatis oleh Portal Super Admin RimbaRent</span>
                    <span>Diperbarui: {{ $updatedAt }} • Dicetak: {{ $sekarang->translatedFormat('d/m/Y H:i') }} WIB</span>
                </footer>
            </div>

        </article>
    </div>

<script>
    const detailUrl = @json(route('detail.data.rental', $rental->id));
    let isRedirecting = false;

    function kembaliKeDetail() {
        if (isRedirecting) return;
        isRedirecting = true;
        // Pakai replace agar halaman cetak tidak tersimpan di history Back browser
        window.location.replace(detailUrl);
    }

    // Otomatis jalan setelah dialog cetak ditutup (baik klik Cetak/Simpan PDF maupun Batal)
    window.addEventListener('afterprint', () => {
        setTimeout(kembaliKeDetail, 150);
    });

    // Buka dialog cetak otomatis setelah halaman & font selesai dimuat
    window.addEventListener('load', () => {
        const openPrint = () => setTimeout(() => window.print(), 300);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(openPrint);
        } else {
            openPrint();
        }
    });
</script>

</body>
</html>
