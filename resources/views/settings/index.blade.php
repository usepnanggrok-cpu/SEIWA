{{--
    File: resources/views/settings/index.blade.php
    Fungsi: Halaman utama modul settings
    Deskripsi: Menampilkan antarmuka daftar data, filter pencarian, dan ringkasan informasi modul settings.
--}}
@extends('layouts.app')

@section('title', __('Pengaturan') . ' - QC VANBELT')
@section('page_title', __('Pengaturan & Preferensi'))
@section('page_subtitle', __('Konfigurasi bahasa antarmuka, format regional, dan preferensi sistem QC.'))

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">

        @if(session('success'))
            <div
                class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center space-x-3 text-emerald-800 text-xs font-semibold shadow-sm animate-fade-in">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div
                class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs font-semibold shadow-sm space-y-1">
                <div class="flex items-center space-x-2 font-bold text-rose-900">
                    <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Terdapat kesalahan pengisian data:</span>
                </div>
                <ul class="list-disc list-inside pl-5 font-normal text-rose-700">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KARTU DATA PROFIL PENGGUNA (RINGKASAN DATA AKUN SAAT INI) -->
        <div
            class="bg-gradient-to-br from-slate-900 via-navy-900 to-slate-900 text-white rounded-2xl border border-slate-800 p-6 sm:p-7 shadow-xl relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-56 h-56 bg-blue-600/10 rounded-full blur-3xl pointer-events-none">
            </div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="flex items-center space-x-4">
                    <div class="relative flex-shrink-0">
                        @if($user->profile_photo_url)
                            <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}"
                                class="w-16 h-16 rounded-2xl object-cover shadow-lg shadow-blue-500/20 border-2 border-blue-400/50">
                        @else
                            <div
                                class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-black text-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 border border-blue-400/40">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                        @endif
                        <span
                            class="absolute -bottom-1 -right-1 w-4 h-4 rounded-full bg-emerald-500 border-2 border-slate-900"
                            title="{{ __('Online') }}"></span>
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-black text-white !text-white tracking-tight"
                                style="color: #ffffff !important;">{{ $user->name }}</h2>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-amber-500/20 text-amber-300 border border-amber-400/30' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' }}">
                                {{ $user->isAdmin() ? __('Administrator') : __('Inspector QC') }}
                            </span>
                            <span
                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-blue-500/20 text-blue-300 border border-blue-400/30">
                                {{ $user->isActive() ? __('Online') : __('Nonaktif') }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-300 mt-1 font-mono flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ $user->email }}</span>
                        </p>
                    </div>
                </div>

                <!-- Detail Data Pengguna -->
                <div
                    class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-4 md:pt-0 border-t md:border-t-0 md:border-l border-slate-800 md:pl-6 text-xs">
                    <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                        <span
                            class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Username / Nama:') }}</span>
                        <span class="font-bold text-slate-100 text-xs truncate block mt-0.5">{{ $user->name }}</span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60">
                        <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Status Sandi:') }}</span>
                        <span class="font-bold text-emerald-400 text-xs flex items-center gap-1 mt-0.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            {{ __('Terenkripsi') }}
                        </span>
                    </div>
                    <div class="p-2.5 rounded-xl bg-slate-800/60 border border-slate-700/60 col-span-2 sm:col-span-1">
                        <span class="text-slate-400 text-[9px] uppercase font-bold block">{{ __('Terakhir Login:') }}</span>
                        <span class="font-bold text-slate-100 text-xs block mt-0.5 truncate">
                            {{ $user->last_login_at ? format_app_datetime($user->last_login_at) : __('Sesi Ini') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- PENGATURAN BAHASA & PREFERENSI SISTEM -->
        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/60 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-50 text-[#00A3E0] flex items-center justify-center font-bold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">{{ __('Pengaturan Bahasa & Preferensi Aplikasi') }}
                        </h2>
                        <p class="text-xs text-slate-500">
                            {{ __('Sesuaikan bahasa antarmuka, format tanggal-waktu, suara peringatan, dan tampilan kerja Anda.') }}
                        </p>
                    </div>
                </div>
                <span
                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-sky-50 text-[#005B94] border border-sky-200">
                    {{ __('Pengaturan') }}
                </span>
            </div>

            <form action="{{ route('settings.update-preferences') }}" method="POST" class="p-6 sm:p-7 space-y-6">
                @csrf
                @method('PUT')

                <!-- SECTION: PILIHAN BAHASA -->
                <div>
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                        {{ __('Bahasa Antarmuka (Interface Language)') }} <span class="text-rose-500">*</span>
                    </label>
                    <p class="text-xs text-slate-500 mb-3">
                        {{ __('Pilih bahasa untuk label navigasi, status inspeksi, dan pesan sistem.') }}</p>

                    <input type="hidden" name="language" id="selectedLanguageInput" value="{{ $preferences['language'] ?? app()->getLocale() }}">

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- Indonesia -->
                        <div onclick="selectLanguageOption('id')" id="langCard_id"
                            class="lang-option cursor-pointer relative flex items-center p-3.5 rounded-xl border-2 transition {{ ($preferences['language'] ?? app()->getLocale()) === 'id' ? 'border-blue-600 bg-blue-50/50 shadow-sm ring-2 ring-blue-500/20' : 'border-slate-200 hover:border-blue-300 bg-white hover:bg-slate-50' }}">
                            <span class="text-2xl mr-3">🇮🇩</span>
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-900">{{ __('Bahasa Indonesia') }}</span>
                                <span class="block text-[10px] text-slate-500">{{ __('Bawaan Pabrik (PT. Seiwa)') }}</span>
                            </div>
                            <span class="check-icon {{ ($preferences['language'] ?? app()->getLocale()) === 'id' ? '' : 'hidden' }}">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>

                        <!-- English -->
                        <div onclick="selectLanguageOption('en')" id="langCard_en"
                            class="lang-option cursor-pointer relative flex items-center p-3.5 rounded-xl border-2 transition {{ ($preferences['language'] ?? app()->getLocale()) === 'en' ? 'border-blue-600 bg-blue-50/50 shadow-sm ring-2 ring-blue-500/20' : 'border-slate-200 hover:border-blue-300 bg-white hover:bg-slate-50' }}">
                            <span class="text-2xl mr-3">🇬🇧</span>
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-900">{{ __('English') }}</span>
                                <span class="block text-[10px] text-slate-500">{{ __('International Standard') }}</span>
                            </div>
                            <span class="check-icon {{ ($preferences['language'] ?? app()->getLocale()) === 'en' ? '' : 'hidden' }}">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>

                        <!-- Japanese -->
                        <div onclick="selectLanguageOption('ja')" id="langCard_ja"
                            class="lang-option cursor-pointer relative flex items-center p-3.5 rounded-xl border-2 transition {{ ($preferences['language'] ?? app()->getLocale()) === 'ja' ? 'border-blue-600 bg-blue-50/50 shadow-sm ring-2 ring-blue-500/20' : 'border-slate-200 hover:border-blue-300 bg-white hover:bg-slate-50' }}">
                            <span class="text-2xl mr-3">🇯🇵</span>
                            <div class="flex-1">
                                <span class="block text-xs font-bold text-slate-900">{{ __('日本語 (Japanese)') }}</span>
                                <span class="block text-[10px] text-slate-500">{{ __('Kantor Pusat SEIWA') }}</span>
                            </div>
                            <span class="check-icon {{ ($preferences['language'] ?? app()->getLocale()) === 'ja' ? '' : 'hidden' }}">
                                <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- SECTION: FORMAT REGIONAL (TANGGAL & WAKTU) -->
                <div class="pt-4 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Format Tampilan Tanggal') }}
                            </label>
                            <select name="date_format" class="select-custom text-xs">
                                <option value="d/m/Y" {{ ($preferences['date_format'] ?? 'd/m/Y') === 'd/m/Y' ? 'selected' : '' }}>DD/MM/YYYY (Contoh: 09/11/2026)</option>
                                <option value="Y-m-d" {{ ($preferences['date_format'] ?? 'd/m/Y') === 'Y-m-d' ? 'selected' : '' }}>YYYY-MM-DD (ISO 8601: 2026-11-09)</option>
                                <option value="d M Y" {{ ($preferences['date_format'] ?? 'd/m/Y') === 'd M Y' ? 'selected' : '' }}>DD Mmm YYYY (Contoh: 09 Nov 2026)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                {{ __('Format Waktu (Jam)') }}
                            </label>
                            <select name="time_format" class="select-custom text-xs">
                                <option value="24" {{ ($preferences['time_format'] ?? '24') === '24' ? 'selected' : '' }}>
                                    {{ __('Format 24 Jam (20:30 WIB)') }}</option>
                                <option value="12" {{ ($preferences['time_format'] ?? '24') === '12' ? 'selected' : '' }}>
                                    {{ __('Format 12 Jam (08:30 PM)') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION: SUARA NOTIFIKASI & TAMPILAN KERJA -->
                <div class="pt-4 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">
                        {{ __('Preferensi Notifikasi & Workspace') }}
                    </label>

                    <div class="space-y-3">
                        <label
                            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/60 transition">
                            <div>
                                <div class="text-xs font-bold text-slate-800">
                                    {{ __('Suara Alarm Peringatan Cacat (Audio Alert)') }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ __('Bunyikan nada alert audio saat inspector mencatat barang berstatus Reject / Defect kritis.') }}
                                </div>
                            </div>
                            <input type="checkbox" name="sound_alert" value="1" {{ !empty($preferences['sound_alert']) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 accent-blue-600">
                        </label>

                        <label
                            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/80 cursor-pointer hover:bg-slate-100/60 transition">
                            <div>
                                <div class="text-xs font-bold text-slate-800">{{ __('Pop-up Toast Notifikasi Real-Time') }}
                                </div>
                                <div class="text-[11px] text-slate-500">
                                    {{ __('Tampilkan balon toast di pojok layar saat verifikasi disetujui / ditolak atau status kartu berubah.') }}
                                </div>
                            </div>
                            <input type="checkbox" name="toast_alert" value="1" {{ !empty($preferences['toast_alert']) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500 accent-blue-600">
                        </label>

                        <div
                            class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/80">
                            <div>
                                <div class="text-xs font-bold text-slate-800">
                                    {{ __('Kepadatan Baris Tabel (Table Density)') }}</div>
                                <div class="text-[11px] text-slate-500">
                                    {{ __('Atur kerapatan padding baris pada tabel data inspeksi & gudang.') }}</div>
                            </div>
                            <select name="table_density" class="select-custom !w-36 text-xs">
                                <option value="standard" {{ ($preferences['table_density'] ?? 'standard') === 'standard' ? 'selected' : '' }}>{{ __('Standar') }}</option>
                                <option value="compact" {{ ($preferences['table_density'] ?? 'standard') === 'compact' ? 'selected' : '' }}>{{ __('Kompak (Rapat)') }}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tombol Simpan Preferensi -->
                <div class="flex items-center justify-end pt-4 border-t border-slate-100">
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ __('Simpan Preferensi & Bahasa') }}</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 3. System Configuration Card (Admin Only) -->
        @if(Auth::user()->isAdmin())
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 bg-amber-50/30 flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-800">{{ __('Pengaturan Sistem QC & Tracking (Admin)') }}
                            </h2>
                            <p class="text-xs text-slate-500">
                                {{ __('Konfigurasi batas alarm toleransi Reject Rate untuk Dashboard Tracking V-Belt.') }}</p>
                        </div>
                    </div>
                    <span
                        class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-200/60 text-amber-900 border border-amber-300">
                        {{ __('Sistem Konfigurasi') }}
                    </span>
                </div>

                <form action="{{ route('settings.update-system') }}" method="POST" class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="max-w-md">
                        <label
                            class="block text-xs font-bold text-slate-700 mb-1">{{ __('Batas Maksimal Toleransi Reject Rate (%)') }}</label>
                        <p class="text-[11px] text-slate-500 mb-2">
                            {{ __('Jika persentase reject harian melebihi batas ini, sistem akan otomatis menampilkan peringatan visual merah di Dashboard Tracking V-Belt.') }}
                        </p>
                        <div class="flex items-center space-x-3">
                            <div class="relative w-40">
                                <input type="number" step="0.01" min="0.1" max="100" name="reject_rate_threshold"
                                    value="{{ old('reject_rate_threshold', $rejectRateThreshold ?? 3.0) }}" required
                                    class="w-full px-3.5 py-2 pr-8 text-xs font-bold text-slate-900 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-amber-500 transition">
                                <span class="absolute right-3 top-2 text-xs font-bold text-slate-500">%</span>
                            </div>
                            <span class="text-xs text-slate-500 font-medium">{{ __('(Default standar: 3.00%)') }}</span>
                        </div>
                    </div>

                    <div class="flex justify-start pt-2">
                        <button type="submit"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-md shadow-amber-600/20 transition flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ __('Simpan Pengaturan Toleransi') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        @endif

    </div>

    <script>
        function selectLanguageOption(lang) {
            const input = document.getElementById('selectedLanguageInput');
            if (input) input.value = lang;

            ['id', 'en', 'ja'].forEach(l => {
                const card = document.getElementById('langCard_' + l);
                if (!card) return;
                const icon = card.querySelector('.check-icon');
                if (l === lang) {
                    card.className = 'lang-option cursor-pointer relative flex items-center p-3.5 rounded-xl border-2 transition border-blue-600 bg-blue-50/50 shadow-sm ring-2 ring-blue-500/20';
                    if (icon) icon.classList.remove('hidden');
                } else {
                    card.className = 'lang-option cursor-pointer relative flex items-center p-3.5 rounded-xl border-2 transition border-slate-200 hover:border-blue-300 bg-white hover:bg-slate-50';
                    if (icon) icon.classList.add('hidden');
                }
            });
        }
    </script>
@endsection