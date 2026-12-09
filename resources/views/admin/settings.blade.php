@extends('layouts.dashboard')

@section('title', 'Pengaturan Sistem')
@section('header', 'Pengaturan Platform')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
        @csrf @method('PUT')

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Platform</label>
            <input type="text" name="platform_name" required value="{{ old('platform_name', $settings['platform_name']->value ?? 'EVENTPARTNER') }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Email Kontak</label>
            <input type="email" name="contact_email" required value="{{ old('contact_email', $settings['contact_email']->value ?? 'halo@eventpartner.id') }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Telepon Kontak</label>
            <input type="text" name="contact_phone" required value="{{ old('contact_phone', $settings['contact_phone']->value ?? '+62 811 2345 6789') }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Alamat Kantor</label>
            <input type="text" name="contact_address" required value="{{ old('contact_address', $settings['contact_address']->value ?? '') }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>

        <div class="flex justify-end">
            <button type="submit" class="clay-btn-primary px-8 py-3 text-sm">Simpan Pengaturan</button>
        </div>
    </form>
</div>
@endsection
