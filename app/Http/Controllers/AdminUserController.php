<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    /**
     * ✅ USER MANAGEMENT LANDING (list)
     * /admin/usersmanagement
     */
    public function index()
    {
        $users = User::whereIn('role', [
                User::ROLE_ADMIN,
                User::ROLE_EXECUTIVES,
                User::ROLE_HR,
                User::ROLE_ACCOUNTING,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
            ])
            ->with(['department', 'team', 'supervisor'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Used for dropdowns (and for your create/edit JS)
        $departments = Department::with([
                'head:id,name',
                'teams:id,name,department_id',
            ])
            ->orderBy('name')
            ->get();

        return view('dashboards.admin.users.index', compact('users', 'departments'));
    }

    /**
     * ✅ CREATE FORM PAGE
     * /admin/users/create
     */
    public function create()
    {
        $departments = Department::with([
                'head:id,name',
                'teams:id,name,department_id',
            ])
            ->orderBy('name')
            ->get();

        return view('dashboards.admin.users.create', compact('departments'));
    }

    /**
     * ✅ STORE NEW USER
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],

            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'position'      => ['required', 'string', 'max:255'],
            'join_date'     => ['required', 'date'],

            'employment_type' => ['required', 'in:regular,part_time'],
            'work_location'   => ['nullable', 'in:work_from_home,hybrid,on_site'],

            'location'       => ['nullable', 'string', 'max:255'],
            'shift_schedule' => ['nullable', 'string', 'max:255'],

            'team_id' => ['nullable', 'integer', 'exists:teams,id'],
            'reporting_to_user_id' => ['nullable', 'integer', 'exists:users,id'],

            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            'role' => ['required', 'string', 'in:' . implode(',', [
                User::ROLE_ADMIN,
                User::ROLE_EXECUTIVES,
                User::ROLE_HR,
                User::ROLE_ACCOUNTING,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
                User::ROLE_VISITOR,
            ])],
        ]);

        // ✅ Safety: team must belong to selected department
        if (!empty($validated['team_id'])) {
            $team = Team::find($validated['team_id']);
            if ($team && (int) $team->department_id !== (int) $validated['department_id']) {
                return back()->with('error', 'Selected team does not belong to the selected department.')->withInput();
            }
        }

        // ✅ Auto set Reports To = Department Head (kung wala pang value)
        $department = Department::find($validated['department_id']);
        if (empty($validated['reporting_to_user_id']) && $department?->head_user_id) {
            $validated['reporting_to_user_id'] = $department->head_user_id;
        }

        $user = User::create([
            'name'       => $validated['first_name'] . ' ' . $validated['last_name'],
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],

            'department_id' => $validated['department_id'],
            'position'      => $validated['position'],
            'join_date'     => $validated['join_date'],

            'employment_type' => $validated['employment_type'],
            'work_location'   => $validated['work_location'] ?? null,
            'location'        => $validated['location'] ?? null,
            'shift_schedule'  => $validated['shift_schedule'] ?? null,

            'team_id'              => $validated['team_id'] ?? null,
            'reporting_to_user_id' => $validated['reporting_to_user_id'] ?? null,

            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],

            // optional column
            'department' => $department?->name,
        ]);

        // ✅ If gumagamit ka pivot (department_user) para lumabas sa members page
        if ($department && method_exists($department, 'members')) {
            $department->members()->syncWithoutDetaching([
                $user->id => ['member_role' => 'member'],
            ]);
        }

        // ✅ After create -> balik sa list page
        return redirect()->route('admin.usersmanagement')
            ->with('success', 'User account created successfully.');
    }

    /**
     * ✅ UPDATE USER (from Edit Modal)
     * PUT /admin/users/{user}
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],

            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'position'      => ['nullable', 'string', 'max:255'],

            'employment_type' => ['required', 'in:regular,part_time'],
            'work_location'   => ['nullable', 'in:work_from_home,hybrid,on_site'],

            'location' => ['nullable', 'string', 'max:255'],

            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],

            'role' => ['required', 'string', 'in:' . implode(',', [
                User::ROLE_ADMIN,
                User::ROLE_EXECUTIVES,
                User::ROLE_HR,
                User::ROLE_ACCOUNTING,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
                User::ROLE_VISITOR,
            ])],
        ]);

        $department = Department::find($validated['department_id']);

        $user->update([
            'name'       => $validated['first_name'] . ' ' . $validated['last_name'],
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],

            'department_id'   => $validated['department_id'],
            'department'      => $department?->name, // optional column
            'position'        => $validated['position'] ?? null,
            'employment_type' => $validated['employment_type'],
            'work_location'   => $validated['work_location'] ?? null,
            'location'        => $validated['location'] ?? null,

            'email' => $validated['email'],
            'role'  => $validated['role'],
        ]);

        return redirect()->route('admin.usersmanagement')
            ->with('success', 'User updated successfully.');
    }

    /**
     * ✅ DELETE USER (from Delete Modal)
     * DELETE /admin/users/{user}
     */
    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.usersmanagement')
            ->with('success', 'User deleted successfully.');
    }
}
