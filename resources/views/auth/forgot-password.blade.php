<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi — RimbaRent</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        rimba: {
                            dark: '#163524',
                            primary: '#1C422E',
                            light: '#2A6041',
                            soft: '#EAF2EE',
                            cream: '#F6F4E8',
                            coral: '#DC765B',
                            coralHover: '#C96348',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#F8F9FA] text-slate-800 antialiased font-sans min-h-screen flex items-center justify-center p-4 selection:bg-rimba-coral selection:text-white">

    <!-- Container Utama (Centered Card) -->
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200/80 p-8 shadow-sm">

        <!-- Logo / Brand Header -->
        <div class="text-center mb-6">
            <a href="#" class="inline-block text-2xl font-extrabold text-rimba-dark tracking-tight mb-2">RimbaRent</a>
            <h1 class="text-lg font-extrabold text-slate-900">Atur Ulang Kata Sandi</h1>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Masukkan alamat email terdaftar Anda, dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi.</p>
        </div>

        <!-- Session Status (Notifikasi Berhasil Kirim Email dari Laravel) -->
        @if (session('status'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold text-center">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Lupa Sandi -->
        <form action="{{ route('password.email') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Email Input -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rimba-coral">*</span></label>
                <div class="relative">
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required autofocus>
                </div>
                @error('email')
                    <span class="text-[10px] text-rose-500 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <!-- Tombol Kirim -->
            <button type="submit" class="w-full py-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-md shadow-rimba-primary/20 transition transform hover:-translate-y-0.5">
                Kirim Tautan Reset Sandi
            </button>

            <!-- Kembali ke Login -->
            <div class="text-center pt-3">
                <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-rimba-primary transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Halaman Login
                </a>
            </div>
        </form>

    </div>

</body>
</html>
