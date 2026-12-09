<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $featuredEvents = Event::published()
            ->with(['category', 'organizer.organizerProfile'])
            ->orderByDesc('is_featured')
            ->latest()
            ->take(3)
            ->get();

        $stats = [
            'events' => Event::published()->count(),
            'organizers' => User::where('role', User::ROLE_ORGANIZER)->where('is_active', true)->count(),
            'sponsors' => User::where('role', User::ROLE_SPONSOR)->where('is_active', true)->count(),
            'agreements' => Agreement::whereIn('status', ['signed', 'active', 'completed'])->count(),
        ];

        return view('pages.home', compact('featuredEvents', 'stats'));
    }

    public function events(Request $request): View
    {
        $categories = EventCategory::where('is_active', true)->orderBy('name')->get();
        $cities = Event::published()->distinct()->pluck('city')->filter()->sort()->values();

        $query = Event::published()->with(['category', 'organizer.organizerProfile']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('category', fn ($cq) => $cq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $request->string('category')->toString()));
        }

        if ($request->filled('city')) {
            $query->where('city', $request->string('city')->toString());
        }

        if ($request->string('status')->toString() === 'open') {
            $query->where('sponsorship_open', true);
        }

        if ($request->filled('month')) {
            $month = $request->string('month')->toString(); // YYYY-MM
            if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                [$year, $m] = explode('-', $month);
                $query->whereYear('start_date', $year)->whereMonth('start_date', $m);
            }
        }

        $sort = $request->string('sort', 'terbaru')->toString();
        match ($sort) {
            'populer' => $query->orderByDesc('views_count'),
            'terdekat' => $query->orderBy('start_date'),
            default => $query->latest(),
        };

        $events = $query->paginate(9)->withQueryString();

        return view('pages.events', compact('events', 'categories', 'cities'));
    }

    public function showEvent(Event $event): View
    {
        $user = Auth::user();
        $canViewDraft = $user && ($user->isAdmin() || $event->organizer_id === $user->id);

        if ($event->status !== 'published' && ! $canViewDraft) {
            abort(404);
        }

        $event->increment('views_count');
        $event->load(['category', 'organizer.organizerProfile', 'packages' => fn ($q) => $q->where('is_active', true)]);

        return view('pages.event-detail', compact('event'));
    }
}
