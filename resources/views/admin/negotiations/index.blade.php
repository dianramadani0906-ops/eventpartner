@extends('layouts.dashboard')

@section('title', 'Monitoring Negosiasi')
@section('header', 'Monitoring Negosiasi')

@section('content')
<div class="clay-surface rounded-[32px] p-6 space-y-3">
    @forelse($negotiations as $neg)
        <div class="bg-white/60 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-primary">{{ $neg->submission->reference_code }}</p>
                <p class="font-bold text-sm">{{ $neg->submission->company_name }} ↔ {{ $neg->submission->event->title }}</p>
                <p class="text-xs text-muted">Penawaran: Rp {{ number_format((float) ($neg->current_offer_amount ?? 0), 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('negotiations.show', $neg->submission) }}" class="clay-btn-outline px-4 py-2 text-xs">Pantau Chat</a>
        </div>
    @empty
        <p class="text-center py-8 text-muted text-sm">Belum ada negosiasi.</p>
    @endforelse
    <div class="mt-4">{{ $negotiations->links() }}</div>
</div>
@endsection
