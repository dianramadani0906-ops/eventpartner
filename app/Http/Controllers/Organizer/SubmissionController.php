<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\Negotiation;
use App\Models\NegotiationMessage;
use App\Models\SponsorshipSubmission;
use App\Notifications\EventPartnerNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $eventIds = Event::where('organizer_id', Auth::id())->pluck('id');

        $query = SponsorshipSubmission::with(['event', 'package', 'sponsor', 'negotiation', 'agreement'])
            ->whereIn('event_id', $eventIds);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('company_name', 'like', "%{$search}%")
                    ->orWhere('reference_code', 'like', "%{$search}%");
            });
        }

        $submissions = $query->latest()->paginate(10)->withQueryString();

        return view('organizer.submissions.index', compact('submissions'));
    }

    public function show(SponsorshipSubmission $submission): View
    {
        Gate::authorize('review', $submission);
        $submission->load(['event', 'package', 'sponsor.sponsorProfile', 'documents', 'negotiation', 'agreement']);

        return view('organizer.submissions.show', compact('submission'));
    }

    public function updateStatus(Request $request, SponsorshipSubmission $submission): RedirectResponse
    {
        Gate::authorize('review', $submission);

        if ($submission->status === 'cancelled') {
            return back()->with('error', 'Pengajuan ini telah dibatalkan oleh sponsor.');
        }

        if ($submission->agreement && in_array($submission->agreement->status, ['signed', 'active', 'completed'], true)) {
            return back()->with('error', 'Status pengajuan tidak dapat diubah karena MoU sudah disepakati.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:under_review,negotiating,accepted,rejected'],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $submission) {
            $oldStatus = $submission->status;
            $submission->update([
                'status' => $validated['status'],
                'review_notes' => $validated['review_notes'] ?? $submission->review_notes,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            if ($validated['status'] === 'negotiating' && ! $submission->negotiation) {
                $neg = Negotiation::create([
                    'submission_id' => $submission->id,
                    'status' => 'open',
                    'current_offer_amount' => $submission->proposed_amount ?? $submission->package->amount,
                    'last_message_at' => now(),
                ]);

                NegotiationMessage::create([
                    'negotiation_id' => $neg->id,
                    'sender_id' => null,
                    'message_type' => 'system',
                    'body' => 'Ruang negosiasi dibuka oleh Organizer untuk membahas detail kerja sama.',
                ]);
            }

            if ($validated['status'] === 'accepted' && $oldStatus !== 'accepted') {
                $submission->package()->increment('slots_filled');
            } elseif ($oldStatus === 'accepted' && $validated['status'] !== 'accepted' && $submission->package->slots_filled > 0) {
                $submission->package()->decrement('slots_filled');
            }
        });

        $submission->sponsor->notify(new EventPartnerNotification(
            title: 'Status Pengajuan Diperbarui',
            message: "Pengajuan {$submission->reference_code} untuk {$submission->event->title} kini berstatus: {$submission->status_label}.",
            url: $validated['status'] === 'negotiating'
                ? route('negotiations.show', $submission)
                : route('sponsor.submissions.show', $submission),
            icon: 'solar:document-text-bold-duotone',
            color: $validated['status'] === 'rejected' ? 'secondary' : 'primary'
        ));

        ActivityLog::record('submission.reviewed', "Pengajuan {$submission->reference_code} diubah ke {$validated['status']}.", $submission);

        if ($validated['status'] === 'negotiating') {
            return redirect()->route('negotiations.show', $submission)->with('success', 'Pengajuan masuk tahap negosiasi.');
        }

        return back()->with('success', 'Status pengajuan berhasil diperbarui.');
    }
}
