@extends('layouts.app')

@section('title', $event->title . ' - Detail Event | EVENTPARTNER')

@section('content')
<div class="pt-20">
    <!-- Hero Cover Section -->
    <section class="relative w-full h-[46vh] min-h-[360px] lg:h-[55vh] overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-t from-foreground/90 via-foreground/40 to-transparent z-10"></div>
        <div class="absolute inset-0 bg-primary/20 mix-blend-overlay z-10"></div>
        <img src="{{ $event->poster_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover">

        <div class="absolute top-8 left-0 right-0 max-w-7xl mx-auto px-6 z-20">
            <div class="inline-flex items-center gap-2 text-xs sm:text-sm font-medium text-white/90 backdrop-blur-md bg-black/25 py-1.5 px-4 rounded-full">
                <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
                <svg class="w-4 h-4 text-white/70 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                <a href="{{ route('events.index') }}" class="hover:text-white transition-colors">Event</a>
                <svg class="w-4 h-4 text-white/70 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"/></svg>
                <span class="text-white font-bold truncate max-w-[180px] sm:max-w-none">{{ $event->title }}</span>
            </div>
        </div>
    </section>

    <!-- Main Event Info Card (Overlapping Hero) -->
    <section class="relative z-20 max-w-7xl mx-auto px-6 -mt-28 mb-16">
        <div class="clay-surface rounded-[40px] p-8 md:p-12 flex flex-col lg:flex-row gap-8 justify-between items-start lg:items-end shadow-2xl fade-up-element">
            <div class="w-full lg:w-2/3">
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <span class="px-4 py-2 bg-primary/10 text-primary rounded-xl text-sm font-bold">{{ $event->category->name }}</span>
                    @if($event->sponsorship_open)
                        <span class="px-4 py-2 bg-success/10 text-success rounded-xl text-sm font-bold flex items-center gap-2">
                            <iconify-icon icon="solar:check-circle-bold"></iconify-icon> Sponsorship Dibuka
                        </span>
                    @else
                        <span class="px-4 py-2 bg-warning/10 text-warning rounded-xl text-sm font-bold flex items-center gap-2">
                            <iconify-icon icon="solar:danger-circle-bold"></iconify-icon> Sponsorship Ditutup
                        </span>
                    @endif
                </div>

                <h1 class="font-heading font-black text-3xl sm:text-5xl lg:text-6xl text-foreground mb-6 leading-tight hero-title">{{ $event->title }}</h1>

                <div class="flex flex-col sm:flex-row flex-wrap gap-6 text-muted font-medium">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-canvas flex items-center justify-center shadow-inner">
                            <iconify-icon icon="solar:calendar-bold-duotone" class="text-primary text-xl"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider">Tanggal</p>
                            <p class="text-foreground font-bold">{{ $event->formatted_date_range }}</p>
                        </div>
                    </div>
                    @if($event->time_range)
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-canvas flex items-center justify-center shadow-inner">
                                <iconify-icon icon="solar:clock-circle-bold-duotone" class="text-secondary text-xl"></iconify-icon>
                            </div>
                            <div>
                                <p class="text-xs uppercase tracking-wider">Waktu</p>
                                <p class="text-foreground font-bold">{{ $event->time_range }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-canvas flex items-center justify-center shadow-inner">
                            <iconify-icon icon="solar:map-point-bold-duotone" class="text-tertiary text-xl"></iconify-icon>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider">Lokasi</p>
                            <p class="text-foreground font-bold">{{ $event->location }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-auto flex-shrink-0">
                @if($event->sponsorship_open && $event->packages->count() > 0)
                    <a href="{{ route('sponsor.submissions.create', $event->slug) }}" class="w-full sm:w-auto clay-btn-primary rounded-2xl px-8 py-4 text-base sm:text-lg font-bold flex items-center justify-center gap-3 shadow-xl">
                        Ajukan Sponsorship
                        <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Content Grid -->
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 pb-24">
        <!-- LEFT COLUMN -->
        <div class="lg:col-span-8 space-y-14">
            <section class="fade-up-element">
                <h2 class="font-heading font-bold text-3xl mb-6 flex items-center gap-3">
                    <iconify-icon icon="solar:info-circle-bold-duotone" class="text-primary"></iconify-icon>
                    Tentang Event
                </h2>
                <div class="clay-surface rounded-[32px] p-8 text-muted font-medium leading-relaxed whitespace-pre-line">{{ $event->description }}</div>
            </section>

            @if(!empty($event->audience_stats))
                <section class="fade-up-element">
                    <h2 class="font-heading font-bold text-3xl mb-6 flex items-center gap-3">
                        <iconify-icon icon="solar:users-group-two-rounded-bold-duotone" class="text-secondary"></iconify-icon>
                        Profil Audiens
                    </h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($event->audience_stats as $stat)
                            <div class="clay-surface rounded-[24px] p-6 text-center">
                                <h3 class="text-3xl font-black text-{{ $stat['color'] ?? 'primary' }} mb-1">{{ $stat['value'] ?? '' }}</h3>
                                <p class="text-sm text-muted font-bold">{{ $stat['label'] ?? '' }}</p>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if(!empty($event->objectives))
                <section class="fade-up-element">
                    <h2 class="font-heading font-bold text-3xl mb-6 flex items-center gap-3">
                        <iconify-icon icon="solar:target-bold-duotone" class="text-warning"></iconify-icon>
                        Tujuan & Objektif
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($event->objectives as $idx => $obj)
                            <div class="clay-surface rounded-[24px] p-6 flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-canvas shadow-inner flex items-center justify-center shrink-0">
                                    <span class="text-xl font-black text-primary/60">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg mb-2">{{ $obj['title'] ?? '' }}</h4>
                                    <p class="text-sm text-muted">{{ $obj['description'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            @if(!empty($event->schedule))
                <section class="fade-up-element">
                    <h2 class="font-heading font-bold text-3xl mb-6 flex items-center gap-3">
                        <iconify-icon icon="solar:calendar-date-bold-duotone" class="text-tertiary"></iconify-icon>
                        Jadwal Utama
                    </h2>
                    <div class="clay-surface rounded-[32px] p-8">
                        <div class="relative border-l-2 border-primary/20 ml-4 space-y-8">
                            @foreach($event->schedule as $item)
                                <div class="relative pl-8">
                                    <div class="absolute -left-[9px] top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-canvas"></div>
                                    <p class="text-sm font-bold text-primary mb-1">{{ $item['day'] ?? '' }}</p>
                                    <h4 class="text-lg font-bold mb-2">{{ $item['title'] ?? '' }}</h4>
                                    <p class="text-sm text-muted">{{ $item['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            <!-- Sponsorship Packages -->
            <section id="packages" class="pt-4">
                <div class="mb-8 fade-up-element">
                    <h2 class="font-heading font-black text-3xl md:text-4xl mb-3 section-title">Pilihan Paket Sponsorship</h2>
                    <p class="text-muted font-medium">Pilih tingkatan investasi yang paling sesuai dengan tujuan promosi dan skala perusahaan Anda.</p>
                </div>

                <div class="space-y-6">
                    @forelse($event->packages as $package)
                        <div class="clay-surface rounded-[32px] p-1 border-2 border-{{ $package->tier_color }}/25 relative overflow-hidden fade-up-element">
                            <div class="bg-white/55 backdrop-blur-sm rounded-[28px] p-6 sm:p-8 flex flex-col md:flex-row gap-8">
                                <div class="md:w-1/3 flex flex-col justify-between border-b md:border-b-0 md:border-r border-muted/20 pb-6 md:pb-0 md:pr-6">
                                    <div>
                                        @if($package->badge_label)
                                            <div class="inline-block px-3 py-1 bg-gradient-to-r from-primary to-secondary text-white text-xs font-bold rounded-lg mb-4">
                                                {{ $package->badge_label }}
                                            </div>
                                        @endif
                                        <h3 class="font-heading font-black text-3xl text-foreground mb-2">{{ $package->name }}</h3>
                                        <p class="text-sm text-muted font-medium mb-6">{{ $package->description }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-muted uppercase mb-1">Nilai Sponsorship</p>
                                        <p class="text-2xl sm:text-3xl font-black text-primary mb-2">{{ $package->formatted_amount }}</p>
                                        <p class="text-xs font-bold {{ $package->remaining_slots > 0 ? 'text-success' : 'text-secondary' }} flex items-center gap-1">
                                            <iconify-icon icon="solar:box-bold"></iconify-icon>
                                            Tersisa {{ $package->remaining_slots }} dari {{ $package->quota }} Slot
                                        </p>
                                    </div>
                                </div>

                                <div class="md:w-2/3 flex flex-col justify-between">
                                    <ul class="space-y-3 mb-8 text-sm">
                                        @foreach($package->benefits ?? [] as $benefit)
                                            <li class="flex items-start gap-3">
                                                <div class="w-5 h-5 rounded-full bg-primary/20 text-primary flex items-center justify-center shrink-0 mt-0.5">
                                                    <iconify-icon icon="solar:check-read-bold"></iconify-icon>
                                                </div>
                                                <span class="font-medium text-foreground">{{ $benefit }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @if($event->sponsorship_open && $package->remaining_slots > 0)
                                        <a href="{{ route('sponsor.submissions.create', ['event' => $event->slug, 'package_id' => $package->id]) }}"
                                           class="clay-btn-primary py-3.5 px-6 text-center text-sm font-bold inline-flex items-center justify-center gap-2">
                                            Pilih Paket {{ $package->name }}
                                            <iconify-icon icon="heroicons:arrow-right-20-solid"></iconify-icon>
                                        </a>
                                    @else
                                        <span class="py-3 px-6 rounded-xl bg-canvas text-center text-sm font-bold text-muted">Slot Penuh / Ditutup</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="clay-surface rounded-[28px] p-8 text-center text-muted">
                            Belum ada paket sponsorship yang tersedia untuk event ini.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- RIGHT SIDEBAR: Organizer Info -->
        <aside class="lg:col-span-4 space-y-6">
            <div class="clay-surface rounded-[32px] p-7 lg:sticky lg:top-28">
                <h3 class="font-heading font-bold text-lg mb-5 flex items-center gap-2">
                    <iconify-icon icon="solar:user-id-bold-duotone" class="text-primary text-xl"></iconify-icon>
                    Penyelenggara Event
                </h3>
                <div class="flex items-center gap-4 mb-5">
                    <img src="{{ $event->organizer->avatar_url }}" alt="{{ $event->organizer->name }}" class="w-14 h-14 rounded-2xl object-cover shadow-md">
                    <div>
                        <h4 class="font-heading font-bold text-lg text-foreground">{{ $event->organizer->organizerProfile->organization_name ?? $event->organizer->name }}</h4>
                        <p class="text-xs font-semibold text-muted">{{ $event->organizer->organizerProfile->organization_type ?? 'Event Organizer' }}</p>
                    </div>
                </div>
                <p class="text-sm text-muted leading-relaxed mb-6">
                    {{ $event->organizer->organizerProfile->description ?? 'Penyelenggara event terverifikasi di EVENTPARTNER.' }}
                </p>
                <div class="space-y-3 text-sm border-t border-muted/15 pt-5">
                    <div class="flex items-center justify-between">
                        <span class="text-muted">Kota</span>
                        <span class="font-bold text-foreground">{{ $event->organizer->organizerProfile->city ?? $event->city }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted">Target Audiens</span>
                        <span class="font-bold text-foreground">{{ number_format($event->expected_audience, 0, ',', '.') }} orang</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-muted">Dilihat</span>
                        <span class="font-bold text-foreground">{{ number_format($event->views_count, 0, ',', '.') }}x</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
