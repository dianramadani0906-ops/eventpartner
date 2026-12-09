<?php

namespace App\Http\Controllers\Sponsor;

use App\Http\Controllers\Controller;
use App\Models\Agreement;
use App\Models\Negotiation;
use App\Models\SponsorProfile;
use App\Models\SponsorshipSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SponsorDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $stats = [
            'total_submissions' => SponsorshipSubmission::where('sponsor_id', $user->id)->count(),
            'accepted_submissions' => SponsorshipSubmission::where('sponsor_id', $user->id)->where('status', 'accepted')->count(),
            'active_negotiations' => Negotiation::whereHas('submission', fn ($q) => $q->where('sponsor_id', $user->id))->where('status', 'open')->count(),
            'active_agreements' => Agreement::where('sponsor_id', $user->id)->whereIn('status', ['sent_to_sponsor', 'signed', 'active'])->count(),
        ];

        $recentSubmissions = SponsorshipSubmission::with(['event', 'package', 'negotiation', 'agreement'])
            ->where('sponsor_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('sponsor.dashboard', compact('stats', 'recentSubmissions'));
    }

    public function editProfile(): View
    {
        $user = Auth::user();
        $profile = $user->sponsorProfile ?? new SponsorProfile(['user_id' => $user->id]);

        return view('sponsor.profile', compact('user', 'profile'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['nullable', 'string', 'max:100'],
            'pic_name' => ['nullable', 'string', 'max:255'],
            'pic_title' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:2000'],
            'annual_budget_min' => ['nullable', 'numeric', 'min:0'],
            'annual_budget_max' => ['nullable', 'numeric', 'min:0'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? $user->phone,
        ]);

        SponsorProfile::updateOrCreate(
            ['user_id' => $user->id],
            collect($validated)->except('name')->toArray()
        );

        return back()->with('success', 'Profil perusahaan sponsor berhasil diperbarui.');
    }

    public function negotiations(): View
    {
        $negotiations = Negotiation::with(['submission.event', 'submission.package'])
            ->whereHas('submission', fn ($q) => $q->where('sponsor_id', Auth::id()))
            ->latest('last_message_at')
            ->paginate(10);

        return view('sponsor.negotiations', compact('negotiations'));
    }

    public function agreements(): View
    {
        $agreements = Agreement::with(['event', 'package', 'organizer'])
            ->where('sponsor_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('sponsor.agreements', compact('agreements'));
    }

    public function realizations(): View
    {
        $agreements = Agreement::with(['event', 'package', 'organizer', 'realizations.documents'])
            ->where('sponsor_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('sponsor.realizations', compact('agreements'));
    }
}
