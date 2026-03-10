<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ $title ?? 'Falcon Learning Center' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" href="{{ asset('images/icon.png') }}" />
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Syne', 'sans-serif'],
                        sans:    ['DM Sans', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            900: '#03091a', 800: '#060f27',
                            700: '#0a1735', 600: '#0f2048',
                        },
                        amber: { 400:'#fbbf24', 500:'#f59e0b', 600:'#d97706' },
                    },
                    animation: {
                        'fade-up':   'fadeUp .7s cubic-bezier(.16,1,.3,1) both',
                        'float':     'float 6s ease-in-out infinite',
                        'pulse-dot': 'pulseDot 2s ease-in-out infinite',
                    },
                    keyframes: {
                        fadeUp:   { from:{ opacity:'0', transform:'translateY(20px)' }, to:{ opacity:'1', transform:'none' } },
                        float:    { '0%,100%':{ transform:'translateY(0)' }, '50%':{ transform:'translateY(-10px)' } },
                        pulseDot: { '0%,100%':{ opacity:'1' }, '50%':{ opacity:'0.3' } },
                    },
                    boxShadow: {
                        'glow-amber': '0 0 32px rgba(245,158,11,.28)',
                        'inner-glow': 'inset 0 1px 0 rgba(255,255,255,.06)',
                    },
                }
            }
        }
    </script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet" />

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Livewire --}}
    @livewireStyles

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family: 'DM Sans', sans-serif; background: #03091a; color: #dde6ff; }
        h1,h2,h3,h4 { font-family: 'Syne', sans-serif; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-thumb { background: #f59e0b; border-radius: 4px; }

        .glass {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            backdrop-filter: blur(16px);
        }
        .glass-input {
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.10);
            color: #dde6ff;
            transition: border-color .2s, box-shadow .2s;
        }
        .glass-input:focus {
            outline: none;
            border-color: rgba(245,158,11,.55);
            box-shadow: 0 0 0 3px rgba(245,158,11,.12);
        }
        .glass-input::placeholder { color: rgba(200,215,255,.3); }
        .text-gold { background: linear-gradient(135deg,#fbbf24,#f59e0b); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }

        /* Error state */
        .glass-input.error { border-color: rgba(248,113,113,.6) !important; }
    </style>
</head>

<body class="min-h-screen overflow-x-hidden">

    {{-- BG --}}
    <div class="fixed inset-0 z-0 pointer-events-none"
         style="background-image:linear-gradient(rgba(251,191,36,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(251,191,36,.03) 1px,transparent 1px);background-size:56px 56px"></div>
    <div class="fixed -top-32 -left-20 w-[500px] h-[500px] rounded-full bg-amber-500/10 blur-[100px] pointer-events-none z-0"></div>
    <div class="fixed bottom-0 right-0 w-[400px] h-[400px] rounded-full bg-sky-500/[.07] blur-[90px] pointer-events-none z-0"></div>



    {{-- MAIN --}}
    <div class="relative z-10 min-h-screen flex">

     

        {{-- RIGHT PANEL --}}
        <div class="flex-1 flex items-center justify-center px-6 py-24 lg:py-0">
            <div class="w-full max-w-[440px] animate-fade-up">
                {{ $slot }}
            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>