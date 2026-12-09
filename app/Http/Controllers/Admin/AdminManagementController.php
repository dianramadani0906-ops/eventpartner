<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Event;
use App\Models\Negotiation;
use App\Models\SponsorshipSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminManagementController extends Controller
{
    public function events(Request $request): View
    {
        $query = Event::with(['category', 'organizer'])->withCount(['packages', 'submissions']);

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->string('search')->toString().'%');
        }

        $events = $query->latest()->paginate(12)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function toggleEventFeatured(Event $event): RedirectResponse
    {
        $event->update(['is_featured' => ! $event->is_featured]);

        return back()->with('success', 'Status unggulan event berhasil diperbarui.');
    }

    public function updateEventStatus(Request $request, Event $event): RedirectResponse
    {
        $request->validate(['status' => ['required', 'in:draft,pending_review,published,closed,completed']]);
        $event->update(['status' => $request->string('status')->toString()]);

        return back()->with('success', 'Status event berhasil diperbarui.');
    }

    public function submissions(Request $request): View
    {
        $query = SponsorshipSubmission::with(['event', 'package', 'sponsor', 'negotiation', 'agreement']);
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $submissions = $query->latest()->paginate(12)->withQueryString();

        return view('admin.submissions.index', compact('submissions'));
    }

    public function negotiations(): View
    {
        $negotiations = Negotiation::with(['submission.event', 'submission.sponsor', 'submission.package'])
            ->latest('last_message_at')
            ->paginate(12);

        return view('admin.negotiations.index', compact('negotiations'));
    }

    public function agreements(): View
    {
        $agreements = Agreement::with(['event', 'organizer', 'sponsor', 'realizations'])
            ->latest()
            ->paginate(12);

        return view('admin.agreements.index', compact('agreements'));
    }
}
