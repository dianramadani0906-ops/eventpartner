<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Agreement;
use App\Models\AgreementDocument;
use App\Models\SponsorshipRealization;
use App\Models\SponsorshipSubmission;
use App\Notifications\EventPartnerNotification;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AgreementController extends Controller
{
    public function create(SponsorshipSubmission $submission): View|RedirectResponse
    {
        Gate::authorize('review', $submission);

        if (in_array($submission->status, ['rejected', 'cancelled'], true)) {
            return back()->with('error', 'Tidak dapat membuat MoU untuk pengajuan yang sudah ditolak atau dibatalkan.');
        }

        if ($submission->agreement) {
            return redirect()->route('agreements.show', $submission->agreement);
        }

        $submission->load(['event', 'package', 'sponsor.sponsorProfile', 'negotiation']);

        return view('agreements.create', compact('submission'));
    }

    public function store(Request $request, SponsorshipSubmission $submission): RedirectResponse
    {
        Gate::authorize('review', $submission);

        if (in_array($submission->status, ['rejected', 'cancelled'], true)) {
            return back()->with('error', 'Tidak dapat membuat MoU untuk pengajuan yang sudah ditolak atau dibatalkan.');
        }

        if ($submission->agreement) {
            return redirect()->route('agreements.show', $submission->agreement);
        }

        $validated = $request->validate([
            'agreed_amount' => ['required', 'numeric', 'min:0'],
            'agreement_date' => ['required', 'date'],
            'deliverables' => ['required', 'string'],
            'payment_terms' => ['required', 'string'],
            'cancellation_terms' => ['nullable', 'string'],
            'additional_notes' => ['nullable', 'string'],
            'organizer_signatory_name' => ['required', 'string', 'max:255'],
            'organizer_signatory_title' => ['required', 'string', 'max:255'],
        ]);

        $deliverables = array_values(array_filter(array_map('trim', explode("\n", $validated['deliverables']))));

        $agreement = DB::transaction(function () use ($validated, $deliverables, $submission) {
            $number = 'MOU-'.date('Ymd').'-'.str_pad((string) $submission->id, 4, '0', STR_PAD_LEFT);

            $agreement = Agreement::create([
                'agreement_number' => $number,
                'submission_id' => $submission->id,
                'event_id' => $submission->event_id,
                'package_id' => $submission->package_id,
                'organizer_id' => $submission->event->organizer_id,
                'sponsor_id' => $submission->sponsor_id,
                'agreed_amount' => $validated['agreed_amount'],
                'agreement_date' => $validated['agreement_date'],
                'deliverables' => $deliverables,
                'payment_terms' => $validated['payment_terms'],
                'cancellation_terms' => $validated['cancellation_terms'] ?? null,
                'additional_notes' => $validated['additional_notes'] ?? null,
                'status' => 'sent_to_sponsor',
                'organizer_signatory_name' => $validated['organizer_signatory_name'],
                'organizer_signatory_title' => $validated['organizer_signatory_title'],
                'organizer_signed_at' => now(),
            ]);

            if ($submission->status !== 'accepted') {
                $submission->update(['status' => 'accepted']);
                $submission->package()->increment('slots_filled');
            }

            if ($submission->negotiation) {
                $submission->negotiation->update(['status' => 'deal_reached']);
            }

            foreach ($deliverables as $item) {
                SponsorshipRealization::create([
                    'agreement_id' => $agreement->id,
                    'title' => Str::limit($item, 120),
                    'description' => $item,
                    'progress_percentage' => 0,
                    'status' => 'pending',
                    'updated_by' => Auth::id(),
                ]);
            }

            return $agreement;
        });

        $submission->sponsor->notify(new EventPartnerNotification(
            title: 'Draft MoU Siap Ditandatangani',
            message: "Organizer telah menerbitkan MoU {$agreement->agreement_number} untuk event {$submission->event->title}.",
            url: route('agreements.show', $agreement),
            icon: 'solar:diploma-verified-bold-duotone',
            color: 'warning'
        ));

        ActivityLog::record('agreement.created', "MoU {$agreement->agreement_number} dibuat.", $agreement);

        return redirect()->route('agreements.show', $agreement)->with('success', 'Draft MoU berhasil dibuat dan dikirim ke Sponsor.');
    }

    public function show(Agreement $agreement): View
    {
        Gate::authorize('view', $agreement);

        $agreement->load([
            'event',
            'package',
            'organizer.organizerProfile',
            'sponsor.sponsorProfile',
            'submission',
            'documents',
            'realizations',
        ]);

        return view('agreements.show', compact('agreement'));
    }

    public function sign(Request $request, Agreement $agreement): RedirectResponse
    {
        Gate::authorize('sign', $agreement);

        if (in_array($agreement->status, ['cancelled', 'completed'], true)) {
            return back()->with('error', 'MoU ini tidak dapat ditandatangani lagi.');
        }

        $validated = $request->validate([
            'agree_terms' => ['accepted'],
            'signatory_name' => ['required', 'string', 'max:255'],
            'signatory_title' => ['required', 'string', 'max:255'],
            'signature_data' => ['nullable', 'string'],
        ], [
            'agree_terms.accepted' => 'Anda wajib menyetujui syarat dan ketentuan MoU.',
        ]);

        $user = Auth::user();

        DB::transaction(function () use ($validated, $agreement, $user) {
            if ($user->id === $agreement->sponsor_id) {
                $agreement->update([
                    'sponsor_signatory_name' => $validated['signatory_name'],
                    'sponsor_signatory_title' => $validated['signatory_title'],
                    'sponsor_signature_data' => $validated['signature_data'] ?? null,
                    'sponsor_signed_at' => now(),
                    'status' => $agreement->organizer_signed_at ? 'active' : 'signed',
                ]);
            } elseif ($user->id === $agreement->organizer_id) {
                $agreement->update([
                    'organizer_signatory_name' => $validated['signatory_name'],
                    'organizer_signatory_title' => $validated['signatory_title'],
                    'organizer_signature_data' => $validated['signature_data'] ?? null,
                    'organizer_signed_at' => now(),
                    'status' => $agreement->sponsor_signed_at ? 'active' : 'sent_to_sponsor',
                ]);
            }
        });

        $recipient = $user->id === $agreement->sponsor_id ? $agreement->organizer : $agreement->sponsor;
        $recipient->notify(new EventPartnerNotification(
            title: 'MoU Telah Ditandatangani',
            message: "{$user->name} telah menandatangani MoU {$agreement->agreement_number}.",
            url: route('agreements.show', $agreement),
            icon: 'solar:check-circle-bold-duotone',
            color: 'success'
        ));

        ActivityLog::record('agreement.signed', "MoU {$agreement->agreement_number} ditandatangani oleh {$user->name}.", $agreement);

        return back()->with('success', 'Tanda tangan elektronik berhasil disimpan.');
    }

    public function requestRevision(Request $request, Agreement $agreement): RedirectResponse
    {
        Gate::authorize('sign', $agreement);

        if (Auth::id() !== $agreement->sponsor_id || in_array($agreement->status, ['active', 'completed', 'cancelled'], true)) {
            return back()->with('error', 'Permintaan revisi tidak dapat dilakukan pada status MoU saat ini.');
        }

        $validated = $request->validate([
            'revision_notes' => ['required', 'string', 'max:2000'],
        ]);

        $agreement->update([
            'status' => 'revision_requested',
            'revision_notes' => $validated['revision_notes'],
        ]);

        $agreement->organizer->notify(new EventPartnerNotification(
            title: 'Permintaan Revisi MoU',
            message: "Sponsor meminta revisi pada MoU {$agreement->agreement_number}.",
            url: route('agreements.show', $agreement),
            icon: 'solar:danger-circle-bold-duotone',
            color: 'warning'
        ));

        ActivityLog::record('agreement.revision', "Permintaan revisi pada MoU {$agreement->agreement_number}.", $agreement);

        return back()->with('success', 'Permintaan revisi MoU telah dikirim ke Organizer.');
    }

    public function uploadDocument(Request $request, Agreement $agreement): RedirectResponse
    {
        Gate::authorize('view', $agreement);

        if (isset($_FILES['document']['error']) && $_FILES['document']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'document' => UploadService::phpUploadErrorMessage((int) $_FILES['document']['error'], 'Dokumen MoU'),
            ]);
        }

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        if (! $request->hasFile('document')) {
            throw ValidationException::withMessages(['document' => 'File dokumen MoU wajib dipilih.']);
        }

        $file = $request->file('document');
        UploadService::validateUploadedFile($file, 'document', 'Dokumen MoU');

        $meta = UploadService::storePrivate($file, 'agreements/'.$agreement->id);

        try {
            AgreementDocument::create([
                'agreement_id' => $agreement->id,
                'uploaded_by' => Auth::id(),
                'title' => $request->string('title')->toString(),
                ...$meta,
            ]);
        } catch (\Throwable $e) {
            UploadService::cleanupPrivatePaths([$meta['file_path']]);
            report($e);

            return back()->with('error', 'Gagal menyimpan dokumen pendukung MoU.');
        }

        return back()->with('success', 'Dokumen pendukung MoU berhasil diunggah.');
    }
}
