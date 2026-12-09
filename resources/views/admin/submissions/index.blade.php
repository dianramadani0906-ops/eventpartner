@extends('layouts.dashboard')

@section('title', 'Pengajuan & Verifikasi')
@section('header', 'Seluruh Pengajuan Sponsorship')

@section('content')
<div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[720px]">
        <thead>
            <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                <th class="py-3 px-4">Kode</th>
                <th class="py-3 px-4">Sponsor</th>
                <th class="py-3 px-4">Event & Paket</th>
                <th class="py-3 px-4">Status</th>
                <th class="py-3 px-4 text-right">Monitoring</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-muted/10 text-sm">
            @foreach($submissions as $sub)
                <tr>
                    <td class="py-3.5 px-4 font-bold text-xs text-primary">{{ $sub->reference_code }}</td>
                    <td class="py-3.5 px-4 font-bold">{{ $sub->company_name }}</td>
                    <td class="py-3.5 px-4 text-xs">{{ $sub->event->title }} • {{ $sub->package->name }}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sub->status_color }}/15 text-{{ $sub->status_color }}">{{ $sub->status_label }}</span>
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-2">
                        @if($sub->negotiation)
                            <a href="{{ route('negotiations.show', $sub) }}" class="px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold">Negosiasi</a>
                        @endif
                        @if($sub->agreement)
                            <a href="{{ route('agreements.show', $sub->agreement) }}" class="px-3 py-1.5 rounded-xl bg-success/15 text-success text-xs font-bold">MoU</a>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $submissions->links() }}</div>
</div>
@endsection
