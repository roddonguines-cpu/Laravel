<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Root redirects based on role (AuthController handles it nicely now)
Route::get('/', function () {
    return redirect()->route('login');
});

// Protected routes
Route::middleware(['auth'])->group(function () {
    
    // Super Admin and Admin Shared Routes
    Route::middleware(['role:Admin,Super Admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Equipment Routes
        Route::prefix('equipment')->name('equipment.')->group(function () {
            Route::get('/', [EquipmentController::class, 'index'])->name('index');
            Route::get('/archived', [EquipmentController::class, 'archived'])->name('archived');
            Route::post('/', [EquipmentController::class, 'store'])->name('store');
            Route::put('/{equipment}', [EquipmentController::class, 'update'])->name('update');
            Route::delete('/{equipment}/archive', [EquipmentController::class, 'archive'])->name('archive');
            Route::patch('/{equipment}/restore', [EquipmentController::class, 'restore'])->name('restore');
        });

        // Admin Routes
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
            Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])->name('update_role');
        });

        // Request Approval Routes (Admin only)
        Route::put('/employees/requests/{id}/approve', [EmployeeController::class, 'approveRequest'])->name('employees.requests.approve');
        Route::put('/employees/requests/{id}/reject', [EmployeeController::class, 'rejectRequest'])->name('employees.requests.reject');
    });

    // Employee and Admin/Super Admin shared routes (Employees pages)
    Route::middleware(['role:Employee,Admin,Super Admin'])->group(function () {
        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/', [EmployeeController::class, 'index'])->name('index');
            Route::get('/requests', [EmployeeController::class, 'requests'])->name('requests');
            Route::get('/requests/create', [EmployeeController::class, 'createRequest'])->name('requests.create');
            Route::post('/requests', [EmployeeController::class, 'storeRequest'])->name('requests.store');
            Route::get('/approved', [EmployeeController::class, 'approved'])->name('approved');
            Route::get('/logs', [EmployeeController::class, 'logs'])->name('logs');
        });
    });
});

