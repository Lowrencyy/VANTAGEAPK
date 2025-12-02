<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;

class TaskService
{
    /**
     * Recalculate task progress based on checklist items.
     *
     * - If walang checklist → huwag gagalawin (keep current progress)
     * - If meron → progress = completed_items / total_items * 100
     * - Status transitions (pending → in_progress → in_review → completed)
     *   ay hinahandle ng controllers, HINDI dito.
     */
    public function recalcTaskProgress(Task $task): void
    {
        // ensure relationship loaded once
        $task->loadMissing('items');

        $total = $task->items->count();

        if ($total === 0) {
            // wala pang checklist, huwag pakialaman progress/status
            return;
        }

        $completed = $task->items->where('is_completed', true)->count();

        $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        // clamp 0–100 just in case
        if ($percent < 0) {
            $percent = 0;
        } elseif ($percent > 100) {
            $percent = 100;
        }

        $task->progress = $percent;

        // ❗ HUWAG mag-auto set ng status = completed dito.
        // Employee flow:
        //   pending      → accept          → in_progress  (Employee\TaskController@accept)
        //   in_progress  → finish click    → in_review    (Employee\TaskController@finish)
        //   in_review    → approve by PM   → completed    (Admin/PM controller)
        //
        // So dito, progress lang ang galawin.
        if ($task->isDirty('progress')) {
            $task->save();
        }
    }

    /**
     * Recalculate project progress based on its tasks.
     *
     * Formula (current rule):
     *  - If 0 tasks         → progress = 0
     *  - Else               → completed_tasks / total_tasks * 100
     *  - Only tasks with status === 'completed' are counted as done.
     */
    public function recalcProjectProgress(Project $project): void
    {
        $project->loadMissing('tasks');

        $tasks = $project->tasks;

        if ($tasks->count() === 0) {
            $project->progress = 0;
        } else {
            $completed = $tasks->where('status', 'completed')->count();
            $percent   = $tasks->count() > 0
                ? (int) round(($completed / $tasks->count()) * 100)
                : 0;

            if ($percent < 0) {
                $percent = 0;
            } elseif ($percent > 100) {
                $percent = 100;
            }

            $project->progress = $percent;
        }

        if ($project->isDirty('progress')) {
            $project->save();
        }
    }

    /**
     * Optional helper kung gusto mong summary per project
     * (pwedeng gamitin sa admin dashboard cards).
     */
    public function getTaskSummaryForProject(Project $project): array
    {
        $project->loadMissing('tasks');

        $tasks = $project->tasks;

        $total      = $tasks->count();
        $pending    = $tasks->where('status', 'pending')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $inReview   = $tasks->where('status', 'in_review')->count();
        $completed  = $tasks->where('status', 'completed')->count();

        $percentCompleted = $total > 0
            ? (int) round(($completed / $total) * 100)
            : 0;

        return [
            'total'           => $total,
            'pending'         => $pending,
            'in_progress'     => $inProgress,
            'in_review'       => $inReview,
            'completed'       => $completed,
            'percentComplete' => $percentCompleted,
        ];
    }
}
