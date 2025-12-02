<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        switch ($user->role) {
            case User::ROLE_ADMIN:
                return view('dashboards.admin', compact('user'));

            case User::ROLE_EXECUTIVES:
                return view('dashboards.executives', compact('user'));

            case User::ROLE_HR:
                return view('dashboards.hr', compact('user'));

            case User::ROLE_ACCOUNTING:
                return view('dashboards.accounting', compact('user'));

            case User::ROLE_PROJECT_MANAGER:
                return view('dashboards.project_manager', compact('user'));

            case User::ROLE_VISITOR:
                return view('dashboards.visitor', compact('user'));

            case User::ROLE_NORMAL_EMPLOYEE:
            default:
                return view('dashboards.employee.employee', compact('user'));
        }
    }
}
