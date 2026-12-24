@extends('layouts.navprof')

@section('title', 'Keamanan & Kata Sandi — RimbaRent')

@section('page_title', 'Keamanan & Kata Sandi')
@section('page_subtitle', 'Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda.')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    @if (session('success'))
        <div class="px-4 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-bold text-emerald-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-bold text-rose-700">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="px-4 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1">
            @foreach ($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <!-- Main Card: Ubah Kata Sandi -->
    <div class="bg-white rounded-3xl border border-alpine-line p-5 sm:p-8 shadow-card">
        <div class="mb-6 border-b border-slate-100 pb-4">
            <h2 class="text-base sm:text-xl font-extrabold text-alpine-dark">Ubah Kata Sandi Akun</h2>
            <p class="text-xs text-slate-500 mt-1">Gunakan minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.</p>
        </div>

        <form action="{{ route('ubah.sandi.cus') }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Sandi Saat Ini -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Saat Ini <span class="text-alpine-blue">*</span></label>
                <div class="relative">
                    <input type="password" name="password1" id="currentPass" placeholder="Masukkan sandi saat ini"
                           class="w-full px-4 py-2.5 pr-11 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                    <button type="button" onclick="togglePassword('currentPass')"
                            aria-label="Tampilkan sandi saat ini"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-alpine-blue focus:outline-none cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Sandi Baru & Konfirmasi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Baru <span class="text-alpine-blue">*</span></label>
                    <div class="relative">
                        <input type="password" name="password2" id="newPass" placeholder="Masukkan sandi baru" oninput="checkPasswordStrength(this.value)"
                               class="w-full px-4 py-2.5 pr-11 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                        <button type="button" onclick="togglePassword('newPass')"
                                aria-label="Tampilkan sandi baru"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-alpine-blue focus:outline-none cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru <span class="text-alpine-blue">*</span></label>
                    <div class="relative">
                        <input type="password" name="password3" id="confirmPass" placeholder="Ulangi sandi baru"
                               class="w-full px-4 py-2.5 pr-11 rounded-2xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-alpine-blue/20 focus:border-alpine-blue transition" required>
                        <button type="button" onclick="togglePassword('confirmPass')"
                                aria-label="Tampilkan konfirmasi sandi"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-alpine-blue focus:outline-none cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Real-time Password Strength Indicator & Rules -->
            <div class="bg-alpine-iceSoft p-4 sm:p-5 rounded-2xl border border-alpine-line space-y-3">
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
                <button type="submit" class="px-7 py-3 rounded-full bg-alpine-blue hover:bg-alpine-blueHover text-white text-xs sm:text-sm font-bold shadow-sm transition text-center cursor-pointer">
                    Perbarui Kata Sandi
                </button>
                <a href="{{ route('password.request') }}" class="text-xs font-bold text-alpine-blue hover:text-alpine-blueHover hover:underline text-center">
                    Lupa kata sandi saat ini? Klik untuk OTP
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword(inputId) {
        const input = document.getElementById(inputId);
        if (!input) return;
        input.type = input.type === "password" ? "text" : "password";
    }

    function checkPasswordStrength(password) {
        const strengthText = document.getElementById('strengthText');
        const bar1 = document.getElementById('bar1');
        const bar2 = document.getElementById('bar2');
        const bar3 = document.getElementById('bar3');
        const bar4 = document.getElementById('bar4');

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

            resetRule(ruleLength, dotLength);
            resetRule(ruleLower, dotLower);
            resetRule(ruleUpper, dotUpper);
            resetRule(ruleNumber, dotNumber);
            return;
        }

        const hasLength = password.length >= 8;
        const hasLower = /[a-z]/.test(password);
        const hasUpper = /[A-Z]/.test(password);
        const hasNumber = /[0-9^$*.![\]{}()\?\-“^_`*+\\+=~#|/<>]/.test(password);

        updateRuleStatus(hasLength, ruleLength, dotLength);
        updateRuleStatus(hasLower, ruleLower, dotLower);
        updateRuleStatus(hasUpper, ruleUpper, dotUpper);
        updateRuleStatus(hasNumber, ruleNumber, dotNumber);

        let score = 0;
        if (hasLength) score++;
        if (hasLower) score++;
        if (hasUpper) score++;
        if (hasNumber) score++;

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
            colorClass = "bg-alpine-blue";
            textLabel = "Baik";
            textColor = "text-alpine-blue";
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
