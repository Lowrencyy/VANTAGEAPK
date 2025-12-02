<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Example gate for your task logic (optional, keep if you use it)
        Gate::define('assign-task-to', function (User $user, User $target) {
            // Admin can assign to anyone
            if ($user->role === User::ROLE_ADMIN) {
                return true;
            }

            // Executives can assign to anyone except ADMIN (sample rule)
            if ($user->role === User::ROLE_EXECUTIVES && $target->role !== User::ROLE_ADMIN) {
                return true;
            }

            // Project Manager can assign only to normal employees and visitors
            if ($user->role === User::ROLE_PROJECT_MANAGER &&
                in_array($target->role, [User::ROLE_NORMAL_EMPLOYEE, User::ROLE_VISITOR])) {
                return true;
            }

            // Default deny
            return false;
        });
    }
}
