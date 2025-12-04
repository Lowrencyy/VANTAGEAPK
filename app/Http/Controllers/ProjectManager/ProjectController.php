<?php

namespace App\Http\Controllers\ProjectManager;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $pmId = Auth::id();

        // Base query: only projects assigned to THIS PM
        $baseQuery = Project::where('project_manager_id', $pmId);

        // Stats per PM
        $totalProjects  = (clone $baseQuery)->count();
        $ongoingCount   = (clone $baseQuery)->where('status', 'ongoing')->count();
        $completedCount = (clone $baseQuery)->where('status', 'completed')->count();
        $pausedCount    = (clone $baseQuery)->where('status', 'paused')->count();
        $canceledCount  = (clone $baseQuery)->where('status', 'canceled')->count();

        // Paginated list
        $projects = $baseQuery
            ->with('manager')
            ->latest()
            ->paginate(10);

        // Assignable users for tasks (same logic as before – walang ADMIN)
        $projectManagers = User::whereIn('role', [
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_EXECUTIVES,
                User::ROLE_NORMAL_EMPLOYEE,
            ])
            ->orderBy('name')
            ->get();

        return view('dashboards.pm.projects.index', compact(
            'projects',
            'projectManagers',
            'totalProjects',
            'ongoingCount',
            'completedCount',
            'pausedCount',
            'canceledCount'
        ));
    }

    public function show(Project $project)
    {
        $pmId = Auth::id();

        // siguraduhin na project ng PM ito
        if ($project->project_manager_id !== $pmId) {
            abort(403, 'You are not allowed to view this project.');
        }

        $project->load(['manager', 'tasks.assignedTo']);

        $assignableUsers = User::whereIn('role', [
                User::ROLE_EXECUTIVES,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
            ])
            ->orderBy('name')
            ->get();

        // Reuse admin show page (dito ka nag-a-add ng tasks)
        return view('dashboards.admin.projects.show', compact('project', 'assignableUsers'));
    }
}
