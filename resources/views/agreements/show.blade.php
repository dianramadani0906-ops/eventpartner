@extends('layouts.dashboard')

@section('title', 'Kesepakatan MoU - ' . $agreement->agreement_number)
@section('header', 'MoU: ' . $agreement->event->title)
@section('subheader', 'Nomor: ' . $agreement->agreement_number . ' • Dibuat: ' . $agreement->agreement_date->format('d M Y'))

@section('content')
<div class="space-y-8">
    <!-- Status & Timeline Progress -->
    <div class="clay-surface rounded-[24px] p-6 overflow-x-auto">
        @php
            $stepLevel = match($agreement->status) {
                'draft' => 1,
                'sent_to_sponsor', 'revision_requested' => 3,
                'signed', 'active', 'completed' => 4,
                default => 2,
            };
        @endphp
        <div class="flex items-center justify-between min-w-[540px] relative px-4">
            <div class="absolute left-10 right-10 top-5 h-1 bg-muted/20 z-0"></div>
            <div class="absolute left-10 top-5 h-1 bg-primary z-0" style="width: {{ (($stepLevel - 1) / 3) * 85 }}%"></div>

            @foreach([
                1 => 'Draft Dibuat',
                2 => 'Dikirim',
                3 => 'Review Sponsor',
                4 => 'Disepakati',
            ] as $idx => $label)
                <div class="relative z-10 flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-md {{ $stepLevel >= $idx ? 'bg-primary text-white' : 'bg-canvas border-4 border-muted/30 text-muted' }}">
                        <iconify-icon icon="{{ $stepLevel >= $idx ? 'heroicons:check-16-solid' : 'heroicons:clock-20-solid' }}"></iconify-icon>
                    </div>
                    <span class="text-xs font-bold {{ $stepLevel >= $idx ? 'text-primary' : 'text-muted' }}">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @if($agreement->status === 'revision_requested' && $agreement->revision_notes)
        <div class="bg-secondary/10 border border-secondary/30 rounded-[20px] p-4 flex items-start gap-4">
            <iconify-icon icon="solar:danger-circle-bold-duotone" class="text-2xl text-secondary shrink-0 mt-0.5"></iconify-icon>
            <div>
                <h4 class="font-bold text-secondary mb-1">Permintaan Revisi dari Sponsor</h4>
                <p class="text-sm text-foreground">{{ $agreement->revision_notes }}</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left Column: Document Preview & Signature -->
        <div class="lg:col-span-8 space-y-8">
            <div class="clay-surface rounded-[32px] p-6 lg:p-10">
                <div class="flex flex-wrap justify-between items-center gap-4 mb-6 border-b border-muted/20 pb-4">
                    <h3 class="font-heading font-bold text-xl flex items-center gap-2">
                        <iconify-icon icon="solar:document-text-bold-duotone" class="text-primary"></iconify-icon>
                        Dokumen Kesepakatan (MoU)
                    </h3>
                    <button type="button" onclick="window.print()" class="text-sm font-bold text-primary hover:text-secondary transition-colors flex items-center gap-1.5">
                        <iconify-icon icon="solar:printer-minimalistic-bold-duotone" class="text-lg"></iconify-icon>
                        Cetak / Simpan PDF
                    </button>
                </div>

                <!-- Formal MoU Preview -->
                <div class="bg-white rounded-xl shadow-inner border border-gray-100 p-6 sm:p-10 max-h-[560px] overflow-y-auto custom-scrollbar font-serif text-sm leading-relaxed text-gray-800" data-lenis-prevent>
                    <div class="text-center mb-8">
                        <h2 class="text-xl font-bold uppercase mb-1 tracking-wider">MEMORANDUM OF UNDERSTANDING (MoU)</h2>
                        <p class="font-bold">KERJA SAMA SPONSORSHIP</p>
                        <p class="text-gray-500 mt-1">Nomor: {{ $agreement->agreement_number }}</p>
                    </div>

                    <p class="mb-4">Pada tanggal {{ $agreement->agreement_date->translatedFormat('d F Y') }}, telah dibuat dan disepakati Kesepakatan Kerja Sama oleh dan antara:</p>

                    <div class="mb-6 pl-4 border-l-2 border-gray-200 space-y-2">
                        <p><strong>1. {{ $agreement->organizer->organizerProfile->organization_name ?? $agreement->organizer->name }}</strong>, diwakili oleh {{ $agreement->organizer_signatory_name ?? $agreement->organizer->name }} selaku {{ $agreement->organizer_signatory_title ?? 'Event Organizer' }} (selanjutnya disebut "PIHAK PERTAMA").</p>
                        <p><strong>2. {{ $agreement->submission->company_name }}</strong>, diwakili oleh {{ $agreement->sponsor_signatory_name ?? $agreement->submission->pic_name }} selaku {{ $agreement->sponsor_signatory_title ?? ($agreement->submission->pic_title ?? 'Perwakilan Sponsor') }} (selanjutnya disebut "PIHAK KEDUA").</p>
                    </div>

                    <p class="font-bold mb-2 uppercase">PASAL 1 - MAKSUD DAN TUJUAN</p>
                    <p class="mb-4">PIHAK PERTAMA menyelenggarakan event "{{ $agreement->event->title }}" dan PIHAK KEDUA berpartisipasi sebagai {{ $agreement->package->name }} Sponsor dengan nilai kesepakatan sebesar <strong>Rp {{ number_format((float) $agreement->agreed_amount, 0, ',', '.') }}</strong>.</p>

                    <p class="font-bold mb-2 uppercase">PASAL 2 - RUANG LINGKUP (DELIVERABLES)</p>
                    <ul class="list-disc pl-8 mb-4 space-y-1">
                        @foreach($agreement->deliverables ?? [] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>

                    <p class="font-bold mb-2 uppercase">PASAL 3 - KETENTUAN PEMBAYARAN</p>
                    <p class="mb-4 whitespace-pre-line">{{ $agreement->payment_terms }}</p>

                    @if($agreement->cancellation_terms)
                        <p class="font-bold mb-2 uppercase">PASAL 4 - PEMBATALAN</p>
                        <p class="mb-6">{{ $agreement->cancellation_terms }}</p>
                    @endif

                    <div class="grid grid-cols-2 gap-6 pt-6 border-t border-gray-200 text-center">
                        <div>
                            <p class="font-bold text-xs uppercase mb-2">PIHAK PERTAMA</p>
                            @if($agreement->organizer_signed_at)
                                <p class="text-xs text-emerald-700 font-bold">Ditandatangani secara elektronik</p>
                                <p class="text-[11px] text-gray-500">{{ $agreement->organizer_signed_at->format('d M Y H:i') }}</p>
                            @endif
                            <p class="font-bold mt-4">{{ $agreement->organizer_signatory_name }}</p>
                            <p class="text-xs text-gray-600">{{ $agreement->organizer_signatory_title }}</p>
                        </div>
                        <div>
                            <p class="font-bold text-xs uppercase mb-2">PIHAK KEDUA</p>
                            @if($agreement->sponsor_signed_at)
                                <p class="text-xs text-emerald-700 font-bold">Ditandatangani secara elektronik</p>
                                <p class="text-[11px] text-gray-500">{{ $agreement->sponsor_signed_at->format('d M Y H:i') }}</p>
                            @else
                                <p class="text-xs text-amber-600 italic mt-4">Menunggu tanda tangan</p>
                            @endif
                            @if($agreement->sponsor_signatory_name)
                                <p class="font-bold mt-2">{{ $agreement->sponsor_signatory_name }}</p>
                                <p class="text-xs text-gray-600">{{ $agreement->sponsor_signatory_title }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Digital Signature Section -->
            @php
                $canUserSign = (auth()->id() === $agreement->sponsor_id && !$agreement->sponsor_signed_at)
                    || (auth()->id() === $agreement->organizer_id && !$agreement->organizer_signed_at);
            @endphp

            @if($canUserSign)
                <div class="clay-surface rounded-[32px] p-6 lg:p-10" x-data="{ showRevision: false }">
                    <h3 class="font-heading font-bold text-xl mb-6 border-b border-muted/20 pb-4">Tanda Tangan Elektronik</h3>

                    <form method="POST" action="{{ route('agreements.sign', $agreement) }}" id="mou-sign-form">
                        @csrf
                        <div class="mb-6 bg-warning/10 border border-warning/30 rounded-xl p-4">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="agree_terms" value="1" required class="mt-1 w-5 h-5 accent-primary rounded">
                                <span class="text-sm font-medium">Saya menyatakan telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan dalam dokumen MoU ini. Tanda tangan elektronik ini sah dan mengikat.</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <label class="block text-xs font-bold text-muted mb-2 uppercase">Nama Penandatangan</label>
                                <input type="text" name="signatory_name" value="{{ auth()->user()->name }}" required class="w-full clay-input px-4 py-3 text-sm font-bold">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-muted mb-2 uppercase">Jabatan</label>
                                <input type="text" name="signatory_title" value="{{ auth()->user()->sponsorProfile->pic_title ?? auth()->user()->organizerProfile->pic_title ?? 'Direktur' }}" required class="w-full clay-input px-4 py-3 text-sm font-bold">
                            </div>
                        </div>

                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-xs font-bold text-muted uppercase">Area Tanda Tangan</label>
                                <button type="button" id="clear-sig" class="text-xs text-secondary font-bold hover:underline">Bersihkan</button>
                            </div>
                            <canvas id="signature-canvas" class="w-full h-44 bg-white rounded-2xl shadow-inner border border-muted/15 cursor-crosshair"></canvas>
                            <input type="hidden" name="signature_data" id="signature-data">
                        </div>

                        <div class="flex flex-col sm:flex-row gap-4">
                            <button type="submit" class="clay-btn-primary px-8 py-3.5 text-sm font-bold flex-1 flex justify-center items-center gap-2">
                                <iconify-icon icon="solar:pen-new-square-bold-duotone" class="text-lg"></iconify-icon>
                                Setujui & Tanda Tangani
                            </button>
                            @if(auth()->id() === $agreement->sponsor_id)
                                <button type="button" @click="showRevision = !showRevision" class="clay-btn-outline px-8 py-3.5 text-sm font-bold flex justify-center items-center gap-2">
                                    <iconify-icon icon="solar:close-circle-bold" class="text-lg"></iconify-icon>
                                    Minta Revisi
                                </button>
                            @endif
                        </div>
                    </form>

                    @if(auth()->id() === $agreement->sponsor_id)
                        <form x-show="showRevision" x-cloak method="POST" action="{{ route('agreements.revision', $agreement) }}" class="mt-6 pt-6 border-t border-muted/15 space-y-3">
                            @csrf
                            <label class="block text-xs font-bold text-muted uppercase">Catatan Revisi</label>
                            <textarea name="revision_notes" rows="3" required placeholder="Jelaskan pasal atau poin yang perlu direvisi..." class="w-full clay-input p-4 text-sm"></textarea>
                            <button type="submit" class="clay-btn-primary px-6 py-2.5 text-xs font-bold">Kirim Permintaan Revisi</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Column: Parties & Documents -->
        <div class="lg:col-span-4 space-y-6">
            <div class="clay-surface rounded-[24px] p-6 text-center">
                <div class="w-14 h-14 rounded-full bg-primary/10 text-primary flex items-center justify-center mx-auto mb-3">
                    <iconify-icon icon="solar:diploma-verified-bold-duotone" class="text-3xl"></iconify-icon>
                </div>
                <h4 class="font-heading font-bold text-lg mb-1">{{ $agreement->status_label }}</h4>
                <p class="text-xs text-muted">Nilai Kerja Sama: <strong class="text-primary">Rp {{ number_format((float) $agreement->agreed_amount, 0, ',', '.') }}</strong></p>
            </div>

            <div class="clay-surface rounded-[24px] p-6">
                <h4 class="font-bold text-xs uppercase tracking-wider text-muted mb-3">Dokumen Terlampir</h4>
                <div class="space-y-2 mb-4">
                    @forelse($agreement->documents as $doc)
                        <a href="{{ route('files.agreement', $doc) }}" class="flex items-center justify-between p-2.5 bg-canvas rounded-xl text-xs font-bold text-foreground hover:text-primary">
                            <span class="truncate">{{ $doc->title }}</span>
                            <iconify-icon icon="solar:download-minimalistic-bold"></iconify-icon>
                        </a>
                    @empty
                        <p class="text-xs text-muted">Belum ada dokumen tambahan.</p>
                    @endforelse
                </div>

                @if(!auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('agreements.documents.store', $agreement) }}" enctype="multipart/form-data" class="space-y-2.5 pt-3 border-t border-muted/15">
                        @csrf
                        <input type="text" name="title" required placeholder="Judul dokumen (misal: MoU Basah)" class="w-full clay-input px-3 py-2 text-xs">
                        <input type="file" name="document" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" class="w-full text-[11px] text-muted">
                        <button type="submit" class="w-full py-2 clay-btn-outline text-xs font-bold">Unggah Dokumen</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('signature-canvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    const input = document.getElementById('signature-data');
    let drawing = false;

    const resize = () => {
        const rect = canvas.getBoundingClientRect();
        canvas.width = rect.width;
        canvas.height = rect.height;
        ctx.strokeStyle = '#332F3A';
        ctx.lineWidth = 2.5;
        ctx.lineCap = 'round';
    };
    resize();

    const getPos = (e) => {
        const rect = canvas.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;
        return { x: clientX - rect.left, y: clientY - rect.top };
    };

    const start = (e) => {
        drawing = true;
        const pos = getPos(e);
        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    };
    const move = (e) => {
        if (!drawing) return;
        e.preventDefault();
        const pos = getPos(e);
        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
        input.value = canvas.toDataURL('image/png');
    };
    const end = () => { drawing = false; };

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    window.addEventListener('touchend', end);

    document.getElementById('clear-sig')?.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        input.value = '';
    });
});
</script>
@endpush
