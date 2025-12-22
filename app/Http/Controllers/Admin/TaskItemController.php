<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskItem;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskItemController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    /**
     * ============================
     * ADD CHECKLIST ITEM (ADMIN / PM / EXEC)
     * ============================
     */
    public function store(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $maxOrder = $task->items()->max('sort_order') ?? 0;

        // 💾 Save current status before adding item
        $originalStatus = $task->status;

        $task->items()->create([
            'title'        => $data['title'],
            'sort_order'   => $maxOrder + 1,
            'is_completed' => false,
        ]);

        // 🔄 Recalculate
        $this->taskService->recalcTaskProgress($task);
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        // 🔒 PRESERVE original status
        $task->refresh();
        if ($task->status !== $originalStatus) {
            $task->update(['status' => $originalStatus]);
        }

        return back()->with('success', 'Checklist item added.');
    }

    /**
     * ============================
     * DELETE CHECKLIST ITEM
     * ============================
     */
    public function destroy(TaskItem $item)
    {
        $task = $item->task;

        // 💾 Save current status before deleting
        $originalStatus = $task->status;

        $item->delete();

        // 🔄 Recalculate
        $this->taskService->recalcTaskProgress($task);
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        // 🔒 PRESERVE original status
        $task->refresh();
        if ($task->status !== $originalStatus) {
            $task->update(['status' => $originalStatus]);
        }

        return back()->with('success', 'Checklist item removed.');
    }

    /**
     * ============================
     * TOGGLE CHECKLIST (ADMIN / PM / EXEC)
     * ============================
     */
   public function toggle(TaskItem $item)
{
    $task = $item->task;

    // 💾 Save current status
    $originalStatus = $task->status;

    // Toggle the item
    $item->is_completed = ! $item->is_completed;
    $item->save();

    // 🔄 Recalculate progress
    $this->taskService->recalcTaskProgress($task);

    if ($task->project) {
        $this->taskService->recalcProjectProgress($task->project);
    }

    // ✅ AUTO-ACCEPT if Admin/PM unchecks a reassigned/reopened task
    if (in_array($originalStatus, ['reassigned', 'reopened']) && !$item->is_completed) {
        // Admin/PM is working on the task, so auto-accept it
        $task->update(['status' => 'in_progress']);
    } else {
        // Preserve original status for other cases
        $task->refresh();
        if ($task->status !== $originalStatus) {
            $task->update(['status' => $originalStatus]);
        }
    }

    return back()->with('success', 'Checklist updated.');
}
}