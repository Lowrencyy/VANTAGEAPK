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
     * List projects (Admin / Executive / PM).
     */
    public function index()
    {
        $projects = Project::with('manager')->latest()->paginate(10);

        $currentUser = Auth::user();

        // ✅ HUWAG isama ang ADMIN sa selection ng Project Manager
        if ($currentUser->role === User::ROLE_ADMIN) {
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        } else {
            // For other roles, same logic (no ADMIN sa dropdown)
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        }

        return view('dashboards.admin.projects.index', compact('projects','projectManagers'));
    }

    /**
     * Show project details with tasks and assignable users.
     */
    public function show(Project $project)
    {
        $project->load(['manager', 'tasks.assignedTo']);
        $user = Auth::user();

           $project->load([
        'tasks.items',
        'tasks.assignedTo',
    ]);

      // TEAM MEMBERS (Admin + PM + Executives + Normal Employees)
    $teamMembers = \App\Models\User::whereIn('role', [
        'ADMIN',
        'PROJECT_MANAGER',
        'EXECUTIVES',
        'NORMAL_EMPLOYEE'
    ])->orderBy('name')->get();

    return view('dashboards.admin.projects.show', [
        'project'      => $project,
        'teamMembers'  => $teamMembers, // <-- IMPORTANT
    ]);
    

        // ✅ HUWAG na nating ipakita ang ADMIN sa assign dropdown kahit ADMIN ang naka-login
        if ($user->role === User::ROLE_ADMIN) {
            $assignableUsers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                    User::ROLE_NORMAL_EMPLOYEE,
                ])
                ->orderBy('name')
                ->get();

        } elseif ($user->role === User::ROLE_EXECUTIVES) {
            $assignableUsers = User::whereIn('role', [
                    User::ROLE_EXECUTIVES,
                    User::ROLE_NORMAL_EMPLOYEE,
                ])
                ->orderBy('name')
                ->get();

        } elseif ($user->role === User::ROLE_PROJECT_MANAGER) {
            $assignableUsers = User::where('role', User::ROLE_NORMAL_EMPLOYEE)
                ->orderBy('name')
                ->get();

        } else {
            $assignableUsers = collect();
        }

        return view('dashboards.admin.projects.show', compact('project', 'assignableUsers'));
    }

    /**
     * Show create project form.
     */
    public function create()
    {
        $currentUser = Auth::user();

        // ✅ Same rule: wala nang ADMIN sa PM dropdown
        if ($currentUser->role === User::ROLE_ADMIN) {
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        } else {
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        }

        return view('dashboards.admin.projects.create', compact('projectManagers'));
    }

    /**
     * Store a new project.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => ['required','string','max:255'],
            'code'               => ['nullable','string','max:100'],
            'description'        => ['nullable','string'],
            'project_manager_id' => ['nullable','exists:users,id'],
            'start_date'         => ['nullable','date'],
            'deadline'           => ['nullable','date','after_or_equal:start_date'],
            'status'             => ['nullable','in:planning,ongoing,paused,completed,canceled'],
            'total_price'        => ['nullable','numeric','min:0'],
            'total_expenses'     => ['nullable','numeric','min:0'],
            'client_paid'        => ['nullable','numeric','min:0'],
            'downpayment_receipt'=> ['nullable','file','max:5120'],
            'fullpayment_receipt'=> ['nullable','file','max:5120'],
            'tasks'              => ['nullable','array'],
            'tasks.*.name'       => ['required_with:tasks','string','max:255'],
            'tasks.*.assigned_to'=> ['nullable','exists:users,id'],
            'tasks.*.due_date'   => ['nullable','date'],
            'tasks.*.priority'   => ['nullable','in:low,medium,high,urgent'],
        ]);

        // Defaults
        $data['status']          = $data['status'] ?? 'planning';
        $data['total_price']     = $data['total_price'] ?? 0;
        $data['total_expenses']  = $data['total_expenses'] ?? 0;
        $data['client_paid']     = $data['client_paid'] ?? 0;
        $data['created_by']      = Auth::id();
        $data['updated_by']      = Auth::id();
        $data['progress']        = 0;

        // Receipts
        if ($request->hasFile('downpayment_receipt')) {
            $data['downpayment_receipt_path'] = $request->file('downpayment_receipt')
                ->store('projects/downpayments','public');
        }
        if ($request->hasFile('fullpayment_receipt')) {
            $data['fullpayment_receipt_path'] = $request->file('fullpayment_receipt')
                ->store('projects/fullpayments','public');
        }

        // Create Project
        $project = Project::create($data);

        // Create Tasks
        if (!empty($data['tasks'])) {
            foreach ($data['tasks'] as $t) {
                $project->tasks()->create([
                    'title'          => $t['name'],
                    'assigned_to_id' => $t['assigned_to'] ?? null,
                    'due_date'       => $t['due_date'] ?? null,
                    'priority'       => $t['priority'] ?? 'medium',
                    'created_by_id'  => Auth::id(),
                    'status'         => 'pending',
                    'progress'       => 0,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
                         ->with('success','Project created successfully.');
    }

    /**
     * Show edit project form.
     */
    public function edit(Project $project)
    {
        $currentUser = Auth::user();

        // Again, walang ADMIN sa PM dropdown
        if ($currentUser->role === User::ROLE_ADMIN) {
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        } else {
            $projectManagers = User::whereIn('role', [
                    User::ROLE_PROJECT_MANAGER,
                    User::ROLE_EXECUTIVES,
                ])
                ->orderBy('name')
                ->get();
        }

        return view('dashboards.admin.projects.edit', compact('project', 'projectManagers'));
    }

    /**
     * Update an existing project.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'                => ['required', 'string', 'max:255'],
            'code'                => ['nullable', 'string', 'max:100'],
            'description'         => ['nullable', 'string'],
            'project_manager_id'  => ['nullable', 'exists:users,id'],
            'start_date'          => ['nullable', 'date'],
            'deadline'            => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'              => ['nullable', 'in:planning,ongoing,paused,completed,canceled'],
            'total_price'         => ['nullable', 'numeric', 'min:0'],
            'total_expenses'      => ['nullable', 'numeric', 'min:0'],
            'client_paid'         => ['nullable', 'numeric', 'min:0'],
            'progress'            => ['nullable', 'integer', 'min:0', 'max:100'],
            'downpayment_receipt' => ['nullable', 'file', 'max:5120'],
            'fullpayment_receipt' => ['nullable', 'file', 'max:5120'],
        ]);

        $data['progress']   = $data['progress'] ?? $project->progress;
        $data['updated_by'] = Auth::id();

        unset($data['downpayment_receipt'], $data['fullpayment_receipt']);
        $project->update($data);

        return redirect()->route('admin.projects.index')
                         ->with('success', 'Project updated successfully.');
    }

    /**
     * Delete a project.
     */
    public function destroy(Project $project)
    {
        if ($project->downpayment_receipt_path) {
            Storage::disk('public')->delete($project->downpayment_receipt_path);
        }

        if ($project->fullpayment_receipt_path) {
            Storage::disk('public')->delete($project->fullpayment_receipt_path);
        }

        Storage::disk('public')->deleteDirectory('projects/' . $project->id);

        $name = $project->name;
        $project->delete();

        return redirect()->route('admin.projects.index')
                         ->with('success', "Project '{$name}' deleted successfully.");
    }
}
