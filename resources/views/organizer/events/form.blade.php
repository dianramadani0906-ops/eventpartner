@extends('layouts.dashboard')

@section('title', $event->exists ? 'Edit Event' : 'Buat Event Baru')
@section('header', $event->exists ? 'Edit Event: ' . $event->title : 'Buat Event Baru')

@section('content')
<div class="max-w-4xl">
    <form method="POST"
          action="{{ $event->exists ? route('organizer.events.update', $event) : route('organizer.events.store') }}"
          enctype="multipart/form-data"
          class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-6">
        @csrf
        @if($event->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase text-muted mb-2">Judul Event *</label>
                <input type="text" name="title" required value="{{ old('title', $event->title) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Kategori *</label>
                <select name="category_id" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Status Publikasi *</label>
                <select name="status" required class="w-full clay-input px-4 py-3 text-sm font-medium">
                    <option value="published" {{ old('status', $event->status ?? 'published') === 'published' ? 'selected' : '' }}>Published (Tampil Publik)</option>
                    <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="closed" {{ old('status', $event->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                    <option value="completed" {{ old('status', $event->status) === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Tanggal Mulai *</label>
                <input type="date" name="start_date" required value="{{ old('start_date', $event->start_date?->format('Y-m-d')) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Tanggal Selesai</label>
                <input type="date" name="end_date" value="{{ old('end_date', $event->end_date?->format('Y-m-d')) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Jam Pelaksanaan</label>
                <input type="text" name="time_range" value="{{ old('time_range', $event->time_range) }}" placeholder="09:00 - 17:00 WIB" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Target Audiens *</label>
                <input type="number" name="expected_audience" required min="0" value="{{ old('expected_audience', $event->expected_audience ?? 500) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Kota *</label>
                <input type="text" name="city" required value="{{ old('city', $event->city) }}" placeholder="Jakarta" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Lokasi Lengkap *</label>
                <input type="text" name="location" required value="{{ old('location', $event->location) }}" placeholder="JCC, Jakarta Pusat" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Ringkasan Singkat *</label>
            <textarea name="short_description" rows="2" required class="w-full clay-input p-4 text-sm">{{ old('short_description', $event->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Deskripsi Lengkap Event *</label>
            <textarea name="description" rows="5" required class="w-full clay-input p-4 text-sm">{{ old('description', $event->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-center">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Poster / Banner Event (JPG/PNG/WEBP, Maks 4MB)</label>
                <input type="file" name="poster" accept="image/*" class="w-full text-xs text-muted">
            </div>
            <label class="inline-flex items-center gap-3 cursor-pointer mt-4 sm:mt-0">
                <input type="checkbox" name="sponsorship_open" value="1" {{ old('sponsorship_open', $event->exists ? $event->sponsorship_open : true) ? 'checked' : '' }} class="w-5 h-5 accent-primary rounded">
                <span class="text-sm font-bold text-foreground">Buka Penerimaan Sponsorship</span>
            </label>
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('organizer.events.index') }}" class="clay-btn-outline px-6 py-3 text-sm">Batal</a>
            <button type="submit" class="clay-btn-primary px-8 py-3 text-sm">{{ $event->exists ? 'Simpan Perubahan' : 'Simpan Event' }}</button>
        </div>
    </form>
</div>
@endsection
