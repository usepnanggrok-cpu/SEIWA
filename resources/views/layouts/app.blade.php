<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - QC VANBELT | PT. Seiwa Indonesia</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#011C40',
                        secondary: '#2563EB',
                        navy: {
                            DEFAULT: '#011C40',
                            800: '#032654',
                            900: '#011C40',
                            950: '#00122B',
                        },
                        seiwa: {
                            blue: '#2563EB',
                            light: '#EFF6FF',
                            bg: '#F8FAFC',
                            text: '#0F172A',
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

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Flatpickr CDN for robust date range picking -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>

    <!-- Modularized Custom Design System Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/seiwa-custom.css') }}">
    @stack('styles')
</head>
<body class="min-h-screen text-slate-800 antialiased bg-[#F8FAFC] flex flex-col lg:flex-row">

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

    <!-- Modular Toast Component -->
    @include('components.toast')

    <!-- Modularized Core Scripts -->
    <script src="{{ asset('js/seiwa-app.js') }}"></script>
    @stack('scripts')
</body>
</html>
