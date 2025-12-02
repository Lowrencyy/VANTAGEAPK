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

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        // 'supervisor_id', // i-uncomment mo lang pag nadagdag mo na sa migration
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    // Mga relationship pwede mong i-enable later:

    // public function supervisor()
    // {
    //     return $this->belongsTo(User::class, 'supervisor_id');
    // }

    // public function downlines()
    // {
    //     return $this->hasMany(User::class, 'supervisor_id');
    // }

    // public function tasksAssigned()
    // {
    //     return $this->hasMany(Task::class, 'assigned_by');
    // }

    // public function tasksReceived()
    // {
    //     return $this->hasMany(Task::class, 'assigned_to');
    // }
}
