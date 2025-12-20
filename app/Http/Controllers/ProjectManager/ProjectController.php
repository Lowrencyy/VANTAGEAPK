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

    // Ensure project belongs to this PM
    if ($project->project_manager_id !== $pmId) {
        abort(403, 'You are not allowed to view this project.');
    }

    // Load relations used by the admin show blade
    $project->load([
        'manager',
        'tasks.items',
        'tasks.assignedTo',
        'team',
    ]);

    // ✅ REQUIRED BY BLADE (THIS WAS MISSING)
    $teamMembers = $project->team()
        ->orderBy('name')
        ->get();

    // Users that can be assigned to tasks (team only)
    $assignableUsers = $teamMembers;

    // Users that can be added to team (optional but admin blade expects it)
    $employees = User::whereIn('role', [
            User::ROLE_EXECUTIVES,
            User::ROLE_PROJECT_MANAGER,
            User::ROLE_NORMAL_EMPLOYEE,
            User::ROLE_HR,
            User::ROLE_ACCOUNTING,
        ])
        ->whereNotIn('id', $teamMembers->pluck('id'))
        ->orderBy('name')
        ->get();

    // Reuse admin show page
    return view('dashboards.admin.projects.show', [
        'project'         => $project,
        'teamMembers'     => $teamMembers,   // 🔥 FIX
        'assignableUsers' => $assignableUsers,
        'employees'       => $employees,
    ]);
}

}
