<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Maktrip MakKencer') — Sewa Perlengkapan Gunung & Glamping</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico?v=3') }}">
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    {{-- Tailwind CDN with Alpine Design System config --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary':                  '#34482d',
                        'primary-container':        '#4b6043',
                        'on-primary':               '#ffffff',
                        'on-primary-container':     '#c1d9b5',
                        'secondary':                '#526349',
                        'secondary-container':      '#d5e9c7',
                        'on-secondary':             '#ffffff',
                        'on-secondary-container':   '#58694f',
                        'tertiary':                 '#573e1d',
                        'tertiary-container':       '#705531',
                        'on-tertiary-container':    '#f1cc9f',
                        'error':                    '#ba1a1a',
                        'error-container':          '#ffdad6',
                        'on-error-container':       '#93000a',
                        'surface':                  '#faf9f4',
                        'surface-dim':              '#dbdad5',
                        'surface-bright':           '#faf9f4',
                        'surface-container-lowest': '#ffffff',
                        'surface-container-low':    '#f5f4ef',
                        'surface-container':        '#efeee9',
                        'surface-container-high':   '#e9e8e3',
                        'surface-container-highest':'#e3e3de',
                        'on-surface':               '#1b1c19',
                        'on-surface-variant':       '#444840',
                        'outline':                  '#74786f',
                        'outline-variant':          '#c4c8bd',
                        'inverse-surface':          '#30312e',
                        'inverse-on-surface':       '#f2f1ec',
                        'inverse-primary':          '#b6cdaa',
                        'surface-tint':             '#4f6447',
                        'primary-fixed':            '#d1eac4',
                        'primary-fixed-dim':        '#b6cdaa',
                        'on-primary-fixed':         '#0d2009',
                        'on-primary-fixed-variant': '#384c31',
                        'secondary-fixed':          '#d5e9c7',
                        'secondary-fixed-dim':      '#b9ccac',
                        'on-secondary-fixed':       '#101f0b',
                        'on-secondary-fixed-variant':'#3b4b33',
                        'tertiary-fixed':           '#ffddb5',
                        'tertiary-fixed-dim':       '#e5c094',
                        'on-tertiary-fixed':        '#2a1800',
                        'on-tertiary-fixed-variant':'#5b4220',
                        'background':               '#faf9f4',
                        'on-background':            '#1b1c19',
                        'surface-variant':          '#e3e3de',
                        'on-secondary-fixed-variant':'#3b4b33',
                    },
                    fontFamily: {
                        'display':          ['"Playfair Display"', 'serif'],
                        'headline':         ['"Playfair Display"', 'serif'],
                        'body':             ['"Plus Jakarta Sans"', 'sans-serif'],
                        'label':            ['"Plus Jakarta Sans"', 'sans-serif'],
                        'title':            ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    fontSize: {
                        'display':          ['56px', { lineHeight: '64px', letterSpacing: '-0.02em', fontWeight: '600' }],
                        'display-mobile':   ['38px', { lineHeight: '44px', letterSpacing: '-0.01em', fontWeight: '600' }],
                        'headline-lg':      ['40px', { lineHeight: '48px', letterSpacing: '-0.01em', fontWeight: '500' }],
                        'headline-lg-mobile':['30px',{ lineHeight: '36px', fontWeight: '500' }],
                        'headline-md':      ['28px', { lineHeight: '36px', fontWeight: '500' }],
                        'headline-sm':      ['22px', { lineHeight: '28px', fontWeight: '600' }],
                        'title-lg':         ['18px', { lineHeight: '26px', letterSpacing: '0.01em', fontWeight: '600' }],
                        'title-md':         ['16px', { lineHeight: '24px', fontWeight: '600' }],
                        'body-lg':          ['16px', { lineHeight: '26px', fontWeight: '400' }],
                        'body-md':          ['14px', { lineHeight: '22px', fontWeight: '400' }],
                        'label-md':         ['12px', { lineHeight: '16px', letterSpacing: '0.08em', fontWeight: '600' }],
                        'label-sm':         ['11px', { lineHeight: '14px', letterSpacing: '0.1em', fontWeight: '600' }],
                    },
                    borderRadius: {
                        'none': '0px',
                        'DEFAULT': '2px',
                        'sm': '2px',
                        'md': '2px',
                        'lg': '2px',
                        'xl': '2px',
                        'full': '9999px',
                    },
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body { overscroll-behavior: none; }

        /* Base typographic assignments */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f4ef;
            color: #1b1c19;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            color: #263322;
        }

        /* Olive text-glow for highlighted numbers / headings */
        .text-glow {
            text-shadow: 0 2px 12px rgba(75, 96, 67, 0.25);
        }
        .text-glow-sm {
            text-shadow: 0 1px 8px rgba(75, 96, 67, 0.2);
        }

        /* Material Symbols utility */
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
            line-height: 1;
        }

        /* Hide scrollbar while keeping scroll */
        ::-webkit-scrollbar { display: none; }
        * { scrollbar-width: none; }

        /* Nav active state */
        .nav-link-active {
            color: #34482d !important;
            font-weight: 700 !important;
            border-bottom: 2px solid #4b6043;
            padding-bottom: 2px;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-surface-container-low text-on-surface antialiased min-h-screen flex flex-col">

    {{-- ═══════════════ NAVBAR ═══════════════ --}}
    <header class="fixed top-0 left-0 right-0 z-50 bg-surface-container-low border-b border-outline-variant">
        <div class="h-[72px] max-w-7xl mx-auto px-6 md:px-10 flex items-center justify-between gap-4">

            {{-- Logo + Brand --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                <img src="{{ asset('images/maktrip-logo.png') }}"
                     alt="Maktrip MakKencer Logo"
                     class="h-8 w-auto object-contain">
                <span class="font-headline text-title-lg tracking-[0.15em] uppercase font-bold text-primary hidden sm:block">
                    Maktrip MakKencer
                </span>
            </a>

            {{-- Desktop Nav --}}
            @php $cartCount = array_sum(array_map('intval', session('booking_cart', []))); @endphp
            <nav class="hidden md:flex items-center gap-6 lg:gap-7">
                <a href="{{ route('home') }}"
                   class="font-label text-label-md uppercase tracking-wider transition-colors {{ request()->routeIs('home') ? 'text-primary font-bold border-b-2 border-primary-container pb-0.5' : 'text-secondary hover:text-primary' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}"
                   class="font-label text-label-md uppercase tracking-wider transition-colors {{ request()->routeIs('catalog.*') ? 'text-primary font-bold border-b-2 border-primary-container pb-0.5' : 'text-secondary hover:text-primary' }}">
                    Alat &amp; Paket
                </a>
                <a href="{{ route('booking.index') }}"
                   class="font-label text-label-md uppercase tracking-wider transition-colors inline-flex items-center gap-1.5 {{ request()->routeIs('booking.*') ? 'text-primary font-bold border-b-2 border-primary-container pb-0.5' : 'text-secondary hover:text-primary' }}">
                    Pesan Alat
                    @if($cartCount > 0)
                        <span class="px-1.5 py-0.5 bg-primary-container text-on-primary text-[10px] font-bold leading-none">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('checkin.cek') }}"
                   class="font-label text-label-md uppercase tracking-wider transition-colors {{ request()->routeIs('checkin.*') ? 'text-primary font-bold border-b-2 border-primary-container pb-0.5' : 'text-secondary hover:text-primary' }}">
                    Cek Booking
                </a>
                <a href="{{ route('articles.index') }}"
                   class="font-label text-label-md uppercase tracking-wider transition-colors {{ request()->routeIs('articles.*') ? 'text-primary font-bold border-b-2 border-primary-container pb-0.5' : 'text-secondary hover:text-primary' }}">
                    Jurnal &amp; Panduan
                </a>
            </nav>

            {{-- Auth Buttons --}}
            <div class="flex items-center gap-2 md:gap-3 shrink-0">
                @guest
                    <a href="{{ route('login') }}"
                       class="hidden sm:inline-flex items-center justify-center bg-primary-container text-on-primary px-4 py-2 font-label text-label-md font-semibold tracking-wider uppercase hover:bg-primary transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="hidden md:inline-flex items-center justify-center border border-primary-container text-primary-container px-4 py-2 font-label text-label-md font-semibold tracking-wider uppercase hover:bg-surface-container transition-colors">
                        Daftar
                    </a>
                @endguest

                @auth
                    @if(Auth::user()->isStaff())
                        <a href="{{ route('panel.dashboard') }}"
                           class="hidden sm:inline-flex items-center gap-1.5 bg-primary-container text-on-primary px-3 py-1.5 font-label text-label-sm font-semibold tracking-wider uppercase hover:bg-primary transition-colors">
                            <span class="material-symbols-outlined text-[16px]">dashboard</span>
                            Panel
                        </a>
                    @endif
                    <a href="{{ route('profile.index') }}"
                       class="font-label text-label-md uppercase tracking-wider text-secondary hover:text-primary transition-colors hidden md:block {{ request()->routeIs('profile.*') ? 'text-primary font-bold' : '' }}">
                        {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-9 h-9 border border-outline-variant bg-surface-container-lowest flex items-center justify-center text-primary hover:border-primary-container hover:bg-surface-container transition-colors"
                                title="Keluar">
                            <span class="material-symbols-outlined text-[18px]">logout</span>
                        </button>
                    </form>
                    <a href="{{ route('profile.index') }}"
                       class="w-9 h-9 bg-primary-container text-on-primary flex items-center justify-center font-label text-label-sm font-bold uppercase"
                       title="Profil Saya">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </a>
                @endauth

                {{-- Mobile hamburger --}}
                <button id="mobile-menu-btn"
                        class="md:hidden w-9 h-9 border border-outline-variant flex items-center justify-center text-primary hover:bg-surface-container transition-colors"
                        aria-label="Menu">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-outline-variant bg-surface-container-low">
            <nav class="flex flex-col divide-y divide-outline-variant">
                <a href="{{ route('home') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary {{ request()->routeIs('home') ? 'font-bold bg-surface-container' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary {{ request()->routeIs('catalog.*') ? 'font-bold bg-surface-container' : '' }}">
                    Alat &amp; Paket
                </a>
                <a href="{{ route('booking.index') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary flex items-center justify-between {{ request()->routeIs('booking.*') ? 'font-bold bg-surface-container' : '' }}">
                    <span>Pesan Alat</span>
                    @if($cartCount > 0)
                        <span class="px-2 py-0.5 bg-primary-container text-on-primary text-[10px] font-bold">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('checkin.cek') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary {{ request()->routeIs('checkin.*') ? 'font-bold bg-surface-container' : '' }}">
                    Cek Booking
                </a>
                <a href="{{ route('articles.index') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary {{ request()->routeIs('articles.*') ? 'font-bold bg-surface-container' : '' }}">
                    Jurnal &amp; Panduan
                </a>
                @guest
                    <a href="{{ route('login') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary">Masuk</a>
                    <a href="{{ route('register') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary">Daftar</a>
                @endguest
                @auth
                    @if(Auth::user()->isStaff())
                        <a href="{{ route('panel.dashboard') }}"
                           class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary font-bold bg-secondary-container/30 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">dashboard</span>
                            Panel Staff &amp; Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.index') }}" class="px-6 py-3.5 font-label text-label-md uppercase tracking-wider text-primary">
                        Profil — {{ Auth::user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="px-6 py-3.5">
                        @csrf
                        <button type="submit" class="font-label text-label-md uppercase tracking-wider text-primary">Keluar</button>
                    </form>
                @endauth
            </nav>
        </div>
    </header>

    {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
    <main class="flex-1 pt-[72px]">
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="fixed top-20 right-4 z-50 bg-surface-container-lowest border border-primary-container px-5 py-3 font-label text-label-md text-primary flex items-center gap-2 max-w-sm" id="flash-success">
                <span class="material-symbols-outlined text-[16px]">check_circle</span>
                {{ session('success') }}
                <button onclick="document.getElementById('flash-success').remove()" class="ml-auto text-secondary hover:text-primary">
                    <span class="material-symbols-outlined text-[14px]">close</span>
                </button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- ═══════════════ FOOTER ═══════════════ --}}
    <footer class="bg-inverse-surface text-inverse-on-surface border-t border-outline-variant">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-on-primary/20">

                {{-- Brand Column --}}
                <div class="md:col-span-4 space-y-5">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/maktrip-logo.png') }}"
                             alt="Maktrip MakKencer"
                             class="h-9 w-auto object-contain brightness-200 invert">
                        <span class="font-headline text-title-lg tracking-[0.15em] uppercase font-bold text-inverse-on-surface">
                            Maktrip MakKencer
                        </span>
                    </div>
                    <p class="font-body text-body-md text-inverse-on-surface/70 leading-relaxed max-w-xs">
                        Platform penyewaan perlengkapan gunung & glamping berkualitas ekspedisi. Teruji cuaca ekstrem, siap pakai setiap saat.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="font-label text-label-sm uppercase tracking-widest text-inverse-on-surface/50">Pos Operasional:</span>
                        <span class="font-label text-label-sm font-bold text-inverse-primary">Kaliurang &amp; Selo</span>
                    </div>
                </div>

                {{-- Links --}}
                <div class="md:col-span-2 space-y-4">
                    <h3 class="font-label text-label-md uppercase tracking-widest text-inverse-primary font-bold">Navigasi</h3>
                    <ul class="space-y-3">
                        <li><a href="{{ route('home') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Beranda</a></li>
                        <li><a href="{{ route('catalog.index') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Katalog Alat</a></li>
                        <li><a href="{{ route('booking.index') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Pesan Alat</a></li>
                        <li><a href="{{ route('checkin.cek') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Cek Booking</a></li>
                        <li><a href="{{ route('articles.index') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Jurnal &amp; Panduan</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2 space-y-4">
                    <h3 class="font-label text-label-md uppercase tracking-widest text-inverse-primary font-bold">Akun</h3>
                    <ul class="space-y-3">
                        @guest
                            <li><a href="{{ route('login') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Masuk</a></li>
                            <li><a href="{{ route('register') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Daftar</a></li>
                        @endguest
                        @auth
                            <li><a href="{{ route('profile.index') }}" class="font-body text-body-md text-inverse-on-surface/70 hover:text-inverse-on-surface transition-colors">Profil Saya</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-4">
                    <h3 class="font-label text-label-md uppercase tracking-widest text-inverse-primary font-bold">Kontak &amp; Lokasi</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 font-body text-body-md text-inverse-on-surface/70">
                            <span class="material-symbols-outlined text-[16px] mt-0.5 text-inverse-primary">pin_drop</span>
                            Jl. Kaliurang Km 20, Pos Basecamp MakKencer, Sleman, Yogyakarta
                        </li>
                        <li class="flex items-center gap-2 font-body text-body-md text-inverse-on-surface/70">
                            <span class="material-symbols-outlined text-[16px] text-inverse-primary">call</span>
                            +62 812-XXXX-XXXX
                        </li>
                        <li class="flex items-center gap-2 font-body text-body-md text-inverse-on-surface/70">
                            <span class="material-symbols-outlined text-[16px] text-inverse-primary">mail</span>
                            info@maktripmakkencer.id
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Footer Bottom --}}
            <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="font-label text-label-sm text-inverse-on-surface/50 uppercase tracking-widest">
                    &copy; {{ date('Y') }} Maktrip MakKencer. Platform Ekspedisi Nusantara.
                </p>
                <div class="flex items-center gap-2">
                    <span class="inline-block w-1.5 h-1.5 bg-inverse-primary"></span>
                    <span class="font-label text-label-sm text-inverse-on-surface/50 uppercase tracking-widest">Sterilisasi Standar Medis</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Mobile Menu Toggle Script --}}
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');
        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
