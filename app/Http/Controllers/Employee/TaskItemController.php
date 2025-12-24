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

    /**
     * ============================
     * TOGGLE CHECKLIST ITEM (EMPLOYEE)
     * ============================
     */
    public function toggle(TaskItem $item)
    {
        // ✅ Load task with project relationship
        $item->load('task.project');
        $task = $item->task;

        // 🔐 Security - Verify ownership
        if ((int) $task->assigned_to_id !== (int) auth()->id()) {
            abort(403, 'Unauthorized to modify this task item.');
        }

        // 🔒 Only allow editing active tasks
        if (! in_array($task->status, ['in_progress', 'reopened', 'reassigned'])) {
            return back()->with('error', 'Cannot modify items in current task status.');
        }

        // ✅ Toggle item completion
        $item->update([
            'is_completed' => ! $item->is_completed,
        ]);

        // 🔁 Recalculate task progress
        $this->taskService->recalcTaskProgress($task);

        // 🔁 Recalculate project progress
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        // ✅ Success message
        $message = $item->is_completed 
            ? '✅ Checklist item completed!' 
            : '⬜ Checklist item unchecked.';

        return back()->with('success', $message);
    }
}