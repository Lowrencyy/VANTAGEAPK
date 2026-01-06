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

        // ✅ name parts
        'first_name',
        'last_name',

        // ✅ org info
        'department_id',
        'department',          // optional kung may column ka talaga sa DB
        'position',
        'join_date',
        'employment_type',
        'location',
        'work_location',
        'shift_schedule',
        'team_id',
        'role',

        // ✅ supervisor
        'reporting_to_user_id',

        // ✅ PROFILE FIELDS (new)
        'birthday',
        'gender',
        'marital_status',
        'nationality',
        'blood_type',
        'address',
        'profile_photo',

        // ✅ socials
        'linkedin_url',
        'teams_url',
        'whatsapp',
        'telegram',

        // ✅ json fields
        'skills_expertise',
        'technologies_tools',
        'work_experiences',
        'emergency_contact',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at'   => 'datetime',
        'password'            => 'hashed',

        // ✅ profile
        'birthday'            => 'date',

        // ✅ json
        'skills_expertise'    => 'array',
        'technologies_tools'  => 'array',
        'work_experiences'    => 'array',
        'emergency_contact'   => 'array',
    ];

    

    // === RELATIONSHIPS ===

    // ✅ Single department via department_id
    public function department()
    {
        return $this->belongsTo(\App\Models\Department::class, 'department_id');
    }

    // ✅ Many departments via pivot (department_user)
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

    // ✅ Supervisor (the one this user reports to)
    public function reportingTo()
    {
        return $this->belongsTo(User::class, 'reporting_to_user_id');
    }

    // ✅ Downlines (users reporting to this user)
    public function downlines()
    {
        return $this->hasMany(User::class, 'reporting_to_user_id');
    }
}
