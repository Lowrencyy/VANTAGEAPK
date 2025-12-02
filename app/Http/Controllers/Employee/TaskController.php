<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $selectedTaskId = $request->query('task_id');

        $baseQuery = Task::with('project')
            ->where('assigned_to_id', $user->id)
            ->orderByRaw("FIELD(status, 'pending','in_progress','completed')")
            ->orderBy('due_date')
            ->orderBy('created_at', 'desc');

        $activeTasks = (clone $baseQuery)->get();

        $tasksQuery = (clone $baseQuery);
        if ($selectedTaskId) {
            $tasksQuery->where('id', $selectedTaskId);
        }
        $tasks = $tasksQuery->get();

        $total     = $tasks->count();
        $completed = $tasks->where('status', 'completed')->count();
        $pending   = $tasks->where('status', 'pending')->count();
        $inProg    = $tasks->where('status', 'in_progress')->count();

        $percent = $total > 0 ? round(($completed / $total) * 100) : 0;

        return view('dashboards.employee.index', [
            'tasks'          => $tasks,
            'activeTasks'    => $activeTasks,
            'selectedTaskId' => $selectedTaskId,
            'summary'        => [
                'total'      => $total,
                'completed'  => $completed,
                'pending'    => $pending,
                'inProgress' => $inProg,
                'percent'    => $percent,
            ],
        ]);
    }

    // ✅ NEW: employee can update own task status
    public function updateStatus(Request $request, Task $task)
    {
        // siguraduhin na task na ito ay talagang naka-assign sa kanya
        if ($task->assigned_to_id !== Auth::id()) {
            abort(403, 'You are not allowed to update this task.');
        }

        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task->status = $data['status'];

        // optional: kapag completed, set progress = 100
        if ($task->status === 'completed') {
            $task->progress = 100;
        }

        $task->save();

        return back()->with('success', 'Task status updated.');
    }
}
