<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agreement;
use App\Models\RealizationDocument;
use App\Models\SponsorshipRealization;
use App\Notifications\EventPartnerNotification;
use App\Services\UploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RealizationController extends Controller
{
    public function index(): View
    {
        $agreements = Agreement::with(['event', 'sponsor', 'package', 'realizations.documents'])
            ->where('organizer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('organizer.realizations.index', compact('agreements'));
    }

    public function update(Request $request, SponsorshipRealization $realization): RedirectResponse
    {
        $agreement = $realization->agreement;
        Gate::authorize('updateRealization', $agreement);

        if (isset($_FILES['proof']['error']) && $_FILES['proof']['error'] !== UPLOAD_ERR_NO_FILE && $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
            throw ValidationException::withMessages([
                'proof' => UploadService::phpUploadErrorMessage((int) $_FILES['proof']['error'], 'Bukti Realisasi'),
            ]);
        }

        $validated = $request->validate([
            'progress_percentage' => ['required', 'integer', 'min:0', 'max:100'],
            'status' => ['required', 'in:pending,in_progress,submitted_for_verification,completed'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $proof = $request->file('proof');
        if ($proof) {
            UploadService::validateUploadedFile($proof, 'proof', 'Bukti Realisasi');
        }

        $storedPaths = [];

        try {
            DB::transaction(function () use ($validated, $realization, $agreement, $proof, &$storedPaths) {
                $realization->update([
                    'progress_percentage' => $validated['progress_percentage'],
                    'status' => $validated['status'],
                    'description' => $validated['description'] ?? $realization->description,
                    'completed_at' => $validated['status'] === 'completed' ? now() : null,
                    'updated_by' => Auth::id(),
                ]);

                if ($proof) {
                    $meta = UploadService::storePrivate($proof, 'realizations/'.$realization->id);
                    $storedPaths[] = $meta['file_path'];

                    RealizationDocument::create([
                        'realization_id' => $realization->id,
                        'uploaded_by' => Auth::id(),
                        'title' => 'Bukti Realisasi - '.$realization->title,
                        ...$meta,
                    ]);
                }

                $allCompleted = $agreement->realizations()->where('status', '!=', 'completed')->doesntExist();
                if ($allCompleted && $agreement->realizations()->exists() && $agreement->status === 'active') {
                    $agreement->update(['status' => 'completed']);
                }
            });
        } catch (\Throwable $e) {
            UploadService::cleanupPrivatePaths($storedPaths);
            report($e);

            return back()->with('error', 'Gagal memperbarui progres atau menyimpan bukti realisasi.');
        }

        $agreement->sponsor->notify(new EventPartnerNotification(
            title: 'Progres Realisasi Diperbarui',
            message: "Progres \"{$realization->title}\" untuk {$agreement->event->title} kini {$validated['progress_percentage']}%.",
            url: route('sponsor.realizations.index'),
            icon: 'solar:flag-bold-duotone',
            color: 'success'
        ));

        ActivityLog::record('realization.updated', "Realisasi {$realization->title} diperbarui ke {$validated['progress_percentage']}%.", $realization);

        return back()->with('success', 'Progres realisasi berhasil diperbarui.');
    }
}
