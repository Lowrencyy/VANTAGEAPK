<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    /**
     * Store a newly created user (by Admin only).
     */

      public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        
        return view('dashboards.admin.projects.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => ['required', 'string', 'in:'.implode(',', [
                User::ROLE_ADMIN,
                User::ROLE_EXECUTIVES,
                User::ROLE_HR,
                User::ROLE_ACCOUNTING,
                User::ROLE_PROJECT_MANAGER,
                User::ROLE_NORMAL_EMPLOYEE,
                User::ROLE_VISITOR,
            ])],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'User account created successfully.');
    }
}
