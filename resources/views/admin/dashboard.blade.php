@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Administrator')
@section('subheader', 'Ringkasan aktivitas, statistik platform, pengajuan tertunda, dan log sistem.')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="clay-surface rounded-[28px] p-6">
            <p class="text-xs font-bold uppercase text-muted">Total Pengguna</p>
            <p class="font-heading font-black text-3xl text-foreground mt-1">{{ $stats['total_users'] }}</p>
            <p class="text-xs text-muted mt-1">{{ $stats['total_organizers'] }} Organizer • {{ $stats['total_sponsors'] }} Sponsor</p>
        </div>
        <div class="clay-surface rounded-[28px] p-6">
            <p class="text-xs font-bold uppercase text-muted">Total Event</p>
            <p class="font-heading font-black text-3xl text-primary mt-1">{{ $stats['total_events'] }}</p>
            <p class="text-xs text-muted mt-1">Terdaftar di platform</p>
        </div>
        <div class="clay-surface rounded-[28px] p-6">
            <p class="text-xs font-bold uppercase text-muted">Total Pengajuan</p>
            <p class="font-heading font-black text-3xl text-secondary mt-1">{{ $stats['total_submissions'] }}</p>
            <p class="text-xs text-muted mt-1">{{ $stats['active_agreements'] }} Kesepakatan aktif</p>
        </div>
        <div class="clay-surface rounded-[28px] p-6">
            <p class="text-xs font-bold uppercase text-muted">Total Nilai Kerja Sama</p>
            <p class="font-heading font-black text-2xl text-success mt-1">Rp {{ number_format((float) $stats['total_value'], 0, ',', '.') }}</p>
            <p class="text-xs text-muted mt-1">Akumulasi MoU disepakati</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 clay-surface rounded-[32px] p-6 sm:p-8">
            <div class="flex justify-between items-center mb-5">
                <h2 class="font-heading font-bold text-xl">Pengajuan Perlu Ditinjau</h2>
                <a href="{{ route('admin.submissions.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingSubmissions as $sub)
                    <div class="bg-white/60 rounded-2xl p-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="font-bold text-sm">{{ $sub->company_name }} • {{ $sub->package->name }}</p>
                            <p class="text-xs text-muted">{{ $sub->event->title }} ({{ $sub->reference_code }})</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sub->status_color }}/15 text-{{ $sub->status_color }}">{{ $sub->status_label }}</span>
                    </div>
                @empty
                    <p class="text-sm text-muted py-6 text-center">Tidak ada pengajuan tertunda.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 clay-surface rounded-[32px] p-6 sm:p-8">
            <div class="flex justify-between items-center mb-5">
                <h2 class="font-heading font-bold text-xl">Aktivitas Terbaru</h2>
                <a href="{{ route('admin.logs.index') }}" class="text-xs font-bold text-primary hover:underline">Semua Log</a>
            </div>
            <div class="space-y-3">
                @forelse($recentLogs as $log)
                    <div class="bg-white/50 rounded-xl p-3 text-xs">
                        <p class="font-bold text-foreground">{{ $log->description }}</p>
                        <p class="text-muted mt-0.5">{{ $log->created_at->diffForHumans() }} • {{ $log->action }}</p>
                    </div>
                @empty
                    <p class="text-sm text-muted text-center py-6">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
