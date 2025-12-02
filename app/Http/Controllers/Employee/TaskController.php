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

        // List of all tasks assigned to this employee
        $baseQuery = Task::with('project')
            ->where('assigned_to_id', $user->id)
            ->orderByRaw("FIELD(status, 'pending','in_progress','completed')")
            ->orderBy('due_date')
            ->orderBy('created_at', 'desc');

        // For dropdown – all tasks
        $activeTasks = $baseQuery->get();

        // For checklist – filtered by selected task if meron
        $tasks = clone $baseQuery;
        if ($selectedTaskId) {
            $tasks->where('id', $selectedTaskId);
        }
        $tasks = $tasks->get();

        // Summary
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
}
