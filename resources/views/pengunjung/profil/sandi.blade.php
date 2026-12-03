@extends('layouts.navprof')

@section('title', 'Keamanan & Kata Sandi — RimbaRent')

@section('page_title', 'Keamanan & Kata Sandi')
@section('page_subtitle', 'Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.')

@section('content')
<div class="max-w-4xl mx-auto">

    <!-- Breadcrumb & Back Button -->
    {{-- <div class="flex items-center gap-3 mb-6">
        <a href="#" class="w-8 h-8 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-500 hover:bg-slate-50 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        {{-- <div class="flex items-center text-[11px] font-semibold text-slate-400">
            <a href="#" class="hover:text-rimba-primary transition">Beranda</a>
            <span class="mx-1.5">/</span>
            <a href="#" class="hover:text-rimba-primary transition">Akun Saya</a>
            <span class="mx-1.5">/</span>
            <span class="text-rimba-dark">Keamanan & Kata Sandi</span>
        </div> --}}
    {{-- </div> --}}

    <!-- Main Card: Ubah Kata Sandi -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 md:p-8 shadow-sm">
        <div class="mb-6 border-b border-slate-100 pb-4">
            <h1 class="text-lg md:text-xl font-extrabold text-slate-900">Ubah Kata Sandi Akun</h1>
            <p class="text-xs text-slate-500 mt-1">Terakhir diubah pada 10 Okt 2026 • Gunakan minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</p>
        </div>

        <form action="{{ route('ubah.sandi.cus') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Sandi Saat Ini -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Saat Ini <span class="text-rimba-coral">*</span></label>
                <div class="relative">
                    <input type="password" name="password1" id="currentPass" placeholder="Masukkan sandi saat ini" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required>
                    <button type="button" onclick="togglePassword('currentPass')" class="absolute right-3 top-3 text-slate-400 hover:text-rimba-primary focus:outline-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Sandi Baru & Konfirmasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru <span class="text-rimba-coral">*</span></label>
                    <div class="relative">
                        <input type="password" name="password2" id="newPass" name="new_password" placeholder="Masukkan sandi baru" oninput="checkPasswordStrength(this.value)" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required>
                        <button type="button" onclick="togglePassword('newPass')" class="absolute right-3 top-3 text-slate-400 hover:text-rimba-primary focus:outline-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru <span class="text-rimba-coral">*</span></label>
                    <div class="relative">
                        <input type="password" name="password3" id="confirmPass" name="new_password_confirmation" placeholder="Ulangi sandi baru" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-rimba-primary focus:border-rimba-primary transition" required>
                        <button type="button" onclick="togglePassword('confirmPass')" class="absolute right-3 top-3 text-slate-400 hover:text-rimba-primary focus:outline-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Real-time Password Strength Indicator & Rules -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-700">Kekuatan Sandi:</span>
                    <span id="strengthText" class="text-xs font-extrabold text-slate-400">Belum diisi</span>
                </div>

                <!-- Bar Indikator -->
                <div class="grid grid-cols-4 gap-1.5 h-1.5">
                    <div id="bar1" class="bg-slate-200 rounded-full transition-all duration-300"></div>
                    <div id="bar2" class="bg-slate-200 rounded-full transition-all duration-300"></div>
                    <div id="bar3" class="bg-slate-200 rounded-full transition-all duration-300"></div>
                    <div id="bar4" class="bg-slate-200 rounded-full transition-all duration-300"></div>
                </div>

                <!-- Checklist Syarat Sandi -->
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 text-[11px]">
                    <li id="rule-length" class="flex items-center gap-2 text-slate-400 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300" id="dot-length"></span>
                        Minimal 8 karakter
                    </li>
                    <li id="rule-lower" class="flex items-center gap-2 text-slate-400 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300" id="dot-lower"></span>
                        Ada huruf kecil (a-z)
                    </li>
                    <li id="rule-upper" class="flex items-center gap-2 text-slate-400 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300" id="dot-upper"></span>
                        Ada huruf besar (A-Z)
                    </li>
                    <li id="rule-number" class="flex items-center gap-2 text-slate-400 transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-slate-300" id="dot-number"></span>
                        Ada angka atau simbol (0-9 / !@#)
                    </li>
                </ul>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl bg-rimba-primary hover:bg-rimba-dark text-white text-xs font-bold shadow-sm transition text-center">
                    Perbarui Kata Sandi
                </button>
                <a href="{{ route('password.request') }}" class="text-xs font-bold text-rimba-coral hover:text-rimba-coralHover hover:underline text-center">Lupa kata sandi saat ini? Klik untuk OTP</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Fungsi Show/Hide Password
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
        } else {
            input.type = "password";
        }
    }

    // Fungsi Cek Kekuatan Sandi Secara Real-Time
    function checkPasswordStrength(password) {
        const strengthText = document.getElementById('strengthText');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        const bar4 = document.getElementById('bar4');

        // Elemen aturan
        const ruleLength = document.getElementById('rule-length');
        const dotLength = document.getElementById('dot-length');
        const ruleLower = document.getElementById('rule-lower');
        const dotLower = document.getElementById('dot-lower');
        const ruleUpper = document.getElementById('rule-upper');
        const dotUpper = document.getElementById('dot-upper');
        const ruleNumber = document.getElementById('rule-number');
        const dotNumber = document.getElementById('dot-number');

        if (password.length === 0) {
            strengthText.textContent = "Belum diisi";
            strengthText.className = "text-xs font-extrabold text-slate-400";
            [bar1, bar2, bar3, bar4].forEach(b => b.className = "bg-slate-200 rounded-full transition-all duration-300");

            // Reset rules style
            resetRule(ruleLength, dotLength);
            resetRule(ruleLower, dotLower);
            resetRule(ruleUpper, dotUpper);
            resetRule(ruleNumber, dotNumber);
            return;
        }

        // Cek kondisi
        const hasLength = password.length >= 8;
        const hasLower = /[a-z]/.test(password);
        const hasUpper = /[A-Z]/.test(password);
        const hasNumber = /[0-9^$*.![\]{}()\?\-“^_`*+\\+=~#|/<>]/.test(password);

        // Update indikator aturan
        updateRuleStatus(hasLength, ruleLength, dotLength);
        updateRuleStatus(hasLower, ruleLower, dotLower);
        updateRuleStatus(hasUpper, ruleUpper, dotUpper);
        updateRuleStatus(hasNumber, ruleNumber, dotNumber);

        // Hitung skor (0 - 4)
        let score = 0;
        if (hasLength) score++;
        if (hasLower) score++;
        if (hasUpper) score++;
        if (hasNumber) score++;

        // Reset bar warna
        [bar1, bar2, bar3, bar4].forEach(b => b.className = "bg-slate-200 rounded-full transition-all duration-300");

        let activeBars = [bar1, bar2, bar3, bar4].slice(0, score);
        let colorClass = "bg-rose-500";
        let textLabel = "Lemah";
        let textColor = "text-rose-500";

        if (score === 2) {
            colorClass = "bg-amber-500";
            textLabel = "Sedang";
            textColor = "text-amber-500";
        } else if (score === 3) {
            colorClass = "bg-emerald-400";
            textLabel = "Baik";
            textColor = "text-emerald-500";
        } else if (score >= 4) {
            colorClass = "bg-emerald-600";
            textLabel = "Sangat Kuat";
            textColor = "text-emerald-600";
        }

        activeBars.forEach(b => {
            b.className = `${colorClass} rounded-full transition-all duration-300`;
        });

        strengthText.textContent = textLabel;
        strengthText.className = `text-xs font-extrabold ${textColor}`;
    }

    function updateRuleStatus(isValid, ruleElement, dotElement) {
        if (isValid) {
            ruleElement.className = "flex items-center gap-2 text-emerald-600 font-semibold transition-colors";
            dotElement.className = "w-1.5 h-1.5 rounded-full bg-emerald-500";
        } else {
            ruleElement.className = "flex items-center gap-2 text-slate-400 transition-colors";
            dotElement.className = "w-1.5 h-1.5 rounded-full bg-slate-300";
        }
    }

    function resetRule(ruleElement, dotElement) {
        ruleElement.className = "flex items-center gap-2 text-slate-400 transition-colors";
        dotElement.className = "w-1.5 h-1.5 rounded-full bg-slate-300";
    }
</script>
@endpush
