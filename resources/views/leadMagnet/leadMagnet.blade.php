<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Gratis Persiapan Camping untuk Pemula | Sewa Alat Outdoor</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold text-xl shadow-md shadow-emerald-600/20">
                    <i class="fa-solid fa-mountain-sun"></i>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">Camp<span class="text-emerald-600">Pro</span></span>
            </div>
            <nav class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-600">
                <a href="#fitur" class="hover:text-emerald-600 transition">Manfaat Panduan</a>
                <a href="#tentang" class="hover:text-emerald-600 transition">Tentang Kami</a>
            </nav>
            <div>
                <button onclick="downloadPDF()" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-semibold text-sm shadow-lg shadow-emerald-600/20 hover:bg-emerald-700 transition transform hover:-translate-y-0.5">
                    <i class="fa-solid fa-download mr-2"></i> Download Panduan
                </button>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative overflow-hidden pt-16 pb-24 lg:pt-24 lg:pb-32 bg-gradient-to-b from-emerald-50/50 via-white to-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 text-center lg:text-left">
                    <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold uppercase tracking-wider mb-6">
                        <i class="fa-solid fa-gift"></i>
                        <span>100% Gratis Tanpa Login / Tanpa Syarat</span>
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-tight mb-6">
                        Baru Pertama Kali Camping? <span class="text-emerald-600 block mt-1">Jangan Salah Pilih Perlengkapan!</span>
                    </h1>
                    <p class="text-lg sm:text-xl text-slate-600 mb-8 max-w-2xl mx-auto lg:mx-0">
                        Dapatkan panduan digital gratis untuk pemula. Pelajari persiapan sebelum camping, checklist perlengkapan, serta cara memilih alat outdoor sesuai kebutuhan dan anggaran.
                    </p>
                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                        <button onclick="downloadPDF()" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 rounded-xl bg-emerald-600 text-white font-bold text-base shadow-xl shadow-emerald-600/30 hover:bg-emerald-700 transition transform hover:-translate-y-0.5">
                            <i class="fa-solid fa-cloud-arrow-down mr-3 text-lg"></i> Download Panduan
                        </button>
                    </div>
                    <!-- Quick stats -->
                    <div class="mt-12 grid grid-cols-3 gap-6 border-t border-slate-200/60 pt-8">
                        <div>
                            <div class="text-2xl font-black text-slate-900">10.000+</div>
                            <div class="text-xs text-slate-500 font-medium">Pengunduh Aktif</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-slate-900">100%</div>
                            <div class="text-xs text-slate-500 font-medium">Gratis & Instan</div>
                        </div>
                        <div>
                            <div class="text-2xl font-black text-slate-900">PDF</div>
                            <div class="text-xs text-slate-500 font-medium">Full Panduan</div>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-5 relative">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="absolute -inset-2 bg-gradient-to-r from-emerald-600 to-teal-500 rounded-3xl blur-xl opacity-20 animate-pulse"></div>
                        <div class="relative bg-white rounded-3xl p-6 shadow-2xl border border-slate-100">
                            <div class="bg-emerald-50 rounded-2xl p-6 mb-6 text-center">
                                <div class="w-16 h-16 bg-emerald-600 text-white rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-lg shadow-emerald-600/30 mb-4">
                                    <i class="fa-solid fa-book-open"></i>
                                </div>
                                <h3 class="font-extrabold text-slate-900 text-lg">Panduan Gratis Persiapan Camping</h3>
                                <p class="text-xs text-slate-500 mt-1">Format PDF • Langsung Unduh</p>
                            </div>
                            <ul class="space-y-3 text-sm text-slate-600 mb-6">
                                <li class="flex items-center"><i class="fa-solid fa-check text-emerald-600 mr-3"></i> Deskripsi & Target Konsumen</li>
                                <li class="flex items-center"><i class="fa-solid fa-check text-emerald-600 mr-3"></i> Manfaat Produk Lengkap</li>
                                <li class="flex items-center"><i class="fa-solid fa-check text-emerald-600 mr-3"></i> Strategi Pemasaran Outdoo</li>
                                <li class="flex items-center"><i class="fa-solid fa-check text-emerald-600 mr-3"></i> Call to Action (CTA) Eksklusif</li>
                            </ul>
                            <button onclick="downloadPDF()" class="w-full py-3 rounded-xl bg-slate-900 text-white font-bold text-sm hover:bg-slate-800 transition shadow-md">
                                Unduh Sekarang 
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Manfaat Produk -->
    <section id="fitur" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight sm:text-4xl mb-4">
                    Apa yang Akan Anda Temukan di Dalam Panduan Ini?
                </h2>
                <p class="text-base text-slate-600">
                    Dirancang khusus untuk membantu pemula, pelajar, mahasiswa, dan keluarga agar liburan di alam terbuka berjalan lancar dan aman.
                </p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Perlengkapan Wajib</h3>
                    <p class="text-sm text-slate-600">Membantu pemula mengetahui perlengkapan camping yang diperlukan secara rinci.</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-calendar-days"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Persiapan Sebelum Berangkat</h3>
                    <p class="text-sm text-slate-600">Memberikan informasi penting mengenai persiapan sebelum melakukan camping.</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Estimasi Anggaran</h3>
                    <p class="text-sm text-slate-600">Membantu calon penyewa memperkirakan kebutuhan dan anggaran secara tepat.</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-circle-question"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Bebas Kebingungan</h3>
                    <p class="text-sm text-slate-600">Mengurangi kebingungan dalam memilih perlengkapan outdoor yang sesuai.</p>
                </div>
                <!-- Card 5 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Layanan Marketplace</h3>
                    <p class="text-sm text-slate-600">Mengenalkan layanan marketplace penyewaan alat outdoor dari berbagai owner.</p>
                </div>
                <!-- Card 6 -->
                <div class="bg-slate-50 p-8 rounded-2xl border border-slate-100 hover:shadow-lg transition">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center text-xl font-bold mb-6">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-2">Target Konsumen Luas</h3>
                    <p class="text-sm text-slate-600">Cocok untuk pemula, pelajar, mahasiswa, kelompok teman, maupun keluarga.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="tentang" class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold text-xl">
                    <i class="fa-solid fa-mountain-sun"></i>
                </div>
                <span class="text-xl font-extrabold tracking-tight text-white">Camp<span class="text-emerald-500">Pro</span> Marketplace</span>
            </div>
            <p class="text-sm">© 2026 CampPro. Seluruh hak cipta dilindungi. Panduan Gratis Camping Pemula.</p>
        </div>
    </footer>

    <!-- Script Instant Download PDF Sesuai Dokumen -->
    <script>
        function downloadPDF() {
            const pdfContent = 
`%PDF-1.4
1 0 obj
<< /Title (Panduan Gratis Persiapan Camping untuk Pemula) /Author (CampPro) >>
endobj
2 0 obj
<< /Type /Catalog /Pages 3 0 R >>
endobj
3 0 obj
<< /Type /Pages /Kids [4 0 R] /Count 1 >>
endobj
4 0 obj
<< /Type /Page /Parent 3 0 R /MediaBox [0 0 612 792] /Contents 5 0 R >>
endobj
5 0 obj
<< /Length 1150 >>
stream
BT
/F1 11 Tf
40 740 Td
(PANDUAN GRATIS PERSIAPAN CAMPING UNTUK PEMULA \(PELANGGAN\)) Tj
0 -20 Td
/F1 9 Tf
(---------------------------------------------------------------------------------------------------------------------------------) Tj
0 -18 Td
(1. DESKRIPSI PRODUK:) Tj
0 -12 Td
(Panduan digital gratis yang ditujukan kepada masyarakat, khususnya pemula yang ingin melakukan) Tj
0 -12 Td
(kegiatan camping atau berpetualang di alam terbuka. Membantu memahami perlengkapan,) Tj
0 -12 Td
(persiapan sebelum camping, serta cara memilih alat outdoor yang sesuai kebutuhan & anggaran.) Tj
0 -18 Td
(2. TARGET KONSUMEN:) Tj
0 -12 Td
(- Pemula yang ingin mencoba kegiatan camping. | - Pelajar & mahasiswa.) Tj
0 -12 Td
(- Kelompok teman & keluarga yang ingin menikmati liburan di alam terbuka.) Tj
0 -12 Td
(- Orang yang belum memiliki perlengkapan camping sendiri.) Tj
0 -18 Td
(3. MANFAAT PRODUK:) Tj
0 -12 Td
(1. Membantu pemula mengetahui perlengkapan camping yang diperlukan.) Tj
0 -12 Td
(2. Memberikan informasi mengenai persiapan sebelum melakukan camping.) Tj
0 -12 Td
(3. Membantu calon penyewa memperkirakan kebutuhan dan anggaran.) Tj
0 -12 Td
(4. Mengurangi kebingungan dalam memilih perlengkapan outdoor.) Tj
0 -12 Td
(5. Mengenalkan layanan marketplace penyewaan alat outdoor.) Tj
0 -18 Td
(4. CALL TO ACTION \(CTA\):) Tj
0 -12 Td
(Baru pertama kali ingin camping? Jangan sampai salah mempersiapkan perlengkapan!) Tj
0 -12 Td
(Dapatkan panduan camping gratis dan temukan berbagai perlengkapan outdoor) Tj
0 -12 Td
(yang bisa kamu sewa melalui marketplace kami.) Tj
ET
endstream
trailer
<< /Root 2 0 R >>
%%EOF`;

            const blob = new Blob([pdfContent], { type: 'application/pdf' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'Panduan-Gratis-Persiapan-Camping-Untuk-Pemula.pdf';
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        }
    </script>
</body>
</html>