@extends('layouts.dashboard')

@section('title', 'Manajemen Event')
@section('header', 'Manajemen Seluruh Event')

@section('content')
<div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[750px]">
        <thead>
            <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                <th class="py-3 px-4">Event</th>
                <th class="py-3 px-4">Organizer</th>
                <th class="py-3 px-4">Kategori</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Unggulan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-muted/10 text-sm">
            @foreach($events as $event)
                <tr>
                    <td class="py-3.5 px-4 font-bold">
                        <a href="{{ route('events.show', $event->slug) }}" target="_blank" class="hover:text-primary">{{ $event->title }}</a>
                    </td>
                    <td class="py-3.5 px-4 text-xs">{{ $event->organizer->name }}</td>
                    <td class="py-3.5 px-4 text-xs">{{ $event->category->name }}</td>
                    <td class="py-3.5 px-4">
                        <form method="POST" action="{{ route('admin.events.status', $event) }}">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()" class="clay-input px-3 py-1.5 text-xs font-bold">
                                @foreach(['draft', 'pending_review', 'published', 'closed', 'completed'] as $st)
                                    <option value="{{ $st }}" {{ $event->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </td>
                    <td class="py-3.5 px-4 text-right">
                        <form method="POST" action="{{ route('admin.events.toggle-featured', $event) }}">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-bold {{ $event->is_featured ? 'bg-warning/20 text-warning' : 'bg-canvas text-muted' }}">
                                {{ $event->is_featured ? 'Unggulan ★' : 'Jadikan Unggulan' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $events->links() }}</div>
</div>
@endsection
