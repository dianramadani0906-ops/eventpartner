<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\SponsorshipPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::with('category')
            ->withCount(['packages', 'submissions'])
            ->where('organizer_id', Auth::id());

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->string('search')->toString().'%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $events = $query->latest()->paginate(10)->withQueryString();

        return view('organizer.events.index', compact('events'));
    }

    public function create(): View
    {
        $categories = EventCategory::where('is_active', true)->orderBy('name')->get();

        return view('organizer.events.form', [
            'event' => new Event,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEvent($request);
        $validated['organizer_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::random(5);
        $validated['sponsorship_open'] = $request->boolean('sponsorship_open');

        if ($request->hasFile('poster')) {
            $validated['poster'] = $request->file('poster')->store('events/posters', 'public');
        }

        $event = Event::create($validated);

        ActivityLog::record('event.created', "Event baru dibuat: {$event->title}.", $event);

        return redirect()->route('organizer.events.show', $event)->with('success', 'Event berhasil dibuat! Tambahkan paket sponsorship untuk event ini.');
    }

    public function show(Event $event): View
    {
        Gate::authorize('view', $event);
        $event->load(['category', 'packages', 'submissions.sponsor']);

        return view('organizer.events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);
        $categories = EventCategory::where('is_active', true)->orderBy('name')->get();

        return view('organizer.events.form', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $validated = $this->validateEvent($request);
        $validated['sponsorship_open'] = $request->boolean('sponsorship_open');

        if ($request->hasFile('poster')) {
            if ($event->poster && ! str_starts_with($event->poster, 'http')) {
                Storage::disk('public')->delete($event->poster);
            }
            $validated['poster'] = $request->file('poster')->store('events/posters', 'public');
        }

        $event->update($validated);

        ActivityLog::record('event.updated', "Event diperbarui: {$event->title}.", $event);

        return redirect()->route('organizer.events.show', $event)->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if (! Gate::allows('delete', $event)) {
            return back()->with('error', 'Event tidak dapat dihapus karena masih memiliki kesepakatan aktif atau Anda tidak memiliki izin.');
        }

        $event->delete();
        ActivityLog::record('event.deleted', "Event dihapus: {$event->title}.", $event);

        return redirect()->route('organizer.events.index')->with('success', 'Event berhasil dihapus.');
    }

    // Sponsorship Packages CRUD
    public function storePackage(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'badge_label' => ['nullable', 'string', 'max:60'],
            'tier_color' => ['required', 'in:primary,secondary,tertiary,warning,success'],
            'description' => ['nullable', 'string', 'max:500'],
            'amount' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:1'],
            'benefits' => ['required', 'string'],
        ]);

        $benefits = array_values(array_filter(array_map('trim', explode("\n", $validated['benefits']))));

        $package = $event->packages()->create([
            'name' => $validated['name'],
            'badge_label' => $validated['badge_label'] ?? null,
            'tier_color' => $validated['tier_color'],
            'description' => $validated['description'] ?? null,
            'amount' => $validated['amount'],
            'quota' => $validated['quota'],
            'benefits' => $benefits,
            'is_active' => true,
        ]);

        ActivityLog::record('package.created', "Paket {$package->name} ditambahkan ke event {$event->title}.", $package);

        return back()->with('success', 'Paket sponsorship berhasil ditambahkan.');
    }

    public function updatePackage(Request $request, Event $event, SponsorshipPackage $package): RedirectResponse
    {
        Gate::authorize('update', $event);
        abort_unless($package->event_id === $event->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'badge_label' => ['nullable', 'string', 'max:60'],
            'amount' => ['required', 'numeric', 'min:0'],
            'quota' => ['required', 'integer', 'min:'.max(1, $package->slots_filled)],
            'benefits' => ['required', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $benefits = array_values(array_filter(array_map('trim', explode("\n", $validated['benefits']))));

        $package->update([
            'name' => $validated['name'],
            'badge_label' => $validated['badge_label'] ?? null,
            'amount' => $validated['amount'],
            'quota' => $validated['quota'],
            'benefits' => $benefits,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Paket sponsorship berhasil diperbarui.');
    }

    public function destroyPackage(Event $event, SponsorshipPackage $package): RedirectResponse
    {
        Gate::authorize('update', $event);
        abort_unless($package->event_id === $event->id, 404);

        if ($package->submissions()->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena sudah memiliki pengajuan sponsor.');
        }

        $package->delete();

        return back()->with('success', 'Paket sponsorship berhasil dihapus.');
    }

    private function validateEvent(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:event_categories,id'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'time_range' => ['nullable', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'expected_audience' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:draft,published,closed,completed'],
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
