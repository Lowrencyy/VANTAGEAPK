<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskItem;
use App\Services\TaskService;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    public function __construct(protected TaskService $taskService) {}

    private function taskStatusRules(): string
    {
        // ✅ urgent is PRIORITY, not STATUS
        return 'required|in:pending,not_started,in_progress,in_review,completed,reopened';
    }

    private function syncApproval(Task $task, string $status): void
    {
        if ($status === 'completed') {
            $task->forceFill([
                'approved_by' => $task->approved_by ?? auth()->id(),
                'approved_at' => $task->approved_at ?? now(),
                'progress'    => 100,
            ])->save();

            return;
        }

        // optional: clear when not completed
        if ($task->approved_by) {
            $task->forceFill([
                'approved_by' => null,
                'approved_at' => null,
            ])->save();
        }
    }

    // ============================
    // STORE NEW TASK
    // ============================
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'assigned_to_id'    => 'nullable|exists:users,id',
            'priority'          => 'nullable|in:not_priority,priority,urgent',
            'due_date'          => 'nullable|date',
            'status'            => $this->taskStatusRules(),
            'checklist_items'   => 'nullable|array',
            'checklist_items.*' => 'nullable|string|max:255',
        ]);

        $task = $project->tasks()->create([
            'title'          => $request->title,
            'description'    => $request->description,
            'assigned_to_id' => $request->assigned_to_id,
            'created_by'     => auth()->id(),               // ✅ Assigned by
            'priority'       => $request->priority,
            'due_date'       => $request->due_date,
            'status'         => $request->status ?? 'pending',
            'progress'       => 0,
        ]);

        // checklist items
        foreach (($request->checklist_items ?? []) as $title) {
            if (trim((string) $title) !== '') {
                $task->items()->create(['title' => $title, 'is_completed' => false]);
            }
        }

        $this->taskService->recalcTaskProgress($task);
        $this->taskService->recalcProjectProgress($project);

       return $this->redirectToProjectShow($project)
    ->with('success', 'Task created successfully.');

    }

    // ============================
    // DELETE TASK
    // ============================
    public function destroy(Task $task)
    {
        $project = $task->project;
        $task->delete();

        if ($project) $this->taskService->recalcProjectProgress($project);

      return $this->redirectToProjectShow($project)
    ->with('success', 'Task deleted successfully.');

    }

    // ============================
    // UPDATE STATUS ONLY
    // ============================
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => $this->taskStatusRules()]);

        $task->status = $request->status;

        // ✅ Set started_at kapag first time naging in_progress
if ($request->status === 'in_progress' && !$task->started_at) {
    $task->started_at = now();
}

// optional: pag binalik sa pending/not_started, i-clear started_at
if (in_array($request->status, ['pending', 'not_started']) && $task->started_at) {
    $task->started_at = null;
}


        if (in_array($request->status, ['pending', 'not_started'])) {
            $task->progress = 0;
        }

        if ($request->status === 'completed') {
            $task->progress = 100;
        }

        $task->save();
        $this->syncApproval($task, $request->status);

        if ($task->project) $this->taskService->recalcProjectProgress($task->project);

      return $this->redirectToProjectShow($task->project)
    ->with('success', 'Task status updated.');

    }

    // ============================
    // UPDATE TASK DETAILS + CHECKLIST
    // ============================
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'assigned_to_id' => 'nullable|exists:users,id',
            'priority'       => 'nullable|in:not_priority,priority,urgent',
            'due_date'       => 'nullable|date',
            'status'         => $this->taskStatusRules(),
        ]);

        $task->update([
            'title'          => $request->title,
            'description'    => $request->description,
            'assigned_to_id' => $request->assigned_to_id,
            'priority'       => $request->priority,
            'due_date'       => $request->due_date,
            'status'         => $request->status,
        ]);

       $this->syncApproval($task, $request->status);

// ✅ UPDATE CHECKLIST CHECK/UNCHECK (toggle works)
foreach (($request->checklist_completed ?? []) as $itemId => $val) {
    TaskItem::whereKey($itemId)
        ->where('task_id', $task->id)
        ->update(['is_completed' => (int)$val]); // 0 or 1
}

// update existing checklist
foreach (($request->update_checklist ?? []) as $itemId => $title) {
    TaskItem::whereKey($itemId)->update(['title' => $title]);
}

        $this->taskService->recalcTaskProgress($task);
        if ($task->project) $this->taskService->recalcProjectProgress($task->project);

      return $this->redirectToProjectShow($task->project)
    ->with('success', 'Task updated successfully!');

    }

    // ============================
    // APPROVE TASK (Admin)
    // ============================
    public function approve(Task $task)
    {
        $task->update([
            'status'      => 'completed',
            'progress'    => 100,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($task->project) $this->taskService->recalcProjectProgress($task->project);

      return $this->redirectToProjectShow($task->project)
    ->with('success', 'Task approved and marked as completed!');

    }

    private function redirectToProjectShow(Project $project)
{
    $role = auth()->user()->role;

    $route = match ($role) {
        'PROJECT_MANAGER' => 'pm.projects.show',
        'EXECUTIVES'      => 'executive.projects.show',
        default           => 'admin.projects.show',
    };

    return redirect()->route($route, $project);
}

}
