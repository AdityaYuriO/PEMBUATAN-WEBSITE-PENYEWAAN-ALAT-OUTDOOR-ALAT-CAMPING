<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi Baru — RimbaRent</title>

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
        
        <!-- Header -->
        <div class="text-center mb-6">
            <a href="#" class="inline-block text-2xl font-extrabold text-rimba-dark tracking-tight mb-2">RimbaRent</a>
            <h1 class="text-lg font-extrabold text-slate-900">Buat Kata Sandi Baru</h1>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">Masukkan kata sandi baru akun Anda di bawah ini.</p>
        </div>

        <!-- Menampilkan Pesan Error Validasi Umum -->
        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-600 text-xs font-bold">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Reset Sandi -->
        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Hidden Token & Email -->
            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email Input -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email <span class="text-rimba-coral">*</span></label>
                <input type="email" readonly name="email" value="{{ $email ?? old('email') }}" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm bg-slate-50 text-slate-600 focus:outline-none" readonly required>
            </div>

            <!-- Kata Sandi Baru -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru <span class="text-rimba-coral">*</span></label>
                <input type="password" name="password" placeholder="Minimal 8 karakter" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required autofocus>
            </div>

            <!-- Konfirmasi Kata Sandi Baru -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru <span class="text-rimba-coral">*</span></label>
                <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi baru" class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required>
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" class="w-full py-3.5 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-md shadow-rimba-primary/20 transition transform hover:-translate-y-0.5 mt-2">
                Simpan Kata Sandi Baru
            </button>
        </form>

    </div>

</body>
</html>