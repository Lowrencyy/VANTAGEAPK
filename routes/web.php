<?php


use App\Http\Controllers\Admin\TaskItemController as AdminTaskItemController;
use App\Http\Controllers\Employee\TaskItemController as EmployeeTaskItemController;
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;

use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectTaskController;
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

        Route::resource('projects', ProjectController::class);

        Route::resource('projects.tasks', ProjectTaskController::class)
            ->only(['store', 'destroy'])
            ->shallow();

        Route::post('/tasks/{task}/status', [ProjectTaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

             Route::post('/tasks/{task}/items', [AdminTaskItemController::class, 'store'])
            ->name('tasks.items.store');

        Route::delete('/task-items/{item}', [AdminTaskItemController::class, 'destroy'])
            ->name('tasks.items.destroy');
    });



// for employee only 

Route::middleware(['auth', 'role:NORMAL_EMPLOYEE'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {
        Route::get('tasks', [EmployeeTaskController::class, 'index'])
            ->name('tasks.index');

               // ✅ NEW: employee can update own task status
        Route::post('tasks/{task}/status', [EmployeeTaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

            // for employee task 

               Route::get('tasks', [\App\Http\Controllers\Employee\TaskController::class, 'index'])
            ->name('tasks.index');

        Route::post('task-items/{item}/toggle', [EmployeeTaskItemController::class, 'toggle'])
            ->name('task-items.toggle');

            // employe task accept and task finished 

                Route::post('tasks/{task}/accept', [EmployeeTaskController::class, 'accept'])
            ->name('tasks.accept');

        Route::post('tasks/{task}/finish', [EmployeeTaskController::class, 'finish'])
            ->name('tasks.finish');
    });


// Auth routes (login, logout, forgot password, etc.)
require __DIR__.'/auth.php';
