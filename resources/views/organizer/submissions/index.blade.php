@extends('layouts.dashboard')

@section('title', 'Pengajuan Masuk')
@section('header', 'Pengajuan Sponsorship Masuk')
@section('subheader', 'Tinjau proposal sponsor, buka ruang negosiasi, atau setujui kerja sama.')

@section('content')
<div class="space-y-6">
    <form method="GET" class="flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama perusahaan atau kode referensi..." class="flex-1 clay-input px-4 py-3 text-sm">
        <select name="status" onchange="this.form.submit()" class="clay-input px-4 py-3 text-sm font-bold">
            <option value="">Semua Status</option>
            <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Diajukan</option>
            <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>Dalam Review</option>
            <option value="negotiating" {{ request('status') === 'negotiating' ? 'selected' : '' }}>Negosiasi</option>
            <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Diterima</option>
            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </form>

    <div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[720px]">
            <thead>
                <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                    <th class="py-3 px-4">Ref</th>
                    <th class="py-3 px-4">Perusahaan Sponsor</th>
                    <th class="py-3 px-4">Event & Paket</th>
                    <th class="py-3 px-4">Penawaran</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-muted/10 text-sm">
                @forelse($submissions as $sub)
                    <tr class="hover:bg-white/40 transition-colors">
                        <td class="py-4 px-4 font-bold text-primary text-xs">{{ $sub->reference_code }}</td>
                        <td class="py-4 px-4">
                            <p class="font-bold text-foreground">{{ $sub->company_name }}</p>
                            <p class="text-xs text-muted">{{ $sub->pic_name }}</p>
                        </td>
                        <td class="py-4 px-4">
                            <p class="font-bold text-foreground">{{ $sub->event->title }}</p>
                            <p class="text-xs text-muted">{{ $sub->package->name }}</p>
                        </td>
                        <td class="py-4 px-4 font-bold">Rp {{ number_format((float) ($sub->proposed_amount ?? $sub->package->amount), 0, ',', '.') }}</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-{{ $sub->status_color }}/15 text-{{ $sub->status_color }}">{{ $sub->status_label }}</span>
                        </td>
                        <td class="py-4 px-4 text-right space-x-2">
                            <a href="{{ route('organizer.submissions.show', $sub) }}" class="inline-flex px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold hover:bg-primary hover:text-white">Tinjau</a>
                            @if($sub->negotiation)
                                <a href="{{ route('negotiations.show', $sub) }}" class="inline-flex px-3 py-1.5 rounded-xl bg-warning/15 text-warning text-xs font-bold">Chat</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-10 text-center text-muted">Belum ada pengajuan sponsorship masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $submissions->links() }}</div>
</div>
@endsection
