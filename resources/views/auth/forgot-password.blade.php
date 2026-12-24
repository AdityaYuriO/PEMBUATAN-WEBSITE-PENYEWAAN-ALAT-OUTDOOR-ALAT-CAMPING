<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Lupa Kata Sandi — RimbaRent</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-rimbarent.jpeg') }}">

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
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
<body class="bg-alpine-iceSoft text-slate-800 antialiased font-sans min-h-screen flex items-center justify-center p-4 sm:p-6 selection:bg-alpine-blue selection:text-white">

    <!-- Container Utama -->
    <div class="w-full max-w-md bg-white rounded-3xl border border-alpine-line shadow-card overflow-hidden">

        <!-- Alpine Banner Header -->
        <div class="relative bg-alpine-navy text-white px-6 py-7 text-center overflow-hidden">
            <img src="{{ asset('images/hero-summit.jpg') }}" alt="RimbaRent Alpine" class="absolute inset-0 w-full h-full object-cover object-center opacity-35">
            <div class="absolute inset-0 bg-gradient-to-br from-[#06182F]/90 via-alpine-navy/85 to-alpine-blue/60"></div>

            <div class="relative z-10 flex flex-col items-center">
                <a href="{{ route('halaman.pengunjung') }}" class="inline-flex items-center gap-2.5 mb-4">
                    <img src="{{ asset('images/logo-rimbarent.jpeg') }}" alt="RimbaRent" class="w-10 h-10 rounded-full object-cover ring-2 ring-white/40 bg-white">
                    <span class="text-lg font-extrabold tracking-tight">RimbaRent</span>
                </a>
                <h1 class="text-xl font-extrabold tracking-tight">Atur Ulang Kata Sandi</h1>
                <p class="text-xs text-slate-200/90 mt-1.5 leading-relaxed max-w-xs">
                    Masukkan alamat email terdaftar Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.
                </p>
            </div>
        </div>

        <div class="p-6 sm:p-8">
            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold text-center flex items-center justify-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-500"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <!-- Form Lupa Sandi -->
            <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <div class="relative group">
                        <i class="fa-regular fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm group-focus-within:text-alpine-blue transition-colors"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                               class="w-full pl-11 pr-4 py-3 rounded-2xl bg-alpine-iceSoft/70 border border-alpine-iceBorder text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-alpine-blue/10 focus:border-alpine-blue transition-all"
                               required autofocus>
                    </div>
                    @error('email')
                        <span class="text-[11px] text-rose-500 font-semibold mt-1.5 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Tombol Kirim -->
                <button type="submit" class="w-full py-3.5 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs sm:text-sm font-bold shadow-lg shadow-alpine-blue/25 transition-all">
                    Kirim Tautan Reset Sandi
                </button>

                <!-- Kembali ke Login -->
                <div class="text-center pt-2">
                    <a href="{{ route('halaman.login') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold text-slate-600 hover:text-alpine-navy hover:bg-alpine-ice transition">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        <span>Kembali ke Halaman Login</span>
                    </a>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
