<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;

class TaskService
{
    /**
     * Recalculate task progress based on checklist items.
     *
     * - If walang checklist → huwag gagalawin (or keep current progress)
     * - If meron → progress = completed_items / total_items * 100
     * - If 100% → optional: auto-set status = completed
     */
    public function recalcTaskProgress(Task $task): void
    {
        $task->loadMissing('items');

        $total = $task->items->count();

        if ($total === 0) {
            // wala pang checklist, keep progress as is
            return;
        }

        $completed = $task->items->where('is_completed', true)->count();

        $percent = $total > 0 ? round(($completed / $total) * 100) : 0;

        $task->progress = (int) $percent;

        // optional rule: kapag 100% na checklist → mark as completed
        if ($task->progress === 100 && $task->status !== 'completed') {
            $task->status = 'completed';
        }

        if ($task->isDirty(['progress', 'status'])) {
            $task->save();
        }
    }

    /**
     * Recalculate project progress based on its tasks.
     *
     * Formula:
     *  - If 0 tasks  → progress = 0
     *  - Else        → completed / total * 100
     */
    public function recalcProjectProgress(Project $project): void
    {
        $project->loadMissing('tasks');

        $tasks = $project->tasks;

        if ($tasks->count() === 0) {
            $project->progress = 0;
        } else {
            $completed = $tasks->where('status', 'completed')->count();
            $percent   = ($completed / $tasks->count()) * 100;
            $project->progress = (int) round($percent);
        }

        if ($project->isDirty('progress')) {
            $project->save();
        }
    }

    /**
     * Optional helper kung gusto mong summary per project.
     */
    public function getTaskSummaryForProject(Project $project): array
    {
        $project->loadMissing('tasks');

        $tasks = $project->tasks;

        $total      = $tasks->count();
        $pending    = $tasks->where('status', 'pending')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $completed  = $tasks->where('status', 'completed')->count();

        $percentCompleted = $total > 0 ? round(($completed / $total) * 100) : 0;

        return [
            'total'           => $total,
            'pending'         => $pending,
            'in_progress'     => $inProgress,
            'completed'       => $completed,
            'percentComplete' => $percentCompleted,
        ];
    }
}
