<?php

namespace App\Http\Controllers\Executive;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('manager')->latest()->paginate(10);

        $currentUserId = Auth::id();

        $projectManagers = User::whereIn('role', [
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_EXECUTIVES,
                User::ROLE_NORMAL_EMPLOYEE,
            ])
            ->where('id', '!=', $currentUserId)
            ->orderBy('name')
            ->get();

        // IMPORTANT: gamitin na natin yung EXECUTIVE blade na pinaste mo
        return view('dashboards.executive.projects.index', compact('projects', 'projectManagers'));
    }

    public function show(Project $project)
    {
        $project->load(['manager', 'tasks.assignedTo']);

        $currentUserId = Auth::id();

        $assignableUsers = User::whereIn('role', [
                User::ROLE_EXECUTIVES,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
            ])
            ->where('id', '!=', $currentUserId)
            ->orderBy('name')
            ->get();

        // pwedeng i-reuse admin show, ok lang ito:
        return view('dashboards.executive.projects.show', compact('project', 'assignableUsers'));
    }
}
