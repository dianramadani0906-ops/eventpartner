@extends('layouts.dashboard')

@section('title', 'Ruang Negosiasi - ' . $submission->reference_code)
@section('header', 'Ruang Negosiasi')
@section('subheader', $submission->event->title . ' • ' . $submission->company_name)

@section('content')
<div class="flex flex-col lg:flex-row gap-6">
    <!-- LEFT SIDEBAR: Proposal Summary -->
    <aside class="w-full lg:w-[290px] xl:w-[320px] clay-surface rounded-[24px] p-6 flex flex-col shrink-0">
        <h2 class="font-heading font-bold text-lg mb-4 flex items-center gap-2">
            <iconify-icon icon="solar:document-text-bold-duotone" class="text-primary text-xl"></iconify-icon>
            Ringkasan Proposal
        </h2>

        <div class="relative h-32 rounded-xl overflow-hidden mb-5">
            <img src="{{ $submission->event->poster_url }}" alt="{{ $submission->event->title }}" class="w-full h-full object-cover">
        </div>

        <div class="mb-5">
            <span class="text-[10px] font-bold tracking-wider text-primary uppercase bg-primary/10 px-2 py-1 rounded-md mb-2 inline-block">{{ $submission->reference_code }}</span>
            <h3 class="font-heading font-bold text-lg leading-tight mb-1">{{ $submission->event->title }}</h3>
            <p class="text-xs text-muted font-medium flex items-center gap-1">
                <iconify-icon icon="solar:calendar-bold-duotone"></iconify-icon>
                {{ $submission->event->formatted_date_range }}
            </p>
        </div>

        <div class="space-y-3 flex-1">
            <div class="bg-white/50 rounded-xl p-3 border border-white/60">
                <p class="text-xs text-muted mb-1">Paket Diajukan</p>
                <p class="font-bold text-sm text-foreground">{{ $submission->package->name }}</p>
            </div>
            <div class="bg-white/50 rounded-xl p-3 border border-white/60">
                <p class="text-xs text-muted mb-1">Penawaran Terakhir</p>
                <p class="font-bold text-primary">Rp {{ number_format((float) ($negotiation->current_offer_amount ?? $submission->package->amount), 0, ',', '.') }}</p>
            </div>
            <div class="bg-white/50 rounded-xl p-3 border border-white/60">
                <p class="text-xs text-muted mb-1">Status Negosiasi</p>
                <p class="font-bold text-xs uppercase text-warning">{{ str_replace('_', ' ', $negotiation->status) }}</p>
            </div>
        </div>

        <div class="mt-6 space-y-2.5">
            @foreach($submission->documents as $doc)
                <a href="{{ route('files.submission', $doc) }}" class="w-full py-2.5 px-3 bg-canvas shadow-inner rounded-xl text-xs font-bold text-foreground hover:text-primary transition-colors flex items-center justify-between gap-2">
                    <span class="truncate">{{ $doc->original_name }}</span>
                    <iconify-icon icon="solar:download-minimalistic-bold-duotone" class="text-base shrink-0"></iconify-icon>
                </a>
            @endforeach
        </div>
    </aside>

    <!-- CENTER: Main Chat Area -->
    <section class="flex-1 flex flex-col clay-surface rounded-[24px] overflow-hidden min-h-[600px] max-h-[78vh]">
        <div class="bg-white/50 backdrop-blur-md border-b border-white/60 p-4 px-6 flex justify-between items-center">
            @php
                $counterparty = auth()->id() === $submission->sponsor_id ? $submission->event->organizer : $submission->sponsor;
            @endphp
            <div class="flex items-center gap-3">
                <img src="{{ $counterparty->avatar_url }}" alt="{{ $counterparty->name }}" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                <div>
                    <h3 class="font-bold text-sm text-foreground">{{ $counterparty->name }}</h3>
                    <p class="text-[11px] text-muted font-medium">
                        {{ auth()->id() === $submission->sponsor_id ? ($counterparty->organizerProfile->organization_name ?? 'Organizer') : $submission->company_name }}
                    </p>
                </div>
            </div>

            @if($negotiation->status === 'open' && !auth()->user()->isAdmin())
                <form method="POST" action="{{ route('negotiations.deal', $negotiation) }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-success/15 text-success text-xs font-bold hover:bg-success hover:text-white transition-colors flex items-center gap-1.5">
                        <iconify-icon icon="solar:hand-shake-bold"></iconify-icon>
                        Sepakati Penawaran
                    </button>
                </form>
            @endif
        </div>

        <!-- Chat Messages -->
        <div class="flex-1 overflow-y-auto p-6 space-y-5 custom-scrollbar" data-lenis-prevent>
            @forelse($messages as $msg)
                @if($msg->message_type === 'system')
                    <div class="flex justify-center my-4">
                        <div class="bg-canvas border border-primary/20 px-5 py-3 rounded-2xl text-center max-w-md shadow-inner">
                            <iconify-icon icon="solar:shield-check-bold-duotone" class="text-success text-2xl mb-1"></iconify-icon>
                            <p class="text-xs font-bold text-foreground">{{ $msg->body }}</p>
                            <p class="text-[10px] text-muted mt-1">{{ $msg->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                @elseif($msg->sender_id === auth()->id())
                    <div class="flex flex-col items-end gap-1">
                        <div class="max-w-[80%] bg-secondary/10 border border-secondary/20 text-foreground p-4 rounded-2xl rounded-tr-sm shadow-sm">
                            @if($msg->offer_amount)
                                <span class="inline-block px-2.5 py-1 rounded-lg bg-warning/20 text-warning text-[11px] font-bold mb-2">
                                    Penawaran Nilai: Rp {{ number_format((float) $msg->offer_amount, 0, ',', '.') }}
                                </span>
                            @endif
                            <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->body }}</p>
                            @if($msg->attachment_path)
                                <a href="{{ route('files.negotiation', $msg) }}" class="mt-3 bg-white/70 rounded-xl p-2.5 flex items-center gap-2.5 border border-white text-xs font-bold text-primary hover:underline">
                                    <iconify-icon icon="solar:file-text-bold-duotone" class="text-lg"></iconify-icon>
                                    <span class="truncate">{{ $msg->attachment_name }}</span>
                                </a>
                            @endif
                        </div>
                        <span class="text-[10px] text-muted font-medium px-2">{{ $msg->created_at->format('d M, H:i') }}</span>
                    </div>
                @else
                    <div class="flex flex-col items-start gap-1">
                        <div class="flex items-end gap-2 max-w-[80%]">
                            <img src="{{ $msg->sender?->avatar_url }}" alt="Avatar" class="w-8 h-8 rounded-full shadow-sm mb-1">
                            <div class="bg-primary/10 border border-primary/20 text-foreground p-4 rounded-2xl rounded-tl-sm shadow-sm">
                                @if($msg->offer_amount)
                                    <span class="inline-block px-2.5 py-1 rounded-lg bg-warning/20 text-warning text-[11px] font-bold mb-2">
                                        Penawaran Nilai: Rp {{ number_format((float) $msg->offer_amount, 0, ',', '.') }}
                                    </span>
                                @endif
                                <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->body }}</p>
                                @if($msg->attachment_path)
                                    <a href="{{ route('files.negotiation', $msg) }}" class="mt-3 bg-white/70 rounded-xl p-2.5 flex items-center gap-2.5 border border-white text-xs font-bold text-primary hover:underline">
                                        <iconify-icon icon="solar:file-text-bold-duotone" class="text-lg"></iconify-icon>
                                        <span class="truncate">{{ $msg->attachment_name }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <span class="text-[10px] text-muted font-medium px-11">{{ $msg->sender?->name }} • {{ $msg->created_at->format('d M, H:i') }}</span>
                    </div>
                @endif
            @empty
                <div class="text-center py-12 text-muted text-sm">Belum ada pesan negosiasi. Mulai diskusi di bawah ini.</div>
            @endforelse
        </div>

        <!-- Chat Input -->
        @can('sendMessage', $negotiation)
            <form method="POST" action="{{ route('negotiations.messages.store', $negotiation) }}" enctype="multipart/form-data"
                  class="bg-white/50 backdrop-blur-md border-t border-white/60 p-4 space-y-3" x-data="{ showOffer: false }">
                @csrf
                <div x-show="showOffer" x-cloak class="flex flex-col sm:flex-row gap-3">
                    <input type="number" name="offer_amount" placeholder="Nominal penawaran baru (Rp)" class="flex-1 clay-input px-4 py-2 text-xs font-bold">
                    <input type="file" name="attachment" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png" class="flex-1 text-xs text-muted">
                </div>
                <div class="flex items-end gap-3">
                    <button type="button" @click="showOffer = !showOffer" title="Tambah Penawaran / Lampiran"
                            class="w-11 h-11 rounded-xl clay-surface flex items-center justify-center text-muted hover:text-primary transition-colors shrink-0">
                        <iconify-icon icon="solar:paperclip-bold-duotone" class="text-xl"></iconify-icon>
                    </button>
                    <textarea name="body" rows="2" required placeholder="Ketik pesan negosiasi Anda..." class="flex-1 clay-input rounded-xl py-2.5 px-4 text-sm text-foreground resize-none"></textarea>
                    <button type="submit" class="w-11 h-11 rounded-xl clay-btn-primary flex items-center justify-center shrink-0">
                        <iconify-icon icon="solar:plain-bold-duotone" class="text-xl"></iconify-icon>
                    </button>
                </div>
            </form>
        @endcan
    </section>

    <!-- RIGHT SIDEBAR: Action & Timeline -->
    <aside class="w-full lg:w-[290px] xl:w-[320px] flex flex-col gap-6 shrink-0">
        <div class="clay-surface rounded-[24px] p-6 border-l-4 border-warning">
            <div class="flex items-start gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-warning/20 flex items-center justify-center shrink-0 text-warning">
                    <iconify-icon icon="solar:bell-bing-bold-duotone" class="text-xl"></iconify-icon>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-foreground">Langkah Selanjutnya</h3>
                    <p class="text-xs text-muted font-medium mt-1">
                        @if($submission->agreement)
                            Draft MoU sudah tersedia untuk ditinjau dan ditandatangani.
                        @elseif(auth()->id() === $submission->event->organizer_id)
                            Jika kesepakatan sudah sesuai, buat Draft MoU untuk Sponsor.
                        @else
                            Menunggu Organizer menerbitkan Draft MoU kesepakatan.
                        @endif
                    </p>
                </div>
            </div>

            @if($submission->agreement)
                <a href="{{ route('agreements.show', $submission->agreement) }}" class="w-full py-3 bg-gradient-to-r from-warning to-amber-600 rounded-xl text-center text-sm font-bold text-white shadow-md flex items-center justify-center gap-2">
                    Lanjutkan ke MoU
                    <iconify-icon icon="solar:arrow-right-bold"></iconify-icon>
                </a>
            @elseif(auth()->id() === $submission->event->organizer_id)
                <a href="{{ route('agreements.create', $submission) }}" class="w-full py-3 clay-btn-primary text-center text-sm font-bold flex items-center justify-center gap-2">
                    Buat Draft MoU
                    <iconify-icon icon="solar:document-add-bold"></iconify-icon>
                </a>
            @endif
        </div>

        <div class="clay-surface rounded-[24px] p-6">
            <h3 class="font-heading font-bold text-sm mb-4">Timeline Negosiasi</h3>
            <div class="relative pl-4 border-l-2 border-canvas space-y-5">
                <div class="relative">
                    <div class="absolute -left-[21px] top-1 w-3 h-3 bg-primary rounded-full ring-4 ring-canvas"></div>
                    <p class="text-xs font-bold text-foreground">Proposal Diajukan</p>
                    <p class="text-[10px] text-muted mt-0.5">{{ $submission->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="relative">
                    <div class="absolute -left-[21px] top-1 w-3 h-3 bg-warning rounded-full ring-4 ring-canvas"></div>
                    <p class="text-xs font-bold text-foreground">Diskusi Negosiasi</p>
                    <p class="text-[10px] text-muted mt-0.5">{{ $messages->count() }} pesan tercatat</p>
                </div>
                <div class="relative">
                    <div class="absolute -left-[21px] top-1 w-3 h-3 {{ $submission->agreement ? 'bg-success' : 'bg-canvas border-2 border-muted' }} rounded-full ring-4 ring-canvas"></div>
                    <p class="text-xs font-bold {{ $submission->agreement ? 'text-foreground' : 'text-muted' }}">Penandatanganan MoU</p>
                    <p class="text-[10px] text-muted mt-0.5">{{ $submission->agreement ? $submission->agreement->agreement_number : 'Menunggu' }}</p>
                </div>
            </div>
        </div>
    </aside>
</div>
@endsection
