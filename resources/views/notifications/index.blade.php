@extends('layouts.dashboard')

@section('title', 'Notifikasi')
@section('header', 'Pusat Notifikasi')
@section('subheader', 'Pantau seluruh pembaruan pengajuan, negosiasi, MoU, dan realisasi.')

@section('content')
<div class="clay-surface rounded-[32px] p-6 sm:p-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-heading font-bold text-lg">Semua Notifikasi</h2>
        @if(auth()->user()->unreadNotifications()->count() > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="clay-btn-outline px-4 py-2 text-xs">Tandai Semua Dibaca</button>
            </form>
        @endif
    </div>

    <div class="space-y-3">
        @forelse($notifications as $notification)
            <div class="rounded-[20px] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $notification->read_at ? 'bg-canvas/60' : 'bg-white/80 border-l-4 border-primary shadow-sm' }}">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-{{ $notification->data['color'] ?? 'primary' }}/15 text-{{ $notification->data['color'] ?? 'primary' }} flex items-center justify-center shrink-0">
                        <iconify-icon icon="{{ $notification->data['icon'] ?? 'solar:bell-bing-bold-duotone' }}" class="text-2xl"></iconify-icon>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-foreground">{{ $notification->data['title'] ?? 'Notifikasi' }}</h4>
                        <p class="text-xs text-muted mt-0.5">{{ $notification->data['message'] ?? '' }}</p>
                        <p class="text-[10px] text-muted mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-primary/10 text-primary text-xs font-bold hover:bg-primary hover:text-white transition-colors">
                        Buka Detail
                    </button>
                </form>
            </div>
        @empty
            <div class="text-center py-12 text-muted text-sm">Belum ada notifikasi.</div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
