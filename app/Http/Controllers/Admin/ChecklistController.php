<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskItem;
use App\Services\TaskService;

class ChecklistController extends Controller
{
    public function __construct(
        protected TaskService $taskService
    ) {}

    public function toggle(TaskItem $item)
    {
        $task = $item->task;

        // ✅ TOGGLE DIRECTLY
        $item->update([
            'is_completed' => ! $item->is_completed,
        ]);

        // 🔁 Recalculate progress
        $this->taskService->recalcTaskProgress($task);

        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Checklist updated.');
    }
}
