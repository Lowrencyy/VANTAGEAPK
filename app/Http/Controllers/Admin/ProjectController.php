<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * List all projects (ADMIN).
     */
public function index()
{
    $projects = Project::with('manager')->latest()->paginate(10);

    $projectManagers = User::whereIn('role', [
        User::ROLE_PROJECT_MANAGER,
        User::ROLE_EXECUTIVES,
    ])->orderBy('name', 'desc')->get();

    $assignableUsers = collect();

    // Dashboard stats
    $totalProjects     = Project::count();
    $ongoingProjects   = Project::where('status', 'in_progress')->count();
    $completedProjects = Project::where('status', 'completed')->count();
    $pausedProjects    = Project::where('status', 'on_hold')->count();
    $canceledProjects  = Project::where('status', 'canceled')->count();

    return view(
        'dashboards.admin.projects.index',
        compact(
            'projects',
            'projectManagers',
            'assignableUsers',
            'totalProjects',
            'ongoingProjects',
            'completedProjects',
            'pausedProjects',
            'canceledProjects'
        )
    );
}


    /**
     * Show project details.
     */
    public function show(Project $project)
    {
        // 🔥 FIXED: Changed 'assignee' to 'assignedTo'
        $project->load([
            'tasks' => function($query) {
                $query->orderByRaw("
                    CASE 
                        WHEN status = 'completed' THEN approved_at
                        ELSE created_at
                    END DESC
                ");
            },
            'tasks.assignedTo',  // ← FIXED: was 'assignee'
            'tasks.items',
            'creator',
            'manager',
            'team'
        ]);

        // TEAM MEMBERS
        $teamMembers = $project->team()->orderBy('name')->get();

        // USERS AVAILABLE TO ADD
        $employees = User::whereIn('role', [
                User::ROLE_NORMAL_EMPLOYEE,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_EXECUTIVES,
                User::ROLE_HR,
                User::ROLE_ACCOUNTING,
            ])
            ->whereNotIn('id', $teamMembers->pluck('id'))
            ->orderBy('name')
            ->get();

        // ✅ ONLY TEAM MEMBERS CAN BE ASSIGNED TASKS
        $assignableUsers = $teamMembers;

        return view(
            'dashboards.admin.projects.show',
            compact('project', 'teamMembers', 'employees', 'assignableUsers')
        );
    }

    /**
     * Create project form.
     */
    public function create()
    {
        $projectManagers = User::whereIn('role', [
            User::ROLE_PROJECT_MANAGER,
            User::ROLE_EXECUTIVES,
        ])->orderBy('name')->get();

        return view(
            'dashboards.admin.projects.create',
            compact('projectManagers')
        );
    }

    /**
     * Store new project.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'code'               => 'nullable|string|max:100',
            'description'        => 'nullable|string',
            'project_manager_id' => 'nullable|exists:users,id',
            'start_date'         => 'nullable|date',
            'deadline'           => 'nullable|date|after_or_equal:start_date',
            'status'             => 'nullable|in:planning,in_progress,on_hold,completed',
            'total_price'        => 'nullable|numeric|min:0',
            'total_expenses'     => 'nullable|numeric|min:0',
            'client_paid'        => 'nullable|numeric|min:0',
        ]);

        $data['status']     = $data['status'] ?? 'planning';
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project created.');
    }

    /**
     * Update project.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'               => 'required|string|max:255',
            'code'               => 'nullable|string|max:100',
            'description'        => 'nullable|string',
            'project_manager_id' => 'nullable|exists:users,id',
            'start_date'         => 'nullable|date',
            'deadline'           => 'nullable|date|after_or_equal:start_date',
            'status'             => 'nullable|in:planning,in_progress,on_hold,completed',
            'total_price'        => 'nullable|numeric|min:0',
            'total_expenses'     => 'nullable|numeric|min:0',
            'client_paid'        => 'nullable|numeric|min:0',
            'progress'           => 'nullable|numeric|min:0|max:100',
        ]);

        $data['updated_by'] = Auth::id();

        $project->update($data);

        return back()->with('success', 'Project updated.');
    }

    /**
     * Delete project.
     */
    public function destroy(Project $project)
    {
        Storage::disk('public')->deleteDirectory("projects/{$project->id}");
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project deleted.');
    }

    /**
     * Add team member.
     */
    public function addTeamMember(Request $request, Project $project)
    {
        if (
            auth()->user()->role === User::ROLE_PROJECT_MANAGER &&
            auth()->id() !== $project->project_manager_id
        ) {
            abort(403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        if ($project->team()->where('user_id', $request->user_id)->exists()) {
            return back()->with('info', 'User already added.');
        }

        $project->team()->attach($request->user_id);

        return back()->with('success', 'Member added.');
    }

    /**
     * Remove team member.
     */
    public function removeTeamMember(Project $project, User $user)
    {
        // ❌ Prevent PM removing self
        if ($user->id === $project->project_manager_id) {
            return back()->with('error', 'Project manager cannot be removed.');
        }

        if (
            auth()->user()->role === User::ROLE_PROJECT_MANAGER &&
            auth()->id() !== $project->project_manager_id
        ) {
            abort(403);
        }

        $project->team()->detach($user->id);

        return back()->with('success', 'Member removed.');
    }
}