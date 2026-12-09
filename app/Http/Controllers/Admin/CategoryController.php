<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = EventCategory::withCount('events')->orderBy('name')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:event_categories,name'],
            'color' => ['required', 'in:primary,secondary,tertiary,success,warning'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        EventCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'color' => $validated['color'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori event berhasil ditambahkan.');
    }

    public function update(Request $request, EventCategory $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:event_categories,name,'.$category->id],
            'color' => ['required', 'in:primary,secondary,tertiary,success,warning'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'color' => $validated['color'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Kategori event berhasil diperbarui.');
    }

    public function destroy(EventCategory $category): RedirectResponse
    {
        if ($category->events()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh event dan tidak dapat dihapus.');
        }

        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
