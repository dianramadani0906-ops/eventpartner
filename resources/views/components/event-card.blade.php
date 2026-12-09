@props(['event'])

<div class="clay-surface rounded-[32px] overflow-hidden group flex flex-col motion-card hover:-translate-y-1.5 transition-transform duration-300">
    <div class="relative h-48 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-primary/35 to-secondary/35 mix-blend-overlay z-10"></div>
        <img src="{{ $event->poster_url }}" alt="{{ $event->title }}" loading="lazy" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
        <div class="absolute top-4 left-4 z-20">
            <span class="px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-lg text-xs font-bold text-primary shadow-sm">{{ $event->category->name }}</span>
        </div>
        <div class="absolute top-4 right-4 z-20">
            @if($event->sponsorship_open)
                <span class="px-3 py-1.5 bg-success/90 backdrop-blur-sm rounded-lg text-xs font-bold text-white shadow-sm flex items-center gap-1">
                    <iconify-icon icon="solar:check-circle-bold"></iconify-icon>
                    Sponsorship Dibuka
                </span>
            @else
                <span class="px-3 py-1.5 bg-warning/90 backdrop-blur-sm rounded-lg text-xs font-bold text-white shadow-sm flex items-center gap-1">
                    <iconify-icon icon="solar:danger-circle-bold"></iconify-icon>
                    Ditutup
                </span>
            @endif
        </div>
    </div>
    <div class="p-6 flex flex-col flex-grow">
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-muted mb-3">
            <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:calendar-bold-duotone" class="text-primary"></iconify-icon>
                {{ $event->formatted_date_range }}
            </span>
            <span class="w-1 h-1 rounded-full bg-muted mx-0.5"></span>
            <span class="inline-flex items-center gap-1">
                <iconify-icon icon="solar:map-point-bold-duotone" class="text-secondary"></iconify-icon>
                {{ $event->city }}
            </span>
        </div>
        <h3 class="font-heading font-bold text-xl mb-2 group-hover:text-primary transition-colors">{{ $event->title }}</h3>
        <p class="text-sm text-muted mb-4 line-clamp-2">{{ $event->short_description }}</p>
        <div class="flex items-center gap-3 mb-6 mt-auto">
            <img src="{{ $event->organizer->avatar_url }}" alt="{{ $event->organizer->name }}" class="w-8 h-8 rounded-full object-cover">
            <span class="text-xs font-bold text-foreground truncate">{{ $event->organizer->organizerProfile->organization_name ?? $event->organizer->name }}</span>
        </div>
        <a href="{{ route('events.show', $event->slug) }}" class="w-full py-3 bg-canvas border-2 border-white rounded-xl text-center text-sm font-bold text-primary hover:bg-primary hover:text-white hover:border-primary transition-colors">
            Lihat Detail
        </a>
    </div>
</div>
