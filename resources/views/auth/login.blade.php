<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>RimbaRent - Login</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 'poppins': ['Poppins', 'sans-serif'] },
                    colors: {
                        'rimba-dark': '#0F3D2E',
                        'rimba-darker': '#0A261B',
                        'rimba-orange': '#E07A5F',
                        'rimba-cream': '#F9F7F1',
                        'rimba-input': '#FAFAFA'
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Poppins', sans-serif; }
        @keyframes popIn {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-pop-in {
            animation: popIn 0.2s ease-out;
        }
    </style>
</head>
<body class="bg-rimba-cream antialiased overflow-hidden">

    <!-- Container Utama: Menggunakan Grid agar pembagian 50:50 sangat presisi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 h-[100dvh] w-full overflow-hidden">

        <!-- ==================== BAGIAN KIRI (ILUSTRASI) ==================== -->
        <div class="relative bg-rimba-dark flex flex-col justify-between overflow-hidden p-8 lg:p-12 text-white h-full">

            <!-- Bintang Dekorasi -->
            <div class="absolute inset-0 pointer-events-none opacity-40">
                <div class="absolute top-[15%] left-[20%] w-1 h-1 bg-white rounded-full"></div>
                <div class="absolute top-[25%] left-[40%] w-1.5 h-1.5 bg-white rounded-full"></div>
                <div class="absolute top-[10%] right-[30%] w-1 h-1 bg-white rounded-full"></div>
                <div class="absolute top-[35%] left-[60%] w-0.5 h-0.5 bg-white rounded-full"></div>
                <!-- Garis Meteor -->
                <svg class="absolute top-[20%] left-[45%] w-16 h-16 text-white/30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M4 20L20 4" stroke-linecap="round"/>
                </svg>
            </div>

            <!-- Logo -->
            <a href="{{ route('login.masuk') }}" class="relative z-20 flex items-center gap-3 w-fit">
                <div class="w-10 h-10 bg-rimba-orange rounded-lg flex items-center justify-center font-bold text-lg shadow-md">R</div>
                <div>
                    <h1 class="text-lg font-semibold leading-none tracking-wide">RimbaRent</h1>
                    <p class="text-[9px] tracking-[0.2em] opacity-80 mt-1">PLATFORM RENTAL OUTDOOR</p>
                </div>
            </a>

            <!-- Konten Teks -->
            <div class="relative z-20 mt-8 mb-auto">
                <h2 class="text-3xl lg:text-[2.75rem] font-bold leading-[1.1] mb-4">
                    Siap Menjelajah<br>Alam Hari Ini?
                </h2>
                <p class="text-sm lg:text-base opacity-80 leading-relaxed font-light max-w-sm">
                    Masuk untuk memantau pesanan sewa alat camping dan pilih perlengkapan outdoor terbaik.
                </p>
            </div>

            <!-- Tombol Kembali ke Beranda (Sudah Diperbaiki) -->
            <div class="relative z-20 mb-4 lg:mb-8">
                <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-3 bg-white/10 hover:bg-white/20 border border-white/20 py-1.5 pr-5 pl-1.5 rounded-full text-xs lg:text-sm transition-all duration-300 w-fit group backdrop-blur-sm">
                    <span class="w-6 h-6 lg:w-7 lg:h-7 bg-rimba-orange rounded-full flex items-center justify-center text-[10px] lg:text-xs group-hover:-translate-x-1 transition-transform">
                        <i class="fa-solid fa-chevron-left"></i>
                    </span>
                    <span class="font-medium">Kembali ke Beranda</span>
                </a>
            </div>

            <!-- Ilustrasi SVG -->
            <div class="absolute bottom-0 left-0 w-full h-[45%] pointer-events-none z-10">
                <svg viewBox="0 0 800 400" preserveAspectRatio="xMidYMax slice" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <path d="M0,400 L0,180 L150,100 L300,220 L450,80 L650,200 L800,140 L800,400 Z" fill="#0C2E21" opacity="0.7"/>
                    <path d="M0,400 L0,250 L200,150 L350,250 L550,120 L700,220 L800,180 L800,400 Z" fill="#0A261B"/>
                    <path d="M0,400 Q400,300 800,400 Z" fill="#194D38"/>
                    <path d="M200,380 L270,200 L340,380 Z" fill="#E07A5F"/>
                    <path d="M245,380 L270,230 L295,380 Z" fill="#3D2C29"/>
                    <path d="M370,380 Q450,180 530,380 Z" fill="#E68A70"/>
                    <path d="M420,380 Q450,250 480,380 Z" fill="#2E1C16"/>
                    <ellipse cx="340" cy="390" rx="25" ry="6" fill="#2E1C16" opacity="0.6"/>
                    <path d="M330,380 Q340,340 350,380 Q340,370 330,380" fill="#FFC107"/>
                    <path d="M335,380 Q340,350 345,380" fill="#FF9800"/>
                </svg>
            </div>
        </div>

        <!-- ==================== BAGIAN KANAN (FORM LOGIN) ==================== -->
        <div class="relative bg-rimba-cream flex items-center justify-center p-4 sm:p-8 h-full overflow-y-auto overflow-x-hidden">

            <div class="w-full max-w-[420px] my-auto">

                <!-- Card Form -->
                <div class="bg-white p-7 sm:p-9 rounded-2xl shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-100/50">

                    <div class="mb-6">
                        <h2 class="text-rimba-dark text-2xl sm:text-[28px] font-bold mb-1.5 leading-tight">Selamat Datang Kembali</h2>
                        <p class="text-gray-500 text-[13px]">Silakan masuk menggunakan akun RimbaRent kamu.</p>
                    </div>

                    <form id="loginForm" action="{{ route('login.masuk') }}" method="POST">
                        @csrf
                        @if(session('success'))
                            <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if(session('error'))
                            <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-600 text-xs font-medium">
                                {{ session('error') }}
                            </div>
                        @endif

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="block text-[13px] font-semibold text-gray-800 mb-1.5">Email atau Nomor WhatsApp</label>
                            <div class="relative group">
                                <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm group-focus-within:text-rimba-dark transition-colors"></i>
                                <input type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan email atau nomor HP" required
                                       class="w-full pl-11 pr-4 py-2.5 bg-rimba-input border border-gray-200 rounded-lg text-sm text-gray-800 focus:bg-white focus:border-rimba-dark focus:ring-1 focus:ring-rimba-dark transition-all outline-none">
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="block text-[13px] font-semibold text-gray-800 mb-1.5">Kata Sandi</label>
                            <div class="relative group">
                                <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm group-focus-within:text-rimba-dark transition-colors"></i>
                                <input type="password" name="password" id="password" placeholder="Masukkan kata sandi" required
                                       class="w-full pl-11 pr-12 py-2.5 bg-rimba-input border border-gray-200 rounded-lg text-sm text-gray-800 focus:bg-white focus:border-rimba-dark focus:ring-1 focus:ring-rimba-dark transition-all outline-none">
                                <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-700 transition-colors p-1" aria-label="Toggle Password">
                                    <i class="fa-regular fa-eye-slash text-[15px]" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Opsi Tambahan -->
                        <div class="flex justify-between items-center mb-6 mt-2">
                            <label class="flex items-center gap-2 text-[13px] text-gray-700 cursor-pointer select-none">
                                <input type="checkbox" name="remember" id="remember" checked
                                       class="w-4 h-4 rounded border-gray-300 text-rimba-dark focus:ring-rimba-dark accent-rimba-dark cursor-pointer">
                                Ingat Saya
                            </label>
                            <a href="#" class="text-rimba-orange text-[13px] font-semibold hover:underline">Lupa Kata Sandi?</a>
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit" id="btnSubmit"
                                class="w-full bg-rimba-dark hover:bg-rimba-darker text-white py-3 rounded-lg text-sm font-semibold transition-all duration-300 shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <span id="btnText">Masuk Sekarang</span>
                            <i class="fa-solid fa-circle-notch fa-spin hidden" id="btnSpinner"></i>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center my-5 text-gray-400 text-xs">
                        <div class="flex-1 border-b border-gray-100"></div>
                        <span class="px-3">atau masuk dengan</span>
                        <div class="flex-1 border-b border-gray-100"></div>
                    </div>

                    <!-- Google Button -->
                    <button type="button" id="btnGoogle"
                            class="w-full bg-white hover:bg-gray-50 border border-gray-200 rounded-lg py-2.5 text-[13px] font-semibold text-gray-700 flex justify-center items-center gap-2 transition-colors">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-4 h-4">
                        Masuk dengan Google
                    </button>

                    <!-- Daftar -->
                    <div class="text-center mt-6 text-[13px] text-gray-600">
                        Belum punya akun RimbaRent? <a href="{{ route('halaman.registrasi') }}" class="text-rimba-orange font-bold hover:underline ml-1">Daftar Sekarang</a>
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="text-center mt-5 text-[11px] text-gray-500 leading-relaxed">
                    <p>Ingin mendaftarkan tempat rental alat outdoor?</p>
                    <a href="{{ route('halaman.registrasi.owner') }}" class="font-bold text-rimba-dark hover:text-rimba-orange transition-colors text-xs">Gabung Jadi Mitra</a>
                </div>
                <div class="text-center mt-5 text-[11px] text-gray-500 leading-relaxed">
                    <p>Ingin mendaftarkan tempat rental alat outdoor?</p>
                    <a href="{{ route('halaman.registrasi.owner') }}" class="font-bold text-rimba-dark hover:text-rimba-orange transition-colors text-xs">Gabung Jadi Mitra</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== POP-UP AKUN DIBLOKIR ==================== -->
    @if(session('blocked_popup'))
        @php $popup = session('blocked_popup'); @endphp
        <div id="popupAkunBlokir" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/65 backdrop-blur-xs p-4">
            <div class="bg-white w-full max-w-[420px] rounded-2xl overflow-hidden shadow-2xl border border-rose-200 animate-pop-in">
                <!-- Header -->
                <div class="bg-rose-600 text-white px-6 py-5 text-center">
                    <div class="w-12 h-12 mx-auto mb-3 rounded-full bg-white/20 flex items-center justify-center text-xl">
                        <i class="fa-solid fa-ban"></i>
                    </div>
                    <h3 class="text-lg font-bold">{{ $popup['judul'] }}</h3>
                </div>

                <!-- Konten -->
                <div class="p-6 text-[13px] text-slate-700 leading-relaxed space-y-4">
                    <p class="text-center font-medium">
                        {{ $popup['pesan'] }}
                    </p>

                    <div class="bg-rose-50 border border-rose-200 rounded-xl p-3.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-rose-500 mb-1">
                            Keterangan / Alasan:
                        </p>
                        <p class="font-semibold text-rose-900">
                            {{ $popup['alasan'] }}
                        </p>
                    </div>

                    <p class="text-[11px] text-slate-500 text-center">
                        Hubungi Super Admin apabila Anda memerlukan peninjauan ulang atau pembukaan blokir akun.
                    </p>
                </div>

                <!-- Tombol -->
                <div class="px-6 pb-6">
                    <button type="button" onclick="document.getElementById('popupAkunBlokir').remove()"
                            class="w-full py-3 rounded-xl bg-rimba-dark hover:bg-rimba-darker text-white text-xs font-semibold transition cursor-pointer">
                        Saya Mengerti
                    </button>
                </div>
            </div>
        </div>
    @endif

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

            // Google Button
            document.getElementById('btnGoogle').addEventListener('click', function() {
                alert('Fitur login Google akan diintegrasikan di sini.');
            });
        });
    </script>
</body>
</html>