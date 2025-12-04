<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    /**ad
     * Store a new task under a project.
     */
  public function store(Request $request, Project $project)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'assigned_to_id' => 'nullable|exists:users,id',
        'priority' => 'nullable|string',
        'due_date' => 'nullable|date',
        'checklist_items' => 'nullable|array',
        'checklist_items.*' => 'nullable|string|max:255'
    ]);

    // Create task
    $task = $project->tasks()->create([
        'title' => $request->title,
        'description' => $request->description,
        'assigned_to_id' => $request->assigned_to_id,
        'priority' => $request->priority,
        'due_date' => $request->due_date,
        'status' => 'pending',
        'progress' => 0,
    ]);

    // Save checklist items if any
    if ($request->has('checklist_items')) {
        foreach ($request->checklist_items as $itemTitle) {
            if ($itemTitle && trim($itemTitle) !== '') {
                $task->items()->create([
                    'title' => $itemTitle,
                    'is_completed' => false,
                ]);
            }
        }
    }

    // Recalculate progress
    app(\App\Services\TaskService::class)->recalcTaskProgress($task);
    app(\App\Services\TaskService::class)->recalcProjectProgress($project);

    return back()->with('success', 'Task created successfully with checklist.');
}

    /**
     * Delete a task.
     */
    public function destroy(Task $task)
    {
        $project = $task->project;

        $task->delete();

        if ($project) {
            $this->taskService->recalcProjectProgress($project);
        }

        return back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Update task status (dropdown sa UI).
     *
     * Admin / PM can:
     *  - move pending -> in_progress
     *  - in_progress -> in_review / completed
     *  - in_review -> in_progress (reopen) or completed
     */
    public function updateStatus(Request $request, Task $task)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,in_review,completed'],
        ]);

        $newStatus = $data['status'];

        $task->status = $newStatus;

        // Optional smart rules for progress:
        if ($newStatus === 'completed') {
            // if admin marks completed, force 100%
            $task->progress = 100;
        } elseif ($newStatus === 'pending') {
            // if they revert fully, reset progress
            $task->progress = 0;
        }
        // if in_progress or in_review → leave progress as-is

        $task->save();

        // Recalc project progress (only 'completed' tasks are counted)
        if ($task->project) {
            $this->taskService->recalcProjectProgress($task->project);
        }

        return back()->with('success', 'Task status updated.');
    }


    // task update 

    public function update(Request $request, Task $task)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'priority' => 'nullable|string',
        'due_date' => 'nullable|date',
    ]);

    // Update main task fields
    $task->update([
        'title' => $request->title,
        'description' => $request->description,
        'priority' => $request->priority,
        'due_date' => $request->due_date,
         'assigned_to_id' => $request->assigned_to_id ?? $task->assigned_to_id,
    ]);

    // Update existing checklist items
    if ($request->has('update_checklist')) {
        foreach ($request->update_checklist as $itemId => $title) {
            \App\Models\TaskItem::where('id', $itemId)->update([
                'title' => $title,
            ]);
        }
    }

    // Add new checklist items
    if ($request->has('new_checklist')) {
        foreach ($request->new_checklist as $title) {
            if (trim($title) !== '') {
                \App\Models\TaskItem::create([
                    'task_id' => $task->id,
                    'title' => $title,
                ]);
            }
        }
    }

    return back()->with('success', 'Task updated successfully!');
}

}
