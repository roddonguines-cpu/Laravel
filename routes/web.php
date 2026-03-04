<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;

Route::get('/', function () {
	return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Employee Routes
Route::prefix('employees')->name('employees.')->group(function () {
    Route::get('/', [EmployeeController::class, 'index'])->name('index');
    Route::get('/requests', [EmployeeController::class, 'requests'])->name('requests');
    Route::get('/approved', [EmployeeController::class, 'approved'])->name('approved');
    Route::get('/logs', [EmployeeController::class, 'logs'])->name('logs');
});

// Equipment Routes
Route::prefix('equipment')->name('equipment.')->group(function () {
    Route::get('/', [EquipmentController::class, 'index'])->name('index');
    Route::post('/', [EquipmentController::class, 'store'])->name('store');
    Route::put('/{equipment}', [EquipmentController::class, 'update'])->name('update');
    Route::delete('/{equipment}/archive', [EquipmentController::class, 'archive'])->name('archive');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/roles', [AdminController::class, 'roles'])->name('roles');
    Route::put('/users/{user}/role', [AdminController::class, 'updateRole'])->name('update_role');
});

