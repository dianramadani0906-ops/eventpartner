@extends('layouts.dashboard')

@section('title', 'Manajemen Pengguna')
@section('header', 'Manajemen Pengguna')
@section('subheader', 'Kelola akun Admin, Organizer, dan Sponsor.')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row gap-4 justify-between">
        <form method="GET" class="flex flex-1 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="flex-1 clay-input px-4 py-3 text-sm">
            <select name="role" onchange="this.form.submit()" class="clay-input px-4 py-3 text-sm font-bold">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="organizer" {{ request('role') === 'organizer' ? 'selected' : '' }}>Organizer</option>
                <option value="sponsor" {{ request('role') === 'sponsor' ? 'selected' : '' }}>Sponsor</option>
            </select>
        </form>
        <a href="{{ route('admin.users.create') }}" class="clay-btn-primary px-6 py-3 text-sm flex items-center justify-center gap-2 shrink-0">
            <iconify-icon icon="solar:user-plus-bold-duotone" class="text-lg"></iconify-icon>
            Tambah Pengguna
        </a>
    </div>

    <div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[700px]">
            <thead>
                <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                    <th class="py-3 px-4">Nama</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-muted/10 text-sm">
                @foreach($users as $user)
                    <tr>
                        <td class="py-3.5 px-4 font-bold">{{ $user->name }}</td>
                        <td class="py-3.5 px-4 text-muted">{{ $user->email }}</td>
                        <td class="py-3.5 px-4 uppercase text-xs font-bold text-primary">{{ $user->role }}</td>
                        <td class="py-3.5 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $user->is_active ? 'bg-success/15 text-success' : 'bg-secondary/15 text-secondary' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="inline-flex px-3 py-1.5 rounded-xl bg-primary/10 text-primary text-xs font-bold">Edit</a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-secondary/10 text-secondary text-xs font-bold">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
</div>
@endsection
