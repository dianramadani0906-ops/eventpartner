<!DOCTYPE html>
<html lang="id" class="scroll-smooth" data-smooth-scroll="{{ $smoothScroll ?? 'on' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EVENTPARTNER - Platform Manajemen Sponsorship Event')</title>
    <meta name="description" content="@yield('meta_description', 'Sistem Informasi Manajemen Sponsorship dan Kerja Sama Event Berbasis Web yang menghubungkan penyelenggara event dengan sponsor potensial.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-body antialiased relative min-h-screen flex flex-col bg-canvas text-foreground">

    <!-- Background Decorative Blobs -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute top-[-10%] left-[-10%] w-[40vw] h-[40vw] bg-primary/20 rounded-full mix-blend-multiply filter blur-[80px] animate-blob-float"></div>
        <div class="absolute top-[20%] right-[-5%] w-[35vw] h-[35vw] bg-secondary/15 rounded-full mix-blend-multiply filter blur-[80px] animate-blob-float-delayed"></div>
        <div class="absolute bottom-[-15%] left-[20%] w-[45vw] h-[45vw] bg-tertiary/15 rounded-full mix-blend-multiply filter blur-[100px] animate-blob-float"></div>
    </div>

    <!-- Sticky Navigation Bar -->
    <div x-data="{ mobileOpen: false }">
        <nav id="main-nav" class="fixed w-full top-0 z-50 transition-all duration-300 px-4 sm:px-6 py-4">
            <div class="max-w-7xl mx-auto glass-nav rounded-full px-5 sm:px-6 py-3 flex items-center justify-between border border-white/50">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-lg transform transition-transform group-hover:rotate-12">
                        <iconify-icon icon="solar:handshake-bold-duotone" class="text-white text-2xl"></iconify-icon>
                    </div>
                    <span class="font-heading font-black text-xl tracking-tight text-foreground">EVENT<span class="text-primary">PARTNER</span></span>
                </a>

                <div class="hidden lg:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm transition-colors {{ request()->routeIs('home') ? 'font-bold text-primary' : 'font-semibold text-muted hover:text-primary' }}">Beranda</a>
                    <a href="{{ route('events.index') }}" class="text-sm transition-colors {{ request()->routeIs('events.*') ? 'font-bold text-primary' : 'font-semibold text-muted hover:text-primary' }}">Jelajahi Event</a>
                    <a href="{{ route('home') }}#how-it-works" class="text-sm font-semibold text-muted hover:text-primary transition-colors">Cara Kerja</a>
                    <a href="{{ route('home') }}#features" class="text-sm font-semibold text-muted hover:text-primary transition-colors">Fitur</a>
                    <a href="{{ route('home') }}#contact" class="text-sm font-semibold text-muted hover:text-primary transition-colors">Kontak</a>
                </div>

                <div class="hidden lg:flex items-center gap-3">
                    @auth
                        <a href="{{ route('notifications.index') }}" class="relative w-10 h-10 rounded-xl clay-surface flex items-center justify-center text-foreground hover:text-primary transition-colors" aria-label="Notifikasi">
                            <iconify-icon icon="solar:bell-bing-bold-duotone" class="text-xl"></iconify-icon>
                            @if(auth()->user()->unreadNotifications()->count() > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-secondary text-white text-[10px] font-bold flex items-center justify-center">
                                    {{ min(99, auth()->user()->unreadNotifications()->count()) }}
                                </span>
                            @endif
                        </a>
                        <a href="{{ auth()->user()->dashboardRoute() }}" class="clay-btn-primary rounded-xl px-5 py-2.5 text-sm font-bold flex items-center gap-2">
                            <iconify-icon icon="solar:widget-5-bold-duotone" class="text-lg"></iconify-icon>
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-foreground hover:text-primary transition-colors px-4 py-2">Masuk</a>
                        <a href="{{ route('register') }}" class="clay-btn-primary rounded-xl px-6 py-2.5 text-sm font-bold">Daftar</a>
                    @endauth
                </div>

                <button @click="mobileOpen = !mobileOpen" type="button" class="lg:hidden w-10 h-10 rounded-xl clay-surface flex items-center justify-center text-foreground" aria-label="Menu">
                    <iconify-icon x-show="!mobileOpen" icon="heroicons:bars-3-bottom-right-20-solid" class="text-2xl"></iconify-icon>
                    <iconify-icon x-show="mobileOpen" x-cloak icon="heroicons:x-mark-20-solid" class="text-2xl"></iconify-icon>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileOpen" x-transition.opacity x-cloak class="fixed inset-0 bg-canvas/95 backdrop-blur-md z-40 flex flex-col justify-center items-center gap-6 p-6 lg:hidden">
            <a @click="mobileOpen = false" href="{{ route('home') }}" class="text-xl font-heading font-bold text-foreground hover:text-primary">Beranda</a>
            <a @click="mobileOpen = false" href="{{ route('events.index') }}" class="text-xl font-heading font-bold text-foreground hover:text-primary">Jelajahi Event</a>
            <a @click="mobileOpen = false" href="{{ route('home') }}#how-it-works" class="text-xl font-heading font-bold text-foreground hover:text-primary">Cara Kerja</a>
            <a @click="mobileOpen = false" href="{{ route('home') }}#features" class="text-xl font-heading font-bold text-foreground hover:text-primary">Fitur</a>
            <a @click="mobileOpen = false" href="{{ route('home') }}#contact" class="text-xl font-heading font-bold text-foreground hover:text-primary">Kontak</a>
            <div class="flex flex-col w-full max-w-xs gap-3 mt-4">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="clay-btn-primary rounded-2xl py-3.5 text-center font-bold">Ke Dashboard</a>
                    <a href="{{ route('notifications.index') }}" class="clay-btn-outline rounded-2xl py-3.5 text-center font-bold">Notifikasi</a>
                @else
                    <a href="{{ route('login') }}" class="clay-btn-outline rounded-2xl py-3.5 text-center font-bold">Masuk</a>
                    <a href="{{ route('register') }}" class="clay-btn-primary rounded-2xl py-3.5 text-center font-bold">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </div>

    <main class="flex-1">
        @if(session('success') || session('error') || $errors->any())
            <div class="pt-24 px-4 sm:px-6 relative z-30">
                @include('components.flash')
            </div>
        @endif
        @yield('content')
    </main>

    @if(!isset($hideFooter) || !$hideFooter)
        <footer id="contact" class="pt-20 pb-10 px-6 relative z-10 border-t border-white/40 mt-10">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6 inline-flex">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-md">
                                <iconify-icon icon="solar:handshake-bold-duotone" class="text-white text-xl"></iconify-icon>
                            </div>
                            <span class="font-heading font-black text-xl tracking-tight text-foreground">EVENT<span class="text-primary">PARTNER</span></span>
                        </a>
                        <p class="text-sm text-muted font-medium leading-relaxed mb-6">
                            Sistem Informasi Manajemen Sponsorship dan Kerja Sama Event Berbasis Web yang menghubungkan penyelenggara dengan sponsor potensial.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-heading font-bold text-lg mb-6">Navigasi</h4>
                        <ul class="space-y-3 text-sm text-muted font-medium">
                            <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda</a></li>
                            <li><a href="{{ route('events.index') }}" class="hover:text-primary transition-colors">Jelajahi Event</a></li>
                            <li><a href="{{ route('home') }}#how-it-works" class="hover:text-primary transition-colors">Cara Kerja</a></li>
                            <li><a href="{{ route('home') }}#features" class="hover:text-primary transition-colors">Fitur</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-heading font-bold text-lg mb-6">Platform</h4>
                        <ul class="space-y-3 text-sm text-muted font-medium">
                            <li><a href="{{ route('login') }}" class="hover:text-primary transition-colors">Masuk Dashboard</a></li>
                            <li><a href="{{ route('register') }}" class="hover:text-primary transition-colors">Daftar Akun Baru</a></li>
                            <li><a href="{{ route('events.index') }}" class="hover:text-primary transition-colors">Pengajuan Sponsorship</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-heading font-bold text-lg mb-6">Kontak</h4>
                        <ul class="space-y-4 text-sm text-muted font-medium">
                            <li class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-lg clay-surface flex items-center justify-center shrink-0">
                                    <iconify-icon icon="solar:map-point-bold-duotone" class="text-primary"></iconify-icon>
                                </div>
                                <span class="pt-1">Jl. Teknologi No. 123, Jakarta Selatan, Indonesia</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg clay-surface flex items-center justify-center shrink-0">
                                    <iconify-icon icon="solar:letter-bold-duotone" class="text-primary"></iconify-icon>
                                </div>
                                <span>halo@eventpartner.id</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg clay-surface flex items-center justify-center shrink-0">
                                    <iconify-icon icon="solar:phone-bold-duotone" class="text-primary"></iconify-icon>
                                </div>
                                <span>+62 811 2345 6789</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pt-8 border-t border-muted/20 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-xs text-muted font-medium">© {{ date('Y') }} EVENTPARTNER. Hak Cipta Dilindungi.</p>
                    <div class="flex items-center gap-6 text-xs text-muted font-medium">
                        <a href="{{ route('home') }}#faq" class="hover:text-primary transition-colors">FAQ</a>
                        <a href="{{ route('events.index') }}" class="hover:text-primary transition-colors">Daftar Event</a>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    @stack('scripts')
</body>
</html>
