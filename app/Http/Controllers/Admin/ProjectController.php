<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * List projects (Admin / Executive / PM).
     */
    public function index()
    {
        $projects = Project::with('manager')
            ->latest()
            ->paginate(10);

        // List of possible PMs (Admin, Executives, Project Managers)
        $projectManagers = User::whereIn('role', ['PROJECT_MANAGER', 'ADMIN', 'EXECUTIVES'])
            ->orderBy('name')
            ->get();

        return view('dashboards.admin.projects.index', compact('projects', 'projectManagers'));
    }

    /**
     * Show create form – optional (mostly gumagamit ka ng modal sa index).
     */

   public function show(Project $project)
{
    // Load tasks + assigned user
    $project->load(['manager', 'tasks.assignedTo']);

    // Sino pwedeng ma-assign? adjust roles as you like
    $assignableUsers = User::whereIn('role', [
            'NORMAL_EMPLOYEE',
            'PROJECT_MANAGER',
            'ADMIN',
            'EXECUTIVES',
        ])
        ->orderBy('name')
        ->get();

    return view('dashboards.admin.projects.show', compact('project', 'assignableUsers'));
}

    public function create()
    {
        $projectManagers = User::whereIn('role', ['PROJECT_MANAGER', 'ADMIN', 'EXECUTIVES'])
            ->orderBy('name')
            ->get();

        return view('dashboards.admin.projects.create', compact('projectManagers'));
    }

    /**
     * Store new project.
     */
   public function store(Request $request)
{
    $data = $request->validate([
        'name'               => ['required', 'string', 'max:255'],
        'code'               => ['nullable', 'string', 'max:100'],
        'description'        => ['nullable', 'string'],
        'project_manager_id' => ['nullable', 'exists:users,id'],
        'start_date'         => ['nullable', 'date'],
        'deadline'           => ['nullable', 'date', 'after_or_equal:start_date'],
        'status'             => ['nullable', 'in:planning,ongoing,paused,completed'],
        'total_price'        => ['nullable', 'numeric', 'min:0'],
        'total_expenses'     => ['nullable', 'numeric', 'min:0'],
        'client_paid'        => ['nullable', 'numeric', 'min:0'],
        'downpayment_receipt'=> ['nullable', 'file', 'max:5120'], // 5MB
        'fullpayment_receipt'=> ['nullable', 'file', 'max:5120'],
    ]);

    if (! isset($data['status'])) {
        $data['status'] = 'planning';
    }

    // 🔹 IMPORTANT: convert null numeric to 0 para di sumabog sa NOT NULL columns
    foreach (['total_price', 'total_expenses', 'client_paid'] as $field) {
        if (! isset($data[$field]) || $data[$field] === null) {
            $data[$field] = 0;
        }
    }

    $data['created_by'] = Auth::id();
    $data['updated_by'] = Auth::id();
    $data['progress']   = 0;

    unset($data['downpayment_receipt'], $data['fullpayment_receipt']);

    $project = Project::create($data);

    // ... (rest of your receipt upload code here, same as before)
}

    /**
     * Edit form.
     */
    public function edit(Project $project)
    {
        $projectManagers = User::whereIn('role', ['PROJECT_MANAGER', 'ADMIN', 'EXECUTIVES'])
            ->orderBy('name')
            ->get();

        return view('dashboards.admin.projects.edit', compact('project', 'projectManagers'));
    }

    /**
     * Update project.
     */
    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'code'               => ['nullable', 'string', 'max:100'],
            'description'        => ['nullable', 'string'],
            'project_manager_id' => ['nullable', 'exists:users,id'],
            'start_date'         => ['nullable', 'date'],
            'deadline'           => ['nullable', 'date', 'after_or_equal:start_date'],
            'status'             => ['nullable', 'in:planning,ongoing,paused,completed'],
            'total_price'        => ['nullable', 'numeric', 'min:0'],
            'total_expenses'     => ['nullable', 'numeric', 'min:0'],
            'client_paid'        => ['nullable', 'numeric', 'min:0'],
            'progress'           => ['nullable', 'integer', 'min:0', 'max:100'],
            'downpayment_receipt'=> ['nullable', 'file', 'max:5120'],
            'fullpayment_receipt'=> ['nullable', 'file', 'max:5120'],
        ]);

        if (! isset($data['progress'])) {
            $data['progress'] = $project->progress;
        }

        $data['updated_by'] = Auth::id();

        // Remove file keys; handle separately
        unset($data['downpayment_receipt'], $data['fullpayment_receipt']);

        // Update base fields
        $project->update($data);

        // Re-build slug (baka nagbago title)
        $slug = Str::slug($project->name);

        // Replace DOWNPAYMENT receipt if new file uploaded
        if ($request->hasFile('downpayment_receipt')) {
            // delete old file if exists
            if ($project->downpayment_receipt_path) {
                Storage::disk('public')->delete($project->downpayment_receipt_path);
            }

            $ext      = $request->file('downpayment_receipt')->extension();
            $filename = "{$slug}_downpayment.{$ext}";

            $path = $request->file('downpayment_receipt')
                ->storeAs('projects', $filename, 'public');

            $project->downpayment_receipt_path = $path;
        }

        // Replace FULL PAYMENT receipt if new file uploaded
        if ($request->hasFile('fullpayment_receipt')) {
            if ($project->fullpayment_receipt_path) {
                Storage::disk('public')->delete($project->fullpayment_receipt_path);
            }

            $ext      = $request->file('fullpayment_receipt')->extension();
            $filename = "{$slug}_fullpayment.{$ext}";

            $path = $request->file('fullpayment_receipt')
                ->storeAs('projects', $filename, 'public');

            $project->fullpayment_receipt_path = $path;
        }

        if ($project->isDirty()) {
            $project->save();
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Project updated successfully.');
    }

    /**
     * Delete project.
     */
   public function destroy(Project $project)
{
    // 1) Delete downpayment receipt if exists and not null
    if ($project->downpayment_receipt_path) {
        Storage::disk('public')->delete($project->downpayment_receipt_path);
    }

    // 2) Delete full payment receipt if exists and not null
    if ($project->fullpayment_receipt_path) {
        Storage::disk('public')->delete($project->fullpayment_receipt_path);
    }

    // 3) Optional: Delete folder if using folder structure before
    Storage::disk('public')->deleteDirectory('projects/' . $project->id);

    // 4) Delete project record
    $name = $project->name;
    $project->delete();

    return redirect()
        ->route('admin.projects.index')
        ->with('success', "Project '{$name}' deleted successfully.");
}
}