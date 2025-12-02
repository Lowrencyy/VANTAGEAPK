<?php

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Route;


// Public welcome page (pwede mo palitan ng landing page mo)
Route::get('/', function () {
    return view('landing.login'); // or 'landing' kung meron kang landing.blade.php
});

// Main dashboard – naka-role based
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile management (any logged in user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN-ONLY ROUTES
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->group(function () {

    // Admin Dashboard (same view as role-based, optional direct URL)
    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');

    // Admin Creates Users
    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});


// FOR ADMIN AND PM AND EXEC 
Route::middleware(['auth', 'role:ADMIN,EXECUTIVES,PROJECT_MANAGER'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // 💡 Ito ang kailangan ng sidebar mo: admin.projects.index
        Route::resource('projects', ProjectController::class);

        // (Optional) nested tasks – pwede natin buhayin later
        // Route::resource('projects.tasks', ProjectTaskController::class)->shallow();
    });


// Auth routes (login, logout, forgot password, etc.)
require __DIR__.'/auth.php';
