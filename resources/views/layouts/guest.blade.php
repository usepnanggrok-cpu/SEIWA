{{--
    File: resources/views/layouts/guest.blade.php
    Fungsi: Komponen layout: guest
    Deskripsi: Menyediakan kerangka antarmuka halaman otentikasi (guest) split-screen resmi SEIWA yang identik dengan desain referensi serta animasi transisi halus.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') - QC VANBELT | PT. Seiwa Indonesia</title>

    <!-- Favicon: Official SEIWA Icon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/seiwa-icon.svg') }}">
    <link rel="alternate icon" type="image/png" href="{{ asset('images/seiwa-icon.png') }}">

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
                        primary: '#00A3E0',   /* SEIWA Cyan */
                        secondary: '#0077B8', /* SEIWA Medium Blue */
                        darkNavy: '#0B2345',  /* SEIWA Dark Navy */
                        seiwaBg: '#F5FAFF',   /* SEIWA Page Background */
                        seiwaBorder: '#DCE8F3',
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
            background-color: #F7FBFF;
        }

        /* Clean white autofill override matching reference card */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset !important;
            -webkit-text-fill-color: #1E293B !important;
            caret-color: #1E293B;
            transition: background-color 5000s ease-in-out 0s;
        }

        @keyframes pageFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes cardSlideUp {
            from { opacity: 0; transform: translateY(22px) scale(0.975); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes staggerFadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes factorySettle {
            from { opacity: 0.7; transform: scale(1.04) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0) rotate(38deg); }
            50% { transform: translateY(8px) rotate(38deg); }
        }
        @keyframes ringPulse {
            0%, 100% { transform: scale(1); opacity: 0.75; }
            50% { transform: scale(1.03); opacity: 0.95; }
        }

        .animate-page-fade { animation: pageFadeIn 0.55s ease-out both; }
        .animate-slide-left { animation: slideInLeft 0.65s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .animate-card-up { animation: cardSlideUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .animate-factory-in { animation: factorySettle 0.9s cubic-bezier(0.16, 1, 0.3, 1) both; }
        .animate-pill-float { animation: floatSlow 7s ease-in-out infinite; }
        .animate-ring-soft { animation: ringPulse 8s ease-in-out infinite; }

        .login-stagger-1 { animation: staggerFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.08s both; }
        .login-stagger-2 { animation: staggerFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.16s both; }
        .login-stagger-3 { animation: staggerFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.24s both; }
        .login-stagger-4 { animation: staggerFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.32s both; }
        .login-stagger-5 { animation: staggerFadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) 0.40s both; }

        .page-transition-exit {
            opacity: 0;
            transform: translateY(-6px);
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
    </style>
</head>
<body class="min-h-screen lg:h-screen lg:overflow-hidden text-slate-800 antialiased bg-[#F7FBFF] animate-page-fade">

    <div id="guestContainer" class="flex flex-col lg:flex-row w-full min-h-screen lg:h-full relative">
        <!-- Panel Kiri: 42.5% Split-Screen Identik Referensi -->
        <div class="hidden lg:flex lg:w-[43%] xl:w-[42.5%] relative bg-gradient-to-br from-[#EAF5FC] via-[#F5FAFF] to-[#FFFFFF] flex-col justify-between overflow-hidden select-none">
            <!-- Soft Diagonal Light-Cyan Accent Wash matching Reference -->
            <div class="absolute inset-y-0 right-0 w-36 bg-gradient-to-l from-white/80 to-transparent pointer-events-none z-10"></div>

            <!-- Top-Right Diagonal Rounded Cyan Pill matching Reference -->
            <div class="animate-pill-float absolute -top-20 -right-10 w-24 h-72 rounded-full bg-gradient-to-b from-[#5EC4F3]/65 via-[#7FD3F7]/45 to-[#BAE6FD]/10 pointer-events-none z-20"></div>

            <!-- Top Branding Area: Crisp Vector Logo & Typography -->
            <div class="relative z-20 px-10 xl:px-14 pt-8 xl:pt-11 pb-2 animate-slide-left">
                <div class="mb-4 xl:mb-5">
                    <img src="{{ asset('images/seiwa-logo.svg') }}" alt="SEIWA Logo" class="h-8 xl:h-10 w-auto object-contain">
                </div>

                <h1 class="text-[28px] xl:text-[34px] font-black tracking-tight text-[#0B2345] leading-none">
                    QC VANBELT
                </h1>
                <p class="text-[13px] xl:text-[15px] font-medium text-slate-600 mt-1.5">
                    Quality Control Management System
                </p>

                <!-- Cyan Short Bar -->
                <div class="w-10 h-[3px] bg-[#00A3E0] rounded-full my-3 xl:my-3.5"></div>

                <p class="text-[12px] xl:text-[13.5px] italic text-slate-600 font-normal">
                    Monitor. Inspect. Maintain Quality.
                </p>
            </div>

            <!-- Bottom Visual: SEIWA Factory, Mitsuboshi V-Belts & Cyan Wave (Never Cropped) -->
            <div class="relative flex-1 min-h-0 w-full flex items-end overflow-hidden">
                <!-- Soft sky gradient transition from top block into factory sky -->
                <div class="absolute top-0 inset-x-0 h-14 bg-gradient-to-b from-[#F5FAFF] via-[#F5FAFF]/55 to-transparent z-10 pointer-events-none"></div>
                <img
                    src="{{ asset('images/seiwa_factory_clean.jpg') }}"
                    alt="Pabrik SEIWA & V-Belt Mitsuboshi"
                    class="w-full h-full object-cover object-left-bottom animate-factory-in"
                >
            </div>
        </div>

        <!-- Panel Kanan: 57.5% Centered Card with Soft Background Curves -->
        <div class="w-full lg:w-[57%] xl:w-[57.5%] relative flex flex-col items-center justify-center p-5 sm:p-8 lg:p-10 bg-gradient-to-br from-[#FFFFFF] via-[#F8FCFF] to-[#EAF5FF] min-h-screen lg:min-h-0 lg:h-full overflow-hidden">
            <!-- Top-Right Large Soft Concentric Ring matching Reference -->
            <div class="animate-ring-soft absolute -top-24 -right-24 w-[320px] h-[320px] sm:w-[380px] sm:h-[380px] rounded-full border-[42px] border-[#E4F2FD]/75 pointer-events-none"></div>

            <!-- Bottom-Right Sweeping Translucent Waves matching Reference -->
            <svg class="absolute bottom-0 right-0 w-[440px] h-[220px] pointer-events-none opacity-85" viewBox="0 0 440 220" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M120 220C210 155 320 120 440 135V220H120Z" fill="#DCEEFF" fill-opacity="0.55"/>
                <path d="M220 220C295 168 370 152 440 165V220H220Z" fill="#CFE7FD" fill-opacity="0.45"/>
            </svg>

            <!-- Mobile Header (Only visible on < lg screens) -->
            <div class="lg:hidden w-full max-w-[390px] flex items-center justify-between pb-4 mb-5 border-b border-[#DCE8F3] relative z-10">
                <img src="{{ asset('images/seiwa-logo.svg') }}" alt="SEIWA Logo" class="h-7 w-auto object-contain">
                <div class="text-right">
                    <div class="font-extrabold text-[#0B2345] text-xs">QC VANBELT</div>
                    <div class="text-[10px] text-slate-500">PT. Seiwa Indonesia</div>
                </div>
            </div>

            <!-- Floating White Card Mount -->
            <div class="relative z-10 w-full max-w-[390px]">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('a[href]').forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (!href || href.startsWith('#') || e.ctrlKey || e.metaKey) return;
                const container = document.getElementById('guestContainer');
                if (container) {
                    container.classList.add('page-transition-exit');
                }
            });
        });
    </script>
</body>
</html>
