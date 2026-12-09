@extends('layouts.dashboard')

@section('title', 'Buat Draft MoU - ' . $submission->reference_code)
@section('header', 'Buat Draft Kesepakatan (MoU)')
@section('subheader', $submission->event->title . ' • ' . $submission->company_name)

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('agreements.store', $submission) }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nilai Kesepakatan (Rp)</label>
                <input type="number" name="agreed_amount" required value="{{ old('agreed_amount', $submission->negotiation->current_offer_amount ?? $submission->proposed_amount ?? $submission->package->amount) }}" class="w-full clay-input px-4 py-3 text-sm font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Tanggal MoU</label>
                <input type="date" name="agreement_date" required value="{{ old('agreement_date', date('Y-m-d')) }}" class="w-full clay-input px-4 py-3 text-sm font-bold">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Penandatangan Organizer</label>
                <input type="text" name="organizer_signatory_name" required value="{{ old('organizer_signatory_name', auth()->user()->name) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Jabatan</label>
                <input type="text" name="organizer_signatory_title" required value="{{ old('organizer_signatory_title', auth()->user()->organizerProfile->pic_title ?? 'Event Director') }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Deliverables / Kewajiban (Satu poin per baris)</label>
            <textarea name="deliverables" rows="5" required class="w-full clay-input p-4 text-sm">{{ old('deliverables', implode("\n", $submission->package->benefits ?? [])) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Ketentuan Pembayaran</label>
            <textarea name="payment_terms" rows="3" required class="w-full clay-input p-4 text-sm">{{ old('payment_terms', "Tahap 1 (DP 50%): Selambatnya 3 hari kerja setelah MoU ditandatangani.\nTahap 2 (Pelunasan 50%): Selambatnya 14 hari sebelum pelaksanaan event.") }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Ketentuan Pembatalan</label>
            <textarea name="cancellation_terms" rows="2" class="w-full clay-input p-4 text-sm">{{ old('cancellation_terms', 'Apabila terjadi pembatalan oleh sepihak, pihak yang membatalkan dikenakan penalti sesuai kesepakatan bersama.') }}</textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('negotiations.show', $submission) }}" class="clay-btn-outline px-6 py-3 text-sm">Batal</a>
            <button type="submit" class="clay-btn-primary px-8 py-3 text-sm">Terbitkan & Kirim MoU</button>
        </div>
    </form>
</div>
@endsection
