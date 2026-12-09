{{--
    File: resources/views/layouts/app.blade.php
    Fungsi: Komponen layout: app
    Deskripsi: Menyediakan elemen kerangka antarmuka utama dengan identitas visual resmi SEIWA untuk sistem QC Vanbelt.
--}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - QC VANBELT | PT. Seiwa Indonesia</title>

    <!-- Favicon: Official SEIWA Icon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/seiwa-icon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/seiwa-icon.png') }}">

    <!-- DNS Prefetch & Google Fonts: Inter -->
    <link rel="dns-prefetch" href="https://cdn.tailwindcss.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#00A3E0',   /* Official SEIWA Cyan */
                        secondary: '#005B94', /* SEIWA Industrial Deep Blue */
                        navy: {
                            DEFAULT: '#005B94',
                            800: '#004B7A',
                            900: '#003B64',
                            950: '#002947',
                        },
                        seiwa: {
                            cyan: '#00A3E0',
                            blue: '#005B94',
                            dark: '#003B64',
                            light: '#E0F2FE',
                            accent: '#38BDF8',
                            bg: '#F8FAFC',
                            surface: '#FFFFFF',
                            text: '#1E293B',
                            muted: '#64748B',
                            border: '#E2E8F0',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Chart.js CDN (Deferred for faster page render) -->
    <script defer src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart !== 'undefined') {
                Chart.defaults.font.family = "'Inter', system-ui, -apple-system, sans-serif";
                Chart.defaults.color = '#334155';
                Chart.defaults.animation = {
                    duration: 1100,
                    easing: 'easeOutQuart'
                };
                Chart.defaults.transitions = {
                    active: {
                        animation: {
                            duration: 350
                        }
                    }
                };
            }
        });
    </script>

    <!-- Flatpickr CDN (Deferred so pages without datepicker render immediately) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script defer src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

    <!-- Modularized Custom Design System Stylesheet (Cache-busted) -->
    <link rel="stylesheet" href="{{ asset('css/seiwa-custom.css') }}?v={{ @filemtime(public_path('css/seiwa-custom.css')) ?: '1' }}">
    @stack('styles')
</head>

<body class="min-h-screen text-slate-800 antialiased bg-[#F8FAFC] flex flex-col lg:flex-row" data-density="{{ session('user_preferences.table_density', 'standard') }}">
    <script>
        window.SOUND_ALERT_ENABLED = {{ !empty(session('user_preferences.sound_alert', true)) ? 'true' : 'false' }};
        window.TOAST_ALERT_ENABLED = {{ !empty(session('user_preferences.toast_alert', true)) ? 'true' : 'false' }};
        window.APP_DATE_FORMAT = "{{ session('user_preferences.date_format', 'd/m/Y') }}";
        window.APP_TIME_FORMAT = "{{ session('user_preferences.time_format', '24') }}";
    </script>

    <!-- Modular Sidebar -->
    @include('layouts.sidebar')

    <!-- MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 lg:ml-64 min-h-screen">
        <!-- Modular Navbar -->
        @include('layouts.navbar')

        <!-- Main Content Mount -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            <div id="pageContent">
                @yield('content')
            </div>
        </main>

        <!-- Modular Footer -->
        @include('layouts.footer')
    </div>

    <!-- Modularized Core Scripts (Cache-busted) -->
    <script src="{{ asset('js/seiwa-app.js') }}?v={{ @filemtime(public_path('js/seiwa-app.js')) ?: '1' }}"></script>

    <!-- Modular Toast Component -->
    @include('components.toast')

    @stack('scripts')
</body>

</html>
