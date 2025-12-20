<?php

use App\Http\Controllers\Admin\TaskItemController as AdminTaskItemController;
use App\Http\Controllers\Employee\TaskItemController as EmployeeTaskItemController;
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;
use App\Http\Controllers\Executive\ProjectController as ExecutiveProjectController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ProjectTaskController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectManager\ProjectController as ProjectManagerProjectController;


// -------------------------------------------------------
// PUBLIC
// -------------------------------------------------------
Route::get('/', function () {
    return view('landing.login');
});


// -------------------------------------------------------
// DASHBOARD (Role-based)
// -------------------------------------------------------
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// -------------------------------------------------------
// PROFILE
// -------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// -------------------------------------------------------
// ADMIN ONLY
// -------------------------------------------------------
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('dashboards.admin');
    })->name('admin.dashboard');

    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});


// -------------------------------------------------------
// EXECUTIVE ONLY
// -------------------------------------------------------
Route::middleware(['auth', 'role:EXECUTIVES'])
    ->prefix('executive')
    ->name('executive.')
    ->group(function () {

        Route::get('/projects', [ExecutiveProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/{project}', [ExecutiveProjectController::class, 'show'])
            ->name('projects.show');

        // Approve task
        Route::put('/tasks/{task}/approve', [App\Http\Controllers\Executive\TaskController::class, 'approve'])
            ->name('tasks.approve');
    });


// -------------------------------------------------------
// PROJECT MANAGER ONLY
// -------------------------------------------------------
Route::middleware(['auth', 'role:PROJECT_MANAGER'])
    ->prefix('pm')
    ->name('pm.')
    ->group(function () {

        Route::get('/projects', [ProjectManagerProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/{project}', [ProjectManagerProjectController::class, 'show'])
            ->name('projects.show');

        // Approve task
        Route::put('/tasks/{task}/approve', [App\Http\Controllers\ProjectManager\TaskController::class, 'approve'])
            ->name('tasks.approve');
    });


// -------------------------------------------------------
// ADMIN + EXEC + PROJECT MANAGER (shared admin panel)
// -------------------------------------------------------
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

        Route::put('/tasks/{task}', [ProjectTaskController::class, 'update'])
            ->name('tasks.update');

        // Team management
        Route::post('/projects/{project}/team/add',
            [ProjectController::class, 'addTeamMember'])
            ->name('projects.team.add');

        Route::delete('/projects/{project}/team/{user}/remove',
            [ProjectController::class, 'removeTeamMember'])
            ->name('projects.team.remove');

        // Approve task (for Admin role)
        Route::put('/tasks/{task}/approve', [ProjectTaskController::class, 'approve'])
            ->name('tasks.approve');

            Route::get('/tasks/{task}', function (\App\Models\Task $task) {
    // redirect to the project show page instead of 405
    $role = auth()->user()->role;

    $route = match ($role) {
        'PROJECT_MANAGER' => 'pm.projects.show',
        'EXECUTIVES'      => 'executive.projects.show',
        default           => 'admin.projects.show',
    };

    return redirect()->route($route, $task->project_id);
})->name('tasks.redirect');

            
    });


// -------------------------------------------------------
// 🔥 GLOBAL CHECKLIST TOGGLE ROUTE (WORKS FOR ALL ROLES)
// -------------------------------------------------------
Route::post('/task-item/toggle/{item}',
    [\App\Http\Controllers\Admin\ChecklistController::class, 'toggle'])
    ->middleware(['auth'])
    ->name('task.item.toggle');


// -------------------------------------------------------
// EMPLOYEE ONLY
// -------------------------------------------------------
Route::middleware(['auth', 'role:NORMAL_EMPLOYEE'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        // Main tasks page
        Route::get('tasks', [EmployeeTaskController::class, 'index'])
            ->name('tasks.index');

        // Employee can update own task status
        Route::post('tasks/{task}/status', [EmployeeTaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

        // Toggle checklist (employee version)
        Route::post('task-items/{item}/toggle', [EmployeeTaskItemController::class, 'toggle'])
            ->name('task-items.toggle');

        // Accept task
        Route::post('tasks/{task}/accept', [EmployeeTaskController::class, 'accept'])
            ->name('tasks.accept');

        // Finish task
        Route::post('tasks/{task}/finish', [EmployeeTaskController::class, 'finish'])
            ->name('tasks.finish');
    });


// -------------------------------------------------------
// AUTH ROUTES
// -------------------------------------------------------
require __DIR__ . '/auth.php';