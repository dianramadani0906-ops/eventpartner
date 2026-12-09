@extends('layouts.app')

@section('title', 'EVENTPARTNER - Platform Manajemen Sponsorship Event')

@section('content')
<!-- HERO SECTION -->
<section id="hero" class="relative min-h-screen pt-32 pb-20 lg:pt-40 lg:pb-28 px-6 flex items-center overflow-hidden">
    <div class="max-w-7xl mx-auto w-full grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-8 items-center">
        <div class="z-10 flex flex-col items-start">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full clay-surface mb-8 fade-up-element">
                <span class="flex w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span class="text-sm font-bold text-primary">Platform Manajemen Sponsorship Event</span>
            </div>

            <h1 class="font-heading font-black text-5xl md:text-6xl lg:text-7xl leading-[1.1] tracking-tight text-foreground mb-6 hero-title">
                Bangun Kolaborasi.<br>
                Wujudkan Event<br>
                <span class="text-gradient">Luar Biasa.</span>
            </h1>

            <p class="text-lg md:text-xl text-muted font-medium mb-10 max-w-lg leading-relaxed fade-up-element">
                Temukan peluang sponsorship, kelola pengajuan, dan bangun kerja sama event secara lebih mudah, transparan, dan terstruktur melalui EVENTPARTNER.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 w-full sm:w-auto fade-up-element">
                <a href="{{ route('events.index') }}" class="clay-btn-primary rounded-2xl px-8 py-4 text-base font-bold text-center flex items-center justify-center gap-2">
                    Jelajahi Event
                    <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                </a>
                <a href="#how-it-works" class="clay-btn-outline rounded-2xl px-8 py-4 text-base font-bold text-center flex items-center justify-center gap-2">
                    <iconify-icon icon="heroicons:play-circle-20-solid" class="text-xl"></iconify-icon>
                    Pelajari Cara Kerja
                </a>
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-6 fade-up-element">
                <div class="clay-surface px-5 py-3 rounded-2xl flex items-center gap-3">
                    <iconify-icon icon="solar:calendar-bold-duotone" class="text-2xl text-primary"></iconify-icon>
                    <div>
                        <p class="font-heading font-black text-lg leading-none text-foreground">{{ $stats['events'] }}+</p>
                        <p class="text-[11px] font-semibold text-muted">Event Aktif</p>
                    </div>
                </div>
                <div class="clay-surface px-5 py-3 rounded-2xl flex items-center gap-3">
                    <iconify-icon icon="solar:buildings-bold-duotone" class="text-2xl text-secondary"></iconify-icon>
                    <div>
                        <p class="font-heading font-black text-lg leading-none text-foreground">{{ $stats['sponsors'] + $stats['organizers'] }}+</p>
                        <p class="text-[11px] font-semibold text-muted">Mitra Terdaftar</p>
                    </div>
                </div>
                <div class="clay-surface px-5 py-3 rounded-2xl flex items-center gap-3">
                    <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-2xl text-success"></iconify-icon>
                    <div>
                        <p class="font-heading font-black text-lg leading-none text-foreground">{{ $stats['agreements'] }}+</p>
                        <p class="text-[11px] font-semibold text-muted">MoU Terjalin</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hero 3D Composition Mockup -->
        <div class="relative h-[440px] sm:h-[500px] lg:h-[580px] w-full flex items-center justify-center lg:justify-end z-10 hero-composition">
            <div class="absolute w-[280px] h-[280px] lg:w-[360px] lg:h-[360px] rounded-full bg-gradient-to-tr from-primary/30 to-secondary/30 blur-2xl"></div>

            @php $heroEvent = $featuredEvents->first(); @endphp
            <div class="absolute z-20 clay-surface w-[260px] lg:w-[320px] p-6 rounded-[32px] transform rotate-[-6deg] translate-x-[-30px] sm:translate-x-[-40px] translate-y-[-20px] hover:rotate-0 hover:translate-y-[-30px] transition-all duration-500">
                <div class="flex justify-between items-start mb-4">
                    <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                        <iconify-icon icon="solar:ticket-bold-duotone" class="text-3xl"></iconify-icon>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-success/10 text-success text-xs font-bold">Verified</span>
                </div>
                <h3 class="font-heading font-bold text-xl mb-1">{{ $heroEvent->title ?? 'TechCon ID 2024' }}</h3>
                <p class="text-sm text-muted mb-4">{{ $heroEvent->city ?? 'Jakarta' }} • {{ $heroEvent ? $heroEvent->formatted_date_range : 'Segera' }}</p>
                <div class="space-y-2">
                    <div class="w-full h-2 bg-canvas rounded-full overflow-hidden">
                        <div class="w-3/4 h-full bg-primary rounded-full"></div>
                    </div>
                    <p class="text-xs font-bold text-primary text-right">Sponsorship Dibuka</p>
                </div>
            </div>

            <div class="absolute z-30 clay-surface w-[220px] lg:w-[260px] p-5 rounded-[28px] transform rotate-[8deg] translate-x-[60px] sm:translate-x-[80px] translate-y-[85px] hover:rotate-0 hover:translate-y-[75px] transition-all duration-500">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-secondary/10 flex items-center justify-center">
                        <iconify-icon icon="solar:buildings-bold-duotone" class="text-secondary text-xl"></iconify-icon>
                    </div>
                    <div>
                        <h4 class="font-heading font-bold text-sm">GoTech Corp</h4>
                        <p class="text-xs text-muted">Platinum Sponsor</p>
                    </div>
                </div>
                <div class="bg-canvas rounded-xl p-3 border border-white/50">
                    <div class="flex items-center gap-2 mb-2">
                        <iconify-icon icon="solar:document-text-bold-duotone" class="text-primary"></iconify-icon>
                        <span class="text-xs font-bold">Proposal_Sponsorship.pdf</span>
                    </div>
                    <a href="{{ route('events.index') }}" class="block text-center w-full py-1.5 bg-primary/10 text-primary rounded-lg text-xs font-bold hover:bg-primary hover:text-white transition-colors">Lihat Peluang</a>
                </div>
            </div>

            <div class="absolute z-40 top-[10%] right-[12%] clay-surface px-4 py-3 rounded-2xl flex items-center gap-3 transform hover:scale-110 transition-transform cursor-default">
                <div class="w-8 h-8 rounded-full bg-success/20 flex items-center justify-center text-success">
                    <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                </div>
                <div>
                    <p class="text-xs font-bold text-foreground">Kesepakatan Deal!</p>
                    <p class="text-[10px] text-muted">MoU Digital Terverifikasi</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST & VALUE PROPOSITION -->
<section class="py-20 px-6 relative z-10">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="clay-surface p-8 rounded-[32px] hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary/20 to-primary/5 flex items-center justify-center mb-6 shadow-inner">
                    <iconify-icon icon="solar:calendar-bold-duotone" class="text-3xl text-primary"></iconify-icon>
                </div>
                <h3 class="font-heading font-bold text-xl mb-3">Manajemen Event Terpusat</h3>
                <p class="text-sm text-muted font-medium leading-relaxed">Kelola seluruh detail event, jadwal, dan ketersediaan slot sponsorship dalam satu dashboard interaktif.</p>
            </div>

            <div class="clay-surface p-8 rounded-[32px] hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-secondary/20 to-secondary/5 flex items-center justify-center mb-6 shadow-inner">
                    <iconify-icon icon="solar:document-add-bold-duotone" class="text-3xl text-secondary"></iconify-icon>
                </div>
                <h3 class="font-heading font-bold text-xl mb-3">Pengajuan Terstruktur</h3>
                <p class="text-sm text-muted font-medium leading-relaxed">Sistem pengajuan proposal terstandarisasi yang memudahkan verifikasi dan penilaian oleh penyelenggara.</p>
            </div>

            <div class="clay-surface p-8 rounded-[32px] hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-tertiary/20 to-tertiary/5 flex items-center justify-center mb-6 shadow-inner">
                    <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-3xl text-tertiary"></iconify-icon>
                </div>
                <h3 class="font-heading font-bold text-xl mb-3">Negosiasi Kerja Sama</h3>
                <p class="text-sm text-muted font-medium leading-relaxed">Ruang diskusi khusus untuk mendiskusikan benefit, revisi proposal, dan mencapai kesepakatan bersama.</p>
            </div>

            <div class="clay-surface p-8 rounded-[32px] hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-success/20 to-success/5 flex items-center justify-center mb-6 shadow-inner">
                    <iconify-icon icon="solar:chart-square-bold-duotone" class="text-3xl text-success"></iconify-icon>
                </div>
                <h3 class="font-heading font-bold text-xl mb-3">Monitoring Realisasi</h3>
                <p class="text-sm text-muted font-medium leading-relaxed">Pantau pemenuhan komitmen dan deliverables sponsorship secara transparan hingga event selesai.</p>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section id="how-it-works" class="py-24 px-6 relative">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 fade-up-element">
            <span class="text-primary font-bold tracking-wider text-sm uppercase mb-2 block">Proses Kolaborasi</span>
            <h2 class="font-heading font-black text-3xl md:text-4xl lg:text-5xl text-foreground mb-4 section-title">Semua Proses Kerja Sama dalam Satu Platform</h2>
            <p class="text-muted font-medium">Alur kerja sama yang jelas dan transparan dari awal pencarian hingga realisasi kesepakatan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative z-10 fade-up-element">
            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-2xl clay-surface flex items-center justify-center mb-6 relative group">
                    <span class="absolute -top-4 -left-4 text-4xl font-heading font-black text-primary/30">01</span>
                    <iconify-icon icon="solar:magnifer-bold-duotone" class="text-3xl text-primary group-hover:scale-110 transition-transform"></iconify-icon>
                </div>
                <h4 class="font-heading font-bold text-lg mb-2">Temukan Event</h4>
                <p class="text-sm text-muted">Eksplorasi berbagai event yang sesuai dengan target audiens brand Anda.</p>
            </div>

            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-2xl clay-surface flex items-center justify-center mb-6 relative group">
                    <span class="absolute -top-4 -left-4 text-4xl font-heading font-black text-secondary/30">02</span>
                    <iconify-icon icon="solar:upload-minimalistic-bold-duotone" class="text-3xl text-secondary group-hover:scale-110 transition-transform"></iconify-icon>
                </div>
                <h4 class="font-heading font-bold text-lg mb-2">Ajukan Sponsorship</h4>
                <p class="text-sm text-muted">Pilih paket yang tersedia dan unggah proposal penawaran dengan mudah.</p>
            </div>

            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-2xl clay-surface flex items-center justify-center mb-6 relative group">
                    <span class="absolute -top-4 -left-4 text-4xl font-heading font-black text-warning/40">03</span>
                    <iconify-icon icon="solar:hand-shake-bold-duotone" class="text-3xl text-warning group-hover:scale-110 transition-transform"></iconify-icon>
                </div>
                <h4 class="font-heading font-bold text-lg mb-2">Negosiasi Kerja Sama</h4>
                <p class="text-sm text-muted">Diskusikan terms, benefit, dan nilai sponsorship secara langsung.</p>
            </div>

            <div class="flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-2xl clay-surface flex items-center justify-center mb-6 relative group">
                    <span class="absolute -top-4 -left-4 text-4xl font-heading font-black text-success/30">04</span>
                    <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-3xl text-success group-hover:scale-110 transition-transform"></iconify-icon>
                </div>
                <h4 class="font-heading font-bold text-lg mb-2">Bangun Kesepakatan</h4>
                <p class="text-sm text-muted">Tanda tangani MoU digital dan pantau realisasi komitmen bersama.</p>
            </div>
        </div>
    </div>
</section>

<!-- FEATURE SHOWCASE (Bento Grid) -->
<section id="features" class="py-24 px-6 relative">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 fade-up-element">
            <span class="text-secondary font-bold tracking-wider text-sm uppercase mb-2 block">Fitur Unggulan</span>
            <h2 class="font-heading font-black text-3xl md:text-4xl lg:text-5xl text-foreground mb-4 section-title">Sistem Manajemen Komprehensif</h2>
            <p class="text-muted font-medium">Dirancang khusus untuk memenuhi kebutuhan penyelenggara event dan sponsor dalam satu ekosistem.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 auto-rows-[minmax(220px,auto)]">
            <div class="md:col-span-2 lg:col-span-2 row-span-2 clay-surface rounded-[32px] p-8 flex flex-col relative overflow-hidden group fade-up-element">
                <div class="relative z-10 mb-auto">
                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mb-6">
                        <iconify-icon icon="solar:widget-5-bold-duotone" class="text-3xl text-primary"></iconify-icon>
                    </div>
                    <h3 class="font-heading font-bold text-2xl mb-3">Dashboard Interaktif</h3>
                    <p class="text-muted font-medium max-w-md">Pantau seluruh metrik penting, status pengajuan, dan jadwal event dalam satu tampilan dashboard yang intuitif dan real-time.</p>
                </div>
                <div class="relative z-10 mt-8 bg-white/50 backdrop-blur-sm rounded-2xl p-4 border border-white/60 shadow-sm">
                    <div class="grid grid-cols-3 gap-3 mb-3">
                        <div class="bg-canvas rounded-xl p-3 text-center">
                            <p class="text-xs font-bold text-muted">Event</p>
                            <p class="font-heading font-black text-lg text-primary">{{ $stats['events'] }}</p>
                        </div>
                        <div class="bg-canvas rounded-xl p-3 text-center">
                            <p class="text-xs font-bold text-muted">Sponsor</p>
                            <p class="font-heading font-black text-lg text-secondary">{{ $stats['sponsors'] }}</p>
                        </div>
                        <div class="bg-canvas rounded-xl p-3 text-center">
                            <p class="text-xs font-bold text-muted">MoU</p>
                            <p class="font-heading font-black text-lg text-success">{{ $stats['agreements'] }}</p>
                        </div>
                    </div>
                    <div class="w-full h-3 bg-canvas rounded-full overflow-hidden">
                        <div class="w-4/5 h-full bg-gradient-to-r from-primary to-secondary rounded-full"></div>
                    </div>
                </div>
            </div>

            <div class="clay-surface rounded-[32px] p-6 flex flex-col justify-between fade-up-element">
                <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center">
                    <iconify-icon icon="solar:box-bold-duotone" class="text-2xl text-secondary"></iconify-icon>
                </div>
                <div class="mt-4">
                    <h3 class="font-heading font-bold text-lg mb-2">Paket Sponsorship</h3>
                    <p class="text-sm text-muted">Buat dan kelola tier paket sponsorship dengan detail benefit dan kuota yang jelas.</p>
                </div>
            </div>

            <div class="clay-surface rounded-[32px] p-6 flex flex-col justify-between fade-up-element">
                <div class="w-12 h-12 rounded-xl bg-tertiary/10 flex items-center justify-center">
                    <iconify-icon icon="solar:document-medicine-bold-duotone" class="text-2xl text-tertiary"></iconify-icon>
                </div>
                <div class="mt-4">
                    <h3 class="font-heading font-bold text-lg mb-2">Verifikasi Dokumen</h3>
                    <p class="text-sm text-muted">Sistem review proposal dan penyimpanan dokumen terproteksi berbasis hak akses.</p>
                </div>
            </div>

            <div class="md:col-span-2 clay-surface rounded-[32px] p-6 flex items-center gap-6 overflow-hidden relative group fade-up-element">
                <div class="w-16 h-16 rounded-2xl bg-success/10 flex items-center justify-center shrink-0">
                    <iconify-icon icon="solar:shield-check-bold-duotone" class="text-3xl text-success"></iconify-icon>
                </div>
                <div>
                    <h3 class="font-heading font-bold text-xl mb-2">Kesepakatan & MoU Digital</h3>
                    <p class="text-sm text-muted">Hasilkan dokumen kesepakatan lengkap dengan tanda tangan digital berdasarkan hasil negosiasi yang disetujui.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURED EVENTS DISCOVERY GRID -->
<section id="events" class="py-24 px-6 relative">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6 fade-up-element">
            <div class="max-w-2xl">
                <span class="text-tertiary font-bold tracking-wider text-sm uppercase mb-2 block">Eksplorasi</span>
                <h2 class="font-heading font-black text-3xl md:text-4xl text-foreground section-title">Temukan Event yang Tepat untuk Kolaborasi</h2>
            </div>
            <a href="{{ route('events.index') }}" class="clay-btn-outline rounded-xl px-6 py-3 text-sm font-bold shrink-0 inline-flex items-center justify-center gap-2">
                Jelajahi Semua Event
                <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($featuredEvents as $event)
                <x-event-card :event="$event" />
            @empty
                <div class="col-span-full clay-surface rounded-[32px] p-12 text-center">
                    <p class="text-muted font-medium">Belum ada event yang dipublikasikan saat ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- BENEFITS BY ROLE -->
<section class="py-24 px-6 relative">
    <div class="max-w-7xl mx-auto">
        <div class="text-center max-w-2xl mx-auto mb-16 fade-up-element">
            <span class="text-primary font-bold tracking-wider text-sm uppercase mb-2 block">Peran Pengguna</span>
            <h2 class="font-heading font-black text-3xl md:text-4xl text-foreground mb-4 section-title">Solusi Untuk Setiap Kebutuhan</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="clay-surface rounded-[32px] p-8 flex flex-col items-center text-center group hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-24 h-24 rounded-[24px] bg-gradient-to-br from-tertiary to-blue-600 flex items-center justify-center shadow-lg mb-8">
                    <iconify-icon icon="solar:shield-user-bold-duotone" class="text-5xl text-white"></iconify-icon>
                </div>
                <h3 class="font-heading font-black text-2xl mb-2 uppercase tracking-wide">Admin</h3>
                <p class="text-tertiary font-bold mb-6">Kontrol dan Pantau Seluruh Aktivitas</p>
                <ul class="space-y-3 text-sm text-left w-full text-muted font-medium">
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-tertiary mt-0.5 shrink-0"></iconify-icon> Manajemen pengguna dan hak akses</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-tertiary mt-0.5 shrink-0"></iconify-icon> Verifikasi pengajuan sponsorship</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-tertiary mt-0.5 shrink-0"></iconify-icon> Laporan dan analitik platform menyeluruh</li>
                </ul>
            </div>

            <div class="clay-surface rounded-[32px] p-8 flex flex-col items-center text-center group hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-24 h-24 rounded-[24px] bg-gradient-to-br from-primary to-purple-600 flex items-center justify-center shadow-lg mb-8">
                    <iconify-icon icon="solar:clapperboard-edit-bold-duotone" class="text-5xl text-white"></iconify-icon>
                </div>
                <h3 class="font-heading font-black text-2xl mb-2 uppercase tracking-wide">Organizer</h3>
                <p class="text-primary font-bold mb-6">Kelola Event dan Dapatkan Mitra</p>
                <ul class="space-y-3 text-sm text-left w-full text-muted font-medium">
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-primary mt-0.5 shrink-0"></iconify-icon> Publikasi event dan paket sponsorship</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-primary mt-0.5 shrink-0"></iconify-icon> Terima dan review proposal masuk</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-primary mt-0.5 shrink-0"></iconify-icon> Negosiasi langsung & MoU digital</li>
                </ul>
            </div>

            <div class="clay-surface rounded-[32px] p-8 flex flex-col items-center text-center group hover:-translate-y-2 transition-transform duration-300 fade-up-element">
                <div class="w-24 h-24 rounded-[24px] bg-gradient-to-br from-secondary to-pink-600 flex items-center justify-center shadow-lg mb-8">
                    <iconify-icon icon="solar:hand-money-bold-duotone" class="text-5xl text-white"></iconify-icon>
                </div>
                <h3 class="font-heading font-black text-2xl mb-2 uppercase tracking-wide">Sponsor</h3>
                <p class="text-secondary font-bold mb-6">Temukan Event dan Bangun Peluang</p>
                <ul class="space-y-3 text-sm text-left w-full text-muted font-medium">
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-secondary mt-0.5 shrink-0"></iconify-icon> Eksplorasi event potensial terkurasi</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-secondary mt-0.5 shrink-0"></iconify-icon> Kirim proposal sponsorship terstandar</li>
                    <li class="flex items-start gap-3"><iconify-icon icon="solar:check-circle-bold" class="text-secondary mt-0.5 shrink-0"></iconify-icon> Pantau realisasi benefit kesepakatan</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- PLATFORM WORKFLOW VISUALIZATION -->
<section class="py-20 px-6 relative overflow-hidden">
    <div class="max-w-7xl mx-auto">
        <div class="clay-surface rounded-[40px] p-8 md:p-14 relative overflow-hidden">
            <div class="text-center mb-12 fade-up-element">
                <h2 class="font-heading font-black text-3xl md:text-4xl text-foreground mb-3 section-title">Siklus Kerja Sama Terintegrasi</h2>
                <p class="text-muted font-medium max-w-2xl mx-auto">Seluruh proses didokumentasikan dan dipantau dalam satu sistem yang aman.</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-4 items-center text-center fade-up-element">
                @foreach([
                    ['icon' => 'solar:user-bold-duotone', 'color' => 'primary', 'label' => 'Organizer Buat Event'],
                    ['icon' => 'solar:box-bold-duotone', 'color' => 'secondary', 'label' => 'Paket Sponsorship'],
                    ['icon' => 'solar:document-add-bold-duotone', 'color' => 'tertiary', 'label' => 'Sponsor Ajukan Proposal'],
                    ['icon' => 'solar:shield-check-bold-duotone', 'color' => 'warning', 'label' => 'Verifikasi Pengajuan'],
                    ['icon' => 'solar:chat-round-dots-bold-duotone', 'color' => 'primary', 'label' => 'Proses Negosiasi'],
                    ['icon' => 'solar:hand-shake-bold-duotone', 'color' => 'success', 'label' => 'Kesepakatan & MoU'],
                    ['icon' => 'solar:flag-bold-duotone', 'color' => 'success', 'label' => 'Monitoring Realisasi'],
                ] as $node)
                    <div class="flex flex-col items-center gap-3 p-3">
                        <div class="w-14 h-14 rounded-2xl clay-surface flex items-center justify-center text-{{ $node['color'] }}">
                            <iconify-icon icon="{{ $node['icon'] }}" class="text-2xl"></iconify-icon>
                        </div>
                        <span class="text-xs font-bold text-foreground leading-snug">{{ $node['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- FAQ SECTION -->
<section id="faq" class="py-20 px-6 relative">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-12 fade-up-element">
            <span class="text-primary font-bold tracking-wider text-sm uppercase mb-2 block">FAQ</span>
            <h2 class="font-heading font-black text-3xl md:text-4xl text-foreground section-title">Pertanyaan yang Sering Diajukan</h2>
        </div>

        <div class="space-y-4" x-data="{ open: 1 }">
            <div class="clay-surface rounded-[24px] p-6">
                <button @click="open = open === 1 ? null : 1" class="w-full flex items-center justify-between text-left font-heading font-bold text-lg text-foreground">
                    <span>Bagaimana cara mengajukan sponsorship untuk sebuah event?</span>
                    <iconify-icon icon="solar:alt-arrow-down-bold" class="text-primary transition-transform" :class="open === 1 ? 'rotate-180' : ''"></iconify-icon>
                </button>
                <div x-show="open === 1" x-collapse class="mt-3 text-sm text-muted leading-relaxed">
                    Daftarkan akun sebagai Sponsor, buka halaman Jelajahi Event, pilih event dan paket sponsorship yang sesuai, lalu lengkapi formulir pengajuan dan unggah proposal perusahaan Anda.
                </div>
            </div>

            <div class="clay-surface rounded-[24px] p-6">
                <button @click="open = open === 2 ? null : 2" class="w-full flex items-center justify-between text-left font-heading font-bold text-lg text-foreground">
                    <span>Apakah proses negosiasi dan MoU dilakukan langsung di platform?</span>
                    <iconify-icon icon="solar:alt-arrow-down-bold" class="text-primary transition-transform" :class="open === 2 ? 'rotate-180' : ''"></iconify-icon>
                </button>
                <div x-show="open === 2" x-collapse class="mt-3 text-sm text-muted leading-relaxed">
                    Ya. Organizer dan Sponsor dapat berdiskusi di Ruang Negosiasi terintegrasi, menyepakati nilai dan benefit, lalu menandatangani MoU secara elektronik langsung di platform.
                </div>
            </div>

            <div class="clay-surface rounded-[24px] p-6">
                <button @click="open = open === 3 ? null : 3" class="w-full flex items-center justify-between text-left font-heading font-bold text-lg text-foreground">
                    <span>Bagaimana cara memantau realisasi benefit setelah MoU ditandatangani?</span>
                    <iconify-icon icon="solar:alt-arrow-down-bold" class="text-primary transition-transform" :class="open === 3 ? 'rotate-180' : ''"></iconify-icon>
                </button>
                <div x-show="open === 3" x-collapse class="mt-3 text-sm text-muted leading-relaxed">
                    Organizer memperbarui progres setiap deliverable beserta bukti dokumentasi pada modul Monitoring Realisasi, dan Sponsor dapat memantaunya secara real-time.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CALL TO ACTION -->
<section class="py-24 px-6 relative z-10">
    <div class="max-w-5xl mx-auto">
        <div class="clay-surface rounded-[48px] p-10 md:p-20 text-center relative overflow-hidden fade-up-element">
            <div class="absolute inset-0 bg-gradient-to-br from-primary/10 via-transparent to-secondary/10 z-0"></div>
            <div class="relative z-10">
                <h2 class="font-heading font-black text-4xl md:text-5xl lg:text-6xl text-foreground mb-6 leading-tight section-title">
                    Siap Membangun <br>
                    <span class="text-gradient">Kolaborasi Event</span> <br>
                    yang Lebih Baik?
                </h2>
                <p class="text-lg text-muted font-medium mb-10 max-w-2xl mx-auto">
                    Mulai temukan peluang dan kelola kerja sama sponsorship secara profesional melalui EVENTPARTNER hari ini.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto clay-btn-primary rounded-2xl px-10 py-4 text-lg font-bold text-center">Mulai Sekarang</a>
                    <a href="{{ route('events.index') }}" class="w-full sm:w-auto clay-btn-outline rounded-2xl px-10 py-4 text-lg font-bold text-center">Jelajahi Event</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
