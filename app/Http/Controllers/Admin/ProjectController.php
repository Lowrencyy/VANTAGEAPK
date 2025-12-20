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
     * List all projects.
     */
    public function index()
    {
        $projects = Project::with('manager')->latest()->paginate(10);

        $projectManagers = User::whereIn('role', [
            User::ROLE_PROJECT_MANAGER,
            User::ROLE_EXECUTIVES,
        ])->orderBy('name')->get();

        return view('dashboards.admin.projects.index', compact('projects','projectManagers'));
    }

    /**
     * Show project details + tasks + team members.
     */
    public function show(Project $project)
    {
        $user = Auth::user();

        $project->load([
            'manager',
            'tasks.items',
            'tasks.assignedTo',
            'team'
        ]);

        // TEAM MEMBERS ALREADY ADDED
        $teamMembers = $project->team()->orderBy('name')->get();

        // USERS AVAILABLE TO BE ADDED TO TEAM
        $employees = User::whereIn('role', [
            User::ROLE_NORMAL_EMPLOYEE,
            User::ROLE_PROJECT_MANAGER,
            User::ROLE_EXECUTIVES,
             User::ROLE_EXECUTIVES,
             USER::ROLE_HR,
             USER::ROLE_ACCOUNTING,
        ])
        ->whereNotIn('id', $teamMembers->pluck('id'))
        ->orderBy('name')
        ->get();

        // USERS WHO CAN BE ASSIGNED TO TASKS (TEAM ONLY)
        $assignableUsers = $teamMembers;

        return view('dashboards.admin.projects.show', [
            'project'         => $project,
            'teamMembers'     => $teamMembers,
            'employees'       => $employees,
            'assignableUsers' => $assignableUsers,
        ]);
    }

    /**
     * Create project form.
     */
    public function create()
    {
        $projectManagers = User::whereIn('role', [
            User::ROLE_PROJECT_MANAGER,
            User::ROLE_EXECUTIVES,
        ])
        ->orderBy('name')->get();

        return view('dashboards.admin.projects.create', compact('projectManagers'));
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
            'status'             => 'nullable|string',
            'total_price'        => 'nullable|numeric|min:0',
            'total_expenses'     => 'nullable|numeric|min:0',
            'client_paid'        => 'nullable|numeric|min:0',
        ]);

        $data['status'] = $data['status'] ?? 'planning';
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        $project = Project::create($data);

        return redirect()->route('admin.projects.index')
                         ->with('success','Project created.');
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
            'status'             => 'nullable|string',
            'total_price'        => 'nullable|numeric|min:0',
            'total_expenses'     => 'nullable|numeric|min:0',
            'client_paid'        => 'nullable|numeric|min:0',
            'progress'           => 'nullable|numeric|min:0|max:100',
        ]);

        $data['updated_by'] = Auth::id();

        $project->update($data);

        return back()->with('success','Project updated.');
    }

    /**
     * Delete project.
     */
    public function destroy(Project $project)
    {
        Storage::disk('public')->deleteDirectory("projects/{$project->id}");
        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success','Project deleted.');
    }

    /**
     * Add a user to the project team.
     */
    public function addTeamMember(Request $request, Project $project)
    {
        if (auth()->user()->role === 'PROJECT_MANAGER' &&
            auth()->id() !== $project->project_manager_id) {
            abort(403, 'Not allowed.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        if ($project->team()->where('user_id', $request->user_id)->exists()) {
            return back()->with('info','User already added.');
        }

        $project->team()->attach($request->user_id);

        return back()->with('success','Member added.');
    }

    /**
     * Remove team member.
     */
    public function removeTeamMember(Project $project, User $user)
    {
        if (auth()->user()->role === 'PROJECT_MANAGER' &&
            auth()->id() !== $project->project_manager_id) {
            abort(403, 'Not allowed.');
        }

        $project->team()->detach($user->id);

        return back()->with('success','Member removed.');
    }

    public function approve(Task $task)
{
    $task->update([
        'status'      => 'completed',
        'progress'    => 100,
        'approved_by' => auth()->id(),
        'approved_at' => now(),
    ]);

    if ($task->project) {
        $this->taskService->recalcProjectProgress($task->project);
    }

    return back()->with('success', 'Task approved and marked as completed!');
}

}
