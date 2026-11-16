<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - QC VANBELT | PT. Seiwa Indonesia</title>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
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
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
        }
    </style>
</head>
<body class="min-h-screen text-seiwa-text antialiased bg-slate-50 flex">

    <div class="flex flex-col lg:flex-row w-full min-h-screen">
        <!-- Left Banner: Industrial Branding (Desktop) -->
        <div class="hidden lg:flex lg:w-1/2 bg-navy-900 text-white flex-col justify-between p-12 relative overflow-hidden">
            <!-- Background glow effect -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-600/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- Top Header & Logos -->
            <div class="relative z-10">
                <div class="flex items-center space-x-5 mb-8">
                    <!-- Integrated Mitsuboshi & SEIWA Logo Banner with Blue Glow -->
                    <div class="flex items-center space-x-3 p-2 px-3 rounded-2xl bg-navy-950/70 border border-blue-500/40 shadow-xl shadow-blue-600/20">
                        <img src="{{ asset('images/mitsuboshi-logo.svg') }}" alt="Mitsuboshi Logo" class="h-10 w-auto object-contain filter drop-shadow-[0_0_12px_rgba(37,99,235,0.9)]">
                    </div>
                </div>

                <h1 class="text-4xl font-extrabold tracking-tight text-white mb-2">
                    QC VANBELT
                </h1>
                <p class="text-lg font-medium text-blue-300 mb-3">
                    Sistem Manajemen Quality Control
                </p>
                <p class="text-slate-300 text-sm max-w-md leading-relaxed">
                    Monitoring dan pemeriksaan kualitas V-Belt dengan efisien, akurat dan terintegrasi untuk standar industri otomotif presisi tinggi.
                </p>
            </div>

            <!-- Industrial V-Belt Visual Card -->
            <div class="relative z-10 my-8">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-slate-700/60 group">
                    <img src="{{ asset('images/vbelt_industrial_hero.jpg') }}" alt="Pemeriksaan V-Belt PT. Seiwa Indonesia" class="w-full h-80 object-cover object-center transform transition duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-950/90 via-navy-900/30 to-transparent flex items-end p-6">
                        <div class="flex items-center justify-between w-full">
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-300 border border-blue-400/30 mb-1">
                                    Presisi Mutu Tinggi
                                </span>
                                <p class="text-white text-sm font-semibold">Standardisasi JIS K 6323 & ISO 9001</p>
                            </div>
                            <span class="text-xs text-slate-400 font-mono">SEIWA-QC-V2</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="relative z-10 text-xs text-slate-400 flex items-center justify-between">
                <span>&copy; {{ date('Y') }} PT. Seiwa Indonesia / Mitsuboshi Belting</span>
                <span class="inline-flex items-center text-emerald-400">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse mr-1.5"></span>
                    Sistem Aktif
                </span>
            </div>
        </div>

        <!-- Right Side: Form Container -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10 lg:p-16 bg-white min-h-screen">
            <div class="w-full max-w-md">
                <!-- Mobile Branding (visible only on small screens) -->
                <div class="lg:hidden flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 rounded-xl bg-navy-900 flex items-center justify-center text-white font-bold p-1 border border-blue-500/40 shadow-lg shadow-blue-500/30">
                        <img src="{{ asset('images/mitsuboshi-icon.svg') }}" alt="Mitsuboshi Logo" class="w-full h-full object-contain filter drop-shadow-[0_0_8px_rgba(37,99,235,0.8)]">
                    </div>
                    <div>
                        <div class="font-extrabold text-navy-900 text-lg">QC VANBELT</div>
                        <div class="text-xs text-slate-500">PT. Seiwa Indonesia / Mitsuboshi</div>
                    </div>
                </div>

                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>
