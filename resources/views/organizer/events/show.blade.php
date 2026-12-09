@extends('layouts.dashboard')

@section('title', 'Kelola Event - ' . $event->title)
@section('header', $event->title)
@section('subheader', $event->category->name . ' • ' . $event->formatted_date_range . ' • ' . $event->city)

@section('content')
<div class="space-y-8">
    <!-- Top Actions -->
    <div class="flex flex-wrap gap-3 justify-between items-center">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="clay-btn-outline px-4 py-2 text-xs flex items-center gap-1.5">
                <iconify-icon icon="solar:eye-bold-duotone"></iconify-icon> Lihat Halaman Publik
            </a>
            <a href="{{ route('organizer.events.edit', $event) }}" class="clay-btn-outline px-4 py-2 text-xs flex items-center gap-1.5">
                <iconify-icon icon="solar:pen-bold-duotone"></iconify-icon> Edit Event
            </a>
        </div>
        <form method="POST" action="{{ route('organizer.events.destroy', $event) }}" onsubmit="return confirm('Hapus event ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 rounded-xl bg-secondary/10 text-secondary text-xs font-bold hover:bg-secondary hover:text-white transition-colors">Hapus Event</button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sponsorship Packages List + Add Form -->
        <div class="lg:col-span-7 space-y-6">
            <div class="clay-surface rounded-[32px] p-6 sm:p-8">
                <h2 class="font-heading font-bold text-xl mb-6">Paket Sponsorship</h2>
                <div class="space-y-4">
                    @forelse($event->packages as $pkg)
                        <div class="bg-white/60 rounded-2xl p-5 border border-white space-y-4" x-data="{ editing: false }">
                            <div class="flex flex-col sm:flex-row justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <h3 class="font-heading font-black text-lg text-foreground">{{ $pkg->name }}</h3>
                                        @if($pkg->badge_label)
                                            <span class="px-2 py-0.5 rounded-md bg-primary/10 text-primary text-[10px] font-bold">{{ $pkg->badge_label }}</span>
                                        @endif
                                    </div>
                                    <p class="text-lg font-black text-primary mb-2">{{ $pkg->formatted_amount }}</p>
                                    <p class="text-xs text-muted mb-2">Kuota: {{ $pkg->slots_filled }} / {{ $pkg->quota }} terisi</p>
                                    <ul class="text-xs text-foreground space-y-1 list-disc pl-4">
                                        @foreach($pkg->benefits ?? [] as $b)
                                            <li>{{ $b }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="flex sm:flex-col gap-2 shrink-0">
                                    <button type="button" @click="editing = !editing" class="px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold hover:bg-primary hover:text-white">
                                        <span x-text="editing ? 'Tutup' : 'Edit'"></span>
                                    </button>
                                    <form method="POST" action="{{ route('organizer.events.packages.destroy', [$event, $pkg]) }}" onsubmit="return confirm('Hapus paket ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full px-3 py-1.5 rounded-xl bg-secondary/10 text-secondary text-xs font-bold hover:bg-secondary hover:text-white">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <form x-show="editing" x-cloak method="POST" action="{{ route('organizer.events.packages.update', [$event, $pkg]) }}" class="pt-4 border-t border-muted/15 space-y-3">
                                @csrf @method('PUT')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <input type="text" name="name" value="{{ $pkg->name }}" required class="clay-input px-3 py-2 text-xs font-bold" placeholder="Nama Paket">
                                    <input type="text" name="badge_label" value="{{ $pkg->badge_label }}" class="clay-input px-3 py-2 text-xs" placeholder="Label Badge">
                                    <input type="number" name="amount" value="{{ (int) $pkg->amount }}" required min="0" class="clay-input px-3 py-2 text-xs font-bold" placeholder="Nominal">
                                    <input type="number" name="quota" value="{{ $pkg->quota }}" required min="{{ max(1, $pkg->slots_filled) }}" class="clay-input px-3 py-2 text-xs font-bold" placeholder="Kuota">
                                </div>
                                <textarea name="benefits" rows="3" required class="w-full clay-input p-3 text-xs">{{ implode("\n", $pkg->benefits ?? []) }}</textarea>
                                <div class="flex justify-end">
                                    <button type="submit" class="clay-btn-primary px-4 py-2 text-xs">Simpan Paket</button>
                                </div>
                            </form>
                        </div>
                    @empty
                        <p class="text-sm text-muted">Belum ada paket sponsorship. Tambahkan paket di sebelah kanan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Add Package Form -->
        <div class="lg:col-span-5">
            <form method="POST" action="{{ route('organizer.events.packages.store', $event) }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-4">
                @csrf
                <h2 class="font-heading font-bold text-xl mb-2">Tambah Paket Baru</h2>

                <div>
                    <label class="block text-xs font-bold uppercase text-muted mb-1">Nama Paket *</label>
                    <input type="text" name="name" required placeholder="Contoh: Platinum / Gold" class="w-full clay-input px-4 py-2.5 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-muted mb-1">Label Badge</label>
                        <input type="text" name="badge_label" placeholder="Eksklusif" class="w-full clay-input px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-muted mb-1">Warna Tier</label>
                        <select name="tier_color" class="w-full clay-input px-3 py-2.5 text-sm">
                            <option value="primary">Violet</option>
                            <option value="warning">Amber / Gold</option>
                            <option value="tertiary">Sky Blue</option>
                            <option value="secondary">Pink</option>
                            <option value="success">Emerald</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase text-muted mb-1">Nominal (Rp) *</label>
                        <input type="number" name="amount" required min="0" placeholder="50000000" class="w-full clay-input px-4 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase text-muted mb-1">Kuota Slot *</label>
                        <input type="number" name="quota" required min="1" value="2" class="w-full clay-input px-4 py-2.5 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-muted mb-1">Deskripsi Singkat</label>
                    <input type="text" name="description" class="w-full clay-input px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-muted mb-1">Benefit (Satu poin per baris) *</label>
                    <textarea name="benefits" rows="4" required placeholder="Logo di backdrop&#10;Booth 3x3m&#10;Adlibs MC" class="w-full clay-input p-3 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full clay-btn-primary py-3 text-sm">Tambah Paket</button>
            </form>
        </div>
    </div>
</div>
@endsection
