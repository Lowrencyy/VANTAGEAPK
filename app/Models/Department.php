<?php

namespace App\Models;

use \App\Models\Team;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name', 'head_user_id', 'description','is_active'];

 
    public function users()
    {
        return $this->hasMany(User::class);
    }

public function head()
{
    return $this->belongsTo(\App\Models\User::class, 'head_user_id');
}


public function members()
{
    return $this->belongsToMany(\App\Models\User::class, 'department_user')
        ->withPivot('member_role')
        ->withTimestamps();
}

public function teams()
{
    return $this->hasMany(\App\Models\Team::class, 'department_id');
}

}
