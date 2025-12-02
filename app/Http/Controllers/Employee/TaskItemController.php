<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\TaskItem;
use App\Services\TaskService;
use Illuminate\Support\Facades\Auth;

class TaskItemController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function toggle(TaskItem $item)
    {
        $task = $item->task;

        // Security: make sure task is assigned to current employee
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'You are not allowed to modify this task.');
        }

        // toggle checkbox
        $item->is_completed = ! $item->is_completed;
        $item->save();

        // recalc task progress based on checklist
        $this->taskService->recalcTaskProgress($task);

        // recalc project progress after task progress/status changes
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Task updated.');
    }
}
