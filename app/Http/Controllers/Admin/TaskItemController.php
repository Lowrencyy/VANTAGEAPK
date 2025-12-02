<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskItem;
use Illuminate\Http\Request;

class TaskItemController extends Controller
{
    public function store(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $maxOrder = $task->items()->max('sort_order') ?? 0;

        $task->items()->create([
            'title'       => $data['title'],
            'sort_order'  => $maxOrder + 1,
            'is_completed'=> false,
        ]);

        return back()->with('success', 'Checklist item added.');
    }

    public function destroy(TaskItem $item)
    {
        $item->delete();

        return back()->with('success', 'Checklist item removed.');
    }

    
}
