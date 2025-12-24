<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {

            
            case User::ROLE_ADMIN:
                $projects = Project::with(['tasks', 'manager'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(12);
                
                $projectManagers = User::whereIn('role', ['ADMIN', 'EXECUTIVES', 'PROJECT_MANAGER'])
                    ->orderBy('name')
                    ->get();
                
                return view('dashboards.admin', compact('user', 'projects', 'projectManagers'));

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

                $allTasks = Task::where('assigned_to_id', $user->id)
                    ->orderByRaw("FIELD(priority, 'urgent', 'priority', 'not_priority')")
                    ->orderBy('due_date')
                    ->get();

                $activeTasks = $allTasks->filter(function($task) {
                    return !in_array($task->status, ['completed', 'in_review']);
                });
                
                // ✅ FIXED - Load task with items relationship from database
                $taskId = request('task_id');
                $selectedTask = null;
                
                if ($taskId) {
                    // ✅ Load fresh from DB with items relationship
                    $selectedTask = Task::with('items')
                        ->where('assigned_to_id', $user->id)
                        ->find($taskId);
                } else {
                    // Get first pending/reassigned/reopened task
                    $firstTask = $activeTasks->whereIn('status', ['pending', 'reassigned', 'reopened'])->first()
                        ?? $activeTasks->first();
                    
                    if ($firstTask) {
                        // ✅ Load fresh from DB with items relationship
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