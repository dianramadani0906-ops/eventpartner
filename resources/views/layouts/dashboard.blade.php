<!DOCTYPE html>
<html lang="id" data-smooth-scroll="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | EVENTPARTNER</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,700&family=Nunito:wght@700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-body antialiased bg-canvas text-foreground min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Background Decorative Blobs -->
    <div class="fixed inset-0 z-[-1] overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute top-[-10%] left-[-10%] w-[35vw] h-[35vw] bg-primary/10 rounded-full filter blur-[80px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[35vw] h-[35vw] bg-secondary/10 rounded-full filter blur-[80px]"></div>
    </div>

    <div class="min-h-screen flex">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" x-transition.opacity x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-foreground/30 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 shrink-0 p-4 transition-transform duration-300 ease-out flex flex-col">
            <div class="clay-surface rounded-[32px] h-full flex flex-col p-5 overflow-y-auto custom-scrollbar">
                <!-- Logo -->
                <div class="flex items-center justify-between mb-6 px-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary to-secondary flex items-center justify-center shadow-md">
                            <iconify-icon icon="solar:handshake-bold-duotone" class="text-white text-2xl"></iconify-icon>
                        </div>
                        <span class="font-heading font-black text-lg tracking-tight text-foreground">EVENT<span class="text-primary">PARTNER</span></span>
                    </a>
                    <button @click="sidebarOpen = false" class="lg:hidden w-8 h-8 rounded-lg flex items-center justify-center text-muted hover:text-foreground">
                        <iconify-icon icon="heroicons:x-mark-20-solid" class="text-xl"></iconify-icon>
                    </button>
                </div>

                <!-- Role Badge -->
                <div class="mb-6 px-3 py-2.5 rounded-2xl bg-white/60 border border-white/70 flex items-center gap-3">
                    <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-xl object-cover">
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-foreground truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-primary">{{ auth()->user()->role }}</p>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <nav class="flex-1 space-y-1.5 text-sm font-semibold">
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:widget-5-bold-duotone" class="text-xl"></iconify-icon> Dashboard
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:users-group-rounded-bold-duotone" class="text-xl"></iconify-icon> Manajemen Pengguna
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:tag-bold-duotone" class="text-xl"></iconify-icon> Kategori Event
                        </a>
                        <a href="{{ route('admin.events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.events.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:calendar-bold-duotone" class="text-xl"></iconify-icon> Manajemen Event
                        </a>
                        <a href="{{ route('admin.submissions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.submissions.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:document-text-bold-duotone" class="text-xl"></iconify-icon> Pengajuan & Verifikasi
                        </a>
                        <a href="{{ route('admin.negotiations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.negotiations.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-xl"></iconify-icon> Monitoring Negosiasi
                        </a>
                        <a href="{{ route('admin.agreements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.agreements.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-xl"></iconify-icon> Kesepakatan & Realisasi
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:chart-square-bold-duotone" class="text-xl"></iconify-icon> Laporan
                        </a>
                        <a href="{{ route('admin.logs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.logs.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:history-bold-duotone" class="text-xl"></iconify-icon> Activity Log
                        </a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:settings-bold-duotone" class="text-xl"></iconify-icon> Pengaturan
                        </a>
                    @elseif(auth()->user()->isOrganizer())
                        <a href="{{ route('organizer.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.dashboard') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:widget-5-bold-duotone" class="text-xl"></iconify-icon> Dashboard
                        </a>
                        <a href="{{ route('organizer.events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.events.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:calendar-bold-duotone" class="text-xl"></iconify-icon> Event Saya
                        </a>
                        <a href="{{ route('organizer.submissions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.submissions.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:inbox-in-bold-duotone" class="text-xl"></iconify-icon> Pengajuan Masuk
                        </a>
                        <a href="{{ route('organizer.negotiations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.negotiations.*') || request()->routeIs('negotiations.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-xl"></iconify-icon> Negosiasi
                        </a>
                        <a href="{{ route('organizer.agreements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.agreements.*') || request()->routeIs('agreements.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-xl"></iconify-icon> Kesepakatan MoU
                        </a>
                        <a href="{{ route('organizer.realizations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.realizations.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:flag-bold-duotone" class="text-xl"></iconify-icon> Monitoring Realisasi
                        </a>
                        <a href="{{ route('organizer.reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.reports.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:chart-square-bold-duotone" class="text-xl"></iconify-icon> Laporan Event
                        </a>
                        <a href="{{ route('organizer.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('organizer.profile.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:user-circle-bold-duotone" class="text-xl"></iconify-icon> Profil Penyelenggara
                        </a>
                    @else
                        <a href="{{ route('sponsor.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.dashboard') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:widget-5-bold-duotone" class="text-xl"></iconify-icon> Dashboard
                        </a>
                        <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('events.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:magnifer-bold-duotone" class="text-xl"></iconify-icon> Eksplorasi Event
                        </a>
                        <a href="{{ route('sponsor.submissions.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.submissions.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:document-text-bold-duotone" class="text-xl"></iconify-icon> Pengajuan Saya
                        </a>
                        <a href="{{ route('sponsor.negotiations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.negotiations.*') || request()->routeIs('negotiations.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-xl"></iconify-icon> Negosiasi
                        </a>
                        <a href="{{ route('sponsor.agreements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.agreements.*') || request()->routeIs('agreements.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-xl"></iconify-icon> Kesepakatan MoU
                        </a>
                        <a href="{{ route('sponsor.realizations.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.realizations.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:flag-bold-duotone" class="text-xl"></iconify-icon> Realisasi Kerja Sama
                        </a>
                        <a href="{{ route('sponsor.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('sponsor.profile.*') ? 'bg-primary text-white shadow-md' : 'text-muted hover:bg-white/60 hover:text-primary' }}">
                            <iconify-icon icon="solar:buildings-bold-duotone" class="text-xl"></iconify-icon> Profil Perusahaan
                        </a>
                    @endif
                </nav>

                <!-- Bottom Actions -->
                <div class="pt-4 mt-4 border-t border-muted/15 space-y-2">
                    <a href="{{ route('notifications.index') }}" class="flex items-center justify-between px-4 py-2.5 rounded-2xl text-sm font-semibold text-muted hover:bg-white/60 hover:text-primary transition-all">
                        <span class="flex items-center gap-3">
                            <iconify-icon icon="solar:bell-bing-bold-duotone" class="text-xl"></iconify-icon> Notifikasi
                        </span>
                        @php $unread = auth()->user()->unreadNotifications()->count(); @endphp
                        @if($unread > 0)
                            <span class="px-2 py-0.5 rounded-full bg-secondary text-white text-xs font-bold">{{ $unread }}</span>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 rounded-2xl text-sm font-semibold text-secondary hover:bg-secondary/10 transition-all">
                            <iconify-icon icon="solar:logout-2-bold-duotone" class="text-xl"></iconify-icon> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 min-w-0 flex flex-col p-4 sm:p-6 lg:p-8">
            <!-- Top Bar -->
            <header class="glass-nav rounded-[24px] px-5 py-3.5 mb-6 flex items-center justify-between border border-white/50">
                <div class="flex items-center gap-3 min-w-0">
                    <button @click="sidebarOpen = true" type="button" class="lg:hidden w-10 h-10 rounded-xl clay-surface flex items-center justify-center text-foreground shrink-0" aria-label="Buka Menu">
                        <iconify-icon icon="heroicons:bars-3-bottom-left-20-solid" class="text-2xl"></iconify-icon>
                    </button>
                    <div class="min-w-0">
                        <h1 class="font-heading font-black text-xl sm:text-2xl text-foreground truncate">@yield('header', 'Dashboard')</h1>
                        @hasSection('subheader')
                            <p class="text-xs sm:text-sm text-muted truncate">@yield('subheader')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('events.index') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-primary bg-primary/10 hover:bg-primary hover:text-white transition-colors">
                        <iconify-icon icon="solar:compass-bold-duotone" class="text-base"></iconify-icon>
                        Jelajahi Event
                    </a>
                    <a href="{{ route('notifications.index') }}" class="relative w-10 h-10 rounded-xl clay-surface flex items-center justify-center text-foreground hover:text-primary transition-colors" aria-label="Notifikasi">
                        <iconify-icon icon="solar:bell-bing-bold-duotone" class="text-xl"></iconify-icon>
                        @if($unread > 0)
                            <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-secondary text-white text-[10px] font-bold flex items-center justify-center">{{ min(99, $unread) }}</span>
                        @endif
                    </a>
                </div>
            </header>

            @include('components.flash')

            <main class="flex-1">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
