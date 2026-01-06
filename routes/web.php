<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkHourController;
use App\Http\Controllers\CommentController;

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::resource('users', UserController::class);
});

// Manager routes
Route::middleware(['auth', 'role:admin,manager'])->prefix('manager')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'managerDashboard'])->name('manager.dashboard');
    Route::resource('work-hours', WorkHourController::class);
    Route::get('/monthly-summary', [WorkHourController::class, 'monthlySummary'])->name('work-hours.monthly-summary');
});

// Employee routes
Route::middleware(['auth', 'role:employee'])->prefix('employee')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'employeeDashboard'])->name('employee.dashboard');
    Route::get('/work-hours', [WorkHourController::class, 'index'])->name('employee.work-hours');
    Route::get('/work-hours/{workHour}', [WorkHourController::class, 'show'])->name('employee.work-hours.show');
});

// Shared authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/work-hours/{workHour}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});

