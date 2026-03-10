<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Falcon Learning Center — Bimbel & Tryout STIN, CPNS, TNI, POLRI</title>
  <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">

  <!-- Tailwind CSS 3 Play CDN -->
  @vite('resources/css/app.css','resources/js/app.js')
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            display: ['Syne','sans-serif'],
            sans:    ['DM Sans','sans-serif'],
          },
          colors: {
            navy:  { 900:'#03091a', 800:'#060f27', 700:'#0a1735', 600:'#0f2048', 500:'#152a5e' },
            amber: { 400:'#fbbf24', 500:'#f59e0b', 600:'#d97706' },
            sky:   { 400:'#38bdf8', 500:'#0ea5e9' },
          },
          animation: {
            'float-slow':   'floatSlow 6s ease-in-out infinite',
            'float-medium': 'floatMed 4.5s ease-in-out infinite 0.8s',
            'fade-up':      'fadeUp 0.9s cubic-bezier(.16,1,.3,1) both',
            'pulse-dot':    'pulseDot 2s ease-in-out infinite',
            'ticker':       'ticker 30s linear infinite',
            'count-in':     'countIn .6s ease both',
          },
          keyframes: {
            floatSlow:  {'0%,100%':{transform:'translateY(0)'},'50%':{transform:'translateY(-14px)'}},
            floatMed:   {'0%,100%':{transform:'translateY(0)'},'50%':{transform:'translateY(-10px)'}},
            fadeUp:     {from:{opacity:'0',transform:'translateY(32px)'},to:{opacity:'1',transform:'none'}},
            pulseDot:   {'0%,100%':{opacity:'1',transform:'scale(1)'},'50%':{opacity:'0.4',transform:'scale(0.6)'}},
            ticker:     {from:{transform:'translateX(0)'},to:{transform:'translateX(-50%)'}},
            countIn:    {from:{opacity:'0',transform:'scale(.85)'},to:{opacity:'1',transform:'scale(1)'}},
          },
          boxShadow: {
            'glow-amber':'0 0 36px rgba(245,158,11,.25)',
            'glow-sky':  '0 0 36px rgba(56,189,248,.2)',
            'card':      '0 20px 60px rgba(0,0,0,.45)',
            'card-hover':'0 32px 72px rgba(0,0,0,.55)',
          },
          backgroundImage: {
            'grid-lines': `linear-gradient(rgba(251,191,36,.04) 1px,transparent 1px),
                           linear-gradient(90deg,rgba(251,191,36,.04) 1px,transparent 1px)`,
            'hero-radial':'radial-gradient(ellipse 80% 60% at 50% -10%,rgba(245,158,11,.15),transparent)',
          },
        }
      }
    }
  </script>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>

  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'DM Sans',sans-serif;background:#03091a;color:#dde6ff;overflow-x:hidden}
    h1,h2,h3,h4,.font-display{font-family:'Syne',sans-serif}
    ::-webkit-scrollbar{width:4px}::-webkit-scrollbar-track{background:#03091a}::-webkit-scrollbar-thumb{background:#f59e0b;border-radius:4px}
    a{text-decoration:none}

    /* noise */
    body::after{content:'';position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.5;
      background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='.04'/%3E%3C/svg%3E")}

    /* scroll reveal */
    .reveal{opacity:0;transform:translateY(28px);transition:opacity .75s ease,transform .75s ease}
    .reveal.in{opacity:1;transform:none}
    .reveal-d1{transition-delay:.08s}.reveal-d2{transition-delay:.16s}.reveal-d3{transition-delay:.24s}

    /* gradient text */
    .text-gold{background:linear-gradient(135deg,#fbbf24,#f59e0b,#fde68a);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}
    .text-skyblue{background:linear-gradient(135deg,#38bdf8,#7dd3fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text}

    /* underline deco */
    .deco-line{position:relative;display:inline}
    .deco-line::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#f59e0b,transparent);border-radius:2px}

    /* card base */
    .glass{background:rgba(255,255,255,.035);border:1px solid rgba(255,255,255,.07);backdrop-filter:blur(12px)}

    /* progress bar */
    @keyframes prog{from{width:0}to{width:62%}}
    .prog-fill{height:100%;width:62%;background:linear-gradient(90deg,#f59e0b,#38bdf8);border-radius:9999px;animation:prog 1.8s ease .3s both}

    /* mobile menu */
    #mobileMenu{display:none}#mobileMenu.open{display:flex}

    /* ticker */
    .ticker-track{display:flex;white-space:nowrap;animation:ticker 32s linear infinite}

    /* hover card lift */
    .card-lift{transition:transform .3s ease,box-shadow .3s ease,border-color .3s ease}
    .card-lift:hover{transform:translateY(-7px);box-shadow:0 32px 72px rgba(0,0,0,.55)}
  </style>
</head>

<body>

<!-- ░░ BG LAYERS ░░ -->
<div class="fixed inset-0 z-0 pointer-events-none bg-grid-lines [background-size:56px_56px]"></div>
<div class="fixed inset-0 z-0 pointer-events-none bg-hero-radial"></div>
<div class="fixed -top-40 -left-28 w-[560px] h-[560px] rounded-full bg-amber-500/10 blur-[100px] pointer-events-none z-0"></div>
<div class="fixed top-1/2 -right-32 w-[480px] h-[480px] rounded-full bg-sky-400/[.07] blur-[90px] pointer-events-none z-0"></div>
<div class="fixed bottom-0 left-1/3 w-[400px] h-[400px] rounded-full bg-indigo-500/[.06] blur-[90px] pointer-events-none z-0"></div>

<!-- ░░ MOBILE MENU ░░ -->
<div id="mobileMenu" class="fixed inset-0 z-[99] bg-navy-900/[.97] backdrop-blur-2xl flex-col items-center justify-center gap-6">
  <button onclick="toggleMenu()" class="absolute top-5 right-5 text-white/70 hover:text-white text-3xl leading-none bg-transparent border-none cursor-pointer">✕</button>
  <a href="#kategori"  onclick="toggleMenu()" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">Kategori</a>
  <a href="#fitur"     onclick="toggleMenu()" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">Fitur</a>
  <a href="#harga"     onclick="toggleMenu()" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">Harga</a>
  <a href="#testimoni" onclick="toggleMenu()" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">Testimoni</a>
  <a href="#kontak"    onclick="toggleMenu()" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">Kontak</a>
  <a href="https://s.id/falconlearningcenter" target="_blank" class="mt-3 px-9 py-3 bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-lg rounded-xl shadow-glow-amber">
    Daftar Gratis →
  </a>
</div>

<!-- ═══════════════════════════════════════
     NAVBAR
════════════════════════════════════════ -->
<nav id="mainNav" class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 lg:px-[5%] h-[68px] bg-navy-900/70 backdrop-blur-xl border-b border-white/[.06] transition-[background] duration-300">

    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
        <div class="w-8 h-8 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center text-navy-900 text-base shadow-glow-amber">🦅</div>
        <div class="leading-tight">
            <span class="font-display font-extrabold text-[1.1rem] text-white">Falcon</span>
            <span class="font-display font-extrabold text-[1.1rem] text-gold"> Learning</span>
            <div class="text-[8px] text-white/30 tracking-[.2em] uppercase -mt-0.5">Center</div>
        </div>
    </a>

    <ul class="hidden lg:flex items-center gap-7 list-none" x-data="{ open: null }">
        <li><a href="{{ route('home') }}#kategori" class="text-white/55 hover:text-white text-[.87rem] font-medium transition-colors">Program</a></li>
        <li><a href="{{ route('home') }}#fitur"    class="text-white/55 hover:text-white text-[.87rem] font-medium transition-colors">Fitur</a></li>
        <li><a href="{{ route('home') }}#harga"    class="text-white/55 hover:text-white text-[.87rem] font-medium transition-colors">Harga</a></li>
        <li><a href="{{ route('home') }}#testimoni" class="text-white/55 hover:text-white text-[.87rem] font-medium transition-colors">Testimoni</a></li>
        <li><a href="{{ route('home') }}#kontak"   class="text-white/55 hover:text-white text-[.87rem] font-medium transition-colors">Kontak</a></li>
    </ul>

    <div class="hidden lg:flex items-center gap-3">
        @auth
            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-[.84rem] font-medium text-white border border-white/10 rounded-lg hover:border-amber-400/50 hover:text-amber-400 transition-all">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button class="px-4 py-2 text-[.84rem] font-medium text-white/50 hover:text-white transition-colors bg-transparent border-none cursor-pointer">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="px-4 py-2 text-[.84rem] font-medium text-white border border-white/10 rounded-lg hover:border-amber-400/50 hover:text-amber-400 transition-all">Masuk</a>
            <a href="{{ route('register') }}" class="px-5 py-2 text-[.84rem] font-extrabold text-navy-900 bg-gradient-to-r from-amber-400 to-amber-600 rounded-lg hover:-translate-y-px hover:shadow-glow-amber transition-all">Daftar Gratis →</a>
        @endauth
    </div>

    {{-- Hamburger --}}
    <button onclick="document.getElementById('mobileNav').classList.toggle('hidden')" class="lg:hidden p-1 bg-transparent border-none cursor-pointer flex flex-col gap-[5px]">
        <span class="w-6 h-0.5 bg-white rounded block"></span>
        <span class="w-6 h-0.5 bg-white rounded block"></span>
        <span class="w-6 h-0.5 bg-white rounded block"></span>
    </button>
</nav>

{{-- Mobile nav --}}
<div id="mobileNav" class="hidden fixed inset-0 z-[99] bg-navy-900/97 backdrop-blur-2xl flex flex-col items-center justify-center gap-5">
    <button onclick="document.getElementById('mobileNav').classList.add('hidden')" class="absolute top-5 right-5 text-white/70 text-3xl bg-transparent border-none cursor-pointer">✕</button>
    @foreach([['home','Beranda'],['home','Fitur'],['home','Harga'],['home','Testimoni']] as [$r,$l])
    <a href="{{ route($r) }}" onclick="document.getElementById('mobileNav').classList.add('hidden')" class="font-display font-bold text-2xl text-white hover:text-amber-400 transition-colors">{{ $l }}</a>
    @endforeach
    <a href="{{ route('register') }}" class="mt-4 px-10 py-3 bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-lg rounded-xl">Daftar Gratis →</a>
</div>

<!-- ═══════════════════════════════════════
     TICKER
════════════════════════════════════════ -->
<div class="fixed top-[70px] left-0 right-0 z-40 overflow-hidden bg-amber-500/10 border-b border-amber-400/[.12] py-2">
  <div class="ticker-track text-[11px] font-medium text-amber-300/80 tracking-wide">
    <span class="mx-10">🦅 Est. 2018 — Falcon Learning Center</span>
    <span class="mx-10">🎯 Online Course STIN · BIN · CPNS · PPPK · TNI · POLRI · BUMN · Kedinasan</span>
    <span class="mx-10">📊 Tryout SKD · SKB · Psikotes tersedia</span>
    <span class="mx-10">🏆 Ribuan alumni berhasil lulus seleksi</span>
    <span class="mx-10">✅ Bergabung di @falconlearningcenter</span>
    <span class="mx-10">🦅 Est. 2018 — Falcon Learning Center</span>
    <span class="mx-10">🎯 Online Course STIN · BIN · CPNS · PPPK · TNI · POLRI · BUMN · Kedinasan</span>
    <span class="mx-10">📊 Tryout SKD · SKB · Psikotes tersedia</span>
    <span class="mx-10">🏆 Ribuan alumni berhasil lulus seleksi</span>
    <span class="mx-10">✅ Bergabung di @falconlearningcenter</span>
  </div>
</div>

<!-- ═══════════════════════════════════════
     HERO
════════════════════════════════════════ -->
<section id="hero" class="relative min-h-screen flex items-center pt-[140px] pb-24 px-6 lg:px-[5%] overflow-hidden">

  <!-- Content -->
  <div class="relative z-10 w-full max-w-[680px] animate-fade-up">

    <!-- Badge -->
    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-amber-400/25 bg-amber-400/10 text-amber-200 text-xs font-medium tracking-wide mb-7">
      <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse-dot"></span>
      Est. 2018 · Komunitas Belajar Terpercaya
    </div>

    <h1 class="font-display font-extrabold text-[clamp(2.3rem,4.5vw,3rem)] leading-[1.09] tracking-tight mb-6">
      Wujudkan Impianmu<br/>
      Masuk <span class="deco-line text-gold">STIN, CPNS,</span><br/>
      TNI &amp; POLRI
    </h1>

    <p class="text-white/50 text-[1.05rem] leading-relaxed font-light max-w-[510px] mb-9">
      Bimbingan belajar online intensif, tryout SKD · SKB · Psikotes berkualitas tinggi, dan komunitas ratusan pejuang abdi negara. Mulai gratis hari ini!
    </p>

    <div class="flex flex-wrap items-center gap-4 mb-14">
      <a href="https://s.id/falconlearningcenter" target="_blank"
         class="inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-[1rem] rounded-xl hover:-translate-y-0.5 hover:shadow-glow-amber transition-all">
        🚀 Mulai Tryout Gratis
      </a>
      <a href="https://www.instagram.com/falconlearningcenter" target="_blank"
         class="inline-flex items-center gap-2 px-8 py-3.5 glass text-white font-display font-semibold text-[1rem] rounded-xl hover:border-sky-400/50 hover:text-sky-300 transition-all">
        📸 Ikuti Instagram
      </a>
    </div>

    <!-- Stats -->
    <div class="flex flex-wrap items-center gap-6 lg:gap-8 pt-7 border-t border-white/[.07]">
      <div>
        <div class="font-display font-extrabold text-[1.7rem] tracking-tight text-gold count-num" data-target="2018" data-suffix="">Est.</div>
        <div class="text-white/40 text-[11px] mt-0.5 font-light">Tahun Berdiri</div>
      </div>
      <div class="w-px h-10 bg-white/10"></div>
      <div>
        <div class="font-display font-extrabold text-[1.7rem] tracking-tight text-gold count-num" data-target="874" data-suffix="+">0</div>
        <div class="text-white/40 text-[11px] mt-0.5 font-light">Anggota Komunitas</div>
      </div>
      <div class="w-px h-10 bg-white/10"></div>
      <div>
        <div class="font-display font-extrabold text-[1.7rem] tracking-tight text-gold count-num" data-target="55" data-suffix="+">0</div>
        <div class="text-white/40 text-[11px] mt-0.5 font-light">Konten Edukasi</div>
      </div>
      <div class="w-px h-10 bg-white/10 hidden sm:block"></div>
      <div class="hidden sm:block">
        <div class="font-display font-extrabold text-[1.7rem] tracking-tight text-gold">7</div>
        <div class="text-white/40 text-[11px] mt-0.5 font-light">Program Unggulan</div>
      </div>
    </div>
  </div>

  <!-- Hero Visual (desktop) -->
  <div class="hidden xl:block absolute right-[4%] top-1/2 -translate-y-1/2 w-[470px] z-10 animate-float-slow">

    <img src="{{ asset('images/hero.png') }}" alt="Hero Visual" class="w-full h-full object-cover">

   
  </div>
</section>

<!-- ═══════════════════════════════════════
     KATEGORI
════════════════════════════════════════ -->
<section id="kategori" class="relative z-10 px-6 lg:px-[5%] py-24">

  <div class="text-center mb-16 reveal">
    <div class="inline-block text-[11px] font-semibold tracking-[3px] uppercase text-amber-400 mb-3">Program Unggulan</div>
    <h2 class="font-display font-extrabold text-[clamp(1.9rem,4vw,2.9rem)] tracking-tight leading-tight mb-4">Pilih Jalur <span class="text-gold">Karier Impianmu</span></h2>
    <p class="text-white/45 text-[.97rem] font-light max-w-[520px] mx-auto leading-relaxed">Materi terstruktur dan tryout berkualitas untuk setiap jalur seleksi — sesuai kisi-kisi resmi terbaru.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <!-- STIN / BIN -->
    <div class="glass rounded-2xl p-8 card-lift reveal hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-amber-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-amber-400/20 transition-colors">🕵️</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">STIN &amp; CPNS BIN</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Program khusus persiapan seleksi Sekolah Tinggi Intelijen Negara dan CPNS Badan Intelijen Negara dengan materi eksklusif.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Akademik</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Psikotes</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Wawasan</span>
        <span class="px-2.5 py-1 rounded-md bg-amber-400/10 border border-amber-400/25 text-[11px] text-amber-300">Eksklusif</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 group-hover:gap-2 flex items-center gap-1.5 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

    <!-- CPNS / PPPK -->
    <div class="glass rounded-2xl p-8 card-lift reveal reveal-d1 hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-sky-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-sky-400/20 transition-colors">📋</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">CPNS &amp; PPPK</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Persiapan SKD dan SKB CPNS serta seleksi PPPK lengkap. Simulasi CAT identik dengan sistem BKN untuk memaksimalkan skor.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">TWK</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">TIU</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">TKP</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">SKB</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">PPPK</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 flex items-center gap-1.5 group-hover:gap-2 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

    <!-- TNI -->
    <div class="glass rounded-2xl p-8 card-lift reveal reveal-d2 hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-green-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-green-400/20 transition-colors">⚔️</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">Seleksi TNI</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Bimbingan masuk TNI-AD, TNI-AL, TNI-AU — dari akademik, psikotes, hingga persiapan wawancara dan jasmani.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">AKMIL</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Bintara</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Tamtama</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Psikotes</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 flex items-center gap-1.5 group-hover:gap-2 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

    <!-- POLRI -->
    <div class="glass rounded-2xl p-8 card-lift reveal hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-blue-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-blue-400/20 transition-colors">🛡️</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">Seleksi POLRI</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Persiapan lengkap seleksi AKPOL, Bintara, dan Tamtama POLRI mencakup akademik, psikologi, dan kepribadian.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">AKPOL</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Bintara</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Tamtama</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Wawancara</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 flex items-center gap-1.5 group-hover:gap-2 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

    <!-- Sekolah Kedinasan -->
    <div class="glass rounded-2xl p-8 card-lift reveal reveal-d1 hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-purple-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-purple-400/20 transition-colors">🎓</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">Sekolah Kedinasan</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Bimbingan masuk IPDN, STAN, STIS, STIN, dan sekolah kedinasan lainnya dengan modul belajar terstruktur.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">IPDN</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">STAN</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">STIS</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">+lainnya</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 flex items-center gap-1.5 group-hover:gap-2 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

    <!-- BUMN -->
    <div class="glass rounded-2xl p-8 card-lift reveal reveal-d2 hover:border-amber-400/25 group cursor-pointer">
      <div class="w-14 h-14 rounded-2xl bg-orange-400/10 flex items-center justify-center text-2xl mb-6 group-hover:bg-orange-400/20 transition-colors">🏢</div>
      <h3 class="font-display font-extrabold text-[1.2rem] mb-3">BUMN &amp; Instansi</h3>
      <p class="text-white/45 text-[.87rem] leading-relaxed mb-5 font-light">Persiapan tes masuk BUMN, PT KAI, PLN, dan instansi negara lainnya dengan soal-soal latihan terkini.</p>
      <div class="flex flex-wrap gap-2">
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">TPA</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Psikotes</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">Bahasa Inggris</span>
        <span class="px-2.5 py-1 rounded-md bg-white/[.05] border border-white/[.07] text-[11px] text-white/50">PT KAI</span>
      </div>
      <div class="mt-6 text-[.82rem] font-semibold text-amber-400 flex items-center gap-1.5 group-hover:gap-2 transition-all">Lihat Program <span class="transition-transform group-hover:translate-x-1">→</span></div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════
     FITUR / KEUNGGULAN
════════════════════════════════════════ -->
<section id="fitur" class="relative z-10 px-6 lg:px-[5%] py-24 bg-gradient-to-b from-transparent via-navy-800/30 to-transparent">
  <div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-20 items-center">

      <!-- Left -->
      <div>
        <div class="text-[11px] font-semibold tracking-[3px] uppercase text-amber-400 mb-3 reveal">Kenapa Falcon?</div>
        <h2 class="font-display font-extrabold text-[clamp(1.9rem,4vw,2.8rem)] tracking-tight leading-tight mb-4 reveal">Platform Belajar yang <span class="text-gold">Benar-Benar Efektif</span></h2>
        <p class="text-white/45 text-[.97rem] font-light leading-relaxed mb-12 reveal">Bukan sekadar kumpulan soal — Falcon Learning Center hadir sebagai ekosistem belajar lengkap yang menemanimu dari latihan pertama hingga hari H.</p>

        <div class="space-y-4">
          <div class="flex gap-4 items-start p-4 rounded-xl hover:bg-white/[.03] transition-colors reveal group">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-amber-400/12 flex items-center justify-center text-xl group-hover:bg-amber-400/20 transition-colors">🔥</div>
            <div>
              <h4 class="font-display font-bold text-[.97rem] mb-1">Soal HOTS Terbaru</h4>
              <p class="text-white/40 text-[.84rem] leading-relaxed font-light">Bank soal diperbarui berkala sesuai kisi-kisi resmi BKN dan lembaga terkait. Latihan mendekati ujian asli.</p>
            </div>
          </div>
          <div class="flex gap-4 items-start p-4 rounded-xl hover:bg-white/[.03] transition-colors reveal reveal-d1 group">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-sky-400/12 flex items-center justify-center text-xl group-hover:bg-sky-400/20 transition-colors">🏆</div>
            <div>
              <h4 class="font-display font-bold text-[.97rem] mb-1">Ranking Nasional Real-time</h4>
              <p class="text-white/40 text-[.84rem] leading-relaxed font-light">Pantau posisimu dibanding ribuan peserta lain. Motivasi lebih tinggi dengan persaingan nyata.</p>
            </div>
          </div>
          <div class="flex gap-4 items-start p-4 rounded-xl hover:bg-white/[.03] transition-colors reveal reveal-d2 group">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-green-400/12 flex items-center justify-center text-xl group-hover:bg-green-400/20 transition-colors">💡</div>
            <div>
              <h4 class="font-display font-bold text-[.97rem] mb-1">Pembahasan Mendalam</h4>
              <p class="text-white/40 text-[.84rem] leading-relaxed font-light">Setiap soal dilengkapi pembahasan detail dengan dasar hukum dan referensi yang dapat diunduh.</p>
            </div>
          </div>
          <div class="flex gap-4 items-start p-4 rounded-xl hover:bg-white/[.03] transition-colors reveal group" style="transition-delay:.3s">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-purple-400/12 flex items-center justify-center text-xl group-hover:bg-purple-400/20 transition-colors">📈</div>
            <div>
              <h4 class="font-display font-bold text-[.97rem] mb-1">Analitik Progress Belajar</h4>
              <p class="text-white/40 text-[.84rem] leading-relaxed font-light">Dashboard personal menampilkan perkembangan nilai, topik lemah, dan rekomendasi materi prioritas.</p>
            </div>
          </div>
          <div class="flex gap-4 items-start p-4 rounded-xl hover:bg-white/[.03] transition-colors reveal group" style="transition-delay:.38s">
            <div class="w-11 h-11 shrink-0 rounded-xl bg-rose-400/12 flex items-center justify-center text-xl group-hover:bg-rose-400/20 transition-colors">🎓</div>
            <div>
              <h4 class="font-display font-bold text-[.97rem] mb-1">Simulasi CAT Resmi</h4>
              <p class="text-white/40 text-[.84rem] leading-relaxed font-light">Antarmuka identik sistem CAT BKN — tampilan, timer, dan aturan persis sama agar tidak kaget saat ujian.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Right: Ranking Card -->
      <div class="reveal">
        <div class="glass rounded-2xl overflow-hidden shadow-card">
          <div class="flex items-center justify-between px-6 py-4 bg-navy-700/60 border-b border-white/[.06]">
            <div class="font-display font-bold text-[.92rem]">🏆 Ranking Nasional — SKD CPNS</div>
            <div class="px-3 py-1 bg-amber-400/12 border border-amber-400/25 rounded-full text-[11px] text-amber-300 font-medium">🔴 Live</div>
          </div>
          <div class="p-4 space-y-1">
            <!-- Row -->
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-amber-400/[.06] border border-amber-400/10">
              <span class="w-7 text-center font-display font-bold text-amber-400 text-sm">👑</span>
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-navy-900 font-extrabold text-xs shrink-0">RK</div>
              <div class="flex-1 min-w-0"><div class="text-[.82rem] font-semibold truncate">Rizky Kurniawan</div><div class="text-[11px] text-white/35">Surabaya, Jawa Timur</div></div>
              <span class="font-display font-extrabold text-amber-400 text-[.92rem]">462</span>
            </div>
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[.03] transition-colors">
              <span class="w-7 text-center font-display font-bold text-slate-400 text-sm">2</span>
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">DP</div>
              <div class="flex-1 min-w-0"><div class="text-[.82rem] font-semibold truncate">Dewi Permata</div><div class="text-[11px] text-white/35">Jakarta Selatan</div></div>
              <span class="font-display font-extrabold text-white/70 text-[.92rem]">455</span>
            </div>
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[.03] transition-colors">
              <span class="w-7 text-center font-display font-bold text-orange-400 text-sm">3</span>
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">AF</div>
              <div class="flex-1 min-w-0"><div class="text-[.82rem] font-semibold truncate">Ahmad Fauzi</div><div class="text-[11px] text-white/35">Bandung, Jawa Barat</div></div>
              <span class="font-display font-extrabold text-white/70 text-[.92rem]">449</span>
            </div>
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[.03] transition-colors">
              <span class="w-7 text-center font-display font-semibold text-white/30 text-sm">4</span>
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">SR</div>
              <div class="flex-1 min-w-0"><div class="text-[.82rem] font-semibold truncate">Siti Rahayu</div><div class="text-[11px] text-white/35">Yogyakarta</div></div>
              <span class="font-display font-extrabold text-white/70 text-[.92rem]">441</span>
            </div>
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-white/[.03] transition-colors">
              <span class="w-7 text-center font-display font-semibold text-white/30 text-sm">5</span>
              <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">BH</div>
              <div class="flex-1 min-w-0"><div class="text-[.82rem] font-semibold truncate">Bagas Hendra</div><div class="text-[11px] text-white/35">Medan, Sumatera Utara</div></div>
              <span class="font-display font-extrabold text-white/70 text-[.92rem]">436</span>
            </div>

            <!-- Your rank -->
            <div class="mx-0 mt-2 p-3 flex items-center justify-between bg-sky-400/[.06] border border-sky-400/15 rounded-xl">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-navy-600 border border-white/10 flex items-center justify-center text-white/40 text-xs font-bold shrink-0">?</div>
                <div><div class="text-[.8rem] font-semibold">Posisimu saat ini</div><div class="text-[11px] text-white/35">Belum ikut tryout</div></div>
              </div>
              <a href="https://s.id/falconlearningcenter" target="_blank" class="text-[11px] text-sky-400 font-semibold hover:text-sky-300 transition-colors">Mulai →</a>
            </div>
          </div>
        </div>

        <!-- Mini stats -->
        <div class="grid grid-cols-3 gap-3 mt-4">
          <div class="glass rounded-xl p-4 text-center">
            <div class="font-display font-extrabold text-[1.4rem] text-gold">SKD</div>
            <div class="text-[11px] text-white/40 mt-0.5">Simulasi CAT</div>
          </div>
          <div class="glass rounded-xl p-4 text-center">
            <div class="font-display font-extrabold text-[1.4rem] text-gold">SKB</div>
            <div class="text-[11px] text-white/40 mt-0.5">Kompetensi Bidang</div>
          </div>
          <div class="glass rounded-xl p-4 text-center">
            <div class="font-display font-extrabold text-[1.4rem] text-gold">PSI</div>
            <div class="text-[11px] text-white/40 mt-0.5">Tes Psikotes</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     HARGA
════════════════════════════════════════ -->
<section id="harga" class="relative z-10 px-6 lg:px-[5%] py-24">

  <div class="text-center mb-16 reveal">
    <div class="inline-block text-[11px] font-semibold tracking-[3px] uppercase text-amber-400 mb-3">Paket Belajar</div>
    <h2 class="font-display font-extrabold text-[clamp(1.9rem,4vw,2.9rem)] tracking-tight leading-tight mb-4">Investasi <span class="text-gold">Paling Worth It</span> untuk Kariermu</h2>
    <p class="text-white/45 text-[.97rem] font-light max-w-[520px] mx-auto leading-relaxed">Mulai gratis tanpa perlu kartu kredit. Upgrade kapan saja untuk fitur premium yang lebih lengkap.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto items-start">

    <!-- Free -->
    <div class="glass rounded-2xl p-8 flex flex-col reveal card-lift">
      <div class="text-[11px] uppercase tracking-[2px] text-white/40 mb-3 font-medium">Gratis</div>
      <div class="font-display font-extrabold text-[2.5rem] tracking-tight leading-none mb-1">Rp 0</div>
      <div class="text-white/40 text-[.82rem] mb-8">Selamanya gratis</div>
      <div class="h-px bg-white/[.07] mb-7"></div>
      <ul class="space-y-3 flex-1 mb-8">
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">5 tryout SKD per bulan</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Pembahasan teks dasar</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Ranking nasional</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">E-sertifikat digital</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-white/20 mt-px shrink-0">✗</span><span class="text-white/25">Tryout STIN &amp; POLRI</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-white/20 mt-px shrink-0">✗</span><span class="text-white/25">Pembahasan video</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-white/20 mt-px shrink-0">✗</span><span class="text-white/25">Analitik performa</span></li>
      </ul>
      <a href="https://s.id/falconlearningcenter" target="_blank" class="w-full py-3 text-center rounded-xl border border-white/10 text-white font-display font-bold text-[.9rem] hover:border-amber-400/50 hover:text-amber-400 transition-all block">Mulai Gratis</a>
    </div>

    <!-- Pro (Popular) -->
    <div class="relative rounded-2xl p-8 flex flex-col reveal reveal-d1 card-lift shadow-glow-amber" style="background:linear-gradient(145deg,rgba(245,158,11,.12),rgba(245,158,11,.04));border:1px solid rgba(245,158,11,.3)">
      <div class="absolute -top-px left-1/2 -translate-x-1/2 px-5 py-1 bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-[11px] tracking-wider rounded-b-xl">✨ TERPOPULER</div>
      <div class="text-[11px] uppercase tracking-[2px] text-amber-400 mb-3 font-medium mt-2">Pro</div>
      <div class="font-display font-extrabold text-[2.5rem] tracking-tight leading-none text-gold mb-1">Rp 79K</div>
      <div class="text-amber-400/60 text-[.82rem] mb-1">per bulan</div>
      <div class="text-white/30 text-[.75rem] mb-8">atau Rp 599K/tahun · hemat 37%</div>
      <div class="h-px bg-amber-400/20 mb-7"></div>
      <ul class="space-y-3 flex-1 mb-8">
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Tryout CPNS, TNI, POLRI, STIN unlimited</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Pembahasan video &amp; PDF lengkap</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Analitik performa detail</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Mode belajar adaptif</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Materi SKB &amp; Psikotes lengkap</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/85">Akses komunitas Discord</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-white/20 mt-px shrink-0">✗</span><span class="text-white/25">Mentoring 1-on-1</span></li>
      </ul>
      <a href="https://s.id/falconlearningcenter" target="_blank" class="w-full py-3 text-center rounded-xl bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-[.9rem] hover:shadow-glow-amber hover:-translate-y-px transition-all block">Mulai Pro Sekarang</a>
    </div>

    <!-- Elite -->
    <div class="glass rounded-2xl p-8 flex flex-col reveal reveal-d2 card-lift">
      <div class="text-[11px] uppercase tracking-[2px] text-white/40 mb-3 font-medium">Elite</div>
      <div class="font-display font-extrabold text-[2.5rem] tracking-tight leading-none mb-1">Rp 149K</div>
      <div class="text-white/40 text-[.82rem] mb-1">per bulan</div>
      <div class="text-white/25 text-[.75rem] mb-8">atau Rp 999K/tahun · hemat 44%</div>
      <div class="h-px bg-white/[.07] mb-7"></div>
      <ul class="space-y-3 flex-1 mb-8">
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Semua fitur Pro</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Mentoring 1-on-1 dengan tutor</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Live class &amp; webinar eksklusif</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Prediksi soal ujian terbaru</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Bimbel online intensif</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Garansi uang kembali 30 hari</span></li>
        <li class="flex gap-2.5 text-[.84rem]"><span class="text-emerald-400 mt-px shrink-0">✓</span><span class="text-white/70">Prioritas support 24/7</span></li>
      </ul>
      <a href="https://s.id/falconlearningcenter" target="_blank" class="w-full py-3 text-center rounded-xl border border-amber-400/30 text-amber-400 font-display font-bold text-[.9rem] hover:bg-amber-400/10 transition-all block">Mulai Elite</a>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════
     TESTIMONI
════════════════════════════════════════ -->
<section id="testimoni" class="relative z-10 px-6 lg:px-[5%] py-24">

  <div class="text-center mb-16 reveal">
    <div class="inline-block text-[11px] font-semibold tracking-[3px] uppercase text-amber-400 mb-3">Testimoni Alumni</div>
    <h2 class="font-display font-extrabold text-[clamp(1.9rem,4vw,2.9rem)] tracking-tight leading-tight mb-4">Mereka Sudah <span class="text-gold">Membuktikannya</span></h2>
    <p class="text-white/45 text-[.97rem] font-light max-w-[480px] mx-auto leading-relaxed">Ratusan peserta telah berhasil lulus berkat bimbingan intensif dan tryout berkualitas di Falcon Learning Center.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

    <div class="glass rounded-2xl p-7 card-lift reveal hover:border-amber-400/20">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Tryout SKD-nya sangat mendekati ujian asli. Materinya relevan dan pembahasan videonya sangat membantu. Alhamdulillah lulus SKD dengan skor 432!"</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-navy-900 font-extrabold text-xs shrink-0">RN</div>
        <div><div class="text-[.84rem] font-semibold">Rizal Nugraha</div><div class="text-[11px] text-white/35">Lulus CPNS Kemenkeu 2024</div></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-7 card-lift reveal reveal-d1 hover:border-amber-400/20 md:mt-7">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Program STIN-nya eksklusif banget, materi yang jarang ada di platform lain. Komunitas Discord-nya juga sangat aktif dan supportif!"</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-indigo-400 to-indigo-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">AP</div>
        <div><div class="text-[.84rem] font-semibold">Anisa Putri</div><div class="text-[11px] text-white/35">Calon Taruna STIN 2024</div></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-7 card-lift reveal reveal-d2 hover:border-amber-400/20">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Fitur analitik progress belajarnya luar biasa. Saya tahu persis di mana kelemahan saya. Alhamdulillah lolos Bintara POLRI setelah 3 bulan belajar di sini."</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">BS</div>
        <div><div class="text-[.84rem] font-semibold">Budi Santoso</div><div class="text-[11px] text-white/35">Lulus Bintara POLRI 2024</div></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-7 card-lift reveal hover:border-amber-400/20">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Mentor di Falcon sangat responsif dan paham kebutuhan peserta. Simulasi CAT-nya benar-benar mirip ujian asli. Rekomen banget buat yang serius!"</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-rose-400 to-rose-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">DM</div>
        <div><div class="text-[.84rem] font-semibold">Diana Maharani</div><div class="text-[11px] text-white/35">Lulus IPDN 2023</div></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-7 card-lift reveal reveal-d1 hover:border-amber-400/20 md:mt-7">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Soal-soal Psikotesnya sangat lengkap dan variatif. Berbeda dengan platform lain, pembahasan di Falcon benar-benar detail sampai ke konsep dasarnya."</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-violet-400 to-violet-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">FH</div>
        <div><div class="text-[.84rem] font-semibold">Fahmi Hidayat</div><div class="text-[11px] text-white/35">Lulus Tamtama TNI-AD 2024</div></div>
      </div>
    </div>

    <div class="glass rounded-2xl p-7 card-lift reveal reveal-d2 hover:border-amber-400/20">
      <div class="flex gap-0.5 mb-4">★★★★★</div>
      <p class="text-white/50 text-[.87rem] leading-relaxed italic font-light mb-5">"Dari tryout pertama scoring 280 sampai bisa tembus 398 dalam 2 bulan! Analitik belajarnya benar-benar membantu fokus ke materi yang paling penting."</p>
      <div class="flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-gradient-to-br from-cyan-400 to-cyan-600 flex items-center justify-center text-white font-extrabold text-xs shrink-0">NR</div>
        <div><div class="text-[.84rem] font-semibold">Nadia Rahmawati</div><div class="text-[11px] text-white/35">Lulus CPNS BPS 2024</div></div>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════
     CTA
════════════════════════════════════════ -->
<section class="relative z-10 px-6 lg:px-[5%] py-16 pb-24">
  <div class="reveal rounded-3xl overflow-hidden relative" style="background:linear-gradient(135deg,rgba(11,23,53,.9),rgba(15,32,72,.9));border:1px solid rgba(245,158,11,.2)">

    <!-- glow -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[300px] rounded-full bg-amber-500/10 blur-[80px] pointer-events-none"></div>

    <!-- Falcon badge -->
    <div class="absolute top-8 right-8 text-[6rem] opacity-[.06] pointer-events-none select-none font-display font-extrabold">🦅</div>

    <div class="relative z-10 text-center px-8 py-20">
      <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-amber-600 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-6 shadow-glow-amber">🦅</div>
      <h2 class="font-display font-extrabold text-[clamp(1.9rem,4.5vw,3rem)] tracking-tight mb-4">Siap Terbang Tinggi<br/>Bersama Falcon?</h2>
      <p class="text-white/45 text-[1rem] font-light max-w-[440px] mx-auto mb-9 leading-relaxed">Bergabunglah dengan ratusan pejuang abdi negara. Daftar gratis sekarang dan mulai persiapan seriusmu!</p>
      <div class="flex flex-wrap justify-center gap-4">
        <a href="https://s.id/falconlearningcenter" target="_blank"
           class="inline-flex items-center gap-2 px-9 py-3.5 bg-gradient-to-r from-amber-400 to-amber-600 text-navy-900 font-display font-extrabold text-[1rem] rounded-xl hover:-translate-y-0.5 hover:shadow-glow-amber transition-all">
          🚀 Daftar Gratis Sekarang
        </a>
        
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════
     FOOTER
════════════════════════════════════════ -->
<footer id="kontak" class="relative z-10 bg-slate-900/80 backdrop-blur-md border-t border-white/[.05] px-6 lg:px-[5%] pt-16 pb-8">
  <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-12 mb-14">

    <div class="xl:col-span-1">
      <div class="flex items-center gap-2.5 mb-6">
        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/20">
            <img src="{{ asset('images/icon.png') }}" alt="Falcon" class="w-7 h-7 object-contain brightness-0 invert">
        </div>
        <div class="leading-tight">
          <span class="font-display font-bold text-lg tracking-tight text-white text-[1.1rem]">Falcon</span>
          <span class="font-display font-bold text-lg tracking-tight text-amber-500 text-[1.1rem]"> Learning</span>
          <div class="text-[9px] text-white/30 tracking-[.2em] uppercase font-medium -mt-1">Center</div>
        </div>
      </div>
      <p class="text-white/50 text-[.84rem] leading-relaxed font-light mb-6 max-w-sm">
        Est. 2018 — Komunitas belajar online STIN, BIN, CPNS, TNI, POLRI, BUMN & Sekolah Kedinasan. Dipercaya ratusan pejuang abdi negara.
      </p>
      
      <div class="flex gap-3">
        <a href="https://www.instagram.com/falconlearningcenter" target="_blank" class="group w-9 h-9 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center hover:border-amber-500/50 hover:bg-amber-500/10 transition-all duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white/40 group-hover:text-amber-500 transition-colors"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
        </a>
        <a href="https://www.tiktok.com/@falconlearningcenter" target="_blank" class="group w-9 h-9 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center hover:border-amber-500/50 hover:bg-amber-500/10 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white/40 group-hover:text-amber-500 transition-colors"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
        </a>
        <a href="https://wa.me/" target="_blank" class="group w-9 h-9 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center hover:border-emerald-500/50 hover:bg-emerald-500/10 transition-all duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-white/40 group-hover:text-emerald-500 transition-colors"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        </a>
      </div>
    </div>

    <div>
      <h4 class="text-white font-semibold text-sm mb-6 uppercase tracking-wider">Program</h4>
      <ul class="space-y-3">
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-amber-500 transition-all flex items-center group"><span class="w-0 group-hover:w-2 h-0.5 bg-amber-500 mr-0 group-hover:mr-2 transition-all"></span>Tryout STIN & BIN</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-amber-500 transition-all flex items-center group"><span class="w-0 group-hover:w-2 h-0.5 bg-amber-500 mr-0 group-hover:mr-2 transition-all"></span>CPNS & PPPK</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-amber-500 transition-all flex items-center group"><span class="w-0 group-hover:w-2 h-0.5 bg-amber-500 mr-0 group-hover:mr-2 transition-all"></span>TNI & POLRI</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-amber-500 transition-all flex items-center group"><span class="w-0 group-hover:w-2 h-0.5 bg-amber-500 mr-0 group-hover:mr-2 transition-all"></span>Sekolah Kedinasan</a></li>
      </ul>
    </div>

    <div>
      <h4 class="text-white font-semibold text-sm mb-6 uppercase tracking-wider">Fitur Belajar</h4>
      <ul class="space-y-3">
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-white transition-colors flex items-center gap-2">Simulasi CAT Online</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-white transition-colors flex items-center gap-2">Materi Psikotes</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-white transition-colors flex items-center gap-2">Ranking Nasional</a></li>
        <li><a href="#" class="text-white/40 text-[.84rem] hover:text-white transition-colors flex items-center gap-2">E-Sertifikat</a></li>
      </ul>
    </div>

    <div>
      <h4 class="text-white font-semibold text-sm mb-6 uppercase tracking-wider">Hubungi Kami</h4>
      <ul class="space-y-4">
        <li class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
            </div>
            <a href="https://instagram.com/falconlearningcenter" class="text-white/50 hover:text-white text-[.84rem] transition-colors">falconlearningcenter</a>
        </li>
        <li class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            </div>
            <a href="https://s.id/falconlearningcenter" class="text-sky-400/80 hover:text-sky-400 text-[.84rem] transition-colors font-medium">Linktree Falcon</a>
        </li>
        <li class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <a href="/" class="text-white/50 hover:text-white text-[.84rem] transition-colors">falconersindonesia</a>
        </li>
      </ul>
    </div>
  </div>

  <div class="pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-[.78rem] text-white/30">
    <div class="order-2 md:order-1">
        &copy; 2026 <span class="text-white/50 font-medium">Falcon Learning Center</span>. All rights reserved.
    </div>
    <div class="order-1 md:order-2 flex items-center gap-1.5 bg-white/5 px-3 py-1.5 rounded-full border border-white/10">
        <span>Made with</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="currentColor" class="text-red-500"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
        <span>untuk para pejuang abdi negara</span>
        <span class="ml-1 grayscale hover:grayscale-0 transition-all">🇮🇩</span>
    </div>
  </div>
</footer>
<!-- ═══════════════════════════════════════
     SCRIPTS
════════════════════════════════════════ -->
<script>
  /* Mobile nav */
  function toggleMenu() {
    document.getElementById('mobileMenu').classList.toggle('open');
  }

  /* Navbar scroll */
  window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    nav.style.background = window.scrollY > 60
      ? 'rgba(3,9,26,0.92)'
      : 'rgba(3,9,26,0.70)';
  });

  /* Scroll reveal */
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) { e.target.classList.add('in'); observer.unobserve(e.target); }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

  /* Animated counter */
  function animateCount(el, target) {
    const suffix = el.dataset.suffix ?? '+';
    const isYear = target === 2018;
    const dur = 1600;
    const start = performance.now();
    const fmt = n => isYear ? 'Est. ' + n : (n >= 1000 ? (n/1000).toFixed(1)+'K' : n) + suffix;
    (function step(now) {
      const p = Math.min((now - start) / dur, 1);
      const ease = 1 - Math.pow(1 - p, 3);
      el.textContent = fmt(Math.round(ease * target));
      if (p < 1) requestAnimationFrame(step);
      else el.textContent = fmt(target);
    })(start);
  }
  const cio = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        animateCount(e.target, parseInt(e.target.dataset.target));
        cio.unobserve(e.target);
      }
    });
  }, { threshold: 0.5 });
  document.querySelectorAll('.count-num').forEach(el => cio.observe(el));

  /* CAT Mockup Timer */
  let m = 87, s = 34;
  setInterval(() => {
    if (--s < 0) { s = 59; if (--m < 0) m = s = 0; }
    const el = document.getElementById('heroTimer');
    if (el) el.textContent = `${String(m).padStart(2,'0')}:${String(s).padStart(2,'0')}`;
  }, 1000);

  /* Soal navigator */
  (function buildNav() {
    const nav = document.getElementById('soalNav');
    if (!nav) return;
    for (let i = 1; i <= 12; i++) {
      const d = document.createElement('div');
      d.className = i < 8
        ? 'w-6 h-6 rounded-md bg-amber-400/20 border border-amber-400/40 text-amber-400 text-[10px] font-bold flex items-center justify-center'
        : i === 8
        ? 'w-6 h-6 rounded-md bg-amber-400 text-navy-900 text-[10px] font-bold flex items-center justify-center'
        : 'w-6 h-6 rounded-md border border-white/[.07] text-white/25 text-[10px] flex items-center justify-center';
      d.textContent = i;
      nav.appendChild(d);
    }
  })();
</script>
</body>
</html>