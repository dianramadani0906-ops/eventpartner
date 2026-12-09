<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Negotiation;
use App\Models\NegotiationMessage;
use App\Models\SponsorshipSubmission;
use App\Notifications\EventPartnerNotification;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class NegotiationController extends Controller
{
    public function show(SponsorshipSubmission $submission): View
    {
        Gate::authorize('view', $submission);

        $negotiation = $submission->negotiation ?? Negotiation::create([
            'submission_id' => $submission->id,
            'status' => 'open',
            'current_offer_amount' => $submission->proposed_amount ?? $submission->package->amount,
        ]);

        // Mark incoming messages as read
        $negotiation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $submission->load([
            'event.organizer.organizerProfile',
            'package',
            'sponsor.sponsorProfile',
            'documents',
            'agreement',
        ]);

        $messages = $negotiation->messages()->with('sender')->get();

        return view('negotiations.show', compact('submission', 'negotiation', 'messages'));
    }

    public function sendMessage(Request $request, Negotiation $negotiation): RedirectResponse
    {
        Gate::authorize('sendMessage', $negotiation);

        if (isset($_FILES['attachment']['error']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['attachment']['error'] !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'attachment' => UploadService::phpUploadErrorMessage((int) $_FILES['attachment']['error'], 'Lampiran'),
            ]);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
            'offer_amount' => ['nullable', 'numeric', 'min:0'],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
        ]);

        $attachment = $request->file('attachment');
        if ($attachment) {
            UploadService::validateUploadedFile($attachment, 'attachment', 'Lampiran');
        }

        $user = Auth::user();
        $submission = $negotiation->submission;
        $storedPaths = [];

        try {
            DB::transaction(function () use ($attachment, $validated, $negotiation, $user, $submission, &$storedPaths) {
                $attachmentPath = null;
                $attachmentName = null;
                $attachmentSize = null;

                if ($attachment) {
                    $meta = UploadService::storePrivate($attachment, 'negotiations/'.$negotiation->id);
                    $storedPaths[] = $meta['file_path'];
                    $attachmentPath = $meta['file_path'];
                    $attachmentName = $meta['original_name'];
                    $attachmentSize = $meta['file_size'];
                }

                $isOffer = ! empty($validated['offer_amount']);

                NegotiationMessage::create([
                    'negotiation_id' => $negotiation->id,
                    'sender_id' => $user->id,
                    'message_type' => $isOffer ? 'offer' : 'text',
                    'body' => $validated['body'],
                    'offer_amount' => $validated['offer_amount'] ?? null,
                    'attachment_path' => $attachmentPath,
                    'attachment_name' => $attachmentName,
                    'attachment_size' => $attachmentSize,
                ]);

                $negotiation->update([
                    'current_offer_amount' => $validated['offer_amount'] ?? $negotiation->current_offer_amount,
                    'last_message_at' => now(),
                ]);

                if ($submission->status === 'submitted' || $submission->status === 'under_review') {
                    $submission->update(['status' => 'negotiating']);
                }
            });
        } catch (\Throwable $e) {
            UploadService::cleanupPrivatePaths($storedPaths);
            report($e);

            return back()->with('error', 'Gagal mengirim pesan atau lampiran.');
        }

        $recipient = $user->id === $submission->sponsor_id
            ? $submission->event->organizer
            : $submission->sponsor;

        $recipient->notify(new EventPartnerNotification(
            title: 'Pesan Negosiasi Baru',
            message: "{$user->name} mengirim pesan pada negosiasi {$submission->event->title}.",
            url: route('negotiations.show', $submission),
            icon: 'solar:chat-round-dots-bold-duotone',
            color: 'primary'
        ));

        ActivityLog::record('negotiation.message', "Pesan negosiasi dikirim pada {$submission->reference_code}.", $negotiation);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    public function markDeal(Negotiation $negotiation): RedirectResponse
    {
        Gate::authorize('sendMessage', $negotiation);

        if ($negotiation->status !== 'open') {
            return back()->with('error', 'Negosiasi ini sudah tidak dalam status terbuka.');
        }

        $submission = $negotiation->submission;

        DB::transaction(function () use ($negotiation) {
            $negotiation->update(['status' => 'deal_reached']);

            NegotiationMessage::create([
                'negotiation_id' => $negotiation->id,
                'sender_id' => null,
                'message_type' => 'system',
                'body' => 'Kesepakatan awal telah dicapai oleh '.Auth::user()->name.'. Siap untuk pembuatan draft MoU.',
            ]);
        });

        $recipient = Auth::id() === $submission->sponsor_id
            ? $submission->event->organizer
            : $submission->sponsor;

        $recipient->notify(new EventPartnerNotification(
            title: 'Kesepakatan Negosiasi Tercapai',
            message: "Negosiasi untuk {$submission->event->title} telah mencapai kesepakatan awal.",
            url: route('negotiations.show', $submission),
            icon: 'solar:hand-shake-bold-duotone',
            color: 'success'
        ));

        return back()->with('success', 'Status negosiasi diperbarui menjadi Kesepakatan Tercapai.');
    }
}
