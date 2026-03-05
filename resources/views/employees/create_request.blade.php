@extends('layouts.app')

@section('title', 'Request Equipment')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('employees.requests.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="equipment_id" class="form-label fw-bold">Select Equipment</label>
                        <select class="form-select border-0 bg-light" id="equipment_id" name="equipment_id" required>
                            <option value="" disabled selected>-- Choose an item to request --</option>
                            @forelse($equipmentList as $item)
                                <option value="{{ $item->id }}" {{ old('equipment_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }} {{ $item->serial_number ? '(' . $item->serial_number . ')' : '' }} - [{{ ucfirst($item->status) }}]
                                </option>
                            @empty
                                <option value="" disabled>No equipment available to request right now.</option>
                            @endforelse
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="reason" class="form-label fw-bold">Reason for Request</label>
                        <textarea class="form-control border-0 bg-light" id="reason" name="reason" rows="4" required placeholder="Why do you need this equipment?">{{ old('reason') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <a href="{{ route('employees.index') }}" class="btn btn-light me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
