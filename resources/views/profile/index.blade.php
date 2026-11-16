@extends('layouts.app')

@section('title', __('Profile') . ' - QC VANBELT')
@section('page_title', __('Profile & Akun Pengguna'))
@section('page_subtitle', __('Kelola foto profil, nama pengguna, email (Gmail), kata sandi, dan aktivitas akun Anda.'))

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center space-x-3 text-emerald-800 text-xs font-semibold shadow-sm animate-fade-in">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs font-semibold shadow-sm space-y-1">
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

    <!-- Hero Profile Summary Banner -->
    <div class="bg-gradient-to-br from-slate-900 via-navy-900 to-blue-950 text-white rounded-2xl border border-slate-800 p-6 sm:p-7 shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="relative flex-shrink-0">
                    @if($user->profile_photo_url)
                        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shadow-lg shadow-blue-500/20 border-2 border-blue-400/50">
                    @else
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-white font-black text-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 border border-blue-400/40">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                    @endif
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-slate-900" title="{{ __('Online') }}"></span>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-xl sm:text-2xl font-black text-white !text-white tracking-tight" style="color: #ffffff !important;">{{ $user->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' }}">
                            {{ $user->isAdmin() ? __('Administrator') : __('Inspector QC') }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/30">
                            {{ $user->isActive() ? __('Akun Aktif') : __('Nonaktif') }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-300 mt-1.5 font-mono flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ $user->email }}</span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 lg:pt-0 border-t lg:border-t-0 lg:border-l border-slate-800 lg:pl-6 text-xs">
                <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Inspeksi') }}</span>
                    <span class="font-black text-white text-sm block mt-0.5">{{ number_format($user->isAdmin() ? $createdInspectionCount : $inspectionCount) }}</span>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Status Sandi') }}</span>
                    <span class="font-bold text-emerald-400 text-xs flex items-center gap-1 mt-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        {{ __('Terenkripsi') }}
                    </span>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Terakhir Login') }}</span>
                    <span class="font-bold text-slate-100 text-[11px] block mt-1 truncate">
                        {{ $user->last_login_at ? $user->last_login_at->format('d M Y, H:i') : __('Sesi Ini') }}
                    </span>
                </div>
                <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                    <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Bergabung') }}</span>
                    <span class="font-bold text-slate-100 text-[11px] block mt-1 truncate">
                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Edit Profile + Ganti Password -->
        <div class="lg:col-span-2 space-y-6">

            <!-- CARD 1: EDIT PROFILE (Foto, Nama Pengguna, Email/Gmail) -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold border border-blue-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">{{ __('Edit Data Profile & Akun') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Perbarui foto profil, nama pengguna, dan alamat email (Gmail) akun Anda.') }}</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-200">
                        {{ __('Identitas') }}
                    </span>
                </div>

                <form action="{{ route('settings.update-profile') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6"
                      onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '<span>{{ __('Menyimpan...') }}</span>';">
                    @csrf
                    @method('PUT')

                    <!-- 1. Ganti Foto Profile -->
                    <div>
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-3">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-extrabold mr-1.5">1</span>
                            {{ __('Foto Profile Akun') }}
                        </label>
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="relative flex-shrink-0 w-20 h-20">
                                @if($user->profile_photo_url)
                                    <img id="profilePhotoPreview" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                         class="w-20 h-20 rounded-2xl object-cover border-2 border-white shadow-md">
                                    <div id="profileInitialsFallback" class="hidden w-20 h-20 rounded-2xl bg-gradient-to-br from-navy-900 to-blue-700 text-white font-black text-2xl items-center justify-center shadow-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                @else
                                    <img id="profilePhotoPreview" src="" alt="{{ $user->name }}"
                                         class="hidden w-20 h-20 rounded-2xl object-cover border-2 border-white shadow-md">
                                    <div id="profileInitialsFallback" class="flex w-20 h-20 rounded-2xl bg-gradient-to-br from-navy-900 to-blue-700 text-white font-black text-2xl items-center justify-center shadow-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 space-y-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label for="profilePhotoInput" class="btn-primary cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                        </svg>
                                        <span>{{ __('Pilih Foto Baru') }}</span>
                                    </label>
                                    <input type="file" name="profile_photo" id="profilePhotoInput"
                                           accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="previewProfilePhoto(event)">

                                    @if($user->profile_photo_url)
                                        <label class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold cursor-pointer transition">
                                            <input type="checkbox" name="remove_photo" value="1" class="rounded text-rose-600 focus:ring-rose-500 accent-rose-600">
                                            <span>{{ __('Hapus Foto') }}</span>
                                        </label>
                                    @endif

                                    <span id="selectedPhotoName" class="text-xs text-blue-600 font-semibold hidden"></span>
                                </div>
                                <p class="text-[11px] text-slate-500">
                                    {{ __('Format didukung:') }} <span class="font-semibold text-slate-700">JPG, PNG, WEBP</span> • {{ __('Maks.') }} <span class="font-semibold text-slate-700">2 MB</span> • {{ __('Rasio 1:1 disarankan.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Nama Pengguna & Email / Gmail -->
                    <div class="pt-4 border-t border-slate-100">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-3">
                            <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-blue-100 text-blue-700 text-[10px] font-extrabold mr-1.5">2</span>
                            {{ __('Informasi Pengguna') }}
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="profileName" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Nama Pengguna') }} <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="profileName" name="name" value="{{ old('name', $user->name) }}" required maxlength="100"
                                       class="input-custom @error('name') !border-rose-400 !bg-rose-50/40 @enderror"
                                       placeholder="{{ __('Masukkan nama pengguna') }}">
                                @error('name')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="profileEmail" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    {{ __('Alamat Email (Gmail)') }} <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" id="profileEmail" name="email" value="{{ old('email', $user->email) }}" required maxlength="150"
                                       class="input-custom @error('email') !border-rose-400 !bg-rose-50/40 @enderror"
                                       placeholder="nama@gmail.com">
                                @error('email')
                                    <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Submit Profile -->
                    <div class="flex items-center justify-between pt-4 border-t border-slate-100">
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
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between gap-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold border border-amber-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">{{ __('Keamanan & Ganti Password') }}</h2>
                            <p class="text-xs text-slate-500">{{ __('Gunakan kombinasi kata sandi minimal 6 karakter untuk menjaga keamanan akun.') }}</p>
                        </div>
                    </div>
                    <span class="hidden sm:inline-flex px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ __('Terenkripsi') }}
                    </span>
                </div>

                <form action="{{ route('settings.update-password') }}" method="POST" class="p-6 space-y-5"
                      onsubmit="const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerHTML = '<span>{{ __('Memperbarui...') }}</span>';">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label for="currentPassword" class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Password Saat Ini') }} <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" id="currentPassword" name="current_password" required autocomplete="current-password"
                                       class="input-custom pr-9 @error('current_password') !border-rose-400 !bg-rose-50/40 @enderror"
                                       placeholder="••••••••">
                                <button type="button" onclick="togglePasswordVisibility('currentPassword', this)"
                                        class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 cursor-pointer" tabindex="-1">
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
                                       class="input-custom pr-9 @error('password') !border-rose-400 !bg-rose-50/40 @enderror"
                                       placeholder="{{ __('Min. 6 karakter') }}">
                                <button type="button" onclick="togglePasswordVisibility('newPassword', this)"
                                        class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 cursor-pointer" tabindex="-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <div class="mt-1.5 flex items-center gap-2">
                                <div class="flex-1 h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div id="passwordStrengthBar" class="h-full w-0 transition-all duration-300 rounded-full bg-slate-300"></div>
                                </div>
                                <span id="passwordStrengthText" class="text-[10px] font-semibold text-slate-400"></span>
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
                                       class="input-custom pr-9"
                                       placeholder="{{ __('Ulangi password baru') }}">
                                <button type="button" onclick="togglePasswordVisibility('confirmPassword', this)"
                                        class="absolute right-2.5 top-2 text-slate-400 hover:text-slate-600 cursor-pointer" tabindex="-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                            <p id="passwordMatchText" class="text-[10px] font-semibold mt-1.5 hidden"></p>
                        </div>
                    </div>

                    <div class="flex items-center justify-end pt-3 border-t border-slate-100">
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

        <!-- Right Col: Fitur Lainnya (Preferensi Cepat, Info Akun, Aktivitas Terbaru) -->
        <div class="space-y-6">

            <!-- CARD 3: Preferensi Cepat & Pengaturan -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('Bahasa & Preferensi') }}</h3>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 uppercase">
                        {{ strtoupper(app()->getLocale()) }}
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-2">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'id' ? 'border-blue-600 bg-blue-50/70 text-blue-700 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block">🇮🇩</span>
                        <span class="text-[11px]">ID</span>
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'en' ? 'border-blue-600 bg-blue-50/70 text-blue-700 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block">🇬🇧</span>
                        <span class="text-[11px]">EN</span>
                    </a>
                    <a href="{{ route('locale.switch', 'ja') }}"
                       class="p-2.5 rounded-xl border text-center transition {{ app()->getLocale() === 'ja' ? 'border-blue-600 bg-blue-50/70 text-blue-700 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600 font-medium' }}">
                        <span class="text-base block">🇯🇵</span>
                        <span class="text-[11px]">JA</span>
                    </a>
                </div>

                <div class="space-y-2 pt-2 text-xs">
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Format Tanggal') }}</span>
                        <span class="font-bold text-slate-800 font-mono text-[11px]">{{ $preferences['date_format'] ?? 'd/m/Y' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5 border-b border-slate-100">
                        <span class="text-slate-500">{{ __('Format Waktu') }}</span>
                        <span class="font-bold text-slate-800 text-[11px]">{{ ($preferences['time_format'] ?? '24') === '24' ? '24 Jam' : '12 Jam' }}</span>
                    </div>
                    <div class="flex items-center justify-between py-1.5">
                        <span class="text-slate-500">{{ __('Toast Notifikasi') }}</span>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ !empty($preferences['toast_alert']) ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ !empty($preferences['toast_alert']) ? __('Aktif') : __('Nonaktif') }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('settings.index') }}" class="btn-outline w-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>{{ __('Pengaturan Lengkap') }}</span>
                </a>
            </div>

            <!-- CARD 4: Aktivitas Akun Terbaru -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wider">{{ __('Aktivitas Akun Terbaru') }}</h3>
                    @if($user->isAdmin())
                        <a href="{{ route('activities.index') }}" class="text-[11px] font-semibold text-blue-600 hover:underline">
                            {{ __('Semua') }} &rarr;
                        </a>
                    @endif
                </div>

                <div class="space-y-3">
                    @forelse($recentActivities as $act)
                        <div class="flex items-start gap-2.5 text-xs">
                            <span class="w-2 h-2 rounded-full bg-blue-500 mt-1.5 flex-shrink-0"></span>
                            <div class="flex-1 min-w-0">
                                <p class="text-slate-700 font-medium leading-snug break-words">{{ $act->description }}</p>
                                <span class="text-[10px] text-slate-400">{{ $act->created_at?->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-4">{{ __('Belum ada catatan aktivitas terbaru.') }}</p>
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
        btn.classList.toggle('text-blue-600', isPassword);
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
            txt.className = 'text-[10px] font-semibold text-rose-500';
        } else if (score === 2) {
            bar.style.width = '65%';
            bar.className = 'h-full transition-all duration-300 rounded-full bg-amber-500';
            txt.textContent = '{{ __('Sedang') }}';
            txt.className = 'text-[10px] font-semibold text-amber-600';
        } else {
            bar.style.width = '100%';
            bar.className = 'h-full transition-all duration-300 rounded-full bg-emerald-500';
            txt.textContent = '{{ __('Kuat') }}';
            txt.className = 'text-[10px] font-semibold text-emerald-600';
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
            msg.className = 'text-[10px] font-semibold mt-1.5 text-emerald-600';
        } else {
            msg.textContent = '✕ {{ __('Password tidak cocok') }}';
            msg.className = 'text-[10px] font-semibold mt-1.5 text-rose-600';
        }
    }
</script>
@endsection
