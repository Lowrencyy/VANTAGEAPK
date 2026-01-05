<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskItem;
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
     * TASK DASHBOARD - Card View
     */
    public function taskDashboard(Request $request)
    {
        $user = Auth::user();

        $tasks = Task::where('assigned_to_id', $user->id)
            ->with(['project', 'createdBy', 'items'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(12);

        return view('dashboards.employee.employeetasksindex', compact('tasks'));
    }

    /**
     * SHOW TASK DETAIL
     */
    public function show(Task $task)
    {
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'You do not have permission to view this task.');
        }

        $task->load(['project', 'createdBy', 'items']);

        return view('dashboards.employee.employeetasksshow', compact('task'));
    }

    /**
     * ✅ TOGGLE CHECKLIST ITEM (NEW)
     */
    public function toggleItem(Request $request, TaskItem $item)
    {
        // Make sure employee can only update their own task items
        $item->loadMissing('task'); // ensure task is loaded

        if (!$item->task || $item->task->assigned_to_id !== Auth::id()) {
            abort(403, 'You do not have permission to update this item.');
        }

        $item->is_completed = ! $item->is_completed;
        $item->save();

        // Optional: recalc progress
        $this->taskService->recalcTaskProgress($item->task);
        if ($item->task->project) {
            $this->taskService->recalcProjectProgress($item->task->project);
        }

        return response()->json([
            'success' => true,
            'is_completed' => (bool) $item->is_completed,
        ]);
    }

    /**
     * ACCEPT TASK
     */
    public function accept(Task $task)
    {
        abort_if($task->assigned_to_id !== Auth::id(), 403);

        if (!in_array($task->status, ['pending', 'reassigned', 'reopened'])) {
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
