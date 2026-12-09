{{--
    File: resources/views/auth/login.blade.php
    Fungsi: Tampilan Blade: auth/login
    Deskripsi: Menyajikan form login floating white card resmi SEIWA yang identik dengan referensi, dilengkapi reset password dan animasi transisi.
--}}
@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="bg-white rounded-[24px] px-7 py-7 sm:px-9 sm:py-8 shadow-[0_20px_50px_-12px_rgba(11,35,69,0.09)] border border-[#E5EFF8] w-full animate-card-up">
    <!-- Header Card: Centered SEIWA Logo & Welcome Back! -->
    <div class="text-center mb-5 login-stagger-1">
        <img src="{{ asset('images/seiwa-logo.svg') }}" alt="SEIWA Logo" class="h-8 w-auto mx-auto object-contain mb-3">
        <h2 class="text-[22px] font-black text-[#0B2345] tracking-tight leading-tight">Welcome Back!</h2>
        <p class="text-[11.5px] text-slate-500 mt-1">Silakan login untuk melanjutkan ke sistem</p>
    </div>

    @if (session('success'))
        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center animate-card-up">
            <svg class="w-4 h-4 mr-2 flex-shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs animate-card-up">
            <div class="font-bold mb-0.5 flex items-center">
                <svg class="w-3.5 h-3.5 mr-1.5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Login Gagal:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Login -->
    <form id="loginForm" method="POST" action="{{ route('login') }}" class="space-y-3.5">
        @csrf

        <!-- Input Username (Solid Icon + Vertical Divider matching Reference) -->
        <div class="login-stagger-2">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-[#2C3E50] group-focus-within:text-[#00A3E0] transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                    </svg>
                    <span class="w-px h-4 bg-slate-200 ml-3"></span>
                </div>
                <input
                    type="text"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="Username"
                    class="w-full h-11 pl-12 pr-4 bg-white border @error('email') border-rose-500 @else border-[#DCE8F3] @enderror rounded-xl text-[13px] text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#00A3E0] focus:ring-2 focus:ring-[#00A3E0]/20 transition-all duration-200"
                >
            </div>
        </div>

        <!-- Input Password (Solid Lock Icon + Vertical Divider + Eye Toggle matching Reference) -->
        <div class="login-stagger-3">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-[#2C3E50] group-focus-within:text-[#00A3E0] transition-colors duration-200" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                    </svg>
                    <span class="w-px h-4 bg-slate-200 ml-3"></span>
                </div>
                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    placeholder="Password"
                    class="w-full h-11 pl-12 pr-11 bg-white border @error('password') border-rose-500 @else border-[#DCE8F3] @enderror rounded-xl text-[13px] text-slate-800 placeholder-slate-400 focus:outline-none focus:border-[#00A3E0] focus:ring-2 focus:ring-[#00A3E0]/20 transition-all duration-200"
                >
                <button
                    type="button"
                    onclick="togglePasswordVisibility()"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-[#00A3E0] focus:outline-none transition-transform duration-150 active:scale-90"
                    title="Lihat / Sembunyikan Password"
                >
                    <svg id="eyeIcon" class="w-4 h-4 transition-opacity duration-150" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Compact Remember Me & Reset Password Link -->
        <div class="flex items-center justify-between text-[11px] px-0.5 pt-0.5 login-stagger-4">
            <label class="flex items-center text-slate-500 cursor-pointer select-none hover:text-slate-700 transition-colors">
                <input
                    type="checkbox"
                    name="remember"
                    class="w-3.5 h-3.5 rounded text-[#00A3E0] border-[#DCE8F3] focus:ring-[#00A3E0] transition"
                >
                <span class="ml-1.5">Ingat saya</span>
            </label>

            <a href="{{ route('password.request') }}" class="font-semibold text-[#009CE2] hover:text-[#0077B8] hover:underline transition-colors">
                Reset Password?
            </a>
        </div>

        <!-- Tombol Login Berwarna Biru Cyan SEIWA (Login ->]) -->
        <div class="pt-1 login-stagger-4">
            <button
                type="submit"
                id="loginBtn"
                class="w-full h-11 px-4 bg-[#009CE2] hover:bg-[#0082C0] active:scale-[0.985] text-white font-bold text-[13.5px] rounded-xl shadow-[0_6px_18px_-4px_rgba(0,156,226,0.45)] hover:shadow-[0_10px_22px_-4px_rgba(0,156,226,0.55)] hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center space-x-2"
            >
                <span id="btnText" class="flex items-center gap-2 font-bold tracking-wide">
                    <span>Login</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 16l4-4m0 0l-4-4m4 4H3m9-7h5a2 2 0 012 2v10a2 2 0 01-2 2h-5"/>
                    </svg>
                </span>
                <span id="btnSpinner" class="hidden items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span class="text-xs font-semibold">Memproses...</span>
                </span>
            </button>
        </div>
    </form>

    <!-- Footer Divider Sesuai Referensi -->
    <div class="relative flex items-center pt-5 mt-1 login-stagger-5">
        <div class="flex-grow border-t border-[#E2ECF5]"></div>
        <span class="flex-shrink mx-3 text-[10px] tracking-wide text-slate-400 font-medium">QC VANBELT &bull; PT. Seiwa Indonesia</span>
        <div class="flex-grow border-t border-[#E2ECF5]"></div>
    </div>
</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        eyeIcon.style.opacity = '0.4';
        setTimeout(() => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.9" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
            }
            eyeIcon.style.opacity = '1';
        }, 80);
    }

    document.getElementById('loginForm')?.addEventListener('submit', function() {
        const btn = document.getElementById('loginBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');
        if (btn && btnText && btnSpinner) {
            btn.disabled = true;
            btn.classList.add('opacity-90', 'cursor-wait');
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
            btnSpinner.classList.add('flex');
        }
    });
</script>
@endsection
