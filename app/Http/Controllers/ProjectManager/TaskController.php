<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * APPROVE TASK (FINAL)
     * in_review → completed
     */
    public function approve(Task $task)
    {
        if ($task->status !== 'in_review') {
            return back()->with('error', 'Only tasks in review can be approved.');
        }

        $task->update([
            'status'        => 'completed',
            'approved_by'   => Auth::id(),
            'approved_at'   => now(),
            'progress'      => 100,
        ]);

        return back()->with('success', 'Task approved and marked as completed.');
    }

    /**
     * REOPEN TASK (SAFE + EMPLOYEE COMPATIBLE)
     * completed → reopened
     */
    public function reopen(Task $task)
    {
        if ($task->status !== 'completed') {
            return back()->with('error', 'Only completed tasks can be reopened.');
        }

        $task->update([
            'status'            => 'reopened',

            // 🔥 IMPORTANT FOR EMPLOYEE DASHBOARD
            'reopened_by_id'    => Auth::id(),
            'reopened_at'       => now(),

            // 🔥 RESET WORKFLOW
            'accepted_at'       => null,
            'started_at'        => null,

            // 🔥 SAFE PROGRESS FALLBACK
            'progress'          => max(0, $task->progress - 20),
        ]);

        return back()->with('success', 'Task reopened and sent back to employee.');
    }
}
