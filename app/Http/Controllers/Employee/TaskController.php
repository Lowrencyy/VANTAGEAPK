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
     * Employee dashboard: My Tasks Today card + checklist
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $baseQuery = Task::with(['project', 'assignedTo', 'createdBy'])
            ->where('assigned_to_id', $user->id)
            ->orderByRaw("FIELD(status, 'pending','in_progress','in_review','completed')")
            ->orderBy('due_date')
            ->orderBy('created_at', 'desc');

        $activeTasks = $baseQuery->get();

        // Selected task via ?task_id=...
        $selectedTaskId = $request->query('task_id');

        if (!$selectedTaskId && $activeTasks->isNotEmpty()) {
            $selectedTaskId = $activeTasks->first()->id;
        }

        $selectedTask = $activeTasks->firstWhere('id', $selectedTaskId);

        // ✅ load checklist only for selected task
        if ($selectedTask) {
            $selectedTask->loadMissing('items');

            $totalItems     = $selectedTask->items->count();
            $completedItems = $selectedTask->items->where('is_completed', true)->count();
        } else {
            $totalItems     = 0;
            $completedItems = 0;
        }

        $percent = $totalItems > 0
            ? (int) round(($completedItems / $totalItems) * 100)
            : 0;

        $summary = [
            'completed_items' => $completedItems,
            'total_items'     => $totalItems,
            'percent'         => $percent,
            'task_count'      => $activeTasks->count(),
        ];

        $tasks = $activeTasks;

        return view('dashboards.employee.index', [
            'tasks'        => $tasks,
            'activeTasks'  => $activeTasks,
            'selectedTask' => $selectedTask,
            'summary'      => $summary,
        ]);
    }

    /**
     * Employee accepts a task → pending → in_progress
     * Route: POST /employee/tasks/{task}/accept
     * Name: employee.tasks.accept
     */
    public function accept(Task $task)
    {
        // safety: only assigned employee can accept
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'You are not allowed to modify this task.');
        }

        if ($task->status !== 'pending') {
            return back()->with('info', 'Only pending tasks can be accepted.');
        }

        $task->status = 'in_progress';

        // ✅ save accepted date once
        if (!$task->accepted_at) {
            $task->accepted_at = now();
        }

        // ✅ optional: you can also treat accept as "start"
        if (!$task->started_at) {
            $task->started_at = now();
        }

        $task->progress = $task->progress ?? 0;
        $task->save();

        // optional: update project progress stats
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Task accepted. You can now work on the checklist.');
    }

    /**
     * Employee marks task as finished → in_progress → in_review
     * Route: POST /employee/tasks/{task}/finish
     * Name: employee.tasks.finish
     */
  public function finish(Task $task)
{
    if ($task->assigned_to_id !== Auth::id()) {
        abort(403, 'You are not allowed to modify this task.');
    }

    if ($task->status !== 'in_progress') {
        return back()->with('info', 'You can only finish tasks that are in progress.');
    }

    $this->taskService->recalcTaskProgress($task);

    // ✅ set finished_at once
    if (!$task->finished_at) {
        $task->finished_at = now();
    }

    $task->status = 'in_review';
    $task->save();

    return back()->with('success', 'Task submitted for review.');
}


    /**
     * Optional manual status update (employee side)
     */
    public function updateStatus(Request $request, Task $task)
    {
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,in_review,completed',
        ]);

        // Employees cannot manually set completed
        if ($request->status === 'completed') {
            return back()->with('error', 'Only PM/Executive can mark tasks as completed.');
        }

        $task->status = $request->status;

        // if moved to in_progress and no progress yet
        if ($request->status === 'in_progress' && $task->progress === null) {
            $task->progress = 0;
        }

        $task->save();

        return back()->with('success', 'Task status updated.');
    }

    // employee finished task

    
}
