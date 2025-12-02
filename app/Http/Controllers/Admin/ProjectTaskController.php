<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class ProjectTaskController extends Controller
{
    /**
     * Store a new task under a project.
     * Route: POST /admin/projects/{project}/tasks
     * Name: admin.projects.tasks.store
     */
   public function store(Request $request, Project $project)
{
    $data = $request->validate([
        'title'          => ['required', 'string', 'max:255'],
        'description'    => ['nullable', 'string'],
        'priority'       => ['nullable', 'string', 'in:low,medium,high,urgent'],
        'due_date'       => ['nullable', 'date'],
        'assigned_to_id' => ['nullable', 'exists:users,id'],
    ]);

    $data['project_id']     = $project->id;
    $data['created_by_id']  = auth()->id();
    $data['status']         = 'pending';
    $data['progress']       = 0;

    \App\Models\Task::create($data);

    return redirect()
        ->route('admin.projects.show', $project)
        ->with('success', 'Task created successfully.');
}


    /**
     * Delete a task.
     * Route (shallow): DELETE /admin/tasks/{task}
     * Name: admin.projects.tasks.destroy
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return back()->with('success', 'Task deleted successfully.');
    }

    /**
     * Update task status (dropdown sa UI).
     * Route: POST /admin/tasks/{task}/status
     * Name: admin.tasks.updateStatus
     */
    public function updateStatus(Request $request, Task $task)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->status = $data['status'];
        $task->save();

        return back()->with('success', 'Task status updated.');
    }
}
