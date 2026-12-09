{{--
    File: resources/views/profile/index.blade.php
    Fungsi: Halaman utama modul profile
    Deskripsi: Menampilkan dashboard profil akun pengguna yang elegan, rapi, dan presisi sesuai identitas visual resmi SEIWA.
--}}
@extends('layouts.app')

@section('title', __('Profile') . ' - QC VANBELT')
@section('page_title', __('Profile & Akun Pengguna'))
@section('page_subtitle', __('Kelola foto profil, informasi akun, keamanan kata sandi, dan preferensi sistem Anda.'))

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center space-x-3 text-emerald-800 text-xs font-semibold shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl flex items-center space-x-3 text-rose-800 text-xs font-semibold shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs font-semibold shadow-sm space-y-1 animate-fade-in">
            <div class="flex items-center space-x-2 font-bold text-rose-900">
                <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ __('Terdapat kesalahan pengisian data:') }}</span>
            </div>
            <ul class="list-disc list-inside pl-5 font-normal text-rose-700">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Profile Summary Banner (Official SEIWA Deep Blue to Cyan Gradient) -->
    <div class="card-animate stagger-1 bg-gradient-to-r from-[#003B64] via-[#005B94] to-[#007BBF] text-white rounded-2xl p-6 sm:p-7 shadow-xl relative overflow-hidden border border-[#005B94]/40">
        <div class="absolute -right-12 -bottom-12 w-72 h-72 bg-[#00A3E0]/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-10 top-4 w-32 h-32 rounded-full border-[14px] border-white/5 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left: Avatar + Identity -->
            <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                <div class="relative flex-shrink-0">
                    @if($user->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shadow-lg ring-4 ring-white/20">
                    @else
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-[#00A3E0] to-[#005B94] text-white font-black text-2xl flex items-center justify-center shadow-lg ring-4 ring-white/20">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-[#003B64]" title="{{ __('Online') }}"></span>
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-amber-400/20 text-amber-200 border border-amber-300/30' : 'bg-emerald-400/20 text-emerald-200 border border-emerald-300/30' }}">
                            {{ $user->isAdmin() ? __('Administrator') : __('Inspector QC') }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#00A3E0]/30 text-sky-100 border border-[#38BDF8]/40">
                            {{ $user->isActive() ? __('Akun Aktif') : __('Nonaktif') }}
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-white !text-white tracking-tight truncate" style="color: #ffffff !important;">{{ $user->name }}</h2>
                    <p class="text-xs text-sky-100/85 mt-1 font-mono flex items-center gap-1.5 truncate">
                        <svg class="w-3.5 h-3.5 text-sky-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="truncate">{{ $user->email }}</span>
                    </p>
                </div>
            </div>

            <!-- Right: Precision Account Stat Pills -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-white/15 lg:pl-6 flex-shrink-0">
                <div class="px-3.5 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15">
                    <span class="text-sky-200 text-[9px] uppercase font-bold tracking-wider block">{{ __('Inspeksi') }}</span>
                    <span class="font-black text-white text-base block mt-0.5">{{ number_format($user->isAdmin() ? $createdInspectionCount : $inspectionCount) }}</span>
                </div>
                <div class="px-3.5 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15">
                    <span class="text-sky-200 text-[9px] uppercase font-bold tracking-wider block">{{ __('Status Sandi') }}</span>
                    <span class="font-bold text-emerald-300 text-xs flex items-center gap-1.5 mt-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        {{ __('Terenkripsi') }}
                    </span>
                </div>
                <div class="px-3.5 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15">
                    <span class="text-sky-200 text-[9px] uppercase font-bold tracking-wider block">{{ __('Terakhir Login') }}</span>
                    <span class="font-bold text-white text-[11px] block mt-1.5 truncate">
                        {{ $user->last_login_at ? format_app_datetime($user->last_login_at) : __('Sesi Ini') }}
                    </span>
                </div>
                <div class="px-3.5 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm border border-white/15">
                    <span class="text-sky-200 text-[9px] uppercase font-bold tracking-wider block">{{ __('Bergabung') }}</span>
                    <span class="font-bold text-white text-[11px] block mt-1.5 truncate">
                        {{ $user->created_at ? format_app_date($user->created_at) : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main 12-Col Precision Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- Left 8 Cols: Edit Profile + Ganti Password -->
        <div class="lg:col-span-8 space-y-6">

            <!-- CARD 1: EDIT PROFILE -->
            <div class="card-animate stagger-2 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#005B94] flex items-center justify-center border border-sky-200/70 flex-shrink-0">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Edit Data Profile & Akun') }}</h2>
                            <p class="text-[11px] text-slate-500">{{ __('Perbarui foto profil, nama pengguna, dan alamat email akun Anda.') }}</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-[#005B94] border border-sky-200">
                        {{ __('Identitas') }}
                    </span>
                </div>

                <form action="{{ route('settings.update-profile') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- 1. Foto Profile -->
                    <div>
                        <label class="flex items-center text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-3">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-sky-100 text-[#005B94] text-[10px] font-extrabold mr-2">1</span>
                            {{ __('Foto Profile Akun') }}
                        </label>

                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="relative flex-shrink-0 w-20 h-20 mx-auto sm:mx-0">
                                @if($user->profile_photo_url)
                                    <img id="profilePhotoPreview" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                         class="w-20 h-20 rounded-2xl object-cover border-2 border-white shadow-md">
                                    <div id="profileInitialsFallback" class="hidden w-20 h-20 rounded-2xl bg-gradient-to-br from-[#003B64] to-[#00A3E0] text-white font-black text-2xl items-center justify-center shadow-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                @else
                                    <img id="profilePhotoPreview" src="" alt="{{ $user->name }}"
                                         class="hidden w-20 h-20 rounded-2xl object-cover border-2 border-white shadow-md">
                                    <div id="profileInitialsFallback" class="flex w-20 h-20 rounded-2xl bg-gradient-to-br from-[#003B64] to-[#00A3E0] text-white font-black text-2xl items-center justify-center shadow-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 space-y-2.5 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2.5">
                                    <label for="profilePhotoInput" class="btn-primary cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>{{ __('Pilih Foto Baru') }}</span>
                                    </label>
                                    <input type="file" name="profile_photo" id="profilePhotoInput"
                                           accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="previewProfilePhoto(event)">

                                    @if($user->profile_photo_url)
                                        <label class="inline-flex items-center gap-2 h-9 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold cursor-pointer transition">
                                            <input type="checkbox" name="remove_photo" value="1" class="rounded text-rose-600 focus:ring-rose-500 accent-rose-600">
                                            <span>{{ __('Hapus Foto') }}</span>
                                        </label>
                                    @endif

                                    <span id="selectedPhotoName" class="text-xs text-[#00A3E0] font-semibold hidden"></span>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    {{ __('Format didukung:') }} <span class="font-semibold text-slate-700">JPG, PNG, WEBP</span> &bull; {{ __('Maks.') }} <span class="font-semibold text-slate-700">2 MB</span> &bull; {{ __('Rasio 1:1 disarankan.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Informasi Pengguna -->
                    <div class="pt-5 border-t border-slate-100">
                        <label class="flex items-center text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-3">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-sky-100 text-[#005B94] text-[10px] font-extrabold mr-2">2</span>
                            {{ __('Informasi Pengguna') }}
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="profileName" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Nama Pengguna') }} <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <input type="text" id="profileName" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                                           class="w-full h-10 pl-10 pr-3.5 bg-slate-50 border @error('name') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0]/20 focus:border-[#00A3E0] transition"
                                           placeholder="{{ __('Masukkan nama pengguna') }}">
                                </div>
                                @error('name')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="profileEmail" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Alamat Email (Gmail)') }} <span class="text-rose-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <input type="email" id="profileEmail" name="email" value="{{ old('email', $user->email) }}" required maxlength="150"
                                           class="w-full h-10 pl-10 pr-3.5 bg-slate-50 border @error('email') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0]/20 focus:border-[#00A3E0] transition"
                                           placeholder="nama@gmail.com">
                                </div>
                                @error('email')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Profile -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-slate-100">
                        <span class="text-[11px] text-slate-400">
                            {{ __('Perubahan langsung tersinkron ke seluruh sistem.') }}
                        </span>
                        <button type="submit" class="btn-secondary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ __('Simpan Perubahan Profile') }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- CARD 2: KEAMANAN & GANTI PASSWORD -->
            <div class="card-animate stagger-3 bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/70 flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center border border-amber-200/70 flex-shrink-0">
                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">{{ __('Keamanan & Ganti Password') }}</h2>
                            <p class="text-[11px] text-slate-500">{{ __('Gunakan kombinasi kata sandi minimal 6 karakter untuk menjaga keamanan akun.') }}</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ __('Terenkripsi') }}
                    </span>
                </div>

                <form action="{{ route('settings.update-password') }}" method="POST" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                        <div>
                            <label for="currentPassword" class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Password Saat Ini') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="currentPassword" name="current_password" required autocomplete="current-password"
                                       class="w-full h-10 pl-3.5 pr-10 bg-slate-50 border @error('current_password') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0]/20 focus:border-[#00A3E0] transition"
                                       placeholder="••••••••">
                                <button type="button" onclick="togglePasswordVisibility('currentPassword', this)"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#00A3E0] cursor-pointer transition" tabindex="-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="newPassword" class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Password Baru') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="newPassword" name="password" required minlength="6" autocomplete="new-password"
                                       oninput="checkPasswordStrength()"
                                       class="w-full h-10 pl-3.5 pr-10 bg-slate-50 border @error('password') border-rose-400 bg-rose-50/40 @else border-slate-200 @enderror rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0]/20 focus:border-[#00A3E0] transition"
                                       placeholder="{{ __('Min. 6 karakter') }}">
                                <button type="button" onclick="togglePasswordVisibility('newPassword', this)"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#00A3E0] cursor-pointer transition" tabindex="-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <div class="mt-2 flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div id="passwordStrengthBar" class="h-full w-0 transition-all duration-300 rounded-full bg-slate-300"></div>
                                </div>
                                <span id="passwordStrengthText" class="text-[10px] font-semibold text-slate-400 min-w-[40px] text-right"></span>
                            </div>
                            @error('password')
                                <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="confirmPassword" class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Konfirmasi Password Baru') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="confirmPassword" name="password_confirmation" required minlength="6" autocomplete="new-password"
                                       oninput="checkPasswordMatch()"
                                       class="w-full h-10 pl-3.5 pr-10 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0]/20 focus:border-[#00A3E0] transition"
                                       placeholder="{{ __('Ulangi password baru') }}">
                                <button type="button" onclick="togglePasswordVisibility('confirmPassword', this)"
                                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-[#00A3E0] cursor-pointer transition" tabindex="-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <p id="passwordMatchText" class="text-[10px] font-semibold mt-2 hidden"></p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                        <button type="submit" class="btn-primary">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                            </svg>
                            <span>{{ __('Perbarui Password') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right 4 Cols: Preferensi Cepat & Timeline Aktivitas -->
        <div class="lg:col-span-4 space-y-6">

            <!-- CARD 3: Bahasa & Preferensi -->
            <div class="card-animate stagger-3 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">{{ __('Bahasa & Preferensi') }}</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 text-[#005B94] border border-sky-200 uppercase">
                        {{ strtoupper(app()->getLocale()) }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'id' ? 'border-[#00A3E0] bg-sky-50 text-[#005B94] font-bold shadow-sm' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block leading-none mb-1">🇮🇩</span>
                        <span class="text-[11px]">ID</span>
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'en' ? 'border-[#00A3E0] bg-sky-50 text-[#005B94] font-bold shadow-sm' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block leading-none mb-1">🇬🇧</span>
                        <span class="text-[11px]">EN</span>
                    </a>
                    <a href="{{ route('locale.switch', 'ja') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'ja' ? 'border-[#00A3E0] bg-sky-50 text-[#005B94] font-bold shadow-sm' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block leading-none mb-1">🇯🇵</span>
                        <span class="text-[11px]">JA</span>
                    </a>
                </div>

                <div class="space-y-2 pt-1 text-xs">
                    <div class="flex items-center justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">{{ __('Format Tanggal') }}</span>
                        <span class="font-bold text-slate-800 font-mono text-[11px] bg-slate-100 px-2 py-0.5 rounded">{{ $preferences['date_format'] ?? 'd/m/Y' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-100">
                        <span class="text-slate-500 font-medium">{{ __('Format Waktu') }}</span>
                        <span class="font-bold text-slate-800 text-[11px]">{{ ($preferences['time_format'] ?? '24') === '24' ? '24 Jam' : '12 Jam' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-slate-500 font-medium">{{ __('Toast Notifikasi') }}</span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ !empty($preferences['toast_alert']) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ !empty($preferences['toast_alert']) ? __('Aktif') : __('Nonaktif') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('settings.index') }}" class="btn-outline w-full justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ __('Pengaturan Lengkap') }}</span>
                </a>
            </div>

            <!-- CARD 4: Aktivitas Akun Terbaru -->
            <div class="card-animate stagger-4 bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">{{ __('Aktivitas Akun Terbaru') }}</h3>
                    @if($user->isAdmin())
                        <a href="{{ route('activities.index') }}" class="text-[11px] font-bold text-[#005B94] hover:text-[#00A3E0] transition">
                            {{ __('Semua') }} &rarr;
                        </a>
                    @endif
                </div>

                <div class="relative pl-4 space-y-4 before:content-[''] before:absolute before:left-[5px] before:top-2 before:bottom-2 before:w-px before:bg-slate-200">
                    @forelse($recentActivities as $act)
                        <div class="relative text-xs">
                            <span class="absolute -left-4 top-1.5 w-2.5 h-2.5 rounded-full bg-[#00A3E0] ring-4 ring-white"></span>
                            <p class="text-slate-700 font-medium leading-snug break-words">{{ $act->description }}</p>
                            <span class="text-[10px] text-slate-400 font-medium block mt-0.5">{{ $act->created_at?->diffForHumans() }}</span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4 -ml-4">{{ __('Belum ada catatan aktivitas terbaru.') }}</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function previewProfilePhoto(event) {
        const input = event.target;
        const preview = document.getElementById('profilePhotoPreview');
        const fallback = document.getElementById('profileInitialsFallback');
        const nameSpan = document.getElementById('selectedPhotoName');

        if (input.files && input.files[0]) {
            const file = input.files[0];
            if (nameSpan) {
                nameSpan.textContent = file.name;
                nameSpan.classList.remove('hidden');
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                if (fallback) {
                    fallback.classList.add('hidden');
                    fallback.classList.remove('flex');
                }
            };
            reader.readAsDataURL(file);
        }
    }

    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.classList.toggle('text-[#00A3E0]', isPassword);
        btn.classList.toggle('text-slate-400', !isPassword);
    }

    function checkPasswordStrength() {
        const val = document.getElementById('newPassword').value;
        const bar = document.getElementById('passwordStrengthBar');
        const txt = document.getElementById('passwordStrengthText');
        if (!val) {
            bar.style.width = '0%';
            txt.textContent = '';
            return;
        }
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        if (score <= 1) {
            bar.style.width = '30%';
            bar.className = 'h-full transition-all duration-300 rounded-full bg-rose-500';
            txt.textContent = '{{ __('Lemah') }}';
            txt.className = 'text-[10px] font-semibold text-rose-500 min-w-[40px] text-right';
        } else if (score === 2) {
            bar.style.width = '65%';
            bar.className = 'h-full transition-all duration-300 rounded-full bg-amber-500';
            txt.textContent = '{{ __('Sedang') }}';
            txt.className = 'text-[10px] font-semibold text-amber-600 min-w-[40px] text-right';
        } else {
            bar.style.width = '100%';
            bar.className = 'h-full transition-all duration-300 rounded-full bg-emerald-500';
            txt.textContent = '{{ __('Kuat') }}';
            txt.className = 'text-[10px] font-semibold text-emerald-600 min-w-[40px] text-right';
        }
        checkPasswordMatch();
    }

    function checkPasswordMatch() {
        const pass = document.getElementById('newPassword').value;
        const conf = document.getElementById('confirmPassword').value;
        const msg = document.getElementById('passwordMatchText');
        if (!conf) {
            msg.classList.add('hidden');
            return;
        }
        msg.classList.remove('hidden');
        if (pass === conf) {
            msg.textContent = '✓ {{ __('Password cocok') }}';
            msg.className = 'text-[10px] font-semibold mt-2 text-emerald-600';
        } else {
            msg.textContent = '✕ {{ __('Password tidak cocok') }}';
            msg.className = 'text-[10px] font-semibold mt-2 text-rose-600';
        }
    }
</script>
@endsection
