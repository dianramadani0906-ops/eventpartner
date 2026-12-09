@extends('layouts.app')

@section('title', 'Jelajahi Event - EVENTPARTNER')

@section('content')
<div class="pt-32 pb-16 px-6 relative z-10 max-w-7xl mx-auto">
    <div class="mb-10 text-center md:text-left">
        <h1 class="font-heading font-black text-4xl md:text-5xl text-foreground mb-4 hero-title">Eksplorasi Event</h1>
        <p class="text-lg text-muted font-medium max-w-2xl">Temukan berbagai event potensial dan bangun kerja sama sponsorship yang menguntungkan.</p>
    </div>

    <form method="GET" action="{{ route('events.index') }}" class="flex flex-col lg:flex-row gap-8">
        <!-- Filter Sidebar -->
        <aside class="w-full lg:w-1/4 shrink-0">
            <div class="clay-surface rounded-[32px] p-6 lg:sticky lg:top-28">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-heading font-bold text-xl flex items-center gap-2">
                        <iconify-icon icon="solar:filter-bold-duotone" class="text-primary"></iconify-icon>
                        Filter
                    </h2>
                    <a href="{{ route('events.index') }}" class="text-xs font-bold text-muted hover:text-primary transition-colors">Reset Semua</a>
                </div>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-sm font-bold text-foreground mb-3">Status Sponsorship</h3>
                        <div class="flex gap-2">
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="status" value="open" class="sr-only peer" {{ request('status') === 'open' ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="block text-center py-2.5 rounded-xl text-xs font-bold peer-checked:bg-primary peer-checked:text-white bg-canvas text-muted shadow-sm transition-all">Dibuka</span>
                            </label>
                            <label class="flex-1 cursor-pointer">
                                <input type="radio" name="status" value="" class="sr-only peer" {{ !request('status') ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="block text-center py-2.5 rounded-xl text-xs font-bold peer-checked:bg-primary peer-checked:text-white bg-canvas text-muted shadow-sm transition-all">Semua Event</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-foreground mb-3">Kategori</h3>
                        <div class="flex flex-wrap gap-2">
                            <label class="cursor-pointer">
                                <input type="radio" name="category" value="" class="sr-only peer" {{ !request('category') ? 'checked' : '' }} onchange="this.form.submit()">
                                <span class="inline-block px-3 py-1.5 rounded-lg text-xs font-bold peer-checked:bg-primary/15 peer-checked:text-primary peer-checked:border-primary/30 border border-transparent bg-canvas text-muted">Semua</span>
                            </label>
                            @foreach($categories as $category)
                                <label class="cursor-pointer">
                                    <input type="radio" name="category" value="{{ $category->slug }}" class="sr-only peer" {{ request('category') === $category->slug ? 'checked' : '' }} onchange="this.form.submit()">
                                    <span class="inline-block px-3 py-1.5 rounded-lg text-xs font-bold peer-checked:bg-primary/15 peer-checked:text-primary peer-checked:border-primary/30 border border-transparent bg-canvas text-muted hover:text-primary transition-colors">{{ $category->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-foreground mb-3">Lokasi</h3>
                        <select name="city" class="w-full clay-input rounded-xl px-4 py-3 text-sm font-medium text-foreground cursor-pointer">
                            <option value="">Semua Kota</option>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ request('city') === $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-foreground mb-3">Bulan Pelaksanaan</h3>
                        <input type="month" name="month" value="{{ request('month') }}" class="w-full clay-input rounded-xl px-4 py-3 text-sm font-medium text-foreground">
                    </div>

                    <button type="submit" class="w-full clay-btn-primary rounded-xl py-3 text-sm font-bold">Terapkan Filter</button>
                </div>
            </div>
        </aside>

        <!-- Main Results -->
        <div class="flex-1 flex flex-col gap-8">
            <div class="flex flex-col sm:flex-row gap-4 justify-between">
                <div class="relative flex-1">
                    <iconify-icon icon="solar:magnifer-bold-duotone" class="absolute left-4 top-1/2 -translate-y-1/2 text-xl text-muted"></iconify-icon>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari event berdasarkan nama, kota, atau kategori..." class="w-full clay-input rounded-2xl pl-12 pr-4 py-4 text-sm font-medium placeholder-muted/70 text-foreground">
                </div>
                <div class="w-full sm:w-52 shrink-0">
                    <select name="sort" onchange="this.form.submit()" class="w-full clay-input rounded-2xl px-4 py-4 text-sm font-bold text-foreground cursor-pointer">
                        <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ request('sort') === 'populer' ? 'selected' : '' }}>Paling Populer</option>
                        <option value="terdekat" {{ request('sort') === 'terdekat' ? 'selected' : '' }}>Tanggal Terdekat</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($events as $event)
                    <x-event-card :event="$event" />
                @empty
                    <div class="col-span-full clay-surface rounded-[32px] p-12 text-center">
                        <iconify-icon icon="solar:calendar-search-bold-duotone" class="text-5xl text-primary/40 mb-3"></iconify-icon>
                        <h3 class="font-heading font-bold text-xl mb-2">Event Tidak Ditemukan</h3>
                        <p class="text-sm text-muted mb-6">Coba ubah kata kunci pencarian atau reset filter untuk melihat event lainnya.</p>
                        <a href="{{ route('events.index') }}" class="clay-btn-outline px-6 py-2.5 text-sm inline-block">Reset Filter</a>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $events->links() }}
            </div>
        </div>
    </form>
</div>
@endsection
