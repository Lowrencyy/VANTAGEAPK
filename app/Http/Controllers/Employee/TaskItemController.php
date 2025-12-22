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
        // 🔄 Always load fresh task relation
        $item->load('task.project');
        $task = $item->task;

        // 🔐 Security: task must be assigned to this employee
        if ((int) $task->assigned_to_id !== (int) Auth::id()) {
            abort(403, 'You are not allowed to modify this task.');
        }

        // 🚫 Employee can ONLY update checklist if task is active
        if (! in_array($task->status, ['in_progress', 'reopened'])) {
            return back()->with(
                'info',
                'You must accept the task first before updating the checklist.'
            );
        }

        // ✅ Toggle checklist item
        $item->update([
            'is_completed' => ! $item->is_completed,
        ]);

        // 🔁 Recalculate task progress
        $this->taskService->recalcTaskProgress($task);

        // 🔁 Recalculate project progress
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Checklist updated.');
    }
}
