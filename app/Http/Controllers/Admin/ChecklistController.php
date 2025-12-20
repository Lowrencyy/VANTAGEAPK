<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskItem;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
public function toggle(TaskItem $item)
{
    // Get the completed value from request
    $completed = request('completed', 0);
    
    // Update the task item
    $item->update([
        'is_completed' => (bool) $completed
    ]);
    
    // Redirect back to dashboard with the task_id
    $taskId = $item->task_id;
    return redirect()->route('dashboard', ['task_id' => $taskId])
        ->with('success', 'Task item updated successfully!');
}

}
