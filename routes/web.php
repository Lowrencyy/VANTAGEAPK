<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

// Core
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminUserController;

// Admin
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProjectTaskController;
use App\Http\Controllers\Admin\TaskItemController as AdminTaskItemController;

// Executive
use App\Http\Controllers\Executive\ProjectController as ExecutiveProjectController;
use App\Http\Controllers\Executive\TaskController as ExecutiveTaskController;

// Project Manager
use App\Http\Controllers\ProjectManager\ProjectController as PMProjectController;
use App\Http\Controllers\ProjectManager\TaskController as PMTaskController;

// Employee
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;
use App\Http\Controllers\Employee\TaskItemController as EmployeeTaskItemController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('landing.login'));

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->group(function () {
    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});

/*
|--------------------------------------------------------------------------
| EXECUTIVE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:EXECUTIVES'])
    ->prefix('executive')
    ->name('executive.')
    ->group(function () {

        Route::get('/projects', [ExecutiveProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/{project}', [ExecutiveProjectController::class, 'show'])
            ->name('projects.show');

        Route::put('/tasks/{task}/approve', [ExecutiveTaskController::class, 'approve'])
            ->name('tasks.approve');

        Route::put('/tasks/{task}/reopen', [ExecutiveTaskController::class, 'reopen'])
            ->name('tasks.reopen');
    });

/*
|--------------------------------------------------------------------------
| PROJECT MANAGER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:PROJECT_MANAGER'])
    ->prefix('pm')
    ->name('pm.')
    ->group(function () {

        Route::get('/projects', [PMProjectController::class, 'index'])
            ->name('projects.index');

        Route::get('/projects/{project}', [PMProjectController::class, 'show'])
            ->name('projects.show');

        Route::put('/tasks/{task}/approve', [PMTaskController::class, 'approve'])
            ->name('tasks.approve');

        Route::put('/tasks/{task}/reopen', [PMTaskController::class, 'reopen'])
            ->name('tasks.reopen');
    });


    /*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:' . User::ROLE_ADMIN])->group(function () {
    
    // Add this new route
    Route::get('/admin/dashboard', [AdminUserController::class, 'index'])
        ->name('admin.dashboard');
    
    Route::post('/admin/users', [AdminUserController::class, 'store'])
        ->name('admin.users.store');
});

/*
|--------------------------------------------------------------------------
| ADMIN + EXEC + PM (PROJECT PANEL)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:ADMIN,EXECUTIVES,PROJECT_MANAGER'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Projects
        Route::resource('projects', AdminProjectController::class);

        // Tasks
        Route::resource('projects.tasks', ProjectTaskController::class)
            ->only(['store', 'destroy'])
            ->shallow();

        Route::put('/tasks/{task}', [ProjectTaskController::class, 'update'])
            ->name('tasks.update');

        Route::post('/tasks/{task}/status', [ProjectTaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

        Route::put('/tasks/{task}/approve', [ProjectTaskController::class, 'approve'])
            ->name('tasks.approve');

        Route::put('/tasks/{task}/reopen', [ProjectTaskController::class, 'reopen'])
            ->name('tasks.reopen');

        // ✅ CHECKLIST (ADMIN / EXEC / PM) — THIS FIXES UNCHECK ISSUE
        Route::post('/task-items/{item}/toggle',
            [AdminTaskItemController::class, 'toggle'])
            ->name('tasks.items.toggle');

        Route::post('/tasks/{task}/items',
            [AdminTaskItemController::class, 'store'])
            ->name('tasks.items.store');

        Route::delete('/task-items/{item}',
            [AdminTaskItemController::class, 'destroy'])
            ->name('tasks.items.destroy');

        // Team
        Route::post('/projects/{project}/team/add',
            [AdminProjectController::class, 'addTeamMember'])
            ->name('projects.team.add');

        Route::delete('/projects/{project}/team/{user}/remove',
            [AdminProjectController::class, 'removeTeamMember'])
            ->name('projects.team.remove');

        // Redirect task → project
        Route::get('/tasks/{task}', function (\App\Models\Task $task) {
            $route = match (auth()->user()->role) {
                'PROJECT_MANAGER' => 'pm.projects.show',
                'EXECUTIVES'      => 'executive.projects.show',
                default           => 'admin.projects.show',
            };

            return redirect()->route($route, $task->project_id);
        })->name('tasks.redirect');
    });



/*
|--------------------------------------------------------------------------
| EMPLOYEE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:NORMAL_EMPLOYEE'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('tasks', [EmployeeTaskController::class, 'index'])
            ->name('tasks.index');

        Route::post('tasks/{task}/status', [EmployeeTaskController::class, 'updateStatus'])
            ->name('tasks.updateStatus');

        Route::post('tasks/{task}/accept', [EmployeeTaskController::class, 'accept'])
            ->name('tasks.accept');

        Route::post('tasks/{task}/finish', [EmployeeTaskController::class, 'finish'])
            ->name('tasks.finish');

        // ✅ EMPLOYEE CHECKLIST (accessible from dashboard too)
        Route::post('task-items/{item}/toggle',
            [EmployeeTaskItemController::class, 'toggle'])
            ->name('task-items.toggle');
    });

// ✅ EMPLOYEE CHECKLIST TOGGLE (OUTSIDE PREFIX FOR DASHBOARD ACCESS)
// This route is accessible from /dashboard with route name 'task.item.toggle'
Route::middleware(['auth', 'role:NORMAL_EMPLOYEE'])
    ->post('/task-items/{item}/toggle',
        [EmployeeTaskItemController::class, 'toggle'])
    ->name('task.item.toggle');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';