@extends('layouts.app')

@section('title', 'Pending Requests')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">Employee</th>
                        <th class="border-0">Equipment</th>
                        <th class="border-0">Type</th>
                        <th class="border-0">Reason</th>
                        <th class="border-0">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $request)
                    <tr>
                        <td>{{ $request->employee->name }}</td>
                        <td>{{ $request->equipment->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-info-subtle text-info rounded-pill">
                                {{ ucfirst($request->type) }}
                            </span>
                        </td>
                        <td>{{ $request->reason }}</td>
                        <td>
                            <span class="badge bg-warning-subtle text-warning rounded-pill">
                                {{ ucfirst($request->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No pending requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
