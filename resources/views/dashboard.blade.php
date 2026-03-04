@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">TOTAL EMPLOYEES</div>
                <div class="stat-value">{{ $stats['total_employees'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">TOTAL EQUIPMENT</div>
                <div class="stat-value">{{ $stats['total_equipment'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">PENDING REQUESTS</div>
                <div class="stat-value text-warning">{{ $stats['pending_requests'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-title">APPROVED REQUESTS</div>
                <div class="stat-value text-success">{{ $stats['approved_requests'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Quick Bird's Eye View</h5>
                    <p class="text-muted">Welcome to the Inventory System dashboard. Here you can see a quick summary of the current requests and system status.</p>
                    
                    <div class="alert alert-info border-0 rounded-3">
                        <i class="bi bi-info-circle me-2"></i> No urgent actions required today.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
