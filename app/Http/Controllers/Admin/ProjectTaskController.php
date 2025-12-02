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

        // NEW: RECALC PROGRESS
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

        // NEW: RECALC PROGRESS
        if ($project) {
            $this->taskService->recalcProjectProgress($project);
        }

        return back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Update task status (dropdown sa UI).
     */
    public function updateStatus(Request $request, Task $task)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->status = $data['status'];

        // OPTIONAL: auto-progress set 100%
        if ($task->status === 'completed') {
            $task->progress = 100;
        }

        $task->save();

        // NEW: RECALC PROGRESS
        $this->taskService->recalcProjectProgress($task->project);

        return back()->with('success', 'Task status updated.');
    }
}
