@extends('layouts.dashboard')

@section('title', 'Kesepakatan & Realisasi')
@section('header', 'Monitoring Kesepakatan & Realisasi')

@section('content')
<div class="clay-surface rounded-[32px] p-6 space-y-3">
    @forelse($agreements as $agr)
        <div class="bg-white/60 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-primary">{{ $agr->agreement_number }}</p>
                <p class="font-bold text-sm">{{ $agr->event->title }} • {{ $agr->sponsor->name }}</p>
                <p class="text-xs text-muted">Nilai: Rp {{ number_format((float) $agr->agreed_amount, 0, ',', '.') }} • Realisasi: {{ $agr->overall_progress }}%</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary/10 text-primary">{{ $agr->status_label }}</span>
                <a href="{{ route('agreements.show', $agr) }}" class="clay-btn-outline px-4 py-2 text-xs">Lihat MoU</a>
            </div>
        </div>
    @empty
        <p class="text-center py-8 text-muted text-sm">Belum ada kesepakatan MoU.</p>
    @endforelse
    <div class="mt-4">{{ $agreements->links() }}</div>
</div>
@endsection
