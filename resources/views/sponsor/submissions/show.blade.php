@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan - ' . $submission->reference_code)
@section('header', 'Detail Pengajuan ' . $submission->reference_code)
@section('subheader', $submission->event->title . ' • ' . $submission->package->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-8 space-y-6">
        <div class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-4">
            <div class="flex justify-between items-center border-b border-muted/15 pb-4">
                <h2 class="font-heading font-bold text-xl">Ringkasan Pengajuan</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $submission->status_color }}/15 text-{{ $submission->status_color }}">{{ $submission->status_label }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-muted">Event</p><p class="font-bold">{{ $submission->event->title }}</p></div>
                <div><p class="text-xs text-muted">Paket</p><p class="font-bold text-primary">{{ $submission->package->name }}</p></div>
                <div><p class="text-xs text-muted">Penawaran</p><p class="font-bold">Rp {{ number_format((float) ($submission->proposed_amount ?? $submission->package->amount), 0, ',', '.') }}</p></div>
                <div><p class="text-xs text-muted">PIC</p><p class="font-bold">{{ $submission->pic_name }} ({{ $submission->pic_email }})</p></div>
            </div>
            <div class="pt-3 border-t border-muted/15">
                <p class="text-xs text-muted mb-1">Tujuan Kerja Sama</p>
                <p class="text-sm">{{ $submission->cooperation_goals }}</p>
            </div>
            @if($submission->review_notes)
                <div class="p-4 rounded-2xl bg-warning/10 border border-warning/25">
                    <p class="text-xs font-bold text-warning mb-1">Catatan Penyelenggara</p>
                    <p class="text-sm">{{ $submission->review_notes }}</p>
                </div>
            @endif
        </div>

        <div class="clay-surface rounded-[32px] p-6 sm:p-8">
            <h2 class="font-heading font-bold text-xl mb-4">Dokumen Proposal</h2>
            <div class="space-y-3">
                @foreach($submission->documents as $doc)
                    <a href="{{ route('files.submission', $doc) }}" class="flex items-center justify-between p-4 bg-white/60 rounded-2xl hover:bg-white transition-colors">
                        <div>
                            <p class="text-sm font-bold">{{ $doc->title }}</p>
                            <p class="text-xs text-muted">{{ $doc->original_name }} • {{ $doc->human_size }}</p>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold">Unduh</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 space-y-4">
        @if($submission->negotiation)
            <a href="{{ route('negotiations.show', $submission) }}" class="w-full clay-btn-primary py-3.5 text-sm flex items-center justify-center gap-2">
                <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-lg"></iconify-icon>
                Buka Ruang Negosiasi
            </a>
        @endif
        @if($submission->agreement)
            <a href="{{ route('agreements.show', $submission->agreement) }}" class="w-full clay-btn-outline py-3.5 text-sm flex items-center justify-center gap-2">
                <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-lg"></iconify-icon>
                Lihat Kesepakatan MoU
            </a>
        @endif
        @can('cancel', $submission)
            <form method="POST" action="{{ route('sponsor.submissions.cancel', $submission) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                @csrf
                <button type="submit" class="w-full py-3 rounded-2xl bg-secondary/10 text-secondary text-sm font-bold hover:bg-secondary hover:text-white transition-colors">
                    Batalkan Pengajuan
                </button>
            </form>
        @endcan
    </div>
</div>
@endsection
