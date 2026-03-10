<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Falcon Learning Center') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-navy-900 text-[#dde6ff] bg-noise min-h-screen flex">
    
    <!-- LEFT SIDE: Branding / Visual Core (Hidden on mobile) -->
    <div class="hidden lg:flex w-1/2 relative flex-col justify-between overflow-hidden p-12 lg:p-16">
        <!-- Background Effects -->
        <div class="absolute inset-0 z-0 bg-grid-lines [background-size:56px_56px] opacity-20"></div>
        <div class="absolute inset-0 z-0 bg-hero-radial opacity-60"></div>
        <div class="absolute top-[-10%] -left-28 w-[600px] h-[600px] rounded-full bg-amber-500/20 blur-[120px] pointer-events-none z-0"></div>
        <div class="absolute bottom-[-10%] -right-32 w-[500px] h-[500px] rounded-full bg-sky-400/[.07] blur-[100px] pointer-events-none z-0"></div>

        <!-- Content (Top) -->
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-lg flex items-center justify-center text-navy-900 shadow-glow-amber">
                <img src="{{ asset('images/icon.png') }}" alt="Icon" class="w-full h-full object-cover">
            </div>
            <span class="font-display font-bold text-xl tracking-wide text-white">Falcon Learning Center</span>
        </div>

        <!-- Content (Middle/Bottom) -->
        <div class="relative z-10 mt-auto">
            <div class="inline-block px-4 py-1.5 rounded-full border border-amber-400/30 bg-amber-400/10 text-amber-300 text-xs font-semibold uppercase tracking-wider mb-6">
                Platform #1 Abdi Negara
            </div>
            <h1 class="font-display font-extrabold text-[2.75rem] leading-[1.1] tracking-tight text-white mb-6">
                Persiapan <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 to-amber-200">Terbaik</span><br/>
                Untuk Masa Depanmu.
            </h1>
            <p class="text-white/60 text-lg font-light leading-relaxed max-w-md">
                Bergabunglah dengan ribuan siswa yang telah berhasil lulus seleksi Kedinasan, CPNS, TNI, dan POLRI bersama Falcon.
            </p>
        </div>
    </div>

    <!-- RIGHT SIDE: Form Area -->
    <div class="w-full lg:w-1/2 bg-navy-950/40 backdrop-blur-3xl border-l border-white/5 flex items-center justify-center p-6 sm:p-12 relative z-10">
        
        <!-- Mobile Logo (Visible only on mobile) -->
        <div class="absolute top-6 left-6 lg:hidden flex items-center gap-2">
            <div class="w-8 h-8 flex items-center justify-center">
                <img src="{{ asset('images/icon.png') }}" alt="Icon" class="w-full h-full object-cover">
            </div>
        </div>

        <!-- Container for Livewire Component -->
        <div class="w-full max-w-md relative z-10">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
