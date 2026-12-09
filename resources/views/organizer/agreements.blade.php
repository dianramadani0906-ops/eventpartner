@extends('layouts.dashboard')

@section('title', 'Kesepakatan MoU')
@section('header', 'Kesepakatan MoU')
@section('subheader', 'Daftar perjanjian kerja sama sponsorship.')

@section('content')
<div class="clay-surface rounded-[32px] p-6 space-y-4">
    @forelse($agreements as $agr)
        <div class="bg-white/60 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-primary">{{ $agr->agreement_number }}</p>
                <h3 class="font-heading font-bold text-lg text-foreground">{{ $agr->event->title }} • {{ $agr->submission->company_name ?? $agr->sponsor->name }}</h3>
                <p class="text-xs text-muted mt-1">Paket {{ $agr->package->name }} • Nilai: Rp {{ number_format((float) $agr->agreed_amount, 0, ',', '.') }} • Realisasi: {{ $agr->overall_progress }}%</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-primary/10 text-primary">{{ $agr->status_label }}</span>
                <a href="{{ route('agreements.show', $agr) }}" class="clay-btn-primary px-5 py-2.5 text-xs">Detail MoU</a>
            </div>
        </div>
    @empty
        <p class="text-center py-10 text-muted text-sm">Belum ada kesepakatan MoU.</p>
    @endforelse
    <div class="mt-4">{{ $agreements->links() }}</div>
</div>
@endsection
