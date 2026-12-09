@extends('layouts.dashboard')

@section('title', 'Profil Penyelenggara')
@section('header', 'Profil Penyelenggara')
@section('subheader', 'Lengkapi informasi organisasi Anda agar tampil kredibel di mata sponsor.')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('organizer.profile.update') }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Akun / PIC *</label>
                <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Organisasi / EO *</label>
                <input type="text" name="organization_name" required value="{{ old('organization_name', $profile->organization_name) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Jenis Organisasi</label>
                <input type="text" name="organization_type" value="{{ old('organization_type', $profile->organization_type) }}" placeholder="Event Organizer / Komunitas / Kampus" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Jabatan PIC</label>
                <input type="text" name="pic_title" value="{{ old('pic_title', $profile->pic_title) }}" placeholder="Partnership Manager" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Telepon / WA</label>
                <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? $user->phone) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Kota</label>
                <input type="text" name="city" value="{{ old('city', $profile->city) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Website</label>
            <input type="url" name="website" value="{{ old('website', $profile->website) }}" placeholder="https://..." class="w-full clay-input px-4 py-3 text-sm font-medium">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Deskripsi Organisasi</label>
            <textarea name="description" rows="4" class="w-full clay-input p-4 text-sm">{{ old('description', $profile->description) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="clay-btn-primary px-8 py-3.5 text-sm">Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
