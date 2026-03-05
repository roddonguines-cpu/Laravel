@extends('layouts.app')

@section('title', 'Archived Equipment')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <a href="{{ route('equipment.index') }}" class="btn btn-light rounded-3 px-4 border">
        <i class="bi bi-arrow-left me-2"></i> Back to Active
    </a>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-muted"><i class="bi bi-archive-fill me-2"></i> Archived Items</h5>
        <div class="table-responsive">
            <table class="table align-middle text-muted">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">Name</th>
                        <th class="border-0">Category</th>
                        <th class="border-0">Serial Number</th>
                        <th class="border-0">Status</th>
                        <th class="border-0">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipment as $item)
                    <tr>
                        <td class="text-decoration-line-through">{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td><code>{{ $item->serial_number }}</code></td>
                        <td>
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('equipment.restore', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to restore this equipment to available status?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-3">
                                    <i class="bi bi-arrow-counterclockwise"></i> Restore
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-archive display-4 d-block mb-3 opacity-50"></i>
                            No archived equipment found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
