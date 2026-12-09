@extends('layouts.dashboard')

@section('title', 'Event Saya')
@section('header', 'Manajemen Event')
@section('subheader', 'Buat dan kelola seluruh event serta paket sponsorship Anda.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row gap-4 justify-between items-stretch sm:items-center">
        <form method="GET" class="flex flex-1 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama event..." class="flex-1 clay-input px-4 py-3 text-sm">
            <select name="status" onchange="this.form.submit()" class="clay-input px-4 py-3 text-sm font-bold">
                <option value="">Semua Status</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
        </form>
        <a href="{{ route('organizer.events.create') }}" class="clay-btn-primary px-6 py-3 text-sm flex items-center justify-center gap-2 shrink-0">
            <iconify-icon icon="solar:add-circle-bold-duotone" class="text-lg"></iconify-icon>
            Tambah Event
        </a>
    </div>

    <div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                    <th class="py-3 px-4">Event</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Tanggal & Kota</th>
                    <th class="py-3 px-4">Paket / Pengajuan</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-muted/10 text-sm">
                @forelse($events as $event)
                    <tr class="hover:bg-white/40 transition-colors">
                        <td class="py-4 px-4 font-bold text-foreground">{{ $event->title }}</td>
                        <td class="py-4 px-4">{{ $event->category->name }}</td>
                        <td class="py-4 px-4 text-xs text-muted">{{ $event->formatted_date_range }}<br>{{ $event->city }}</td>
                        <td class="py-4 px-4 text-xs font-bold">{{ $event->packages_count }} Paket • {{ $event->submissions_count }} Pengajuan</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $event->status === 'published' ? 'bg-success/15 text-success' : 'bg-warning/15 text-warning' }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('organizer.events.show', $event) }}" class="inline-flex px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold hover:bg-primary hover:text-white transition-colors">Kelola</a>
                            <a href="{{ route('organizer.events.edit', $event) }}" class="inline-flex px-3 py-1.5 rounded-xl bg-canvas text-foreground text-xs font-bold hover:text-primary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-muted">Belum ada event. Klik "Tambah Event" untuk memulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $events->links() }}</div>
</div>
@endsection
