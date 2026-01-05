<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['department_id', 'name', 'leader_user_id'];

public function department()
{
    return $this->belongsTo(\App\Models\Department::class, 'department_id');
}

public function leader()
{
    return $this->belongsTo(\App\Models\User::class, 'leader_user_id');
}

// if team members is many-to-many:
public function members()
{
    return $this->hasMany(\App\Models\User::class, 'team_id');
}

}
