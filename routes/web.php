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
use App\Http\Controllers\Admin\AdminDepartmentController;
use App\Http\Controllers\Admin\AdminDepartmentTeamController;

// Executive
use App\Http\Controllers\Executive\ProjectController as ExecutiveProjectController;
use App\Http\Controllers\Executive\TaskController as ExecutiveTaskController;

// Project Manager
use App\Http\Controllers\ProjectManager\ProjectController as PMProjectController;
use App\Http\Controllers\ProjectManager\TaskController as PMTaskController;

// Employee
use App\Http\Controllers\Employee\TaskController as EmployeeTaskController;
use App\Http\Controllers\Employee\TaskItemController as EmployeeTaskItemController;
use App\Http\Controllers\Employee\TaskController;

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
| ADMIN ONLY (Dashboard + Users + Departments + Teams)
|--------------------------------------------------------------------------
*/



Route::middleware(['auth', 'verified', 'role:' . User::ROLE_ADMIN])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ✅ USER MANAGEMENT LANDING (index/list)
Route::get('/usersmanagement', [AdminUserController::class, 'index'])
    ->name('usersmanagement');

// ✅ CREATE USER PAGE
Route::get('/users/create', [AdminUserController::class, 'create'])
    ->name('users.create');

// ✅ STORE USER
Route::post('/users', [AdminUserController::class, 'store'])
    ->name('users.store');

// ✅ UPDATE USER (Edit Modal submit)
Route::put('/users/{user}', [AdminUserController::class, 'update'])
    ->name('users.update');

// ✅ DELETE USER (Delete Modal submit)
Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
    ->name('users.destroy');


        // ✅ Departments
        Route::get('/departments', [AdminDepartmentController::class, 'index'])
            ->name('departments.index');

        Route::get('/departments/create', [AdminDepartmentController::class, 'create'])
            ->name('departments.create');

        Route::post('/departments', [AdminDepartmentController::class, 'store'])
            ->name('departments.store');

        Route::post('/departments/{department}/toggle', [AdminDepartmentController::class, 'toggleActive'])
            ->name('departments.toggle');

        Route::get('/departments/{department}', [AdminDepartmentController::class, 'show'])
            ->name('departments.show');

        // ✅ members attach/detach/role
        Route::post('/departments/{department}/members', [AdminDepartmentController::class, 'attachMember'])
            ->name('departments.members.attach');

        Route::delete('/departments/{department}/members/{user}', [AdminDepartmentController::class, 'detachMember'])
            ->name('departments.members.detach');

        Route::patch('/departments/{department}/members/{user}', [AdminDepartmentController::class, 'updateMemberRole'])
            ->name('departments.members.role');

        // ✅ set head
        Route::patch('/departments/{department}/head/{user}', [AdminDepartmentController::class, 'setHead'])
            ->name('departments.setHead');

        // ✅ update & delete department
        Route::put('/departments/{department}', [AdminDepartmentController::class, 'update'])
            ->name('departments.update');

        Route::delete('/departments/{department}', [AdminDepartmentController::class, 'destroy'])
            ->name('departments.destroy');

        // ✅ Teams under a department
        Route::post('/departments/{department}/teams', [AdminDepartmentTeamController::class, 'store'])
            ->name('departments.teams.store');

        Route::patch('/departments/{department}/teams/{team}', [AdminDepartmentTeamController::class, 'update'])
            ->name('departments.teams.update');

        Route::delete('/departments/{department}/teams/{team}', [AdminDepartmentTeamController::class, 'destroy'])
            ->name('departments.teams.destroy');

        Route::post('/departments/{department}/teams/{team}/members', [AdminDepartmentTeamController::class, 'attachMember'])
            ->name('departments.teams.members.attach');

        Route::delete('/departments/{department}/teams/{team}/members/{user}', [AdminDepartmentTeamController::class, 'detachMember'])
            ->name('departments.teams.members.detach');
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

        // ✅ CHECKLIST (ADMIN / EXEC / PM)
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

   Route::patch('/departments/{department}/head/{user}', [AdminDepartmentController::class, 'setHead'])
    ->name('departments.setHead');

/*
|--------------------------------------------------------------------------
| EMPLOYEE (ALL EMPLOYEE ROLES)
|--------------------------------------------------------------------------
*/

// ✅ ALL EMPLOYEES - HR, Accounting, PM, Normal Employee can manage their assigned tasks
Route::middleware(['auth', 'role:NORMAL_EMPLOYEE,HR,ACCOUNTING,PROJECT_MANAGER'])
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

        // ✅ EMPLOYEE CHECKLIST
        Route::post('task-items/{item}/toggle',
            [EmployeeTaskItemController::class, 'toggle'])
            ->name('task-items.toggle');
    });

// ✅ EMPLOYEE CHECKLIST TOGGLE (DASHBOARD ACCESS)
// Accessible from /dashboard with route name 'task.item.toggle'
Route::middleware(['auth', 'role:NORMAL_EMPLOYEE,HR,ACCOUNTING,PROJECT_MANAGER'])
    ->post('/task-items/{item}/toggle',
        [EmployeeTaskItemController::class, 'toggle'])
    ->name('task.item.toggle');

    // EMPLOYEE DASHBOARD 

    Route::middleware(['auth'])->prefix('employee')->name('employee.')->group(function () {
    
    // Task Dashboard (Card View) - NEW!
    Route::get('/tasks', [TaskController::class, 'taskDashboard'])->name('tasks.index');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    
    // Existing task actions
    Route::post('/tasks/{task}/accept', [TaskController::class, 'accept'])->name('tasks.accept');
    Route::post('/tasks/{task}/finish', [TaskController::class, 'finish'])->name('tasks.finish');
});


// all employee profile 


// employee profile
Route::middleware(['auth'])->group(function () {

    // ✅ Pages
    Route::get('/profile',        [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit',   [ProfileController::class, 'edit'])->name('profile.edit');

    // ✅ One-save update (recommended)
    Route::put('/profile',        [ProfileController::class, 'update'])->name('profile.update');

    // ✅ OPTIONAL: per-card updates (kung gagamitin mo pa)
    Route::put('/profile/personal',     [ProfileController::class, 'updatePersonal'])->name('profile.personal.update');
    Route::put('/profile/employment',   [ProfileController::class, 'updateEmployment'])->name('profile.employment.update');
    Route::put('/profile/skills',       [ProfileController::class, 'updateSkills'])->name('profile.skills.update');
    Route::put('/profile/workhistory',  [ProfileController::class, 'updateWorkHistory'])->name('profile.workhistory.update');
    Route::put('/profile/emergency',    [ProfileController::class, 'updateEmergency'])->name('profile.emergency.update');

    // ✅ Optional placeholders (para di 404 sa dropdown)
    Route::get('/profile/password', fn () => 'Change Password page')->name('profile.password');
    Route::get('/profile/security', fn () => 'Security & Privacy page')->name('profile.security');
});
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';