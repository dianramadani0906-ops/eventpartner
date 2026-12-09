@extends('layouts.dashboard')

@section('title', 'Dashboard Sponsor')
@section('header', 'Dashboard Sponsor')
@section('subheader', 'Pantau pengajuan sponsorship, negosiasi aktif, MoU, dan realisasi kerja sama.')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:document-text-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Total Pengajuan</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['total_submissions'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-success/15 text-success flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:check-circle-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Disetujui</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['accepted_submissions'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-warning/15 text-warning flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Negosiasi Aktif</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['active_negotiations'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Kesepakatan MoU</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['active_agreements'] }}</p>
            </div>
        </div>
    </div>

    <div class="clay-surface rounded-[32px] p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-heading font-bold text-xl">Pengajuan Terbaru</h2>
            <a href="{{ route('events.index') }}" class="clay-btn-primary px-5 py-2.5 text-xs">Eksplorasi Event</a>
        </div>

        <div class="space-y-3">
            @forelse($recentSubmissions as $sub)
                <div class="bg-white/60 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="font-bold text-sm text-foreground">{{ $sub->event->title }} <span class="text-xs text-primary">• {{ $sub->package->name }}</span></p>
                        <p class="text-xs text-muted mt-0.5">{{ $sub->reference_code }} • {{ $sub->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sub->status_color }}/15 text-{{ $sub->status_color }}">{{ $sub->status_label }}</span>
                        <a href="{{ route('sponsor.submissions.show', $sub) }}" class="px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold">Detail</a>
                    </div>
                </div>
            @empty
                <div class="text-center py-10 text-muted text-sm">
                    Belum ada pengajuan sponsorship. <a href="{{ route('events.index') }}" class="text-primary font-bold hover:underline">Jelajahi event sekarang</a>.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
