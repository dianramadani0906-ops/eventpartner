@extends('layouts.dashboard')

@section('title', 'Laporan Event')
@section('header', 'Laporan Event & Sponsorship')
@section('subheader', 'Ringkasan performa event dan nilai kerja sama yang berhasil dicapai.')

@section('content')
<div class="space-y-6">
    <div class="clay-surface rounded-[28px] p-6 flex items-center justify-between">
        <div>
            <p class="text-xs font-bold uppercase text-muted">Total Nilai Kerja Sama Disepakati</p>
            <p class="font-heading font-black text-3xl text-primary mt-1">Rp {{ number_format((float) $totalValue, 0, ',', '.') }}</p>
        </div>
        <iconify-icon icon="solar:chart-square-bold-duotone" class="text-5xl text-primary/40"></iconify-icon>
    </div>

    <div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[650px]">
            <thead>
                <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                    <th class="py-3 px-4">Event</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4">Paket</th>
                    <th class="py-3 px-4">Pengajuan</th>
                    <th class="py-3 px-4">MoU Disepakati</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-muted/10 text-sm">
                @foreach($events as $event)
                    <tr>
                        <td class="py-3.5 px-4 font-bold">{{ $event->title }}</td>
                        <td class="py-3.5 px-4">{{ $event->category->name }}</td>
                        <td class="py-3.5 px-4">{{ $event->packages_count }}</td>
                        <td class="py-3.5 px-4">{{ $event->submissions_count }}</td>
                        <td class="py-3.5 px-4 font-bold text-success">{{ $event->agreements->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
