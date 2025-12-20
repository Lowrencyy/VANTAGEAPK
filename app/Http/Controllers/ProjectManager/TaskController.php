<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Task;

class TaskController extends Controller
{
    public function approve(Task $task)
    {
        $task->update([
            'status' => 'completed',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Task approved and marked as completed!');
    }
}