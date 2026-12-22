<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// Dashboard (home page)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Staff Directory (full CRUD without database)
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/', [StaffController::class, 'index'])->name('index');
    Route::get('/create', [StaffController::class, 'create'])->name('create');
    Route::post('/', [StaffController::class, 'store'])->name('store');
    Route::get('/{id}', [StaffController::class, 'show'])->whereNumber('id')->name('show');
    Route::get('/{id}/edit', [StaffController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::put('/{id}', [StaffController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('/{id}', [StaffController::class, 'destroy'])->whereNumber('id')->name('destroy');
});

// Departments
Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');

// Attendance
Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
