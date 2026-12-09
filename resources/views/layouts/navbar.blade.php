{{--
    File: resources/views/layouts/navbar.blade.php
    Fungsi: Komponen layout: navbar
    Deskripsi: Menyediakan elemen kerangka antarmuka (navbar) dengan styling resmi SEIWA untuk konsistensi struktur halaman sistem QC Kanban.
--}}
<!-- Top Navbar -->
<header
    class="sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200/90 px-4 sm:px-8 h-16 flex items-center justify-between">
    <div class="flex items-center space-x-3.5">
        <button onclick="toggleSidebar()"
            class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
        <div>
            <h1 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">
                @yield('page_title', 'Dashboard')</h1>
            <p class="text-[11px] text-slate-500 hidden sm:block">
                @yield('page_subtitle', 'Sistem Manajemen Mutu V-Belt PT. Seiwa Indonesia')</p>
        </div>
    </div>

    <div class="flex items-center space-x-3">
        <!-- Search Box -->
        <div class="relative hidden md:block w-64">
            <form method="GET" action="{{ route('inspections.index') }}">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="search" placeholder="{{ __('Cari inspeksi, lot, part...') }}"
                    class="w-full pl-8 pr-3 py-1.5 bg-slate-100/90 border border-slate-200 rounded-xl text-xs text-slate-800 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#00A3E0] transition">
            </form>
        </div>

        <!-- Notifications Dropdown -->
        <div class="relative" id="notificationDropdownContainer">
            <button onclick="toggleNotifications()"
                class="relative p-2 text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition"
                title="{{ __('Notifikasi') }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                @if(isset($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                    <span
                        class="absolute top-1 right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white ring-2 ring-white">
                        {{ $unreadNotificationsCount }}
                    </span>
                @endif
            </button>

            <div id="notificationMenu"
                class="hidden absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl border border-slate-200 shadow-2xl z-50 overflow-hidden">
                <div class="p-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <span class="font-bold text-xs text-slate-800">{{ __('Pusat Notifikasi') }}</span>
                    <button onclick="markAllNotificationsRead('{{ route('notifications.read-all') }}')"
                        class="text-[11px] text-[#005B94] hover:text-[#00A3E0] font-semibold transition">
                        {{ __('Tandai dibaca') }}
                    </button>
                </div>
                <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto" id="notificationList">
                    @if(isset($recentNotifications) && $recentNotifications->count() > 0)
                        @foreach($recentNotifications as $notif)
                            <div
                                class="p-3 hover:bg-slate-50 transition flex items-start space-x-2.5 {{ !$notif->is_read ? 'bg-sky-50/70' : '' }}">
                                <span class="w-2 h-2 rounded-full mt-1.5 flex-shrink-0 {{ !$notif->is_read ? 'bg-[#00A3E0]' : 'bg-slate-200' }}"></span>
                                <div class="flex-1 min-w-0">
                                    <a href="{{ $notif->link ?? route('notifications.index') }}" class="block">
                                        <div class="text-xs font-bold text-slate-800 hover:text-[#00A3E0] truncate">
                                            {{ $notif->title }}</div>
                                        <div class="text-[11px] text-slate-600 line-clamp-2 mt-0.5">{{ $notif->message }}</div>
                                        <div class="text-[10px] text-slate-400 mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="p-6 text-center text-xs text-slate-400">{{ __('Tidak ada notifikasi baru') }}</div>
                    @endif
                </div>
                <div class="p-2.5 bg-slate-50 border-t border-slate-100 text-center">
                    <a href="{{ route('notifications.index', ['tab' => 'unread']) }}" class="text-[11px] font-bold text-[#005B94] hover:text-[#00A3E0] transition">
                        {{ __('Lihat Semua Notifikasi') }} &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Language Switcher -->
        <div class="hidden sm:flex items-center bg-slate-100 rounded-xl p-0.5 border border-slate-200 text-xs">
            <a href="{{ route('locale.switch', 'id') }}"
                class="px-2 py-1 rounded-lg font-bold text-[10px] transition {{ app()->getLocale() === 'id' ? 'bg-white text-[#005B94] shadow-sm' : 'text-slate-500 hover:text-slate-900' }}"
                title="Bahasa Indonesia">🇮🇩 ID</a>
            <a href="{{ route('locale.switch', 'en') }}"
                class="px-2 py-1 rounded-lg font-bold text-[10px] transition {{ app()->getLocale() === 'en' ? 'bg-white text-[#005B94] shadow-sm' : 'text-slate-500 hover:text-slate-900' }}"
                title="English">🇬🇧 EN</a>
            <a href="{{ route('locale.switch', 'ja') }}"
                class="px-2 py-1 rounded-lg font-bold text-[10px] transition {{ app()->getLocale() === 'ja' ? 'bg-white text-[#005B94] shadow-sm' : 'text-slate-500 hover:text-slate-900' }}"
                title="日本語">🇯🇵 JA</a>
        </div>

        <!-- User pill (Klik menuju Profile) -->
        <a href="{{ route('profile.index') }}"
            class="flex items-center space-x-2 pl-2 border-l border-slate-200 group p-1.5 rounded-xl hover:bg-slate-100/80 transition"
            title="{{ __('Buka Profile & Akun Pengguna') }}">
            @if(Auth::user()->profile_photo_url)
                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                    class="w-8 h-8 rounded-full object-cover shadow-sm group-hover:ring-2 group-hover:ring-[#00A3E0] transition">
            @else
                <div
                    class="w-8 h-8 rounded-full bg-[#005B94] text-white font-bold text-xs flex items-center justify-center shadow-sm group-hover:ring-2 group-hover:ring-[#00A3E0] transition">
                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                </div>
            @endif
            <div class="hidden sm:block text-left">
                <div class="text-xs font-bold text-slate-800 leading-tight group-hover:text-[#00A3E0] transition">
                    {{ Auth::user()->name }}</div>
                <span
                    class="text-[10px] font-semibold {{ Auth::user()->isAdmin() ? 'text-[#005B94]' : 'text-emerald-600' }}">
                    {{ Auth::user()->isAdmin() ? __('Admin') : __('Inspector') }}
                </span>
            </div>
        </a>
    </div>
</header>
