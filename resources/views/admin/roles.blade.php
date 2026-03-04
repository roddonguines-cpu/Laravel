@extends('layouts.app')

@section('title', 'User Role Management')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th class="border-0">User</th>
                        <th class="border-0">Email</th>
                        <th class="border-0">Current Role</th>
                        <th class="border-0">Change Role</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary rounded-pill">
                                {{ $user->role->name ?? 'No Role' }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.update_role', $user) }}" method="POST" class="row g-2 align-items-center">
                                @csrf
                                @method('PUT')
                                <div class="col-auto">
                                    <select name="role_id" class="form-select form-select-sm rounded-3">
                                        <option value="">Select Role</option>
                                        @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ ($user->role_id == $role->id) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-auto">
                                    <button type="submit" class="btn btn-sm btn-primary rounded-3">Update</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
