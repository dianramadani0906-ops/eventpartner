@extends('layouts.dashboard')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('header', $user->exists ? 'Edit Pengguna: ' . $user->name : 'Tambah Pengguna Baru')

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="clay-surface rounded-[32px] p-6 sm:p-8 space-y-5">
        @csrf
        @if($user->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Nama Lengkap *</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Email *</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="w-full clay-input px-4 py-3 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">Role *</label>
                <select name="role" class="w-full clay-input px-4 py-3 text-sm font-bold">
                    <option value="sponsor" {{ old('role', $user->role) === 'sponsor' ? 'selected' : '' }}>Sponsor</option>
                    <option value="organizer" {{ old('role', $user->role) === 'organizer' ? 'selected' : '' }}>Organizer</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-muted mb-2">No. Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full clay-input px-4 py-3 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold uppercase text-muted mb-2">Kata Sandi {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '*' }}</label>
            <input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="w-full clay-input px-4 py-3 text-sm">
        </div>
        @if($user->exists)
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} class="w-5 h-5 accent-primary rounded">
                <span class="text-sm font-bold">Akun Aktif</span>
            </label>
        @endif

        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.users.index') }}" class="clay-btn-outline px-6 py-3 text-sm">Batal</a>
            <button type="submit" class="clay-btn-primary px-8 py-3 text-sm">Simpan</button>
        </div>
    </form>
</div>
@endsection
