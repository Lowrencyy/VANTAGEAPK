<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Show list of tasks for current user (optional, for debugging).
     */
    public function index()
    {
        $user  = Auth::user();

        // Tasks assigned by me
        $assigned = $user->tasksAssigned()->with('assignee')->latest()->get();

        // Tasks assigned to me
        $received = $user->tasksReceived()->with('assigner')->latest()->get();

        return view('tasks.index', compact('user', 'assigned', 'received'));
    }

    /**
     * Store a new task.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'due_date'    => 'nullable|date',
        ]);

        $currentUser = Auth::user();
        $targetUser  = User::findOrFail($request->assigned_to);

        // check Gate rules
        if (Gate::denies('assign-task-to', $targetUser)) {
            abort(403, 'You are not allowed to assign tasks to this user.');
        }

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'assigned_by' => $currentUser->id,
            'assigned_to' => $targetUser->id,
            'due_date'    => $request->due_date,
        ]);

        return back()->with('success', 'Task created successfully.');
    }

    /**
     * Update task progress (slider / checkbox progress).
     */
    public function updateProgress(Request $request, Task $task)
    {
        $request->validate([
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $user = Auth::user();

        // Only assignee or assigner can update
        if ($user->id !== $task->assigned_to && $user->id !== $task->assigned_by) {
            abort(403, 'You cannot update this task.');
        }

        $task->progress = $request->progress;
        $task->status   = $request->progress == 100 ? 'completed' : 'in_progress';
        $task->save();

        return back()->with('success', 'Task updated.');
    }
}
