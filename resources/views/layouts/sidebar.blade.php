{{--
    File: resources/views/layouts/sidebar.blade.php
    Fungsi: Komponen layout: sidebar
    Deskripsi: Menyediakan elemen navigasi samping resmi SEIWA sesuai desain visual Image 3 (gradient cyan-blue, logo SEIWA putih, pill aktif cyan terang, gelombang bawah).
--}}
<!-- Mobile Drawer Backdrop -->
<div id="sidebarBackdrop" onclick="toggleSidebar()"
    class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden hidden transition-opacity backdrop-blur-sm"></div>

<!-- SIDEBAR -->
<aside id="mainSidebar"
    class="fixed top-0 left-0 bottom-0 w-64 text-white flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none border-r border-[#004B7A]/60 overflow-hidden"
    style="background: linear-gradient(180deg, #005B94 0%, #0066A6 45%, #004B7A 100%);">

    <!-- Brand Header (SEIWA White Logo & Subtitle matching Image 3) -->
    <div class="px-6 pt-6 pb-4 flex items-center justify-between flex-shrink-0">
        <div>
            <div class="flex items-center space-x-2">
                <img src="{{ asset('images/seiwa-logo-white.svg') }}" alt="SEIWA Logo" class="h-7 w-auto object-contain drop-shadow">
            </div>
            <div class="mt-2.5">
                <div class="text-sm font-extrabold tracking-wide text-white leading-tight">QC VANBELT</div>
                <div class="text-[11px] font-medium text-sky-100/90 tracking-normal">PT. Seiwa Indonesia</div>
            </div>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-white/80 hover:text-white p-1 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Profile Widget (Centered, Circular Avatar with Status indicator matching Image 3) -->
    <div class="px-6 py-4 text-center flex-shrink-0">
        <a href="{{ route('profile.index') }}" class="group block text-center"
            title="{{ __('Buka Profile & Akun Pengguna') }}">
            <div class="inline-block relative">
                @if(Auth::user()->profile_photo_url)
                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                        class="w-16 h-16 rounded-full object-cover border-2 border-white/90 shadow-md group-hover:scale-105 transition duration-200">
                @else
                    <div
                        class="w-16 h-16 rounded-full bg-white/15 text-white font-extrabold text-lg flex items-center justify-center border-2 border-white/90 shadow-md group-hover:scale-105 transition duration-200">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </div>
                @endif
                <span class="absolute bottom-0.5 right-0.5 w-3.5 h-3.5 bg-emerald-400 border-2 border-[#005B94] rounded-full shadow-sm"
                    title="{{ __('Online') }}"></span>
            </div>
            <div class="mt-2.5">
                <div class="text-sm font-bold text-white group-hover:text-sky-200 transition truncate max-w-[200px] mx-auto leading-tight">
                    {{ Auth::user()->name }}
                </div>
                <div class="text-xs text-sky-200/90 font-medium mt-0.5 truncate max-w-[200px] mx-auto">
                    {{ Auth::user()->isAdmin() ? __('Administrator') : __('Inspector QC') }}
                </div>
            </div>
        </a>
    </div>

    <!-- Navigation Scrollable Area -->
    <div class="flex flex-col flex-1 overflow-y-auto px-4 py-2 space-y-1 z-10">
        <!-- Dashboard (Image 3 active pill style: bright cyan #00A3E0, rounded-2xl) -->
        <a href="{{ route('dashboard') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('dashboard') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
            </svg>
            <span>{{ __('Dashboard') }}</span>
        </a>

        <!-- Papan Kanban -->
        <a href="{{ route('kanban.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('kanban.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
            </svg>
            <span>{{ __('Papan Kanban') }}</span>
        </a>

        <!-- Data Inspeksi -->
        <a href="{{ route('inspections.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('inspections.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span>{{ __('Data Inspeksi') }}</span>
        </a>

        <!-- Data Gudang -->
        <a href="{{ route('warehouse.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('warehouse.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>{{ __('Data Gudang') }}</span>
        </a>

        <!-- Data Reject -->
        <a href="{{ route('discarded-stocks.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('discarded-stocks.*') ? 'bg-rose-600 text-white shadow-lg shadow-rose-600/30' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0 text-rose-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>{{ __('Data Reject') }}</span>
        </a>

        <!-- Tracking Produksi -->
        <a href="{{ route('tracking.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('tracking.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>{{ __('Tracking Produksi') }}</span>
        </a>

        <!-- Notifikasi -->
        <a href="{{ route('notifications.index') }}"
            class="nav-link flex items-center justify-between px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('notifications.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <div class="flex items-center space-x-3">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span>{{ __('Notifikasi') }}</span>
            </div>
            @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                <span
                    class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-rose-500 text-white">{{ $unreadNotificationsCount }}</span>
            @endif
        </a>

        <!-- Profile -->
        <a href="{{ route('profile.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('profile.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>{{ __('Profile') }}</span>
        </a>

        <!-- Pengaturan -->
        <a href="{{ route('settings.index') }}"
            class="nav-link flex items-center space-x-3 px-4 py-2.5 rounded-2xl text-xs font-semibold {{ request()->routeIs('settings.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ __('Pengaturan') }}</span>
        </a>

        <!-- Administrasi (Admin only) -->
        @if(Auth::user()->isAdmin())
            <div class="pt-2">
                <span class="text-[10px] font-bold tracking-wider uppercase text-sky-200/70 px-4 pt-2 pb-1 block">{{ __('Administrasi') }}</span>

                <!-- Laporan -->
                <a href="{{ route('reports.index') }}"
                    class="nav-link flex items-center space-x-3 px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('reports.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('Laporan') }}</span>
                </a>

                <!-- Master Data -->
                <a href="{{ route('master.index') }}"
                    class="nav-link flex items-center space-x-3 px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('master.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>{{ __('Master Data') }}</span>
                </a>

                <!-- Pengguna -->
                <a href="{{ route('users.index') }}"
                    class="nav-link flex items-center space-x-3 px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('users.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>{{ __('Pengguna') }}</span>
                </a>

                <!-- Aktivitas Sistem -->
                <a href="{{ route('activities.index') }}"
                    class="nav-link flex items-center space-x-3 px-4 py-2 rounded-2xl text-xs font-semibold {{ request()->routeIs('activities.*') ? 'active-item' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __('Aktivitas Sistem') }}</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Decorative Taller Animated Bottom Waves -->
    <div class="relative w-full h-28 overflow-hidden flex-shrink-0 mt-auto select-none">
        <!-- Layer 1: Back Swell (Slow Reverse Wave) -->
        <svg class="sidebar-wave-back absolute bottom-0 left-0 w-[200%] h-28 pointer-events-none" viewBox="0 0 512 112" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path opacity="0.28" d="M0 44C42 18 84 62 128 38C172 14 214 58 256 44C298 18 340 62 384 38C428 14 470 58 512 44V112H0V44Z" fill="#38BDF8"/>
        </svg>

        <!-- Layer 2: Middle Ocean Wave -->
        <svg class="sidebar-wave-mid absolute bottom-0 left-0 w-[200%] h-24 pointer-events-none" viewBox="0 0 512 96" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path opacity="0.48" d="M0 36C48 16 80 54 128 36C176 18 208 54 256 36C304 16 336 54 384 36C432 18 464 54 512 36V96H0V36Z" fill="#00A3E0"/>
        </svg>

        <!-- Layer 3: Front Foreground Wave -->
        <svg class="sidebar-wave-front absolute bottom-0 left-0 w-[200%] h-20 pointer-events-none" viewBox="0 0 512 80" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path opacity="0.88" d="M0 32C44 48 84 18 128 32C172 46 212 18 256 32C300 48 340 18 384 32C428 46 468 18 512 32V80H0V32Z" fill="#00A3E0"/>
        </svg>

        <!-- Logout Action -->
        <div class="absolute inset-x-0 bottom-3 px-4 z-20">
            <form method="POST" action="{{ route('logout') }}" id="sidebarLogoutForm">
                @csrf
                <button type="button"
                    onclick="openLogoutModal()"
                    class="group w-full flex items-center space-x-2.5 text-white py-2 px-3 rounded-xl transition-all duration-300 text-xs font-semibold bg-[#002B49]/55 hover:bg-rose-600/85 backdrop-blur-[2px] active:scale-95 border border-white/15 hover:border-rose-400/50 shadow-sm">
                    <span class="w-6 h-6 rounded-lg bg-rose-500/30 group-hover:bg-white/20 text-rose-300 group-hover:text-white flex items-center justify-center transition-all duration-300">
                        <svg class="w-3.5 h-3.5 flex-shrink-0 transform rotate-180 group-hover:-translate-x-0.5 transition-transform duration-300 text-rose-300 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </span>
                    <span class="text-white font-bold tracking-wide">{{ __('Keluar Sistem') }}</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Modal Verifikasi 2 Langkah Sebelum Logout -->
<div id="logout2StepModal" class="fixed inset-0 z-50 hidden transition-opacity duration-300">
    <!-- Backdrop Blur Overlay -->
    <div class="fixed inset-0 bg-slate-950/70 backdrop-blur-sm transition-opacity" onclick="closeLogoutModal()"></div>

    <!-- Modal Dialog -->
    <div class="fixed inset-0 z-10 overflow-y-auto flex items-center justify-center p-4 sm:p-0">
        <div class="relative bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 transform transition-all duration-300 scale-95 opacity-0" id="logoutModalCard">
            <!-- Close Button -->
            <button type="button" onclick="closeLogoutModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 w-8 h-8 rounded-full hover:bg-slate-100 flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- STEP 1: Konfirmasi Awal Keluar -->
            <div id="logoutStep1" class="transition-all duration-300">
                <div class="flex items-center space-x-2 mb-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-rose-50 text-rose-600 border border-rose-200">
                        {{ __('Langkah 1 dari 2') }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">&bull; {{ __('Konfirmasi Sesi') }}</span>
                </div>

                <div class="w-14 h-14 mx-auto my-3 rounded-2xl bg-rose-50 border border-rose-200 text-rose-500 flex items-center justify-center shadow-inner">
                    <svg class="w-7 h-7 transform rotate-180 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </div>

                <div class="text-center mt-2">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">{{ __('Akhiri Sesi Kerja?') }}</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        {{ __('Anda terhubung sebagai') }} <strong class="text-slate-800">{{ Auth::user()->name ?? 'Pengguna' }}</strong>.
                        {{ __('Apakah Anda yakin ingin keluar dari sistem QC SEIWA?') }}
                    </p>
                </div>

                <!-- Step 1 Actions -->
                <div class="mt-6 flex items-center justify-end space-x-2.5">
                    <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition">
                        {{ __('Batal') }}
                    </button>
                    <button type="button" onclick="goToLogoutStep2()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-slate-900 hover:bg-slate-800 transition inline-flex items-center space-x-1.5 shadow-sm">
                        <span>{{ __('Lanjut Verifikasi') }}</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Verifikasi Akhir Integritas Data -->
            <div id="logoutStep2" class="hidden transition-all duration-300">
                <div class="flex items-center space-x-2 mb-3">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200">
                        {{ __('Langkah 2 dari 2') }}
                    </span>
                    <span class="text-xs font-semibold text-slate-400">&bull; {{ __('Verifikasi Akhir Data') }}</span>
                </div>

                <div class="w-14 h-14 mx-auto my-3 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center shadow-inner relative">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="absolute -top-1 -right-1 w-3.5 h-3.5 bg-rose-500 rounded-full border-2 border-white animate-ping"></span>
                </div>

                <div class="text-center mt-2">
                    <h3 class="text-lg font-black text-slate-900 tracking-tight">{{ __('Konfirmasi Keluar Sistem') }}</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        {{ __('Pastikan seluruh input data inspeksi, perubahan Kanban, atau stok gudang hari ini telah tersimpan dengan aman.') }}
                    </p>
                </div>

                <!-- Step 2 Actions -->
                <div class="mt-6 flex items-center justify-between">
                    <button type="button" onclick="goToLogoutStep1()" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-800 hover:bg-slate-100 transition inline-flex items-center space-x-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        <span>{{ __('Kembali') }}</span>
                    </button>
                    <button type="button" onclick="submitLogout()" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-md shadow-rose-600/30 active:scale-95 transition inline-flex items-center space-x-1.5">
                        <svg class="w-4 h-4 transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                        <span>{{ __('Ya, Keluar Sekarang') }}</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function openLogoutModal() {
        const modal = document.getElementById('logout2StepModal');
        const card = document.getElementById('logoutModalCard');
        if (!modal) return;
        goToLogoutStep1();
        modal.classList.remove('hidden');
        setTimeout(() => {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        }, 10);
    }

    function closeLogoutModal() {
        const modal = document.getElementById('logout2StepModal');
        const card = document.getElementById('logoutModalCard');
        if (!modal) return;
        card.classList.remove('scale-100', 'opacity-100');
        card.classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 200);
    }

    function goToLogoutStep1() {
        document.getElementById('logoutStep1').classList.remove('hidden');
        document.getElementById('logoutStep2').classList.add('hidden');
    }

    function goToLogoutStep2() {
        document.getElementById('logoutStep1').classList.add('hidden');
        document.getElementById('logoutStep2').classList.remove('hidden');
    }

    function submitLogout() {
        const form = document.getElementById('sidebarLogoutForm');
        if (form) form.submit();
    }
</script>

