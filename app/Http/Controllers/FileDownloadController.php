<?php

namespace App\Http\Controllers;

use App\Models\AgreementDocument;
use App\Models\NegotiationMessage;
use App\Models\RealizationDocument;
use App\Models\SubmissionDocument;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileDownloadController extends Controller
{
    public function submissionDocument(SubmissionDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->submission);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function negotiationAttachment(NegotiationMessage $message): StreamedResponse
    {
        Gate::authorize('view', $message->negotiation);

        abort_unless($message->attachment_path && Storage::disk('local')->exists($message->attachment_path), 404);

        return Storage::disk('local')->download($message->attachment_path, $message->attachment_name ?? 'attachment');
    }

    public function agreementDocument(AgreementDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->agreement);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function realizationDocument(RealizationDocument $document): StreamedResponse
    {
        Gate::authorize('view', $document->realization->agreement);

        abort_unless(Storage::disk('local')->exists($document->file_path), 404);

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }
}
