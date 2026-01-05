<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDepartmentTeamController extends Controller
{
    public function store(Request $request, Department $department)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'leader_user_id' => ['nullable','integer','exists:users,id'],
        ]);

        if (!empty($data['leader_user_id'])) {
            $isMember = $department->members()->where('users.id', $data['leader_user_id'])->exists();
            if (!$isMember) {
                return back()->with('error', 'Leader must be a member of this department.');
            }
        }

        Team::create([
            'name' => $data['name'],
            'leader_user_id' => $data['leader_user_id'] ?? null,
            'department_id' => $department->id,
        ]);

        return back()->with('success', 'Team created successfully.');
    }

    public function update(Request $request, Department $department, Team $team)
    {
        if ((int)$team->department_id !== (int)$department->id) {
            abort(404);
        }

        $data = $request->validate([
            'leader_user_id' => ['nullable','integer','exists:users,id'],
        ]);

        if (!empty($data['leader_user_id'])) {
            $isMember = $department->members()->where('users.id', $data['leader_user_id'])->exists();
            if (!$isMember) {
                return back()->with('error', 'Leader must be a member of this department.');
            }
        }

        $team->update([
            'leader_user_id' => $data['leader_user_id'] ?? null,
        ]);

        return back()->with('success', 'Team leader updated.');
    }

    public function destroy(Department $department, Team $team)
    {
        if ((int)$team->department_id !== (int)$department->id) {
            abort(404);
        }

        $team->delete();

        return back()->with('success', 'Team deleted.');
    }

    public function attachMember(Request $request, Department $department, Team $team)
    {
        abort_if((int)$team->department_id !== (int)$department->id, 404);

        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $isMember = $department->members()->where('users.id', $data['user_id'])->exists();
        if (!$isMember) {
            return back()->with('error', 'User must be a member of this department first.');
        }

        User::whereKey($data['user_id'])->update([
            'team_id' => $team->id
        ]);

        return back()->with('success', 'Member added to team.');
    }

    public function detachMember(Department $department, Team $team, User $user)
    {
        abort_if((int)$team->department_id !== (int)$department->id, 404);

        if ((int)$user->team_id === (int)$team->id) {
            $user->update(['team_id' => null]);
        }

        if ((int)$team->leader_user_id === (int)$user->id) {
            $team->update(['leader_user_id' => null]);
        }

        return back()->with('success', 'Member removed from team.');
    }
}
