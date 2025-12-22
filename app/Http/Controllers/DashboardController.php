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

                // 🔥 GET ALL TASKS ASSIGNED TO EMPLOYEE (NO EAGER LOADING)
                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'priority', 'not_priority')")
                    ->orderBy('due_date')
                    ->get();

                // ✅ ACTIVE TASKS = All tasks EXCEPT completed and in_review
                $activeTasks = $allTasks->filter(function($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });
                
                // 🔥 Check if user selected a specific task via dropdown
                $taskId = request('task_id');
                if ($taskId) {
                    $selectedTask = $allTasks->firstWhere('id', $taskId);
                } else {
                    // Default: First task with pending, reassigned, or reopened status
                    $selectedTask = $activeTasks->whereIn('status', ['pending', 'reassigned', 'reopened'])->first()
                        ?? $activeTasks->first();
                }
                
                // 🔥 CALCULATE SUMMARY
                if ($selectedTask) {
                    // Load items relationship if it exists
                    try {
                        $selectedTask->load('items');
                        $totalItems = $selectedTask->items->count();
                        $completedItems = $selectedTask->items->where('is_completed', true)->count();
                        $percent = $totalItems > 0 ? round(($completedItems / $totalItems) * 100) : 0;
                    } catch (\Exception $e) {
                        $totalItems = 0;
                        $completedItems = 0;
                        $percent = 0;
                    }
                } else {
                    $totalItems = 0;
                    $completedItems = 0;
                    $percent = 0;
                }

                $summary = [
                    'task_count' => $activeTasks->count(),
                    'total_items' => $totalItems,
                    'completed_items' => $completedItems,
                    'percent' => $percent,
                ];

                return view('dashboards.employee.index', [
                    'user'  => $user,
                    'tasks' => $activeTasks,
                    'activeTasks' => $activeTasks,
                    'selectedTask' => $selectedTask,
                    'summary' => $summary,
                ]);
        }
    }
}