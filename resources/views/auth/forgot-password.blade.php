{{--
    File: resources/views/auth/forgot-password.blade.php
    Fungsi: Tampilan Blade: auth/forgot-password
    Deskripsi: Menyajikan antarmuka visual pengguna untuk fitur auth - forgot-password dengan identitas visual resmi SEIWA.
--}}
@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<div class="bg-white rounded-[2rem] p-8 sm:p-10 shadow-xl shadow-sky-950/5 border border-[#DCE8F3]/90 w-full animate-fade-in">
    <!-- Header Card -->
    <div class="text-center mb-6">
        <img src="{{ asset('images/seiwa-logo.svg') }}" alt="SEIWA Logo" class="h-8 sm:h-9 w-auto mx-auto object-contain mb-3.5">
        <h2 class="text-2xl font-black text-[#0B2345] tracking-tight">Reset Password</h2>
        <p class="text-xs text-slate-500 mt-1">Masukkan email Anda untuk menerima tautan reset</p>
    </div>

    @if (session('status'))
        <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs">
            <div class="flex items-center font-semibold mb-1">
                <svg class="w-4 h-4 mr-2 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            @if (session('demo_reset_url'))
                <div class="mt-2.5 pt-2.5 border-t border-emerald-200/60 text-[11px]">
                    <span class="text-emerald-700">Tautan Langsung Reset (Development):</span>
                    <a href="{{ session('demo_reset_url') }}" class="block mt-1 font-bold text-[#00A3E0] hover:underline break-all">
                        Klik di sini untuk membuat password baru &rarr;
                    </a>
                </div>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
            <ul class="list-disc list-inside space-y-0.5 text-[11px] text-rose-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                    </svg>
                </div>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="Masukkan alamat email"
                    class="w-full pl-11 pr-4 py-2.5 sm:py-3 bg-white border @error('email') border-rose-500 @else border-[#DCE8F3] @enderror rounded-xl text-slate-800 placeholder-slate-400 text-sm focus:outline-none focus:ring-2 focus:ring-[#00A3E0] focus:border-transparent transition"
                >
            </div>
        </div>

        <button
            type="submit"
            class="w-full py-2.5 sm:py-3 px-4 bg-[#00A3E0] hover:bg-[#0077B8] active:scale-[0.99] text-white font-bold rounded-xl shadow-md shadow-[#00A3E0]/25 transition duration-150 flex items-center justify-center space-x-2"
        >
            <span>Kirim Link Reset</span>
            <svg class="w-4 h-4 ml-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </button>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-500 hover:text-[#00A3E0] inline-flex items-center space-x-1.5 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Kembali ke Login</span>
            </a>
        </div>
    </form>

    <!-- Footer Divider Sesuai Referensi -->
    <div class="relative flex py-5 items-center mt-3">
        <div class="flex-grow border-t border-[#DCE8F3]"></div>
        <span class="flex-shrink mx-3 text-[10px] tracking-wider text-slate-400 font-medium">QC VANBELT &bull; PT. Seiwa Indonesia</span>
        <div class="flex-grow border-t border-[#DCE8F3]"></div>
    </div>
</div>
@endsection
