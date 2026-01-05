<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use App\Models\Department;
use App\Models\Team;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {

            case User::ROLE_ADMIN:
                // Admin projects dashboard data
                $projects = Project::with(['tasks', 'manager'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(12);

                $projectManagers = User::whereIn('role', ['ADMIN', 'EXECUTIVES', 'PROJECT_MANAGER'])
                    ->orderBy('name')
                    ->get();

                // --- ALSO LOAD TASK DATA (so admin blade + partials won't crash) ---
                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'priority', 'not_priority')")
                    ->orderBy('due_date')
                    ->get();

                // Filter out completed and in_review tasks
                $activeTasks = $allTasks->filter(function ($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });

                // Selected task logic (same style as employee)
                $taskId = request('task_id');
                $selectedTask = null;

                if ($taskId) {
                    $selectedTask = Task::with('items')
                        ->where('assigned_to_id', $user->id)
                        ->find($taskId);
                } else {
                    $firstTask = $activeTasks->whereIn('status', ['pending', 'reassigned', 'reopened'])->first()
                        ?? $activeTasks->first();

                    if ($firstTask) {
                        $selectedTask = Task::with('items')->find($firstTask->id);
                    }
                }

                // Keep both variable names to match your blades/partials
                $tasks = $activeTasks;

                // ✅ departments + teams (for admin dashboard blade)
                $departments = Department::with('head')
                    ->orderBy('name')
                    ->get();

                // ✅ FIX: remove orderBy('name') because teams table may not have name column
                $teams = Team::with('leader')
                    ->get()
                    ->groupBy('department_id'); // so $teams[$deptId] works

                return view('dashboards.admin.index', compact(
                    'user',
                    'projects',
                    'projectManagers',
                    'tasks',
                    'activeTasks',
                    'selectedTask',
                    'departments',
                    'teams'
                ));

            case User::ROLE_EXECUTIVES:
                return view('dashboards.executives', compact('user'));

            case User::ROLE_VISITOR:
                return view('dashboards.visitor', compact('user'));

            // ==================== ALL EMPLOYEES SEE TASK DASHBOARD ====================
            case User::ROLE_HR:
            case User::ROLE_ACCOUNTING:
            case User::ROLE_PROJECT_MANAGER:
            case User::ROLE_NORMAL_EMPLOYEE:
            default:
                // Load all tasks assigned to this employee
                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'priority', 'not_priority')")
                    ->orderBy('due_date')
                    ->get();

                // Filter out completed and in_review tasks
                $activeTasks = $allTasks->filter(function ($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });

                // Get selected task
                $taskId = request('task_id');
                $selectedTask = null;

                if ($taskId) {
                    // Load from DB with items relationship
                    $selectedTask = Task::with('items')
                        ->where('assigned_to_id', $user->id)
                        ->find($taskId);
                } else {
                    // Get first pending/reassigned/reopened task
                    $firstTask = $activeTasks->whereIn('status', ['pending', 'reassigned', 'reopened'])->first()
                        ?? $activeTasks->first();

                    if ($firstTask) {
                        // Load from DB with items relationship
                        $selectedTask = Task::with('items')->find($firstTask->id);
                    }
                }

                // Calculate summary
                $totalItems = 0;
                $completedItems = 0;
                $percent = 0;

                if ($selectedTask && $selectedTask->items->count() > 0) {
                    $totalItems = $selectedTask->items->count();
                    $completedItems = $selectedTask->items->where('is_completed', true)->count();
                    $percent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
                }

                $summary = [
                    'task_count'      => $activeTasks->count(),
                    'total_items'     => $totalItems,
                    'completed_items' => $completedItems,
                    'percent'         => $percent,
                ];

                return view('dashboards.employee.index', [
                    'user'         => $user,
                    'tasks'        => $activeTasks,
                    'activeTasks'  => $activeTasks,
                    'selectedTask' => $selectedTask,
                    'summary'      => $summary,
                ]);
        }
    }
}
