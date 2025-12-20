<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {

            case User::ROLE_ADMIN:
                return view('dashboards.admin', compact('user'));

            case User::ROLE_EXECUTIVES:
                return view('dashboards.executives', compact('user'));

            case User::ROLE_HR:
                return view('dashboards.hr', compact('user'));

            case User::ROLE_ACCOUNTING:
                return view('dashboards.accounting', compact('user'));

            case User::ROLE_PROJECT_MANAGER:
                return view('dashboards.project_manager', compact('user'));

            case User::ROLE_VISITOR:
                return view('dashboards.visitor', compact('user'));

                case User::ROLE_NORMAL_EMPLOYEE:
default:

    // 🔥 GET ALL TASKS ASSIGNED TO EMPLOYEE
    $allTasks = Task::with(['project', 'items'])
        ->where('assigned_to_id', $user->id)
        ->orderByRaw("FIELD(priority, 'urgent', 'priority', 'not_priority')")
        ->orderBy('due_date')
        ->get();

    // 🔥 FILTER FOR ONLY URGENT TASKS (for dropdown display)
    $urgentTasks = $allTasks->where('priority', 'urgent');

    // 🔥 USE ONLY URGENT TASKS FOR DROPDOWN
    // If no urgent tasks, show message instead of all tasks
    $activeTasks = $urgentTasks->isNotEmpty() ? $urgentTasks : collect();
    
    // 🔥 Check if user selected a specific task via dropdown
    $taskId = request('task_id');
    if ($taskId) {
        $selectedTask = $urgentTasks->firstWhere('id', $taskId);
    } else {
        $selectedTask = $urgentTasks->first(); // First urgent task as default
    }
    
    // 🔥 CALCULATE SUMMARY
    if ($selectedTask && $selectedTask->items) {
        $totalItems = $selectedTask->items->count();
        $completedItems = $selectedTask->items->where('is_completed', true)->count();
        $percent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
    } else {
        $totalItems = 0;
        $completedItems = 0;
        $percent = 0;
    }

    $summary = [
        'task_count' => $urgentTasks->count(), // Count of urgent tasks only
        'total_items' => $totalItems,
        'completed_items' => $completedItems,
        'percent' => $percent,
    ];

    return view('dashboards.employee.index', [
        'user'  => $user,
        'tasks' => $urgentTasks, // Only urgent tasks
        'activeTasks' => $activeTasks, // Only urgent tasks for dropdown
        'selectedTask' => $selectedTask,
        'summary' => $summary,
    ]);
        }
    }
}
