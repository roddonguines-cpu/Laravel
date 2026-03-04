@extends('layouts.app')

@section('title', 'Approved Requests')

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
                        <th class="border-0">Date Approved</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($approved as $request)
                    <tr>
                        <td>{{ $request->employee->name }}</td>
                        <td>{{ $request->equipment->name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-success-subtle text-success rounded-pill">
                                {{ ucfirst($request->type) }}
                            </span>
                        </td>
                        <td>{{ $request->updated_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">No approved requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
