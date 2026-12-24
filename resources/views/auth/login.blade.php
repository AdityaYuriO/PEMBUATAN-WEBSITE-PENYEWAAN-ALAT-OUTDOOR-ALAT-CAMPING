<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Masuk — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <!-- Fonts: Plus Jakarta Sans & Caveat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        script: ['"Caveat"', 'cursive'],
                    },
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
                        card: '0 18px 45px rgba(11, 35, 71, 0.08)',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-alpine-iceSoft text-slate-900 font-sans antialiased selection:bg-alpine-blue selection:text-white">

    <div class="min-h-[100dvh] lg:h-[100dvh] w-full grid grid-cols-1 lg:grid-cols-2 lg:overflow-hidden">

        <!-- ==================== MOBILE HERO HEADER (< lg) ==================== -->
        <div class="relative lg:hidden overflow-hidden bg-alpine-navy text-white px-5 pt-5 pb-7 rounded-b-3xl shadow-md">
            <img src="{{ asset('images/hero-summit.jpg') }}" alt="RimbaRent Alpine" class="absolute inset-0 w-full h-full object-cover object-center opacity-55">
            <div class="absolute inset-0 bg-gradient-to-br from-[#06182F]/90 via-alpine-navy/80 to-alpine-blue/55"></div>

            <div class="relative z-10 flex items-center justify-between gap-3 mb-5">
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent" class="w-9 h-9 rounded-full object-cover ring-2 ring-white/40 bg-white">
                    <div>
                        <span class="text-base font-extrabold tracking-tight block leading-none">RimbaRent</span>
                        <span class="text-[9px] font-bold tracking-[0.18em] text-sky-200 uppercase">Platform Rental Outdoor</span>
                    </div>
                </a>

                <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 border border-white/25 px-3.5 py-1.5 rounded-full text-xs font-bold backdrop-blur-sm transition">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <div class="relative z-10">
                <span class="font-script text-xl text-sky-200 block leading-none mb-1">Explore Higher • Live Bolder</span>
                <h1 class="text-2xl font-extrabold leading-tight tracking-tight">Siap Menjelajah Alam Hari Ini?</h1>
                <p class="text-xs text-slate-200/90 mt-1.5 leading-relaxed max-w-sm">Masuk untuk memantau pesanan sewa alat camping dan memilih perlengkapan outdoor terbaik.</p>
            </div>
        </div>

        <!-- ==================== DESKTOP LEFT SHOWCASE (lg+) ==================== -->
        <div class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-alpine-navy text-white p-10 xl:p-12 h-full">
            <!-- Photo Background & Scrim -->
            <img src="{{ asset('images/hero-summit.jpg') }}" alt="Pendakian Gunung RimbaRent" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-br from-[#06182F]/92 via-alpine-navy/75 to-alpine-blue/50"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#06182F]/90 via-transparent to-[#06182F]/50"></div>

            <!-- Top Brand + Back Pill -->
            <div class="relative z-20 flex items-center justify-between gap-4">
                <a href="{{ route('halaman.pengunjung') }}" class="flex items-center gap-3 w-fit group">
                    <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent" class="w-11 h-11 rounded-full object-cover ring-2 ring-white/40 bg-white shadow-md">
                    <div>
                        <h1 class="text-xl font-extrabold leading-none tracking-tight">RimbaRent</h1>
                        <p class="text-[10px] tracking-[0.2em] text-sky-200 font-bold uppercase mt-1">Platform Rental Outdoor</p>
                    </div>
                </a>

                <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2.5 bg-white/12 hover:bg-white/22 border border-white/25 py-1.5 pr-4 pl-1.5 rounded-full text-xs font-bold transition-all backdrop-blur-md group">
                    <span class="w-7 h-7 bg-alpine-blue rounded-full flex items-center justify-center text-[11px] group-hover:-translate-x-0.5 transition-transform shadow-sm">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Center Hero Copy -->
            <div class="relative z-20 my-auto max-w-lg py-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/12 border border-white/20 text-[11px] font-bold text-sky-100 backdrop-blur-sm mb-5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Sewa Alat Outdoor Terverifikasi
                </span>

                <h2 class="text-4xl xl:text-[2.85rem] font-extrabold leading-[1.08] tracking-tight mb-4">
                    Siap Menjelajah<br>Alam Hari Ini?
                </h2>
                <p class="font-script text-3xl text-sky-200 mb-4 leading-none">Explore Higher, Live Bolder</p>
                <p class="text-sm xl:text-base text-slate-200/90 leading-relaxed max-w-md">
                    Masuk untuk memantau pesanan sewa alat camping, QR pengambilan di mitra, dan temukan basecamp gear terdekat dari lokasimu.
                </p>
            </div>

            <!-- Bottom Trust Strip -->
            <div class="relative z-20 grid grid-cols-3 gap-3 bg-white/10 border border-white/15 backdrop-blur-md rounded-3xl p-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-sky-200 shrink-0">
                        <i class="fa-solid fa-shield-halved text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-white truncate">Mitra Terkurasi</p>
                        <p class="text-[10px] text-slate-200/80 truncate">Alat bersih & layak pakai</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-sky-200 shrink-0">
                        <i class="fa-solid fa-location-dot text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-white truncate">GPS Terdekat</p>
                        <p class="text-[10px] text-slate-200/80 truncate">Cek jarak ke basecamp</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-full bg-white/15 flex items-center justify-center text-sky-200 shrink-0">
                        <i class="fa-solid fa-qrcode text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-white truncate">QR Pickup</p>
                        <p class="text-[10px] text-slate-200/80 truncate">Serah terima super cepat</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==================== RIGHT PANEL (FORM LOGIN) ==================== -->
        <div class="relative bg-alpine-iceSoft flex items-center justify-center p-4 sm:p-8 lg:p-10 lg:h-full lg:overflow-y-auto">

            <div class="w-full max-w-[440px] my-auto space-y-4">

                <!-- Main Auth Card -->
                <div class="bg-white p-6 sm:p-9 rounded-3xl shadow-card border border-alpine-line">

                    <div class="mb-6">
                        <h2 class="text-alpine-navy text-2xl sm:text-[26px] font-extrabold mb-1.5 leading-tight tracking-tight">Selamat Datang Kembali</h2>
                        <p class="text-slate-500 text-[13px]">Silakan masuk menggunakan akun RimbaRent kamu.</p>
                    </div>

                    <form id="loginForm" action="{{ route('login.masuk') }}" method="POST" class="space-y-4">
                        @csrf

                        @if(session('error'))
                            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-start gap-2.5">
                                <i class="fa-solid fa-circle-exclamation text-rose-500 mt-0.5 shrink-0"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        @if(session('status') || session('success'))
                            <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-start gap-2.5">
                                <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5 shrink-0"></i>
                                <span>{{ session('status') ?? session('success') }}</span>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                                <ul class="list-disc list-inside space-y-1 font-medium">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Email / WhatsApp -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email atau Nomor WhatsApp</label>
                            <div class="relative group">
                                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm group-focus-within:text-alpine-blue transition-colors"></i>
                                <input type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan email atau nomor HP" required
                                       class="w-full pl-11 pr-4 py-3 bg-alpine-iceSoft/70 border border-alpine-iceBorder rounded-2xl text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all outline-none">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                            <div class="relative group">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm group-focus-within:text-alpine-blue transition-colors"></i>
                                <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required
                                       class="w-full pl-11 pr-12 py-3 bg-alpine-iceSoft/70 border border-alpine-iceBorder rounded-2xl text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:border-alpine-blue focus:ring-4 focus:ring-alpine-blue/10 transition-all outline-none">
                                <button type="button" id="togglePassword" class="absolute right-3.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full flex items-center justify-center text-slate-400 hover:text-alpine-blue hover:bg-alpine-ice transition-colors" aria-label="Toggle Password">
                                    <i class="fa-regular fa-eye-slash text-sm" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember & Forgot Password -->
                        <div class="flex justify-between items-center pt-1 pb-2">
                            <label class="flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember" id="remember" checked
                                       class="w-4 h-4 rounded border-alpine-iceBorder text-alpine-blue focus:ring-alpine-blue accent-alpine-blue cursor-pointer">
                                Ingat Saya
                            </label>
                            <a href="{{ route('password.request') }}" class="text-alpine-blue hover:text-alpine-blueHover text-xs font-bold hover:underline">Lupa Kata Sandi?</a>
                        </div>

                        <!-- Primary Submit -->
                        <button type="submit" id="btnSubmit"
                                class="w-full bg-alpine-blue hover:bg-alpine-blueHover text-white py-3.5 rounded-full text-sm font-bold transition-all duration-200 shadow-lg shadow-alpine-blue/25 flex items-center justify-center gap-2">
                            <span id="btnText">Masuk Sekarang</span>
                            <i class="fa-solid fa-circle-notch fa-spin hidden" id="btnSpinner"></i>
                        </button>
                    </form>

                    <!-- Register Customer -->
                    <div class="text-center mt-6 pt-5 border-t border-alpine-line text-[13px] text-slate-600">
                        Belum punya akun RimbaRent? <a href="{{ route('halaman.registrasi') }}" class="text-alpine-blue hover:text-alpine-blueHover font-extrabold hover:underline ml-1">Daftar Sekarang</a>
                    </div>
                </div>

                <!-- Partner Registration Card (Single Clean CTA) -->
                <div class="bg-white rounded-3xl border border-alpine-line px-5 py-4 flex items-center justify-between gap-3 shadow-sm">
                    <div class="min-w-0">
                        <p class="text-xs font-extrabold text-alpine-navy">Punya usaha rental outdoor?</p>
                        <p class="text-[11px] text-slate-500">Daftarkan toko & jangkau pendaki sekitar.</p>
                    </div>
                    <a href="{{ route('halaman.registrasi.owner') }}" class="shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-alpine-ice hover:bg-alpine-blue text-alpine-navy hover:text-white text-xs font-bold transition-colors">
                        <span>Gabung Jadi Mitra</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- ==================== JAVASCRIPT ==================== -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle Password
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                if (type === 'text') {
                    eyeIcon.classList.replace('fa-eye-slash', 'fa-eye');
                } else {
                    eyeIcon.classList.replace('fa-eye', 'fa-eye-slash');
                }
            });

            // Loading Spinner saat Form Disubmit ke Controller Laravel
            const loginForm = document.getElementById('loginForm');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            loginForm.addEventListener('submit', function() {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-80', 'cursor-not-allowed');
                btnText.textContent = 'Memproses...';
                btnSpinner.classList.remove('hidden');
            });
        });
    </script>
</body>
</html>
