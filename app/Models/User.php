<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // === ROLES ===
    const ROLE_ADMIN           = 'ADMIN';
    const ROLE_EXECUTIVES      = 'EXECUTIVES';
    const ROLE_HR              = 'HR';
    const ROLE_ACCOUNTING      = 'ACCOUNTING';
    const ROLE_PROJECT_MANAGER = 'PROJECT_MANAGER';
    const ROLE_NORMAL_EMPLOYEE = 'NORMAL_EMPLOYEE';
    const ROLE_VISITOR         = 'VISITOR';

    protected $fillable = [
        'name',
        'email',
        'password',

        'first_name',
        'last_name',

        // ✅ IMPORTANT: ito ang kulang kaya NULL
        'department_id',

        // Optional kung meron ka talagang column na `department` (string) sa DB.
        // Kung ayaw mo na gamitin, pwede mo alisin.
        'department',

        'position',
        'join_date',
        'employment_type',
        'location',
        'work_location',
        'shift_schedule',

        // ✅ reporting_to_user_id ang gamit mo sa form/controller
        'reporting_to_user_id',

        'team_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // === RELATIONSHIPS ===

    // ✅ If may `department_id` column ka sa users table
    public function department()
    {
        return $this->belongsTo(\App\Models\Department::class, 'department_id');
    }

    // ✅ Pivot members (department_user)
    public function departments()
    {
        return $this->belongsToMany(\App\Models\Department::class, 'department_user')
            ->withPivot('member_role')
            ->withTimestamps();
    }

    public function team()
    {
        return $this->belongsTo(\App\Models\Team::class, 'team_id');
    }



    public function downlines()
    {
        return $this->hasMany(User::class, 'reporting_to_user_id');
    }

    public function supervisor()
{
    return $this->belongsTo(User::class, 'reporting_to_user_id');
}

public function reportingTo()
{
    return $this->belongsTo(User::class, 'reporting_to_user_id');
}


}
