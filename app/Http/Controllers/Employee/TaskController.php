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
        // default: first task in the list
        $selectedTaskId = $activeTasks->first()->id;
    }

    $selectedTask = $activeTasks->firstWhere('id', $selectedTaskId);

    // ✅ DITO LANG tayo maglo-load ng checklist items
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

    // Kung may iba ka pang gamit sa $tasks sa view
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
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'You are not allowed to modify this task.');
        }

        if ($task->status !== 'pending') {
            return back()->with('info', 'Only pending tasks can be accepted.');
        }

        $task->status   = 'in_progress';
        $task->progress = $task->progress ?? 0;
        $task->save();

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

        // Optional: make sure checklist progress is updated using TaskService
        $this->taskService->recalcTaskProgress($task);

        // Move to in_review for PM/Exec
        $task->refresh(); // reload latest progress/status
        $task->status = 'in_review';
        $task->save();

        // Project progress still only counts 'completed', so no change here yet
        return back()->with('success', 'Task submitted for review.');
    }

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

    // Update status
    $task->status = $request->status;

    // When switching to in_progress, ensure progress starts from 0
    if ($request->status === 'in_progress' && $task->progress === null) {
        $task->progress = 0;
    }

    $task->save();

    return back()->with('success', 'Task status updated.');
}
}
