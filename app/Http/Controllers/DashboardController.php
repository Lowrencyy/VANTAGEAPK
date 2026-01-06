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

            /* ========================= ADMIN ========================= */
            case User::ROLE_ADMIN:

                $projects = Project::with(['tasks', 'manager'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(12);

                $projectManagers = User::whereIn('role', [
                        User::ROLE_ADMIN,
                        User::ROLE_EXECUTIVES,
                        User::ROLE_PROJECT_MANAGER
                    ])
                    ->orderBy('name')
                    ->get();

                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
                    ->orderBy('due_date')
                    ->get();

                $activeTasks = $allTasks->filter(function ($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });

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

                $tasks = $activeTasks;

                $departments = Department::with('head')
                    ->orderBy('name')
                    ->get();

                $teams = Team::with('leader')
                    ->get()
                    ->groupBy('department_id');

                /* ✅ ADMIN TASK COUNTS (safe if reused) */
                $taskCounts = Task::where('assigned_to_id', $user->id)
                    ->selectRaw("
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                        SUM(CASE WHEN status = 'in_review' THEN 1 ELSE 0 END) as in_review,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                    ")
                    ->first();

                $ongoing = (int)($taskCounts->pending ?? 0)
                    + (int)($taskCounts->in_progress ?? 0)
                    + (int)($taskCounts->in_review ?? 0);

                return view('dashboards.admin.index', compact(
                    'user',
                    'projects',
                    'projectManagers',
                    'tasks',
                    'activeTasks',
                    'selectedTask',
                    'departments',
                    'teams',
                    'taskCounts',
                    'ongoing'
                ));

            /* ========================= EXECUTIVE ========================= */
            case User::ROLE_EXECUTIVES:
                return view('dashboards.executive.index', compact('user'));

            /* ========================= VISITOR ========================= */
            case User::ROLE_VISITOR:
                return view('dashboards.visitor', compact('user'));

            /* ========================= EMPLOYEES ========================= */
            case User::ROLE_HR:
            case User::ROLE_ACCOUNTING:
            case User::ROLE_PROJECT_MANAGER:
            case User::ROLE_NORMAL_EMPLOYEE:
            default:

                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
                    ->orderBy('due_date')
                    ->get();

                $activeTasks = $allTasks->filter(function ($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });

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

                /* ===== SUMMARY (checklist progress) ===== */
                $totalItems = 0;
                $completedItems = 0;
                $percent = 0;

                if ($selectedTask && $selectedTask->items->count() > 0) {
                    $totalItems = $selectedTask->items->count();
                    $completedItems = $selectedTask->items->where('is_completed', true)->count();
                    $percent = round(($completedItems / $totalItems) * 100);
                }

                $summary = [
                    'task_count'      => $activeTasks->count(),
                    'total_items'     => $totalItems,
                    'completed_items' => $completedItems,
                    'percent'         => $percent,
                ];

                /* ✅ DASHBOARD COUNTS (FOR YOUR CARDS) */
                $taskCounts = Task::where('assigned_to_id', $user->id)
                    ->selectRaw("
                        COUNT(*) as total,
                        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                        SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress,
                        SUM(CASE WHEN status = 'in_review' THEN 1 ELSE 0 END) as in_review,
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                    ")
                    ->first();

                $ongoing = (int)($taskCounts->pending ?? 0)
                    + (int)($taskCounts->in_progress ?? 0)
                    + (int)($taskCounts->in_review ?? 0);

                return view('dashboards.employee.index', [
                    'user'         => $user,
                    'tasks'        => $activeTasks,
                    'activeTasks'  => $activeTasks,
                    'selectedTask' => $selectedTask,
                    'summary'      => $summary,

                    // ✅ for dashboard cards
                    'taskCounts'   => $taskCounts,
                    'ongoing'      => $ongoing,
                ]);
        }
    }
}
