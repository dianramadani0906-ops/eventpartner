@extends('layouts.dashboard')

@section('title', 'Realisasi Kerja Sama')
@section('header', 'Monitoring Realisasi Kerja Sama')
@section('subheader', 'Pantau progres pemenuhan benefit sponsorship oleh penyelenggara event.')

@section('content')
<div class="space-y-6">
    @forelse($agreements as $agreement)
        <div class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
            <div class="flex flex-wrap justify-between items-center gap-4 border-b border-muted/15 pb-4">
                <div>
                    <p class="text-xs font-bold text-primary">{{ $agreement->agreement_number }}</p>
                    <h2 class="font-heading font-bold text-xl">{{ $agreement->event->title }}</h2>
                </div>
                <div class="text-right">
                    <p class="text-xs text-muted">Progres Keseluruhan</p>
                    <p class="font-heading font-black text-2xl text-success">{{ $agreement->overall_progress }}%</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($agreement->realizations as $real)
                    <div class="bg-white/60 rounded-2xl p-4 space-y-2">
                        <div class="flex justify-between items-center">
                            <h3 class="font-bold text-sm text-foreground">{{ $real->title }}</h3>
                            <span class="text-xs font-bold text-primary">{{ $real->progress_percentage }}%</span>
                        </div>
                        <div class="w-full h-2 bg-canvas rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-primary to-success rounded-full" style="width: {{ $real->progress_percentage }}%"></div>
                        </div>
                        @if($real->documents->isNotEmpty())
                            <div class="flex flex-wrap gap-2 pt-1">
                                @foreach($real->documents as $doc)
                                    <a href="{{ route('files.realization', $doc) }}" class="px-3 py-1 rounded-lg bg-canvas text-xs font-bold text-primary hover:underline">
                                        Bukti: {{ $doc->original_name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="clay-surface rounded-[32px] p-10 text-center text-muted text-sm">Belum ada kesepakatan aktif untuk dimonitor.</div>
    @endforelse
    <div>{{ $agreements->links() }}</div>
</div>
@endsection
