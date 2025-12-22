<?php

namespace App\Http\Controllers\Executive;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * EXECUTIVE APPROVE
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
     * EXECUTIVE REOPEN
     * completed → reopened
     */
    public function reopen(Task $task)
    {
        if ($task->status !== 'completed') {
            return back()->with('error', 'Only completed tasks can be reopened.');
        }

        $task->update([
            'status'            => 'reopened',

            // 🔥 critical for employee dashboard
            'reopened_by_id'    => Auth::id(),
            'reopened_at'       => now(),

            // 🔥 reset workflow so Accept button appears
            'accepted_at'       => null,
            'started_at'        => null,

            // 🔥 safe progress rollback
            'progress'          => max(0, $task->progress - 20),
        ]);

        return back()->with('success', 'Task reopened and returned to employee.');
    }
}
