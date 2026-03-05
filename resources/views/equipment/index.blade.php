@extends('layouts.app')

@section('title', 'Equipment Management')

@section('content')
<div class="d-flex justify-content-end mb-4 gap-2">
    <a href="{{ route('equipment.archived') }}" class="btn btn-outline-secondary rounded-3 px-4 bg-white">
        <i class="bi bi-archive-fill me-2"></i> View Archived
    </a>
    <button class="btn btn-primary rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addEquipmentModal">
        <i class="bi bi-plus-lg me-2"></i> Add Equipment
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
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
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category }}</td>
                        <td><code>{{ $item->serial_number }}</code></td>
                        <td>
                            <span class="badge rounded-pill {{ $item->status == 'available' ? 'bg-success-subtle text-success' : ($item->status == 'assigned' ? 'bg-info-subtle text-info' : 'bg-secondary-subtle text-secondary') }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-outline-primary rounded-start-2" data-bs-toggle="modal" data-bs-target="#editEquipmentModal{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                <form action="{{ route('equipment.archive', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to archive this equipment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-end-2">
                                        <i class="bi bi-archive-fill"></i> Archive
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- Edit Equipment Modal for Element {{ $item->id }} -->
                    <div class="modal fade" id="editEquipmentModal{{ $item->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content border-0 shadow rounded-4">
                                <form action="{{ route('equipment.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header border-0 p-4">
                                        <h5 class="modal-title fw-bold">Edit Equipment</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 pt-0">
                                        @if($errors->any())
                                            <div class="alert alert-danger mb-4 rounded-3 border-0">
                                                <ul class="mb-0">
                                                    @foreach($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Name</label>
                                            <input type="text" name="name" class="form-control rounded-3" value="{{ old('name', $item->name) }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Category</label>
                                            <select name="category" class="form-select rounded-3">
                                                <option value="">Select a category</option>
                                                <option value="Laptop" {{ old('category', $item->category) == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                                                <option value="Desktop PC" {{ old('category', $item->category) == 'Desktop PC' ? 'selected' : '' }}>Desktop PC</option>
                                                <option value="Monitor" {{ old('category', $item->category) == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                                                <option value="Keyboard/Mouse" {{ old('category', $item->category) == 'Keyboard/Mouse' ? 'selected' : '' }}>Keyboard/Mouse</option>
                                                <option value="Mobile Device" {{ old('category', $item->category) == 'Mobile Device' ? 'selected' : '' }}>Mobile Device</option>
                                                <option value="Networking" {{ old('category', $item->category) == 'Networking' ? 'selected' : '' }}>Networking</option>
                                                <option value="Other Components" {{ old('category', $item->category) == 'Other Components' ? 'selected' : '' }}>Other Components</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Serial Number</label>
                                            <input type="text" name="serial_number" class="form-control rounded-3" value="{{ old('serial_number', $item->serial_number) }}">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select name="status" class="form-select rounded-3">
                                                <option value="available" {{ old('status', $item->status) == 'available' ? 'selected' : '' }}>Available</option>
                                                <option value="assigned" {{ old('status', $item->status) == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                                <option value="maintenance" {{ old('status', $item->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0 p-4 pt-0">
                                        <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary rounded-3 px-4">Update Equipment</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">No equipment found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Equipment Modal -->
<div class="modal fade {{ $errors->any() ? 'show d-block' : '' }}" id="addEquipmentModal" tabindex="-1" @if($errors->any()) style="background: rgba(0,0,0,0.5);" aria-modal="true" role="dialog" @endif>
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow rounded-4">
            <form action="{{ route('equipment.store') }}" method="POST">
                @csrf
                <div class="modal-header border-0 p-4">
                    <h5 class="modal-title fw-bold">Add New Equipment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" @if($errors->any()) onclick="document.getElementById('addEquipmentModal').classList.remove('show', 'd-block'); this.closest('.modal').removeAttribute('style');" @endif></button>
                </div>
                <div class="modal-body p-4 pt-0">
                    @if($errors->any())
                        <div class="alert alert-danger mb-4 rounded-3 border-0">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" name="name" class="form-control rounded-3" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select name="category" class="form-select rounded-3">
                            <option value="">Select a category</option>
                            <option value="Laptop" {{ old('category') == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Desktop PC" {{ old('category') == 'Desktop PC' ? 'selected' : '' }}>Desktop PC</option>
                            <option value="Monitor" {{ old('category') == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="Keyboard/Mouse" {{ old('category') == 'Keyboard/Mouse' ? 'selected' : '' }}>Keyboard/Mouse</option>
                            <option value="Mobile Device" {{ old('category') == 'Mobile Device' ? 'selected' : '' }}>Mobile Device</option>
                            <option value="Networking" {{ old('category') == 'Networking' ? 'selected' : '' }}>Networking</option>
                            <option value="Other Components" {{ old('category') == 'Other Components' ? 'selected' : '' }}>Other Components</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Serial Number</label>
                        <input type="text" name="serial_number" class="form-control rounded-3" value="{{ old('serial_number') }}">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4" data-bs-dismiss="modal" @if($errors->any()) onclick="document.getElementById('addEquipmentModal').classList.remove('show', 'd-block'); this.closest('.modal').removeAttribute('style');" @endif>Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Save Equipment</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any())
    <script>
        // Check if any old value suggests it was an edit or add operation to keep modal open
        document.addEventListener("DOMContentLoaded", function() {
            // Note: A more robust way would be specific error bags per modal, but this works for simple validation
        });
    </script>
@endif
@endsection
