<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Event;
use App\Models\Negotiation;
use App\Models\OrganizerProfile;
use App\Models\SponsorshipPackage;
use App\Models\SponsorshipRealization;
use App\Models\SponsorshipSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OrganizerDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $eventIds = Event::where('organizer_id', $user->id)->pluck('id');

        $stats = [
            'total_events' => $eventIds->count(),
            'total_packages' => SponsorshipPackage::whereIn('event_id', $eventIds)->count(),
            'incoming_submissions' => SponsorshipSubmission::whereIn('event_id', $eventIds)->count(),
            'active_negotiations' => Negotiation::whereHas('submission', fn ($q) => $q->whereIn('event_id', $eventIds))->where('status', 'open')->count(),
            'active_agreements' => Agreement::where('organizer_id', $user->id)->whereIn('status', ['sent_to_sponsor', 'signed', 'active'])->count(),
            'avg_realization' => (int) round(SponsorshipRealization::whereHas('agreement', fn ($q) => $q->where('organizer_id', $user->id))->avg('progress_percentage') ?? 0),
        ];

        $recentSubmissions = SponsorshipSubmission::with(['event', 'package', 'sponsor'])
            ->whereIn('event_id', $eventIds)
            ->latest()
            ->take(5)
            ->get();

        $myEvents = Event::with('category')
            ->where('organizer_id', $user->id)
            ->latest()
            ->take(4)
            ->get();

        return view('organizer.dashboard', compact('stats', 'recentSubmissions', 'myEvents'));
    }

    public function editProfile(): View
    {
        $user = Auth::user();
        $profile = $user->organizerProfile ?? new OrganizerProfile(['user_id' => $user->id]);

        return view('organizer.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'organization_type' => ['nullable', 'string', 'max:100'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'pic_title' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        OrganizerProfile::updateOrCreate(
            ['user_id' => $user->id],
            collect($validated)->except('name')->toArray()
        );

        return back()->with('success', 'Profil penyelenggara berhasil diperbarui.');
    }

    public function reports(): View
    {
        $user = Auth::user();
        $events = Event::withCount(['packages', 'submissions'])
            ->with(['agreements' => fn ($q) => $q->with('realizations')])
            ->where('organizer_id', $user->id)
            ->latest()
            ->get();

        $totalValue = Agreement::where('organizer_id', $user->id)
            ->whereIn('status', ['signed', 'active', 'completed'])
            ->sum('agreed_amount');

        return view('organizer.reports', compact('events', 'totalValue'));
    }

    public function negotiations(): View
    {
        $eventIds = Event::where('organizer_id', Auth::id())->pluck('id');
        $negotiations = Negotiation::with(['submission.event', 'submission.package', 'submission.sponsor'])
            ->whereHas('submission', fn ($q) => $q->whereIn('event_id', $eventIds))
            ->latest('last_message_at')
            ->paginate(10);

        return view('organizer.negotiations', compact('negotiations'));
    }

    public function agreements(): View
    {
        $agreements = Agreement::with(['event', 'package', 'sponsor', 'realizations'])
            ->where('organizer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('organizer.agreements', compact('agreements'));
    }
}
