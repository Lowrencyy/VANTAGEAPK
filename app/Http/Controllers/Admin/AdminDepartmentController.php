<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDepartmentController extends Controller
{
    /**
     * List departments with Active/Inactive filter.
     * /admin/departments?status=active|inactive
     */
  public function index(Request $request)
{
    $status = $request->get('status', 'active');

    $query = Department::with(['head', 'members']) // ✅ include members
        ->orderBy('name');

    if ($status === 'inactive') {
        $query->where('is_active', false);
    } else {
        $query->where('is_active', true);
    }

    $departments = $query->get();

    // ✅ needed by modal selects
    $users = User::orderBy('name')->get();

    return view('dashboards.admin.departments.index', compact('departments', 'status', 'users'));
}


    /**
     * Show create form.
     */
  public function create()
{
    $departments = Department::with('head')->orderBy('name')->get();

    // teams grouped by department, include leader for display
    $teams = Team::with('leader')->orderBy('name')->get()->groupBy('department_id');

    return view('dashboards.admin.users.create', compact('departments', 'teams'));
}

    /**
     * Store new department.
     */
  public function store(Request $request)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
        'head_user_id' => ['nullable', 'integer', 'exists:users,id'],
        'description' => ['nullable', 'string'],
        'is_active' => ['nullable'],

        // members
        'member_ids' => ['nullable', 'array'],
        'member_ids.*' => ['integer', 'exists:users,id'],
    ]);

    DB::transaction(function () use ($request, $validated) {

        $department = Department::create([
            'name' => $validated['name'],
            'head_user_id' => $validated['head_user_id'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active'),
        ]);

        $memberIds = $validated['member_ids'] ?? [];

        // Build pivot data: default member
        $pivotData = [];
        foreach ($memberIds as $uid) {
            $pivotData[(int) $uid] = ['member_role' => 'member'];
        }

        // Optional: include head as lead
        if (!empty($validated['head_user_id'])) {
            $pivotData[(int) $validated['head_user_id']] = ['member_role' => 'lead'];
        }

        // Sync with pivot roles
        $department->members()->sync($pivotData);
    });

    return redirect()->route('admin.departments.index')
        ->with('success', 'Department created successfully.');
}


    /**
     * Toggle active/inactive (one click).
     */
    public function toggleActive(Department $department)
    {
        $department->update([
            'is_active' => ! $department->is_active,
        ]);

        return back()->with('success', 'Department status updated.');
    }

public function show(Department $department)
{
    $department->load([
        'head',
        'members',
        // 'teams.leader',
        // 'teams.members',
    ]);

    $availableUsers = User::whereDoesntHave('departments', function($q) use ($department){
        $q->where('departments.id', $department->id);
    })->orderBy('name')->get();

    $deptUsers = $department->members()->orderBy('name')->get();

   return view('dashboards.admin.departments.show', compact('department', 'availableUsers', 'deptUsers'));
}


public function attachMember(Request $request, Department $department)
{
    $validated = $request->validate([
        'user_id' => ['required', 'integer', 'exists:users,id'],
        'member_role' => ['required', 'in:member,lead'],
    ]);

    // attach without removing existing
    $department->members()->syncWithoutDetaching([
        (int) $validated['user_id'] => ['member_role' => $validated['member_role']],
    ]);

    return back()->with('success', 'Member added successfully.');
}

public function detachMember(Department $department, User $user)
{
    $department->members()->detach($user->id);

    // optional: kung siya ang head, clear head
    if ((int) $department->head_user_id === (int) $user->id) {
        $department->update(['head_user_id' => null]);
    }

    return back()->with('success', 'Member removed successfully.');
}

public function updateMemberRole(Request $request, Department $department, User $user)
{
    $validated = $request->validate([
        'member_role' => ['required', 'in:member,lead'],
    ]);

    $department->members()->updateExistingPivot($user->id, [
        'member_role' => $validated['member_role'],
    ]);

    return back()->with('success', 'Member role updated.');
}

public function setHead(Department $department, User $user)
{
    if (! $department->members()->where('users.id', $user->id)->exists()) {
        return back()->with('error', 'User must be a member before setting as head.');
    }

    $department->update(['head_user_id' => $user->id]);

    $department->members()->syncWithoutDetaching([
        $user->id => ['member_role' => 'lead']
    ]);

    return back()->with('success', 'Department head updated.');
}


public function update(Request $request, Department $department)
{
    $data = $request->validate([
        'name' => ['required','string','max:255'],
        'head_user_id' => ['nullable','exists:users,id'],
        'description' => ['nullable','string','max:1000'],
        'is_active' => ['nullable'], // checkbox
    ]);

    $data['is_active'] = $request->boolean('is_active');

    $department->update([
        'name' => $data['name'],
        'head_user_id' => $data['head_user_id'] ?? null,
        'description' => $data['description'] ?? null,
        'is_active' => $data['is_active'],
    ]);

    // optional: kapag pumili ka ng head, siguraduhin member siya at role=lead
    if (!empty($data['head_user_id'])) {
        $department->members()->syncWithoutDetaching([
            $data['head_user_id'] => ['member_role' => 'lead']
        ]);
    }

    return back()->with('success', 'Department updated successfully.');
}

public function destroy(Department $department)
{
    $department->delete();
    return back()->with('success', 'Department deleted successfully.');
}



}
