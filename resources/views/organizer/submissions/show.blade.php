@extends('layouts.dashboard')

@section('title', 'Detail Pengajuan - ' . $submission->reference_code)
@section('header', 'Tinjau Pengajuan ' . $submission->reference_code)
@section('subheader', $submission->company_name . ' • ' . $submission->event->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
    <div class="lg:col-span-7 space-y-6">
        <div class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-4">
            <div class="flex justify-between items-center border-b border-muted/15 pb-4">
                <h2 class="font-heading font-bold text-xl">Informasi Perusahaan & PIC</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $submission->status_color }}/15 text-{{ $submission->status_color }}">{{ $submission->status_label }}</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><p class="text-xs text-muted">Perusahaan</p><p class="font-bold">{{ $submission->company_name }}</p></div>
                <div><p class="text-xs text-muted">Industri</p><p class="font-bold">{{ $submission->industry ?? '-' }}</p></div>
                <div><p class="text-xs text-muted">PIC</p><p class="font-bold">{{ $submission->pic_name }} ({{ $submission->pic_title ?? '-' }})</p></div>
                <div><p class="text-xs text-muted">Kontak</p><p class="font-bold">{{ $submission->pic_email }} • {{ $submission->pic_phone }}</p></div>
                <div><p class="text-xs text-muted">Paket Dipilih</p><p class="font-bold text-primary">{{ $submission->package->name }}</p></div>
                <div><p class="text-xs text-muted">Penawaran</p><p class="font-bold text-primary">Rp {{ number_format((float) ($submission->proposed_amount ?? $submission->package->amount), 0, ',', '.') }}</p></div>
            </div>
            <div class="pt-3 border-t border-muted/15">
                <p class="text-xs text-muted mb-1">Tujuan Kerja Sama</p>
                <p class="text-sm text-foreground">{{ $submission->cooperation_goals }}</p>
            </div>
            @if($submission->special_requests)
                <div>
                    <p class="text-xs text-muted mb-1">Permintaan Khusus</p>
                    <p class="text-sm text-foreground">{{ $submission->special_requests }}</p>
                </div>
            @endif
        </div>

        <div class="clay-surface rounded-[32px] p-6 sm:p-8">
            <h2 class="font-heading font-bold text-xl mb-4">Dokumen Terlampir</h2>
            <div class="space-y-3">
                @foreach($submission->documents as $doc)
                    <a href="{{ route('files.submission', $doc) }}" class="flex items-center justify-between p-4 bg-white/60 rounded-2xl hover:bg-white transition-colors">
                        <div class="flex items-center gap-3">
                            <iconify-icon icon="solar:file-text-bold-duotone" class="text-2xl text-primary"></iconify-icon>
                            <div>
                                <p class="text-sm font-bold text-foreground">{{ $doc->title }}</p>
                                <p class="text-xs text-muted">{{ $doc->original_name }} • {{ $doc->human_size }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold">Unduh</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-5 space-y-6">
        <form method="POST" action="{{ route('organizer.submissions.status', $submission) }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
            @csrf @method('PATCH')
            <h2 class="font-heading font-bold text-xl">Keputusan & Verifikasi</h2>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Ubah Status</label>
                <select name="status" class="w-full clay-input px-4 py-3 text-sm font-bold">
                    <option value="under_review" {{ $submission->status === 'under_review' ? 'selected' : '' }}>Dalam Review</option>
                    <option value="negotiating" {{ $submission->status === 'negotiating' ? 'selected' : '' }}>Mulai Negosiasi</option>
                    <option value="accepted" {{ $submission->status === 'accepted' ? 'selected' : '' }}>Terima Pengajuan</option>
                    <option value="rejected" {{ $submission->status === 'rejected' ? 'selected' : '' }}>Tolak Pengajuan</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Catatan Review</label>
                <textarea name="review_notes" rows="3" class="w-full clay-input p-4 text-sm">{{ old('review_notes', $submission->review_notes) }}</textarea>
            </div>

            <button type="submit" class="w-full clay-btn-primary py-3.5 text-sm">Simpan Keputusan</button>
        </form>

        <div class="clay-surface rounded-[32px] p-6 space-y-3">
            <a href="{{ route('negotiations.show', $submission) }}" class="w-full clay-btn-outline py-3 text-sm flex items-center justify-center gap-2">
                <iconify-icon icon="solar:chat-round-dots-bold-duotone" class="text-lg"></iconify-icon>
                Buka Ruang Negosiasi
            </a>
            @if($submission->agreement)
                <a href="{{ route('agreements.show', $submission->agreement) }}" class="w-full clay-btn-primary py-3 text-sm flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-lg"></iconify-icon>
                    Lihat MoU
                </a>
            @else
                <a href="{{ route('agreements.create', $submission) }}" class="w-full clay-btn-primary py-3 text-sm flex items-center justify-center gap-2">
                    <iconify-icon icon="solar:document-add-bold-duotone" class="text-lg"></iconify-icon>
                    Buat Draft MoU
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
