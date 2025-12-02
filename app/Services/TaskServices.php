<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;

class TaskService
{
    /**
     * Recalculate project progress based on its tasks.
     *
     * Formula:
     *  - If 0 tasks  → progress = 0
     *  - Else        → completed / total * 100
     */
    public function recalcProjectProgress(Project $project): void
    {
        $tasks = $project->tasks;

        if ($tasks->count() === 0) {
            $project->progress = 0;
        } else {
            $completed = $tasks->where('status', 'completed')->count();
            $percent   = ($completed / $tasks->count()) * 100;
            $project->progress = round($percent, 2);
        }

        // save only if may pagbabago
        if ($project->isDirty('progress')) {
            $project->save();
        }
    }

    /**
     * Simple summary array para sa dashboard cards (optional gagamitin later).
     */
    public function getTaskSummaryForProject(Project $project): array
    {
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
