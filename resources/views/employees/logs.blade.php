@extends('layouts.app')

@section('title', 'Activity Logs')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">User</th>
                        <th class="border-0">Action</th>
                        <th class="border-0">Description</th>
                        <th class="border-0">Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->user->name }}</td>
                        <td>
                            <span class="badge bg-dark rounded-pill">{{ $log->action }}</span>
                        </td>
                        <td class="text-muted">{{ $log->description }}</td>
                        <td>{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No activity logs found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
