@extends('layouts.dashboard')

@section('title', 'Laporan Platform')
@section('header', 'Laporan & Analitik Platform')
@section('subheader', 'Statistik dinamis dari database EVENTPARTNER.')

@section('content')
<div class="space-y-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="clay-surface rounded-[24px] p-5">
            <p class="text-xs font-bold text-muted uppercase">Total Event</p>
            <p class="font-heading font-black text-3xl text-foreground mt-1">{{ $report['events_total'] }}</p>
            <p class="text-xs text-success mt-1">{{ $report['events_published'] }} Published</p>
        </div>
        <div class="clay-surface rounded-[24px] p-5">
            <p class="text-xs font-bold text-muted uppercase">Sponsor & Organizer</p>
            <p class="font-heading font-black text-3xl text-primary mt-1">{{ $report['sponsors_total'] + $report['organizers_total'] }}</p>
            <p class="text-xs text-muted mt-1">{{ $report['sponsors_total'] }} Sponsor • {{ $report['organizers_total'] }} Organizer</p>
        </div>
        <div class="clay-surface rounded-[24px] p-5">
            <p class="text-xs font-bold text-muted uppercase">Pengajuan</p>
            <p class="font-heading font-black text-3xl text-secondary mt-1">{{ $report['submissions_total'] }}</p>
            <p class="text-xs text-muted mt-1">{{ $report['submissions_accepted'] }} Diterima • {{ $report['submissions_rejected'] }} Ditolak</p>
        </div>
        <div class="clay-surface rounded-[24px] p-5">
            <p class="text-xs font-bold text-muted uppercase">Nilai Kerja Sama</p>
            <p class="font-heading font-black text-xl text-success mt-1">Rp {{ number_format((float) $report['total_cooperation_value'], 0, ',', '.') }}</p>
            <p class="text-xs text-muted mt-1">Rata-rata realisasi: {{ $report['avg_realization'] }}%</p>
        </div>
    </div>

    <div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
        <h2 class="font-heading font-bold text-xl mb-4">Event dengan Pengajuan Terbanyak</h2>
        <table class="w-full text-left border-collapse min-w-[600px]">
            <thead>
                <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                    <th class="py-3 px-4">Event</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Kota</th>
                    <th class="py-3 px-4 text-right">Jumlah Pengajuan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-muted/10 text-sm">
                @foreach($topEvents as $event)
                    <tr>
                        <td class="py-3 px-4 font-bold">{{ $event->title }}</td>
                        <td class="py-3 px-4">{{ $event->category->name }}</td>
                        <td class="py-3 px-4 text-muted">{{ $event->city }}</td>
                        <td class="py-3 px-4 text-right font-bold text-primary">{{ $event->submissions_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
