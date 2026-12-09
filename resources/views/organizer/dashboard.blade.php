@extends('layouts.dashboard')

@section('title', 'Dashboard Organizer')
@section('header', 'Dashboard Organizer')
@section('subheader', 'Kelola event, paket sponsorship, pengajuan masuk, dan realisasi kerja sama.')

@section('content')
<div class="space-y-8">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:calendar-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Event Saya</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['total_events'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-secondary/15 text-secondary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:box-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Paket Sponsorship</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['total_packages'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-tertiary/15 text-tertiary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:inbox-in-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Pengajuan Masuk</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['incoming_submissions'] }}</p>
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
            <div class="w-14 h-14 rounded-2xl bg-success/15 text-success flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Kesepakatan Aktif</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['active_agreements'] }}</p>
            </div>
        </div>

        <div class="clay-surface rounded-[28px] p-6 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
                <iconify-icon icon="solar:flag-bold-duotone" class="text-3xl"></iconify-icon>
            </div>
            <div>
                <p class="text-xs font-bold text-muted uppercase">Progres Realisasi</p>
                <p class="font-heading font-black text-3xl text-foreground">{{ $stats['avg_realization'] }}%</p>
            </div>
        </div>
    </div>

    <!-- Recent Submissions & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-8 clay-surface rounded-[32px] p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-heading font-bold text-xl">Pengajuan Sponsorship Terbaru</h2>
                <a href="{{ route('organizer.submissions.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($recentSubmissions as $sub)
                    <a href="{{ route('organizer.submissions.show', $sub) }}" class="block bg-white/60 hover:bg-white/90 transition-colors rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <p class="font-bold text-sm text-foreground">{{ $sub->company_name }} <span class="text-xs text-muted font-medium">• {{ $sub->package->name }}</span></p>
                            <p class="text-xs text-muted mt-0.5">{{ $sub->event->title }} • {{ $sub->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sub->status_color }}/15 text-{{ $sub->status_color }} w-max">{{ $sub->status_label }}</span>
                    </a>
                @empty
                    <p class="text-sm text-muted py-6 text-center">Belum ada pengajuan masuk.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-4 clay-surface rounded-[32px] p-6 sm:p-8 flex flex-col justify-between">
            <div>
                <h2 class="font-heading font-bold text-xl mb-4">Aksi Cepat</h2>
                <div class="space-y-3">
                    <a href="{{ route('organizer.events.create') }}" class="w-full clay-btn-primary py-3.5 px-5 text-sm flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:add-circle-bold-duotone" class="text-xl"></iconify-icon>
                        Buat Event Baru
                    </a>
                    <a href="{{ route('organizer.submissions.index') }}" class="w-full clay-btn-outline py-3 px-5 text-sm flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:inbox-in-bold-duotone" class="text-xl"></iconify-icon>
                        Tinjau Pengajuan
                    </a>
                    <a href="{{ route('organizer.realizations.index') }}" class="w-full clay-btn-outline py-3 px-5 text-sm flex items-center justify-center gap-2">
                        <iconify-icon icon="solar:flag-bold-duotone" class="text-xl"></iconify-icon>
                        Update Realisasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
