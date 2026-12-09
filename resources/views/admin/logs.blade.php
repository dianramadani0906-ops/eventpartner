@extends('layouts.dashboard')

@section('title', 'Activity Log')
@section('header', 'Activity Log Sistem')

@section('content')
<div class="clay-surface rounded-[32px] p-6 overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[700px]">
        <thead>
            <tr class="border-b border-muted/15 text-xs font-bold uppercase text-muted">
                <th class="py-3 px-4">Waktu</th>
                <th class="py-3 px-4">Pengguna</th>
                <th class="py-3 px-4">Aksi</th>
                <th class="py-3 px-4">Deskripsi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-muted/10 text-xs">
            @foreach($logs as $log)
                <tr>
                    <td class="py-3 px-4 text-muted">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td class="py-3 px-4 font-bold">{{ $log->user->name ?? 'System' }}</td>
                    <td class="py-3 px-4 font-bold text-primary">{{ $log->action }}</td>
                    <td class="py-3 px-4">{{ $log->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
