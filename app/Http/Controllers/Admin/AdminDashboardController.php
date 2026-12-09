<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Agreement;
use App\Models\Event;
use App\Models\Negotiation;
use App\Models\SponsorshipRealization;
use App\Models\SponsorshipSubmission;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'total_organizers' => User::where('role', User::ROLE_ORGANIZER)->count(),
            'total_sponsors' => User::where('role', User::ROLE_SPONSOR)->count(),
            'total_events' => Event::count(),
            'total_submissions' => SponsorshipSubmission::count(),
            'active_agreements' => Agreement::whereIn('status', ['sent_to_sponsor', 'signed', 'active'])->count(),
            'total_value' => Agreement::whereIn('status', ['signed', 'active', 'completed'])->sum('agreed_amount'),
        ];

        $pendingSubmissions = SponsorshipSubmission::with(['event', 'package', 'sponsor'])
            ->whereIn('status', ['submitted', 'under_review'])
            ->latest()
            ->take(5)
            ->get();

        $recentLogs = ActivityLog::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'pendingSubmissions', 'recentLogs'));
    }

    public function reports(): View
    {
        $report = [
            'events_total' => Event::count(),
            'events_published' => Event::where('status', 'published')->count(),
            'sponsors_total' => User::where('role', User::ROLE_SPONSOR)->count(),
            'organizers_total' => User::where('role', User::ROLE_ORGANIZER)->count(),
            'submissions_total' => SponsorshipSubmission::count(),
            'submissions_accepted' => SponsorshipSubmission::where('status', 'accepted')->count(),
            'submissions_rejected' => SponsorshipSubmission::where('status', 'rejected')->count(),
            'negotiations_open' => Negotiation::where('status', 'open')->count(),
            'agreements_active' => Agreement::whereIn('status', ['signed', 'active'])->count(),
            'agreements_completed' => Agreement::where('status', 'completed')->count(),
            'total_cooperation_value' => Agreement::whereIn('status', ['signed', 'active', 'completed'])->sum('agreed_amount'),
            'avg_realization' => (int) round(SponsorshipRealization::avg('progress_percentage') ?? 0),
        ];

        $topEvents = Event::with('category')
            ->withCount('submissions')
            ->orderByDesc('submissions_count')
            ->take(10)
            ->get();

        return view('admin.reports', compact('report', 'topEvents'));
    }

    public function logs(): View
    {
        $logs = ActivityLog::with('user')->latest()->paginate(20);

        return view('admin.logs', compact('logs'));
    }

    public function settings(): View
    {
        $settings = SystemSetting::all()->keyBy('key');

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'platform_name' => ['required', 'string', 'max:100'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'contact_address' => ['required', 'string', 'max:500'],
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        ActivityLog::record('settings.updated', 'Pengaturan sistem diperbarui oleh Admin.');

        return back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
