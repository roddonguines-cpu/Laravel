@extends('layouts.app')

@section('title', optional(auth()->user()->role)->name === 'Employee' ? 'My Dashboard' : 'Manage Employees')

@section('content')

@if(optional(auth()->user()->role)->name === 'Employee')
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 bg-primary text-white">
                <div class="card-body p-5 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name }}!</h2>
                        <p class="mb-0 text-white-50">Need a new laptop or some extra gear? Request it here.</p>
                    </div>
                    <div>
                        <a href="{{ route('employees.requests.create') }}" class="btn btn-light btn-lg px-4 fw-semibold rounded-pill shadow-sm">
                            <i class="bi bi-plus-circle me-2"></i>Request Equipment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">Name</th>
                            <th class="border-0">Email</th>
                            <th class="border-0">Position</th>
                            <th class="border-0">Department</th>
                            <th class="border-0">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->position }}</td>
                            <td>{{ $employee->department }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $employee->status == 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ ucfirst($employee->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">No employees found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
