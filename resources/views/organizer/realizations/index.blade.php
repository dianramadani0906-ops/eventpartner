@extends('layouts.dashboard')

@section('title', 'Monitoring Realisasi')
@section('header', 'Monitoring Realisasi Sponsorship')
@section('subheader', 'Perbarui progres deliverables dan unggah bukti realisasi untuk setiap kesepakatan.')

@section('content')
<div class="space-y-8">
    @forelse($agreements as $agreement)
        <div class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-6">
            <div class="flex flex-wrap justify-between items-center gap-4 border-b border-muted/15 pb-4">
                <div>
                    <p class="text-xs font-bold text-primary">{{ $agreement->agreement_number }}</p>
                    <h2 class="font-heading font-bold text-xl">{{ $agreement->event->title }} — {{ $agreement->submission->company_name ?? $agreement->sponsor->name }}</h2>
                </div>
                <div class="text-right">
                    <p class="text-xs text-muted">Progres Keseluruhan</p>
                    <p class="font-heading font-black text-2xl text-success">{{ $agreement->overall_progress }}%</p>
                </div>
            </div>

            <div class="space-y-4">
                @foreach($agreement->realizations as $real)
                    <form method="POST" action="{{ route('organizer.realizations.update', $real) }}" enctype="multipart/form-data"
                          class="bg-white/60 rounded-2xl p-5 space-y-4">
                        @csrf @method('PATCH')
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <h3 class="font-bold text-sm text-foreground">{{ $real->title }}</h3>
                            <span class="text-xs font-bold text-primary">{{ $real->progress_percentage }}% • {{ strtoupper(str_replace('_', ' ', $real->status)) }}</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-muted mb-1">Progres (%)</label>
                                <input type="number" name="progress_percentage" min="0" max="100" value="{{ $real->progress_percentage }}" class="w-full clay-input px-3 py-2 text-xs font-bold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-muted mb-1">Status</label>
                                <select name="status" class="w-full clay-input px-3 py-2 text-xs font-bold">
                                    <option value="pending" {{ $real->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="in_progress" {{ $real->status === 'in_progress' ? 'selected' : '' }}>Dalam Proses</option>
                                    <option value="submitted_for_verification" {{ $real->status === 'submitted_for_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="completed" {{ $real->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase text-muted mb-1">Unggah Bukti (Opsional)</label>
                                <input type="file" name="proof" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" class="w-full text-[11px] text-muted">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap gap-2">
                                @foreach($real->documents as $doc)
                                    <a href="{{ route('files.realization', $doc) }}" class="px-3 py-1 rounded-lg bg-canvas text-xs font-bold text-primary hover:underline">
                                        {{ $doc->original_name }}
                                    </a>
                                @endforeach
                            </div>
                            <button type="submit" class="clay-btn-primary px-5 py-2 text-xs">Simpan Progres</button>
                        </div>
                    </form>
                @endforeach
            </div>
        </div>
    @empty
        <div class="clay-surface rounded-[32px] p-10 text-center text-muted text-sm">Belum ada kesepakatan untuk dimonitor.</div>
    @endforelse
    <div>{{ $agreements->links() }}</div>
</div>
@endsection
