@extends('layouts.dashboard')

@section('title', 'Daftar Negosiasi')
@section('header', 'Negosiasi Kerja Sama')
@section('subheader', 'Daftar ruang negosiasi aktif dengan calon sponsor.')

@section('content')
<div class="clay-surface rounded-[32px] p-6 space-y-4">
    @forelse($negotiations as $neg)
        <div class="bg-white/60 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-primary">{{ $neg->submission->reference_code }}</p>
                <h3 class="font-heading font-bold text-lg text-foreground">{{ $neg->submission->company_name }} — {{ $neg->submission->event->title }}</h3>
                <p class="text-xs text-muted mt-1">Paket: {{ $neg->submission->package->name }} • Penawaran: Rp {{ number_format((float) ($neg->current_offer_amount ?? $neg->submission->package->amount), 0, ',', '.') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-warning/15 text-warning uppercase">{{ str_replace('_', ' ', $neg->status) }}</span>
                <a href="{{ route('negotiations.show', $neg->submission) }}" class="clay-btn-primary px-5 py-2.5 text-xs">Buka Chat</a>
            </div>
        </div>
    @empty
        <p class="text-center py-10 text-muted text-sm">Belum ada sesi negosiasi.</p>
    @endforelse
    <div class="mt-4">{{ $negotiations->links() }}</div>
</div>
@endsection
