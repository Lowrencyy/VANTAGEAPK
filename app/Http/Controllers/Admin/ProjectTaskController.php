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

    /**
     * Store a new task under a project.
     */
    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'title'          => ['required', 'string', 'max:255'],
            'description'    => ['nullable', 'string'],
            'priority'       => ['nullable', 'in:low,medium,high,urgent'],
            'due_date'       => ['nullable', 'date'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
        ]);

        $data['project_id']     = $project->id;
        $data['created_by_id']  = auth()->id();
        $data['status']         = 'pending';
        $data['progress']       = 0;

        Task::create($data);

        // Recalculate project progress (will still be 0, but safe for future rules)
        $this->taskService->recalcProjectProgress($project);

        return redirect()
            ->route('admin.projects.show', $project)
            ->with('success', 'Task created successfully.');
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
}
