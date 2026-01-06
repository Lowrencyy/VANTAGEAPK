<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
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
     * TOGGLE CHECKLIST ITEM (EMPLOYEE)
     * ============================
     */
    public function toggle(Request $request, TaskItem $item)
    {
        // ✅ Ensure relations loaded
        $item->loadMissing(['task.project', 'task.items']);

        // ✅ Security: employee can only toggle items of tasks assigned to them
        abort_if(!$item->task || $item->task->assigned_to_id !== auth()->id(), 403);

        // ✅ Normalize status (handles "in progress" vs "in_progress")
        $statusKey = strtolower(trim($item->task->status ?? ''));
        $statusKey = str_replace(' ', '_', $statusKey);

        // ✅ Optional: lock if task not in allowed states
        if (!in_array($statusKey, ['in_progress', 'reassigned', 'reopened'])) {

            // ✅ If normal submit, wag JSON page — balik lang
            if (!$request->wantsJson() && !$request->ajax()) {
                return back()->with('error', 'You must accept the task first.');
            }

            return response()->json([
                'success' => false,
                'message' => 'You must accept the task first.',
            ], 422);
        }

        // ✅ Toggle
        $item->is_completed = !$item->is_completed;
        $item->save();

        // ✅ Persist progress (IMPORTANT)
        $this->taskService->recalcTaskProgress($item->task);
        if ($item->task->project) {
            $this->taskService->recalcProjectProgress($item->task->project);
        }

        // ✅ Reload counts for UI
        $task = $item->task()->with('items')->first();
        $total = $task->items->count();
        $completed = $task->items->where('is_completed', true)->count();
        $progress = $total > 0 ? round(($completed / $total) * 100) : 0;

        // ✅ AJAX -> JSON
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'is_completed' => (bool) $item->is_completed,
                'completed_items' => $completed,
                'total_items' => $total,
                'progress' => $progress,
            ]);
        }

        // ✅ Normal submit -> redirect back (NEVER show JSON page)
        return back()->with('success', 'Checklist updated.');
    }
}
