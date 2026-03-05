@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card employees bg-gradient-employees">
                <div class="stat-title">
                    <i class="bi bi-people-fill text-primary"></i> Total Employees
                </div>
                <div class="stat-value text-primary">{{ $stats['total_employees'] ?? 0 }}</div>
                <i class="bi bi-person-badge stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card equipment bg-gradient-equipment">
                <div class="stat-title">
                    <i class="bi bi-tools text-info"></i> Total Equipment
                </div>
                <div class="stat-value text-info">{{ $stats['total_equipment'] ?? 0 }}</div>
                <i class="bi bi-box-seam stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card pending bg-gradient-pending">
                <div class="stat-title">
                    <i class="bi bi-hourglass-split text-warning"></i> Pending Requests
                </div>
                <div class="stat-value text-warning">{{ $stats['pending_requests'] ?? 0 }}</div>
                <i class="bi bi-file-earmark-text stat-icon"></i>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card approved bg-gradient-approved">
                <div class="stat-title">
                    <i class="bi bi-check-circle-fill text-success"></i> Approved Requests
                </div>
                <div class="stat-value text-success">{{ $stats['approved_requests'] ?? 0 }}</div>
                <i class="bi bi-shield-check stat-icon"></i>
            </div>
        </div>
    </div>
@endsection
