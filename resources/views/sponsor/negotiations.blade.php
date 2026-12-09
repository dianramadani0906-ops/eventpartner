@extends('layouts.dashboard')

@section('title', 'Negosiasi Saya')
@section('header', 'Ruang Negosiasi')
@section('subheader', 'Diskusikan detail kerja sama langsung dengan penyelenggara event.')

@section('content')
<div class="clay-surface rounded-[32px] p-6 space-y-4">
    @forelse($negotiations as $neg)
        <div class="bg-white/60 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-primary">{{ $neg->submission->reference_code }}</p>
                <h3 class="font-heading font-bold text-lg">{{ $neg->submission->event->title }}</h3>
                <p class="text-xs text-muted mt-1">Paket: {{ $neg->submission->package->name }} • Penawaran: Rp {{ number_format((float) ($neg->current_offer_amount ?? $neg->submission->package->amount), 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('negotiations.show', $neg->submission) }}" class="clay-btn-primary px-5 py-2.5 text-xs text-center">Masuk Ruang Chat</a>
        </div>
    @empty
        <p class="text-center py-10 text-muted text-sm">Belum ada sesi negosiasi aktif.</p>
    @endforelse
    <div class="mt-4">{{ $negotiations->links() }}</div>
</div>
@endsection
