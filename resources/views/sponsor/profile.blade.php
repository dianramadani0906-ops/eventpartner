@extends('layouts.dashboard')

@section('title', 'Profil Perusahaan Sponsor')
@section('header', 'Profil Perusahaan')
@section('subheader', 'Kelola identitas perusahaan dan kontak PIC Anda.')

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('sponsor.profile.update') }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Akun / PIC *</label>
                <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Perusahaan *</label>
                <input type="text" name="company_name" required value="{{ old('company_name', $profile->company_name) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Industri</label>
                <input type="text" name="industry" value="{{ old('industry', $profile->industry) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Jabatan PIC</label>
                <input type="text" name="pic_title" value="{{ old('pic_title', $profile->pic_title) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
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
            <input type="url" name="website" value="{{ old('website', $profile->website) }}" class="w-full clay-input px-4 py-3 text-sm font-medium">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Deskripsi Perusahaan</label>
            <textarea name="description" rows="4" class="w-full clay-input p-4 text-sm">{{ old('description', $profile->description) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="clay-btn-primary px-8 py-3.5 text-sm">Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
