<!-- Mobile Drawer Backdrop -->
<div id="sidebarBackdrop" onclick="toggleSidebar()"
    class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden hidden transition-opacity backdrop-blur-sm"></div>

<!-- SIDEBAR -->
<aside id="mainSidebar"
    class="fixed top-0 left-0 bottom-0 w-64 bg-navy-900 text-white flex flex-col z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out shadow-2xl lg:shadow-none border-r border-slate-800/80">

    <!-- Brand Header -->
    <div class="px-5 py-4 border-b border-slate-800 flex items-center justify-between flex-shrink-0 bg-navy-950/60">
        <div class="flex items-center space-x-3">
            <div
                class="relative p-1 rounded-xl bg-slate-900/90 border border-blue-500/40 flex items-center justify-center">
                <img src="{{ asset('images/mitsuboshi-icon.svg') }}" alt="Mitsuboshi Logo"
                    class="w-9 h-7 object-contain">
            </div>
            <div>
                <div class="text-sm font-black tracking-wider leading-none text-white flex items-center gap-1.5">
                    <span>SEIWA</span>
                    <span
                        class="text-[9px] px-1.5 py-0.5 rounded bg-blue-600/30 text-blue-300 border border-blue-500/30 font-bold uppercase tracking-widest">QC</span>
                </div>
                <div class="text-[9px] tracking-widest text-blue-400 font-extrabold uppercase mt-0.5">MITSUBOSHI</div>
            </div>
        </div>
        <button onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1 rounded-lg">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Profile Widget (Directly under Brand, Centered Layout matching reference design) -->
    <div class="px-5 py-4 border-b border-slate-800/80 bg-navy-950/40 text-center flex-shrink-0">
        <a href="{{ route('profile.index') }}" class="group block text-center"
            title="{{ __('Buka Profile & Akun Pengguna') }}">
            <div class="inline-block relative">
                @if(Auth::user()->profile_photo_url)
                    <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                        class="w-14 h-14 rounded-full object-cover border-2 border-blue-500/70 shadow-md group-hover:border-blue-400 group-hover:scale-105 transition duration-200">
                @else
                    <div
                        class="w-14 h-14 rounded-full bg-blue-600 text-white font-extrabold text-base flex items-center justify-center border-2 border-blue-500/70 shadow-md group-hover:border-blue-400 group-hover:scale-105 transition duration-200">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                @endif
                <span class="absolute bottom-0 right-0 w-3.5 h-3.5 bg-emerald-500 border-2 border-navy-900 rounded-full"
                    title="{{ __('Online') }}"></span>
            </div>
            <div class="mt-2.5">
                <div
                    class="text-xs font-bold text-white group-hover:text-blue-300 transition truncate max-w-[200px] mx-auto">
                    {{ Auth::user()->name }}</div>
                <div class="text-[10px] text-slate-400 truncate max-w-[200px] mx-auto mt-0.5 font-mono">
                    {{ Auth::user()->email }}</div>
                <div class="mt-1.5">
                    <span
                        class="inline-flex items-center px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider {{ Auth::user()->isAdmin() ? 'bg-blue-600/30 text-blue-300 border border-blue-500/30' : 'bg-emerald-600/30 text-emerald-300 border border-emerald-500/30' }}">
                        {{ Auth::user()->isAdmin() ? __('Administrator') : __('Inspector QC') }}
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Navigation Scrollable Area -->
    <div class="flex flex-col flex-1 overflow-y-auto px-3 py-3 space-y-1">
        <span
            class="text-[9px] font-bold tracking-widest uppercase text-slate-400 px-3 pt-1 pb-1 block">{{ __('Menu Utama') }}</span>

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('dashboard') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 5a1 1 0 011-1h4a1 1 0 011 1v5a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v2a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10-5a1 1 0 011-1h4a1 1 0 011 1v9a1 1 0 01-1 1h-4a1 1 0 01-1-1v-9z" />
            </svg>
            <span>{{ __('Dashboard') }}</span>
        </a>

        <!-- Papan Kanban -->
        <a href="{{ route('kanban.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('kanban.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
            </svg>
            <span>{{ __('Papan Kanban') }}</span>
        </a>

        <!-- Inspeksi -->
        <a href="{{ route('inspections.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('inspections.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span>{{ __('Inspeksi') }}</span>
        </a>

        <!-- Data Gudang -->
        <a href="{{ route('warehouse.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('warehouse.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>{{ __('Data Gudang') }}</span>
        </a>

        <!-- Data Reject -->
        <a href="{{ route('discarded-stocks.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('discarded-stocks.*') ? 'bg-rose-600 text-white font-semibold shadow-lg shadow-rose-600/30' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>{{ __('Data Reject') }}</span>
        </a>

        <!-- Tracking Produksi / Tracking V-Belt -->
        <a href="{{ route('tracking.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('tracking.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <span>{{ __('Tracking Produksi') }}</span>
        </a>

        <!-- Notifikasi -->
        <a href="{{ route('notifications.index') }}"
            class="nav-link flex items-center justify-between px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('notifications.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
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
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('profile.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>{{ __('Profile') }}</span>
        </a>

        <!-- Pengaturan (Settings - Tersedia untuk semua role) -->
        <a href="{{ route('settings.index') }}"
            class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('settings.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>{{ __('Pengaturan') }}</span>
        </a>

        <!-- Administrasi Menu (Admin only) -->
        @if(Auth::user()->isAdmin())
            <div class="pt-2">
                <span
                    class="text-[9px] font-bold tracking-widest uppercase text-slate-400 px-3 pt-2 pb-1 block">{{ __('Administrasi') }}</span>

                <!-- Laporan -->
                <a href="{{ route('reports.index') }}"
                    class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('reports.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>{{ __('Laporan') }}</span>
                </a>

                <!-- Master Data -->
                <a href="{{ route('master.index') }}"
                    class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('master.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>{{ __('Master Data') }}</span>
                </a>

                <!-- Pengguna -->
                <a href="{{ route('users.index') }}"
                    class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('users.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>{{ __('Pengguna') }}</span>
                </a>

                <!-- Aktivitas Sistem -->
                <a href="{{ route('activities.index') }}"
                    class="nav-link flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-medium {{ request()->routeIs('activities.*') ? 'active-item' : 'text-slate-300 hover:bg-slate-800/60 hover:text-white' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ __('Aktivitas Sistem') }}</span>
                </a>
            </div>
        @endif
    </div>

    <!-- Sidebar Footer (Log out matching reference design) -->
    <div class="p-3.5 border-t border-slate-800 bg-navy-950/80 flex-shrink-0">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center space-x-2 px-3 py-2 text-xs font-semibold text-rose-300 hover:text-white bg-rose-500/10 hover:bg-rose-600 border border-rose-500/20 hover:border-transparent rounded-xl transition duration-200">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>{{ __('Keluar Sistem') }}</span>
            </button>
        </form>
    </div>
</aside>