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
        return 'required|in:pending,in_progress,in_review,completed,reassigned,reopened';
    }

    // ============================
    // CREATE TASK
    // ============================
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'assigned_to_id' => 'required|exists:users,id',
            'priority'       => 'nullable|in:not_priority,priority,urgent',
            'due_date'       => 'nullable|date',
            'checklist_items'=> 'nullable|array',
        ]);

        $task = $project->tasks()->create([
            'title'          => $request->title,
            'description'    => $request->description,
            'assigned_to_id' => $request->assigned_to_id,
            'created_by'     => auth()->id(),
            'priority'       => $request->priority ?? 'not_priority',
            'due_date'       => $request->due_date,
            'status'         => 'pending',
            'progress'       => 0,
        ]);

        foreach ($request->checklist_items ?? [] as $title) {
            if (trim($title)) {
                $task->items()->create([
                    'title' => $title,
                    'is_completed' => false,
                ]);
            }
        }

        $this->taskService->recalcProjectProgress($project);

        return $this->redirectToProjectShow($project)
            ->with('success', 'Task created and assigned.');
    }

    // ============================
    // UPDATE TASK (REASSIGN SAFE)
    // ============================
    public function update(Request $request, Task $task)
    {
      $request->validate([
    'title'          => 'required|string|max:255',
    'description'    => 'nullable|string',
    'assigned_to_id' => 'nullable|exists:users,id', // ✅ CHANGE to nullable
    'priority'       => 'nullable|in:not_priority,priority,urgent',
    'due_date'       => 'nullable|date',
    'status'         => 'nullable|in:pending,not_started,in_progress,in_review,completed,reassigned,reopened',
    'reassignment_notes' => 'nullable|string|max:1000', // ✅ ADD THIS
    'update_checklist' => 'nullable|array',
    'checklist_completed' => 'nullable|array',
    'new_checklist' => 'nullable|array',
]);

    $oldAssignee = $task->assigned_to_id;
$newAssignee = $request->assigned_to_id ? (int) $request->assigned_to_id : null; // ✅ NULLABLE

$data = [
    'title'       => $request->title,
    'description' => $request->description,
    'priority'    => $request->priority,
    'due_date'    => $request->due_date,
];

// 🔁 REAL reassignment (if assignee actually changed)
if ($oldAssignee != $newAssignee && $task->status !== 'pending') {
    $data['assigned_to_id']   = $newAssignee;
    $data['previous_owner_id']= $oldAssignee;
    $data['reassigned_by_id'] = auth()->id();
    $data['reassigned_at']    = now();
    $data['status']           = 'reassigned';
    $data['reassignment_notes'] = $request->reassignment_notes; // ✅ ADD THIS
} else {
    $data['assigned_to_id'] = $newAssignee;
    
    if ($request->has('status') && $request->status !== $task->status) {
        $data['status'] = $request->status;
    }
}

        $task->update($data);

        // ✅ UPDATE EXISTING CHECKLIST ITEMS
        if ($request->has('update_checklist')) {
            foreach ($request->update_checklist as $itemId => $title) {
                $item = TaskItem::find($itemId);
                if ($item && $item->task_id === $task->id) {
                    $item->update([
                        'title' => $title,
                        'is_completed' => isset($request->checklist_completed[$itemId])
                    ]);
                }
            }
        }

        // ✅ ADD NEW CHECKLIST ITEMS
        if ($request->has('new_checklist')) {
            foreach ($request->new_checklist as $title) {
                if (trim($title)) {
                    $task->items()->create([
                        'title' => $title,
                        'is_completed' => false,
                    ]);
                }
            }
        }

        $this->taskService->recalcTaskProgress($task);
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return $this->redirectToProjectShow($task->project)
            ->with('success', 'Task updated.');
    }

    // ============================
    // UPDATE STATUS (ADMIN SIDE)
    // ============================
    public function updateStatus(Request $request, Task $task)
    {
        $request->validate(['status' => $this->taskStatusRules()]);

        $task->status = $request->status;

        if ($request->status === 'in_progress' && !$task->started_at) {
            $task->started_at = now();
        }

        if ($request->status === 'completed') {
            $task->progress = 100;
        }

        $task->save();

        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Task status updated.');
    }

    // ============================
    // APPROVE
    // ============================
    public function approve(Task $task)
    {
        if ($task->status !== 'in_review') {
            return back()->with('error', 'Only tasks in review can be approved.');
        }

        $task->update([
            'status'      => 'completed',
            'progress'    => 100,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $this->taskService->recalcProjectProgress($task->project);

        return back()->with('success', 'Task approved.');
    }

    // ============================
    // REOPEN
    // ============================
public function reopen(Task $task)
{
    if ($task->status !== 'completed') {
        return back()->with('error', 'Only completed tasks can be reopened.');
    }

    $task->update([
        'status'         => 'reopened',
        'reopened_by_id' => auth()->id(),
        'reopened_at'    => now(),
        'reopen_notes'   => request('reopen_notes'), // ✅ ADD THIS
        'progress'       => max(0, $task->progress - 20),
    ]);

    return back()->with('success', 'Task reopened.');
}
    // ============================
    // DELETE TASK
    // ============================
    public function destroy(Task $task)
    {
        $project = $task->project;

        // Delete checklist items first
        $task->items()->delete();

        // Delete task
        $task->delete();

        // Recalculate project progress
        if ($project) {
            $this->taskService->recalcProjectProgress($project);
        }

        return $this->redirectToProjectShow($project)
            ->with('success', 'Task deleted successfully.');
    }

    // ============================
    // REDIRECT HELPER
    // ============================
    private function redirectToProjectShow(Project $project)
    {
        return match (auth()->user()->role) {
            'PROJECT_MANAGER' => redirect()->route('pm.projects.show', $project),
            'EXECUTIVES'      => redirect()->route('executive.projects.show', $project),
            default           => redirect()->route('admin.projects.show', $project),
        };
    }
}