<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Inventory System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    @stack('head')
</head>
<body>

<div class="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">Inventory Sys</a>
    <nav class="nav flex-column">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        
        <div class="px-3 mt-4 mb-2 text-uppercase font-size-xs text-muted fw-bold" style="font-size: 0.75rem;">Employee Module</div>
        <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">
            <i class="bi bi-people"></i> Manage Employees
        </a>
        <a class="nav-link {{ request()->routeIs('employees.requests') ? 'active' : '' }}" href="{{ route('employees.requests') }}">
            <i class="bi bi-file-earmark-text"></i> View Requests
        </a>
        <a class="nav-link {{ request()->routeIs('employees.approved') ? 'active' : '' }}" href="{{ route('employees.approved') }}">
            <i class="bi bi-check-circle"></i> View Approved
        </a>
        <a class="nav-link {{ request()->routeIs('employees.logs') ? 'active' : '' }}" href="{{ route('employees.logs') }}">
            <i class="bi bi-journal-text"></i> Activity Logs
        </a>

        <div class="px-3 mt-4 mb-2 text-uppercase font-size-xs text-muted fw-bold" style="font-size: 0.75rem;">Equipment</div>
        <a class="nav-link {{ request()->routeIs('equipment.index') ? 'active' : '' }}" href="{{ route('equipment.index') }}">
            <i class="bi bi-tools"></i> Management
        </a>

        <div class="px-3 mt-4 mb-2 text-uppercase font-size-xs text-muted fw-bold" style="font-size: 0.75rem;">Super Admin</div>
        <a class="nav-link {{ request()->routeIs('admin.roles') ? 'active' : '' }}" href="{{ route('admin.roles') }}">
            <i class="bi bi-shield-lock"></i> User Roles
        </a>
    </nav>
</div>

<main class="main-content">
    <header class="mb-4 d-flex justify-content-between align-items-center">
        <h1 class="h3 fw-bold">@yield('title')</h1>
        <div class="user-info">
            <span class="text-muted">Welcome, Admin</span>
        </div>
    </header>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
