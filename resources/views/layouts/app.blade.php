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
<body class="overflow-x-hidden">

<!-- Mobile Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="sidebar d-flex flex-column h-100" id="sidebar">
    <a href="{{ route('dashboard') }}" class="sidebar-brand">
        <i class="bi bi-box-seam-fill"></i> Inventory Sys
    </a>
    <nav class="nav flex-column pb-4 flex-grow-1 overflow-auto">
        
        @if(auth()->check() && in_array(optional(auth()->user()->role)->name, ['Admin', 'Super Admin']))
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
        @endif
        
        @if(auth()->check() && optional(auth()->user()->role)->name === 'Employee')
            <div class="nav-section-title">Employee Module</div>
            <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                <i class="bi bi-people-fill"></i> My Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('employees.requests') ? 'active' : '' }}" href="{{ route('employees.requests') }}">
                <i class="bi bi-file-earmark-text-fill"></i> My Requests
            </a>
        @endif

        @if(auth()->check() && in_array(optional(auth()->user()->role)->name, ['Admin', 'Super Admin']))
            <div class="nav-section-title">Employee Module</div>
            <a class="nav-link {{ request()->routeIs('employees.index') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                <i class="bi bi-people-fill"></i> Employees
            </a>
            <a class="nav-link {{ request()->routeIs('employees.requests') ? 'active' : '' }}" href="{{ route('employees.requests') }}">
                <i class="bi bi-file-earmark-text-fill"></i> Requests
            </a>
            <a class="nav-link {{ request()->routeIs('employees.approved') ? 'active' : '' }}" href="{{ route('employees.approved') }}">
                <i class="bi bi-check-circle-fill"></i> Approved
            </a>
            <a class="nav-link {{ request()->routeIs('employees.logs') ? 'active' : '' }}" href="{{ route('employees.logs') }}">
                <i class="bi bi-journal-richtext"></i> Activity Logs
            </a>

            <div class="nav-section-title">Equipment</div>
            <a class="nav-link {{ request()->routeIs('equipment.index') ? 'active' : '' }}" href="{{ route('equipment.index') }}">
                <i class="bi bi-tools"></i> Management
            </a>
        @endif

        @if(auth()->check() && optional(auth()->user()->role)->name === 'Super Admin')
            <div class="nav-section-title">Super Admin</div>
            <a class="nav-link {{ request()->routeIs('admin.roles') ? 'active' : '' }}" href="{{ route('admin.roles') }}">
                <i class="bi bi-shield-lock-fill"></i> User Roles
            </a>
        @endif
    </nav>

    <!-- User Section / Logout -->
    @if(auth()->check())
        <div class="mt-auto p-3 border-top border-secondary text-light">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-4 me-2"></i>
                <div class="small">
                    <strong>{{ auth()->user()->name }}</strong><br>
                    <span class="text-white-50">{{ optional(auth()->user()->role)->name ?? 'User' }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    @endif
</div>

<main class="main-content">
    <header class="page-header mt-2 d-flex align-items-center">
        <button class="mobile-toggle d-lg-none me-3" id="sidebarToggle" aria-label="Toggle Sidebar">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="page-title mb-0 flex-grow-1">@yield('title')</h1>
    </header>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile Sidebar Toggle Logic
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggleBtn = document.getElementById('sidebarToggle');

        if (toggleBtn && sidebar && overlay) {
            toggleBtn.addEventListener('click', function() {
                sidebar.classList.add('show');
                overlay.classList.add('show');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            });
        }
    });
</script>
@stack('scripts')
</body>
</html>
