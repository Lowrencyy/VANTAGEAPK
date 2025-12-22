<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**
     * EMPLOYEE DASHBOARD
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $activeTasks = Task::with([
                'project',
                'previousOwner',
                'reassignedBy',
                'reopenedBy'
            ])
            ->where('assigned_to_id', $user->id)
            ->whereNotIn('status', ['completed', 'in_review'])
            ->orderByRaw("FIELD(status,'reassigned','pending','reopened','in_progress')")
            ->orderBy('due_date')
            ->orderByDesc('created_at')
            ->get();

        $selectedTaskId = $request->query('task_id');
        $selectedTask   = $activeTasks->firstWhere('id', $selectedTaskId)
            ?? $activeTasks->first();

        if ($selectedTask) {
            $selectedTask->load('items');
            $totalItems     = $selectedTask->items->count();
            $completedItems = $selectedTask->items->where('is_completed', true)->count();
        } else {
            $totalItems = $completedItems = 0;
        }

        $percent = $totalItems > 0
            ? round(($completedItems / $totalItems) * 100)
            : 0;

        return view('dashboards.employee.index', [
            'activeTasks'  => $activeTasks,
            'selectedTask' => $selectedTask,
            'summary'      => [
                'completed_items' => $completedItems,
                'total_items'     => $totalItems,
                'percent'         => $percent,
                'task_count'      => $activeTasks->count(),
            ],
        ]);
    }

    /**
     * ACCEPT TASK
     */
    public function accept(Task $task)
    {
        abort_if($task->assigned_to_id !== Auth::id(), 403);

        if (!in_array($task->status, ['pending','reassigned','reopened'])) {
            return back()->with('info', 'Task cannot be accepted.');
        }

        $task->update([
            'status'      => 'in_progress',
            'accepted_at' => $task->accepted_at ?? now(),
            'started_at'  => $task->started_at ?? now(),
            'progress'    => $task->progress ?? 0,
        ]);

        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return redirect()
            ->route('dashboard', ['task_id' => $task->id])
            ->with('success', 'Task accepted.');
    }

    /**
     * FINISH TASK
     */
    public function finish(Task $task)
    {
        abort_if($task->assigned_to_id !== Auth::id(), 403);

        if ($task->status !== 'in_progress') {
            return back()->with('info', 'Only in-progress tasks can be finished.');
        }

        $this->taskService->recalcTaskProgress($task);

        $task->update([
            'status'      => 'in_review',
            'finished_at' => now(),
        ]);

        return back()->with('success', 'Task submitted for review.');
    }
}
